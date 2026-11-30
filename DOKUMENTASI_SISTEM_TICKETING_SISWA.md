# DOKUMENTASI PROJECT
# SISTEM TICKETING SISWA SMK INFORMATIKA PESAT

> **Catatan:** Dokumen ini adalah TEMPLATE / CONTOH berdasarkan permintaan Anda. Silakan isi bagian-bagian yang berwarna **[ISI DISINI]** dengan data asli project Anda. Jika ada bagian yang belum ada, tandai dengan "Belum tersedia" dan jangan mengarang.

---

## 1. JUDUL DAN TUJUAN PROJECT

### Judul Project
Sistem Ticketing Siswa SMK Informatika Pesat

### Tujuan Project
[ISI DISINI] – Contoh: Membuat sistem digital untuk mengelola permintaan bantuan teknis, keluhan, atau laporan siswa terhadap sekolah sehingga lebih terorganisir dan cepat ditangani.

### Manfaat Project
[ISI DISINI] – Contoh:
- Siswa dapat mengajukan tiket keluhan atau permintaan kapan saja.
- Guru / admin dapat menanggapi dan memantau status tiket.
- Semua permintaan tercatat terstruktur, tidak hilang atau lupa ditangani.

---

## 2. PROJECT OVERVIEW

[ISI DISINI] – Jelaskan secara singkat apa itu sistem ini, untuk apa, dan siapa yang menggunakannya.

Contoh:
> Sistem Ticketing Siswa adalah aplikasi web yang memungkinkan siswa SMK Informatika Pesat untuk membuat tiket keluhan, permintaan, atau laporan masalah terkait kegiatan sekolah (misalnya: kendala jaringan Wi-Fi, komputer lab rusak, kebutuhan peralatan praktikum, dll.). Setiap tiket akan ditangani oleh admin atau petugas teknis, dan siswa dapat memantau status pengolahan tiket dari dashboardnya.

---

## 3. ALASAN DAN MANFAAT PEMBUATAN SISTEM

### Alasan
[ISI DISINI] – Contoh:
- Sebelumnya keluhan siswa hanya via buku catatan atau lisan yang mudah hilang.
- Tidak ada sistem terpusat untuk mencatat dan memprioritaskan keluhan.
- Sulit memantau seberapa cepat keluhan ditangani.

### Manfaat bagi Sekolah
[ISI DISINI] – Contoh:
- Data keluhan tercatat rapi dan dapat dievaluasi.
- Respons admin terhadap keluhan lebih cepat dan terukur.
- Dapat dibuat laporan bulanan tentang jenis masalah yang sering terjadi.

### Manfaat bagi Siswa
[ISI DISINI] – Contoh:
- Mengajukan keluhan kapan saja melalui komputer atau HP.
- Mengetahui status keluhan (belum diproses, sedang diproses, selesai).
- Tidak perlu datang langsung ke kantor admin untuk melaporkan masalah kecil.

---

## 4. TAHAPAN PRE-DEVELOPMENT

[ISI DISINI] – Jelaskan apa yang dilakukan sebelum coding dimulai.

Contoh tahapan:
1. **Wawancara kebutuhan** – Mengumpulkan informasi dari guru dan siswa tentang masalah yang sering dihadapi.
2. **Analisis kebutuhan functional** – Menentukan fitur apa saja yang harus ada dalam sistem.
3. **Desain ERD** – Membuat diagram relasi antar tabel database.
4. **Desain User Flow** – Menggambar alur pengguna dari awal sampai akhir.
5. **Pemilihan teknologi** – Menentukan bahasa pemrograman, framework, dan database yang akan digunakan.

---

## 5. BACKLOG DAN PERENCANAAN FITUR

### Fitur Utama (MVP)
[ISI DISINI] – Contoh:
- [ ] Login dan Register untuk siswa dan admin
- [ ] Buat tiket baru
- [ ] Lihat daftar tiket pribadi (siswa)
- [ ] Lihat semua tiket (admin)
- [ ] Ubah status tiket (admin)
- [ ] Balas / beri komentar pada tiket

### Fitur Lanjutan (Backlog)
[ISI DISINI] – Contoh:
- [ ] Notifikasi email ketika status tiket berubah
- [ ] Upload bukti foto pada tiket
- [ ] Kategorikan tiket (Teknis, Administrasi, Keamanan, dll.)
- [ ] Prioritas tiket (Rendah, Sedang, Tinggi, Darurat)

---

## 6. ENTITY RELATIONSHIP DIAGRAM (ERD)

### Deskripsi ERD
[ISI DISINI] – Jelaskan tabel-tabel yang ada dan hubungannya.

Contoh tabel:
| Tabel | Keterangan |
|-------|------------|
| users | Data pengguna (siswa dan admin) |
| tickets | Data tiket yang dibuat siswa |
| categories | Kategori tiket (misalnya: Jaringan, Hardware, Administrasi) |
| comments | Balasan atau komentar pada tiket |

### Relasi Antar Tabel
[ISI DISINI] – Contoh:
- Satu `user` dapat membuat banyak `ticket` (One to Many).
- Satu `ticket` hanya memiliki satu `category` (Many to One).
- Satu `ticket` dapat memiliki banyak `comment` (One to Many).

> **Istilah teknis:**
> - **ERD** = Entity Relationship Diagram, gambar yang menunjukkan tabel database dan hubungan antar tabel.
> - **Primary Key** = Kolom id unik di setiap tabel.
> - **Foreign Key** = Kolom yang merujuk ke primary key tabel lain.

---

## 7. USER FLOW

### Alur Siswa
[ISI DISINI] – Contoh:
1. Siswa membuka halaman login.
2. Siswa masuk dengan email dan password.
3. Di dashboard, siswa klik tombol "Buat Tiket Baru".
4. Siswa mengisi judul, deskripsi, dan memilih kategori.
5. Siswa mengirim tiket.
6. Sistem memberikan konfirmasi tiket berhasil dibuat.
7. Siswa dapat melihat status tiket di halaman "Tiket Saya".

### Alur Admin
[ISI DISINI] – Contoh:
1. Admin login ke dashboard admin.
2. Admin melihat daftar semua tiket masuk.
3. Admin memilih satu tiket dan mengubah status menjadi "Sedang Diproses".
4. Admin memberikan balasan atau solusi.
5. Admin mengubah status menjadi "Selesai".
6. Siswa menerima notifikasi bahwa tiketnya sudah selesai.

---

## 8. TAHAPAN DESIGN

[ISI DISINI] – Jelaskan bagaimana tampilan dirancang.

Contoh:
1. **Wireframe** – Menggambar sketsa halaman secara kasar (kertas atau tool digital).
2. **Mockup UI** – Membuat desain warna, tipografi, dan komponen tampilan.
3. **Responsif** – Memastikan tampilan baik di komputer dan HP.
4. **Implementasi UI** – Mengubah desain menjadi kode HTML, CSS, dan JavaScript.

---

## 9. FITUR-FITUR SISTEM

### Untuk Siswa
- Login / Register
- Buat tiket baru
- Lihat daftar tiket sendiri
- Lihat detail tiket dan balasan admin
- Ubah profil

### Untuk Admin
- Login
- Lihat semua tiket
- Ubah status tiket (Baru → Diproses → Selesai)
- Beri balasan pada tiket
- Kelola data pengguna

### Untuk Super Admin
[ISI DISINI] – Contoh: Kelola admin, hapus akun, export laporan.

---

## 10. DEMO HASIL DEVELOPMENT

[ISI DISINI] – Sertakan:
- Screenshot halaman login
- Screenshot dashboard siswa
- Screenshot form buat tiket
- Screenshot dashboard admin
- Link video demo (jika ada)

---

## 11. PENJELASAN ISTILAH TEKNIS (UNTUK PEMULA)

| Istilah | Penjelasan Sederhana | Contoh dalam Ticketing |
|---------|---------------------|------------------------|
| CRUD | Create, Read, Update, Delete – operasi dasar data | Buat tiket (Create), lihat tiket (Read), edit profil (Update), hapus tiket (Delete) |
| Authentication | Proses verifikasi siapa pengguna | Login dengan email dan password |
| Authorization | Proses menentukan apa yang boleh dilakukan pengguna | Siswa hanya bisa lihat tiket sendiri, admin bisa lihat semua |
| Database | Tempat menyimpan data secara terstruktur | Menyimpan data siswa, tiket, dan balasan |
| API | Jembatan agar dua sistem bisa saling berkomunikasi | Aplikasi HP meminta data tiket ke server |
| Primary Key | Kolom id unik yang membedakan setiap baris data | `id` pada tabel users |
| Foreign Key | Kolom yang menghubungkan satu tabel ke tabel lain | `user_id` pada tabel tickets merujuk ke `id` pada users |
| User Flow | Alur langkah-langkah pengguna dalam menggunakan sistem | Dari login sampai tiket selesai ditangani |

