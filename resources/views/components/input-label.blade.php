@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-sm text-brand-navy-700']) }}>
    {{ $value ?? $slot }}
</label>
