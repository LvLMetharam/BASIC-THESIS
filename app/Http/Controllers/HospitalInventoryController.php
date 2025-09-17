<?php

namespace App\Http\Controllers;

use App\Models\HospitalInventory;
use Illuminate\Http\Request;

class HospitalInventoryController extends Controller
{
    public function index()
    {
        $hospitals = HospitalInventory::all();
        return view('hospitals.index', compact('hospitals'));
    }

   public function centers()
{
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
            'address' => '474 National Road, Second District (POB.), 1990 Jala-Jala, Rizal',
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
}

