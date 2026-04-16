@extends('layouts.app')
@section('title', 'Tentang Toko')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h2 class="fw-bold mb-4 text-center">Tentang Toko Ikan Segar</h2>

            <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
                <div class="card-body p-4">
                    <h5 class="fw-bold"><i class="bi bi-shop me-2 text-primary"></i>Profil Toko</h5>
                    <p class="text-muted">
                        Toko Ikan Segar adalah usaha yang bergerak di bidang penjualan ikan segar,
                        baik ikan konsumsi maupun ikan hias. Kami menyediakan berbagai jenis ikan
                        berkualitas dengan harga terjangkau.
                    </p>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                        <div class="card-body p-4">
                            <h6 class="fw-bold"><i class="bi bi-clock me-2 text-warning"></i>Jam Operasional</h6>
                            <table class="table table-sm table-borderless mb-0">
                                <tr><td>Senin – Sabtu</td><td class="fw-semibold">07.00 – 17.00</td></tr>
                                <tr><td>Minggu</td><td class="fw-semibold">07.00 – 13.00</td></tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100" style="border-radius:12px;">
                        <div class="card-body p-4">
                            <h6 class="fw-bold"><i class="bi bi-telephone me-2 text-success"></i>Kontak</h6>
                            <p class="mb-1"><i class="bi bi-whatsapp me-2 text-success"></i>0812-3456-7890</p>
                            <p class="mb-1"><i class="bi bi-envelope me-2 text-primary"></i>tokoikan@email.com</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm" style="border-radius:12px;">
                <div class="card-body p-4">
                    <h6 class="fw-bold"><i class="bi bi-geo-alt me-2 text-danger"></i>Alamat</h6>
                    <p class="mb-0 text-muted">
                        Jl. Contoh No. 123, Kelurahan Contoh,<br>
                        Kecamatan Contoh, Kota Contoh 12345
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection