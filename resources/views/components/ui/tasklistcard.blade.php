@props([
    'title' => 'Untitled Task List',
    'createdAt' => null,
    'pendingTasks' => 0,
    'listId' => null,
])

<article class="group relative min-w-0 pt-7">

    {{-- Folder tab --}}
    <div class="absolute left-0 top-3 h-12 w-32 rounded-t-[8px] bg-[#1e5269] transition-colors duration-200 group-hover:bg-[#A0DEDE]">
    </div>

    {{-- Edit and Delete actions --}}
    <div class="absolute right-3 top-9 z-20 flex items-center gap-2">

        {{-- Edit button --}}
        <button
            type="button"
            class="edit-task-list flex h-9 w-9 items-center justify-center rounded-full bg-[#2c7696] text-white transition duration-200 hover:bg-[#327E9A]"
            data-list-id="{{ $listId }}"
            data-list-title="{{ $title }}"
            title="Rename task list"
            aria-label="Rename task list"
        >
            <i class="fa-solid fa-pen text-sm"></i>
        </button>

        {{-- Delete button --}}
        <button
            type="button"
            class="delete-task-list flex h-9 w-9 items-center justify-center rounded-full bg-[#2c7696] text-white transition duration-200 hover:bg-red-500"
            data-list-id="{{ $listId }}"
            data-list-title="{{ $title }}"
            title="Delete task list"
            aria-label="Delete task list"
        >
            <i class="fa-solid fa-trash text-sm"></i>
        </button>

    </div>

    {{-- Folder body --}}
    <button
        type="button"
        class="task-list-trigger relative block min-h-[186px] w-full rounded-[8px] border-t-[5px] border-[#1e5269] bg-[#2c7696] px-6 py-7 pt-12 text-left shadow-md transition-all duration-300 hover:-translate-y-1 hover:border-[#8ECECE] hover:shadow-[0_0_20px_rgba(142,206,206,0.35)] sm:px-7"
        data-list="{{ $title }}"
        data-list-id="{{ $listId }}"
    >

        {{-- Task list title --}}
        <h2 class="mb-4 break-words pr-16 font-sans text-xl font-extrabold uppercase leading-tight text-white sm:text-[22px]">
            {{ $title }}
        </h2>

        {{-- Task list information --}}
        <div class="text-sm font-semibold leading-snug text-white">
            @if ($createdAt)
                <p>Created at {{ $createdAt }}</p>
            @endif

            <p>
                <span
                    class="pending-task-count"
                    data-list-id="{{ $listId }}"
                >{{ $pendingTasks }}</span>
                Pending Tasks
            </p>
        </div>

    </button>
</article>