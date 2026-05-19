<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bacakuu - Sistem Manajemen Buku Digital')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="bg-gray-900 text-white">
    <!-- Navbar -->
    <nav class="bg-gradient-to-r from-purple-900 via-purple-800 to-blue-900 shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-yellow-400 to-yellow-300 rounded-lg flex items-center justify-center">
                        <span class="text-purple-900 font-bold text-lg">📚</span>
                    </div>
                    <a href="{{ route('books.index') }}" class="text-2xl font-bold bg-gradient-to-r from-yellow-400 to-yellow-300 bg-clip-text text-transparent">
                        Bacakuu
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('books.index') }}" class="hover:text-yellow-400 transition duration-300">Dashboard</a>
                    <a href="{{ route('books.create') }}" class="bg-gradient-to-r from-yellow-400 to-yellow-500 text-purple-900 px-4 py-2 rounded-lg font-semibold hover:shadow-lg hover:shadow-yellow-400/50 transition duration-300">
                        + Tambah Buku
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-900/20 border border-red-500 rounded-lg">
                <div class="text-red-400 font-semibold mb-2">Terjadi Kesalahan!</div>
                <ul class="text-red-300 text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="mb-6 p-4 bg-green-900/20 border border-green-500 rounded-lg animate-pulse">
                <div class="text-green-400 font-semibold">✓ {{ session('success') }}</div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-950 border-t border-gray-800 mt-16 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center text-gray-400">
                <p>&copy; 2026 Bacakuu - Sistem Manajemen Buku Digital. All rights reserved.</p>
                <p class="text-sm mt-2">Dibuat dengan ❤️ menggunakan Laravel 12 & Tailwind CSS</p>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/scripts.js') }}"></script>
</body>
</html>
