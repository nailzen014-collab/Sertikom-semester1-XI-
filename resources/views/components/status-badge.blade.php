@props(['status'])

@php
    $map = [
        'menunggu_persetujuan' => ['Menunggu Persetujuan', 'bg-brand-gold-50 text-brand-navy-700 ring-brand-gold-200'],
        'disetujui' => ['Disetujui', 'bg-green-50 text-green-700 ring-green-200'],
        'menunggu_pembayaran' => ['Menunggu Pembayaran', 'bg-brand-gold-50 text-brand-navy-700 ring-brand-gold-200'],
        'lunas' => ['Lunas', 'bg-green-50 text-green-700 ring-green-200'],
        'ditolak' => ['Ditolak', 'bg-red-50 text-red-700 ring-red-200'],
        'kedaluwarsa' => ['Kedaluwarsa', 'bg-brand-gray-100 text-brand-gray-500 ring-brand-gray-300'],
        'pending' => ['Pending', 'bg-brand-gold-50 text-brand-navy-700 ring-brand-gold-200'],
        'berhasil' => ['Berhasil', 'bg-green-50 text-green-700 ring-green-200'],
        'gagal' => ['Gagal', 'bg-red-50 text-red-700 ring-red-200'],
        'aktif' => ['Aktif', 'bg-green-50 text-green-700 ring-green-200'],
        'dipakai' => ['Dipakai', 'bg-brand-gray-100 text-brand-gray-500 ring-brand-gray-300'],
        'habis' => ['Habis', 'bg-brand-gray-100 text-brand-gray-500 ring-brand-gray-300'],
    ];

    [$label, $class] = $map[$status] ?? [ucfirst(str_replace('_', ' ', $status)), 'bg-brand-gray-100 text-brand-gray-500 ring-brand-gray-300'];
@endphp

<span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset whitespace-nowrap {{ $class }}">{{ $label }}</span>
