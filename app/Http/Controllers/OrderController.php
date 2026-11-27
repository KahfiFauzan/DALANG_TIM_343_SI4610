<?php

namespace App\Http\Controllers;

use App\Models\Catalog;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;
use Throwable;

class OrderController extends Controller
{
    public function create(Catalog $catalog): View
    {
        return view('order.create', compact('catalog'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'catalog_id' => ['required', 'exists:catalogs,id'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:1000'],
        ]);

        if (!config('services.midtrans.server_key') || !config('services.midtrans.client_key')) {
            return back()->withInput()->with('error', 'Pembayaran belum dikonfigurasi. Hubungi admin.');
        }

        $user = $request->user();
        $catalog = Catalog::findOrFail($validated['catalog_id']);
        $address = $user->userAddress;
        $fullAddress = $address ? implode(', ', array_filter([
            $address->address, $address->kecamatan, $address->city,
            $address->province, $address->postal_code,
        ])) : null;

        $order = Order::create([
            'user_id' => $user->id,
            'catalog_id' => $catalog->id,
            'invoice_number' => 'INV'.strtoupper(bin2hex(random_bytes(10))),
            'quantity' => (int) $validated['jumlah'],
            'total_price' => $catalog->harga * (int) $validated['jumlah'],
            'address' => $fullAddress,
            'status' => 'pending',
        ]);

        return redirect()->route('order.detail', $order);
    }

    public function index(): View
    {
        // Never reveal another customer's orders.
        $orders = Order::with('catalog')
            ->where('user_id', Auth::id())
            ->latest('id')
            ->get();

        return view('order.index', compact('orders'));
    }

    public function detail($id): View
    {
        $order = Order::with(['catalog', 'user.userAddress'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        $snapToken = null;

        if ($order->status === 'pending') {
            if (config('services.midtrans.server_key') && config('services.midtrans.client_key')) {
                $this->configureMidtrans();

                // Refresh server-side status when a transaction has already been created.
                if ($order->transaction_id) {
                    try {
                        $response = Transaction::status($order->invoice_number);
                        $status = $response->transaction_status ?? null;
                        if ($status === 'capture') {
                            $status = ($response->fraud_status ?? 'accept') === 'accept' ? 'settlement' : 'pending';
                        }
                        if (in_array($status, ['settlement', 'pending', 'deny', 'expire', 'cancel', 'refund', 'partial_refund', 'failure'], true)) {
                            $order->update(['status' => $status]);
                        }
                    } catch (Throwable $exception) {
                        Log::warning('Midtrans status check failed', [
                            'order_id' => $order->id,
                            'error' => $exception->getMessage(),
                        ]);
                    }
                }

                if ($order->status === 'pending') {
                    try {
                        $snapToken = $order->snap_token;

                        if (!$snapToken) {
                            $snapToken = Snap::getSnapToken([
                                'transaction_details' => [
                                    'order_id' => $order->invoice_number,
                                    'gross_amount' => (int) $order->total_price,
                                ],
                                'customer_details' => [
                                    'first_name' => $order->user->name,
                                    'email' => $order->user->email,
                                ],
                            ]);

                            $order->update([
                                'transaction_id' => $order->invoice_number,
                                'snap_token' => $snapToken,
                            ]);
                        }
                    } catch (Throwable $exception) {
                        Log::error('Midtrans Snap token request failed', [
                            'order_id' => $order->id,
                            'error' => $exception->getMessage(),
                        ]);
                    }
                }
            }
        }

        return view('order.detail', compact('order', 'snapToken'));
    }

    private function configureMidtrans(): void
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = filter_var(config('services.midtrans.is_production', false), FILTER_VALIDATE_BOOLEAN);
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }
}
