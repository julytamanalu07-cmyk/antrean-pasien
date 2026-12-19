@extends('layouts.public')

@section('title', 'Ambil Antrean')

@section('content')
    <h4 class="mb-3">Ambil Nomor Antrean ({{ $today }})</h4>

    <div class="card shadow-sm">
        <div class="card-body">
            @if ($schedules->isEmpty())
                <div class="alert alert-warning mb-0">
                    Tidak ada jadwal dokter untuk hari {{ $today }}.
                </div>
            @else
                <form method="POST" action="{{ route('public.take.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">NIK (16 digit)</label>
                        <input type="text" name="nik" value="{{ old('nik') }}" maxlength="16"
                               class="form-control @error('nik') is-invalid @enderror" required>
                        @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Dokter / Jadwal</label>
                        <select name="schedule_id" class="form-select @error('schedule_id') is-invalid @enderror" required>
                            <option value="">-- Pilih dokter --</option>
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
                </form>
            @endif
        </div>
    </div>
@endsection