<?php

namespace Database\Factories;

use App\Models\Pesanan;
use App\Models\TokenTiket;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<TokenTiket>
 */
class TokenTiketFactory extends Factory
{
    protected $model = TokenTiket::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'pesanan_id' => Pesanan::factory()->lunas(),
            'kode_token' => 'TKN-'.Str::upper(Str::random(20)),
            'jenis' => TokenTiket::JENIS_INDIVIDU,
            'kuota' => 1,
            'terpakai' => 0,
            'status' => TokenTiket::STATUS_AKTIF,
        ];
    }

    public function grup(int $kuota): static
    {
        return $this->state(fn () => [
            'jenis' => TokenTiket::JENIS_GRUP,
            'kuota' => $kuota,
        ]);
    }

    public function habis(): static
    {
        return $this->state(fn () => [
            'terpakai' => 1,
            'status' => TokenTiket::STATUS_HABIS,
        ]);
    }
}
