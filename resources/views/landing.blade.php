@extends('layouts.public')

@section('title', 'The Nice Park - Tiket & Paket Wisata Keluarga di Rumpin')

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
        ['judul' => 'E-tiket QR', 'teks' => 'Langsung terbit di akun setelah pembayaran lunas.', 'ikon' => 'qr'],
        ['judul' => 'Pembayaran aman', 'teks' => 'Diproses melalui Midtrans.', 'ikon' => 'shield'],
        ['judul' => 'Bantuan admin', 'teks' => 'Untuk kendala pesanan dan rombongan.', 'ikon' => 'chat'],
    ];

    $alur = [
        ['Pilih tiket & tanggal', 'Tentukan tanggal kunjungan dan jumlah tiket, lalu buat pesanan.'],
        ['Bayar via Midtrans', 'Selesaikan pembayaran dengan metode yang tersedia.'],
        ['Tunjukkan e-tiket', 'E-tiket QR terbit setelah pembayaran terverifikasi.'],
    ];

    $faq = [
        ['q' => 'Kapan e-ticket terbit?', 'a' => 'Setelah status pembayaran berhasil diverifikasi oleh sistem. Tiket dapat dilihat dari riwayat pesanan.'],
        ['q' => 'Bagaimana jika pengajuan rombongan ditolak?', 'a' => 'Alasan penolakan admin tampil di detail pesanan pada halaman riwayat. Pesanan yang ditolak tidak dapat dibayar.'],
        ['q' => 'Bisakah saya mengganti nama peserta?', 'a' => 'Perubahan nama mandiri belum tersedia. Hubungi kanal resmi The Nice Park sebelum hari kunjungan.'],
        ['q' => 'Berapa jumlah tiket per pesanan?', 'a' => 'Tiket umum maksimal 10 orang per pesanan. Untuk 11 peserta atau lebih, gunakan pengajuan tiket rombongan.'],
    ];

    // Kurasi fasilitas unggulan untuk komposisi bento (data tetap dari backend).
    $fasilitasUtama = $fasilitas->take(5);
    $galeri = collect([
        ['src' => 'images/destinasi/opt/park-rumpin.jpg', 'alt' => 'Tampilan udara The Nice Park Rumpin', 'caption' => 'Suasana taman dari udara'],
        ['src' => 'images/thenicepark.jpg', 'alt' => 'Area playground The Nice Park', 'caption' => 'Playground indoor & outdoor'],
        ['src' => 'images/thnicepark.jpg', 'alt' => 'Area santai bernuansa hijau', 'caption' => 'Spot santai keluarga'],
        ['src' => 'images/download.jpg', 'alt' => 'Area kuliner The Nice Park', 'caption' => 'Foodcourt & kuliner'],
        ['src' => 'images/download (1).jpg', 'alt' => 'Kegiatan di The Nice Park', 'caption' => 'Wahana & kegiatan'],
        ['src' => 'images/images (8).jpg', 'alt' => 'Suasana kunjungan keluarga', 'caption' => 'Momen kunjungan'],
    ]);
@endphp

