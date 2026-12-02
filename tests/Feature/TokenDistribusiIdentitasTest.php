<?php

use App\Models\Pesanan;
use App\Models\Tiket;
use App\Models\TiketPaket;
use App\Models\TokenTiket;
use App\Models\User;
use App\Services\TiketGenerator;

function pesananUmumLunas(User $user, array $atribut = []): Pesanan
{
    $paket = TiketPaket::factory()->create([
        'kategori' => TiketPaket::KATEGORI_UMUM,
        'harga' => 10000,
        'kuota_harian' => 100,
        'status_aktif' => true,
    ]);

    return Pesanan::factory()->lunas()->create(array_merge([
        'user_id' => $user->id,
        'tiket_paket_id' => $paket->id,
        'kategori' => TiketPaket::KATEGORI_UMUM,
        'jumlah_tiket' => 3,
        'distribusi_token' => Pesanan::DISTRIBUSI_TOKEN_GRUP,
        'identitas_mode' => Pesanan::IDENTITAS_MANUAL,
        'pengunjung' => ['Nail', 'Andi', 'Budi'],
        'tanggal_kunjungan' => now()->addDay()->toDateString(),
    ], $atribut));
}

test('satu tiket menghasilkan satu token individu dengan nama otomatis', function () {
    $user = User::factory()->create();
    $pesanan = pesananUmumLunas($user, [
        'jumlah_tiket' => 1,
        'distribusi_token' => Pesanan::DISTRIBUSI_TOKEN_PER_TIKET,
        'identitas_mode' => Pesanan::IDENTITAS_OTOMATIS,
        'pengunjung' => null,
    ]);

    app(TiketGenerator::class)->buatUntukPesanan($pesanan);

    expect($pesanan->tokenTiket)->toHaveCount(1)
        ->and($pesanan->tokenTiket->first()->jenis)->toBe(TokenTiket::JENIS_INDIVIDU)
        ->and($pesanan->tokenTiket->first()->kuota)->toBe(1)
        ->and($pesanan->tiket)->toHaveCount(1)
        ->and($pesanan->tiket->first()->nama_pengunjung)->toBe('Tamu-1');
});

test('satu token grup dengan identitas manual menghasilkan satu token dan tiket bernama', function () {
    $user = User::factory()->create();
    $pesanan = pesananUmumLunas($user);

    app(TiketGenerator::class)->buatUntukPesanan($pesanan);

    $token = $pesanan->tokenTiket->first();

    expect($pesanan->tokenTiket)->toHaveCount(1)
        ->and($token->jenis)->toBe(TokenTiket::JENIS_GRUP)
        ->and($token->kuota)->toBe(3)
        ->and($token->terpakai)->toBe(0)
        ->and($pesanan->tiket)->toHaveCount(3)
        ->and($pesanan->tiket->pluck('nama_pengunjung')->all())->toBe(['Nail', 'Andi', 'Budi']);
});

test('token per tiket dengan nama otomatis menghasilkan token terpisah dan nama berurutan', function () {
    $user = User::factory()->create();
    $pesanan = pesananUmumLunas($user, [
        'jumlah_tiket' => 2,
        'distribusi_token' => Pesanan::DISTRIBUSI_TOKEN_PER_TIKET,
        'identitas_mode' => Pesanan::IDENTITAS_OTOMATIS,
        'pengunjung' => null,
    ]);

    app(TiketGenerator::class)->buatUntukPesanan($pesanan);

    expect($pesanan->tokenTiket)->toHaveCount(2)
        ->and($pesanan->tokenTiket->pluck('jenis')->all())->toBe([TokenTiket::JENIS_INDIVIDU, TokenTiket::JENIS_INDIVIDU])
        ->and($pesanan->tokenTiket->pluck('kuota')->all())->toBe([1, 1])
        ->and($pesanan->tiket->pluck('nama_pengunjung')->all())->toBe(['Tamu-1', 'Tamu-2']);
});

