<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Chat;
use App\Models\Session;
use App\Models\SessionParticipant;

class ChatController extends Controller
{
    private function getAuthorizedSession($session_token)
    {
        $session = Session::where('session_token', $session_token)
            ->where('session_status', 'Active')
            ->firstOrFail();

        $isHost = auth()->id() === $session->host_id;

        $isParticipant = SessionParticipant::where('session_id', $session->session_id)
            ->where('user_id', auth()->id())
            ->exists();
        
            abort_unless($isHost || $isParticipant, 403);

            return $session;
    }

    //Retrieve session messages
    public function index($session_token)
    {
        $session = $this->getAuthorizedSession($session_token);

        $messages = Chat::with('user')
            ->where('session_id', $session->session_id)
            ->orderBy('sent_at', 'asc')
            ->get()
            ->map(function ($chat) {
                return [
                    'message_id' => $chat->message_id,
                    'user_id' => $chat->user_id,
                    'sender' => $chat->user->username,
                    'message_text' => $chat->message_text,
                    'sent_at' => $chat->sent_at
                        ->copy()
                        ->timezone(auth()->user()->timezone ?: 'Asia/Kuala_Lumpur')
                        ->format('g:i A'),
                ];
            });
        return response()->json($messages);
    }

    //Send a new message
    public function store(Request $request, $session_token)
    {
        $session = $this->getAuthorizedSession($session_token);

        $validated = $request->validate([
            'message_text' => 'required|string|max:1000',
        ]);

        $chat = Chat::create([
            'session_id' => $session->session_id,
            'user_id' => auth()->id(),
            'message_text' => $validated['message_text'],
            'sent_at' => now(),
        ]);

        return response()->json([
            'message_id' => $chat->message_id,
            'user_id' => $chat->user_id,
            'sender' => auth()->user()->username,
            'message_text' => $chat->message_text,
            'sent_at' => $chat->sent_at
                ->copy()
                ->timezone(auth()->user()->timezone ?: 'Asia/Kuala_Lumpur')
                ->format('g:i A'),
        ], 201);
    }
}
