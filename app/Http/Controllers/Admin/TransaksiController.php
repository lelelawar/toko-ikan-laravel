<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksi = Transaksi::with('user')->latest()->paginate(10);
        return view('admin.transaksi.index', compact('transaksi'));
    }

    public function create()
    {
        $produk = Produk::where('is_active', true)->where('stok', '>', 0)->with('kategori')->get();
        $noTransaksi = 'TRX-' . date('Ymd') . '-' . str_pad(
            Transaksi::whereDate('created_at', today())->count() + 1, 3, '0', STR_PAD_LEFT
        );
        return view('admin.transaksi.create', compact('produk', 'noTransaksi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal'     => 'required|date',
            'keterangan'  => 'nullable|string',
            'produk_id'   => 'required|array|min:1',
            'produk_id.*' => 'exists:produk,id',
            'jumlah'      => 'required|array',
            'jumlah.*'    => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request) {
            $noTransaksi = 'TRX-' . date('Ymd') . '-' . str_pad(
                Transaksi::whereDate('created_at', today())->count() + 1, 3, '0', STR_PAD_LEFT
            );

            $transaksi = Transaksi::create([
                'user_id'      => session('user_id'),
                'no_transaksi' => $noTransaksi,
                'tanggal'      => $request->tanggal,
                'keterangan'   => $request->keterangan,
                'total_harga'  => 0,
            ]);

            $total = 0;
            foreach ($request->produk_id as $i => $produkId) {
                $produk   = Produk::findOrFail($produkId);
                $jumlah   = $request->jumlah[$i];
                $subtotal = $produk->harga * $jumlah;

                TransaksiDetail::create([
                    'transaksi_id' => $transaksi->id,
                    'produk_id'    => $produkId,
                    'jumlah'       => $jumlah,
                    'harga_satuan' => $produk->harga,
                    'subtotal'     => $subtotal,
                ]);

                $produk->decrement('stok', $jumlah);
                $total += $subtotal;
            }

            $transaksi->update(['total_harga' => $total]);
        });

        return redirect()->route('admin.transaksi.index')
               ->with('success', 'Transaksi berhasil disimpan.');
    }

    public function show(Transaksi $transaksi)
    {
        $transaksi->load('detail.produk', 'user');
        return view('admin.transaksi.show', compact('transaksi'));
    }

    public function destroy(Transaksi $transaksi)
    {
        foreach ($transaksi->detail as $d) {
            $d->produk->increment('stok', $d->jumlah);
        }
        $transaksi->delete();
        return redirect()->route('admin.transaksi.index')
               ->with('success', 'Transaksi berhasil dihapus.');
    }
}