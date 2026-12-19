@extends('layouts.app')

@section('title', 'Data Pasien')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Data Pasien</h4>
        <a href="{{ route('patients.create') }}" class="btn btn-primary">+ Tambah Pasien</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="mb-3">
        <input type="text" id="searchPatient" class="form-control"
               placeholder="Cari pasien berdasarkan nama, NIK, atau no. HP...">
    </div>

    <div class="card shadow-sm">
        <table class="table table-hover mb-0" id="patientTable">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>NIK</th>
                    <th>Tgl Lahir</th>
                    <th>No. HP</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($patients as $patient)
                    <tr class="patient-row">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $patient->name }}</td>
                        <td>{{ $patient->nik }}</td>
                        <td>{{ \Carbon\Carbon::parse($patient->birth_date)->format('d-m-Y') }}</td>
                        <td>{{ $patient->phone }}</td>
                        <td class="text-end">
                            <a href="{{ route('patients.edit', $patient) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('patients.destroy', $patient) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus pasien ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data pasien.</td></tr>
                @endforelse
                <tr id="noResult" style="display: none;">
                    <td colspan="6" class="text-center text-muted py-4">Pasien tidak ditemukan.</td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection

@push('scripts')
    <script>
        $(function () {
            // jQuery: live search, tabel tersaring saat mengetik tanpa reload
            $('#searchPatient').on('input', function () {
                var keyword = $(this).val().toLowerCase();
                var found = 0;

                $('#patientTable tbody tr.patient-row').each(function () {
                    var match = $(this).text().toLowerCase().indexOf(keyword) > -1;
                    $(this).toggle(match);
                    if (match) found++;
                });

                $('#noResult').toggle(found === 0 && $('.patient-row').length > 0);
            });
        });
    </script>
@endpush