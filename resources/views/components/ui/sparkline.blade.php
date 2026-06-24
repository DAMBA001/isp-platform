@props(['values' => [], 'color' => '#22d3ee'])
@php
    $points = collect($values); $max = max(1, $points->max() ?: 1); $count = max(1, $points->count() - 1);
    $path = $points->map(fn ($value, $index) => ($index / $count * 100) . ',' . (34 - ($value / $max * 30)))->implode(' ');
@endphp
<svg {{ $attributes->merge(['class' => 'h-12 w-full overflow-visible']) }} viewBox="0 0 100 40" preserveAspectRatio="none" role="img" aria-label="Recent trend"><polyline points="{{ $path }}" fill="none" stroke="{{ $color }}" stroke-width="3" vector-effect="non-scaling-stroke" stroke-linecap="round" stroke-linejoin="round" /></svg>
