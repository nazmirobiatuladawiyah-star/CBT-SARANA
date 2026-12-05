@extends('layouts.app')

@section('title', 'Layanan - Halaman Admin')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <p class="text-primary text-uppercase small fw-bold mb-1">Kelola ketersediaan</p>
            <h1 class="h2 fw-bold mb-0">Layanan</h1>
        </div>
        @if ($availableServiceTypes !== [])
            <a href="{{ route('admin.services.create') }}" class="btn btn-primary-custom">
                <i class="bi bi-plus-lg me-2"></i>Tambah Status
            </a>
        @endif
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body border-bottom">
            <form method="GET" action="{{ route('admin.services.index') }}" class="d-flex flex-column flex-sm-row gap-2" role="search">
                <label for="service-search" class="visually-hidden">Cari layanan</label>
                <input
                    id="service-search"
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    class="form-control"
                    placeholder="Cari nama layanan"
                >
                <button type="submit" class="btn btn-primary-custom text-nowrap">
                    <i class="bi bi-search me-1"></i>Cari
                </button>
                @if ($search !== '')
                    <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary text-nowrap">Hapus</a>
                @endif
            </form>
        </div>

        @if ($services->isEmpty())
            <div class="card-body text-center py-5">
                @if ($search !== '')
                    <i class="bi bi-search text-primary fs-1"></i>
                    <h2 class="h5 fw-bold mt-3">Layanan tidak ditemukan</h2>
                    <p class="text-secondary mb-0">Tidak ada layanan yang cocok dengan "{{ $search }}".</p>
                @else
                    <i class="bi bi-tools text-primary fs-1"></i>
                    <h2 class="h5 fw-bold mt-3">Belum ada status layanan</h2>
                    <p class="text-secondary mb-0">Tambahkan status Mas Den, Fotokopian, atau Cukur Rambut.</p>
                @endif
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" class="px-4">Layanan</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-end px-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($services as $service)
                            @php
                                $statusOptions = \App\Models\Service::STATUS_OPTIONS[$service->service_name] ?? [];
                            @endphp
                            <tr>
                                <td class="px-4 fw-semibold">{{ $service->service_name }}</td>
                                <td>
                                    <form action="{{ route('admin.services.status', $service) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <select
                                            name="status"
                                            class="form-select form-select-sm d-inline-block w-auto rounded-pill fw-semibold border-0 {{ $service->statusBadgeClass() }}"
                                            aria-label="Ubah status {{ $service->service_name }}"
                                            onchange="this.form.submit()"
                                        >
                                            @foreach ($statusOptions as $status)
                                                <option value="{{ $status }}" @selected($service->status === $status)>
                                                    {{ $status }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                                <td class="text-end px-4">
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-sm btn-outline-primary">
                                            Edit
                                        </a>
                                        <form
                                            action="{{ route('admin.services.destroy', $service) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus status layanan ini?')"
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

    @if ($availableServiceTypes === [])
        <p class="small text-secondary mt-3 mb-0">Semua jenis layanan sudah memiliki status.</p>
    @endif
@endsection
