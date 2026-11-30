@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-ink-300 bg-white text-ink-900 focus:border-park-500 focus:ring-park-500 rounded-md shadow-sm']) }}>
