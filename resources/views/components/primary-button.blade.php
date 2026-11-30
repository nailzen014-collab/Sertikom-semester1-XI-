<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-park-500 border border-transparent rounded-md font-semibold text-xs text-parkText-500 uppercase tracking-widest shadow-sm hover:bg-park-600 focus:bg-park-600 active:bg-park-700 focus:outline-none focus:ring-2 focus:ring-parkGreen-300 focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
