@extends('layouts.app')

@section('title', 'Dashboard - Bacakuu')

@section('content')
    <!-- Hero Section -->
    <div class="mb-12">
        <div class="bg-gradient-to-r from-purple-900 via-purple-800 to-blue-900 rounded-xl p-8 md:p-12 shadow-2xl">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">
                Selamat Datang di <span class="bg-gradient-to-r from-yellow-400 to-yellow-300 bg-clip-text text-transparent">Bacakuu</span>
            </h1>
            <p class="text-gray-300 text-lg mb-6">Sistem Manajemen Data Buku Digital - Kelola koleksi buku Anda dengan mudah dan efisien</p>
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('books.create') }}" class="bg-gradient-to-r from-yellow-400 to-yellow-500 text-purple-900 px-6 py-3 rounded-lg font-semibold hover:shadow-lg hover:shadow-yellow-400/50 transition duration-300 transform hover:scale-105">
                    + Tambah Buku Baru
                </a>
                <div class="bg-gray-800/50 px-6 py-3 rounded-lg border border-gray-700">
                    <span class="text-yellow-400 font-semibold">{{ $books->count() }}</span>
                    <span class="text-gray-300"> Buku Tersimpan</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Books Grid -->
    @if ($books->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach ($books as $book)
                <div class="book-card bg-gray-800 rounded-xl overflow-hidden shadow-lg hover:shadow-2xl transition duration-300 transform hover:scale-105 hover:shadow-purple-500/20">
                    <!-- Cover Image -->
                    <div class="relative h-64 bg-gradient-to-br from-purple-900 to-blue-900 overflow-hidden group">
                        @if ($book->cover)
                            <img src="{{ asset('storage/books/' . $book->cover) }}" alt="{{ $book->title }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <div class="text-center">
                                    <span class="text-6xl">📖</span>
                                    <p class="text-gray-400 mt-2">Tidak ada cover</p>
                                </div>
                            </div>
                        @endif
                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/30 transition duration-300"></div>
                    </div>

                    <!-- Card Content -->
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-white mb-2 line-clamp-2">{{ $book->title }}</h3>
                        <p class="text-gray-400 text-sm mb-1">
                            <span class="text-yellow-400">Penulis:</span> {{ $book->author }}
                        </p>
                        <p class="text-gray-400 text-sm mb-1">
                            <span class="text-yellow-400">Penerbit:</span> {{ $book->publisher }}
                        </p>
                        <p class="text-gray-400 text-sm mb-3">
                            <span class="text-yellow-400">Tahun:</span> {{ $book->year }}
                        </p>
                        <div class="mb-3">
                            <span class="inline-block bg-purple-900/50 text-purple-300 px-3 py-1 rounded-full text-xs font-semibold">
                                {{ $book->category }}
                            </span>
                        </div>
                        <p class="text-gray-300 text-sm line-clamp-2 mb-4">{{ $book->description }}</p>

                        <!-- Action Buttons -->
                        <div class="flex gap-2">
                            <a href="{{ route('books.edit', $book->id) }}" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg text-sm font-semibold transition duration-300 text-center">
                                ✏️ Edit
                            </a>
                            <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="flex-1" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg text-sm font-semibold transition duration-300">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-16">
            <div class="text-6xl mb-4">📚</div>
            <h2 class="text-2xl font-bold text-gray-300 mb-2">Belum ada buku</h2>
            <p class="text-gray-400 mb-6">Mulai tambahkan buku ke koleksi Anda sekarang</p>
            <a href="{{ route('books.create') }}" class="inline-block bg-gradient-to-r from-yellow-400 to-yellow-500 text-purple-900 px-6 py-3 rounded-lg font-semibold hover:shadow-lg hover:shadow-yellow-400/50 transition duration-300">
                + Tambah Buku Pertama
            </a>
        </div>
    @endif
@endsection
