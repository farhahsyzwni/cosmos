<?php

use App\Http\Controllers\SessionController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatController;


Route::get('/', function () {
    return view('welcome');
});


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');


Route::get('/tasks', function () {
    return view('tasks');
})->middleware('auth')->name('tasks');


Route::get('/sessions', [SessionController::class, 'index'])->name('sessions');
Route::post('/sessions', [SessionController::class, 'create'])->name('sessions.create');
Route::get('/sessions/{session_token}', [SessionController::class, 'show'])
    ->middleware('auth')
    ->name('sessions.show');
    
Route::post('/sessions/guest/clear', function (Illuminate\Http\Request $request) {
    $request->session()->forget('guest_session');
    return redirect('/sessions');
})->name('sessions.guest.clear');

Route::post('/sessions/{session_token}/end', [SessionController::class, 'end'])
    ->name('sessions.end');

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


Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
