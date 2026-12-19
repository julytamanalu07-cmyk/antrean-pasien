<div class="mb-3">
    <label class="form-label">Nama Lengkap</label>
    <input type="text" name="name" value="{{ old('name', $patient->name ?? '') }}"
           class="form-control @error('name') is-invalid @enderror" required>
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">NIK (16 digit)</label>
    <input type="text" name="nik" value="{{ old('nik', $patient->nik ?? '') }}" maxlength="16"
           class="form-control @error('nik') is-invalid @enderror" required>
    @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Tanggal Lahir</label>
    <input type="date" name="birth_date" value="{{ old('birth_date', $patient->birth_date ?? '') }}"
           class="form-control @error('birth_date') is-invalid @enderror" required>
    @error('birth_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">No. HP</label>
    <input type="text" name="phone" value="{{ old('phone', $patient->phone ?? '') }}"
           class="form-control @error('phone') is-invalid @enderror" required>
    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Alamat</label>
    <textarea name="address" rows="3"
              class="form-control @error('address') is-invalid @enderror">{{ old('address', $patient->address ?? '') }}</textarea>
    @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>