<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Session;
use App\Models\SessionParticipant;
use App\Models\FocusCycle;
use Illuminate\Support\Str;

class SessionController extends Controller
{
    public function index(Request $request){
        $session = null;
        if ($request->session()->has('guest_session')) {
            $session = (object) $request->session()->get('guest_session');
        }
        return view('sessions', compact('session'));
    }

    public function create(Request $request){

        $validated = $request->validate([
            'session_title' => ['required', 'string', 'max:100'],
            'focus_duration' => ['required', 'integer', 'min:1'],
            'short_break' => ['required', 'integer', 'min:1'],
            'long_break' => ['required', 'integer', 'min:1'],
            ]);

        // Logged-in user
        if (auth()->check()){
            $session = Session::create([
                'host_id' => auth()->id(),
                'session_title' => $validated['session_title'],
                'session_token' => Str::random(50),
                'session_type' => 'Private',
                'focus_duration' => $validated['focus_duration'],
                'short_break' => $validated['short_break'],
                'long_break' => $validated['long_break'],
                'session_status' => 'Active',
                'created_at' => now(),
            ]);

            return redirect('/sessions/' . $session->session_token);
        }
        // Guest user
        $request->session()->put('guest_session', [
            'session_title' => $validated['session_title'],
            'focus_duration' => $validated['focus_duration'],
            'short_break' => $validated['short_break'],
            'long_break' => $validated['long_break'],
            'session_status' => 'Active',
        ]);

        return redirect('/sessions');
    }

    public function show($session_token){
        $session = Session::with(['host', 'participants.user'])
            ->where('session_token', $session_token)
            ->where('session_status', 'Active')
            ->firstOrFail();

        // Check whether the authenticated user is the host
        if (auth()->id() !== $session->host_id) {

            //Add participant if they are not already in the session
            SessionParticipant::firstOrCreate(
                [
                    'session_id' => $session->session_id,
                    'user_id' => auth()->id(),
                ],
                [
                    'joined_at' => now(),
                ]
            );

            //Change session type to Collaborative
            if ($session->session_type === 'Private') {
                $session->update([
                    'session_type' => 'Collaborative',
                ]);
            }
        }

        return view('sessions', compact('session'));
    }

    public function end(Request $request, $session_token){

        //Guest session
        if ( $session_token ==='guest' && $request->session()->has('guest_session')) {

            $request->session()->forget('guest_session');

            return redirect('/sessions')
                ->with('success', 'Session ended succesfully.');
        }

        //Authenticated session
        $session = Session::where('session_token', $session_token)
            ->where('host_id', auth()->id())
            ->where('session_status', 'Active')
            ->firstOrFail();

        $session->update([
            'session_status' => 'Ended',
            'ended_at' => now(),
        ]);

        return redirect('/sessions')
            ->with('success', 'Session ended succesfully.');
    }

    public function recordFocusCycle(Request $request, $session_token)
    {
        $validated = $request->validate([
            'focus_duration' => ['required', 'integer', 'min:1'],
            'cycle_token' => ['required', 'uuid'],
        ]);

        $session = Session::where('session_token', $session_token)
            ->where('session_status', 'Active')
            ->firstOrFail();

        $isHost = $session->host_id === auth()->id();

        $isParticipant = $session->participants()
            ->where('user_id', auth()->id())
            ->exists();

        abort_unless($isHost || $isParticipant, 403);

        // Check whether this cycle has already been recorded
        $focusCycle = FocusCycle::firstOrCreate(
            [
                'cycle_token' => $validated['cycle_token'],
            ],
            [
                'session_id' => $session->session_id,
                'user_id' => auth()->id(),
                'focus_duration' => $validated['focus_duration'],
                'completed_at' => now(),
            ]
        );

        // Ensure the token belongs to this user and session
        if (
            (int) $focusCycle->session_id !== (int) $session->session_id ||
            (int) $focusCycle->user_id !== (int) auth()->id()
        ) {
            abort(409, 'This cycle token has already been used.');
        }

        return response()->json([
            'message' => $focusCycle->wasRecentlyCreated
                ? 'Focus cycle recorded successfully.'
                : 'This focus cycle was already recorded.',
            'cycle_id' => $focusCycle->cycle_id,
        ], $focusCycle->wasRecentlyCreated ? 201 : 200);
    }
}
