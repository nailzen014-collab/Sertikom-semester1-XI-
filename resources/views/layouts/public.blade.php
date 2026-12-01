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
    :class="(scrolled || menuOpen) ? 'header-scrolled' : 'header-hero'"
    @keydown.escape="menuOpen = false"
>
    <div class="public-header__inner mx-auto flex min-h-[4.25rem] w-full max-w-7xl items-center justify-between gap-6 px-4 sm:px-6 lg:px-8">

        <!-- Brand -->
        <a href="{{ route('landing') }}" class="public-brand group flex shrink-0 items-center gap-2.5 no-underline">
            <img src="{{ asset('images/tha-nice-park.jpg') }}" alt="" class="public-brand__logo h-10 w-10 rounded-full bg-white object-contain ring-1 ring-brand-gray/30 transition-transform duration-300 group-hover:scale-105">
            <span class="flex flex-col leading-none">
                <span class="text-base font-bold tracking-tight text-brand-navy">The Nice Park</span>
                <span class="mt-1 text-[11px] font-medium text-brand-navy-500">Rumpin &middot; Bogor</span>
            </span>
        </a>

        <!-- Desktop Nav -->
        <nav aria-label="Navigasi utama" class="public-nav-desktop hidden items-center gap-1 lg:flex">
            <a href="{{ route('landing') }}"
               class="rounded-full px-3.5 py-2 text-sm font-medium text-brand-navy-600 transition-colors duration-200 hover:bg-brand-navy-50 hover:text-brand-navy-900"
               :class="request()->routeIs('landing') ? 'bg-brand-navy-50 text-brand-navy-900 shadow-[inset_0_-2px_0_0_var(--brand-gold,#c9a227)]' : ''"
               :aria-current="request()->routeIs('landing') ? 'page' : false">Beranda</a>
            <a href="{{ route('landing') }}#katalog"
               class="rounded-full px-3.5 py-2 text-sm font-medium text-brand-navy-600 transition-colors duration-200 hover:bg-brand-navy-50 hover:text-brand-navy-900"
               @click="activeSection = 'katalog'"
               :class="activeSection === 'katalog' ? 'bg-brand-navy-50 text-brand-navy-900 shadow-[inset_0_-2px_0_0_var(--brand-gold,#c9a227)]' : ''"
               :aria-current="activeSection === 'katalog' ? 'page' : false">Tiket</a>
            <a href="{{ route('landing') }}#rombongan"
               class="rounded-full px-3.5 py-2 text-sm font-medium text-brand-navy-600 transition-colors duration-200 hover:bg-brand-navy-50 hover:text-brand-navy-900"
               @click="activeSection = 'rombongan'"
               :class="activeSection === 'rombongan' ? 'bg-brand-navy-50 text-brand-navy-900 shadow-[inset_0_-2px_0_0_var(--brand-gold,#c9a227)]' : ''"
               :aria-current="activeSection === 'rombongan' ? 'page' : false">Rombongan</a>
            <a href="{{ route('landing') }}#fasilitas"
               class="rounded-full px-3.5 py-2 text-sm font-medium text-brand-navy-600 transition-colors duration-200 hover:bg-brand-navy-50 hover:text-brand-navy-900"
               @click="activeSection = 'fasilitas'"
               :class="activeSection === 'fasilitas' ? 'bg-brand-navy-50 text-brand-navy-900 shadow-[inset_0_-2px_0_0_var(--brand-gold,#c9a227)]' : ''"
               :aria-current="activeSection === 'fasilitas' ? 'page' : false">Fasilitas</a>
            <a href="{{ route('landing') }}#faq"
               class="rounded-full px-3.5 py-2 text-sm font-medium text-brand-navy-600 transition-colors duration-200 hover:bg-brand-navy-50 hover:text-brand-navy-900"
               @click="activeSection = 'faq'"
               :class="activeSection === 'faq' ? 'bg-brand-navy-50 text-brand-navy-900 shadow-[inset_0_-2px_0_0_var(--brand-gold,#c9a227)]' : ''"
               :aria-current="activeSection === 'faq' ? 'page' : false">FAQ</a>

            <span class="mx-2 h-5 w-px bg-brand-gray" aria-hidden="true"></span>

            @auth
                @if (Auth::user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}"
                       class="rounded-full px-3.5 py-2 text-sm font-medium text-brand-navy-600 transition-colors duration-200 hover:bg-brand-navy-50 hover:text-brand-navy-900"
                       :class="request()->routeIs('admin.*') ? 'bg-brand-navy-50 text-brand-navy-900 shadow-[inset_0_-2px_0_0_var(--brand-gold,#c9a227)]' : ''"
                       :aria-current="request()->routeIs('admin.*') ? 'page' : false">Admin</a>
                @else
                    <a href="{{ route('user.orders') }}"
                       class="rounded-full px-3.5 py-2 text-sm font-medium text-brand-navy-600 transition-colors duration-200 hover:bg-brand-navy-50 hover:text-brand-navy-900"
                       :class="request()->routeIs('riwayat.*') || request()->routeIs('user.*') ? 'bg-brand-navy-50 text-brand-navy-900 shadow-[inset_0_-2px_0_0_var(--brand-gold,#c9a227)]' : ''"
                       :aria-current="request()->routeIs('riwayat.*') || request()->routeIs('user.*') ? 'page' : false">Pesanan saya</a>
                    <div class="ml-2">
                        <x-public-account-menu :user="Auth::user()" />
                    </div>
                @endif
            @else
                <a href="{{ route('login') }}"
                   class="rounded-full border border-brand-navy/25 px-4 py-2 text-sm font-semibold text-brand-navy transition-colors duration-200 hover:border-brand-navy hover:bg-brand-navy-50">Masuk</a>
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
                    class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-brand-gray/60 bg-white text-brand-navy transition hover:bg-brand-navy-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-gold"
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
    <nav id="site-navigation" aria-label="Navigasi utama" x-cloak x-show="menuOpen"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         @click.away="menuOpen = false"
         class="public-nav fixed inset-x-0 top-[4.25rem] z-50 flex flex-col gap-1 overflow-y-auto max-h-[calc(100dvh-4.25rem)] bg-white px-4 pb-8 pt-4 shadow-xl lg:hidden"
    >
        <div class="flex flex-col gap-1">
            <a href="{{ route('landing') }}"
               class="flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-medium text-brand-navy-700 transition-colors duration-200 hover:bg-brand-navy-50 hover:text-brand-navy-900"
               @click="activeSection = 'beranda'; menuOpen = false"
               :class="request()->routeIs('landing') ? 'bg-brand-navy-50 text-brand-navy-900 font-semibold' : ''"
               :aria-current="request()->routeIs('landing') ? 'page' : false">Beranda</a>
            <a href="{{ route('landing') }}#katalog"
               class="flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-medium text-brand-navy-700 transition-colors duration-200 hover:bg-brand-navy-50 hover:text-brand-navy-900"
               @click="activeSection = 'katalog'; menuOpen = false"
               :class="activeSection === 'katalog' ? 'bg-brand-navy-50 text-brand-navy-900 font-semibold' : ''"
               :aria-current="activeSection === 'katalog' ? 'page' : false">Tiket</a>
            <a href="{{ route('landing') }}#rombongan"
               class="flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-medium text-brand-navy-700 transition-colors duration-200 hover:bg-brand-navy-50 hover:text-brand-navy-900"
               @click="activeSection = 'rombongan'; menuOpen = false"
               :class="activeSection === 'rombongan' ? 'bg-brand-navy-50 text-brand-navy-900 font-semibold' : ''"
               :aria-current="activeSection === 'rombongan' ? 'page' : false">Rombongan</a>
            <a href="{{ route('landing') }}#fasilitas"
               class="flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-medium text-brand-navy-700 transition-colors duration-200 hover:bg-brand-navy-50 hover:text-brand-navy-900"
               @click="activeSection = 'fasilitas'; menuOpen = false"
               :class="activeSection === 'fasilitas' ? 'bg-brand-navy-50 text-brand-navy-900 font-semibold' : ''"
               :aria-current="activeSection === 'fasilitas' ? 'page' : false">Fasilitas</a>
            <a href="{{ route('landing') }}#faq"
               class="flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-medium text-brand-navy-700 transition-colors duration-200 hover:bg-brand-navy-50 hover:text-brand-navy-900"
               @click="activeSection = 'faq'; menuOpen = false"
               :class="activeSection === 'faq' ? 'bg-brand-navy-50 text-brand-navy-900 font-semibold' : ''"
               :aria-current="activeSection === 'faq' ? 'page' : false">FAQ</a>
        </div>

        <div class="mt-3 border-t border-brand-gray/60 pt-3">
            @auth
                @if (Auth::user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-semibold text-brand-navy-700 transition-colors duration-200 hover:bg-brand-navy-50 hover:text-brand-navy-900"
                       :aria-current="request()->routeIs('admin.*') ? 'page' : false" @click="menuOpen = false">Admin</a>
                @else
                    <div class="mb-2 flex items-center gap-2.5 rounded-xl bg-brand-navy-50 px-3.5 py-3">
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-gold text-xs font-bold uppercase text-brand-navy">{{ mb_substr(Auth::user()->nama, 0, 1) }}</span>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-brand-navy-900">{{ Auth::user()->nama }}</p>
                            <p class="text-xs text-brand-navy-500">Akun pengunjung</p>
                        </div>
                    </div>
                    <a href="{{ route('user.dashboard') }}" class="flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-medium text-brand-navy-700 transition-colors duration-200 hover:bg-brand-navy-50 hover:text-brand-navy-900" @click="menuOpen = false">Ringkasan akun</a>
                    <a href="{{ route('user.booking') }}" class="flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-medium text-brand-navy-700 transition-colors duration-200 hover:bg-brand-navy-50 hover:text-brand-navy-900" @click="menuOpen = false">Pesan tiket</a>
                    <a href="{{ route('user.orders') }}" class="flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-medium text-brand-navy-700 transition-colors duration-200 hover:bg-brand-navy-50 hover:text-brand-navy-900" @click="menuOpen = false">Pesanan saya</a>
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-medium text-brand-navy-700 transition-colors duration-200 hover:bg-brand-navy-50 hover:text-brand-navy-900" @click="menuOpen = false">Profil saya</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="mt-1 block w-full rounded-xl px-3.5 py-3 text-left text-sm font-medium text-brand-navy-700 transition-colors duration-200 hover:bg-brand-navy-50 hover:text-brand-navy-900">Keluar</button>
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
               class="park-btn-lift inline-flex w-full items-center justify-center gap-2 rounded-full bg-brand-gold px-5 py-3 text-sm font-bold text-brand-navy transition hover:bg-brand-gold-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-gold focus-visible:ring-offset-2" @click="menuOpen = false">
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

        <footer id="kontak" class="scroll-mt-24 border-t border-white/10 bg-brand-navy text-brand-gray-300">
            <div class="mx-auto grid max-w-7xl gap-10 px-4 py-16 sm:px-6 md:grid-cols-2 lg:grid-cols-4 lg:px-8">
                <div>
                    <a href="{{ route('landing') }}" class="flex items-center gap-2.5">
                        <img src="{{ asset('images/tha-nice-park.jpg') }}" alt="" class="h-10 w-10 rounded-full bg-white object-contain ring-1 ring-white/20">
                        <span class="font-display text-lg font-semibold text-brand-white">The Nice Park</span>
                    </a>
                    <p class="mt-5 max-w-xs text-sm leading-6 text-brand-gray-400">Playground indoor dan outdoor, mini zoo, serta area kuliner untuk kunjungan keluarga dan rombongan sekolah.</p>
                    <p class="mt-4 text-sm text-brand-gray-400">Rumpin, Kabupaten Bogor, Jawa Barat.</p>
                </div>

                <div>
                    <h2 class="text-xs font-semibold uppercase tracking-[0.16em] text-brand-gold">Jelajahi</h2>
                    <ul class="mt-5 space-y-3 text-sm text-brand-gray-400">
                        <li><a href="{{ route('landing') }}#katalog" class="transition hover:text-brand-white">Katalog tiket</a></li>
                        <li><a href="{{ route('landing') }}#rombongan" class="transition hover:text-brand-white">Paket rombongan</a></li>
                        <li><a href="{{ route('landing') }}#fasilitas" class="transition hover:text-brand-white">Fasilitas</a></li>
                        <li><a href="{{ route('landing') }}#galeri" class="transition hover:text-brand-white">Galeri</a></li>
                        <li><a href="{{ route('landing') }}#faq" class="transition hover:text-brand-white">Pertanyaan umum</a></li>
                    </ul>
                </div>

                <div>
                    <h2 class="text-xs font-semibold uppercase tracking-[0.16em] text-brand-gold">Kunjungi</h2>
                    <address class="mt-5 not-italic text-sm leading-6 text-brand-gray-400">Kp Cisirung, RT.003/RW.001, Rabak, Kec. Rumpin, Kabupaten Bogor, Jawa Barat 16350</address>
                    <p class="mt-3 text-sm text-brand-gray-400">Jam operasional dapat berubah. Periksa kanal resmi sebelum berkunjung.</p>
                    <a class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-brand-gold transition hover:text-brand-gold-600" href="https://www.google.com/maps/dir/?api=1&destination=-6.4708883,106.6457887" target="_blank" rel="noopener noreferrer">
                        Petunjuk arah
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
                    </a>
                </div>

                <div>
                    <h2 class="text-xs font-semibold uppercase tracking-[0.16em] text-brand-gold">Ikuti</h2>
                    <ul class="mt-5 space-y-3 text-sm text-brand-gray-400">
                        <li><a href="https://www.instagram.com/theniceparkrumpin/" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2.5 transition hover:text-brand-white"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>Instagram</a></li>
                        <li><a href="https://www.tiktok.com/@theniceparkrumpin6" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2.5 transition hover:text-brand-white"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.545,2.4h-1.133c-1.757,0-3.217,1.039-3.831,2.525c-0.128-2.091-1.873-3.792-3.965-3.92V0.485h3.922v1.039c1.44,0,2.601,0.923,3.009,2.177C12.045,2.932,12.288,2.4,12.545,2.4z M8.488,19.531h1.062c1.115,0,2.123-0.594,2.589-1.485c0.168,1.472,1.625,2.582,3.428,2.511v1.039H7.457v-1.039C9.441,19.561,8.91,19.531,8.488,19.531z M22.329,7.621c0.014-0.084,0.021-0.182,0.021-0.266c0-2.639-1.177-5.066-3.148-6.737c-1.002-0.843-2.227-1.425-3.604-1.582c-1.115-0.126-2.196-0.021-3.164,0.308v3.82c1.425-0.559,2.767-0.308,3.863,0.531C20.877,5.315,21.678,6.173,22.329,7.621z M5.628,15.955c-1.363,0.231-2.589,1.023-3.376,2.098v3.875h3.731V15.955z M18.545,0.485c-1.099,0-2.113,0.462-2.859,1.253C15.175,2.392,14.6,3.428,14.6,4.524v12.977c0,1.099,0.577,2.135,1.485,2.699c0.747,0.441,1.761,0.708,2.859,0.708c1.099,0,2.113-0.462,2.859-1.253c0.854-0.708,1.436-1.744,1.436-2.843V4.524C21.289,3.428,20.717,2.392,19.97,1.739C19.224,1.093,18.21,0.485,17.114,0.485H18.545z"/></svg>TikTok</a></li>
                        <li><a href="https://www.youtube.com/@TheNiceParkRumpin" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2.5 transition hover:text-brand-white"><svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377 0.505A3.017 3.017 0 0 0 0.502 6.186C0 8.07 0 12 0 12s0 3.93 0.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-0.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-0.502-5.814zM9.545 15.568V8.432L15.818 12 9.545 15.568z"/></svg>YouTube</a></li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-white/10">
                <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-6 text-xs text-brand-gray-500 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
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
