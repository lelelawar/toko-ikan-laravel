<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
{
    $bulan = $request->get('bulan', now()->month);
    $tahun = $request->get('tahun', now()->year);

    // Ganti 'ikan' jadi 'produk' sesuai nama fungsi di Model TransaksiDetail
    $transaksi = Transaksi::with(['user', 'detail.produk']) 
        ->whereMonth('tanggal', $bulan)
        ->whereYear('tanggal', $tahun)
        ->latest()
        ->get();

    $totalPendapatan = $transaksi->sum('total_harga');
    $totalTransaksi  = $transaksi->count();

    return view('admin.laporan.index', compact(
        'transaksi', 'totalPendapatan',
        'totalTransaksi', 'bulan', 'tahun'
    ));
}
}