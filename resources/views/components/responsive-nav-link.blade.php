@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-park-600 text-start text-base font-medium text-park-900 bg-park-50 focus:outline-none focus:text-park-900 focus:bg-park-50 focus:border-park-600 transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-parkGreen-500 hover:text-park-700 hover:bg-park-50 hover:border-park-200 focus:outline-none focus:text-park-700 focus:bg-park-50 focus:border-park-200 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