{{-- ============ A. HERO ============ --}}
<section id="beranda" class="relative isolate overflow-hidden bg-brand-navy text-brand-white">
    <div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
        <div class="absolute -left-24 top-10 h-72 w-72 rounded-full bg-brand-gold/10 blur-3xl"></div>
        <div class="absolute inset-x-0 bottom-0 h-40 bg-gradient-to-t from-brand-navy-900/60 to-transparent"></div>
    </div>

    <div class="mx-auto grid max-w-7xl items-center gap-10 px-4 pb-16 pt-[5.5rem] sm:px-6 sm:pt-[6.5rem] lg:grid-cols-12 lg:gap-8 lg:px-8 lg:pb-24 lg:pt-32">
        {{-- Copy --}}
        <div class="hero-enter lg:col-span-5 lg:pr-6">
            <p class="flex items-center gap-2.5 text-xs font-semibold uppercase tracking-[0.2em] text-brand-gold">
                <span class="h-px w-8 bg-brand-gold" aria-hidden="true"></span>
                Rumpin &middot; Kabupaten Bogor
            </p>

            <h1 class="mt-6 font-display text-4xl font-semibold leading-[1.05] tracking-tight text-brand-white sm:text-5xl xl:text-[3.75rem]">
                Main seharian,<br>
                cukup <span class="italic text-brand-gold">sekali bayar</span>.
            </h1>

            <p class="mt-6 max-w-md text-base leading-7 text-brand-gray-300">
                Playground indoor &amp; outdoor, mini zoo edukatif, dan foodcourt dalam satu taman keluarga. Pesan tiket online, tunjukkan e-tiket saat masuk.
            </p>

            <div class="mt-8 flex flex-wrap items-center gap-3">
                <a href="{{ route('pesan.kategori', ['kategori' => 'umum']) }}" class="park-btn-lift inline-flex items-center justify-center gap-2 rounded-md bg-brand-gold px-6 py-3.5 text-sm font-bold text-brand-navy transition hover:bg-brand-gold-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-gold focus-visible:ring-offset-2 focus-visible:ring-offset-brand-navy">
                    Pesan tiket
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
                <a href="#katalog" class="park-btn-lift inline-flex items-center justify-center gap-2 rounded-md border border-white/25 px-6 py-3.5 text-sm font-semibold text-brand-white transition hover:border-brand-gold hover:text-brand-gold focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-gold focus-visible:ring-offset-2 focus-visible:ring-offset-brand-navy">
                    Lihat tiket
                </a>
            </div>

            <dl class="mt-10 flex flex-wrap gap-x-8 gap-y-3 border-t border-white/10 pt-6 text-sm">
                <div class="flex items-center gap-2 text-brand-gray-300">
                    <svg class="h-4 w-4 text-brand-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                    Rumpin, Bogor
                </div>
                <div class="flex items-center gap-2 text-brand-gray-300">
                    <svg class="h-4 w-4 text-brand-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                    Buka setiap hari
                </div>
            </dl>
        </div>

        {{-- Media --}}
        <div class="hero-enter hero-enter-delay-1 relative lg:col-span-7">
            <div class="relative overflow-hidden rounded-xl border border-white/10 bg-brand-navy-800 shadow-2xl shadow-black/30">
                <img
                    src="{{ asset('images/destinasi/opt/park-rumpin.jpg') }}"
                    alt="Suasana The Nice Park Rumpin dari udara"
                    class="aspect-[4/3] w-full object-cover sm:aspect-[16/11]"
                    width="1200" height="900" fetchpriority="high"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-brand-navy-900/70 via-transparent to-transparent" aria-hidden="true"></div>

                @if ($heroPaket)
                    <div class="absolute inset-x-4 bottom-4 sm:inset-x-auto sm:left-6 sm:bottom-6 sm:w-80">
                        <div class="rounded-lg bg-brand-white p-5 text-brand-navy shadow-xl">
                            <div class="flex items-center justify-between gap-3">
                                <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-neutral-500">Tiket favorit</p>
                                @if ($heroDiskon)
                                    <span class="rounded-sm bg-brand-gold px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-brand-navy">Promo</span>
                                @endif
                            </div>
                            <p class="mt-2 font-display text-lg font-semibold leading-snug text-brand-navy">{{ $heroPaket->nama }}</p>
                            <div class="mt-3 flex items-baseline gap-1.5 border-t border-dashed border-brand-gray pt-3">
                                <span class="text-2xl font-extrabold tracking-tight text-brand-navy">Rp {{ number_format($heroPaket->harga, 0, ',', '.') }}</span>
                                <span class="text-xs text-neutral-500">/ orang</span>
                            </div>
                            @php($heroInfo = $ketersediaan[$heroPaket->id] ?? null)
                            @if ($heroInfo)
                                <p class="mt-2 text-xs font-semibold text-neutral-600">
                                    {{ \App\Models\TiketPaket::STATUS_PENJUALAN[$heroInfo['status']] }} &middot;
                                    sisa {{ number_format($heroInfo['sisa'], 0, ',', '.') }} tiket hari ini
                                </p>
                            @endif
                            <a href="{{ route('pesan.create', $heroPaket) }}" class="park-btn-lift mt-4 flex w-full items-center justify-center gap-2 rounded-md bg-brand-navy px-4 py-2.5 text-sm font-semibold text-brand-white transition hover:bg-brand-navy-800">
                                Pesan sekarang
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- ============ B. VALUE STRIP ============ --}}
<section aria-label="Keunggulan layanan" class="border-b border-brand-gray bg-brand-white">
    <div class="mx-auto grid max-w-7xl grid-cols-1 divide-y divide-brand-gray px-4 sm:grid-cols-2 sm:divide-y-0 sm:px-6 lg:grid-cols-4 lg:divide-x lg:px-8 [&>*]:py-6 sm:[&>*]:px-5 sm:[&>*:first-child]:pl-0 sm:[&>*:last-child]:pr-0">
        @foreach ($keunggulan as $item)
            <div class="flex items-start gap-3.5">
                <span class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-md bg-brand-navy-50 text-brand-navy ring-1 ring-brand-gray">
                    @switch($item['ikon'])
                        @case('ticket')
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v1a2 2 0 0 0 0 4v1a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-1a2 2 0 0 0 0-4Z"/><path d="M13 7v2M13 15v2"/></svg>
                            @break
                        @case('qr')
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><path d="M14 14h3v3h-3zM20 14v.01M14 20h.01M17 20h4v-4"/></svg>
                            @break
                        @case('shield')
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3 5 6v6c0 4.5 3 7.5 7 9 4-1.5 7-4.5 7-9V6l-7-3Z"/><path d="m9 12 2 2 4-4"/></svg>
                            @break
                        @default
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H8l-4 4V6a2 2 0 0 1 2-2h13a2 2 0 0 1 2 2Z"/></svg>
                    @endswitch
                </span>
                <div>
                    <p class="text-sm font-bold text-brand-navy">{{ $item['judul'] }}</p>
                    <p class="mt-1 text-xs leading-5 text-neutral-500">{{ $item['teks'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- ============ C. TENTANG / EDITORIAL SPLIT ============ --}}
<section id="tentang" class="scroll-mt-24 overflow-hidden bg-brand-white py-20 sm:py-28">
    <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-2 lg:gap-20 lg:px-8">
        <div class="relative order-2 lg:order-1">
            <div class="overflow-hidden rounded-xl">
                <img src="{{ asset('images/download.jpg') }}" alt="Area bermain keluarga di The Nice Park Rumpin" class="aspect-[5/6] w-full object-cover" loading="lazy" width="800" height="960">
            </div>
            <div class="absolute -bottom-6 -right-4 hidden w-44 rounded-lg bg-brand-navy p-5 text-brand-white shadow-xl sm:block lg:-right-8">
                <p class="font-display text-3xl font-semibold text-brand-gold">1&times;</p>
                <p class="mt-1 text-xs leading-5 text-brand-gray-300">bayar untuk semua wahana utama, main sepuasnya seharian.</p>
            </div>
        </div>

        <div class="order-1 lg:order-2">
            <p class="flex items-center gap-2.5 text-xs font-semibold uppercase tracking-[0.2em] text-brand-navy">
                <span class="h-px w-8 bg-brand-gold" aria-hidden="true"></span>
                Tentang The Nice Park
            </p>
            <h2 class="mt-5 font-display text-3xl font-semibold leading-tight tracking-tight text-brand-black sm:text-4xl">
                Satu taman, seharian <span class="italic text-brand-gold-600">keseruan</span> keluarga.
            </h2>
            <p class="mt-5 text-base leading-7 text-neutral-600">
                The Nice Park adalah taman wisata keluarga di Rumpin, Bogor. Datang pagi, main sepuasnya, lalu tutup hari dengan kuliner di foodcourt &mdash; semua area utama sudah termasuk dalam satu tiket.
            </p>

            <ul class="mt-8 grid gap-x-8 gap-y-4 sm:grid-cols-2">
                @foreach (['Playground indoor & outdoor', 'Mini zoo edukatif', 'Foodcourt & musholla', 'Area parkir luas'] as $fasilitas)
                    <li class="flex items-start gap-2.5 text-sm text-brand-navy">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-gold-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>
                        {{ $fasilitas }}
                    </li>
                @endforeach
            </ul>

            <div class="mt-9 flex flex-wrap gap-3">
                <a href="{{ route('pesan.kategori', ['kategori' => 'umum']) }}" class="park-btn-lift inline-flex items-center justify-center gap-2 rounded-md bg-brand-gold px-6 py-3 text-sm font-bold text-brand-navy transition hover:bg-brand-gold-600">
                    Pesan tiket
                </a>
                <a href="https://www.google.com/maps/dir/?api=1&destination=-6.4708883,106.6457887" target="_blank" rel="noopener noreferrer" class="park-btn-lift inline-flex items-center justify-center gap-2 rounded-md border border-brand-gray px-6 py-3 text-sm font-semibold text-brand-navy transition hover:border-brand-navy">
                    Petunjuk arah
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ============ D. FASILITAS BENTO ============ --}}
<section id="fasilitas" class="scroll-mt-24 bg-brand-navy-50 py-20 sm:py-28">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-6">
            <div class="max-w-2xl">
                <p class="flex items-center gap-2.5 text-xs font-semibold uppercase tracking-[0.2em] text-brand-navy">
                    <span class="h-px w-8 bg-brand-gold" aria-hidden="true"></span>
                    Fasilitas &amp; Wahana
                </p>
                <h2 class="mt-5 font-display text-3xl font-semibold leading-tight tracking-tight text-brand-black sm:text-4xl">
                    Yang bisa kamu mainkan <span class="italic text-brand-gold-600">di sini</span>.
                </h2>
                <p class="mt-4 text-base leading-7 text-neutral-600">Dari playground dan wahana air sampai mini zoo edukatif, semua dalam satu tiket.</p>
            </div>
            <a href="#katalog" class="group inline-flex items-center gap-2 text-sm font-semibold text-brand-navy transition hover:text-brand-gold-600">
                Lihat tiket
                <svg class="h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
            </a>
        </div>

        <div class="mt-12 grid auto-rows-[13rem] grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
            @forelse ($fasilitasUtama as $index => $item)
                @php($fitur = $index === 0)
                <a href="{{ route('fasilitas.show', $item) }}" class="group relative overflow-hidden rounded-xl {{ $fitur ? 'col-span-2 row-span-2' : '' }} bg-brand-navy">
                    @if ($item->gambar)
                        <img src="{{ $item->gambar_url }}" alt="{{ $item->nama }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105" loading="lazy">
                    @else
                        <div class="flex h-full w-full items-center justify-center bg-brand-navy-100">
                            <svg class="h-10 w-10 text-neutral-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="12" cy="12" r="3"/></svg>
                        </div>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-brand-navy-900/90 via-brand-navy-900/10 to-transparent" aria-hidden="true"></div>
                    <div class="absolute inset-x-0 bottom-0 p-4 {{ $fitur ? 'sm:p-6' : '' }}">
                        <p class="font-display {{ $fitur ? 'text-xl sm:text-2xl' : 'text-base' }} font-semibold text-brand-white">{{ $item->nama }}</p>
                        @if ($item->deskripsi)
                            <p class="mt-1 line-clamp-2 {{ $fitur ? 'max-w-sm text-sm' : 'text-xs' }} leading-5 text-brand-gray-300">{{ $item->deskripsi }}</p>
                        @endif
                        <span class="mt-3 inline-flex items-center gap-1.5 text-xs font-semibold text-brand-gold opacity-0 transition group-hover:opacity-100">
                            Lihat detail
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </span>
                    </div>
                </a>
            @empty
                <p class="col-span-full py-12 text-center text-neutral-500">Belum ada data fasilitas.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- ============ E. TIKET & PAKET (EDITORIAL ROWS) ============ --}}
