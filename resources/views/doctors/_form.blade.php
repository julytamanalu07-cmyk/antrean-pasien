<div class="mb-3">
    <label class="form-label">Nama Dokter</label>
    <input type="text" name="name" value="{{ old('name', $doctor->name ?? '') }}"
           class="form-control @error('name') is-invalid @enderror" required>
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Spesialis / Poli</label>
    <input type="text" name="specialization" value="{{ old('specialization', $doctor->specialization ?? '') }}"
           class="form-control @error('specialization') is-invalid @enderror" required>
    @error('specialization') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">No. HP</label>
    <input type="text" name="phone" value="{{ old('phone', $doctor->phone ?? '') }}"
           class="form-control @error('phone') is-invalid @enderror">
    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>