@extends('layouts.app')

@section('title', 'Tambah Pemasukan - Halaman Admin')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.incomes.index') }}" class="text-decoration-none">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Pemasukan
        </a>
        <h1 class="h2 fw-bold mt-3 mb-0">Tambah Pemasukan</h1>
    </div>

    @include('admin.incomes._form')
@endsection