<section id="katalog" class="scroll-mt-24 bg-brand-white py-20 sm:py-28">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <p class="flex items-center gap-2.5 text-xs font-semibold uppercase tracking-[0.2em] text-brand-navy">
                <span class="h-px w-8 bg-brand-gold" aria-hidden="true"></span>
                Tiket masuk
            </p>
            <h2 class="mt-5 font-display text-3xl font-semibold leading-tight tracking-tight text-brand-black sm:text-4xl">
                Pilih tiket <span class="italic text-brand-gold-600">favoritmu</span>.
            </h2>
            <p class="mt-4 text-base leading-7 text-neutral-600">Harga per orang. Diskon yang sedang berlaku diterapkan otomatis saat pesanan dibuat.</p>
        </div>

        <div class="mt-12 border-t border-brand-gray">
            @forelse ($paketUmum as $tiket)
                @php($diskonTiket = $diskon->get($tiket->id, collect()))
                <article class="grid gap-6 border-b border-brand-gray py-8 lg:grid-cols-12 lg:items-center lg:gap-8">
                    <div class="lg:col-span-5">
                        <div class="flex items-center gap-3">
                            <h3 class="font-display text-xl font-semibold text-brand-navy sm:text-2xl">{{ $tiket->nama }}</h3>
                            @if ($diskonTiket->isNotEmpty())
                                <span class="rounded-sm bg-brand-gold px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-brand-navy">Promo</span>
                            @endif
                        </div>
                        @if ($tiket->deskripsi)
                            <p class="mt-2 max-w-md text-sm leading-6 text-neutral-600">{{ $tiket->deskripsi }}</p>
                        @endif
                    </div>

                    <div class="lg:col-span-4">
                        @if ($tiket->fasilitas->isNotEmpty())
                            <p class="text-xs leading-5 text-neutral-500"><span class="font-semibold text-brand-navy">Termasuk:</span> {{ $tiket->fasilitas->pluck('nama')->implode(', ') }}</p>
                        @endif
                        <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-neutral-500">
                            <span>Kuota harian {{ number_format($tiket->kuota_harian, 0, ',', '.') }} tiket</span>
                            @php($infoKetersediaan = $ketersediaan[$tiket->id] ?? null)
                            @if ($infoKetersediaan)
                                <span class="font-semibold text-brand-navy">
                                    {{ \App\Models\TiketPaket::STATUS_PENJUALAN[$infoKetersediaan['status']] }}
                                    &middot; sisa {{ number_format($infoKetersediaan['sisa'], 0, ',', '.') }} hari ini
                                </span>
                            @endif
                            @if ($diskonTiket->isNotEmpty())
                                @foreach ($diskonTiket as $item)
                                    <span class="font-semibold text-brand-gold-600">
                                        {{ $item->nama }} &middot;
                                        @if ($item->tipe === \App\Models\Diskon::TIPE_PERSEN)
                                            hemat {{ $item->nilai }}%
                                        @else
                                            hemat Rp {{ number_format($item->nilai, 0, ',', '.') }}
                                        @endif
                                    </span>
                                @endforeach
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-4 lg:col-span-3 lg:justify-end">
                        <p class="flex items-baseline gap-1 lg:hidden">
                            <span class="text-2xl font-extrabold tracking-tight text-brand-black">Rp {{ number_format($tiket->harga, 0, ',', '.') }}</span>
                            <span class="text-xs text-neutral-500">/ orang</span>
                        </p>
                        <p class="hidden items-baseline gap-1 lg:flex">
                            <span class="text-2xl font-extrabold tracking-tight text-brand-black">Rp {{ number_format($tiket->harga, 0, ',', '.') }}</span>
                            <span class="text-xs text-neutral-500">/ orang</span>
                        </p>
                        <div class="flex shrink-0 gap-2">
                            <a href="{{ route('katalog.show', $tiket) }}" class="park-btn-lift rounded-md border border-brand-gray px-4 py-2.5 text-sm font-semibold text-brand-navy transition hover:border-brand-navy">Detail</a>
                            <a href="{{ route('pesan.create', $tiket) }}" class="park-btn-lift rounded-md bg-brand-gold px-4 py-2.5 text-sm font-bold text-brand-navy transition hover:bg-brand-gold-600">Pesan</a>
                        </div>
                    </div>
                </article>
            @empty
                <p class="py-8 text-sm text-neutral-500">Belum ada tiket aktif untuk kategori ini.</p>
            @endforelse
        </div>

        <p class="mt-8 max-w-3xl text-sm leading-6 text-neutral-500">
            <span class="font-semibold text-brand-navy">Ketentuan:</span> tiket umum dapat dipesan maksimal 10 orang per pesanan. Untuk 11 peserta atau lebih, ajukan tiket rombongan agar harga dan jadwal disesuaikan bersama admin.
        </p>
    </div>
