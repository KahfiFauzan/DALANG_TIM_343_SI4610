<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favorite;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    // Menampilkan daftar favorit user
    public function index()
    {
        // Ambil favorite milik user yang login dengan relasi catalog
        $favorites = Favorite::where('user_id', Auth::id())
            ->with('catalog')
            ->get();

        return view('fav', compact('favorites'));
    }

    // Menyimpan favorit baru
    public function store(Request $request)
    {
        $request->validate([
            'catalog_id' => 'required|exists:catalogs,id',
        ]);

        // Cek apakah sudah difavoritkan oleh user ini
        $existingFavorite = Favorite::where('user_id', Auth::id())
            ->where('catalog_id', $request->catalog_id)
            ->first();

        if ($existingFavorite) {
            return redirect('/fav')->with('message', 'Barang sudah ada di favoritmu.');
        }

        // Simpan favorit
        Favorite::create([
            'user_id' => Auth::id(),
            'catalog_id' => $request->catalog_id,
        ]);

        return redirect('/fav')->with('success', 'Berhasil menambahkan ke favorit!');
    }

    // Menghapus favorit berdasarkan id
    public function destroy($id)
    {
        $favorite = Favorite::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $favorite->delete();

        return redirect('/fav')->with('success', 'Berhasil menghapus dari favorit!');
    }
}