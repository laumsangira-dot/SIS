@props(['variant' => 'default'])

@php
$baseClasses = 'inline-flex items-center px-2 py-0.5 rounded-sm text-xs font-semibold';

$variants = [
    'default' => 'bg-gray-100 text-gray-800',
    'primary' => 'bg-primary-light text-primary-dark',
    'success' => 'bg-success-bg text-success',
    'warning' => 'bg-warning-bg text-warning',
    'danger' => 'bg-danger-bg text-danger',
];

$classes = $baseClasses . ' ' . ($variants[$variant] ?? $variants['default']);
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</span>
