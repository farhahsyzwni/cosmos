@extends('layouts.app')

@section('title', 'Tasks')

@section('content')

<section class="min-h-[calc(100vh-60px)] bg-cosmos-task-bg px-6 py-10 text-cosmos-task-text lg:px-10">

    <div class="mx-auto w-full pb-12">

    {{-- TASK COLLECTIONS HEADER --}}
    <div class="mb-8">

         {{-- Section Title --}}
                <p class="text-xs font-semibold tracking-[0.18em] text-[#8ECECE]">
                    YOUR TASK LISTS, ALL IN ONE PLACE
                </p>

        <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">

            <h2 class="shrink-0 text-2xl font-bold tracking-tight">
                Your To-Do Collection
            </h2>

            {{-- Actions and Search --}}
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">

                {{-- Search --}}
                <div class="flex w-full items-center gap-3 rounded-lg border border-cosmos-task-border bg-cosmos-task-panel px-4 py-2.5 transition duration-200 focus-within:border-cosmos-task-lavender sm:w-64">

                    <i class="fa-solid fa-magnifying-glass text-sm text-cosmos-task-lavender"></i>

                    <input
                        type="text"
                        id="taskListSearch"
                        placeholder="Search task lists..."
                        class="w-full bg-transparent text-sm text-cosmos-task-text outline-none placeholder:text-cosmos-task-muted"
                        autocomplete="off"
                    >

                    <button
                        type="button"
                        id="clearTaskListSearch"
                        class="hidden text-cosmos-task-muted transition hover:text-cosmos-task-lavender"
                        aria-label="Clear search"
                    >
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                {{-- Add Task List --}}
                <button
                    type="button"
                    id="addTaskListBtn"
                    class="rounded-lg bg-gradient-to-r from-[#593B9F] to-[#4090B3] px-5 py-3 text-sm font-semibold text-white transition hover:brightness-110"
                >
                    <i class="fa-solid fa-plus text-xs"></i>
                    Add Task List
                </button>

            </div>
        </div>

         {{-- Divider --}}
                <div class="mt-7 border-t border-white/10 pt-5">

    </div>

    {{-- TASK LIST CARDS --}}
    <div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">

            @forelse ($taskLists as $taskList)

                <x-ui.tasklistcard
                    :title="$taskList->list_title"
                    :list-id="$taskList->list_id"
                    :created-at="$taskList->created_at
                        ? \Carbon\Carbon::parse($taskList->created_at, 'UTC')
                            ->setTimezone(auth()->user()->timezone ?? 'UTC')
                            ->format('j/n/Y, g:i A')
                        : null"
                    :pending-tasks="$taskList->pending_tasks"
                />

            @empty

                <p class="col-span-full py-16 text-center text-cosmos-task-muted">
                    You haven't created any task lists yet.
                    Click Add Task List to get started!
                </p>

            @endforelse

        </div>

        <p
            id="noTaskListResults"
            class="hidden py-8 text-center text-cosmos-task-muted"
        >
            No task lists found. Try another search!
        </p>

    </div>

        {{-- INDIVIDUAL TASKS MODAL --}}
        <div
            id="taskSection"
            class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 p-4"
        >

            <div class="relative max-h-[85vh] w-full max-w-5xl overflow-y-auto rounded-xl border border-cosmos-task-border bg-cosmos-task-panel p-6 shadow-2xl sm:p-8">

                <div class="mb-6 flex flex-wrap items-center justify-between gap-4">

                    <div>
                        <h2 id="selectedListTitle" class="text-2xl font-bold">
                            My Tasks
                        </h2>

                        <p class="mt-1 text-sm text-cosmos-task-muted">
                            Manage your tasks and deadlines.
                        </p>
                    </div>

                    <div class="flex items-center gap-3">

                        <button
                            id="addTaskBtn"
                            type="button"
                            class="rounded-lg bg-[#2c7696] px-4 py-2 text-sm font-semibold text-white transition hover:brightness-110"
                        >
                            + Add Task
                        </button>

                        <button
                            id="closeTaskSectionBtn"
                            type="button"
                            aria-label="Close task list"
                            class="rounded-lg bg-cosmos-task-tab px-4 py-3 text-xl text-cosmos-task-text transition hover:bg-cosmos-task-border"
                        >
                            &times;
                        </button>

                    </div>

                </div>

                {{-- Tasks inserted through JavaScript --}}
                <div id="taskContainer" class="space-y-3"></div>

                <p id="emptyTaskMessage" class="hidden py-8 text-center text-cosmos-task-muted">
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

