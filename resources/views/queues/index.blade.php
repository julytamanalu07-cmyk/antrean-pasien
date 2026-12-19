@extends('layouts.app')

@section('title', 'Kelola Antrean')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Antrean Hari Ini</h4>
        <a href="{{ route('queues.create') }}" class="btn btn-primary">+ Ambil Nomor Antrean</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>No. Antrean</th>
                    <th>Pasien</th>
                    <th>Dokter</th>
                    <th>Status</th>
                    <th class="text-end">Ubah Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($queues as $queue)
                    @php
                        $badge = [
                            'menunggu' => 'warning',
                            'dipanggil' => 'primary',
                            'selesai' => 'success',
                            'batal' => 'secondary',
                        ][$queue->status];
                    @endphp
                    <tr>
                        <td><strong class="fs-5">{{ $queue->queue_number }}</strong></td>
                        <td>{{ $queue->patient->name }}</td>
                        <td>{{ $queue->doctor->name }}</td>
                        <td><span class="badge text-bg-{{ $badge }}">{{ ucfirst($queue->status) }}</span></td>
                        <td class="text-end">
                            <form action="{{ route('queues.status', $queue) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button name="status" value="dipanggil" class="btn btn-sm btn-primary">Panggil</button>
                                <button name="status" value="selesai" class="btn btn-sm btn-success">Selesai</button>
                                <button name="status" value="batal" class="btn btn-sm btn-outline-danger">Batal</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada antrean hari ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection