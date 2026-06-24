@props(['value' => 0, 'label' => null, 'size' => 'h-20 w-20'])
@php $safeValue = max(0, min(100, (int) $value)); @endphp
<div {{ $attributes->merge(['class' => "relative inline-grid {$size} place-items-center rounded-full p-1"]) }} style="background: conic-gradient(#22d3ee {{ $safeValue }}%, #dbe5ef 0);">
    <div class="grid h-full w-full place-items-center rounded-full bg-white text-center shadow-inner">
        <span class="text-lg font-black tracking-tight text-slate-950">{{ $label ?? $safeValue . '%' }}</span>
    </div>
</div>
