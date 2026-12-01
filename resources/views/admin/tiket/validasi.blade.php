@extends('layouts.admin-dashboard')

@section('title', 'Validasi E-Ticket - Admin')
@section('page-title', 'Validasi E-Ticket')
@section('page-description', 'Pindai QR atau masukkan kode token/tiket untuk memvalidasi kunjungan.')

@section('content')
    <section aria-label="Validasi tiket">
        <div class="admin-panel max-w-xl mx-auto">
            <div class="admin-panel-heading">
                <div>
                    <h2>Cari token atau tiket</h2>
                    <p>Pindai QR dengan perangkat pemindai atau ketik kode. Sistem hanya menampilkan tiket lunas yang berlaku hari ini.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.tiket.validasi.store') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label for="kode_tiket" class="admin-filter-label">Kode token, kode tiket, atau kode pesanan</label>
                    <input id="kode_tiket" name="kode_tiket" type="text" value="{{ old('kode_tiket') }}" required autofocus autocomplete="off" spellcheck="false" class="admin-filter-input font-mono uppercase">
                    @error('kode_tiket')<p class="mt-2 text-sm text-status-error">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="admin-btn-primary w-full">Cari tiket</button>
            </form>
        </div>

        @if ($token)
            @php
                $tiketToken = $token->tiket->sortBy('id');
                $terpakai = $tiketToken->where('status', \App\Models\Tiket::STATUS_DIPAKAI)->count();
                $sisa = max(0, $token->kuota - $terpakai);
                $adalahGrup = $token->jenis === \App\Models\TokenTiket::JENIS_GRUP;
            @endphp

            <div class="admin-panel mt-6 max-w-3xl mx-auto">
                <div class="admin-panel-heading">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-neutral-500">
                                {{ $adalahGrup ? 'Token grup' : 'Token per tiket' }}
                            </p>
                            <p class="mt-1 break-all font-mono text-lg font-bold text-brand-navy-800">{{ $token->kode_token }}</p>
                            <p class="mt-1 text-sm text-neutral-500">{{ $token->pesanan->tiketPaket->nama }} · {{ $token->pesanan->user->nama }}</p>
                        </div>
                        <x-status-badge :status="$token->status" />
                    </div>
                </div>

                <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-3">
                    <div><dt class="text-neutral-500">Kode pesanan</dt><dd class="mt-1 font-mono font-medium text-brand-navy-800">{{ $token->pesanan->kode_pesanan }}</dd></div>
                    <div><dt class="text-neutral-500">Tanggal kunjungan</dt><dd class="mt-1 font-medium">{{ $token->pesanan->tanggal_kunjungan->format('d M Y') }}</dd></div>
                    <div><dt class="text-neutral-500">Kuota token</dt><dd class="mt-1 font-medium">{{ $token->kuota }} tiket</dd></div>
                    <div><dt class="text-neutral-500">Sudah digunakan</dt><dd class="mt-1 font-medium">{{ $terpakai }} tiket</dd></div>
                    <div><dt class="text-neutral-500">Belum digunakan</dt><dd class="mt-1 font-medium">{{ $sisa }} tiket</dd></div>
                    <div><dt class="text-neutral-500">Distribusi</dt><dd class="mt-1 font-medium">{{ $token->pesanan->labelDistribusi() }}</dd></div>
                </dl>

                <div class="mt-5 overflow-x-auto">
                    <table class="admin-orders-table min-w-full text-sm">
                        <thead>
                            <tr>
                                <th class="text-left">Kode tiket</th>
                                <th class="text-left">Nama pengunjung</th>
                                <th class="text-left">Status</th>
                                <th class="text-left">Divalidasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tiketToken as $tiketTokenItem)
                                <tr>
                                    <td class="font-mono text-xs">{{ $tiketTokenItem->kode_tiket }}</td>
                                    <td>{{ $tiketTokenItem->nama_pengunjung ?? '-' }}</td>
                                    <td><x-status-badge :status="$tiketTokenItem->status" /></td>
                                    <td class="text-xs text-neutral-500">
                                        @if ($tiketTokenItem->dipakai_pada)
                                            {{ $tiketTokenItem->dipakai_pada->format('d M Y H:i') }}
                                            @if ($tiketTokenItem->divalidasiOleh)
                                                · {{ $tiketTokenItem->divalidasiOleh->nama }}
                                            @endif
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($sisa > 0)
                    <form method="POST" action="{{ route('admin.tiket.validasi.proses') }}" class="mt-6 space-y-4 border-t border-brand-gray pt-5 swal-confirm"
                          data-confirm-message="Validasi tiket pada token ini? Tiket yang dipilih akan ditandai SUDAH DIPAKAI dan tidak dapat digunakan kembali."
                          data-confirm-btn="Ya, Validasi"
                          x-data="{ semua: false }">
                        @csrf
                        @if ($adalahGrup)
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="jumlah_validasi" class="admin-filter-label">Jumlah tiket yang divalidasi</label>
                                    <input id="jumlah_validasi" name="jumlah_validasi" type="number" min="1" max="{{ $sisa }}" value="{{ old('jumlah_validasi', 1) }}" :disabled="semua" class="admin-filter-input">
                                    @error('jumlah_validasi')<p class="mt-2 text-sm text-status-error">{{ $message }}</p>@enderror
                                </div>
                                <label class="flex items-start gap-3 rounded-lg border border-brand-gray bg-brand-navy-50 p-3 text-sm">
                                    <input type="checkbox" name="validasi_semua" value="1" x-model="semua" class="mt-0.5 rounded border-neutral-300 text-brand-navy focus:ring-brand-navy">
                                    <span>
                                        <span class="block font-semibold text-brand-navy-800">Validasi seluruh sisa rombongan</span>
                                        <span class="text-neutral-500">{{ $sisa }} tiket akan ditandai dipakai sekaligus.</span>
                                    </span>
                                </label>
                            </div>
                        @else
                            <p class="text-sm text-neutral-600">Token ini mewakili satu tiket. Validasi akan menandai tiket sebagai sudah dipakai.</p>
                        @endif
                        <button type="submit" class="admin-btn-primary w-full">Validasi tiket</button>
                    </form>
                @else
                    <p class="mt-5 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800" role="status">
                        Seluruh tiket pada token ini sudah tervalidasi.
                    </p>
                @endif
            </div>
        @elseif ($tiket)
            <div class="admin-panel mt-6 max-w-xl mx-auto">
                <div class="admin-panel-heading">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h2 class="font-semibold text-brand-navy-800">Tiket siap divalidasi</h2>
                            <p class="mt-1 break-all font-mono text-lg font-bold text-brand-navy-800">{{ $tiket->kode_tiket }}</p>
                        </div>
                        <x-status-badge :status="$tiket->status" />
                    </div>
                </div>

                <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                    <div><dt class="text-neutral-500">Pemesan</dt><dd class="font-medium">{{ $tiket->pesanan->user->nama }}</dd></div>
                    <div><dt class="text-neutral-500">Paket</dt><dd class="font-medium">{{ $tiket->pesanan->tiketPaket->nama }}</dd></div>
                    @if ($tiket->peserta)
                        <div><dt class="text-neutral-500">Peserta</dt><dd class="font-medium">{{ $tiket->peserta->nama }}</dd></div>
                    @endif
                    <div><dt class="text-neutral-500">Tanggal kunjungan</dt><dd class="font-medium">{{ $tiket->pesanan->tanggal_kunjungan->format('d M Y') }}</dd></div>
                </dl>

                @if ($tiket->status === \App\Models\Tiket::STATUS_AKTIF)
                    <form method="POST" action="{{ route('admin.tiket.validasi.proses') }}" class="mt-5 swal-confirm" data-confirm-message="Validasi dan tandai tiket ini sebagai SUDAH DIPAKAI? Tiket tidak akan bisa digunakan kembali." data-confirm-btn="Ya, Validasi">
                        @csrf
                        <button type="submit" class="admin-btn-primary w-full">Validasi dan tandai dipakai</button>
                    </form>
                @else
                    <p class="mt-5 rounded-lg border border-brand-gray bg-brand-gray-50 p-4 text-sm text-neutral-600">Tiket ini sudah pernah digunakan.</p>
                @endif
            </div>
        @endif
    </section>
@endsection
