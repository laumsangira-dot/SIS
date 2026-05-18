@props(['variant' => 'primary', 'type' => 'button'])

@php
$baseClasses = 'inline-flex items-center justify-center px-4 py-2 font-medium text-sm transition-colors rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed';

$variants = [
    'primary' => 'bg-primary text-white hover:bg-primary-dark focus:ring-primary',
    'secondary' => 'bg-white text-navy border border-border hover:bg-gray-50 focus:ring-primary',
    'ghost' => 'bg-transparent text-primary hover:bg-primary/10 focus:ring-primary',
    'danger' => 'bg-danger text-white hover:bg-danger/90 focus:ring-danger',
];

$classes = $baseClasses . ' ' . ($variants[$variant] ?? $variants['primary']);
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</button>
