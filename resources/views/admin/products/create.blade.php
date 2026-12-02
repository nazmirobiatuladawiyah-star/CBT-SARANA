@extends('layouts.app')

@section('title', 'Tambah Produk - Halaman Admin')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.products.index') }}" class="text-decoration-none">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Produk
        </a>
        <h1 class="h2 fw-bold mt-3 mb-0">Tambah Produk</h1>
    </div>

    @include('admin.products._form')
@endsection