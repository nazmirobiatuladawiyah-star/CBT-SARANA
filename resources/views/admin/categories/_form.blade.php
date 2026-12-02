@php
    $isEditing = isset($category);
    $formAction = $isEditing ? route('admin.categories.update', $category) : route('admin.categories.store');
@endphp

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4 p-lg-5">
        <form action="{{ $formAction }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if ($isEditing)
                @method('PUT')
            @endif

            <div class="mb-4">
                <label for="category_name" class="form-label fw-semibold">Nama Kategori</label>
                <input type="text" name="category_name" id="category_name"
                    value="{{ old('category_name', $isEditing ? $category->category_name : '') }}"
                    class="form-control @error('category_name') is-invalid @enderror" maxlength="255" required
                    autofocus>
                @error('category_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="description" class="form-label fw-semibold">Deskripsi / tulisan kategori</label>
                <textarea name="description" id="description" rows="4" maxlength="2000"
                    class="form-control @error('description') is-invalid @enderror"
                    placeholder="Jelaskan isi atau jenis produk dalam kategori ini">{{ old('description', $isEditing ? $category->description : '') }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="image" class="form-label fw-semibold">Gambar kategori</label>
                <input type="file" name="image" id="image" accept=".jpg,.jpeg,.png,.webp"
                    class="form-control @error('image') is-invalid @enderror" @required(!$isEditing)>
                <div class="form-text">Format JPG, PNG, atau WEBP; maksimal 2 MB.</div>
                @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                @if ($isEditing && $category->image)
                    <img src="{{ asset($category->image) }}" alt="{{ $category->category_name }}" class="rounded-3 mt-3"
                        style="width: 180px; height: 120px; object-fit: cover;">
                @endif
            </div>

            <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-primary-custom">
                    {{ $isEditing ? 'Simpan Perubahan' : 'Simpan Kategori' }}
                </button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
