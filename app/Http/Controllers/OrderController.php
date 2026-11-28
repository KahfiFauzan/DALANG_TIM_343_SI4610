<?php

namespace App\Http\Controllers;

use App\Models\Catalog;
use App\Models\Order;
use App\Models\UserAddress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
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

        $user = $request->user();

        $demoMode = $this->demoEnabled();
        if (!$demoMode && (!config('services.midtrans.server_key') || !config('services.midtrans.client_key'))) {
            return back()->withInput()->with('error', 'Pembayaran belum aktif. Aktifkan DEMO_QR_ENABLED=true di .env untuk simulasi QR atau konfigurasikan gateway pembayaran nyata.');
        }

        if (!$this->hasShippingAddress($user->userAddress)) {
            return back()->withInput()->with('error', 'Alamat pengiriman belum lengkap. Isi alamat, kota, dan provinsi di halaman Profil sebelum checkout.');
        }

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
            'payment_method' => $demoMode ? 'demo_qr' : 'midtrans',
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
        $paymentError = null;
        $demoQrUrl = null;
        $demoStatusUrl = null;

        // Pending orders from earlier versions may not have an address snapshot.
        if ($order->status === 'pending' && blank($order->address) && $this->hasShippingAddress($order->user->userAddress)) {
            $address = $order->user->userAddress;
            $order->update(['address' => implode(', ', array_filter([
                $address->address,
                $address->kecamatan,
                $address->city,
                $address->province,
                $address->postal_code,
            ]))]);
        }

        if ($order->status === 'pending' && $order->payment_method === 'demo_qr') {
            if (!$this->demoEnabled()) {
                $paymentError = 'QR Demo dinonaktifkan. Atur DEMO_QR_ENABLED=true di .env untuk testing.';
            } elseif (blank($order->address)) {
                $paymentError = 'Lengkapi alamat pengiriman pada halaman Profil sebelum melanjutkan simulasi.';
            } else {
                $path = URL::temporarySignedRoute(
                    'demo.payment.show', now()->addHour(), ['order' => $order->id], absolute: false
                );
                $demoQrUrl = rtrim((string) config('app.url'), '/') . $path;
                $demoStatusUrl = route('demo.order.status', $order->id);
            }
        }

        if ($order->status === 'pending' && $order->payment_method !== 'demo_qr') {
            if (blank($order->address)) {
                $paymentError = 'Alamat pengiriman belum lengkap. Simpan alamat, kota, dan provinsi di Profil, lalu muat ulang halaman ini.';
            } elseif (!config('services.midtrans.server_key') || !config('services.midtrans.client_key')) {
                $paymentError = 'Midtrans belum dikonfigurasi. Admin perlu mengisi MIDTRANS_SERVER_KEY dan MIDTRANS_CLIENT_KEY pada file .env.';
            } else {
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

                            if (!is_string($snapToken) || trim($snapToken) === '') {
                                throw new \RuntimeException('Midtrans returned an empty Snap token');
                            }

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

                        $snapToken = null;
                        $message = strtolower($exception->getMessage());
                        $paymentError = str_contains($message, '401') || str_contains($message, 'unauthorized')
                            ? 'Kredensial Midtrans ditolak (401). Cocokkan Server Key, Client Key, dan mode Sandbox atau Production.'
                            : 'Token Midtrans gagal dibuat. Admin dapat melihat penyebab lengkap di storage/logs/laravel.log.';
                    }
                }
            }
        }

        return view('order.detail', compact('order', 'snapToken', 'paymentError', 'demoQrUrl', 'demoStatusUrl'));
    }

    private function demoEnabled(): bool
    {
        return (bool) config('services.demo_qr.enabled')
            && !filter_var(config('services.midtrans.is_production'), FILTER_VALIDATE_BOOLEAN);
    }

    private function hasShippingAddress(?UserAddress $address): bool
    {
        return $address !== null
            && filled($address->address)
            && filled($address->city)
            && filled($address->province);
    }

    private function configureMidtrans(): void
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = filter_var(config('services.midtrans.is_production', false), FILTER_VALIDATE_BOOLEAN);
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }
}
