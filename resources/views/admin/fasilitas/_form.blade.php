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
</div>
