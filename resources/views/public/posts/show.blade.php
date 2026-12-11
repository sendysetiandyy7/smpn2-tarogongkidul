@extends('layouts.public')

@section('title', $post->title . ' - SMP Negeri 2 Tarogong Kidul')

@section('content')

@php
    $schoolPhotos = [
        'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1000&q=80',
        'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1000&q=80',
        'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=1000&q=80',
    ];
    $thumbUrl = $post->thumbnail ? asset('storage/' . $post->thumbnail) : $schoolPhotos[$post->id % count($schoolPhotos)];
@endphp

    <!-- Clean Photographic Banner -->
    <section class="relative h-[260px] sm:h-[300px] bg-slate-900 flex items-center overflow-hidden">
        <img src="{{ $thumbUrl }}" alt="{{ $post->title }}" class="absolute inset-0 w-full h-full object-cover object-center grayscale contrast-110">
        <div class="absolute inset-0 bg-slate-950/65"></div>

        <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 w-full space-y-2.5">
            <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-200 hover:text-white transition-colors">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                <span>Kembali ke Berita & Pengumuman</span>
            </a>

            <div class="flex flex-wrap items-center gap-3 pt-1 text-xs text-slate-300">
                <span class="px-2.5 py-1 rounded bg-[#1a6a90] text-white text-[10px] font-bold uppercase">
                    {{ $post->category->name ?? 'Berita' }}
                </span>
                <span class="inline-flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                    <span>{{ $post->published_at ? $post->published_at->translatedFormat('d F Y') : '-' }}</span>
                </span>
                <span class="inline-flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                    <span>{{ $post->views }} tayangan</span>
                </span>
            </div>

            <h1 class="text-2xl sm:text-4xl font-extrabold text-white tracking-tight leading-tight">
                {{ $post->title }}
            </h1>
        </div>
    </section>

    <!-- Article Body -->
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
        
        <article class="bg-white rounded-2xl p-6 sm:p-10 border border-slate-200/80 shadow-xs space-y-6">
            <div class="aspect-video rounded-xl overflow-hidden bg-slate-100">
                <img src="{{ $thumbUrl }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
            </div>

            <div class="text-xs sm:text-sm text-slate-700 leading-[1.8] space-y-4 pt-2">
                {!! $post->content !!}
            </div>

            <div class="pt-6 border-t border-slate-100 flex flex-wrap items-center justify-between gap-4 text-xs text-slate-500">
                <div class="inline-flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-[#1a6a90]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    <span>Penulis: <strong class="text-slate-900">{{ $post->user->name ?? 'Humas SMPN 2 Tarogong Kidul' }}</strong></span>
                </div>
                <button onclick="navigator.clipboard.writeText(window.location.href); alert('Tautan berita berhasil disalin!');" 
                        class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 rounded-lg text-slate-800 font-semibold inline-flex items-center gap-1.5 transition-colors">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" x2="15.42" y1="13.51" y2="17.49"/><line x1="15.41" x2="8.59" y1="6.51" y2="10.49"/></svg>
                    <span>Salin Tautan</span>
                </button>
            </div>
        </article>

        @if($relatedPosts->count() > 0)
            <div class="space-y-4">
                <h2 class="text-lg font-extrabold text-slate-900">Berita Terkait Lainnya</h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    @foreach($relatedPosts as $rel)
                        <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-2xs hover:shadow-md transition-all space-y-2">
                            <span class="text-[11px] text-slate-400 block">
                                {{ $rel->published_at ? $rel->published_at->translatedFormat('d M Y') : '-' }}
                            </span>
                            <h3 class="font-bold text-sm text-slate-900 line-clamp-2 leading-snug">
                                <a href="{{ route('posts.show', $rel->slug) }}" class="hover:text-[#1a6a90]">
                                    {{ $rel->title }}
                                </a>
                            </h3>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>

@endsection
