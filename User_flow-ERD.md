# User Flow & ERD — The Nice Park

Dokumen ini berisi dua alur user flow (paket umum dan paket rombongan) serta catatan database (entitas, atribut, kunci, skema, relasi) untuk aplikasi The Nice Park.

---

## 1. User Flow Alur Umum (Tiket Paket Umum / Individu)

Alur ini berlaku untuk paket dengan kategori `umum`, maksimal 10 tiket per pesanan, tidak perlu persetujuan admin.

### Langkah-langkah

1. **Landing Page** (`/`)
   - Pengunjung membuka halaman utama.
   - Terdapat daftar paket tiket (umum dan rombongan), fasilitas, dan diskon aktif.
   - Tombol "Pesan tiket" mengarah ke halaman pemesanan.

2. **Pilihan Kategori Paket** (`GET /akun/pesan`)
   - Pengguna yang sudah login memilih paket tiket umum.
   - Sistem memeriksa batas maksimal 5 pesanan umum per akun per bulan.
   - Jika kuota penuh, pengunjung diarahkan ke pengajuan rombongan.

3. **Checkout Paket Umum** (`GET /akun/pesan`, lalu form POST `/pesan/{tiketPaket}`)
   - Pilih paket tiket umum dari daftar yang tersedia.
   - Tentukan tanggal kunjungan (tidak boleh lampau, tidak boleh tanggal tutup).
   - Tentukan jumlah tiket (1–10).
   - Sistem memeriksa kuota harian paket pada tanggal tersebut.
   - Diskon terbaik diterapkan otomatis (berdasarkan tanggal dan jumlah tiket).
   - Simulasi total ditampilkan sebelum submit.

4. **Buat Pesanan** (`POST /pesan/{tiketPaket}`)
   - `PesananController@store` membuat pesanan dengan status `menunggu_pembayaran`.
   - Harga, diskon, dan total dihitung di server (`HitungHargaService`), bukan dari input form.
   - Kode pesanan di-generate otomatis (format `TNP-YYYYMMDD-XXXXXX`).

5. **Pembayaran** (`GET /pembayaran/{pesanan}`, `POST /pembayaran/{pesanan}`)
   - Pengunjung dialihkan ke Midtrans Snap untuk pembayaran.
   - Record `pembayaran` dibuat dengan status `pending`.
   - Setelah pembayaran berhasil, webhook Midtrans (`POST /webhook/midtrans`) memproses notifikasi.
   - `PembayaranService@proses` mengupdate status pembayaran ke `berhasil` dan pesanan ke `lunas`.
   - `TiketGenerator` membuat e-tiket (jumlah = jumlah_tiket, jenis `individu`, status `aktif`).

6. **E-Tiket Tersedia** (`GET /tiket/{tiket}`, `GET /tiket/{tiket}/pdf`)
   - Pengunjung bisa mengunduh PDF e-tiket dengan QR code.
   - Status tiket berubah menjadi `dipakai` setelah divalidasi petugas loket (`admin.validasi-tiket`).

7. **Riwayat Pesanan** (`GET /riwayat`, `GET /riwayat/{pesanan}`)
   - Pengunjung melihat semua pesanan dan statusnya.

---

## 2. User Flow Alur Rombongan (Tiket Paket Sekolah / Grup)

Alur ini berlaku untuk paket dengan kategori `rombongan`, lebih dari 10 peserta, memerlukan persetujuan admin sebelum pembayaran.

### Langkah-langkah

1. **Pilih Paket Rombongan** (`GET /pesan/rombongan`)
   - Pengunjung memilih paket tiket kategori rombongan.
   - Diarahkan ke form pengajuan rombongan (`GET /pesan/rombongan/create`).

2. **Isi Data Pengajuan Rombongan** (`POST /pesan/rombongan/periksa`)
   - Isi: paket tiket rombongan, tanggal kunjungan, jumlah peserta (min 11), nama sekolah, penanggung jawab, no HP, mode tiket (per peserta atau per rombongan).
   - Sistem memeriksa kuota harian dan tanggal tutup.
   - Diskon diterapkan otomatis.
   - Data disimpan dalam sesi sebagai draft.

3. **Lengkapi Biodata Peserta** (`POST /pesan/rombongan/peserta`)
   - Upload file Excel/CSV atau isi manual nama dan kelas setiap peserta.
   - Jumlah biodata harus sama dengan jumlah tiket yang diajukan.
   - Sistem menyimpan data peserta ke tabel `peserta_rombongan`.

4. **Buat Pesanan Rombongan** (`POST /pesan/rombongan/peserta`)
   - `RombonganController@simpanPeserta` membuat pesanan dengan status `menunggu_persetujuan` dan kategori `rombongan`.
   - Membuat record `pengajuan_rombongan` (status `diajukan`).
   - Membuat record `peserta_rombongan` untuk setiap biodata.
   - Sesi draft dihapus.

5. **Tinjauan Admin** (`GET /admin/pengajuan`, `POST /admin/pengajuan/{pesanan}/setujui` atau `/tolak`)
   - Admin melihat daftar pengajuan rombongan yang statusnya `diajukan`.
   - **Setujui**: status pengajuan berubah `disetujui`, pesanan berubah `menunggu_pembayaran`. Admin dapat melakukan pembayaran.
   - **Tolak**: status pengajuan `ditolak`, pesanan `ditolak`, catatan admin disimpan.

6. **Pembayaran Rombongan** (setelah disetujui)
   - Hanya dapat dilakukan jika status pesanan `menunggu_pembayaran`.
   - Alur pembayaran sama dengan umum (Midtrans → webhook → lunas).

7. **Generate E-Tiket Rombongan** (setelah lunas)
   - Jika mode `per_rombongan`: satu tiket jenis `rombongan` untuk seluruh grup.
   - Jika mode `per_peserta`: satu tiket jenis `individu` per peserta, terkait dengan `peserta_rombongan`.
   - Unduh PDF rombongan (`GET /riwayat/{pesanan}/pdf-rombongan`).

8. **Validasi Tiket di Loket** (`GET /admin/validasi-tiket`, `POST /admin/validasi-tiket`)
   - Petugas memasukkan kode tiket.
   - Sistem memeriksa: tiket ditemukan, pembayaran lunas, tanggal kunjungan hari ini, status tiket belum dipakai.
   - Tiket ditandai `dipakai` dan `divalidasi_oleh` diisi.

9. **Ubah Data Peserta** (`POST /riwayat/{pesanan}/peserta/{peserta}`)
   - Pengunjung dapat mengubah nama/kelas peserta sebelum hari kunjungan lewat.

---

## 3. Catatan Database (ERD)

### Tabel: `users` (pengguna / admin / pengunjung)

| Atribut | Tipe | Null | Default | Keterangan |
|---------|------|------|---------|------------|
| id | bigIncrements | NO | — | Primary Key |
| nama | string | NO | — | (di-rename dari `name`) |
| email | string | NO | unique | |
| email_verified_at | timestamp | YES | null | |
| password | string | NO | — | hashed |
| remember_token | string | YES | null | |
| role | string | NO | `pengunjung` | `superadmin`, `admin`, `pengunjung` |
| no_hp | string(20) | YES | null | |
| created_at | timestamp | YES | — | |
| updated_at | timestamp | YES | — | |

**Relasi:**
- `users` 1:N `pesanan` (user_id → users.id)
- `users` 1:N `diskon` (admin_id → users.id)
- `users` 1:N `admin_activities` (actor_id → users.id)

---

### Tabel: `tiket_paket` (paket tiket)

| Atribut | Tipe | Null | Default | Keterangan |
|---------|------|------|---------|------------|
| id | bigIncrements | NO | — | Primary Key |
| nama | string | NO | — | |
| kategori | string | NO | — | index; `umum` atau `rombongan` |
| deskripsi | text | YES | null | |
| harga | unsignedInteger | NO | — | |
| kuota_harian | unsignedInteger | NO | — | |
| status_aktif | boolean | NO | true | |
| created_at | timestamp | YES | — | |
| updated_at | timestamp | YES | — | |

