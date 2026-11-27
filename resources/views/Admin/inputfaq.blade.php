<x-app-layout>
    <x-slot name="header">
        <h2 class="fw-bold text-success" style="font-size: 1.75rem;">
            📋 Daftar FAQ
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-3xl p-6 border border-gray-200">

                {{-- Tombol Tambah --}}
                <div class="mb-5 flex justify-end">
                    <a href="{{ route('admin.faqs.create') }}"
                        class="bg-success text-white font-semibold px-5 py-2 rounded hover:bg-green-600 transition-all shadow-sm">
                        ➕ Tambah FAQ
                    </a>
                </div>

                {{-- Notifikasi --}}
                @if (session('success'))
                    <div class="bg-green-100 text-green-800 px-4 py-3 rounded mb-5 border border-green-300">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Tabel FAQ --}}
                <div class="overflow-auto">
                <table class="min-w-full w-full text-sm text-left text-gray-700">
                    <thead class="bg-gray-100 text-green-700 font-semibold uppercase tracking-wide">
                        <tr>
                            <th class="w-12 px-4 py-3">#</th>
                            <th class="px-4 py-3">Pertanyaan</th>
                            <th class="px-4 py-3">Jawaban</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($faqs as $faq)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-4 align-top">{{ $loop->iteration }}</td>
                                <td class="px-4 py-4 font-medium text-gray-900 align-top w-1/3 break-words">
                                    {{ $faq->question }}
                                </td>
                                <td class="px-4 py-4 text-gray-700 align-top w-1/2 break-words">
                                    {{ Str::limit($faq->answer, 150) }}
                                </td>
                                <td class="px-4 py-4 text-center align-middle whitespace-nowrap">
                                    <div class="flex justify-center gap-1">
                                        <a href="{{ route('admin.faqs.edit', $faq->id) }}"
                                        class="bg-green-500 text-white px-4 py-2 rounded-md text-sm font-semibold hover:bg-green-600 transition">
                                            ✏️ Edit
                                        </a>
                                        <form action="{{ route('admin.faqs.destroy', $faq->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus FAQ ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="bg-green-500 text-white px-4 py-2 rounded-md text-sm font-semibold hover:bg-green-600 transition">
                                                🗑️ Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                                </tr>
                            @empty
                                <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                                    😶 Belum ada data FAQ.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>


                </div>

            </div>
        </div>
    </div>
</x-app-layout>