</section>

{{-- ============ F. PROMO (conditional) ============ --}}
@if ($diskonAktif->isNotEmpty())
    <section id="promo" class="scroll-mt-24 bg-brand-navy py-20 text-brand-white sm:py-24">
        <div class="mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-[0.85fr_1.15fr] lg:items-center lg:gap-16 lg:px-8">
            <div>
                <p class="flex items-center gap-2.5 text-xs font-semibold uppercase tracking-[0.2em] text-brand-gold">
                    <span class="h-px w-8 bg-brand-gold" aria-hidden="true"></span>
                    Promo aktif
                </p>
                <h2 class="mt-5 font-display text-3xl font-semibold leading-tight tracking-tight sm:text-4xl">Harga lebih ringan untuk <span class="italic text-brand-gray-300">kunjunganmu</span>.</h2>
                <p class="mt-4 max-w-md text-base leading-7 text-brand-gray-300">Diskon berlaku sesuai periode dan tiket. Potongan diterapkan otomatis saat pesanan dibuat.</p>
                <a href="{{ route('pesan.kategori', ['kategori' => 'umum']) }}" class="park-btn-lift mt-7 inline-flex items-center justify-center gap-2 rounded-md bg-brand-gold px-6 py-3 text-sm font-bold text-brand-navy transition hover:bg-brand-gold-600">
                    Pesan dengan promo
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
            </div>

            <ul class="grid gap-px overflow-hidden rounded-xl border border-white/10 bg-white/10 sm:grid-cols-2">
                @foreach ($diskonAktif as $item)
                    <li class="bg-brand-navy p-6">
                        <p class="text-sm font-bold text-brand-white">{{ $item->nama }}</p>
                        <p class="mt-1 text-xs text-brand-gray-400">{{ $paketById->get($item->tiket_paket_id)?->nama ?? 'Tiket' }}</p>
                        <p class="mt-4 font-display text-2xl font-semibold text-brand-gold">
                            @if ($item->tipe === \App\Models\Diskon::TIPE_PERSEN)
                                Hemat {{ $item->nilai }}%
                            @else
                                Hemat Rp {{ number_format($item->nilai, 0, ',', '.') }}
                            @endif
                        </p>
                        <p class="mt-2 text-[11px] text-brand-gray-400">Berlaku s/d {{ $item->tanggal_selesai->translatedFormat('d M Y') }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endif

{{-- ============ G. ROMBONGAN (SPLIT + TIMELINE) ============ --}}
<section id="rombongan" class="scroll-mt-24 bg-brand-navy-50 py-20 sm:py-28">
    <div class="mx-auto grid max-w-7xl gap-12 px-4 sm:px-6 lg:grid-cols-2 lg:items-start lg:gap-20 lg:px-8">
        <div>
            <p class="flex items-center gap-2.5 text-xs font-semibold uppercase tracking-[0.2em] text-brand-navy">
                <span class="h-px w-8 bg-brand-gold" aria-hidden="true"></span>
                Rombongan
            </p>
            <h2 class="mt-5 font-display text-3xl font-semibold leading-tight tracking-tight text-brand-black sm:text-4xl">
                Kunjungan sekolah &amp; <span class="italic text-brand-gold-600">rombongan</span>.
            </h2>
            <p class="mt-4 text-base leading-7 text-neutral-600">Untuk 11 peserta atau lebih. Ajukan data sekolah, tanggal, dan daftar peserta; pembayaran dibuka setelah disetujui admin.</p>

            <ol class="mt-8 space-y-5">
                @foreach (['Ajukan data sekolah dan tanggal kunjungan.', 'Admin meninjau pengajuan dan daftar peserta.', 'Bayar setelah pengajuan disetujui.', 'Tunjukkan e-tiket rombongan saat masuk.'] as $index => $step)
                    <li class="flex gap-4">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand-navy text-sm font-bold text-brand-white">{{ $index + 1 }}</span>
                        <span class="pt-1 text-sm leading-6 text-brand-navy">{{ $step }}</span>
                    </li>
                @endforeach
            </ol>

            <a href="{{ route('pesan.kategori', ['kategori' => 'rombongan']) }}" class="park-btn-lift mt-8 inline-flex items-center justify-center gap-2 rounded-md bg-brand-gold px-6 py-3 text-sm font-bold text-brand-navy transition hover:bg-brand-gold-600">
                Ajukan rombongan
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
            </a>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            @forelse ($paketRombongan as $tiket)
                <article class="flex flex-col rounded-xl border border-brand-gray bg-brand-white p-6">
                    <span class="text-xs font-semibold uppercase tracking-wide text-brand-gold-600">Rombongan</span>
                    <h3 class="mt-2 font-display text-lg font-semibold text-brand-navy">{{ $tiket->nama }}</h3>
                    <p class="mt-3 flex items-baseline gap-1">
                        <span class="text-xl font-extrabold text-brand-black">Rp {{ number_format($tiket->harga, 0, ',', '.') }}</span>
                        <span class="text-xs font-normal text-neutral-500">/ peserta</span>
                    </p>
                    @if ($tiket->deskripsi)
                        <p class="mt-3 text-xs leading-5 text-neutral-500">{{ $tiket->deskripsi }}</p>
                    @endif
                    <span class="mt-4 inline-flex w-fit items-center gap-1.5 rounded-sm bg-brand-navy-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-brand-navy">
                        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8h.01M11 12h1v4h1"/></svg>
                        Perlu persetujuan admin
                    </span>
                    <a href="{{ route('pesan.kategori', ['kategori' => 'rombongan']) }}" class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-brand-navy transition hover:text-brand-gold-600">
                        Ajukan tiket ini
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
                </article>
            @empty
                <p class="text-sm text-neutral-500">Paket rombongan akan segera tersedia.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- ============ H. GALERI (EDITORIAL COLLAGE) ============ --}}
