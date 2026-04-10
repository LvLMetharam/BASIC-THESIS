<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donor;
use App\Models\Donation;
use App\Models\HospitalBloodInventory;

class HomeController extends Controller
{
    public function index()
    {
        // Example queries — palitan mo depende sa tables mo
        $activeDonors = Donor::count(); 
        $livesSaved = Donation::count(); 
        $partners = HospitalBloodInventory::distinct('hospital_name')->count('hospital_id');

        return view('welcome', compact('activeDonors', 'livesSaved', 'partners'));
    }
}
