<a href="{{ route('pesan.rombongan.create', ['tiket_paket_id' => $paket->id]) }}" class="mt-5 inline-flex text-sm font-semibold text-brand-navy underline underline-offset-4">Ubah data kunjungan</a>
<p class="mt-5 text-sm font-semibold text-brand-navy">Tahap biodata peserta</p>
<h3 class="mt-2 text-2xl font-bold text-brand-black">Lengkapi daftar peserta</h3>
<p class="mt-3 text-neutral-500">Jumlah nama harus sama dengan jumlah tiket agar admin dapat meninjau pengajuan.</p>

<dl class="mt-6 grid gap-4 rounded-2xl border border-brand-gray bg-brand-white p-5 text-sm sm:grid-cols-2">
    <div><dt class="text-neutral-500">Sekolah</dt><dd class="mt-1 font-semibold text-brand-black">{{ $draft['nama_sekolah'] }}</dd></div>
    <div><dt class="text-neutral-500">Paket</dt><dd class="mt-1 font-semibold text-brand-black">{{ $paket->nama }}</dd></div>
    <div><dt class="text-neutral-500">Tanggal kunjungan</dt><dd class="mt-1 font-semibold text-brand-black">{{ \Illuminate\Support\Carbon::parse($draft['tanggal_kunjungan'])->translatedFormat('d M Y') }}</dd></div>
    <div><dt class="text-neutral-500">Jumlah peserta</dt><dd class="mt-1 font-semibold text-brand-black">{{ $draft['jumlah_tiket'] }} orang</dd></div>
    <div><dt class="text-neutral-500">Diskon rombongan</dt><dd class="mt-1 font-semibold text-brand-black">{{ $draft['diskon_nama'] ?? 'Tidak ada diskon aktif' }}</dd></div>
    <div><dt class="text-neutral-500">Perkiraan total</dt><dd class="mt-1 font-semibold text-brand-navy">Rp {{ number_format($draft['total_bayar'], 0, ',', '.') }}</dd></div>
</dl>

<form method="POST" action="{{ route('pesan.rombongan.simpan-peserta') }}" enctype="multipart/form-data" class="mt-6 rounded-2xl border border-brand-gray bg-brand-white p-5 sm:p-7" x-data="pesertaForm({
    jumlah: {{ (int) $draft['jumlah_tiket'] }},
    perPage: 10,
    sumber: '{{ old('sumber_data', 'manual') }}'
})">
    @csrf
    <fieldset>
        <legend class="font-semibold text-brand-navy">Cara mengisi biodata</legend>
        <div class="mt-4 flex flex-wrap gap-5 text-sm text-neutral-500">
            <label class="inline-flex items-center gap-2">
                <input type="radio" name="sumber_data" value="manual" x-model="sumber" class="border-brand-gold text-brand-navy focus:ring-brand-gold">
                Isi manual
            </label>
            <label class="inline-flex items-center gap-2">
                <input type="radio" name="sumber_data" value="file" x-model="sumber" class="border-brand-gold text-brand-navy focus:ring-brand-gold">
                Impor Excel atau CSV
            </label>
        </div>
    </fieldset>

    <div x-cloak x-show="sumber === 'manual'" class="mt-6">
        <template x-if="jumlah > perPage">
            <div class="mb-4 flex items-center justify-between">
                <p class="text-sm text-neutral-500">
                    Menampilkan <span x-text="((currentPage - 1) * perPage) + 1"></span> -
                    <span x-text="Math.min(currentPage * perPage, jumlah)"></span>
                    dari <span x-text="jumlah"></span> peserta
                </p>
                <div class="flex items-center gap-2">
                    <button type="button" @click="currentPage--" :disabled="currentPage === 1" class="px-3 py-1.5 text-sm border border-brand-gray rounded-lg disabled:opacity-50 disabled:cursor-not-allowed hover:bg-brand-navy-50">Sebelumnya</button>
                    <span class="text-sm font-medium" x-text="currentPage + ' / ' + totalPages"></span>
                    <button type="button" @click="currentPage++" :disabled="currentPage === totalPages" class="px-3 py-1.5 text-sm border border-brand-gray rounded-lg disabled:opacity-50 disabled:cursor-not-allowed hover:bg-brand-navy-50">Selanjutnya</button>
                </div>
            </div>
        </template>

        <div class="space-y-4">
            <template x-for="(index, i) in visibleIndices" :key="index">
                <fieldset class="grid gap-3 rounded-lg border border-brand-gray p-4 sm:grid-cols-[minmax(0,1fr)_12rem]">
                    <legend class="px-1 text-sm font-medium text-brand-navy">Peserta <span x-text="index + 1"></span></legend>
                    <div>
                        <label :for="'peserta_' + index + '_nama'" class="block text-sm text-neutral-500">Nama lengkap</label>
                        <input :id="'peserta_' + index + '_nama'" :name="'peserta[' + index + '][nama]'" type="text" :value="oldValues[index]?.nama || ''" maxlength="255" class="mt-1 block w-full rounded-lg border border-brand-gray bg-brand-white text-brand-black focus:border-brand-gold focus:ring-2 focus:ring-brand-gold">
                    </div>
                    <div>
                        <label :for="'peserta_' + index + '_kelas'" class="block text-sm text-neutral-500">Kelas (opsional)</label>
                        <input :id="'peserta_' + index + '_kelas'" :name="'peserta[' + index + '][kelas]'" type="text" :value="oldValues[index]?.kelas || ''" maxlength="100" class="mt-1 block w-full rounded-lg border border-brand-gray bg-brand-white text-brand-black focus:border-brand-gold focus:ring-brand-gold">
                    </div>
                </fieldset>
            </template>
        </div>

        <template x-if="jumlah > perPage">
            <div class="mt-4 flex items-center justify-between">
                <p class="text-sm text-neutral-500">
                    Menampilkan <span x-text="((currentPage - 1) * perPage) + 1"></span> -
                    <span x-text="Math.min(currentPage * perPage, jumlah)"></span>
                    dari <span x-text="jumlah"></span> peserta
                </p>
                <div class="flex items-center gap-2">
                    <button type="button" @click="currentPage--" :disabled="currentPage === 1" class="px-3 py-1.5 text-sm border border-brand-gray rounded-lg disabled:opacity-50 disabled:cursor-not-allowed hover:bg-brand-navy-50">Sebelumnya</button>
                    <span class="text-sm font-medium" x-text="currentPage + ' / ' + totalPages"></span>
                    <button type="button" @click="currentPage++" :disabled="currentPage === totalPages" class="px-3 py-1.5 text-sm border border-brand-gray rounded-lg disabled:opacity-50 disabled:cursor-not-allowed hover:bg-brand-navy-50">Selanjutnya</button>
                </div>
            </div>
        </template>
    </div>

    <div x-cloak x-show="sumber === 'file'" class="mt-6 rounded-lg border border-brand-gray p-4">
        <p class="text-sm leading-6 text-neutral-500">Gunakan kolom <span class="font-mono text-brand-black">nama</span> dan <span class="font-mono text-brand-black">kelas</span>. Baris contoh tidak diperlukan.</p>
        <a href="{{ route('pesan.rombongan.template') }}" class="mt-3 inline-flex text-sm font-semibold text-brand-navy underline underline-offset-4">Unduh template CSV</a>
        <div class="mt-4">
            <label for="file_peserta" class="block text-sm font-medium text-brand-navy">Pilih file .xlsx, .xls, atau .csv (maks. 2 MB)</label>
            <input id="file_peserta" name="file_peserta" type="file" accept=".xlsx,.xls,.csv,.txt" class="mt-2 block w-full text-sm text-neutral-500 file:mr-4 file:rounded-md file:border-0 file:bg-brand-navy-50 file:px-4 file:py-2 file:font-semibold file:text-brand-navy-800">
        </div>
    </div>
    @error('peserta')<p class="mt-3 text-sm text-rose-600">{{ $message }}</p>@enderror
    @error('file_peserta')<p class="mt-3 text-sm text-rose-600">{{ $message }}</p>@enderror

    <button type="submit" class="mt-7 w-full rounded-lg bg-brand-gold px-5 py-3 font-semibold text-brand-navy transition hover:bg-brand-gold-600 focus:outline-none focus:ring-2 focus:ring-brand-gold focus:ring-offset-2">Kirim pengajuan ke admin</button>
</form>

<script>
function pesertaForm({ jumlah, perPage, sumber }) {
    return {
        jumlah,
        perPage,
        sumber,
        currentPage: 1,
        oldValues: @json(old('peserta', [])),

        get totalPages() {
            return Math.ceil(this.jumlah / this.perPage);
        },

        get visibleIndices() {
            const start = (this.currentPage - 1) * this.perPage;
            const end = Math.min(start + this.perPage, this.jumlah);
            return Array.from({ length: end - start }, (_, i) => start + i);
        }
    };
}
</script>
