<div class="space-y-6">
    <div>
        <x-input-label for="nama" :value="__('Nama Fasilitas')" />
        <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full" :value="old('nama', $fasilitas->nama)" required autofocus />
        <x-input-error class="mt-2" :messages="$errors->get('nama')" />
    </div>

    <div>
        <x-input-label for="deskripsi" :value="__('Deskripsi')" />
        <textarea id="deskripsi" name="deskripsi" rows="3" class="mt-1 block w-full rounded-md border-neutral-300 focus:border-brand-gold-600 focus:ring-brand-gold-600/20">{{ old('deskripsi', $fasilitas->deskripsi) }}</textarea>
        <x-input-error class="mt-2" :messages="$errors->get('deskripsi')" />
    </div>

    <div>
        <x-input-label for="gambar" :value="__('Gambar')" />
        <input id="gambar" name="gambar" type="file" accept="image/*" class="mt-1 block w-full text-sm text-brand-black file:mr-4 file:rounded-md file:border-0 file:bg-brand-navy-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-brand-navy-800">
        @if ($fasilitas->gambar)
            <div class="mt-2">
                <p class="text-xs text-neutral-500">Gambar saat ini:</p>
                <img src="{{ $fasilitas->gambar_url }}" alt="{{ $fasilitas->nama }}" class="mt-1 max-h-32 rounded border border-neutral-200">
            </div>
        @endif
        <x-input-error class="mt-2" :messages="$errors->get('gambar')" />
    </div>
</div>
