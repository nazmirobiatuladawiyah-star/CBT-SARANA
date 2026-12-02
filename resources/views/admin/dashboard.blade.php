@extends('layouts.app')

@section('title', 'Dashboard Admin - SARANA')

@section('content')
    <div class="admin-dashboard">
        <section class="admin-dashboard-hero rounded-4 p-4 p-lg-5 mb-4 shadow-sm text-white">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-4">
                <div>
                    <p class="text-uppercase small fw-bold mb-2 opacity-75">Dashboard SARANA</p>
                    <h1 class="h2 fw-bold mb-2">Selamat datang, {{ auth()->user()->name }}</h1>
                    <p class="mb-0 opacity-75">Kelola katalog, layanan, dan catatan keuangan dari satu tempat.</p>
                </div>
                <a href="{{ route('admin.products.create') }}" class="btn btn-light text-primary fw-semibold rounded-pill px-4 py-2 text-nowrap">
                    <i class="bi bi-plus-lg me-2" aria-hidden="true"></i>Tambah Produk
                </a>
            </div>
        </section>

        <section aria-labelledby="dashboard-summary-title" class="mb-5">
            <div class="mb-3">
                <p class="text-primary text-uppercase small fw-bold mb-1">Ringkasan</p>
                <h2 id="dashboard-summary-title" class="h4 fw-bold mb-0">Gambaran singkat</h2>
            </div>

            <div class="row g-3">
                <div class="col-12 col-sm-6 col-xxl-3">
                    <article class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body d-flex align-items-center gap-3 p-4">
                            <span class="admin-dashboard-stat-icon bg-primary-subtle text-primary" aria-hidden="true">
                                <i class="bi bi-box-seam"></i>
                            </span>
                            <div>
                                <p class="small text-secondary mb-1">Total Produk</p>
                                <p class="h3 fw-bold text-dark mb-0">{{ number_format($productCount) }}</p>
                            </div>
                        </div>
                    </article>
                </div>

                <div class="col-12 col-sm-6 col-xxl-3">
                    <article class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body d-flex align-items-center gap-3 p-4">
                            <span class="admin-dashboard-stat-icon bg-info-subtle text-info-emphasis" aria-hidden="true">
                                <i class="bi bi-tags"></i>
                            </span>
                            <div>
                                <p class="small text-secondary mb-1">Kategori</p>
                                <p class="h3 fw-bold text-dark mb-0">{{ number_format($categoryCount) }}</p>
                            </div>
                        </div>
                    </article>
                </div>

                <div class="col-12 col-sm-6 col-xxl-3">
                    <article class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body d-flex align-items-center gap-3 p-4">
                            <span class="admin-dashboard-stat-icon bg-success-subtle text-success" aria-hidden="true">
                                <i class="bi bi-arrow-down-left"></i>
                            </span>
                            <div>
                                <p class="small text-secondary mb-1">Total Pemasukan</p>
                                <p class="h5 fw-bold text-dark mb-0">Rp {{ number_format((float) $incomeTotal, 2, ',', '.') }}</p>
                            </div>
                        </div>
                    </article>
                </div>

                <div class="col-12 col-sm-6 col-xxl-3">
                    <article class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body d-flex align-items-center gap-3 p-4">
                            <span class="admin-dashboard-stat-icon bg-danger-subtle text-danger" aria-hidden="true">
                                <i class="bi bi-arrow-up-right"></i>
                            </span>
                            <div>
                                <p class="small text-secondary mb-1">Total Pengeluaran</p>
                                <p class="h5 fw-bold text-dark mb-0">Rp {{ number_format((float) $expenseTotal, 2, ',', '.') }}</p>
                            </div>
                        </div>
                    </article>
                </div>
            </div>
        </section>
    </div>
@endsection
