<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = Kategori::withCount('produk')->latest()->paginate(10);
        return view('admin.kategori.index', compact('kategori'));
    }

    public function create()
    {
        return view('admin.kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori',
            'deskripsi'     => 'nullable|string',
        ]);

        Kategori::create($request->all());
        return redirect()->route('admin.kategori.index')
               ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Kategori $kategori)
    {
        return view('admin.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategori,nama_kategori,'.$kategori->id,
            'deskripsi'     => 'nullable|string',
        ]);

        $kategori->update($request->all());
        return redirect()->route('admin.kategori.index')
               ->with('success', 'Kategori berhasil diupdate.');
    }

    public function destroy(Kategori $kategori)
    {
        if ($kategori->produk()->count() > 0) {
            return redirect()->route('admin.kategori.index')
                   ->with('error', 'Kategori tidak bisa dihapus karena masih ada produk.');
        }
        $kategori->delete();
        return redirect()->route('admin.kategori.index')
               ->with('success', 'Kategori berhasil dihapus.');
    }
}