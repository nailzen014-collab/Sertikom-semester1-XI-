@extends('layouts.public')

@section('body-class', 'inner-page')

@section('title', 'Pesan '.$tiket->nama.' - The Nice Park')

@section('content')
    <section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <a href="{{ route('landing') }}#katalog" class="text-sm font-semibold text-brand-navy hover:underline">&larr; Kembali ke katalog</a>

        <div class="mt-4 rounded-xl border border-neutral-200 bg-brand-white p-6 sm:p-8 shadow-sm">
            <span class="text-xs font-semibold uppercase tracking-wide text-brand-navy">Tiket Umum</span>
            <h1 class="mt-1 text-2xl font-bold text-brand-black">{{ $tiket->nama }}</h1>
            <p class="mt-2 text-2xl font-bold text-brand-navy">
                Rp {{ number_format($tiket->harga, 0, ',', '.') }}
                <span class="text-sm font-normal text-neutral-500">/ orang</span>
            </p>
            @if ($tiket->deskripsi)
                <p class="mt-3 text-sm text-neutral-500">{{ $tiket->deskripsi }}</p>
            @endif
            @if ($tiket->fasilitas->isNotEmpty())
                <p class="mt-2 text-sm text-neutral-500"><span class="font-medium text-brand-navy">Fasilitas:</span> {{ $tiket->fasilitas->pluck('nama')->implode(', ') }}</p>
            @endif
            <p class="mt-2 text-sm text-neutral-500">Kuota harian: {{ $tiket->kuota_harian }} tiket</p>
        </div>

        @if ($errors->any())
            <div class="mt-6 rounded-md border border-status-error/20 bg-status-error/10 px-4 py-3 text-sm text-status-error">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('pesan.store', $tiket) }}" class="mt-6 space-y-5 rounded-xl border border-neutral-200 bg-brand-white p-6 sm:p-8 shadow-sm"
            x-data="{
                jumlah: {{ (int) old('jumlah_tiket', 1) }},
                harga: {{ (int) $tiket->harga }},
                tipe: '{{ $diskon?->tipe ?? '' }}',
                nilai: {{ (int) ($diskon?->nilai ?? 0) }},
                get subtotal() {
                    return this.harga * this.jumlah;
                },
                get potongan() {
                    if (!this.tipe) return 0;
                    return this.tipe === 'persen' ? Math.round(this.subtotal * this.nilai / 100) : this.nilai;
                },
                get total() {
                    return Math.max(0, this.subtotal - this.potongan);
                }
            }">
            @csrf

            <div>
                <label for="tanggal_kunjungan" class="block text-sm font-medium text-brand-black">Tanggal Kunjungan</label>
                <input type="date" name="tanggal_kunjungan" id="tanggal_kunjungan"
                    value="{{ old('tanggal_kunjungan') }}" min="{{ now()->toDateString() }}"
                    class="mt-1 block w-full rounded-xl border border-neutral-300 bg-brand-white px-3 py-2.5 text-sm text-brand-black focus:border-brand-gold-600 focus:ring-2 focus:ring-brand-gold-600/20" required>
            </div>

            <div>
                <label for="jumlah_tiket" class="block text-sm font-medium text-brand-black">Jumlah Tiket</label>
                <input type="number" name="jumlah_tiket" id="jumlah_tiket" min="1" max="10"
                    x-model.number="jumlah"
                    value="{{ old('jumlah_tiket', 1) }}"
                    class="mt-1 block w-full rounded-xl border border-neutral-300 bg-brand-white px-3 py-2.5 text-sm text-brand-black focus:border-brand-gold-600 focus:ring-2 focus:ring-brand-gold-600/20" required>
                <p class="mt-1 text-xs text-neutral-500">Maksimal 10 tiket per pesanan. Untuk lebih dari 10, gunakan paket rombongan.</p>
            </div>

            @if ($diskon)
                <div class="rounded-xl bg-brand-gold/5 px-4 py-3 text-sm text-brand-navy">
                    Diskon otomatis: <strong>{{ $diskon->nama }}</strong>
                    ({{ $diskon->tipe === \App\Models\Diskon::TIPE_PERSEN ? $diskon->nilai.'%' : 'Rp '.number_format($diskon->nilai, 0, ',', '.') }} per pesanan)
                </div>
            @endif

            <div class="rounded-xl bg-brand-navy-50 px-4 py-3 text-sm text-brand-navy space-y-1">
                <div class="flex justify-between">
                    <span>Harga per tiket</span>
                    <span>Rp {{ number_format($tiket->harga, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Subtotal (<span x-text="jumlah"></span> tiket)</span>
                    <span x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(subtotal)"></span>
                </div>
                <div class="flex justify-between" x-show="potongan > 0">
                    <span>Potongan pesanan</span>
                    <span x-text="'- Rp ' + new Intl.NumberFormat('id-ID').format(potongan)"></span>
                </div>
                <div class="flex justify-between border-t border-neutral-200 pt-2 text-base font-semibold text-brand-navy-800">
                    <span>Total bayar</span>
                    <span x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(total)"></span>
                </div>
            </div>

            <button type="submit" class="w-full rounded-xl bg-brand-gold px-4 py-3 font-semibold text-brand-navy hover:bg-brand-gold-600 transition">
                Lanjut ke Pembayaran
            </button>
        </form>
    </section>
@endsection