---

## 12. SCRIPT PRESENTASI (CONTOH)

### Halaman 1: Judul
**Apa yang harus Anda jelaskan:** Nama project, nama Anda, kelas, dan jurusan.
**Contoh kalimat:** "Assalamualaikum wr wb. Saya [Nama Anda] dari kelas XII RPL, SMK Informatika Pesat. Saya akan mempresentasikan project saya yang berjudul Sistem Ticketing Siswa."
**Poin penting:** Ucapan selamat, nama lengkap, dan judul project dengan jelas.
**Pertanyaan penguji:** "Mengapa Anda memilih judul ini?"

### Halaman 2: Latar Belakang / Masalah
**Apa yang harus Anda jelaskan:** Masalah apa yang ingin diselesaikan sistem ini.
**Contoh kalimat:** "Saat ini, siswa masih melaporkan masalah secara manual atau lisan, sehingga mudah hilang dan tidak tercatat dengan terstruktur."
**Poin penting:** Sebutkan masalah nyata, tidak hanya asumsi.
**Pertanyaan penguji:** "Bagaimana jika siswa tidak punya akses internet?"

### Halaman 3: Tujuan dan Manfaat
**Apa yang harus Anda jelaskan:** Apa yang ingin dicapai dan siapa saja yang mendapat manfaat.
**Contoh kalimat:** "Tujuan utama adalah memudahkan siswa melaporkan masalah dan memudahkan sekolah dalam menanggapi laporan tersebut."
**Poin penting:** Sebutkan manfaat bagi siswa dan sekolah secara terpisah.
**Pertanyaan penguji:** "Siapa saja pengguna sistem ini?"

### Halaman 4: ERD dan Database
**Apa yang harus Anda jelaskan:** Tabel-tabel dalam database dan hubungan antar tabel.
**Contoh kalimat:** "Saya memiliki empat tabel utama: users, tickets, categories, dan comments. Satu user bisa membuat banyak ticket."
**Poin penting:** Sebutkan primary key dan foreign key secara jelas.
**Pertanyaan penguji:** "Apa bedanya primary key dan foreign key?"

### Halaman 5: User Flow
**Apa yang harus Anda jelaskan:** Langkah-langkah pengguna menggunakan sistem.
**Contoh kalimat:** "Pertama, siswa login. Kemudian dia buat tiket baru. Admin menerima tiket dan mengubah statusnya."
**Poin penting:** Jelaskan alur dari kedua sisi (siswa dan admin).
**Pertanyaan penguji:** "Apa yang terjadi jika admin lupa password?"

### Halaman 6: Fitur Sistem
**Apa yang harus Anda jelaskan:** Fitur apa saja yang sudah dibuat dan yang masih dalam perencanaan.
**Contoh kalimat:** "Fitur yang sudah selesai: login, buat tiket, lihat daftar tiket, dan ubah status tiket. Fitur yang masih rencana: notifikasi email."
**Poin penting:** Bedakan fitur sudah selesai dengan rencana depan.
**Pertanyaan penguji:** "Fitur mana yang paling sulit dibuat?"

### Halaman 7: Tampilan Sistem (Demo)
**Apa yang harus Anda jelaskan:** Tunjukkan langsung aplikasi berjalan.
**Contoh kalimat:** "Ini adalah halaman login. Setelah login, siswa akan melihat dashboard dengan daftar tiketnya."
**Poin penting:** Pastikan demo berjalan lancar, jangan sampai error saat presentasi.
**Pertanyaan penguji:** "Apakah sistem ini bisa diakses melalui HP?"

### Halaman 8: Kendala dan Solusi
**Apa yang harus Anda jelaskan:** Kesulitan saat pembuatan dan bagaimana Anda mengatasinya.
**Contoh kalimat:** "Saya kesulitan dalam mengatur relasi antar tabel database, tetapi akhirnya saya solved dengan cara menambahkan foreign key yang tepat."
**Poin penting:** Jujur tentang kendala, jangan mengatakan tidak ada masalah sama sekali.
**Pertanyaan penguji:** "Apa yang akan Anda kembangkan lagi di masa depan?"

### Halaman 9: Penutup
**Apa yang harus Anda jelaskan:** Kesimpulan dan terima kasih.
**Contoh kalimat:** "Demikian presentasi project saya. Terima kasih atas perhatiannya. Wassalamualaikum wr wb."
**Poin penting:** Akhiri dengan sopan dan siap menerima pertanyaan.

