@extends('layouts.user-dashboard')

@section('title', $pageTitle)

@section('content')
    @if ($errors->any())
        <div class="user-notice user-notice-error" role="alert">
            <p class="font-semibold">Data belum dapat diproses.</p>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($page === 'dashboard')
        <div class="user-welcome reveal-on-scroll" id="ringkasan">
            <div>
                <p class="user-eyebrow">Area pengunjung</p>
                <h1>Halo, {{ auth()->user()->nama }}</h1>
                <p>Kelola pesanan dan kunjungan Anda dari akun ini.</p>
            </div>
            <a href="{{ route('user.booking') }}" class="user-primary-action">Pesan tiket</a>
        </div>

        <section class="user-summary reveal-on-scroll delay-1" aria-label="Ringkasan akun">
            <article class="user-summary-card user-summary-card-pesanan">
                <div class="user-summary-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                </div>
                <span class="user-summary-label">Total pesanan</span>
                <strong>{{ number_format($totalPesanan, 0, ',', '.') }}</strong>
                <span class="user-summary-note">Riwayat di akun ini</span>
            </article>
            <article class="user-summary-card @if ($pesananMenunggu > 0) user-summary-card-gold-accent @endif {{ $pesananMenunggu > 0 ? 'cursor-pointer' : '' }} @if ($pesananMenunggu > 0) onclick="location.href='{{ route('user.orders') }}'" @endif">
                <div class="user-summary-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v6"/><path d="M12 16.5v.01"/></svg>
                </div>
                <span class="user-summary-label">Perlu ditindaklanjuti</span>
                <strong>{{ number_format($pesananMenunggu, 0, ',', '.') }}</strong>
                <span class="user-summary-note">
                    @if ($pesananMenunggu > 0)
                        Menunggu persetujuan atau pembayaran · <span class="font-semibold text-brand-navy">Lihat</span>
                    @else
                        Menunggu persetujuan atau pembayaran
                    @endif
                </span>
            </article>
            <article class="user-summary-card user-summary-card-tiket">
                <div class="user-summary-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M10.32 1.32L6 5.68 11 10.68V20h2V10.68l5-5L18 5.68Z"/><path d="M22 12c0 4.714-3.826 8.545-8.536 8.545C4.326 20.545.5 16.714.5 12S4.326 3.455 9.036 3.455 17.5 7.286 17.5 12Z"/></svg>
                </div>
                <span class="user-summary-label">E-tiket terbit</span>
                <strong>{{ number_format($tiketTerbit, 0, ',', '.') }}</strong>
                <span class="user-summary-note">Tiket dari pembayaran berhasil</span>
            </article>
        </section>
    @endif

    @if ($page === 'orders')
        <section class="user-orders reveal-on-scroll" id="pesanan" x-data="{ loading: false }">
            <div class="user-section-heading">
                <div>
                    <h2>Pesanan saya</h2>
                    <p>Buka pesanan untuk melihat status, pembayaran, dan e-tiket.</p>
                </div>
                <span class="user-section-count">{{ $pesanan->total() }} pesanan</span>
            </div>

            <nav class="user-order-tabs" aria-label="Filter status pesanan">
                @foreach ($statusTabs as $tab)
                    @php($isActive = $tab['value'] === $activeStatus)
                    <a href="{{ $tab['value'] ? route('user.orders', ['status' => $tab['value']]) : route('user.orders') }}"
                       class="user-order-tab {{ $isActive ? 'is-active' : '' }}"
                       @if ($isActive) aria-current="page" @endif
                       @click="loading = true">
                        {{ $tab['label'] }}
                        <span class="user-order-tab-count">{{ number_format($tab['count'], 0, ',', '.') }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="user-order-skeleton" x-show="loading" x-cloak aria-hidden="true">
                <div class="user-order-skeleton-row"></div>
                <div class="user-order-skeleton-row"></div>
                <div class="user-order-skeleton-row"></div>
            </div>

            @forelse ($pesanan as $item)
                <div class="user-order-disclosure reveal-on-scroll" id="pesanan-{{ $item->id }}" x-data="{ open: false }" :class="{ 'is-open': open }">
                    <div class="user-order-summary">
                        <span class="user-order-main">
                            <strong>{{ $item->tiketPaket->nama }}</strong>
                            <small>{{ $item->kode_pesanan }} · Kunjungan {{ $item->tanggal_kunjungan->translatedFormat('d M Y') }} · Dipesan {{ $item->created_at->translatedFormat('d M Y') }}@if ($item->kategori === \App\Models\TiketPaket::KATEGORI_UMUM) · {{ $item->labelDistribusi() }}@endif</small>
                        </span>
                        <span class="user-order-meta">
                            <span>{{ $item->jumlah_tiket }} tiket</span>
                            @if ($item->tiket->isNotEmpty())
                                <span>{{ $item->tiket->where('status', \App\Models\Tiket::STATUS_DIPAKAI)->count() }}/{{ $item->jumlah_tiket }} dipakai</span>
                            @endif
                            <span class="user-order-total-inline">Rp {{ number_format($item->total_bayar, 0, ',', '.') }}</span>
                            <x-status-badge :status="$item->status" />
                            @if ($item->status === \App\Models\Pesanan::STATUS_LUNAS)
                                <button type="button" class="user-order-detail-btn" @click.stop="open = ! open" :aria-expanded="open" aria-controls="pesanan-{{ $item->id }}-detail">
                                    <span x-text="open ? 'Tutup' : 'Rincian'"></span>
                                </button>
                            @endif
                            @if ($item->status === \App\Models\Pesanan::STATUS_MENUNGGU_PEMBAYARAN)
                                <button type="button" class="pay-btn park-btn-lift" @click.stop="open = true; $nextTick(() => $refs.detail.scrollIntoView({ behavior: 'smooth', block: 'nearest' }))" :aria-expanded="open" aria-controls="pesanan-{{ $item->id }}-detail">
                                    Bayar
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><path d="M9 13v-6m6 6v-4m-6 6v-2"/></svg>
                                </button>
                            @endif
                            <a href="{{ route('riwayat.show', $item) }}" class="user-order-detail-btn" @click.stop>Detail</a>
                        </span>
                    </div>

                    <div class="user-order-detail" id="pesanan-{{ $item->id }}-detail" x-ref="detail" x-show="open" x-transition x-cloak>
                        <dl class="user-order-facts">
                            <div><dt>Tanggal kunjungan</dt><dd>{{ $item->tanggal_kunjungan->translatedFormat('d M Y') }}</dd></div>
                            <div><dt>Jumlah tiket</dt><dd>{{ $item->jumlah_tiket }} orang</dd></div>
                            <div><dt>Harga per tiket</dt><dd>Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</dd></div>
                            <div><dt>Potongan</dt><dd>Rp {{ number_format($item->potongan_diskon, 0, ',', '.') }}</dd></div>
                            @if ($item->kategori === \App\Models\TiketPaket::KATEGORI_UMUM)
                                <div><dt>Distribusi token</dt><dd>{{ $item->labelDistribusi() }}</dd></div>
                                <div><dt>Identitas pengunjung</dt><dd>{{ $item->labelIdentitas() }}</dd></div>
                            @endif
                        </dl>

                        @if ($item->kategori === \App\Models\TiketPaket::KATEGORI_UMUM)
                            <section class="user-inline-section">
                                <h3>Daftar pengunjung</h3>
                                <ol class="mt-2 grid gap-2 text-sm sm:grid-cols-2">
                                    @foreach ($item->daftarPengunjung() as $nomor => $nama)
                                        <li class="flex items-center justify-between gap-2 rounded-md bg-brand-navy-50 px-3 py-2">
                                            <span class="break-words"><span class="mr-2 text-xs font-semibold text-neutral-500">{{ $nomor + 1 }}.</span>{{ $nama }}</span>
                                            @php($tiketPengunjung = $item->tiket->sortBy('id')->values()->get($nomor))
                                            @if ($tiketPengunjung)
                                                <x-status-badge :status="$tiketPengunjung->status" />
                                            @endif
                                        </li>
                                    @endforeach
                                </ol>
                            </section>
                        @endif

                        @if ($item->pengajuanRombongan)
                            <section class="user-inline-section">
                                <h3>Informasi rombongan</h3>
                                <dl class="user-order-facts">
                                    <div><dt>Sekolah</dt><dd>{{ $item->pengajuanRombongan->nama_sekolah }}</dd></div>
                                    <div><dt>Penanggung jawab</dt><dd>{{ $item->pengajuanRombongan->penanggung_jawab }}</dd></div>
                                    <div><dt>Nomor telepon</dt><dd>{{ $item->pengajuanRombongan->no_hp }}</dd></div>
                                </dl>
                                @if ($item->pengajuanRombongan->catatan_admin)
                                    <p class="user-admin-note"><strong>Catatan admin:</strong> {{ $item->pengajuanRombongan->catatan_admin }}</p>
                                @endif
                                @if ($item->pesertaRombongan->isNotEmpty())
                                    <details class="user-participant-list">
                                        <summary>Lihat &amp; Kelola {{ $item->pesertaRombongan->count() }} peserta</summary>
                                        @php($bisaUbah = ! $item->tanggal_kunjungan->isPast() || $item->tanggal_kunjungan->isToday())
                                        @if ($bisaUbah)
                                            <p class="mt-2 text-xs text-neutral-500">Anda dapat mengubah nama/kelas peserta sebelum hari kunjungan berakhir.</p>
                                        @endif
                                        <ul class="mt-2 divide-y divide-neutral-200">
                                            @foreach ($item->pesertaRombongan as $peserta)
                                                <li class="py-2 flex items-center justify-between gap-3 text-sm" x-data="{ editing: false, nama: '{{ addslashes($peserta->nama) }}', kelas: '{{ addslashes($peserta->kelas ?? '') }}' }">
                                                    <div x-show="!editing" class="flex-1">
                                                        <strong>{{ $peserta->nama }}</strong>
                                                        @if ($peserta->kelas)
                                                            <span class="text-xs text-neutral-500">&middot; Kelas {{ $peserta->kelas }}</span>
                                                        @endif
                                                    </div>
                                                    @if ($bisaUbah)
                                                        <div x-show="editing" class="flex-1">
                                                            <form method="POST" action="{{ route('pesan.rombongan.update-peserta', [$item, $peserta]) }}" class="flex flex-wrap items-center gap-2">
                                                                @csrf
                                                                <input type="text" name="nama" x-model="nama" required class="text-xs rounded border-neutral-300 px-2 py-1" placeholder="Nama siswa">
                                                                <input type="text" name="kelas" x-model="kelas" class="text-xs rounded border-neutral-300 px-2 py-1 w-24" placeholder="Kelas">
                                                                <button type="submit" class="text-xs rounded bg-brand-gold px-2.5 py-1 text-brand-navy font-medium hover:bg-brand-gold-600">Simpan</button>
                                                                <button type="button" @click="editing = false" class="park-action-link text-xs text-neutral-500 hover:underline">Batal</button>
                                                            </form>
                                                        </div>
                                                        <button type="button" x-show="!editing" @click="editing = true" class="park-action-link text-xs text-brand-navy font-medium hover:underline">Ubah nama</button>
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    </details>
                                @endif
                            </section>
                        @endif

                        <div class="user-order-total">
                            <span>Total pembayaran</span>
                            <strong>Rp {{ number_format($item->total_bayar, 0, ',', '.') }}</strong>
                        </div>

                        @if ($item->status === \App\Models\Pesanan::STATUS_MENUNGGU_PEMBAYARAN)
                            <form x-data="{ processing: false }" @submit="processing = true" method="POST" action="{{ route('pembayaran.process', $item) }}" class="user-inline-payment swal-confirm" data-confirm-message="Lanjutkan pembayaran pesanan {{ $item->kode_pesanan }} sebesar Rp {{ number_format($item->total_bayar, 0, ',', '.') }} melalui Midtrans?" data-confirm-btn="Ya, Bayar">
                                @csrf
                                <p>Pembayaran aman diproses melalui Midtrans. E-tiket terbit setelah pembayaran terverifikasi.</p>
                                <button type="submit" :disabled="processing" x-text="processing ? 'Memproses...' : 'Bayar sekarang'" class="user-primary-action">Bayar sekarang</button>
                            </form>
                        @endif

                        @if ($item->pembayaran->isNotEmpty())
                            <section class="user-inline-section">
                                <h3>Riwayat pembayaran</h3>
                                <ul class="user-payment-list">
                                    @foreach ($item->pembayaran as $payment)
                                        <li>
                                            <span>{{ \App\Models\Pembayaran::STATUS[$payment->status] ?? ucfirst($payment->status) }}</span>
                                            <strong>Rp {{ number_format($payment->jumlah, 0, ',', '.') }}</strong>
                                            @if ($payment->dibayar_pada)
                                                <time datetime="{{ $payment->dibayar_pada->toIso8601String() }}">{{ $payment->dibayar_pada->translatedFormat('d M Y, H:i') }}</time>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </section>
                        @endif

                        @if ($item->tiket->isNotEmpty())
                            @php($tokenGrupItem = $item->tokenTiket->firstWhere('jenis', \App\Models\TokenTiket::JENIS_GRUP))
                            <section class="user-inline-section">
                                <div class="flex items-center justify-between flex-wrap gap-2">
                                    <div>
                                        <h3>E-tiket</h3>
                                        <p class="user-section-help">
                                            @if ($tokenGrupItem)
                                                Satu token grup untuk {{ $tokenGrupItem->kuota }} tiket. Tunjukkan QR utama saat masuk.
                                            @else
                                                Tunjukkan kode ini saat masuk atau unduh PDF untuk menyimpan QR.
                                            @endif
                                        </p>
                                    </div>
                                    @if ($item->kategori === \App\Models\TiketPaket::KATEGORI_ROMBONGAN)
                                        <div>
                                            <a href="{{ route('pesanan.pdf-rombongan', $item) }}" class="park-btn-lift inline-flex items-center gap-1.5 rounded-md bg-brand-gold px-3 py-1.5 text-xs font-semibold text-brand-navy hover:bg-brand-gold-600">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                Unduh E-Tiket Rombongan (Induk)
                                            </a>
                                        </div>
                                    @elseif ($tokenGrupItem)
                                        <div>
                                            <a href="{{ route('pesanan.pdf-grup', $item) }}" class="park-btn-lift inline-flex items-center gap-1.5 rounded-md bg-brand-gold px-3 py-1.5 text-xs font-semibold text-brand-navy hover:bg-brand-gold-600">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4-4m0 0l-4-4m4 4V4"/></svg>
                                                Unduh e-tiket grup
                                            </a>
                                        </div>
                                    @endif
                                </div>
                                @if ($tokenGrupItem)
                                    <p class="mt-3 break-all font-mono text-sm font-bold text-brand-navy-800">{{ $tokenGrupItem->kode_token }}</p>
                                @endif
                                <ul class="user-ticket-list mt-3">
                                    @foreach ($item->tiket->sortBy('id')->values() as $nomor => $ticket)
                                        <li>
                                            <span class="user-ticket-code">{{ $ticket->nama_pengunjung ?? 'Tamu-'.($nomor + 1) }}</span>
                                            <span class="font-mono text-xs text-neutral-500">{{ $ticket->token?->kode_token ?? $ticket->kode_tiket }}</span>
                                            <x-status-badge :status="$ticket->status" />
                                            @unless ($tokenGrupItem)
                                                <a href="{{ route('tiket.pdf', $ticket) }}" class="user-download-link">Unduh PDF</a>
                                            @endunless
                                        </li>
                                    @endforeach
                                </ul>
                            </section>
                        @endif
                    </div>
                </div>
            @empty
                <div class="user-empty-state">
                    @if ($activeStatus)
                        <h3>Tidak ada pesanan pada kategori ini</h3>
                        <p>Belum ada pesanan dengan status {{ \App\Models\Pesanan::STATUS[$activeStatus] ?? $activeStatus }}.</p>
                        <a href="{{ route('user.orders') }}" class="user-primary-action" style="display:inline-flex; margin-top: 1rem;">Lihat semua pesanan</a>
                    @else
                        <h3>Belum ada pesanan</h3>
                        <p>Pilih tiket untuk merencanakan kunjungan pertama Anda.</p>
                        <a href="{{ route('user.booking') }}" class="user-primary-action" style="display:inline-flex; margin-top: 1rem;">Pilih tiket</a>
                    @endif
                </div>
            @endforelse

            @if ($pesanan->hasPages())
                <div class="user-pagination">{{ $pesanan->links() }}</div>
            @endif
        </section>
    @endif

    @if ($page === 'booking')
        <?php
            $paketUmumData = $paketUmum->map(function ($paket) use ($ketersediaan) {
                $info = $ketersediaan[$paket->id] ?? [
                    'sisa' => $paket->kuota_harian,
                    'status' => $paket->statusPenjualan($paket->kuota_harian),
                ];

                return [
                    'id' => $paket->id,
                    'nama' => $paket->nama,
                    'harga' => (int) $paket->harga,
                    'deskripsi' => $paket->deskripsi,
                    'sisa' => $info['sisa'],
                    'status' => $info['status'],
                    'status_label' => \App\Models\TiketPaket::STATUS_PENJUALAN[$info['status']],
                ];
            })->values();
        ?>

        <section class="bg-brand-navy-50">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-brand-navy">Checkout</p>
                        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-brand-black sm:text-4xl">Pemesanan tiket</h1>
                        <p class="mt-2 max-w-2xl text-sm leading-6 text-neutral-500">Pilih tiket, tentukan tanggal kunjungan, lalu buat pesanan. Pembayaran diproses melalui Midtrans.</p>
                    </div>
                    <a href="{{ route('landing') }}#katalog" class="text-sm font-semibold text-brand-navy hover:underline">&larr; Kembali ke katalog</a>
                </div>

                <ol class="mt-8 flex flex-wrap items-center gap-2 text-xs font-semibold">
                    <li class="flex items-center gap-2 rounded-full bg-brand-navy-10 px-3 py-1.5 text-brand-navy">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-brand-navy text-[10px] font-bold text-white">1</span>
                        Pilih tiket
                    </li>
                    <li class="h-px w-6 bg-brand-gray" aria-hidden="true"></li>
                    <li class="flex items-center gap-2 rounded-full bg-brand-navy-10 px-3 py-1.5 text-neutral-500">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-brand-white text-[10px] font-bold text-brand-gray ring-1 ring-brand-gray">2</span>
                        Pembayaran
                    </li>
                    <li class="h-px w-6 bg-brand-gray" aria-hidden="true"></li>
                    <li class="flex items-center gap-2 rounded-full bg-brand-navy-10 px-3 py-1.5 text-neutral-500">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-brand-white text-[10px] font-bold text-brand-gray ring-1 ring-brand-gray">3</span>
                        E-tiket
                    </li>
                </ol>

                @if ($pesananUmum >= \App\Models\Pesanan::BATAS_PESANAN_UMUM_PER_AKUN)
                    <div class="mt-8 rounded-2xl border border-brand-gold-600 bg-brand-gold/5 p-5 text-sm text-brand-navy" role="status">
                        <p class="font-semibold">Batas {{ \App\Models\Pesanan::BATAS_PESANAN_UMUM_PER_AKUN }} pesanan tiket umum bulan ini sudah tercapai.</p>
                        <p class="mt-1">Kuota reset otomatis pada {{ \App\Models\Pesanan::resetKuotaUmum()->translatedFormat('d F Y') }}. Pengajuan rombongan tetap tersedia.</p>
                    </div>
                @else
                    <p class="mt-4 rounded-lg border border-brand-gold-600 bg-brand-gold/5 px-4 py-3 text-sm text-brand-navy">
                        <span class="font-semibold">Sisa {{ \App\Models\Pesanan::BATAS_PESANAN_UMUM_PER_AKUN - $pesananUmum }} pesanan umum bulan ini.</span>
                        Reset otomatis pada {{ \App\Models\Pesanan::resetKuotaUmum()->translatedFormat('d F Y') }}.
                    </p>
                @endif

                @if ($paketUmum->isEmpty())
                    <div class="mt-8 rounded-2xl border border-brand-gray bg-brand-white p-6 text-sm text-brand-navy">
                        Belum ada tiket umum yang aktif. Silakan cek kembali nanti.
                    </div>
                @elseif ($pesananUmum < \App\Models\Pesanan::BATAS_PESANAN_UMUM_PER_AKUN)
                    <script type="application/json" id="checkout-paket-data">@json($paketUmumData)</script>
                    <script type="application/json" id="checkout-tanggal-data">@json(old('tanggal_kunjungan', ''))</script>

                    <div
                        class="mt-8 grid gap-8 lg:grid-cols-[minmax(0,1fr)_360px] lg:items-start"
                        x-data="{
                            paket: JSON.parse(document.getElementById('checkout-paket-data').textContent),
                            selectedId: {{ (int) old('tiket_paket_id', $paketUmum->first()->id) }},
                            jumlah: {{ (int) old('jumlah_tiket', 1) }},
                            tanggal: '',
                            distribusi: @js(old('distribusi_token', 'per_tiket')),
                            identitas: @js(old('identitas_mode', 'otomatis')),
                            namaPengunjung: @js(array_values(old('nama_pengunjung', []))),
                            init() {
                                this.tanggal = JSON.parse(document.getElementById('checkout-tanggal-data').textContent);
                                const match = window.location.hash.match(/^#paket-(\d+)/);
                                if (match && this.paket.some((item) => String(item.id) === match[1])) {
                                    this.selectedId = Number(match[1]);
                                }
                                this.pastikanNama();
                                if (Number(this.jumlah) <= 1) {
                                    this.distribusi = 'per_tiket';
                                }
                                this.$watch('jumlah', () => {
                                    if (Number(this.jumlah) <= 1) {
                                        this.distribusi = 'per_tiket';
                                    }
                                    this.pastikanNama();
                                });
                            },
                            get selected() {
                                return this.paket.find((item) => item.id === Number(this.selectedId)) || this.paket[0] || null;
                            },
                            get distribusiLabel() {
                                return this.distribusi === 'grup' ? 'Satu token grup' : 'Satu token per tiket';
                            },
                            get identitasLabel() {
                                return this.identitas === 'manual' ? 'Nama diisi manual' : 'Nama otomatis (Tamu-1 s.d. Tamu-N)';
                            },
                            get slotPengunjung() {
                                return Array.from({ length: Math.max(1, Number(this.jumlah) || 1) }, (_, index) => index);
                            },
                            get subtotal() {
                                return this.selected ? this.selected.harga * Math.max(1, Number(this.jumlah) || 1) : 0;
                            },
                            get action() {
                                return this.selected ? '{{ url('/pesan') }}/' + this.selected.id : '#';
                            },
                            rupiah(value) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                            },
                            pastikanNama() {
                                const total = Math.max(1, Number(this.jumlah) || 1);
                                const arr = Array.isArray(this.namaPengunjung) ? this.namaPengunjung.slice(0, total) : [];
                                while (arr.length < total) {
                                    arr.push('');
                                }
                                this.namaPengunjung = arr;
                            },
                            step(delta) {
                                this.jumlah = Math.min(10, Math.max(1, (Number(this.jumlah) || 1) + delta));
                            }
                        }"
                    >
                        <form id="checkout-form" method="POST" action="{{ route('pesan.store', $paketUmum->first()) }}" :action="action" class="space-y-6">
                            @csrf
                            <input type="hidden" name="tiket_paket_id" :value="selectedId">

                            <section class="rounded-2xl border border-brand-gray bg-brand-white p-5 sm:p-6">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <h2 class="text-base font-bold text-brand-black">1. Pilih tiket</h2>
                                        <p class="mt-1 text-xs text-neutral-500">Harga per orang. Maksimal 10 tiket per pesanan.</p>
                                    </div>
                                    <span class="rounded-full bg-brand-navy-10 px-2.5 py-1 text-[11px] font-semibold text-brand-navy">Umum</span>
                                </div>

                                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                                    <template x-for="item in paket" :key="item.id">
                                        <label
                                            class="relative flex cursor-pointer flex-col gap-2 rounded-xl border p-4 transition"
                                            :class="selectedId === item.id ? 'border-brand-gold-600 bg-brand-gold/5 ring-1 ring-brand-gold' : 'border-brand-gray bg-brand-white hover:border-brand-gray'"
                                        >
                                            <input type="radio" name="pilih_paket" class="sr-only" :value="item.id" x-model.number="selectedId">
                                            <span class="flex items-start justify-between gap-2">
                                                <span class="text-sm font-bold text-brand-black" x-text="item.nama"></span>
                                                <span class="flex h-4 w-4 shrink-0 items-center justify-center rounded-full border" :class="selectedId === item.id ? 'border-brand-gold-600 bg-brand-navy' : 'border-brand-gray bg-brand-white'">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-brand-white" x-show="selectedId === item.id"></span>
                                                </span>
                                            </span>
                                            <span class="text-lg font-extrabold text-brand-black" x-text="rupiah(item.harga)"></span>
                                            <span class="text-xs leading-5 text-neutral-500" x-text="item.deskripsi || 'Tiket masuk seharian.'"></span>
                                            <span class="text-[11px] font-semibold text-neutral-500">
                                                <span x-text="item.status_label"></span>
                                                &middot; sisa <span x-text="item.sisa"></span> tiket hari ini
                                            </span>
                                        </label>
                                    </template>
                                </div>
                            </section>

                            <section class="rounded-2xl border border-brand-gray bg-brand-white p-5 sm:p-6">
                                <h2 class="text-base font-bold text-brand-black">2. Detail kunjungan</h2>

                                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                                    <label class="block">
                                        <span class="text-xs font-semibold text-neutral-500">Tanggal kunjungan</span>
                                        <input name="tanggal_kunjungan" type="date" min="{{ today()->toDateString() }}" x-model="tanggal" value="{{ old('tanggal_kunjungan') }}" required class="mt-1.5 w-full rounded-xl border border-neutral-300 bg-brand-white px-3 py-2.5 text-sm text-brand-black focus:border-brand-gold-600 focus:ring-2 focus:ring-brand-gold-600/20">
                                    </label>

                                    <div class="block">
                                        <span class="text-xs font-semibold text-neutral-500">Jumlah tiket</span>
                                        <div class="mt-1.5 flex items-stretch overflow-hidden rounded-xl border border-neutral-300">
                                            <button type="button" @click="step(-1)" :disabled="jumlah <= 1" class="flex w-11 items-center justify-center text-lg font-semibold text-neutral-500 transition hover:bg-brand-navy-10 disabled:cursor-not-allowed disabled:opacity-40" aria-label="Kurangi jumlah tiket">&minus;</button>
                                            <input name="jumlah_tiket" type="number" min="1" max="10" x-model.number="jumlah" value="{{ old('jumlah_tiket', 1) }}" required class="w-full border-0 bg-brand-white px-2 py-2.5 text-center text-sm font-semibold text-brand-black focus:ring-0">
                                            <button type="button" @click="step(1)" :disabled="jumlah >= 10" class="flex w-11 items-center justify-center text-lg font-semibold text-neutral-500 transition hover:bg-brand-navy-10 disabled:cursor-not-allowed disabled:opacity-40" aria-label="Tambah jumlah tiket">+</button>
                                        </div>
                                    </div>
                                </div>

                                <p class="mt-3 text-xs leading-5 text-neutral-500">Diskon yang tersedia diterapkan otomatis saat pesanan dibuat. Untuk 11 peserta atau lebih, gunakan pengajuan rombongan di bawah.</p>
                            </section>

                            <template x-if="jumlah > 1">
                                <section class="rounded-2xl border border-brand-gray bg-brand-white p-5 sm:p-6">
                                    <h2 class="text-base font-bold text-brand-black">Pengaturan tiket</h2>
                                    <p class="mt-1 text-xs leading-5 text-neutral-500">Atur pembagian token dan identitas pengunjung untuk tiket yang kamu beli.</p>

                                    <fieldset class="mt-5">
                                        <legend class="text-xs font-semibold uppercase tracking-[0.14em] text-brand-navy">Metode distribusi tiket</legend>
                                        <div class="mt-3 grid gap-3 sm:grid-cols-2">
                                            <label class="relative flex cursor-pointer gap-3 rounded-xl border p-4 transition" :class="distribusi === 'grup' ? 'border-brand-gold-600 bg-brand-gold/5 ring-1 ring-brand-gold' : 'border-brand-gray bg-brand-white hover:border-brand-gray'">
                                                <input type="radio" name="distribusi_token" value="grup" class="sr-only" x-model="distribusi">
                                                <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-md bg-brand-navy-50 text-brand-navy">
                                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M8 4v5"/></svg>
                                                </span>
                                                <span class="min-w-0">
                                                    <span class="flex items-center gap-2 text-sm font-bold text-brand-black">
                                                        Satu token untuk semua tiket
                                                        <span class="h-3.5 w-3.5 shrink-0 rounded-full border" :class="distribusi === 'grup' ? 'border-brand-gold-600 bg-brand-navy' : 'border-brand-gray bg-brand-white'"></span>
                                                    </span>
                                                    <span class="mt-1 block text-xs leading-5 text-neutral-500">Satu QR code utama mewakili seluruh tiket dalam pesanan ini.</span>
                                                </span>
                                            </label>

                                            <label class="relative flex cursor-pointer gap-3 rounded-xl border p-4 transition" :class="distribusi === 'per_tiket' ? 'border-brand-gold-600 bg-brand-gold/5 ring-1 ring-brand-gold' : 'border-brand-gray bg-brand-white hover:border-brand-gray'">
                                                <input type="radio" name="distribusi_token" value="per_tiket" class="sr-only" x-model="distribusi">
                                                <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-md bg-brand-navy-50 text-brand-navy">
                                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><path d="M14 14h3v3h-3zM20 14v.01M14 20h.01M17 20h4v-4"/></svg>
                                                </span>
                                                <span class="min-w-0">
                                                    <span class="flex items-center gap-2 text-sm font-bold text-brand-black">
                                                        Token terpisah per tiket
                                                        <span class="h-3.5 w-3.5 shrink-0 rounded-full border" :class="distribusi === 'per_tiket' ? 'border-brand-gold-600 bg-brand-navy' : 'border-brand-gray bg-brand-white'"></span>
                                                    </span>
                                                    <span class="mt-1 block text-xs leading-5 text-neutral-500">Setiap tiket punya QR code sendiri dan bisa divalidasi terpisah.</span>
                                                </span>
                                            </label>
                                        </div>
                                    </fieldset>

                                    <fieldset class="mt-6">
                                        <legend class="text-xs font-semibold uppercase tracking-[0.14em] text-brand-navy">Identitas pengunjung</legend>
                                        <div class="mt-3 grid gap-3 sm:grid-cols-2">
                                            <label class="relative flex cursor-pointer gap-3 rounded-xl border p-4 transition" :class="identitas === 'manual' ? 'border-brand-gold-600 bg-brand-gold/5 ring-1 ring-brand-gold' : 'border-brand-gray bg-brand-white hover:border-brand-gray'">
                                                <input type="radio" name="identitas_mode" value="manual" class="sr-only" x-model="identitas">
                                                <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-md bg-brand-navy-50 text-brand-navy">
                                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21a8 8 0 0 0-16 0"/><circle cx="12" cy="8" r="4"/></svg>
                                                </span>
                                                <span class="min-w-0">
                                                    <span class="flex items-center gap-2 text-sm font-bold text-brand-black">
                                                        Isi nama pengunjung
                                                        <span class="h-3.5 w-3.5 shrink-0 rounded-full border" :class="identitas === 'manual' ? 'border-brand-gold-600 bg-brand-navy' : 'border-brand-gray bg-brand-white'"></span>
                                                    </span>
                                                    <span class="mt-1 block text-xs leading-5 text-neutral-500">Tulis nama tiap pengunjung sesuai jumlah tiket.</span>
                                                </span>
                                            </label>

                                            <label class="relative flex cursor-pointer gap-3 rounded-xl border p-4 transition" :class="identitas === 'otomatis' ? 'border-brand-gold-600 bg-brand-gold/5 ring-1 ring-brand-gold' : 'border-brand-gray bg-brand-white hover:border-brand-gray'">
                                                <input type="radio" name="identitas_mode" value="otomatis" class="sr-only" x-model="identitas">
                                                <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-md bg-brand-navy-50 text-brand-navy">
                                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v4M12 17v4M3 12h4M17 12h4M6.3 6.3l2.8 2.8M14.9 14.9l2.8 2.8M17.7 6.3l-2.8 2.8M9.1 14.9l-2.8 2.8"/></svg>
                                                </span>
                                                <span class="min-w-0">
                                                    <span class="flex items-center gap-2 text-sm font-bold text-brand-black">
                                                        Gunakan nama otomatis
                                                        <span class="h-3.5 w-3.5 shrink-0 rounded-full border" :class="identitas === 'otomatis' ? 'border-brand-gold-600 bg-brand-navy' : 'border-brand-gray bg-brand-white'"></span>
                                                    </span>
                                                    <span class="mt-1 block text-xs leading-5 text-neutral-500">Sistem membuat nama Tamu-1 sampai Tamu-N.</span>
                                                </span>
                                            </label>
                                        </div>
                                    </fieldset>

                                    <template x-if="identitas === 'manual'">
                                        <div class="mt-5">
                                            <p class="text-xs font-semibold text-neutral-500">Nama pengunjung</p>
                                            <div class="mt-3 grid gap-3 sm:grid-cols-2">
                                                <template x-for="(slot, index) in slotPengunjung" :key="index">
                                                    <label class="block">
                                                        <span class="text-xs text-neutral-500">Tiket <span x-text="index + 1"></span></span>
                                                        <input type="text" name="nama_pengunjung[]" x-model="namaPengunjung[index]" maxlength="100" required placeholder="Nama pengunjung" class="mt-1.5 w-full rounded-xl border border-neutral-300 bg-brand-white px-3 py-2.5 text-sm text-brand-black focus:border-brand-gold-600 focus:ring-2 focus:ring-brand-gold-600/20">
                                                    </label>
                                                </template>
                                            </div>
                                        </div>
                                    </template>

                                    <template x-if="identitas === 'otomatis'">
                                        <div class="mt-5">
                                            <p class="text-xs font-semibold text-neutral-500">Pratinjau nama otomatis</p>
                                            <ul class="mt-3 flex flex-wrap gap-2">
                                                <template x-for="(slot, index) in slotPengunjung" :key="index">
                                                    <li class="rounded-lg bg-brand-navy-50 px-3 py-1.5 text-xs font-semibold text-brand-navy">Tamu-<span x-text="index + 1"></span></li>
                                                </template>
                                            </ul>
                                        </div>
                                    </template>
                                </section>
                            </template>
                        </form>

                        <aside class="lg:sticky lg:top-24">
                            <div class="rounded-2xl border border-brand-gray bg-brand-white p-5 sm:p-6">
                                <div class="flex items-center justify-between gap-3">
                                    <h2 class="text-base font-bold text-brand-black">Ringkasan pesanan</h2>
                                    <span class="rounded-full bg-brand-navy-10 px-2.5 py-1 text-[11px] font-semibold text-brand-navy">1 langkah</span>
                                </div>

                                <dl class="mt-4 space-y-3 text-sm">
                                    <div class="flex items-start justify-between gap-3">
                                        <dt class="text-neutral-500">Paket</dt>
                                        <dd class="text-right font-semibold text-brand-black" x-text="selected ? selected.nama : '&mdash;'"></dd>
                                    </div>
                                    <div class="flex items-start justify-between gap-3">
                                        <dt class="text-neutral-500">Tanggal</dt>
                                        <dd class="text-right font-semibold text-brand-black" x-text="tanggal ? new Date(tanggal + 'T00:00:00').toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }) : 'Belum dipilih'"></dd>
                                    </div>
                                    <div class="flex items-start justify-between gap-3">
                                        <dt class="text-neutral-500">Jumlah</dt>
                                        <dd class="text-right font-semibold text-brand-black"><span x-text="jumlah"></span> tiket</dd>
                                    </div>
                                    <template x-if="jumlah > 1">
                                        <div class="space-y-3">
                                            <div class="flex items-start justify-between gap-3">
                                                <dt class="text-neutral-500">Distribusi token</dt>
                                                <dd class="text-right font-semibold text-brand-black" x-text="distribusiLabel"></dd>
                                            </div>
                                            <div class="flex items-start justify-between gap-3">
                                                <dt class="text-neutral-500">Identitas</dt>
                                                <dd class="text-right font-semibold text-brand-black" x-text="identitasLabel"></dd>
                                            </div>
                                        </div>
                                    </template>
                                    <div class="flex items-start justify-between gap-3">
                                        <dt class="text-neutral-500">Harga per orang</dt>
                                        <dd class="text-right font-semibold text-brand-black" x-text="selected ? rupiah(selected.harga) : '&mdash;'"></dd>
                                    </div>
                                </dl>

                                <div class="mt-4 border-t border-brand-gray pt-4">
                                    <div class="flex items-baseline justify-between gap-3">
                                        <span class="text-sm font-semibold text-brand-black">Subtotal</span>
                                        <span class="text-xl font-extrabold tracking-tight text-brand-black" x-text="rupiah(subtotal)"></span>
                                    </div>
                                    <p class="mt-1 text-xs text-neutral-500">Diskon otomatis diterapkan saat pesanan dibuat.</p>
                                </div>

                                <button type="submit" form="checkout-form" class="mt-5 flex w-full items-center justify-center gap-2 rounded-full bg-brand-gold px-5 py-3 text-sm font-semibold text-brand-navy transition hover:bg-brand-gold-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-gold-600 focus-visible:ring-offset-2">
                                    Buat pesanan
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                </button>

                                <ul class="mt-4 space-y-2 text-xs text-neutral-500">
                                    <li class="flex items-center gap-2">
                                        <svg class="h-4 w-4 text-brand-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="10" width="16" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
                                        Pembayaran aman via Midtrans
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <svg class="h-4 w-4 text-brand-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><path d="M14 14h3v3h-3zM20 14v.01M14 20h.01M17 20h4v-4"/></svg>
                                        E-tiket QR setelah pembayaran lunas
                                    </li>
                                </ul>
                            </div>
                        </aside>
                    </div>
                @endif

                @if ($paketRombongan->isNotEmpty())
                    <details class="group mt-10 rounded-2xl border border-brand-gray bg-brand-navy-50 p-5 sm:p-6" id="paket-rombongan" @if ($rombonganDraft || request()->boolean('rombongan') || $errors->any()) open @endif>
                        <summary class="flex cursor-pointer list-none flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h2 class="text-base font-bold text-brand-black">Kunjungan sekolah atau rombongan</h2>
                                <p class="mt-1 text-xs text-neutral-500">Untuk 11 peserta atau lebih. Pembayaran dibuka setelah disetujui admin.</p>
                            </div>
                            <span class="inline-flex shrink-0 items-center justify-center rounded-full border border-brand-gray bg-brand-white px-4 py-2 text-xs font-semibold text-brand-black transition group-open:bg-brand-navy-50">Ajukan rombongan</span>
                        </summary>

                        <div class="mt-6">
                            @if ($rombonganDraft)
                                @include('pesan.rombongan.peserta', ['draft' => $rombonganDraft, 'paket' => $rombonganDraftPaket])
                            @else
                                @include('pesan.rombongan.create', ['paket' => $paketRombongan])
                            @endif
                        </div>
                    </details>
                @endif
            </div>
        </section>
    @endif
@endsection
