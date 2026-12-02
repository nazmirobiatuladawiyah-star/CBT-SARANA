@extends('layouts.app')

@section('title', 'Edit Jadwal - Halaman Admin')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.schedules.index') }}" class="text-decoration-none">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Jadwal
        </a>
        <h1 class="h2 fw-bold mt-3 mb-0">Edit Jadwal {{ $schedule->day }}</h1>
    </div>

    @include('admin.schedules._form', ['schedule' => $schedule])
@endsection
