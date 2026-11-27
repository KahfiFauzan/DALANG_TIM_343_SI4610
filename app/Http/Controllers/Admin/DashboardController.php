<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\Exchange;
use App\Models\User;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $contacts = Contact::latest()->get(); // Ambil data pesan kontak
        $totalUsers = User::count(); // Hitung semua user
        $totalPending = Exchange::where('status', 'Pending')->count(); // Hitung exchange yang pending
        $totalRevenue = Order::where('status', 'settlement')->sum('total_price');
        
        // Ambil semua data Exchange, sekalian relasi user
        $exchanges = Exchange::with('user')->latest()->get();

        // Ambil semua order yang memiliki rating, termasuk relasi user dan catalog
        $orders = Order::with(['user', 'catalog'])
                      ->whereNotNull('rating')
                      ->orderBy('updated_at', 'desc')
                      ->get();

        // Kirim semua data ke view admin.dashboard
        return view('admin.dashboard', compact(
            'contacts', 
            'exchanges', 
            'totalUsers', 
            'totalPending', 
            'totalRevenue',
            'orders' // Tambahkan orders ke dalam compact
        ));
    }

    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return redirect()->back()->with('success', 'Pesan berhasil dihapus');
    }
}
