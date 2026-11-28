<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Rincian Pembelian</h2>
    </x-slot>

    <div class="py-5 bg-white">
        <div class="container">
            <div class="border border-success rounded-4 p-4">
                <h3 class="mb-4">Detail Pesanan</h3>

                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <p><strong>Invoice Number:</strong> {{ $order->invoice_number }}</p>
                <p><strong>Nama Produk:</strong> {{ $order->catalog->nama }}</p>
                <p><strong>Jumlah:</strong> {{ $order->quantity }}</p>
                <p><strong>Total Harga:</strong> Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
                <hr class="my-4">

                <h4 class="mb-3">Alamat Pengiriman</h4>
                <p>{{ $order->address ?: 'Alamat pengiriman belum tersedia.' }}</p>
                @if(blank($order->address))
                    <p><a href="{{ route('profile.edit') }}" class="text-success text-decoration-underline">Lengkapi alamat di Profil</a></p>
                @endif

                <div class="text-end">
                    @if($order->status === 'pending' && $snapToken)
                        <button id="pay-button" type="button" class="btn btn-success px-4 py-2 fw-bold">Bayar Sekarang</button>
                    @elseif($order->status === 'pending')
                        <div class="alert alert-warning text-start">
                            {{ $paymentError ?: 'Pembayaran belum dapat diproses. Silakan coba lagi atau hubungi admin.' }}
                        </div>
                    @endif
                    <a href="{{ route('order.index') }}" class="btn btn-outline-secondary px-4 py-2 fw-bold">Daftar Pesanan</a>
                </div>

                @if($order->status === 'settlement' && !$order->rating)
                    <div class="mt-4">
                        <h4 class="mb-3">Berikan Rating dan Review</h4>
                        <form action="{{ route('order.rating', $order->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Rating (1-5)</label>
                                @for($i = 1; $i <= 5; $i++)
                                    <label><input type="radio" name="rating" value="{{ $i }}" required> {{ $i }} ⭐</label>
                                @endfor
                            </div>
                            <div class="mb-3">
                                <label for="review" class="form-label">Review</label>
                                <textarea class="form-control" id="review" name="review" rows="3" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-success">Kirim Rating</button>
                        </form>
                    </div>
                @elseif($order->rating)
                    <div class="mt-4">
                        <h4>Rating Anda</h4>
                        <p>{{ $order->rating }} / 5 ⭐</p>
                        <p><strong>Review:</strong> {{ $order->review }}</p>
                    </div>
                @endif
                @if(session('success'))
                    <div class="alert alert-success mt-4">{{ session('success') }}</div>
                @endif
            </div>
        </div>
    </div>

    @if($order->status === 'pending' && $snapToken)
        <script src="{{ config('services.midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
                data-client-key="{{ config('services.midtrans.client_key') }}"></script>
        <script>
            const payButton = document.getElementById('pay-button');
            payButton?.addEventListener('click', function () {
                if (!window.snap) {
                    alert('Layanan pembayaran belum dapat dimuat. Silakan coba lagi.');
                    return;
                }

                const detailUrl = @js(route('order.detail', $order->id));
                window.snap.pay(@js($snapToken), {
                    onSuccess: function () {
                        alert('Transaksi diterima. Status pembayaran akan diverifikasi oleh server.');
                        window.location.href = detailUrl;
                    },
                    onPending: function () {
                        window.location.href = detailUrl;
                    },
                    onError: function () {
                        alert('Pembayaran gagal. Silakan coba lagi.');
                    },
                    onClose: function () {
                        // Keep the pending order so it can be paid later.
                    }
                });
            });
        </script>
    @endif
</x-app-layout>
