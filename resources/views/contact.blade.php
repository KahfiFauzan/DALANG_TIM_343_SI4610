@extends('layouts.front')

@section('title')

@section('content')
<div class="position-relative text-center text-white mb-5"
    style="background-image: url('{{ asset('image/contact.jpg') }}'); background-size: cover; background-position: center; height: 300px;"

    data-aos="zoom-in" data-aos-duration="1000">
    <div class="position-absolute top-50 start-50 translate-middle p-4 rounded-4"
        style="background-color: rgba(0, 0, 0, 0.5);"
        data-aos="fade-up" data-aos-delay="200">
        <h1 class="fw-bold" style="font-size: 2.2rem;">Silahkan Tanyakan Apa Yang Dibingungkan</h1>
        <p class="mt-2 fw-semibold" style="font-size: 1.2rem;">#BanggaPakaiBarangDaurUlang</p>
    </div>
</div>

<div class="container my-5" data-aos="fade-up" data-aos-duration="1000">
    <div class="row justify-content-center">
        <div class="col-md-8" data-aos="zoom-in" data-aos-delay="300">
            <div class="card shadow-sm border-2 border-success rounded-4">
                <div class="card-header bg-success text-white rounded-top-4" data-aos="fade-down" data-aos-delay="400">
                    <h4 class="mb-0">📩 Contact Us</h4>
                </div>
                <div class="card-body p-4">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert" data-aos="fade-right" data-aos-delay="500">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('contact.store') }}" method="POST">
                        @csrf

                        <div class="mb-3" data-aos="fade-right" data-aos-delay="600">
                            <label for="nama" class="form-label fw-semibold">Nama</label>
                            <input type="text" 
                                   class="form-control border-success rounded-4 @error('nama') is-invalid @enderror" 
                                   name="nama" id="nama" 
                                   value="{{ old('nama') }}">
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3" data-aos="fade-left" data-aos-delay="700">
                            <label for="email" class="form-label fw-semibold">Email</label>
                            <input type="email" 
                                   class="form-control border-success rounded-4 @error('email') is-invalid @enderror" 
                                   name="email" id="email" 
                                   value="{{ old('email') }}">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3" data-aos="fade-right" data-aos-delay="800">
                            <label for="pesan" class="form-label fw-semibold">Pesan</label>
                            <textarea 
                                class="form-control border-success rounded-4 @error('pesan') is-invalid @enderror" 
                                name="pesan" id="pesan" rows="5">{{ old('pesan') }}</textarea>
                            @error('pesan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid" data-aos="zoom-in" data-aos-delay="900">
                            <button class="btn btn-success rounded-pill fw-bold">
                                ✉ Kirim Pesan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer style="background-color:#299E63; color: white; padding: 40px 20px; text-align: center; font-family: 'Arial', sans-serif; margin-top: 60px;" 
    data-aos="fade-up" data-aos-duration="1000">
    <div style="max-width: 1100px; margin: 0 auto;">
        <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 30px;" 
            data-aos="fade-up" data-aos-delay="200">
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
        <hr style="margin: 30px 0; border-color: rgba(255, 255, 255, 0.3);" data-aos="fade-up" data-aos-delay="300">
        <p style="font-size: 14px;">&copy; {{ date('Y') }} Bank Sampah Induk Kota Bandung. All rights reserved.</p>
    </div>
</footer>
@endsection