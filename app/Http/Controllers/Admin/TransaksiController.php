<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use App\Models\Ikan;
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
        $ikan = Ikan::where('is_active', true)->where('stok', '>', 0)->get();
        $noTransaksi = 'TRX-' . date('Ymd') . '-' . str_pad(Transaksi::whereDate('created_at', today())->count() + 1, 3, '0', STR_PAD_LEFT);
        return view('admin.transaksi.create', compact('ikan', 'noTransaksi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal'       => 'required|date',
            'keterangan'    => 'nullable|string',
            'ikan_id'       => 'required|array|min:1',
            'ikan_id.*'     => 'exists:ikan,id',
            'jumlah'        => 'required|array',
            'jumlah.*'      => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request) {
            $noTransaksi = 'TRX-' . date('Ymd') . '-' . str_pad(Transaksi::whereDate('created_at', today())->count() + 1, 3, '0', STR_PAD_LEFT);

            $transaksi = Transaksi::create([
                'user_id'      => session('user_id'),
                'no_transaksi' => $noTransaksi,
                'tanggal'      => $request->tanggal,
                'keterangan'   => $request->keterangan,
                'total_harga'  => 0,
            ]);

            $total = 0;
            foreach ($request->ikan_id as $i => $ikanId) {
                $ikan     = Ikan::findOrFail($ikanId);
                $jumlah   = $request->jumlah[$i];
                $subtotal = $ikan->harga * $jumlah;

                TransaksiDetail::create([
                    'transaksi_id' => $transaksi->id,
                    'ikan_id'      => $ikanId,
                    'jumlah'       => $jumlah,
                    'harga_satuan' => $ikan->harga,
                    'subtotal'     => $subtotal,
                ]);

                // Kurangi stok
                $ikan->decrement('stok', $jumlah);
                $total += $subtotal;
            }

            $transaksi->update(['total_harga' => $total]);
        });

        return redirect()->route('admin.transaksi.index')->with('success', 'Transaksi berhasil disimpan.');
    }

    public function show(Transaksi $transaksi)
    {
        $transaksi->load('detail.ikan', 'user');
        return view('admin.transaksi.show', compact('transaksi'));
    }

    public function destroy(Transaksi $transaksi)
    {
        // Kembalikan stok
        foreach ($transaksi->detail as $d) {
            $d->ikan->increment('stok', $d->jumlah);
        }
        $transaksi->delete();
        return redirect()->route('admin.transaksi.index')->with('success', 'Transaksi berhasil dihapus.');
    }
}