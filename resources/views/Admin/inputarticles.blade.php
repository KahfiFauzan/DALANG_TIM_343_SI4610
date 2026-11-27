<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-bold h4 text-dark">
            📚 {{ __('Daftar Artikel') }}
        </h2>
    </x-slot>

    <div class="py-4" style="background-color: #f9fafb; min-height: 90vh;">
        <div class="container">
            <div class="card shadow border-0 rounded-4">
                <div class="card-body">

                    <!-- Tombol Tambah Artikel -->
                    <div class="d-flex justify-content-end mb-4">
                        <a href="{{ route('admin.articles.create') }}" 
                           class="btn btn-success rounded-pill px-4 py-2 fw-semibold d-flex align-items-center gap-2 shadow-sm">
                            <i class="bi bi-plus-lg"></i>  + Tambah Artikel
                        </a>
                    </div>

                    <!-- Notifikasi sukses -->
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Tabel Artikel -->
                    <div class="table-responsive">
                        <table class="table table-hover align-middle text-center">
                            <thead class="bg-success text-white rounded-top">
                                <tr>
                                    <th>No</th>
                                    <th>Judul</th>
                                    <th>Konten</th>
                                    <th>Gambar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($articles as $index => $article)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td class="fw-semibold text-start" style="max-width: 200px;">
                                            {{ $article->title }}
                                        </td>
                                        <td class="text-start" style="max-width: 300px;">
                                            {{ Str::limit(strip_tags($article->content), 80) }}
                                        </td>
                                        <td>
                                            @if ($article->gambar)
                                                <img src="{{ asset('storage/' . $article->gambar) }}" 
                                                     class="rounded-3 shadow-sm" width="120" height="120" 
                                                     style="object-fit: cover;" alt="Gambar Artikel">
                                            @else
                                                <span class="text-muted fst-italic">Tidak ada gambar</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="{{ route('admin.articles.edit', $article) }}" 
                                                   class="btn btn-warning btn-sm rounded-pill text-white fw-semibold d-flex align-items-center gap-1">
                                                    <i class="bi bi-pencil-square"></i> ✏️ Edit
                                                </a>
                                                <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="btn btn-danger btn-sm rounded-pill fw-semibold d-flex align-items-center gap-1">
                                                        <i class="bi bi-trash-fill"></i>   🗑️ Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-4 text-muted">Belum ada artikel.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>

