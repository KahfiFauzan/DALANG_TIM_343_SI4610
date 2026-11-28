<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Order') }}
        </h2>
    </x-slot>

    <div class="py-2 bg-white">
        <div class="container">
            <div class="flex flex-col space-y-4">
                @foreach ($orders->sortByDesc('id') as $order)
                    <div class="border border-gray-300 rounded-md p-4">
                        <div class="flex justify-between mb-2">
                            <div class="text-gray-600 text-sm">
                                {{ $order->invoice_number }} | {{ $order->created_at->format('d F Y') }}
                            </div>
                            <div>
                                @if ($order->status === 'pending')
                                    <span class="badge bg-warning px-2 py-1">Pending</span>
                                @elseif ($order->status === 'settlement')
                                    <span class="badge bg-success px-2 py-1">Success</span>
                                @elseif ($order->status === 'demo_paid')
                                    <span class="badge bg-info px-2 py-1">Berhasil (DEMO)</span>
                                @else
                                    <span class="badge bg-danger px-2 py-1">Expired</span>
                                @endif
                            </div>
                        </div>

                        <div class="flex justify-between mb-2">
                            <div>
                                <div><strong>{{ $order->catalog->nama }}</strong></div>
                                @if($order->payment_method === 'demo_qr')
                                    <div class="text-xs text-primary">QR Demo — bukan pembayaran uang asli</div>
                                @endif 
                                <div class="text-xs text-gray-600">
                                    {{ $order->quantity }} Barang x Rp{{ number_format($order->total_price / $order->quantity, 0, ',', '.') }}
                                </div>
                            </div>
                            <div>
                                <div class="text-gray-600 text-sm">Total Harga</div>
                                <div><strong>Rp{{ number_format($order->total_price, 0, ',', '.') }}</strong></div>
                            </div>
                        </div>

                        {{-- Tambahan alamat dan status pengiriman --}}
                        <div class="mt-2 text-sm text-gray-700">
                            <p><strong>Lokasi Saat Ini:</strong> {{ $order->address ?? '-' }}</p>
                            <p><strong>Status Pengiriman:</strong> 
                                @if ($order->shipping_status)
                                    <span class="text-blue-600">{{ ucfirst($order->shipping_status) }}</span>
                                @else
                                    <span class="text-gray-500">Belum tersedia</span>
                                @endif
                            </p>
                        </div>

                        <div class="flex items-center justify-end space-x-4 mt-4">
                            <a href="{{ route('order.detail', $order->id) }}" class="text-green-600 hover:underline">Lihat Detail Transaksi</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
