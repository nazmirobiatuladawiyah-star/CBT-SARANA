@extends('layouts.app')

@section('title', 'Kategori - Halaman Admin')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <p class="text-primary text-uppercase small fw-bold mb-1">Kelola produk</p>
            <h1 class="h2 fw-bold mb-0">Kategori</h1>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary-custom">
            <i class="bi bi-plus-lg me-2"></i>Tambah Kategori
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body border-bottom">
            <form method="GET" action="{{ route('admin.categories.index') }}" class="d-flex flex-column flex-sm-row gap-2"
                role="search">
                <label for="category-search" class="visually-hidden">Cari kategori</label>
                <input id="category-search" type="search" name="search" value="{{ $search }}" class="form-control"
                    placeholder="Cari nama kategori">
                <button type="submit" class="btn btn-primary-custom text-nowrap">
                    <i class="bi bi-search me-1"></i>Cari
                </button>
                @if ($search !== '')
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary text-nowrap">Hapus</a>
                @endif
            </form>
        </div>

        @if ($categories->isEmpty())
            <div class="card-body text-center py-5">
                @if ($search !== '')
                    <i class="bi bi-search text-primary fs-1"></i>
                    <h2 class="h5 fw-bold mt-3">Kategori tidak ditemukan</h2>
                    <p class="text-secondary mb-0">Tidak ada kategori yang cocok dengan "{{ $search }}".</p>
                @else
                    <i class="bi bi-tags text-primary fs-1"></i>
                    <h2 class="h5 fw-bold mt-3">Belum ada kategori</h2>
                    <p class="text-secondary mb-0">Buat kategori agar produk dapat dikelompokkan di beranda.</p>
                @endif
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" class="px-4">Kategori</th>
                            <th scope="col">Jumlah Produk</th>
                            <th scope="col" class="text-end px-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr>
                                <td class="px-4">
                                    <div class="d-flex align-items-center gap-3">
                                        @if ($category->image)
                                            <img src="{{ asset($category->image) }}" alt="{{ $category->category_name }}"
                                                class="rounded-3" style="width: 72px; height: 56px; object-fit: cover;">
                                        @else
                                            <div class="rounded-3 bg-light d-flex align-items-center justify-content-center text-primary"
                                                style="width: 72px; height: 56px;">
                                                <i class="bi bi-image"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <p class="fw-semibold mb-1">{{ $category->category_name }}</p>
                                            <p class="small text-secondary mb-0">{{ $category->description }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ number_format($category->products_count, 0, ',', '.') }}</td>
                                <td class="text-end px-4">
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('admin.categories.edit', $category) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            Edit
                                        </a>
                                        @if ((int) $category->products_count === 0)
                                            <form action="{{ route('admin.categories.destroy', $category) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                            </form>
                                        @else
                                            <button type="button" class="btn btn-sm btn-outline-secondary" disabled
                                                title="Kategori masih digunakan oleh produk">
                                                Hapus
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($categories->hasPages())
                <div class="card-body border-top">
                    {{ $categories->links('pagination::bootstrap-5') }}
                </div>
            @endif
        @endif
    </div>
@endsection
