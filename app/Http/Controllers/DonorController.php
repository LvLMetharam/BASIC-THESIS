<?php
namespace App\Http\Controllers;

use App\Models\Donor;

class DonorController extends Controller
{
    public function index()
    {
        $donors = Donor::all();
        return view('donor.donor_list', compact('donors'));
    }
}
