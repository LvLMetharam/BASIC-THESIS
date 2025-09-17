<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\BloodInventory;
use App\Models\Donor;

class BloodInventoryController extends Controller
{
    public function index()
    {
        // Better to use the model if you have one
        $bloods = BloodInventory::all(['blood_type', 'units_available']);
        return view('blood_inventory', compact('bloods'));
    }

    public function scan(Request $request)
    {
        $data = explode('|', $request->qr_data);
        $donorId = $data[0] ?? null;
        $bloodType = $data[1] ?? null;

        if (!$donorId || !$bloodType) {
            return response()->json(['success' => false, 'message' => 'Invalid QR data']);
        }

        // 1️⃣ Update blood inventory
        $inventory = BloodInventory::where('blood_type', $bloodType)->first();
        if ($inventory) {
            $inventory->units_available += 1;
            $inventory->save();
        } else {
            $inventory = BloodInventory::create([
                'blood_type' => $bloodType,
                'units_available' => 1,
            ]);
        }

        // 2️⃣ Update donor record
        $donor = Donor::find($donorId);
        if ($donor) {
            if (isset($donor->last_donated_at)) {
                $donor->last_donated_at = now();
            }
            $donor->save();
        }

        return response()->json(['success' => true]);
    }
}
