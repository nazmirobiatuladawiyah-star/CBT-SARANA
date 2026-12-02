@extends('layouts.app')

@section('title', 'SARANA - Home')

@section('main_class', '')

@section('content')
    <section class="sarana-hero" style="--hero-bg: url('{{ asset('images/sarana-hero.webp') }}');">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-7 col-xl-6 py-3 py-lg-4">
                    <h1 class="sarana-hero-title mb-3">
                        Informasi Koperasi &amp;
                    <br class="d-none d-sm-inline"> Layanan Sekolah <span>Mas Den</span>
                    </h1>
                    <p class="sarana-hero-subtitle mb-4">
                        Cek ketersediaan stok peralatan sekolah modern, jadwal operasional, serta status layanan fotokopi
                        dan cukur rambut sebelum datang ke koperasi.
                    </p>
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <a href="#status-layanan" class="btn btn-hero-primary d-inline-flex align-items-center gap-2">
                            <span>Lihat Status</span>
                            <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>
                        <a href="#produk" class="btn btn-hero-secondary">
                            Jelajahi Produk
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container pt-4 pb-2">
        <section class="mt-4" id="produk">
            <div class="mb-4">
                <p class="text-primary fw-bold small text-uppercase mb-1">Koperasi Sekolah</p>
                <h2 class="fs-2 fw-bold text-dark mb-0">Produk</h2>
            </div>

            @if ($products->isEmpty())
            {{-- produk kosong --}}
                <div class="card border-0 shadow-sm rounded-4 p-4 text-center">
                    <i class="bi bi-box-seam text-primary fs-2"></i>
                    <h3 class="h6 fw-bold mt-2">Belum ada produk</h3>
                    <p class="small text-secondary mb-0">Produk yang ditambahkan admin akan tampil di sini.</p>
                </div>
            @else
                <div id="productCarousel" class="carousel slide" data-bs-touch="true">
                    @if ($products->count() > 6)
                        <div class="d-flex justify-content-end gap-2 mb-3" role="group" aria-label="Navigasi produk">
                            <button type="button" class="btn btn-primary rounded-circle shadow-sm carousel-nav-button"
                                data-bs-target="#productCarousel" data-bs-slide="prev" aria-label="Produk sebelumnya">
                                <i class="bi bi-arrow-left-short fs-3" aria-hidden="true"></i>
                            </button>
                            <button type="button" class="btn btn-primary rounded-circle shadow-sm carousel-nav-button"
                                data-bs-target="#productCarousel" data-bs-slide="next" aria-label="Produk berikutnya">
                                <i class="bi bi-arrow-right-short fs-3" aria-hidden="true"></i>
                            </button>
                        </div>
                    @endif

                    <div class="carousel-inner">
                        @foreach ($products as $product)
                            @if ($loop->index % 6 === 0)
                                <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                    <div class="row g-3">
                            @endif
                            <div class="col-6 col-md-4 col-lg-3 col-xl-2">
                                <button type="button"
                                    class="w-100 h-100 p-0 border-0 bg-transparent text-start"
                                    data-bs-toggle="modal"
                                    data-bs-target="#product-description-{{ $product->id }}"
                                    aria-label="Lihat deskripsi {{ $product->product_name }}">
                                    <article class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                                        @if ($product->image)
                                            <img src="{{ asset($product->image) }}"
                                                alt="{{ $product->product_name }}" class="w-100"
                                                style="height: 120px; object-fit: cover;">
                                        @else
                                            <div class="bg-light d-flex align-items-center justify-content-center text-primary"
                                                style="height: 120px;">
                                                <i class="bi bi-image fs-3"></i>
                                            </div>
                                        @endif
                                        <div class="card-body p-3">
                                            <span class="small text-secondary d-block text-truncate">
                                                {{ $product->category?->category_name ?? 'Tanpa kategori' }}
                                            </span>
                                            <h3 class="h6 fw-bold text-dark text-truncate mt-1 mb-2"
                                                title="{{ $product->product_name }}">
                                                {{ $product->product_name }}
                                            </h3>
                                            <p class="small fw-semibold text-primary mb-1">
                                                Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                                            </p>
                                            <p class="small text-secondary mb-0">
                                                Stok: {{ number_format($product->stock, 0, ',', '.') }}
                                            </p>
                                        </div>
                                    </article>
                                </button>
                            </div>
                            @if ($loop->iteration % 6 === 0 || $loop->last)
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>

                @foreach ($products as $product)
                    <x-product-description :product="$product" :category-name="$product->category?->category_name" />
                @endforeach
            @endif
        </section>



        <section class="mt-5" id="kategori-koperasi">
            <div class="mb-4">
                <p class="text-primary fw-bold small text-uppercase mb-1">Jelajahi Koperasi</p>
                <h2 class="fs-2 fw-bold text-dark mb-0">Kategori</h2>
            </div>

            @if ($categories->isEmpty())
                <div class="card border-0 shadow-sm rounded-4 p-4 p-lg-5 text-center">
                    <i class="bi bi-tags text-primary fs-1"></i>
                    <h3 class="h5 fw-bold mt-3">Belum ada kategori</h3>
                    <p class="text-secondary mb-0">Kategori yang ditambahkan admin akan tampil di sini.</p>
                </div>
            @else
                <div class="row g-4">
                    @foreach ($categories as $category)
                        <div class="col-sm-6 col-lg-4">
                            <a href="{{ route('categories.show', $category) }}" class="text-decoration-none text-dark">
                                <article class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                                    @if ($category->image)
                                        <img src="{{ asset($category->image) }}" alt="{{ $category->category_name }}"
                                            class="w-100" style="height: 220px; object-fit: cover;">
                                    @else
                                        <div class="bg-light d-flex align-items-center justify-content-center text-primary"
                                            style="height: 220px;">
                                            <i class="bi bi-image fs-1"></i>
                                        </div>
                                    @endif
                                    <div class="card-body">
                                        <h3 class="h5 fw-bold">{{ $category->category_name }}</h3>
                                        @if ($category->description)
                                            <p class="text-secondary">{{ $category->description }}</p>
                                        @else
                                            <p class="text-secondary">Tekan untuk melihat produk di kategori ini.</p>
                                        @endif
                                        <span class="text-primary fw-semibold">
                                            Lihat {{ number_format($category->products_count, 0, ',', '.') }} produk
                                            <i class="bi bi-arrow-right ms-1"></i>
                                        </span>
                                    </div>
                                </article>
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Section status layanan --}}
        <section class="mt-5" id="status-layanan">
            <p class="text-primary fw-bold small mb-1">INFORMASI REAL-TIME</p>
            <h2 class="fs-2 fw-bold text-dark mb-4">Status Ketersediaan Layanan Hari Ini</h2>
            @php
                $masDen = $services->get('Mas Den');
                $photocopy = $services->get('Fotokopian');
                $barber = $services->get('Cukur Rambut');
            @endphp

            <div class="row g-4">
                <div class="col-md-4">
                    <article class="card h-100 rounded-4 border p-4 p-lg-5">
                        <h3 class="text-secondary text-uppercase fw-semibold small mb-3">Status Keberadaan Mas Den</h3>
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            @if ($masDen)
                                <span class="badge rounded-pill {{ $masDen->statusBadgeClass() }} px-3 py-2">
                                    <i class="bi bi-circle-fill me-1"></i>{{ $masDen->status }}
                                </span>
                            @else
                                <span class="badge rounded-pill bg-light text-secondary px-3 py-2">BELUM DIATUR</span>
                            @endif
                        </div>
                        <p class="text-secondary lh-base mb-0">
                            Mas Den berada di Koperasi Gedung Siliwangi Lt. 1 dan siap melayani siswa.
                        </p>
                    </article>
                </div>

                <div class="col-md-4">
                    <article class="card h-100 rounded-4 border p-4 p-lg-5">
                        <h3 class="text-secondary text-uppercase fw-semibold small mb-3">Info Fotokopian</h3>
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            @if ($photocopy)
                                <span class="badge rounded-pill {{ $photocopy->statusBadgeClass() }} px-3 py-2">
                                    <i class="bi bi-circle-fill me-1"></i>{{ $photocopy->status }}
                                </span>
                            @else
                                <span class="badge rounded-pill bg-light text-secondary px-3 py-2">BELUM DIATUR</span>
                            @endif
                        </div>
                        <p class="text-secondary lh-base mb-0">
                            Layanan fotokopi dokumen &amp; tugas sekolah sedang beroperasi.
                        </p>
                    </article>
                </div>

                <div class="col-md-4">
                    <article class="card h-100 rounded-4 border p-4 p-lg-5">
                        <h3 class="text-secondary text-uppercase fw-semibold small mb-3">Info Cukur Rambut</h3>
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            @if ($barber)
                                <span class="badge rounded-pill {{ $barber->statusBadgeClass() }} px-3 py-2">
                                    <i class="bi bi-circle-fill me-1"></i>{{ $barber->status }}
                                </span>
                            @else
                                <span class="badge rounded-pill bg-light text-secondary px-3 py-2">BELUM DIATUR</span>
                            @endif
                        </div>
                        <p class="text-secondary lh-base mb-0">
                            Layanan cukur rambut tata tertib sekolah tersedia di sebelah koperasi.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        <section class="mt-5" id="jadwal">
            <p class="text-primary fw-bold small mb-1">JADWAL OPERASIONAL</p>
            <h2 class="fs-2 fw-bold text-dark mb-4">Jadwal Layanan</h2>
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" class="px-4">Hari</th>
                                <th scope="col">Jam Operasional</th>
                                <th scope="col" class="text-end px-4">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($days as $day)
                                @php($schedule = $schedules->get($day))
                                <tr>
                                    <th scope="row" class="px-4">{{ $day }}</th>
                                    <td>
                                        @if ($schedule && !$schedule->is_closed && $schedule->open_time && $schedule->close_time)
                                            {{ substr($schedule->open_time, 0, 5) }}–{{ substr($schedule->close_time, 0, 5) }}
                                        @else
                                            <span class="text-secondary">-</span>
                                        @endif
                                    </td>
                                    <td class="text-end px-4">
                                        @if (!$schedule)
                                            <span class="badge rounded-pill bg-light text-secondary">Belum diatur</span>
                                        @elseif ($schedule->is_closed)
                                            <span
                                                class="badge rounded-pill bg-secondary-subtle text-secondary-emphasis">Tutup</span>
                                        @else
                                            <span
                                                class="badge rounded-pill bg-success-subtle text-success-emphasis">Buka</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
@endsection
