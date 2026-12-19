@extends('layouts.app')

@section('title', 'Tambah Dokter')

@section('content')
    <h4 class="mb-3">Tambah Dokter</h4>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('doctors.store') }}">
                @csrf
                @include('doctors._form')
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('doctors.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection