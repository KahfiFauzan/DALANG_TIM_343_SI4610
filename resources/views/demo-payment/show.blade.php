<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>DALANG - Scan QR Demo</title>
    <style>
        * { box-sizing: border-box; }
        body { min-height: 100vh; display: grid; place-items: center; padding: 18px; margin: 0; background: #eff8f0; font-family: system-ui, sans-serif; color: #173d2d; }
        .card { width: min(100%,420px); background: white; border-radius: 18px; padding: 28px; box-shadow: 0 14px 42px rgba(13,74,35,.12); }
        h1 { margin: 0 0 5px; color: #17804f; }
        .note { color: #627269; font-size: 14px; line-height: 1.6; overflow-wrap: anywhere; }
        .alert { background: #fff2cf; color: #795310; font-weight: bold; padding: 14px; border-radius: 10px; margin: 20px 0; }
        .price { font-size: 32px; font-weight: 800; margin: 15px 0; }
        .btn { background: #218f51; color: white; border: none; width: 100%; padding: 15px; border-radius: 10px; font-weight: 700; font-size: 16px; }
        .success { background: #dff6e7; padding: 15px; color: #176d3e; border-radius: 10px; font-weight: 700; margin: 18px 0; }
    </style>
</head>
<body>
    <main class="card">
        <h1>DALANG</h1>
        <p class="note">Halaman pembayaran QR Demo</p>
        <div class="alert">DEMO / SIMULASI — Bukan QRIS resmi, tidak ada uang yang ditransfer.</div>
        <div class="note">Invoice: {{ $order->invoice_number }}</div>
        <div class="note">Produk: {{ $order->catalog->nama }} ({{ $order->quantity }} item)</div>
        <div class="price">Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>

        @if($order->status === 'demo_paid')
            <div class="success" role="status">Pembayaran Berhasil (DEMO)</div>
            <p class="note">Status pesanan di laptop akan diperbarui otomatis.</p>
        @else
            <p class="note">Tekan konfirmasi untuk menguji alur pembayaran. Tidak perlu PIN, kartu, maupun transfer bank.</p>
            <form method="POST" action="{{ $submitPath }}">
                @csrf
                <button class="btn" type="submit">Konfirmasi Pembayaran Simulasi</button>
            </form>
        @endif
        @if(session('status'))
            <p class="success" role="status">{{ session('status') }}</p>
        @endif
        <p class="note">Halaman ini hanya untuk pengujian; bukan bukti transfer atau pembayaran uang asli.</p>
    </main>
</body>
</html>
