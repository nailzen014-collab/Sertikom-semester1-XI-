@extends('layouts.public')

@section('body-class', 'inner-page')

@section('title', 'Pembayaran '.$pesanan->kode_pesanan.' - The Nice Park')

@section('content')
    <section class="mx-auto max-w-3xl px-4 py-12 sm:px-6 lg:px-8">
        <a href="{{ route('riwayat.show', $pesanan) }}" class="text-sm text-parkHover-500 hover:text-parkHover-400">
            &larr; Kembali ke detail pesanan
        </a>

        <div class="mt-5 rounded-lg border border-park-600 bg-park-800 p-6 sm:p-8">
            <p class="text-sm text-parkText-500">Pesanan {{ $pesanan->kode_pesanan }}</p>
            <h1 class="mt-2 text-2xl font-bold text-parkText-500">Selesaikan Pembayaran</h1>

            <dl class="mt-6 grid gap-4 border-t border-park-600 pt-6 sm:grid-cols-2">
                <div>
                    <dt class="text-sm text-parkText-500">Tiket atau paket</dt>
                    <dd class="mt-1 font-medium text-parkText-500">{{ $pesanan->tiketPaket->nama }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-parkText-500">Tanggal kunjungan</dt>
                    <dd class="mt-1 font-medium text-parkText-500">{{ $pesanan->tanggal_kunjungan->format('d M Y') }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-parkText-500">Jumlah tiket</dt>
                    <dd class="mt-1 font-medium text-parkText-500">{{ $pesanan->jumlah_tiket }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-parkText-500">Total pembayaran</dt>
                    <dd class="mt-1 text-xl font-bold text-parkHover-500">Rp {{ number_format($pesanan->total_bayar, 0, ',', '.') }}</dd>
                </div>
            </dl>

            @if (session('error'))
                <p class="mt-6 rounded-md border border-red-800 bg-red-950 px-4 py-3 text-sm text-red-200">
                    {{ session('error') }}
                </p>
            @endif

            <form method="POST" action="{{ route('pembayaran.process', $pesanan) }}" class="mt-8">
                @csrf
                <button type="submit" class="w-full rounded-md bg-park-500 px-5 py-3 font-semibold text-parkText-500 transition hover:bg-park-600 focus:outline-none focus:ring-2 focus:ring-parkHover-200 focus:ring-offset-2 focus:ring-offset-park-800">
                    Lanjut ke pembayaran aman
                </button>
            </form>

            <p class="mt-4 text-center text-xs text-parkText-500">
                Pembayaran diproses melalui Midtrans. Tiket elektronik diterbitkan setelah pembayaran berhasil.
            </p>
        </div>
    </section>
@endsection
