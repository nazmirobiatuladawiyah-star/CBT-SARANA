@extends('layouts.app')

@section('title', 'Tambah Jadwal - Halaman Admin')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.schedules.index') }}" class="text-decoration-none">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Jadwal
        </a>
        <h1 class="h2 fw-bold mt-3 mb-0">Tambah Jadwal</h1>
    </div>

    @if ($days === [])
        <div class="alert alert-info" role="status">
            Jadwal untuk semua hari Senin sampai Sabtu sudah dibuat.
        </div>
    @else
        @include('admin.schedules._form')
    @endif
@endsection
