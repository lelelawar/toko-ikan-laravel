@extends('layouts.admin')
@section('title', 'Detail Transaksi')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center py-3 px-4">
                <span><i class="bi bi-receipt me-2"></i>{{ $transaksi->no_transaksi }}</span>
                <a href="{{ route('admin.transaksi.index') }}" class="btn btn-sm btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
            <div class="card-body p-4">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <small class="text-muted">Tanggal</small>
                        <p class="fw-semibold mb-0">{{ $transaksi->tanggal->format('d F Y') }}</p>
                    </div>
                    <div class="col-md-6">
                        <small class="text-muted">Dicatat oleh</small>
                        <p class="fw-semibold mb-0">{{ $transaksi->user->name }}</p>
                    </div>
                </div>
                @if($transaksi->keterangan)
                <div class="mb-3">
                    <small class="text-muted">Keterangan</small>
                    <p class="mb-0">{{ $transaksi->keterangan }}</p>
                </div>
                @endif
                <table class="table table-bordered mt-3">
                    <thead class="table-light">
                        <tr>
                            <th>Nama Produk</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-end">Harga Satuan</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaksi->detail as $d)
                        <tr>
                            <td>{{ $d->produk->nama_produk }}</td>
                            <td class="text-center">{{ $d->jumlah }} {{ $d->produk->satuan }}</td>
                            <td class="text-end">Rp {{ number_format($d->harga_satuan,0,',','.') }}</td>
                            <td class="text-end">Rp {{ number_format($d->subtotal,0,',','.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Total</th>
                            <th class="text-end text-success">Rp {{ number_format($transaksi->total_harga,0,',','.') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection