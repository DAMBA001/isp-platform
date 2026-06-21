@props(['status' => 'unknown'])

@php
    $normalized = strtolower((string) $status);
    $classes = match ($normalized) {
        'online', 'active', 'success', 'completed', 'resolved', 'healthy' => 'bg-emerald-100 text-emerald-800',
        'offline', 'missing', 'failed', 'critical', 'open' => 'bg-red-100 text-red-800',
        'warning', 'pending', 'flapping' => 'bg-amber-100 text-amber-800',
        default => 'bg-slate-100 text-slate-700',
    };
@endphp

<span {{ $attributes->merge(['class' => 'macho-badge ' . $classes]) }}>
    {{ trim($slot) !== '' ? $slot : ucfirst(str_replace('_', ' ', $status)) }}
</span>
