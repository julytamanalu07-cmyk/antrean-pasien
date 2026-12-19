@extends('layouts.app')

@section('title', 'Edit Pasien')

@section('content')
    <h4 class="mb-3">Edit Pasien</h4>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('patients.update', $patient) }}">
                @csrf
                @method('PUT')
                @include('patients._form')
                <button class="btn btn-primary">Perbarui</button>
                <a href="{{ route('patients.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection