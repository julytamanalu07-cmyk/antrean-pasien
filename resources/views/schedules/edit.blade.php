@extends('layouts.app')

@section('title', 'Edit Jadwal')

@section('content')
    <h4 class="mb-3">Edit Jadwal</h4>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('schedules.update', $schedule) }}">
                @csrf
                @method('PUT')
                @include('schedules._form')
                <button class="btn btn-primary">Perbarui</button>
                <a href="{{ route('schedules.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection