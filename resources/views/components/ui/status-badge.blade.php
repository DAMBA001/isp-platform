@props(['status' => 'unknown'])

@php
    $normalized = strtolower((string) $status);
    $classes = match ($normalized) {
        'online', 'active', 'success', 'completed', 'resolved', 'healthy', 'sent' => 'border-emerald-200 bg-emerald-50 text-emerald-800',
        'offline', 'missing', 'failed', 'critical', 'open' => 'border-red-200 bg-red-50 text-red-800',
        'warning', 'pending', 'flapping', 'suppressed' => 'border-amber-200 bg-amber-50 text-amber-800',
        default => 'border-slate-200 bg-slate-100 text-slate-700',
    };
@endphp

<span {{ $attributes->merge(['class' => 'macho-badge ' . $classes]) }}>
    {{ trim($slot) !== '' ? $slot : ucfirst(str_replace('_', ' ', $status)) }}
</span>
