<div class="mb-3">
    <label class="form-label">Dokter</label>
    <select name="doctor_id" class="form-select @error('doctor_id') is-invalid @enderror" required>
        <option value="">-- Pilih dokter --</option>
        @foreach ($doctors as $doctor)
            <option value="{{ $doctor->id }}"
                @selected(old('doctor_id', $schedule->doctor_id ?? '') == $doctor->id)>
                {{ $doctor->name }} ({{ $doctor->specialization }})
            </option>
        @endforeach
    </select>
    @error('doctor_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Hari</label>
    <select name="day" class="form-select @error('day') is-invalid @enderror" required>
        <option value="">-- Pilih hari --</option>
        @foreach ($days as $day)
            <option value="{{ $day }}" @selected(old('day', $schedule->day ?? '') == $day)>{{ $day }}</option>
        @endforeach
    </select>
    @error('day') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Jam Mulai</label>
        <input type="time" name="start_time"
               value="{{ old('start_time', isset($schedule) ? substr($schedule->start_time, 0, 5) : '') }}"
               class="form-control @error('start_time') is-invalid @enderror" required>
        @error('start_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Jam Selesai</label>
        <input type="time" name="end_time"
               value="{{ old('end_time', isset($schedule) ? substr($schedule->end_time, 0, 5) : '') }}"
               class="form-control @error('end_time') is-invalid @enderror" required>
        @error('end_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Kuota Pasien per Hari</label>
    <input type="number" name="quota" min="1" value="{{ old('quota', $schedule->quota ?? 20) }}"
           class="form-control @error('quota') is-invalid @enderror" required>
    @error('quota') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>