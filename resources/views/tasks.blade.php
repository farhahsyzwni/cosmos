
@extends('layouts.app')

@section('title', 'Tasks')

@section('content')

<section class="min-h-[calc(100vh-70px)] bg-[#160F2C] px-3 py-[75px] text-white sm:px-5">

    <div class="mx-auto min-h-[620px] max-w-[1400px] rounded-[20px] bg-[#302851] px-5 pb-12 pt-6 sm:px-8 lg:px-12">

        {{-- Page heading --}}
        <div class="mb-10 flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">

            <h1 class="text-3xl font-extrabold uppercase tracking-wide">
                Aisyah's Task List
            </h1>

            <x-ui.button type="button" variant="primary" id="addTaskListBtn">
                + Add Task List
            </x-ui.button>
        </div>

        {{-- Existing task list cards --}}
        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">

            @forelse ($taskLists as $taskList)
            <button
                type="button"
                class="task-list-trigger w-full text-left"
                data-list="{{ $taskList->list_title }}"
            >
                <x-ui.tasklistcard
                    :title="$taskList->list_title"
                    :created-at="$taskList->created_at
                        ? \Carbon\Carbon::parse($taskList->created_at)->format('j/n/Y')
                        : null"
                    :pending-tasks="$taskList->pending_tasks"
                />
            </button>
            @empty
                <p class="col-span-full py-12 text-center text-[#D9D4E8]">
                    You haven't created any task lists yet.
                    Click Add Task List to get started!
                </p>
            @endforelse

        </div>

        
{{-- Individual Tasks Modal --}}
<div
    id="taskSection"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 p-4"
>

    <div class="relative max-h-[85vh] w-full max-w-5xl overflow-y-auto rounded-2xl bg-[#1A0E32] p-6 shadow-2xl sm:p-8">

        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">

            <div>
                <h2 id="selectedListTitle" class="text-2xl font-bold">
                    My Tasks
                </h2>

                <p class="mt-1 text-sm text-[#D9D4E8]">
                    Manage your tasks and deadlines.
                </p>
            </div>

            <div class="flex items-center gap-3">

                <button
                    id="addTaskBtn"
                    type="button"
                    class="rounded-xl bg-gradient-to-r from-[#593B9F] to-[#4090B3] px-5 py-3 font-semibold hover:brightness-110"
                >
                    + Add Task
                </button>

                <button
                    id="closeTaskSectionBtn"
                    type="button"
                    aria-label="Close task list"
                    class="rounded-xl bg-[#453A65] px-4 py-3 text-xl hover:bg-[#593B9F]"
                >
                    &times;
                </button>

            </div>

        </div>

        {{-- Tasks will be inserted here --}}
        <div id="taskContainer" class="space-y-3"></div>

        <p id="emptyTaskMessage" class="hidden py-8 text-center text-[#D9D4E8]">
            No tasks yet. Click Add Task to get started.
        </p>

    </div>

</div>


    </div>
</section>


{{-- Create Task List Modal --}}
<x-ui.modal id="taskListFormModal" title="Create Task List">

    <form action="{{ route('tasks.store') }}" method="POST" class="space-y-5">

        @csrf

        <div>
            <label for="list_title" class="mb-2 block font-semibold">
                Task List Name
            </label>

            <input
                id="list_title"
                name="list_title"
                type="text"
                required
                maxlength="255"
                placeholder="e.g. Assignment, Revision, Personal Tasks"
                class="w-full rounded-xl border border-[#593B9F] bg-[#1A0E32] p-3 text-white outline-none focus:border-[#8ECECE]"
            >
        </div>

        <div class="flex justify-end gap-3 pt-3">

            <button
                type="button"
                data-close-modal="taskListFormModal"
                class="rounded-xl bg-[#453A65] px-5 py-3"
            >
                Cancel
            </button>

            <button
                type="submit"
                class="rounded-xl bg-[#4090B3] px-6 py-3 font-semibold hover:brightness-110"
            >
                Create List
            </button>

        </div>

    </form>

