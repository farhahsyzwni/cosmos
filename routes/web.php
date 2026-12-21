<?php

use App\Http\Controllers\SessionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatController;


Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::get('/dashboard/focus-activity', [DashboardController::class, 'focusActivity'])
    ->middleware('auth')
    ->name('dashboard.focus-activity');

// Rename a task list
Route::patch('/task-lists/{taskListId}', [TaskController::class, 'updateTaskList'])
    ->middleware('auth')
    ->name('tasks.lists.update');

// Delete a task list
Route::delete('/task-lists/{taskListId}', [TaskController::class, 'deleteTaskList'])
    ->middleware('auth')
    ->name('tasks.lists.destroy');

// Task list routes
Route::get('/tasks', [TaskController::class, 'index'])
    ->middleware('auth')
    ->name('tasks.index');

Route::post('/tasks', [TaskController::class, 'store'])
    ->middleware('auth')
    ->name('tasks.store');

// Individual task routes
Route::post('/task-lists/{taskListId}/tasks', [TaskController::class, 'storeTask'])
    ->middleware('auth')
    ->name('tasks.items.store');

Route::get('/task-lists/{taskListId}/tasks', [TaskController::class, 'getTasks'])
    ->middleware('auth')
    ->name('tasks.items.index');

Route::patch('/task-lists/{taskListId}/tasks/{taskId}', [TaskController::class, 'updateTask'])
    ->middleware('auth')
    ->name('tasks.items.update');

Route::delete('/task-lists/{taskListId}/tasks/{taskId}', [TaskController::class, 'deleteTask'])
    ->middleware('auth')
    ->name('tasks.items.destroy');

// Collaborative session routes
Route::get('/sessions', [SessionController::class, 'index'])
    ->name('sessions');

Route::post('/sessions', [SessionController::class, 'create'])
    ->name('sessions.create');

Route::get('/sessions/{session_token}', [SessionController::class, 'show'])
    ->middleware('auth')
    ->name('sessions.show');
    

Route::post('/sessions/guest/clear', function (Illuminate\Http\Request $request) {
    $request->session()->forget('guest_session');
    return redirect('/sessions');
})->name('sessions.guest.clear');

Route::post('/sessions/{session_token}/end', [SessionController::class, 'end'])
    ->name('sessions.end');

Route::post('/sessions/{session_token}/leave', [SessionController::class, 'leave'])
    ->middleware('auth')
    ->name('sessions.leave');

Route::get('/sessions/{session_token}/timer', [SessionController::class, 'timerState'])
    ->middleware('auth')
    ->name('sessions.timer');

Route::post('/sessions/{session_token}/timer/settings', [SessionController::class, 'updateTimerSettings'])
    ->middleware('auth')
    ->name('sessions.timer.settings');

Route::post('/sessions/{session_token}/timer/start', [SessionController::class, 'startTimer'])
    ->middleware('auth')
    ->name('sessions.timer.start');

Route::post('/sessions/{session_token}/timer/pause', [SessionController::class, 'pauseTimer'])
    ->middleware('auth')
    ->name('sessions.timer.pause');

Route::get('/sessions/{session_token}/chat', [ChatController::class, 'index'])
    ->middleware('auth')
    ->name('sessions.chat.index');

Route::post('/sessions/{session_token}/chat', [ChatController::class, 'store'])
    ->middleware('auth')
    ->name('sessions.chat.store');

Route::post('/sessions/{session_token}/focus-cycles', [SessionController::class, 'recordFocusCycle'])
    ->middleware('auth')
    ->name('sessions.focus-cycles.store');

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
