<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TokenTiket extends Model
{
    use HasFactory;

    public const JENIS_GRUP = 'grup';

    public const JENIS_INDIVIDU = 'individu';

    public const STATUS_AKTIF = 'aktif';

    public const STATUS_HABIS = 'habis';

    protected $table = 'token_tiket';

    protected $fillable = [
        'pesanan_id',
        'kode_token',
        'jenis',
        'kuota',
        'terpakai',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'kuota' => 'integer',
            'terpakai' => 'integer',
        ];
    }

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class);
    }

    public function tiket(): HasMany
    {
        return $this->hasMany(Tiket::class, 'token_id');
    }

    public function sisa(): int
    {
        return max(0, $this->kuota - $this->terpakai);
    }
}