<section id="galeri" class="scroll-mt-24 bg-brand-white py-20 sm:py-28">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-6">
            <div class="max-w-2xl">
                <p class="flex items-center gap-2.5 text-xs font-semibold uppercase tracking-[0.2em] text-brand-navy">
                    <span class="h-px w-8 bg-brand-gold" aria-hidden="true"></span>
                    Galeri
                </p>
                <h2 class="mt-5 font-display text-3xl font-semibold leading-tight tracking-tight text-brand-black sm:text-4xl">
                    Suasana <span class="italic text-brand-gold-600">The Nice Park</span>.
                </h2>
            </div>
            <a href="https://www.instagram.com/theniceparkrumpin/" target="_blank" rel="noopener noreferrer" class="group inline-flex items-center gap-2 text-sm font-semibold text-brand-navy transition hover:text-brand-gold-600">
                Ikuti Instagram
                <svg class="h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7M8 7h9v9"/></svg>
            </a>
        </div>

        <div class="mt-12 grid grid-cols-2 gap-4 sm:grid-cols-4">
            @foreach ($galeri as $index => $foto)
                <figure class="group relative overflow-hidden rounded-xl {{ $index === 0 ? 'col-span-2 row-span-2 sm:col-span-2' : '' }}">
                    <img src="{{ asset($foto['src']) }}" alt="{{ $foto['alt'] }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105 {{ $index === 0 ? 'aspect-square sm:aspect-auto' : 'aspect-square' }}" loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-t from-brand-navy-900/70 to-transparent opacity-0 transition group-hover:opacity-100" aria-hidden="true"></div>
                    <figcaption class="absolute inset-x-0 bottom-0 p-4 text-xs font-semibold text-brand-white opacity-0 transition group-hover:opacity-100">{{ $foto['caption'] }}</figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ I. CARA MEMESAN (HORIZONTAL TIMELINE) ============ --}}
