@extends('layouts.app')

@section('title', 'Sessions')

@section('content')

    @php
        $activeSession = isset($session);

        // Values that resources/js/pages/sessions.js needs. Guest sessions have no token.
        $token = $activeSession ? ($session->session_token ?? null) : null;
        $isHost = $token && auth()->check() && auth()->id() === $session->host_id;
    @endphp

    <div
        id="session-data"
        hidden
        data-shared="{{ $token ? 'true' : 'false' }}"
        data-host="{{ $isHost ? 'true' : 'false' }}"
        data-user-id="{{ auth()->id() }}"
        data-share-url="{{ $token ? route('sessions.show', $token) : '' }}"
        data-chat-url="{{ $token ? route('sessions.chat.index', $token) : '' }}"
        data-timer-url="{{ $token ? route('sessions.timer', $token) : '' }}"
        data-timer-start-url="{{ $token ? route('sessions.timer.start', $token) : '' }}"
        data-timer-pause-url="{{ $token ? route('sessions.timer.pause', $token) : '' }}"
        data-timer-settings-url="{{ $token ? route('sessions.timer.settings', $token) : '' }}"
        data-focus-cycle-url="{{ $token ? route('sessions.focus-cycles.store', $token) : '' }}"
    ></div>


    <main class="px-3 py-3 sm:px-6 sm:py-4 lg:px-8 lg:py-4">

        <!-- Panel Backdrop -->
        <div id="panel-backdrop"
            class="fixed inset-0 z-30 hidden bg-black/50">
        </div>
        <!-- Chat Side Panel -->
        <aside id="chat-panel"
            class="fixed left-0 top-0 z-40 flex h-dvh w-[min(90vw,20rem)] max-w-full -translate-x-full flex-col overflow-hidden 
                bg-cosmos-panel shadow-xl transition-transform duration-300"
        >
            <div class="flex items-center justify-between border-b border-cosmos-line px-5 py-4">
                <h2 class="font-semibold">
                    Chat
                </h2>

                <button type="button" id="chat-close" class="rounded-lg px-2 py-1 text-cosmos-muted transition hover:text-white" aria-label="Close chat">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>

            <div class="flex min-h-0 flex-1 flex-col">

                <!-- Messages -->
                <div id="chat-messages" class="min-h-0 flex-1 space-y-4 overflow-y-auto overscroll-contain p-4 sm:p-5">
                    <p class="text-sm opacity-60" id="chat-empty">
                        No messages yet.
                    </p>
                </div>

                <!-- Message Input -->
                <div class="shrink-0 border-t border-white/10 p-3 sm:p-4">
                    <form id="chat-form" class="flex gap-2">
                        @csrf

                        <input id="chat-message-input" type="text" name="message-text" placeholder="Type a message..." 
                                maxlength="1000" autocomplete="off" required class="min-w-0 flex-1 rounded-xl 
                                border field-color px-3 py-2 text-sm outline-none">
                        <button type="submit" id="chat-send" class="rounded-xl btn-primary px-4 py-2 text-sm font-semibold">
                            Send
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Timer Settings Side Panel -->
        <aside id="settings-panel"
            class="fixed right-0 top-0 z-40 h-dvh w-[min(90vw,20rem)] max-w-full translate-x-full overflow-y-auto overscroll-contain bg-cosmos-panel shadow-xl transition-transform duration-300"
        >
            <div class="flex items-center justify-between border-b border-cosmos-line px-5 py-4">
                <h2 class="font-semibold">
                    Timer Settings
                </h2>
                <button type="button" id="settings-close" class="rounded-lg px-2 py-1 text-cosmos-muted transition hover:text-white" aria-label="Close timer settings">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>

            <div class="space-y-5 p-5">
                <div>
                    <label class="text-sm font-medium">
                        Focus Duration
                    </label>

                    <input type="number" id="focus-duration" value="{{ $activeSession ? $session->focus_duration : 25 }}" min="1"
                        class="mt-2 w-full rounded-xl border field-color px-3 py-2"
                    >
                </div>

                <div>
                    <label class="text-sm font-medium">
                        Short Break
                    </label>

                    <input type="number" id="short-break" value="{{ $activeSession ? $session->short_break : 5 }}" min="1"
                        class="mt-2 w-full rounded-xl border field-color px-3 py-2"
                    >
                </div>

                <div>
                    <label class="text-sm font-medium">
                        Long Break
                    </label>

                    <input type="number" id="long-break" value="{{ $activeSession ? $session->long_break : 15 }}" min="1"
                        class="mt-2 w-full rounded-xl border field-color px-3 py-2"
                    >
                </div>

                <label class="flex items-center gap-3 text-sm">
                    <input type="checkbox" id="auto-start-next" class="rounded">
                    <span>Auto-start next session</span>
                </label>

            </div>
            
        <div class="space-y-5 p-5 mb-4">
            <h3 class="text-sm font-semibold">
                Pomodoro Technique
            </h3>

            <p class="text-sm leading-relaxed">
                The Pomodoro Technique is a time management method that
                divides study activities into structured time intervals,
                followed by short breaks. It helps users maintain
                concentration, manage their study time effectively and
                avoid prolonged periods of continuous work.
            </p>

            <div class="flex flex-wrap items-center gap-2 text-xs text-cosmos-lilac">
                <span class="flex items-center gap-1">
                    <i class="fa-solid fa-book-open"></i>
                    Focus
                </span>
                <i class="fa-solid fa-arrow-right "></i>
                <span class="flex items-center gap-1">
                    <i class="fa-solid fa-mug-hot"></i>
                    Short Break
                </span>
                <i class="fa-solid fa-repeat"></i>
            </div>

            <p class="text-xs ">
                Customise the focus and break durations to suit your preferences.
            </p>
        </div>



        </aside>

        <div class="mx-auto w-full">

            <!-- Session Panel -->
            <section class="relative flex min-h-[calc(100dvh-110px)] flex-col on-indigo rounded-3xl bg-cosmos-purple p-4 text-cosmos-text shadow-md sm:p-6 md:p-8">

                <!-- Session Heading -->
                <div class="px-10 py-3 text-center sm:py-4 md:py-5">
                    <h2 class=" text-lg font-bold text-cosmos-text">
                        Session:
                    </h2>

                    <h3 class="mt-2 text-2xl font-semibold text-cosmos-text">
                        {{ $activeSession ? $session->session_title : 'Start a Session' }}
                    </h3>
                </div>


                <!-- Timer -->
                <div class="mt-auto px-2 py-3 text-center sm:py-4 md:py-5">

                    <div id="phase-label" class="mt-2 text-lg font-medium text-cosmos-text">
                        Focus
                    </div>

                    <div id="timer" class="mt-4 text-7xl font-medium tracking-wider text-white sm:text-7xl md:text-8xl lg:text-9xl">
                        {{ $activeSession ? sprintf('%02d:00', $session->focus_duration) : '25:00' }}
                    </div>

                    @if (!$activeSession)
                        <button type = "button" id="open-create-session"
                            class = "mt-5 rounded-xl btn-primary px-8 py-2 font-semibold animate-pulse">
                            Start Session
                        </button>
                    @else
                        <button type = "button"
                            id="start-session"
                            class = "mt-5 rounded-xl btn-primary px-8 py-2 font-semibold">
                            Start Session
                        </button>
                        @if ($activeSession && isset($session->session_token))

                            @if ($session->host_id === auth()->id())
                                {{-- Host: End session for everyone --}}
                                <form action="{{ route('sessions.end', $session->session_token) }}" method="POST">
                                    @csrf

                                    <button type="button"
                                        id="end-session"
                                        class="mt-3 rounded-xl border border-white/20 px-5 py-2 text-sm transition hover:bg-rose-700 hover:text-white">
                                        End Session
                                    </button>
                                </form>

                            @else
                                {{-- Participant: Leave only their own session --}}
                                <form action="{{ route('sessions.leave', $session->session_token) }}" method="POST">
                                    @csrf

                                    <button type="button"
                                        id="leave-session"
                                        class="mt-3 rounded-xl border border-white/20 px-5 py-2 text-sm transition hover:bg-rose-700 hover:text-white">
                                        Leave Session
                                    </button>
                                </form>
                            @endif

                        @else
                            {{-- Guest: End their own session --}}
                            <form action="{{ route('sessions.end', 'guest') }}" method="POST">
                                @csrf

                                <button type="button"
                                    id="end-session"
                                    class="mt-3 rounded-xl border border-white/20 px-5 py-2 text-sm transition hover:bg-rose-700 hover:text-white">
                                    End Session
                                </button>
                            </form>
                        @endif
                    @endif
                </div>

                <!-- Sessions Tools -->

                <!-- Chat -->

                <button type="button" id="chat-toggle"
                    class="absolute left-8 top-8 z-10 text-cosmos-text transition-opacity hover:opacity-70"
                    aria-label="Open Chat"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-10 w-10">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.76c0 1.6.35 3.13.98 4.5L2.25 21.75l4.72-1.1a9.75 9.75 0 1 0-4.72-7.89Z" />
                    </svg>
                </button>

                <!-- Timer Settings -->
                <button type="button" id="settings-toggle"
                    class="absolute right-8 top-8 z-10 text-cosmos-text transition-opacity hover:opacity-70"
                    aria-label="Open Timer Settings"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-10 w-10">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.7 6.3a4.5 4.5 0 0 0-5.8 5.8L3.5 17.5a2.12 2.12 0 0 0 3 3l5.4-5.4a4.5 4.5 0 0 0 5.8-5.8l-3.1 3.1-3-3 3.1-3.1Z"/>
                    </svg>
                </button>

                <div class="mt-auto px-2 py-3 text-center sm:py-4 md:py-5">

                    @if ($activeSession && auth()->check())

                        <button type = "button" id="generate-link"
                            class = "rounded-xl btn-quiet px-6 py-1 font-medium">
                            Generate Shareable Link
                        </button>

                        <!-- Shareable Link Display -->
                        <div id="share-link-container" class="mt-4 hidden">
                            <div class="mx-auto flex max-w-md items-center gap-2 rounded-xl bg-white/10 p-2">
                                <input type="text" id="share-link" readonly
                                    class="w-full bg-transparent px-2 text-sm text-cosmos-text outline-none">
                                <button type="button" id="copy-link"
                                    class="rounded-xl btn-primary px-4 py-2 text-sm font-semibold">
                                    Copy
                                </button>
                            </div>

                            <p id="copy-message" class="mt-2 hidden text-sm text-cosmos-aqua">Link copied!</p>
                        </div>
                    @endif

                    <!-- Session Participants -->
                    <p class="mt-7 text-sm font-medium text-cosmos-text">
                        In This Session:
                    </p>

                    <div id="session-participants" class="flex flex-wrap justify-center gap-6 mt-4">

                        @if ($activeSession)

                            {{-- Host --}}
                            @if (isset($session->host))
                                <div class="flex flex-col items-center gap-2">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-cosmos-indigo font-semibold text-cosmos-text">
                                        {{ strtoupper(substr($session->host->username, 0, 1)) }}
                                    </div>

                                    <span class="text-xs text-cosmos-text">
                                        {{ $session->host->username }}
                                        <span class="opacity-60">(Host)</span>
                                    </span>
                                </div>

                            @else
                                {{-- Guest solo session --}}
                                <div class="flex flex-col items-center gap-2">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-cosmos-indigo font-semibold text-cosmos-text"> Y
                                    </div>

                                    <span class="text-xs text-cosmos-text">You (Guest)</span>
                                </div>
                            @endif

                            {{-- OtherParticipants --}}
                            @foreach ($session->participants ?? [] as $participant)
                                @if ($participant->user)
                                <div class="flex flex-col items-center gap-2">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-cosmos-indigo font-semibold text-cosmos-text">
                                        {{ strtoupper(substr($participant->user->username, 0, 1)) }}
                                    </div>

                                    <span class="text-xs text-cosmos-text">
                                        {{ $participant->user->username }}
                                    </span>
                                </div>
                                @endif
                            @endforeach

                        @endif
                    </div>

                </div>

            </section>
        </div>
    </main>

    <!-- Create Session Modal -->
    @if (!$activeSession)
        <div
            id="create-session-modal"
            class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 px-4 ">
            <div class="w-full max-w-md rounded-2xl bg-cosmos-panel p-6 shadow-2xl">
                <div class="mb-6 flex items-center justify-between">
                    <h2 class="text-xl font-bold">Create Session</h2>
                    <button type="button" id="close-create-session" class="rounded-lg px-2 py-1 text-lg opacity-60 hover:opacity-100">
                        X
                    </button>
                </div>

                <form action="{{ route('sessions.create') }}" method="POST" class="space-y-5">
                    @csrf
                    <!-- Session Title -->
                    <div>
                        <label class="text-sm font-medium">Session Title</label>
                        <input type="text" name="session_title" placeholder="e.g. Database Revision" required maxlength="100"
                            class="mt-2 w-full rounded-xl border field-color px-4 py-3 outline-none"
                        >
                    </div>

                    <!-- Focus Duration -->
                    <div>
                        <label class="text-sm font-medium">Focus Duration (minutes)</label>
                        <input type="number" name="focus_duration" value="25" required min="1"
                            class="mt-2 w-full rounded-xl border field-color px-4 py-3 outline-none"
                        >
                    </div>

                    <!-- Short Break -->
                    <div>
                        <label class="text-sm font-medium">Short Break (minutes)</label>
                        <input type="number" name="short_break" value="5" required min="1"
                            class="mt-2 w-full rounded-xl border field-color px-4 py-3 outline-none"
                        >
                    </div>

                    <!-- Long Break -->
                    <div>
                        <label class="text-sm font-medium">Long Break (minutes)</label>
                        <input type="number" name="long_break" value="15" required min="1"
                            class="mt-2 w-full rounded-xl border field-color px-4 py-3 outline-none"
                        >
                    </div>

                    <button
                        type="submit"
                        class="w-full rounded-xl btn-primary px-4 py-3 font-semibold"
                    >
                        Start Session
                    </button>
                </form>
            </div>
        </div>
    @endif

    <!-- End Session Confirmation Modal -->
    <div id="end-session-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 px-4">

        <div class="w-full max-w-sm rounded-2xl bg-cosmos-panel p-6 shadow-2xl">

            <h2 class="mb-2 text-lg font-bold">End Session?</h2>

            <p class="mb-6 text-sm opacity-70">
                Are you sure you want to end this session?
                Your current session will be closed.
            </p>

            <div class="flex justify-end gap-3">
                <button type="button" id="cancel-end-session"
                    class="rounded-xl btn-quiet px-4 py-2 text-sm font-semibold">
                    Cancel
                </button>
                <button type="button" id="confirm-end-session"
                    class="rounded-xl btn-primary px-4 py-2 text-sm font-semibold">
                    End Session
                </button>
            </div>
        </div>
    </div>
    

    <!-- Leave Session Confirmation Modal -->
    <div id="leave-session-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60">

        <div class="w-full max-w-md rounded-2xl bg-cosmos-panel p-6 shadow-xl">
            <h2 class="text-lg font-semibold text-cosmos-text">Leave Session?</h2>

            <p class="mt-2 text-sm text-cosmos-muted">
                Are you sure you want to leave this session?
                The session will continue for the host and other participants.
            </p>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" id="cancel-leave-session"
                    class="rounded-xl btn-quiet px-5 py-2 text-sm">
                    Cancel
                </button>

                <button type="button" id="confirm-leave-session"
                    class="rounded-xl btn-danger px-5 py-2 text-sm font-semibold">
                    Leave Session
                </button>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    @vite('resources/js/pages/sessions.js')
@endpush
