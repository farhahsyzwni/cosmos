@props([
    'padding' => 'p-6',
])

<div
    {{ $attributes->merge([
        'class' => "panel {$padding}"
    ]) }}
>
    {{ $slot }}
</div>