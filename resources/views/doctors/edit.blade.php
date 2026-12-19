@extends('layouts.app')

@section('title', 'Edit Dokter')

@section('content')
    <h4 class="mb-3">Edit Dokter</h4>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('doctors.update', $doctor) }}">
                @csrf
                @method('PUT')
                @include('doctors._form')
                <button class="btn btn-primary">Perbarui</button>
                <a href="{{ route('doctors.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection