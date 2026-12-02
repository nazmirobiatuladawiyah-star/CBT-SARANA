@extends('layouts.app')

@section('title', 'Edit Status Layanan - Halaman Admin')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.services.index') }}" class="text-decoration-none">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Layanan
        </a>
        <h1 class="h2 fw-bold mt-3 mb-0">Edit Status Layanan</h1>
    </div>

    @include('admin.services._form', ['service' => $service])
@endsection
