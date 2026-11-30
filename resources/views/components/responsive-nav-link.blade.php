@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-brand-navy-600 text-start text-base font-medium text-brand-navy-900 bg-brand-navy-50 focus:outline-none focus:text-brand-navy-900 focus:bg-brand-navy-50 focus:border-brand-navy-600 transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-brand-navy-500 hover:text-brand-navy-700 hover:bg-brand-navy-50 hover:border-brand-navy-200 focus:outline-none focus:text-brand-navy-700 focus:bg-brand-navy-50 focus:border-brand-navy-200 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
