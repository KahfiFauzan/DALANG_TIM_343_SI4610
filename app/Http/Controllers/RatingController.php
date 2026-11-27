<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function submitRating(Request $request, $orderId)
    {
        // Validasi input
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string|max:500'
        ]);

        // Cari order berdasarkan ID
        $order = Order::findOrFail($orderId);

        // Pastikan order milik user yang sedang login
        if ($order->user_id !== auth()->id()) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk memberikan rating pada order ini.');
        }

        // Pastikan order sudah selesai (settlement)
        if ($order->status !== 'settlement') {
            return redirect()->back()->with('error', 'Anda hanya dapat memberikan rating untuk order yang sudah selesai.');
        }

        // Update rating dan review
        $order->update([
            'rating' => $request->rating,
            'review' => $request->review
        ]);

        return redirect()->back()->with('success', 'Terima kasih atas rating dan review Anda!');
    }
}