</x-ui.modal>

{{-- Create/Edit Task Modal --}}
<x-ui.modal id="taskFormModal" title="Task Details">

    <form id="taskForm" class="space-y-5">

        <input type="hidden" id="editingTaskId">

        <div>
            <label for="taskTitle" class="mb-2 block font-semibold">
                Task Title
            </label>

            <input
                id="taskTitle"
                type="text"
                required
                maxlength="150"
                placeholder="Enter task title"
                class="w-full rounded-xl border border-[#593B9F] bg-[#1A0E32] p-3 text-white outline-none focus:border-[#8ECECE]"
            >
        </div>

        <div>
            <label for="taskDescription" class="mb-2 block font-semibold">
                Description
            </label>

            <textarea
                id="taskDescription"
                rows="3"
                placeholder="Enter task description (optional)"
                class="w-full rounded-xl border border-[#593B9F] bg-[#1A0E32] p-3 text-white outline-none focus:border-[#8ECECE]"
            ></textarea>
        </div>

        <div>
            <label for="taskDueDate" class="mb-2 block font-semibold">
                Due Date
            </label>

            <input
                id="taskDueDate"
                type="date"
                class="w-full rounded-xl border border-[#593B9F] bg-[#1A0E32] p-3 text-white outline-none focus:border-[#8ECECE]"
            >
        </div>

        <div class="flex justify-end gap-3 pt-3">

            <button
                type="button"
                data-close-modal="taskFormModal"
                class="rounded-xl bg-[#453A65] px-5 py-3"
            >
                Cancel
            </button>

            <button
                type="submit"
                class="rounded-xl bg-[#4090B3] px-6 py-3 font-semibold hover:brightness-110"
            >
                Save Task
            </button>

        </div>

    </form>

</x-ui.modal>

