<?php

namespace Database\Seeders;

use App\Models\Diskon;
use App\Models\Fasilitas;
use App\Models\TiketPaket;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@thenicepark.test'],
            [
                'nama' => 'Admin The Nice Park',
                'password' => Hash::make('password'),
            ],
        );

        if (! $admin->isSuperadmin()) {
            $admin->role = User::ROLE_SUPERADMIN;
            $admin->save();
        }

        User::firstOrCreate(
            ['email' => 'pengunjung@example.com'],
            [
                'nama' => 'Pengunjung Demo',
                'no_hp' => '081234567890',
                'password' => Hash::make('password'),
            ],
        );

        $namaFasilitas = [
            [
                'nama' => 'Playground Indoor & Outdoor',
                'deskripsi' => 'Area bermain indoor dan outdoor dengan berbagai wahana seru untuk segala usia.',
                'gambar' => 'images/thenicepark.jpg',
            ],
            [
                'nama' => 'Mini Zoo',
                'deskripsi' => 'Koleksi satwa edukatif untuk interaksi langsung dan belajar.',
                'gambar' => 'images/download (1).jpg',
            ],
            [
                'nama' => 'Restoran & Foodcourt',
                'deskripsi' => 'Pilihan kuliner lengkap dari makanan ringan hingga hidangan berat.',
                'gambar' => 'images/download.jpg',
            ],
            [
                'nama' => 'Spot Santai',
                'deskripsi' => 'Area istirahat nyaman dengan pemandangan hijau taman.',
                'gambar' => 'images/thnicepark.jpg',
            ],
            [
                'nama' => 'Outlet NICESO',
                'deskripsi' => 'Outlet merchandise resmi The Nice Park.',
                'gambar' => 'images/images (8).jpg',
            ],
            [
                'nama' => 'Musholla',
                'deskripsi' => 'Tempat ibadah muslim yang bersih dan nyaman.',
                'gambar' => 'images/tha-nice-park.jpg',
            ],
            [
                'nama' => 'Parkiran',
                'deskripsi' => 'Area parkir luas untuk kendaraan roda dua dan roda empat.',
                'gambar' => 'images/download (2).jpg',
            ],
            [
                'nama' => 'Toilet',
                'deskripsi' => 'Toilet bersih dan terawat di beberapa titik area.',
                'gambar' => 'images/download.jpg',
            ],
            [
                'nama' => 'Rumput Sintetis',
                'deskripsi' => 'Area rumput sintetis untuk bermain aman dan nyaman.',
                'gambar' => 'images/thenicepark.jpg',
            ],
            [
                'nama' => 'Kolam Renang',
                'deskripsi' => 'Kolam renang anak dan dewasa dengan standar keamanan.',
                'gambar' => 'images/download (1).jpg',
            ],
            [
                'nama' => 'Wahana Air',
                'deskripsi' => 'Seluncuran dan wahana air untuk segala usia.',
                'gambar' => 'images/download (2).jpg',
            ],
            [
                'nama' => 'Pemandu',
                'deskripsi' => 'Pemandu berpengalaman untuk kegiatan rombongan sekolah.',
                'gambar' => 'images/images (8).jpg',
            ],
            [
                'nama' => 'Area Makan Rombongan',
                'deskripsi' => 'Area makan khusus rombongan dengan kapasitas besar.',
                'gambar' => 'images/tha-nice-park.jpg',
            ],
            [
                'nama' => 'Kegiatan Edukasi',
                'deskripsi' => 'Program edukasi lingkungan dan hewan mini zoo.',
                'gambar' => 'images/download (1).jpg',
            ],
        ];

        $fasilitas = [];
        foreach ($namaFasilitas as $data) {
            $fasilitas[$data['nama']] = Fasilitas::firstOrCreate(
                ['nama' => $data['nama']],
                ['deskripsi' => $data['deskripsi'], 'gambar' => $data['gambar']]
            );
        }

        $tiketPaket = [
            [
                'nama' => 'Tiket Masuk Reguler',
                'kategori' => TiketPaket::KATEGORI_UMUM,
                'deskripsi' => 'Tiket masuk harian untuk pengunjung umum.',
                'fasilitas' => ['Playground Indoor & Outdoor', 'Kolam Renang', 'Mini Zoo'],
                'harga' => 10000,
                'kuota_harian' => 200,
                'status_aktif' => true,
            ],
            [
                'nama' => 'Tiket Terusan Keluarga',
                'kategori' => TiketPaket::KATEGORI_UMUM,
                'deskripsi' => 'Tiket masuk plus wahana air untuk keluarga.',
                'fasilitas' => ['Playground Indoor & Outdoor', 'Kolam Renang', 'Mini Zoo', 'Wahana Air', 'Spot Santai', 'Restoran & Foodcourt'],
                'harga' => 25000,
                'kuota_harian' => 100,
                'status_aktif' => true,
            ],
            [
                'nama' => 'Paket Edukasi Sekolah',
                'kategori' => TiketPaket::KATEGORI_ROMBONGAN,
                'deskripsi' => 'Paket kunjungan sekolah dengan pemandu dan kegiatan edukasi.',
                'fasilitas' => ['Pemandu', 'Area Makan Rombongan', 'Kegiatan Edukasi', 'Mini Zoo', 'Playground Indoor & Outdoor'],
                'harga' => 15000,
                'kuota_harian' => 150,
                'status_aktif' => true,
            ],
        ];

        $paketPerNama = [];
        foreach ($tiketPaket as $data) {
            $pilihanFasilitas = $data['fasilitas'];
            unset($data['fasilitas']);

            $paket = TiketPaket::firstOrCreate(['nama' => $data['nama']], $data);
            $paket->fasilitas()->syncWithoutDetaching(
                collect($pilihanFasilitas)->map(fn (string $nama): int => $fasilitas[$nama]->id)->all()
            );
            $paketPerNama[$data['nama']] = $paket;
        }

        $diskon = [
            [
                'nama' => 'Promo Pengunjung Umum',
                'paket' => 'Tiket Masuk Reguler',
                'tipe' => Diskon::TIPE_PERSEN,
                'nilai' => 10,
            ],
            [
                'nama' => 'Diskon Rombongan Sekolah',
                'paket' => 'Paket Edukasi Sekolah',
                'tipe' => Diskon::TIPE_NOMINAL,
                'nilai' => 2000,
            ],
        ];

        foreach ($diskon as $data) {
            $paket = $paketPerNama[$data['paket']];

            Diskon::firstOrCreate(['nama' => $data['nama']], [
                'admin_id' => $admin->id,
                'tiket_paket_id' => $paket->id,
                'tipe' => $data['tipe'],
                'nilai' => $data['nilai'],
                'tanggal_mulai' => now()->subWeek()->toDateString(),
                'tanggal_selesai' => now()->addMonth()->toDateString(),
                'status_aktif' => true,
            ]);
        }
    }
}
