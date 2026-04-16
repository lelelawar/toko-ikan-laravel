@extends('layouts.admin')
@section('title', 'Laporan Penjualan')

@section('content')
<div class="card mb-4">
    <div class="card-body p-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-auto">
                <label class="form-label small fw-semibold mb-1">Bulan</label>
                <select name="bulan" class="form-select form-select-sm">
                    @foreach(range(1,12) as $b)
                        <option value="{{ $b }}" {{ $bulan == $b ? 'selected' : '' }}>
                            {{ DateTime::createFromFormat('!m', $b)->format('F') }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <label class="form-label small fw-semibold mb-1">Tahun</label>
                <select name="tahun" class="form-select form-select-sm">
                    @foreach(range(date('Y'), date('Y')-3) as $y)
                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="bi bi-filter me-1"></i>Filter
                </button>
            </div>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="stat-card" style="background:linear-gradient(135deg,#28c76f,#20a55a)">
            <div class="small opacity-75 mb-1">Total Transaksi</div>
            <div class="fs-2 fw-bold">{{ $totalTransaksi }}</div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="stat-card" style="background:linear-gradient(135deg,#ff9f43,#e08b3a)">
            <div class="small opacity-75 mb-1">Total Pendapatan</div>
            <div class="fs-4 fw-bold">Rp {{ number_format($totalPendapatan,0,',','.') }}</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header py-3 px-4">
        <i class="bi bi-table me-2 text-primary"></i>Rincian Transaksi
    </div>
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th class="px-4">#</th>
                    <th>No. Transaksi</th>
                    <th>Tanggal</th>
                    <th>Item</th>
                    <th>Total</th>
                    <th>Detail</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksi as $t)
                <tr>
                    <td class="px-4">{{ $loop->iteration }}</td>
                    <td class="fw-semibold">{{ $t->no_transaksi }}</td>
                    <td>{{ $t->tanggal->format('d/m/Y') }}</td>
                    <td>{{ $t->detail->count() }} item</td>
                    <td class="text-success fw-semibold">Rp {{ number_format($t->total_harga,0,',','.') }}</td>
                    <td>
                        <a href="{{ route('admin.transaksi.show', $t) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">Tidak ada transaksi pada periode ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection