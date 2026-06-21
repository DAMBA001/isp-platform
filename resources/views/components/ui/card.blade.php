@props(['title' => null, 'subtitle' => null])

<section {{ $attributes->merge(['class' => 'macho-card']) }}>
    @if ($title || $subtitle)
        <div class="border-b border-slate-100 px-6 py-4">
            @if ($title)
                <h3 class="text-base font-bold text-slate-950">{{ $title }}</h3>
            @endif

            @if ($subtitle)
                <p class="mt-1 text-sm text-slate-500">{{ $subtitle }}</p>
            @endif
        </div>
    @endif

    <div class="p-6">
        {{ $slot }}
    </div>
</section>
