@props(['product', 'categoryName'])

<div class="modal fade" id="product-description-{{ $product->id }}" tabindex="-1"
    aria-labelledby="product-description-title-{{ $product->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content border-0 rounded-4 overflow-hidden">
            <div class="modal-header border-bottom-0 px-4 pt-4 pb-2">
                <div>
                    <h2 class="modal-title fs-4 fw-bold" id="product-description-title-{{ $product->id }}">
                        {{ $product->product_name }}
                    </h2>
                    <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis mt-2">
                        {{ $categoryName ?? 'Tanpa kategori' }}
                    </span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body px-4 pt-2 pb-4">
                <div class="row g-4 align-items-start">
                    <div class="col-md-5">
                        @if ($product->image)
                            <img src="{{ asset($product->image) }}" alt="{{ $product->product_name }}"
                                class="img-fluid w-100 rounded-3" style="height: 280px; object-fit: cover;">
                        @else
                            <div class="bg-light rounded-3 d-flex align-items-center justify-content-center text-secondary"
                                style="height: 280px;">
                                <i class="bi bi-image fs-1" aria-hidden="true"></i>
                            </div>
                        @endif
                    </div>

                    <div class="col-md-7">
                        <div class="mb-3">
                            <p class="small text-secondary fw-semibold text-uppercase mb-1">Harga</p>
                            <p class="display-6 fw-semibold text-primary mb-0">
                                Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="d-flex justify-content-between align-items-center border-bottom py-3">
                            <span class="text-secondary">Stok</span>
                            <span class="fw-semibold">
                                {{ number_format($product->stock, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="pt-3">
                            <h3 class="h6 fw-bold mb-2">Deskripsi</h3>
                            <p class="text-secondary mb-0">
                                {{ $product->description ?: 'Deskripsi belum tersedia.' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top-0 px-4 pt-0 pb-4">
                @auth
                    @if (auth()->user()->role === 'admin')
                        <form action="{{ route('admin.products.purchase', $product) }}" method="POST" class="d-flex flex-column flex-sm-row align-items-sm-end gap-2 w-100">
                            @csrf
                            <div>
                                <label for="quantity-{{ $product->id }}" class="form-label small fw-semibold mb-1">Jumlah beli</label>
                                <input type="number" name="quantity" id="quantity-{{ $product->id }}" class="form-control"
                                    min="1" max="{{ $product->stock }}" value="1" {{ $product->stock < 1 ? 'disabled' : '' }} required>
                            </div>
                            <button type="submit" class="btn btn-primary-custom" {{ $product->stock < 1 ? 'disabled' : '' }}>
                                <i class="bi bi-bag-check me-2"></i>Beli Sekarang
                            </button>
                            <button type="button" class="btn btn-outline-secondary px-4 ms-sm-auto" data-bs-dismiss="modal">Tutup</button>
                        </form>
                        @if ($product->stock < 1)
                            <p class="small text-danger mb-0 w-100">Stok habis, transaksi tidak dapat dilakukan.</p>
                        @endif
                    @else
                        <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Tutup</button>
                    @endif
                @else
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Tutup</button>
                @endauth
            </div>
        </div>
    </div>
</div>