{{-- Rename Task List Modal --}}
<x-ui.modal id="renameTaskListModal" title="Rename Task List">

    <form
        id="renameTaskListForm"
        method="POST"
        class="space-y-5"
    >

        @csrf
        @method('PATCH')

        <div>
            <label for="rename_list_title" class="mb-2 block font-semibold">
                Task List Name
            </label>

            <input
                id="rename_list_title"
                name="list_title"
                type="text"
                required
                maxlength="100"
                placeholder="Enter a new task list name"
                class="w-full rounded-xl border border-[#593B9F] bg-[#1A0E32] p-3 text-white outline-none focus:border-[#8ECECE]"
            >
        </div>

        <div class="flex justify-end gap-3 pt-3">

            <button
                type="button"
                data-close-modal="renameTaskListModal"
                class="rounded-xl bg-[#453A65] px-5 py-3"
            >
                Cancel
            </button>

            <button
                type="submit"
                class="rounded-xl bg-[#4090B3] px-6 py-3 font-semibold hover:brightness-110"
            >
                Save Changes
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

    let tasks = [];

    let selectedList = null;

    let selectedListId = null;

    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        .getAttribute('content');

    const taskSection = document.getElementById('taskSection');
    const taskContainer = document.getElementById('taskContainer');
    const emptyMessage = document.getElementById('emptyTaskMessage');
    const taskForm = document.getElementById('taskForm');
    const closeTaskSectionBtn = document.getElementById('closeTaskSectionBtn');

    // Update the pending task count on a task list card
function updatePendingTaskCount(listId) {

    const counter = document.querySelector(
        `.pending-task-count[data-list-id="${listId}"]`
    );

    if (!counter) return;

    const pendingCount = tasks.filter(task =>
        task.listId === String(listId) &&
        task.status === 'pending'
    ).length;

    counter.textContent = pendingCount;
}

    // Close task list popup
    closeTaskSectionBtn.addEventListener('click', () => {
        taskSection.classList.add('hidden');
        taskSection.classList.remove('flex');
    });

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

    // Open Rename Task List modal
    document.querySelectorAll('.edit-task-list').forEach(button => {

        button.addEventListener('click', () => {

            const listId = button.dataset.listId;
            const listTitle = button.dataset.listTitle;

            // Fill in the current task list title
            document.getElementById('rename_list_title').value = listTitle;

            // Set the form URL for this specific task list
            document.getElementById('renameTaskListForm').action =
                `/task-lists/${listId}`;

            // Open the rename modal
            openModal('renameTaskListModal');

        });

    });

