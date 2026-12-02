@extends('layouts.app')

@section('title', 'Tambah Pengeluaran - Halaman Admin')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.expenses.index') }}" class="text-decoration-none">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Pengeluaran
        </a>
        <h1 class="h2 fw-bold mt-3 mb-0">Tambah Pengeluaran</h1>
    </div>

    @include('admin.expenses._form')
@endsection
