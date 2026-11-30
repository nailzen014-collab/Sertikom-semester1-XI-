@props(['user'])

<div x-data="{ open: false }" class="relative">
    <button
        type="button"
        @click="open = ! open"
        :aria-expanded="open"
        aria-haspopup="true"
        class="flex items-center gap-2 rounded-full border-brand-gray-200 bg-brand-white py-1.5 pl-1.5 pr-3 text-sm font-semibold text-brand-black transition hover:border-brand-gray-300 hover:bg-brand-navy-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-navy-500 focus-visible:ring-offset-2"
    >
        <span class="flex h-7 w-7 items-center justify-center rounded-full bg-brand-gold-400 text-[11px] font-bold uppercase text-brand-black">
            {{ mb_substr($user->nama, 0, 1) }}
        </span>
        <span class="max-w-[8rem] truncate">{{ $user->nama }}</span>
        <svg class="h-4 w-4 text-brand-gray-400" viewBox="0 0 16 16" fill="none" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m4 6 4 4 4-4" />
        </svg>
    </button>

    <div
        x-cloak
        x-show="open"
        x-transition.origin.top.right
        @click.away="open = false"
        class="absolute right-0 z-50 mt-2 w-60 overflow-hidden rounded-2xl border-brand-gray-200 bg-brand-white p-1.5 shadow-xl shadow-brand-gray/10"
    >
        <div class="px-3 py-2.5">
            <p class="truncate text-sm font-semibold text-brand-black">{{ $user->nama }}</p>
            <p class="mt-0.5 text-xs text-brand-gray-500">Akun pengunjung</p>
        </div>
        <div class="h-px bg-brand-gray-100" aria-hidden="true"></div>
        <a href="{{ route('user.dashboard') }}" class="mt-1 flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-brand-navy-700 hover:bg-brand-navy-50 hover:text-brand-black">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
            Ringkasan akun
        </a>
        <a href="{{ route('user.booking') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-brand-navy-700 hover:bg-brand-navy-50 hover:text-brand-black">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v1a2 2 0 0 0 0 4v1a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-1a2 2 0 0 0 0-4Z"/><path d="M13 7v2M13 15v2"/></svg>
            Pesan tiket
        </a>
        <a href="{{ route('user.orders') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-brand-navy-700 hover:bg-brand-navy-50 hover:text-brand-black">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h10"/></svg>
            Pesanan saya
        </a>
        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-brand-navy-700 hover:bg-brand-navy-50 hover:text-brand-navy-900">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21a8 8 0 0 0-16 0"/><circle cx="12" cy="8" r="4"/></svg>
            Profil saya
        </a>
        <form method="POST" action="{{ route('logout') }}" class="mt-1 border-t border-brand-gray-100 pt-1">
            @csrf
            <button type="submit" class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-sm text-brand-navy-700 hover:bg-brand-navy-50 hover:text-brand-navy-900">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/></svg>
                Keluar
            </button>
        </form>
    </div>
</div>
