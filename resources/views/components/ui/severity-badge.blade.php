@props(['severity' => 'info'])

@php
    $normalized = strtolower((string) $severity);
    $classes = match ($normalized) {
        'critical' => 'border-red-200 bg-red-50 text-red-800',
        'warning', 'medium', 'high' => 'border-amber-200 bg-amber-50 text-amber-800',
        'info', 'low' => 'border-blue-200 bg-blue-50 text-blue-800',
        default => 'border-slate-200 bg-slate-100 text-slate-700',
    };
@endphp

<span {{ $attributes->merge(['class' => 'macho-badge ' . $classes]) }}>
    {{ trim($slot) !== '' ? $slot : ucfirst(str_replace('_', ' ', $severity)) }}
</span>
