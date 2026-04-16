<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ikan;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        $totalIkan       = Ikan::count();
        $totalTransaksi  = Transaksi::count();
        $pendapatanBulan = Transaksi::whereMonth('tanggal', now()->month)
                            ->whereYear('tanggal', now()->year)
                            ->sum('total_harga');
        $stokMenipis     = Ikan::where('stok', '<=', 10)->where('is_active', true)->get();
        $transaksiTerbaru = Transaksi::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalIkan', 'totalTransaksi',
            'pendapatanBulan', 'stokMenipis', 'transaksiTerbaru'
        ));
    }
}