@props([
    'title' => 'Untitled Task List',
    'createdAt' => null,
    'pendingTasks' => 0,
    'listId' => null,
    'color' => 'indigo',
])

{{-- folder-{color} sets the color. It is defined in resources/css/app.css. --}}
<article class="group relative min-w-0 pt-4 folder-{{ $color }}">

    {{-- Folder tab --}}
    <div class="folder-tab absolute top-0 left-0 h-8 w-28 rounded-t-xl"></div>

    {{-- Folder body: opens the list --}}
    <button
        type="button"
        class="task-list-trigger folder-body relative flex min-h-44 w-full flex-col justify-between rounded-xl rounded-tl-none p-5 text-left"
        data-list="{{ $title }}"
        data-list-id="{{ $listId }}"
    >
        <span class="block w-full pr-20 text-lg leading-snug font-semibold break-words">{{ $title }}</span>

        <span class="mt-6 flex w-full items-end justify-between gap-4">
            <span>
                <span class="pending-task-count block text-3xl font-semibold tabular-nums" data-list-id="{{ $listId }}">{{ $pendingTasks }}</span>
                <span class="text-sm">pending</span>
            </span>

            @if ($createdAt)
                <span class="text-right text-xs">Created<br>{{ $createdAt }}</span>
            @endif
        </span>
    </button>

    {{-- Edit and delete --}}
    <div class="absolute top-7 right-3 flex">
        <button
            type="button"
            class="edit-task-list icon-btn text-cosmos-text"
            data-list-id="{{ $listId }}"
            data-list-title="{{ $title }}"
            data-list-color="{{ $color }}"
            title="Edit name and color"
            aria-label="Edit {{ $title }}"
        >
            <i class="fa-solid fa-pen text-sm"></i>
        </button>

        <button
            type="button"
            class="delete-task-list icon-btn text-cosmos-text"
            data-list-id="{{ $listId }}"
            data-list-title="{{ $title }}"
            title="Delete task list"
            aria-label="Delete {{ $title }}"
        >
            <i class="fa-solid fa-trash text-sm"></i>
        </button>
    </div>
</article>
