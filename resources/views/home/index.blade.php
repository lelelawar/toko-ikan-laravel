@extends('layouts.app')
@section('title', 'Beranda — AMR Aquarium')

@section('content')

{{-- HERO --}}
<section class="hero-section position-relative overflow-hidden">
    {{-- Ganti src dengan foto hero lo nanti --}}
    <img src="{{ asset('images/hero.jpg') }}" alt="Hero" class="hero-bg">
    <div class="hero-overlay"></div>
    <div class="container position-relative z-1 py-5">
        <div class="row align-items-center" style="min-height: 480px;">
            <div class="col-lg-7 text-white">
                <p class="text-warning fw-semibold mb-2" style="letter-spacing:2px;font-size:.85rem;">
                    TOKO IKAN HIAS & AQUARIUM
                </p>
                <h1 class="display-4 fw-bold mb-3 lh-sm">
                    Selamat Datang di<br>
                    <span class="text-warning">AMR Aquarium</span>
                </h1>
                <p class="lead mb-4 opacity-75">
                    Pusat ikan hias berkualitas, perlengkapan aquarium<br>
                    dan perikanan terbaik untuk anda.
                </p>
                <a href="#katalog" class="btn btn-warning fw-semibold px-4 py-2 rounded-pill">
                    Info Katalog <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- NAVBAR SECONDARY --}}
<div class="bg-white border-bottom py-2 sticky-top" style="top:56px;z-index:90;">
    <div class="container">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Cari nama ikan..." value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <select name="jenis" class="form-select form-select-sm">
                    <option value="">Semua Jenis</option>
                    @foreach($jenis as $j)
                        <option value="{{ $j }}" {{ request('jenis') == $j ? 'selected' : '' }}>{{ $j }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary btn-sm px-3">
                    <i class="bi bi-search me-1"></i>Cari
                </button>
                @if(request()->hasAny(['search','jenis']))
                    <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm ms-1">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- DAFTAR PRODUK --}}
<section id="katalog" class="py-5 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">Daftar Produk</h2>
            <a href="#katalog" class="text-primary text-decoration-none small fw-semibold">
                Lihat semua produk <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        @if($ikan->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-fish display-3 d-block mb-3"></i>
                <p>Tidak ada ikan yang ditemukan.</p>
            </div>
        @else
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
                @foreach($ikan as $i)
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm product-card">
                        <div class="product-img-wrap">
                            @if($i->foto)
                                <img src="{{ asset('storage/' . $i->foto) }}"
                                     alt="{{ $i->nama_ikan }}" class="product-img">
                            @else
                                <div class="product-img-placeholder">
                                    <i class="bi bi-fish"></i>
                                </div>
                            @endif
                            @if($i->stok <= 0)
                                <span class="badge bg-danger position-absolute top-0 end-0 m-2">Habis</span>
                            @endif
                        </div>
                        <div class="card-body p-3">
                            <h6 class="fw-bold mb-0">{{ $i->nama_ikan }}</h6>
                            @if($i->jenis)
                                <small class="text-muted">{{ $i->jenis }}</small>
                            @endif
                            <div class="mt-2 mb-3">
                                <span class="fw-bold text-primary fs-6">
                                    Rp {{ number_format($i->harga,0,',','.') }}
                                </span>
                                <small class="text-muted d-block">per {{ $i->satuan }}</small>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <i class="bi bi-box me-1"></i>
                                    Stok: <strong>{{ $i->stok }}</strong>
                                </small>
                                <button class="btn btn-primary btn-sm rounded-pill px-3"
                                        onclick="alert('Hubungi kami untuk pemesanan!')">
                                    Lihat Detail
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $ikan->links() }}
            </div>
        @endif
    </div>
</section>

