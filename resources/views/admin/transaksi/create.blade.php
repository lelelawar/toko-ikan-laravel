@extends('layouts.admin')
@section('title', 'Input Transaksi')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card">
            <div class="card-header py-3 px-4">
                <i class="bi bi-plus-circle me-2 text-primary"></i>Input Transaksi Penjualan
            </div>
            <div class="card-body p-4">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.transaksi.store') }}" method="POST" id="formTransaksi">
                    @csrf
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">No. Transaksi</label>
                            <input type="text" class="form-control bg-light" value="{{ $noTransaksi }}" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal" class="form-control"
                                   value="{{ old('tanggal', date('Y-m-d')) }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="fw-semibold">Detail Item</label>
                            <button type="button" class="btn btn-outline-primary btn-sm" id="btnTambahItem">
                                <i class="bi bi-plus me-1"></i>Tambah Item
                            </button>
                        </div>

                        <div id="itemContainer">
                            <div class="item-row border rounded p-3 mb-2">
                                <div class="row g-2 align-items-end">
                                    <div class="col-md-5">
                                        <label class="form-label small">Produk</label>
                                        <select name="produk_id[]" class="form-select select-produk" required>
                                            <option value="">-- Pilih Produk --</option>
                                            @foreach($produk as $p)
                                            <option value="{{ $p->id }}" data-harga="{{ $p->harga }}">
                                                {{ $p->nama_produk }} (Stok: {{ $p->stok }} {{ $p->satuan }})
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label small">Jumlah</label>
                                        <input type="number" name="jumlah[]" class="form-control input-jumlah"
                                               min="1" value="1" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label small">Subtotal</label>
                                        <input type="text" class="form-control bg-light subtotal" readonly value="Rp 0">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-outline-danger w-100 btn-hapus-item">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-end mt-2">
                            <strong>Total: <span id="grandTotal" class="text-success">Rp 0</span></strong>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="2"
                                  placeholder="Opsional...">{{ old('keterangan') }}</textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>Simpan Transaksi
                        </button>
                        <a href="{{ route('admin.transaksi.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const produkOptions = `@foreach($produk as $p)<option value="{{ $p->id }}" data-harga="{{ $p->harga }}">{{ $p->nama_produk }} (Stok: {{ $p->stok }} {{ $p->satuan }})</option>@endforeach`;

function formatRupiah(n) {
    return 'Rp ' + parseInt(n).toLocaleString('id-ID');
}

function hitungSubtotal(row) {
    const sel    = row.querySelector('.select-produk');
    const jumlah = parseInt(row.querySelector('.input-jumlah').value) || 0;
    const harga  = sel.selectedOptions[0]?.dataset.harga || 0;
    const sub    = parseInt(harga) * jumlah;
    row.querySelector('.subtotal').value = formatRupiah(sub);
    return sub;
}

function hitungTotal() {
    let total = 0;
    document.querySelectorAll('.item-row').forEach(r => total += hitungSubtotal(r));
    document.getElementById('grandTotal').textContent = formatRupiah(total);
}

document.getElementById('itemContainer').addEventListener('change', hitungTotal);
document.getElementById('itemContainer').addEventListener('input', hitungTotal);

document.getElementById('btnTambahItem').addEventListener('click', () => {
    const div = document.createElement('div');
    div.className = 'item-row border rounded p-3 mb-2';
    div.innerHTML = `
        <div class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small">Produk</label>
                <select name="produk_id[]" class="form-select select-produk" required>
                    <option value="">-- Pilih Produk --</option>${produkOptions}
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Jumlah</label>
                <input type="number" name="jumlah[]" class="form-control input-jumlah" min="1" value="1" required>
            </div>
            <div class="col-md-3">
                <label class="form-label small">Subtotal</label>
                <input type="text" class="form-control bg-light subtotal" readonly value="Rp 0">
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-outline-danger w-100 btn-hapus-item">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>`;
    document.getElementById('itemContainer').appendChild(div);
});

document.getElementById('itemContainer').addEventListener('click', e => {
    if (e.target.closest('.btn-hapus-item')) {
        const rows = document.querySelectorAll('.item-row');
        if (rows.length > 1) {
            e.target.closest('.item-row').remove();
            hitungTotal();
        }
    }
});
</script>
@endpush