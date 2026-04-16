<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ikan;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Ikan::where('is_active', true);

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }
        if ($request->filled('search')) {
            $query->where('nama_ikan', 'like', '%' . $request->search . '%');
        }

        $ikan  = $query->orderBy('nama_ikan')->paginate(12);
        $jenis = Ikan::where('is_active', true)->distinct()->pluck('jenis');

        return view('home.index', compact('ikan', 'jenis'));
    }

    public function about()
    {
        return view('home.about');
    }
}