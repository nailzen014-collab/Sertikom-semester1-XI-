<?php

use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\TiketPaket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('filters the visitor orders by payment status', function () {
    $user = User::factory()->create();
    Pesanan::factory()->lunas()->create([
        'user_id' => $user->id,
        'kode_pesanan' => 'TNP-LUNAS-01',
    ]);
    Pesanan::factory()->create([
        'user_id' => $user->id,
        'kode_pesanan' => 'TNP-MENUNGGU-01',
    ]);
    Pesanan::factory()->lunas()->create([
        'user_id' => User::factory()->create()->id,
        'kode_pesanan' => 'TNP-ORANG-LAIN-01',
    ]);

    $this->actingAs($user)
        ->get(route('user.orders', ['status' => 'lunas']))
        ->assertOk()
        ->assertSee('TNP-LUNAS-01')
        ->assertDontSee('TNP-MENUNGGU-01')
        ->assertDontSee('TNP-ORANG-LAIN-01');

    $this->actingAs($user)
        ->get(route('user.orders', ['status' => 'menunggu_pembayaran']))
        ->assertOk()
        ->assertSee('TNP-MENUNGGU-01')
        ->assertDontSee('TNP-LUNAS-01')
        ->assertDontSee('TNP-ORANG-LAIN-01');
});

it('shows accurate order counts for every status tab', function () {
    $user = User::factory()->create();
    Pesanan::factory()->lunas()->count(2)->create(['user_id' => $user->id]);
    Pesanan::factory()->count(3)->create(['user_id' => $user->id]);
    Pesanan::factory()->lunas()->create(['user_id' => User::factory()->create()->id]);

    $response = $this->actingAs($user)
        ->get(route('user.orders'))
        ->assertOk();

    $response->assertViewHas('statusTabs', function (array $tabs): bool {
        return $tabs[0]['count'] === 5
            && $tabs[1]['count'] === 2
            && $tabs[2]['count'] === 3;
    });
});

it('shows the detail page for a paid order with complete information', function () {
    $user = User::factory()->create([
        'nama' => 'Budi Santoso',
        'email' => 'budi@example.com',
        'no_hp' => '08123456789',
    ]);
    $paket = TiketPaket::factory()->create([
        'nama' => 'Tiket Masuk Reguler',
        'harga' => 25000,
    ]);
    $pesanan = Pesanan::factory()->lunas()->create([
        'user_id' => $user->id,
        'tiket_paket_id' => $paket->id,
        'kode_pesanan' => 'TNP-DETAIL-01',
        'tanggal_kunjungan' => now()->addDays(2)->toDateString(),
        'jumlah_tiket' => 2,
        'harga_satuan' => 25000,
        'potongan_diskon' => 5000,
        'total_bayar' => 45000,
    ]);

    Pembayaran::factory()->create([
        'pesanan_id' => $pesanan->id,
        'order_id_gateway' => 'MID-12345',
        'metode' => 'qris',
        'jumlah' => 45000,
        'status' => Pembayaran::STATUS_BERHASIL,
        'dibayar_pada' => now(),
    ]);

    $this->actingAs($user)
        ->get(route('riwayat.show', $pesanan))
        ->assertOk()
        ->assertSee('TNP-DETAIL-01')
        ->assertSee('Budi Santoso')
        ->assertSee('budi@example.com')
        ->assertSee('08123456789')
        ->assertSee('Tiket Masuk Reguler')
        ->assertSee('Rp 50.000')
        ->assertSee('Rp 5.000')
        ->assertSee('Rp 45.000')
        ->assertSee('MID-12345')
        ->assertSee('qris')
        ->assertSee('Pembayaran berhasil');
});

it('opens the detail page for an unpaid order and shows the waiting state', function () {
    $user = User::factory()->create();
    $pesanan = Pesanan::factory()->create([
        'user_id' => $user->id,
        'kode_pesanan' => 'TNP-WAIT-01',
    ]);

    $this->actingAs($user)
        ->get(route('user.orders'))
        ->assertOk()
        ->assertSee(route('riwayat.show', $pesanan));

    $this->actingAs($user)
        ->get(route('riwayat.show', $pesanan))
        ->assertOk()
        ->assertSee('TNP-WAIT-01')
        ->assertSee('Menunggu pembayaran')
        ->assertSee('Bayar sekarang');
});

it('shows a filtered empty state when no orders match the status', function () {
    $user = User::factory()->create();
    Pesanan::factory()->lunas()->create(['user_id' => $user->id]);

    $this->actingAs($user)
        ->get(route('user.orders', ['status' => 'menunggu_pembayaran']))
        ->assertOk()
        ->assertSee('Tidak ada pesanan pada kategori ini')
        ->assertSee('Lihat semua pesanan');
});
