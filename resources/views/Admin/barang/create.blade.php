<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Barang Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if($errors->any())
                        <div class="alert alert-danger mb-4" role="alert">
                            <strong>Barang belum berhasil disimpan:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('admin.inputcatalog.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-4">
                            <label for="nama" class="block text-sm font-medium text-gray-700">Nama Barang</label>
                            <input type="text" name="nama" id="nama" value="{{ old('nama') }}" class="w-full mt-1 border-gray-300 rounded-md shadow-sm" required>
                        </div>

                        <div class="mb-4">
                            <label for="deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi</label>
                            <textarea name="deskripsi" id="deskripsi" class="w-full mt-1 border-gray-300 rounded-md shadow-sm" required>{{ old('deskripsi') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label for="harga" class="block text-sm font-medium text-gray-700">Harga</label>
                            <input type="number" name="harga" id="harga" min="1" step="0.01" value="{{ old('harga') }}" class="w-full mt-1 border-gray-300 rounded-md shadow-sm" required>
                        </div>

                        <div class="mb-4">
                            <label for="gambar" class="block text-sm font-medium text-gray-700">Upload Gambar</label>
                            <input type="file" name="gambar" id="gambar" accept="image/png,image/jpeg,image/gif"
                                   class="w-full mt-1 border-gray-300 rounded-md shadow-sm" required>
                            <p class="mt-1 text-sm text-gray-500">Wajib memilih gambar JPG, PNG, atau GIF, maksimal 2 MB.</p>
                        </div>
                        <button type="submit" class="inline-block px-4 py-2 bg-blue-500 rounded-md shadow-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-opacity-50 ml-2">
                            {{ __('Simpan Barang') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
