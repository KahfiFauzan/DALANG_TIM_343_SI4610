@extends('layouts.front')

@section('meta')
<meta name="description" content="Platform daur ulang modern yang mendukung gaya hidup berkelanjutan dan edukasi lingkungan.">
@endsection

@section('title')
<title>About Us</title>
@endsection

@section('style')
<style>
    .about-container {
        display: flex;
        flex-direction: row;
        min-height: 100vh;
        background-color: #fdfdfd;
        overflow: hidden;
    }

    .about-image {
        flex: 1;
        background: url('{{ asset('image/bsmp.png') }}') no-repeat center center/cover;
        position: relative;
    }

    .about-image::after {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to right, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.95));
        z-index: 1;
    }

    .about-text {
        flex: 1;
        padding: 5rem 6rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
        background-color: #ffffff;
        position: relative;
        z-index: 2;
    }

    .about-text small {
        color: #27ae60;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-bottom: 0.8rem;
        font-size: 0.9rem;
    }

    .about-text h1 {
        font-size: 3.2rem;
        font-weight: 800;
        color: #222;
        margin-bottom: 1.2rem;
    }

    .about-text p {
        font-size: 1.15rem;
        color: #555;
        line-height: 1.9;
        margin-bottom: 1.8rem;
    }

    .section-extra h2 {
        font-size: 2rem;
        font-weight: 700;
        color: #1a7f5a;
        margin-bottom: 1.2rem;
    }

    .section-extra ul {
        list-style: none;
        padding-left: 0;
    }

    .section-extra ul li {
        position: relative;
        padding-left: 2rem;
        margin-bottom: 1.2rem;
        font-size: 1.1rem;
        color: #444;
    }

    .section-extra ul li::before {
        content: '';
        position: absolute;
        top: 0.45rem;
        left: 0;
        width: 10px;
        height: 10px;
        background-color: #27ae60;
        border-radius: 50%;
    }

    @media (max-width: 768px) {
        .about-container {
            flex-direction: column;
        }

        .about-image {
            height: 250px;
        }

        .about-text {
            padding: 2.5rem;
        }
    }
</style>
@endsection

@section('content')
<div class="about-container">
    <div class="about-image"></div>
    <div class="about-text">
        <small>Tentang Kami</small>
        <h1>Solusi Daur Ulang Modern & Edukatif</h1>

        <p>
            Kami hadir sebagai platform digital yang menghubungkan masyarakat dengan produk daur ulang serta penukaran sampah yang bertanggung jawab.
            Selain menjadi tempat jual beli, kami juga memberikan edukasi berkelanjutan untuk membangun kesadaran akan pentingnya pengelolaan sampah, 
            sejalan dengan <strong>SDG 3</strong> (Kehidupan Sehat dan Sejahtera) dan <strong>SDG 12</strong> (Konsumsi & Produksi Bertanggung Jawab).
        </p>

        <div class="section-extra">
            <h2>Keunggulan Kami</h2>
            <ul>
                <li>Desain ramah pengguna dan estetis</li>
                <li>Terintegrasi dengan edukasi lingkungan digital</li>
                <li>Komunitas aktif yang peduli keberlanjutan</li>
                <li>Proses transaksi yang transparan dan terpercaya</li>
            </ul>
        </div>
    </div>
</div>

 <!-- Footer -->
    <footer style="background-color: #299E63; color: white; padding: 40px 20px; text-align: center; font-family: 'Arial', sans-serif; margin-top: 0;">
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
<script>
    // Smooth fade-in animation
    document.addEventListener('DOMContentLoaded', () => {
        const content = document.querySelector('.about-text');
        content.style.opacity = 0;
        content.style.transform = 'translateY(40px)';
        setTimeout(() => {
            content.style.transition = 'all 1s ease';
            content.style.opacity = 1;
            content.style.transform = 'translateY(0)';
        }, 200);
    });
</script>
@endsection