<section id="cara-memesan" class="scroll-mt-24 bg-brand-navy-50 py-20 sm:py-28">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <p class="flex items-center gap-2.5 text-xs font-semibold uppercase tracking-[0.2em] text-brand-navy">
                <span class="h-px w-8 bg-brand-gold" aria-hidden="true"></span>
                Alur pemesanan
            </p>
            <h2 class="mt-5 font-display text-3xl font-semibold leading-tight tracking-tight text-brand-black sm:text-4xl">
                Dari pilih tiket sampai <span class="italic text-brand-gold-600">masuk taman</span>.
            </h2>
        </div>

        <ol class="mt-12 grid gap-8 sm:grid-cols-3 sm:gap-6">
            @foreach ($alur as $index => $step)
                <li class="relative flex gap-5 sm:block">
                    <div class="flex items-center sm:mb-5">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-brand-navy font-display text-lg font-semibold text-brand-gold">{{ $index + 1 }}</span>
                        @if (! $loop->last)
                            <span class="ml-4 hidden h-px flex-1 bg-brand-gray sm:block" aria-hidden="true"></span>
                        @endif
                    </div>
                    <div class="sm:pr-6">
                        <h3 class="text-base font-bold text-brand-navy">{{ $step[0] }}</h3>
                        <p class="mt-2 text-sm leading-6 text-neutral-600">{{ $step[1] }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- ============ J. DESTINASI LAIN (conditional) ============ --}}
