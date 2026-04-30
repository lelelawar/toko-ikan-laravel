@extends('layouts.admin')
@section('title', 'Kategori')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center py-3 px-4">
        <span><i class="bi bi-grid me-2 text-primary"></i>Daftar Kategori</span>
        <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Tambah Kategori
        </a>
    </div>
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th class="px-4">#</th>
                    <th>Kategori</th>
                    <th>Jumlah Produk</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategori as $k)
                <tr>
                    <td class="px-4">{{ $loop->iteration }}</td>
                    <td class="fw-semibold">{{ $k->nama_kategori }}</td>
                    <td>
                        <span class="badge bg-primary">{{ $k->produk_count }} produk</span>
                    </td>
                    <td class="text-muted">{{ $k->deskripsi ?? '-' }}</td>
                    <td>
                        <a href="{{ route('admin.kategori.edit', $k) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.kategori.destroy', $k) }}" method="POST"
                              class="d-inline"
                              onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">Belum ada kategori.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($kategori->hasPages())
    <div class="card-footer">{{ $kategori->links() }}</div>
    @endif
</div>
@endsection