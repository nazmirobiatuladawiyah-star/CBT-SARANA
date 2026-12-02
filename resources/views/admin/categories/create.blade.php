@extends('layouts.app')

@section('title', 'Tambah Kategori - Halaman Admin')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.categories.index') }}" class="text-decoration-none">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Kategori
        </a>
        <h1 class="h2 fw-bold mt-3 mb-0">Tambah Kategori</h1>
    </div>

    @include('admin.categories._form')
@endsection
