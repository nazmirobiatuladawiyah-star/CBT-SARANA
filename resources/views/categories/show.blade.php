@extends('layouts.app')

@section('title', $category->category_name . ' - SARANA')

@section('content')
    <div class="mb-4">
        <a href="{{ route('home') }}#kategori-koperasi" class="text-decoration-none">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke kategori
        </a>
    </div>


    <section>
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
            <div>
                <h2 class="h3 fw-bold mb-1">Produk dalam kategori ini</h2>
                <p class="text-secondary mb-0">
                    Total {{ number_format($category->products_count, 0, ',', '.') }} produk
                    @if ($search !== '')
                        <span class="mx-1">&middot;</span>{{ number_format($products->count(), 0, ',', '.') }} hasil
                        pencarian
                    @endif
                </p>
            </div>

            @if ($category->products_count > 0)
                <form method="GET" action="{{ route('categories.show', $category) }}" class="d-flex gap-2" role="search">
                    <label for="category-product-search" class="visually-hidden">Cari produk di kategori ini</label>
                    <input id="category-product-search" type="search" name="search" value="{{ $search }}"
                        class="form-control" placeholder="Cari nama atau deskripsi produk">
                    <button type="submit" class="btn btn-primary-custom text-nowrap">
                        <i class="bi bi-search me-1"></i>Cari
                    </button>
                    @if ($search !== '')
                        <a href="{{ route('categories.show', $category) }}" class="btn btn-outline-secondary text-nowrap">
                            Hapus
                        </a>
                    @endif
                </form>
            @endif
        </div>

        @if ($products->isEmpty())
            <div class="card border-0 shadow-sm rounded-4 p-4 text-center" role="status">
                @if ($search !== '')
                    <i class="bi bi-search text-primary fs-1"></i>
                    <p class="text-secondary mt-3 mb-0">Produk "{{ $search }}" tidak ditemukan.</p>
                @else
                    <i class="bi bi-box-seam text-primary fs-1"></i>
                    <p class="text-secondary mt-3 mb-0">Belum ada produk di kategori ini.</p>
                @endif
            </div>
        @else
            <div class="row g-4">
                @foreach ($products as $product)
                    <div class="col-sm-6 col-lg-4">
                        <button type="button" class="w-100 h-100 p-0 border-0 bg-transparent text-start"
                            data-bs-toggle="modal" data-bs-target="#product-description-{{ $product->id }}"
                            aria-label="Lihat deskripsi {{ $product->product_name }}">
                            <article class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                                @if ($product->image)
                                    <img src="{{ asset($product->image) }}" alt="{{ $product->product_name }}"
                                        class="w-100" style="height: 220px; object-fit: cover;">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center text-primary"
                                        style="height: 220px;">
                                        <i class="bi bi-image fs-1"></i>
                                    </div>
                                @endif
                                <div class="card-body">
                                    <h3 class="h5 fw-bold">{{ $product->product_name }}</h3>
                                    @if ($product->description)
                                        <p class="text-secondary">{{ $product->description }}</p>
                                    @endif
                                    <div class="d-flex justify-content-between align-items-center gap-2 mt-auto">
                                        <span class="fw-semibold text-primary">
                                            Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                                        </span>
                                        <span class="small text-secondary">
                                            Stok: {{ number_format($product->stock, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>
                            </article>
                        </button>
                        <x-product-description :product="$product" :category-name="$category->category_name" />
                    </div>
                @endforeach
            </div>
        @endif
    </section>
@endsection