**Relasi:**
- `tiket_paket` 1:N `pesanan` (tiket_paket_id → tiket_paket.id)
- `tiket_paket` N:M `fasilitas` via pivot `fasilitas_tiket_paket`
- `tiket_paket` 1:N `diskon` (tiket_paket_id → tiket_paket.id)

---

### Tabel: `diskon`

| Atribut | Tipe | Null | Default | Keterangan |
|---------|------|------|---------|------------|
| id | bigIncrements | NO | — | Primary Key |
| admin_id | bigUnsigned | YES | null | FK → users.id (nullOnDelete) |
| tiket_paket_id | bigUnsigned | NO | — | FK → tiket_paket.id (cascadeOnDelete) |
| nama | string | NO | — | |
| tipe | string | NO | — | `persen` atau `nominal` |
| nilai | unsignedInteger | NO | — | |
| tanggal_mulai | date | NO | — | |
| tanggal_selesai | date | NO | — | |
| status_aktif | boolean | NO | true | |
| created_at | timestamp | YES | — | |
| updated_at | timestamp | YES | — | |

**Relasi:**
- `diskon` N:1 `users` (admin_id → users.id)
- `diskon` N:1 `tiket_paket` (tiket_paket_id → tiket_paket.id)
- `diskon` 1:N `pesanan` (diskon_id → diskon.id)

---

### Tabel: `pesanan`

| Atribut | Tipe | Null | Default | Keterangan |
|---------|------|------|---------|------------|
| id | bigIncrements | NO | — | Primary Key |
| kode_pesanan | string | NO | unique | Format `TNP-YYYYMMDD-XXXXXX` |
| user_id | bigUnsigned | NO | — | FK → users.id (cascadeOnDelete) |
| tiket_paket_id | bigUnsigned | NO | — | FK → tiket_paket.id (restrictOnDelete) |
| diskon_id | bigUnsigned | YES | null | FK → diskon.id (nullOnDelete) |
| kategori | string | NO | — | index; `umum` atau `rombongan` |
| tanggal_kunjungan | date | NO | — | |
| jumlah_tiket | unsignedSmallInteger | NO | — | |
| harga_satuan | unsignedInteger | NO | — | Snapshot harga pada saat pesanan dibuat |
| potongan_diskon | unsignedInteger | NO | 0 | |
| total_bayar | unsignedInteger | NO | — | |
| status | string | NO | `menunggu_pembayaran` | index; `menunggu_persetujuan`, `disetujui`, `menunggu_pembayaran`, `lunas`, `ditolak`, `kedaluwarsa` |
| created_at | timestamp | YES | — | |
| updated_at | timestamp | YES | — | |

**Index komposit:** `[tiket_paket_id, tanggal_kunjungan, status]`

**Relasi:**
- `pesanan` N:1 `users` (user_id → users.id)
- `pesanan` N:1 `tiket_paket` (tiket_paket_id → tiket_paket.id)
- `pesanan` N:1 `diskon` (diskon_id → diskon.id)
- `pesanan` 1:N `pembayaran` (pesanan_id → pesanan.id)
- `pesanan` 1:N `tiket` (pesanan_id → pesanan.id)
- `pesanan` 1:N `peserta_rombongan` (pesanan_id → pesanan.id)
- `pesanan` 1:1 `pengajuan_rombongan` (pesanan_id → pesanan.id)

---

### Tabel: `pembayaran`

| Atribut | Tipe | Null | Default | Keterangan |
|---------|------|------|---------|------------|
| id | bigIncrements | NO | — | Primary Key |
| pesanan_id | bigUnsigned | NO | — | FK → pesanan.id (cascadeOnDelete) |
| order_id_gateway | string | NO | unique | Order ID Midtrans |
| metode | string | YES | null | |
| jumlah | unsignedInteger | NO | — | |
| status | string | NO | `pending` | index; `pending`, `berhasil`, `gagal`, `kedaluwarsa` |
| dibayar_pada | timestamp | YES | null | |
| created_at | timestamp | YES | — | |
| updated_at | timestamp | YES | — | |

**Relasi:**
- `pembayaran` N:1 `pesanan` (pesanan_id → pesanan.id)

---

### Tabel: `tiket`

