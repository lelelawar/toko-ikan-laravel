@extends('layouts.admin')
@section('title', 'Edit Ikan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header py-3 px-4">
                <i class="bi bi-pencil me-2 text-warning"></i>Edit Data Ikan
            </div>
            <div class="card-body p-4">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif
                <form action="{{ route('admin.ikan.update', $ikan) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Ikan <span class="text-danger">*</span></label>
                        <input type="text" name="nama_ikan" class="form-control" value="{{ old('nama_ikan', $ikan->nama_ikan) }}" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Jenis</label>
                            <select name="jenis" class="form-select">
                                <option value="">-- Pilih Jenis --</option>
                                @foreach(['Air Tawar','Air Laut','Hias','Lainnya'] as $j)
                                    <option value="{{ $j }}" {{ old('jenis', $ikan->jenis) == $j ? 'selected' : '' }}>{{ $j }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Satuan <span class="text-danger">*</span></label>
                            <select name="satuan" class="form-select" required>
                                @foreach(['ekor','kg','gram','pasang'] as $s)
                                    <option value="{{ $s }}" {{ old('satuan', $ikan->satuan) == $s ? 'selected' : '' }}>{{ $s }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Harga (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="harga" class="form-control" value="{{ old('harga', $ikan->harga) }}" min="0" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Stok <span class="text-danger">*</span></label>
                            <input type="number" name="stok" class="form-control" value="{{ old('stok', $ikan->stok) }}" min="0" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $ikan->deskripsi) }}</textarea>
                    </div>
                    <div class="mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" {{ old('is_active', $ikan->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Tampilkan di katalog</label>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning"><i class="bi bi-save me-1"></i>Update</button>
                        <a href="{{ route('admin.ikan.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection