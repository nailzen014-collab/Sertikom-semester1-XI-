# Pembelajaran Sidang — The Nice Park (Laravel + Midtrans)

Catatan jawaban untuk tiap topik, merujuk file & baris nyata di proyek.

## PRIORITAS 1

### 1. Middleware dan Otorisasi

**Autentikasi vs Otorisasi**
- Autentikasi = "siapa kamu" → guard `auth` bawaan Laravel. Dipasang via middleware `'auth'` (routes/admin.php:12, routes/user.php:11).
- Otorisasi = "boleh apa" → middleware custom (`admin`, `pengunjung`) + Policy (`PesananPolicy`).

**Middleware role: file & pendaftaran**
- `app/Http/Middleware/EnsureUserIsAdmin.php:14-19` → `abort_unless($request->user()?->isAdmin(), 403);`
- `app/Http/Middleware/EnsureUserIsPengunjung.php:12-16` → `abort_unless($request->user()?->role === User::ROLE_PENGUNJUNG, 403);`
- `isAdmin()` di `app/Models/User.php:45-48`; default role pengunjung di User.php:28-30.
- Alias didaftarkan di `bootstrap/app.php:17-20` (`admin`, `pengunjung`).

**Dipasang di route mana**
- Admin: routes/admin.php:12 → `Route::middleware(['auth','admin'])->prefix('admin')`.
- User: routes/user.php:11 → `Route::middleware(['auth','pengunjung'])`.

**Kalau pelanggan buka /admin**
- Sudah login tapi bukan admin → 403 Forbidden (abort_unless). Belum login → 'auth' redirect ke /login.

**Kenapa harus di server**
- Menyembunyikan tombol hanya kosmetik; request tetap bisa dikirim manual. Pengecekan di middleware + Policy menolak di server.

**Cegah B buka pesanan A (IDOR)**
- Pakai Policy: `app/Policies/PesananPolicy.php:10-13` (`$pesanan->user_id === $user->id`).
- Didaftarkan di AuthServiceProvider.php:16-18.
- Dipanggil via `$this->authorize('view', $pesanan)` di PembayaranController.php:66-69 dan RiwayatController.php:37.
- Alternatif inline (Gate manual) di RombonganController.php:211.

### 2. Perhitungan Total di Server

**Kenapa tak boleh dari form**: input bisa diubah via DevTools/request langsung.

**Alur**: `app/Services/HitungHargaService.php:14-26` — ambil harga dari DB (`$tiketPaket->harga`), kali jumlah, kurangi diskon.
Dipakai di PesananController.php:92-102 (umum) dan RombonganController.php:167-177 (rombongan).

**Bukti**: StorePesananRequest.php:19-22 hanya izinkan `tanggal_kunjungan` & `jumlah_tiket`. `total_bayar`/`harga` tidak ada di validated() → diabaikan.

**Snapshot harga**: kolom harga_satuan, potongan_diskon, total_bayar di create_pesanan_table.php:20-22. Pesanan lama tak berubah saat harga produk diubah.

### 3. Dari Mana Status "Lunas"

**Hanya dari server**: satu-satunya tempat set lunas = PembayaranService.php:109-111 (`proses()`).

**Dua jalur**:
1. Webhook PaymentWebhookController.php:12-34 (POST /webhook/midtrans, routes/webhook.php:6). Dikecualikan CSRF (bootstrap/app.php:22-24), dilindungi signature.
2. Cek aktif API: sinkronkanDariGateway() (PembayaranService.php:64-82), dipanggil di PembayaranController.php:46.

**Verifikasi signature**: PaymentWebhookController.php:40-56 — sha512(order_id + status_code + gross_amount + serverKey) dengan hash_equals. order_id cari record (baris 22). gross_amount ditandatangani → 403 kalau diubah.
Catatan: gross_amount belum dibandingkan eksplisit dgn pesanan.total_bayar (tersirat via signature).

**Idempotent**: proses() dibungkus DB::transaction + lockForUpdate (baris 90), early-return jika sudahBerhasil (baris 92-94). TiketGenerator.php:33-35 early-return jika tiket sudah ada.

**Alur Midtrans Sandbox**: Snap::createTransaction (PembayaranService.php:37-59) → redirect (PembayaranController.php:39) → bayar → webhook → proses() → update + generate tiket.

**Server Key di .env**: config('services.midtrans.server_key') (PembayaranService.php:120-126). Bocor → signature bisa dipalsukan. .env di .gitignore baris 3.

### 4. Eager Loading dan N+1

**N+1**: 1 query daftar + N query relasi per baris. 20 pesanan + user + produk = ~41 query.

