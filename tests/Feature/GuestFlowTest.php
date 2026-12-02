<?php

use App\Models\Pesanan;
use App\Models\TiketPaket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('mengarahkan guest yang menekan pesan ke halaman register', function () {
    $tiket = TiketPaket::factory()->create();

    $this->get(route('pesan.create', $tiket))
        ->assertRedirect(route('register'));
});

it('mengembalikan pengguna ke halaman pemesanan yang dituju setelah login', function () {
    $tiket = TiketPaket::factory()->create();
    $user = User::factory()->create();

    $this->get(route('pesan.create', $tiket))
        ->assertRedirect(route('register'));

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('pesan.create', $tiket));

    $this->assertAuthenticatedAs($user);
});

it('mengarahkan guest ke login saat membuka halaman pembayaran langsung', function () {
    $pesanan = Pesanan::factory()->create();

    $this->get(route('pembayaran.show', $pesanan))
        ->assertRedirect(route('login'));
});

it('menolak admin mengakses area khusus pengunjung', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('user.dashboard'))
        ->assertForbidden();
});

it('menolak pengunjung mengakses dashboard admin', function () {
    $pengunjung = User::factory()->create();

    $this->actingAs($pengunjung)
        ->get(route('admin.dashboard'))
        ->assertForbidden();
});
