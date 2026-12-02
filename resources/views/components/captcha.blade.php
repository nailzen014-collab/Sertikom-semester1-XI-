@props(['label' => 'Verifikasi CAPTCHA'])

<div>
    <x-input-label for="captcha" :value="$label" />

    <div
        class="mt-2 flex items-center gap-3"
        x-data="{
            src: @js(route('captcha.image')),
            refresh() {
                this.src = @js(route('captcha.image')) + '?t=' + Date.now();
            }
        }"
    >
        <img
            :src="src"
            alt="Gambar CAPTCHA"
            class="h-12 w-40 rounded-lg border border-brand-gray bg-brand-white"
            width="160"
            height="48"
        >
        <button
            type="button"
            class="text-sm font-semibold text-brand-navy underline-offset-4 hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-gold-500"
            @click="refresh()"
            aria-label="Muat ulang CAPTCHA"
        >
            Muat ulang
        </button>
    </div>

    <x-text-input
        id="captcha"
        class="mt-2 block w-full"
        type="text"
        name="captcha"
        value=""
        placeholder="Masukkan kode di atas"
        required
        autocomplete="off"
        autocapitalize="characters"
        spellcheck="false"
    />
    <p class="mt-1 text-xs text-neutral-500">Ketik karakter pada gambar. Klik "Muat ulang" jika kode sulit dibaca.</p>
    <x-input-error :messages="$errors->get('captcha')" class="mt-2" />
</div>
