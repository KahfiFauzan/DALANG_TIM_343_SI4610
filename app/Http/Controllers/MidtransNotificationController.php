<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransNotificationController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $serverKey = config('services.midtrans.server_key');
        if (!$serverKey) {
            return response()->json(['message' => 'Payment gateway is not configured'], 503);
        }

        $payload = $request->json()->all();
        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signature = (string) ($payload['signature_key'] ?? '');

        if (!$orderId || !$statusCode || !$grossAmount || !$signature) {
            return response()->json(['message' => 'Invalid notification payload'], 422);
        }

        $expected = hash('sha512', $orderId.$statusCode.$grossAmount.$serverKey);
        if (!hash_equals($expected, $signature)) {
            Log::warning('Rejected Midtrans notification: invalid signature', ['order_id' => $orderId]);
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $order = Order::where('invoice_number', $orderId)->first();
        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        // A demo confirmation never becomes a real gateway settlement.
        if ($order->payment_method !== 'midtrans') {
            return response()->json(['message' => 'Not a Midtrans order'], 409);
        }

        if (!is_numeric($grossAmount) || abs((float) $grossAmount - (float) $order->total_price) > 0.01) {
            return response()->json(['message' => 'Payment amount mismatch'], 422);
        }

        $status = $payload['transaction_status'] ?? '';
        if ($status === 'capture') {
            $status = ($payload['fraud_status'] ?? 'accept') === 'accept' ? 'settlement' : 'pending';
        }

        if (!in_array($status, ['settlement', 'pending', 'deny', 'expire', 'cancel', 'refund', 'partial_refund', 'failure'], true)) {
            return response()->json(['message' => 'Unsupported payment status'], 422);
        }

        // Duplicate / out-of-order pending notifications must not undo successful payments.
        if ($order->status === 'settlement' && $status === 'pending') {
            return response()->json(['message' => 'Notification acknowledged']);
        }

        $order->update(['status' => $status]);

        return response()->json(['message' => 'Notification acknowledged']);
    }
}
