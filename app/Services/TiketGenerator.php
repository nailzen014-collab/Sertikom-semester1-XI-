<?php

namespace App\Services;

use App\Models\PengajuanRombongan;
use App\Models\Pesanan;
use App\Models\Tiket;
use App\Models\TiketPaket;
use App\Models\TokenTiket;
use Illuminate\Support\Str;

class TiketGenerator
{
    public function kodePesanan(): string
    {
        do {
            $kode = 'TNP-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
        } while (Pesanan::where('kode_pesanan', $kode)->exists());

        return $kode;
    }

    public function kodeTiket(): string
    {
        do {
            $kode = 'TKT-'.strtoupper(Str::random(10));
        } while (Tiket::where('kode_tiket', $kode)->exists());

        return $kode;
    }

    public function kodeToken(): string
    {
        do {
            $kode = 'TKN-'.strtoupper(Str::random(24));
        } while (TokenTiket::where('kode_token', $kode)->exists());

        return $kode;
    }

    public function buatUntukPesanan(Pesanan $pesanan): void
    {
        if ($pesanan->tiket()->exists()) {
            return;
        }

        if ($pesanan->kategori === TiketPaket::KATEGORI_ROMBONGAN) {
            $pesanan->loadMissing(['pengajuanRombongan', 'pesertaRombongan']);

            if ($pesanan->pengajuanRombongan?->mode_tiket === PengajuanRombongan::MODE_PER_ROMBONGAN) {
                $pesanan->tiket()->create([
                    'kode_tiket' => $this->kodeTiket(),
                    'jenis' => Tiket::JENIS_ROMBONGAN,
                    'status' => Tiket::STATUS_AKTIF,
                ]);

                return;
            }

            foreach ($pesanan->pesertaRombongan as $peserta) {
                $pesanan->tiket()->create([
                    'peserta_id' => $peserta->id,
                    'kode_tiket' => $this->kodeTiket(),
                    'jenis' => Tiket::JENIS_INDIVIDU,
                    'status' => Tiket::STATUS_AKTIF,
                ]);
            }

            return;
        }

        $jumlah = (int) $pesanan->jumlah_tiket;
        $namaPengunjung = $this->namaPengunjung($pesanan, $jumlah);

        if ($pesanan->distribusi_token === Pesanan::DISTRIBUSI_TOKEN_GRUP) {
            $token = $pesanan->tokenTiket()->create([
                'kode_token' => $this->kodeToken(),
                'jenis' => TokenTiket::JENIS_GRUP,
                'kuota' => $jumlah,
                'terpakai' => 0,
                'status' => TokenTiket::STATUS_AKTIF,
            ]);

            foreach (range(0, $jumlah - 1) as $i) {
                $pesanan->tiket()->create([
                    'token_id' => $token->id,
                    'nama_pengunjung' => $namaPengunjung[$i] ?? 'Tamu-'.($i + 1),
                    'kode_tiket' => $this->kodeTiket(),
                    'jenis' => Tiket::JENIS_INDIVIDU,
                    'status' => Tiket::STATUS_AKTIF,
                ]);
            }

            return;
        }

        foreach (range(0, $jumlah - 1) as $i) {
            $token = $pesanan->tokenTiket()->create([
                'kode_token' => $this->kodeToken(),
                'jenis' => TokenTiket::JENIS_INDIVIDU,
                'kuota' => 1,
                'terpakai' => 0,
                'status' => TokenTiket::STATUS_AKTIF,
            ]);

            $pesanan->tiket()->create([
                'token_id' => $token->id,
                'nama_pengunjung' => $namaPengunjung[$i] ?? 'Tamu-'.($i + 1),
                'kode_tiket' => $this->kodeTiket(),
                'jenis' => Tiket::JENIS_INDIVIDU,
                'status' => Tiket::STATUS_AKTIF,
            ]);
        }
    }

    /**
     * @return array<int, string>
     */
    private function namaPengunjung(Pesanan $pesanan, int $jumlah): array
    {
        $nama = collect($pesanan->pengunjung ?? [])
            ->filter(fn ($nilai) => is_string($nilai) && trim($nilai) !== '')
            ->take($jumlah)
            ->values()
            ->all();

        while (count($nama) < $jumlah) {
            $nama[] = 'Tamu-'.(count($nama) + 1);
        }

        return $nama;
    }
}
