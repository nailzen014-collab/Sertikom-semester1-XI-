@extends('layouts.admin-dashboard')

@section('title', 'Ubah Fasilitas - Admin')
@section('page-title', 'Ubah Fasilitas')
@section('page-description', 'Perbarui nama atau deskripsi data fasilitas.')
@section('page-action')
    <a href="{{ route('admin.fasilitas.index') }}" class="admin-btn-outline admin-btn-sm">
        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
        Kembali ke daftar fasilitas
    </a>
@endsection

@section('content')
    <section aria-label="Ubah fasilitas">
        <div class="admin-panel max-w-3xl mx-auto">
            <div class="admin-panel-heading">
                <div>
                    <h2 class="text-lg font-semibold text-brand-black">Detail fasilitas</h2>
                    <p class="mt-1 text-sm text-neutral-500">Perubahan nama akan ikut tampil pada semua paket yang memakainya.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.fasilitas.update', $fasilitas) }}" enctype="multipart/form-data">
                @csrf
                @method('put')

                <div class="px-0 py-0">
                    @include('admin.fasilitas._form')
                </div>

                <div class="admin-form-footer">
                    <a href="{{ route('admin.fasilitas.index') }}" class="admin-btn-outline admin-btn-sm">
                        Batal
                    </a>
                    <button type="submit" class="admin-btn-primary">{{ __('Simpan perubahan') }}</button>
                </div>
            </form>
        </div>
    </section>
@endsection
