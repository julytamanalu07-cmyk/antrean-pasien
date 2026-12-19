@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h4 class="mb-4">Dashboard</h4>

    @php
        $cards = [
            ['Dokter', $totalDoctors, 'bi-person-badge', 'primary'],
            ['Pasien', $totalPatients, 'bi-people', 'success'],
            ['Antrean Hari Ini', $queuesToday, 'bi-list-ol', 'info'],
            ['Menunggu', $waitingToday, 'bi-hourglass-split', 'warning'],
        ];
    @endphp

    <div class="row g-3">
        @foreach ($cards as [$label, $value, $icon, $color])
            <div class="col-md-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body d-flex align-items-center">
                        <div class="rounded-circle bg-{{ $color }} bg-opacity-10 text-{{ $color }} d-flex align-items-center justify-content-center me-3"
                             style="width: 56px; height: 56px; font-size: 1.6rem;">
                            <i class="bi {{ $icon }}"></i>
                        </div>
                        <div>
                            <h2 class="mb-0">{{ $value }}</h2>
                            <span class="text-muted">{{ $label }}</span>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3 mt-1">
        <div class="col-md-6">
            <a href="{{ route('queues.create') }}" class="btn btn-primary w-100 py-3">
                <i class="bi bi-plus-circle me-1"></i> Ambil Nomor Antrean
            </a>
        </div>
        <div class="col-md-6">
            <a href="{{ route('reports.index') }}" class="btn btn-outline-primary w-100 py-3">
                <i class="bi bi-file-earmark-bar-graph me-1"></i> Lihat Laporan
            </a>
        </div>
    </div>
@endsection