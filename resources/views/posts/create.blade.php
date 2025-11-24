<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tulis Berita Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Judul -->
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Judul Berita</label>
                        <input type="text" name="title" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                    </div>

                    <!-- Thumbnail -->
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Gambar Utama (Thumbnail)</label>
                        <input type="file" name="thumbnail" class="w-full border border-gray-300 rounded-md p-2">
                    </div>

                    <!-- Konten -->
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Isi Berita</label>
                        <textarea name="content" rows="10" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Tulis konten berita di sini..." required></textarea>
                    </div>

                    <!-- Status -->
                    <div class="mb-6">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Status Publikasi</label>
                        <select name="status" class="w-full border-gray-300 rounded-md shadow-sm">
                            <option value="published">Published (Langsung Tayang)</option>
                            <option value="draft">Draft (Simpan Dulu)</option>
                        </select>
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('posts.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300">Batal</a>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                            Terbitkan Berita
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>