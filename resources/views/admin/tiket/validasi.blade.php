@extends('layouts.admin-dashboard')

@section('title', 'Validasi E-Ticket - Admin')
@section('page-title', 'Validasi E-Ticket')
@section('page-description', 'Pindai QR atau masukkan kode tiket untuk memvalidasi kunjungan.')

@section('content')
    <div class="py-10">
        <section class="mx-auto max-w-xl space-y-5 px-4 sm:px-6 lg:px-8">
            <div class="rounded-lg bg-white p-6 shadow-sm sm:p-8">
                <p class="text-sm leading-6 text-ink-600">Pindai QR dengan perangkat pemindai atau ketik kode tiket. Sistem hanya menerima tiket lunas yang berlaku hari ini dan belum dipakai.</p>
                <form method="POST" action="{{ route('admin.tiket.validasi.store') }}" class="mt-6 space-y-4 swal-confirm" data-confirm-message="Apakah Anda yakin ingin memvalidasi dan menandai tiket ini sebagai SUDAH DIPAKAI? Tiket tidak akan bisa digunakan kembali." data-confirm-btn="Ya, Validasi">
                    @csrf
                    <div>
                        <label for="kode_tiket" class="block text-sm font-medium text-ink-700">Kode tiket</label>
                        <input id="kode_tiket" name="kode_tiket" type="text" value="{{ old('kode_tiket') }}" required autofocus autocomplete="off" spellcheck="false" class="mt-1 block w-full rounded-md border-ink-300 font-mono uppercase shadow-sm focus:border-park-500 focus:ring-park-500">
                        @error('kode_tiket')<p class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="w-full rounded-md bg-park-600 px-4 py-3 font-semibold text-parkText-500 hover:bg-park-700 focus:outline-none focus:ring-2 focus:ring-parkHover-300 focus:ring-offset-2">Validasi dan tandai dipakai</button>
                </form>
            </div>

            @if ($tiket)
                <div class="rounded-lg border-park-200 bg-park-50 p-6">
                    <p class="text-sm font-semibold text-park-800">Tiket berhasil digunakan</p>
                    <p class="mt-2 font-mono text-lg font-bold text-park-800">{{ $tiket->kode_tiket }}</p>
                    <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                        <div><dt class="text-ink-600">Pemesan</dt><dd class="font-medium">{{ $tiket->pesanan->user->nama }}</dd></div>
                        <div><dt class="text-ink-600">Paket</dt><dd class="font-medium">{{ $tiket->pesanan->tiketPaket->nama }}</dd></div>
                        @if ($tiket->peserta)
                            <div><dt class="text-ink-600">Peserta</dt><dd class="font-medium">{{ $tiket->peserta->nama }}</dd></div>
                        @endif
                        <div><dt class="text-ink-600">Tanggal kunjungan</dt><dd class="font-medium">{{ $tiket->pesanan->tanggal_kunjungan->format('d M Y') }}</dd></div>
                    </dl>
                </div>
            @endif
        </section>
    </div>
@endsection
