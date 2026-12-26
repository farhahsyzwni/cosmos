@extends('layouts.app')

@section('title', 'Tasks')

@section('content')

{{-- Page header --}}
<header class="page-header flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
    <div class="min-w-0">
        <h1 class="page-title">Your To-Do Collection</h1>
        <p class="mt-2">Your task lists, all in one place. Open a folder to manage its tasks.</p>
    </div>

    <button type="button" id="addTaskListBtn" class="btn btn-primary">
        <i class="fa-solid fa-plus text-xs"></i>
        Add Task List
    </button>
</header>

<div class="page">

    {{-- Search --}}
    <div class="relative sm:max-w-sm">
        <i class="fa-solid fa-magnifying-glass pointer-events-none absolute top-1/2 left-4 -translate-y-1/2 text-sm text-cosmos-muted"></i>

        <input type="text" id="taskListSearch" class="field px-11" placeholder="Search your task lists" aria-label="Search your task lists" autocomplete="off">

        <button type="button" id="clearTaskListSearch" class="icon-btn absolute top-1/2 right-1 hidden -translate-y-1/2" aria-label="Clear search">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    {{-- Task lists --}}
    <div class="mt-8 grid gap-x-6 gap-y-8 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @forelse ($taskLists as $taskList)
            <x-ui.tasklistcard
                :title="$taskList->list_title"
                :list-id="$taskList->list_id"
                :color="$taskList->folder_color"
                :created-at="$taskList->created_at
                    ? \Carbon\Carbon::parse($taskList->created_at, 'UTC')
                        ->setTimezone(auth()->user()->timezone ?? 'UTC')
                        ->format('j M Y, g:i A')
                    : null"
                :pending-tasks="$taskList->pending_tasks"
            />
        @empty
            <p class="col-span-full border-y border-cosmos-line py-12 text-cosmos-muted">
                No task lists yet. Select "Add task list" to create your first one.
            </p>
        @endforelse
    </div>

    <p id="noTaskListResults" class="hidden border-y border-cosmos-line py-12 text-cosmos-muted">
        No task lists match your search.
    </p>
</div>

{{-- Tasks in the selected list --}}
<div
    id="taskSection"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 p-4"
    role="dialog"
    aria-modal="true"
    aria-labelledby="selectedListTitle"
>
    <div class="panel flex max-h-[85vh] w-full max-w-2xl flex-col shadow-2xl">

        <div class="flex items-center justify-between gap-4 border-b border-cosmos-line p-5 sm:px-6">
            <h2 id="selectedListTitle" class="min-w-0 text-xl font-semibold break-words">My Tasks</h2>

            <div class="flex shrink-0 items-center gap-2">
                <button id="addTaskBtn" type="button" class="btn btn-primary px-4">
                    <i class="fa-solid fa-plus text-xs"></i>
                    Add task
                </button>

                <button id="closeTaskSectionBtn" type="button" class="icon-btn -mr-2" aria-label="Close task list">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>
        </div>

        <div class="min-h-40 overflow-y-auto px-5 py-2 sm:px-6">
            {{-- Tasks will be inserted here --}}
            <div id="taskContainer" class="divide-y divide-cosmos-line"></div>

            <p id="emptyTaskMessage" class="hidden py-12 text-center text-sm text-cosmos-muted">
                No tasks in this list yet. Select "Add task" to create one.
            </p>
        </div>
    </div>
</div>

{{-- Create task list --}}
<x-ui.modal id="taskListFormModal" title="Create task list">
    <form action="{{ route('tasks.store') }}" method="POST" class="space-y-5">
        @csrf

        <div>
            <label for="list_title" class="field-label">List name</label>
            <input id="list_title" name="list_title" type="text" required maxlength="255" placeholder="e.g. Database revision" class="field">
        </div>

        <x-ui.colorpicker id="new_color" />

        <div class="flex justify-end gap-3 pt-2">
            <button type="button" data-close-modal="taskListFormModal" class="btn btn-quiet">Cancel</button>
            <button type="submit" class="btn btn-primary">Create list</button>
        </div>
    </form>
</x-ui.modal>

{{-- Edit task list --}}
<x-ui.modal id="renameTaskListModal" title="Edit task list">
    <form id="renameTaskListForm" method="POST" class="space-y-5">
        @csrf
        @method('PATCH')

        <div>
            <label for="rename_list_title" class="field-label">List name</label>
            <input id="rename_list_title" name="list_title" type="text" required maxlength="100" class="field">
        </div>

        <x-ui.colorpicker id="edit_color" />

        <div class="flex justify-end gap-3 pt-2">
            <button type="button" data-close-modal="renameTaskListModal" class="btn btn-quiet">Cancel</button>
            <button type="submit" class="btn btn-primary">Save changes</button>
        </div>
    </form>
</x-ui.modal>

{{-- Create or edit a task --}}
<x-ui.modal id="taskFormModal" title="Task details">
    <form id="taskForm" class="space-y-5">
        <input type="hidden" id="editingTaskId">

        <div>
            <label for="taskTitle" class="field-label">Title</label>
            <input id="taskTitle" type="text" required maxlength="150" class="field">
        </div>

        <div>
            <label for="taskDescription" class="field-label">Description (optional)</label>
            <textarea id="taskDescription" rows="3" class="field"></textarea>
        </div>

        <div>
            <label for="taskDueDate" class="field-label">Due date (optional)</label>
            <input id="taskDueDate" type="date" class="field">
        </div>

        <div class="flex justify-end gap-3 pt-2">
            <button type="button" data-close-modal="taskFormModal" class="btn btn-quiet">Cancel</button>
            <button type="submit" class="btn btn-primary">Save task</button>
        </div>
    </form>
</x-ui.modal>


@endsection

@push('scripts')
    @vite('resources/js/pages/tasks.js')
@endpush
