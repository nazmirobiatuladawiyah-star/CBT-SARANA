@extends('layouts.app')

@section('title', 'Produk - Halaman Admin')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <p class="text-primary text-uppercase small fw-bold mb-1">Kelola inventaris</p>
            <h1 class="h2 fw-bold mb-0">Produk</h1>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary-custom">
            <i class="bi bi-plus-lg me-2"></i>Tambah Produk
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body border-bottom">
            <form method="GET" action="{{ route('admin.products.index') }}" class="d-flex flex-column flex-sm-row gap-2"
                role="search">
                <label for="product-search" class="visually-hidden">Cari produk</label>
                <input id="product-search" type="search" name="search" value="{{ $search }}" class="form-control"
                    placeholder="Cari nama produk">
                <button type="submit" class="btn btn-primary-custom text-nowrap">
                    <i class="bi bi-search me-1"></i>Cari
                </button>
                @if ($search !== '')
                    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary text-nowrap">Hapus</a>
                @endif
            </form>
        </div>

        @if ($products->isEmpty())
            <div class="card-body text-center py-5">
                @if ($search !== '')
                    <i class="bi bi-search text-primary fs-1"></i>
                    <h2 class="h5 fw-bold mt-3">Produk tidak ditemukan</h2>
                    <p class="text-secondary mb-0">Tidak ada produk yang cocok dengan "{{ $search }}".</p>
                @else
                    <i class="bi bi-box-seam text-primary fs-1"></i>
                    <h2 class="h5 fw-bold mt-3">Belum ada produk</h2>
                    <p class="text-secondary mb-0">Tambahkan produk pertama agar tampil di halaman kategori.</p>
                @endif
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" class="px-4">Produk</th>
                            <th scope="col">Kategori</th>
                            <th scope="col">Harga</th>
                            <th scope="col">Stok</th>
                            <th scope="col" class="text-end px-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td class="px-4">
                                    <div class="d-flex align-items-center gap-3">
                                        @if ($product->image)
                                            <img src="{{ asset($product->image) }}" alt="{{ $product->product_name }}"
                                                class="rounded-3" style="width: 56px; height: 56px; object-fit: cover;">
                                        @else
                                            <div class="rounded-3 bg-light d-flex align-items-center justify-content-center text-primary"
                                                style="width: 56px; height: 56px;">
                                                <i class="bi bi-image"></i>
                                            </div>
                                        @endif
                                        <span class="fw-semibold">{{ $product->product_name }}</span>
                                    </div>
                                </td>
                                <td>{{ $product->category?->category_name ?? '-' }}</td>
                                <td>Rp {{ number_format((float) $product->price, 0, ',', '.') }}</td>
                                <td>{{ number_format($product->stock, 0, ',', '.') }}</td>
                                <td class="text-end px-4">
                                    <div class="d-inline-flex gap-2">
                                        <a href="{{ route('admin.products.edit', $product) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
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

            @if ($products->hasPages())
                <div class="card-body border-top">
                    {{ $products->links('pagination::bootstrap-5') }}
                </div>
            @endif
        @endif
    </div>
@endsection
