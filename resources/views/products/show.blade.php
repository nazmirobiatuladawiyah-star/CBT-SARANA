@extends('layouts.app')

@section('title', $product->product_name . ' - SARANA')

@section('content')
    <div class="mb-4">
        <a href="{{ url()->previous() === url()->current() ? route('home') . '#produk' : url()->previous() }}" class="text-decoration-none">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="row g-0 align-items-center">
            <div class="col-lg-5 p-4 p-lg-5">
                @if ($product->image)
                    <img src="{{ asset($product->image) }}" alt="{{ $product->product_name }}"
                        class="img-fluid rounded-4 shadow-sm w-100" style="max-height: 380px; object-fit: cover;">
                @else
                    <div class="d-flex align-items-center justify-content-center text-primary bg-light rounded-4 w-100"
                        style="height: 320px;">
                        <i class="bi bi-image" style="font-size: 4rem;"></i>
                    </div>
                @endif
            </div>

            <div class="col-lg-7">
                <div class="p-4 p-lg-5 d-flex flex-column h-100">
                    <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis px-3 py-2 mb-3 align-self-start">
                        {{ $product->category?->category_name ?? 'Tanpa kategori' }}
                    </span>

                    <h1 class="h2 fw-bold mb-3">{{ $product->product_name }}</h1>

                    <p class="fs-3 fw-bold text-primary mb-1">
                        Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                    </p>
                    <p class="text-secondary mb-4">
                        Stok tersedia:
                        <span class="fw-semibold {{ $product->stock > 0 ? 'text-dark' : 'text-danger' }}">
                            {{ number_format($product->stock, 0, ',', '.') }}
                        </span>
                    </p>

                    <div class="mb-4">
                        <h2 class="h6 fw-semibold text-uppercase text-secondary mb-2">Deskripsi</h2>
                        <p class="text-secondary mb-0" style="line-height: 1.75;">
                            {{ $product->description ?: 'Deskripsi belum tersedia.' }}
                        </p>
                    </div>

                    @auth
                        @if (auth()->user()->role === 'admin')
                            <hr class="my-4">
                            <p class="small text-uppercase fw-bold text-primary mb-3">Transaksi Admin</p>

                            <form action="{{ route('admin.products.purchase', $product) }}" method="POST" id="purchaseForm" class="mt-auto">
                                @csrf
                                <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">
                                    <div class="d-flex align-items-center gap-3">
                                        @if ($product->image)
                                            <img src="{{ asset($product->image) }}" alt="{{ $product->product_name }}"
                                                class="rounded-3 border" style="width: 64px; height: 64px; object-fit: cover;">
                                        @else
                                            <div class="rounded-3 border bg-light d-flex align-items-center justify-content-center text-primary"
                                                style="width: 64px; height: 64px;">
                                                <i class="bi bi-image fs-4"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <p class="small text-secondary mb-1">Total harga</p>
                                            <p class="fw-bold text-dark fs-5 mb-0" id="totalPrice">
                                                Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="ms-auto">
                                        <div class="d-flex align-items-center border rounded-3 overflow-hidden">
                                            <button type="button" class="btn btn-light border-0 px-3 py-2" id="qtyMinus"
                                                aria-label="Kurangi jumlah" {{ $product->stock < 1 ? 'disabled' : '' }}>
                                                <i class="bi bi-dash-lg"></i>
                                            </button>
                                            <input type="number" name="quantity" id="quantity"
                                                class="form-control border-0 text-center shadow-none @error('quantity') is-invalid @enderror"
                                                style="width: 72px;" min="1" max="{{ $product->stock }}"
                                                value="{{ old('quantity', 1) }}" {{ $product->stock < 1 ? 'disabled' : '' }} required>
                                            <button type="button" class="btn btn-light border-0 px-3 py-2" id="qtyPlus"
                                                aria-label="Tambah jumlah" {{ $product->stock < 1 ? 'disabled' : '' }}>
                                                <i class="bi bi-plus-lg"></i>
                                            </button>
                                        </div>
                                        @error('quantity')
                                            <div class="small text-danger mt-2">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary-custom w-100 mt-4 py-2" {{ $product->stock < 1 ? 'disabled' : '' }}>
                                    <i class="bi bi-bag-check me-2"></i>Beli Sekarang
                                </button>

                                @if ($product->stock < 1)
                                    <p class="small text-danger mt-3 mb-0">Stok habis, transaksi tidak dapat dilakukan.</p>
                                @endif
                            </form>

                            <script>
                                (function () {
                                    const price = {{ (float) $product->price }};
                                    const maxStock = {{ (int) $product->stock }};
                                    const qtyInput = document.getElementById('quantity');
                                    const totalPrice = document.getElementById('totalPrice');
                                    const minusBtn = document.getElementById('qtyMinus');
                                    const plusBtn = document.getElementById('qtyPlus');
                                    if (!qtyInput || !totalPrice) return;

                                    const formatRupiah = (n) => 'Rp ' + new Intl.NumberFormat('id-ID').format(n);
                                    const clamp = (v) => Math.min(maxStock, Math.max(1, v));
                                    const sync = () => {
                                        const qty = clamp(parseInt(qtyInput.value, 10) || 1);
                                        qtyInput.value = qty;
                                        totalPrice.textContent = formatRupiah(price * qty);
                                    };

                                    minusBtn?.addEventListener('click', () => { qtyInput.value = clamp((parseInt(qtyInput.value, 10) || 1) - 1); sync(); });
                                    plusBtn?.addEventListener('click', () => { qtyInput.value = clamp((parseInt(qtyInput.value, 10) || 1) + 1); sync(); });
                                    qtyInput.addEventListener('input', sync);
                                    sync();
                                })();
                            </script>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </div>
@endsection
