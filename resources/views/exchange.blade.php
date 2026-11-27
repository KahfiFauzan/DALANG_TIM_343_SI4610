<x-app-layout>
    <!-- Hero Section -->
    <div class="position-relative text-center text-white mb-5"
         style="background-image: url('{{ asset('image/exchange.jpg') }}'); background-size: cover; background-position: center; height: 300px;"
         data-aos="zoom-in" data-aos-duration="1000">
        <div class="position-absolute top-50 start-50 translate-middle"
             style="background-color: rgba(0, 0, 0, 0.5); padding: 25px; border-radius: 15px;"
             data-aos="fade-up" data-aos-delay="200">
            <h1 class="fw-bold" style="font-size: 2.2rem;">Ayo Tukarkan Sampahmu!</h1>
            <p class="mt-2 fw-semibold" style="font-size: 1.2rem;">#BanggaPakaiBarangDaurUlang</p>
        </div>
    </div>

    <!-- Informasi Sampah Section -->
    <div class="container mb-5">
        <div class="row align-items-center mb-4" data-aos="fade-right" data-aos-duration="1000">
            <div class="col">
                <h2 class="fw-bold mb-2" style="font-size: 1.75rem; color: #299E63;">Informasi Sampah</h2>
                <p class="mb-0" style="color: #6b7280;">Pilih jenis dan masukkan perkiraan berat sampah, <span class="text-danger fw-semibold">min 1kg</span>.</p>
            </div>
            <div class="col text-end">
                <a href="{{ route('exchange.list') }}" class="fw-semibold"
                   style="background-color: #299E63; color: white; padding: 8px 16px; font-size: 1rem; text-decoration: none; border-radius: 30px; box-shadow: 0 4px 6px rgba(41, 158, 99, 0.2); transition: all 0.3s ease;"
                   onmouseover="this.style.backgroundColor='#1e7e4e'; this.style.boxShadow='0 4px 12px rgba(41, 158, 99, 0.5)';"
                   onmouseout="this.style.backgroundColor='#299E63'; this.style.boxShadow='0 4px 6px rgba(41, 158, 99, 0.2)';"
                   data-aos="fade-left" data-aos-delay="200">
                    Riwayat Penukaran Sampah ->
                </a>
            </div>
        </div>

        <div class="bg-light rounded shadow-sm p-4" data-aos="fade-up" data-aos-duration="1000">
            <form action="{{ route('exchange.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                @if(session('error'))
                    <div class="alert alert-danger" data-aos="fade-down" data-aos-delay="100">
                        {{ session('error') }}
                    </div>
                @endif

                <!-- Waste Category Inline Cards -->
                <div class="row g-3 mb-4 text-center">
                    @php
                        $wastes = [
                            ['name' => 'Kertas', 'img' => 'kertas.png'],
                            ['name' => 'Botol', 'img' => 'botol.png'],
                            ['name' => 'Aluminium', 'img' => 'alumunium.png'],
                            ['name' => 'Besi dan Logam', 'img' => 'besi.png'],
                        ];
                    @endphp
                    @foreach($wastes as $index => $waste)
                        <div class="col-md-3 col-sm-6" data-aos="flip-up" data-aos-delay="{{ $index * 100 }}">
                            <div class="border border-success rounded-4 p-3 h-100 d-flex flex-column justify-content-center align-items-center">
                                <img src="{{ asset('image/sampah/' . $waste['img']) }}" alt="{{ $waste['name'] }}" style="width: 30px; height: 30px;" class="mb-2">
                                <input type="text" name="item_type[]" class="form-control text-center border-0 bg-transparent fw-bold mb-2" value="{{ $waste['name'] }}" readonly>
                                <div class="d-flex align-items-center">
                                    <span class="me-1">~</span>
                                    <input type="number" name="weight[]" class="form-control p-1 text-center border-success rounded-pill" value="1" min="0" style="width: 60px;">
                                    <span class="ms-1">kg</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Inline Form Fields -->
                <div class="row g-3 align-items-center mb-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="col-md-4">
                        <input type="text" class="form-control border-success rounded-pill" name="phone" placeholder="No Telepon" required>
                    </div>
                    <div class="col-md-4">
                        <input type="text" class="form-control border-success rounded-pill" name="district" placeholder="Kecamatan" required>
                    </div>
                    <div class="col-md-4">
                        <input type="text" class="form-control border-success rounded-pill" name="subdistrict" placeholder="Kelurahan" required>
                    </div>
                </div>

                <div class="row g-3 align-items-center mb-4" data-aos="fade-up" data-aos-delay="400">
                    <div class="col-md-4">
                        <input type="date" class="form-control border-success rounded-pill" name="date" required>
                    </div>
                    <div class="col-md-4">
                        <input type="time" class="form-control border-success rounded-pill" name="time" required>
                    </div>
                    <div class="col-md-4">
                        <input type="text" class="form-control border-success rounded-pill" name="address" placeholder="Jalan" required>
                    </div>
                </div>

                <div class="row g-3 align-items-center mb-4" data-aos="fade-up" data-aos-delay="500">
                    <div class="col-12">
                        <textarea class="form-control border-success rounded-4" name="additional_notes" placeholder="Pesan Tambahan" rows="2"></textarea>
                    </div>
                </div>

                <div class="row g-3 align-items-center mb-4" data-aos="fade-up" data-aos-delay="600">
                    <div class="col-12">
                        <label for="photo" class="form-label fw-semibold" style="color: #299E63;">Unggah Foto Sampah</label>
                        <input type="file" id="photo" class="form-control border-success rounded-pill" name="photo" accept="image/*" required>
                        <small class="text-muted">Format gambar (jpg, jpeg, png), maksimal 2MB.</small>
                    </div>
                </div>

                <div class="text-end" data-aos="fade-up" data-aos-delay="700">
                    <button type="submit" class="btn btn-success rounded-pill px-5 py-2 fw-bold shadow-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <footer style="background-color: #299E63; color: white; padding: 40px 20px; text-align: center; font-family: 'Arial', sans-serif; margin: 0; width: 100vw;"
            data-aos="fade-up" data-aos-offset="200">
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

    <!-- Custom CSS tambahan -->
    <style>
        input:focus, textarea:focus {
            border-color: #299E63 !important;
            box-shadow: 0 0 0 0.2rem rgba(41, 158, 99, 0.25);
        }
    </style>

    <!-- AOS library -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        AOS.init({
            once: true, // biar animasinya jalan sekali aja
            duration: 800,
        });
    </script>
</x-app-layout>
