@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-park-600 text-sm font-medium leading-5 text-park-900 focus:outline-none focus:border-park-600 transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-parkGreen-500 hover:text-park-700 hover:border-park-200 focus:outline-none focus:text-park-700 focus:border-park-200 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
