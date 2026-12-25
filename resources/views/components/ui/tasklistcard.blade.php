@props([
    'title' => 'Untitled Task List',
    'createdAt' => null,
    'pendingTasks' => 0,
    'listId' => null,
])

<article class="group relative min-w-0 pt-5">

   {{-- Folder tab --}}
    <div
        class="absolute left-0 top-0 z-0 h-11 w-36 rounded-tl-[8px]
               bg-[#3B315E]
                transition-all duration-300
                group-hover:bg-[#493B70]
                group-hover:brightness-125"
        style="
            clip-path: polygon(0 0, 72% 0, 88% 42%, 100% 42%, 100% 100%, 0 100%);
        "
    ></div>

    {{-- Edit and Delete actions --}}
    <div class="absolute right-3 top-7 z-20 flex items-center gap-1.5">

        {{-- Edit button --}}
        <button
            type="button"
            class="edit-task-list flex h-8 w-8 items-center justify-center rounded-full bg-[#302851] text-white transition duration-200 hover:bg-[#327E9A]"
            data-list-id="{{ $listId }}"
            data-list-title="{{ $title }}"
            title="Rename task list"
            aria-label="Rename task list"
        >
            <i class="fa-solid fa-pen text-xs"></i>
        </button>

        {{-- Delete button --}}
        <button
            type="button"
            class="delete-task-list flex h-8 w-8 items-center justify-center rounded-full bg-[#302851] text-white transition duration-200 hover:bg-red-500"
            data-list-id="{{ $listId }}"
            data-list-title="{{ $title }}"
            title="Delete task list"
            aria-label="Delete task list"
        >
            <i class="fa-solid fa-trash text-xs"></i>
        </button>

    </div>

    {{-- Folder body --}}
    <button
        type="button"
        class="task-list-trigger relative z-10 block min-h-[150px] w-full border border-cosmos-task-border rounded-[6px] bg-[#302851] px-5 pb-5 pt-9 text-left shadow-md transition-all duration-300 hover:-translate-y-1 hover:border-[#8ECECE] hover:shadow-[0_0_20px_rgba(142,206,206,0.35)] sm:px-6"
        data-list="{{ $title }}"
        data-list-id="{{ $listId }}"
    >

        {{-- Task list title --}}
        <h2 class="mb-3 break-words pr-16 font-sans text-lg font-bold leading-tight text-white">
            {{ $title }}
        </h2>

        {{-- Task list information --}}
        <div class="text-xs font-semibold leading-snug text-[#8ECECE] space-y-1">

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
