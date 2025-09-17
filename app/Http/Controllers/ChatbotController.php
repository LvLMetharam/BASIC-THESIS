<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use OpenAI\Laravel\Facades\OpenAI;

class ChatbotController extends Controller
{
    public function ask(Request $request)
    {
        $userMessage = $request->input('message');

        $response = OpenAI::chat()->create([
            'model' => 'gpt-4o-mini',
            'messages' => [
                [
                    'role' => 'system',
                    'content' => 'You are a helpful assistant that only answers questions about blood donation and related health topics.
Always answer concisely, in 1–2 sentences.
Do not provide information unrelated to blood donation.
If the question is unrelated, politely respond: "Sorry, I can only answer blood donation related questions."'
                ],
                [
                    'role' => 'user',
                    'content' => $userMessage
                ],
            ],
            'max_tokens' => 50, // ensures short answers
        ]);

        return response()->json([
            'reply' => $response->choices[0]->message->content,
        ]);
    }
}
