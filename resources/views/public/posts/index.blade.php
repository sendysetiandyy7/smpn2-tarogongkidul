@extends('layouts.public')

@section('title', 'Berita & Pengumuman - SMP Negeri 2 Tarogong Kidul')

@section('content')

@php
    $schoolPhotos = [
        'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1000&q=80',
        'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1000&q=80',
        'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=1000&q=80',
        'https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?auto=format&fit=crop&w=1000&q=80',
        'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1000&q=80',
        'https://images.unsplash.com/photo-1546410531-bb4caa6b424d?auto=format&fit=crop&w=1000&q=80',
    ];
@endphp

    <!-- Clean Photographic Banner -->
    <section class="relative h-[260px] sm:h-[320px] bg-slate-900 flex items-center overflow-hidden">
        <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=2000&q=80" 
             alt="Berita & Pengumuman" 
             class="absolute inset-0 w-full h-full object-cover object-center grayscale contrast-110">
        <div class="absolute inset-0 bg-slate-950/60"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="max-w-2xl space-y-2">
                <span class="inline-block px-3 py-1 rounded bg-[#1a6a90] text-white text-[10px] font-bold uppercase tracking-widest">
                    Informasi Terkini
                </span>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">
                    Berita & Pengumuman Sekolah
                </h1>
                <p class="text-xs sm:text-sm text-slate-200">
                    Publikasi kegiatan akademik, pengumuman resmi, dan liputan aktivitas siswa SMP Negeri 2 Tarogong Kidul.
                </p>
            </div>
        </div>
    </section>

    <!-- Category Filter Bar -->
    <div class="border-b border-slate-200 bg-white sticky top-20 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between overflow-x-auto py-3">
            <div class="flex items-center space-x-2">
                <a href="{{ route('posts.index') }}" 
                   class="px-4 py-1.5 rounded-md text-xs font-semibold transition-colors {{ !request('category') ? 'bg-[#1a6a90] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    Semua Informasi
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('posts.index', ['category' => $cat->slug]) }}" 
                       class="px-4 py-1.5 rounded-md text-xs font-semibold transition-colors {{ request('category') === $cat->slug ? 'bg-[#1a6a90] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                        {{ $cat->name }} ({{ $cat->posts_count }})
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('posts.index') }}" class="hidden sm:flex items-center gap-2">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari berita..." 
                       class="text-xs border border-slate-200 rounded-md px-3 py-1.5 w-52 focus:outline-none focus:border-[#1a6a90]">
                <button type="submit" class="px-3.5 py-1.5 rounded-md bg-[#1a6a90] text-white text-xs font-semibold inline-flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <span>Cari</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Main News Grid -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($posts as $idx => $post)
                @php
                    $thumbUrl = $post->thumbnail ? asset('storage/' . $post->thumbnail) : $schoolPhotos[$idx % count($schoolPhotos)];
                @endphp
                <article class="bg-white rounded-xl border border-slate-200/80 overflow-hidden shadow-xs hover:shadow-md transition-all flex flex-col justify-between group">
                    <div>
                        <div class="aspect-[16/10] bg-slate-100 relative overflow-hidden">
                            <img src="{{ $thumbUrl }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded bg-[#1a6a90] text-white text-[10px] font-bold uppercase tracking-wider">
                                {{ $post->category->name ?? 'Berita' }}
                            </span>
                        </div>

                        <div class="p-5 space-y-2.5">
                            <div class="flex items-center gap-4 text-[11px] text-slate-400">
                                <span class="inline-flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-[#1a6a90]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                                    <span>{{ $post->published_at ? $post->published_at->translatedFormat('d F Y') : '-' }}</span>
                                </span>
                                <span class="inline-flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-[#1a6a90]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                    <span>{{ $post->user->name ?? 'Humas' }}</span>
                                </span>
                            </div>

                            <h2 class="text-sm font-bold text-slate-900 group-hover:text-[#1a6a90] transition-colors line-clamp-2 leading-snug">
                                <a href="{{ route('posts.show', $post->slug) }}">
                                    {{ $post->title }}
                                </a>
                            </h2>

                            <p class="text-xs text-slate-500 line-clamp-3 leading-relaxed">
                                {{ $post->excerpt }}
                            </p>
                        </div>
                    </div>

                    <div class="px-5 py-3.5 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="inline-flex items-center gap-1 text-slate-400">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                            <span>{{ $post->views }} tayangan</span>
                        </span>
                        <a href="{{ route('posts.show', $post->slug) }}" class="inline-flex items-center gap-1 font-bold text-[#1a6a90] hover:underline">
                            <span>Selengkapnya</span>
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-3 p-12 text-center bg-slate-50 rounded-xl border border-slate-200 text-xs text-slate-500">
                    Tidak ada artikel berita yang ditemukan.
                </div>
            @endforelse
        </div>

        <div class="pt-8">
            {{ $posts->links() }}
        </div>
    </div>

@endsection
