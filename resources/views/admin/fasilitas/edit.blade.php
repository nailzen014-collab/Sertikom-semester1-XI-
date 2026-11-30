@extends('layouts.admin-dashboard')

@section('title', 'Ubah Fasilitas - Admin')
@section('page-title', 'Ubah Fasilitas')
@section('page-description', 'Perbarui nama atau deskripsi data fasilitas.')
@section('page-action')
    <a href="{{ route('admin.fasilitas.index') }}" class="admin-heading-action">&larr; Kembali ke daftar fasilitas</a>
@endsection

@section('content')
    <div class="py-8">
        <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('admin.fasilitas.update', $fasilitas) }}" enctype="multipart/form-data">
                @csrf
                @method('put')

                <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-100 px-6 py-5 sm:px-8">
                        <h2 class="text-lg font-semibold text-gray-900">Detail fasilitas</h2>
                        <p class="mt-1 text-sm text-gray-500">Perubahan nama akan ikut tampil pada semua paket yang memakainya.</p>
                    </div>

                    <div class="px-6 py-6 sm:px-8">
                        @include('admin.fasilitas._form')
                    </div>

                    <div class="flex items-center justify-end gap-3 border-t border-gray-100 bg-gray-50/70 px-6 py-4 sm:px-8">
                        <a href="{{ route('admin.fasilitas.index') }}" class="park-btn-lift rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                            Batal
                        </a>
                        <x-primary-button>{{ __('Simpan perubahan') }}</x-primary-button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
