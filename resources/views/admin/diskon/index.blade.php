@extends('layouts.admin-dashboard')

@section('title', 'Diskon - Admin')
@section('page-title', 'Diskon')
@section('page-description', 'Kelola promo per paket tiket dan masa berlaku.')
@section('page-action')
    <a href="{{ route('admin.diskon.create') }}" class="admin-btn-primary admin-btn-sm">
        Tambah diskon
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
    </a>
@endsection

@section('content')
    <section aria-label="Diskon">
        <div class="admin-panel">
            <div class="admin-panel-heading">
                <div>
                    <h2>Kalender Masa Berlaku Diskon</h2>
                    <p>Visualisasi tanggal aktif diskon umum dan rombongan (otomatis berlaku sesuai tanggal kunjungan).</p>
                </div>
                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs">
                    <span class="inline-flex items-center gap-1.5"><span class="h-3 w-3 rounded-full bg-brand-gold-600"></span> Diskon Umum</span>
                    <span class="inline-flex items-center gap-1.5"><span class="h-3 w-3 rounded-full bg-brand-navy"></span> Diskon Rombongan</span>
                </div>
            </div>

            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3 mb-6">
                @forelse ($diskon as $item)
                    <div class="rounded-lg border p-4 {{ $item->status_aktif ? 'border-neutral-300 bg-brand-navy-50' : 'border-neutral-300 bg-brand-navy-50/50 opacity-70' }}">
                        <div class="flex items-start justify-between gap-2 mb-3">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium {{ ($item->tiketPaket->kategori ?? 'umum') === 'umum' ? 'bg-brand-navy-50 text-brand-navy' : 'bg-brand-gray-100 text-brand-black' }}">
                                {{ $item->tiketPaket->nama ?? 'Paket dihapus' }}
                            </span>
                            <span class="text-xs font-semibold {{ $item->status_aktif ? 'text-brand-navy' : 'text-neutral-500' }}">
                                {{ $item->status_aktif ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                        <h3 class="text-sm font-bold text-brand-black">{{ $item->nama }}</h3>
                        <p class="text-xs font-semibold text-brand-navy mt-1">
                            Potongan: {{ $item->tipe === 'persen' ? $item->nilai.'%' : 'Rp '.number_format($item->nilai, 0, ',', '.') }}
                        </p>
                        <div class="mt-3 pt-2 border-t border-neutral-300/60 flex items-center justify-between text-xs text-neutral-500">
                            <span>Mulai: <strong class="text-brand-black">{{ $item->tanggal_mulai?->format('d M Y') }}</strong></span>
                            <span>Sampai: <strong class="text-brand-black">{{ $item->tanggal_selesai?->format('d M Y') }}</strong></span>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-neutral-500 col-span-3 py-8 text-center">Belum ada promo diskon yang dijadwalkan.</p>
                @endforelse
            </div>
        </div>

        <div class="admin-panel mt-6">
            <div class="admin-panel-heading">
                <div>
                    <h2>Daftar Diskon</h2>
                    <p>{{ $diskon->total() }} data diskon</p>
                </div>
            </div>
            <div class="admin-table-wrap" role="region" aria-label="Daftar diskon">
                <table class="admin-orders-table">
                    <thead>
                        <tr>
                            <th scope="col">Nama</th>
                            <th scope="col">Paket</th>
                            <th scope="col">Tipe</th>
                            <th scope="col" class="text-right">Nilai</th>
                            <th scope="col" class="text-center">Periode</th>
                            <th scope="col" class="text-center">Status</th>
                            <th scope="col" class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($diskon as $item)
                            <tr>
                                <td>
                                    <span class="admin-order-name">{{ $item->nama }}</span>
                                </td>
                                <td>{{ $item->tiketPaket->nama ?? '-' }}</td>
                                <td>{{ \App\Models\Diskon::TIPE[$item->tipe] ?? $item->tipe }}</td>
                                <td class="text-right">
                                    @if ($item->tipe === \App\Models\Diskon::TIPE_PERSEN)
                                        {{ $item->nilai }}%
                                    @else
                                        Rp {{ number_format($item->nilai, 0, ',', '.') }}
                                    @endif
                                </td>
                                <td class="text-center whitespace-nowrap">
                                    {{ $item->tanggal_mulai?->format('d/m/Y') }} – {{ $item->tanggal_selesai?->format('d/m/Y') }}
                                </td>
                                <td class="text-center">
                                    @if ($item->status_aktif)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-brand-navy-50 text-brand-navy text-xs font-semibold border border-brand-navy/20">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-brand-gray-100 text-neutral-500 text-xs font-semibold border border-neutral-300/50">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    <div class="admin-table-actions">
                                    <a href="{{ route('admin.diskon.edit', $item) }}" class="admin-table-action">
                                        Ubah
                                        <svg class="h-3.5 w-3.5 ml-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.diskon.destroy', $item) }}" class="inline swal-confirm" data-confirm-message="Hapus promo diskon {{ $item->nama }}? Tindakan ini tidak dapat dibatalkan." data-confirm-btn="Ya, Hapus" data-confirm-danger="true">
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
                            <tr><td colspan="7" class="admin-empty-row">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="admin-table-footer">
                {{ $diskon->links() }}
            </div>
        </div>
    </section>
@endsection