---

## 13. PERTANYAAN PENGUJI DAN CONTOH JAWABAN

### Pertanyaan 1: Apa itu CRUD? Jelaskan satu per satu dengan contoh dalam project Anda.
**Contoh jawaban yang baik:**
"CRUD adalah singkatan dari Create, Read, Update, dan Delete. Dalam sistem ticketing ini:
- **Create**: Siswa membuat tiket baru melalui form.
- **Read**: Siswa dan admin melihat daftar tiket.
- **Update**: Admin mengubah status tiket dari 'Baru' menjadi 'Selesai'.
- **Delete**: Admin menghapus tiket yang tidak valid atau duplikat."

### Pertanyaan 2: Apa bedanya Authentication dan Authorization?
**Contoh jawaban yang baik:**
"Authentication adalah memastikan siapa seseorang, misalnya saat login dengan email dan password. Authorization adalah menentukan apa yang boleh dilakukan seseorang setelah login, misalnya siswa hanya bisa melihat tiketnya sendiri, sedangkan admin bisa melihat semua tiket."

### Pertanyaan 3: Jelaskan ERD dan relasi antar tabel dalam project Anda.
**Contoh jawaban yang baik:**
"ERD adalah diagram yang menunjukkan tabel database dan hubungan antar tabel. Dalam project ini, tabel users terkait dengan tabel tickets melalui foreign key user_id. Artinya satu user bisa memiliki banyak ticket, namun satu ticket hanya milik satu user."

### Pertanyaan 4: Bagaimana sistem ini melindungi data siswa?
**Contoh jawaban yang baik:**
"Sistem menggunakan login agar hanya pengguna terdaftar yang bisa mengakses. Setiap siswa hanya bisa melihat tiketnya sendiri, tidak bisa melihat tiket siswa lain. Password disimpan dalam bentuk terenkripsi (hash), bukan teks biasa."

### Pertanyaan 5: Apa kendala terbesar saat membuat project ini dan bagaimana Anda mengatasinya?
**Contoh jawaban yang baik:**
"Kendala terbesar adalah mengatur relasi antar tabel database, terutama saat menampilkan data tiket beserta nama pembuatnya. Saya mengatasinya dengan mempelajari JOIN dalam SQL dan menggunakan Eloquent relationship di Laravel."

---

## 14. DAFTAR MATERI WAJIB DIKUASAI

1. Dasar-dasar HTML, CSS, dan JavaScript
2. Konsep database relasional (tabel, kolom, relasi)
3. SQL dasar (SELECT, INSERT, UPDATE, DELETE, JOIN)
4. Konsep CRUD
5. Authentication dan Authorization
6. ERD dan cara membuatnya
7. User Flow dan cara menggambarkannya
8. Framework yang digunakan (Laravel / PHP / lain)
9. Cara menjalankan project secara lokal
10. Cara presentasi yang baik dan benar

---

## 15. ROADMAP BELAJAR (DARASAR SAMPAI SIAP SERTIFIKASI)

| Minggu | Materi | Target |
|--------|--------|--------|
| 1 | Dasar HTML, CSS, JavaScript | Bisa membuat halaman statis sederhana |
| 2 | Dasar PHP dan Database MySQL | Bisa membuat koneksi database dan menampilkan data |
| 3 | Konsep CRUD dan Authentication | Bisa membuat fitur login dan manajemen data |
| 4 | ERD dan User Flow | Bisa menggambar ERD dan alur pengguna project |
| 5 | Framework (Laravel atau sesuai project) | Bisa menjalankan project dan memahami struktur |
| 6 | Perbaikan project dan dokumentasi | Semua fitur selesai dan dokumentasi lengkap |
| 7 | Simulasi presentasi dan Q&A | Siap menghadapi penguji sertifikasi |

---

## 16. BAGIAN YANG INFORMASINYA MASIH KURANG

[ISI DISINI] – Tandai bagian di atas yang belum Anda isi dengan data asli project. Contoh:
- ERD belum dibuat
- User flow belum digambarkan
- Screenshot demo belum tersedia
- Backlog fitur lanjutan belum ditentukan

---

**Selamat belajar dan semoga lulus sertifikasi!** Jika ada bagian yang ingin Anda dalamkan atau tanyakan lebih lanjut, silakan beri tahu saya.
