@php
    $isEditing = isset($expense);
    $formAction = $isEditing ? route('admin.expenses.update', $expense) : route('admin.expenses.store');
@endphp

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4 p-lg-5">
        <form action="{{ $formAction }}" method="POST">
            @csrf
            @if ($isEditing)
                @method('PUT')
            @endif

            <div class="row g-4">
                <div class="col-md-6">
                    <label for="expense_date" class="form-label fw-semibold">Tanggal pengeluaran</label>
                    <input type="date" name="expense_date" id="expense_date"
                        value="{{ old('expense_date', $isEditing ? $expense->expense_date->toDateString() : now()->toDateString()) }}"
                        class="form-control @error('expense_date') is-invalid @enderror" required>
                    @error('expense_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="amount" class="form-label fw-semibold">Jumlah pengeluaran (Rp)</label>
                    <input type="number" name="amount" id="amount"
                        value="{{ old('amount', $isEditing ? $expense->amount : '') }}" min="0.01"
                        max="9999999999.99" step="0.01" class="form-control @error('amount') is-invalid @enderror"
                        required>
                    @error('amount')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="description" class="form-label fw-semibold">Keterangan</label>
                    <textarea name="description" id="description" rows="4" maxlength="5000"
                        class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $isEditing ? $expense->description : '') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary-custom">
                        {{ $isEditing ? 'Simpan Perubahan' : 'Simpan Pengeluaran' }}
                    </button>
                    <a href="{{ route('admin.expenses.index') }}"
                        class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>