| Atribut | Tipe | Null | Default | Keterangan |
|---------|------|------|---------|------------|
| id | bigIncrements | NO | — | Primary Key |
| pesanan_id | bigUnsigned | NO | — | FK → pesanan.id (cascadeOnDelete) |
| peserta_id | bigUnsignedBig | YES | null | FK → peserta_rombongan.id (nullOnDelete) |
| divalidasi_oleh | bigUnsigned | YES | null | FK → users.id (nullOnDelete) |
| kode_tiket | string | NO | unique | Format `TKT-XXXXXXXXXX` |
| jenis | string | NO | `individu` | `individu` atau `rombongan` |
| status | string | NO | `aktif` | index; `aktif`, `dipakai` |
| dipakai_pada | timestamp | YES | null | |
| created_at | timestamp | YES | — | |
| updated_at | timestamp | YES | — | |

**Relasi:**
- `tiket` N:1 `pesanan` (pesanan_id → pesanan.id)
- `tiket` N:1 `peserta_rombongan` (peserta_id → peserta_rombongan.id)
- `tiket` N:1 `users` (divalidasi_oleh → users.id)

---

### Tabel: `peserta_rombongan` (peserta dalam paket rombongan)

| Atribut | Tipe | Null | Default | Keterangan |
|---------|------|------|---------|------------|
| id | bigIncrements | NO | — | Primary Key |
| pesanan_id | bigUnsigned | NO | — | FK → pesanan.id (cascadeOnDelete) |
| nama | string | NO | — | |
| kelas | string | YES | null | |
| created_at | timestamp | YES | — | |
| updated_at | timestamp | YES | — | |

**Relasi:**
- `peserta_rombongan` N:1 `pesanan` (pesanan_id → pesanan.id)
- `peserta_rombongan` 1:1 `tiket` (peserta_id → tiket.peserta_id)

---

### Tabel: `pengajuan_rombongan` (pengajuan grup sekolah)

| Atribut | Tipe | Null | Default | Keterangan |
|---------|------|------|---------|------------|
| id | bigIncrements | NO | — | Primary Key |
| pesanan_id | bigUnsigned | NO | unique | FK → pesanan.id (cascadeOnDelete) |
| admin_id | bigUnsigned | YES | null | FK → users.id (nullOnDelete) |
| nama_sekolah | string | NO | — | |
| penanggung_jawab | string | NO | — | |
| no_hp | string(20) | NO | — | |
| mode_tiket | string | NO | `per_peserta` | `per_peserta` atau `per_rombongan` |
| status | string | NO | `diajukan` | index; `diajukan`, `disetujui`, `ditolak` |
| catatan_admin | text | YES | null | |
| ditinjau_pada | timestamp | YES | null | |
| created_at | timestamp | YES | — | |
| updated_at | timestamp | YES | — | |

**Relasi:**
- `pengajuan_rombongan` 1:1 `pesanan` (pesanan_id → pesanan.id)
- `pengajuan_rombongan` N:1 `users` (admin_id → users.id)

---

### Tabel: `fasilitas`

| Atribut | Tipe | Null | Default | Keterangan |
|---------|------|------|---------|------------|
| id | bigIncrements | NO | — | Primary Key |
| nama | string | NO | unique | |
| deskripsi | text | YES | null | |
| gambar | string | YES | null | |
| created_at | timestamp | YES | — | |
| updated_at | timestamp | YES | — | |

**Relasi:**
- `fasilitas` N:M `tiket_paket` via pivot `fasilitas_tiket_paket`

---

### Tabel: `fasilitas_tiket_paket` (pivot many-to-many)

| Atribut | Tipe | Null | Default | Keterangan |
|---------|------|------|---------|------------|
| id | bigIncrements | NO | — | Primary Key |
| fasilitas_id | bigUnsigned | NO | — | FK → fasilitas.id (cascadeOnDelete) |
| tiket_paket_id | bigUnsigned | NO | — | FK → tiket_paket.id (cascadeOnDelete) |
| unique | [fasilitas_id, tiket_paket_id] | | | |
| created_at | timestamp | YES | — | |
| updated_at | timestamp | YES | — | |

---

### Tabel: `tanggal_tutup` (tanggal taman tutup)

