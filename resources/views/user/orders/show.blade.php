@extends('layouts.user-dashboard')

@section('title', $pageTitle)

@section('content')
    <section class="user-orders" id="pesanan">
        <div class="user-section-heading">
            <div>
                <h2>Detail Pesanan</h2>
                <p>Rincian lengkap pesanan, pembayaran, dan e-tiket Anda.</p>
            </div>
            <a href="{{ route('user.orders') }}" class="user-secondary-action">&larr; Kembali ke daftar pesanan</a>
        </div>

        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('message'))
                <p class="user-notice" role="status">{{ session('message') }}</p>
            @endif

            <div class="bg-brand-white shadow-sm sm:rounded-lg p-6">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <p class="font-mono text-xs text-neutral-500">{{ $pesanan->kode_pesanan }}</p>
                        <h3 class="mt-1 text-xl font-bold text-brand-black">{{ $pesanan->tiketPaket->nama }}</h3>
                    </div>
                    <x-status-badge :status="$pesanan->status" />
                </div>

                <dl class="mt-6 grid gap-4 sm:grid-cols-2 text-sm">
                    <div>
                        <dt class="text-neutral-500">Pemesan</dt>
                        <dd class="font-medium text-brand-black">{{ $pesanan->user->nama }} ({{ $pesanan->user->email }})</dd>
                    </div>
                    <div>
                        <dt class="text-neutral-500">No. HP</dt>
                        <dd class="font-medium text-brand-black">{{ $pesanan->user->no_hp ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-neutral-500">Kategori</dt>
                        <dd class="font-medium text-brand-black">{{ \App\Models\TiketPaket::KATEGORI[$pesanan->kategori] ?? $pesanan->kategori }}</dd>
                    </div>
                    <div>
                        <dt class="text-neutral-500">Tanggal kunjungan</dt>
                        <dd class="font-medium text-brand-black">{{ $pesanan->tanggal_kunjungan->translatedFormat('d M Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-neutral-500">Jumlah tiket</dt>
                        <dd class="font-medium text-brand-black">{{ $pesanan->jumlah_tiket }}</dd>
                    </div>
                    <div>
                        <dt class="text-neutral-500">Harga satuan</dt>
                        <dd class="font-medium text-brand-black">Rp {{ number_format($pesanan->harga_satuan, 0, ',', '.') }}</dd>
                    </div>
                    <div>
                        <dt class="text-neutral-500">Potongan diskon</dt>
                        <dd class="font-medium text-brand-black">
                            Rp {{ number_format($pesanan->potongan_diskon, 0, ',', '.') }}
                            @if ($pesanan->diskon)
                                <span class="text-neutral-500">({{ $pesanan->diskon->nama }})</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-neutral-500">Total bayar</dt>
                        <dd class="font-bold text-brand-navy-800">Rp {{ number_format($pesanan->total_bayar, 0, ',', '.') }}</dd>
                    </div>
                </dl>
            </div>

            @if ($pesanan->pengajuanRombongan)
                <section class="bg-brand-white shadow-sm sm:rounded-lg p-6">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h3 class="font-semibold text-brand-black">Pengajuan sekolah</h3>
                            <p class="mt-1 text-sm text-neutral-500">Status: {{ ucfirst($pesanan->pengajuanRombongan->status) }}</p>
                        </div>
                        <p class="text-sm text-neutral-500">
                            Tampilan e-ticket:
                            {{ $pesanan->pengajuanRombongan->mode_tiket === \App\Models\PengajuanRombongan::MODE_PER_ROMBONGAN ? 'Satu untuk seluruh rombongan' : 'Satu per peserta' }}
                        </p>
                    </div>
                    <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-3">
                        <div><dt class="text-neutral-500">Nama sekolah</dt><dd class="font-medium text-brand-black">{{ $pesanan->pengajuanRombongan->nama_sekolah }}</dd></div>
                        <div><dt class="text-neutral-500">Penanggung jawab</dt><dd class="font-medium text-brand-black">{{ $pesanan->pengajuanRombongan->penanggung_jawab }}</dd></div>
                        <div><dt class="text-neutral-500">Kontak</dt><dd class="font-medium text-brand-black">{{ $pesanan->pengajuanRombongan->no_hp }}</dd></div>
                    </dl>

                    @if ($pesanan->pengajuanRombongan->catatan_admin)
                        <div class="mt-5 rounded-md border border-status-error/20 bg-status-error/10 p-4 text-sm text-status-error">
                            <p class="font-semibold">Catatan admin</p>
                            <p class="mt-1">{{ $pesanan->pengajuanRombongan->catatan_admin }}</p>
                        </div>
                    @endif

                    <div class="mt-5">
                        <h4 class="text-sm font-semibold text-brand-black">Daftar peserta ({{ $pesanan->pesertaRombongan->count() }})</h4>
                        <ol class="mt-2 grid gap-2 text-sm sm:grid-cols-2">
                            @foreach ($pesanan->pesertaRombongan as $peserta)
                                <li class="rounded-md bg-brand-navy-50 px-3 py-2">{{ $peserta->nama }}{{ $peserta->kelas ? ' · '.$peserta->kelas : '' }}</li>
                            @endforeach
                        </ol>
                    </div>
                </section>
            @endif

            <div class="bg-brand-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-brand-black">Pembayaran</h3>
                @if ($pesanan->pembayaran->isEmpty())
                    <p class="mt-2 text-sm text-neutral-500">Belum ada data pembayaran.</p>
                @else
                    <ul class="mt-3 space-y-2 text-sm">
                        @foreach ($pesanan->pembayaran as $bayar)
                            <li class="flex flex-wrap items-center justify-between gap-3 border-b border-neutral-200 pb-2">
                                <span class="font-mono text-xs text-brand-navy-800">{{ $bayar->order_id_gateway }}</span>
                                <span>{{ $bayar->metode ?: '-' }}</span>
                                <span>Rp {{ number_format($bayar->jumlah, 0, ',', '.') }}</span>
                                <x-status-badge :status="$bayar->status" />
                                <span class="text-neutral-500">{{ $bayar->dibayar_pada?->translatedFormat('d M Y H:i') ?? '-' }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="bg-brand-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-brand-black">E-tiket</h3>
                @if ($pesanan->tiket->isEmpty())
                    <p class="mt-2 text-sm text-neutral-500">E-tiket belum terbit.</p>
                @else
                    <p class="mt-2 text-sm text-neutral-500">Tunjukkan kode ini saat masuk atau unduh PDF untuk menyimpan QR.</p>
                    <ul class="user-ticket-list mt-3 divide-y divide-neutral-200">
                        @foreach ($pesanan->tiket as $ticket)
                            <li class="py-3 flex flex-wrap items-center justify-between gap-3 sm:flex-nowrap sm:justify-start">
                                <div class="flex items-center gap-3">
                                    <span class="font-mono text-sm text-brand-navy-800">{{ $ticket->kode_tiket }}</span>
                                    <span class="user-state user-state-{{ $ticket->status === 'aktif' ? 'aktif' : 'dipakai' }}">
                                        {{ $ticket->status === 'aktif' ? 'Belum dipakai' : 'Sudah dipakai' }}
                                    </span>
                                </div>
                                <a href="{{ route('tiket.pdf', $ticket) }}" class="park-btn-lift inline-flex items-center gap-1.5 rounded-md border border-neutral-300 px-3 py-1.5 text-xs font-semibold text-brand-navy-800 hover:bg-neutral-100">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    Unduh PDF
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </section>
@endsection
