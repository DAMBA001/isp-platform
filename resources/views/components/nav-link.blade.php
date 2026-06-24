@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center rounded-lg bg-violet-400/15 px-3 py-2 text-sm font-bold leading-5 text-white ring-1 ring-violet-300/30 shadow-[0_0_16px_rgba(139,92,246,.18)] transition duration-150 ease-in-out'
            : 'inline-flex items-center rounded-lg px-3 py-2 text-sm font-semibold leading-5 text-slate-300 hover:bg-white/10 hover:text-white focus:outline-none focus:bg-white/10 focus:text-white transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
