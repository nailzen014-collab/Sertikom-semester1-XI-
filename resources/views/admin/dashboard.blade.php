@extends('layouts.admin-dashboard')

@section('title', 'Dashboard Admin - The Nice Park')
@section('page-title', 'Dashboard Admin')
@section('page-description', 'Ringkasan pesanan, pendapatan, dan aktivitas kunjungan.')
@section('page-action')
    <a href="{{ route('admin.pengajuan.index') }}" class="admin-btn-primary">
        Tinjau pengajuan
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
    </a>
@endsection

@section('content')
    <section id="ringkasan" aria-label="Ringkasan">
        <div class="admin-metrics">
            <article class="admin-metric reveal-on-scroll">
                <div class="admin-metric-icon admin-metric-icon-gold" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                </div>
                <p>Total pesanan</p>
                <strong>{{ number_format($totalPesanan, 0, ',', '.') }}</strong>
                <span>Semua status</span>
            </article>
            <article class="admin-metric reveal-on-scroll delay-1">
                <div class="admin-metric-icon admin-metric-icon-gold" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2c3.926 0 6.738 2.786 7.222 6.543L20 9.5V20c0 .975-.477 1.879-1.263 2.438C17.893 23.254 16.077 24 14.232 24h-4.464c-1.845 0-3.661-.746-4.971-2.062C7.477 21.879 7 20.975 7 20V9.5l1.556-.957C10.262 5.786 13.074 3 12 2Z"/><path d="M12 12v8M12 8V4"/></svg>
                </div>
                <p>Pendapatan bulan ini</p>
                <strong>Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</strong>
                <span>Dari pembayaran terverifikasi</span>
            </article>
            <article class="admin-metric reveal-on-scroll delay-2">
                <div class="admin-metric-icon admin-metric-icon-gold" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M10.32 1.32L6 5.68 11 10.68V20h2V10.68l5-5L18 5.68Z"/><path d="M22 12c0 4.714-3.826 8.545-8.536 8.545C4.326 20.545.5 16.714.5 12S4.326 3.455 9.036 3.455 17.5 7.286 17.5 12Z"/></svg>
                </div>
                <p>E-ticket terbit</p>
                <strong>{{ number_format($tiketTerbit, 0, ',', '.') }}</strong>
                <span>{{ $tiketAktif }} tiket aktif tersedia</span>
            </article>
            <article class="admin-metric reveal-on-scroll delay-3 @if ($pengajuanMenunggu > 0) admin-metric-gold-accent @endif">
                <div class="admin-metric-icon admin-metric-icon-gold" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v6"/><path d="M12 16.5v.01"/></svg>
                </div>
                <p>Perlu ditinjau</p>
                <strong>{{ number_format($pengajuanMenunggu, 0, ',', '.') }}</strong>
                <span><a href="{{ route('admin.pengajuan.index') }}">Pengajuan rombongan menunggu</a></span>
            </article>
        </div>

        <div class="admin-dashboard-grid">
            <section class="admin-panel admin-orders-panel reveal-on-scroll delay-1">
                <div class="admin-panel-heading">
                    <div>
                        <h2>Pesanan terbaru</h2>
                        <p>Aktivitas pesanan pengunjung</p>
                    </div>
                    <a href="{{ route('admin.pesanan.index') }}" class="admin-panel-action">Semua pesanan</a>
                </div>
                <div class="admin-table-wrap hidden md:block" role="region" aria-label="Pesanan terbaru">
                    <table class="admin-orders-table">
                        <thead>
                            <tr>
                                <th scope="col">Pemesan</th>
                                <th scope="col">Tiket</th>
                                <th scope="col">Tanggal kunjungan</th>
                                <th scope="col">Jumlah</th>
                                <th scope="col" class="text-right">Total</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pesananTerbaru as $pesanan)
                                <tr>
                                    <td>
                                        <span class="admin-order-name">{{ $pesanan->user->nama }}</span>
                                        <span class="admin-order-code">{{ $pesanan->kode_pesanan }}</span>
                                    </td>
                                    <td>{{ $pesanan->tiketPaket->nama }}</td>
                                    <td>{{ $pesanan->tanggal_kunjungan->format('d M Y') }}</td>
                                    <td>{{ $pesanan->jumlah_tiket }}</td>
                                    <td class="text-right">Rp {{ number_format($pesanan->total_bayar, 0, ',', '.') }}</td>
                                    <td><x-status-badge :status="$pesanan->status" /></td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="admin-empty-row">Belum ada pesanan. Pesanan baru akan tampil di sini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="md:hidden space-y-3 mt-2">
                    @forelse ($pesananTerbaru as $pesanan)
                        <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <p class="text-sm font-semibold text-brand-navy">{{ $pesanan->user->nama }}</p>
                                    <p class="text-xs text-gray-500 break-all">{{ $pesanan->kode_pesanan }}</p>
                                </div>
                                <x-status-badge :status="$pesanan->status" />
                            </div>
                            <div class="mt-3 space-y-1 text-sm">
                                <p><span class="text-gray-500">Tiket:</span> {{ $pesanan->tiketPaket->nama }}</p>
                                <p><span class="text-gray-500">Tanggal:</span> {{ $pesanan->tanggal_kunjungan->format('d M Y') }}</p>
                                <p><span class="text-gray-500">Jumlah:</span> {{ $pesanan->jumlah_tiket }}</p>
                                <p><span class="text-gray-500">Total:</span> Rp {{ number_format($pesanan->total_bayar, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">Belum ada pesanan. Pesanan baru akan tampil di sini.</p>
                    @endforelse
                </div>
            </section>

            <section class="admin-panel admin-chart-panel reveal-on-scroll delay-2">
                <div class="admin-panel-heading">
                    <div>
                        <h2>Tren Pendapatan</h2>
                        <p>Enam bulan terakhir</p>
                    </div>
                    <span class="admin-chart-key"><span aria-hidden="true"></span> Pembayaran berhasil</span>
                </div>

                @php
                    $rawMax = max(4, (int) $pendapatanMaksimum);
                    $stepCount = 4;
                    $rawStep = $rawMax / $stepCount;
                    $magnitude = 10 ** floor(log10($rawStep));
                    $normalized = $rawStep / $magnitude;
                    $niceFactor = $normalized <= 1 ? 1 : ($normalized <= 2 ? 2 : ($normalized <= 2.5 ? 2.5 : ($normalized <= 5 ? 5 : 10)));
                    $chartMax = max(4, (int) ($niceFactor * $magnitude * $stepCount));

                    $formatRupiah = static function (float $value): string {
                        if ($value >= 1_000_000_000) {
                            return 'Rp '.rtrim(rtrim(number_format($value / 1_000_000_000, 1, ',', '.'), '0'), ',').' M';
                        }
                        if ($value >= 1_000_000) {
                            return 'Rp '.rtrim(rtrim(number_format($value / 1_000_000, 1, ',', '.'), '0'), ',').' jt';
                        }
                        if ($value >= 1_000) {
                            return 'Rp '.rtrim(rtrim(number_format($value / 1_000, 1, ',', '.'), '0'), ',').' rb';
                        }

                        return 'Rp '.number_format($value, 0, ',', '.');
                    };

                    $ticks = collect(range(0, $stepCount))->map(fn (int $level): array => [
                        'top' => 100 - ($level * (100 / $stepCount)),
                        'value' => (int) round($chartMax * $level / $stepCount),
                    ])->all();

                    $count = count($statistikBulanan);
                    $points = [];
                    foreach ($statistikBulanan as $i => $item) {
                        $xPercent = $count > 1 ? ($i / ($count - 1)) * 100 : 50;
                        $yPercent = $chartMax > 0 ? ($item['pendapatan'] / $chartMax) * 100 : 0;
                        $points[] = [
                            'x' => round($xPercent, 3),
                            'y' => round(100 - $yPercent, 3),
                            'item' => $item,
                            'isLast' => $i === $count - 1,
                        ];
                    }
                    $linePoints = implode(' ', array_map(fn (array $point): string => "{$point['x']},{$point['y']}", $points));
                @endphp

                <figure class="admin-chart-figure" role="img" aria-label="Grafik tren pendapatan pembayaran berhasil selama enam bulan terakhir">
                    <div class="admin-chart">
                        <div class="admin-chart-yaxis" aria-hidden="true">
                            @foreach ($ticks as $tick)
                                <span style="top: {{ $tick['top'] }}%">{{ $formatRupiah($tick['value']) }}</span>
                            @endforeach
                        </div>

                        <div class="admin-chart-area">
                            <div class="admin-chart-gridlines" aria-hidden="true">
                                @foreach ($ticks as $tick)
                                    <span style="top: {{ $tick['top'] }}%"></span>
                                @endforeach
                            </div>

                            <svg class="admin-chart-line" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true" focusable="false">
                                <polyline points="{{ $linePoints }}" />
                            </svg>

                            @foreach ($points as $point)
                                <span class="admin-chart-dot{{ $point['isLast'] ? ' admin-chart-dot-last' : '' }}" style="left: {{ $point['x'] }}%; top: {{ $point['y'] }}%;" title="{{ $point['item']['label'] }}: Rp {{ number_format($point['item']['pendapatan'], 0, ',', '.') }}"></span>
                            @endforeach
                        </div>

                        <div class="admin-chart-xaxis" aria-hidden="true">
                            @foreach ($statistikBulanan as $i => $bulan)
                                <span style="left: {{ $points[$i]['x'] }}%">{{ $bulan['label'] }}</span>
                            @endforeach
                        </div>
                    </div>

                    <figcaption class="admin-chart-caption">Pendapatan dihitung dari transaksi yang statusnya berhasil di Midtrans.</figcaption>
                </figure>
            </section>
        </div>

        @if ($aktivitasAdmin->isNotEmpty())
            <section class="admin-panel reveal-on-scroll delay-3 mb-6" aria-label="Aktivitas pengelola">
                <div class="admin-panel-heading">
                    <div>
                        <h2>Aktivitas pengelola</h2>
                        <p>Perubahan terakhir pada akun admin</p>
                    </div>
                    @if (auth()->user()->isSuperadmin())
                        <a href="{{ route('admin.kelola-admin.index') }}" class="admin-panel-action">Kelola admin</a>
                    @endif
                </div>
                <x-admin-activity-list :activities="$aktivitasAdmin" />
            </section>
        @endif

        <section class="admin-quick-links reveal-on-scroll delay-3" aria-label="Aksi pengelolaan">
            <a href="{{ route('admin.tiket-paket.index') }}"><span class="admin-quick-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 8a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v2a2 2 0 0 0 0 4v2a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-2a2 2 0 0 0 0-4z"/><path d="M13 6v12"/></svg></span><span><strong>Kelola tiket</strong><small>{{ $totalTiket }} produk, {{ $tiketAktif }} aktif</small></span><b aria-hidden="true">→</b></a>
            <a href="{{ route('admin.diskon.index') }}"><span class="admin-quick-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="m19 5-14 14"/><circle cx="7.5" cy="7.5" r="2.5"/><circle cx="16.5" cy="16.5" r="2.5"/></svg></span><span><strong>Kelola diskon</strong><small>{{ $diskonAktif }} diskon aktif</small></span><b aria-hidden="true">→</b></a>
            <a href="{{ route('admin.tiket.validasi') }}"><span class="admin-quick-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l7 3v6c0 4-3 6.5-7 8-4-1.5-7-4-7-8V6z"/><path d="m9 12 2 2 4-4"/></svg></span><span><strong>Validasi tiket masuk</strong><small>Periksa kode dan tanggal kunjungan</small></span><b aria-hidden="true">→</b></a>
        </section>
    </section>
@endsection