**Contoh**: admin/pesanan/index.blade.php:73-76 akses `$item->user->nama` & `$item->tiketPaket->nama`.

**Perbaikan**: Admin/PesananController.php:15 `Pesanan::with(['user','tiketPaket'])`; RiwayatController.php:23-29 `with([...])`. Query jadi tetap (2-3) tak bertambah per baris.

**Cara hitung**: barryvdh/laravel-debugbar (composer.json) atau DB::enableQueryLog()/DB::getQueryLog()/DB::listen().

## PRIORITAS 2

### Alur MVC (pesan tiket)
1. Route: routes/user.php:24 POST /pesan/{tiketPaket} → PesananController@store.
2. Controller: PesananController::store (38-106) + StorePesananRequest.
3. Service: HitungHargaService, KuotaService, TiketGenerator.
4. Model: Pesanan::create (baris 92), relasi belongsTo(TiketPaket/User).
5. Blade: user/dashboard.blade.php via RiwayatController::orders.
Logika bisnis di Service, bukan Blade.

### Database & Eloquent
- Migration = skema; Seeder = data awal (database/seeders/DatabaseSeeder.php). `php artisan migrate --seed`.
- Relasi: User hasMany Pesanan (User.php:55-58); Pesanan belongsTo User/TiketPaket/Diskon, hasMany Pembayaran/Tiket/PesertaRombongan, hasOne PengajuanRombongan (Pesanan.php:66-99); Pembayaran & Tiket belongsTo Pesanan. TiketPaket belongsToMany Fasilitas (TiketPaket.php:59-62); Fasilitas belongsToMany TiketPaket (Fasilitas.php:20-23).
- PK = id. FK: pesanan.user_id→users.id, tiket_paket_id→tiket_paket.id (restrictOnDelete) (create_pesanan_table.php:14-15). Kardinalitas: User 1:N Pesanan; Pesanan 1:N Tiket; Pesanan 1:1 PengajuanRombongan; TiketPaket N:M Fasilitas.

### Fasilitas (relasi many-to-many)
- Tabel baru `fasilitas` (id, nama unik, deskripsi) + pivot `fasilitas_tiket_paket` (fasilitas_id, tiket_paket_id, unique pasangan, cascadeOnDelete) — migration 2026_11_29_121738_create_fasilitas_and_tiket_paket_pivot.php.
- Kolom teks lama `tiket_paket.fasilitas` dipindahkan otomatis: tiap isi dipisah koma → baris `fasilitas` + baris pivot, lalu kolom lama di-drop. Rollback mengembalikan teks gabungan dari relasi.
- CRUD: routes/admin.php:26-28 (`Route::resource('fasilitas')`), controller Admin/FasilitasController.php (index memakai withCount('tiketPaket') untuk monitoring pemakaian; destroy menolak jika masih dipakai paket, baris 52-55).
- Validasi: Admin/FasilitasRequest.php (nama required + unique, deskripsi nullable).
- Di form tiket/paket, fasilitas bukan lagi textarea, tetapi checkbox `fasilitas[]`. Validasi Admin/TiketPaketRequest.php:25-26 memastikan tiap id ada di tabel `fasilitas`; TiketPaketController.php:34 & 53 memanggil `$tiketPaket->fasilitas()->sync(...)` di dalam DB::transaction.
- Tampilan publik (landing, katalog, pesan) membaca relasi: `$tiket->fasilitas->pluck('nama')->implode(', ')`; LandingController.php:14 dan KatalogController.php:15 eager-load `fasilitas` agar tidak N+1.
- Sidebar admin punya menu Fasilitas (layouts/admin-dashboard.blade.php), sejajar dengan Tiket & paket dan Diskon.

### Validasi
- Form Request + $request->validate (RombonganController.php:218-221).
- Aturan: umum 1-10 (StorePesananRequest.php:21 min:1; >10 dialihkan PesananController.php:52-59); rombongan >10 (StorePengajuanRombonganRequest.php:24 min:11); tanggal tak lampau (after_or_equal:today, StorePesananRequest.php:20); produk nonaktif ditolak (PesananController.php:72-76, RombonganController.php:143-147, KatalogController.php:13); kuota (PesananController.php:84-88).

### Alur paket sekolah
- Status: menunggu_persetujuan → disetujui → menunggu_pembayaran (atau ditolak). Konstanta Pesanan.php:18-28.
- Approve: PengajuanRombonganController.php:56-58 set MENUNGGU_PEMBAYARAN.
- Belum disetujui tak bisa bayar walau request langsung: PembayaranController::periksaStatus (52-64) hanya izinkan status MENUNGGU_PEMBAYARAN.
- Penolakan: catatan_admin disimpan (baris 81), status DITOLAK (baris 86), ditampilkan ke pelanggan.

