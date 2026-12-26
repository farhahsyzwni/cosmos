@props([
    'title' => null,
    'id' => 'task-modal',
])

<div
    id="{{ $id }}"
    {{ $attributes->merge([
        'class' => 'fixed inset-0 z-50 hidden items-center justify-center bg-black/60 p-4'
    ]) }}
    role="dialog"
    aria-modal="true"
    aria-label="{{ $title ?? 'Dialog' }}"
>
    <div class="panel max-h-[90vh] w-full max-w-md overflow-y-auto p-6 shadow-2xl">

        {{-- Header --}}
        <div class="mb-6 flex items-center justify-between gap-4">
            @if($title)
                <h2 class="text-xl font-semibold">{{ $title }}</h2>
            @endif

            <button type="button" data-close-modal="{{ $id }}" class="icon-btn -mr-2 ml-auto" aria-label="Close">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        {{-- Modal content --}}
        {{ $slot }}
    </div>
</div>
