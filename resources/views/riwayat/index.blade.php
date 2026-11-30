<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-brand-black leading-tight">
            {{ __('Riwayat Pesanan') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('message'))
                <div class="rounded-md bg-brand-navy-50 border border-neutral-200 text-brand-navy-800 px-4 py-3 text-sm">
                    {{ session('message') }}
                </div>
            @endif

            @if (session('error'))
                <div class="rounded-md border border-status-error/20 bg-status-error/10 text-status-error px-4 py-3 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-brand-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-neutral-200 text-sm">
                        <thead class="bg-brand-navy-50 text-left text-neutral-500">
                            <tr>
                                <th class="px-4 py-3 font-medium">Kode</th>
                                <th class="px-4 py-3 font-medium">Paket</th>
                                <th class="px-4 py-3 font-medium">Tanggal Kunjungan</th>
                                <th class="px-4 py-3 font-medium">Jumlah</th>
                                <th class="px-4 py-3 font-medium">Total</th>
                                <th class="px-4 py-3 font-medium">Status</th>
                                <th class="px-4 py-3 font-medium text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-200">
                            @forelse ($pesanan as $item)
                                <tr>
                                    <td class="px-4 py-3 font-mono text-xs text-brand-navy-800">{{ $item->kode_pesanan }}</td>
                                    <td class="px-4 py-3 font-medium text-brand-black">{{ $item->tiketPaket->nama }}</td>
                                    <td class="px-4 py-3">{{ $item->tanggal_kunjungan->translatedFormat('d M Y') }}</td>
                                    <td class="px-4 py-3">{{ $item->jumlah_tiket }}</td>
                                    <td class="px-4 py-3">Rp {{ number_format($item->total_bayar, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3"><x-status-badge :status="$item->status" /></td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        <a href="{{ route('riwayat.show', $item) }}" class="park-action-link text-brand-navy hover:underline hover:text-brand-gold">Detail</a>
                                        @if ($item->status === \App\Models\Pesanan::STATUS_MENUNGGU_PEMBAYARAN)
                                            <a href="{{ route('pembayaran.show', $item) }}" class="park-action-link ms-3 text-brand-navy font-medium hover:underline hover:text-brand-gold">Bayar</a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-6 text-center text-neutral-500">Belum ada pesanan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{ $pesanan->links() }}
        </div>
    </div>
</x-app-layout>
