<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Lubang judul. Kalau anak tidak mengisi, dipakai teks cadangan. -->
    <title>@yield('title', 'Warung Makan Puede')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- ============ HEADER ============ -->
<header class="bg-dark text-white py-3">
    <div class="container d-flex justify-content-between align-items-center">
        <h1 class="h4 mb-0">Warung Makan Puede</h1>
        <span class="text-white-50 small">Proyek latihan Laravel</span>
    </div>
</header>

<!-- ============ NAVBAR ============ -->
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
    <div class="container">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navUtama">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navUtama">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="/">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="/foods">Daftar Menu</a></li>
                <li class="nav-item"><a class="nav-link" href="/tentang">Tentang</a></li>
                <li class="nav-item"><a class="nav-link" href="/foods/trash">Tempat Sampah</a></li>

                @auth
                    <li class="nav-item"><a class="nav-link" href="/dashboard">Dashboard</a></li>

                    <li class="nav-item dropdown ms-auto">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            {{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <form action="/logout" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item ms-auto"><a class="nav-link" href="/login">Masuk</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<!-- ============ ISI HALAMAN (lubang utama) ============ -->
<div class="container my-4">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</div>

<!-- ============ FOOTER ============ -->
<footer class="text-center text-muted py-4">
    <small>&copy; {{ date('Y') }} Warung Makan Puede — dibangun dengan Laravel</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


