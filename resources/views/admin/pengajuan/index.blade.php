@extends('layouts.admin-dashboard')

@section('title', 'Pengajuan Rombongan - Admin')
@section('page-title', 'Pengajuan Rombongan')
@section('page-description', 'Tinjau data sekolah dan daftar peserta sebelum memutuskan pengajuan.')

@section('content')
    <section aria-label="Pengajuan rombongan">
        <div class="admin-panel">
            <div class="admin-panel-heading">
                <div>
                    <h2>Pengajuan rombongan</h2>
                    <p>Tinjau data sekolah dan daftar peserta sebelum memutuskan pengajuan.</p>
                </div>
            </div>
            <div class="admin-table-wrap" role="region" aria-label="Daftar pengajuan rombongan">
                <table class="admin-orders-table">
                    <thead>
                        <tr>
                            <th scope="col">Sekolah</th>
                            <th scope="col">Penanggung jawab</th>
                            <th scope="col">Paket dan tanggal</th>
                            <th scope="col" class="text-center">Peserta</th>
                            <th scope="col" class="text-center">Diajukan</th>
                            <th scope="col" class="text-right"><span class="sr-only">Aksi</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pengajuan as $item)
                            <tr>
                                <td>
                                    <span class="admin-order-name">{{ $item->nama_sekolah }}</span>
                                </td>
                                <td>
                                    <div class="admin-order-name">{{ $item->penanggung_jawab }}</div>
                                    <div class="admin-order-code">{{ $item->no_hp }}</div>
                                </td>
                                <td>
                                    <div class="admin-order-name">{{ $item->pesanan->tiketPaket->nama }}</div>
                                    <div class="admin-order-code">{{ $item->pesanan->tanggal_kunjungan->format('d M Y') }}</div>
                                </td>
                                <td class="text-center">{{ $item->pesanan->jumlah_tiket }} orang</td>
                                <td class="text-center">{{ $item->created_at->format('d M Y') }}</td>
                                <td class="text-right">
                                    <div class="admin-table-actions">
                                        <a href="{{ route('admin.pesanan.show', $item->pesanan) }}" class="admin-table-action">
                                            Tinjau
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="admin-empty-row">Tidak ada pengajuan yang menunggu tinjauan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="admin-table-footer">
                {{ $pengajuan->links() }}
            </div>
        </div>
    </section>
@endsection
