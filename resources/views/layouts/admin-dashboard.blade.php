<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', 'Dashboard Admin - The Nice Park')</title>

        <link rel="icon" type="image/x-icon" href="{{ asset('images/tha-nice-park.jpg') }}">
        <link rel="apple-touch-icon" href="{{ asset('images/tha-nice-park.jpg') }}">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400..800&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="admin-dashboard font-sans antialiased">
        <a href="#main-content" class="park-skip-link">Lewati ke konten</a>
        <div class="admin-shell">
            <div class="admin-sidebar-overlay" id="sidebarOverlay"></div>

            <div class="admin-mobile-menu">
                <summary aria-label="Menu navigasi admin">Menu</summary>
                <nav>
                    <a href="{{ route('admin.dashboard') }}">Ringkasan</a>
                    <a href="{{ route('admin.pengajuan.index') }}">Pengajuan</a>
                    <a href="{{ route('admin.pesanan.index') }}">Pesanan</a>
                    <a href="{{ route('admin.tiket.validasi') }}">Validasi tiket</a>
                    <a href="{{ route('admin.tiket-paket.index') }}">Tiket &amp; paket</a>
                    <a href="{{ route('admin.fasilitas.index') }}">Fasilitas</a>
                    <a href="{{ route('admin.diskon.index') }}">Diskon</a>
                    @if (auth()->user()->isSuperadmin())
                        <a href="{{ route('admin.kelola-admin.index') }}">Kelola admin</a>
                    @endif
                </nav>
            </div>

            <aside class="admin-sidebar" id="adminSidebar">
                <a href="{{ route('admin.dashboard') }}" class="admin-brand">
                    <img src="{{ asset('images/tha-nice-park.jpg') }}" alt="" class="admin-brand-logo">
                    <span>The Nice Park</span>
                    <span class="admin-brand-label">Ruang pengelola</span>
                </a>

                <div class="admin-mobile-menu">
                    <summary aria-label="Menu navigasi admin">Menu</summary>
                    <nav>
                        <a href="{{ route('admin.dashboard') }}">Ringkasan</a>
                        <a href="{{ route('admin.pengajuan.index') }}">Pengajuan</a>
                        <a href="{{ route('admin.pesanan.index') }}">Pesanan</a>
                        <a href="{{ route('admin.tiket.validasi') }}">Validasi tiket</a>
                        <a href="{{ route('admin.tiket-paket.index') }}">Tiket &amp; paket</a>
                        <a href="{{ route('admin.fasilitas.index') }}">Fasilitas</a>
                        <a href="{{ route('admin.diskon.index') }}">Diskon</a>
                        @if (auth()->user()->isSuperadmin())
                            <a href="{{ route('admin.kelola-admin.index') }}">Kelola admin</a>
                        @endif
                    </nav>
                </div>

                <div class="admin-profile">
                    <span class="admin-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->nama, 0, 1)) }}</span>
                    <span>
                        <span class="admin-profile-name">{{ auth()->user()->nama }}</span>
                        <span class="admin-profile-role">{{ auth()->user()->labelRole() }}</span>
                    </span>
                </div>

                <nav aria-label="Navigasi admin" class="admin-sidebar-nav">
                    <div class="admin-sidebar-group">
                        <span class="admin-sidebar-group-label">Utama</span>
                        <a href="{{ route('admin.dashboard') }}" @class(['is-active' => request()->routeIs('admin.dashboard')])>
                            <svg class="admin-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                            Ringkasan
                        </a>
                    </div>

                    <div class="admin-sidebar-group">
                        <span class="admin-sidebar-group-label">Transaksi</span>
                        <a href="{{ route('admin.pengajuan.index') }}" @class(['is-active' => request()->routeIs('admin.pengajuan.*')])>
                            <svg class="admin-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5h16v14H4z"/><path d="m4 13 4-4 4 4 4-4 4 4"/></svg>
                            Pengajuan
                            @if ($pengajuanMenunggu > 0)<span class="admin-nav-count">{{ $pengajuanMenunggu }}</span>@endif
                        </a>
                        <a href="{{ route('admin.pesanan.index') }}" @class(['is-active' => request()->routeIs('admin.pesanan.*')])>
                            <svg class="admin-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 3h12v18l-3-2-3 2-3-2-3 2V3z"/><path d="M9 8h6M9 12h6"/></svg>
                            Pesanan
                        </a>
                        <a href="{{ route('admin.tiket.validasi') }}" @class(['is-active' => request()->routeIs('admin.tiket.validasi*')])>
                            <svg class="admin-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l7 3v6c0 4-3 6.5-7 8-4-1.5-7-4-7-8V6z"/><path d="m9 12 2 2 4-4"/></svg>
                            Validasi tiket
                        </a>
                    </div>

                    <div class="admin-sidebar-group">
                        <span class="admin-sidebar-group-label">Katalog</span>
                        <a href="{{ route('admin.tiket-paket.index') }}" @class(['is-active' => request()->routeIs('admin.tiket-paket.*')])>
                            <svg class="admin-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 8a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v2a2 2 0 0 0 0 4v2a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-2a2 2 0 0 0 0-4z"/><path d="M13 6v12"/></svg>
                            Tiket &amp; paket
                        </a>
                        <a href="{{ route('admin.fasilitas.index') }}" @class(['is-active' => request()->routeIs('admin.fasilitas.*')])>
                            <svg class="admin-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l2.4 5.6L20 11l-5.6 2.4L12 19l-2.4-5.6L4 11l5.6-2.4z"/></svg>
                            Fasilitas
                        </a>
                        <a href="{{ route('admin.diskon.index') }}" @class(['is-active' => request()->routeIs('admin.diskon.*')])>
                            <svg class="admin-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m19 5-14 14"/><circle cx="7.5" cy="7.5" r="2.5"/><circle cx="16.5" cy="16.5" r="2.5"/></svg>
                            Diskon
                        </a>
                    </div>

                    @if (auth()->user()->isSuperadmin())
                        <div class="admin-sidebar-group">
                            <span class="admin-sidebar-group-label">Pengaturan</span>
                            <a href="{{ route('admin.kelola-admin.index') }}" @class(['is-active' => request()->routeIs('admin.kelola-admin.*')])>
                                <svg class="admin-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/></svg>
                                Kelola admin
                            </a>
                        </div>
                    @endif
                </nav>

                <a href="{{ route('landing') }}" class="admin-sidebar-home">Lihat halaman taman</a>
            </aside>

            <div class="admin-main">
                <header class="admin-topbar">
                    <button class="admin-mobile-toggle" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="adminSidebar">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                    </button>
                    <div class="admin-topbar-breadcrumbs">
                        <a href="{{ route('admin.dashboard') }}">Ruang pengelola</a>
                        <span>/</span>
                        <span>@yield('page-title', 'Dashboard Admin')</span>
                    </div>

                    <div class="admin-topbar-actions">
                        <a href="{{ route('landing') }}" class="admin-topbar-link" target="_blank" rel="noopener noreferrer">Lihat situs</a>

                        <details class="admin-topbar-profile" aria-label="Profil admin">
                            <summary style="display: block">
                                <span class="admin-topbar-profile-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->nama, 0, 1)) }}</span>
                                <span class="admin-topbar-profile-name">{{ auth()->user()->nama }}</span>
                                <svg class="admin-topbar-profile-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
                            </summary>
                            <div class="admin-topbar-profile-menu">
                                <a href="{{ route('profile.edit') }}" class="admin-topbar-profile-item">Profil saya</a>
                                <form method="POST" action="{{ route('logout') }}" class="admin-topbar-profile-item admin-topbar-profile-item-danger">
                                    @csrf
                                    <button type="submit">Keluar</button>
                                </form>
                            </div>
                        </details>
                    </div>
                </header>

                <main id="main-content" class="admin-content page-enter delay-1">
                    @if (session('message'))
                        <div data-flash-message="{{ session('message') }}"></div>
                    @endif
                    @if (session('error'))
                        <div data-flash-error="{{ session('error') }}"></div>
                    @endif
                    <div class="admin-page-heading">
                        <div>
                            <p class="admin-eyebrow">The Nice Park · Rumpin</p>
                            <h1>@yield('page-title', 'Dashboard Admin')</h1>
                            <p>@yield('page-description', 'Ruang pengelolaan The Nice Park.')</p>
                        </div>
                        @hasSection('page-action')
                            <div>@yield('page-action')</div>
                        @endif
                    </div>
                    @if (session('message'))
                        <div role="status" class="mb-5 rounded-md border border-brand-gray bg-brand-navy-50 px-4 py-3 text-sm text-brand-navy-800">{{ session('message') }}</div>
                    @endif
                    @if ($errors->any())
                        <div role="alert" class="mb-5 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                            @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                        </div>
                    @endif
                    @yield('content')
                </main>
            </div>
        </div>
    </body>
    <script>
        function participantList({ participants, perPage }) {
            return {
                participants,
                perPage,
                currentPage: 1,

                get totalPages() {
                    return Math.ceil(this.participants.length / this.perPage);
                },

                get visibleParticipants() {
                    const start = (this.currentPage - 1) * this.perPage;
                    const end = Math.min(start + this.perPage, this.participants.length);
                    return this.participants.slice(start, end);
                }
            };
        }

        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const toggle = document.querySelector('.admin-mobile-menu summary');

            if (toggle && sidebar && overlay) {
                function openSidebar() { sidebar.classList.add('is-open'); overlay.classList.add('is-visible'); document.body.style.overflow = 'hidden'; }
                function closeSidebar() { sidebar.classList.remove('is-open'); overlay.classList.remove('is-visible'); document.body.style.overflow = ''; }

                toggle.addEventListener('click', function (e) {
                    e.preventDefault();
                    sidebar.classList.contains('is-open') ? closeSidebar() : openSidebar();
                });

                overlay.addEventListener('click', closeSidebar);

                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape') closeSidebar();
                });

                document.querySelectorAll('.admin-sidebar-nav a').forEach(function (link) {
                    link.addEventListener('click', function () {
                        if (window.innerWidth <= 768) closeSidebar();
                    });
                });
            }
        });
    </script>
</html>
