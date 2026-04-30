@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')

{{-- FILTER --}}
<div class="d-flex gap-2 mb-4">
    @foreach(['minggu' => 'Minggu Ini', 'bulan' => 'Bulan Ini', 'tahun' => 'Tahun Ini'] as $key => $val)
    <a href="{{ route('admin.dashboard', ['filter' => $key]) }}"
       class="btn btn-sm {{ $filter === $key ? 'btn-primary' : 'btn-outline-secondary' }}">
        {{ $val }}
    </a>
    @endforeach
</div>

{{-- STAT CARDS --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#3b9eff,#1d6fa4)">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="small opacity-75 mb-1">Total Produk</div>
                    <div class="fs-2 fw-bold">{{ $totalProduk }}</div>
                    <div class="small opacity-75 mt-1">Semua kategori</div>
                </div>
                <i class="bi bi-box-seam fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#28c76f,#20a55a)">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="small opacity-75 mb-1">Transaksi {{ $label }}</div>
                    <div class="fs-2 fw-bold">{{ $totalTransaksi }}</div>
                    <div class="small opacity-75 mt-1">transaksi</div>
                </div>
                <i class="bi bi-receipt fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#ff9f43,#e08b3a)">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="small opacity-75 mb-1">Pendapatan {{ $label }}</div>
                    <div class="fs-5 fw-bold">Rp {{ number_format($totalPendapatan,0,',','.') }}</div>
                    <div class="small opacity-75 mt-1">
                        @if($persenNaik > 0)
                            <i class="bi bi-arrow-up-circle-fill"></i> +{{ $persenNaik }}% vs sebelumnya
                        @elseif($persenNaik < 0)
                            <i class="bi bi-arrow-down-circle-fill"></i> {{ $persenNaik }}% vs sebelumnya
                        @else
                            <i class="bi bi-dash-circle"></i> Sama dengan sebelumnya
                        @endif
                    </div>
                </div>
                <i class="bi bi-cash-stack fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#ea5455,#c0392b)">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="small opacity-75 mb-1">Stok Menipis</div>
                    <div class="fs-2 fw-bold">{{ $stokMenipis->count() }}</div>
                    <div class="small opacity-75 mt-1">jenis produk</div>
                </div>
                <i class="bi bi-exclamation-triangle fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
</div>

{{-- GRAFIK --}}
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center py-3 px-4">
                <span><i class="bi bi-bar-chart-line me-2 text-primary"></i>Grafik Penjualan — {{ $label }}</span>
            </div>
            <div class="card-body p-3">
                <canvas id="grafikPenjualan" height="100"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header py-3 px-4">
                <span><i class="bi bi-exclamation-triangle me-2 text-warning"></i>Stok Menipis</span>
            </div>
            <div class="card-body p-0">
                @forelse($stokMenipis as $produk)
                <div class="d-flex justify-content-between align-items-center px-4 py-2 border-bottom">
                    <span class="small">{{ $produk->nama_produk }}</span>
                    <span class="badge bg-warning text-dark">{{ $produk->stok }} {{ $produk->satuan }}</span>
                </div>
                @empty
                <p class="text-center text-muted py-4 small">Semua stok aman</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- TRANSAKSI TERBARU --}}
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
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksiTerbaru as $t)
                <tr>
                    <td class="px-4">
                        <a href="{{ route('admin.transaksi.show', $t) }}"
                           class="text-decoration-none fw-semibold">
                            {{ $t->no_transaksi }}
                        </a>
                    </td>
                    <td>{{ $t->tanggal->format('d/m/Y') }}</td>
                    <td class="fw-semibold text-success">
                        Rp {{ number_format($t->total_harga,0,',','.') }}
                    </td>
                    <td>
                        <a href="{{ route('admin.transaksi.show', $t) }}"
                           class="btn btn-sm btn-outline-info">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">Belum ada transaksi</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const ctx = document.getElementById('grafikPenjualan').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($grafikData['labels']) !!},
        datasets: [{
            label: 'Pendapatan (Rp)',
            data: {!! json_encode($grafikData['data']) !!},
            backgroundColor: 'rgba(59, 158, 255, 0.2)',
            borderColor: 'rgba(59, 158, 255, 1)',
            borderWidth: 2,
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: function(ctx) {
                        return 'Rp ' + parseInt(ctx.raw).toLocaleString('id-ID');
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(val) {
                        return 'Rp ' + parseInt(val).toLocaleString('id-ID');
                    }
                }
            }
        }
    }
});
</script>
@endpush