@props(['label', 'value', 'href' => null, 'hint' => null])

@php
    $tag = $href ? 'a' : 'div';
@endphp

<{{ $tag }} @if ($href) href="{{ $href }}" @endif {{ $attributes->merge(['class' => 'macho-kpi block']) }}>
    <p class="text-sm font-medium text-slate-500">{{ $label }}</p>
    <p class="mt-2 text-3xl font-black tracking-tight text-slate-950">{{ $value }}</p>
    @if ($hint)
        <p class="mt-3 text-xs font-bold text-cyan-700">{{ $hint }}</p>
    @endif
</{{ $tag }}>
