@extends('layouts.public')

@section('title', 'Pilih Kategori Tiket - The Nice Park')

@section('content')
    <section class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
        <a href="{{ route('landing') }}" class="text-sm font-semibold text-brand-navy hover:underline">&larr; Kembali ke beranda</a>
        <div class="mt-5 max-w-2xl">
            <p class="text-sm font-semibold text-brand-navy">Mulai pemesanan</p>
            <h1 class="mt-2 text-3xl font-bold text-brand-black sm:text-4xl">Pilih kategori kunjungan</h1>
            <p class="mt-3 text-neutral-500">Pilih sesuai jumlah peserta. Harga dan diskon dihitung otomatis saat Anda mengisi pesanan.</p>
        </div>

        @if (session('message'))
            <p class="mt-6 rounded-xl border border-neutral-200 bg-brand-navy-50 px-4 py-3 text-sm text-brand-navy-800">{{ session('message') }}</p>
        @endif

        <div class="mt-8 grid gap-5 lg:grid-cols-2">
            <section class="rounded-xl border border-brand-gray bg-brand-navy p-6 sm:p-8">
                <p class="text-sm font-semibold text-brand-gray-100">1–10 orang</p>
                <h2 class="mt-2 text-2xl font-bold text-brand-white">Tiket umum</h2>
                <p class="mt-3 text-sm leading-6 text-brand-gray-100">Pilih tiket, tanggal, dan jumlah. Tidak perlu persetujuan admin; setelah pesanan dibuat Anda dapat langsung membayar.</p>
                <p class="mt-5 rounded-lg bg-brand-navy-800 px-4 py-3 text-sm text-brand-white">Diskon umum aktif diterapkan otomatis.</p>
                <div class="mt-6 space-y-3">
                    @forelse ($paketUmum as $tiket)
                        <a href="{{ route('pesan.create', $tiket) }}" class="flex items-center justify-between gap-4 rounded-lg border border-brand-navy-800 px-4 py-3 transition hover:border-brand-gold">
                            <span class="font-medium text-brand-white">{{ $tiket->nama }}</span>
                            <span class="shrink-0 text-sm font-semibold text-brand-gold">Rp {{ number_format($tiket->harga, 0, ',', '.') }}</span>
                        </a>
                    @empty
                        <p class="text-sm text-brand-gray-100">Belum ada tiket umum yang tersedia.</p>
                    @endforelse
                </div>
            </section>

            <section id="rombongan" class="rounded-xl border border-brand-gray bg-brand-white p-6 sm:p-8">
                <p class="text-sm font-semibold text-brand-navy">11 orang atau lebih</p>
                <h2 class="mt-2 text-2xl font-bold text-brand-navy-800">Paket rombongan</h2>
                <p class="mt-3 text-sm leading-6 text-neutral-500">Ajukan data sekolah dan peserta. Admin meninjau pengajuan sebelum pembayaran dibuka.</p>
                <p class="mt-5 rounded-lg bg-brand-navy px-4 py-3 text-sm text-brand-white">Diskon rombongan aktif diterapkan otomatis.</p>
                <div class="mt-6 space-y-3">
                    @forelse ($paketRombongan as $tiket)
                        <a href="{{ route('pesan.rombongan.create', ['tiket_paket_id' => $tiket->id]) }}" class="flex items-center justify-between gap-4 rounded-lg border border-brand-gray/40 px-4 py-3 transition hover:border-brand-gold">
                            <span class="font-medium text-brand-navy-800">{{ $tiket->nama }}</span>
                            <span class="shrink-0 text-sm font-semibold text-brand-navy">Rp {{ number_format($tiket->harga, 0, ',', '.') }}</span>
                        </a>
                    @empty
                        <p class="text-sm text-neutral-500">Belum ada paket rombongan yang tersedia.</p>
                    @endforelse
                </div>
                @if ($paketRombongan->isNotEmpty())
                    <a href="{{ route('pesan.rombongan.create') }}" class="park-btn-lift mt-6 inline-flex rounded-lg bg-brand-gold px-5 py-3 font-semibold text-brand-navy transition hover:bg-brand-gold-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-gold focus-visible:ring-offset-2">Ajukan paket rombongan</a>
                @endif
            </section>
        </div>
    </section>
@endsection