| Atribut | Tipe | Null | Default | Keterangan |
|---------|------|------|---------|------------|
| id | bigIncrements | NO | — | Primary Key |
| tanggal | date | NO | unique | |
| keterangan | string | YES | null | |
| created_at | timestamp | YES | — | |
| updated_at | timestamp | YES | — | |

---

### Tabel: `admin_activities` (log aktivitas admin)

| Atribut | Tipe | Null | Default | Keterangan |
|---------|------|------|---------|------------|
| id | bigIncrements | NO | — | Primary Key |
| actor_id | bigUnsigned | YES | null | FK → users.id (nullOnDelete) |
| actor_nama | string | NO | — | |
| aksi | string(30) | NO | — | `menambahkan`, `memperbarui`, `menghapus` |
| subjek_id | bigUnsignedBig | YES | null | |
| subjek_nama | string | NO | — | |
| created_at | timestamp | YES | — | |
| updated_at | timestamp | YES | — | |

---

### Tabel: `password_reset_tokens` (bawaan Laravel)

| Atribut | Tipe | Null | Default | Keterangan |
|---------|------|------|---------|------------|
| email | string | NO | primary | |
| token | string | NO | — | |
| created_at | timestamp | YES | null | |

---

### Tabel: `sessions` (bawaan Laravel)

| Atribut | Tipe | Null | Default | Keterangan |
|---------|------|------|---------|------------|
| id | string | NO | primary | |
| user_id | bigUnsigned | YES | index | nullable |
| ip_address | string(45) | YES | null | |
| user_agent | text | YES | null | |
| payload | longText | NO | — | |
| last_activity | integer | NO | index | |

---

### Diagram Relasi (teks)

```
users (1) ──< (N) pesanan
users (1) ──< (N) diskon (admin)
users (1) ──< (N) admin_activities (actor)

tiket_paket (1) ──< (N) pesanan
tiket_paket (N) <──> (M) fasilitas (via pivot fasilitas_tiket_paket)
tiket_paket (1) ──< (N) diskon

diskon (1) ──< (N) pesanan

pesanan (1) ──< (N) pembayaran
pesanan (1) ──< (N) tiket
pesanan (1) ──< (N) peserta_rombongan
pesanan (1) ──< (1) pengajuan_rombongan

pembayaran (1) ── (1) pesanan
tiket (1) ── (1) pesanan
tiket (N) ── (1) peserta_rombongan
tiket (N) ── (1) users (divalidasi_oleh)

peserta_rombongan (1) ──< (N) pesanan
peserta_rombongan (1) ──< (1) tiket

pengajuan_rombongan (1) ── (1) pesanan
pengajuan_rombongan (N) ── (1) users (admin)

fasilitas (N) <──> (M) tiket_paket
```

---

### Status & Konstanta Penting

**Pesanan::STATUS:**
- `menunggu_persetujuan` — rombongan belum disetujui admin
- `disetujui` — rombongan disetujui (belum pernah digunakan, sekarang langsung menunggu_pembayaran setelah approve)
- `menunggu_pembayaran` — menunggu pembayaran Midtrans
- `lunas` — pembayaran berhasil, tiket terbit
- `ditolak` — ditolak admin
- `kedaluwarsa` — pembayaran kadaluwarsa

**Pembayaran::STATUS:**
- `pending`, `berhasil`, `gagal`, `kedaluwarsa`

**Tiket::JENIS:**
- `individu`, `rombongan`

**Tiket::STATUS:**
- `aktif`, `dipakai`

**PengajuanRombongan::STATUS:**
- `diajukan`, `disetujui`, `ditolak`

**PengajuanRombongan::MODE_TIKET:**
- `per_peserta`, `per_rombongan`

**TiketPaket::KATEGORI:**
- `umum`, `rombongan`

**Diskon::TIPE:**
- `persen`, `nominal`

**User::ROLE:**
- `superadmin`, `admin`, `pengunjung`

**Batasan:**
- Umum: maksimal 10 tiket per pesanan, maksimal 5 pesanan per akun per bulan.
- Rombongan: minimal 11 peserta, memerlukan persetujuan admin sebelum pembayaran.
