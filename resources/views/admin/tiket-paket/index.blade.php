@extends('layouts.admin-dashboard')

@section('title', 'Tiket & Paket - Admin')
@section('page-title', 'Tiket & Paket')
@section('page-description', 'Kelola tiket dan paket, harga, kuota, serta status produk.')
@section('page-action')
    <a href="{{ route('admin.tiket-paket.create') }}" class="admin-heading-action">Tambah tiket/paket</a>
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-park-200 text-sm">
                        <thead class="bg-park-50 text-left text-ink-500">
                            <tr>
                                <th class="px-4 py-3 font-medium">Nama</th>
                                <th class="px-4 py-3 font-medium">Kategori</th>
                                <th class="px-4 py-3 font-medium">Harga</th>
                                <th class="px-4 py-3 font-medium">Kuota Harian</th>
                                <th class="px-4 py-3 font-medium">Status</th>
                                <th class="px-4 py-3 font-medium text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-park-200">
                            @forelse ($tiketPaket as $tiket)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-ink-900">{{ $tiket->nama }}</td>
                                    <td class="px-4 py-3">{{ \App\Models\TiketPaket::KATEGORI[$tiket->kategori] ?? $tiket->kategori }}</td>
                                    <td class="px-4 py-3">Rp {{ number_format($tiket->harga, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3">{{ $tiket->kuota_harian }}</td>
                                    <td class="px-4 py-3">
                                        @if ($tiket->status_aktif)
                                            <span class="rounded-full bg-park-50 text-park-700 px-2 py-1 text-xs">Aktif</span>
                                        @else
                                            <span class="rounded-full bg-ink-100 text-ink-500 px-2 py-1 text-xs">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        <a href="{{ route('admin.tiket-paket.edit', $tiket) }}" class="park-action-link text-park-700 hover:underline">Ubah</a>
                                        <form method="POST" action="{{ route('admin.tiket-paket.destroy', $tiket) }}" class="inline swal-confirm" data-confirm-message="Hapus paket wisata {{ $tiket->nama }}? Jika sudah pernah dipesan, sistem akan menonaktifkannya." data-confirm-btn="Ya, Hapus" data-confirm-danger="true">
                                            @csrf
                                            @method('delete')
                                            <button type="submit" class="park-action-link ms-3 text-red-600 hover:underline">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-6 text-center text-ink-500">Belum ada data.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{ $tiketPaket->links() }}
        </div>
    </div>
@endsection
