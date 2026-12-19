@extends('layouts.public')

@section('title', 'Jadwal Dokter')

@section('content')
    <h4 class="mb-3">Jadwal Dokter</h4>

    @forelse ($schedules as $day => $items)
        <div class="card shadow-sm mb-3">
            <div class="card-header fw-bold">{{ $day }}</div>
            <ul class="list-group list-group-flush">
                @foreach ($items as $schedule)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            {{ $schedule->doctor->name }}
                            <small class="text-muted">({{ $schedule->doctor->specialization }})</small>
                        </div>
                        <span class="badge text-bg-primary">
                            {{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }}
                        </span>
                    </li>
                @endforeach
            </ul>
        </div>
    @empty
        <div class="alert alert-info">Belum ada jadwal dokter.</div>
    @endforelse
@endsection