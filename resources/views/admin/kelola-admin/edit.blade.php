@extends('layouts.admin-dashboard')

@section('title', 'Ubah Admin - Admin')
@section('page-title', 'Ubah Admin')
@section('page-description', 'Perbarui informasi akun admin biasa.')

@section('content')
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('admin.kelola-admin.update', $admin) }}">
                    @csrf
                    @method('put')

                    @include('admin.kelola-admin._form')

                    <div class="mt-6 flex items-center gap-3">
                        <x-primary-button>{{ __('Simpan') }}</x-primary-button>
                        <a href="{{ route('admin.kelola-admin.index') }}" class="park-action-link text-sm text-gray-600 hover:underline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