### CRUD produk — deactivate vs delete
- FK restrictOnDelete (create_pesanan_table.php:15) mencegah hapus produk yang sudah dipakai pesanan.
- TiketPaketController::destroy (60-66) hard-delete → ditolak DB bila terpakai.
- Praktik benar: nonaktifkan via status_aktif (TiketPaket.php:44-47, toggle di TiketPaketController.php:71-79). Riwayat tetap utuh.
- Fasilitas dikelola terpisah (CRUD) lalu dihubungkan ke paket lewat pivot; hapus fasilitas yang masih dipakai paket ditolak di controller, bukan dibiarkan cascade menghapus relasi secara diam-diam.

### Keamanan dasar
- CSRF: @csrf di form; bootstrap/app.php:22 kecualikan hanya webhook/midtrans (dilindungi signature).
- Password hash: cast 'hashed' (User.php:41).
- .env di .gitignore (baris 3); .env.example disertakan.

## PRIORITAS 3 (Dokumen & Proses)
- README.md: cara jalankan (baris 77-117), tabel rute, Midtrans & testing.
- Dokumen: Analisis_Kebutuhan_Backlog, PRD, SDLC, user_flow_jelas.png, plans/.
- User flow & ERD: `User_flow-ERD.md` (dua alur: paket umum dan paket rombongan, lengkap dengan skema database, entitas, atribut, kunci, dan relasi)
- Dua kategori tiket: TiketPaket::KATEGORI umum vs rombongan (TiketPaket.php:14-21). Alasan: umum langsung bayar; rombongan >10 butuh persetujuan + daftar peserta.
- Riwayat commit: git log --oneline.
- Laporan pengujian: Pest (tests/Feature: Sprint1Test, Sprint2Test, UserAreaTest, BacklogFiturLanjutanTest, AdminDashboardTest, Auth). `vendor/bin/pest`.
## Dua catatan kejujuran teknis (antisipasi penguji)

1. Webhook memverifikasi signature yang mencakup gross_amount, tapi belum membandingkan eksplisit dengan pesanan.total_bayar.
2. destroy() produk masih hard-delete, dijaga FK restrictOnDelete; praktik nonaktif via status_aktif yang dianjurkan.

---

## PRIORITAS 4 — Perubahan Warna (Palet Baru)

