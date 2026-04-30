<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'bulan');

        switch ($filter) {
            case 'minggu':
                $start = Carbon::now()->startOfWeek();
                $end   = Carbon::now()->endOfWeek();
                $label = 'Minggu Ini';
                break;
            case 'tahun':
                $start = Carbon::now()->startOfYear();
                $end   = Carbon::now()->endOfYear();
                $label = 'Tahun Ini';
                break;
            default:
                $start = Carbon::now()->startOfMonth();
                $end   = Carbon::now()->endOfMonth();
                $label = 'Bulan Ini';
                break;
        }

        $totalProduk     = Produk::count();
        $totalTransaksi  = Transaksi::whereBetween('tanggal', [$start, $end])->count();
        $totalPendapatan = Transaksi::whereBetween('tanggal', [$start, $end])->sum('total_harga');
        $stokMenipis     = Produk::where('stok', '<=', 10)->get();
        $transaksiTerbaru = Transaksi::with('user')->latest()->take(5)->get();
        $grafikData      = $this->getGrafikData($filter);

        $totalSebelumnya = $this->getPendapatanSebelumnya($filter);
        $persenNaik = $totalSebelumnya > 0
            ? round((($totalPendapatan - $totalSebelumnya) / $totalSebelumnya) * 100, 1)
            : 0;

        return view('admin.dashboard', compact(
            'totalProduk', 'totalTransaksi', 'totalPendapatan',
            'stokMenipis', 'transaksiTerbaru', 'grafikData',
            'filter', 'label', 'persenNaik'
        ));
    }

    private function getPendapatanSebelumnya($filter)
    {
        switch ($filter) {
            case 'minggu':
                $start = Carbon::now()->subWeek()->startOfWeek();
                $end   = Carbon::now()->subWeek()->endOfWeek();
                break;
            case 'tahun':
                $start = Carbon::now()->subYear()->startOfYear();
                $end   = Carbon::now()->subYear()->endOfYear();
                break;
            default:
                $start = Carbon::now()->subMonth()->startOfMonth();
                $end   = Carbon::now()->subMonth()->endOfMonth();
                break;
        }
        return Transaksi::whereBetween('tanggal', [$start, $end])->sum('total_harga');
    }

    private function getGrafikData($filter)
    {
        $data = []; $labels = [];

        switch ($filter) {
            case 'minggu':
                for ($i = 6; $i >= 0; $i--) {
                    $day      = Carbon::now()->subDays($i);
                    $labels[] = $day->format('D');
                    $data[]   = Transaksi::whereDate('tanggal', $day->toDateString())->sum('total_harga');
                }
                break;
            case 'tahun':
                for ($i = 11; $i >= 0; $i--) {
                    $month    = Carbon::now()->subMonths($i);
                    $labels[] = $month->format('M');
                    $data[]   = Transaksi::whereYear('tanggal', $month->year)
                                    ->whereMonth('tanggal', $month->month)
                                    ->sum('total_harga');
                }
                break;
            default:
                for ($i = 1; $i <= 4; $i++) {
                    $start    = Carbon::now()->startOfMonth()->addWeeks($i - 1);
                    $end      = (clone $start)->addDays(6);
                    $labels[] = 'Minggu ' . $i;
                    $data[]   = Transaksi::whereBetween('tanggal', [
                                    $start->toDateString(),
                                    $end->toDateString()
                                ])->sum('total_harga');
                }
                break;
        }

        return ['labels' => $labels, 'data' => $data];
    }
}