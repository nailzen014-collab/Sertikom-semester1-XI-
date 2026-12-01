@extends('layouts.admin-dashboard')

@section('title', 'Fasilitas - Admin')
@section('page-title', 'Fasilitas')
@section('page-description', 'Kelola daftar fasilitas yang bisa dipilih pada tiket dan paket.')
@section('page-action')
    <a href="{{ route('admin.fasilitas.create') }}" class="admin-btn-primary admin-btn-sm">
        Tambah fasilitas
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
    </a>
@endsection

@section('content')
    <section aria-label="Fasilitas">
        <div class="admin-panel">
            <div class="admin-panel-heading">
                <div>
                    <h2>Daftar Fasilitas</h2>
                    <p>{{ $fasilitas->total() }} data fasilitas</p>
                </div>
            </div>
            <div class="admin-table-wrap" role="region" aria-label="Daftar fasilitas">
                <table class="admin-orders-table">
                    <thead>
                        <tr>
                            <th scope="col">Nama</th>
                            <th scope="col">Deskripsi</th>
                            <th scope="col" class="text-center">Digunakan pada paket</th>
                            <th scope="col" class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($fasilitas as $item)
                            <tr>
                                <td>
                                    <span class="admin-order-name">{{ $item->nama }}</span>
                                </td>
                                <td>{{ $item->deskripsi ?: '-' }}</td>
                                <td class="text-center">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-brand-navy-50 text-brand-navy text-xs font-semibold border border-brand-navy/20">
                                        {{ $item->tiket_paket_count }} paket
                                    </span>
                                </td>
                                <td class="text-right">
                                    <div class="admin-table-actions">
                                    <a href="{{ route('admin.fasilitas.edit', $item) }}" class="admin-table-action">
                                        Ubah
                                        <svg class="h-3.5 w-3.5 ml-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.fasilitas.destroy', $item) }}" class="inline swal-confirm" data-confirm-message="Hapus fasilitas {{ $item->nama }}? Tindakan ini tidak dapat dibatalkan." data-confirm-btn="Ya, Hapus" data-confirm-danger="true">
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
                            <tr><td colspan="4" class="admin-empty-row">Belum ada data fasilitas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="admin-table-footer">
                {{ $fasilitas->links() }}
            </div>
        </div>
    </section>
@endsection
