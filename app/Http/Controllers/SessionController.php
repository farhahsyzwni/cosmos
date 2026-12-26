<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Session;
use App\Models\SessionParticipant;
use App\Models\FocusCycle;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;

class SessionController extends Controller
{
    public function index(Request $request)
    {
        $session = null;

        // Logged-in users: retrieve their active database session first
        if (auth()->check()) {
            $userId = auth()->id();

            $session = Session::where('session_status', 'Active')
                ->where(function ($query) use ($userId) {
                    $query->where('host_id', $userId)
                        ->orWhereHas('participants', function ($participantQuery) use ($userId) {
                            $participantQuery->where('user_id', $userId);
                        });
                })
                ->latest('created_at')
                ->first();
        } else {
            // Guests: retrieve their temporary session
            if ($request->session()->has('guest_session')) {
                $session = (object) $request->session()->get('guest_session');
            }
        }

        $activeSession = $session !== null;

        return view('sessions', compact('session', 'activeSession'));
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
    public function leave(Request $request, $session_token)
    {
        $session = Session::where('session_token', $session_token)
            ->where('session_status', 'Active')
            ->firstOrFail();

        // Host cannot leave using the participant leave action
        if ($session->host_id === auth()->id()) {
            abort(403, 'The host cannot leave using this action.');
        }

        // Remove only the authenticated participant
        SessionParticipant::where('session_id', $session->session_id)
            ->where('user_id', auth()->id())
            ->delete();

        return redirect('/sessions')
            ->with('success', 'You have left the session successfully.');
    }

    public function getTimerState(Session $session)
    {
        $cacheKey = 'cosmos_session_timer:' . $session->session_id;

        return Cache::rememberForever($cacheKey, function () use ($session) {
            return [
                'phase' => 'focus',
                'remaining_seconds' => $session->focus_duration * 60,
                'is_running' => false,
                'ends_at' => null,
                'completed_focus_sessions' => 0,
                'auto_start_next' => false,
                'focus_duration' => $session->focus_duration,
                'short_break' => $session->short_break,
                'long_break' => $session->long_break,
            ];
        });
    }

    public function timerState($session_token)
    {
        $session = Session::where('session_token', $session_token)
            ->firstOrFail();

        $isHost = auth()->id() === $session->host_id;

        $isParticipant = SessionParticipant::where('session_id', $session->session_id)
            ->where('user_id', auth()->id())
            ->exists();

        abort_unless($isHost || $isParticipant, 403);

        // Check whether the host has ended the session
        if ($session->session_status === 'Ended') {
            return response()->json([
                'session_status' => 'Ended',
                'message' => 'The host has ended this session.',
            ]);
        } 

        $cacheKey = 'cosmos_session_timer:' . $session->session_id;

        $timerState = Cache::lock($cacheKey . ':lock', 10)->block(5, function () use ($session, $cacheKey) {

            $timerState = $this->getTimerState($session);

            if ($timerState['is_running'] && $timerState['ends_at']) {

                $remainingSeconds = (int) (now()->diffInSeconds(
                    \Carbon\Carbon::parse($timerState['ends_at']),
                    false
                ));

                if ($remainingSeconds <= 0) {

                    $timerState = $this->completeTimerPhase($session, $timerState);

                    if ($timerState['auto_start_next']) {
                        $timerState['ends_at'] = now()
                            ->addSeconds($timerState['remaining_seconds'])
                            ->toISOString();

                        $timerState['is_running'] = true;
                    }

                } else {
                    $timerState['remaining_seconds'] = $remainingSeconds;
                }

                Cache::put($cacheKey, $timerState);
            }

            return $timerState;
        });

        $timerState['session_status'] = 'Active';

        $session->load(['host', 'participants.user']);

        $participants = [];

        if ($session->host) {
            $participants[] = [
                'username' => $session->host->username,
                'is_host' => true,
            ];
        }

        foreach ($session->participants as $participant) {
            if($participant->user) {
                $participants[] = [
                    'username' => $participant->user->username,
                    'is_host' => false,
                ];
            }
        }

        $timerState['participants'] = $participants;

        return response()->json($timerState);
    }

    public function startTimer($session_token)
    {
        $session = Session::where('session_token', $session_token)
            ->where('session_status', 'Active')
            ->where('host_id', auth()->id())
            ->firstOrFail();
        
        $cacheKey = 'cosmos_session_timer:' . $session->session_id;
        $timerState = $this->getTimerState($session);

        if (!$timerState['is_running']) {
            $timerState['ends_at'] = now()
                ->addSeconds($timerState['remaining_seconds'])
                ->toISOString();

            $timerState['is_running'] = true;
            Cache::put($cacheKey, $timerState);
        }
        return response()->json($timerState);
    }

    public function pauseTimer($session_token)
    {
        $session = Session::where('session_token', $session_token)
            ->where('session_status', 'Active')
            ->where('host_id', auth()->id())
            ->firstOrFail();

        $cacheKey = 'cosmos_session_timer:' . $session->session_id;

        $timerState = Cache::lock($cacheKey . ':lock', 10)->block(5, function () use ($session, $cacheKey) {

            $timerState = $this->getTimerState($session);

            if ($timerState['is_running'] && $timerState['ends_at']) {

                $remainingSeconds = (int) ceil(
                    now()->diffInSeconds(
                    \Carbon\Carbon::parse($timerState['ends_at']),
                    false
                    )
                );

                if ($remainingSeconds <= 0) {

                    // Timer has already expired; advance to the next phase
                    $timerState = $this->completeTimerPhase($session, $timerState);

                    if ($timerState['auto_start_next']) {
                        $timerState['ends_at'] = now()
                            ->addSeconds($timerState['remaining_seconds'])
                            ->toISOString();

                        $timerState['is_running'] = true;
                    }

                } else {
                    $timerState['remaining_seconds'] = $remainingSeconds;
                    $timerState['is_running'] = false;
                    $timerState['ends_at'] = null;
                }

                Cache::put($cacheKey, $timerState);
            }

            return $timerState;
        });

        return response()->json($timerState);
    }

    public function updateTimerSettings(Request $request, $session_token)
    {
        $session = Session::where('session_token', $session_token)
            ->where('session_status', 'Active')
            ->where('host_id', auth()->id())
            ->firstOrFail();

        $validated = $request->validate([
            'focus_duration' => ['required', 'integer', 'min:1'],
            'short_break' => ['required', 'integer', 'min:1'],
            'long_break' => ['required', 'integer', 'min:1'],
            'auto_start_next' => ['required', 'boolean'],
        ]);

        $cacheKey = 'cosmos_session_timer:' . $session->session_id;
        $timerState = $this->getTimerState($session);

        //Settings can only be changed while the timer is paused
        abort_if($timerState['is_running'], 422, 'Pause the timer before changing settings.');

        //Update the existing session duration fields
        $session->update([
            'focus_duration' => $validated['focus_duration'],
            'short_break' => $validated['short_break'],
            'long_break' => $validated['long_break'],
        ]);

        //Update the shareed timer settings
        $timerState['focus_duration'] = $validated['focus_duration'];
        $timerState['short_break'] = $validated['short_break'];
        $timerState['long_break'] = $validated['long_break'];
        $timerState['auto_start_next'] = $validated['auto_start_next'];

        //Update remaining time for the current phase
        if ($timerState['phase'] === 'focus') {
            $timerState['remaining_seconds'] = $validated['focus_duration'] * 60;
        } elseif ($timerState['phase'] === 'short-break') {
            $timerState['remaining_seconds'] = $validated['short_break'] * 60;
        } else {
            $timerState['remaining_seconds'] = $validated['long_break'] * 60;
        }

        Cache::put($cacheKey, $timerState);

        return response()->json($timerState);
    }

    private function completeTimerPhase(Session $session, array $timerState)
    {
        if ($timerState['phase'] === 'focus') {
            $timerState['completed_focus_sessions']++;

            if ($timerState['completed_focus_sessions'] % 4 === 0) {
                $timerState['phase'] = 'long-break';
                $timerState['remaining_seconds'] = $timerState['long_break'] * 60;
            }else {
                $timerState['phase'] ='short-break';
                $timerState['remaining_seconds'] = $timerState['short_break'] * 60;
            }
        } else {
            $timerState['phase'] = 'focus';
            $timerState['remaining_seconds'] = $timerState['focus_duration'] * 60;
        }
        $timerState['ends_at'] = null;
        $timerState['is_running'] = false;

        return $timerState;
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
