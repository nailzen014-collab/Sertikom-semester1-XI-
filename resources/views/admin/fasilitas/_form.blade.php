<div class="space-y-6">
    <div>
        <x-input-label for="nama" :value="__('Nama Fasilitas')" />
        <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full" :value="old('nama', $fasilitas->nama)" required autofocus />
        <x-input-error class="mt-2" :messages="$errors->get('nama')" />
    </div>

    <div>
        <x-input-label for="deskripsi" :value="__('Deskripsi')" />
        <textarea id="deskripsi" name="deskripsi" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-juniper-500 focus:ring-juniper-500">{{ old('deskripsi', $fasilitas->deskripsi) }}</textarea>
        <x-input-error class="mt-2" :messages="$errors->get('deskripsi')" />
    </div>

    <div>
        <x-input-label for="gambar" :value="__('Gambar')" />
        <input id="gambar" name="gambar" type="file" accept="image/*" class="mt-1 block w-full text-sm text-gray-900 file:mr-4 file:rounded-md file:border-0 file:bg-sky-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-sky-700">
        @if ($fasilitas->gambar)
            <div class="mt-2">
                <p class="text-xs text-gray-500">Gambar saat ini:</p>
                <img src="{{ $fasilitas->gambar_url }}" alt="{{ $fasilitas->nama }}" class="mt-1 max-h-32 rounded border border-gray-200">
            </div>
        @endif
        <x-input-error class="mt-2" :messages="$errors->get('gambar')" />
    </div>
</div>
