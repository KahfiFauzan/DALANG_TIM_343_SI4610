<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-bold text-success">🛒 Keranjang Saya</h2>
    </x-slot>

    <div class="py-5 bg-white">
        <div class="container">

            {{-- Alert --}}
            @if (session('success'))
                <div class="alert alert-success mb-4">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Tombol Kembali --}}
            <div class="mb-4">
                <a href="{{ url('/catalog') }}" class="btn btn-outline-success">
                    ← Kembali ke Pemesanan
                </a>
            </div>

            @php $totalHarga = 0; @endphp

            @forelse($cartItems as $item)
                @php
                    $subtotal = $item->catalog->harga * $item->jumlah;
                    $totalHarga += $subtotal;
                @endphp

                <div class="card mb-4 shadow-sm border-0">
                    <div class="card-body d-flex flex-column flex-md-row align-items-start align-items-md-center gap-4">

                        {{-- Gambar --}}
                        <div style="width: 120px; height: 120px; overflow: hidden; border-radius: 0.75rem;">
                            <img src="{{ asset('storage/catalogs/' . $item->catalog->gambar) }}"
                                 alt="{{ $item->catalog->nama }}"
                                 class="img-fluid h-100 w-100 object-fit-cover rounded">
                        </div>

                        {{-- Detail Produk --}}
                        <div class="flex-grow-1">
                            <h5 class="mb-3">{{ $item->catalog->nama }}</h5>
                            <div class="small">
                                <div class="d-flex mb-1">
                                    <div class="me-2 text-muted" style="width: 70px;">Harga</div>
                                    <div class="text-muted" style="width: 20px;">Rp</div>
                                    <div class="text-dark">{{ number_format($item->catalog->harga, 0, ',', '.') }}</div>
                                </div>
                                <div class="d-flex mb-1">
                                    <div class="me-2 text-muted" style="width: 70px;">Jumlah</div>
                                    <div class="text-dark">{{ $item->jumlah }}</div>
                                </div>
                                <div class="d-flex fw-semibold">
                                    <div class="me-2 text-success" style="width: 70px;">Subtotal</div>
                                    <div class="text-success" style="width: 20px;">Rp</div>
                                    <div class="text-success">{{ number_format($subtotal, 0, ',', '.') }}</div>
                                </div>
                            </div>
                        </div>

                        {{-- Aksi --}}
                        <div class="d-flex flex-column align-items-md-end gap-2 w-100 w-md-auto">

                            {{-- Update Jumlah --}}
                            <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-flex align-items-center">
                                @csrf
                                @method('PUT')
                                <input type="number" name="jumlah" value="{{ $item->jumlah }}" min="1"
                                    class="form-control form-control-sm me-2" style="width: 60px;">
                                <button type="submit" class="btn btn-sm btn-outline-success">Update</button>
                            </form>


                            {{-- Tombol Beli & Hapus --}}
                            <div class="d-flex gap-2">
                                {{-- Tombol Beli Sekarang (POST ke /order/store) --}}
                                <form action="{{ url('/order/store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="catalog_id" value="{{ $item->catalog->id }}">
                                    <input type="hidden" name="jumlah" value="{{ $item->jumlah }}">
                                    <button type="submit" class="btn btn-sm btn-success">
                                        🛒 Beli Sekarang
                                    </button>
                                </form>

                                {{-- Hapus dari Keranjang --}}

                                <form action="{{ route('cart.destroy', $item->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">🗑️</button>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>
            @empty
                <div class="alert alert-info text-center">
                    Keranjang kamu kosong 😢 Yuk, pilih produk dulu!
                </div>
            @endforelse

            {{-- Total Semua --}}
            @if(count($cartItems))
                <div class="text-end mt-4">
                    <h5>Total Belanja: 
                        <span class="text-success">Rp {{ number_format($totalHarga, 0, ',', '.') }}</span>
                    </h5>

                </div>
            @endif

        </div>
    </div>
</x-app-layout>
