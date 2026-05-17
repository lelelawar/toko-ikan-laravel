<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — AMR AQUARIUM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');

        * { font-family: 'Poppins', sans-serif; }

        body {
            background: #e8f4fd;
            min-height: 100vh;
        }

        /* ── TOPBAR ── */
        .topbar {
            background: linear-gradient(90deg, #0a3d6b, #1565c0, #0a3d6b);
            padding: .6rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 200;
            box-shadow: 0 2px 12px rgba(0,0,0,.3);
        }
        .topbar .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #fff;
            font-weight: 700;
            font-size: 1.1rem;
            text-decoration: none;
        }
        .topbar .brand .fish-icon {
            font-size: 1.5rem;
            filter: drop-shadow(0 0 6px rgba(100,200,255,.8));
        }
        .topbar .brand span {
            color: #7dd3fc;
        }
        .topbar .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #e0f2fe;
            font-size: .85rem;
        }
        .topbar .user-badge {
            background: rgba(255,255,255,.15);
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 20px;
            padding: .3rem .9rem;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .btn-logout {
            background: rgba(239,68,68,.2);
            border: 1px solid rgba(239,68,68,.4);
            color: #fca5a5;
            border-radius: 20px;
            padding: .3rem .9rem;
            font-size: .8rem;
            transition: all .2s;
        }
        .btn-logout:hover {
            background: rgba(239,68,68,.4);
            color: #fff;
        }

        /* ── SIDEBAR ── */
        #sidebar {
            width: 220px;
            min-height: calc(100vh - 52px);
            background: linear-gradient(180deg, #0d47a1 0%, #1565c0 40%, #0a3d6b 100%);
            position: fixed;
            top: 52px;
            left: 0;
            z-index: 100;
            padding-top: .5rem;
            box-shadow: 3px 0 15px rgba(0,0,0,.2);
        }
        .nav-label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: rgba(255,255,255,.4);
            padding: .8rem 1.2rem .3rem;
        }
        .nav-link {
            color: rgba(255,255,255,.75) !important;
            padding: .55rem 1.2rem;
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: .85rem;
            border-left: 3px solid transparent;
            margin: 1px 0;
            transition: all .2s;
            border-radius: 0 8px 8px 0;
            margin-right: 8px;
        }
        .nav-link:hover {
            background: rgba(255,255,255,.12);
            color: #fff !important;
            border-left-color: #7dd3fc;
        }
        .nav-link.active {
            background: rgba(255,255,255,.18);
            color: #fff !important;
            border-left-color: #38bdf8;
            font-weight: 600;
        }
        .nav-link i { font-size: .95rem; width: 18px; }

        /* ── MAIN ── */
        #main {
            margin-left: 220px;
            padding: 1.5rem;
            min-height: calc(100vh - 52px);
        }

        /* ── PAGE HEADER ── */
        .page-header {
            background: linear-gradient(135deg, #1565c0, #0891b2);
            border-radius: 12px;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .page-header h5 { margin: 0; font-weight: 600; font-size: 1rem; }
        .page-header p { margin: 0; font-size: .8rem; opacity: .8; }

        /* ── STAT CARDS ── */
        .stat-card {
            border-radius: 14px;
            padding: 1.2rem 1.4rem;
            color: #fff;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,.15);
        }
        .stat-card::after {
            content: '';
            position: absolute;
            right: -15px; top: -15px;
            width: 80px; height: 80px;
            border-radius: 50%;
            background: rgba(255,255,255,.1);
        }
        .stat-card .icon {
            font-size: 2rem;
            opacity: .8;
            position: relative;
            z-index: 1;
        }
        .stat-card .label { font-size: .75rem; opacity: .85; margin-bottom: 2px; }
        .stat-card .value { font-size: 1.6rem; font-weight: 700; line-height: 1; }

        /* ── CARDS ── */
        .card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 2px 12px rgba(0,80,160,.1);
            overflow: hidden;
        }
        .card-header {
            background: linear-gradient(90deg, #1565c0, #1976d2);
            color: #fff;
            font-weight: 600;
            font-size: .9rem;
            padding: .8rem 1.2rem;
            border: none;
        }
        .card-header .btn-outline-light {
            font-size: .78rem;
            padding: .25rem .7rem;
            border-radius: 20px;
        }

        /* ── TABLE ── */
        .table thead th {
            background: #e3f2fd;
            color: #1565c0;
            font-size: .75rem;
            text-transform: uppercase;
            letter-spacing: .5px;
            border: none;
            padding: .7rem 1rem;
        }
        .table tbody td {
            vertical-align: middle;
            font-size: .85rem;
            padding: .65rem 1rem;
            border-color: #e8f4fd;
        }
        .table tbody tr:hover { background: #f0f9ff; }

        /* ── ALERTS ── */
        .alert { border-radius: 10px; border: none; font-size: .88rem; }

        /* ── FORMS ── */
        .form-control, .form-select {
            border-radius: 8px;
            border: 1.5px solid #bfdbfe;
            font-size: .88rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,.15);
        }
        .form-label { font-weight: 600; font-size: .85rem; color: #1e40af; }

        /* ── BADGES ── */
        .badge { border-radius: 20px; font-weight: 500; }

        /* ── BUBBLES deco ── */
        #sidebar::before {
            content: '';
            position: absolute;
            bottom: 60px; right: 20px;
            width: 40px; height: 40px;
            border-radius: 50%;
            background: rgba(255,255,255,.05);
            pointer-events: none;
        }
        #sidebar::after {
            content: '';
            position: absolute;
            bottom: 100px; right: 35px;
            width: 20px; height: 20px;
            border-radius: 50%;
            background: rgba(255,255,255,.05);
            pointer-events: none;
        }
    </style>
    @stack('styles')
</head>
<body>

{{-- TOPBAR --}}
<div class="topbar">
    <a href="{{ route('admin.dashboard') }}" class="brand">
        <span class="fish-icon">🐠</span>
        ADMIN <span> AMR AQUARIUM</span>
    </a>
    <div class="user-info">
        <div class="user-badge">
            <i class="bi bi-person-circle"></i>
            {{ session('user_name', 'Admin') }}
        </div>
        <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
            <button class="btn-logout">
                <i class="bi bi-box-arrow-right me-1"></i>Logout
            </button>
        </form>
    </div>
</div>

{{-- SIDEBAR --}}
<div id="sidebar">
    <div class="nav-label">Menu Utama</div>
    <a href="{{ route('admin.dashboard') }}"
       class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <div class="nav-label">Manajemen</div>
<a href="{{ route('admin.produk.index') }}" class="nav-link {{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">
    <i class="bi bi-box-seam"></i> Data Produk
</a>
<a href="{{ route('admin.kategori.index') }}" class="nav-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
    <i class="bi bi-grid"></i> Kategori
</a>
    <a href="{{ route('admin.transaksi.index') }}"
       class="nav-link {{ request()->routeIs('admin.transaksi.*') ? 'active' : '' }}">
        <i class="bi bi-receipt"></i> Transaksi
    </a>
    <a href="{{ route('admin.laporan.index') }}"
       class="nav-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
        <i class="bi bi-bar-chart-line"></i> Laporan
    </a>
</div>
    {{-- 
    <div class="nav-label">Lainnya</div> 
    <a href="{{ route('home') }}" target="_blank" class="nav-link">
        <i class="bi bi-globe"></i> Lihat Website
    </a>
</div> --}}

{{-- MAIN --}}
<div id="main">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-3">
            <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>