// Delete a task list
document.querySelectorAll('.delete-task-list').forEach(button => {

    button.addEventListener('click', async () => {

        const listId = button.dataset.listId;
        const listTitle = button.dataset.listTitle;

        // Ask for confirmation before deleting
        const confirmed = confirm(
            `Are you sure you want to delete "${listTitle}"? This will also delete all tasks inside it.`
        );

        if (!confirmed) {
            return;
        }

        try {
            const response = await fetch(`/task-lists/${listId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
            });

            if (!response.ok) {
                throw new Error('Failed to delete task list.');
            }

            // Refresh the page to update the task list
            window.location.reload();

            // Show success message if task list is deleted successfully
            alert('Task list deleted successfully!');

        } catch (error) {
            console.error(error);
            alert('Something went wrong. Please try again.');
        }

    });

});

// Select a task list and retrieve its tasks from the database
document.querySelectorAll('.task-list-trigger').forEach(button => {
    button.addEventListener('click', async () => {

        selectedList = button.dataset.list;
        selectedListId = button.dataset.listId;

        document.getElementById('selectedListTitle').textContent =
            selectedList;

        taskSection.classList.remove('hidden');
        taskSection.classList.add('flex');

        try {

            // Request tasks from Laravel
            const response = await fetch(
                `/task-lists/${selectedListId}/tasks`,
                {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                    },
                }
            );

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || 'Unable to load tasks.');
            }

            // Remove previously loaded tasks for this list
            tasks = tasks.filter(
                task => task.listId !== String(selectedListId)
            );

            // Add the tasks retrieved from MySQL
            result.tasks.forEach(task => {
                tasks.push({
                    id: String(task.id),
                    listId: String(selectedListId),
                    list: selectedList,
                    title: task.title,
                    description: task.description || '',
                    dueDate: task.dueDate || '',
                    status: task.status,
                });
            });

            renderTasks();

        } catch (error) {
            console.error('Task retrieval error:', error);
            alert(error.message || 'Unable to load tasks. Please try again.');
        }

    });
});

    // Open create task modal
    document.getElementById('addTaskBtn').addEventListener('click', () => {

        taskForm.reset();

        document.getElementById('editingTaskId').value = '';

        openModal('taskFormModal');
    });

// Send task updates to Laravel
async function updateTaskInDatabase(taskId, changes) {

    const response = await fetch(
        `/task-lists/${selectedListId}/tasks/${taskId}`,
        {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify(changes),
        }
    );

    const result = await response.json();

    if (!response.ok) {
        throw new Error(result.message || 'Unable to update task.');
    }

    return result.task;
}

// Create or update a task
taskForm.addEventListener('submit', async event => {

    event.preventDefault();

    if (!selectedListId) return;

    const id = document.getElementById('editingTaskId').value;

    const title = document.getElementById('taskTitle').value.trim();
    const description = document.getElementById('taskDescription').value.trim();
    const dueDate = document.getElementById('taskDueDate').value;

    if (!title) return;

    try {

        if (id) {

            // EDIT an existing task in the database
            const updatedTask = await updateTaskInDatabase(id, {
                task_name: title,
                description: description,
                due_date: dueDate || null,
            });

            // Update the task in the current display
            const task = tasks.find(task => task.id === String(id));

            if (task) {
                task.title = updatedTask.title;
                task.description = updatedTask.description || '';
                task.dueDate = updatedTask.dueDate || '';
                task.status = updatedTask.status;
            }

        } else {

            // CREATE a new task in the database
            const response = await fetch(`/task-lists/${selectedListId}/tasks`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    task_name: title,
                    description: description,
                    due_date: dueDate || null,
                }),
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || 'Unable to create task.');
            }

            tasks.push({
                id: String(result.task.id),
                listId: String(selectedListId),
                list: selectedList,
                title: result.task.title,
                description: result.task.description || '',
                dueDate: result.task.dueDate || '',
                status: result.task.status,
            });

        }

        renderTasks();
        updatePendingTaskCount(selectedListId);

        closeModal('taskFormModal');
        taskForm.reset();

    } catch (error) {
        console.error('Task save error:', error);
        alert(error.message || 'Something went wrong. Please try again.');
    }

});

    // Render all tasks belonging to selected list
    function renderTasks() {

        taskContainer.innerHTML = '';

        const filteredTasks = tasks.filter(
            task => task.listId === String(selectedListId)
        );

        emptyMessage.classList.toggle(
            'hidden',
            filteredTasks.length > 0
        );

        filteredTasks.forEach(task => {

            const card = document.createElement('div');

            card.className =
               'flex flex-col gap-4 rounded-lg border border-[#51436F] bg-[#3b335a] p-5 transition-colors duration-200 sm:flex-row sm:items-center sm:justify-between';

            const left = document.createElement('div');
            left.className = 'flex min-w-0 items-start gap-4';

            const checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.checked = task.status === 'completed';
            checkbox.className = 'mt-1 h-5 w-5 shrink-0 accent-[#8ECECE]';

            checkbox.addEventListener('change', async () => {

    const newStatus = checkbox.checked ? 'Completed' : 'Pending';

    try {

        // Update task status in the database
        const updatedTask = await updateTaskInDatabase(task.id, {
            status: newStatus,
        });

        task.status = updatedTask.status;

        renderTasks();
        updatePendingTaskCount(selectedListId);

    } catch (error) {

        console.error('Task status update error:', error);

        // Restore checkbox if the update fails
        checkbox.checked = task.status === 'completed';

        alert(error.message || 'Unable to update task status.');

    }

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
                'rounded-lg bg-[#2c7696] px-4 py-2 text-sm';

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

deleteButton.addEventListener('click', async () => {

    if (!confirm('Are you sure you want to delete this task?')) {
        return;
    }

    try {

        // Send DELETE request to Laravel
        const response = await fetch(
            `/task-lists/${selectedListId}/tasks/${task.id}`,
            {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
            }
        );

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || 'Unable to delete task.');
        }

        // Remove the deleted task from the current display
        tasks = tasks.filter(item => item.id !== task.id);

        renderTasks();
        updatePendingTaskCount(selectedListId);

    } catch (error) {

        console.error('Task deletion error:', error);

        alert(error.message || 'Unable to delete task. Please try again.');

    }

});

            actions.append(editButton, deleteButton);
            card.append(left, actions);
            taskContainer.appendChild(card);

        });
    }

    // Search task lists by name
        const taskListSearch = document.getElementById('taskListSearch');
        const clearTaskListSearch = document.getElementById('clearTaskListSearch');
        const noTaskListResults = document.getElementById('noTaskListResults');

        if (taskListSearch) {

            function filterTaskLists() {
                const searchTerm = taskListSearch.value.trim().toLowerCase();
                let visibleCount = 0;

                document.querySelectorAll('.task-list-trigger').forEach(button => {
                    const listName = button.dataset.list.toLowerCase();
                    const card = button.closest('article');
                    const matches = listName.includes(searchTerm);

                    card.classList.toggle('hidden', !matches);

                    if (matches) {
                        visibleCount++;
                    }
                });

                noTaskListResults?.classList.toggle('hidden', visibleCount > 0);

                // Show X only when the search field contains text
                clearTaskListSearch?.classList.toggle('hidden', searchTerm.length === 0);
            }

            taskListSearch.addEventListener('input', filterTaskLists);

            clearTaskListSearch?.addEventListener('click', () => {
                taskListSearch.value = '';
                filterTaskLists();
                taskListSearch.focus();
            });
        }

        // Open create task list modal
        document.getElementById('addTaskListBtn').addEventListener('click', () => {
            openModal('taskListFormModal');
        });

});
</script>

@endsection