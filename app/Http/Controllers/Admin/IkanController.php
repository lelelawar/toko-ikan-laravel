<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ikan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class IkanController extends Controller
{
    public function index()
    {
        $ikan = Ikan::latest()->paginate(10);
        return view('admin.ikan.index', compact('ikan'));
    }

    public function create()
    {
        return view('admin.ikan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_ikan' => 'required|string|max:100',
            'jenis'     => 'nullable|string|max:50',
            'harga'     => 'required|numeric|min:0',
            'stok'      => 'required|integer|min:0',
            'satuan'    => 'required|string|max:20',
            'deskripsi' => 'nullable|string',
            'foto'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->except('foto');
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('ikan', 'public');
        }

        Ikan::create($data);
        return redirect()->route('admin.ikan.index')->with('success', 'Data ikan berhasil ditambahkan.');
    }

    public function edit(Ikan $ikan)
    {
        return view('admin.ikan.edit', compact('ikan'));
    }

    public function update(Request $request, Ikan $ikan)
    {
        $request->validate([
            'nama_ikan' => 'required|string|max:100',
            'jenis'     => 'nullable|string|max:50',
            'harga'     => 'required|numeric|min:0',
            'stok'      => 'required|integer|min:0',
            'satuan'    => 'required|string|max:20',
            'deskripsi' => 'nullable|string',
            'foto'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->except('foto');
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('foto')) {
            if ($ikan->foto) Storage::disk('public')->delete($ikan->foto);
            $data['foto'] = $request->file('foto')->store('ikan', 'public');
        }

        $ikan->update($data);
        return redirect()->route('admin.ikan.index')->with('success', 'Data ikan berhasil diupdate.');
    }

    public function destroy(Ikan $ikan)
    {
        if ($ikan->foto) Storage::disk('public')->delete($ikan->foto);
        $ikan->delete();
        return redirect()->route('admin.ikan.index')->with('success', 'Data ikan berhasil dihapus.');
    }
}