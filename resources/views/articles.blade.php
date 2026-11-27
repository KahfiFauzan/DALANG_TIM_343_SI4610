<x-app-layout>
    <div class="py-10 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h1 class="text-xl md:text-2xl font-bold mb-6 text-center" style="color: #299E63;">
                    <i class="bi bi-info-circle me-2"></i> 
                    <strong>Baca informasi untuk meningkatkan pemahamanmu tentang barang daur ulang yang siap pakai.</strong>
                </h1>

                <div class="row row-cols-1 row-cols-md-3 g-3">
                    @foreach ($articles as $article)
                        <div class="col">
                            <div 
                                class="rounded-lg shadow-sm p-3 h-100 d-flex flex-column align-items-center text-center article-card slide-in-left"
                                style="
                                    border: 2px solid #299E63; 
                                    box-shadow: 0 0 0 4px #299E63;
                                    min-height: 280px;
                                    transition: all 0.3s ease;
                                "
                            >
                                @if($article->gambar)
                                    <img src="{{ asset('storage/' . $article->gambar) }}" 
                                         alt="Gambar Artikel" 
                                         class="img-fluid mb-3 rounded" 
                                         style="max-height: 140px; object-fit: cover; width: 100%;">
                                @else
                                    <div class="bg-gray-200 text-muted mb-3 d-flex align-items-center justify-content-center rounded" 
                                         style="height: 140px; width: 100%; font-style: italic;">
                                        No image available
                                    </div>
                                @endif

                                <h3 class="h6 fw-bold mb-2 text-truncate" style="width: 100%;">{{ $article->title }}</h3>

                                <p class="text-muted mb-3" style="flex-grow: 1; font-size: 0.9rem; overflow: hidden; text-overflow: ellipsis;">
                                    {{ Str::limit(strip_tags($article->content), 90) }}
                                </p>

                                <a href="{{ route('articles.show', $article) }}" class="btn btn-sm btn-success px-4 fw-semibold">
                                    Lihat Selengkapnya <i class="bi bi-arrow-right-circle ms-2"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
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

    </div>

    <style>
        /* Animasi slide in dari kiri saat muncul */
        .slide-in-left {
            opacity: 0;
            transform: translateX(-30px);
            animation: slideInLeft 0.6s forwards ease-out;
        }

        @keyframes slideInLeft {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Hover effect scale + shadow glow */
        .article-card:hover {
            border-color: #1e7e34;
            box-shadow: 0 0 15px 6px #1e7e34;
            transform: scale(1.05);
            transition: all 0.3s ease;
            z-index: 10;
        }
    </style>

    <!-- Bootstrap Icons CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
</x-app-layout>

