@props([
    'type' => 'button',
    'variant' => 'primary',
])

@php
    $baseClasses = "inline-flex items-center justify-center rounded-lg px-4 py-2 font-semibold transition duration-200 focus:outline-none focus:ring-2 focus:ring-cosmos-aqua focus:ring-offset-2 focus:ring-offset-cosmos-bg disabled:cursor-not-allowed disabled:opacity-50 ";

    $variantClasses = match ($variant) {
        // Main actions: Cosmos gradient
        'primary' => "bg-gradient-to-r from-cosmos-purple to-cosmos-blue text-white hover:brightness-110",

        // Regular actions: Purple with aqua text
        'secondary' => "border border-[#51436F] bg-cosmos-surface text-cosmos-aqua hover:bg-[#3B315E] hover:border-cosmos-aqua",

        // Less important actions: Transparent
        'outline' => "border border-cosmos-aqua/60 bg-transparent text-white hover:bg-cosmos-aqua/10",

        // Destructive actions
        'danger' => "bg-red-600 text-white hover:bg-red-700",

        // Minimal actions
        'ghost' => "bg-transparent text-cosmos-muted hover:bg-cosmos-surface hover:text-white",

        default => "bg-gradient-to-r from-cosmos-purple to-cosmos-blue text-white hover:brightness-110",
    };
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => $baseClasses . $variantClasses]) }}>
    {{ $slot }}
</button>
