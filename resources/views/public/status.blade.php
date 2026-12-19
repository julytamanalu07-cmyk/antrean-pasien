@extends('layouts.public')

@section('title', 'Cek Status Antrean')

@section('content')
    <h4 class="mb-3">Cek Status Antrean</h4>

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('public.status') }}" class="row g-2">
                <div class="col-md-9">
                    <input type="text" name="nik" value="{{ request('nik') }}" maxlength="16"
                           class="form-control @error('nik') is-invalid @enderror"
                           placeholder="Masukkan NIK (16 digit)" required>
                    @error('nik') <div class="invalid-feedback">NIK harus 16 angka.</div> @enderror
                </div>
                <div class="col-md-3">
                    <button class="btn btn-primary w-100">Cek Antrean</button>
                </div>
            </form>
        </div>
    </div>

    @if ($searched && !$errors->any())
        @if (!$patient)
            <div class="alert alert-warning">NIK tidak ditemukan. Silakan daftar ke petugas.</div>
        @elseif ($queues->isEmpty())
            <div class="alert alert-info">
                Halo, <strong>{{ $patient->name }}</strong>. Kamu belum punya antrean hari ini.
            </div>
        @else
            @foreach ($queues as $queue)
                @php
                    $badge = [
                        'menunggu' => 'warning',
                        'dipanggil' => 'primary',
                        'selesai' => 'success',
                        'batal' => 'secondary',
                    ][$queue->status];
                @endphp
                <div class="card shadow-sm mb-3">
                    <div class="card-body text-center">
                        <p class="text-muted mb-1">{{ $patient->name }}</p>
                        <div class="display-3 fw-bold">{{ $queue->queue_number }}</div>
                        <p class="mb-2">{{ $queue->doctor->name }} ({{ $queue->doctor->specialization }})</p>
                        <span class="badge text-bg-{{ $badge }} fs-6">{{ ucfirst($queue->status) }}</span>
                    </div>
                </div>
            @endforeach
        @endif
    @endif
@endsection