@extends('layouts.admin-dashboard')

@section('title', 'Tambah Diskon - Admin')
@section('page-title', 'Tambah Diskon')
@section('page-description', 'Buat promo untuk paket tiket yang dipilih.')
@section('page-action')
    <a href="{{ route('admin.diskon.index') }}" class="admin-btn-outline admin-btn-sm">
        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
        Kembali ke daftar diskon
    </a>
@endsection

@section('content')
    <section aria-label="Tambah diskon">
        <div class="admin-panel max-w-3xl mx-auto">
            <div class="admin-panel-heading">
                <div>
                    <h2 class="text-lg font-semibold text-brand-black">Detail diskon</h2>
                    <p class="mt-1 text-sm text-neutral-500">Lengkapi nama, paket sasaran, besaran potongan, dan masa berlaku promo.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.diskon.store') }}">
                @csrf

                <div class="px-0 py-0">
                    @include('admin.diskon._form')
                </div>

                <div class="admin-form-footer">
                    <a href="{{ route('admin.diskon.index') }}" class="admin-btn-outline admin-btn-sm">
                        Batal
                    </a>
                    <button type="submit" class="admin-btn-primary">{{ __('Simpan diskon') }}</button>
                </div>
            </form>
        </div>
    </section>
@endsection
