@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

@php
    $pendingTotal = $taskLists->sum('pending_tasks');
    $todayDate = \Carbon\Carbon::now($timezone)->toDateString();

    // One line per card. The numbers come from DashboardController.
    $stats = [
        ['value' => $currentStreak . ' ' . ($currentStreak === 1 ? 'Day' : 'Days'), 'title' => 'Current Streak', 'text' => 'Consecutive days of focus', 'icon' => 'fa-fire', 'color' => 'bg-orange-400/10 text-orange-400'],
        ['value' => $completedSessions, 'title' => 'Completed Sessions', 'text' => 'Focus sessions completed', 'icon' => 'fa-circle-check', 'color' => 'bg-blue-400/10 text-blue-400'],
        ['value' => "{$focusHours}h {$focusMinutes}m", 'title' => 'Total Focus Time', 'text' => 'Time spent focusing', 'icon' => 'fa-clock', 'color' => 'bg-purple-400/10 text-purple-400'],
        ['value' => $tasksCompleted, 'title' => 'Completed Tasks', 'text' => 'Tasks successfully completed', 'icon' => 'fa-list-check', 'color' => 'bg-green-400/10 text-green-400'],
    ];
@endphp

{{-- Page header --}}
<header class="page-header flex flex-col gap-6 pb-24 sm:flex-row sm:items-center sm:justify-between">
    <div class="min-w-0">
        <h1 class="page-title break-words">Hello, {{ auth()->user()->username }}!</h1>
        <p class="mt-2">
            Take a moment to review your productivity stats and pending tasks. Let's make today productive!
        </p>
    </div>

    <a href="{{ route('sessions') }}" class="btn btn-primary">
        <i class="fa-solid fa-hourglass-start"></i>
        Start Focus Session
    </a>
</header>

<div class="page pt-0">

    {{-- Productivity Overview: the cards overlap the header --}}
    <div class="-mt-14 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($stats as $stat)
            <x-ui.card class="shadow-lg shadow-black/20" padding="p-5">
                <div class="flex items-start justify-between gap-3">
                    <p class="text-3xl font-semibold">{{ $stat['value'] }}</p>

                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg {{ $stat['color'] }}">
                        <i class="fa-solid {{ $stat['icon'] }}"></i>
                    </div>
                </div>

                <h2 class="mt-3 font-semibold">{{ $stat['title'] }}</h2>
                <p class="mt-1 text-sm text-cosmos-muted">{{ $stat['text'] }}</p>
            </x-ui.card>
        @endforeach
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
                    <h2 class="text-lg font-semibold text-cosmos-text">
                        Weekly Focus Duration
                    </h2>

                    <p class="mt-1 text-sm text-cosmos-muted">
                        Your focus progress throughout the week.
                    </p>
                </div>

                {{-- Weekly Total --}}
                <div class="shrink-0 text-right">
                    <p class="text-2xl font-bold text-cosmos-text">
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
                            <div class="w-full border-t border-cosmos-line"></div>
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
                                <div class="pointer-events-none absolute bottom-full left-1/2 z-20 mb-2 hidden -translate-x-1/2 whitespace-nowrap rounded-lg border border-cosmos-line bg-cosmos-surface px-3 py-2 text-xs text-cosmos-text shadow-xl group-hover:block group-focus-within:block">
                                    <p class="font-semibold">
                                        {{ $day['day'] }}, {{ $day['date'] }}
                                    </p>
                                    <p class="mt-1 text-cosmos-aqua">
                                        {{ $formatDuration($day['minutes']) }}
                                    </p>
                                </div>

                                {{-- Bar --}}
                                <div
                                    tabindex="0"
                                    title="{{ $day['day'] }}, {{ $day['date'] }}: {{ $formatDuration($day['minutes']) }}"
                                    aria-label="{{ $day['day'] }}, {{ $day['date'] }}: {{ $formatDuration($day['minutes']) }} of focus time"
                                    class="relative z-10 mx-auto flex w-full max-w-12 items-end overflow-hidden rounded-t-lg bg-white/5 outline-none transition duration-300 group-hover:bg-cosmos-aqua/10 focus:ring-2 focus:ring-cosmos-aqua"
                                    style="height: 100%;"
                                >
                                    <div
                                        class="w-full rounded-t-lg bg-cosmos-aqua transition-all duration-500 group-hover:brightness-110"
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
                <h2 class="text-lg font-semibold text-cosmos-text">
                    Focus Calendar
                </h2>

                <p class="mt-1 flex items-center gap-1.5 text-xs text-cosmos-muted">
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
                                'text-cosmos-text font-semibold ring-2 ring-cosmos-aqua ring-inset' => $isCurrentMonth && $isToday,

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
                class="mt-6 hidden rounded-xl border border-cosmos-line bg-white/5 p-4"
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
    </div>

    {{-- Pending Tasks --}}
    <section class="mt-10">
        <div class="flex items-baseline justify-between gap-4">
            <h2 class="text-xl font-semibold">
                {{ $pendingTotal }} {{ $pendingTotal === 1 ? 'Task' : 'Tasks' }} Pending
            </h2>
            <a href="{{ route('tasks.index') }}" class="link text-sm">View All Tasks</a>
        </div>

        <div class="mt-5 divide-y divide-cosmos-line border-y border-cosmos-line">
            @forelse ($taskLists->where('pending_tasks', '>', 0) as $taskList)
                <div class="grid gap-3 py-5 sm:grid-cols-[16rem_1fr] sm:gap-8">

                    {{-- Task list name, with its folder color --}}
                    <h3 class="flex items-baseline gap-3 font-semibold folder-{{ $taskList->folder_color }}">
                        <span class="folder-tab h-3 w-3 shrink-0 rounded-sm" aria-hidden="true"></span>
                        <span class="min-w-0 break-words">{{ $taskList->list_title }}</span>
                        <span class="font-normal text-cosmos-muted">{{ $taskList->pending_tasks }}</span>
                    </h3>

                    {{-- Its pending tasks --}}
                    <ul class="min-w-0 space-y-3">
                        @foreach ($taskList->tasks as $task)
                            @php
                                $isOverdue = $task->due_date && $task->due_date->toDateString() < $todayDate;
                            @endphp

                            <li class="flex items-baseline justify-between gap-6 text-sm">
                                <span class="min-w-0 break-words">{{ $task->task_name }}</span>

                                @if ($task->due_date)
                                    <span class="shrink-0 {{ $isOverdue ? 'text-cosmos-danger' : 'text-cosmos-muted' }}">
                                        {{ $isOverdue ? 'Overdue,' : 'Due' }} {{ $task->due_date->format('j M Y') }}
                                    </span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            @empty
                <div class="py-10 text-center">
                    <i class="fa-solid fa-circle-check mb-3 text-2xl text-cosmos-aqua"></i>
                    <p class="font-semibold">You're all caught up!</p>
                    <p class="mt-1 text-sm text-cosmos-muted">No pending tasks at the moment.</p>
                </div>
            @endforelse
        </div>
    </section>

</div>
@endsection

@push('scripts')
    @vite('resources/js/pages/dashboard.js')
@endpush
