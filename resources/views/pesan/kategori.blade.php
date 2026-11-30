@extends('layouts.public')

@section('title', 'Pilih Kategori Tiket - The Nice Park')

@section('content')
    <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">
        <a href="{{ route('landing') }}" class="text-sm font-medium text-park-700 underline-offset-4 hover:text-park-900 hover:underline">&larr; Kembali ke beranda</a>
        <div class="mt-5 max-w-2xl">
            <p class="text-sm font-semibold text-park-700">Mulai pemesanan</p>
            <h1 class="mt-2 text-3xl font-bold text-park-900 sm:text-4xl">Pilih kategori kunjungan</h1>
            <p class="mt-3 text-park-700">Pilih sesuai jumlah peserta. Harga dan diskon dihitung otomatis saat Anda mengisi pesanan.</p>
        </div>

        @if (session('message'))
            <p class="mt-6 rounded-lg border border-park-400/60 bg-park-100 px-4 py-3 text-sm text-park-900">{{ session('message') }}</p>
        @endif

        <div class="mt-8 grid gap-5 lg:grid-cols-2">
            <section class="rounded-2xl border border-park-500 bg-park-800 p-6 sm:p-8">
                <p class="text-sm font-semibold text-parkHover-500">1–10 orang</p>
                <h2 class="mt-2 text-2xl font-bold text-parkText-500">Tiket umum</h2>
                <p class="mt-3 text-sm leading-6 text-parkText-200">Pilih tiket, tanggal, dan jumlah. Tidak perlu persetujuan admin; setelah pesanan dibuat Anda dapat langsung membayar.</p>
                <p class="mt-5 rounded-lg bg-park-700 px-4 py-3 text-sm text-parkText-100">Diskon umum aktif diterapkan otomatis.</p>
                <div class="mt-6 space-y-3">
                    @forelse ($paketUmum as $tiket)
                        <a href="{{ route('pesan.create', $tiket) }}" class="flex items-center justify-between gap-4 rounded-lg border border-park-500 px-4 py-3 transition hover:border-parkHover-300">
                            <span class="font-medium text-parkText-500">{{ $tiket->nama }}</span>
                            <span class="shrink-0 text-sm font-semibold text-parkHover-500">Rp {{ number_format($tiket->harga, 0, ',', '.') }}</span>
                        </a>
                    @empty
                        <p class="text-sm text-parkText-200">Belum ada tiket umum yang tersedia.</p>
                    @endforelse
                </div>
            </section>

            <section id="rombongan" class="rounded-2xl border border-park-400/70 bg-park-100 p-6 sm:p-8">
                <p class="text-sm font-semibold text-parkHover-200">11 orang atau lebih</p>
                <h2 class="mt-2 text-2xl font-bold text-park-900">Paket rombongan</h2>
                <p class="mt-3 text-sm leading-6 text-park-700">Ajukan data sekolah dan peserta. Admin meninjau pengajuan sebelum pembayaran dibuka.</p>
                <p class="mt-5 rounded-lg bg-park-800 px-4 py-3 text-sm text-parkText-500">Diskon rombongan aktif diterapkan otomatis.</p>
                <div class="mt-6 space-y-3">
                    @forelse ($paketRombongan as $tiket)
                        <a href="{{ route('pesan.rombongan.create', ['tiket_paket_id' => $tiket->id]) }}" class="flex items-center justify-between gap-4 rounded-lg border border-parkHover-300/40 px-4 py-3 transition hover:border-parkHover-200">
                            <span class="font-medium text-park-900">{{ $tiket->nama }}</span>
                            <span class="shrink-0 text-sm font-semibold text-parkHover-200">Rp {{ number_format($tiket->harga, 0, ',', '.') }}</span>
                        </a>
                    @empty
                        <p class="text-sm text-park-700">Belum ada paket rombongan yang tersedia.</p>
                    @endforelse
                </div>
                @if ($paketRombongan->isNotEmpty())
                    <a href="{{ route('pesan.rombongan.create') }}" class="park-btn-lift mt-6 inline-flex rounded-lg bg-parkHover-300 px-5 py-3 font-semibold text-park-900 transition hover:bg-parkHover-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-park-900 focus-visible:ring-offset-2 focus-visible:ring-offset-parkHover-100">Ajukan paket rombongan</a>
                @endif
            </section>
        </div>
    </section>
@endsection
