@extends('layouts.app')

@section('title', 'Tambah Status Layanan - Halaman Admin')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.services.index') }}" class="text-decoration-none">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Layanan
        </a>
        <h1 class="h2 fw-bold mt-3 mb-0">Tambah Status Layanan</h1>
    </div>

    @if ($serviceTypes === [])
        <div class="alert alert-info" role="status">
            Semua jenis layanan sudah memiliki status.
        </div>
    @else
        @include('admin.services._form')
    @endif
@endsection
