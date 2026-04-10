<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\User;

class MessageController extends Controller
{
    // ========================
    // CONTACT FORM
    // ========================
    public function contactForm()
    {
        return view('contact');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string',
        ]);

        Message::create($request->only('name', 'email', 'message'));

        return redirect()->back()->with('success', 'Your message has been sent successfully!');
    }

    // ========================
    // HEALTHCARE WEB INBOX
    // ========================
    public function inbox()
    {
        // 👉 donor name na agad lalabas dito
        $messages = Message::with('replies')->latest()->get();

        return view('healthcare.inbox', compact('messages'));
    }

    public function reply(Request $request, $id)
    {
        $request->validate([
            'reply' => 'required|string|max:1000',
        ]);

        $message = Message::findOrFail($id);

        $message->replies()->create([
            'reply' => $request->reply,
            'sender_type' => 'healthcare',
            'sender_id' => auth()->id(),
            'healthcare_id' => auth()->id(),
        ]);

        return back()->with('success', 'Reply sent successfully!');
    }

    // ========================
    // DONOR WEB INBOX
    // ========================
    public function userInbox()
    {
        $user = auth()->user();

        $messages = Message::with('replies')
            ->where('email', $user->email)
            ->latest()
            ->get();

        return view('donor.inbox', compact('messages'));
    }

    public function donorReply(Request $request, $id)
    {
        $request->validate([
            'reply' => 'required|string|max:1000',
        ]);

        $message = Message::where('id', $id)
            ->where('email', auth()->user()->email)
            ->firstOrFail();

        $message->replies()->create([
            'reply' => $request->reply,
            'sender_type' => 'donor',
            'sender_id' => auth()->id(),
        ]);

        return back()->with('success', 'Your reply has been sent!');
    }

    // ========================
    // ANDROID API (HEALTHCARE)
    // ========================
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

        if (!$user || strtolower($user->role) !== 'healthcare') {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized.',
            ], 403);
        }

        $messages = Message::withCount('replies')
            ->latest()
            ->get();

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

        if (!$user || strtolower($user->role) !== 'healthcare') {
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

        return response()->json([
            'success' => true,
            'data' => $message,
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
}