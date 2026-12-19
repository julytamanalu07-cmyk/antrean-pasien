@extends('layouts.app')

@section('title', 'Tambah Pasien')

@section('content')
    <h4 class="mb-3">Tambah Pasien</h4>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('patients.store') }}">
                @csrf
                @include('patients._form')
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('patients.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection