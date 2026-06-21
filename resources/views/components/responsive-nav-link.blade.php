@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full rounded-lg px-4 py-2 text-start text-base font-bold text-white bg-white/10 ring-1 ring-white/10 transition duration-150 ease-in-out'
            : 'block w-full rounded-lg px-4 py-2 text-start text-base font-semibold text-slate-300 hover:text-white hover:bg-white/10 focus:outline-none focus:text-white focus:bg-white/10 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
