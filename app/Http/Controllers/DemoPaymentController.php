<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class DemoPaymentController extends Controller
{
    public function show(Order $order): View
    {
        $this->ensureDemoEnabled();
        abort_unless($order->payment_method === 'demo_qr', 404);
        abort_unless(in_array($order->status, ['pending', 'demo_paid'], true), 404);

        $submitPath = URL::temporarySignedRoute(
            'demo.payment.complete', now()->addHour(), ['order' => $order->id], absolute: false
        );

        return view('demo-payment.show', compact('order', 'submitPath'));
    }

    public function complete(Order $order): RedirectResponse
    {
        $this->ensureDemoEnabled();
        abort_unless($order->payment_method === 'demo_qr', 404);

        // Safe to repeat. A real Midtrans order never matches this query.
        $updated = Order::query()
            ->whereKey($order->id)
            ->where('payment_method', 'demo_qr')
            ->where('status', 'pending')
            ->update(['status' => 'demo_paid']);

        if (!$updated && $order->fresh()->status !== 'demo_paid') {
            abort(409, 'Pesanan tidak dapat disimulasikan.');
        }

        $path = URL::temporarySignedRoute(
            'demo.payment.show', now()->addMinutes(20), ['order' => $order->id], absolute: false
        );

        return redirect($path)->with('status', 'Simulasi berhasil. Tidak ada uang yang dipindahkan.');
    }

    public function status(Order $order): JsonResponse
    {
        abort_unless($order->user_id === auth()->id(), 404);

        return response()->json([
            'status' => $order->status,
            'demo' => $order->payment_method === 'demo_qr',
        ])->header('Cache-Control', 'no-store');
    }

    private function ensureDemoEnabled(): void
    {
        abort_unless(
            (bool) config('services.demo_qr.enabled')
            && !filter_var(config('services.midtrans.is_production'), FILTER_VALIDATE_BOOLEAN),
            404
        );
    }
}