<script>
document.addEventListener('DOMContentLoaded', () => {

    const storageKey = 'cosmos_tasks_v1';

    let tasks = [];

    try {
        const stored = JSON.parse(localStorage.getItem(storageKey) || '[]');
        tasks = Array.isArray(stored) ? stored : [];
    } catch (error) {
        tasks = [];
    }

    let selectedList = null;

    const taskSection = document.getElementById('taskSection');
    const taskContainer = document.getElementById('taskContainer');
    const emptyMessage = document.getElementById('emptyTaskMessage');
    const taskForm = document.getElementById('taskForm');
    const closeTaskSectionBtn = document.getElementById('closeTaskSectionBtn');

    // Close task list popup
    closeTaskSectionBtn.addEventListener('click', () => {
        taskSection.classList.add('hidden');
        taskSection.classList.remove('flex');
    });
    
    function saveTasks() {
        localStorage.setItem(storageKey, JSON.stringify(tasks));
    }

    function openModal(id) {
        const modal = document.getElementById(id);

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal(id) {
        const modal = document.getElementById(id);

        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.querySelectorAll('[data-close-modal]').forEach(button => {
        button.addEventListener('click', () => {
            closeModal(button.dataset.closeModal);
        });
    });

    // Select a task list
    document.querySelectorAll('.task-list-trigger').forEach(button => {
        button.addEventListener('click', () => {

            selectedList = button.dataset.list;

            document.getElementById('selectedListTitle').textContent =
                selectedList;

            taskSection.classList.remove('hidden');
            taskSection.classList.add('flex');

            renderTasks();
        });
    });

    // Open create task modal
    document.getElementById('addTaskBtn').addEventListener('click', () => {

        taskForm.reset();

        document.getElementById('editingTaskId').value = '';

        openModal('taskFormModal');
    });

    // Create or update a task
    taskForm.addEventListener('submit', event => {

        event.preventDefault();

        if (!selectedList) return;

        const id = document.getElementById('editingTaskId').value;

        const title = document.getElementById('taskTitle').value.trim();
        const description = document.getElementById('taskDescription').value.trim();
        const dueDate = document.getElementById('taskDueDate').value;

        if (!title) return;

        if (id) {

            // Edit existing task
            const task = tasks.find(task => task.id === id);

            if (task) {
                task.title = title;
                task.description = description;
                task.dueDate = dueDate;
            }

        } else {

            // Create new task
            tasks.push({
                id: crypto.randomUUID(),
                list: selectedList,
                title: title,
                description: description,
                dueDate: dueDate,
                status: 'pending'
            });

        }

        saveTasks();
        renderTasks();
        closeModal('taskFormModal');
        taskForm.reset();

    });

    // Render all tasks belonging to selected list
    function renderTasks() {

        taskContainer.innerHTML = '';

        const filteredTasks = tasks.filter(
            task => task.list === selectedList
        );

        emptyMessage.classList.toggle(
            'hidden',
            filteredTasks.length > 0
        );

        filteredTasks.forEach(task => {

            const card = document.createElement('div');

            card.className =
                'flex flex-col gap-4 rounded-xl bg-[#302851] p-5 sm:flex-row sm:items-center sm:justify-between';

            const left = document.createElement('div');
            left.className = 'flex min-w-0 items-start gap-4';

            const checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.checked = task.status === 'completed';
            checkbox.className = 'mt-1 h-5 w-5 shrink-0 accent-[#8ECECE]';

            checkbox.addEventListener('change', () => {
                task.status = checkbox.checked ? 'completed' : 'pending';
                saveTasks();
                renderTasks();
            });

            const details = document.createElement('div');
            details.className = 'min-w-0 space-y-1';

            const title = document.createElement('h3');
            title.textContent = task.title;
            title.className = 'font-semibold break-words';

            if (task.status === 'completed') {
                title.classList.add('line-through', 'text-[#D9D4E8]');
            }

            const description = document.createElement('p');
            description.textContent = task.description || '';
            description.className = 'text-sm text-[#D9D4E8] break-words';

            const dueDate = document.createElement('p');
            dueDate.className = 'text-xs text-[#8ECECE]';

            dueDate.textContent = task.dueDate
                ? 'Due: ' + task.dueDate
                : 'No due date';

            const status = document.createElement('p');
            status.textContent = task.status === 'completed'
                ? 'Completed'
                : 'Pending';

            status.className = 'text-xs font-medium ' +
                (task.status === 'completed'
                    ? 'text-green-400'
                    : 'text-yellow-300');

            details.append(title, description, dueDate, status);
            left.append(checkbox, details);

            const actions = document.createElement('div');
            actions.className = 'flex shrink-0 gap-2';

            const editButton = document.createElement('button');
            editButton.type = 'button';
            editButton.textContent = 'Edit';
            editButton.className =
                'rounded-lg bg-[#4090B3] px-4 py-2 text-sm';

            editButton.addEventListener('click', () => {

                document.getElementById('editingTaskId').value = task.id;
                document.getElementById('taskTitle').value = task.title;
                document.getElementById('taskDescription').value =
                    task.description;
                document.getElementById('taskDueDate').value = task.dueDate;

                openModal('taskFormModal');
            });

            const deleteButton = document.createElement('button');
            deleteButton.type = 'button';
            deleteButton.textContent = 'Delete';
            deleteButton.className =
                'rounded-lg bg-red-700 px-4 py-2 text-sm';

            deleteButton.addEventListener('click', () => {

                if (!confirm('Are you sure you want to delete this task?')) {
                    return;
                }

                tasks = tasks.filter(item => item.id !== task.id);

                saveTasks();
                renderTasks();
            });

            actions.append(editButton, deleteButton);
            card.append(left, actions);
            taskContainer.appendChild(card);

        });
    }

        // Open create task list modal
        document.getElementById('addTaskListBtn').addEventListener('click', () => {
            openModal('taskListFormModal');
        });

});
</script>

@endsection