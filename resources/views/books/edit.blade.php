@extends('layouts.app')

@section('title', 'Edit Buku - Baca-In')

@section('content')
    <div class="max-w-3xl mx-auto">
        <!-- Header -->
        <div class="mb-12 text-center">
            <h1 class="text-4xl md:text-5xl font-extrabold mb-4 bg-gradient-to-r from-amber-200 to-amber-500 bg-clip-text text-transparent">Perbarui Informasi</h1>
            <p class="text-slate-500 text-lg">Sesuaikan detail buku "{{ $book->title }}" agar tetap akurat</p>
        </div>

        <!-- Form Card -->
        <div class="bg-[#111827] rounded-[2rem] shadow-2xl p-8 md:p-12 border border-white/5 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-64 h-64 bg-blue-500/5 rounded-full blur-[80px]"></div>
            
            <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8 relative z-10">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Title Field -->
                    <div class="md:col-span-2">
                        <label for="title" class="block text-sm font-bold text-slate-400 mb-3 uppercase tracking-widest">
                            Judul Buku <span class="text-amber-500">*</span>
                        </label>
                        <input type="text" id="title" name="title" value="{{ old('title', $book->title) }}" 
                            class="w-full px-6 py-4 bg-slate-900/50 border border-white/10 rounded-2xl text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-amber-500/50 focus:border-amber-500/50 transition duration-300 @error('title') border-red-500/50 @enderror"
                            placeholder="Masukkan judul buku">
                        @error('title')
                            <p class="text-red-400 text-xs mt-2 font-medium tracking-wide">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Author Field -->
                    <div>
                        <label for="author" class="block text-sm font-bold text-slate-400 mb-3 uppercase tracking-widest">
                            Penulis <span class="text-amber-500">*</span>
                        </label>
                        <input type="text" id="author" name="author" value="{{ old('author', $book->author) }}"
                            class="w-full px-6 py-4 bg-slate-900/50 border border-white/10 rounded-2xl text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-amber-500/50 focus:border-amber-500/50 transition duration-300 @error('author') border-red-500/50 @enderror"
                            placeholder="Nama penulis">
                        @error('author')
                            <p class="text-red-400 text-xs mt-2 font-medium tracking-wide">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Publisher Field -- mb-3 -->
                    <div>
                        <label for="publisher" class="block text-sm font-bold text-slate-400 mb-3 uppercase tracking-widest">
                            Penerbit <span class="text-amber-500">*</span>
                        </label>
                        <input type="text" id="publisher" name="publisher" value="{{ old('publisher', $book->publisher) }}"
                            class="w-full px-6 py-4 bg-slate-900/50 border border-white/10 rounded-2xl text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-amber-500/50 focus:border-amber-500/50 transition duration-300 @error('publisher') border-red-500/50 @enderror"
                            placeholder="Nama penerbit">
                        @error('publisher')
                            <p class="text-red-400 text-xs mt-2 font-medium tracking-wide">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Year Field -->
                    <div>
                        <label for="year" class="block text-sm font-bold text-slate-400 mb-3 uppercase tracking-widest">
                            Tahun Terbit <span class="text-amber-500">*</span>
                        </label>
                        <input type="number" id="year" name="year" value="{{ old('year', $book->year) }}"
                            class="w-full px-6 py-4 bg-slate-900/50 border border-white/10 rounded-2xl text-white focus:outline-none focus:ring-2 focus:ring-amber-500/50 focus:border-amber-500/50 transition duration-300 @error('year') border-red-500/50 @enderror"
                            placeholder="Contoh: 2024" min="1000" max="{{ date('Y') }}">
                        @error('year')
                            <p class="text-red-400 text-xs mt-2 font-medium tracking-wide">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Category Field -->
                    <div>
                        <label for="category" class="block text-sm font-bold text-slate-400 mb-3 uppercase tracking-widest">
                            Kategori <span class="text-amber-500">*</span>
                        </label>
                        <select id="category" name="category"
                            class="w-full px-6 py-4 bg-slate-900/50 border border-white/10 rounded-2xl text-white focus:outline-none focus:ring-2 focus:ring-amber-500/50 focus:border-amber-500/50 transition duration-300 appearance-none @error('category') border-red-500/50 @enderror">
                            <option value="" class="bg-slate-900">Pilih Kategori</option>
                            <option value="Fiksi" class="bg-slate-900" {{ old('category', $book->category) == 'Fiksi' ? 'selected' : '' }}>Fiksi</option>
                            <option value="Non-Fiksi" class="bg-slate-900" {{ old('category', $book->category) == 'Non-Fiksi' ? 'selected' : '' }}>Non-Fiksi</option>
                            <option value="Teknologi" class="bg-slate-900" {{ old('category', $book->category) == 'Teknologi' ? 'selected' : '' }}>Teknologi</option>
                            <option value="Pendidikan" class="bg-slate-900" {{ old('category', $book->category) == 'Pendidikan' ? 'selected' : '' }}>Pendidikan</option>
                            <option value="Bisnis" class="bg-slate-900" {{ old('category', $book->category) == 'Bisnis' ? 'selected' : '' }}>Bisnis</option>
                            <option value="Seni" class="bg-slate-900" {{ old('category', $book->category) == 'Seni' ? 'selected' : '' }}>Seni</option>
                            <option value="Lainnya" class="bg-slate-900" {{ old('category', $book->category) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        @error('category')
                            <p class="text-red-400 text-xs mt-2 font-medium tracking-wide">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Description Field -->
                <div>
                    <label for="description" class="block text-sm font-bold text-slate-400 mb-3 uppercase tracking-widest">
                        Deskripsi <span class="text-amber-500">*</span>
                    </label>
                    <textarea id="description" name="description" rows="5"
                        class="w-full px-6 py-4 bg-slate-900/50 border border-white/10 rounded-2xl text-white placeholder-slate-600 focus:outline-none focus:ring-2 focus:ring-amber-500/50 focus:border-amber-500/50 transition duration-300 resize-none @error('description') border-red-500/50 @enderror"
                        placeholder="Berikan sinopsis lengkap...">{{ old('description', $book->description) }}</textarea>
                    @error('description')
                        <p class="text-red-400 text-xs mt-2 font-medium tracking-wide">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Cover Upload Field -->
                <div>
                    <label for="cover" class="block text-sm font-bold text-slate-400 mb-3 uppercase tracking-widest">
                        Cover Buku
                    </label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-start">
                        <div class="group relative bg-slate-900/50 border-2 border-dashed border-white/10 rounded-[2rem] p-10 text-center transition-all hover:border-amber-500/50 hover:bg-amber-500/[0.02]">
                            <input type="file" id="cover" name="cover" accept="image/*"
                                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                onchange="previewImage(event)">
                            <div class="space-y-4">
                                <div class="text-4xl opacity-40 group-hover:opacity-100 transition-all duration-300">🔄</div>
                                <p class="text-slate-400 font-medium text-sm">Ganti Cover</p>
                                <p class="text-slate-600 text-[10px] uppercase tracking-widest font-bold">Max 5MB</p>
                            </div>
                        </div>

                        <!-- Current Cover -->
                        @if ($book->cover)
                            <div id="current-cover-preview">
                                <p class="text-slate-500 text-[10px] font-bold uppercase tracking-widest mb-3">Cover Saat Ini:</p>
                                <img src="{{ asset('storage/books/' . $book->cover) }}" alt="{{ $book->title }}" class="max-h-48 rounded-xl border border-white/10 shadow-xl">
                            </div>
                        @endif
                    </div>
                    
                    <!-- New Image Preview -->
                    <div id="preview-container" class="mt-8 hidden animate-in zoom-in-95 duration-300">
                        <p class="text-amber-500 text-[10px] font-bold uppercase tracking-widest mb-4">Preview Cover Baru:</p>
                        <img id="preview-image" src="" alt="Preview" class="max-h-80 rounded-2xl border border-amber-500/30 shadow-2xl">
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 pt-10 border-t border-white/5">
                    <a href="{{ route('books.index') }}" class="flex-1 px-8 py-4 bg-slate-800 hover:bg-slate-700 text-white rounded-2xl font-bold transition duration-300 text-center order-2 sm:order-1 border border-white/5">
                        Batal
                    </a>
                    <button type="submit" class="flex-1 px-8 py-4 bg-gradient-to-r from-amber-400 to-amber-600 text-slate-950 rounded-2xl font-black hover:shadow-2xl hover:shadow-amber-500/40 transition duration-300 order-1 sm:order-2 transform hover:-translate-y-1">
                        ✨ Perbarui Buku
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const container = document.getElementById('preview-container');
            const preview = document.getElementById('preview-image');
            const file = event.target.files[0];
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    container.classList.remove('hidden');
                }
                reader.readAsDataURL(file);
            }
        }
    </script>
@endsection
