<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Donor;
use App\Models\Donation;
use App\Models\HospitalBloodInventory;
use App\Models\BloodInventoryBatch;
use App\Models\Message;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function donor()
    {
        $user = Auth::user();

        if ($user->role !== 'donor') {
            return redirect()->route('healthcare.dashboard');
        }

        $donor = Donor::where('user_id', $user->id)->first()
            ?? Donor::where('email', $user->email)->first();

        $donorBloodType = $donor?->blood_type;

        $criticalInventories = collect();
        if ($donorBloodType) {
            $criticalInventories = HospitalBloodInventory::where('blood_type', $donorBloodType)
                ->where('units_available', '<=', 5)
                ->orderBy('units_available', 'asc')
                ->get();
        }

        $criticalCount = $criticalInventories->count();

        $inboxCount = Message::where('email', $user->email)
            ->where('created_at', '>', now()->subHours(48))
            ->count();

        return view('donor.dashboard', compact(
            'donor',
            'donorBloodType',
            'criticalInventories',
            'criticalCount',
            'inboxCount'
        ));
    }

    public function healthcare()
    {
        $user = Auth::user();

        if ($user->role !== 'healthcare') {
            return redirect()->route('donor.dashboard');
        }

        $donors = Donor::all();
        $inventory = HospitalBloodInventory::all();

        $expiredBatches = BloodInventoryBatch::where('status', 'expired')
            ->orderBy('expiry_date', 'asc')
            ->get();

        $expiringSoonBatches = BloodInventoryBatch::where('status', 'available')
            ->whereDate('expiry_date', '>=', now()->toDateString())
            ->whereDate('expiry_date', '<=', now()->addDays(3)->toDateString())
            ->orderBy('expiry_date', 'asc')
            ->get();

        $expiredCount = $expiredBatches->count();
        $expiringSoonCount = $expiringSoonBatches->count();
        $inboxCount = Message::latest()->count();

        return view('healthcare.dashboard', compact(
            'donors',
            'inventory',
            'expiredBatches',
            'expiringSoonBatches',
            'expiredCount',
            'expiringSoonCount',
            'inboxCount'
        ));
    }

    public function healthcareAnalytics()
    {
        $user = Auth::user();

        if ($user->role !== 'healthcare') {
            return redirect()->route('donor.dashboard');
        }

        $donors = Donor::all();
        $inventory = HospitalBloodInventory::all();

        $expiredBatches = BloodInventoryBatch::where('status', 'expired')
            ->orderBy('expiry_date', 'asc')
            ->get();

        $expiringSoonBatches = BloodInventoryBatch::where('status', 'available')
            ->whereDate('expiry_date', '>=', now()->toDateString())
            ->whereDate('expiry_date', '<=', now()->addDays(3)->toDateString())
            ->orderBy('expiry_date', 'asc')
            ->get();

        $expiredCount = $expiredBatches->count();
        $expiringSoonCount = $expiringSoonBatches->count();
        $inboxCount = Message::latest()->count();

        // OVERVIEW TOTALS
        $totalCollectedUnits = Donation::sum('quantity');
        $totalExpiredUnits = BloodInventoryBatch::where('status', 'expired')->sum('quantity');
        $totalActiveUnits = BloodInventoryBatch::where('status', 'available')
            ->where('quantity', '>', 0)
            ->whereDate('expiry_date', '>=', now()->toDateString())
            ->sum('quantity');
        $totalHospitals = HospitalBloodInventory::distinct('hospital_name')->count('hospital_name');

        // BLOOD COLLECTED PER MONTH (SQLite-friendly)
        $monthlyCollectedRaw = Donation::selectRaw("
                strftime('%Y-%m', donated_at) as ym,
                COALESCE(SUM(quantity), 0) as total_units
            ")
            ->whereNotNull('donated_at')
            ->groupBy('ym')
            ->orderBy('ym')
            ->get();

        $monthlyCollectedLabels = $monthlyCollectedRaw->map(function ($row) {
            return Carbon::createFromFormat('Y-m', $row->ym)->format('M Y');
        })->values();

        $monthlyCollectedData = $monthlyCollectedRaw->pluck('total_units')->map(fn ($v) => (int) $v)->values();

        // BLOOD COLLECTED PER YEAR
        $yearlyCollectedRaw = Donation::selectRaw("
                strftime('%Y', donated_at) as yr,
                COALESCE(SUM(quantity), 0) as total_units
            ")
            ->whereNotNull('donated_at')
            ->groupBy('yr')
            ->orderBy('yr')
            ->get();

        $yearlyCollectedLabels = $yearlyCollectedRaw->pluck('yr')->values();
        $yearlyCollectedData = $yearlyCollectedRaw->pluck('total_units')->map(fn ($v) => (int) $v)->values();

        // EXPIRED UNITS PER MONTH
        $monthlyExpiredRaw = BloodInventoryBatch::selectRaw("
                strftime('%Y-%m', expiry_date) as ym,
                COALESCE(SUM(quantity), 0) as total_units
            ")
            ->where('status', 'expired')
            ->groupBy('ym')
            ->orderBy('ym')
            ->get();

        $monthlyExpiredLabels = $monthlyExpiredRaw->map(function ($row) {
            return Carbon::createFromFormat('Y-m', $row->ym)->format('M Y');
        })->values();

        $monthlyExpiredData = $monthlyExpiredRaw->pluck('total_units')->map(fn ($v) => (int) $v)->values();

        // EXPIRED UNITS PER YEAR
        $yearlyExpiredRaw = BloodInventoryBatch::selectRaw("
                strftime('%Y', expiry_date) as yr,
                COALESCE(SUM(quantity), 0) as total_units
            ")
            ->where('status', 'expired')
            ->groupBy('yr')
            ->orderBy('yr')
            ->get();

        $yearlyExpiredLabels = $yearlyExpiredRaw->pluck('yr')->values();
        $yearlyExpiredData = $yearlyExpiredRaw->pluck('total_units')->map(fn ($v) => (int) $v)->values();

        // PER HOSPITAL COLLECTED UNITS (from donations)
        $hospitalCollectedMap = Donation::selectRaw("
                COALESCE(hospital_name, 'Unknown') as hospital_name,
                COALESCE(SUM(quantity), 0) as collected_units
            ")
            ->groupBy('hospital_name')
            ->pluck('collected_units', 'hospital_name');

        // PER HOSPITAL ACTIVE + EXPIRED + TOTAL BATCH UNITS
        $perHospitalOverview = BloodInventoryBatch::selectRaw("
                hospital_name,
                COALESCE(SUM(CASE
                    WHEN status = 'available'
                     AND quantity > 0
                     AND date(expiry_date) >= date('now')
                    THEN quantity ELSE 0
                END), 0) as active_units,
                COALESCE(SUM(CASE
                    WHEN status = 'expired'
                    THEN quantity ELSE 0
                END), 0) as expired_units,
                COALESCE(SUM(quantity), 0) as total_batch_units
            ")
            ->groupBy('hospital_name')
            ->orderBy('hospital_name')
            ->get()
            ->map(function ($row) use ($hospitalCollectedMap) {
                $row->collected_units = (int) ($hospitalCollectedMap[$row->hospital_name] ?? 0);
                $row->active_units = (int) $row->active_units;
                $row->expired_units = (int) $row->expired_units;
                $row->total_batch_units = (int) $row->total_batch_units;
                return $row;
            })
            ->values();

        $perHospitalLabels = $perHospitalOverview->pluck('hospital_name')->values();
        $perHospitalCollectedData = $perHospitalOverview->pluck('collected_units')->values();
        $perHospitalActiveData = $perHospitalOverview->pluck('active_units')->values();
        $perHospitalExpiredData = $perHospitalOverview->pluck('expired_units')->values();

        return view('healthcare.analytics', compact(
            'donors',
            'inventory',
            'expiredBatches',
            'expiringSoonBatches',
            'expiredCount',
            'expiringSoonCount',
            'inboxCount',

            'totalCollectedUnits',
            'totalExpiredUnits',
            'totalActiveUnits',
            'totalHospitals',

            'monthlyCollectedLabels',
            'monthlyCollectedData',
            'yearlyCollectedLabels',
            'yearlyCollectedData',

            'monthlyExpiredLabels',
            'monthlyExpiredData',
            'yearlyExpiredLabels',
            'yearlyExpiredData',

            'perHospitalOverview',
            'perHospitalLabels',
            'perHospitalCollectedData',
            'perHospitalActiveData',
            'perHospitalExpiredData'
        ));
    }
}