<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah FAQ') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow-sm">
                <form action="{{ route('admin.faqs.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-gray-700">Pertanyaan</label>
                        <input type="text" name="question" value="{{ old('question') }}" class="w-full border p-2 rounded" required>
                        @error('question')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Jawaban</label>
                        <textarea name="answer" rows="5" class="w-full border p-2 rounded" required>{{ old('answer') }}</textarea>
                        @error('answer')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end">
                        <a href="{{ route('admin.inputfaq') }}" class="mr-2 px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Kembali</a>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 px-4 py-2 rounded">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
