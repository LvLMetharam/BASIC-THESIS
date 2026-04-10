<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donor;
use App\Models\Donation;


class BloopyController extends Controller
{
    // GET: fetch user rewards summary
public function getRewards(Request $request)
{
    $userId = $request->query('user_id');

    if (!$userId) {
        return response()->json([
            'success' => false,
            'message' => 'user_id is required'
        ]);
    }

    $donor = Donor::where('user_id', $userId)->first();

    if (!$donor) {
        return response()->json([
            'success' => false,
            'message' => 'Donor not found for user_id ' . $userId
        ]);
    }

    $donations = Donation::where('donor_id', $donor->id)->count();
    $points = $donations * 50;

    return response()->json([
        'success' => true,
        'data' => [
            'id' => $donor->id,
            'user_id' => $userId,
            'name' => $donor->name,
            'points' => $points,
            'donations' => $donations,
        ]
    ]);
}


    private function getTier($points)
    {
        if ($points >= 500) return 'Legendary Donor';
        if ($points >= 300) return 'Hero Donor';
        if ($points >= 100) return 'Active Donor';
        return 'New Donor';
    }

    // POST: add points (when donation event happens)
    public function addPoints(Request $request)
    {
        $userId = $request->input('user_id');
        $points = $request->input('points', 50);

        $donor = Donor::find($userId);
        if (!$donor) {
            return response()->json(['success' => false, 'message' => 'Donor not found']);
        }

        $donor->bloopy_points = ($donor->bloopy_points ?? 0) + $points;
        $donor->save();

        return response()->json([
            'success' => true,
            'message' => 'Points added!',
            'total_points' => $donor->bloopy_points
        ]);
    }

   public function summary(Request $request)
{
    $userId = (int) $request->query('user_id');
    if (!$userId) {
        return response()->json(['success'=>false,'message'=>'user_id required'], 400);
    }

    $donor = \App\Models\Donor::where('user_id', $userId)->first();
    if (!$donor) {
        return response()->json(['success'=>false,'message'=>"Donor not found for user_id $userId"], 404);
    }

    $donations = \App\Models\Donation::where('donor_id', $donor->id)->count();

    // read cached points (you just tested this!)
    $points = (int) $donor->bloopy_points;
    $tier   = $this->tierFromPoints($points);

    return response()->json([
        'success' => true,
        'data' => [
            'total_donations'     => $donations,
            'app_open_count'      => 0,
            'early_logins'        => 0,
            'late_logins'         => 0,
            'login_streak'        => 0,
            'games_completed'     => 0,
            'invites_count'       => 0,
            'shares_count'        => 0,
            'donated_on_birthday' => false,
            'donated_on_holiday'  => false,
            // NEW
            'points'              => $points,
            'tier'                => $tier,
        ],
    ]);
}

private function tierFromPoints(int $points): string
{
    if ($points >= 1000) return 'Legendary';
    if ($points >= 600)  return 'Hero';
    if ($points >= 300)  return 'Active';
    if ($points >= 100)  return 'Bronze';
    return 'New';
}


}
