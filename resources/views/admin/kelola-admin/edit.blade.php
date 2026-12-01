@extends('layouts.admin-dashboard')

@section('title', 'Ubah Admin - Admin')
@section('page-title', 'Ubah Admin')
@section('page-description', 'Perbarui informasi akun admin biasa.')
@section('page-action')
    <a href="{{ route('admin.kelola-admin.index') }}" class="admin-btn-outline admin-btn-sm">&larr; Kembali ke daftar</a>
@endsection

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

                <div class="admin-form-footer">
                    <a href="{{ route('admin.kelola-admin.index') }}" class="admin-btn-outline admin-btn-sm">
                        Batal
                    </a>
                    <button type="submit" class="admin-btn-primary">{{ __('Simpan') }}</button>
                </div>
            </form>
        </div>
    </section>
@endsection
