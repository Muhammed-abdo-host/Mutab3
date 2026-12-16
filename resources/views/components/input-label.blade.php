@props(['value'])

<label {{ $attributes->merge(['class' => 'mb-2 block font-semibold text-sm text-ink']) }}>
    {{ $value ?? $slot }}
</label>
