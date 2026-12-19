<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7fb; }
        .navbar { background: linear-gradient(90deg, #0d6efd, #0a4fc4); }
        .navbar .nav-link { color: rgba(255, 255, 255, .8); }
        .navbar .nav-link:hover { color: #fff; }
        .card { border: 0; border-radius: .75rem; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark d-print-none">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
                <i class="bi bi-heart-pulse-fill me-1"></i>{{ config('app.name') }}
            </a>
            <ul class="navbar-nav me-auto ms-3 flex-row gap-3">
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('doctors.index') }}"><i class="bi bi-person-badge"></i> Dokter</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('patients.index') }}"><i class="bi bi-people"></i> Pasien</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('schedules.index') }}"><i class="bi bi-calendar-week"></i> Jadwal</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('queues.index') }}"><i class="bi bi-list-ol"></i> Antrean</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('reports.index') }}"><i class="bi bi-file-earmark-bar-graph"></i> Laporan</a></li>
            </ul>
            <div class="d-flex align-items-center text-white">
                <span class="me-3"><i class="bi bi-person-circle"></i> {{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-sm btn-light"><i class="bi bi-box-arrow-right"></i> Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @yield('content')
    </main>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $(function () {
            // jQuery: pesan sukses hilang sendiri setelah 3 detik
            $('.alert-success').delay(3000).fadeOut(500);
        });
    </script>
    @stack('scripts')
</body>
</html>