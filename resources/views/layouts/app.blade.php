<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kelana©afe — Sajian Manis Nusantara')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/kelanacafe.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg sticky-top kelana-navbar">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between w-100">
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('home') }}" class="kelana-nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                    <a href="{{ route('menu') }}" class="kelana-nav-link {{ request()->routeIs('menu*') ? 'active' : '' }}">Menu</a>
                </div>

                <a href="{{ route('home') }}" class="kelana-brand text-center">Kelana©afe</a>

                <div>
                    @auth
                        <a href="{{ route('desserts.index') }}" class="btn btn-pill btn-terracotta btn-sm">Admin</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-pill btn-outline-warm btn-sm">Masuk</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="kelana-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="kelana-footer-title">Kelana©afe</div>
                    <p class="mb-0">Ruang singgah yang tenang untuk merayakan resep manis warisan Nusantara—diracik jujur dari bahan lokal, tanpa tergesa.</p>
                </div>
                <div class="col-md-4">
                    <div class="kelana-footer-title">Navigasi</div>
                    <ul class="list-unstyled mb-0 d-flex flex-column gap-2">
                        <li><a href="{{ route('home') }}" class="text-decoration-none text-muted-warm">Beranda</a></li>
                        <li><a href="{{ route('menu') }}" class="text-decoration-none text-muted-warm">Jelajahi Menu Dessert</a></li>
                        <li><a href="{{ route('login') }}" class="text-decoration-none text-muted-warm">Masuk Pengelola</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <div class="kelana-footer-title">Singgah ke Kedai</div>
                    <p class="mb-1">Jl. Kemang Selatan VIII No. 14, Jakarta Selatan</p>
                    <p class="mb-0">Selasa – Minggu, 10.00 – 21.00 WIB</p>
                </div>
            </div>
            <div class="border-top mt-4 pt-3 d-flex justify-content-between flex-wrap gap-2 small" style="border-color: var(--border-warm) !important;">
                <span>© {{ date('Y') }} Kelana©afe</span>
                <span>Razan Muhammad Al-azzam · 251011701090</span>
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>