### Latar Belakang
Palet lama menggunakan hijau (`park`, `parkGreen`, `parkHover`, `parkText`) dengan nilai:
- park (#2A7C13), parkGreen (#76C457), parkHover (#FFF8CF), parkText (#FBE6C2)

Diganti menjadi palet baru berdasarkan input pengguna:
- **Wine** (`#6C151E`, RGB 108,21,30) → ~60% penggunaan, primer: background, header, tombol utama
- **Deepsea** (`#0F3D3A`, RGB 15,61,58) → ~30% penggunaan, sekunder: aksen, tombol sekunder
- **Peach** (`#F5DABF`, RGB 245,218,191) → ~10% penggunaan, highlight: hover, garis, teks terang

### File yang diubah

#### tailwind.config.js
- `park-*` → nilai Wine (`#6C151E` base, 50-900)
- `parkGreen-*` → nilai Deepsea (`#0F3D3A` base, 50-900)
- `parkHover-*` → nilai Peach (`#F5DABF` base, 50-900)
- `parkText-*` → nilai Peach (`#F5DABF` base, 50-900)
- Warna baru `wine-*`, `deepsea-*`, `peach-*` juga ditambahkan sebagai utilitas tambahan (tidak mengganti apa pun)
- Semua class Tailwind yang sudah ada di Blade (`bg-park-500`, `text-parkGreen-600`, `border-park-200`, `hover:bg-parkHover-100`, dst.) otomatis menggunakan warna baru tanpa edit per file

#### resources/css/app.css
- `--cream-*` → diisi nilai Wine
- `--green-*` → diisi nilai Deepsea
- `--bordo-*` → diisi nilai Peach
- Shadow RGB: hijau (42 124 19) → Wine (108 21 30)
- Semantic aliases (`--color-btn-primary-bg`, `--color-input-border`, dst.) menyesuaikan

#### resources/views/layouts/public.blade.php (Navbar Landing)
- Header desktop: `bg-park-500` (maroon pekat, solid), `border-park-600`, teks `text-white`
- Nav mobile: `bg-park-500`, teks `text-white`, hover `bg-parkGreen-50`
- Logo: `text-white`, `ring-park-600`
- Login/Register mobile: `text-white` / `text-park-900`
- Active state: `bg-cream-50` + `text-cream-900` pada background maroon

#### resources/views/components/public-account-menu.blade.php (Dropdown User)
- Profil saya: `text-cream-700` (dark wine, bukan cream/peach)
- Keluar: `text-cream-700` hover `text-cream-900`, `hover:bg-ink-50`

#### resources/views/user/dashboard.blade.php
- Background halaman (`user-portal`): diubah dari `--green-100` (hijau muda) → `#ffffff` (putih)
- Tiga kartu summary: masing-masing highlight background berbeda
  - Total pesanan: `bg-cream-50` (wine muda), border `cream-500`, angka `cream-700`
  - Perlu ditindaklanjuti: `bg-green-50` (deepsea muda), border `green-600`, angka `green-700`
  - E-tiket terbit: `bg-bordo-50` (peach muda), border `bordo-500`, angka `bordo-700`
- Checkout section: `bg-white` / `border-ink-200`, bukan hijau
- Indikator langkah checkout: `ink` / `parkHover` / `bg-ink`, bukan hijau
- Tombol submit: `bg-ink-700` (dark), bukan `bg-park-500` (wine)
- Radio paket dipilih: `border-ink-500` / `bg-ink-500`, bukan `parkGreen`
- Badge "Umum": `bg-ink-100`, bukan `bg-park-100`

#### Semua Blade Views (seluruh halaman)
- `text-gray-*`, `bg-gray-*`, `border-gray-*`, `divide-gray-*` → `text-ink-*`, `bg-ink-*`, `border-ink-*`, `divide-ink-*`
- `text-juniper-*`, `bg-juniper-*`, `border-juniper-*` → `text-park-*`, `bg-park-*`, `border-park-*` (otomatis wine via tailwind config)
- `text-sky-*`, `bg-sky-*`, `border-sky-*` → `text-parkGreen-*`, `bg-parkGreen-*`, `border-parkGreen-*` (otomatis deepsea via tailwind config)
- `text-neutral-*`, `bg-neutral-*`, `border-neutral-*` → `text-ink-*`, `bg-ink-*`, `border-ink-*`
- `text-toffee-*`, `bg-toffee-*`, `border-toffee-*` → `text-parkHover-*`, `bg-parkHover-*`, `border-parkHover-*` (otomatis peach via tailwind config)
- `text-indigo-*`, `bg-indigo-*`, `border-indigo-*` → `text-park-*`, `bg-park-*`, `border-park-*`
- `text-amber-*`, `bg-amber-*`, `border-amber-*` → `text-park-*`, `bg-park-*`, `border-park-*`
- `text-emerald-*`, `bg-emerald-*`, `border-emerald-*` → `text-parkGreen-*`, `bg-parkGreen-*`, `border-parkGreen-*`
- `text-alabaster-*`, `bg-alabaster-*`, `border-alabaster-*` → `text-parkText-*`, `bg-parkText-*`, `border-parkText-*`
- `text-gold-*`, `bg-gold-*`, `border-gold-*` → `text-parkHover-*`, `bg-parkHover-*`, `border-parkHover-*`
- Warna merah (`rose`, `red`) dipertahankan untuk status error/danger (ditolak, gagal, delete)

### Komponen UI yang diubah
- `primary-button`, `secondary-button`, `text-input`, `status-badge`, `nav-link`, `responsive-nav-link`, `admin-activity-list`, `dropdown-link`, `input-label`, `modal`, `public-account-menu`
- Layouts: `public.blade.php` (header + footer), `navigation.blade.php`, `admin-dashboard.blade.php`, `auth-session-status.blade.php`
- Admin views: `tiket-paket/*`, `fasilitas/*`, `diskon/*`, `pesanan/*`, `pengajuan/*`, `kelola-admin/*`, `tiket/validasi.blade.php`
- User views: `dashboard.blade.php`, `orders/show.blade.php`
- Auth views: `login`, `register`, `forgot-password`, `verify-email`, `confirm-password`
- Publik: `landing.blade.php`, `tiket/show.blade.php`, `katalog/show.blade.php`, `pembayaran/show.blade.php`, `pesan/*`, `riwayat/*`, `fasilitas/show.blade.php`, `demo-payment.blade.php`, `dashboard.blade.php`
- Profile: `update-password-form`, `delete-user-form`, `update-profile-information-form`

### Verifikasi
- `vendor/bin/pint --dirty --format agent`: lolos
- `npm run build`: berhasil
- `php artisan test --compact`: 97 tes lolos
