@props(['user'])

<header class="user-topbar sticky top-0 z-40">
    <div class="user-topbar-inner">

        {{-- Kiri: Brand/Logo --}}
        <a href="{{ route('landing') }}" class="user-brand" aria-label="Beranda The Nice Park">
            <img src="{{ asset('images/tha-nice-park.jpg') }}" alt="" class="user-brand-logo">
            <span>
                The Nice Park
                <small>Area Pengunjung</small>
            </span>
        </a>

        {{-- Tengah: Navigasi utama (desktop) --}}
        <nav aria-label="Navigasi utama" class="user-nav">
            <a href="{{ route('user.dashboard') }}"
               @class(['is-active' => request()->routeIs('user.dashboard')])
               @if (request()->routeIs('user.dashboard')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                Ringkasan
            </a>
            <a href="{{ route('user.booking') }}"
               @class(['is-active' => request()->routeIs('user.booking')])
               @if (request()->routeIs('user.booking')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v1a2 2 0 0 0 0 4v1a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-1a2 2 0 0 0 0-4Z"/><path d="M13 7v2M13 15v2"/></svg>
                Pilih tiket
            </a>
            <a href="{{ route('user.orders') }}"
               @class(['is-active' => request()->routeIs('user.orders') || request()->routeIs('riwayat.*')])
               @if (request()->routeIs('user.orders') || request()->routeIs('riwayat.*')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h10"/></svg>
                Pesanan saya
            </a>
        </nav>

        {{-- Kanan: Account + link taman --}}
        <div class="user-account">
            <a href="{{ route('landing') }}" class="user-park-link" aria-label="Lihat halaman taman">
                Lihat halaman taman
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
            </a>
            <details class="user-account-menu">
                <summary aria-label="Menu akun {{ $user->nama }}" aria-expanded="false">
                    <span class="user-avatar-circle">{{ mb_substr($user->nama, 0, 1) }}</span>
                    <span class="user-account-name">{{ $user->nama }}</span>
                    <svg class="h-4 w-4 flex-shrink-0" viewBox="0 0 16 16" aria-hidden="true"><path d="m4 6 4 4 4-4"/></svg>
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

            {{-- Hamburger mobile --}}
            <button class="user-hamburger sm:hidden" x-data @click="$dispatch('toggle-mobile-menu')" aria-label="Buka menu navigasi">
                <svg class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

    </div>
</header>

{{-- Mobile menu --}}
<div x-data="{ open: false }"
     @toggle-mobile-menu.window="open = !open"
     x-show="open"
     x-transition:enter="transition ease-out duration-150"
     x-transition:enter-start="opacity-0 -translate-y-1"
     x-transition:enter-end="opacity-100 translate-y-0"
     x-transition:leave="transition ease-in duration-100"
     x-transition:leave-start="opacity-100 translate-y-0"
     x-transition:leave-end="opacity-0 -translate-y-1"
     x-cloak
     class="user-mobile-menu">
    <nav class="user-mobile-nav">
        <a href="{{ route('user.dashboard') }}"
           @class(['is-active' => request()->routeIs('user.dashboard')])
           @if (request()->routeIs('user.dashboard')) aria-current="page" @endif>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
            Ringkasan
        </a>
        <a href="{{ route('user.booking') }}"
           @class(['is-active' => request()->routeIs('user.booking')])
           @if (request()->routeIs('user.booking')) aria-current="page" @endif>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v1a2 2 0 0 0 0 4v1a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-1a2 2 0 0 0 0-4Z"/><path d="M13 7v2M13 15v2"/></svg>
            Pilih tiket
        </a>
        <a href="{{ route('user.orders') }}"
           @class(['is-active' => request()->routeIs('user.orders') || request()->routeIs('riwayat.*')])
           @if (request()->routeIs('user.orders') || request()->routeIs('riwayat.*')) aria-current="page" @endif>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h10"/></svg>
            Pesanan saya
        </a>
    </nav>
    <div class="user-mobile-footer">
        <span>{{ $user->nama }}</span>
        <span class="user-mobile-email">{{ $user->email }}</span>
        <div class="user-mobile-links">
            <a href="{{ route('profile.edit') }}">Profil saya</a>
            <a href="{{ route('user.orders') }}">Pesanan saya</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Keluar</button>
            </form>
        </div>
    </div>
</div>
