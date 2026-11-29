<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Fasilitas extends Model
{
    use HasFactory;

    protected $table = 'fasilitas';

    protected $fillable = [
        'nama',
        'deskripsi',
    ];

    public function tiketPaket(): BelongsToMany
    {
        return $this->belongsToMany(TiketPaket::class, 'fasilitas_tiket_paket')->withTimestamps();
    }
}
