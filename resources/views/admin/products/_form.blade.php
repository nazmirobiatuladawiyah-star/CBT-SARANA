@php
    $isEditing = isset($product);
    $formAction = $isEditing ? route('admin.products.update', $product) : route('admin.products.store');
@endphp

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4 p-lg-5">
        {{-- nyimpan produk baru --}}
        <form action="{{ $formAction }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if ($isEditing)
                @method('PUT')
            @endif

            <div class="row g-4">
                <div class="col-md-6">
                    <label for="category_id" class="form-label fw-semibold">Kategori yang tersedia</label>
                    <select name="category_id" id="category_id"
                        class="form-select @error('category_id') is-invalid @enderror" required>
                        {{-- dropdown --}}
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('category_id', $isEditing ? $product->category_id : '') === (string) $category->id)>
                                {{ $category->category_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">
                        Belum ada kategori?
                        <a href="{{ route('admin.categories.create') }}">Buat kategori baru</a>.
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="product_name" class="form-label fw-semibold">Nama Produk</label>
                    <input type="text" name="product_name" id="product_name"
                        value="{{ old('product_name', $isEditing ? $product->product_name : '') }}"
                        class="form-control @error('product_name') is-invalid @enderror" maxlength="150" required>
                    @error('product_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="image" class="form-label fw-semibold">Foto Produk</label>
                    <input type="file" name="image" id="image" accept=".jpg,.jpeg,.png,.webp"
                        class="form-control @error('image') is-invalid @enderror">
                    <div class="form-text">Format JPG, PNG, atau WEBP; maksimal 2 MB. Foto bersifat opsional.</div>
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    @if ($isEditing && $product->image)
                        <img src="{{ asset($product->image) }}" alt="{{ $product->product_name }}"
                            class="rounded-3 mt-3" style="width: 96px; height: 96px; object-fit: cover;">
                    @endif
                </div>

                <div class="col-md-6">
                    <label for="price" class="form-label fw-semibold">Harga (Rp)</label>
                    <input type="number" name="price" id="price"
                        value="{{ old('price', $isEditing ? $product->price : '') }}" min="0" step="0.01"
                        class="form-control @error('price') is-invalid @enderror" required>
                    @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="stock" class="form-label fw-semibold">Stok</label>
                    <input type="number" name="stock" id="stock"
                        value="{{ old('stock', $isEditing ? $product->stock : '0') }}" min="0" step="1"
                        class="form-control @error('stock') is-invalid @enderror" required>
                    @error('stock')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="description" class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="description" id="description" rows="4"
                        class="form-control @error('description') is-invalid @enderror" maxlength="5000">{{ old('description', $isEditing ? $product->description : '') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary-custom">
                        {{ $isEditing ? 'Simpan Perubahan' : 'Simpan Produk' }}
                    </button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                        Batal
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
