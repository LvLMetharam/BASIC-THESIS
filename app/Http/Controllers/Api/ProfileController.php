<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Donor;
use Illuminate\Support\Facades\Storage;


class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $userId = (int) $request->query('user_id');

        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'Missing user_id'
            ], 400);
        }

        $user = User::find($userId);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }

        $donor = Donor::where('user_id', $user->id)->first();

        if (!$donor) {
            $donor = Donor::where('email', $user->email)->first();

            if ($donor && !$donor->user_id) {
                $donor->user_id = $user->id;
                $donor->save();
            }
        }

        $picUrl = $user->profile_picture
            ? url(Storage::url($user->profile_picture))
            : null;

        return response()->json([
            'success' => true,
            'data' => [
                'user_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'contact_number' => $donor->contact_number ?? '',
                'age' => $donor->age ?? null,
                'sex' => $donor->sex ?? null,
                'address' => $donor->address ?? '',
                'blood_type' => $donor->blood_type ?? '',
                'profile_picture' => $picUrl,
            ]
        ]);
}

    /**
     * POST /api/profile/update  (multipart/form-data)
     * Fields: user_id, name?, email?, contact_number?, profile_picture?(file)
     */
  public function update(Request $request)
{
    $request->validate([
        'user_id' => 'required|integer|exists:users,id',
        'profile_picture' => 'required|image|max:5120',
    ]);

    $user = User::findOrFail($request->user_id);

    if ($request->hasFile('profile_picture')) {
        $path = $request->file('profile_picture')->store('profile_pictures', 'public');
        $user->profile_picture = $path;
        $user->save();
    }

    $picUrl = $user->profile_picture
        ? url(Storage::url($user->profile_picture))
        : null;

    return response()->json([
        'success' => true,
        'message' => 'Profile picture updated successfully',
        'data' => [
            'profile_picture' => $picUrl,
        ],
    ]);
}
}
