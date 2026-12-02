@extends('layouts.public')

@section('title', $tiket->nama.' - The Nice Park')

@section('content')
    <section class="mx-auto max-w-5xl px-4 py-12 sm:px-6 lg:px-8">
        <a href="{{ route('landing') }}#katalog" class="text-sm font-medium text-brand-navy hover:text-brand-gold">&larr; Kembali ke katalog</a>
        <div class="mt-6 grid gap-8 lg:grid-cols-[minmax(0,1fr)_20rem]">
            <article class="rounded-2xl border border-brand-gray bg-brand-navy-50 p-6 sm:p-8">
                <p class="text-sm font-semibold text-brand-navy">{{ \App\Models\TiketPaket::KATEGORI[$tiket->kategori] }} · {{ $tiket->kategori === \App\Models\TiketPaket::KATEGORI_UMUM ? 'maksimal 10 tiket' : 'lebih dari 10 tiket' }}</p>
                <h1 class="mt-3 text-3xl font-bold text-brand-black">{{ $tiket->nama }}</h1>
                <p class="mt-3 text-2xl font-bold text-brand-navy">Rp {{ number_format($tiket->harga, 0, ',', '.') }} <span class="text-base font-normal text-neutral-500">/ orang</span></p>
                @if ($diskon)
                    <p class="mt-5 rounded-lg bg-brand-gold/10 px-4 py-3 text-sm text-brand-navy">Diskon aktif: <strong>{{ $diskon->nama }}</strong> — {{ $diskon->tipe === \App\Models\Diskon::TIPE_PERSEN ? $diskon->nilai.'%' : 'Rp '.number_format($diskon->nilai, 0, ',', '.') }} per pesanan.</p>
                @endif
                <div class="mt-8 border-t border-brand-gray pt-6">
                    <h2 class="text-lg font-semibold text-brand-navy">Tentang paket</h2>
                    <p class="mt-3 whitespace-pre-line text-sm leading-7 text-neutral-500">{{ $tiket->deskripsi ?: 'Informasi paket akan diperbarui oleh admin.' }}</p>
                </div>
                @if ($tiket->fasilitas->isNotEmpty())
                    <div class="mt-6">
                        <h2 class="text-lg font-semibold text-brand-navy">Fasilitas</h2>
                        <ul class="mt-3 list-disc space-y-1 pl-5 text-sm leading-7 text-neutral-500">
                            @foreach ($tiket->fasilitas as $fasilitas)
                                <li>{{ $fasilitas->nama }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <dl class="mt-6 grid gap-4 border-t border-brand-gray pt-6 sm:grid-cols-2">
                    <div><dt class="text-sm text-neutral-500">Kuota harian</dt><dd class="mt-1 font-semibold text-brand-black">{{ number_format($tiket->kuota_harian, 0, ',', '.') }} peserta</dd></div>
                    <div><dt class="text-sm text-neutral-500">Sisa untuk hari ini</dt><dd class="mt-1 font-semibold text-brand-black">{{ number_format($sisa, 0, ',', '.') }} peserta</dd></div>
                    <div><dt class="text-sm text-neutral-500">Status penjualan</dt><dd class="mt-1 font-semibold text-brand-black">{{ \App\Models\TiketPaket::STATUS_PENJUALAN[$status] }}</dd></div>
                    <div>
                        <dt class="text-sm text-neutral-500">Periode penjualan</dt>
                        <dd class="mt-1 font-semibold text-brand-black">
                            @if ($tiket->tanggal_mulai_penjualan || $tiket->tanggal_berakhir_penjualan)
                                {{ $tiket->tanggal_mulai_penjualan?->format('d M Y') ?? 'Sekarang' }}
                                &ndash;
                                {{ $tiket->tanggal_berakhir_penjualan?->format('d M Y') ?? 'Seterusnya' }}
                            @else
                                Tanpa batas
                            @endif
                        </dd>
                    </div>
                    <div><dt class="text-sm text-neutral-500">Ketentuan kategori</dt><dd class="mt-1 font-semibold text-brand-black">{{ $tiket->kategori === \App\Models\TiketPaket::KATEGORI_UMUM ? '1–10 peserta, tanpa persetujuan admin' : 'Minimal 11 peserta, perlu persetujuan admin' }}</dd></div>
                </dl>
            </article>
            <aside class="h-fit rounded-2xl border border-brand-gray/40 bg-brand-gold/10 p-6">
                <h2 class="text-lg font-semibold text-brand-navy">Lanjutkan pemesanan</h2>
                <p class="mt-2 text-sm leading-6 text-neutral-500">Pilih tanggal dan jumlah peserta. Kuota dan potongan harga akan dihitung oleh sistem.</p>
                <a href="{{ route('pesan.kategori', ['kategori' => $tiket->kategori]) }}" class="park-btn-lift mt-6 inline-flex w-full justify-center rounded-lg bg-brand-gold px-4 py-3 text-center font-semibold text-brand-navy transition hover:bg-brand-gold-600">
                    Pilih kategori
                </a>
            </aside>
        </div>
    </section>
@endsection
