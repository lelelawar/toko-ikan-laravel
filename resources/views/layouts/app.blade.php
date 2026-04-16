<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AMR Aquarium')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Segoe UI', sans-serif; }
        .navbar {
            background: #1a2332 !important;
            box-shadow: 0 2px 12px rgba(0,0,0,.2);
        }
        .navbar-brand img {
            height: 36px; width: 36px;
            border-radius: 50%; object-fit: cover; margin-right: 8px;
        }
        .navbar-brand {
            font-weight: 700; font-size: 1.1rem;
            color: #fff !important;
            display: flex; align-items: center;
        }
        .navbar-brand .brand-placeholder {
            width: 36px; height: 36px;
            background: linear-gradient(135deg,#3b9eff,#1d6fa4);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem; color: #fff;
            margin-right: 8px; flex-shrink: 0;
        }
        .navbar .nav-link { color: rgba(255,255,255,.8) !important; font-weight: 500; }
        .navbar .nav-link:hover, .navbar .nav-link.active { color: #fff !important; }
        .navbar .search-input {
            background: rgba(255,255,255,.1);
            border: 1px solid rgba(255,255,255,.2);
            color: #fff; border-radius: 20px;
            padding: .3rem 1rem; font-size: .85rem; width: 160px;
        }
        .navbar .search-input::placeholder { color: rgba(255,255,255,.5); }
        .navbar .search-input:focus { outline: none; background: rgba(255,255,255,.15); }
        footer { background: #1a2332; color: #a8b9cc; }
        footer .footer-brand { color: #fff; font-weight: 700; }
        footer a { color: #a8b9cc; text-decoration: none; }
        footer a:hover { color: #fff; }
        footer h6 { color: #fff; font-weight: 600; }
    </style>
    @stack('styles')
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <img src="{{ asset('images/logo.png') }}" alt="Logo"
                 onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
            <div class="brand-placeholder" style="display:none;">
                <i class="bi bi-water"></i>
            </div>
            AMR Aquarium
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <i class="bi bi-list text-white fs-4"></i>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}#katalog">Katalog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Tentang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('about') }}#kontak">Kontak</a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-2">
                <input type="text" class="search-input" placeholder="Cari produk..."
                       onkeydown="if(event.key==='Enter'){window.location='{{ route('home') }}?search='+this.value}">
                <i class="bi bi-search text-white opacity-50"></i>
            </div>
        </div>
    </div>
</nav>

@yield('content')

<footer class="pt-5 pb-3 mt-0">
    <div class="container">
        <div class="row g-4 mb-4">
            <div class="col-lg-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div style="width:40px;height:40px;background:linear-gradient(135deg,#3b9eff,#1d6fa4);border-radius:50%;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-water text-white"></i>
                    </div>
                    <span class="footer-brand fs-5">AMR Aquarium</span>
                </div>
                <p class="small opacity-75">Solusi aquarium dan ikan hias terbaik.</p>
            </div>
            <div class="col-lg-2 col-6">
                <h6 class="mb-3">Menu</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="mb-2"><a href="{{ route('home') }}#katalog">Katalog</a></li>
                    <li class="mb-2"><a href="{{ route('about') }}">Tentang kami</a></li>
                    <li class="mb-2"><a href="{{ route('about') }}#kontak">Kontak</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-6">
                <h6 class="mb-3">Informasi</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2">Info produk</li>
                    <li class="mb-2">Pemesanan</li>
                    <li class="mb-2">Kebijakan</li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h6 class="mb-3">Kontak</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><i class="bi bi-telephone me-2"></i>0812-3456-7890</li>
                    <li class="mb-2"><i class="bi bi-envelope me-2"></i>amr@aquarium.com</li>
                    <li class="mb-2"><i class="bi bi-instagram me-2"></i>@amraquarium</li>
                </ul>
                <div class="mt-2">
                    <h6 class="mb-2">Jam operasional</h6>
                    <small class="opacity-75">
                        Senin-Sabtu: 08.00-21.00<br>
                        Minggu: 09.00-20.00
                    </small>
                </div>
            </div>
        </div>
        <div class="border-top border-secondary pt-3 text-center">
            <small class="opacity-50">© {{ date('Y') }} AMR Aquarium. All rights reserved.</small>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>