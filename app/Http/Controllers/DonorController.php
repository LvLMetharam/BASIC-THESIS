<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;       // ⬅️ added
use App\Models\Donor;
use App\Models\Donation;
use App\Models\Message;
use Carbon\Carbon;

class DonorController extends Controller
{
    /** ---------- Web (blade) ---------- */
    public function index()
    {
        $donors = Donor::all();
        return view('donor.donor_list', compact('donors'));
    }

    /** ---------- API: Android dashboard summary ---------- */
    public function dashboard(Request $request)
    {
        // /api/donor/dashboard?user_id=123
        $userId = (int) $request->query('user_id');

        // 1) Kunin ang user; kung wala, error
        $user = User::find($userId);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }

        // 2) try by user_id
        $donor = Donor::with('donations')->where('user_id', $user->id)->first();

        // 3)
        if (!$donor) {
            $donor = Donor::with('donations')->where('email', $user->email)->first();
            if ($donor) {
                $donor->user_id = $user->id;
                $donor->save();
            }
        }

        // 4)
        if (!$donor) {
            return response()->json([
                'success' => true,
                'data' => [
                    'name'             => $user->name ?? 'Donor',
                    'next_eligible'    => '—',
                    'goal_donations'   => 0,
                    'total_donations'  => 0,
                    'lives_saved'      => 0,
                    'unread_inbox'     => 0,
                ],
            ]);
        }

        // 5) compute stats
        $totalDonations = $donor->donations->count();
        $livesSaved     = $totalDonations * 3;

        $lastDonation = $donor->donations->sortByDesc('created_at')->first();
        $nextEligible = $lastDonation
            ? Carbon::parse($lastDonation->created_at)->addDays(56)->toDateString() // e.g., whole blood interval
            : '—';

        return response()->json([
            'success' => true,
            'data' => [
                'name'             => $donor->name ?? $user->name,
                'next_eligible'    => $nextEligible,
                'goal_donations'   => 5,
                'total_donations'  => $totalDonations,
                'lives_saved'      => $livesSaved,
                'unread_inbox'     => 0,
            ],
        ]);
    }

    /** ---------- API: detailed profile by user_id ---------- */
    public function getDonorProfile($user_id)
    {
        $donor = Donor::with('donations')->where('user_id', $user_id)->first();


        if (!$donor) {
            return response()->json(['message' => 'Donor not found'], 404);
        }

        $totalDonations = $donor->donations->count();
        $livesSaved     = $totalDonations * 3;

        $lastDonation   = $donor->donations->sortByDesc('created_at')->first();
        $daysSinceLast  = $lastDonation ? Carbon::parse($lastDonation->created_at)->diffInDays(Carbon::now()) : null;

        return response()->json([
            'id'              => $donor->user_id,
            'name'            => $donor->name,
            'email'           => $donor->email,
            'role'            => 'Donor',
            'total_donations' => $totalDonations,
            'lives_saved'     => $livesSaved,
            'days_since_last' => $daysSinceLast,
            'last_donation'   => $lastDonation ? [
                'date'       => $lastDonation->created_at->format('F j, Y'),
                'volume'     => $lastDonation->volume ?? 450,
                'blood_type' => $donor->blood_type ?? 'N/A',
            ] : null,
        ]);
    }

    /** ---------- API: simple show by user_id ---------- */
    public function show($id)
    {
        $donor = Donor::where('user_id', $id)->withCount('donations')->first();

        if (!$donor) {
            return response()->json(['error' => 'Donor not found'], 404);
        }

        $daysSinceLast = $donor->last_donated ? now()->diffInDays($donor->last_donated) : null;

        return response()->json([
            'name'            => $donor->name,
            'email'           => $donor->email,
            'blood_type'      => $donor->blood_type,
            'last_donated'    => $donor->last_donated,
            'total_donations' => $donor->donations_count,
            'days_since_last' => $daysSinceLast,
        ]);
    }

    public function inbox(Request $request)
    {
        $user_id = $request->query('user_id');

        if (!$user_id) {
            return response()->json([
                'message' => false,
                'message' => 'User ID is required.',
            ]);
        }

        // GET THE USER FROM THE DATABASE
        $user = User::find($user_id);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found.',
            ]);
        }

        // GET MESSAGES USING THE EMAIL OF ITS USER
        $messages = Message::with('replies')
                        ->withCount('replies')
                        ->where('email', $user->email)
                        ->latest()
                        ->get();

        return response()->json([
            'success' => true,
            'data' => $messages,
        ]); 
    }

    public function inboxThread(Request $request)
    {
        $user_id = $request->query('user_id');
        $message_id = $request->query('message_id');

        if (!$user_id) {
            return response()->json([
                'message' => false,
                'message' => 'User ID is required.',
            ]);
        }

        // GET THE USER FROM THE DATABASE
        $user = User::find($user_id);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found.',
            ]);
        }

        $message = Message::with('replies')
                ->where('id', $message_id)
                ->where('email', $user->email) // match user
                ->first();

        if (!$message) {
            return response()->json([
                'success' => false,
                'message' => 'Message not found.',
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => $message,
        ]);
    }

    public function donorReply(Request $request) 
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'message_id' => 'required|integer|exists:messages,id',
            'reply' => 'required|string|max:1000',
        ]);

        $message = Message::findOrFail($request->message_id);

        $message->replies()->create([
            'reply' => $request->reply,
            'sender_type' => 'donor',
            'sender_id' => $request->user_id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Reply sent successfully!',
        ]);
    }
           public function healthcareInbox(Request $request)
{
    $user_id = $request->query('user_id');

    if (!$user_id) {
        return response()->json([
            'success' => false,
            'message' => 'User ID is required.',
        ], 422);
    }

    $user = User::find($user_id);
    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'User not found.',
        ], 404);
    }

    if (strtolower($user->role) !== 'healthcare') {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized.',
        ], 403);
    }

    $messages = Message::withCount('replies')
        ->latest()
        ->get()
        ->map(function ($message) {
            $donorUser = User::where('email', $message->email)->first();

            $profilePicture = '';
            if ($donorUser && !empty($donorUser->profile_picture)) {
                $profilePicture = asset('storage/' . $donorUser->profile_picture);
            }

            return [
                'id' => $message->id,
                'name' => $message->name,
                'email' => $message->email,
                'message' => $message->message,
                'replies_count' => $message->replies_count,
                'created_at' => $message->created_at,
                'profile_picture' => $profilePicture,
            ];
        })
        ->values();

    return response()->json([
        'success' => true,
        'data' => $messages,
    ]);
}

public function healthcareInboxThread(Request $request)
{
    $user_id = $request->query('user_id');
    $message_id = $request->query('message_id');

    if (!$user_id || !$message_id) {
        return response()->json([
            'success' => false,
            'message' => 'User ID and message ID are required.',
        ], 422);
    }

    $user = User::find($user_id);
    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'User not found.',
        ], 404);
    }

    if (strtolower($user->role) !== 'healthcare') {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized.',
        ], 403);
    }

    $message = Message::with('replies')->find($message_id);

    if (!$message) {
        return response()->json([
            'success' => false,
            'message' => 'Message not found.',
        ], 404);
    }

    $donorUser = User::where('email', $message->email)->first();

    $profilePicture = '';
    if ($donorUser && !empty($donorUser->profile_picture)) {
        $profilePicture = asset('storage/' . $donorUser->profile_picture);
    }

    return response()->json([
        'success' => true,
        'data' => [
            'id' => $message->id,
            'name' => $message->name,
            'email' => $message->email,
            'message' => $message->message,
            'created_at' => $message->created_at,
            'profile_picture' => $profilePicture,
            'replies' => $message->replies,
        ],
    ]);
}


public function healthcareReply(Request $request)
{
    $request->validate([
        'user_id' => 'required|integer|exists:users,id',
        'message_id' => 'required|integer|exists:messages,id',
        'reply' => 'required|string|max:1000',
    ]);

    $user = User::findOrFail($request->user_id);

    if (strtolower($user->role) !== 'healthcare') {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized.',
        ], 403);
    }

    $message = Message::findOrFail($request->message_id);

    $message->replies()->create([
        'reply' => $request->reply,
        'sender_type' => 'healthcare',
        'sender_id' => $request->user_id,
        'healthcare_id' => $request->user_id,
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Reply sent successfully!',
    ]);
}

public function send(Request $request)
{
    $data = $request->validate([
        'user_id' => ['required', 'integer'],
        'message' => ['required', 'string', 'max:5000'],
    ]);

    $user = User::find((int) $data['user_id']);

    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'User not found'
        ], 404);
    }

    $msg = Message::create([
        'name' => $user->name,
        'email' => $user->email,
        'message' => $data['message'],
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Message sent',
        'data' => [
            'id' => $msg->id
        ]
    ], 201);
}


public function mobileList(Request $request)
{
    $userId = (int) $request->query('user_id');

    if (!$userId) {
        return response()->json([
            'success' => false,
            'message' => 'User ID is required.',
            'data' => []
        ], 422);
    }

    $user = \App\Models\User::find($userId);

    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'User not found.',
            'data' => []
        ], 404);
    }

    if (strtolower($user->role) !== 'healthcare') {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized.',
            'data' => []
        ], 403);
    }

    $donors = \App\Models\Donor::orderBy('name')
        ->get([
            'id',
            'user_id',
            'name',
            'blood_type',
            'contact_number',
            'email',
            'last_donated'
        ])
        ->map(function ($donor) {
            return [
                'id' => $donor->id,
                'donor_id' => $donor->id,
                'name' => $donor->name,
                'blood_type' => $donor->blood_type,
                'contact_number' => $donor->contact_number,
                'email' => $donor->email,
                'last_donated' => $donor->last_donated,
            ];
        })
        ->values();

    return response()->json([
        'success' => true,
        'total_donors' => $donors->count(),
        'data' => $donors
    ]);
}
}
