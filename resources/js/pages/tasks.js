/*
 * Tasks page (resources/views/tasks.blade.php)
 *
 * Creating and editing a list are normal forms that reload the page.
 * Everything else uses fetch() to talk to TaskController without a reload.
 *
 * Order of this file:
 *   Setup, Edit list, Delete list, Open list, Save task, Draw tasks,
 *   Search, Create list
 */

document.addEventListener('DOMContentLoaded', () => {
    // ------------------------------------------------------------
    // Setup
    // ------------------------------------------------------------
    let tasks = [];

    let selectedList = null;

    let selectedListId = null;

    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    const taskSection = document.getElementById('taskSection');
    const taskContainer = document.getElementById('taskContainer');
    const emptyMessage = document.getElementById('emptyTaskMessage');
    const taskForm = document.getElementById('taskForm');
    const closeTaskSectionBtn = document.getElementById('closeTaskSectionBtn');

    // Update the pending task count on a task list card
    function updatePendingTaskCount(listId) {
        const counter = document.querySelector(`.pending-task-count[data-list-id="${listId}"]`);

        if (!counter) return;

        const pendingCount = tasks.filter(
            task => task.listId === String(listId) && task.status === 'pending',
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

    // ------------------------------------------------------------
    // Edit list
    // ------------------------------------------------------------
    // Open Rename Task List modal
    document.querySelectorAll('.edit-task-list').forEach(button => {
        button.addEventListener('click', () => {
            const listId = button.dataset.listId;
            const listTitle = button.dataset.listTitle;

            // Fill in the current task list title
            document.getElementById('rename_list_title').value = listTitle;

            // Select the current folder color
            document.getElementById(`edit_color_${button.dataset.listColor}`).checked = true;

            // Set the form URL for this specific task list
            document.getElementById('renameTaskListForm').action = `/task-lists/${listId}`;

            // Open the rename modal
            openModal('renameTaskListModal');
        });
    });

    // ------------------------------------------------------------
    // Delete list
    // ------------------------------------------------------------
    document.querySelectorAll('.delete-task-list').forEach(button => {
        button.addEventListener('click', async () => {
            const listId = button.dataset.listId;
            const listTitle = button.dataset.listTitle;

            // Ask for confirmation before deleting
            const confirmed = confirm(
                `Are you sure you want to delete "${listTitle}"? This will also delete all tasks inside it.`,
            );

            if (!confirmed) {
                return;
            }

            try {
                const response = await fetch(`/task-lists/${listId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        Accept: 'application/json',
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

    // ------------------------------------------------------------
    // Open list
    // ------------------------------------------------------------
    // Select a task list and retrieve its tasks from the database
    document.querySelectorAll('.task-list-trigger').forEach(button => {
        button.addEventListener('click', async () => {
            selectedList = button.dataset.list;
            selectedListId = button.dataset.listId;

            document.getElementById('selectedListTitle').textContent = selectedList;

            taskSection.classList.remove('hidden');
            taskSection.classList.add('flex');

            try {
                // Request tasks from Laravel
                const response = await fetch(`/task-lists/${selectedListId}/tasks`, {
                    method: 'GET',
                    headers: {
                        Accept: 'application/json',
                    },
                });

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || 'Unable to load tasks.');
                }

                // Remove previously loaded tasks for this list
                tasks = tasks.filter(task => task.listId !== String(selectedListId));

                // Add the tasks retrieved from the database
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

    // ------------------------------------------------------------
    // Save task
    // ------------------------------------------------------------
    // Open create task modal
    document.getElementById('addTaskBtn').addEventListener('click', () => {
        taskForm.reset();

        document.getElementById('editingTaskId').value = '';

        openModal('taskFormModal');
    });

    // Send task updates to Laravel
    async function updateTaskInDatabase(taskId, changes) {
        const response = await fetch(`/task-lists/${selectedListId}/tasks/${taskId}`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify(changes),
        });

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
                        Accept: 'application/json',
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

    // ------------------------------------------------------------
    // Draw tasks
    // ------------------------------------------------------------
    // Render all tasks belonging to selected list
    function renderTasks() {
        taskContainer.innerHTML = '';

        const filteredTasks = tasks.filter(task => task.listId === String(selectedListId));

        emptyMessage.classList.toggle('hidden', filteredTasks.length > 0);

        filteredTasks.forEach(task => {
            const card = document.createElement('div');

            card.className = 'flex items-start justify-between gap-3 py-4';

            const left = document.createElement('div');
            left.className = 'flex min-w-0 items-start gap-4';

            const checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.checked = task.status === 'completed';
            checkbox.className = 'check mt-0.5';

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
                title.classList.add('line-through', 'text-cosmos-muted');
            }

            const description = document.createElement('p');
            description.textContent = task.description || '';
            description.className = 'text-sm text-cosmos-muted break-words';

            const dueDate = document.createElement('p');
            dueDate.className = 'text-xs text-cosmos-aqua';

            dueDate.textContent = task.dueDate ? 'Due: ' + task.dueDate : 'No due date';

            const status = document.createElement('p');
            status.textContent = task.status === 'completed' ? 'Completed' : 'Pending';

            status.className =
                'text-xs font-medium ' +
                (task.status === 'completed' ? 'text-cosmos-muted' : 'text-cosmos-amber');

            details.append(title, description, dueDate, status);
            left.append(checkbox, details);

            const actions = document.createElement('div');
            actions.className = '-mt-2 flex shrink-0';

            const editButton = document.createElement('button');
            editButton.type = 'button';
            editButton.innerHTML = '<i class="fa-solid fa-pen text-sm"></i>';
            editButton.title = 'Edit';
            editButton.setAttribute('aria-label', 'Edit task');
            editButton.className = 'icon-btn';

            editButton.addEventListener('click', () => {
                document.getElementById('editingTaskId').value = task.id;
                document.getElementById('taskTitle').value = task.title;
                document.getElementById('taskDescription').value = task.description;
                document.getElementById('taskDueDate').value = task.dueDate;

                openModal('taskFormModal');
            });

            const deleteButton = document.createElement('button');
            deleteButton.type = 'button';
            deleteButton.innerHTML = '<i class="fa-solid fa-trash text-sm"></i>';
            deleteButton.title = 'Delete';
            deleteButton.setAttribute('aria-label', 'Delete task');
            deleteButton.className = 'icon-btn hover:text-cosmos-danger';

            deleteButton.addEventListener('click', async () => {
                if (!confirm('Are you sure you want to delete this task?')) {
                    return;
                }

                try {
                    // Send DELETE request to Laravel
                    const response = await fetch(`/task-lists/${selectedListId}/tasks/${task.id}`, {
                        method: 'DELETE',
                        headers: {
                            Accept: 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                    });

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

    // ------------------------------------------------------------
    // Search
    // ------------------------------------------------------------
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

    // ------------------------------------------------------------
    // Create list
    // ------------------------------------------------------------
    // Open create task list modal
    document.getElementById('addTaskListBtn').addEventListener('click', () => {
        openModal('taskListFormModal');
    });
});
