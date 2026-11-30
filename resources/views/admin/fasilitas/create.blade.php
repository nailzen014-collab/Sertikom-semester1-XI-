@extends('layouts.admin-dashboard')

@section('title', 'Tambah Fasilitas - Admin')
@section('page-title', 'Tambah Fasilitas')
@section('page-description', 'Buat data fasilitas baru untuk dipilih pada tiket atau paket.')
@section('page-action')
    <a href="{{ route('admin.fasilitas.index') }}" class="admin-table-action">
        &larr; Kembali ke daftar fasilitas
        <svg class="h-3.5 w-3.5 ml-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
    </a>
@endsection

@section('content')
    <section aria-label="Tambah fasilitas">
        <div class="admin-panel max-w-3xl mx-auto">
            <div class="admin-panel-heading">
                <div>
                    <h2 class="text-lg font-semibold text-brand-black">Detail fasilitas</h2>
                    <p class="mt-1 text-sm text-neutral-500">Nama fasilitas harus unik agar mudah dipilih saat mengatur paket.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.fasilitas.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="px-0 py-0">
                    @include('admin.fasilitas._form')
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-neutral-200 bg-brand-navy-50 px-6 py-4 sm:px-8">
                    <a href="{{ route('admin.fasilitas.index') }}" class="admin-btn-outline admin-btn-sm">
                        Batal
                    </a>
                    <x-primary-button>{{ __('Simpan fasilitas') }}</x-primary-button>
                </div>
            </form>
        </div>
    </section>
@endsection
