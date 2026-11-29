@extends('layouts.admin-dashboard')

@section('title', 'Fasilitas - Admin')
@section('page-title', 'Fasilitas')
@section('page-description', 'Kelola daftar fasilitas yang bisa dipilih pada tiket dan paket.')
@section('page-action')
    <a href="{{ route('admin.fasilitas.create') }}" class="admin-heading-action">Tambah fasilitas</a>
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50 text-left text-gray-500">
                            <tr>
                                <th class="px-4 py-3 font-medium">Nama</th>
                                <th class="px-4 py-3 font-medium">Deskripsi</th>
                                <th class="px-4 py-3 font-medium">Dipakai pada paket</th>
                                <th class="px-4 py-3 font-medium text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($fasilitas as $item)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-gray-900">{{ $item->nama }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $item->deskripsi ?: '-' }}</td>
                                    <td class="px-4 py-3">
                                        <span class="rounded-full bg-juniper-50 text-juniper-700 px-2 py-1 text-xs">{{ $item->tiket_paket_count }} paket</span>
                                    </td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        <a href="{{ route('admin.fasilitas.edit', $item) }}" class="park-action-link text-juniper-700 hover:underline">Ubah</a>
                                        <form method="POST" action="{{ route('admin.fasilitas.destroy', $item) }}" class="inline swal-confirm" data-confirm-message="Hapus fasilitas {{ $item->nama }}? Tindakan ini tidak dapat dibatalkan." data-confirm-btn="Ya, Hapus" data-confirm-danger="true">
                                            @csrf
                                            @method('delete')
                                            <button type="submit" class="park-action-link ms-3 text-red-600 hover:underline">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-6 text-center text-gray-500">Belum ada data fasilitas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{ $fasilitas->links() }}
        </div>
    </div>
@endsection
