<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Fasilitas extends Model
{
    use HasFactory;

    protected $table = 'fasilitas';

    protected $fillable = [
        'nama',
        'deskripsi',
        'gambar',
    ];

    protected $appends = ['gambar_url'];

    public function tiketPaket(): BelongsToMany
    {
        return $this->belongsToMany(TiketPaket::class, 'fasilitas_tiket_paket')->withTimestamps();
    }

    public function getGambarUrlAttribute(): ?string
    {
        if (! $this->gambar) {
            return null;
        }

        // Uploaded files stored in storage/app/public/fasilitas/
        if (Str::startsWith($this->gambar, 'fasilitas/')) {
            return asset('storage/' . $this->gambar);
        }

        // Seeded images from public/images/
        return asset($this->gambar);
    }
}
