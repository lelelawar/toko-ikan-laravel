@extends('layouts.admin')
@section('title', 'Transaksi')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center py-3 px-4">
        <span><i class="bi bi-receipt me-2 text-primary"></i>Daftar Transaksi</span>
        <a href="{{ route('admin.transaksi.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Input Transaksi
        </a>
    </div>
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th class="px-4">#</th>
                    <th>No. Transaksi</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksi as $t)
                <tr>
                    <td class="px-4">{{ $loop->iteration }}</td>
                    <td class="fw-semibold">{{ $t->no_transaksi }}</td>
                    <td>{{ $t->tanggal->format('d/m/Y') }}</td>
                    <td class="text-success fw-semibold">Rp {{ number_format($t->total_harga,0,',','.') }}</td>
                    <td>
                        <a href="{{ route('admin.transaksi.show', $t) }}" class="btn btn-info btn-sm text-white">
                            <i class="bi bi-eye"></i>
                        </a>
                        <form action="{{ route('admin.transaksi.destroy', $t) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus transaksi ini? Stok akan dikembalikan.')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">Belum ada transaksi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($transaksi->hasPages())
    <div class="card-footer">{{ $transaksi->links() }}</div>
    @endif
</div>
@endsection