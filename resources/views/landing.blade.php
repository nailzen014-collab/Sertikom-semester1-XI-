@extends('layouts.public')

@section('title', 'The Nice Park - Tiket & Paket Wisata')

@section('content')
@php
        $paketUmum = $tiketPaket->get(\App\Models\TiketPaket::KATEGORI_UMUM, collect());
        $paketRombongan = $tiketPaket->get(\App\Models\TiketPaket::KATEGORI_ROMBONGAN, collect());
        $paketById = $tiketPaket->flatten()->keyBy('id');
        $diskonAktif = $diskon->flatten();
        $heroPaket = $paketUmum->first();
        $heroDiskon = $heroPaket ? $diskon->get($heroPaket->id, collect())->first() : null;
        $destinasiLain = array_slice($destinasi, 1);

        $keunggulan = [
            ['judul' => 'Tiket online', 'teks' => 'Pesan dari mana saja, tanpa antre di loket.', 'ikon' => 'ticket'],
            ['judul' => 'E-tiket QR', 'teks' => 'Langsung tersedia di akun setelah lunas.', 'ikon' => 'qr'],
            ['judul' => 'Pembayaran aman', 'teks' => 'Diproses melalui Midtrans.', 'ikon' => 'shield'],
            ['judul' => 'Bantuan admin', 'teks' => 'Untuk kendala pesanan dan rombongan.', 'ikon' => 'chat'],
        ];

        $alur = [
            ['Pilih paket & tanggal', 'Tentukan tanggal kunjungan dan jumlah tiket, lalu buat pesanan.'],
            ['Bayar via Midtrans', 'Selesaikan pembayaran dengan metode yang tersedia.'],
            ['Tunjukkan e-tiket', 'E-tiket QR terbit setelah pembayaran terverifikasi.'],
        ];

        $faq = [
            ['q' => 'Kapan e-ticket terbit?', 'a' => 'Setelah status pembayaran berhasil diverifikasi oleh sistem. Tiket dapat dilihat dari riwayat pesanan.'],
            ['q' => 'Bagaimana jika pengajuan rombongan ditolak?', 'a' => 'Alasan penolakan admin tampil di detail pesanan pada halaman riwayat. Pesanan yang ditolak tidak dapat dibayar.'],
            ['q' => 'Bisakah saya mengganti nama peserta?', 'a' => 'Perubahan nama mandiri belum tersedia. Hubungi kanal resmi The Nice Park sebelum hari kunjungan.'],
            ['q' => 'Berapa jumlah tiket per pesanan?', 'a' => 'Tiket umum maksimal 10 orang per pesanan. Untuk 11 peserta atau lebih, gunakan pengajuan paket rombongan.'],
        ];
    @endphp

    <section class="relative overflow-hidden bg-white">
        <div class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-[420px] bg-gradient-to-b from-park-50/80 via-park-50/40 to-transparent" aria-hidden="true"></div>

        <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 py-14 sm:px-6 lg:grid-cols-[1.05fr_0.95fr] lg:gap-16 lg:px-8 lg:py-20 xl:py-24">
            <div class="hero-enter">
                <p class="inline-flex items-center gap-2 rounded-full border border-park-200 bg-white/80 px-3 py-1 text-xs font-semibold text-ink-500 shadow-sm">
                    <span class="h-1.5 w-1.5 rounded-full bg-parkGreen-400" aria-hidden="true"></span>
                    The Nice Park &middot; Rumpin, Bogor
                </p>

                <h1 class="mt-5 text-4xl font-extrabold leading-[1.05] tracking-tight text-ink sm:text-5xl xl:text-6xl">
                    Main sepuasnya, cukup
                    <span class="font-display font-medium italic text-parkGreen-400">sekali bayar</span>.
                </h1>

                <p class="mt-5 max-w-xl text-base leading-7 text-ink-500">
                    Playground indoor &amp; outdoor, mini zoo edukatif, dan foodcourt dalam satu taman keluarga di Rumpin. Pesan tiket online, tunjukkan e-tiket saat masuk.
                </p>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('pesan.kategori', ['kategori' => 'umum']) }}" class="park-btn-lift inline-flex items-center justify-center gap-2 rounded-full bg-parkGreen-400 px-6 py-3 text-sm font-bold text-ink transition hover:bg-parkGreen-300 active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-parkGreen-400 focus-visible:ring-offset-2">
                        Pesan tiket
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
                    <a href="#katalog" class="park-btn-lift inline-flex items-center justify-center gap-2 rounded-full border border-park-200 bg-white px-6 py-3 text-sm font-semibold text-ink transition hover:border-ink hover:bg-park-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-parkGreen-400 focus-visible:ring-offset-2">
                        Lihat paket
                    </a>
                </div>

                <ul class="mt-8 flex flex-wrap gap-2 text-xs font-medium text-ink-500">
                    <li class="rounded-full border border-park-200 bg-park-50 px-3 py-1.5">Playground indoor &amp; outdoor</li>
                    <li class="rounded-full border border-park-200 bg-park-50 px-3 py-1.5">Mini zoo edukatif</li>
                    <li class="rounded-full border border-park-200 bg-park-50 px-3 py-1.5">Foodcourt &amp; musholla</li>
                </ul>
            </div>

            <div class="hero-enter hero-enter-delay-1 relative">
                <div class="relative overflow-hidden rounded-[2rem] border border-park-200 bg-park-100 shadow-2xl shadow-ink/10">
                    <img
                        src="{{ asset('images/destinasi/opt/park-rumpin.jpg') }}"
                        alt="Suasana The Nice Park Rumpin dari udara"
                        class="aspect-[4/3] w-full object-cover"
                        width="1200"
                        height="900"
                        fetchpriority="high"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-park-900/70 via-park-900/5 to-transparent" aria-hidden="true"></div>

                    <span class="absolute left-4 top-4 inline-flex items-center gap-1.5 rounded-full bg-white/15 px-3 py-1 text-xs font-semibold text-parkText-500 backdrop-blur">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                        Rumpin, Bogor
                    </span>

                    @if ($heroPaket)
                        <div class="absolute inset-x-4 bottom-4 rounded-2xl border border-white/40 bg-white/95 p-4 shadow-lg backdrop-blur sm:inset-x-auto sm:left-4 sm:w-72">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-ink-500">Paket favorit</p>
                                @if ($heroDiskon)
                                    <span class="rounded-full bg-parkGreen-50 px-2 py-0.5 text-[10px] font-bold text-parkGreen-700">Promo</span>
                                @endif
                            </div>
                            <p class="mt-1.5 text-sm font-bold text-ink">{{ $heroPaket->nama }}</p>
                            <div class="mt-1 flex items-baseline gap-1">
                                <span class="text-2xl font-extrabold tracking-tight text-ink">Rp {{ number_format($heroPaket->harga, 0, ',', '.') }}</span>
                                <span class="text-xs text-ink-500">/ orang</span>
                            </div>
                            <a href="{{ route('pesan.create', $heroPaket) }}" class="park-btn-lift mt-3 flex w-full items-center justify-center gap-2 rounded-full bg-park-500 px-4 py-2.5 text-xs font-semibold text-parkText-500 transition hover:bg-park-600">
                                Pesan sekarang
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section class="border-y border-park-200 bg-park-50" aria-label="Keunggulan">
        <div class="mx-auto grid max-w-7xl gap-px px-4 sm:grid-cols-2 sm:px-6 lg:grid-cols-4 lg:px-8">
            @foreach ($keunggulan as $item)
                <div class="flex items-start gap-3 py-6 sm:px-4 lg:px-6">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white text-parkGreen-400 ring-1 ring-park-200">
                        @switch($item['ikon'])
                            @case('ticket')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v1a2 2 0 0 0 0 4v1a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-1a2 2 0 0 0 0-4Z"/><path d="M13 7v2M13 15v2"/></svg>
                                @break
                            @case('qr')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><path d="M14 14h3v3h-3zM20 14v.01M14 20h.01M17 20h4v-4"/></svg>
                                @break
                            @case('shield')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3 5 6v6c0 4.5 3 7.5 7 9 4-1.5 7-4.5 7-9V6l-7-3Z"/><path d="m9 12 2 2 4-4"/></svg>
                                @break
                            @default
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H8l-4 4V6a2 2 0 0 1 2-2h13a2 2 0 0 1 2 2Z"/></svg>
                        @endswitch
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-ink">{{ $item['judul'] }}</p>
                        <p class="mt-0.5 text-xs leading-5 text-ink-500">{{ $item['teks'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section id="fasilitas" class="scroll-mt-24 bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div class="max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-parkGreen-600">Fasilitas</p>
                    <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">Fasilitas & Wahana <span class="font-display font-medium italic text-parkGreen-400">The Nice Park</span></h2>
                    <p class="mt-3 text-sm leading-6 text-ink-500">Dari playground dan wahana sampai mini zoo edukatif, semua termasuk dalam satu tiket.</p>
                </div>
                <a href="#katalog" class="inline-flex items-center gap-2 text-sm font-semibold text-ink transition hover:text-parkGreen-600">
                    Lihat paket tiket
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
            </div>

            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @forelse ($fasilitas as $item)
                    <a href="{{ route('fasilitas.show', $item) }}" class="group relative overflow-hidden rounded-2xl border border-park-200 bg-park-100">
                        @if ($item->gambar)
                            <img src="{{ $item->gambar_url }}" alt="{{ $item->nama }}" class="aspect-[4/5] w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
                        @else
                            <div class="aspect-[4/5] flex items-center justify-center bg-park-100">
                                <svg class="h-20 w-20 text-ink-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="12" cy="12" r="3"/><path d="M3 12h18M12 3v18"/></svg>
                            </div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-park-900/85 via-park-900/10 to-transparent transition-opacity duration-300 group-hover:opacity-100" aria-hidden="true"></div>
                        
                        <!-- Hover notification -->
                        <div class="absolute inset-0 flex items-center justify-center opacity-0 transition-opacity duration-300 group-hover:opacity-100" aria-hidden="true">
                            <div class="text-center px-4 transform transition-transform duration-300 group-hover:scale-100 scale-95">
                                <span class="inline-flex items-center gap-2 rounded-full bg-white/90 px-4 py-2 text-sm font-semibold text-ink shadow-lg backdrop-blur-sm">
                                    <svg class="h-4 w-4 text-parkGreen-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
                                    Lihat detail fasilitas
                                </span>
                            </div>
                        </div>

                        <div class="absolute inset-x-0 bottom-0 p-4 text-parkText-500">
                            <p class="text-sm font-bold">{{ $item->nama }}</p>
                            @if ($item->deskripsi)
                                <p class="mt-1 text-xs leading-5 text-parkText-500/90 line-clamp-2">{{ $item->deskripsi }}</p>
                            @endif
                        </div>
                    </a>
                @empty
                    <div class="col-span-full text-center py-12 text-ink-500">
                        <svg class="mx-auto h-12 w-12 text-ink-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="12" cy="12" r="3"/><path d="M3 12h18M12 3v18"/></svg>
                        <p class="mt-3">Belum ada data fasilitas.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section id="katalog" class="scroll-mt-24 bg-park-50 py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-parkGreen-600">Tiket</p>
                <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">Pilih paket <span class="font-display font-medium italic text-parkGreen-400">favoritmu</span></h2>
                <p class="mt-3 text-sm leading-6 text-ink-500">Harga per orang. Diskon yang sedang berlaku diterapkan otomatis saat pesanan dibuat.</p>
            </div>

            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($paketUmum as $tiket)
                    @php($diskonTiket = $diskon->get($tiket->id, collect()))
                    <article class="flex flex-col rounded-2xl border border-park-200 bg-white p-6 transition hover:-translate-y-0.5 hover:border-park-200 hover:shadow-lg hover:shadow-ink/5">
                        <div class="flex items-start justify-between gap-3">
                            <span class="rounded-full bg-parkGreen-50 px-2.5 py-1 text-[11px] font-bold text-parkGreen-700">Umum</span>
                            @if ($diskonTiket->isNotEmpty())
                                <span class="rounded-full bg-parkGreen-500 px-2.5 py-1 text-[11px] font-bold text-parkText-500">Promo</span>
                            @endif
                        </div>

                        <h3 class="mt-4 text-lg font-bold text-ink">{{ $tiket->nama }}</h3>

                        <p class="mt-2 flex items-baseline gap-1">
                            <span class="text-2xl font-extrabold tracking-tight text-ink">Rp {{ number_format($tiket->harga, 0, ',', '.') }}</span>
                            <span class="text-xs text-ink-500">/ orang</span>
                        </p>

                        @if ($tiket->deskripsi)
                            <p class="mt-3 text-sm leading-6 text-ink-500">{{ $tiket->deskripsi }}</p>
                        @endif

                        @if ($tiket->fasilitas->isNotEmpty())
                            <p class="mt-3 text-xs leading-5 text-ink-500"><span class="font-semibold text-ink">Fasilitas:</span> {{ $tiket->fasilitas->pluck('nama')->implode(', ') }}</p>
                        @endif

                        <p class="mt-3 text-xs text-ink-500">Kuota harian {{ number_format($tiket->kuota_harian, 0, ',', '.') }} tiket</p>

                        @if ($diskonTiket->isNotEmpty())
                            <ul class="mt-3 flex flex-wrap gap-1.5">
                                @foreach ($diskonTiket as $item)
                                    <li class="rounded-full bg-parkGreen-50 px-2.5 py-1 text-[11px] font-semibold text-parkGreen-700">
                                        {{ $item->nama }} &middot;
                                        @if ($item->tipe === \App\Models\Diskon::TIPE_PERSEN)
                                            hemat {{ $item->nilai }}%
                                        @else
                                            hemat Rp {{ number_format($item->nilai, 0, ',', '.') }}
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        <div class="mt-auto flex gap-2 pt-5">
                            <a href="{{ route('pesan.create', $tiket) }}" class="park-btn-lift flex-1 rounded-full bg-park-500 px-4 py-2.5 text-center text-sm font-semibold text-parkText-500 transition hover:bg-park-600">Pesan</a>
                            <a href="{{ route('katalog.show', $tiket) }}" class="park-btn-lift rounded-full border border-park-200 px-4 py-2.5 text-sm font-semibold text-ink transition hover:border-ink">Detail</a>
                        </div>
                    </article>
                @empty
                    <p class="text-sm text-ink-500">Belum ada paket tiket aktif untuk kategori ini.</p>
                @endforelse
            </div>

            <div class="mt-8 rounded-2xl border border-park-200 bg-white p-5 sm:p-6">
                <h3 class="text-sm font-bold text-ink">Ketentuan Pemilihan Tiket</h3>
                <p class="mt-1 text-sm leading-6 text-ink-500">Tiket umum dapat dipesan untuk maksimal 10 orang per pesanan. Untuk lebih dari 10 orang, ajukan paket rombongan agar harga dan jadwal disesuaikan bersama admin.</p>
            </div>
        </div>
    </section>

    @if ($diskonAktif->isNotEmpty())
        <section id="promo" class="bg-white py-16 sm:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="overflow-hidden rounded-3xl bg-park-900 p-8 text-parkText-500 sm:p-12">
                    <div class="grid gap-8 lg:grid-cols-[0.9fr_1.1fr] lg:items-center">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-parkGreen-400">Promo aktif</p>
                            <h2 class="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl">Harga lebih ringan untuk <span class="font-display font-medium italic text-parkGreen-300">kunjunganmu</span></h2>
                            <p class="mt-3 text-sm leading-6 text-ink-400">Diskon berlaku sesuai periode dan paket. Potongan diterapkan otomatis saat pesanan dibuat.</p>
                            <a href="{{ route('pesan.kategori', ['kategori' => 'umum']) }}" class="park-btn-lift mt-6 inline-flex items-center justify-center gap-2 rounded-full bg-parkGreen-400 px-6 py-3 text-sm font-bold text-ink transition hover:bg-parkGreen-300">
                                Pesan dengan promo
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                            </a>
                        </div>

                        <ul class="grid gap-3 sm:grid-cols-2">
                            @foreach ($diskonAktif as $item)
                                <li class="rounded-2xl border border-white/10 bg-white/5 p-4">
                                    <p class="text-sm font-bold text-parkText-500">{{ $item->nama }}</p>
                                    <p class="mt-1 text-xs text-ink-400">{{ $paketById->get($item->tiket_paket_id)?->nama ?? 'Paket tiket' }}</p>
                                    <p class="mt-3 text-lg font-extrabold text-parkGreen-300">
                                        @if ($item->tipe === \App\Models\Diskon::TIPE_PERSEN)
                                            Hemat {{ $item->nilai }}%
                                        @else
                                            Hemat Rp {{ number_format($item->nilai, 0, ',', '.') }}
                                        @endif
                                    </p>
                                    <p class="mt-1 text-[11px] text-ink-500">Berlaku s/d {{ $item->tanggal_selesai->translatedFormat('d M Y') }}</p>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <section class="bg-park-50 py-16 sm:py-20">
        <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 sm:px-6 lg:grid-cols-2 lg:gap-16 lg:px-8">
            <div class="relative overflow-hidden rounded-3xl border border-park-200">
                <img src="{{ asset('images/download.jpg') }}" alt="Area bermain The Nice Park Rumpin" class="aspect-[4/3] w-full object-cover" loading="lazy">
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-parkGreen-600">Sekali bayar</p>
                <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">Satu harga untuk <span class="font-display font-medium italic text-parkGreen-400">seharian</span> bermain</h2>
                <p class="mt-4 text-sm leading-7 text-ink-500">
                    Datang pagi, main sepuasnya, lalu tutup hari dengan kuliner di foodcourt. Semua area utama sudah termasuk dalam satu tiket.
                </p>

                <ul class="mt-6 grid gap-3 sm:grid-cols-2">
                    @foreach (['Playground indoor & outdoor', 'Mini zoo edukatif', 'Foodcourt & musholla', 'Area parkir'] as $fasilitas)
                        <li class="flex items-start gap-2.5 rounded-xl border border-park-200 bg-white p-3 text-sm text-ink-700">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-parkGreen-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>
                            {{ $fasilitas }}
                        </li>
                    @endforeach
                </ul>

                <div class="mt-7 flex flex-wrap gap-3">
                    <a href="{{ route('pesan.kategori', ['kategori' => 'umum']) }}" class="park-btn-lift inline-flex items-center justify-center gap-2 rounded-full bg-parkGreen-400 px-6 py-3 text-sm font-bold text-ink transition hover:bg-parkGreen-300">
                        Pesan tiket
                    </a>
                    <a href="https://www.google.com/maps/dir/?api=1&destination=-6.4708883,106.6457887" target="_blank" rel="noopener noreferrer" class="park-btn-lift inline-flex items-center justify-center gap-2 rounded-full border border-park-200 bg-white px-6 py-3 text-sm font-semibold text-ink transition hover:border-ink hover:bg-park-50">
                        Petunjuk arah
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section id="rombongan" class="scroll-mt-24 bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-[0.9fr_1.1fr] lg:items-center">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-parkGreen-600">Rombongan</p>
                    <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">Kunjungan sekolah &amp; <span class="font-display font-medium italic text-parkGreen-400">rombongan</span></h2>
                    <p class="mt-3 text-sm leading-6 text-ink-500">Untuk 11 peserta atau lebih. Ajukan data sekolah, tanggal, dan daftar peserta; pembayaran dibuka setelah disetujui admin.</p>

                    <ol class="mt-6 space-y-3 text-sm text-ink-700">
                        @foreach (['Ajukan data sekolah dan tanggal kunjungan.', 'Admin meninjau pengajuan dan daftar peserta.', 'Bayar setelah pengajuan disetujui.', 'Tunjukkan e-tiket rombongan saat masuk.'] as $index => $step)
                            <li class="flex items-start gap-3">
                                <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-parkGreen-50 text-xs font-bold text-parkGreen-700">{{ $index + 1 }}</span>
                                <span class="leading-6">{{ $step }}</span>
                            </li>
                        @endforeach
                    </ol>

                    <a href="{{ route('pesan.kategori', ['kategori' => 'rombongan']) }}" class="park-btn-lift mt-7 inline-flex items-center justify-center gap-2 rounded-full bg-park-500 px-6 py-3 text-sm font-semibold text-parkText-500 transition hover:bg-park-600">
                        Ajukan rombongan
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    @forelse ($paketRombongan as $tiket)
                        <article class="rounded-2xl border border-park-200 bg-park-50 p-5">
                            <p class="text-xs font-semibold text-parkGreen-700">Rombongan</p>
                            <h3 class="mt-1 text-base font-bold text-ink">{{ $tiket->nama }}</h3>
                            <p class="mt-2 text-xl font-extrabold text-ink">Rp {{ number_format($tiket->harga, 0, ',', '.') }} <span class="text-xs font-normal text-ink-500">/ peserta</span></p>
                            @if ($tiket->deskripsi)
                                <p class="mt-2 text-xs leading-5 text-ink-500">{{ $tiket->deskripsi }}</p>
                            @endif
                            <a href="{{ route('pesan.kategori', ['kategori' => 'rombongan']) }}" class="mt-4 inline-flex items-center gap-1 text-xs font-semibold text-parkGreen-700 transition hover:text-park-800">
                                Ajukan paket ini
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                            </a>
                        </article>
                    @empty
                        <p class="text-sm text-ink-500">Paket rombongan akan segera tersedia.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    @if (count($destinasiLain) > 0)
        <section class="bg-park-50 py-16 sm:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-parkGreen-600">Jaringan The Nice</p>
                    <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">Jelajahi The Nice <span class="font-display font-medium italic text-parkGreen-400">lainnya</span></h2>
                    <p class="mt-3 text-sm leading-6 text-ink-500">The Nice Park Rumpin adalah bagian dari jaringan taman bermain The Nice di berbagai kota.</p>
                </div>

                <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach (array_slice($destinasiLain, 0, 8) as $d)
                        @if (! empty($d['url']))
                            <a href="{{ $d['url'] }}" target="_blank" rel="noopener noreferrer" class="group relative overflow-hidden rounded-2xl border border-park-200">
                        @else
                            <div class="group relative overflow-hidden rounded-2xl border border-park-200">
                        @endif
                            <img src="{{ asset($d['gambar']) }}" alt="{{ $d['nama'] }}" class="aspect-[4/3] w-full object-cover transition duration-500 group-hover:scale-[1.03]" loading="lazy">
                            <div class="absolute inset-0 bg-gradient-to-t from-park-900/85 via-park-900/10 to-transparent" aria-hidden="true"></div>
                            <p class="absolute inset-x-0 bottom-0 p-4 text-sm font-semibold text-parkText-500">{{ $d['nama'] }}</p>
                        @if (! empty($d['url']))
                            </a>
                        @else
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section id="cara-memesan" class="scroll-mt-24 bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-parkGreen-600">Alur pemesanan</p>
                <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">Dari pilih tiket sampai <span class="font-display font-medium italic text-parkGreen-400">masuk taman</span></h2>
            </div>

            <div class="mt-8 grid gap-4 sm:grid-cols-3">
                @foreach ($alur as $index => $step)
                    <article class="rounded-2xl border border-park-200 bg-park-50 p-6">
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-parkGreen-400 text-sm font-bold text-ink">{{ $index + 1 }}</span>
                        <h3 class="mt-4 text-base font-bold text-ink">{{ $step[0] }}</h3>
                        <p class="mt-2 text-sm leading-6 text-ink-500">{{ $step[1] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section id="faq" class="scroll-mt-24 bg-park-50 py-16 sm:py-20">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">Pertanyaan yang <span class="font-display font-medium italic text-parkGreen-400">sering diajukan</span></h2>

            <div class="mt-8 divide-y divide-park-200 overflow-hidden rounded-2xl border border-park-200 bg-white">
                @foreach ($faq as $item)
                    <details class="group p-5">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-sm font-semibold text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-parkGreen-400">
                            {{ $item['q'] }}
                            <svg class="h-4 w-4 shrink-0 text-ink-400 transition group-open:rotate-180" viewBox="0 0 16 16" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m4 6 4 4 4-4"/></svg>
                        </summary>
                        <p class="mt-3 text-sm leading-6 text-ink-500">{{ $item['a'] }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-white pb-16 sm:pb-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-3xl bg-park-900 px-6 py-12 text-parkText-500 sm:px-12 sm:py-16">
                <div class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full bg-parkGreen-400/20 blur-3xl" aria-hidden="true"></div>
                <div class="relative flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-3xl font-extrabold tracking-tight sm:text-4xl">Siap main di <span class="font-display font-medium italic text-parkGreen-300">The Nice Park</span>?</h2>
                        <p class="mt-2 max-w-xl text-sm text-ink-400">Pesan tiket online, pilih tanggal kunjungan, dan tunjukkan e-tiket saat masuk.</p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('pesan.kategori', ['kategori' => 'umum']) }}" class="park-btn-lift inline-flex items-center justify-center gap-2 rounded-full bg-parkGreen-400 px-6 py-3 text-sm font-bold text-ink transition hover:bg-parkGreen-300">
                            Pesan tiket
                        </a>
                        <a href="{{ route('pesan.kategori', ['kategori' => 'rombongan']) }}" class="park-btn-lift inline-flex items-center justify-center gap-2 rounded-full border border-white/20 px-6 py-3 text-sm font-semibold text-parkText-500 transition hover:bg-white/10">
                            Ajukan rombongan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
