@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="mx-auto w-full max-w-none px-6 py-8 lg:px-10">

    {{-- Welcome Section --}}
    <x-ui.card class="mt-6 mb-6" padding="p-6 sm:p-8">

        {{-- Top Section --}}
        <div class="flex items-start justify-between gap-4">

            <div>
                <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-[#8ECECE]">
                    Welcome to Your Personalized Cosmos Dashboard
                </p>

                <h1 class="text-3xl font-bold text-white">
                    Hello, {{ auth()->user()->username }}!
                </h1>

                <p class="mt-1 text-sm text-cosmos-muted">
                    Take a moment to review your productivity stats and pending tasks. Let's make today productive!
                </p>
            </div>

            {{-- Decorative Icon --}}
            <div class="hidden sm:flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-[#593B9F]">
                <i class="fa-solid fa-face-smile-beam fa-2xl"></i>
            </div>

        </div>

        {{-- Divider --}}
        <div class="my-6 border-t border-white/10"></div>

        {{-- Bottom Section --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="font-semibold text-white">
                    Ready for a focused session?
                </h2>

                <p class="mt-1 text-sm text-cosmos-muted">
                    Your next productive moment starts here.
                </p>
            </div>

            <a href="{{ route('sessions') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#593B9F] to-[#4090B3] px-5 py-3 font-semibold text-white transition hover:brightness-110">

                <i class="fa-solid fa-hourglass-start"></i>
                Start Focus Session
            </a>
        </div>

    </x-ui.card>

    {{-- Productivity Overview --}}
    <div class="mt-8">

        <div class="mb-4">
            <h2 class="text-xl font-bold text-white">
                Your Productivity
            </h2>

            <p class="mt-1 text-sm text-cosmos-muted">
                A quick overview of your focus journey.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            {{-- Current Streak --}}
            <x-ui.card padding="p-5">

                <div class="flex items-center justify-between">

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-400/10">
                        <i class="fa-solid fa-fire text-xl text-orange-400"></i>
                    </div>

                    <span class="text-xs font-semibold text-cosmos-muted">
                        01
                    </span>
                </div>

                <p class="mt-5 text-3xl font-bold text-white">
                    {{ $currentStreak }} {{ $currentStreak === 1 ? 'Day' : 'Days' }}
                </p>

                <h3 class="mt-1 font-semibold text-white">
                    Current Streak
                </h3>

                <p class="mt-1 text-sm text-cosmos-muted">
                    Consecutive days of focus
                </p>
            </x-ui.card>

            {{-- Completed Sessions --}}
            <x-ui.card padding="p-5">

                <div class="flex items-center justify-between">

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#8ECECE]/10">
                        <i class="fa-solid fa-circle-check text-xl text-[#8ECECE]"></i>
                    </div>

                    <span class="text-xs font-semibold text-cosmos-muted">
                        02
                    </span>

                </div>

                <p class="mt-5 text-3xl font-bold text-white">
                    {{ $completedSessions }}
                </p>

                <h3 class="mt-1 font-semibold text-white">
                    Completed Sessions
                </h3>

                <p class="mt-1 text-sm text-cosmos-muted">
                    Focus sessions completed
                </p>
            </x-ui.card>

            {{-- Total Focus Time --}}
            <x-ui.card padding="p-5">

                <div class="flex items-center justify-between">

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-400/10">
                        <i class="fa-solid fa-clock text-xl text-purple-400"></i>
                    </div>

                    <span class="text-xs font-semibold text-cosmos-muted">
                        03
                    </span>

                </div>

                <p class="mt-5 text-3xl font-bold text-white">
                    {{ $focusHours }}h {{ $focusMinutes }}m
                </p>

                <h3 class="mt-1 font-semibold text-white">
                    Total Focus Time
                </h3>

                <p class="mt-1 text-sm text-cosmos-muted">
                    Time spent focusing
                </p>
            </x-ui.card>

            {{-- Tasks Completed --}}
            <x-ui.card padding="p-5">

                <div class="flex items-center justify-between">

                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-400/10">
                        <i class="fa-solid fa-list-check text-xl text-green-400"></i>
                    </div>

                    <span class="text-xs font-semibold text-cosmos-muted">
                        04
                    </span>

                </div>

                <p class="mt-5 text-3xl font-bold text-white">
                    {{ $tasksCompleted }}
                </p>

                <h3 class="mt-1 font-semibold text-white">
                    Completed Tasks
                </h3>

                <p class="mt-1 text-sm text-cosmos-muted">
                    Tasks successfully completed
                </p>
            </x-ui.card>
        </div>
    </div>

    {{-- Weekly Focus Graph and Calendar Columns --}}
    <div class="mt-6 grid grid-cols-1 items-stretch gap-6 lg:grid-cols-2">

        {{-- Weekly Focus Graph --}}
        <x-ui.card class="h-full" padding="p-5 sm:p-6">
            @php
                // Set the graph scale based on the highest daily focus time
                $chartMaxMinutes = max(
                    60,
                    ceil(max(1, $weeklyFocusData->max('minutes')) / 60) * 60
                );

                // Format minutes into readable hours and minutes
                $formatDuration = function ($minutes) {
                    $hours = intdiv($minutes, 60);
                    $remainingMinutes = $minutes % 60;

                    if ($hours > 0 && $remainingMinutes > 0) {
                        return "{$hours}h {$remainingMinutes}m";
                    }

                    if ($hours > 0) {
                        return "{$hours}h";
                    }

                    return "{$remainingMinutes}m";
                };
            @endphp

            {{-- Graph Heading --}}
            <div class="mb-6 flex items-start justify-between gap-3">

                {{-- Title and Subtitle --}}
                <div>
                    <h2 class="text-lg font-semibold text-white">
                        Weekly Focus Duration
                    </h2>

                    <p class="mt-1 text-sm text-cosmos-muted">
                        Your focus progress throughout the week.
                    </p>
                </div>

                {{-- Weekly Total --}}
                <div class="shrink-0 text-right">
                    <p class="text-2xl font-bold text-white">
                        {{ $weeklyHours }}h {{ $weeklyMinutes }}m
                    </p>

                    <p class="mt-1 text-xs text-cosmos-muted">
                        Total focus time this week
                    </p>
                </div>
            </div>

            {{-- Graph Area --}}
            <div class="flex gap-3 sm:gap-5">

                {{-- Y Axis Labels --}}
                <div class="flex h-56 w-12 shrink-0 flex-col justify-between text-right text-xs text-cosmos-muted">
                    @foreach ([4, 3, 2, 1, 0] as $tick)
                        <span>
                            {{ $formatDuration(($chartMaxMinutes / 4) * $tick) }}
                        </span>
                    @endforeach
                </div>

                {{-- Chart Plot --}}
                <div class="relative h-56 min-w-0 flex-1">

                    {{-- Horizontal Gridlines --}}
                    <div class="absolute inset-0 flex flex-col justify-between">
                        @foreach ([0, 1, 2, 3, 4] as $line)
                            <div class="w-full border-t border-white/10"></div>
                        @endforeach
                    </div>

                    {{-- Daily Bars --}}
                    <div class="absolute inset-0 flex items-end justify-around gap-2 sm:gap-4">

                        @foreach ($weeklyFocusData as $day)
                            @php
                                $barHeight = ($day['minutes'] / $chartMaxMinutes) * 100;
                            @endphp

                            <div class="group relative flex h-full min-w-0 flex-1 flex-col justify-end">

                                {{-- Hover Tooltip --}}
                                <div class="pointer-events-none absolute bottom-full left-1/2 z-20 mb-2 hidden -translate-x-1/2 whitespace-nowrap rounded-lg border border-white/10 bg-[#302851] px-3 py-2 text-xs text-white shadow-xl group-hover:block group-focus-within:block">
                                    <p class="font-semibold">
                                        {{ $day['day'] }}, {{ $day['date'] }}
                                    </p>
                                    <p class="mt-1 text-[#8ECECE]">
                                        {{ $formatDuration($day['minutes']) }}
                                    </p>
                                </div>

                                {{-- Bar --}}
                                <div
                                    tabindex="0"
                                    title="{{ $day['day'] }}, {{ $day['date'] }}: {{ $formatDuration($day['minutes']) }}"
                                    aria-label="{{ $day['day'] }}, {{ $day['date'] }}: {{ $formatDuration($day['minutes']) }} of focus time"
                                    class="relative z-10 mx-auto flex w-full max-w-12 items-end overflow-hidden rounded-t-lg bg-white/5 outline-none transition duration-300 group-hover:bg-[#8ECECE]/10 focus:ring-2 focus:ring-[#8ECECE]"
                                    style="height: 100%;"
                                >
                                    <div
                                        class="w-full rounded-t-lg bg-[#8ECECE] transition-all duration-500 group-hover:bg-[#A8E5E5]"
                                        style="height: {{ $barHeight }}%;"
                                    ></div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>

            {{-- X Axis Labels --}}
            <div class="mt-3 flex gap-3 sm:gap-5">
                <div class="w-12 shrink-0"></div>

                <div class="flex flex-1 justify-around gap-2 sm:gap-4">
                    @foreach ($weeklyFocusData as $day)
                        <span class="flex-1 text-center text-xs text-cosmos-muted">
                            {{ $day['day'] }}
                     </span>
                    @endforeach
                </div>
            </div>
        </x-ui.card>

        {{-- Calendar --}}
        <x-ui.card class="h-full" padding="p-5 sm:p-6">

        {{-- Calendar Header --}}
        <div class="mb-6 flex items-start justify-between gap-3">

            {{-- Title and Subtitle --}}
            <div>
                <h2 class="text-lg font-semibold text-white">
                    Focus Calendar
                </h2>

                <p class="mt-1 flex items-center gap-1.5 text-xs text-cosmos-accent">
                    Select a date to view your focus activity.
                </p>
            </div>

            {{-- Month Navigation --}}
            <div class="flex shrink-0 items-center gap-2">

                {{-- Previous month --}}
                <button
                    type="button"
                    id="previousMonth"
                    class="rounded-lg px-2 py-1 text-cosmos-muted transition hover:bg-cosmos-surface hover:text-cosmos-text"
                    aria-label="Previous month"
                >
                    &lsaquo;
                </button>

                {{-- Selected month --}}
                <span
                    id="calendarMonthLabel"
                    class="min-w-28 text-center text-sm font-medium text-cosmos-text"
                >
                    {{ $calendarMonth->format('F Y') }}
                </span>

                {{-- Next month --}}
                <button
                    type="button"
                    id="nextMonth"
                    class="rounded-lg px-2 py-1 text-cosmos-muted transition hover:bg-cosmos-surface hover:text-cosmos-text"
                    aria-label="Next month"
                >
                    &rsaquo;
                </button>

            </div>

        </div>

            {{-- Weekday Headings --}}
            <div class="mt-6 grid grid-cols-7 text-center">
                @foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $day)
                    <span class="text-xs font-medium text-cosmos-muted">
                        {{ $day }}
                    </span>
                @endforeach
            </div>

            {{-- Calendar Dates --}}
            <div
                id="calendarDays"
                data-month="{{ $calendarMonth->format('Y-m') }}"
                data-today="{{ Carbon\Carbon::now($timezone ?? config('app.timezone'))->format('Y-m-d') }}"
                data-activity-url="{{ route('dashboard.focus-activity') }}"
                class="mt-3 grid grid-cols-7 grid-rows-6 gap-y-3 text-center"
            >
                @foreach ($calendarDays as $date)
                    @php
                        $isCurrentMonth = $date->month === $calendarMonth->month
                            && $date->year === $calendarMonth->year;

                        $isToday = $date->isSameDay(
                            Carbon\Carbon::now($timezone)
                        );
                    @endphp

                    <div class="flex justify-center">
                        <span
                            @class([
                                'flex h-9 w-9 items-center justify-center rounded-full text-sm',

                                // Dates belonging to previous or following months
                                'text-cosmos-muted opacity-40' => !$isCurrentMonth,

                                // Today's date
                                'text-cosmos-text font-semibold ring-2 ring-[#8ECECE] ring-inset' => $isCurrentMonth && $isToday,

                                // Other dates in the selected month
                                'text-cosmos-text' => $isCurrentMonth && !$isToday,
                            ])
                        >
                            {{ $date->day }}
                        </span>
                    </div>
                @endforeach
            </div>

            {{-- Daily Focus Activity --}}
            <div
                id="dailyFocusActivity"
                class="mt-6 hidden rounded-xl border border-white/10 bg-white/5 p-4"
            >
                <div class="flex items-center justify-between">
                    <h3
                        id="activityDate"
                        class="text-sm font-semibold text-cosmos-text"
                    ></h3>

                    <button
                        type="button"
                        id="closeDailyActivity"
                        aria-label="Close daily focus activity"
                        class="flex h-7 w-7 items-center justify-center rounded-lg text-cosmos-muted transition hover:bg-white/10 hover:text-cosmos-text"
                    >
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <p
                    id="activityDetails"
                    class="mt-2 text-sm text-cosmos-muted"
                ></p>
            </div>
        </x-ui.card>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const calendarGrid = document.getElementById('calendarDays');
            const monthLabel = document.getElementById('calendarMonthLabel');
            const dailyActivityPanel = document.getElementById('dailyFocusActivity');
            const activityDate = document.getElementById('activityDate');
            const activityDetails = document.getElementById('activityDetails');
            const previousButton = document.getElementById('previousMonth');
            const nextButton = document.getElementById('nextMonth');

            const closeActivityButton = document.getElementById('closeDailyActivity');

            closeActivityButton.addEventListener('click', () => {
                dailyActivityPanel.classList.add('hidden');
            });

            let currentMonth = calendarGrid.dataset.month;

            const today = calendarGrid.dataset.today;

            const activityUrl = calendarGrid.dataset.activityUrl;

            let monthlyActivity = {};

            async function renderCalendar(monthString) {

                // Request focus activity for the complete calendar range
                try {
                    const response = await fetch(
                        `${activityUrl}?month=${encodeURIComponent(monthString)}`,
                        {
                            headers: {
                                'Accept': 'application/json'
                            }
                        }
                    );

                    if (!response.ok) {
                        throw new Error('Unable to load focus activity.');
                    }

                    const data = await response.json();

                    monthlyActivity = data.activity || {};

                } catch (error) {
                    console.error('Calendar activity error:', error);
                    monthlyActivity = {};
                }

                const [year, month] = monthString.split('-').map(Number);

                // Get the first day of the selected month
                const firstDay = new Date(Date.UTC(year, month - 1, 1));

                // Get the number of days in the selected month
                const daysInMonth = new Date(Date.UTC(year, month, 0)).getUTCDate();

                // Find the Monday before or on the first day
                const startingDay = (firstDay.getUTCDay() + 6) % 7;

                // Start the calendar from the first visible date
                const calendarStart = new Date(firstDay);
                calendarStart.setUTCDate(firstDay.getUTCDate() - startingDay);

                // Update the month heading
                monthLabel.textContent = firstDay.toLocaleDateString('en-US', {
                    month: 'long',
                    year: 'numeric',
                    timeZone: 'UTC'
                });

                // Clear the previous calendar
                calendarGrid.innerHTML = '';

                // Generate all 42 calendar dates
                for (let i = 0; i < 42; i++) {

                    const currentDate = new Date(calendarStart);

                    currentDate.setUTCDate(calendarStart.getUTCDate() + i);

                    const dateYear = currentDate.getUTCFullYear();
                    const dateMonth = currentDate.getUTCMonth() + 1;
                    const day = currentDate.getUTCDate();

                    const dateString =
                        `${dateYear}-${String(dateMonth).padStart(2, '0')}-${String(day).padStart(2, '0')}`;

                    // Check whether the date belongs to the selected month
                    const isCurrentMonth = dateMonth === month && dateYear === year;

                    // Check whether the date has focus activity
                    const activity = monthlyActivity[dateString];

                    const dateCell = document.createElement('div');
                    dateCell.className = 'flex justify-center';

                    const dateNumber = document.createElement('span');

                    dateNumber.className =
                        'flex h-9 w-9 items-center justify-center rounded-full text-sm';

                    // Style dates from other months
                    if (!isCurrentMonth) {

                        if (activity) {
                            dateNumber.classList.add(
                                'bg-[#8ECECE]/10',
                                'text-[#8ECECE]/50',
                                'font-semibold',
                                'ring-1',
                                'ring-[#8ECECE]/20'
                            );
                        } else {
                            dateNumber.classList.add('text-cosmos-muted', 'opacity-40');
                        }

                    }

                    // Highlight today with a subtle outline
                    else if (dateString === today) {

                        dateNumber.classList.add(
                            'text-cosmos-text',
                            'font-semibold',
                            'ring-2',
                            'ring-[#8ECECE]',
                            'ring-inset'
                        );

                    }

                    // Highlight dates with completed focus cycles
                    else if (activity) {

                        dateNumber.classList.add(
                            'bg-[#8ECECE]/15',
                            'text-[#8ECECE]',
                            'font-semibold',
                            'ring-1',
                            'ring-[#8ECECE]/40'
                        );

                    }

                    else {
                        dateNumber.classList.add('text-cosmos-text');
                    }

                    dateNumber.textContent = day;

                    // Only current-month dates are clickable
                    if (isCurrentMonth) {

                        dateNumber.classList.add(
                            'cursor-pointer',
                            'transition-all',
                            'duration-200',
                            'hover:bg-white/10',
                            'hover:scale-110'
                );

                        dateNumber.addEventListener('click', () => {
                            showDailyActivity(dateString);
                        });

                    }

                    dateCell.appendChild(dateNumber);
                    calendarGrid.appendChild(dateCell);
                }

                currentMonth = monthString;

                // Update the URL without refreshing the page
                const url = new URL(window.location.href);
                url.searchParams.set('month', currentMonth);

                window.history.pushState({}, '', url);
            }

            function showDailyActivity(dateString) {

                // Get the selected date's activity
                const activity = monthlyActivity[dateString];

                // Format the date for display
                const selectedDate = new Date(`${dateString}T00:00:00Z`);

                const formattedDate = selectedDate.toLocaleDateString('en-GB', {
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric',
                    timeZone: 'UTC'
                });

                // Update the activity panel
                activityDate.textContent = formattedDate;

                if (activity) {

                    const cycles = activity.cycles;
                    const minutes = activity.minutes;

                    activityDetails.textContent =
                        `${cycles} completed focus cycle${cycles === 1 ? '' : 's'} · ${minutes} minutes of focus time`;

                } else {

                    activityDetails.textContent =
                        'No completed focus cycles on this day. Keep going!';

                }

                // Show the activity panel
                dailyActivityPanel.classList.remove('hidden');
            }

            function changeMonth(offset) {

                const [year, month] = currentMonth.split('-').map(Number);

                const date = new Date(Date.UTC(year, month - 1 + offset, 1));

                const newMonth =
                    `${date.getUTCFullYear()}-${String(date.getUTCMonth() + 1).padStart(2, '0')}`;

                renderCalendar(newMonth);
            }

            previousButton.addEventListener('click', function () {
                changeMonth(-1);
            });

            nextButton.addEventListener('click', function () {
                changeMonth(1);
            });

            // Support browser back and forward buttons
            window.addEventListener('popstate', function () {
                const month = new URL(window.location.href).searchParams.get('month');

                if (month && /^\d{4}-(0[1-9]|1[0-2])$/.test(month)) {
                    renderCalendar(month);
                }
            });

            // Load focus activity for the initially displayed month
        renderCalendar(currentMonth);

        });
    </script>
    </div>

    {{-- Pending Tasks --}}
    <div class="mt-8">

         <div class="mb-4">
            <h2 class="text-xl font-bold text-white">
                Pending Tasks
            </h2>

            <p class="mt-1 text-sm text-cosmos-muted">
                Keep track of what's left to accomplish.
            </p>
        </div>

        <x-ui.card class="mt-6" padding="p-6">

            {{-- Section Header --}}
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-xl font-bold text-white">
                        {{ $taskLists->sum('pending_tasks') }} Tasks Pending
                    </h2>
                </div>

                <a href="{{ route('tasks.index') }}"
                    class="text-sm font-semibold text-[#8ECECE] transition hover:text-white">
                    View All Tasks →
                </a>
            </div>

            {{-- Task Lists --}}
            <div class="mt-5 space-y-4">
                @forelse ($taskLists->where('pending_tasks', '>', 0) as $taskList)

                    <div class="rounded-xl border border-white/10 bg-white/5 p-4">

                        {{-- Task List Name and Count --}}
                        <div class="mb-3 flex items-center justify-between gap-3">

                            <h3 class="font-semibold text-white">
                                {{ $taskList->list_title }}
                            </h3>

                            <span class="shrink-0 rounded-full bg-[#8ECECE]/10 px-3 py-1 text-xs font-semibold text-[#8ECECE]">
                                {{ $taskList->pending_tasks }}
                                {{ $taskList->pending_tasks === 1 ? 'Task' : 'Tasks' }}
                            </span>

                        </div>

                        {{-- Individual Pending Tasks --}}
                        <div class="space-y-3">

                            @foreach ($taskList->tasks as $task)

                                <div class="flex items-start gap-3">

                                    <i class="fa-regular fa-circle mt-1 text-sm text-cosmos-muted"></i>

                                   <div class="min-w-0 flex-1">

                                        <p class="text-sm text-white">
                                           {{ $task->task_name }}
                                        </p>

                                        @if ($task->due_date)
                                            <p class="mt-1 text-xs text-cosmos-muted">
                                               Due {{ \Carbon\Carbon::parse($task->due_date)->format('j M Y') }}
                                            </p>
                                        @endif

                                    </div>

                                </div>

                            @endforeach
                        </div>

                   </div>

                @empty

                    <div class="rounded-xl border border-white/10 bg-white/5 px-4 py-8 text-center">

                        <i class="fa-solid fa-circle-check mb-3 text-2xl text-[#8ECECE]"></i>

                        <p class="font-semibold text-white">
                            You're all caught up!
                        </p>

                        <p class="mt-1 text-sm text-cosmos-muted">
                            No pending tasks at the moment.
                        </p>

                    </div>

                @endforelse

            </div>

        </x-ui.card>
    </div>

</div>
@endsection