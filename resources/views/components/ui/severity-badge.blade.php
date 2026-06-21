@props(['severity' => 'info'])

@php
    $normalized = strtolower((string) $severity);
    $classes = match ($normalized) {
        'critical' => 'bg-red-100 text-red-800',
        'warning', 'high' => 'bg-amber-100 text-amber-800',
        'info', 'low' => 'bg-blue-100 text-blue-800',
        default => 'bg-slate-100 text-slate-700',
    };
@endphp

<span {{ $attributes->merge(['class' => 'macho-badge ' . $classes]) }}>
    {{ trim($slot) !== '' ? $slot : ucfirst(str_replace('_', ' ', $severity)) }}
</span>
