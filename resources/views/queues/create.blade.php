@extends('layouts.app')

@section('title', 'Ambil Nomor Antrean')

@section('content')
    <h4 class="mb-3">Ambil Nomor Antrean ({{ $today }})</h4>

    <div class="card shadow-sm">
        <div class="card-body">
            @if ($schedules->isEmpty())
                <div class="alert alert-warning mb-0">
                    Tidak ada jadwal dokter untuk hari {{ $today }}. Tambahkan jadwal di menu Jadwal.
                </div>
            @else
                <form method="POST" action="{{ route('queues.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Pasien</label>
                        <select name="patient_id" class="form-select @error('patient_id') is-invalid @enderror" required>
                            <option value="">-- Pilih pasien --</option>
                            @foreach ($patients as $patient)
                                <option value="{{ $patient->id }}" @selected(old('patient_id') == $patient->id)>
                                    {{ $patient->name }} ({{ $patient->nik }})
                                </option>
                            @endforeach
                        </select>
                        @error('patient_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Dokter / Jadwal</label>
                        <select name="schedule_id" class="form-select @error('schedule_id') is-invalid @enderror" required>
                            <option value="">-- Pilih jadwal --</option>
                            @foreach ($schedules as $schedule)
                                <option value="{{ $schedule->id }}" @selected(old('schedule_id') == $schedule->id)>
                                    {{ $schedule->doctor->name }} ({{ $schedule->doctor->specialization }})
                                    | {{ substr($schedule->start_time, 0, 5) }}-{{ substr($schedule->end_time, 0, 5) }}
                                </option>
                            @endforeach
                        </select>
                        @error('schedule_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <button class="btn btn-primary">Ambil Nomor</button>
                    <a href="{{ route('queues.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            @endif
        </div>
    </div>
@endsection