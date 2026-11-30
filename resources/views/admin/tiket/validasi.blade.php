@extends('layouts.admin-dashboard')

@section('title', 'Validasi E-Ticket - Admin')
@section('page-title', 'Validasi E-Ticket')
@section('page-description', 'Pindai QR atau masukkan kode tiket untuk memvalidasi kunjungan.')

@section('content')
    <section aria-label="Validasi tiket">
        <div class="admin-panel max-w-xl mx-auto">
            <div class="admin-panel-heading">
                <div>
                    <h2>Validasi E-Ticket</h2>
                    <p>Pindai QR dengan perangkat pemindai atau ketik kode tiket. Sistem hanya menerima tiket lunas yang berlaku hari ini dan belum dipakai.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.tiket.validasi.store') }}" class="mt-6 space-y-4 swal-confirm" data-confirm-message="Apakah Anda yakin ingin memvalidasi dan menandai tiket ini sebagai SUDAH DIPAKAI? Tiket tidak akan bisa digunakan kembali." data-confirm-btn="Ya, Validasi">
                @csrf
                <div>
                    <label for="kode_tiket" class="admin-filter-label">Kode tiket</label>
                    <input id="kode_tiket" name="kode_tiket" type="text" value="{{ old('kode_tiket') }}" required autofocus autocomplete="off" spellcheck="false" class="admin-filter-input font-mono uppercase">
                    @error('kode_tiket')<p class="mt-2 text-sm text-status-error">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="admin-btn-primary w-full">
                    Validasi dan tandai dipakai
                </button>
            </form>
        </div>

        @if ($tiket)
            <div class="admin-panel mt-4 max-w-xl mx-auto">
                <div class="admin-panel-heading">
                    <div>
                        <h2 class="font-semibold text-brand-navy-800">Tiket berhasil digunakan</h2>
                        <p class="mt-1 font-mono text-lg font-bold text-brand-navy-800">{{ $tiket->kode_tiket }}</p>
                    </div>
                </div>

                <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                    <div><dt class="text-neutral-500">Pemesan</dt><dd class="font-medium">{{ $tiket->pesanan->user->nama }}</dd></div>
                    <div><dt class="text-neutral-500">Paket</dt><dd class="font-medium">{{ $tiket->pesanan->tiketPaket->nama }}</dd></div>
                    @if ($tiket->peserta)
                        <div><dt class="text-neutral-500">Peserta</dt><dd class="font-medium">{{ $tiket->peserta->nama }}</dd></div>
                    @endif
                    <div><dt class="text-neutral-500">Tanggal kunjungan</dt><dd class="font-medium">{{ $tiket->pesanan->tanggal_kunjungan->format('d M Y') }}</dd></div>
                </dl>
            </div>
        @endif
    </section>
@endsection
