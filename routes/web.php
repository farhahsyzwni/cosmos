<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
});


// Rename a task list
Route::patch('/task-lists/{taskListId}', [TaskController::class, 'updateTaskList'])
    ->middleware('auth')
    ->name('tasks.lists.update');

// Delete a task list
Route::delete('/task-lists/{taskListId}', [TaskController::class, 'deleteTaskList'])
    ->middleware('auth')
    ->name('tasks.lists.destroy');

Route::get('/tasks', [TaskController::class, 'index'])
    ->middleware('auth')
    ->name('tasks.index');

Route::post('/tasks', [TaskController::class, 'store'])
    ->middleware('auth')
    ->name('tasks.store');

// Create an individual task
Route::post('/task-lists/{taskListId}/tasks', [TaskController::class, 'storeTask'])
    ->middleware('auth')
    ->name('tasks.items.store');

// Retrieve tasks belonging to a task list
Route::get('/task-lists/{taskListId}/tasks', [TaskController::class, 'getTasks'])
    ->middleware('auth')
    ->name('tasks.items.index');

// Update an existing task
Route::patch('/task-lists/{taskListId}/tasks/{taskId}', [TaskController::class, 'updateTask'])
    ->middleware('auth')
    ->name('tasks.items.update');

// Delete an existing task
Route::delete('/task-lists/{taskListId}/tasks/{taskId}', [TaskController::class, 'deleteTask'])
    ->middleware('auth')
    ->name('tasks.items.destroy');
    
Route::get('/sessions', function () {
    return view('sessions');
})->name('sessions');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');
