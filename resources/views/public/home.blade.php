@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
    <div class="p-5 mb-4 bg-white rounded-3 shadow-sm text-center">
        <h1 class="display-5 fw-bold">Sistem Antrean Pasien</h1>
        <p class="lead text-muted mb-4">
            Lihat jadwal dokter, cek status antrean, dan daftar tanpa antre panjang.
        </p>
        <a href="{{ route('public.schedules') }}" class="btn btn-primary btn-lg">Lihat Jadwal Dokter</a>
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">Jadwal Dokter</h5>
                    <p class="card-text text-muted">Lihat hari dan jam praktik semua dokter.</p>
                    <a href="{{ route('public.schedules') }}" class="btn btn-outline-primary">Buka</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">Cek Status Antrean</h5>
                    <p class="card-text text-muted">Pantau nomor antreanmu (segera hadir).</p>
                    <a href="{{ route('public.status') }}" class="btn btn-outline-primary">Cek</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">Login Petugas</h5>
                    <p class="card-text text-muted">Khusus admin dan petugas pendaftaran.</p>
                    <a href="{{ route('login') }}" class="btn btn-outline-primary">Masuk</a>
                </div>
            </div>
        </div>
    </div>
@endsection