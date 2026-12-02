@php
    $isEditing = isset($schedule);
    $formAction = $isEditing ? route('admin.schedules.update', $schedule) : route('admin.schedules.store');
    $isClosed = (bool) old('is_closed', $isEditing && $schedule->is_closed);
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
                    <label for="day" class="form-label fw-semibold">Hari</label>
                    <select name="day" id="day" class="form-select @error('day') is-invalid @enderror" required>
                        <option value="">Pilih hari</option>
                        @foreach ($days as $day)
                            <option value="{{ $day }}" @selected(old('day', $isEditing ? $schedule->day : '') === $day)>
                                {{ $day }}
                            </option>
                        @endforeach
                    </select>
                    @error('day')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="open_time" class="form-label fw-semibold">Jam Buka</label>
                    <input type="time" name="open_time" id="open_time"
                        value="{{ old('open_time', $isEditing && $schedule->open_time ? substr($schedule->open_time, 0, 5) : '') }}"
                        class="form-control @error('open_time') is-invalid @enderror" @required(!$isClosed)
                        @disabled($isClosed)>
                    @error('open_time')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="close_time" class="form-label fw-semibold">Jam Tutup</label>
                    <input type="time" name="close_time" id="close_time"
                        value="{{ old('close_time', $isEditing && $schedule->close_time ? substr($schedule->close_time, 0, 5) : '') }}"
                        class="form-control @error('close_time') is-invalid @enderror" @required(!$isClosed)
                        @disabled($isClosed)>
                    @error('close_time')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <div class="form-check">
                        <input type="hidden" name="is_closed" value="0">
                        <input type="checkbox" name="is_closed" id="is_closed" value="1" class="form-check-input"
                            @checked($isClosed)>
                        <label for="is_closed" class="form-check-label">Hari ini koperasi tutup</label>
                    </div>
                    <div class="form-text">Jika dicentang, jam operasional hari tersebut dikosongkan.</div>
                </div>

                <div class="col-12 d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary-custom">
                        {{ $isEditing ? 'Simpan Perubahan' : 'Simpan Jadwal' }}
                    </button>
                    <a href="{{ route('admin.schedules.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                        Batal
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    const closedDayCheckbox = document.getElementById('is_closed');
    const openingTimeInput = document.getElementById('open_time');
    const closingTimeInput = document.getElementById('close_time');

    const updateTimeInputs = () => {
        const isClosed = closedDayCheckbox.checked;

        [openingTimeInput, closingTimeInput].forEach((input) => {
            input.disabled = isClosed;
            input.required = !isClosed;
        });
    };

    closedDayCheckbox.addEventListener('change', updateTimeInputs);
</script>
