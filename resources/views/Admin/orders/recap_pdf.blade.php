<!DOCTYPE html>
<html>
<head>
    <title>Orders Recap PDF</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #eee;
        }
    </style>
</head>
<body>
    <div style="text-align: center; margin-bottom: 20px;">
        <img src="{{ public_path('image/logodalang.png') }}" alt="Logo Dalang" style="width: 150px; display: inline-block;">
    </div>
    <h3 style="text-align: center; margin-bottom: 20px;">Recap Penjualan di Bulan {{ $orders->first()?->created_at?->format('F Y') ?? (request('month') ?: 'Semua Bulan') }}</h3>
    <table>
        <thead>
            <tr>
                <th>Invoice Number</th>
                <th>User</th>
                <th>QTY</th>
                <th>Total Harga</th>
                <th>Status</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orders as $order)
        <tr>
            <td>{{ $order->invoice_number }}</td>
            <td>{{ $order->user->name }}</td>
            <td>{{ $order->quantity }}</td>
            <td>Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
            <td>
                @if ($order->status === 'pending')
                Pending
                @elseif ($order->status === 'settlement')
                Success
                @else
                Expired
                @endif
            </td>
            <td>{{ $order->created_at->format('d F Y') }}</td>
        </tr>
        @endforeach
        </tbody>
    </table>
    <div style="margin-top: 20px;">
        <p>Total Dana Success: Rp{{ number_format($orders->where('status', 'settlement')->sum('total_price'), 0, ',', '.') }}</p>
        <p>Total Dana Pending: Rp{{ number_format($orders->where('status', 'pending')->sum('total_price'), 0, ',', '.') }}</p>
    </div>
</body>
</html>
