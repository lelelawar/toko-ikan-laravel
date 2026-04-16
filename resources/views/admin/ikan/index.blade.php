@extends('layouts.admin')
@section('title', 'Data Ikan')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center py-3 px-4">
        <span><i class="bi bi-fish me-2 text-primary"></i>Daftar Ikan</span>
        <a href="{{ route('admin.ikan.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Tambah Ikan
        </a>
    </div>
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th class="px-4">#</th>
                    <th>Nama Ikan</th>
                    <th>Jenis</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ikan as $i)
                <tr>
                    <td class="px-4">{{ $loop->iteration }}</td>
                    <td class="fw-semibold">{{ $i->nama_ikan }}</td>
                    <td>{{ $i->jenis ?? '-' }}</td>
                    <td>Rp {{ number_format($i->harga,0,',','.') }}</td>
                    <td><span class="{{ $i->stok <= 10 ? 'text-danger fw-bold' : '' }}">{{ $i->stok }} {{ $i->satuan }}</span></td>
                    <td>
                        @if($i->is_active)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Nonaktif</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.ikan.edit', $i) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.ikan.destroy', $i) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus ikan ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Belum ada data ikan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($ikan->hasPages())
    <div class="card-footer">{{ $ikan->links() }}</div>
    @endif
</div>
@endsection