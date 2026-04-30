<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Kategori;

class HomeController extends Controller
{
    public function index(Request $request)
{
    // 1. Hapus 'where is_active' karena kolomnya belum ada di database lo
    $query = Produk::with('kategori');

    // 2. Filter Kategori
    if ($request->filled('kategori')) {
        $query->where('kategori_id', $request->kategori);
    }
    
    // 3. Filter Search (Pastikan di database namanya 'nama_produk')
    if ($request->filled('search')) {
        $query->where('nama_produk', 'like', '%' . $request->search . '%');
    }

    // 4. Ambil data dengan urutan nama
    $produk   = $query->orderBy('nama_produk')->paginate(12);
    $kategori = Kategori::all();

    return view('home.index', compact('produk', 'kategori'));
}

    public function about()
    {
        return view('home.about');
    }
}