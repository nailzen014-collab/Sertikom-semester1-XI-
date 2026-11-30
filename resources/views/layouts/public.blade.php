<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', config('app.name', 'The Nice Park'))</title>

        <link rel="icon" type="image/x-icon" href="{{ asset('images/tha-nice-park.jpg') }}">
        <link rel="apple-touch-icon" href="{{ asset('images/tha-nice-park.jpg') }}">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400..700;1,9..144,400..700&family=Plus+Jakarta+Sans:wght@400..800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="site-public bg-white font-sans text-ink antialiased @yield('body-class')">
        <a href="#main-content" class="park-skip-link">Lewati ke konten</a>

<header
    x-data="{ menuOpen: false, scrolled: false, activeSection: 'beranda', init() {
        const onScroll = () => { this.scrolled = window.scrollY > 24; };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
        const ids = ['beranda','katalog','rombongan','fasilitas','faq','cara-memesan'];
        const observer = new IntersectionObserver((entries) => {
            const visible = entries.filter(e => e.isIntersecting);
            if (visible.length === 0) return;
            visible.sort((a, b) => b.intersectionRatio - a.intersectionRatio);
            this.activeSection = visible[0].target.id;
        }, { rootMargin: '-80px 0% -60%', threshold: 0.1 });
        ids.forEach(id => { const el = document.getElementById(id); if (el) observer.observe(el); });
    } }"
    class="public-header fixed top-0 z-50 w-full transition-colors duration-300 ease-out"
    :class="scrolled ? 'header-scrolled' : 'header-hero'"
    @keydown.escape="menuOpen = false"
