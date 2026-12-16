<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{   
    public function index()
    {
        // Get the logged-in user's timezone
        $timezone = auth()->user()->timezone ?: config('app.timezone');

        // Calculate total completed focus time in minutes
        $focusTime = auth()->user()
            ->focusCycles()
            ->sum('focus_duration');

        // Convert minutes into hours and remaining minutes
        $focusHours = intdiv($focusTime, 60);
        $focusMinutes = $focusTime % 60;

        // Count all completed focus cycles
        $completedSessions = auth()->user()
            ->focusCycles()
            ->count();

        // Count all completed tasks belonging to the user's task lists
        $tasksCompleted = auth()->user()
            ->taskLists()
            ->withCount([
                'tasks as completed_tasks' => function ($query) {
                    $query->where('status', 'Completed');
                }
            ])
            ->get()
            ->sum('completed_tasks');

        // Get the start and end dates of the current week
        $weekStart = Carbon::now($timezone)->startOfWeek(Carbon::MONDAY);
        $weekEnd = $weekStart->copy()->endOfWeek(Carbon::SUNDAY);

        // Get completed focus cycles for the current week
        $weeklyCycles = auth()->user()
            ->focusCycles()
            ->whereBetween('completed_at', [
                $weekStart->copy()->timezone('UTC'),
                $weekEnd->copy()->endOfDay()->timezone('UTC')
            ])
            ->get();

        // Prepare daily focus duration for Monday to Sunday
        $weeklyFocusData = collect();

        for ($i = 0; $i < 7; $i++) {
            $date = $weekStart->copy()->addDays($i);

            $minutes = $weeklyCycles
                ->filter(function ($cycle) use ($date, $timezone) {
                    return Carbon::parse($cycle->completed_at, 'UTC')
                        ->timezone($timezone)
                        ->toDateString() === $date->toDateString();
                })
                ->sum('focus_duration');

            $weeklyFocusData->push([
                'day' => $date->format('D'),
                'date' => $date->format('j M'),
                'minutes' => $minutes,
            ]);
        }

        // Calculate total focus time for the current week
        $weeklyTotal = $weeklyFocusData->sum('minutes');

        $weeklyHours = intdiv($weeklyTotal, 60);
        $weeklyMinutes = $weeklyTotal % 60;

        // Get all completed focus-cycle dates in the user's timezone
        $completedDates = auth()->user()
            ->focusCycles()
            ->pluck('completed_at')
            ->map(function ($date) use ($timezone) {
                return Carbon::parse($date, 'UTC')
                    ->timezone($timezone)
                    ->toDateString();
            })
            ->unique()
            ->mapWithKeys(fn ($date) => [$date => true]);

        // Determine the starting date for the streak
        $today = Carbon::now($timezone)->startOfDay();

        $streakDate = $completedDates->has($today->toDateString())
            ? $today
            : $today->copy()->subDay();

        // Calculate consecutive days
        $currentStreak = 0;

        while ($completedDates->has($streakDate->toDateString())) {
            $currentStreak++;

            $streakDate->subDay();
        }

        // Get the selected month from the URL, or use the current month
        $monthInput = request()->query('month');

        if ($monthInput && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $monthInput)) {
            $calendarMonth = Carbon::createFromFormat('!Y-m', $monthInput, $timezone);
        } else {
            $calendarMonth = Carbon::now($timezone)->startOfMonth();
        }

        // Store all dates that will appear in the calendar
        $calendarDays = collect();

        // Get the first day of the selected month
        $monthStart = $calendarMonth->copy()->startOfMonth();

        // Find the Monday starting the first calendar week
        $calendarStart = $monthStart->copy()->startOfWeek(Carbon::MONDAY);

        // Generate all 42 dates (6 weeks)
        for ($i = 0; $i < 42; $i++) {
            $calendarDays->push(
                $calendarStart->copy()->addDays($i)
            );
        }

        // Get today's date in the user's timezone
        $todayDate = Carbon::now($timezone);

        // Highlight today only when viewing the current month
        $calendarToday = $calendarMonth->isSameMonth($todayDate)
            ? $todayDate->day
            : null;

        // Get the user's task lists and their pending tasks
        $taskLists = auth()->user()
            ->taskLists()
            ->with([
                'tasks' => function ($query) {
                    $query->where('status', 'Pending')
                        ->orderBy('due_date');
                }
            ])
            ->withCount([
                'tasks as pending_tasks' => function ($query) {
                    $query->where('status', 'Pending');
                }
            ])
            ->get();

        return view('dashboard', compact(
            'focusTime',
            'focusHours',
            'focusMinutes',
            'completedSessions',
            'tasksCompleted',
            'currentStreak',
            'weeklyFocusData',
            'weeklyHours',
            'weeklyMinutes',
            'calendarMonth',
            'calendarDays',
            'calendarToday',
            'taskLists',
            'timezone'
        ));

    }
    
    public function focusActivity(Request $request): JsonResponse
    {
        // Get the logged-in user's timezone
        $timezone = auth()->user()->timezone ?: config('app.timezone');

        // Get the selected month
        $monthInput = $request->query('month');

        // Validate the month format (YYYY-MM)
        if (!$monthInput || !preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $monthInput)) {
            return response()->json([
                'message' => 'Invalid calendar month.',
            ], 422);
        }

        // Get the beginning of the selected month
        $monthStart = Carbon::createFromFormat('!Y-m', $monthInput, $timezone);

        // Find the Monday starting the calendar's first week
        $calendarStart = $monthStart->copy()->startOfWeek(Carbon::MONDAY);

        // Get the end of the six-week calendar period
        $calendarEnd = $calendarStart->copy()->addDays(42);

        // Convert the calendar range to UTC
        $calendarStartUTC = $calendarStart->copy()->timezone('UTC');
        $calendarEndUTC = $calendarEnd->copy()->timezone('UTC');

        // Retrieve focus cycles within the complete calendar range
        $cycles = auth()->user()
            ->focusCycles()
            ->where('completed_at', '>=', $calendarStartUTC)
            ->where('completed_at', '<', $calendarEndUTC)
            ->get();

        // Group focus cycles by their local completion date
        $activity = $cycles
            ->groupBy(function ($cycle) use ($timezone) {
                return Carbon::parse($cycle->completed_at, 'UTC')
                    ->timezone($timezone)
                    ->toDateString();
            })
            ->map(function ($dailyCycles) {
                return [
                    'cycles' => $dailyCycles->count(),
                    'minutes' => $dailyCycles->sum('focus_duration'),
                ];
            });

        // Return all activity within the six-week calendar range
        return response()->json([
            'activity' => $activity,
        ]);
    }
}