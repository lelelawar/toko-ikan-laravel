@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card" style="background:linear-gradient(135deg,#3b9eff,#1d6fa4)">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="small opacity-75 mb-1">Total Jenis Ikan</div>
                    <div class="fs-2 fw-bold">{{ $totalIkan }}</div>
                </div>
                <i class="bi bi-fish fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card" style="background:linear-gradient(135deg,#28c76f,#20a55a)">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="small opacity-75 mb-1">Total Transaksi</div>
                    <div class="fs-2 fw-bold">{{ $totalTransaksi }}</div>
                </div>
                <i class="bi bi-receipt fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card" style="background:linear-gradient(135deg,#ff9f43,#e08b3a)">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="small opacity-75 mb-1">Pendapatan Bulan Ini</div>
                    <div class="fs-4 fw-bold">Rp {{ number_format($pendapatanBulan,0,',','.') }}</div>
                </div>
                <i class="bi bi-cash-stack fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center py-3 px-4">
                <span><i class="bi bi-clock-history me-2 text-primary"></i>Transaksi Terbaru</span>
                <a href="{{ route('admin.transaksi.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th class="px-4">No. Transaksi</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksiTerbaru as $t)
                        <tr>
                            <td class="px-4">
                                <a href="{{ route('admin.transaksi.show', $t) }}" class="text-decoration-none fw-semibold">{{ $t->no_transaksi }}</a>
                            </td>
                            <td>{{ $t->tanggal->format('d/m/Y') }}</td>
                            <td class="fw-semibold text-success">Rp {{ number_format($t->total_harga,0,',','.') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">Belum ada transaksi</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header py-3 px-4">
                <span><i class="bi bi-exclamation-triangle me-2 text-warning"></i>Stok Menipis</span>
            </div>
            <div class="card-body p-0">
                @forelse($stokMenipis as $ikan)
                <div class="d-flex justify-content-between align-items-center px-4 py-2 border-bottom">
                    <span class="small">{{ $ikan->nama_ikan }}</span>
                    <span class="badge bg-warning text-dark">{{ $ikan->stok }} {{ $ikan->satuan }}</span>
                </div>
                @empty
                <p class="text-center text-muted py-4 small">Semua stok aman</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection