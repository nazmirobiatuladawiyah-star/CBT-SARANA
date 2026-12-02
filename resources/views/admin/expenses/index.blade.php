@extends('layouts.app')

@section('title', 'Pengeluaran - Halaman Admin')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <p class="text-primary text-uppercase small fw-bold mb-1">Catatan keuangan</p>
            <h1 class="h2 fw-bold mb-0">Pengeluaran</h1>
        </div>
        <a href="{{ route('admin.expenses.create') }}" class="btn btn-primary-custom">
            <i class="bi bi-plus-lg me-2"></i>Tambah Pengeluaran
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <p class="small text-secondary mb-1">Total seluruh pengeluaran</p>
            <p class="h3 fw-bold text-primary mb-0">Rp {{ number_format((float) $totalExpense, 2, ',', '.') }}</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body border-bottom">
            <form method="GET" action="{{ route('admin.expenses.index') }}" class="d-flex flex-column flex-sm-row gap-2"
                role="search">
                <label for="expense-search" class="visually-hidden">Cari pengeluaran</label>
                <input id="expense-search" type="search" name="search" value="{{ $search }}" class="form-control"
                    placeholder="Cari keterangan pengeluaran">
                <button type="submit" class="btn btn-primary-custom text-nowrap">
                    <i class="bi bi-search me-1"></i>Cari
                </button>
                @if ($search !== '')
                    <a href="{{ route('admin.expenses.index') }}" class="btn btn-outline-secondary text-nowrap">Hapus</a>
                @endif
            </form>
        </div>

        @if ($expenses->isEmpty())
            <div class="card-body text-center py-5">
                @if ($search !== '')
                    <i class="bi bi-search text-primary fs-1"></i>
                    <h2 class="h5 fw-bold mt-3">Pengeluaran tidak ditemukan</h2>
                    <p class="text-secondary mb-0">Tidak ada pengeluaran yang cocok dengan "{{ $search }}".</p>
                @else
                    <i class="bi bi-cash-stack text-primary fs-1"></i>
                    <h2 class="h5 fw-bold mt-3">Belum ada pengeluaran</h2>
                    <p class="text-secondary mb-0">Catatan pengeluaran yang ditambahkan admin akan tampil di sini.</p>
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
                            <th scope="col" class="text-end px-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($expenses as $expense)
                            <tr>
                                <td class="px-4 text-nowrap">{{ $expense->expense_date->format('d/m/Y') }}</td>
                                <td>{{ $expense->description }}</td>
                                <td class="text-nowrap">Rp {{ number_format((float) $expense->amount, 2, ',', '.') }}</td>
                                <td class="text-end px-4">
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('admin.expenses.edit', $expense) }}"
                                            class="btn btn-sm btn-outline-primary">Edit</a>
                                        <form action="{{ route('admin.expenses.destroy', $expense) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus catatan pengeluaran ini?')">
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

            @if ($expenses->hasPages())
                <div class="card-body border-top">
                    {{ $expenses->links('pagination::bootstrap-5') }}
                </div>
            @endif
        @endif
    </div>
@endsection