@if (count($destinasiLain) > 0)
    <section class="scroll-mt-24 bg-brand-white py-20 sm:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <p class="flex items-center gap-2.5 text-xs font-semibold uppercase tracking-[0.2em] text-brand-navy">
                    <span class="h-px w-8 bg-brand-gold" aria-hidden="true"></span>
                    Jaringan The Nice
                </p>
                <h2 class="mt-5 font-display text-3xl font-semibold leading-tight tracking-tight text-brand-black sm:text-4xl">
                    Jelajahi The Nice <span class="italic text-brand-gold-600">lainnya</span>.
                </h2>
                <p class="mt-4 text-base leading-7 text-neutral-600">The Nice Park Rumpin adalah bagian dari jaringan taman bermain The Nice di berbagai kota.</p>
            </div>

            <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach (array_slice($destinasiLain, 0, 8) as $d)
                    @if (! empty($d['url']))
                        <a href="{{ $d['url'] }}" target="_blank" rel="noopener noreferrer" class="group relative overflow-hidden rounded-xl">
                    @else
                        <div class="group relative overflow-hidden rounded-xl">
                    @endif
                        <img src="{{ asset($d['gambar']) }}" alt="{{ $d['nama'] }}" class="aspect-[4/3] w-full object-cover transition duration-700 group-hover:scale-105" loading="lazy">
                        <div class="absolute inset-0 bg-gradient-to-t from-brand-navy-900/90 via-brand-navy-900/10 to-transparent" aria-hidden="true"></div>
                        <p class="absolute inset-x-0 bottom-0 p-4 text-sm font-semibold text-brand-white">{{ $d['nama'] }}</p>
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

