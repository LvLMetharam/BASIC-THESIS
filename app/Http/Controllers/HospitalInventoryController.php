<?php

namespace App\Http\Controllers;

use App\Models\HospitalBloodInventory;
use Illuminate\Http\Request;

class HospitalInventoryController extends Controller
{
    public function index()
    {
        $hospitals = HospitalBloodInventory::select(
            'hospital_name', 'blood_type', 'units_available', 'expiry_date', 'last_checked_at'
        )
        ->orderBy('hospital_name')
        ->get()
        ->groupBy('hospital_name');

        return view('hospitals.index', compact('hospitals'));
    }

    public function centers()
    {
        // Static info (unchanged)
        $hospitals = [
            [
                'hospital_name' => 'Rizal Provincial Hospital System (RPHS) - Angono',
                'latitude' => 14.5266,
                'longitude' => 121.1534,
                'address' => 'G5G2+MV6, Jade St, Angono, 1930 Rizal',
                'hours' => 'Open 24 hours',
                'phone' => '0950 201 0567',
            ],
            [
                'hospital_name' => 'Margarito A. Duavit Memorial Hospital',
                'latitude' => 14.4650,
                'longitude' => 121.1920,
                'address' => 'F5QP+JHV, National Rd, Binangonan, Rizal',
                'hours' => 'Open 24 hours',
                'phone' => '(02) 8256 3000',
            ],
            [
                'hospital_name' => 'Ynares Municipal Hospital',
                'latitude' => 14.3516,
                'longitude' => 121.3227,
                'address' => '474 National Road, Jala-Jala, Rizal',
                'hours' => 'Open 24 hours',
                'phone' => '(02) 8401 4526',
            ],
            [
                'hospital_name' => 'Casimiro A. Ynares Sr. Memorial Hospital',
                'latitude' => 14.7328,
                'longitude' => 121.1485,
                'address' => 'Becco Street, Rodriguez, 1860 Rizal',
                'hours' => 'Open 24 hours',
                'phone' => '0920 432 7079',
            ],
            [
                'hospital_name' => 'Rizal Provincial Hospital - Morong',
                'latitude' => 14.5131,
                'longitude' => 121.2390,
                'address' => 'T. Claudio, Morong, 1960 Rizal',
                'hours' => 'Open 24 hours',
                'phone' => '(02) 8653 1051',
            ],
        ];

        return view('hospitals.centers', compact('hospitals'));
    }


    // GET /api/hospitals/inventory
    public function inventoryJson()
    {
        $rows = HospitalBloodInventory::select(
            'hospital_name',
            'blood_type',
            'units_available',
            'last_checked_at',
            'expiry_date',
            'latitude',
            'longitude'
        )
        ->orderBy('hospital_name')
        ->orderBy('blood_type')
        ->get();

        return response()->json(['data' => $rows], 200);
    }

    // (optional) GET /api/hospitals/inventory/grouped
    public function inventoryGrouped()
    {
        $all = HospitalBloodInventory::select(
            'hospital_name',
            'blood_type',
            'units_available',
            'last_checked_at',
            'expiry_date',
            'latitude',
            'longitude'
        )->get()->groupBy('hospital_name');

        $out = $all->map(function ($items, $name) {
            $first = $items->first();
            return [
                'hospital_name' => $name,
                'latitude'      => $first->latitude,
                'longitude'     => $first->longitude,
                'supplies'      => $items->map(function ($r) {
                    return [
                        'blood_type'      => $r->blood_type,
                        'units_available' => (int) $r->units_available,
                        'expiry_date'     => $r->expiry_date,
                        'last_checked_at' => $r->last_checked_at,
                    ];
                })->values(),
            ];
        })->values();

        return response()->json(['data' => $out], 200);
    }


}
