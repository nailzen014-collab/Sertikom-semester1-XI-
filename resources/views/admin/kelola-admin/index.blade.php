@extends('layouts.admin-dashboard')

@section('title', 'Kelola Admin - Admin')
@section('page-title', 'Kelola Admin')
@section('page-description', 'Tambahkan, ubah, atau hapus akun admin biasa.')
@section('page-action')
    <a href="{{ route('admin.kelola-admin.create') }}" class="admin-btn-primary admin-btn-sm">
        Tambah admin
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
    </a>
@endsection

@section('content')
    <section aria-label="Kelola Admin">
        <div class="admin-panel">
            <div class="admin-panel-heading">
                <div>
                    <h2>Akun Admin</h2>
                    <p>{{ $admin->total() }} akun admin biasa</p>
                </div>
            </div>
            <div class="admin-table-wrap" role="region" aria-label="Daftar akun admin">
                <table class="admin-orders-table">
                    <thead>
                        <tr>
                            <th scope="col">Nama</th>
                            <th scope="col">Email</th>
                            <th scope="col">No. HP</th>
                            <th scope="col" class="text-center">Peran</th>
                            <th scope="col" class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($admin as $item)
                            <tr>
                                <td>
                                    <span class="admin-order-name">{{ $item->nama }}</span>
                                </td>
                                <td>{{ $item->email }}</td>
                                <td>{{ $item->no_hp ?: '-' }}</td>
                                <td class="text-center">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-brand-navy-50 text-brand-navy text-xs font-semibold border border-brand-navy/20">
                                        {{ $item->labelRole() }}
                                    </span>
                                </td>
                                <td class="text-right">
                                    <div class="admin-table-actions">
                                    <a href="{{ route('admin.kelola-admin.edit', $item) }}" class="admin-table-action">
                                        Ubah
                                        <svg class="h-3.5 w-3.5 ml-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.kelola-admin.destroy', $item) }}" class="inline swal-confirm" data-confirm-message="Hapus akun admin {{ $item->nama }}? Tindakan ini tidak dapat dibatalkan." data-confirm-btn="Ya, Hapus" data-confirm-danger="true">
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
                            <tr><td colspan="5" class="admin-empty-row">Belum ada akun admin biasa.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="admin-table-footer">
                {{ $admin->links() }}
            </div>
        </div>

        <div class="admin-panel mt-6">
            <div class="admin-panel-heading">
                <div>
                    <h2>Riwayat Pengelolaan Admin</h2>
                    <p>Badge menunjukkan siapa yang menambah, mengubah, atau menghapus akun admin.</p>
                </div>
            </div>
            <x-admin-activity-list :activities="$aktivitas" />
        </div>
    </section>
@endsection
