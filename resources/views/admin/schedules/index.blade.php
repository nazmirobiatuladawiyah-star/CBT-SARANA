@extends('layouts.app')

@section('title', 'Jadwal - Halaman Admin')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <p class="text-primary text-uppercase small fw-bold mb-1">Kelola jam operasional</p>
            <h1 class="h2 fw-bold mb-0">Jadwal Koperasi</h1>
        </div>
        @if ($availableDays !== [])
            <a href="{{ route('admin.schedules.create') }}" class="btn btn-primary-custom">
                <i class="bi bi-plus-lg me-2"></i>Tambah Jadwal
            </a>
        @endif
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body border-bottom">
            <form method="GET" action="{{ route('admin.schedules.index') }}" class="d-flex flex-column flex-sm-row gap-2" role="search">
                <label for="schedule-search" class="visually-hidden">Cari jadwal</label>
                <input
                    id="schedule-search"
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    class="form-control"
                    placeholder="Cari hari"
                >
                <button type="submit" class="btn btn-primary-custom text-nowrap">
                    <i class="bi bi-search me-1"></i>Cari
                </button>
                @if ($search !== '')
                    <a href="{{ route('admin.schedules.index') }}" class="btn btn-outline-secondary text-nowrap">Hapus</a>
                @endif
            </form>
        </div>

        @if ($schedules->isEmpty())
            <div class="card-body text-center py-5">
                @if ($search !== '')
                    <i class="bi bi-search text-primary fs-1"></i>
                    <h2 class="h5 fw-bold mt-3">Jadwal tidak ditemukan</h2>
                    <p class="text-secondary mb-0">Tidak ada jadwal yang cocok dengan "{{ $search }}".</p>
                @else
                    <i class="bi bi-calendar-week text-primary fs-1"></i>
                    <h2 class="h5 fw-bold mt-3">Belum ada jadwal</h2>
                    <p class="text-secondary mb-0">Tambahkan jam operasional koperasi dari Senin sampai Sabtu.</p>
                @endif
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" class="px-4">Hari</th>
                            <th scope="col">Jam Operasional</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-end px-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($schedules as $schedule)
                            <tr>
                                <th scope="row" class="px-4">{{ $schedule->day }}</th>
                                <td>
                                    @if ($schedule->is_closed)
                                        -
                                    @elseif ($schedule->open_time && $schedule->close_time)
                                        {{ substr($schedule->open_time, 0, 5) }}–{{ substr($schedule->close_time, 0, 5) }}
                                    @else
                                        <span class="text-secondary">Belum lengkap</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($schedule->is_closed)
                                        <span class="badge rounded-pill bg-secondary-subtle text-secondary-emphasis">Tutup</span>
                                    @else
                                        <span class="badge rounded-pill bg-success-subtle text-success-emphasis">Buka</span>
                                    @endif
                                </td>
                                <td class="text-end px-4">
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('admin.schedules.edit', $schedule) }}" class="btn btn-sm btn-outline-primary">
                                            Edit
                                        </a>
                                        <form
                                            action="{{ route('admin.schedules.destroy', $schedule) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus jadwal hari {{ $schedule->day }}?')"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    @if ($availableDays === [])
        <p class="small text-secondary mt-3 mb-0">Jadwal Senin sampai Sabtu sudah diatur semua.</p>
    @endif
@endsection
