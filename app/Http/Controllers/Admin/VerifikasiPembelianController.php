<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VerifikasiPembelian;

class VerifikasiPembelianController extends Controller
{
    public function index()
    {
        return view('Admin.verifikasi-pembelian.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'jenis' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'jumlah' => 'required|numeric',
            'status' => 'required|string|max:255',
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        // Proses upload bukti pembayaran
        if ($request->hasFile('bukti_pembayaran')) {
            $image = $request->file('bukti_pembayaran');
            $imageName = time() . '.' . $image->extension();
            $image->move(public_path('bukti-pembayaran'), $imageName);
            $validated['bukti_pembayaran'] = $imageName;
        }

        // Simpan data ke database
        VerifikasiPembelian::create($validated);

        return redirect()->back()->with('success', 'Verifikasi pembelian berhasil disimpan!');
    }
}
