<?php

use App\Models\Fasilitas;
use App\Models\TiketPaket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('mengizinkan admin menambah data fasilitas', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('admin.fasilitas.store'), [
            'nama' => 'Kolam renang',
            'deskripsi' => 'Kolam renang anak dan dewasa.',
        ])
        ->assertRedirect(route('admin.fasilitas.index'));

    $this->assertDatabaseHas('fasilitas', [
        'nama' => 'Kolam renang',
        'deskripsi' => 'Kolam renang anak dan dewasa.',
    ]);
});

it('menolak nama fasilitas yang duplikat', function () {
    $admin = User::factory()->admin()->create();
    Fasilitas::factory()->create(['nama' => 'Playground']);

    $this->actingAs($admin)
        ->from(route('admin.fasilitas.create'))
        ->post(route('admin.fasilitas.store'), ['nama' => 'Playground'])
        ->assertRedirect(route('admin.fasilitas.create'))
        ->assertSessionHasErrors('nama');
});

it('menolak pengunjung mengelola fasilitas', function () {
    $pengunjung = User::factory()->create();

    $this->actingAs($pengunjung)
        ->post(route('admin.fasilitas.store'), ['nama' => 'Fasilitas Ilegal'])
        ->assertForbidden();

    $this->assertDatabaseMissing('fasilitas', ['nama' => 'Fasilitas Ilegal']);
});

it('menyimpan pilihan fasilitas saat membuat tiket paket', function () {
    $admin = User::factory()->admin()->create();
    $kolam = Fasilitas::factory()->create(['nama' => 'Kolam renang']);
    $playground = Fasilitas::factory()->create(['nama' => 'Playground']);

    $this->actingAs($admin)
        ->post(route('admin.tiket-paket.store'), [
            'nama' => 'Tiket Uji Fasilitas',
            'kategori' => TiketPaket::KATEGORI_UMUM,
            'harga' => 5000,
            'kuota_harian' => 20,
            'status_aktif' => 1,
            'fasilitas' => [$kolam->id, $playground->id],
        ])
        ->assertRedirect(route('admin.tiket-paket.index'));

    $paket = TiketPaket::where('nama', 'Tiket Uji Fasilitas')->firstOrFail();

    expect($paket->fasilitas->pluck('id')->sort()->values()->all())
        ->toBe(collect([$kolam->id, $playground->id])->sort()->values()->all());
});

it('menyinkronkan ulang fasilitas saat tiket paket diperbarui', function () {
    $admin = User::factory()->admin()->create();
    $lama = Fasilitas::factory()->create();
    $baru = Fasilitas::factory()->create();
    $paket = TiketPaket::factory()->create();
    $paket->fasilitas()->attach($lama);

    $this->actingAs($admin)
        ->put(route('admin.tiket-paket.update', $paket), [
            'nama' => $paket->nama,
            'kategori' => $paket->kategori,
            'harga' => $paket->harga,
            'kuota_harian' => $paket->kuota_harian,
            'status_aktif' => 1,
            'fasilitas' => [$baru->id],
        ])
        ->assertRedirect(route('admin.tiket-paket.index'));

    expect($paket->fresh()->fasilitas->pluck('id')->all())->toBe([$baru->id]);
});

it('menolak menghapus fasilitas yang masih dipakai paket', function () {
    $admin = User::factory()->admin()->create();
    $fasilitas = Fasilitas::factory()->create();
    $paket = TiketPaket::factory()->create();
    $paket->fasilitas()->attach($fasilitas);

    $this->actingAs($admin)
        ->delete(route('admin.fasilitas.destroy', $fasilitas))
        ->assertRedirect(route('admin.fasilitas.index'))
        ->assertSessionHas('error');

    $this->assertDatabaseHas('fasilitas', ['id' => $fasilitas->id]);
});

it('mengizinkan admin menghapus fasilitas yang tidak dipakai', function () {
    $admin = User::factory()->admin()->create();
    $fasilitas = Fasilitas::factory()->create();

    $this->actingAs($admin)
        ->delete(route('admin.fasilitas.destroy', $fasilitas))
        ->assertRedirect(route('admin.fasilitas.index'));

    $this->assertDatabaseMissing('fasilitas', ['id' => $fasilitas->id]);
});

it('menampilkan fasilitas paket pada halaman publik', function () {
    $fasilitas = Fasilitas::factory()->create(['nama' => 'Mini zoo edukatif']);
    $paket = TiketPaket::factory()->create();
    $paket->fasilitas()->attach($fasilitas);

    $this->get('/')
        ->assertOk()
        ->assertSeeText('Mini zoo edukatif');
});

it('mengizinkan admin membuka halaman kelola fasilitas', function () {
    $admin = User::factory()->admin()->create();
    $fasilitas = Fasilitas::factory()->create();

    $this->actingAs($admin)
        ->get(route('admin.fasilitas.index'))
        ->assertOk()
        ->assertSeeText($fasilitas->nama);

    $this->actingAs($admin)->get(route('admin.fasilitas.create'))->assertOk();
    $this->actingAs($admin)->get(route('admin.fasilitas.edit', $fasilitas))->assertOk();
});
