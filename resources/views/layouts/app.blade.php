<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Katalog Produk') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --sage-main: #9daf91;
            --sage-dark: #7d8d73;
            --sage-light: #f0f4ec;
            --sage-soft: #e4ebe0;
            --bg-creme: #fcfaf7;
            --text-dark: #4a5446;
        }

        body {
            background-color: var(--bg-creme);
            color: var(--text-dark);
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow-x: hidden;
        }

        /* --- Navbar Aesthetic --- */
        .navbar-custom {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px); /* Efek kaca transparan */
            border-bottom: 1px solid var(--sage-soft);
            padding: 15px 0;
        }

        .navbar-brand {
            font-weight: 700;
            color: var(--sage-dark) !important;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.3rem;
        }

        .navbar-brand .brand-icon {
            background: var(--sage-main);
            color: white;
            padding: 8px;
            border-radius: 12px;
            display: flex;
            box-shadow: 0 4px 10px rgba(157, 175, 145, 0.3);
        }

        .navbar-custom .nav-link {
            color: var(--text-dark) !important;
            font-weight: 600;
            padding: 8px 18px !important;
            border-radius: 10px;
            transition: all 0.3s;
            margin: 0 2px;
        }

        .navbar-custom .nav-link:hover, 
        .navbar-custom .nav-link.active {
            background-color: var(--sage-light);
            color: var(--sage-dark) !important;
        }

        /* --- Search Bar Style --- */
        .search-container .form-control {
            border-radius: 50px;
            border: 1px solid var(--sage-soft);
            padding-left: 20px;
            background: var(--bg-creme);
            font-size: 0.9rem;
            transition: 0.3s;
        }

        .search-container .form-control:focus {
            border-color: var(--sage-main);
            box-shadow: 0 0 0 3px rgba(157, 175, 145, 0.15);
        }

        .btn-search {
            border-radius: 50px;
            background: var(--sage-main);
            color: white;
            border: none;
            padding: 0 15px;
            margin-left: -45px;
            z-index: 5;
        }

        /* --- User Menu & Logout --- */
        .user-pill {
            background: var(--sage-light);
            padding: 6px 16px;
            border-radius: 50px;
            font-weight: 600;
            color: var(--sage-dark);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-logout-aesthetic {
            background: #fff0f0;
            color: #d9534f;
            border: none;
            padding: 8px 18px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: 0.3s;
        }

        .btn-logout-aesthetic:hover {
            background: #f8d7da;
            transform: scale(1.05);
        }

        /* --- Main Content Layout --- */
        .main-content {
            padding-top: 30px;
            min-height: 80vh;
        }

        footer {
            background: white;
            border-top: 1px solid var(--sage-soft);
            color: var(--text-dark);
        }

        .heart-icon {
            color: #e5989b;
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand" href="/">
                <div class="brand-icon">
                    <i class="bi bi-leaf-fill"></i>
                </div>
                <span>Katalog Produk</span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <i class="bi bi-list text-sage-dark fs-2"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('produk*') ? 'active' : '' }}" href="{{ route('produk.index') }}">
                            Produk
                        </a>
                    </li>
                    @auth
                        @if(auth()->user()->role === 'admin')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin*') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-shield-lock me-1"></i>Admin
                            </a>
                        </li>
                        @endif
                    @endauth
                </ul>

                <form action="{{ route('produk.index') }}" method="GET" class="search-container d-flex me-lg-4 mb-3 mb-lg-0">
                    <input type="text" name="search" class="form-control" placeholder="Cari item...">
                    <button type="submit" class="btn-search">
                        <i class="bi bi-search"></i>
                    </button>
                </form>

                @auth
                <div class="d-lg-flex align-items-center gap-3">
                    <div class="user-pill mb-2 mb-lg-0">
                        <i class="bi bi-person-circle"></i>
                        <span>{{ Auth::user()->name }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-logout-aesthetic w-100">
                            <i class="bi bi-power me-1"></i> Keluar
                        </button>
                    </form>
                </div>
                @else
                <div class="d-flex gap-2">
                    <a href="{{ route('login') }}" class="btn btn-link text-decoration-none text-dark fw-bold">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-sm px-4 rounded-pill shadow-sm text-white" style="background: var(--sage-main);">Daftar</a>
                </div>
                @endauth
            </div>
        </div>
    </nav>

    <main class="main-content">
        <div class="container">
            {{ $slot ?? '' }}
            @yield('content')
        </div>
    </main>

    <footer class="py-5 mt-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="small mb-0 opacity-75">
                        &copy; 2026 <strong>Katalog Produk</strong>. Estetika dalam setiap pendataan.
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">
                    <p class="small mb-0 opacity-75">
                        Crafted with <i class="bi bi-heart-fill heart-icon"></i> by Admin Team
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>