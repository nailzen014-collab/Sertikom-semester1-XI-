<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

class Pesanan extends Model
{
    use HasFactory;

    public const BATAS_PESANAN_UMUM_PER_AKUN = 5;

    public const STATUS_MENUNGGU_PERSETUJUAN = 'menunggu_persetujuan';

    public const STATUS_DISETUJUI = 'disetujui';

    public const STATUS_MENUNGGU_PEMBAYARAN = 'menunggu_pembayaran';

    public const STATUS_LUNAS = 'lunas';

    public const STATUS_DITOLAK = 'ditolak';

    public const STATUS_KEDALUWARSA = 'kedaluwarsa';

    public const STATUS = [
        self::STATUS_MENUNGGU_PERSETUJUAN => 'Menunggu Persetujuan',
        self::STATUS_DISETUJUI => 'Disetujui',
        self::STATUS_MENUNGGU_PEMBAYARAN => 'Menunggu Pembayaran',
        self::STATUS_LUNAS => 'Lunas',
        self::STATUS_DITOLAK => 'Ditolak',
        self::STATUS_KEDALUWARSA => 'Kedaluwarsa',
    ];

    /**
     * Status pesanan yang masih memakai/menahan kuota tiket.
     *
     * @var array<int, string>
     */
    public const STATUS_MENAHAN_KUOTA = [
        self::STATUS_MENUNGGU_PERSETUJUAN,
        self::STATUS_DISETUJUI,
        self::STATUS_MENUNGGU_PEMBAYARAN,
        self::STATUS_LUNAS,
    ];

    public const DISTRIBUSI_TOKEN_GRUP = 'grup';

    public const DISTRIBUSI_TOKEN_PER_TIKET = 'per_tiket';

    public const DISTRIBUSI_TOKEN = [
        self::DISTRIBUSI_TOKEN_GRUP => 'Satu token untuk semua tiket',
        self::DISTRIBUSI_TOKEN_PER_TIKET => 'Token terpisah per tiket',
    ];

    public const IDENTITAS_MANUAL = 'manual';

    public const IDENTITAS_OTOMATIS = 'otomatis';

    public const IDENTITAS_MODE = [
        self::IDENTITAS_MANUAL => 'Isi nama pengunjung',
        self::IDENTITAS_OTOMATIS => 'Gunakan nama otomatis',
    ];

    protected $table = 'pesanan';

    protected $fillable = [
        'kode_pesanan',
        'user_id',
        'tiket_paket_id',
        'diskon_id',
        'kategori',
        'tanggal_kunjungan',
        'jumlah_tiket',
        'distribusi_token',
        'identitas_mode',
        'pengunjung',
        'harga_satuan',
        'potongan_diskon',
        'total_bayar',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kunjungan' => 'date',
            'jumlah_tiket' => 'integer',
            'pengunjung' => 'array',
            'harga_satuan' => 'integer',
            'potongan_diskon' => 'integer',
            'total_bayar' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tiketPaket(): BelongsTo
    {
        return $this->belongsTo(TiketPaket::class);
    }

    public function diskon(): BelongsTo
    {
        return $this->belongsTo(Diskon::class);
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class);
    }

    public function tiket(): HasMany
    {
        return $this->hasMany(Tiket::class);
    }

    public function tokenTiket(): HasMany
    {
        return $this->hasMany(TokenTiket::class);
    }

    public function pengajuanRombongan(): HasOne
    {
        return $this->hasOne(PengajuanRombongan::class);
    }

    public function pesertaRombongan(): HasMany
    {
        return $this->hasMany(PesertaRombongan::class);
    }

    /**
     * @return array<int, string>
     */
    public function daftarPengunjung(): array
    {
        $daftar = collect($this->pengunjung ?? [])
            ->filter(fn ($nama) => is_string($nama) && trim($nama) !== '')
            ->values();

        if ($daftar->isEmpty()) {
            $daftar = $this->tiket
                ->pluck('nama_pengunjung')
                ->filter(fn ($nama) => is_string($nama) && trim($nama) !== '')
                ->values();
        }

        if ($daftar->isEmpty()) {
            $daftar = collect(range(1, max(1, $this->jumlah_tiket)))
                ->map(fn (int $nomor): string => 'Tamu-'.$nomor);
        }

        return $daftar->all();
    }

    public function labelDistribusi(): string
    {
        return self::DISTRIBUSI_TOKEN[$this->distribusi_token]
            ?? self::DISTRIBUSI_TOKEN[self::DISTRIBUSI_TOKEN_PER_TIKET];
    }

    public function labelIdentitas(): string
    {
        return self::IDENTITAS_MODE[$this->identitas_mode]
            ?? self::IDENTITAS_MODE[self::IDENTITAS_OTOMATIS];
    }

    public function scopeLunas(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_LUNAS);
    }

    public function scopeKategori(Builder $query, string $kategori): Builder
    {
        return $query->where('kategori', $kategori);
    }

    /**
     * Pesanan yang dibuat pada bulan berjalan (dasar kuota bulanan tiket umum).
     */
    public function scopeDibuatBulanIni(Builder $query): Builder
    {
        $now = now();

        return $query->whereBetween('created_at', [
            $now->copy()->startOfMonth(),
            $now->copy()->endOfMonth(),
        ]);
    }

    /**
     * Tanggal kapan kuota tiket umum berikutnya direset (tanggal 1 bulan depan).
     */
    public static function resetKuotaUmum(): Carbon
    {
        return now()->copy()->addMonthNoOverflow()->startOfMonth();
    }
}
