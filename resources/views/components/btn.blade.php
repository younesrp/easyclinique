@props(['variant' => 'primary', 'type' => 'button'])

@php
$variants = [
    'primary' => 'bg-primary hover:bg-primary-dark text-white shadow-sm',
    'danger'  => 'bg-danger hover:bg-red-700 text-white shadow-sm',
    'outline' => 'border border-primary text-primary hover:bg-primary-light',
    'ghost'   => 'text-ink-muted hover:bg-gray-100 hover:text-ink',
    'success' => 'bg-accent hover:bg-green-600 text-white shadow-sm',
];
@endphp

<button
    type="{{ $type }}"
    {{ $attributes->merge(['class' => 'inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-medium transition-colors duration-150 disabled:opacity-50 disabled:cursor-not-allowed ' . ($variants[$variant] ?? $variants['primary'])]) }}
>
    {{ $slot }}
</button>
