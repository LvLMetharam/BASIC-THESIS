<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donation;
use App\Models\Donor;
use App\Models\HospitalBloodInventory;
use Carbon\Carbon;
use App\Models\BloodInventoryBatch;
use Illuminate\Support\Facades\DB;

class BloodInventoryController extends Controller
{
    public function index()
    {
        // 1. Mark expired batches automatically
        BloodInventoryBatch::whereDate('expiry_date', '<', now()->toDateString())
            ->where('status', '!=', 'expired')
            ->update(['status' => 'expired']);

        // 2. Refresh summary table based on non-expired available batches
        $pairs = BloodInventoryBatch::select('hospital_name', 'blood_type')
            ->distinct()
            ->get();

        foreach ($pairs as $pair) {
            $this->syncHospitalInventorySummary($pair->hospital_name, $pair->blood_type);
        }

        // 3. Get summary rows for display
        $bloods = HospitalBloodInventory::orderBy('hospital_name')
            ->orderBy('blood_type')
            ->get();

        return view('blood_inventory', compact('bloods'));
    }

    public function scan(Request $request)
    {
        // Expected QR format: donor_id|blood_type|quantity|donation_date|hospital_id
        $qr = trim($request->qr_data);
        $parts = explode('|', $qr);

        if (count($parts) < 5) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid QR data'
            ], 422);
        }

        [$donorId, $bloodType, $quantity, $donationDate, $hospitalId] = $parts;

        if (!$donorId || !$bloodType || !$hospitalId) {
            return response()->json([
                'success' => false,
                'message' => 'Incomplete QR data'
            ], 422);
        }

        $quantity   = (int) $quantity ?: 1;
        $donationAt = Carbon::parse($donationDate);
        $expiryDate = (clone $donationAt)->addDays(42);

        DB::beginTransaction();

        try {
            $inventoryRow = HospitalBloodInventory::find($hospitalId);

            if (!$inventoryRow) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Hospital inventory row not found for the provided hospital ID.'
                ], 404);
            }

            $hospitalName = $inventoryRow->hospital_name;

            // QR blood type must match the target hospital inventory row
            if (strtoupper(trim($inventoryRow->blood_type)) !== strtoupper(trim($bloodType))) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'QR blood type does not match the selected hospital inventory row.'
                ], 422);
            }

            // Donor must exist
            $donor = Donor::find($donorId);
            if (!$donor) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Donor not found.'
                ], 404);
            }

            // Duplicate scan protection:
            // same donor + same blood type + same date + same hospital = reject
            $alreadyScanned = Donation::where('donor_id', $donorId)
                ->where('blood_type', $bloodType)
                ->whereDate('donated_at', $donationAt->toDateString())
                ->where(function ($q) use ($hospitalId, $hospitalName) {
                    $q->where('hospital_id', $hospitalId)
                      ->orWhere('hospital_name', $hospitalName);
                })
                ->exists();

            if ($alreadyScanned) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'This QR has already been scanned for this donor.'
                ], 422);
            }

            // 3-month / 90-day donation restriction
            $lastDonation = Donation::where('donor_id', $donorId)
                ->whereNotNull('donated_at')
                ->orderBy('donated_at', 'desc')
                ->first();

            if ($lastDonation) {
                $nextAllowed = Carbon::parse($lastDonation->donated_at)->addDays(90);

                if ($donationAt->lt($nextAllowed)) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => 'This donor is not yet eligible to donate again. Next eligible date: ' . $nextAllowed->format('F d, Y')
                    ], 422);
                }
            }

            // Create donation
            $donation = Donation::create([
                'donor_id'      => $donorId,
                'blood_type'    => $bloodType,
                'quantity'      => $quantity,
                'donated_at'    => $donationAt,
                'expiry_date'   => $expiryDate,
                'hospital_id'   => $hospitalId,
                'hospital_name' => $hospitalName,
            ]);

            // Update donor last donation date
            $donor->last_donated = $donationAt->toDateString();
            $donor->save();

            // Create inventory batch entry
            $batch = BloodInventoryBatch::create([
                'hospital_name' => $hospitalName,
                'blood_type'    => $bloodType,
                'quantity'      => $quantity,
                'collected_at'  => $donationAt,
                'expiry_date'   => $expiryDate,
                'status'        => 'available',
                'donation_id'   => $donation->id,
            ]);

            // Sync summary
            $this->markExpiredBatches();
            $this->syncHospitalInventorySummary($hospitalName, $bloodType);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Donation linked and blood batch added successfully.',
                'data' => [
                    'donation' => $donation,
                    'batch' => $batch,
                ],
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    private function markExpiredBatches()
    {
        BloodInventoryBatch::where('status', 'available')
            ->whereDate('expiry_date', '<', now()->toDateString())
            ->update(['status' => 'expired']);
    }

    private function syncHospitalInventorySummary($hospitalName, $bloodType)
    {
        $availableBatches = BloodInventoryBatch::where('hospital_name', $hospitalName)
            ->where('blood_type', $bloodType)
            ->where('status', 'available')
            ->where('quantity', '>', 0)
            ->whereDate('expiry_date', '>=', now()->toDateString())
            ->orderBy('expiry_date', 'asc')
            ->get();

        $totalUnits = $availableBatches->sum('quantity');
        $earliestBatch = $availableBatches->first();

        $summary = HospitalBloodInventory::where('hospital_name', $hospitalName)
            ->where('blood_type', $bloodType)
            ->first();

        if ($summary) {
            $summary->units_available = $totalUnits;
            $summary->last_checked_at = now();
            $summary->expiry_date = $earliestBatch ? $earliestBatch->expiry_date : null;
            $summary->save();
        } else {
            HospitalBloodInventory::create([
                'hospital_name'   => $hospitalName,
                'blood_type'      => $bloodType,
                'units_available' => $totalUnits,
                'last_checked_at' => now(),
                'expiry_date'     => $earliestBatch ? $earliestBatch->expiry_date : null,
                'latitude'        => null,
                'longitude'       => null,
            ]);
        }
    }

    public function addBatch(Request $request)
    {
        $validated = $request->validate([
            'hospital_name' => 'required|string|max:255',
            'blood_type' => 'required|string|max:10',
            'units_available' => 'required|integer|min:1',
            'expiry_date' => 'required|date',
        ]);

        DB::beginTransaction();

        try {
            $batch = BloodInventoryBatch::create([
                'hospital_name' => $validated['hospital_name'],
                'blood_type' => $validated['blood_type'],
                'quantity' => $validated['units_available'],
                'collected_at' => now(),
                'expiry_date' => $validated['expiry_date'],
                'status' => 'available',
                'donation_id' => null,
            ]);

            $this->markExpiredBatches();
            $this->syncHospitalInventorySummary(
                $validated['hospital_name'],
                $validated['blood_type']
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Blood batch added successfully.',
                'data' => $batch
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function deductBlood(Request $request)
    {
        $validated = $request->validate([
            'hospital_name' => 'required|string|max:255',
            'blood_type' => 'required|string|max:10',
            'units_needed' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();

        try {
            $this->markExpiredBatches();

            $hospitalName = $validated['hospital_name'];
            $bloodType = $validated['blood_type'];
            $unitsNeeded = (int) $validated['units_needed'];

            $batches = BloodInventoryBatch::where('hospital_name', $hospitalName)
                ->where('blood_type', $bloodType)
                ->where('status', 'available')
                ->where('quantity', '>', 0)
                ->whereDate('expiry_date', '>=', now()->toDateString())
                ->orderBy('expiry_date', 'asc')   // FEFO
                ->orderBy('created_at', 'asc')    // FIFO tie-breaker
                ->get();

            $totalAvailable = $batches->sum('quantity');

            if ($totalAvailable < $unitsNeeded) {
                DB::rollBack();

                return response()->json([
                    'success' => false,
                    'message' => 'Not enough blood units available.',
                    'available_units' => $totalAvailable,
                ], 400);
            }

            $remaining = $unitsNeeded;
            $deductedFrom = [];

            foreach ($batches as $batch) {
                if ($remaining <= 0) {
                    break;
                }

                if ($batch->quantity <= $remaining) {
                    $used = $batch->quantity;
                    $batch->quantity = 0;
                    $batch->status = 'used';
                    $remaining -= $used;
                } else {
                    $used = $remaining;
                    $batch->quantity -= $used;
                    $remaining = 0;
                }

                $batch->save();

                $deductedFrom[] = [
                    'batch_id' => $batch->id,
                    'used_units' => $used,
                    'expiry_date' => $batch->expiry_date,
                    'created_at' => $batch->created_at,
                ];
            }

            $this->syncHospitalInventorySummary($hospitalName, $bloodType);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Blood deducted successfully.',
                'deducted_from' => $deductedFrom,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function requestFromWeb(Request $request)
    {
        $validated = $request->validate([
            'hospital_name' => 'required|string|max:255',
            'blood_type' => 'required|string|max:10',
            'units_needed' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();

        try {
            BloodInventoryBatch::whereDate('expiry_date', '<', now()->toDateString())
                ->where('status', '!=', 'expired')
                ->update(['status' => 'expired']);

            $hospitalName = $validated['hospital_name'];
            $bloodType = $validated['blood_type'];
            $unitsNeeded = (int) $validated['units_needed'];

            $batches = BloodInventoryBatch::where('hospital_name', $hospitalName)
                ->where('blood_type', $bloodType)
                ->where('status', 'available')
                ->where('quantity', '>', 0)
                ->whereDate('expiry_date', '>=', now()->toDateString())
                ->orderBy('expiry_date', 'asc')   // FEFO
                ->orderBy('created_at', 'asc')    // FIFO tie-breaker
                ->get();

            $totalAvailable = $batches->sum('quantity');

            if ($totalAvailable < $unitsNeeded) {
                DB::rollBack();
                return back()->with('error', 'Not enough blood units available. Current stock: ' . $totalAvailable);
            }

            $remaining = $unitsNeeded;

            foreach ($batches as $batch) {
                if ($remaining <= 0) {
                    break;
                }

                if ($batch->quantity <= $remaining) {
                    $used = $batch->quantity;
                    $batch->quantity = 0;
                    $batch->status = 'used';
                    $remaining -= $used;
                } else {
                    $used = $remaining;
                    $batch->quantity -= $used;
                    $remaining = 0;
                }

                $batch->save();
            }

            $this->syncHospitalInventorySummary($hospitalName, $bloodType);

            DB::commit();

            return back()->with('success', 'Blood request processed successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }
}