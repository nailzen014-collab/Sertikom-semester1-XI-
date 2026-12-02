@php
    $isAktif = old('status_aktif', $tiket->exists ? $tiket->status_aktif : true);
@endphp

<div class="space-y-6">
    <div>
        <x-input-label for="nama" :value="__('Nama Tiket/Paket')" />
        <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full" :value="old('nama', $tiket->nama)" required autofocus />
        <x-input-error class="mt-2" :messages="$errors->get('nama')" />
    </div>

    <div class="grid gap-6 sm:grid-cols-2">
        <div>
            <x-input-label for="kategori" :value="__('Kategori')" />
            <select id="kategori" name="kategori" class="mt-1 block w-full rounded-md border-neutral-300 focus:border-brand-gold-600 focus:ring-brand-gold-600/20">
                @foreach (\App\Models\TiketPaket::KATEGORI as $value => $label)
                    <option value="{{ $value }}" @selected(old('kategori', $tiket->kategori ?? \App\Models\TiketPaket::KATEGORI_UMUM) === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            <x-input-error class="mt-2" :messages="$errors->get('kategori')" />
        </div>

        <div>
            <x-input-label for="harga" :value="__('Harga per orang (Rp)')" />
            <x-text-input id="harga" name="harga" type="number" min="0" max="4294967295" class="mt-1 block w-full" :value="old('harga', $tiket->harga)" required />
            <x-input-error class="mt-2" :messages="$errors->get('harga')" />
        </div>
    </div>

    <div>
        <x-input-label for="kuota_harian" :value="__('Kuota Harian')" />
        <x-text-input id="kuota_harian" name="kuota_harian" type="number" min="0" max="4294967295" class="mt-1 block w-full" :value="old('kuota_harian', $tiket->kuota_harian)" required />
        <p class="mt-1 text-xs text-neutral-500">Jumlah tiket maksimum per tanggal kunjungan.</p>
        <x-input-error class="mt-2" :messages="$errors->get('kuota_harian')" />
    </div>

    <div class="grid gap-6 sm:grid-cols-2">
        <div>
            <x-input-label for="tanggal_mulai_penjualan" :value="__('Mulai Penjualan')" />
            <x-text-input id="tanggal_mulai_penjualan" name="tanggal_mulai_penjualan" type="date" class="mt-1 block w-full" :value="old('tanggal_mulai_penjualan', $tiket->tanggal_mulai_penjualan?->toDateString())" />
            <p class="mt-1 text-xs text-neutral-500">Kosongkan jika tiket langsung dijual.</p>
            <x-input-error class="mt-2" :messages="$errors->get('tanggal_mulai_penjualan')" />
        </div>

        <div>
            <x-input-label for="tanggal_berakhir_penjualan" :value="__('Berakhir Penjualan')" />
            <x-text-input id="tanggal_berakhir_penjualan" name="tanggal_berakhir_penjualan" type="date" class="mt-1 block w-full" :value="old('tanggal_berakhir_penjualan', $tiket->tanggal_berakhir_penjualan?->toDateString())" />
            <p class="mt-1 text-xs text-neutral-500">Kosongkan jika penjualan tidak dibatasi tanggal.</p>
            <x-input-error class="mt-2" :messages="$errors->get('tanggal_berakhir_penjualan')" />
        </div>
    </div>

    <div>
        <x-input-label for="deskripsi" :value="__('Deskripsi')" />
        <textarea id="deskripsi" name="deskripsi" rows="3" class="mt-1 block w-full rounded-md border-neutral-300 focus:border-brand-gold-600 focus:ring-brand-gold-600/20">{{ old('deskripsi', $tiket->deskripsi) }}</textarea>
        <x-input-error class="mt-2" :messages="$errors->get('deskripsi')" />
    </div>

    <div>
        <x-input-label :value="__('Fasilitas')" />
        <p class="mt-1 text-xs text-neutral-500">
            Pilih fasilitas yang termasuk dalam paket.
            <a href="{{ route('admin.fasilitas.index') }}" class="text-brand-navy-800 hover:underline">Kelola data fasilitas</a>.
        </p>

        @php
            $terpilih = array_map('intval', (array) old('fasilitas', $tiket->exists ? $tiket->fasilitas->pluck('id')->all() : []));
        @endphp

        @if ($semuaFasilitas->isEmpty())
            <p class="mt-2 text-sm text-neutral-500">Belum ada data fasilitas. Tambahkan terlebih dahulu melalui menu Fasilitas.</p>
        @else
            <div class="mt-2 grid gap-2 sm:grid-cols-2">
                @foreach ($semuaFasilitas as $item)
                    <label class="inline-flex items-center gap-2 rounded-md border border-neutral-200 px-3 py-2">
                        <input type="checkbox" name="fasilitas[]" value="{{ $item->id }}" @checked(in_array($item->id, $terpilih, true)) class="rounded border-neutral-300 text-brand-navy-800 shadow-sm focus:ring-brand-gold-600">
                        <span class="text-sm text-brand-navy-800">{{ $item->nama }}</span>
                    </label>
                @endforeach
            </div>
        @endif

        <x-input-error class="mt-2" :messages="$errors->get('fasilitas')" />
        <x-input-error class="mt-2" :messages="$errors->get('fasilitas.*')" />
    </div>

    <div>
        <input type="hidden" name="status_aktif" value="0">
        <label class="inline-flex items-center gap-2">
            <input type="checkbox" name="status_aktif" value="1" @checked($isAktif) class="rounded border-neutral-300 text-brand-navy-800 shadow-sm focus:ring-brand-gold-600">
            <span class="text-sm text-brand-navy-800">{{ __('Aktif') }}</span>
        </label>
        <x-input-error class="mt-2" :messages="$errors->get('status_aktif')" />
    </div>
</div>
