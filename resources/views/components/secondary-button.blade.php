<button {{ $attributes->merge(['type' => 'button', 'class' => 'macho-secondary-action disabled:opacity-25']) }}>
    {{ $slot }}
</button>