{{-- ============ K. FAQ ============ --}}
<section id="faq" class="scroll-mt-24 bg-brand-navy-50 py-20 sm:py-28">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-[0.8fr_1.2fr] lg:gap-16 lg:px-8">
        <div>
            <p class="flex items-center gap-2.5 text-xs font-semibold uppercase tracking-[0.2em] text-brand-navy">
                <span class="h-px w-8 bg-brand-gold" aria-hidden="true"></span>
                FAQ
            </p>
            <h2 class="mt-5 font-display text-3xl font-semibold leading-tight tracking-tight text-brand-black sm:text-4xl">
                Pertanyaan yang <span class="italic text-brand-gold-600">sering diajukan</span>.
            </h2>
            <p class="mt-4 text-base leading-7 text-neutral-600">Belum menemukan jawaban? Hubungi admin melalui kanal resmi The Nice Park.</p>
        </div>

        <div class="divide-y divide-brand-gray overflow-hidden rounded-xl border border-brand-gray bg-brand-white">
            @foreach ($faq as $item)
                <details class="group">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-5 py-5 text-sm font-semibold text-brand-navy transition hover:text-brand-gold-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-gold sm:px-6">
                        {{ $item['q'] }}
                        <svg class="h-4 w-4 shrink-0 text-neutral-400 transition group-open:rotate-45" viewBox="0 0 16 16" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M8 3v10M3 8h10"/></svg>
                    </summary>
                    <p class="px-5 pb-5 text-sm leading-6 text-neutral-600 sm:px-6">{{ $item['a'] }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ L. FINAL CTA ============ --}}
<section class="bg-brand-navy pb-20 pt-4 sm:pb-28">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-2xl bg-brand-navy-800 px-6 py-14 text-center sm:px-12 sm:py-20">
            <div class="pointer-events-none absolute inset-0" aria-hidden="true">
                <div class="absolute left-1/2 top-0 h-64 w-[36rem] -translate-x-1/2 rounded-full bg-brand-gold/10 blur-3xl"></div>
            </div>
            <div class="relative mx-auto max-w-2xl">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-brand-gold">The Nice Park &middot; Rumpin</p>
                <h2 class="mt-5 font-display text-3xl font-semibold leading-tight tracking-tight text-brand-white sm:text-5xl">Siap main di <span class="italic text-brand-gold">The Nice Park</span>?</h2>
                <p class="mx-auto mt-5 max-w-xl text-base leading-7 text-brand-gray-300">Pesan tiket online, pilih tanggal kunjungan, dan tunjukkan e-tiket saat masuk.</p>
                <div class="mt-9 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('pesan.kategori', ['kategori' => 'umum']) }}" class="park-btn-lift inline-flex items-center justify-center gap-2 rounded-md bg-brand-gold px-7 py-3.5 text-sm font-bold text-brand-navy transition hover:bg-brand-gold-600">
                        Pesan tiket
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
                    <a href="{{ route('pesan.kategori', ['kategori' => 'rombongan']) }}" class="park-btn-lift inline-flex items-center justify-center gap-2 rounded-md border border-white/25 px-7 py-3.5 text-sm font-semibold text-brand-white transition hover:border-brand-gold hover:text-brand-gold">
                        Ajukan rombongan
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection