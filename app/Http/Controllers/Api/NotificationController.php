<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BloodInventoryBatch;
use App\Models\Donor;
use App\Models\HospitalBloodInventory;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function healthcareNotifications()
    {
        $expiredBatches = BloodInventoryBatch::where('status', 'expired')
            ->orderBy('expiry_date', 'asc')
            ->get();

        $expiringSoonBatches = BloodInventoryBatch::where('status', 'available')
            ->whereDate('expiry_date', '>=', now()->toDateString())
            ->whereDate('expiry_date', '<=', now()->addDays(3)->toDateString())
            ->orderBy('expiry_date', 'asc')
            ->get();

        $notifications = [];

        foreach ($expiredBatches as $batch) {
            $notifications[] = [
                'type' => 'expired',
                'title' => 'Expired Blood',
                'message' => $batch->blood_type . ' expired at ' . ($batch->hospital_name ?? 'Hospital'),
                'subtitle' => ($batch->quantity ?? 0) . ' unit(s)',
                'date' => $batch->expiry_date,
            ];
        }

        foreach ($expiringSoonBatches as $batch) {
            $notifications[] = [
                'type' => 'expiring_soon',
                'title' => 'Expiring Soon',
                'message' => $batch->blood_type . ' expiring soon at ' . ($batch->hospital_name ?? 'Hospital'),
                'subtitle' => ($batch->quantity ?? 0) . ' unit(s)',
                'date' => $batch->expiry_date,
            ];
        }

        return response()->json([
            'success' => true,
            'badge_count' => count($notifications),
            'notifications' => $notifications,
        ]);
    }

    public function donorNotifications(Request $request)
    {
        $userId = $request->query('user_id');

        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'user_id is required',
                'badge_count' => 0,
                'notifications' => [],
            ], 422);
        }

        $donor = Donor::where('user_id', $userId)->first();

        if (!$donor) {
            return response()->json([
                'success' => true,
                'badge_count' => 0,
                'notifications' => [],
            ]);
        }

        $bloodType = $donor->blood_type;

        $criticalInventories = HospitalBloodInventory::where('blood_type', $bloodType)
            ->where('units_available', '<=', 5)
            ->orderBy('units_available', 'asc')
            ->get();

        $notifications = [];

        foreach ($criticalInventories as $item) {
            $notifications[] = [
                'type' => 'critical_blood',
                'title' => 'Critical Blood Alert',
                'message' => $item->blood_type . ' critically low at ' . ($item->hospital_name ?? 'Hospital'),
                'subtitle' => 'Available units: ' . ($item->units_available ?? 0),
                'date' => now()->toDateTimeString(),
            ];
        }

        return response()->json([
            'success' => true,
            'badge_count' => count($notifications),
            'notifications' => $notifications,
        ]);
    }
}