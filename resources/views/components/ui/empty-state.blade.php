@props(['title', 'message' => null, 'action' => null, 'href' => null])

<div {{ $attributes->merge(['class' => 'macho-empty']) }}>
    <p class="text-xs font-bold uppercase tracking-[0.18em] text-cyan-700">Next action</p>
    <h3 class="mt-2 text-lg font-bold text-slate-950">{{ $title }}</h3>

    @if ($message)
        <p class="mx-auto mt-2 max-w-2xl text-sm text-slate-500">{{ $message }}</p>
    @endif

    @if ($action && $href)
        <a href="{{ $href }}" class="macho-primary-action mt-5">
            {{ $action }}
        </a>
    @endif
</div>
