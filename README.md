# The Nice Park — Sistem Pemesanan Tiket & Paket Wisata

Sistem pemesanan tiket online untuk **The Nice Park Rumpin** (playground & mini zoo). Pengunjung dapat membeli tiket umum maupun mengajukan paket rombongan sekolah, membayar melalui **Midtrans Sandbox**, lalu menerima **e-ticket** berisi QR/PDF. Admin mengelola tiket, paket, fasilitas, diskon, pengajuan rombongan, pesanan, laporan, dan memvalidasi tiket di pintu masuk.

Aplikasi dibangun dengan **Laravel 13**, **Blade + Tailwind CSS**, dan **MySQL/SQLite**. Antarmuka menggunakan Bahasa Indonesia.

---

## Daftar Isi

- [Fitur Utama](#fitur-utama)
- [Peran Pengguna](#peran-pengguna)
- [Arsitektur Sistem](#arsitektur-sistem)
- [Struktur Folder](#struktur-folder)
- [Dokumentasi Proyek (`Docs-worksflow`)](#dokumentasi-proyek-docs-worksflow)
- [Alur Sistem](#alur-sistem)
- [Status Pesanan & Tiket](#status-pesanan--tiket)
- [Model Data & Relasi](#model-data--relasi)
- [Teknologi](#teknologi)
- [Instalasi](#instalasi)
- [Akun Uji](#akun-uji)
- [Konfigurasi Midtrans & Webhook](#konfigurasi-midtrans--webhook)
- [Pengujian](#pengujian)
- [Format Kode](#format-kode)
- [Lisensi](#lisensi)

---

## Fitur Utama

### Pengunjung / Guru
- Registrasi, login, verifikasi email, edit profil, ganti password.
- Landing page dengan hero, katalog, fasilitas, ketentuan tiket, dan FAQ.
- Katalog tiket/paket dengan detail harga, fasilitas, dan diskon.
- **Pesan tiket umum** (1–10 tiket per pesanan) dengan perhitungan harga di server.
- **Ajukan paket rombongan** (> 10 tiket) beserta data sekolah dan penanggung jawab.
- Isi biodata peserta rombongan secara manual atau **import CSV/Excel**.
- Pembayaran online melalui **Midtrans Snap**.
- E-ticket dengan kode unik, QR, dan unduhan **PDF** (per tiket maupun per rombongan).
- Riwayat pesanan dan detail status pembayaran.

### Admin
- Dashboard statistik dan aktivitas admin.
- CRUD tiket/paket (kategori umum/rombongan, harga, kuota harian, status aktif).
- CRUD fasilitas dan diskon (persen/nominal, periode, status aktif).
- Tinjau pengajuan rombongan: setujui atau tolak dengan alasan.
- Pantau pesanan dan status pembayaran.
- Validasi/scan e-ticket di pintu masuk.
- Ekspor laporan pesanan ke **Excel** dan **PDF**.

### Superadmin
- Semua akses admin.
- Kelola akun admin (CRUD `kelola-admin`).

---

## Peran Pengguna

| Role | Keterangan |
|---|---|
| `pengunjung` | Pengunjung umum sekaligus guru/penanggung jawab rombongan. |
| `admin` | Pengelola taman, termasuk validasi tiket di pintu masuk. |
| `superadmin` | Admin dengan akses tambahan untuk mengelola akun admin. |

Role default saat registrasi adalah `pengunjung`. Otorisasi diterapkan di server melalui middleware (`admin`, `pengunjung`, `superadmin`), policy (`PesananPolicy`), dan pengecekan kepemilikan data.

---

## Arsitektur Sistem

Aplikasi mengikuti pola **MVC** Laravel:

```mermaid
flowchart LR
    U[Browser] --> R[Route]
    R --> M[Middleware auth / role]
    M --> C[Controller]
    C --> V[Form Request / Validasi]
    V --> S[Service]
    S --> E[Eloquent Model]
    E --> D[(Database)]
    C --> B[Blade View]
    B --> U
```

- **Route** dipisah per area: publik, auth, pengunjung, admin, webhook, console.
- **Controller** menangani request, memanggil service, dan mengembalikan view/redirect.
- **Form Request** memvalidasi aturan bisnis di server (jumlah tiket, tanggal, kepemilikan, dsb.).
- **Service** memusatkan logika yang dipakai ulang:
  - `HitungHargaService` — harga, diskon, dan total.
  - `KuotaService` — cek kuota harian dan tanggal tutup.
  - `PembayaranService` — transaksi Midtrans, sinkronisasi status, idempotensi.
  - `TiketGenerator` — kode pesanan/tiket/token dan pembuatan e-ticket.
  - `QrCodeService` — pembuatan QR.
- **Model Eloquent** merepresentasikan data dan relasi.
- **Blade** menyusun tampilan dengan layout terpisah untuk publik, pengunjung, dan admin.

---

## Struktur Folder

Berikut folder-folder utama proyek beserta fungsinya.

```text
The-Nice-PARK/
├── app/                        # Kode inti aplikasi (MVC)
│   ├── Console/
│   │   └── Commands/           # Command Artisan (KadaluarsaTiketCommand)
│   ├── Exports/                # Export Excel (PesananExport)
│   ├── Http/
│   │   ├── Controllers/        # Controller publik, auth, pengunjung, admin
│   │   │   ├── Admin/          # Controller area /admin
│   │   │   ├── Auth/           # Controller autentikasi Breeze
│   │   │   └── User/           # Controller dashboard pengunjung
│   │   ├── Middleware/         # EnsureUserIsAdmin / Pengunjung / Superadmin
│   │   └── Requests/           # Form Request & validasi
│   ├── Imports/                # Import Excel/CSV (PesertaRombonganImport)
│   ├── Models/                 # Model Eloquent & konstanta status
│   ├── Policies/               # Otorisasi kepemilikan (PesananPolicy)
│   ├── Providers/              # Service provider aplikasi & auth
│   ├── Services/               # Logika bisnis (harga, kuota, pembayaran, tiket, QR)
│   └── View/Components/        # Komponen layout Laravel
│
├── bootstrap/                  # Bootstrap framework & cache
│   └── cache/                  # Cache hasil bootstrap
│
├── config/                     # Konfigurasi aplikasi
│   ├── app.php                 # Nama, environment, provider
│   ├── auth.php                # Guard & provider autentikasi
│   ├── database.php            # Koneksi database
│   ├── destinasi.php           # Konfigurasi destinasi/taman
│   ├── services.php            # Kredensial Midtrans, dsb.
│   └── ...                     # cache, filesystems, logging, mail, queue, session
│
├── database/                   # Database layer
│   ├── factories/              # Factory data uji
│   ├── migrations/             # Skema tabel
│   └── seeders/                # Seeder akun & data awal
│
├── Docs-worksflow/             # Dokumentasi proyek (lihat bagian khusus)
│
├── plans/                      # Rencana kerja/implementasi fitur
│
├── public/                     # Document root web server
│   ├── build/                  # Hasil build Vite
│   ├── images/                 # Aset gambar
│   ├── storage/                # Symlink storage publik
│   ├── index.php               # Entry point Laravel
│   └── .htaccess               # Rewrite rule Apache
│
├── resources/                  # Sumber frontend
│   ├── css/                    # CSS/Tailwind
│   ├── js/                     # JavaScript/Alpine.js
│   └── views/                  # Blade
│       ├── admin/              # View area admin
│       ├── auth/               # View login/register/reset
│       ├── components/         # Komponen Blade
│       ├── demo-payment/       # View demo pembayaran
│       ├── layouts/            # Layout publik, user, admin
│       ├── pesan/              # View pemesanan
│       ├── profile/            # View profil
│       ├── riwayat/            # View riwayat pesanan
│       ├── tiket/              # View & PDF e-ticket
│       └── user/               # View dashboard pengunjung
│
├── routes/                     # Definisi rute
│   ├── web.php                 # Menggabungkan semua file rute
│   ├── public.php              # Rute publik (landing, katalog, fasilitas)
│   ├── auth.php                # Rute autentikasi & profil
│   ├── user.php                # Rute pengunjung (pemesanan, pembayaran, tiket)
│   ├── admin.php               # Rute admin & superadmin
│   ├── webhook.php             # Rute webhook Midtrans
│   └── console.php             # Rute console & schedule
│
├── storage/                    # File runtime
│   ├── app/                    # File upload/aplikasi
│   ├── framework/              # Cache, session, view
│   └── logs/                   # Log aplikasi
│
├── tests/                      # Pengujian Pest/PHPUnit
│   ├── Feature/                # Feature test (alur & aturan bisnis)
│   │   └── Auth/               # Test autentikasi
│   ├── Unit/                   # Unit test
│   ├── Pest.php                # Konfigurasi Pest
│   └── TestCase.php            # Base test case
│
├── .github/                    # Konfigurasi GitHub & skill agent
├── .agents/                    # Skill/konfigurasi agent AI
├── .kilo/ .kiro/               # Konfigurasi tooling pengembangan
├── node_modules/               # Dependensi JavaScript (hasil install)
├── vendor/                     # Dependensi PHP (hasil install)
│
├── .env.example                # Contoh konfigurasi environment
├── AGENTS.md                   # Panduan agent/developer
├── artisan                     # CLI Laravel
├── composer.json               # Dependensi PHP
├── package.json                # Dependensi JavaScript
├── tailwind.config.js          # Konfigurasi Tailwind
├── vite.config.js              # Konfigurasi Vite
├── phpunit.xml                 # Konfigurasi test runner
└── README.md                   # Dokumentasi ini
```

---

## Dokumentasi Proyek (`Docs-worksflow`)

Seluruh dokumen perencanaan dan analisis tersedia di folder `Docs-worksflow/`.

| File | Isi |
|---|---|
| [`PRD (1).md`](Docs-worksflow/PRD%20(1).md) | **Product Requirement Document**: latar belakang, tujuan, role, aturan bisnis wajib, daftar fitur & prioritas, alur utama, ERD ringkas, kebutuhan non-fungsional, tech stack, dan instrumen penilaian. |
| [`Analisis_Kebutuhan_Backlog_The_Nice_Park.md`](Docs-worksflow/Analisis_Kebutuhan_Backlog_The_Nice_Park.md) | Analisis kebutuhan klien dan penyusunan product backlog. |
| [`User_flow-ERD.md`](Docs-worksflow/User_flow-ERD.md) | **Single source of truth** untuk user flow, ERD, relasi database, dan technical analysis. |
| [`SDLC (1).md`](Docs-worksflow/SDLC%20(1).md) | Model SDLC yang dipakai (Agile–Scrum), tahapan, dan deliverable per sprint. |
| [`Pembelajaran-sertikom.md`](Docs-worksflow/Pembelajaran-sertikom.md) | Catatan pembelajaran untuk sidang: middleware, otorisasi, perhitungan harga, pembayaran, dsb., dengan rujukan file dan baris kode. |
| [`QnA-Sidang.md`](Docs-worksflow/QnA-Sidang.md) | Kumpulan tanya–jawab persiapan sidang. |

> Folder `plans/` berisi rencana implementasi teknis (animasi, review kesiapan sertifikasi, dsb.).

---

## Alur Sistem

### 1. Alur Tiket Umum

```mermaid
flowchart TD
    A[Landing page] --> B[Login / Registrasi]
    B --> C[Pilih kategori Umum]
    C --> D[Pilih tiket, tanggal kunjungan, jumlah 1-10]
    D --> E{Validasi server}
    E -- gagal --> D
    E -- lolos --> F[Hitung harga & diskon di server]
    F --> G[Pesanan dibuat: menunggu_pembayaran]
    G --> H[Redirect ke Midtrans Snap]
    H --> I[Webhook Midtrans diverifikasi signature]
    I --> J[Status pesanan menjadi lunas]
    J --> K[E-ticket & QR dibuat otomatis]
    K --> L[Riwayat pesanan / unduh PDF]
```

Aturan yang ditegakkan di server:
- Jumlah tiket umum **1–10** per pesanan.
- Maksimal **5 pesanan umum per akun per bulan** (direset tanggal 1).
- Tanggal kunjungan tidak boleh lampau dan tidak boleh tanggal tutup.
- Kuota harian dihitung dari pesanan berstatus `lunas`.
- Harga, diskon, dan total **selalu dihitung ulang di server** (input klien tidak dipercaya).
- Jika jumlah > 10, pengunjung diarahkan ke alur rombongan.

### 2. Alur Paket Rombongan / Sekolah

```mermaid
flowchart TD
    A[Login] --> B[Pilih kategori Rombongan]
    B --> C[Isi data sekolah, penanggung jawab, kontak, paket, tanggal, jumlah > 10]
    C --> D[Periksa kuota & hitung harga/diskon]
    D --> E[Isi biodata peserta: manual atau import CSV/Excel]
    E --> F{Jumlah peserta == jumlah tiket?}
    F -- tidak --> E
    F -- ya --> G[Pengajuan dibuat: menunggu_persetujuan]
    G --> H{Admin meninjau}
    H -- tolak --> I[Status ditolak + catatan_admin]
    H -- setujui --> J[Status disetujui / menunggu_pembayaran]
    J --> K[Midtrans Snap]
    K --> L[Webhook valid -> lunas]
    L --> M[E-ticket per siswa atau per rombongan]
```

Aturan yang ditegakkan di server:
- Rombongan wajib **> 10 tiket**.
- Pengajuan tidak bisa dibayar sebelum **disetujui admin**.
- Penolakan wajib menyertakan `catatan_admin` yang terlihat oleh pengaju.
- Jumlah baris biodata peserta **harus sama** dengan `jumlah_tiket`.
- E-ticket baru dibuat setelah pembayaran terverifikasi.

### 3. Alur Pembayaran & E-ticket

```mermaid
sequenceDiagram
    participant P as Pengunjung
    participant App as Aplikasi
    participant M as Midtrans
    participant W as Webhook

    P->>App: Klik bayar
    App->>App: Buat/ambil Pembayaran (pending)
    App->>M: Snap createTransaction(order_id, gross_amount)
    M-->>P: Halaman pembayaran
    P->>M: Selesaikan pembayaran
    M->>W: POST /webhook/midtrans
    W->>W: Verifikasi signature SHA-512
    W->>App: proses() dalam DB transaction + lock
    App->>App: Update pembayaran & pesanan = lunas
    App->>App: TiketGenerator membuat e-ticket
    P->>App: Lihat/unduh e-ticket
```

Poin penting:
- Status `lunas` **hanya** berasal dari webhook yang signature-nya valid (bukan callback browser).
- Proses webhook **idempotent**: pemeriksaan berulang tidak menggandakan tiket atau menurunkan status.
- `PembayaranService::sinkronkanDariGateway()` dapat mengecek status langsung ke Midtrans sebagai fallback.

### 4. Alur Validasi Tiket di Pintu Masuk

```mermaid
flowchart TD
    A[Admin buka halaman validasi] --> B[Scan / input kode tiket]
    B --> C{Kode ditemukan?}
    C -- tidak --> X[Tolak]
    C -- ya --> D{Sudah dipakai?}
    D -- ya --> X
    D -- tidak --> E{Tanggal kunjungan sesuai?}
    E -- tidak --> X
    E -- ya --> F[Tandai dipakai + catat divalidasi_oleh & dipakai_pada]
```

- Tiket aktif yang tanggal kunjungannya sudah lewat ditandai `kedaluwarsa` otomatis oleh command `tiket:kadaluarsa` (dijadwalkan setiap hari pukul 00:05).

### 5. Alur Admin Mengelola Pengajuan

1. Admin membuka `/admin/pengajuan`.
2. Meninjau detail pengajuan (sekolah, PJ, kontak, paket, tanggal, jumlah, peserta).
3. **Setujui** → status pesanan menjadi `disetujui` / `menunggu_pembayaran` dan tombol bayar aktif untuk pengaju.
4. **Tolak** → status `ditolak`, `catatan_admin` wajib diisi dan ditampilkan ke pengaju.

---

## Status Pesanan & Tiket

### Status `pesanan`

| Status | Arti |
|---|---|
| `menunggu_persetujuan` | Pengajuan rombongan menunggu tinjauan admin. |
| `disetujui` | Pengajuan disetujui, siap dibayar. |
| `menunggu_pembayaran` | Pesanan menunggu pembayaran (umum langsung ke sini). |
| `lunas` | Pembayaran terverifikasi. |
| `ditolak` | Pengajuan rombongan ditolak admin. |
| `kedaluwarsa` | Tidak dibayar sampai batas waktu / kedaluwarsa gateway. |

### Status `pembayaran`

`pending` → `berhasil` | `gagal` | `kedaluwarsa`

### Status `tiket`

`aktif` → `dipakai` | `kedaluwarsa`

---

## Model Data & Relasi

```text
users 1 ── N pesanan
tiket_paket 1 ── N pesanan
diskon 0..1 ── N pesanan
pesanan 1 ── 0..1 pengajuan_rombongan
pesanan 1 ── N peserta_rombongan
pesanan 1 ── N pembayaran
pesanan 1 ── N tiket
pesanan 1 ── N token_tiket
peserta_rombongan 0..1 ── 0..1 tiket
tiket_paket N ── N fasilitas (pivot)
```

| Tabel | Kolom penting |
|---|---|
| `users` | `nama`, `email` (unik), `password`, `no_hp`, `role` |
| `tiket_paket` | `nama`, `kategori` (`umum`/`rombongan`), `deskripsi`, `harga`, `kuota_harian`, `status_aktif` |
| `fasilitas` | `nama`, `deskripsi`, `gambar` |
| `diskon` | `admin_id`, `tiket_paket_id`, `tipe` (`persen`/`nominal`), `nilai`, periode, `status_aktif` |
| `pesanan` | `kode_pesanan` (unik), `user_id`, `tiket_paket_id`, `diskon_id`, `kategori`, `tanggal_kunjungan`, `jumlah_tiket`, `harga_satuan`, `potongan_diskon`, `total_bayar`, `status` |
| `pengajuan_rombongan` | `pesanan_id`, `nama_sekolah`, `penanggung_jawab`, `no_hp`, `mode_tiket`, `status`, `catatan_admin`, `ditinjau_pada` |
| `peserta_rombongan` | `pesanan_id`, `nama`, `kelas` |
| `pembayaran` | `pesanan_id`, `order_id_gateway` (unik), `metode`, `jumlah`, `status`, `dibayar_pada` |
| `tiket` | `pesanan_id`, `peserta_id`, `token_id`, `nama_pengunjung`, `kode_tiket` (unik), `jenis`, `status`, `dipakai_pada`, `divalidasi_oleh` |
| `token_tiket` | `pesanan_id`, `kode_token`, `jenis`, `kuota`, `terpakai`, `status` |
| `tanggal_tutup` | `tanggal` (unik), `keterangan` |
| `admin_activities` | Jejak aktivitas admin |

Catatan desain:
- Harga (`harga_satuan`, `potongan_diskon`, `total_bayar`) disimpan sebagai **snapshot** agar perubahan harga/diskon tidak mengubah pesanan lama.
- E-ticket per siswa = baris `tiket` dengan `peserta_id` terisi; e-ticket per rombongan = baris `tiket` `jenis = rombongan`.
- Distribusi token mendukung **satu token untuk semua tiket** (`grup`) atau **token terpisah per tiket** (`per_tiket`).

---

## Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | Laravel 13, PHP 8.3+ |
| Database | MySQL / SQLite |
| Frontend | Blade, Tailwind CSS, Vite, Alpine.js, SweetAlert2 |
| Pembayaran | Midtrans Snap + webhook verifikasi signature |
| PDF & QR | `barryvdh/laravel-dompdf`, `simplesoftwareio/simple-qrcode` |
| Import/Export | `maatwebsite/excel` |
| Autentikasi | Laravel Breeze |
| Testing | Pest PHP |
| Formatter | Laravel Pint |

---

## Instalasi

### Prasyarat
- PHP 8.3+ dan Composer
- Node.js & npm
- MySQL (atau SQLite)

### Langkah

1. Clone repositori:
   ```bash
   git clone <repository-url>
   cd The-Nice-PARK
   ```

2. Install dependensi:
   ```bash
   composer install
   npm install
   ```

3. Salin environment dan generate key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

   Atur minimal di `.env`:
   - `APP_URL`
   - `DB_CONNECTION` beserta `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
   - `KEY_MIDTRANS_SERVER_KEY`, `KEY_MIDTRANS_IS_PRODUCTION`
   - `MAIL_*` untuk verifikasi email

4. Migrasi dan seeding:
   ```bash
   php artisan migrate --seed
   ```

5. Build aset:
   ```bash
   npm run build
   ```

6. Jalankan aplikasi:
   ```bash
   php artisan serve
   ```

   Atau jalankan server, queue worker, dan Vite sekaligus:
   ```bash
   composer run dev
   ```

> Untuk menjalankan penjadwalan (kedaluwarsa tiket), gunakan `php artisan schedule:work` di terminal terpisah, atau cron `php artisan schedule:run` di production.

---

## Akun Uji

Dibuat oleh `DatabaseSeeder`:

| Role | Email | Password |
|---|---|---|
| Superadmin | `admin@thenicepark.test` | `password` |
| Pengunjung | `pengunjung@example.com` | `password` |

Seeder juga mengisi data fasilitas, tiket umum, paket rombongan, dan diskon contoh.

---

## Konfigurasi Midtrans & Webhook

```env
KEY_MIDTRANS_SERVER_KEY=<server-key-anda>
KEY_MIDTRANS_IS_PRODUCTION=false
```

- `PembayaranService` membuat transaksi Snap dengan `order_id` unik dan `gross_amount` sesuai total di server.
- `PaymentWebhookController` menerima `POST /webhook/midtrans` dan memverifikasi signature SHA-512 dengan `hash_equals`.
- Atur **Payment Notification URL** di dashboard Midtrans ke:
  ```text
  {APP_URL}/webhook/midtrans
  ```
- Jangan commit `.env` atau Server Key asli. Gunakan `.env.example` sebagai template.

---

## Pengujian

```bash
vendor/bin/pest
```

Menjalankan berkas tertentu:

```bash
vendor/bin/pest tests/Feature/UserAreaTest.php
```

Atau melalui Artisan:

```bash
php artisan test --compact
```

---

## Format Kode

Proyek menggunakan Laravel Pint. Setelah mengubah berkas PHP:

```bash
vendor/bin/pint --dirty --format agent
```

---

## Lisensi

MIT License.
