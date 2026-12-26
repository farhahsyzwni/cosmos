@props([
    'id',
    'selected' => 'indigo',
])

{{-- Folder color choices. The list is in app/Models/TaskList.php and the colors are in app.css. --}}
<fieldset>
    <legend class="field-label">Folder color</legend>

    <div class="flex flex-wrap gap-4">
        @foreach (\App\Models\TaskList::COLORS as $color)
            <input
                type="radio"
                id="{{ $id }}_{{ $color }}"
                name="folder_color"
                value="{{ $color }}"
                class="swatch folder-{{ $color }}"
                title="{{ ucfirst($color) }}"
                aria-label="{{ ucfirst($color) }}"
                @checked($color === $selected)
            >
        @endforeach
    </div>
</fieldset>
