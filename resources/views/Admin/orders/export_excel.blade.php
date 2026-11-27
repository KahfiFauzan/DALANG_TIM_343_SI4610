<table>
    <thead>
        <tr>
            <th>Invoice Number</th>
            <th>Date</th>
            <th>Status</th>
            <th>Product</th>
            <th>Quantity</th>
            <th>Total Price</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($orders as $order)
        <tr>
            <td>{{ $order->invoice_number }}</td>
            <td>{{ $order->created_at->format('d F Y') }}</td>
            <td>
                @if ($order->status === 'pending')
                    Pending
                @elseif ($order->status === 'settlement')
                    Success
                @else
                    Expired
                @endif
            </td>
            <td>{{ $order->catalog->nama }}</td>
            <td>{{ $order->quantity }}</td>
            <td>Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
