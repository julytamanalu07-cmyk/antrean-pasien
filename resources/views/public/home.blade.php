@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
    <div class="p-5 mb-4 rounded-4 text-white text-center shadow-sm"
         style="background: linear-gradient(135deg, #0d6efd, #20c997);">
        <i class="bi bi-heart-pulse-fill" style="font-size: 3.5rem;"></i>
        <h1 class="display-5 fw-bold mt-2">Sistem Antrean Pasien</h1>
        <p class="lead mb-4">Lihat jadwal dokter, cek status antrean, dan hemat waktu tanpa antre panjang.</p>
        <a href="{{ route('public.schedules') }}" class="btn btn-light btn-lg me-2">
            <i class="bi bi-calendar-week"></i> Jadwal Dokter
        </a>
        <a href="{{ route('public.status') }}" class="btn btn-outline-light btn-lg">
            <i class="bi bi-search"></i> Cek Antrean
        </a>
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="card shadow-sm h-100 border-0">
                <div class="card-body text-center">
                    <i class="bi bi-calendar-week text-primary" style="font-size: 2.5rem;"></i>
                    <h5 class="card-title mt-2">Jadwal Dokter</h5>
                    <p class="card-text text-muted">Lihat hari dan jam praktik semua dokter.</p>
                    <a href="{{ route('public.schedules') }}" class="btn btn-outline-primary">Buka</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm h-100 border-0">
                <div class="card-body text-center">
                    <i class="bi bi-search text-success" style="font-size: 2.5rem;"></i>
                    <h5 class="card-title mt-2">Cek Status Antrean</h5>
                    <p class="card-text text-muted">Pantau nomor antreanmu dengan NIK.</p>
                    <a href="{{ route('public.status') }}" class="btn btn-outline-success">Cek</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm h-100 border-0">
                <div class="card-body text-center">
                    <i class="bi bi-shield-lock text-secondary" style="font-size: 2.5rem;"></i>
                    <h5 class="card-title mt-2">Login Petugas</h5>
                    <p class="card-text text-muted">Khusus admin dan petugas pendaftaran.</p>
                    <a href="{{ route('login') }}" class="btn btn-outline-secondary">Masuk</a>
                </div>
            </div>
        </div>
    </div>
@endsection