@extends('layouts.app')

@section('title', 'Tambah Buku - Bacakuu')

@section('content')
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold mb-2">Tambah Buku Baru</h1>
            <p class="text-gray-400">Isi formulir di bawah untuk menambahkan buku ke koleksi Anda</p>
        </div>

        <!-- Form Card -->
        <div class="bg-gray-800 rounded-xl shadow-2xl p-8 border border-gray-700">
            <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Title Field -->
                <div>
                    <label for="title" class="block text-sm font-semibold text-gray-300 mb-2">
                        Judul Buku <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" 
                        class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-transparent transition duration-300 @error('title') border-red-500 @enderror"
                        placeholder="Masukkan judul buku">
                    @error('title')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Author Field -->
                <div>
                    <label for="author" class="block text-sm font-semibold text-gray-300 mb-2">
                        Penulis <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="author" name="author" value="{{ old('author') }}"
                        class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-transparent transition duration-300 @error('author') border-red-500 @enderror"
                        placeholder="Masukkan nama penulis">
                    @error('author')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Publisher Field -->
                <div>
                    <label for="publisher" class="block text-sm font-semibold text-gray-300 mb-2">
                        Penerbit <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="publisher" name="publisher" value="{{ old('publisher') }}"
                        class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-transparent transition duration-300 @error('publisher') border-red-500 @enderror"
                        placeholder="Masukkan nama penerbit">
                    @error('publisher')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Year Field -->
                <div>
                    <label for="year" class="block text-sm font-semibold text-gray-300 mb-2">
                        Tahun Terbit <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="year" name="year" value="{{ old('year') }}"
                        class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-transparent transition duration-300 @error('year') border-red-500 @enderror"
                        placeholder="Contoh: 2024" min="1000" max="{{ date('Y') }}">
                    @error('year')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Category Field -->
                <div>
                    <label for="category" class="block text-sm font-semibold text-gray-300 mb-2">
                        Kategori <span class="text-red-500">*</span>
                    </label>
                    <select id="category" name="category"
                        class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-transparent transition duration-300 @error('category') border-red-500 @enderror">
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Fiksi" {{ old('category') == 'Fiksi' ? 'selected' : '' }}>Fiksi</option>
                        <option value="Non-Fiksi" {{ old('category') == 'Non-Fiksi' ? 'selected' : '' }}>Non-Fiksi</option>
                        <option value="Teknologi" {{ old('category') == 'Teknologi' ? 'selected' : '' }}>Teknologi</option>
                        <option value="Pendidikan" {{ old('category') == 'Pendidikan' ? 'selected' : '' }}>Pendidikan</option>
                        <option value="Bisnis" {{ old('category') == 'Bisnis' ? 'selected' : '' }}>Bisnis</option>
                        <option value="Seni" {{ old('category') == 'Seni' ? 'selected' : '' }}>Seni</option>
                        <option value="Lainnya" {{ old('category') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                    @error('category')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description Field -->
                <div>
                    <label for="description" class="block text-sm font-semibold text-gray-300 mb-2">
                        Deskripsi <span class="text-red-500">*</span>
                    </label>
                    <textarea id="description" name="description" rows="4"
                        class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-transparent transition duration-300 resize-none @error('description') border-red-500 @enderror"
                        placeholder="Masukkan deskripsi atau sinopsis buku">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Cover Upload Field -->
                <div>
                    <label for="cover" class="block text-sm font-semibold text-gray-300 mb-2">
                        Cover Buku <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="file" id="cover" name="cover" accept="image/*"
                            class="w-full px-4 py-3 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-transparent transition duration-300 @error('cover') border-red-500 @enderror"
                            onchange="previewImage(event)">
                    </div>
                    <p class="text-gray-400 text-sm mt-2">Format: JPEG, PNG, JPG, GIF | Maksimal: 2MB</p>
                    @error('cover')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    
                    <!-- Image Preview -->
                    <div id="preview-container" class="mt-4 hidden">
                        <img id="preview-image" src="" alt="Preview" class="max-h-64 rounded-lg border border-gray-600">
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-4 pt-6 border-t border-gray-700">
                    <a href="{{ route('books.index') }}" class="flex-1 px-6 py-3 bg-gray-700 hover:bg-gray-600 text-white rounded-lg font-semibold transition duration-300 text-center">
                        Batal
                    </a>
                    <button type="submit" class="flex-1 px-6 py-3 bg-gradient-to-r from-yellow-400 to-yellow-500 text-purple-900 rounded-lg font-semibold hover:shadow-lg hover:shadow-yellow-400/50 transition duration-300">
                        ✓ Simpan Buku
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
