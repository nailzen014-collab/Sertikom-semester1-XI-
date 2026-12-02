<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function aktifkanCaptcha(): void
{
    config(['captcha.enabled' => true]);
}

it('menyajikan gambar captcha dan menyimpan kode di sesi', function () {
    $this->get(route('captcha.image'))
        ->assertOk()
        ->assertHeader('Content-Type', 'image/svg+xml');

    expect(session('captcha_code'))->toBeString()->toHaveLength(5);
});

it('menolak login tanpa captcha yang valid', function () {
    aktifkanCaptcha();

    $user = User::factory()->create();

    $this->withSession(['captcha_code' => 'ABCDE'])
        ->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])
        ->assertSessionHasErrors('captcha');

    $this->assertGuest();
});

it('menolak login dengan captcha yang salah', function () {
    aktifkanCaptcha();

    $user = User::factory()->create();

    $this->withSession(['captcha_code' => 'ABCDE'])
        ->post('/login', [
            'email' => $user->email,
            'password' => 'password',
            'captcha' => 'WRONG',
        ])
        ->assertSessionHasErrors('captcha');

    $this->assertGuest();
});

it('menerima login dengan captcha yang benar', function () {
    aktifkanCaptcha();

    $user = User::factory()->create();

    $this->withSession(['captcha_code' => 'ABCDE'])
        ->post('/login', [
            'email' => $user->email,
            'password' => 'password',
            'captcha' => 'abcde',
        ])
        ->assertRedirect(route('user.dashboard', absolute: false));

    $this->assertAuthenticatedAs($user);
});

it('menolak registrasi tanpa captcha dan tidak membuat akun', function () {
    aktifkanCaptcha();

    $this->post('/register', [
        'nama' => 'Pengunjung Bot',
        'email' => 'bot@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertSessionHasErrors('captcha');

    expect(User::where('email', 'bot@example.com')->exists())->toBeFalse();
});

it('menerima registrasi dengan captcha yang benar', function () {
    aktifkanCaptcha();

    $this->withSession(['captcha_code' => 'ABCDE'])
        ->post('/register', [
            'nama' => 'Pengunjung Baru',
            'email' => 'baru@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'captcha' => 'ABCDE',
        ])
        ->assertRedirect(route('user.dashboard', absolute: false));

    $this->assertAuthenticated();
});
