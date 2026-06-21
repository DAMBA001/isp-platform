@props(['value' => 0])

<div {{ $attributes->merge(['class' => 'macho-progress']) }}>
    <div class="macho-progress-fill" style="width: {{ max(0, min(100, (int) $value)) }}%"></div>
</div>
