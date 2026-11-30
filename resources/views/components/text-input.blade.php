@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-brand-gray-300 bg-brand-white text-brand-black focus:border-brand-gold-500 focus:ring-brand-gold-500 rounded-md shadow-sm']) }}>
