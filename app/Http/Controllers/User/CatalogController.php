<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Catalog;

class CatalogController extends Controller
{
    // Menampilkan katalog untuk user
    public function index(Request $request)
    {
        $search = $request->input('search');
        $sort = $request->input('sort');

        $query = Catalog::query();

        if ($search) {
            $query->where('nama', 'like', '%' . $search . '%');
        }

        if ($sort === 'termurah') {
            $query->orderBy('harga', 'asc');
        } elseif ($sort === 'termahal') {
            $query->orderBy('harga', 'desc');
        } elseif ($sort === 'az') {
            $query->orderBy('nama', 'asc');
        } elseif ($sort === 'za') {
            $query->orderBy('nama', 'desc');
        }

        $catalogs = $query->get();

        return view('catalog', compact('catalogs', 'search', 'sort'));
    }

    public function buy($id)
    {
        // Sementara hanya return redirect untuk simulasi
        return redirect()->route('user.catalog')->with('success', 'Barang berhasil dibeli (simulasi).');
    }
}