test('validasi grup mendukung validasi sebagian tanpa menghabiskan seluruh tiket', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create();
    $pesanan = pesananUmumLunas($user, ['tanggal_kunjungan' => now()->toDateString()]);

    app(TiketGenerator::class)->buatUntukPesanan($pesanan);

    $token = $pesanan->tokenTiket->first();

    $this->actingAs($admin)
        ->post(route('admin.tiket.validasi.store'), ['kode_tiket' => $token->kode_token])
        ->assertRedirect();

    $this->post(route('admin.tiket.validasi.proses'), ['jumlah_validasi' => 2])
        ->assertRedirect();

    $token->refresh();

    expect($token->terpakai)->toBe(2)
        ->and($token->status)->toBe(TokenTiket::STATUS_AKTIF)
        ->and($token->sisa())->toBe(1)
        ->and($pesanan->tiket->where('status', Tiket::STATUS_DIPAKAI)->count())->toBe(2);
});

test('token tetap tersimpan setelah halaman hasil pencarian dirender sebelum validasi', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create();
    $pesanan = pesananUmumLunas($user, ['tanggal_kunjungan' => now()->toDateString()]);

    app(TiketGenerator::class)->buatUntukPesanan($pesanan);

    $token = $pesanan->tokenTiket->first();

    $this->actingAs($admin)
        ->post(route('admin.tiket.validasi.store'), ['kode_tiket' => $token->kode_token])
        ->assertRedirect(route('admin.tiket.validasi'));

    // Browser membuka halaman hasil pencarian sebelum admin menekan tombol validasi.
    $this->get(route('admin.tiket.validasi'))->assertOk();

    $this->post(route('admin.tiket.validasi.proses'), ['validasi_semua' => 1])
        ->assertRedirect(route('admin.tiket.validasi'))
        ->assertSessionHasNoErrors();

    expect($token->refresh()->status)->toBe(TokenTiket::STATUS_HABIS)
        ->and($pesanan->tiket()->where('status', Tiket::STATUS_DIPAKAI)->count())->toBe(3);
});

test('validasi seluruh grup menghabiskan token dan menolak pemindaian ulang', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create();
    $pesanan = pesananUmumLunas($user, ['tanggal_kunjungan' => now()->toDateString()]);

    app(TiketGenerator::class)->buatUntukPesanan($pesanan);

    $token = $pesanan->tokenTiket->first();

    $this->actingAs($admin)
        ->post(route('admin.tiket.validasi.store'), ['kode_tiket' => $token->kode_token])
        ->assertRedirect();

    $this->post(route('admin.tiket.validasi.proses'), ['validasi_semua' => 1])
        ->assertRedirect();

    $token->refresh();

    expect($token->terpakai)->toBe(3)
        ->and($token->status)->toBe(TokenTiket::STATUS_HABIS)
        ->and($pesanan->tiket->where('status', Tiket::STATUS_DIPAKAI)->count())->toBe(3);

    $this->post(route('admin.tiket.validasi.store'), ['kode_tiket' => $token->kode_token])
        ->assertSessionHasErrors('kode_tiket');
});

test('identitas manual wajib memiliki jumlah nama sesuai jumlah tiket', function () {
    $user = User::factory()->create();
    $paket = TiketPaket::factory()->create([
        'kategori' => TiketPaket::KATEGORI_UMUM,
        'harga' => 10000,
        'kuota_harian' => 100,
        'status_aktif' => true,
    ]);

    $this->actingAs($user)
        ->post(route('pesan.store', $paket), [
            'tanggal_kunjungan' => now()->addDay()->toDateString(),
            'jumlah_tiket' => 3,
            'distribusi_token' => Pesanan::DISTRIBUSI_TOKEN_GRUP,
            'identitas_mode' => Pesanan::IDENTITAS_MANUAL,
            'nama_pengunjung' => ['Nail', 'Andi'],
        ])
        ->assertSessionHasErrors('nama_pengunjung');
});
