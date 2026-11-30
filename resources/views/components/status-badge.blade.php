@props(['status'])

@php
    $map = [
        'menunggu_persetujuan' => ['Menunggu Persetujuan', 'bg-park-50 text-park-700 ring-park-200'],
        'disetujui' => ['Disetujui', 'bg-parkGreen-50 text-parkGreen-700 ring-parkGreen-200'],
        'menunggu_pembayaran' => ['Menunggu Pembayaran', 'bg-park-50 text-park-700 ring-park-200'],
        'lunas' => ['Lunas', 'bg-parkGreen-50 text-parkGreen-700 ring-parkGreen-200'],
        'ditolak' => ['Ditolak', 'bg-red-50 text-red-700 ring-red-200'],
        'kedaluwarsa' => ['Kedaluwarsa', 'bg-ink-100 text-ink-500 ring-ink-300'],
        'pending' => ['Pending', 'bg-park-50 text-park-700 ring-park-200'],
        'berhasil' => ['Berhasil', 'bg-parkGreen-50 text-parkGreen-700 ring-parkGreen-200'],
        'gagal' => ['Gagal', 'bg-red-50 text-red-700 ring-red-200'],
        'aktif' => ['Aktif', 'bg-parkGreen-50 text-parkGreen-700 ring-parkGreen-200'],
        'dipakai' => ['Dipakai', 'bg-ink-100 text-ink-500 ring-ink-300'],
    ];

    [$label, $class] = $map[$status] ?? [ucfirst(str_replace('_', ' ', $status)), 'bg-ink-100 text-ink-500 ring-ink-300'];
@endphp

<span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $class }}">{{ $label }}</span>
