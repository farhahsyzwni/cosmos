<?php
namespace App\Http\Controllers;

use App\Models\TaskList;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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
            'folder_color' => ['nullable', Rule::in(TaskList::COLORS)],
        ]);

        auth()->user()->taskLists()->create([
            'list_title' => $validated['list_title'],
            'folder_color' => $validated['folder_color'] ?? 'indigo',
            'created_at' => now(),
        ]);

        return redirect()->route('tasks.index')
            ->with('success', 'Task list created successfully!');
    }

    // Create an individual task
    public function storeTask(Request $request, $taskListId)
    {
        // Validate the selected task list belongs to the logged-in user
        $taskList = auth()->user()
            ->taskLists()
            ->where('list_id', $taskListId)
            ->firstOrFail();

        // Validate task details
        $validated = $request->validate([
            'task_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
        ]);

        // Save the task under the selected task list
        $task = $taskList->tasks()->create([
            'task_name' => $validated['task_name'],
            'description' => $validated['description'] ?? null,
            'due_date' => $validated['due_date'] ?? null,
            'status' => 'Pending',
            'created_at' => now(),
        ]);

        return response()->json([
            'message' => 'Task created successfully!',
            'task' => [
                'id' => $task->task_id,
                'title' => $task->task_name,
                'description' => $task->description,
                'dueDate' => $task->due_date?->format('Y-m-d'),
                'status' => 'pending',
            ],
        ], 201);
    }

    // Retrieve tasks belonging to a task list
    public function getTasks($taskListId)
    {
        // Make sure the task list belongs to the logged-in user
        $taskList = auth()->user()
            ->taskLists()
            ->where('list_id', $taskListId)
            ->firstOrFail();

        // Retrieve all tasks under this task list
        $tasks = $taskList->tasks()
            ->orderBy('task_id', 'asc')
            ->get();

        // Return the tasks as JSON
        return response()->json([
            'tasks' => $tasks->map(function ($task) {
                return [
                    'id' => $task->task_id,
                    'title' => $task->task_name,
                    'description' => $task->description,
                    'dueDate' => $task->due_date?->format('Y-m-d'),
                    'status' => strtolower($task->status),
                ];
            })->values(),
        ]);
    }

    // Update an existing task
public function updateTask(Request $request, $taskListId, $taskId)
{
    // Check that the task list belongs to the logged-in user
    $taskList = auth()->user()
        ->taskLists()
        ->where('list_id', $taskListId)
        ->firstOrFail();

    // Find the task inside the selected task list
    $task = $taskList->tasks()
        ->where('task_id', $taskId)
        ->firstOrFail();

    // Validate the submitted changes
    $validated = $request->validate([
        'task_name' => 'sometimes|required|string|max:255',
        'description' => 'sometimes|nullable|string',
        'due_date' => 'sometimes|nullable|date',
        'status' => 'sometimes|in:Pending,Completed',
    ]);

    // Update the completion timestamp when status changes
    if (isset($validated['status'])) {
        $validated['completed_at'] =
            $validated['status'] === 'Completed' ? now() : null;
    }

    // Save changes to the database
    $task->update($validated);

    // Return the updated task
    return response()->json([
        'message' => 'Task updated successfully!',
        'task' => [
            'id' => $task->task_id,
            'title' => $task->task_name,
            'description' => $task->description,
            'dueDate' => $task->due_date?->format('Y-m-d'),
            'status' => strtolower($task->status),
        ],
    ]);
}

// Delete an existing task
public function deleteTask($taskListId, $taskId)
{
    // Check that the task list belongs to the logged-in user
    $taskList = auth()->user()
        ->taskLists()
        ->where('list_id', $taskListId)
        ->firstOrFail();

    // Find the task inside the selected task list
    $task = $taskList->tasks()
        ->where('task_id', $taskId)
        ->firstOrFail();

    // Permanently delete the task
    $task->delete();

    return response()->json([
        'message' => 'Task deleted successfully!',
    ]);
}

// Update an existing task list
public function updateTaskList(Request $request, $taskListId)
{
    $taskList = auth()->user()
        ->taskLists()
        ->where('list_id', $taskListId)
        ->firstOrFail();

    $validated = $request->validate([
        'list_title' => 'required|string|max:100',
        'folder_color' => ['nullable', Rule::in(TaskList::COLORS)],
    ]);

    $taskList->update([
        'list_title' => $validated['list_title'],
        'folder_color' => $validated['folder_color'] ?? $taskList->folder_color,
    ]);

    return redirect()->route('tasks.index')
        ->with('success', 'Task list updated successfully!');
}

// Delete an existing task list
public function deleteTaskList($taskListId)
{
    $taskList = auth()->user()
        ->taskLists()
        ->where('list_id', $taskListId)
        ->firstOrFail();

    $taskList->delete();

    return response()->json([
    'message' => 'Task list deleted successfully!',
    ]);
}

}