>
    <div class="public-header__inner mx-auto flex min-h-[4.25rem] w-full max-w-7xl items-center justify-between gap-6 px-4 sm:px-6 lg:px-8">

        <!-- Brand -->
        <a href="{{ route('landing') }}" class="public-brand flex shrink-0 items-center gap-2.5 text-decoration-none"
           :class="scrolled ? 'text-brand-black' : 'text-brand-white'">
            <img src="{{ asset('images/tha-nice-park.jpg') }}" alt="" class="public-brand__logo h-10 w-10 rounded-full bg-white object-contain ring-1 ring-brand-gray/30">
            <span class="flex flex-col leading-none">
                <span class="text-base font-bold tracking-tight" :class="scrolled ? 'text-brand-black' : 'text-brand-white'">The Nice Park</span>
                <span class="mt-1 text-[11px] font-medium" :class="scrolled ? 'text-brand-navy-700' : 'text-brand-gray-300'">Rumpin &middot; Bogor</span>
            </span>
        </a>

        <!-- Desktop Nav -->
        <nav aria-label="Navigasi utama" class="public-nav-desktop hidden items-center gap-1 lg:flex">
            <a href="{{ route('landing') }}"
               class="rounded-full px-3 py-2 text-sm font-medium transition-colors duration-200"
               @click="activeSection = 'beranda'"
               :class="scrolled
                   ? (request()->routeIs('landing') ? 'bg-brand-navy-50 text-brand-navy-900 border-b-2 border-brand-gold' : 'text-brand-navy-600 hover:text-brand-navy-900 hover:bg-brand-navy-50')
                   : (request()->routeIs('landing') ? 'bg-brand-white/10 text-brand-white border-b-2 border-brand-gold' : 'text-brand-white hover:text-brand-gold hover:bg-brand-white/10')"
               :aria-current="request()->routeIs('landing') ? 'page' : false">Beranda</a>
            <a href="{{ route('landing') }}#katalog"
               class="rounded-full px-3 py-2 text-sm font-medium transition-colors duration-200"
               @click="activeSection = 'katalog'"
               :class="scrolled
                   ? (activeSection === 'katalog' ? 'bg-brand-navy-50 text-brand-navy-900 border-b-2 border-brand-gold' : 'text-brand-navy-600 hover:text-brand-navy-900 hover:bg-brand-navy-50')
                   : (activeSection === 'katalog' ? 'bg-brand-white/10 text-brand-white border-b-2 border-brand-gold' : 'text-brand-white hover:text-brand-gold hover:bg-brand-white/10')"
               :aria-current="activeSection === 'katalog' ? 'page' : false">Tiket</a>
            <a href="{{ route('landing') }}#rombongan"
               class="rounded-full px-3 py-2 text-sm font-medium transition-colors duration-200"
               @click="activeSection = 'rombongan'"
               :class="scrolled
                   ? (activeSection === 'rombongan' ? 'bg-brand-navy-50 text-brand-navy-900 border-b-2 border-brand-gold' : 'text-brand-navy-600 hover:text-brand-navy-900 hover:bg-brand-navy-50')
                   : (activeSection === 'rombongan' ? 'bg-brand-white/10 text-brand-white border-b-2 border-brand-gold' : 'text-brand-white hover:text-brand-gold hover:bg-brand-white/10')"
               :aria-current="activeSection === 'rombongan' ? 'page' : false">Rombongan</a>
            <a href="{{ route('landing') }}#fasilitas"
               class="rounded-full px-3 py-2 text-sm font-medium transition-colors duration-200"
               @click="activeSection = 'fasilitas'"
               :class="scrolled
                   ? (activeSection === 'fasilitas' ? 'bg-brand-navy-50 text-brand-navy-900 border-b-2 border-brand-gold' : 'text-brand-navy-600 hover:text-brand-navy-900 hover:bg-brand-navy-50')
                   : (activeSection === 'fasilitas' ? 'bg-brand-white/10 text-brand-white border-b-2 border-brand-gold' : 'text-brand-white hover:text-brand-gold hover:bg-brand-white/10')"
               :aria-current="activeSection === 'fasilitas' ? 'page' : false">Fasilitas</a>
            <a href="{{ route('landing') }}#faq"
               class="rounded-full px-3 py-2 text-sm font-medium transition-colors duration-200"
               @click="activeSection = 'faq'"
               :class="scrolled
                   ? (activeSection === 'faq' ? 'bg-brand-navy-50 text-brand-navy-900 border-b-2 border-brand-gold' : 'text-brand-navy-600 hover:text-brand-navy-900 hover:bg-brand-navy-50')
                   : (activeSection === 'faq' ? 'bg-brand-white/10 text-brand-white border-b-2 border-brand-gold' : 'text-brand-white hover:text-brand-gold hover:bg-brand-white/10')"
               :aria-current="activeSection === 'faq' ? 'page' : false">FAQ</a>

            <span class="mx-2 h-5 w-px"
                  :class="scrolled ? 'bg-brand-gray' : 'bg-brand-white/20'"
                  aria-hidden="true"></span>

            @auth
                @if (Auth::user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}"
                       class="rounded-full px-3 py-2 text-sm font-medium transition-colors duration-200"
                       :class="scrolled
                           ? (request()->routeIs('admin.*') ? 'bg-brand-navy-50 text-brand-navy-900 border-b-2 border-brand-gold' : 'text-brand-navy-600 hover:text-brand-navy-900 hover:bg-brand-navy-50')
                           : (request()->routeIs('admin.*') ? 'bg-brand-white/10 text-brand-white border-b-2 border-brand-gold' : 'text-brand-white hover:text-brand-gold hover:bg-brand-white/10')"
                       :aria-current="request()->routeIs('admin.*') ? 'page' : false">Admin</a>
                @else
                    <a href="{{ route('user.orders') }}"
                       class="rounded-full px-3 py-2 text-sm font-medium transition-colors duration-200"
                       :class="scrolled
                           ? (request()->routeIs('riwayat.*') || request()->routeIs('user.*') ? 'bg-brand-navy-50 text-brand-navy-900 border-b-2 border-brand-gold' : 'text-brand-navy-600 hover:text-brand-navy-900 hover:bg-brand-navy-50')
                           : (request()->routeIs('riwayat.*') || request()->routeIs('user.*') ? 'bg-brand-white/10 text-brand-white border-b-2 border-brand-gold' : 'text-brand-white hover:text-brand-gold hover:bg-brand-white/10')"
                       :aria-current="request()->routeIs('riwayat.*') || request()->routeIs('user.*') ? 'page' : false">Pesanan saya</a>
                    <div class="ml-2">
                        <x-public-account-menu :user="Auth::user()" />
                    </div>
                @endif
            @else
                <a href="{{ route('login') }}"
                   class="rounded-full px-3 py-2 text-sm font-medium transition-colors duration-200"
                   :class="scrolled
                       ? 'border border-brand-navy text-brand-navy hover:bg-brand-navy-50 hover:text-brand-navy-900'
                       : 'border border-white/20 text-white hover:bg-white/10 hover:text-brand-gold'"
                >Masuk</a>
                <a href="{{ route('register') }}" class="park-btn-lift inline-flex items-center justify-center gap-2 rounded-full bg-brand-gold px-4 py-2 text-sm font-bold text-brand-navy transition hover:bg-brand-gold-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-gold focus-visible:ring-offset-2">Daftar</a>
            @endauth
        </nav>

        <!-- Mobile toggle -->
        <div class="flex items-center gap-2 lg:hidden">
            @auth
                @if (! Auth::user()->isAdmin())
                    <a href="{{ route('pesan.kategori', ['kategori' => 'umum']) }}"
                       class="park-btn-lift inline-flex items-center justify-center rounded-full bg-brand-gold px-3.5 py-2 text-xs font-bold text-brand-navy transition hover:bg-brand-gold-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-gold focus-visible:ring-offset-2">Pesan</a>
                @endif
            @endauth
            <button type="button"
                    class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-brand-gray/30 bg-brand-white/10 text-brand-white transition hover:bg-brand-white/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-gold"
                    :class="scrolled
                        ? 'border-brand-gray text-brand-navy bg-brand-white hover:bg-brand-navy-50'
                        : 'border-brand-gray/30 bg-brand-white/10 text-brand-white hover:bg-brand-white/20'"
                    @click="menuOpen = ! menuOpen"
                    :aria-expanded="menuOpen"
                    :aria-label="menuOpen ? 'Tutup navigasi' : 'Buka navigasi'"
                    aria-controls="site-navigation">
                <span class="sr-only" x-text="menuOpen ? 'Tutup navigasi' : 'Buka navigasi'">Buka navigasi</span>
                <svg x-show="!menuOpen" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg x-cloak x-show="menuOpen" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-width="2" d="m6 6 12 12M18 6 6 18"/></svg>
            </button>
        </div>
    </div>

    <!-- Mobile Panel -->
    <nav id="site-navigation" aria-label="Navigasi utama" x-cloak x-show="menuOpen" x-transition @click.away="menuOpen = false"
         class="public-nav fixed inset-0 z-50 flex flex-col max-h-[calc(100dvh-4.25rem)] overflow-y-auto border-b border-brand-gray/30 bg-brand-white py-4 px-4 lg:hidden"
         :class="scrolled ? 'border-brand-gray text-brand-black' : 'border-brand-navy/20 bg-brand-navy text-brand-white'"
    >
        <div class="flex flex-col gap-1">
            <a href="{{ route('landing') }}"
               class="rounded-xl px-3 py-2.5 text-sm font-medium transition-colors duration-200 block"
               @click="activeSection = 'beranda'; menuOpen = false"
               :class="scrolled
                   ? (request()->routeIs('landing') ? 'bg-brand-navy-50 text-brand-navy-900 border-b-2 border-brand-gold' : 'text-brand-navy-600 hover:bg-brand-navy-50 hover:text-brand-navy-900')
                   : (request()->routeIs('landing') ? 'bg-brand-white/10 text-brand-white border-b-2 border-brand-gold' : 'text-brand-white hover:bg-brand-navy/10 hover:text-brand-gold')"
               :aria-current="request()->routeIs('landing') ? 'page' : false">Beranda</a>
            <a href="{{ route('landing') }}#katalog"
               class="rounded-xl px-3 py-2.5 text-sm font-medium transition-colors duration-200 block"
               @click="activeSection = 'katalog'; menuOpen = false"
               :class="scrolled
                   ? (activeSection === 'katalog' ? 'bg-brand-navy-50 text-brand-navy-900 border-b-2 border-brand-gold' : 'text-brand-navy-600 hover:bg-brand-navy-50 hover:text-brand-navy-900')
                   : (activeSection === 'katalog' ? 'bg-brand-white/10 text-brand-white border-b-2 border-brand-gold' : 'text-brand-white hover:bg-brand-navy/10 hover:text-brand-gold')"
               :aria-current="activeSection === 'katalog' ? 'page' : false" @click="menuOpen = false">Tiket</a>
            <a href="{{ route('landing') }}#rombongan"
               class="rounded-xl px-3 py-2.5 text-sm font-medium transition-colors duration-200 block"
               @click="activeSection = 'rombongan'; menuOpen = false"
               :class="scrolled
                   ? (activeSection === 'rombongan' ? 'bg-brand-navy-50 text-brand-navy-900 border-b-2 border-brand-gold' : 'text-brand-navy-600 hover:bg-brand-navy-50 hover:text-brand-navy-900')
                   : (activeSection === 'rombongan' ? 'bg-brand-white/10 text-brand-white border-b-2 border-brand-gold' : 'text-brand-white hover:bg-brand-navy/10 hover:text-brand-gold')"
               :aria-current="activeSection === 'rombongan' ? 'page' : false" @click="menuOpen = false">Rombongan</a>
            <a href="{{ route('landing') }}#fasilitas"
               class="rounded-xl px-3 py-2.5 text-sm font-medium transition-colors duration-200 block"
               @click="activeSection = 'fasilitas'; menuOpen = false"
               :class="scrolled
                   ? (activeSection === 'fasilitas' ? 'bg-brand-navy-50 text-brand-navy-900 border-b-2 border-brand-gold' : 'text-brand-navy-600 hover:bg-brand-navy-50 hover:text-brand-navy-900')
                   : (activeSection === 'fasilitas' ? 'bg-brand-white/10 text-brand-white border-b-2 border-brand-gold' : 'text-brand-white hover:bg-brand-navy/10 hover:text-brand-gold')"
               :aria-current="activeSection === 'fasilitas' ? 'page' : false" @click="menuOpen = false">Fasilitas</a>
            <a href="{{ route('landing') }}#faq"
               class="rounded-xl px-3 py-2.5 text-sm font-medium transition-colors duration-200 block"
               @click="activeSection = 'faq'; menuOpen = false"
               :class="scrolled
                   ? (activeSection === 'faq' ? 'bg-brand-navy-50 text-brand-navy-900 border-b-2 border-brand-gold' : 'text-brand-navy-600 hover:bg-brand-navy-50 hover:text-brand-navy-900')
                   : (activeSection === 'faq' ? 'bg-brand-white/10 text-brand-white border-b-2 border-brand-gold' : 'text-brand-white hover:bg-brand-navy/10 hover:text-brand-gold')"
               :aria-current="activeSection === 'faq' ? 'page' : false" @click="menuOpen = false">FAQ</a>
        </div>

        <div class="mt-3 border-t pt-3"
             :class="scrolled ? 'border-brand-gray' : 'border-brand-navy/20'">
            @auth
                @if (Auth::user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}"
                       class="block rounded-xl px-3 py-2.5 text-sm font-semibold transition-colors duration-200"
                       :class="scrolled
                           ? (request()->routeIs('admin.*') ? 'bg-brand-navy-50 text-brand-navy-900 border-b-2 border-brand-gold' : 'text-brand-navy-600 hover:bg-brand-navy-50 hover:text-brand-navy-900')
                           : (request()->routeIs('admin.*') ? 'bg-brand-white/10 text-brand-white border-b-2 border-brand-gold' : 'text-brand-white hover:bg-brand-navy/10 hover:text-brand-gold')"
                       :aria-current="request()->routeIs('admin.*') ? 'page' : false" @click="menuOpen = false">Admin</a>
                @else
                    <div class="mb-2 flex items-center gap-2.5 rounded-xl bg-brand-navy-50 px-3 py-2.5"
                         :class="scrolled ? 'bg-brand-gray-100' : 'bg-brand-navy-50'">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-brand-gold text-xs font-bold uppercase text-brand-navy">{{ mb_substr(Auth::user()->nama, 0, 1) }}</span>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold" :class="scrolled ? 'text-brand-black' : 'text-brand-navy-900'">{{ Auth::user()->nama }}</p>
                            <p class="text-xs" :class="scrolled ? 'text-brand-navy-500' : 'text-brand-gray-400'">Akun pengunjung</p>
                        </div>
                    </div>
                    <a href="{{ route('user.dashboard') }}" class="block rounded-xl px-3 py-2.5 text-sm transition-colors duration-200"
                       :class="scrolled ? 'text-brand-navy-600 hover:bg-brand-navy-50 hover:text-brand-navy-900' : 'text-brand-white hover:bg-brand-navy/10 hover:text-brand-gold'" @click="menuOpen = false">Ringkasan akun</a>
                    <a href="{{ route('user.booking') }}" class="block rounded-xl px-3 py-2.5 text-sm transition-colors duration-200"
                       :class="scrolled ? 'text-brand-navy-600 hover:bg-brand-navy-50 hover:text-brand-navy-900' : 'text-brand-white hover:bg-brand-navy/10 hover:text-brand-gold'" @click="menuOpen = false">Pesan tiket</a>
                    <a href="{{ route('user.orders') }}" class="block rounded-xl px-3 py-2.5 text-sm transition-colors duration-200"
                       :class="scrolled ? 'text-brand-navy-600 hover:bg-brand-navy-50 hover:text-brand-navy-900' : 'text-brand-white hover:bg-brand-navy/10 hover:text-brand-gold'" @click="menuOpen = false">Pesanan saya</a>
                    <a href="{{ route('profile.edit') }}" class="block rounded-xl px-3 py-2.5 text-sm transition-colors duration-200"
                       :class="scrolled ? 'text-brand-navy-600 hover:bg-brand-navy-50 hover:text-brand-navy-900' : 'text-brand-white hover:bg-brand-navy/10 hover:text-brand-gold'" @click="menuOpen = false">Profil saya</a>
                    <form method="POST" action="{{ route('logout') }}" @click="menuOpen = false">
                        @csrf
                        <button type="submit" class="mt-1 block w-full rounded-xl px-3 py-2.5 text-left text-sm font-medium transition-colors duration-200"
                           :class="scrolled ? 'text-brand-navy-600 hover:bg-brand-navy-50 hover:text-brand-navy-900' : 'text-brand-white hover:bg-brand-navy/10 hover:text-brand-gold'">Keluar</button>
                    </form>
                @endif
            @else
                <div class="grid grid-cols-2 gap-2">
                    <a href="{{ route('login') }}"
                       class="park-btn-lift inline-flex items-center justify-center rounded-xl border border-brand-navy px-4 py-2.5 text-sm font-semibold text-brand-navy transition hover:bg-brand-navy-50 hover:text-brand-navy-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-gold focus-visible:ring-offset-2">Masuk</a>
                    <a href="{{ route('register') }}" class="park-btn-lift inline-flex items-center justify-center rounded-xl bg-brand-gold px-4 py-2.5 text-sm font-semibold text-brand-navy hover:bg-brand-gold-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-gold focus-visible:ring-offset-2">Daftar</a>
                </div>
            @endauth
        </div>

        <div class="mt-4 flex items-center justify-center gap-2">
            <a href="{{ route('pesan.kategori', ['kategori' => 'umum']) }}"
               class="park-btn-lift inline-flex items-center justify-center gap-2 rounded-full bg-brand-gold px-5 py-3 text-sm font-bold text-brand-navy transition hover:bg-brand-gold-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-gold focus-visible:ring-offset-2" @click="menuOpen = false">
                Pesan tiket
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
            </a>
        </div>
    </nav>
</header>

        <main id="main-content" class="page-enter delay-1">
            @if (session('message'))
                <div data-flash-message="{{ session('message') }}"></div>
            @endif
            @if (session('error'))
                <div data-flash-error="{{ session('error') }}"></div>
            @endif
            @yield('content')
        </main>

        <footer id="kontak" class="scroll-mt-24 bg-park-900 text-parkText-500">
            <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-2 lg:grid-cols-4 lg:px-8">
                <div>
                    <div class="flex items-center gap-2.5">
                        <img src="{{ asset('images/tha-nice-park.jpg') }}" alt="" class="h-10 w-10 rounded-full bg-white object-contain ring-1 ring-white/20">
                        <span class="font-bold text-parkText-500">The Nice Park</span>
                    </div>
                    <p class="mt-4 max-w-xs text-sm leading-6 text-parkText-300">Playground indoor dan outdoor, mini zoo, serta area kuliner untuk kunjungan keluarga dan rombongan sekolah.</p>
                    <p class="mt-4 text-sm text-parkText-400">Rumpin, Kabupaten Bogor, Jawa Barat.</p>
                </div>

                <div>
                    <h2 class="text-sm font-semibold text-parkText-500">Jelajahi</h2>
                    <ul class="mt-4 space-y-2.5 text-sm text-parkText-400">
                        <li><a href="{{ route('landing') }}#katalog" class="transition hover:text-parkText-500">Katalog tiket</a></li>
                        <li><a href="{{ route('landing') }}#rombongan" class="transition hover:text-parkText-500">Paket rombongan</a></li>
                        <li><a href="{{ route('landing') }}#fasilitas" class="transition hover:text-parkText-500">Fasilitas</a></li>
                        <li><a href="{{ route('landing') }}#faq" class="transition hover:text-parkText-500">Pertanyaan umum</a></li>
                    </ul>
                </div>

                <div>
                    <h2 class="text-sm font-semibold text-parkText-500">Kunjungi</h2>
                    <address class="mt-4 not-italic text-sm leading-6 text-parkText-400">Kp Cisirung, RT.003/RW.001, Rabak, Kec. Rumpin, Kabupaten Bogor, Jawa Barat 16350</address>
                    <p class="mt-2 text-sm text-parkText-400">Jam operasional dapat berubah. Periksa kanal resmi sebelum berkunjung.</p>
                    <a class="mt-3 inline-flex text-sm font-semibold text-parkHover-400 transition hover:text-parkHover-300" href="https://www.google.com/maps/dir/?api=1&destination=-6.4708883,106.6457887" target="_blank" rel="noopener noreferrer">Petunjuk arah</a>
                </div>

                <div>
                    <h2 class="text-sm font-semibold text-parkText-500">Ikuti</h2>
                    <ul class="mt-4 space-y-2.5 text-sm text-parkText-400">
                        <li><a href="https://www.instagram.com/theniceparkrumpin/" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 transition hover:text-parkText-500"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>Instagram</a></li>
                        <li><a href="https://www.tiktok.com/@theniceparkrumpin6" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 transition hover:text-parkText-500"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.545,2.4h-1.133c-1.757,0-3.217,1.039-3.831,2.525c-0.128-2.091-1.873-3.792-3.965-3.92V0.485h3.922v1.039c1.44,0,2.601,0.923,3.009,2.177C12.045,2.932,12.288,2.4,12.545,2.4z M8.488,19.531h1.062c1.115,0,2.123-0.594,2.589-1.485c0.168,1.472,1.625,2.582,3.428,2.511v1.039H7.457v-1.039C9.441,19.561,8.91,19.531,8.488,19.531z M22.329,7.621c0.014-0.084,0.021-0.182,0.021-0.266c0-2.639-1.177-5.066-3.148-6.737c-1.002-0.843-2.227-1.425-3.604-1.582c-1.115-0.126-2.196-0.021-3.164,0.308v3.82c1.425-0.559,2.767-0.308,3.863,0.531C20.877,5.315,21.678,6.173,22.329,7.621z M5.628,15.955c-1.363,0.231-2.589,1.023-3.376,2.098v3.875h3.731V15.955z M18.545,0.485c-1.099,0-2.113,0.462-2.859,1.253C15.175,2.392,14.6,3.428,14.6,4.524v12.977c0,1.099,0.577,2.135,1.485,2.699c0.747,0.441,1.761,0.708,2.859,0.708c1.099,0,2.113-0.462,2.859-1.253c0.854-0.708,1.436-1.744,1.436-2.843V4.524C21.289,3.428,20.717,2.392,19.97,1.739C19.224,1.093,18.21,0.485,17.114,0.485H18.545z"/></svg>TikTok</a></li>
                        <li><a href="https://www.youtube.com/@TheNiceParkRumpin" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 transition hover:text-parkText-500"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377 0.505A3.017 3.017 0 0 0 0.502 6.186C0 8.07 0 12 0 12s0 3.93 0.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-0.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-0.502-5.814zM9.545 15.568V8.432L15.818 12 9.545 15.568z"/></svg>YouTube</a></li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-white/20">
                <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-5 text-xs text-parkText-400 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
                    <p>&copy; {{ date('Y') }} The Nice Park. Playground &amp; Mini Zoo.</p>
                    <p>Pemesanan tiket online &middot; E-tiket QR</p>
                </div>
            </div>
        </footer>

        <script>
            document.documentElement.classList.add('is-loaded');
        </script>
    </body>
</html>
