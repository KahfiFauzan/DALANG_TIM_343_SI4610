<?php

namespace App\Http\Controllers;

use App\Models\Catalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\Order;
use Midtrans\Snap;
use Midtrans\Transaction;
use Midtrans\Config;

class OrderController extends Controller
{
    public function create(Catalog $catalog)
    {
        // Pass the kopi (coffee product) to the view
        return view('order.create', compact('catalog'));
    }

    public function store(Request $request)
    {
        // Logic to store the order data
        $request->validate([
            'catalog_id' => 'required|exists:catalogs,id',
            'jumlah' => 'required|integer|min:1',
        ]);

        $user = Auth::user();
        $catalog = Catalog::findOrFail($request->catalog_id);
        $quantity = $request->input('jumlah');
        $totalPrice = $catalog->harga * $quantity;

        // Generate unique invoice number
        $invoiceNumber = 'INV' . time() . strtoupper(substr(md5(uniqid(rand(), true)), 0, 5));

        $address = $user->userAddress;
        $fullAddress = '';
        if ($address) {
            $fullAddress = trim(
                ($address->address ?? '') . ', ' .
                ($address->kecamatan ?? '') . ', ' .
                ($address->city ?? '') . ', ' .
                ($address->province ?? '') . ', ' .
                ($address->postal_code ?? '')
            );
        }

        $order = Order::create([
            'user_id' => $user->id,
            'catalog_id' => $catalog->id,
            'invoice_number' => $invoiceNumber,
            'quantity' => $quantity,
            'total_price' => $totalPrice,
            'address' => $fullAddress,
            'status' => 'pending',
        ]);

        \Midtrans\Config::$serverKey = config('services.midtrans.server_key');
        \Midtrans\Config::$isProduction = config('services.midtrans.is_production');
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;

        $params = [
            'transaction_details' => [
                'order_id' => $order->invoice_number,
                'gross_amount' => $order->total_price,
            ],
            'customer_details' => [
                'first_name' => $user->name,
                'email' => $user->email,
            ],
        ];

        $snapToken = \Midtrans\Snap::getSnapToken($params);

        // Save transaction id from Midtrans snap token response if available
        if (isset($snapToken)) {
            $order->transaction_id = $order->invoice_number; // Use invoice_number as transaction_id for consistency
            $order->snap_token = $snapToken;
            $order->save();
        }

        // Return order detail view with snap token
        return view('order.detail', compact('order', 'snapToken'));
    }

    public function index()
    {
        $orders = Order::orderBy('id', 'asc')->get();

        // Update order status from Midtrans for orders with transaction_id
        foreach ($orders as $order) {
            if ($order->transaction_id) {
                \Midtrans\Config::$serverKey = config('services.midtrans.server_key');
                \Midtrans\Config::$isProduction = config('services.midtrans.is_production');
                \Midtrans\Config::$isSanitized = true;
                \Midtrans\Config::$is3ds = true;

                try {
                    $statusResponse = \Midtrans\Transaction::status($order->transaction_id);
                    $order->status = $statusResponse->transaction_status ?? $order->status;
                    $order->save();
                } catch (\Exception $e) {
                    // Log error or handle exception as needed
                }
            }
        }

        // Generate snap tokens for pending orders without transaction_id
        foreach ($orders as $order) {
            if ($order->status === 'pending' && !$order->transaction_id) {
                $params = [
                    'transaction_details' => [
                        'order_id' => $order->invoice_number . '-' . time(), // unique order_id per payment attempt
                        'gross_amount' => $order->total_price,
                    ],
                    'customer_details' => [
                        'first_name' => $order->user->name,
                        'email' => $order->user->email,
                    ],
                ];

                $order->snapToken = \Midtrans\Snap::getSnapToken($params);
            } else {
                $order->snapToken = null;
            }
        }

        return view('order.index', compact('orders'));
    }

    public function detail($id)
    {
        $order = Order::with('user.userAddress')->findOrFail($id);

        // Fetch latest transaction status from Midtrans
        if ($order->transaction_id) {
            \Midtrans\Config::$serverKey = config('services.midtrans.server_key');
            \Midtrans\Config::$isProduction = config('services.midtrans.is_production');
            \Midtrans\Config::$isSanitized = true;
            \Midtrans\Config::$is3ds = true;

            try {
                $statusResponse = \Midtrans\Transaction::status($order->transaction_id);
                $order->status = $statusResponse->transaction_status ?? $order->status;
                $order->save();
            } catch (\Exception $e) {
                // Log error or handle exception as needed
            }
        }

        $snapToken = null;
        if ($order->status === 'pending') {
            $userAddress = $order->user->userAddress;

            $params = [
                'transaction_details' => [
                    'order_id' => $order->invoice_number,
                    'gross_amount' => $order->total_price,
                ],
                'customer_details' => [
                    'first_name' => $order->user->name,
                    'email' => $order->user->email,
                    'shipping_address' => [
                        'address' => $userAddress->address ?? '',
                        'city' => $userAddress->city ?? '',
                        'postal_code' => $userAddress->postal_code ?? '',
                        'country_code' => $userAddress->country ?? '',
                    ],
                ],
            ];

            $snapToken = \Midtrans\Snap::getSnapToken($params);
        }

        return view('order.detail', compact('order', 'snapToken'));

    }

    public function submitRating(Request $request, Order $order)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string|max:500'
        ]);
    
        $order->update([
            'rating' => $request->rating,
            'review' => $request->review
        ]);
    
        return redirect()->back()->with('success', 'Terima kasih atas rating dan review Anda!');
    }
}