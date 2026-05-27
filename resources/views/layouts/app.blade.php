<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'bacain — Premium Book Management')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@tailwindcss/browser@4"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style type="text/tailwindcss">
        @theme {
            --color-emerald-500: #10b981;
            --color-slate-900: #0f172a;
            --color-slate-950: #020617;
        }
        body { font-family: 'Inter', sans-serif; @apply bg-[#020617] text-slate-300; }
        h1, h2, h3, .font-heading { font-family: 'Outfit', sans-serif; }
        .glass-panel { @apply bg-slate-900/40 backdrop-blur-xl border border-white/[0.05]; }
        .book-card-shadow { shadow: 0 25px 50px -12px rgba(0, 0,0, 0.5); }
    </style>
</head>
<body class="bg-[#020617] text-slate-300 selection:bg-emerald-500/30 selection:text-emerald-200">
    <!-- Navbar -->
    <nav class="bg-[#020617]/80 backdrop-blur-xl border-b border-white/[0.03] sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 lg:px-10">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-gradient-to-tr from-emerald-500 to-teal-400 rounded-2xl flex items-center justify-center shadow-lg shadow-emerald-500/20 rotate-3 transform transition-transform hover:rotate-0">
                        <span class="text-[#020617] font-black text-xl">b</span>
                    </div>
                    <a href="{{ route('books.index') }}" class="text-2xl font-extrabold text-white tracking-tighter lowercase">
                        bacain<span class="text-emerald-500">.</span>
                    </a>
                </div>
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('books.index') }}" class="text-slate-400 hover:text-emerald-400 text-sm font-semibold transition duration-300 tracking-wide uppercase">Library</a>
                    <a href="{{ route('books.create') }}" class="group flex items-center gap-3 bg-white text-slate-950 px-6 py-2.5 rounded-full font-bold hover:bg-emerald-500 hover:text-slate-950 transition duration-500 active:scale-95 shadow-xl">
                        <span class="group-hover:translate-x-0.5 transition-transform">+ New Book</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-6 lg:px-10 py-12">
        @if ($errors->any())
            <div class="mb-10 p-6 bg-red-500/5 border-l-4 border-red-500 rounded-r-2xl animate-in slide-in-from-left duration-500">
                <div class="text-red-400 font-bold mb-3 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    Action Required
                </div>
                <ul class="text-red-300/70 text-sm space-y-1 ml-7">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="mb-10 p-6 bg-emerald-500/5 border-l-4 border-emerald-500 rounded-r-2xl animate-in slide-in-from-left duration-500">
                <div class="text-emerald-400 font-bold flex items-center gap-3">
                    <div class="w-8 h-8 bg-emerald-500/20 rounded-full flex items-center justify-center text-xs">✓</div>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-[#020617] border-t border-white/[0.03] mt-32 py-20">
        <div class="max-w-7xl mx-auto px-6 lg:px-10 flex flex-col items-center">
            <div class="flex items-center space-x-4 mb-8">
                <div class="w-8 h-8 bg-slate-800 rounded-lg flex items-center justify-center">
                    <span class="text-emerald-500 font-black text-xs lowercase">b</span>
                </div>
                <span class="text-xl font-bold text-white tracking-tighter lowercase">bacain<span class="text-emerald-500">.</span></span>
            </div>
            <div class="text-center text-slate-500 text-sm font-medium">
                <p>&copy; 2026 bacain. All rights reserved.</p>
                <div class="mt-4 flex gap-6 justify-center">
                    <a href="#" class="hover:text-emerald-500 transition">GitHub</a>
                    <a href="#" class="hover:text-emerald-500 transition">Documentation</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/scripts.js') }}"></script>
</body>
</html>
