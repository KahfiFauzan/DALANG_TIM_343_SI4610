<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Artikel') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    @if ($errors->any())
                        <div class="mb-6 bg-red-100 text-red-700 px-4 py-3 rounded">
                            <ul class="list-disc pl-5 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.articles.update', $article->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="title" class="block text-gray-700 font-semibold mb-1">Judul:</label>
                            <input type="text" id="title" name="title" value="{{ old('title', $article->title) }}" required 
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div class="mb-4">
                            <label for="content" class="block text-gray-700 font-semibold mb-1">Konten:</label>
                            <textarea id="content" name="content" rows="5" required 
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('content', $article->content) }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-semibold mb-1">Gambar Saat Ini:</label>
                            @if($article->gambar)
                                <img src="{{ asset('storage/' . $article->gambar) }}" alt="Gambar Artikel" class="w-48 h-auto mb-4">
                            @else
                                <p class="text-gray-500">Belum ada gambar.</p>
                            @endif
                        </div>

                        <div class="mb-6">
                            <label for="gambar" class="block text-gray-700 font-semibold mb-1">Ganti Gambar:</label>
                            <input type="file" id="gambar" name="gambar" accept="image/*" 
                                class="mt-1 block w-full text-gray-700">
                        </div>

                        <div>
                            <button type="submit" 
                                class="bg-blue-600 text-white font-semibold px-8 py-3 rounded-lg hover:bg-blue-700 transition ease-in-out duration-300 shadow-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50">
                                Perbarui Artikel
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
