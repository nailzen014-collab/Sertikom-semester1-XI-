@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-brand-navy-600 text-sm font-medium leading-5 text-brand-navy-900 focus:outline-none focus:border-brand-navy-600 transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-brand-navy-500 hover:text-brand-navy-700 hover:border-brand-navy-200 focus:outline-none focus:text-brand-navy-700 focus:border-brand-navy-200 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
