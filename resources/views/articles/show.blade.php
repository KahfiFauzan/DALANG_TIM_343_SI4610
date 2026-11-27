<x-app-layout>

    <div class="py-5" style="background-color: #f9fafb; min-height: 100vh;">
        <div class="container">

            <!-- Judul Besar + Icon -->
            <div class="mb-4 d-flex align-items-center">
                <span style="font-size: 2rem; margin-right: 10px;">📚</span>
                <h1 class="fw-bold mb-0" style="font-size: 1.75rem; color: #15803d;">
                    Detail Artikel
                </h1>
            </div>

            <div class="card shadow-lg border-0 rounded-4 mx-auto" 
                 style="max-width: 900px; animation: fadeIn 0.6s ease-out;">
                <div class="card-body p-5">

                    <!-- Judul Artikel -->
                    <h2 class="card-title text-center mb-4" 
                        style="font-size: 1.5rem; font-weight: 600; color: #374151;">
                        {{ $article->title }}
                    </h2>

                    @if ($article->gambar)
                        <div class="mb-4 text-center">
                            <img src="{{ asset('storage/' . $article->gambar) }}" 
                                 alt="{{ $article->title }}" 
                                 class="img-fluid rounded-3 shadow-sm" 
                                 style="max-height: 400px; object-fit: cover; width: 100%;">
                        </div>
                    @endif

                    <div class="mb-5" style="font-size: 1.1rem; color: #4b5563; line-height: 1.8; white-space: pre-line;">
                        {{ $article->content }}
                    </div>

                    <div class="text-start">
                        <a href="{{ route('user.articles') }}" 
                           class="btn btn-success rounded-pill px-4 py-2 fw-semibold">
                            ← Kembali ke Daftar Artikel
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <style>
        @keyframes fadeIn {
            0% { opacity: 0; transform: translateY(20px); }
            100% { opacity: 1; transform: translateY(0); }
        }
    </style>

</x-app-layout>