{{-- KENAPA MEMILIH KAMI --}}
<section class="py-5 bg-white">
    <div class="container">
        <h2 class="fw-bold text-center mb-5">Kenapa Memilih AMR Aquarium?</h2>
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <div class="feature-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-shield-check"></i>
                </div>
                <h6 class="fw-bold mt-3">Kualitas Terjamin</h6>
                <p class="text-muted small">Ikan sehat, segar dan terpercaya dengan kualitas terbaik.</p>
            </div>
            <div class="col-md-3">
                <div class="feature-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-collection"></i>
                </div>
                <h6 class="fw-bold mt-3">Lengkap</h6>
                <p class="text-muted small">Menyediakan berbagai jenis ikan, alat dan perlengkapan aquarium.</p>
            </div>
            <div class="col-md-3">
                <div class="feature-icon bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-heart"></i>
                </div>
                <h6 class="fw-bold mt-3">Pelayanan Ramah</h6>
                <p class="text-muted small">Kami siap membantu anda menemukan ikan dan alat terbaik.</p>
            </div>
            <div class="col-md-3">
                <div class="feature-icon bg-info bg-opacity-10 text-info">
                    <i class="bi bi-patch-check"></i>
                </div>
                <h6 class="fw-bold mt-3">Aman & Terpercaya</h6>
                <p class="text-muted small">Transaksi mudah dan aman, pembayaran terpercaya.</p>
            </div>
        </div>
    </div>
</section>

{{-- TENTANG KAMI --}}
<section class="py-5" style="background: linear-gradient(135deg, #1a2332 0%, #1d6fa4 100%);">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-6 text-white">
                <h2 class="fw-bold mb-3">Tentang Kami</h2>
                <p class="opacity-75 mb-3">
                    AMR Aquarium adalah toko yang menyediakan berbagai jenis ikan hias,
                    perlengkapan aquarium dan peralatan ikan berkualitas.
                    Kami berkomitmen untuk memberikan produk dan pelayanan terbaik
                    untuk para pecinta aquarium.
                </p>
                <ul class="list-unstyled text-white opacity-75 mb-4">
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-warning me-2"></i>Ikan hias import & lokal</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-warning me-2"></i>Perlengkapan aquarium lengkap</li>
                    <li class="mb-2"><i class="bi bi-check-circle-fill text-warning me-2"></i>Konsultasi gratis</li>
                </ul>
                <a href="{{ route('about') }}" class="btn btn-warning fw-semibold px-4 rounded-pill">
                    Info Selengkapnya <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
            <div class="col-lg-6">
                {{-- Ganti dengan foto toko/ikan lo nanti --}}
                <div class="about-img-wrap">
                    <img src="{{ asset('images/about.jpg') }}" alt="Tentang Kami"
                         class="rounded-4 w-100 shadow-lg about-img"
                         onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                    <div class="about-img-placeholder rounded-4" style="display:none;">
                        <i class="bi bi-image text-white opacity-25" style="font-size:4rem;"></i>
                        <p class="text-white opacity-50 mt-2">Foto akan ditampilkan di sini</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('styles')
<style>
/* Hero */
.hero-section { min-height: 480px; background: #1a2332; }
.hero-bg {
    position: absolute; inset: 0;
    width: 100%; height: 100%;
    object-fit: cover; opacity: 0.4;
}
.hero-overlay {
    position: absolute; inset: 0;
    background: linear-gradient(135deg, rgba(26,35,50,.85) 0%, rgba(29,111,164,.6) 100%);
}

/* Product card */
.product-card { border-radius: 12px; overflow: hidden; transition: transform .2s, box-shadow .2s; }
.product-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(0,0,0,.12) !important; }
.product-img-wrap { position: relative; height: 180px; overflow: hidden; background: #f0f4f8; }
.product-img { width: 100%; height: 100%; object-fit: cover; transition: transform .3s; }
.product-card:hover .product-img { transform: scale(1.05); }
.product-img-placeholder {
    width: 100%; height: 100%;
    display: flex; align-items: center; justify-content: center;
    font-size: 4rem; color: #adb5bd;
    background: linear-gradient(135deg, #e8f4f8, #d0e8f0);
}

/* Feature icon */
.feature-icon {
    width: 70px; height: 70px; border-radius: 20px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.8rem; margin: 0 auto;
}

/* About image */
.about-img-wrap { position: relative; }
.about-img { max-height: 380px; object-fit: cover; }
.about-img-placeholder {
    height: 280px; background: rgba(255,255,255,.05);
    border: 2px dashed rgba(255,255,255,.2);
    display: flex; flex-direction: column;
    align-items: center; justify-content: center;
}
</style>
@endpush