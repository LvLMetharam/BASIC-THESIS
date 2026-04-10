<?php

namespace App\Http\Controllers;

use App\Models\Donor;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    // HEALTHCARE SETTINGS
    // uses: resources/views/account/settings.blade.php
    public function edit()
    {
        $user = Auth::user();

        return view('account.settings', compact('user'));
    }

    // DONOR PROFILE
    // uses: resources/views/donor/profile.blade.php
    public function donorProfile()
    {
        $user = Auth::user();

        $donor = Donor::where('user_id', $user->id)->first()
            ?? Donor::where('email', $user->email)->first();

        $inboxCount = Message::where('email', $user->email)
            ->where('created_at', '>', now()->subHours(48))
            ->count();

        return view('donor.profile', compact('user', 'donor', 'inboxCount'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'profile_picture' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->hasFile('profile_picture')) {
            $path = $request->file('profile_picture')->store('profile_pictures', 'public');
            $user->profile_picture = $path;
        }

        $user->save();

        return back()->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Current password is incorrect.',
            ]);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Password updated successfully.');
    }
}