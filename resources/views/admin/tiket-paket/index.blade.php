@extends('layouts.admin-dashboard')

@section('title', 'Tiket & Paket - Admin')
@section('page-title', 'Tiket & Paket')
@section('page-description', 'Kelola tiket dan paket, harga, kuota, serta status produk.')
@section('page-action')
    <a href="{{ route('admin.tiket-paket.create') }}" class="admin-btn-primary admin-btn-sm">
        Tambah tiket/paket
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
    </a>
@endsection

@section('content')
    <section aria-label="Tiket & Paket">
        <div class="admin-panel">
            <div class="admin-panel-heading">
                <div>
                    <h2>Daftar Tiket & Paket</h2>
                    <p>{{ $tiketPaket->total() }} data produk</p>
                    <p class="mt-1 text-xs text-neutral-500">Angka terjual dan sisa dihitung untuk tanggal kunjungan hari ini ({{ today()->format('d M Y') }}).</p>
                </div>
            </div>
            <div class="admin-table-wrap" role="region" aria-label="Daftar tiket dan paket">
                <table class="admin-orders-table">
                    <thead>
                        <tr>
                            <th scope="col">Nama</th>
                            <th scope="col">Kategori</th>
                            <th scope="col" class="text-right">Harga</th>
                            <th scope="col" class="text-center">Kuota</th>
                            <th scope="col" class="text-center">Terjual</th>
                            <th scope="col" class="text-center">Sisa</th>
                            <th scope="col" class="text-center">Periode Penjualan</th>
                            <th scope="col" class="text-center">Status</th>
                            <th scope="col" class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tiketPaket as $tiket)
                            @php($info = $statistik[$tiket->id])
                            <tr>
                                <td>
                                    <span class="admin-order-name">{{ $tiket->nama }}</span>
                                </td>
                                <td>{{ \App\Models\TiketPaket::KATEGORI[$tiket->kategori] ?? $tiket->kategori }}</td>
                                <td class="text-right">Rp {{ number_format($tiket->harga, 0, ',', '.') }}</td>
                                <td class="text-center">{{ $tiket->kuota_harian }}</td>
                                <td class="text-center">{{ $info['terjual'] }}</td>
                                <td class="text-center">{{ $info['sisa'] }}</td>
                                <td class="text-center text-xs">
                                    @if ($tiket->tanggal_mulai_penjualan || $tiket->tanggal_berakhir_penjualan)
                                        {{ $tiket->tanggal_mulai_penjualan?->format('d M Y') ?? 'Sekarang' }}
                                        &ndash;
                                        {{ $tiket->tanggal_berakhir_penjualan?->format('d M Y') ?? 'Seterusnya' }}
                                    @else
                                        Tanpa batas
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $info['badge'] }}">
                                        {{ $info['label'] }}
                                    </span>
                                </td>
                                <td class="text-right">
                                    <div class="admin-table-actions">
                                    <a href="{{ route('admin.tiket-paket.edit', $tiket) }}" class="admin-table-action">
                                        Ubah
                                        <svg class="h-3.5 w-3.5 ml-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.tiket-paket.destroy', $tiket) }}" class="inline swal-confirm" data-confirm-message="Hapus paket wisata {{ $tiket->nama }}? Jika sudah pernah dipesan, sistem akan menonaktifkannya." data-confirm-btn="Ya, Hapus" data-confirm-danger="true">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="admin-table-action admin-table-action-danger">
                                            Hapus
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a2 2 0 012-2h4a2 2 0 012 2v2"/></svg>
                                        </button>
                                    </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="admin-empty-row">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="admin-table-footer">
                {{ $tiketPaket->links() }}
            </div>
        </div>
    </section>
@endsection
