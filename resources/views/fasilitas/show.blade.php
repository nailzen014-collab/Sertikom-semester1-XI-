@extends('layouts.public')

@section('title', '{{ $fasilitas->nama }} - The Nice Park')

@section('content')
    <section class="bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav class="mb-8 flex items-center gap-2 text-sm text-neutral-500" aria-label="Breadcrumb">
                <a href="{{ route('landing') }}" class="text-brand-navy hover:text-brand-gold">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('landing') }}#fasilitas" class="text-brand-navy hover:text-brand-gold">Fasilitas</a>
                <span aria-hidden="true">/</span>
                <span class="text-brand-navy">{{ $fasilitas->nama }}</span>
            </nav>

            <div class="grid gap-10 lg:grid-cols-[1.1fr_0.9fr]">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-brand-navy">Detail Fasilitas</p>
                    <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-brand-black sm:text-4xl">{{ $fasilitas->nama }}</h1>

                    @if ($fasilitas->deskripsi)
                        <div class="mt-6 prose prose-neutral max-w-none">
                            <p class="text-base leading-7 text-neutral-500">{{ $fasilitas->deskripsi }}</p>
                        </div>
                    @endif

                    @if ($paket->isNotEmpty())
                        <div class="mt-10">
                            <h2 class="text-lg font-bold text-brand-navy">Tersedia pada paket:</h2>
                            <ul class="mt-4 flex flex-wrap gap-2">
                                @foreach ($paket as $item)
                                    <li>
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-navy-50 px-3 py-1.5 text-sm font-medium text-brand-navy">
                                            {{ $item->nama }}
                                            <span class="text-xs font-normal text-brand-navy">Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                            <a href="{{ route('landing') }}#katalog" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-brand-navy transition hover:text-brand-gold">
                                Lihat semua paket tiket
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                            </a>
                        </div>
                    @endif
                </div>

                <div class="relative overflow-hidden rounded-3xl border border-brand-gray bg-brand-navy-50">
                    @if ($fasilitas->gambar)
                        <img src="{{ $fasilitas->gambar_url }}" alt="{{ $fasilitas->nama }}" class="aspect-[4/3] w-full object-cover">
                    @else
                        <div class="aspect-[4/3] flex items-center justify-center">
                            <svg class="h-24 w-24 text-neutral-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="12" cy="12" r="3"/><path d="M3 12h18M12 3v18"/></svg>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection