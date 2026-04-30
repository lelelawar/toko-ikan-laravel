@extends('layouts.admin')
@section('title', 'Edit Produk')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header py-3 px-4">
                <i class="bi bi-pencil me-2 text-warning"></i>Edit Data Produk
            </div>
            <div class="card-body p-4">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.produk.update', $produk) }}" method="POST"
                      enctype="multipart/form-data">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Kategori <span class="text-danger">*</span>
                        </label>
                        <select name="kategori_id" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategori as $k)
                                <option value="{{ $k->id }}"
                                    {{ old('kategori_id', $produk->kategori_id) == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Nama Produk <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="nama_produk" class="form-control"
                               value="{{ old('nama_produk', $produk->nama_produk) }}" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Harga (Rp) <span class="text-danger">*</span>
                            </label>
                            <input type="number" name="harga" class="form-control"
                                   value="{{ old('harga', $produk->harga) }}" min="0" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                Stok <span class="text-danger">*</span>
                            </label>
                            <input type="number" name="stok" class="form-control"
                                   value="{{ old('stok', $produk->stok) }}" min="0" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Satuan <span class="text-danger">*</span>
                        </label>
                        <select name="satuan" class="form-select" required>
                            @foreach(['ekor','kg','gram','pasang','pcs','pack','set','lusin'] as $s)
                                <option value="{{ $s }}"
                                    {{ old('satuan', $produk->satuan) == $s ? 'selected' : '' }}>
                                    {{ $s }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Foto Produk</label>
                        @if($produk->foto)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $produk->foto) }}"
                                     alt="Foto" style="height:80px;border-radius:8px;object-fit:cover;">
                                <small class="text-muted d-block mt-1">Foto saat ini</small>
                            </div>
                        @endif
                        <input type="file" name="foto" class="form-control"
                               accept="image/jpg,image/jpeg,image/png,image/webp">
                        <div class="form-text">Kosongkan jika tidak ingin mengubah foto.</div>
                    </div>
                    <div class="mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_active"
                                   id="is_active"
                                   {{ old('is_active', $produk->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">
                                Tampilkan di katalog
                            </label>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-save me-1"></i>Update
                        </button>
                        <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection