@extends('layouts.admin-dashboard')

@section('title', 'Pesanan & Pembayaran - Admin')
@section('page-title', 'Pesanan & Pembayaran')
@section('page-description', 'Telusuri pesanan pengunjung dan status transaksinya.')
@section('page-action')
    <a href="{{ route('admin.laporan.excel', request()->query()) }}" class="admin-btn-outline">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        Export Excel
    </a>
    <a href="{{ route('admin.laporan.pdf', request()->query()) }}" class="admin-btn-outline">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/><path d="M12 11v6m0 0l-2.5-2.5M12 17l2.5-2.5"/></svg>
        Export PDF
    </a>
@endsection

@section('content')
    <section aria-label="Pesanan">
        <form method="GET" action="{{ route('admin.pesanan.index') }}" class="admin-filter-panel">
            <div class="admin-filter-grid">
                <div class="admin-filter-field">
                    <label for="tanggal" class="admin-filter-label">Tanggal kunjungan</label>
                    <input type="date" name="tanggal" id="tanggal" value="{{ request('tanggal') }}" class="admin-filter-input">
                </div>
                <div class="admin-filter-field">
                    <label for="status" class="admin-filter-label">Status</label>
                    <select name="status" id="status" class="admin-filter-input">
                        <option value="">Semua</option>
                        @foreach ($status as $key => $label)
                            <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="admin-filter-field">
                    <label for="kategori" class="admin-filter-label">Kategori</label>
                    <select name="kategori" id="kategori" class="admin-filter-input">
                        <option value="">Semua</option>
                        @foreach ($kategori as $key => $label)
                            <option value="{{ $key }}" @selected(request('kategori') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="admin-filter-actions">
                <button type="submit" class="admin-btn-primary admin-btn-sm">Filter</button>
                <a href="{{ route('admin.pesanan.index') }}" class="admin-btn-outline admin-btn-sm">Reset</a>
            </div>
        </form>

        <div class="admin-panel">
            <div class="admin-panel-heading">
                <div>
                    <h2>Daftar pesanan</h2>
                    <p>{{ $pesanan->total() }} data pesanan</p>
                </div>
            </div>
            <div class="admin-table-wrap" role="region" aria-label="Daftar pesanan">
                <table class="admin-orders-table">
                    <thead>
                        <tr>
                            <th scope="col">Kode</th>
                            <th scope="col">Pemesan</th>
                            <th scope="col">Paket</th>
                            <th scope="col">Kategori</th>
                            <th scope="col">Distribusi</th>
                            <th scope="col">Tanggal</th>
                            <th scope="col" class="text-center">Jumlah</th>
                            <th scope="col" class="text-right">Total</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pesanan as $item)
                            <tr>
                                <td>
                                    <span class="admin-order-code">{{ $item->kode_pesanan }}</span>
                                </td>
                                <td>
                                    <span class="admin-order-name">{{ $item->user->nama }}</span>
                                    <span class="admin-order-code">{{ $item->user->email }}</span>
                                </td>
                                <td>{{ $item->tiketPaket->nama }}</td>
                                <td>{{ \App\Models\TiketPaket::KATEGORI[$item->kategori] ?? $item->kategori }}</td>
                                <td>{{ $item->kategori === \App\Models\TiketPaket::KATEGORI_UMUM ? $item->labelDistribusi() : '-' }}</td>
                                <td>{{ $item->tanggal_kunjungan->format('d M Y') }}</td>
                                <td class="text-center">{{ $item->jumlah_tiket }}</td>
                                <td class="text-right">Rp {{ number_format($item->total_bayar, 0, ',', '.') }}</td>
                                <td><x-status-badge :status="$item->status" /></td>
                                <td class="text-right">
                                    <div class="admin-table-actions">
                                        <a href="{{ route('admin.pesanan.show', $item) }}" class="admin-table-action">
                                            Detail
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="10" class="admin-empty-row">Belum ada pesanan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="admin-table-footer">
                {{ $pesanan->links() }}
            </div>
        </div>
    </section>
@endsection
