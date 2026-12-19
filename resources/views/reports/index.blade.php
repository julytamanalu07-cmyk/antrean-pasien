@extends('layouts.app')

@section('title', 'Laporan Antrean')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Laporan Antrean</h4>
        <button type="button" onclick="window.print()" class="btn btn-outline-primary d-print-none">
            Cetak / Simpan PDF
        </button>
    </div>

    <p class="text-muted">
        Periode: {{ \Carbon\Carbon::parse($from)->format('d-m-Y') }} s/d {{ \Carbon\Carbon::parse($to)->format('d-m-Y') }}
    </p>

    <div class="card shadow-sm mb-3 d-print-none">
        <div class="card-body">
            <form method="GET" action="{{ route('reports.index') }}" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Dari tanggal</label>
                    <input type="date" name="from" value="{{ $from }}"
                           class="form-control @error('from') is-invalid @enderror">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Sampai tanggal</label>
                    <input type="date" name="to" value="{{ $to }}"
                           class="form-control @error('to') is-invalid @enderror">
                    @error('to') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Dokter</label>
                    <select name="doctor_id" class="form-select">
                        <option value="">Semua dokter</option>
                        @foreach ($doctors as $doctor)
                            <option value="{{ $doctor->id }}" @selected($doctorId == $doctor->id)>
                                {{ $doctor->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary w-100">Tampilkan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-3">
        @foreach (['menunggu' => 'warning', 'dipanggil' => 'primary', 'selesai' => 'success', 'batal' => 'secondary'] as $status => $color)
            <div class="col-6 col-md-3">
                <div class="card shadow-sm text-center">
                    <div class="card-body py-3">
                        <h3 class="mb-0">{{ $summary[$status] ?? 0 }}</h3>
                        <span class="badge text-bg-{{ $color }}">{{ ucfirst($status) }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card shadow-sm">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>Tanggal</th>
                    <th>No.</th>
                    <th>Pasien</th>
                    <th>Dokter</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($queues as $queue)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($queue->queue_date)->format('d-m-Y') }}</td>
                        <td><strong>{{ $queue->queue_number }}</strong></td>
                        <td>{{ $queue->patient->name }}</td>
                        <td>{{ $queue->doctor->name }}</td>
                        <td>{{ ucfirst($queue->status) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada data antrean pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection