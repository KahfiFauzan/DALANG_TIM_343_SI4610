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
                @if($order->status === 'demo_paid')
                    <div class="alert alert-success">
                        <strong>Pembayaran Berhasil (DEMO)</strong> — Tidak ada uang yang dipindahkan.
                    </div>
                @else
                    <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
                @endif
                @if($order->payment_method === 'demo_qr')
                    <p class="text-primary fw-semibold">Metode: QR Demo (bukan QRIS resmi)</p>
                @endif
                <hr class="my-4">

                <h4 class="mb-3">Alamat Pengiriman</h4>
                <p>{{ $order->address ?: 'Alamat pengiriman belum tersedia.' }}</p>
                @if(blank($order->address))
                    <p><a href="{{ route('profile.edit') }}" class="text-success text-decoration-underline">Lengkapi alamat di Profil</a></p>
                @endif

                <div class="text-end">
                    @if($order->status === 'pending' && $order->payment_method === 'demo_qr' && $demoQrUrl)
                        <div class="alert alert-info text-center">
                            <h4>QR DEMO — bisa scan dengan kamera HP</h4>
                            <p>QR ini bukan QRIS untuk transfer uang asli. Scan untuk membuka halaman simulasi pembayaran DALANG.</p>
                            <div id="demo-qr-code" class="d-inline-flex bg-white p-3 rounded shadow-sm"></div>
                            <p id="demo-qr-error" class="text-danger mt-2 d-none">QR belum termuat. Gunakan tautan langsung di bawah.</p>
                            <p class="small mt-3">Menunggu konfirmasi dari HP... halaman akan berubah otomatis saat simulasi berhasil.</p>
                            <a href="{{ $demoQrUrl }}" target="_blank" rel="noopener noreferrer" class="text-success text-decoration-underline">Buka halaman pembayaran demo</a>
                            <p class="small text-muted mt-2">QR berlaku satu jam. Agar bisa dipindai HP, gunakan APP_URL yang dapat dijangkau melalui Wi-Fi atau HTTPS publik.</p>
                        </div>
                    @elseif($order->status === 'pending' && $snapToken)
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

@if($order->status === 'pending' && $order->payment_method === 'demo_qr' && $demoQrUrl)
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const target = document.getElementById('demo-qr-code');
            if (target && window.QRCode) {
                new QRCode(target, { text: @js($demoQrUrl), width: 220, height: 220, correctLevel: QRCode.CorrectLevel.H });
            } else {
                document.getElementById('demo-qr-error')?.classList.remove('d-none');
            }

            const poller = window.setInterval(async function () {
                try {
                    const response = await fetch(@js($demoStatusUrl), {
                        headers: { 'Accept': 'application/json' },
                        credentials: 'same-origin',
                        cache: 'no-store'
                    });
                    if (!response.ok) return;
                    const state = await response.json();
                    if (state.status === 'demo_paid') {
                        window.clearInterval(poller);
                        window.location.reload();
                    }
                } catch (_) {
                    // Ignore temporary connection failures.
                }
            }, 3500);
        });
    </script>
@endif
