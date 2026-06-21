<button {{ $attributes->merge(['type' => 'submit', 'class' => 'macho-primary-action']) }}>
    {{ $slot }}
</button>
