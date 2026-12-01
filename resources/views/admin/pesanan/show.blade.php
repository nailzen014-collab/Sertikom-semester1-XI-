@extends('layouts.admin-dashboard')

@section('title', 'Detail Pesanan - Admin')
@section('page-title', 'Detail Pesanan')
@section('page-description', 'Rincian pesanan, pengajuan, pembayaran, dan tiket.')
@section('page-action')
    <a href="{{ route('admin.pesanan.index') }}" class="admin-btn-outline admin-btn-sm">
        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
        Daftar pesanan
    </a>
@endsection

@section('content')
    <section aria-label="Detail pesanan">
        <div class="admin-panel">
            <div class="admin-panel-heading">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <p class="font-mono text-xs text-neutral-500">{{ $pesanan->kode_pesanan }}</p>
                        <h3 class="mt-1 text-xl font-bold text-brand-navy-800">{{ $pesanan->tiketPaket->nama }}</h3>
                    </div>
                    <x-status-badge :status="$pesanan->status" />
                </div>
            </div>

            <dl class="mt-6 grid gap-4 sm:grid-cols-2 text-sm">
                <div>
                    <dt class="text-neutral-500">Pemesan</dt>
                    <dd class="font-medium text-brand-black">{{ $pesanan->user->nama }} ({{ $pesanan->user->email }})</dd>
                </div>
                <div>
                    <dt class="text-neutral-500">No. HP</dt>
                    <dd class="font-medium text-brand-black">{{ $pesanan->user->no_hp ?: '-' }}</dd>
                </div>
                <div>
                    <dt class="text-neutral-500">Kategori</dt>
                    <dd class="font-medium text-brand-black">{{ \App\Models\TiketPaket::KATEGORI[$pesanan->kategori] ?? $pesanan->kategori }}</dd>
                </div>
                <div>
                    <dt class="text-neutral-500">Tanggal kunjungan</dt>
                    <dd class="font-medium text-brand-black">{{ $pesanan->tanggal_kunjungan->format('d M Y') }}</dd>
                </div>
                <div>
                    <dt class="text-neutral-500">Jumlah tiket</dt>
                    <dd class="font-medium text-brand-black">{{ $pesanan->jumlah_tiket }}</dd>
                </div>
                @if ($pesanan->kategori === \App\Models\TiketPaket::KATEGORI_UMUM)
                    <div>
                        <dt class="text-neutral-500">Distribusi token</dt>
                        <dd class="font-medium text-brand-black">{{ $pesanan->labelDistribusi() }}</dd>
                    </div>
                    <div>
                        <dt class="text-neutral-500">Identitas pengunjung</dt>
                        <dd class="font-medium text-brand-black">{{ $pesanan->labelIdentitas() }}</dd>
                    </div>
                @endif
                <div>
                    <dt class="text-neutral-500">Harga satuan</dt>
                    <dd class="font-medium text-brand-black">Rp {{ number_format($pesanan->harga_satuan, 0, ',', '.') }}</dd>
                </div>
                <div>
                    <dt class="text-neutral-500">Potongan diskon</dt>
                    <dd class="font-medium text-brand-black">
                        Rp {{ number_format($pesanan->potongan_diskon, 0, ',', '.') }}
                        @if ($pesanan->diskon)
                            <span class="text-neutral-500">({{ $pesanan->diskon->nama }})</span>
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-neutral-500">Total bayar</dt>
                    <dd class="font-bold text-brand-navy-800">Rp {{ number_format($pesanan->total_bayar, 0, ',', '.') }}</dd>
                </div>
            </dl>
        </div>

        @if ($pesanan->pengajuanRombongan)
            <div class="admin-panel mt-6">
                <div class="admin-panel-heading">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h3 class="font-semibold text-brand-navy-800">Pengajuan sekolah</h3>
                            <p class="mt-1 text-sm text-neutral-500">Status: {{ ucfirst($pesanan->pengajuanRombongan->status) }}</p>
                        </div>
                        <p class="text-sm text-neutral-500">
                            Tampilan e-ticket:
                            {{ $pesanan->pengajuanRombongan->mode_tiket === \App\Models\PengajuanRombongan::MODE_PER_ROMBONGAN ? 'Satu untuk seluruh rombongan' : 'Satu per peserta' }}
                        </p>
                    </div>
                </div>

                <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-3">
                    <div><dt class="text-neutral-500">Nama sekolah</dt><dd class="font-medium text-brand-black">{{ $pesanan->pengajuanRombongan->nama_sekolah }}</dd></div>
                    <div><dt class="text-neutral-500">Penanggung jawab</dt><dd class="font-medium text-brand-black">{{ $pesanan->pengajuanRombongan->penanggung_jawab }}</dd></div>
                    <div><dt class="text-neutral-500">Kontak</dt><dd class="font-medium text-brand-black">{{ $pesanan->pengajuanRombongan->no_hp }}</dd></div>
                </dl>

                @if ($pesanan->pengajuanRombongan->catatan_admin)
                    <div class="mt-5 rounded-md border border-status-error/20 bg-status-error/10 p-4 text-sm text-status-error">
                        <p class="font-semibold">Alasan penolakan</p>
                        <p class="mt-1">{{ $pesanan->pengajuanRombongan->catatan_admin }}</p>
                    </div>
                @endif

                <div class="mt-5">
                    <h4 class="text-sm font-semibold text-brand-navy-800">Daftar peserta ({{ $pesanan->pesertaRombongan->count() }})</h4>
                    @php
                        $participantsData = $pesanan->pesertaRombongan->map(function ($p) {
                            return ['id' => $p->id, 'nama' => $p->nama, 'kelas' => $p->kelas];
                        })->values()->all();
                    @endphp
                    <div id="admin-participants-data" data-participants="{{ json_encode($participantsData) }}" class="hidden"></div>
                    <div x-data="participantList({
                        participants: JSON.parse(document.getElementById('admin-participants-data').dataset.participants),
                        perPage: 10
                    })">
                        <template x-if="participants.length > perPage">
                            <div class="mb-4 flex items-center justify-between">
                                <p class="text-sm text-neutral-500">
                                    Menampilkan <span x-text="((currentPage - 1) * perPage) + 1"></span> -
                                    <span x-text="Math.min(currentPage * perPage, participants.length)"></span>
                                    dari <span x-text="participants.length"></span> peserta
                                </p>
                                <div class="flex items-center gap-2">
                                    <button type="button" @click="currentPage--" :disabled="currentPage === 1" class="px-3 py-1.5 text-sm border border-neutral-300 rounded-lg disabled:opacity-50 disabled:cursor-not-allowed hover:bg-brand-navy-50">Sebelumnya</button>
                                    <span class="text-sm font-medium" x-text="currentPage + ' / ' + totalPages"></span>
                                    <button type="button" @click="currentPage++" :disabled="currentPage === totalPages" class="px-3 py-1.5 text-sm border border-neutral-300 rounded-lg disabled:opacity-50 disabled:cursor-not-allowed hover:bg-brand-navy-50">Selanjutnya</button>
                                </div>
                            </div>
                        </template>
                        <ol class="grid gap-2 text-sm sm:grid-cols-2">
                            <template x-for="(peserta, idx) in visibleParticipants" :key="peserta.id">
                                <li class="rounded-md bg-brand-navy-50 px-3 py-2">
                                    <span x-text="peserta.nama"></span>
                                    <template x-if="peserta.kelas">
                                        <span class="text-neutral-500"> · <span x-text="peserta.kelas"></span></span>
                                    </template>
                                </li>
                            </template>
                        </ol>
                        <template x-if="participants.length > perPage">
                            <div class="mt-4 flex items-center justify-between">
                                <p class="text-sm text-neutral-500">
                                    Menampilkan <span x-text="((currentPage - 1) * perPage) + 1"></span> -
                                    <span x-text="Math.min(currentPage * perPage, participants.length)"></span>
                                    dari <span x-text="participants.length"></span> peserta
                                </p>
                                <div class="flex items-center gap-2">
                                    <button type="button" @click="currentPage--" :disabled="currentPage === 1" class="px-3 py-1.5 text-sm border border-neutral-300 rounded-lg disabled:opacity-50 disabled:cursor-not-allowed hover:bg-brand-navy-50">Sebelumnya</button>
                                    <span class="text-sm font-medium" x-text="currentPage + ' / ' + totalPages"></span>
                                    <button type="button" @click="currentPage++" :disabled="currentPage === totalPages" class="px-3 py-1.5 text-sm border border-neutral-300 rounded-lg disabled:opacity-50 disabled:cursor-not-allowed hover:bg-brand-navy-50">Selanjutnya</button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                @if ($pesanan->status === \App\Models\Pesanan::STATUS_MENUNGGU_PERSETUJUAN)
                    <div class="mt-6 grid gap-6 border-t border-neutral-200 pt-5 md:grid-cols-2">
                        <form method="POST" action="{{ route('admin.pengajuan.approve', $pesanan) }}" class="swal-confirm" data-confirm-message="Setujui pengajuan rombongan sekolah {{ $pesanan->pengajuanRombongan->nama_sekolah }}? Pembayaran akan terbuka bagi guru/penanggung jawab." data-confirm-btn="Ya, Setujui">
                            @csrf
                            <button type="submit" class="w-full rounded-md bg-brand-gold-600 px-4 py-2.5 font-semibold text-brand-navy opacity-hover-90">Setujui pengajuan</button>
                        </form>
                        <form method="POST" action="{{ route('admin.pengajuan.reject', $pesanan) }}" class="space-y-3 swal-confirm" data-confirm-message="Tolak pengajuan rombongan sekolah ini beserta alasan yang Anda isi?" data-confirm-btn="Ya, Tolak" data-confirm-danger="true">
                            @csrf
                            <div>
                                <label for="catatan_admin" class="block text-sm font-medium text-brand-navy-800">Alasan penolakan</label>
                                <textarea id="catatan_admin" name="catatan_admin" rows="3" required maxlength="2000" class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-brand-gold-600 focus:ring-brand-gold-600/20">{{ old('catatan_admin') }}</textarea>
                            </div>
                            <button type="submit" class="w-full rounded-md border border-neutral-300 bg-brand-navy-50 px-4 py-2.5 font-semibold text-brand-navy hover:bg-neutral-100">Tolak pengajuan</button>
                        </form>
                    </div>
                @endif
            </div>
        @endif

        <div class="admin-panel mt-6">
            <div class="admin-panel-heading">
                <div>
                    <h3 class="font-semibold text-brand-navy-800">Pembayaran</h3>
                </div>
            </div>
            @if ($pesanan->pembayaran->isEmpty())
                <p class="mt-2 text-sm text-neutral-500">Belum ada data pembayaran.</p>
            @else
                <ul class="mt-3 space-y-2 text-sm">
                    @foreach ($pesanan->pembayaran as $bayar)
                        <li class="flex flex-wrap items-center justify-between gap-3 border-b border-neutral-200 pb-2">
                            <span class="font-mono text-xs text-brand-navy-800">{{ $bayar->order_id_gateway }}</span>
                            <span>{{ $bayar->metode ?: '-' }}</span>
                            <span>Rp {{ number_format($bayar->jumlah, 0, ',', '.') }}</span>
                            <x-status-badge :status="$bayar->status" />
                            <span class="text-neutral-500">{{ $bayar->dibayar_pada?->format('d M Y H:i') ?? '-' }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="admin-panel mt-6">
            <div class="admin-panel-heading">
                <div>
                    <h3 class="font-semibold text-brand-navy-800">Tiket</h3>
                </div>
            </div>
            @if ($pesanan->tiket->isEmpty())
                <p class="mt-2 text-sm text-neutral-500">E-ticket belum terbit.</p>
            @elseif ($pesanan->tokenTiket->isNotEmpty())
                <div class="mt-3 space-y-3">
                    @foreach ($pesanan->tokenTiket as $token)
                        <div class="rounded-md border border-neutral-200 p-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="break-all font-mono text-sm font-semibold text-brand-navy-800">{{ $token->kode_token }}</span>
                                <div class="flex flex-wrap items-center gap-2">
                                    <x-status-badge :status="$token->status" />
                                    <span class="text-xs text-neutral-500">{{ $token->terpakai }}/{{ $token->kuota }} tiket dipakai</span>
                                </div>
                            </div>
                            <ul class="mt-2 divide-y divide-neutral-200 text-sm">
                                @foreach ($pesanan->tiket->where('token_id', $token->id) as $ticket)
                                    <li class="flex flex-wrap items-center justify-between gap-2 py-1.5">
                                        <span>{{ $ticket->nama_pengunjung ?? '-' }}</span>
                                        <div class="flex items-center gap-2">
                                            <span class="break-all font-mono text-xs text-neutral-500">{{ $ticket->kode_tiket }}</span>
                                            <x-status-badge :status="$ticket->status" />
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach

                    @php($tiketTanpaToken = $pesanan->tiket->whereNull('token_id'))
                    @if ($tiketTanpaToken->isNotEmpty())
                        <div class="flex flex-wrap gap-2">
                            @foreach ($tiketTanpaToken as $item)
                                <span class="inline-flex items-center gap-2 rounded-md border border-neutral-200 px-3 py-1.5 text-sm">
                                    <span class="font-mono text-brand-navy-800">{{ $item->kode_tiket }}</span>
                                    <x-status-badge :status="$item->status" />
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>
            @else
                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach ($pesanan->tiket as $item)
                        <span class="inline-flex items-center gap-2 rounded-md border border-neutral-200 px-3 py-1.5 text-sm">
                            <span class="font-mono text-brand-navy-800">{{ $item->kode_tiket }}</span>
                            <x-status-badge :status="$item->status" />
                        </span>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
