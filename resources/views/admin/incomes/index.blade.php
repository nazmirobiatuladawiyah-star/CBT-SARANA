@extends('layouts.app')

@section('title', 'Pemasukan - Halaman Admin')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <p class="text-primary text-uppercase small fw-bold mb-1">Catatan keuangan</p>
            <h1 class="h2 fw-bold mb-0">Pemasukan</h1>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.incomes.export', request()->query()) }}"
                class="btn btn-success rounded-pill position-relative d-inline-flex align-items-center justify-content-center px-2 py-1"
                style="font-size: .8rem; line-height: 1.2; min-width: 128px;">
                <i class="bi bi-file-earmark-excel position-absolute start-0 ms-2" aria-hidden="true"></i>
                <span>Export Excel</span>
            </a>
            <a href="{{ route('admin.incomes.create') }}" class="btn btn-primary-custom">
                <i class="bi bi-plus-lg me-2"></i>Tambah Pemasukan
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <p class="small text-secondary mb-1">Total seluruh pemasukan</p>
            <p class="h3 fw-bold text-primary mb-0">Rp {{ number_format((float) $totalIncome, 2, ',', '.') }}</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body border-bottom">
            <form method="GET" action="{{ route('admin.incomes.index') }}" class="d-flex flex-column flex-sm-row gap-2"
                role="search">
                <label for="income-search" class="visually-hidden">Cari pemasukan</label>
                <input id="income-search" type="search" name="search" value="{{ $search }}" class="form-control"
                    placeholder="Cari keterangan pemasukan">
                <button type="submit" class="btn btn-primary-custom text-nowrap">
                    <i class="bi bi-search me-1"></i>Cari
                </button>
                @if ($search !== '')
                    <a href="{{ route('admin.incomes.index') }}" class="btn btn-outline-secondary text-nowrap">Hapus</a>
                @endif
            </form>
        </div>

        @if ($incomes->isEmpty())
            <div class="card-body text-center py-5">
                @if ($search !== '')
                    <i class="bi bi-search text-primary fs-1"></i>
                    <h2 class="h5 fw-bold mt-3">Pemasukan tidak ditemukan</h2>
                    <p class="text-secondary mb-0">Tidak ada pemasukan yang cocok dengan "{{ $search }}".</p>
                @else
                    <i class="bi bi-cash-coin text-primary fs-1"></i>
                    <h2 class="h5 fw-bold mt-3">Belum ada pemasukan</h2>
                    <p class="text-secondary mb-0">Catatan pemasukan yang ditambahkan admin akan tampil di sini.</p>
                @endif
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" class="px-4">Tanggal</th>
                            <th scope="col">Keterangan</th>
                            <th scope="col">Jumlah</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-end px-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($incomes as $income)
                            @php
                                $status = $income->status ?? 'Berhasil';
                                $statusClass = match ($status) {
                                    'Berhasil' => 'bg-success-subtle text-success-emphasis',
                                    'Pending' => 'bg-warning-subtle text-warning-emphasis',
                                    'Gagal' => 'bg-danger-subtle text-danger-emphasis',
                                    default => 'bg-secondary-subtle text-secondary-emphasis',
                                };
                            @endphp
                            <tr>
                                <td class="px-4 text-nowrap">{{ $income->income_date->format('d/m/Y') }}</td>
                                <td>{{ $income->description }}</td>
                                <td class="text-nowrap">Rp {{ number_format((float) $income->amount, 2, ',', '.') }}</td>
                                <td>
                                    <span class="badge rounded-pill {{ $statusClass }} px-3 py-2">{{ $status }}</span>
                                </td>
                                <td class="text-end px-4">
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('admin.incomes.receipt', $income) }}"
                                            class="btn btn-sm btn-outline-danger px-2 py-0">
                                            Struk PDF
                                        </a>
                                        <a href="{{ route('admin.incomes.edit', $income) }}"
                                            class="btn btn-sm btn-outline-primary px-2 py-0">
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.incomes.destroy', $income) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus catatan pemasukan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-0">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($incomes->hasPages())
                <div class="card-body border-top">
                    {{ $incomes->links('pagination::bootstrap-5') }}
                </div>
            @endif
        @endif
    </div>
@endsection
