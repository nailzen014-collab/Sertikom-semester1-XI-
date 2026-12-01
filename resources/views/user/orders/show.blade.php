@extends('layouts.user-dashboard')

@section('title', $pageTitle)

@php
    $subtotal = $pesanan->harga_satuan * $pesanan->jumlah_tiket;
    $latestPembayaran = $pesanan->pembayaran->sortByDesc('created_at')->first();
    $kategoriLabel = \App\Models\TiketPaket::KATEGORI[$pesanan->kategori] ?? $pesanan->kategori;
@endphp

@section('content')
    <section class="mt-6 space-y-6" id="pesanan">
        <header class="rounded-2xl border border-brand-gray bg-brand-white p-5 sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-5">
                <div class="min-w-0">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-brand-navy">Detail pesanan</p>
                    <h1 class="mt-2 break-words text-2xl font-extrabold tracking-tight text-brand-black sm:text-3xl">{{ $pesanan->tiketPaket->nama }}</h1>
                    <p class="mt-1 break-all font-mono text-sm text-brand-navy-800">{{ $pesanan->kode_pesanan }}</p>
                    <p class="mt-1 text-sm text-neutral-500">Dipesan {{ $pesanan->created_at->translatedFormat('d M Y, H:i') }}</p>
                </div>
                <div class="flex flex-col items-start gap-3 sm:items-end">
                    <x-status-badge :status="$pesanan->status" />
                    <div class="sm:text-right">
                        <p class="text-xs font-semibold uppercase tracking-wide text-neutral-500">Total pembayaran</p>
                        <p class="mt-1 text-2xl font-extrabold tracking-tight text-brand-navy-800">Rp {{ number_format($pesanan->total_bayar, 0, ',', '.') }}</p>
                    </div>
                    <a href="{{ route('user.orders') }}" class="inline-flex items-center gap-2 rounded-lg border border-brand-gray bg-brand-white px-4 py-2 text-sm font-semibold text-brand-navy transition hover:bg-brand-navy-50">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
                        Kembali ke daftar pesanan
                    </a>
                </div>
            </div>
        </header>

        @if (session('message'))
            <p class="user-notice" role="status">{{ session('message') }}</p>
        @endif

        @if (session('error'))
            <p class="user-notice user-notice-error" role="alert">{{ session('error') }}</p>
        @endif

        @if ($pesanan->status === \App\Models\Pesanan::STATUS_LUNAS)
            <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800" role="status">
                <p class="font-semibold">Pembayaran berhasil</p>
                <p class="mt-1">Pesanan ini sudah lunas. E-tiket dapat digunakan sesuai tanggal kunjungan.</p>
            </div>
        @elseif ($pesanan->status === \App\Models\Pesanan::STATUS_MENUNGGU_PEMBAYARAN)
            <div class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-brand-gold-600 bg-brand-gold/5 p-4 text-sm text-brand-navy" role="status">
                <div>
                    <p class="font-semibold">Menunggu pembayaran</p>
                    <p class="mt-1">Pesanan ini belum dibayar. Selesaikan pembayaran agar e-tiket dapat diterbitkan.</p>
                </div>
                <form method="POST" action="{{ route('pembayaran.process', $pesanan) }}" class="swal-confirm" data-confirm-message="Lanjutkan pembayaran pesanan {{ $pesanan->kode_pesanan }} sebesar Rp {{ number_format($pesanan->total_bayar, 0, ',', '.') }} melalui Midtrans?" data-confirm-btn="Ya, Bayar">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-brand-gold px-4 py-2 text-sm font-bold text-brand-navy transition hover:bg-brand-gold-600">
                        Bayar sekarang
                    </button>
                </form>
            </div>
        @elseif ($pesanan->status === \App\Models\Pesanan::STATUS_DITOLAK)
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700" role="alert">
                <p class="font-semibold">Pesanan ditolak</p>
                <p class="mt-1">Pengajuan pesanan ini tidak dapat dilanjutkan.</p>
            </div>
        @elseif ($pesanan->status === \App\Models\Pesanan::STATUS_KEDALUWARSA)
            <div class="rounded-xl border border-brand-gray bg-brand-gray-50 p-4 text-sm text-neutral-600" role="status">
                <p class="font-semibold">Pesanan kedaluwarsa</p>
                <p class="mt-1">Batas pembayaran pesanan ini telah berakhir.</p>
            </div>
        @elseif ($pesanan->status === \App\Models\Pesanan::STATUS_MENUNGGU_PERSETUJUAN)
            <div class="rounded-xl border border-brand-gold-600 bg-brand-gold/5 p-4 text-sm text-brand-navy" role="status">
                <p class="font-semibold">Menunggu persetujuan admin</p>
                <p class="mt-1">Pengajuan rombongan sedang ditinjau. Pembayaran dibuka setelah disetujui.</p>
            </div>
        @endif

        <div class="grid gap-4 lg:grid-cols-2">
            <section class="rounded-2xl border border-brand-gray bg-brand-white p-5 sm:p-6" aria-labelledby="info-pesanan">
                <h2 id="info-pesanan" class="text-sm font-bold uppercase tracking-wide text-brand-navy">Informasi pesanan</h2>
                <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-neutral-500">Kode pesanan</dt>
                        <dd class="mt-1 break-all font-semibold text-brand-black">{{ $pesanan->kode_pesanan }}</dd>
                    </div>
                    <div>
                        <dt class="text-neutral-500">Tanggal pemesanan</dt>
                        <dd class="mt-1 font-semibold text-brand-black">{{ $pesanan->created_at->translatedFormat('d M Y, H:i') }}</dd>
                    </div>
                    <div>
                        <dt class="text-neutral-500">Tanggal kunjungan</dt>
                        <dd class="mt-1 font-semibold text-brand-black">{{ $pesanan->tanggal_kunjungan->translatedFormat('d M Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-neutral-500">Status pesanan</dt>
                        <dd class="mt-1"><x-status-badge :status="$pesanan->status" /></dd>
                    </div>
                </dl>
            </section>

            <section class="rounded-2xl border border-brand-gray bg-brand-white p-5 sm:p-6" aria-labelledby="info-pemesan">
                <h2 id="info-pemesan" class="text-sm font-bold uppercase tracking-wide text-brand-navy">Informasi pemesan</h2>
                <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-neutral-500">Nama lengkap</dt>
                        <dd class="mt-1 break-words font-semibold text-brand-black">{{ $pesanan->user->nama }}</dd>
                    </div>
                    <div>
                        <dt class="text-neutral-500">Email</dt>
                        <dd class="mt-1 break-all font-semibold text-brand-black">{{ $pesanan->user->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-neutral-500">Nomor telepon</dt>
                        <dd class="mt-1 font-semibold text-brand-black">{{ $pesanan->user->no_hp ?: '-' }}</dd>
                    </div>
                </dl>
            </section>

            <section class="rounded-2xl border border-brand-gray bg-brand-white p-5 sm:p-6" aria-labelledby="info-tiket">
                <h2 id="info-tiket" class="text-sm font-bold uppercase tracking-wide text-brand-navy">Informasi tiket / paket</h2>
                <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <dt class="text-neutral-500">Nama paket</dt>
                        <dd class="mt-1 break-words font-semibold text-brand-black">{{ $pesanan->tiketPaket->nama }}</dd>
                    </div>
                    <div>
                        <dt class="text-neutral-500">Kategori tiket</dt>
                        <dd class="mt-1 font-semibold text-brand-black">{{ $kategoriLabel }}</dd>
                    </div>
                    <div>
                        <dt class="text-neutral-500">Jumlah tiket</dt>
                        <dd class="mt-1 font-semibold text-brand-black">{{ $pesanan->jumlah_tiket }} orang</dd>
                    </div>
                    @if ($pesanan->kategori === \App\Models\TiketPaket::KATEGORI_UMUM)
                        <div>
                            <dt class="text-neutral-500">Distribusi token</dt>
                            <dd class="mt-1 font-semibold text-brand-black">{{ $pesanan->labelDistribusi() }}</dd>
                        </div>
                        <div>
                            <dt class="text-neutral-500">Identitas pengunjung</dt>
                            <dd class="mt-1 font-semibold text-brand-black">{{ $pesanan->labelIdentitas() }}</dd>
                        </div>
                    @endif
                    <div>
                        <dt class="text-neutral-500">Harga satuan</dt>
                        <dd class="mt-1 font-semibold text-brand-black">Rp {{ number_format($pesanan->harga_satuan, 0, ',', '.') }}</dd>
                    </div>
                    <div>
                        <dt class="text-neutral-500">Subtotal</dt>
                        <dd class="mt-1 font-semibold text-brand-black">Rp {{ number_format($subtotal, 0, ',', '.') }}</dd>
                    </div>
                    <div>
                        <dt class="text-neutral-500">Diskon</dt>
                        <dd class="mt-1 font-semibold text-brand-black">
                            Rp {{ number_format($pesanan->potongan_diskon, 0, ',', '.') }}
                            @if ($pesanan->diskon)
                                <span class="block text-xs font-normal text-neutral-500">{{ $pesanan->diskon->nama }}</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-neutral-500">Total pembayaran</dt>
                        <dd class="mt-1 font-extrabold text-brand-navy-800">Rp {{ number_format($pesanan->total_bayar, 0, ',', '.') }}</dd>
                    </div>
                </dl>
            </section>

            <section class="rounded-2xl border border-brand-gray bg-brand-white p-5 sm:p-6" aria-labelledby="info-pembayaran">
                <h2 id="info-pembayaran" class="text-sm font-bold uppercase tracking-wide text-brand-navy">Informasi pembayaran</h2>
                <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-neutral-500">Status pembayaran</dt>
                        <dd class="mt-1">
                            @if ($latestPembayaran)
                                <x-status-badge :status="$latestPembayaran->status" />
                            @else
                                <span class="inline-flex items-center rounded-full bg-brand-gray-100 px-2.5 py-1 text-xs font-semibold text-brand-gray-500 ring-1 ring-inset ring-brand-gray-300">Belum ada pembayaran</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-neutral-500">Metode pembayaran</dt>
                        <dd class="mt-1 font-semibold text-brand-black">{{ $latestPembayaran?->metode ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-neutral-500">Waktu pembayaran</dt>
                        <dd class="mt-1 font-semibold text-brand-black">{{ $latestPembayaran?->dibayar_pada?->translatedFormat('d M Y, H:i') ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-neutral-500">Nomor referensi transaksi</dt>
                        <dd class="mt-1 break-all font-semibold text-brand-black">{{ $latestPembayaran?->order_id_gateway ?: '-' }}</dd>
                    </div>
                </dl>

                @if ($pesanan->pembayaran->isNotEmpty())
                    <div class="mt-5 border-t border-brand-gray pt-4">
                        <h3 class="text-xs font-semibold uppercase tracking-wide text-neutral-500">Riwayat pembayaran</h3>
                        <ul class="mt-3 space-y-2">
                            @foreach ($pesanan->pembayaran->sortByDesc('created_at') as $bayar)
                                <li class="flex flex-wrap items-center justify-between gap-2 rounded-lg border border-brand-gray bg-brand-navy-50 px-3 py-2 text-xs">
                                    <span class="break-all font-mono text-brand-navy-800">{{ $bayar->order_id_gateway }}</span>
                                    <span class="text-neutral-600">{{ $bayar->metode ?: '-' }}</span>
                                    <span class="font-semibold text-brand-black">Rp {{ number_format($bayar->jumlah, 0, ',', '.') }}</span>
                                    <x-status-badge :status="$bayar->status" />
                                    <span class="text-neutral-500">{{ $bayar->dibayar_pada?->translatedFormat('d M Y, H:i') ?? '-' }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </section>
        </div>

        @if ($pesanan->pengajuanRombongan)
            <section class="rounded-2xl border border-brand-gray bg-brand-white p-5 sm:p-6" aria-labelledby="info-rombongan">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 id="info-rombongan" class="text-sm font-bold uppercase tracking-wide text-brand-navy">Informasi rombongan</h2>
                        <p class="mt-2 text-sm text-neutral-500">Status pengajuan: {{ ucfirst($pesanan->pengajuanRombongan->status) }}</p>
                    </div>
                    <p class="text-sm text-neutral-500">
                        Tampilan e-ticket:
                        {{ $pesanan->pengajuanRombongan->mode_tiket === \App\Models\PengajuanRombongan::MODE_PER_ROMBONGAN ? 'Satu untuk seluruh rombongan' : 'Satu per peserta' }}
                    </p>
                </div>

                <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-3">
                    <div>
                        <dt class="text-neutral-500">Nama sekolah</dt>
                        <dd class="mt-1 break-words font-semibold text-brand-black">{{ $pesanan->pengajuanRombongan->nama_sekolah }}</dd>
                    </div>
                    <div>
                        <dt class="text-neutral-500">Penanggung jawab</dt>
                        <dd class="mt-1 break-words font-semibold text-brand-black">{{ $pesanan->pengajuanRombongan->penanggung_jawab }}</dd>
                    </div>
                    <div>
                        <dt class="text-neutral-500">Kontak</dt>
                        <dd class="mt-1 font-semibold text-brand-black">{{ $pesanan->pengajuanRombongan->no_hp }}</dd>
                    </div>
                </dl>

                @if ($pesanan->pengajuanRombongan->catatan_admin)
                    <div class="mt-4 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700" role="alert">
                        <p class="font-semibold">Catatan admin</p>
                        <p class="mt-1">{{ $pesanan->pengajuanRombongan->catatan_admin }}</p>
                    </div>
                @endif

                <div class="mt-5">
                    <h3 class="text-sm font-semibold text-brand-black">Daftar peserta ({{ $pesanan->pesertaRombongan->count() }})</h3>
                    <ol class="mt-2 grid gap-2 text-sm sm:grid-cols-2">
                        @foreach ($pesanan->pesertaRombongan as $peserta)
                            <li class="break-words rounded-lg bg-brand-navy-50 px-3 py-2">{{ $peserta->nama }}{{ $peserta->kelas ? ' · '.$peserta->kelas : '' }}</li>
                        @endforeach
                    </ol>
                </div>
            </section>
        @endif

        @if ($pesanan->kategori === \App\Models\TiketPaket::KATEGORI_UMUM)
            <section class="rounded-2xl border border-brand-gray bg-brand-white p-5 sm:p-6" aria-labelledby="info-pengunjung">
                <h2 id="info-pengunjung" class="text-sm font-bold uppercase tracking-wide text-brand-navy">Pengunjung</h2>
                <p class="mt-2 text-sm text-neutral-500">{{ $pesanan->labelIdentitas() }} · {{ $pesanan->labelDistribusi() }}.</p>
                <ol class="mt-4 grid gap-2 text-sm sm:grid-cols-2">
                    @foreach ($pesanan->daftarPengunjung() as $nomor => $nama)
                        <li class="flex items-center justify-between gap-3 rounded-lg bg-brand-navy-50 px-3 py-2">
                            <span class="break-words"><span class="mr-2 text-xs font-semibold text-neutral-500">{{ $nomor + 1 }}.</span>{{ $nama }}</span>
                            @if ($pesanan->tiket->isNotEmpty())
                                @php($tiketPengunjung = $pesanan->tiket->sortBy('id')->values()->get($nomor))
                                @if ($tiketPengunjung)
                                    <x-status-badge :status="$tiketPengunjung->status" />
                                @endif
                            @endif
                        </li>
                    @endforeach
                </ol>
            </section>
        @endif

        <section class="rounded-2xl border border-brand-gray bg-brand-white p-5 sm:p-6" aria-labelledby="info-etiket">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 id="info-etiket" class="text-sm font-bold uppercase tracking-wide text-brand-navy">E-tiket</h2>
                    <p class="mt-2 text-sm text-neutral-500">Tunjukkan QR saat masuk atau unduh PDF untuk menyimpan tiket.</p>
                </div>
                @if ($pesanan->kategori === \App\Models\TiketPaket::KATEGORI_ROMBONGAN && $pesanan->tiket->isNotEmpty())
                    <a href="{{ route('pesanan.pdf-rombongan', $pesanan) }}" class="inline-flex items-center gap-2 rounded-lg bg-brand-gold px-4 py-2 text-sm font-bold text-brand-navy transition hover:bg-brand-gold-600">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Unduh e-tiket rombongan
                    </a>
                @endif
                @if ($tokenGrup && $pesanan->tiket->isNotEmpty())
                    <a href="{{ route('pesanan.pdf-grup', $pesanan) }}" class="inline-flex items-center gap-2 rounded-lg bg-brand-gold px-4 py-2 text-sm font-bold text-brand-navy transition hover:bg-brand-gold-600">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        Unduh e-tiket grup
                    </a>
                @endif
            </div>

            @if ($pesanan->tiket->isEmpty())
                <p class="mt-4 rounded-lg border border-brand-gray bg-brand-navy-50 px-4 py-3 text-sm text-neutral-600">E-tiket belum terbit. E-tiket diterbitkan otomatis setelah pembayaran terverifikasi.</p>
            @elseif ($pesanan->kategori === \App\Models\TiketPaket::KATEGORI_ROMBONGAN)
                <ul class="mt-4 space-y-2">
                    @foreach ($pesanan->tiket as $ticket)
                        <li class="flex flex-wrap items-center justify-between gap-3 rounded-lg border border-brand-gray bg-brand-navy-50 px-3 py-2 text-sm">
                            <div class="flex flex-wrap items-center gap-3">
                                <span class="break-all font-mono font-semibold text-brand-navy-800">{{ $ticket->kode_tiket }}</span>
                                <x-status-badge :status="$ticket->status" />
                            </div>
                            <a href="{{ route('tiket.pdf', $ticket) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-brand-gray bg-brand-white px-3 py-1.5 text-xs font-semibold text-brand-navy-800 transition hover:bg-white">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                Unduh PDF
                            </a>
                        </li>
                    @endforeach
                </ul>
            @elseif ($tokenGrup)
                @php($terpakaiGrup = $pesanan->tiket->where('status', \App\Models\Tiket::STATUS_DIPAKAI)->count())
                <div class="mt-5 rounded-xl border border-brand-gray bg-brand-navy-50 p-4">
                    <div class="flex flex-col items-center gap-3 text-center sm:flex-row sm:text-left">
                        @if ($qrGrup)
                            <img src="{{ $qrGrup }}" alt="QR token grup {{ $tokenGrup->kode_token }}" class="h-40 w-40 shrink-0 rounded-lg bg-white p-2">
                        @endif
                        <div class="min-w-0">
                            <p class="text-xs font-semibold uppercase tracking-wide text-neutral-500">Token grup</p>
                            <p class="mt-1 break-all font-mono text-base font-bold text-brand-navy-800">{{ $tokenGrup->kode_token }}</p>
                            <p class="mt-2 text-sm text-neutral-600">Satu QR untuk {{ $tokenGrup->kuota }} tiket. Petugas dapat memvalidasi sebagian atau seluruh tiket.</p>
                            <div class="mt-3 flex flex-wrap items-center gap-2">
                                <x-status-badge :status="$tokenGrup->status" />
                                <span class="rounded-full bg-brand-white px-2.5 py-1 text-xs font-semibold text-brand-navy-800 ring-1 ring-inset ring-brand-gray">{{ $terpakaiGrup }}/{{ $tokenGrup->kuota }} tiket dipakai</span>
                            </div>
                        </div>
                    </div>
                    <ul class="mt-4 divide-y divide-brand-gray">
                        @foreach ($pesanan->tiket->sortBy('id')->values() as $index => $ticket)
                            <li class="flex flex-wrap items-center justify-between gap-2 py-2 text-sm">
                                <span class="break-words"><span class="mr-2 text-xs font-semibold text-neutral-500">{{ $index + 1 }}.</span>{{ $ticket->nama_pengunjung ?? 'Tamu-'.($index + 1) }}</span>
                                <div class="flex items-center gap-2">
                                    <span class="break-all font-mono text-xs text-neutral-500">{{ $ticket->kode_tiket }}</span>
                                    <x-status-badge :status="$ticket->status" />
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @else
                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    @foreach ($pesanan->tiket->sortBy('id')->values() as $index => $ticket)
                        <article class="rounded-xl border border-brand-gray bg-brand-navy-50 p-4 text-center">
                            @if (isset($qrTiket[$ticket->id]))
                                <img src="{{ $qrTiket[$ticket->id] }}" alt="QR tiket {{ $ticket->nama_pengunjung ?? $ticket->kode_tiket }}" class="mx-auto h-36 w-36 rounded-lg bg-white p-2">
                            @endif
                            <p class="mt-3 break-words text-sm font-bold text-brand-black">{{ $ticket->nama_pengunjung ?? 'Tamu-'.($index + 1) }}</p>
                            <p class="mt-1 break-all font-mono text-xs text-brand-navy-800">{{ $ticket->token?->kode_token ?? $ticket->kode_tiket }}</p>
                            <div class="mt-2 flex items-center justify-center gap-2">
                                <x-status-badge :status="$ticket->status" />
                            </div>
                            <a href="{{ route('tiket.pdf', $ticket) }}" class="mt-3 inline-flex items-center justify-center gap-1.5 rounded-lg border border-brand-gray bg-brand-white px-3 py-1.5 text-xs font-semibold text-brand-navy-800 transition hover:bg-white">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                Unduh PDF
                            </a>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        <div class="flex flex-wrap items-center justify-between gap-3 pb-2">
            <a href="{{ route('user.orders') }}" class="inline-flex items-center gap-2 rounded-lg border border-brand-gray bg-brand-white px-4 py-2 text-sm font-semibold text-brand-navy transition hover:bg-brand-navy-50">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
                Kembali ke daftar pesanan
            </a>
            <span class="text-xs text-neutral-500">Terakhir diperbarui {{ $pesanan->updated_at->translatedFormat('d M Y, H:i') }}</span>
        </div>
    </section>
@endsection
