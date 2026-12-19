<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="bi bi-heart-pulse-fill me-1"></i>{{ config('app.name') }}
            </a>
            <ul class="navbar-nav me-auto ms-3 flex-row gap-3">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('public.schedules') }}">Jadwal Dokter</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('public.take') }}">Ambil Antrean</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('public.status') }}">Cek Antrean</a></li>
            </ul>
            <a href="{{ route('login') }}" class="btn btn-sm btn-light">Login Petugas</a>
        </div>
    </nav>

    <main class="container py-4">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="text-center text-muted py-4 small">
        &copy; {{ date('Y') }} {{ config('app.name') }}
    </footer>
</body>
</html>