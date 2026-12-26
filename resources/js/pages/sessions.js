/*
 * Sessions page (resources/views/sessions.blade.php)
 *
 * There are two kinds of session:
 *   1. Shared session (logged in): the timer runs on the server, so everyone
 *      sees the same time. Only the host can control it.
 *   2. Guest session (not logged in): the timer runs only in this browser.
 *
 * Order of this file:
 *   Create session, Chat, Settings panel, Timer display, Shared timer,
 *   Guest timer, Start the timer, Participants, End session, Leave session,
 *   Share link
 */

// Blade writes these values as data-* attributes on #session-data.
// data-timer-url becomes config.timerUrl. An empty value means "not available".
const config = document.getElementById('session-data').dataset;

// ------------------------------------------------------------
// Create session
// ------------------------------------------------------------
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

// ------------------------------------------------------------
// Chat
// ------------------------------------------------------------
const chatPanel = document.getElementById('chat-panel');
const chatToggle = document.getElementById('chat-toggle');
const chatClose = document.getElementById('chat-close');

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

const isSharedSession = config.shared === 'true';

const chatMessages = document.getElementById('chat-messages');
const chatForm = document.getElementById('chat-form');
const chatInput = document.getElementById('chat-message-input');

const chatIndexUrl = config.chatUrl;

const chatStoreUrl = config.chatUrl;

const currentUserId = config.userId;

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
        messageBubble.className = `max-w-[85%] rounded-xl px-3 py-2 ${isMine ? 'bubble-mine' : 'bubble'}`;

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
                Accept: 'application/json',
            },
        });

        if (!response.ok) throw new Error('Unable to load messages.');

        const messages = await response.json();
        displayChatMessages(messages);
    } catch (error) {
        console.error('Chat loading error:', error);
    }
}

// Send message
if (chatForm) {
    chatForm.addEventListener('submit', async event => {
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
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({
                    message_text: message,
                }),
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

// Automatically refresh messages every 3 seconds
if (isSharedSession) {
    loadChatMessages();
    chatPollingInterval = setInterval(loadChatMessages, 3000);
}

// ------------------------------------------------------------
// Settings panel
// ------------------------------------------------------------
const settingsPanel = document.getElementById('settings-panel');
const settingsToggle = document.getElementById('settings-toggle');
const settingsClose = document.getElementById('settings-close');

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

// ------------------------------------------------------------
// Timer display
// ------------------------------------------------------------
const timerDisplay = document.getElementById('timer');
const startButton = document.getElementById('start-session');
const phaseLabel = document.getElementById('phase-label');

const focusInput = document.getElementById('focus-duration');
const shortBreakInput = document.getElementById('short-break');
const longBreakInput = document.getElementById('long-break');
const autoStartNextInput = document.getElementById('auto-start-next');

// Determine the current session type
const isHost = config.host === 'true';

// Timer endpoints
const timerStateUrl = config.timerUrl;
const timerStartUrl = config.timerStartUrl;
const timerPauseUrl = config.timerPauseUrl;
const timerSettingsUrl = config.timerSettingsUrl;

const focusCycleUrl = config.focusCycleUrl;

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

// Display timer
function updateTimerDisplay() {
    if (!timerDisplay) return;
    const minutes = Math.floor(remainingSeconds / 60);
    const seconds = remainingSeconds % 60;
    timerDisplay.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
}

// Display current phase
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

// Update button and settings permissions
function updateControls() {
    if (startButton) {
        if (isSharedSession && !isHost) {
            startButton.disabled = true;
            startButton.textContent = 'Host Controls Timer';
        } else {
            startButton.disabled = false;
            if (isRunning) {
                startButton.textContent = 'Pause';
            } else if (currentPhase === 'focus') {
                startButton.textContent = 'Start Focus';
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

// ------------------------------------------------------------
// Shared timer (logged in)
// ------------------------------------------------------------
// Apply server timer state
function applySharedTimerState(state) {
    sharedTimerState = state;

    currentPhase = state.phase;
    isRunning = state.is_running;

    const currentFocusCount = Number(state.completed_focus_sessions);

    if (lastRecordedFocusCount === null) {
        // Establish the initial count without recording old cycles
        lastRecordedFocusCount = currentFocusCount;
    } else if (currentFocusCount > lastRecordedFocusCount) {
        const newCycles = currentFocusCount - lastRecordedFocusCount;
        lastRecordedFocusCount = currentFocusCount;

        // Record each newly completed focus cycle
        for (let i = 0; i < newCycles; i++) {
            queueFocusRecording(Number(state.focus_duration));
        }
    }

    completedFocusSessions = currentFocusCount;

    focusDuration = Number(state.focus_duration);
    shortBreakDuration = Number(state.short_break);
    longBreakDuration = Number(state.long_break);
    autoStartNext = state.auto_start_next;

    // Update settings shown to participants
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

    // Calculate remaining time from the shared end timestamp
    if (state.is_running && state.ends_at) {
        remainingSeconds = Math.max(
            0,
            Math.ceil((new Date(state.ends_at).getTime() - Date.now()) / 1000),
        );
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
            0,
            Math.ceil((new Date(sharedTimerState.ends_at).getTime() - Date.now()) / 1000),
        );
        updateTimerDisplay();
    }, 200);
}

// Send request to Laravel
async function sendTimerRequest(url, method = 'POST', data = null) {
    const response = await fetch(url, {
        method,
        headers: {
            Accept: 'application/json',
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
                Accept: 'application/json',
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

// Retrieve shared timer state
async function fetchSharedTimerState() {
    try {
        const response = await fetch(timerStateUrl, {
            headers: {
                Accept: 'application/json',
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

        // Check whether the host has ended the session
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

// Host starts or pauses the shared timer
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

// Host updates shared timer settings
async function saveSharedSettings() {
    if (!isHost || isRunning) return;

    const settings = {
        focus_duration: Number(focusInput.value),
        short_break: Number(shortBreakInput.value),
        long_break: Number(longBreakInput.value),
        auto_start_next: autoStartNextInput.checked,
    };

    if (settings.focus_duration < 1 || settings.short_break < 1 || settings.long_break < 1) {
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

// ------------------------------------------------------------
// Guest timer (not logged in)
// ------------------------------------------------------------
// Guest solo timer: move to the next phase locally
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

// ------------------------------------------------------------
// Start the timer
// ------------------------------------------------------------
if (
    timerDisplay &&
    startButton &&
    focusInput &&
    shortBreakInput &&
    longBreakInput &&
    autoStartNextInput
) {
    if (isSharedSession) {
        // Collaborative or authenticated solo session
        startButton.addEventListener('click', toggleSharedTimer);

        // Only the host can save settings
        if (isHost) {
            [focusInput, shortBreakInput, longBreakInput, autoStartNextInput].forEach(input => {
                input.addEventListener('change', saveSharedSettings);
            });
        }

        // Retrieve initial state and poll for updates
        fetchSharedTimerState();
        pollInterval = setInterval(fetchSharedTimerState, 1000);
    } else {
        // Guest solo session
        [focusInput, shortBreakInput, longBreakInput, autoStartNextInput].forEach(input => {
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

// ------------------------------------------------------------
// Participants
// ------------------------------------------------------------
function updateSessionParticipants(participants) {
    const container = document.getElementById('session-participants');

    if (!container) return;

    container.innerHTML = '';

    participants.forEach(participant => {
        const wrapper = document.createElement('div');
        wrapper.className = 'flex flex-col items-center gap-2';

        const avatar = document.createElement('div');
        avatar.className =
            'flex h-10 w-10 items-center justify-center rounded-full bg-cosmos-indigo font-semibold text-cosmos-text';
        avatar.textContent = participant.username.charAt(0).toUpperCase();

        const name = document.createElement('span');
        name.className = 'text-xs text-cosmos-text';
        name.textContent = participant.username + (participant.is_host ? ' (Host)' : '');

        wrapper.append(avatar, name);
        container.appendChild(wrapper);
    });
}

// ------------------------------------------------------------
// End session
// ------------------------------------------------------------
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

if (cancelEndSession) {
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

// ------------------------------------------------------------
// Leave session
// ------------------------------------------------------------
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

// ------------------------------------------------------------
// Share link
// ------------------------------------------------------------
const generateLinkButton = document.getElementById('generate-link');
const shareLinkContainer = document.getElementById('share-link-container');
const shareLinkInput = document.getElementById('share-link');
const copyLinkButton = document.getElementById('copy-link');
const copyMessage = document.getElementById('copy-message');

if (generateLinkButton) {
    generateLinkButton.addEventListener('click', () => {
        const sessionLink = config.shareUrl;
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
