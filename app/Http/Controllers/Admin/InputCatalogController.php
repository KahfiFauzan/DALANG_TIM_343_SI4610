<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Catalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class InputCatalogController extends Controller
{
    public function index()
{
    $catalogs = Catalog::all(); // ambil semua data catalog
    return view('Admin.inputcatalog', compact('catalogs'));
}

    public function create()
    {
        return view('Admin.barang.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string|max:5000',
            'harga' => 'required|numeric|min:1',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $gambarPath = $request->file('gambar')->store('catalogs', 'public');

        Catalog::create([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'gambar' => basename($gambarPath),
        ]);

        return redirect()->route('admin.inputcatalog')->with('success', 'Barang Berhasil Ditambahkan!');
    }

    public function edit(Catalog $catalog)
    {
        return view('Admin.barang.edit', compact('catalog'));
    }

    public function update(Request $request, Catalog $catalog)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'harga' => 'required|numeric',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $gambar = $catalog->gambar;

        if ($request->hasFile('gambar')) {
            if ($gambar && file_exists(storage_path('app/public/catalogs/' . $gambar))) {
                unlink(storage_path('app/public/catalogs/' . $gambar));
            }

            $gambarPath = $request->file('gambar')->store('catalogs', 'public');
            $gambar = basename($gambarPath);
        }

        $catalog->update([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'gambar' => $gambar,
        ]);

        return redirect()->route('admin.inputcatalog')->with('success', 'Barang Berhasil Diupdate!');
    }

    public function destroy(Catalog $catalog)
    {
        if ($catalog->gambar) {
            $filePath = storage_path('app/public/catalogs/' . $catalog->gambar);

            if (file_exists($filePath)) {
                unlink($filePath);
            } else {
                Log::warning("File does not exist: " . $filePath);
            }
        }

        $catalog->delete();

        return redirect()->route('admin.inputcatalog')->with('success', 'Barang Berhasil Dihapus!');
    }
}
