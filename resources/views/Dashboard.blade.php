<x-app-layout>
    {{-- Load AOS CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />

    <!-- Hero Section -->
    <div class="position-relative text-center text-white mb-5"
         style="background-image: url('{{ asset('image/h1.jpg') }}'); background-size: cover; background-position: center; height: 300px;"
         data-aos="zoom-in-up" data-aos-duration="1000">
        <div class="position-absolute top-50 start-50 translate-middle"
             style="background-color: rgba(0, 0, 0, 0.5); padding: 25px; border-radius: 15px;"
             data-aos="fade-up" data-aos-delay="200">
            <h1 class="fw-bold" style="font-size: 2.2rem;">Selamat Datang di WEBSITE DALANG!</h1>
            <p class="mt-2 fw-semibold" style="font-size: 1.2rem;">#BanggaPakaiBarangDaurUlang</p>
        </div>
    </div>

    <style>
        /* Semua styling seperti yang kamu kirim */
        .jenis-sampah {
            background-color: #299E63;
            padding: 40px 20px 60px 20px;
            border-radius: 12px 12px 0 0;
            color: white;
            max-width: 1100px;
            margin: 0 auto 40px auto;
            text-align: center;
        }
        .jenis-sampah .jenis-list {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 30px;
            margin-top: 30px;
            flex-wrap: nowrap;
            overflow-x: auto;
            padding: 10px 0;
        }
        .jenis-sampah .jenis-item {
            flex: 0 0 200px;
            height: 150px;
            background: #fff;
            border: 2px solid #ddd;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            text-align: center;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            transition: all 0.3s ease;
            transform: translateY(0);
            cursor: default;
            color: #333;
        }
        .jenis-sampah .jenis-item:hover {
            border: 2px solid #fff;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            transform: translateY(-5px);
        }
        .jenis-sampah .jenis-item img {
            width: 50px;
            height: 50px;
            object-fit: contain;
            margin-bottom: 10px;
        }
        .produk-section {
            background-color: #ffffff;
            padding: 60px 20px;
            text-align: center;
            max-width: 1100px;
            margin: 0 auto;
            border-radius: 0 0 12px 12px;
        }
        .produk-title {
            font-size: 2.8rem;
            font-weight: 700;
            margin-bottom: 8px;
            color: #299E63;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .produk-subtitle {
            font-size: 1.25rem;
            color: #555;
            margin-bottom: 40px;
            font-weight: 500;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .produk-list {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
        }
        .produk-card {
            background-color: #f9f9f9;
            border-radius: 16px;
            box-shadow: 0 6px 15px rgba(41, 158, 99, 0.15);
            padding: 20px;
            width: 240px;
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
        .produk-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 25px rgba(41, 158, 99, 0.3);
        }
        .produk-card img {
            width: 150px;
            height: 150px;
            object-fit: contain;
            margin-bottom: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            background-color: white;
            padding: 10px;
        }
        .produk-card h3 {
            font-size: 1.4rem;
            color: #299E63;
            margin-bottom: 8px;
            font-weight: 700;
        }
        .produk-card p {
            font-size: 1.1rem;
            color: #444;
            font-weight: 600;
            margin: 0;
        }
        .lihat-barang-lainnya-wrapper {
            margin-top: 50px;
        }
        .btn-barang-lainnya {
            display: inline-block;
            background-color: #299E63;
            color: white;
            font-weight: 600;
            padding: 14px 36px;
            border-radius: 30px;
            text-decoration: none;
            font-size: 1.1rem;
            box-shadow: 0 5px 15px rgba(41, 158, 99, 0.3);
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }
        .btn-barang-lainnya:hover {
            background-color: #237746;
            box-shadow: 0 8px 25px rgba(35, 119, 70, 0.5);
        }
        @media (max-width: 768px) {
            .jenis-sampah .jenis-list,
            .produk-list {
                flex-direction: column;
                align-items: center;
                gap: 25px;
            }
            .produk-card {
                width: 90%;
                max-width: 320px;
            }
        }
    </style>

    <!-- Section produk dengan animasi berbeda -->
    <section class="produk-section" data-aos="fade-up" data-aos-delay="100">
        <!-- Jenis Sampah -->
        <div class="jenis-sampah" data-aos="flip-left" data-aos-delay="200">
            <h2 style="font-size: 30px; font-weight: bold; color: #fff;">Jenis Sampah</h2>
            <p style="font-size: 18px; color: #fff; margin-bottom: 40px;">Kategori sampah yang dapat didaur ulang</p>
            <div class="jenis-list">
                <div class="jenis-item" data-aos="fade-in" data-aos-delay="300">
                    <img src="{{ asset('image/sampah/kertas.png') }}" alt="Kertas">
                    <h3>Kertas</h3>
                </div>
                <div class="jenis-item" data-aos="fade-in" data-aos-delay="400">
                    <img src="{{ asset('image/sampah/botol.png') }}" alt="Plastik">
                    <h3>Plastik</h3>
                </div>
                <div class="jenis-item" data-aos="fade-in" data-aos-delay="500">
                    <img src="{{ asset('image/sampah/alumunium.png') }}" alt="Alumunium">
                    <h3>Alumunium</h3>
                </div>
                <div class="jenis-item" data-aos="fade-in" data-aos-delay="600">
                    <img src="{{ asset('image/sampah/besi.png') }}" alt="Besi dan Logam">
                    <h3>Besi dan Logam</h3>
                </div>
            </div>
        </div>

        <!-- Produk diambil dari katalog, bukan kartu demo -->
        <div class="produk-container" data-aos="zoom-in-up" data-aos-delay="700">
            <h2 style="font-size: 30px; font-weight: bold; color: #299E63;">Produk Kami</h2>
            <p class="produk-subtitle">Barang daur ulang yang tersedia untuk dibeli</p>
            <div class="produk-list">
                @forelse ($catalogs as $catalog)
                    <div class="produk-card" data-aos="fade-up">
                        @if($catalog->gambar)
                            <img src="{{ asset('storage/catalogs/' . $catalog->gambar) }}"
                                 alt="{{ $catalog->nama }}" loading="lazy">
                        @else
                            <div class="d-flex align-items-center justify-content-center bg-white rounded mb-3"
                                 style="width: 150px; height: 150px; color: #6b7280;">Belum ada foto</div>
                        @endif
                        <h3>{{ $catalog->nama }}</h3>
                        <p>Rp {{ number_format($catalog->harga, 0, ',', '.') }}</p>
                        <a href="{{ route('order.create', $catalog) }}"
                           class="btn btn-success mt-3 rounded-pill px-4">🛒 Beli Sekarang</a>
                    </div>
                @empty
                    <div class="text-center text-muted py-4">
                        <p>Produk belum tersedia. Silakan kembali setelah admin menambah barang.</p>
                    </div>
                @endforelse
            </div>

            <div class="lihat-barang-lainnya-wrapper" data-aos="fade-up" data-aos-delay="1100">
                <a href="{{ route('user.catalog') }}" class="btn-barang-lainnya">
                    <i class="fas fa-shopping-cart"></i> Lihat Semua Barang
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer style="background-color: #299E63; color: white; padding: 40px 20px; text-align: center; font-family: 'Arial', sans-serif; margin-top: 60px;">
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

    {{-- Load AOS JS --}}
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true,
            duration: 800,
            delay: 100,
        });
    </script>
</x-app-layout>
