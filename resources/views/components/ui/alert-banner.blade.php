@props(['tone' => 'success'])

@php
    $classes = match ($tone) {
        'danger', 'error' => 'macho-alert-danger',
        'warning' => 'macho-alert-warning',
        default => 'macho-alert-success',
    };
@endphp

<div {{ $attributes->merge(['class' => 'macho-alert ' . $classes]) }}>{{ $slot }}</div>
