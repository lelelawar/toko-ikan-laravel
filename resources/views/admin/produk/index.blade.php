@extends('layouts.admin')
@section('title', 'Data Produk')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center py-3 px-4">
        <span><i class="bi bi-box-seam me-2 text-primary"></i>Daftar Produk</span>
        <a href="{{ route('admin.produk.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Tambah Produk
        </a>
    </div>
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th class="px-4">#</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($produk as $p)
                <tr>
                    <td class="px-4">{{ $loop->iteration }}</td>
                    <td class="fw-semibold">{{ $p->nama_produk }}</td>
                    <td>
                        <span class="badge bg-info text-dark">
                            {{ $p->kategori->nama_kategori ?? '-' }}
                        </span>
                    </td>
                    <td>Rp {{ number_format($p->harga,0,',','.') }}</td>
                    <td>
                        <span class="{{ $p->stok <= 10 ? 'text-danger fw-bold' : '' }}">
                            {{ $p->stok }} {{ $p->satuan }}
                        </span>
                    </td>
                    <td>
                        @if($p->is_active)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Nonaktif</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.produk.edit', $p) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.produk.destroy', $p) }}" method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Hapus produk ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Belum ada data produk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($produk->hasPages())
    <div class="card-footer">{{ $produk->links() }}</div>
    @endif
</div>
@endsection