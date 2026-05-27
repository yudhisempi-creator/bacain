@extends('layouts.app')

@section('title', 'Library - bacain')

@section('content')
    <!-- Hero Header -->
    <div class="mb-24">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-10 border-b border-white/[0.05] pb-16">
            <div class="max-w-2xl">
                <h1 class="text-6xl md:text-7xl font-black text-white tracking-tighter mb-6 leading-none">
                    Digital <span class="text-emerald-500 underline decoration-white/[0.05] underline-offset-8">Curations</span>
                </h1>
                <p class="text-slate-500 text-xl font-medium leading-relaxed">
                    Manage your literary assets with professional precision. A streamlined workspace for your digital library.
                </p>
            </div>
            <div class="flex shrink-0">
                <div class="glass-panel px-10 py-6 rounded-[2rem] flex flex-col items-center justify-center min-w-[180px]">
                    <span class="text-emerald-500 text-5xl font-black leading-none">{{ $books->count() }}</span>
                    <span class="text-slate-600 text-[10px] font-bold uppercase tracking-[0.2em] mt-3">Volumes</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Books Grid -->
    @if ($books->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">
            @foreach ($books as $book)
                <div class="group relative flex flex-col bg-slate-900/20 rounded-[3rem] border border-white/[0.03] hover:border-emerald-500/40 transition-all duration-700 overflow-hidden book-card-shadow">
                    <!-- Action Overlay -->
                    <div class="absolute top-8 right-8 z-20 flex flex-col gap-3 opacity-0 group-hover:opacity-100 transition-all duration-500 translate-x-4 group-hover:translate-x-0">
                        <a href="{{ route('books.edit', $book->id) }}" class="w-12 h-12 bg-white text-slate-900 rounded-2xl flex items-center justify-center hover:bg-emerald-500 transition shadow-2xl">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                        </a>
                        <form action="{{ route('books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Archive this volume?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-12 h-12 bg-red-500/10 text-red-500 rounded-2xl flex items-center justify-center hover:bg-red-500 hover:text-white transition backdrop-blur-md border border-red-500/20">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </form>
                    </div>

                    <!-- Visual Section -->
                    <div class="relative aspect-[3/4] overflow-hidden m-5 rounded-[2.5rem] bg-slate-950">
                        @if ($book->cover)
                            <img src="{{ asset('storage/books/' . $book->cover) }}" alt="{{ $book->title }}" class="w-full h-full object-cover transition duration-[2s] group-hover:scale-110">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <span class="text-slate-800 text-9xl font-black group-hover:text-emerald-500/5 transition-colors">B</span>
                            </div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-transparent to-transparent opacity-90"></div>
                        
                        <!-- Mini Badge -->
                        <div class="absolute bottom-10 left-10">
                            <span class="px-5 py-2 bg-emerald-500 text-slate-950 rounded-xl text-[10px] font-black uppercase tracking-[0.2em] shadow-2xl shadow-emerald-500/40">
                                {{ $book->category }}
                            </span>
                        </div>
                    </div>

                    <!-- Meta Section -->
                    <div class="px-12 pb-12 pt-4 flex-1 flex flex-col">
                        <h3 class="text-3xl font-bold text-white mb-6 line-clamp-2 leading-[1.1] group-hover:text-emerald-400 transition-colors">{{ $book->title }}</h3>
                        
                        <div class="flex items-center gap-8 mb-10 mt-auto border-t border-white/[0.03] pt-8">
                            <div class="flex flex-col">
                                <span class="text-[9px] uppercase tracking-[0.2em] font-black text-slate-600 mb-2">Author</span>
                                <span class="text-base font-bold text-slate-400 truncate max-w-[140px]">{{ $book->author }}</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[9px] uppercase tracking-[0.2em] font-black text-slate-600 mb-2">Year</span>
                                <span class="text-base font-bold text-slate-400">{{ $book->year }}</span>
                            </div>
                        </div>

                        <p class="text-slate-500 text-sm leading-relaxed line-clamp-3 font-medium opacity-50">
                            {{ $book->description }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="py-48 flex flex-col items-center justify-center text-center">
            <div class="w-32 h-32 bg-slate-900 rounded-[3rem] flex items-center justify-center mb-10 border border-white/[0.05] shadow-2xl">
                <span class="text-5xl">📚</span>
            </div>
            <h2 class="text-5xl font-black text-white mb-6 tracking-tight">Library Offline.</h2>
            <p class="text-slate-500 text-xl mb-14 max-w-sm font-medium">Bring your collection to life. Add your first volume to begin.</p>
            <a href="{{ route('books.create') }}" class="bg-emerald-500 text-slate-950 px-12 py-5 rounded-full font-black hover:bg-white transition duration-500 shadow-2xl shadow-emerald-500/30 text-lg">
                + Add Volume
            </a>
        </div>
    @endif
@endsection

