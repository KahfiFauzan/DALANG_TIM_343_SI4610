<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Exchange;

class ExchangeController extends Controller
{
    public function list()
    {
        $exchanges = Exchange::where('user_id', auth()->id())->latest()->get();
        return view('exchange_list', compact('exchanges'));
    }

    public function index()
    {
        return view('exchange');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'phone' => 'required|string',
            'date' => 'required|date',
            'time' => 'required',
            'district' => 'required|string',
            'subdistrict' => 'required|string',
            'address' => 'required|string',
            'photo' => 'required|image|max:2048',
            'additional_notes' => 'nullable|string',
            'item_type' => 'required|array',
            'weight' => 'required|array',
            'item_type.*' => 'required|string',
            'weight.*' => 'required|numeric|min:0',
        ]);

        // Upload photo
        $path = $request->file('photo')->store('photos', 'public');

        // Format details (gabungkan item_type dan weight)
        $details = [];
        foreach ($validated['item_type'] as $index => $type) {
            $weight = $validated['weight'][$index];
            if ($weight > 0) {
                $details[] = [
                    'type' => $type,
                    'weight' => $weight
                ];
            }
        }

        // Simpan data ke database
        Exchange::create([
            'user_id' => auth()->id(), // ← tambahkan user_id di sini
            'phone' => $validated['phone'],
            'date' => $validated['date'],
            'time' => $validated['time'],
            'district' => $validated['district'],
            'subdistrict' => $validated['subdistrict'],
            'address' => $validated['address'],
            'additional_notes' => $validated['additional_notes'] ?? null,
            'photo' => $path,
            'details' => json_encode($details), // simpan sebagai JSON string
        ]);

        return redirect()->route('exchange.list')->with('success', 'Data berhasil disimpan!');
    }

    public function updateStatus(Request $request, $id)
    {
        $exchange = Exchange::findOrFail($id);
        $validated = $request->validate(['status' => ['required', 'in:Pending,Done']]);
        $exchange->status = $validated['status'];
        $exchange->save();

        return redirect()->back()->with('success', 'Status berhasil diperbarui.');
    }

}
