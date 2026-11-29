@extends($page === 'booking' ? 'layouts.public' : 'layouts.user-dashboard')

@section('title', $pageTitle)

@section('content')
    @if (session('message'))
        <p class="user-notice" role="status">{{ session('message') }}</p>
    @endif
    @if (session('error'))
        <p class="user-notice user-notice-error" role="alert">{{ session('error') }}</p>
    @endif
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
            <article class="user-summary-card">
                <span class="user-summary-label">Total pesanan</span>
                <strong>{{ number_format($totalPesanan, 0, ',', '.') }}</strong>
                <span class="user-summary-note">Riwayat di akun ini</span>
            </article>
            <article class="user-summary-card user-summary-card-toffee">
                <span class="user-summary-label">Perlu ditindaklanjuti</span>
                <strong>{{ number_format($pesananMenunggu, 0, ',', '.') }}</strong>
                <span class="user-summary-note">Menunggu persetujuan atau pembayaran</span>
            </article>
            <article class="user-summary-card">
                <span class="user-summary-label">E-tiket terbit</span>
                <strong>{{ number_format($tiketTerbit, 0, ',', '.') }}</strong>
                <span class="user-summary-note">Tiket dari pembayaran berhasil</span>
            </article>
        </section>
    @endif

    @if ($page === 'orders')
        <section class="user-orders reveal-on-scroll" id="pesanan">
        <div class="user-section-heading">
            <div>
                <h2>Pesanan saya</h2>
                <p>Buka pesanan untuk melihat status, pembayaran, dan e-tiket.</p>
            </div>
            <span class="user-section-count">{{ $pesanan->total() }} pesanan</span>
        </div>

        @forelse ($pesanan as $item)
            <details class="user-order-disclosure reveal-on-scroll" id="pesanan-{{ $item->id }}">
                <summary class="user-order-summary">
                    <span class="user-order-main">
                        <strong>{{ $item->tiketPaket->nama }}</strong>
                        <small>{{ $item->kode_pesanan }} · {{ $item->tanggal_kunjungan->format('d M Y') }}</small>
                    </span>
                    <span class="user-order-meta">
                        <span>{{ $item->jumlah_tiket }} tiket</span>
                        <span class="user-state user-state-{{ str_replace('_', '-', $item->status) }}">
                            {{ \App\Models\Pesanan::STATUS[$item->status] ?? ucfirst($item->status) }}
                        </span>
                        <a href="{{ route('riwayat.show', $item) }}" class="user-order-detail-btn">Detail</a>
                    </span>
                </summary>

                <div class="user-order-detail">
                    <dl class="user-order-facts">
                        <div><dt>Tanggal kunjungan</dt><dd>{{ $item->tanggal_kunjungan->format('d M Y') }}</dd></div>
                        <div><dt>Jumlah tiket</dt><dd>{{ $item->jumlah_tiket }} orang</dd></div>
                        <div><dt>Harga per tiket</dt><dd>Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</dd></div>
                        <div><dt>Potongan</dt><dd>Rp {{ number_format($item->potongan_diskon, 0, ',', '.') }}</dd></div>
                    </dl>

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
                                        <p class="mt-2 text-xs text-gray-500">Anda dapat mengubah nama/kelas peserta sebelum hari kunjungan berakhir.</p>
                                    @endif
                                    <ul class="mt-2 divide-y divide-gray-100">
                                        @foreach ($item->pesertaRombongan as $peserta)
                                            <li class="py-2 flex items-center justify-between gap-3 text-sm" x-data="{ editing: false, nama: '{{ addslashes($peserta->nama) }}', kelas: '{{ addslashes($peserta->kelas ?? '') }}' }">
                                                <div x-show="!editing" class="flex-1">
                                                    <strong>{{ $peserta->nama }}</strong>
                                                    @if ($peserta->kelas)
                                                        <span class="text-xs text-gray-500">&middot; Kelas {{ $peserta->kelas }}</span>
                                                    @endif
                                                </div>
                                                @if ($bisaUbah)
                                                    <div x-show="editing" class="flex-1">
                                                        <form method="POST" action="{{ route('pesan.rombongan.update-peserta', [$item, $peserta]) }}" class="flex flex-wrap items-center gap-2">
                                                            @csrf
                                                            <input type="text" name="nama" x-model="nama" required class="text-xs rounded border-gray-300 px-2 py-1" placeholder="Nama siswa">
                                                            <input type="text" name="kelas" x-model="kelas" class="text-xs rounded border-gray-300 px-2 py-1 w-24" placeholder="Kelas">
                                                            <button type="submit" class="text-xs rounded bg-juniper-600 px-2.5 py-1 text-white font-medium hover:bg-juniper-700">Simpan</button>
                                                            <button type="button" @click="editing = false" class="park-action-link text-xs text-gray-500 hover:underline">Batal</button>
                                                        </form>
                                                    </div>
                                                    <button type="button" x-show="!editing" @click="editing = true" class="park-action-link text-xs text-juniper-700 font-medium hover:underline">Ubah nama</button>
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
                        <form method="POST" action="{{ route('pembayaran.process', $item) }}" class="user-inline-payment swal-confirm" data-confirm-message="Lanjutkan pembayaran pesanan {{ $item->kode_pesanan }} sebesar Rp {{ number_format($item->total_bayar, 0, ',', '.') }} melalui Midtrans?" data-confirm-btn="Ya, Bayar">
                            @csrf
                            <p>Pembayaran aman diproses melalui Midtrans. E-tiket terbit setelah pembayaran terverifikasi.</p>
                            <button type="submit" class="user-primary-action">Bayar sekarang</button>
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
                                            <time datetime="{{ $payment->dibayar_pada->toIso8601String() }}">{{ $payment->dibayar_pada->format('d M Y, H:i') }}</time>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endif

                    @if ($item->tiket->isNotEmpty())
                        <section class="user-inline-section">
                            <div class="flex items-center justify-between flex-wrap gap-2">
                                <div>
                                    <h3>E-tiket</h3>
                                    <p class="user-section-help">Tunjukkan kode ini saat masuk atau unduh PDF untuk menyimpan QR.</p>
                                </div>
                                @if ($item->kategori === \App\Models\TiketPaket::KATEGORI_ROMBONGAN)
                                    <div>
                                        <a href="{{ route('pesanan.pdf-rombongan', $item) }}" class="park-btn-lift inline-flex items-center gap-1.5 rounded bg-juniper-700 px-3 py-1.5 text-xs font-semibold text-white hover:bg-juniper-800">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                            Unduh E-Tiket Rombongan (Induk)
                                        </a>
                                    </div>
                                @endif
                            </div>
                            <ul class="user-ticket-list mt-3">
                                @foreach ($item->tiket as $ticket)
                                    <li>
                                        <span class="user-ticket-code">{{ $ticket->kode_tiket }}</span>
                                        <span class="user-state user-state-{{ $ticket->status === 'aktif' ? 'aktif' : 'dipakai' }}">
                                            {{ $ticket->status === 'aktif' ? 'Belum dipakai' : 'Sudah dipakai' }}
                                        </span>
                                        <a href="{{ route('tiket.pdf', $ticket) }}" class="user-download-link">Unduh PDF</a>
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endif
                </div>
            </details>
        @empty
            <div class="user-empty-state">
                <h3>Belum ada pesanan</h3>
                <p>Pilih tiket untuk merencanakan kunjungan pertama Anda.</p>
                <a href="{{ route('user.booking') }}">Pilih tiket</a>
            </div>
        @endforelse

        @if ($pesanan->hasPages())
            <div class="user-pagination">{{ $pesanan->links() }}</div>
        @endif
        </section>
    @endif

    @if ($page === 'booking')
        <?php
            $paketUmumData = $paketUmum->map(fn ($paket) => [
                'id' => $paket->id,
                'nama' => $paket->nama,
                'harga' => (int) $paket->harga,
                'deskripsi' => $paket->deskripsi,
            ])->values();
        ?>

        <section class="bg-white">
            <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.18em] text-sky-600">Checkout</p>
                        <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">Pemesanan tiket</h1>
                        <p class="mt-2 max-w-2xl text-sm leading-6 text-neutral-600">Pilih paket, tentukan tanggal kunjungan, lalu buat pesanan. Pembayaran diproses melalui Midtrans.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-4">
                        <a href="{{ route('landing') }}" class="text-sm font-semibold text-neutral-500 transition hover:text-ink">Lihat halaman taman</a>
                        <a href="{{ route('landing') }}#katalog" class="text-sm font-semibold text-neutral-500 transition hover:text-ink">&larr; Kembali ke katalog</a>
                    </div>
                </div>

                <ol class="mt-8 flex flex-wrap items-center gap-2 text-xs font-semibold">
                    <li class="flex items-center gap-2 rounded-full bg-sky-100 px-3 py-1.5 text-sky-700">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-sky-400 text-[10px] font-bold text-ink">1</span>
                        Pilih tiket
                    </li>
                    <li class="h-px w-6 bg-neutral-200" aria-hidden="true"></li>
                    <li class="flex items-center gap-2 rounded-full bg-neutral-100 px-3 py-1.5 text-neutral-500">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-white text-[10px] font-bold text-neutral-500 ring-1 ring-neutral-200">2</span>
                        Pembayaran
                    </li>
                    <li class="h-px w-6 bg-neutral-200" aria-hidden="true"></li>
                    <li class="flex items-center gap-2 rounded-full bg-neutral-100 px-3 py-1.5 text-neutral-500">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-white text-[10px] font-bold text-neutral-500 ring-1 ring-neutral-200">3</span>
                        E-tiket
                    </li>
                </ol>

                @if ($pesananUmum >= \App\Models\Pesanan::BATAS_PESANAN_UMUM_PER_AKUN)
                    <div class="mt-8 rounded-2xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-900" role="status">
                        <p class="font-semibold">Batas {{ \App\Models\Pesanan::BATAS_PESANAN_UMUM_PER_AKUN }} pesanan tiket umum bulan ini sudah tercapai.</p>
                        <p class="mt-1">Kuota reset otomatis pada {{ \App\Models\Pesanan::resetKuotaUmum()->translatedFormat('d F Y') }}. Pengajuan rombongan tetap tersedia.</p>
                    </div>
                @else
                    <p class="mt-4 text-xs text-neutral-500">Sisa {{ \App\Models\Pesanan::BATAS_PESANAN_UMUM_PER_AKUN - $pesananUmum }} pesanan umum bulan ini. Reset otomatis pada {{ \App\Models\Pesanan::resetKuotaUmum()->translatedFormat('d F Y') }}.</p>
                @endif

                @if ($paketUmum->isEmpty())
                    <div class="mt-8 rounded-2xl border border-neutral-200 bg-neutral-50 p-6 text-sm text-neutral-600">
                        Belum ada paket tiket umum yang aktif. Silakan cek kembali nanti.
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
                            init() {
                                this.tanggal = JSON.parse(document.getElementById('checkout-tanggal-data').textContent);
                                const match = window.location.hash.match(/^#paket-(\d+)/);
                                if (match && this.paket.some((item) => String(item.id) === match[1])) {
                                    this.selectedId = Number(match[1]);
                                }
                            },
                            get selected() {
                                return this.paket.find((item) => item.id === Number(this.selectedId)) || this.paket[0] || null;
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
                            step(delta) {
                                this.jumlah = Math.min(10, Math.max(1, (Number(this.jumlah) || 1) + delta));
                            }
                        }"
                    >
                        <form id="checkout-form" method="POST" action="{{ route('pesan.store', $paketUmum->first()) }}" :action="action" class="space-y-6">
                            @csrf
                            <input type="hidden" name="tiket_paket_id" :value="selectedId">

                            <section class="rounded-2xl border border-neutral-200 bg-white p-5 sm:p-6">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <h2 class="text-base font-bold text-ink">1. Pilih paket tiket</h2>
                                        <p class="mt-1 text-xs text-neutral-500">Harga per orang. Maksimal 10 tiket per pesanan.</p>
                                    </div>
                                    <span class="rounded-full bg-neutral-100 px-2.5 py-1 text-[11px] font-semibold text-neutral-600">Umum</span>
                                </div>

                                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                                    <template x-for="item in paket" :key="item.id">
                                        <label
                                            class="relative flex cursor-pointer flex-col gap-2 rounded-xl border p-4 transition"
                                            :class="selectedId === item.id ? 'border-sky-400 bg-sky-50 ring-1 ring-sky-400' : 'border-neutral-200 bg-white hover:border-neutral-300'"
                                        >
                                            <input type="radio" name="pilih_paket" class="sr-only" :value="item.id" x-model.number="selectedId">
                                            <span class="flex items-start justify-between gap-2">
                                                <span class="text-sm font-bold text-ink" x-text="item.nama"></span>
                                                <span class="flex h-4 w-4 shrink-0 items-center justify-center rounded-full border" :class="selectedId === item.id ? 'border-sky-500 bg-sky-400' : 'border-neutral-300 bg-white'">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-white" x-show="selectedId === item.id"></span>
                                                </span>
                                            </span>
                                            <span class="text-lg font-extrabold text-ink" x-text="rupiah(item.harga)"></span>
                                            <span class="text-xs leading-5 text-neutral-500" x-text="item.deskripsi || 'Tiket masuk seharian.'"></span>
                                        </label>
                                    </template>
                                </div>
                            </section>

                            <section class="rounded-2xl border border-neutral-200 bg-white p-5 sm:p-6">
                                <h2 class="text-base font-bold text-ink">2. Detail kunjungan</h2>

                                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                                    <label class="block">
                                        <span class="text-xs font-semibold text-neutral-600">Tanggal kunjungan</span>
                                        <input name="tanggal_kunjungan" type="date" min="{{ today()->toDateString() }}" x-model="tanggal" value="{{ old('tanggal_kunjungan') }}" required class="mt-1.5 w-full rounded-xl border border-neutral-300 bg-white px-3 py-2.5 text-sm text-ink focus:border-sky-400 focus:ring-2 focus:ring-sky-200">
                                    </label>

                                    <div class="block">
                                        <span class="text-xs font-semibold text-neutral-600">Jumlah tiket</span>
                                        <div class="mt-1.5 flex items-stretch overflow-hidden rounded-xl border border-neutral-300">
                                            <button type="button" @click="step(-1)" :disabled="jumlah <= 1" class="flex w-11 items-center justify-center text-lg font-semibold text-neutral-500 transition hover:bg-neutral-50 disabled:cursor-not-allowed disabled:opacity-40" aria-label="Kurangi jumlah tiket">&minus;</button>
                                            <input name="jumlah_tiket" type="number" min="1" max="10" x-model.number="jumlah" value="{{ old('jumlah_tiket', 1) }}" required class="w-full border-0 bg-white px-2 py-2.5 text-center text-sm font-semibold text-ink focus:ring-0">
                                            <button type="button" @click="step(1)" :disabled="jumlah >= 10" class="flex w-11 items-center justify-center text-lg font-semibold text-neutral-500 transition hover:bg-neutral-50 disabled:cursor-not-allowed disabled:opacity-40" aria-label="Tambah jumlah tiket">+</button>
                                        </div>
                                    </div>
                                </div>

                                <p class="mt-3 text-xs leading-5 text-neutral-500">Diskon yang tersedia diterapkan otomatis saat pesanan dibuat. Untuk 11 peserta atau lebih, gunakan pengajuan rombongan di bawah.</p>
                            </section>
                        </form>

                        <aside class="lg:sticky lg:top-24">
                            <div class="rounded-2xl border border-neutral-200 bg-white p-5 sm:p-6">
                                <div class="flex items-center justify-between gap-3">
                                    <h2 class="text-base font-bold text-ink">Ringkasan pesanan</h2>
                                    <span class="rounded-full bg-sky-100 px-2.5 py-1 text-[11px] font-semibold text-sky-700">1 langkah</span>
                                </div>

                                <dl class="mt-4 space-y-3 text-sm">
                                    <div class="flex items-start justify-between gap-3">
                                        <dt class="text-neutral-500">Paket</dt>
                                        <dd class="text-right font-semibold text-ink" x-text="selected ? selected.nama : '&mdash;'"></dd>
                                    </div>
                                    <div class="flex items-start justify-between gap-3">
                                        <dt class="text-neutral-500">Tanggal</dt>
                                        <dd class="text-right font-semibold text-ink" x-text="tanggal ? new Date(tanggal + 'T00:00:00').toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }) : 'Belum dipilih'"></dd>
                                    </div>
                                    <div class="flex items-start justify-between gap-3">
                                        <dt class="text-neutral-500">Jumlah</dt>
                                        <dd class="text-right font-semibold text-ink"><span x-text="jumlah"></span> tiket</dd>
                                    </div>
                                    <div class="flex items-start justify-between gap-3">
                                        <dt class="text-neutral-500">Harga per orang</dt>
                                        <dd class="text-right font-semibold text-ink" x-text="selected ? rupiah(selected.harga) : '&mdash;'"></dd>
                                    </div>
                                </dl>

                                <div class="mt-4 border-t border-neutral-200 pt-4">
                                    <div class="flex items-baseline justify-between gap-3">
                                        <span class="text-sm font-semibold text-ink">Subtotal</span>
                                        <span class="text-xl font-extrabold tracking-tight text-ink" x-text="rupiah(subtotal)"></span>
                                    </div>
                                    <p class="mt-1 text-xs text-neutral-500">Diskon otomatis diterapkan saat pesanan dibuat.</p>
                                </div>

                                <button type="submit" form="checkout-form" class="mt-5 flex w-full items-center justify-center gap-2 rounded-full bg-ink px-5 py-3 text-sm font-semibold text-white transition hover:bg-neutral-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-400 focus-visible:ring-offset-2">
                                    Buat pesanan
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                </button>

                                <ul class="mt-4 space-y-2 text-xs text-neutral-500">
                                    <li class="flex items-center gap-2">
                                        <svg class="h-4 w-4 text-sky-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="10" width="16" height="10" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
                                        Pembayaran aman via Midtrans
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <svg class="h-4 w-4 text-sky-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><path d="M14 14h3v3h-3zM20 14v.01M14 20h.01M17 20h4v-4"/></svg>
                                        E-tiket QR setelah pembayaran lunas
                                    </li>
                                </ul>
                            </div>
                        </aside>
                    </div>
                @endif

                @if ($paketRombongan->isNotEmpty())
                    <details class="group mt-10 rounded-2xl border border-neutral-200 bg-neutral-50 p-5 sm:p-6" id="paket-rombongan" @if ($rombonganDraft || request()->boolean('rombongan') || $errors->any()) open @endif>
                        <summary class="flex cursor-pointer list-none flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h2 class="text-base font-bold text-ink">Kunjungan sekolah atau rombongan</h2>
                                <p class="mt-1 text-xs text-neutral-500">Untuk 11 peserta atau lebih. Pembayaran dibuka setelah disetujui admin.</p>
                            </div>
                            <span class="inline-flex shrink-0 items-center justify-center rounded-full border border-neutral-300 bg-white px-4 py-2 text-xs font-semibold text-ink transition group-open:bg-neutral-100">Ajukan rombongan</span>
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
