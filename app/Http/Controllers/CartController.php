<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Cart::with('catalog')->where('user_id', Auth::id())->get();
        return view('cart', compact('cartItems'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'catalog_id' => ['required', 'exists:catalogs,id'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:1000'],
        ]);

        $cart = Cart::firstOrNew([
            'user_id' => Auth::id(),
            'catalog_id' => $validated['catalog_id'],
        ]);
        $cart->jumlah = ($cart->exists ? $cart->jumlah : 0) + (int) $validated['jumlah'];
        $cart->save();

        return redirect()->route('cart')->with('success', 'Item berhasil ditambahkan ke keranjang!');
    }

    public function update(Request $request, Cart $cart)
    {
        abort_unless($cart->user_id === Auth::id(), 404);

        $validated = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1', 'max:1000'],
        ]);

        $cart->update(['jumlah' => $validated['jumlah']]);
        return redirect()->route('cart')->with('success', 'Jumlah item berhasil diperbarui.');
    }

    public function destroy(Cart $cart)
    {
        abort_unless($cart->user_id === Auth::id(), 404);
        $cart->delete();
        return redirect()->route('cart')->with('success', 'Item dihapus dari keranjang.');
    }
}
