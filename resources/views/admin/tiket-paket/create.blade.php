@extends('layouts.admin-dashboard')

@section('title', 'Tambah Tiket/Paket - Admin')
@section('page-title', 'Tambah Tiket/Paket')
@section('page-description', 'Tambahkan tiket atau paket kunjungan baru.')
@section('page-action')
    <a href="{{ route('admin.tiket-paket.index') }}" class="admin-btn-outline admin-btn-sm">&larr; Kembali ke daftar</a>
@endsection

@section('content')
    <section aria-label="Tambah tiket/paket">
        <div class="admin-panel max-w-3xl mx-auto">
            <div class="admin-panel-heading">
                <div>
                    <h2 class="text-lg font-semibold text-brand-black">Tambah produk baru</h2>
                    <p class="mt-1 text-sm text-neutral-500">Isi nama, kategori, harga, kuota harian, dan fasilitas yang tersedia.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.tiket-paket.store') }}">
                @csrf

                <div class="px-0 py-0">
                    @include('admin.tiket-paket._form')
                </div>

                <div class="admin-form-footer">
                    <a href="{{ route('admin.tiket-paket.index') }}" class="admin-btn-outline admin-btn-sm">
                        Batal
                    </a>
                    <button type="submit" class="admin-btn-primary">{{ __('Simpan') }}</button>
                </div>
            </form>
        </div>
    </section>
@endsection
