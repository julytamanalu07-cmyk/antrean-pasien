@extends('layouts.app')

@section('title', 'Jadwal Dokter')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Jadwal Dokter</h4>
        <a href="{{ route('schedules.create') }}" class="btn btn-primary">+ Tambah Jadwal</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Dokter</th>
                    <th>Hari</th>
                    <th>Jam Praktik</th>
                    <th>Kuota</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($schedules as $schedule)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $schedule->doctor->name }}<br>
                            <small class="text-muted">{{ $schedule->doctor->specialization }}</small></td>
                        <td>{{ $schedule->day }}</td>
                        <td>{{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }}</td>
                        <td>{{ $schedule->quota }}</td>
                        <td class="text-end">
                            <a href="{{ route('schedules.edit', $schedule) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('schedules.destroy', $schedule) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus jadwal ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada jadwal.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection