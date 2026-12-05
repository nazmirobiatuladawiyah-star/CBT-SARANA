@php
    $isEditing = isset($income);
    $formAction = $isEditing ? route('admin.incomes.update', $income) : route('admin.incomes.store');
@endphp

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4 p-lg-5">
        <form action="{{ $formAction }}" method="POST">
            @csrf
            @if ($isEditing)
                @method('PUT')
            @endif

            <div class="row g-4">
                <div class="col-md-4">
                    <label for="income_date" class="form-label fw-semibold">Tanggal pemasukan</label>
                    <input type="date" name="income_date" id="income_date"
                        value="{{ old('income_date', $isEditing ? $income->income_date->toDateString() : now()->toDateString()) }}"
                        class="form-control @error('income_date') is-invalid @enderror" required>
                    @error('income_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="amount" class="form-label fw-semibold">Jumlah pemasukan (Rp)</label>
                    <input type="number" name="amount" id="amount"
                        value="{{ old('amount', $isEditing ? $income->amount : '') }}" min="0.01"
                        max="9999999999.99" step="0.01" class="form-control @error('amount') is-invalid @enderror"
                        required>
                    @error('amount')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="status" class="form-label fw-semibold">Status</label>
                    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                        @foreach (['Berhasil', 'Pending', 'Gagal'] as $statusOption)
                            <option value="{{ $statusOption }}" @selected(old('status', $isEditing ? ($income->status ?? 'Berhasil') : 'Berhasil') === $statusOption)>
                                {{ $statusOption }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="description" class="form-label fw-semibold">Keterangan</label>
                    <textarea name="description" id="description" rows="4" maxlength="5000"
                        class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $isEditing ? $income->description : '') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary-custom">
                        {{ $isEditing ? 'Simpan Perubahan' : 'Simpan Pemasukan' }}
                    </button>
                    <a href="{{ route('admin.incomes.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                        Batal
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
