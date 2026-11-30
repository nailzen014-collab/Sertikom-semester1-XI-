<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-4 py-2 bg-brand-navy border border-brand-navy-800 rounded-md font-semibold text-xs text-brand-white uppercase tracking-widest shadow-sm hover:bg-brand-navy-800 focus:outline-none focus:ring-2 focus:ring-brand-navy-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
