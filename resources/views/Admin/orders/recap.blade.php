<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Recap Orders Admin') }}
        </h2>
    </x-slot>

    <div class="py-4 bg-white flex items-center justify-center">
        <div class="container">

            @if (session('success'))
                <div class="p-3 mb-4 text-sm text-green-800 bg-green-100 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <form method="GET" action="{{ route('admin.orders.recap') }}" class="mb-4 flex items-center space-x-4">
                <label for="month" class="font-semibold">Filter by Month:</label>
                <input type="month" id="month" name="month" value="{{ request('month') }}" class="border border-gray-300 rounded px-2 py-1">
                <button type="submit" class="bg-primary text-white font-semibold px-4 py-2 rounded hover:bg-green-600 transition-all shadow-sm mx-2">Filter</button>
                <div class="flex">
                    <a href="{{ route('admin.orders.recap', array_merge(request()->all(), ['export' => 'pdf'])) }}" class="bg-danger text-white font-semibold px-4 py-2 rounded hover:bg-green-600 transition-all shadow-sm mx-2">Export PDF</a>
                    <a href="{{ route('admin.orders.recap', array_merge(request()->all(), ['export' => 'excel'])) }}" class="bg-success text-white font-semibold px-4 py-2 rounded hover:bg-green-600 transition-all shadow-sm mx-2">Export Excel</a>
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="min-w-full border border-gray-300">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border border-gray-300 px-4 py-2">Invoice Number</th>
                            <th class="border border-gray-300 px-4 py-2">Date</th>
                            <th class="border border-gray-300 px-4 py-2">Status</th>
                            <th class="border border-gray-300 px-4 py-2">Metode Pembayaran</th>
                            <th class="border border-gray-300 px-4 py-2">Pengiriman</th>
                            <th class="border border-gray-300 px-4 py-2">Product</th>
                            <th class="border border-gray-300 px-4 py-2">Quantity</th>
                            <th class="border border-gray-300 px-4 py-2">Total Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                        <tr>
                            <td class="border border-gray-300 px-4 py-2">{{ $order->invoice_number }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ $order->created_at->format('d F Y') }}</td>
                            <td class="border border-gray-300 px-4 py-2">
                                @if ($order->status === 'pending')
                                    <span class="badge bg-warning px-2 py-1">Pending</span>
                                @elseif ($order->status === 'settlement')
                                    <span class="badge bg-success px-2 py-1">Success</span>
                                @elseif ($order->status === 'demo_paid')
                                    <span class="badge bg-info px-2 py-1">Berhasil (DEMO)</span>
                                @else
                                    <span class="badge bg-danger px-2 py-1">Expired</span>
                                @endif
                            </td>
                            <td class="border border-gray-300 px-4 py-2">
                                {{ $order->payment_method === 'demo_qr' ? 'QR Demo (simulasi)' : 'Midtrans' }}
                            </td>
                            <td class="border border-gray-300 px-4 py-2">
                                <form method="POST" action="{{ route('admin.orders.updateShipping', $order->id) }}">
                                    @csrf
                                    @method('PUT')
                                    <select name="shipping_status" onchange="this.form.submit()" class="border rounded px-2 py-1 text-sm">
                                        <option value="">-</option>
                                        <option value="dikemas" {{ $order->shipping_status == 'dikemas' ? 'selected' : '' }}>Dikemas</option>
                                        <option value="dikirim" {{ $order->shipping_status == 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                                        <option value="selesai" {{ $order->shipping_status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                    </select>
                                </form>

                                @if ($order->shipping_status === 'dikirim')
                                    <div class="mt-2">
                                        <form id="form-{{ $order->id }}">
                                            @csrf
                                            @method('PUT')
                                            <label for="address-{{ $order->id }}" class="block text-sm font-semibold">Masukkan Lokasi Pengiriman:</label>
                                            <input type="text" id="address-{{ $order->id }}" name="address"
                                                value="{{ old('address', $order->address) }}"
                                                class="border rounded px-2 py-1 text-sm w-full"
                                                placeholder="Contoh: Jalan Merdeka No. 123">
                                            <button type="submit"
                                                class="bg-primary text-white font-semibold px-4 py-2 rounded hover:bg-green-600 transition-all shadow-sm mt-2">
                                                Simpan Lokasi
                                            </button>
                                            <div id="success-msg-{{ $order->id }}" class="text-green-600 text-sm mt-1 hidden">
                                                Lokasi berhasil diperbarui.
                                            </div>
                                            <div class="mt-1 text-sm text-gray-600">Lokasi Saat Ini: <span id="saved-address-{{ $order->id }}">{{ $order->address }}</span></div>
                                        </form>
                                    </div>

                                    <script>
                                        document.getElementById("form-{{ $order->id }}").addEventListener("submit", function(e) {
                                            e.preventDefault();

                                            const address = document.getElementById("address-{{ $order->id }}").value;

                                            fetch("{{ route('admin.orders.updateLocation', $order->id) }}", {
                                                method: "PUT",
                                                headers: {
                                                    "Content-Type": "application/json",
                                                    "X-CSRF-TOKEN": '{{ csrf_token() }}'
                                                },
                                                body: JSON.stringify({ address })
                                            })
                                            .then(res => res.json())
                                            .then(data => {
                                                document.getElementById("success-msg-{{ $order->id }}").classList.remove("hidden");
                                                document.getElementById("saved-address-{{ $order->id }}").textContent = address;
                                                setTimeout(() => {
                                                    document.getElementById("success-msg-{{ $order->id }}").classList.add("hidden");
                                                }, 3000);
                                            })
                                            .catch(err => alert("Terjadi kesalahan saat menyimpan lokasi."));
                                        });
                                    </script>
                                @else
                                    @if ($order->address)
                                        <small class="text-xs text-gray-600">Alamat: {{ $order->address }}</small>
                                    @endif
                                @endif
                            </td>
                            <td class="border border-gray-300 px-4 py-2">{{ $order->catalog->nama }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ $order->quantity }}</td>
                            <td class="border border-gray-300 px-4 py-2">Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $orders->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
