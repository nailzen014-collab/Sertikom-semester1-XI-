@extends('layouts.admin-dashboard')

@section('title', 'Ubah Tiket/Paket - Admin')
@section('page-title', 'Ubah Tiket/Paket')
@section('page-description', 'Perbarui informasi tiket atau paket kunjungan.')

@section('content')
    <section aria-label="Ubah tiket/paket">
        <div class="admin-panel max-w-3xl mx-auto">
            <div class="admin-panel-heading">
                <div>
                    <h2 class="text-lg font-semibold text-brand-black">Perbarui produk</h2>
                    <p class="mt-1 text-sm text-neutral-500">Isi nama, kategori, harga, kuota harian, dan fasilitas yang tersedia.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.tiket-paket.update', $tiket) }}">
                @csrf
                @method('put')

                <div class="px-0 py-0">
                    @include('admin.tiket-paket._form')
                </div>

                <div class="mt-6 flex items-center gap-3 border-t border-neutral-200 bg-brand-navy-50 px-6 py-4 sm:px-8">
                    <x-primary-button>{{ __('Simpan') }}</x-primary-button>
                    <a href="{{ route('admin.tiket-paket.index') }}" class="admin-table-action">
                        Batal
                        <svg class="h-3.5 w-3.5 ml-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                    </a>
                </div>
            </form>
        </div>
    </section>
@endsection
