<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-bold text-success">⭐ Favorit Saya</h2>
    </x-slot>

    <div class="py-5 bg-white">
        <div class="container">

            {{-- Alert --}}
            @if(session('success'))
                <div class="alert alert-success mb-4">{{ session('success') }}</div>
            @endif
            @if(session('message'))
                <div class="alert alert-warning mb-4">{{ session('message') }}</div>
            @endif

            {{-- Tombol Kembali --}}
            <div class="mb-4">
                <a href="{{ url('/catalog') }}" class="btn btn-outline-success">
                    ← Kembali ke Katalog
                </a>
            </div>

            {{-- Daftar Favorit --}}
            @forelse($favorites as $fav)
                @php
                    $catalog = $fav->catalog;
                @endphp

                <div class="card mb-4 shadow-sm border-0">
                    <div class="card-body d-flex flex-column flex-md-row align-items-start align-items-md-center gap-4">

                        {{-- Gambar katalog --}}
                        <div style="width: 120px; height: 120px; overflow: hidden; border-radius: 0.75rem;">
                            @if($catalog && $catalog->gambar)
                                <img src="{{ asset('storage/catalogs/' . $catalog->gambar) }}" 
                                     alt="{{ $catalog->nama }}" 
                                     class="img-fluid h-100 w-100 object-fit-cover rounded">
                            @else
                                <div class="bg-secondary text-white d-flex justify-content-center align-items-center h-100 w-100 rounded">
                                    No Image
                                </div>
                            @endif
                        </div>

                        {{-- Detail Produk --}}
                        <div class="flex-grow-1">
                            <h5 class="mb-2">{{ $catalog->nama ?? 'Nama katalog tidak ditemukan' }}</h5>

                            @if($catalog)
                                <div class="small">
                                    <div class="d-flex mb-2">
                                        <div class="me-2 text-muted" style="width: 70px;">Harga</div>
                                        <div class="me-1 text-muted">Rp</div>
                                        <div class="text-dark">{{ number_format($catalog->harga, 0, ',', '.') }}</div>
                                    </div>
                                    <div class="d-flex">
                                        <div class="me-2 text-muted">Deskripsi</div>
                                        <div class="text-dark">{{ Str::limit($catalog->deskripsi ?? '-', 80) }}</div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        {{-- Aksi Hapus --}}
                        <div class="d-flex flex-column align-items-md-end gap-2 w-100 w-md-auto">
                            <form action="{{ route('fav.destroy', $fav->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus dari favorit?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    🗑️ Hapus Favorit
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            @empty
                <div class="alert alert-info text-center">
                    Belum ada favorit 😢 Yuk, pilih produk favoritmu dulu!
                </div>
            @endforelse

        </div>
    </div>
</x-app-layout>