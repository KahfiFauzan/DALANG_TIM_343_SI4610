<x-app-layout>
    <x-slot name="header">
        <!-- Link AOS CSS -->
        <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

        <div class="d-flex justify-content-between align-items-center" data-aos="fade-down">
            <h2 class="fw-bold text-success m-0" style="font-size: 2rem;">
                {{ __('Pesan Barang') }}
            </h2>
            <a href="{{ route('user.catalog') }}" class="btn btn-success btn-sm px-3 py-1" style="font-size: 0.9rem;">
                ← Kembali ke Katalog
            </a>
        </div>
    </x-slot>

    <div class="py-5 bg-white">
        <div class="container">
            <div class="border border-success rounded-4 p-4 row align-items-start gx-5">

                {{-- Gambar Produk --}}
                <div class="col-md-6 d-flex justify-content-center mb-4 mb-md-0" data-aos="fade-right">
                    <div class="border border-success rounded overflow-hidden"
                        style="width: 100%; max-width: 500px; height: 500px;">
                        <img 
                            src="{{ asset('storage/catalogs/' . $catalog->gambar) }}" 
                            alt="{{ $catalog->nama }}" 
                            class="w-100 h-100 object-fit-cover"
                        />
                    </div>
                </div>

                {{-- Detail Produk --}}
                <div class="col-md-6 d-flex flex-column justify-content-between" style="color: #22543D;" data-aos="fade-left">
                    <div>
                        <h3 class="fs-2 fw-bold mb-3">{{ $catalog->nama }}</h3>

                        <p class="mb-4 text-justify" style="font-size: 15px; line-height: 1.7;">
                            {{ $catalog->deskripsi }}                
                        </p>

                        <p class="fw-semibold fs-5 mb-3">Harga : Rp. {{ number_format($catalog->harga, 0, ',', '.') }}</p>

                        {{-- Favorit & Keranjang --}}
                        <div class="mb-4">
                            <form action="{{ route('fav.store') }}" method="POST" class="d-flex align-items-center">
                                @csrf
                                <input type="hidden" name="catalog_id" value="{{ $catalog->id }}">
                                <span class="me-2">💚</span>
                                <button type="submit" class="btn btn-link p-0 text-success text-decoration-none" style="font-size: 1rem;">
                                    Favorit
                                </button>
                            </form>
                            <form action="{{ route('cart.store') }}" method="POST" class="d-flex align-items-center">
                                @csrf
                                <input type="hidden" name="catalog_id" value="{{ $catalog->id }}">
                                <input type="hidden" name="jumlah" value="1">
                                <span class="me-2">🛒</span>
                                <button type="submit" class="btn btn-link p-0 text-success text-decoration-none" style="font-size: 1rem;">
                                    Masukkan ke Keranjang
                                </button>
                            </form>
                        </div>
                    </div>

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    @php
                        $shippingProfile = auth()->user()->userAddress;
                        $hasShippingAddress = $shippingProfile
                            && filled($shippingProfile->address)
                            && filled($shippingProfile->city)
                            && filled($shippingProfile->province);
                    @endphp

                    @unless($hasShippingAddress)
                        <div class="alert alert-warning" role="alert">
                            Alamat pengiriman belum lengkap. Isi alamat, kota, dan provinsi di
                            <a class="alert-link" href="{{ route('profile.edit') }}">Profil</a> sebelum checkout.
                        </div>
                    @endunless

                    {{-- Form Pemesanan --}}
                    <form action="{{ route('order.store') }}" method="POST" class="mt-1">
                        @csrf
                        <input type="hidden" name="catalog_id" value="{{ $catalog->id }}">

                        <div class="mb-3">
                            <label for="jumlah" class="form-label fw-semibold small">Jumlah</label>
                            <input type="number" name="jumlah" id="jumlah" min="1" max="1000" value="{{ old('jumlah', 1) }}"
                                class="form-control text-center border border-success rounded"
                                style="width: 100px; border-width: 1px;">
                        </div>

                        <button type="submit"
                            class="btn btn-success fw-bold px-4 py-2"
                            style="border: none;"
                            @disabled(!$hasShippingAddress)>
                            Beli Sekarang
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer style="background-color: #299E63; color: white; padding: 40px 20px; text-align: center; font-family: 'Arial', sans-serif; margin-top: 60px;" data-aos="fade-up">
        <div style="max-width: 1100px; margin: 0 auto;">
            <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 30px;">
                <div style="flex: 1; min-width: 250px; text-align: left;">
                    <h3 style="font-size: 22px; font-weight: bold; margin-bottom: 10px;">Bank Sampah Induk Kota Bandung</h3>
                    <p style="font-size: 16px;">Menginspirasi masyarakat Bandung untuk hidup lebih hijau melalui daur ulang dan pemanfaatan limbah.</p>
                </div>
                <div style="flex: 1; min-width: 200px;">
                    <h4 style="font-size: 18px; font-weight: bold;">Hubungi Kami</h4>
                    <p style="font-size: 16px; margin-top: 10px;">
                        Jl. Cicukang No.60, Bandung<br>
                        Telp: (022) 1234567<br>
                        Email: info@banksampahbdg.com
                    </p>
                </div>
            </div>
            <hr style="margin: 30px 0; border-color: rgba(255, 255, 255, 0.3);">
            <p style="font-size: 14px;">&copy; {{ date('Y') }} Bank Sampah Induk Kota Bandung. All rights reserved.</p>
        </div>
    </footer>

    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000, // durasi animasi dalam ms
            once: true,     // animasi hanya sekali saat scroll
        });
    </script>

</x-app-layout>
