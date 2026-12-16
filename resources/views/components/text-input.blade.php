@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'rounded-xl border-line shadow-sm focus:border-brand focus:ring-brand']) }}>
