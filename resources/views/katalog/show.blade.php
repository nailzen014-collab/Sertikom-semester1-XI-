@extends('layouts.public')

@section('title', $tiket->nama.' - The Nice Park')

@section('content')
    <section class="mx-auto max-w-5xl px-4 py-12 sm:px-6 lg:px-8">
        <a href="{{ route('landing') }}#katalog" class="text-sm font-medium text-parkText-500 hover:text-parkText-400">&larr; Kembali ke katalog</a>
        <div class="mt-6 grid gap-8 lg:grid-cols-[minmax(0,1fr)_20rem]">
            <article class="rounded-2xl border border-park-600 bg-park-800 p-6 sm:p-8">
                <p class="text-sm font-semibold text-parkHover-500">{{ \App\Models\TiketPaket::KATEGORI[$tiket->kategori] }} · {{ $tiket->kategori === \App\Models\TiketPaket::KATEGORI_UMUM ? 'maksimal 10 tiket' : 'lebih dari 10 tiket' }}</p>
                <h1 class="mt-3 text-3xl font-bold text-parkText-500">{{ $tiket->nama }}</h1>
                <p class="mt-3 text-2xl font-bold text-parkHover-500">Rp {{ number_format($tiket->harga, 0, ',', '.') }} <span class="text-base font-normal text-parkText-500">/ orang</span></p>
                @if ($diskon)
                    <p class="mt-5 rounded-lg bg-parkHover-500/15 px-4 py-3 text-sm text-parkText-100">Diskon aktif: <strong>{{ $diskon->nama }}</strong> — {{ $diskon->tipe === \App\Models\Diskon::TIPE_PERSEN ? $diskon->nilai.'%' : 'Rp '.number_format($diskon->nilai, 0, ',', '.') }} per orang.</p>
                @endif
                <div class="mt-8 border-t border-park-600 pt-6">
                    <h2 class="text-lg font-semibold text-parkText-500">Tentang paket</h2>
                    <p class="mt-3 whitespace-pre-line text-sm leading-7 text-parkText-500">{{ $tiket->deskripsi ?: 'Informasi paket akan diperbarui oleh admin.' }}</p>
                </div>
                @if ($tiket->fasilitas->isNotEmpty())
                    <div class="mt-6">
                        <h2 class="text-lg font-semibold text-parkText-500">Fasilitas</h2>
                        <ul class="mt-3 list-disc space-y-1 pl-5 text-sm leading-7 text-parkText-500">
                            @foreach ($tiket->fasilitas as $fasilitas)
                                <li>{{ $fasilitas->nama }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <dl class="mt-6 grid gap-4 border-t border-park-600 pt-6 sm:grid-cols-2">
                    <div><dt class="text-sm text-parkText-500">Kuota harian</dt><dd class="mt-1 font-semibold text-parkText-500">{{ number_format($tiket->kuota_harian, 0, ',', '.') }} peserta</dd></div>
                    <div><dt class="text-sm text-parkText-500">Ketentuan kategori</dt><dd class="mt-1 font-semibold text-parkText-500">{{ $tiket->kategori === \App\Models\TiketPaket::KATEGORI_UMUM ? '1–10 peserta, tanpa persetujuan admin' : 'Minimal 11 peserta, perlu persetujuan admin' }}</dd></div>
                </dl>
            </article>
            <aside class="h-fit rounded-2xl border border-park-400/40 bg-parkHover-500/15 p-6">
                <h2 class="text-lg font-semibold text-parkText-500">Lanjutkan pemesanan</h2>
                <p class="mt-2 text-sm leading-6 text-parkText-500">Pilih tanggal dan jumlah peserta. Kuota dan potongan harga akan dihitung oleh sistem.</p>
                <a href="{{ route('pesan.kategori', ['kategori' => $tiket->kategori]) }}" class="park-btn-lift mt-6 inline-flex w-full justify-center rounded-lg bg-parkHover-500 px-4 py-3 text-center font-semibold text-park-900 transition hover:bg-parkHover-400">
                    Pilih kategori
                </a>
            </aside>
        </div>
    </section>
@endsection
