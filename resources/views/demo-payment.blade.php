@extends('layouts.public')

@section('body-class', 'inner-page')

@section('title', $title)

@section('content')
    <section class="mx-auto max-w-3xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="rounded-lg border border-park-600 bg-park-800 p-6 sm:p-8">
            <p class="text-sm text-parkHover-500">Demo transaksi</p>
            <h1 class="mt-2 text-2xl font-bold text-parkText-500">Pembayaran Tiket</h1>
            <p class="mt-2 text-parkText-500">Harga tiket: Rp10.000</p>

            @if (session('message'))
                <p class="mt-4 rounded-md border border-park-500 bg-park-700 px-4 py-3 text-sm text-parkText-100">
                    {{ session('message') }}
                </p>
            @endif

            @if (session('error'))
                <p class="mt-4 rounded-md border border-red-800 bg-red-950 px-4 py-3 text-sm text-red-200">
                    {{ session('error') }}
                </p>
            @endif

            @if ($order)
                <dl class="mt-6 grid gap-3 border-t border-park-600 pt-6 sm:grid-cols-2">
                    <div>
                        <dt class="text-sm text-parkText-500">Kode pesanan</dt>
                        <dd class="mt-1 font-mono text-parkText-500">{{ $order['order_code'] }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-parkText-500">Status</dt>
                        <dd class="mt-1 font-semibold text-parkHover-500">{{ $order['status'] }}</dd>
                    </div>
                </dl>
            @endif

            <div class="mt-8 flex flex-wrap gap-3">
                @if (! $order || $order['status'] !== 'paid')
                    <form method="POST" action="{{ route('demo-payment.pay') }}">
                        @csrf
                        <button type="submit" class="rounded-md bg-park-500 px-5 py-3 font-semibold text-parkText-500 transition hover:bg-park-600">
                            {{ $order ? 'Buka kembali halaman bayar' : 'Bayar Rp10.000' }}
                        </button>
                    </form>
                @endif

                @if ($order)
                    <form method="POST" action="{{ route('demo-payment.check') }}">
                        @csrf
                        <button type="submit" class="rounded-md border border-parkHover-300 px-5 py-3 font-semibold text-parkHover-500 transition hover:bg-park-700">
                            Cek Status
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </section>
@endsection
