@extends('layouts.app')

@section('title', 'Sessions')

@section('content')

    @php
        $activeSession = isset($session);
    @endphp


    <main class="px-3 py-3 sm:px-6 sm:py-4 lg:px-8 lg:py-4">

        <!-- Panel Backdrop -->
        <div id="panel-backdrop"
            class="fixed inset-0 z-30 hidden bg-black/50">
        </div>
        <!-- Chat Side Panel -->
        <aside id="chat-panel"
            class="fixed left-0 top-0 z-40 flex h-dvh w-[min(90vw,20rem)] max-w-full -translate-x-full flex-col overflow-hidden 
                bg-cosmos-bg shadow-xl transition-transform duration-300"
        >
            <div class="flex items-center justify-between border-b border-white/10 px-5 py-4">
                <h2 class="font-semibold">
                    Chat
                </h2>

                <button type="button" id="chat-close" class="rounded-lg px-2 py-1 text-cosmos-muted transition hover:text-white"aria-label="Close chat">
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
                                border border-white/10 bg-white/5 px-3 py-2 text-sm outline-none">
                        <button type="submit" id="chat-send"class="rounded-xl bg-cosmos-purple px-4 py-2 text-white text-sm font-semibold hover:opacity-90">
                            Send
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Timer Settings Side Panel -->
        <aside id="settings-panel"
            class="fixed right-0 top-0 z-40 h-dvh w-[min(90vw,20rem)] max-w-full translate-x-full overflow-y-auto overscroll-contain bg-cosmos-bg shadow-xl transition-transform duration-300"
        >
            <div class="flex items-center justify-between border-b border-white/10 px-5 py-4">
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
                        class="mt-2 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2"
                    >
                </div>

                <div>
                    <label class="text-sm font-medium">
                        Short Break
                    </label>

                    <input type="number" id="short-break" value="{{ $activeSession ? $session->short_break : 5 }}" min="1"
                        class="mt-2 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2"
                    >
                </div>

                <div>
                    <label class="text-sm font-medium">
                        Long Break
                    </label>

                    <input type="number" id="long-break" value="{{ $activeSession ? $session->long_break : 15 }}" min="1"
                        class="mt-2 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2"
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

            <div class="flex flex-wrap items-center gap-2 text-xs text-purple-700">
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
            <section class="relative flex min-h-[calc(100dvh-110px)] flex-col rounded-3xl bg-cosmos-purple p-4 text-gray-900 shadow-md sm:p-6 md:p-8">

                <!-- Session Heading -->
                <div class="px-10 py-3 text-center sm:py-4 md:py-5">
                    <h2 class=" text-lg font-bold text-white">
                        Session:
                    </h2>

                    <h3 class="mt-2 text-2xl font-semibold text-white">
                        {{ $activeSession ? $session->session_title : 'Start a Session' }}
                    </h3>
                </div>


                <!-- Timer -->
                <div class="mt-auto px-2 py-3 text-center sm:py-4 md:py-5">

                    <div id="phase-label" class="mt-2 text-lg font-medium text-white">
                        Focus
                    </div>

                    <div id="timer" class="mt-4 text-7xl font-medium tracking-wider text-white sm:text-7xl md:text-8xl lg:text-9xl  ">
                        {{ $activeSession ? sprintf('%02d:00', $session->focus_duration) : '25:00' }}
                    </div>

                    @if (!$activeSession)
                        <button type = "button" id="open-create-session"
                            class = "mt-5 rounded-xl bg-violet-300/50 px-8 py-2 font-semibold animate-pulse text-white hover:bg-cosmos-blue hover:text-cosmos-deep">
                            Start Session
                        </button>
                    @else
                        <button type = "button"
                            id="start-session"
                            class = "mt-5 rounded-xl bg-violet-300/50 px-8 py-2 font-semibold text-white hover:bg-cosmos-blue hover:text-cosmos-deep">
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
                    class="absolute left-8 top-8 z-10 text-white transition-opacity hover:opacity-70"
                    aria-label="Open Chat"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-10 w-10">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.76c0 1.6.35 3.13.98 4.5L2.25 21.75l4.72-1.1a9.75 9.75 0 1 0-4.72-7.89Z" />
                    </svg>
                </button>

                <!-- Timer Settings -->
                <button type="button" id="settings-toggle"
                    class="absolute right-8 top-8 z-10 text-white transition-opacity hover:opacity-70"
                    aria-label="Open Timer Settings"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-10 w-10">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.7 6.3a4.5 4.5 0 0 0-5.8 5.8L3.5 17.5a2.12 2.12 0 0 0 3 3l5.4-5.4a4.5 4.5 0 0 0 5.8-5.8l-3.1 3.1-3-3 3.1-3.1Z"/>
                    </svg>
                </button>

                <!-- Shareable Link -->
                <div class="mt-auto px-2 py-3 text-center sm:py-4 md:py-5">

                    @if ($activeSession && auth()->check())

                        <button type = "button" id="generate-link"
                            class = "rounded-xl border border-gray-300/20 px-6 py-1 font-medium text-white hover:bg-cosmos-blue hover:text-cosmos-deep">
                            Generate Shareable Link
                        </button>

                        <!-- Shareable Link Display -->
                        <div id="share-link-container" class="mt-4 hidden">
                            <div class="mx-auto flex w-full max-w-md items-center gap-2 rounded-xl bg-white/10 p-2">
                                <input type="text" id="share-link" readonly
                                    class="w-full bg-transparent px-2 text-sm text-white outline-none">
                                <button type="button" id="copy-link"
                                    class="rounded-xl bg-cosmos-purple px-4 py-2 text-sm font-semibold text-white hover:opacity-90">
                                    Copy
                                </button>
                            </div>

                            <p id="copy-message" class="mt-2 hidden text-sm text-green-300">Link copied!</p>
                        </div>
                    @endif

                    <!-- Session Participants -->
                    <p class="mt-7 text-sm font-medium text-white">
                        In This Session:
                    </p>

                    <div id="session-participants" class="flex flex-wrap justify-center gap-6 mt-4">

                        @if ($activeSession)

                            {{-- Host --}}
                            @if (isset($session->host))
                                <div class="flex flex-col items-center gap-2">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-cosmos-aqua/70 font-semibold text-white">
                                        {{ strtoupper(substr($session->host->username, 0, 1)) }}
                                    </div>

                                    <span class="text-xs text-white">
                                        {{ $session->host->username }}
                                        <span class="opacity-60">(Host)</span>
                                    </span>
                                </div>

                            @else
                                {{-- Guest solo session --}}
                                <div class="flex flex-col items-center gap-2">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-cosmos-aqua/50 font-semibold text-white"> Y
                                    </div>

                                    <span class="text-xs text-white">You (Guest)</span>
                                </div>
                            @endif

                            {{-- OtherParticipants --}}
                            @foreach ($session->participants ?? [] as $participant)
                                @if ($participant->user)
                                <div class="flex flex-col items-center gap-2">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-cosmos-aqua/50 font-semibold text-white">
                                        {{ strtoupper(substr($participant->user->username, 0, 1)) }}
                                    </div>

                                    <span class="text-xs text-white">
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
            <div class="w-full max-w-md rounded-2xl bg-cosmos-bg p-6 shadow-2xl">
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
                            class="mt-2 w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 outline-none focus:border-white/30"
                        >
                    </div>

                    <!-- Focus Duration -->
                    <div>
                        <label class="text-sm font-medium">Focus Duration (minutes)</label>
                        <input type="number" name="focus_duration" value="25" required min="1"
                            class="mt-2 w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 outline-none focus:border-white/30"
                        >
                    </div>

                    <!-- Short Break -->
                    <div>
                        <label class="text-sm font-medium">Short Break (minutes)</label>
                        <input type="number" name="short_break" value="5" required min="1"
                            class="mt-2 w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 outline-none focus:border-white/30"
                        >
                    </div>

                    <!-- Long Break -->
                    <div>
                        <label class="text-sm font-medium">Long Break (minutes)</label>
                        <input type="number" name="long_break" value="15" required min="1"
                            class="mt-2 w-full rounded-xl border border-white/10 bg-white/5 px-4 py-3 outline-none focus:border-white/30"
                        >
                    </div>

                    <button
                        type="submit"
                        class="w-full rounded-xl bg-cosmos-purple px-4 py-3 text-white font-semibold hover:bg-violet-700"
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

        <div class="w-full max-w-sm rounded-2xl bg-cosmos-bg p-6 shadow-2xl">

            <h2 class="mb-2 text-lg font-bold">End Session?</h2>

            <p class="mb-6 text-sm opacity-70">
                Are you sure you want to end this session?
                Your current session will be closed.
            </p>

            <div class="flex justify-end gap-3">
                <button type="button" id="cancel-end-session"
                    class="rounded-xl border border-white/20 px-4 py-2 text-sm font-semibold text-white hover:bg-white/10">
                    Cancel
                </button>
                <button type="button" id="confirm-end-session"
                    class="rounded-xl bg-cosmos-purple px-4 py-2 text-sm font-semibold text-white hover:opacity-90">
                    End Session
                </button>
            </div>
        </div>
    </div>
    

    <!-- Leave Session Confirmation Modal -->
    <div id="leave-session-modal"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60">

        <div class="w-full max-w-md rounded-2xl bg-gray-900 p-6 shadow-xl">
            <h2 class="text-lg font-semibold text-white">Leave Session?</h2>

            <p class="mt-2 text-sm text-gray-300">
                Are you sure you want to leave this session?
                The session will continue for the host and other participants.
            </p>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" id="cancel-leave-session"
                    class="rounded-xl border border-white/20 px-5 py-2 text-sm text-white hover:bg-white/10">
                    Cancel
                </button>

                <button type="button" id="confirm-leave-session"
                    class="rounded-xl bg-red-500 px-5 py-2 text-sm font-semibold text-white hover:bg-red-600">
                    Leave Session
                </button>
            </div>
        </div>
    </div>

    <script>
        const createSessionModal = document.getElementById('create-session-modal');
        const openCreateSession = document.getElementById('open-create-session');
        const closeCreateSession = document.getElementById('close-create-session');

        if (openCreateSession && createSessionModal) {
            openCreateSession.addEventListener('click', () => {
                createSessionModal.classList.remove('hidden');
                createSessionModal.classList.add('flex');
            });
        }

        if (closeCreateSession && createSessionModal) {
            closeCreateSession.addEventListener('click', () => {
                createSessionModal.classList.add('hidden');
                createSessionModal.classList.remove('flex');
            });
        }

        // Side Panels
        const chatPanel = document.getElementById('chat-panel');
        const chatToggle = document.getElementById('chat-toggle');
        const chatClose = document.getElementById('chat-close');

        const settingsPanel = document.getElementById('settings-panel');
        const settingsToggle = document.getElementById('settings-toggle');
        const settingsClose = document.getElementById('settings-close');

        const panelBackdrop = document.getElementById('panel-backdrop');

        function closePanels() {
            chatPanel.classList.add('-translate-x-full');
            settingsPanel.classList.add('translate-x-full');
            panelBackdrop.classList.add('hidden');
        }

        // Open Chat
        if (chatToggle && chatPanel) {
            chatToggle.addEventListener('click', () => {
                const isOpen = !chatPanel.classList.contains('-translate-x-full');

                closePanels();

                if (!isOpen) {
                    chatPanel.classList.remove('-translate-x-full');
                    panelBackdrop.classList.remove('hidden');
                    loadChatMessages();
                }
            });
        }

        // Close Chat
        if (chatClose) {
            chatClose.addEventListener('click', closePanels);
        }

        // Open Timer Settings
        if (settingsToggle && settingsPanel) {
            settingsToggle.addEventListener('click', () => {
                const isOpen = !settingsPanel.classList.contains('translate-x-full');

                closePanels();

                if (!isOpen) {
                    settingsPanel.classList.remove('translate-x-full');
                    panelBackdrop.classList.remove('hidden');
                }
            });
        }

        // Close Timer Settings
        if (settingsClose) {
            settingsClose.addEventListener('click', closePanels);
        }

        // Close when clicking outside
        if (panelBackdrop) {
            panelBackdrop.addEventListener('click', closePanels);
        }

        //Chat functionality
        const isSharedSession = @json($activeSession && isset($session->session_token));

        const chatMessages = document.getElementById('chat-messages');
        const chatForm = document.getElementById('chat-form');
        const chatInput = document.getElementById('chat-message-input');

        const chatIndexUrl = @json($activeSession && isset($session->session_token)
                ? route('sessions.chat.index', $session->session_token): null);

        const chatStoreUrl = @json($activeSession && isset($session->session_token)
                ? route('sessions.chat.store', $session->session_token): null);

        const currentUserId = @json(auth()->id());

        let chatPollingInterval = null;

        function displayChatMessages(messages) {
            if (!chatMessages) return;

            chatMessages.innerHTML = '';

            if (messages.length === 0) {
                chatMessages.innerHTML = '<p class="text-sm opacity-60">No messages yet.</p>';
                return;
            }
            messages.forEach(message => {
                const isMine = Number(message.user_id) === Number(currentUserId);

                const messageWrapper = document.createElement('div');
                messageWrapper.className = `flex ${isMine ? 'justify-end' : 'justify-start'}`;

                const messageBubble = document.createElement('div');
                messageBubble.className = `max-w-[85%] rounded-xl px-3 py-2 ${ isMine ? 'bg-cosmos-purple text-white' : 'bg-white/10'}`;

                const sender = document.createElement('p');
                sender.className = 'mb-1 text-xs font-semibold opacity-70';
                sender.textContent = isMine ? 'You' : message.sender;

                const text = document.createElement('p');
                text.className = 'breal-words text-sm';
                text.textContent = message.message_text;

                const time = document.createElement('p');
                time.className = 'mt-1 text-right text-[10px] opacity-60';
                time.textContent = message.sent_at;

                messageBubble.append(sender, text, time);
                messageWrapper.appendChild(messageBubble);
                chatMessages.appendChild(messageWrapper);
            });

            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        async function loadChatMessages() {
            if (!isSharedSession || !chatIndexUrl) return;

            try {
                const response = await fetch(chatIndexUrl, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) throw new Error('Unable to load messages.');

                const messages = await response.json();
                displayChatMessages(messages);
            } catch (error) {
                console.error('Chat loading error:', error);
            }
        }

        //Send message
        if (chatForm) {
            chatForm.addEventListener('submit', async (event) => {
                event.preventDefault();

                const message = chatInput.value.trim();

                if (!message || !isSharedSession || !chatStoreUrl) return;

                const sendButton = document.getElementById('chat-send');
                sendButton.disabled = true;

                try {
                    const response = await fetch(chatStoreUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            message_text: message
                        })
                    });
                    if (!response.ok) {
                        throw new Error('Unable to send message.');
                    }

                    chatInput.value = '';
                    await loadChatMessages();
                } catch (error) {
                    console.error('Chat sending error:', error);
                    alert(error.message);
                } finally {
                    sendButton.disabled = false;
                }
            });
        }

        //Automatically refresh messages every 3 seconds
        if (isSharedSession) {
            loadChatMessages();
            chatPollingInterval = setInterval(loadChatMessages, 3000);
        }
       
        // Pomodoro Timer Logic
        const timerDisplay = document.getElementById('timer');
        const startButton = document.getElementById('start-session');
        const phaseLabel = document.getElementById('phase-label');

        const focusInput = document.getElementById('focus-duration');
        const shortBreakInput = document.getElementById('short-break');
        const longBreakInput = document.getElementById('long-break');
        const autoStartNextInput = document.getElementById('auto-start-next');

        //Determine the current session type
        const isHost = @json($activeSession && isset($session->host_id) && auth()->check() && auth()->id() === $session->host_id);

        //Timer endpoints
        const timerStateUrl = @json($activeSession && isset($session->session_token) ? route('sessions.timer', $session->session_token) : null);
        const timerStartUrl = @json($activeSession && isset($session->session_token) ? route('sessions.timer.start', $session->session_token) : null);
        const timerPauseUrl = @json($activeSession && isset($session->session_token) ? route('sessions.timer.pause', $session->session_token) : null);
        const timerSettingsUrl = @json($activeSession && isset($session->session_token) ? route('sessions.timer.settings', $session->session_token) : null);

        const focusCycleUrl = @json($activeSession && isset($session->session_token) ? route('sessions.focus-cycles.store', $session->session_token) : null);

        const csrfToken = 
            document.querySelector('meta[name="csrf-token"]')?.content || 
            document.querySelector('input[name="_token"]')?.value;

        let pendingCycleToken = null;
        let focusCycleQueue = Promise.resolve();

        let lastRecordedFocusCount = null;

        let focusDuration = Number(focusInput?.value || 25);
        let shortBreakDuration = Number(shortBreakInput?.value || 5);
        let longBreakDuration = Number(longBreakInput?.value || 15);
        let autoStartNext = autoStartNextInput?.checked || false;

        let currentPhase = 'focus';
        let remainingSeconds = focusDuration * 60;
        let completedFocusSessions = 0;
        let isRunning = false;
        let timerInterval = null;
        let pollInterval = null;
        let sharedTimerState = null;

        let sharedCountdownInterval = null;
        let sessionEnded = false;

        //Display timer
        function updateTimerDisplay() {
            if (!timerDisplay) return;
            const minutes = Math.floor(remainingSeconds / 60);
            const seconds = remainingSeconds % 60;
            timerDisplay.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        }

        //Display current phase
        function updatePhaseDisplay() {
            if (!phaseLabel) return;

            if (currentPhase === 'focus') {
                phaseLabel.textContent = 'Focus Time!';
            } else if (currentPhase === 'short-break') {
                phaseLabel.textContent = 'Short Break';
            } else {
                phaseLabel.textContent = 'Long Break';
            }
        }

        //Update button and settings permissions
        function updateControls() {
            if (startButton) {
                if (isSharedSession && !isHost) {
                    startButton.disabled = true;
                    startButton.textContent = 'Host Controls Timer';
                } else {
                    startButton.disabled = false;
                    if (isRunning) {
                        startButton.textContent = 'Pause';
                    } else if(currentPhase === 'focus'){
                        startButton.textContent =  'Start Focus';
                    } else {
                        startButton.textContent = 'Start Break';
                    }
                }
            }

            const settingsDisabled = (isSharedSession && !isHost) || (isSharedSession && isRunning);
            [focusInput, shortBreakInput, longBreakInput, autoStartNextInput].forEach(input => {
                if (input) {
                    input.disabled = settingsDisabled;
                }
            });
        }

        //Apply server timer state
        function applySharedTimerState(state) {
            sharedTimerState = state;

            currentPhase = state.phase;
            isRunning = state.is_running;

            const currentFocusCount = Number(state.completed_focus_sessions);

            if (lastRecordedFocusCount === null){
                // Establish the initial count without recording old cycles
                lastRecordedFocusCount = currentFocusCount;
            } else if (currentFocusCount > lastRecordedFocusCount) {
                const newCycles = currentFocusCount - lastRecordedFocusCount;
                lastRecordedFocusCount = currentFocusCount;

                // Record each newly completed focus cycle
                for (let i=0; i < newCycles; i++) {
                    queueFocusRecording(Number(state.focus_duration));
                }
            }

            completedFocusSessions = currentFocusCount;

            focusDuration = Number(state.focus_duration);
            shortBreakDuration = Number(state.short_break);
            longBreakDuration = Number(state.long_break);
            autoStartNext = state.auto_start_next;

            //Update settings shown to participants
            if (focusInput && document.activeElement !== focusInput) {
                focusInput.value = focusDuration;
            }
            if (shortBreakInput && document.activeElement !== shortBreakInput) {
                shortBreakInput.value = shortBreakDuration;
            }
            if (longBreakInput && document.activeElement !== longBreakInput) {
                longBreakInput.value = longBreakDuration;
            }
            if (autoStartNextInput) {
                autoStartNextInput.checked = autoStartNext;
            }

            //Calculate remaining time from the shared end timestamp
            if (state.is_running && state.ends_at) {
                remainingSeconds = Math.max(0, Math.ceil((new Date(state.ends_at).getTime() - Date.now()) / 1000));
            } else {
                remainingSeconds = Number(state.remaining_seconds);
            }

            updateTimerDisplay();
            updatePhaseDisplay();
            updateControls();
            startSharedCountdown();
        }

        function startSharedCountdown() {
            if (sharedCountdownInterval) {
                clearInterval(sharedCountdownInterval);
            }

            sharedCountdownInterval = setInterval(() => {
                if (!sharedTimerState?.is_running || !sharedTimerState.ends_at) {
                    return;
                }
                remainingSeconds = Math.max(
                    0, Math.ceil((new Date(sharedTimerState.ends_at).getTime() - Date.now()) / 1000)
                );
                updateTimerDisplay();
            }, 200);
        }

        //Send request to Laravel
        async function sendTimerRequest(url, method = 'POST', data = null) {
            const response = await fetch(url, {
                method,
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                credentials: 'same-origin',
                body: data ? JSON.stringify(data) : null,
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || 'Unable to update timer.');
            }
            return result;
        }

        async function recordFocusCycle(duration) {
            // Guest sessions are not stored in the database
            if (!focusCycleUrl) return true;

            // Reuse the token if this cycle is being retried
            if (!pendingCycleToken) {
                pendingCycleToken = crypto.randomUUID();
            }

            try {
                const response = await fetch(focusCycleUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({
                        focus_duration: duration,
                        cycle_token: pendingCycleToken,
                    }),
                });


                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || 'Failed to record focus cycle.');
                }

            console.log(result.message);

            // Clear the token only after successful confirmation
            pendingCycleToken = null;

            return true;

            } catch (error) {
                console.error('Focus cycle recording error:', error);
                alert('Your focus cycle could not be saved. Please try again.');

                return false;
            }
        }

        function queueFocusRecording(duration) {
            focusCycleQueue = focusCycleQueue.then(() => recordFocusCycle(duration));
            return focusCycleQueue;
        }

        //Retrieve shared timer state
        async function fetchSharedTimerState() {
            try {
                const response = await fetch(timerStateUrl, {
                    headers: {
                        'Accept': 'application/json',
                    },
                    credentials: 'same-origin',
                });

                if (!response.ok) {
                    throw new Error('Unable to retrieve timer state.');
                }

                const state = await response.json();

                if (state.participants) {
                    updateSessionParticipants(state.participants);
                }

                //Check whether the host has ended the session
                if (state.session_status === 'Ended') {
                    if (sessionEnded) return;

                    sessionEnded = true;

                    clearInterval(sharedCountdownInterval);
                    clearInterval(pollInterval);
                    clearInterval(chatPollingInterval);

                    alert(state.message || 'The host has ended this session.');

                    window.location.href = '/sessions';
                    return;
                }
                applySharedTimerState(state);
            } catch (error) {
                console.error('Timer synchronization error:', error);
            }
        }

        //Host statrts or pauses the shared timer
        async function toggleSharedTimer() {
            if (!isHost || !sharedTimerState) return;

            const url = sharedTimerState.is_running ? timerPauseUrl : timerStartUrl;
            try {
                const state = await sendTimerRequest(url);
                applySharedTimerState(state);
            } catch (error) {
                alert(error.message);
            }
        }

        //Host updates shared timer settings
        async function saveSharedSettings() {
            if (!isHost || isRunning) return;

            const settings = {
                focus_duration: Number(focusInput.value),
                short_break: Number(shortBreakInput.value),
                long_break: Number(longBreakInput.value),
                auto_start_next: autoStartNextInput.checked
            };

            if (
                settings.focus_duration < 1 ||
                settings.short_break < 1 ||
                settings.long_break < 1
            ) {
                alert('All timer durations must be at least 1 minute.');
                return;
            }

            try {
                const state = await sendTimerRequest(timerSettingsUrl, 'POST', settings);
                applySharedTimerState(state);
            } catch (error) {
                alert(error.message);
                await fetchSharedTimerState();
            }
        }

        //Guest solo timer:move to the next phase locally
        function setNextLocalPhase() {
            if (currentPhase === 'focus') {
                completedFocusSessions++;

                if (completedFocusSessions % 4 === 0) {
                    currentPhase = 'long-break';
                    remainingSeconds = longBreakDuration * 60;
                } else {
                    currentPhase = 'short-break';
                    remainingSeconds = shortBreakDuration * 60;
                }
            } else {
                currentPhase = 'focus';
                activeFocusDuration = focusDuration;
                remainingSeconds = focusDuration * 60;
            }
            updateTimerDisplay();
            updatePhaseDisplay();

            if (autoStartNext) {
                startLocalTimer();
            } else {
                isRunning = false;
                updateControls();
            }
        }

        // Guest solo timer: start
        function startLocalTimer() {
            if (isRunning) return;

            isRunning = true;
            updateControls();

            timerInterval = setInterval(() => {
                if (remainingSeconds > 0) {
                    remainingSeconds--;
                    updateTimerDisplay();
                } else {
                    clearInterval(timerInterval);
                    timerInterval = null;
                    isRunning = false;

                    setNextLocalPhase();
                }
            }, 1000);
        }

        // Guest solo timer: pause
        function pauseLocalTimer() {
            clearInterval(timerInterval);
            timerInterval = null;
            isRunning = false;
            updateControls();
        }

        // Guest solo timer: update settings
        function updateLocalSettings() {
            focusDuration = Number(focusInput.value);
            shortBreakDuration = Number(shortBreakInput.value);
            longBreakDuration = Number(longBreakInput.value);
            autoStartNext = autoStartNextInput.checked;

            if (!isRunning) {
                if (currentPhase === 'focus') {
                    remainingSeconds = focusDuration * 60;
                } else if (currentPhase === 'short-break') {
                    remainingSeconds = shortBreakDuration * 60;
                } else {
                    remainingSeconds = longBreakDuration * 60;
                }

                updateTimerDisplay();
            }
        }

        // Initialise timer
        if (timerDisplay && startButton && focusInput && shortBreakInput &&
            longBreakInput && autoStartNextInput) {

            if (isSharedSession) {
                // Collaborative or authenticated solo session
                startButton.addEventListener('click', toggleSharedTimer);

                // Only the host can save settings
                if (isHost) {
                    [focusInput, shortBreakInput, longBreakInput, autoStartNextInput]
                        .forEach(input => {
                            input.addEventListener('change', saveSharedSettings);
                        });
                }

                // Retrieve initial state and poll for updates
                fetchSharedTimerState();
                pollInterval = setInterval(fetchSharedTimerState, 1000);

            } else {
                // Guest solo session
                [focusInput, shortBreakInput, longBreakInput, autoStartNextInput]
                    .forEach(input => {
                        input.addEventListener('change', updateLocalSettings);
                    });

                startButton.addEventListener('click', () => {
                    if (isRunning) {
                        pauseLocalTimer();
                    } else {
                        startLocalTimer();
                    }
                });

                updateTimerDisplay();
                updatePhaseDisplay();
                updateControls();
            }
        }

        function updateSessionParticipants(participants) {
            const container = document.getElementById('session-participants');

            if (!container) return;

            container.innerHTML = '';

            participants.forEach(participant => {
                const wrapper = document.createElement('div');
                wrapper.className = 'flex flex-col items-center gap-2';

                const avatar = document.createElement('div');
                avatar.className = 'flex h-10 w-10 items-center justify-center rounded-full bg-cosmos-aqua/50 font-semibold text-white';
                avatar.textContent = participant.username.charAt(0).toUpperCase();

                const name = document.createElement('span');
                name.className = 'text-xs text-white';
                name.textContent = participant.username + (participant.is_host ? ' (Host)' : '');

                wrapper.append(avatar, name);
                container.appendChild(wrapper);
            });
        }

        // End Session Confirmation Modal
        const endSessionModal = document.getElementById('end-session-modal');
        const endSessionButton = document.getElementById('end-session');
        const cancelEndSession = document.getElementById('cancel-end-session');
        const confirmEndSession = document.getElementById('confirm-end-session');
        const endSessionForm = endSessionButton?.closest('form');

        if (endSessionButton && endSessionModal) {
            endSessionButton.addEventListener('click', () => {
                endSessionModal.classList.remove('hidden');
                endSessionModal.classList.add('flex');
            });
        }

        if (cancelEndSession){
            cancelEndSession.addEventListener('click', () => {
                endSessionModal.classList.add('hidden');
                endSessionModal.classList.remove('flex');
            });
        }

        if (confirmEndSession && endSessionForm) {
            confirmEndSession.addEventListener('click', () => {
                endSessionForm.submit();
            });
        }

        // Leave Session Confirmation Modal
        const leaveSessionButton = document.querySelector('#leave-session');
        const leaveSessionModal = document.getElementById('leave-session-modal');
        const cancelLeaveSession = document.getElementById('cancel-leave-session');
        const confirmLeaveSession = document.getElementById('confirm-leave-session');
        const leaveSessionForm = leaveSessionButton?.closest('form');

        // Open modal
        if (leaveSessionButton && leaveSessionModal) {
            leaveSessionButton.addEventListener('click', () => {
                leaveSessionModal.classList.remove('hidden');
                leaveSessionModal.classList.add('flex');
            });
        }

        // Cancel leaving
        if (cancelLeaveSession) {
            cancelLeaveSession.addEventListener('click', () => {
                leaveSessionModal.classList.add('hidden');
                leaveSessionModal.classList.remove('flex');
            });
        }

        // Confirm leaving
        if (confirmLeaveSession && leaveSessionForm) {
            confirmLeaveSession.addEventListener('click', () => {
                leaveSessionForm.submit();
            });
        }

        // Generate Shareable Link
        const generateLinkButton = document.getElementById('generate-link');
        const shareLinkContainer = document.getElementById('share-link-container');
        const shareLinkInput = document.getElementById('share-link');
        const copyLinkButton = document.getElementById('copy-link');
        const copyMessage = document.getElementById('copy-message');

        if (generateLinkButton) {
            generateLinkButton.addEventListener('click', () => {
                const sessionLink = @json($session && isset($session->session_token) ? route('sessions.show', $session->session_token) : '' );
                shareLinkInput.value = sessionLink;
                shareLinkContainer.classList.remove('hidden');
                generateLinkButton.textContent = 'Link Generated';
            });
        }

        if (copyLinkButton) {
            copyLinkButton.addEventListener('click', async () => {
                try {
                    await navigator.clipboard.writeText(shareLinkInput.value);
                    copyLinkButton.textContent = "Copied!";
                    copyMessage.textContent = 'Link copied!';

                    setTimeout(() => {
                        copyLinkButton.textContent = 'Copy';
                        copyMessage.textContent = '';
                    }, 2000);
                } catch (error) {
                    copyMessage.textContent = 'Unable to copy link.';
                }
            });
        }
    </script>
@endsection