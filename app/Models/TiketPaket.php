<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TiketPaket extends Model
{
    use HasFactory;

    public const KATEGORI_UMUM = 'umum';

    public const KATEGORI_ROMBONGAN = 'rombongan';

    public const KATEGORI = [
        self::KATEGORI_UMUM => 'Umum',
        self::KATEGORI_ROMBONGAN => 'Rombongan',
    ];

    public const STATUS_TERSEDIA = 'tersedia';

    public const STATUS_HABIS = 'habis';

    public const STATUS_BELUM_DIBUKA = 'belum_dibuka';

    public const STATUS_PENJUALAN_DITUTUP = 'penjualan_ditutup';

    public const STATUS_PENJUALAN = [
        self::STATUS_TERSEDIA => 'Tersedia',
        self::STATUS_HABIS => 'Habis',
        self::STATUS_BELUM_DIBUKA => 'Belum Dibuka',
        self::STATUS_PENJUALAN_DITUTUP => 'Penjualan Ditutup',
    ];

    protected $table = 'tiket_paket';

    protected $fillable = [
        'nama',
        'kategori',
        'deskripsi',
        'harga',
        'kuota_harian',
        'tanggal_mulai_penjualan',
        'tanggal_berakhir_penjualan',
        'status_aktif',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'integer',
            'kuota_harian' => 'integer',
            'tanggal_mulai_penjualan' => 'date',
            'tanggal_berakhir_penjualan' => 'date',
            'status_aktif' => 'boolean',
        ];
    }

    public function statusPenjualan(?int $sisa = null): string
    {
        if (! $this->status_aktif) {
            return self::STATUS_PENJUALAN_DITUTUP;
        }

        if ($this->tanggal_mulai_penjualan && now()->lt($this->tanggal_mulai_penjualan->copy()->startOfDay())) {
            return self::STATUS_BELUM_DIBUKA;
        }

        if ($this->tanggal_berakhir_penjualan && now()->gt($this->tanggal_berakhir_penjualan->copy()->endOfDay())) {
            return self::STATUS_PENJUALAN_DITUTUP;
        }

        if ($sisa !== null && $sisa <= 0) {
            return self::STATUS_HABIS;
        }

        return self::STATUS_TERSEDIA;
    }

    public function pesanTidakTersedia(int $sisa): ?string
    {
        return match ($this->statusPenjualan($sisa)) {
            self::STATUS_BELUM_DIBUKA => 'Penjualan tiket ini belum dibuka.',
            self::STATUS_PENJUALAN_DITUTUP => 'Penjualan tiket ini sudah ditutup.',
            self::STATUS_HABIS => 'Kuota harian tidak mencukupi. Sisa kuota: '.$sisa.' tiket.',
            default => null,
        };
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status_aktif', true);
    }

    public function scopeKategori(Builder $query, string $kategori): Builder
    {
        return $query->where('kategori', $kategori);
    }

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class);
    }

    public function fasilitas(): BelongsToMany
    {
        return $this->belongsToMany(Fasilitas::class, 'fasilitas_tiket_paket')->withTimestamps();
    }
}
