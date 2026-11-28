<x-app-layout>
    <div class="py-12" style="background-color: #f9fafb; min-height: 100vh;">
        <div class="container">

            <!-- Judul + Tombol -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="fw-bold" style="font-size: 1.8rem; color: #1f2937;">📦 Input Catalog</h1>
                <a href="{{ route('admin.inputcatalog.create') }}" class="btn btn-success rounded-pill px-4 py-2 fw-semibold">
                    + Tambah Barang Baru
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success mb-4" role="status">{{ session('success') }}</div>
            @endif

            <!-- Card Table -->
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4">

                    <div class="table-responsive">
                        <table class="table align-middle table-hover">
                            <thead style="background-color: #198754; color: white;"> <!-- Hijau dan text putih -->
                                <tr>
                                    <th>Nama Barang</th>
                                    <th>Deskripsi</th>
                                    <th>Harga</th>
                                    <th>Gambar</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($catalogs as $catalog)
                                <tr>
                                    <td>{{ $catalog->nama }}</td>
                                    <td>{{ $catalog->deskripsi }}</td>
                                    <td>{{ 'Rp ' . number_format($catalog->harga, 2) }}</td>
                                    <td>
                                        <img src="{{ asset('storage/catalogs/' . $catalog->gambar) }}" 
                                             alt="gambar barang" 
                                             class="img-thumbnail" 
                                             style="width: 100px; height: 100px; object-fit: cover;">
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('admin.inputcatalog.edit', $catalog) }}" class="btn btn-warning btn-sm rounded-pill">
                                                ✏️ Edit
                                            </a>
                                            <form action="{{ route('admin.inputcatalog.destroy', $catalog) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm rounded-pill">
                                                    🗑️ Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            Belum ada produk. Klik "+ Tambah Barang Baru" untuk mengisi katalog.
                                        </td>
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

