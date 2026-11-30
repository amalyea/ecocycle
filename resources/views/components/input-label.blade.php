@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-sm font-semibold text-forest']) }}>
    {{ $value ?? $slot }}
</label>