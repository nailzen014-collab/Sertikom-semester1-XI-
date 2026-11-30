@extends('layouts.admin-dashboard')

@section('title', 'Ubah Admin - Admin')
@section('page-title', 'Ubah Admin')
@section('page-description', 'Perbarui informasi akun admin biasa.')

@section('content')
    <section aria-label="Ubah admin">
        <div class="admin-panel max-w-3xl mx-auto">
            <div class="admin-panel-heading">
                <div>
                    <h2 class="text-lg font-semibold text-brand-black">Perbarui akun admin</h2>
                    <p class="mt-1 text-sm text-neutral-500">Isi nama, email, nomor telepon, dan kata sandi untuk akun admin.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.kelola-admin.update', $admin) }}">
                @csrf
                @method('put')

                <div class="px-0 py-0">
                    @include('admin.kelola-admin._form')
                </div>

                <div class="mt-6 flex items-center gap-3 border-t border-neutral-200 bg-brand-navy-50 px-6 py-4 sm:px-8">
                    <x-primary-button>{{ __('Simpan') }}</x-primary-button>
                    <a href="{{ route('admin.kelola-admin.index') }}" class="admin-table-action">
                        Batal
                        <svg class="h-3.5 w-3.5 ml-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                    </a>
                </div>
            </form>
        </div>
    </section>
@endsection
