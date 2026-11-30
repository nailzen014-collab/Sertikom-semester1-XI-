@extends('layouts.public')

@section('body-class', 'inner-page')

@section('title', 'Pembayaran '.$pesanan->kode_pesanan.' - The Nice Park')

@section('content')
    <section class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <a href="{{ route('riwayat.show', $pesanan) }}" class="text-sm font-semibold text-brand-navy hover:underline">&larr; Kembali ke detail pesanan</a>

        <div class="mt-5 rounded-xl border border-neutral-200 bg-brand-white p-6 sm:p-8 shadow-sm">
            <p class="text-sm text-brand-black">Pesanan {{ $pesanan->kode_pesanan }}</p>
            <h1 class="mt-2 text-2xl font-bold text-brand-black">Selesaikan Pembayaran</h1>

            <dl class="mt-6 grid gap-4 border-t border-neutral-200 pt-6 sm:grid-cols-2">
                <div>
                    <dt class="text-sm text-neutral-500">Tiket atau paket</dt>
                    <dd class="mt-1 font-medium text-brand-black">{{ $pesanan->tiketPaket->nama }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-neutral-500">Tanggal kunjungan</dt>
                    <dd class="mt-1 font-medium text-brand-black">{{ $pesanan->tanggal_kunjungan->translatedFormat('d M Y') }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-neutral-500">Jumlah tiket</dt>
                    <dd class="mt-1 font-medium text-brand-black">{{ $pesanan->jumlah_tiket }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-neutral-500">Total pembayaran</dt>
                    <dd class="mt-1 text-xl font-bold text-brand-navy-800">Rp {{ number_format($pesanan->total_bayar, 0, ',', '.') }}</dd>
                </div>
            </dl>

            @if (session('error'))
                <p class="mt-6 rounded-md border border-status-error/20 bg-status-error/10 px-4 py-3 text-sm text-status-error">
                    {{ session('error') }}
                </p>
            @endif

            <form method="POST" action="{{ route('pembayaran.process', $pesanan) }}" class="mt-8">
                @csrf
                <button type="submit" class="w-full rounded-xl bg-brand-gold px-5 py-3 font-semibold text-brand-navy transition hover:bg-brand-gold-600 focus:outline-none focus:ring-2 focus:ring-brand-gold-600 focus:ring-offset-2">
                    Lanjut ke pembayaran aman
                </button>
            </form>

            <p class="mt-4 text-center text-xs text-neutral-500">
                Pembayaran diproses melalui Midtrans. Tiket elektronik diterbitkan setelah pembayaran berhasil.
            </p>
        </div>
    </section>
@endsection
