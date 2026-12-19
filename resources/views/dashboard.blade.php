@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h4 class="mb-4">Dashboard</h4>
    <div class="row g-3">
        <div class="col-md-3">
            <div class="card text-center shadow-sm"><div class="card-body">
                <h2>{{ $totalDoctors }}</h2><p class="text-muted mb-0">Dokter</p>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm"><div class="card-body">
                <h2>{{ $totalPatients }}</h2><p class="text-muted mb-0">Pasien</p>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm"><div class="card-body">
                <h2>{{ $queuesToday }}</h2><p class="text-muted mb-0">Antrean Hari Ini</p>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm"><div class="card-body">
                <h2>{{ $waitingToday }}</h2><p class="text-muted mb-0">Menunggu</p>
            </div></div>
        </div>
    </div>
@endsection