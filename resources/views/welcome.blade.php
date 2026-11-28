@extends('layouts.front')

@section('meta')
    <meta name='description' content="Kampanye gaya hidup bijak menggunakan barang daur ulang dari Bank Sampah Induk Kota Bandung">
@endsection

@section('title')
    <title>Home Page</title>
@endsection

@section('style')
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        .campaign-container {
            background-color: #299E63;
            padding: 60px 20px;
            color: white;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            font-family: 'Arial', sans-serif;
        }

        .campaign-content {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 60px;
            max-width: 1100px;
            width: 100%;
        }

        .text-side, .image-side {
            flex: 1;
            min-width: 300px;
            text-align: center;
        }

        .text-wrapper {
            display: flex;
            align-items: center;
            gap: 20px;
            justify-content: center;
        }

        .text-wrapper img {
            width: 150px;
            box-shadow: 0 0 30px rgba(255, 255, 255, 0.6);
            border-radius: 50%;
        }

        .text-content h2 {
            font-size: 26px;
            font-weight: bold;
            margin: 0 0 10px 0;
        }

        .text-content p {
            font-size: 18px;
            margin: 0;
        }

        .image-side img {
            width: 550px;
            max-width: 100%;
            border-radius: 15px;
            margin-top: -30px;
        }

        .marquee-wrapper {
            overflow: hidden;
            white-space: nowrap;
            width: 100%;
            position: relative;
            margin-top: -50px;
            background-color: #299E63;
            padding: 5px 0;
        }

        .marquee-text {
            display: inline-block;
            padding-left: 100%;
            animation: marquee 15s linear infinite;
            font-weight: bold;
            color: #d1f0e0;
            font-size: 22px;
            letter-spacing: 1.5px;
        }

        @keyframes marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-100%); }
        }

        .title-bank {
            font-size: 30px; 
            color: #299E63;
            margin-top: -30px;
            margin-bottom: 20px; 
        }

        .mission-section {
            background-color: #f4f4f4;
            padding: 60px 20px;
            color: #333;
            margin-top: 40px;
            border-radius: 10px;
            max-width: 1100px;
            margin-left: auto;
            margin-right: auto;
        }

        .mission-content {
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
            align-items: center;
            justify-content: center;
        }

        .mission-image, .mission-text {
            flex: 1;
            min-width: 300px;
            text-align: center;
        }

        .mission-image img {
            width: 100%;
            max-width: 500px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .mission-text h3 {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .mission-text h3 span {
            color: #299E63;
        }

        .mission-text p {
            font-size: 18px;
            margin-bottom: 20px;
        }

        .mission-text a {
            font-size: 18px;
            color: #299E63;
            text-decoration: none;
            font-weight: bold;
            border: 2px solid #299E63;
            padding: 10px 20px;
            border-radius: 5px;
            display: inline-block;
        }

        .mission-text a:hover {
            background-color: #299E63;
            color: white;
        }

        .produk-section {
            background-color: #ffffff;
            padding: 60px 20px;
            text-align: center;
            max-width: 1100px;
            margin: 0 auto;
            position: relative;
        }

        .produk-title {
            font-size: 30px;
            font-weight: bold;
            color: #299E63;
        }

        .produk-subtitle {
            font-size: 18px;
            color: #666;
            margin-bottom: 40px;
        }

        .produk-list {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            justify-content: center;
        }

        .produk-card {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 12px;
            padding: 20px;
            width: 250px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
        }

        .produk-card:hover {
            transform: translateY(-5px);
        }

        .produk-card img {
            width: 100%;
            max-height: 180px;
            object-fit: contain;
            margin-bottom: 15px;
        }

        .produk-card h3 {
            font-size: 18px;
            font-weight: bold;
            margin: 0 0 5px;
            color: #299E63;
        }

        .produk-card p {
            font-size: 16px;
            color: #333;
        }

        .lihat-barang-lainnya-wrapper {
            text-align: right;
            margin-top: 50px;
        }

        .btn-barang-lainnya {
            text-align: right;
            margin-top: 50px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background-color: transparent;
            color: #299E63;
            font-size: 18px;
            font-weight: bold;
            text-decoration: none;
            border: none;
            transition: all 0.3s ease;
            font-size: 20px;
        }


        .btn-barang-lainnya:hover {
            color: #247e52;
            transform: scale(1.05);
        }

        @media (max-width: 768px) {
            .text-wrapper,
            .mission-content,
            .produk-list {
                flex-direction: column;
                align-items: center;
            }

            .lihat-barang-lainnya-wrapper {
                text-align: center;
            }
        }
    </style>
@endsection

@section('content')
    <div class="campaign-container">
        <div class="campaign-content">
            <div class="text-side">
                <div class="text-wrapper">
                    <img src="{{ asset('image/sdgs.png') }}" alt="SDGs Logo">
                    <div class="text-content">
                        <h2>Gaya Hidup Bijak, Pakai<br>Barang Daur Ulang!</h2>
                        <p><strong>#Mulai Dari Sekarang</strong></p>
                    </div>
                </div>
            </div>
            <div class="image-side">
                <img src="{{ asset('image/sendok.png') }}" alt="Sendok">
            </div>
        </div>

        <div class="marquee-wrapper">
            <div class="marquee-text">
                Bank Sampah Induk Kota Bandung &nbsp;&nbsp;&nbsp; Bank Sampah Induk Kota Bandung &nbsp;&nbsp;&nbsp; Bank Sampah Induk Kota Bandung
            </div>
        </div>
    </div>

    <!-- Section Misi -->
    <section class="mission-section">
        <div class="mission-content">
            <div class="mission-image" data-aos="fade-right">
                <h1 class="title-bank">Bank Sampah Induk Kota Bandung</h1>
                <img src="{{ asset('image/bsmp.png') }}" alt="Banner Bank Sampah Induk Kota Bandung">
            </div>
            <div class="mission-text" data-aos="fade-left">
                <h3>Misi <span>Dalang</span> Menjadikan Barang Daur Ulang Pilihan Semua Orang</h3>
                <p>Website Dalang (Daur ulang) dirancang untuk memudahkan <strong>bank sampah induk kota Bandung</strong>
                    untuk <strong>menjual produk</strong> daur ulang dan <strong>meningkatkan kesadaran</strong>
                    penggunaan barang daur ulang.</p>
                <a href="#">Semua Tentang Kami ada disini</a>
            </div>
        </div>
    </section>

    <!-- Produk diambil dari database, bukan gambar atau harga contoh -->
    <section class="produk-section" data-aos="fade-up" data-aos-delay="100">
        <div class="produk-container">
            <h2 class="produk-title">Produk Kami</h2>
            <p class="produk-subtitle">Barang daur ulang yang tersedia di katalog DALANG</p>

            <div class="produk-list">
                @forelse ($catalogs as $catalog)
                    <div class="produk-card">
                        @if($catalog->gambar)
                            <img src="{{ asset('storage/catalogs/' . $catalog->gambar) }}"
                                 alt="{{ $catalog->nama }}"
                                 loading="lazy">
                        @else
                            <div class="d-flex align-items-center justify-content-center mb-3 bg-light rounded"
                                 style="height: 170px; width: 100%; color: #6b7280;">Foto produk belum tersedia</div>
                        @endif
                        <h3>{{ $catalog->nama }}</h3>
                        <p>Rp {{ number_format($catalog->harga, 0, ',', '.') }}</p>

                        @guest
                            <a class="btn btn-success mt-3" href="{{ route('login') }}">Login untuk Membeli</a>
                        @else
                            @if(auth()->user()->usertype === 'admin')
                                <a class="btn btn-success mt-3" href="{{ route('admin.inputcatalog.edit', $catalog) }}">Kelola Produk</a>
                            @else
                                <a class="btn btn-success mt-3" href="{{ route('order.create', $catalog) }}">🛒 Beli Sekarang</a>
                            @endif
                        @endguest
                    </div>
                @empty
                    <div class="text-center text-muted py-4">
                        <p>Belum ada produk di katalog. Produk akan tampil setelah admin menambahkannya.</p>
                        @auth
                            @if(auth()->user()->usertype === 'admin')
                                <a href="{{ route('admin.inputcatalog.create') }}" class="btn btn-success mt-2">+ Tambah Barang</a>
                            @endif
                        @endauth
                    </div>
                @endforelse
            </div>

            <div class="lihat-barang-lainnya-wrapper">
                @guest
                    <a href="{{ route('login') }}" class="btn-barang-lainnya">
                        <i class="fas fa-shopping-cart"></i> Login untuk Lihat Katalog
                    </a>
                @else
                    @if(auth()->user()->usertype === 'admin')
                        <a href="{{ route('admin.inputcatalog') }}" class="btn-barang-lainnya">Kelola Seluruh Produk</a>
                    @else
                        <a href="{{ route('user.catalog') }}" class="btn-barang-lainnya">
                            <i class="fas fa-shopping-cart"></i> Lihat Semua Barang
                        </a>
                    @endif
                @endguest
            </div>
        </div>
    </section>

   <!-- Section Jenis Sampah Inline dengan Background Hijau -->
    <section style="padding: 60px 20px; text-align: center; max-width: 100%; background-color: #299E63;" data-aos="fade-up">
        <div style="max-width: 1100px; margin: 0 auto;">
            <h2 style="font-size: 30px; font-weight: bold; color: #fff;">Jenis Sampah</h2>
            <p style="font-size: 18px; color: #fff; margin-bottom: 40px;">Kategori sampah yang dapat didaur ulang</p>

            <div style="display: flex; justify-content: center; align-items: center; gap: 30px; margin-top: 30px; flex-wrap: nowrap; overflow-x: auto; padding: 10px 0;">
                <div style="flex: 0 0 200px; height: 150px; background: #fff; border: 2px solid #ddd; border-radius: 12px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2); text-align: center; padding: 20px; display: flex; flex-direction: column; justify-content: center; align-items: center; transition: all 0.3s ease; transform: translateY(0);" 
                    onmouseover="this.style.border='2px solid #fff'; this.style.boxShadow='0 4px 20px rgba(0, 0, 0, 0.3)'; this.style.transform='translateY(-5px)';" 
                    onmouseout="this.style.border='2px solid #ddd'; this.style.boxShadow='0 4px 12px rgba(0, 0, 0, 0.2)'; this.style.transform='translateY(0)';">
                    <img src="{{ asset('image/sampah/kertas.png') }}" alt="Kertas" style="width: 50px; height: 50px; object-fit: contain; margin-bottom: 10px;">
                    <h3 style="font-size: 16px; font-weight: bold; color: #333;">Kertas</h3>
                </div>
                <div style="flex: 0 0 200px; height: 150px; background: #fff; border: 2px solid #ddd; border-radius: 12px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2); text-align: center; padding: 20px; display: flex; flex-direction: column; justify-content: center; align-items: center; transition: all 0.3s ease; transform: translateY(0);" 
                    onmouseover="this.style.border='2px solid #fff'; this.style.boxShadow='0 4px 20px rgba(0, 0, 0, 0.3)'; this.style.transform='translateY(-5px)';" 
                    onmouseout="this.style.border='2px solid #ddd'; this.style.boxShadow='0 4px 12px rgba(0, 0, 0, 0.2)'; this.style.transform='translateY(0)';">
                    <img src="{{ asset('image/sampah/botol.png') }}" alt="Plastik" style="width: 50px; height: 50px; object-fit: contain; margin-bottom: 10px;">
                    <h3 style="font-size: 16px; font-weight: bold; color: #333;">Plastik</h3>
                </div>
                <div style="flex: 0 0 200px; height: 150px; background: #fff; border: 2px solid #ddd; border-radius: 12px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2); text-align: center; padding: 20px; display: flex; flex-direction: column; justify-content: center; align-items: center; transition: all 0.3s ease; transform: translateY(0);" 
                    onmouseover="this.style.border='2px solid #fff'; this.style.boxShadow='0 4px 20px rgba(0, 0, 0, 0.3)'; this.style.transform='translateY(-5px)';" 
                    onmouseout="this.style.border='2px solid #ddd'; this.style.boxShadow='0 4px 12px rgba(0, 0, 0, 0.2)'; this.style.transform='translateY(0)';">
                    <img src="{{ asset('image/sampah/alumunium.png') }}" alt="Alumunium" style="width: 50px; height: 50px; object-fit: contain; margin-bottom: 10px;">
                    <h3 style="font-size: 16px; font-weight: bold; color: #333;">Alumunium</h3>
                </div>
                <div style="flex: 0 0 200px; height: 150px; background: #fff; border: 2px solid #ddd; border-radius: 12px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2); text-align: center; padding: 20px; display: flex; flex-direction: column; justify-content: center; align-items: center; transition: all 0.3s ease; transform: translateY(0);" 
                    onmouseover="this.style.border='2px solid #fff'; this.style.boxShadow='0 4px 20px rgba(0, 0, 0, 0.3)'; this.style.transform='translateY(-5px)';" 
                    onmouseout="this.style.border='2px solid #ddd'; this.style.boxShadow='0 4px 12px rgba(0, 0, 0, 0.2)'; this.style.transform='translateY(0)';">
                    <img src="{{ asset('image/sampah/besi.png') }}" alt="Besi dan Logam" style="width: 50px; height: 50px; object-fit: contain; margin-bottom: 10px;">
                    <h3 style="font-size: 16px; font-weight: bold; color: #333;">Besi dan Logam</h3>
                </div>
            </div>
        </div>
    </section>

<!-- Fitur Peta -->
<section id="lokasi" style="padding: 50px 0; background-color: #f9f9f9;">
    <div class="container" style="max-width: 1200px; margin: auto;">
        <h2 style="font-size: 28px; font-weight: bold; color: #333;">Lokasi</h2>
        <p style="color: #666; font-size: 16px;">Tempat Bank Induk Sampah Kota Bandung</p>

        <div class="map-wrapper" style="margin-top: 20px;">
        <div id="map" style="height: 500px; width: 100%; border: 1px solid #ccc; border-radius: 10px;"></div>
        </div>

        <div style="margin-top: 20px;">
        <input type="text" id="startLocation" placeholder="Masukkan alamat awal Anda (contoh: Alun-alun Bandung)" 
                style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 16px;">
        <button onclick="routeFromInput()" 
                style="margin-top: 10px; width: 100%; padding: 12px; background-color: #299E63; color: white; border: none; border-radius: 6px; font-size: 16px;">
            Tampilkan Rute & Hitung Jarak
        </button>
        </div>

        <div id="distance-info" 
            style="margin-top: 20px; background-color: #eafaf0; padding: 15px; border-left: 5px solid #299E63; border-radius: 6px; font-size: 16px; color: #333; display: none;">
        </div>

        <!-- Notifikasi jika alamat tidak ditemukan atau error -->
        <div id="notif" 
            style="display: none; margin-top: 15px; padding: 15px; background-color: #ffe0e0; color: #b00020; border-left: 5px solid #b00020; border-radius: 6px; font-size: 16px;">
        </div>
    </div>
    </section>

    <!-- Leaflet CSS & JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.css" />

    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const latitude = -6.890562245853746;
        const longitude = 107.62555948870141;
        const map = L.map('map').setView([latitude, longitude], 18);
        let routingControl;

        const hour = new Date().getHours();
        const tileUrl = (hour >= 18 || hour <= 5)
        ? 'https://tiles.stadiamaps.com/tiles/alidade_smooth_dark/{z}/{x}/{y}{r}.png'
        : 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png';

        L.tileLayer(tileUrl, {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 19
        }).addTo(map);

        const locationIcon = L.icon({
        iconUrl: 'https://cdn-icons-png.flaticon.com/512/684/684908.png',
        iconSize: [40, 40],
        iconAnchor: [20, 40],
        popupAnchor: [0, -40]
        });

        L.marker([latitude, longitude], { icon: locationIcon }).addTo(map)
        .bindPopup(`
            <b>Bank Sampah Induk Kota Bandung</b><br>
            Jl. Sadang Tengah No.4-6, Sekeloa, Coblong<br>
            <b>Jam Operasional:</b><br>
            Senin - Jumat: 08.00 - 15.00 WIB<br>
            Sabtu: 08.00 - 12.00 WIB
        `).openPopup();

        L.marker([-6.8902, 107.6257]).addTo(map)
        .bindTooltip("Dinas Lingkungan Hidup Kota Bandung", { permanent: false, direction: "top" });

        window.routeFromInput = function () {
        const startAddress = document.getElementById("startLocation").value;
        const distanceInfo = document.getElementById("distance-info");
        const notif = document.getElementById("notif");

        if (!startAddress) {
            alert("Masukkan alamat awal terlebih dahulu.");
            return;
        }

        distanceInfo.innerHTML = "⏳ Mencari alamat...";
        distanceInfo.style.display = "block";
        notif.style.display = "none";

        const url = `https://photon.komoot.io/api/?q=${encodeURIComponent(startAddress)}&limit=1`;

        fetch(url)
            .then(response => response.json())
            .then(data => {
            if (!data.features || data.features.length === 0) {
                distanceInfo.innerHTML = "";
                notif.innerHTML = "❌ Alamat tidak tersedia.";
                notif.style.display = "block";
                return;
            }

            notif.style.display = "none";

            const [lon, lat] = data.features[0].geometry.coordinates;

            if (routingControl) {
                map.removeControl(routingControl);
            }

            routingControl = L.Routing.control({
                waypoints: [
                L.latLng(lat, lon),
                L.latLng(latitude, longitude)
                ],
                routeWhileDragging: false,
                showAlternatives: false,
                addWaypoints: false,
                draggableWaypoints: false
            }).addTo(map);

            const distance = getDistanceFromLatLonInKm(lat, lon, latitude, longitude);
            distanceInfo.innerHTML = `📍 Jarak dari <b>${startAddress}</b> ke Bank Sampah: <strong>${distance.toFixed(2)} km</strong>`;
            distanceInfo.style.display = 'block';
            })
            .catch(error => {
            console.error("Error fetching location:", error);
            distanceInfo.innerHTML = "";
            notif.innerHTML = "❌ Terjadi kesalahan saat mencari lokasi.";
            notif.style.display = "block";
            });
        };

        function getDistanceFromLatLonInKm(lat1, lon1, lat2, lon2) {
        const R = 6371;
        const dLat = deg2rad(lat2 - lat1);
        const dLon = deg2rad(lon2 - lon1);
        const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                    Math.cos(deg2rad(lat1)) * Math.cos(deg2rad(lat2)) *
                    Math.sin(dLon / 2) * Math.sin(dLon / 2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        return R * c;
        }

        function deg2rad(deg) {
        return deg * (Math.PI / 180);
        }
    });
</script>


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



@endsection

@section('script')
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true
        });
    </script>
@endsection
