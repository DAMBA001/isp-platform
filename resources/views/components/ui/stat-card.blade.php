@props(['label', 'value', 'href' => null, 'hint' => null, 'icon' => null])

@php
    $tag = $href ? 'a' : 'div';
@endphp

<{{ $tag }} @if ($href) href="{{ $href }}" @endif {{ $attributes->merge(['class' => 'macho-kpi block']) }}>
    <div class="flex items-start justify-between gap-3"><p class="text-sm font-medium text-slate-500">{{ $label }}</p>@if ($icon)<span class="grid h-9 w-9 place-items-center rounded-xl bg-cyan-50 text-cyan-700 ring-1 ring-cyan-100"><x-ui.icon :name="$icon" class="h-5 w-5" /></span>@endif</div>
    <p class="mt-2 text-3xl font-black tracking-tight text-slate-950">{{ $value }}</p>
    @if ($hint)
        <p class="mt-3 text-xs font-bold text-cyan-700">{{ $hint }}</p>
    @endif
</{{ $tag }}>
