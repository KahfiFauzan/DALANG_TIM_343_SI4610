<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Rincian Pembelian') }}
        </h2>
    </x-slot>

    <div class="py-5 bg-white">
        <div class="container">
            <div class="border border-success rounded-4 p-4">
                <h3 class="mb-4">Detail Pesanan</h3>

                <p><strong>Invoice Number:</strong> {{ $order->invoice_number }}</p>
                <p><strong>Nama Produk:</strong> {{ $order->catalog->nama }}</p>
                <p><strong>Jumlah:</strong> {{ $order->quantity }}</p>
                <p><strong>Total Harga:</strong> Rp. {{ number_format($order->total_price, 0, ',', '.') }}</p>
                <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>

                <hr class="my-4">

                <h4 class="mb-3">Alamat Pengiriman</h4>
                <p>
                    @if($order->address)
                        {{ $order->address }}
                    @else
                        Alamat pengiriman belum tersedia.
                    @endif
                </p>
    
                <div class="text-end">
                    @if($order->status === 'pending')
                        <button id="pay-button" class="btn btn-success px-4 py-2 fw-bold">Bayar Sekarang</button>
                    @else
                        <button type="button" class="btn btn-outline-secondary px-4 py-2 fw-bold" onclick="location.href='{{ route('order.index') }}'">Kembali</button>
                    @endif
                </div>

                @if($order->status === 'settlement' && !$order->rating)
                    <div class="mt-4">
                        <h4 class="mb-3">Berikan Rating dan Review</h4>
                        <form action="{{ route('order.rating', $order->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Rating (1-5)</label>
                                <div class="rating-stars mb-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        <input type="radio" name="rating" value="{{ $i }}" id="star{{ $i }}" required>
                                        <label for="star{{ $i }}">⭐</label>
                                    @endfor
                                </div>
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
                        <h4 class="mb-3">Rating Anda</h4>
                        <div class="d-flex align-items-center mb-2">
                            @for($i = 1; $i <= $order->rating; $i++)
                                <span class="text-warning">⭐</span>
                            @endfor
                        </div>
                        <p><strong>Review:</strong> {{ $order->review }}</p>
                        
                        @if(session('success'))
                            <div class="alert alert-success text-center mt-4">
                                <h4 class="alert-heading">Terima Kasih! 🎉</h4>
                                <p>Rating dan review Anda telah berhasil disimpan.</p>
                                <hr>
                                <p class="mb-0">Terima kasih telah berbelanja di toko kami.</p>
                                <div class="mt-3">
                                    <a href="{{ route('user.catalog') }}" class="btn btn-success">Kembali Berbelanja</a>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
    <script>
        const payButton = document.getElementById('pay-button');
        payButton.addEventListener('click', function () {
            snap.pay('{{ $snapToken }}', {
                onSuccess: function(result){
                    alert('Pembayaran berhasil!');
                    window.location.href = '/user/dashboard';
                },
                onPending: function(result){
                    alert('Pembayaran tertunda.');
                    window.location.href = '/user/dashboard';
                },
                onError: function(result){
                    alert('Pembayaran gagal.');
                },
                onClose: function(){
                    alert('Anda menutup popup pembayaran tanpa menyelesaikan pembayaran.');
                }
            });
        });
    </script>
</x-app-layout>
