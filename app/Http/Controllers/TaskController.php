<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $taskLists = auth()->user()
            ->taskLists()
            ->withCount([
                'tasks as pending_tasks' => function ($query) {
                    $query->where('status', 'Pending');
                }
            ])
            ->get();

        return view('tasks', compact('taskLists'));
    }

    // Create a new task list
    public function store(Request $request)
    {
        $validated = $request->validate([
            'list_title' => 'required|string|max:255',
        ]);

        auth()->user()->taskLists()->create([
            'list_title' => $validated['list_title'],
            'created_at' => now(),
        ]);

        return redirect()->route('tasks.index')
            ->with('success', 'Task list created successfully!');
    }
}
