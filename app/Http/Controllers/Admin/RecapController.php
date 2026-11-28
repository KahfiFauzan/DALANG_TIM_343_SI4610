<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Maatwebsite\Excel\Facades\Excel;
use PDF;
use App\Exports\OrdersExport;

class RecapController extends Controller
{
    public function recapAdminOrders(Request $request)
    {
        $query = Order::query()
            ->whereIn('status', ['pending', 'settlement', 'demo_paid']);

        // Filter by month if provided
        if ($request->has('month') && $request->month != '') {
            $month = $request->month;
            $query->whereMonth('created_at', '=', date('m', strtotime($month)))
                ->whereYear('created_at', '=', date('Y', strtotime($month)));
        }

        // Check for export request
        if ($request->has('export')) {
            $exportType = $request->export;
            $orders = $query->orderBy('created_at', 'desc')->get();

            if ($exportType === 'excel') {
                $fileName = 'orders_recap_' . date('F_Y') . '.xlsx';
                return Excel::download(new OrdersExport($orders), $fileName);
            } elseif ($exportType === 'pdf') {
                $fileName = 'orders_recap_' . date('F_Y') . '.pdf';
                $pdf = PDF::loadView('Admin.orders.recap_pdf', compact('orders'));
                return $pdf->download($fileName);
            }
        }

        // Paginate results
        $orders = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();
        return view('Admin.orders.recap', compact('orders'));
    }

    public function updateShipping(Request $request, Order $order)
    {
        $validated = $request->validate([
            'shipping_status' => ['nullable', 'in:dikemas,dikirim,selesai'], // Sesuaikan dengan nilai di dropdown
        ]);

        if ($validated['shipping_status'] !== $order->shipping_status) {
            $order->shipping_status = $validated['shipping_status'];
            $order->save();

            logger()->info('Shipping status updated', [
                'order_id' => $order->id,
                'new_status' => $order->shipping_status,
            ]);
        }

        return redirect()->route('admin.orders.recap')
            ->with('success', 'Status pengiriman berhasil diperbarui.');
    }

    
    public function updateLocation(Request $request, Order $order)
    {
        $validated = $request->validate([
            'address' => ['required', 'string', 'max:255'],
        ]);

        $order->address = $validated['address'];
        $order->save();

        return response()->json([
            'message' => 'Lokasi pengiriman berhasil diperbarui.',
            'address' => $order->address,
        ]);
    }

    

}


