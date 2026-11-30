@props(['user'])

<header class="user-topbar sticky top-0 z-40">
    <div class="user-topbar-inner">
        <a href="{{ route('landing') }}" class="user-brand" aria-label="Beranda The Nice Park">
            <img src="{{ asset('images/tha-nice-park.jpg') }}" alt="" class="user-brand-logo">
            <span>
                The Nice Park
                <small>Area Pengunjung</small>
            </span>
        </a>

        <nav aria-label="Navigasi utama" class="user-nav hidden sm:flex">
            <a href="{{ route('user.dashboard') }}"
               @class(['is-active' => request()->routeIs('user.dashboard')])
               @if (request()->routeIs('user.dashboard')) aria-current="page" @endif>
                <svg class="h-4 w-4 mr-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                Ringkasan
            </a>
            <a href="{{ route('user.booking') }}"
               @class(['is-active' => request()->routeIs('user.booking')])
               @if (request()->routeIs('user.booking')) aria-current="page" @endif>
                <svg class="h-4 w-4 mr-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v1a2 2 0 0 0 0 4v1a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-1a2 2 0 0 0 0-4Z"/><path d="M13 7v2M13 15v2"/></svg>
                Pilih tiket
            </a>
            <a href="{{ route('user.orders') }}"
               @class(['is-active' => request()->routeIs('user.orders') || request()->routeIs('riwayat.*')])
               @if (request()->routeIs('user.orders') || request()->routeIs('riwayat.*')) aria-current="page" @endif>
                <svg class="h-4 w-4 mr-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h10"/></svg>
                Pesanan saya
            </a>
        </nav>

        <div class="user-account flex items-center gap-2">
            <a href="{{ route('landing') }}" class="user-park-link" aria-label="Lihat halaman taman">
                Lihat halaman taman
                <svg class="h-3.5 w-3.5 ml-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
            </a>
            <details class="user-account-menu">
                <summary aria-label="Menu akun {{ $user->nama }}" aria-expanded="false">
                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-brand-gold text-[11px] font-bold uppercase text-brand-black">
                        {{ mb_substr($user->nama, 0, 1) }}
                    </span>
                    <span class="hidden sm:block">{{ $user->nama }}</span>
                    <svg class="h-4 w-4" viewBox="0 0 16 16" aria-hidden="true"><path d="m4 6 4 4 4-4"/></svg>
                </summary>
                <div class="user-account-dropdown">
                    <a href="{{ route('profile.edit') }}">Profil saya</a>
                    <a href="{{ route('user.orders') }}">Pesanan saya</a>
                    <form method="POST" action="{{ route('logout') }}" class="mt-1 border-t border-neutral-200 pt-1">
                        @csrf
                        <button type="submit">Keluar</button>
                    </form>
                </div>
            </details>
        </div>

        <!-- Hamburger (mobile only) -->
        <div class="-me-2 flex items-center sm:hidden">
            <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-brand-white hover:bg-white/10 focus:outline-none transition duration-150 ease-in-out" aria-label="Buka menu" aria-expanded="false">
                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>
</header>

<!-- Responsive Navigation Menu (mobile) -->
<div x-data="{ open: false }" :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden user-mobile-menu">
    <div class="pt-2 pb-3 space-y-1 border-b border-white/10 pb-2">
        <a href="{{ route('user.dashboard') }}"
           @class(['bg-white/10 text-white' => request()->routeIs('user.dashboard')])
           @if (request()->routeIs('user.dashboard')) aria-current="page" @endif
           class="block w-full ps-3 pe-4 py-2.5 text-start text-base font-medium text-white/75 hover:bg-white/10 hover:text-white transition duration-150 ease-in-out">
            Ringkasan
        </a>
        <a href="{{ route('user.booking') }}"
           @class(['bg-white/10 text-white' => request()->routeIs('user.booking')])
           @if (request()->routeIs('user.booking')) aria-current="page" @endif
           class="block w-full ps-3 pe-4 py-2.5 text-start text-base font-medium text-white/75 hover:bg-white/10 hover:text-white transition duration-150 ease-in-out">
            Pilih tiket
        </a>
        <a href="{{ route('user.orders') }}"
           @class(['bg-white/10 text-white' => request()->routeIs('user.orders') || request()->routeIs('riwayat.*')])
           @if (request()->routeIs('user.orders') || request()->routeIs('riwayat.*')) aria-current="page" @endif
           class="block w-full ps-3 pe-4 py-2.5 text-start text-base font-medium text-white/75 hover:bg-white/10 hover:text-white transition duration-150 ease-in-out">
            Pesanan saya
        </a>
    </div>

    <div class="pt-3 pb-1 border-t border-white/10 px-3">
        <div class="px-3 py-2">
            <div class="font-medium text-base text-white">{{ $user->nama }}</div>
            <div class="font-medium text-sm text-white/75">{{ $user->email }}</div>
        </div>
        <div class="mt-3 space-y-1">
            <a href="{{ route('profile.edit') }}" class="block w-full ps-3 pe-4 py-2 text-start text-base font-medium text-white/75 hover:bg-white/10 hover:text-white transition duration-150">Profil saya</a>
            <a href="{{ route('user.orders') }}" class="block w-full ps-3 pe-4 py-2 text-start text-base font-medium text-white/75 hover:bg-white/10 hover:text-white transition duration-150">Pesanan saya</a>
            <form method="POST" action="{{ route('logout') }}" class="mt-1 border-t border-white/10 pt-1">
                @csrf
                <button type="submit" onclick="event.preventDefault(); this.closest('form').submit();" class="block w-full text-left ps-3 pe-4 py-2 text-start text-base font-medium text-status-error hover:bg-status-error/10 hover:text-status-error transition duration-150">Keluar</button>
            </form>
        </div>
    </div>
</div>
