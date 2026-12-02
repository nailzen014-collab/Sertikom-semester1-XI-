<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Akses Ditolak - The Nice Park</title>

        <link rel="icon" type="image/x-icon" href="{{ asset('images/tha-nice-park.jpg') }}">
        @vite('resources/css/app.css')
    </head>
    <body class="flex min-h-screen items-center justify-center bg-brand-navy-50 px-4 font-sans text-brand-navy antialiased">
        <main class="w-full max-w-lg rounded-2xl border border-brand-gray bg-brand-white p-8 text-center shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-brand-gold-600">Akses ditolak</p>
            <h1 class="mt-3 text-2xl font-bold text-brand-black">Anda tidak memiliki akses ke halaman ini</h1>
            <p class="mt-3 text-sm leading-6 text-neutral-500">
                Halaman ini hanya dapat dibuka oleh pengguna dengan peran yang sesuai. Silakan kembali ke halaman yang tersedia untuk akun Anda.
            </p>

            <div class="mt-7 flex flex-wrap justify-center gap-3">
                @auth
                    <a href="{{ Auth::user()->isAdmin() ? route('admin.dashboard') : route('user.dashboard') }}"
                       class="rounded-lg bg-brand-gold px-5 py-2.5 text-sm font-semibold text-brand-navy transition hover:bg-brand-gold-600">
                        Ke dashboard saya
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="rounded-lg bg-brand-gold px-5 py-2.5 text-sm font-semibold text-brand-navy transition hover:bg-brand-gold-600">
                        Masuk
                    </a>
                @endauth
                <a href="{{ route('landing') }}"
                   class="rounded-lg border border-brand-gray px-5 py-2.5 text-sm font-semibold text-brand-navy transition hover:border-brand-navy">
                    Kembali ke beranda
                </a>
            </div>
        </main>
    </body>
</html>
