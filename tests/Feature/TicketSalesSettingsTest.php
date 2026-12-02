<?php

use App\Models\Pesanan;
use App\Models\TiketPaket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('mengizinkan admin mengatur periode penjualan tiket', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('admin.tiket-paket.store'), [
            'nama' => 'Tiket Musiman',
            'kategori' => TiketPaket::KATEGORI_UMUM,
            'harga' => 15000,
            'kuota_harian' => 50,
            'tanggal_mulai_penjualan' => now()->toDateString(),
            'tanggal_berakhir_penjualan' => now()->addWeek()->toDateString(),
            'status_aktif' => 1,
        ])
        ->assertRedirect(route('admin.tiket-paket.index'));

    $tiket = TiketPaket::where('nama', 'Tiket Musiman')->firstOrFail();

    expect($tiket->tanggal_mulai_penjualan?->toDateString())->toBe(now()->toDateString())
        ->and($tiket->tanggal_berakhir_penjualan?->toDateString())->toBe(now()->addWeek()->toDateString());
});

it('menolak tanggal berakhir penjualan sebelum tanggal mulai', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->from(route('admin.tiket-paket.create'))
        ->post(route('admin.tiket-paket.store'), [
            'nama' => 'Tiket Salah Periode',
            'kategori' => TiketPaket::KATEGORI_UMUM,
            'harga' => 15000,
            'kuota_harian' => 50,
            'tanggal_mulai_penjualan' => now()->toDateString(),
            'tanggal_berakhir_penjualan' => now()->subDay()->toDateString(),
            'status_aktif' => 1,
        ])
        ->assertRedirect(route('admin.tiket-paket.create'))
        ->assertSessionHasErrors('tanggal_berakhir_penjualan');
});

it('menolak pemesanan sebelum periode penjualan dibuka', function () {
    $user = User::factory()->create();
    $tiket = TiketPaket::factory()->create([
        'tanggal_mulai_penjualan' => now()->addDay()->toDateString(),
    ]);

    $this->actingAs($user)
        ->post(route('pesan.store', $tiket), [
            'tanggal_kunjungan' => now()->addDays(3)->toDateString(),
            'jumlah_tiket' => 1,
        ])
        ->assertSessionHasErrors('jumlah_tiket');

    expect(Pesanan::count())->toBe(0);
});

it('menolak pemesanan setelah periode penjualan berakhir', function () {
    $user = User::factory()->create();
    $tiket = TiketPaket::factory()->create([
        'tanggal_berakhir_penjualan' => now()->subDay()->toDateString(),
    ]);

    $this->actingAs($user)
        ->post(route('pesan.store', $tiket), [
            'tanggal_kunjungan' => now()->addDays(3)->toDateString(),
            'jumlah_tiket' => 1,
        ])
        ->assertSessionHasErrors('jumlah_tiket');

    expect(Pesanan::count())->toBe(0);
});

it('menahan kuota untuk pesanan yang belum lunas agar tidak terjadi oversell', function () {
    $tiket = TiketPaket::factory()->create(['kuota_harian' => 5]);
    $tanggal = now()->addDays(2)->toDateString();

    Pesanan::factory()->create([
        'tiket_paket_id' => $tiket->id,
        'tanggal_kunjungan' => $tanggal,
        'jumlah_tiket' => 5,
        'status' => Pesanan::STATUS_MENUNGGU_PEMBAYARAN,
    ]);

    $this->actingAs(User::factory()->create())
        ->post(route('pesan.store', $tiket), [
            'tanggal_kunjungan' => $tanggal,
            'jumlah_tiket' => 1,
        ])
        ->assertSessionHasErrors('jumlah_tiket');

    expect(Pesanan::count())->toBe(1);
});

it('menampilkan kuota awal, tiket terjual, sisa, dan status di halaman admin', function () {
    $admin = User::factory()->admin()->create();
    $tiket = TiketPaket::factory()->create(['kuota_harian' => 10]);

    Pesanan::factory()->lunas()->create([
        'tiket_paket_id' => $tiket->id,
        'tanggal_kunjungan' => today()->toDateString(),
        'jumlah_tiket' => 3,
    ]);

    $this->actingAs($admin)
        ->get(route('admin.tiket-paket.index'))
        ->assertOk()
        ->assertSee($tiket->nama)
        ->assertSee('Terjual')
        ->assertSee('Sisa')
        ->assertSee('Periode Penjualan')
        ->assertSee('Tersedia');
});
