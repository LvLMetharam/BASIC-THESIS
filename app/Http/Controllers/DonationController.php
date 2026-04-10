<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donor;
use App\Models\Donation;
use App\Models\User;


class DonationController extends Controller
{
 public function history()
{
    $user = auth()->user(); // get logged-in user
    $donor = \App\Models\Donor::where('email', $user->email)->first();

    if (!$donor) {
        return view('donor.history', ['donations' => collect()]); // empty
    }

    $donations = \DB::table('donations')
        ->join('donors', 'donations.donor_id', '=', 'donors.id')
        ->select('donations.*', 'donors.name')
        ->where('donations.donor_id', $donor->id)
        ->orderBy('donations.donated_at', 'desc')
        ->get();

    // convert to collection
    return view('donor.history', ['donations' => collect($donations)]);
}

public function store(Request $request)
{
    $data = $request->validate([
        'donor_id' => 'required|exists:donors,id',
        'donated_at' => 'nullable|date',
        'location' => 'nullable|string|max:255',
        // add any other fields your donations table needs
    ]);

    //  Create the donation record
    $donation = Donation::create($data);

    //  Award Bloopy points
    $POINTS_PER_DONATION = 50;

    $donor = Donor::find($donation->donor_id);
    if ($donor) {
        $donor->increment('bloopy_points', $POINTS_PER_DONATION);
    }

    return response()->json([
        'success' => true,
        'message' => 'Donation recorded successfully! Points awarded.',
        'donation_id' => $donation->id,
        'donor_points' => $donor ? $donor->bloopy_points : 0,
    ]);
}


public function mobileHistory(Request $request)
{
    $user_id = $request->query('user_id');

    if (!$user_id) {
        return response()->json([
            'success' => false,
            'message' => 'User ID is required.',
            'data' => []
        ], 422);
    }

    $user = \App\Models\User::find($user_id);

    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'User not found.',
            'data' => []
        ], 404);
    }

    $donor = \App\Models\Donor::where('user_id', $user->id)->first();

    if (!$donor) {
        $donor = \App\Models\Donor::where('email', $user->email)->first();

        if ($donor && !$donor->user_id) {
            $donor->user_id = $user->id;
            $donor->save();
        }
    }

    if (!$donor) {
        return response()->json([
            'success' => false,
            'message' => 'Donor not found.',
            'data' => []
        ], 404);
    }

    $donations = \DB::table('donations')
        ->where('donor_id', $donor->id)
        ->orderBy('donated_at', 'desc')
        ->select(
            'id',
            'blood_type',
            'quantity',
            'donated_at',
            'expiry_date',
            'hospital_id'
        )
        ->get();

    return response()->json([
        'success' => true,
        'total_donations' => $donations->count(),
        'data' => $donations
    ]);
}


}