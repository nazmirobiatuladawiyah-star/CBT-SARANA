@php
    $isEditing = isset($service);
    $formAction = $isEditing ? route('admin.services.update', $service) : route('admin.services.store');
    $selectedServiceName = old('service_name', $isEditing ? $service->service_name : '');
    $selectedStatus = old('status', $isEditing ? $service->status : '');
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
                    <label for="service_name" class="form-label fw-semibold">Pilih layanan</label>
                    <select name="service_name" id="service_name"
                        class="form-select @error('service_name') is-invalid @enderror" required>
                        <option value="">Pilih layanan</option>
                        @foreach ($serviceTypes as $serviceType)
                            <option value="{{ $serviceType }}" @selected($selectedServiceName === $serviceType)>
                                {{ $serviceType }}
                            </option>
                        @endforeach
                    </select>
                    @error('service_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="status" class="form-label fw-semibold">Pilih status</label>
                    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror"
                        required>
                        <option value="">Pilih status</option>
                        @foreach ($statusOptions as $serviceNames => $statuses)
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}" data-service-names="{{ $serviceNames }}"
                                    @selected($selectedStatus === $status)>
                                    {{ $status }}
                                </option>
                            @endforeach
                        @endforeach
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Pilihan status menyesuaikan layanan yang dipilih.</div>
                </div>

                <div class="col-12 d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary-custom">
                        {{ $isEditing ? 'Simpan Perubahan' : 'Simpan Status' }}
                    </button>
                    <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                        Batal
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    const serviceNameSelect = document.getElementById('service_name');
    const statusSelect = document.getElementById('status');

    const updateStatusOptions = () => {
        let selectedStatusAvailable = false;

        Array.from(statusSelect.options).forEach((option) => {
            if (!option.value) {
                return;
            }

            const availableServiceNames = option.dataset.serviceNames.split(',');
            const isAvailable = availableServiceNames.includes(serviceNameSelect.value);

            option.hidden = !isAvailable;
            option.disabled = !isAvailable;

            if (isAvailable && option.selected) {
                selectedStatusAvailable = true;
            }
        });

        if (!selectedStatusAvailable) {
            statusSelect.value = '';
        }
    };

    serviceNameSelect.addEventListener('change', updateStatusOptions);
    updateStatusOptions();
</script>
