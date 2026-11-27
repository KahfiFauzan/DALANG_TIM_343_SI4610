<?php
// app/Http/Controllers/CartController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\Catalog;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Cart::with('catalog')->where('user_id', Auth::id())->get();
        return view('cart', compact('cartItems'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'catalog_id' => 'required|exists:catalogs,id',
            'jumlah' => 'required|integer|min:1',
        ]);

        $existingItem = Cart::where('user_id', Auth::id())
                            ->where('catalog_id', $request->catalog_id)
                            ->first();

        if ($existingItem) {
            $existingItem->jumlah += $request->jumlah;
            $existingItem->save();
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'catalog_id' => $request->catalog_id,
                'jumlah' => $request->jumlah,
            ]);
        }

        return redirect()->route('cart')->with('success', 'Item berhasil ditambahkan ke keranjang!');
    }


    public function update(Request $request, Cart $cart)
        {
            $request->validate([
                'jumlah' => 'required|integer|min:1',
            ]);

            $cart->update([
                'jumlah' => $request->jumlah,
            ]);

            return redirect()->route('cart')->with('success', 'Jumlah item berhasil diperbarui.');
        }
    public function destroy(Cart $cart)
    {
        $cart->delete();
        return redirect()->route('cart')->with('success', 'Item dihapus dari keranjang.');
    }
}
