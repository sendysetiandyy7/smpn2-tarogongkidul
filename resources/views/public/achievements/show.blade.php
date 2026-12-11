@extends('layouts.public')

@section('title', $achievement->title . ' - Prestasi SMP Negeri 2 Tarogong Kidul')

@section('content')

@php
    $achievementPhotos = [
        'https://images.unsplash.com/photo-1567427017947-545c5f8d16ad?auto=format&fit=crop&w=1000&q=80',
        'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=1000&q=80',
        'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1000&q=80',
    ];
    $defaultImg = $achievementPhotos[$achievement->id % count($achievementPhotos)];
@endphp

    <!-- Clean Photographic Banner -->
    <section class="relative h-[260px] sm:h-[300px] bg-slate-900 flex items-center overflow-hidden">
        <img src="{{ $defaultImg }}" alt="{{ $achievement->title }}" class="absolute inset-0 w-full h-full object-cover object-center grayscale contrast-110">
        <div class="absolute inset-0 bg-slate-950/65"></div>

        <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 w-full space-y-2.5">
            <a href="{{ route('achievements.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-200 hover:text-white transition-colors">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                <span>Kembali ke Katalog Prestasi</span>
            </a>

            <div class="flex flex-wrap items-center gap-2 pt-1">
                <span class="px-3 py-1 rounded bg-[#1a6a90] text-white text-xs font-bold uppercase">
                    {{ $achievement->rank }}
                </span>
                <span class="px-3 py-1 rounded bg-white/15 text-white text-xs font-semibold">
                    Tingkat {{ $achievement->level }}
                </span>
                <span class="text-xs text-slate-300">
                    • {{ $achievement->category->name ?? 'Kejuaraan' }}
                </span>
            </div>

            <h1 class="text-2xl sm:text-4xl font-extrabold text-white tracking-tight leading-tight">
                {{ $achievement->title }}
            </h1>
        </div>
    </section>

    <!-- Main Detail Content -->
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
        
        <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-8">
            
            <!-- Metadata Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-5 p-5 rounded-xl bg-[#F8FAFC] border border-slate-200/70 text-xs">
                <div class="space-y-1">
                    <span class="text-slate-400 block">Peringkat / Penghargaan</span>
                    <span class="font-extrabold text-sm text-[#1a6a90] block">{{ $achievement->rank }}</span>
                </div>
                <div class="space-y-1">
                    <span class="text-slate-400 block">Tingkat Wilayah</span>
                    <span class="font-extrabold text-sm text-slate-900 block">{{ $achievement->level }}</span>
                </div>
                <div class="space-y-1">
                    <span class="text-slate-400 block">Tanggal Pelaksanaan</span>
                    <span class="font-bold text-slate-800 block">{{ $achievement->event_date ? $achievement->event_date->translatedFormat('d F Y') : '-' }}</span>
                </div>
                <div class="space-y-1">
                    <span class="text-slate-400 block">Penyelenggara</span>
                    <span class="font-bold text-slate-800 block">{{ $achievement->organizer ?? '-' }}</span>
                </div>
            </div>

            <!-- Description -->
            @if($achievement->description)
                <div class="space-y-2.5">
                    <h2 class="text-base font-extrabold text-slate-900">Deskripsi & Ringkasan Kejuaraan</h2>
                    <div class="text-xs sm:text-sm text-slate-600 leading-[1.8] space-y-3">
                        {!! nl2br(e($achievement->description)) !!}
                    </div>
                </div>
            @endif

            <!-- Student Participants -->
            <div class="space-y-4 pt-6 border-t border-slate-100">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Delegasi Peserta Didik Peraih Prestasi</h2>
                        <p class="text-xs text-slate-500">Klik tombol E-Portofolio untuk melihat rekam jejak prestasi individu siswa.</p>
                    </div>
                    <span class="text-xs font-semibold text-slate-400">{{ $achievement->students->count() }} Peserta</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($achievement->students as $st)
                        <div class="p-4 rounded-xl bg-[#F8FAFC] border border-slate-200/80 flex items-center justify-between gap-4">
                            <div class="space-y-0.5">
                                <div class="font-bold text-sm text-slate-900">{{ $st->name }}</div>
                                <div class="text-xs text-slate-500">NISN: {{ $st->nisn }} • Kelas {{ $st->class_name }}</div>
                                <div class="text-[11px] font-semibold text-[#1a6a90]">Peran: {{ $st->pivot->role_in_team ?? 'Peserta' }}</div>
                            </div>
                            <a href="{{ route('achievements.student-portfolio', $st->id) }}" 
                               class="px-3.5 py-2 rounded-lg bg-[#1a6a90] hover:bg-[#145270] text-white font-semibold text-xs inline-flex items-center gap-1.5 shrink-0 transition-colors">
                                <span>E-Portofolio</span>
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Documentation Photo & Certificate -->
            <div class="space-y-4 pt-6 border-t border-slate-100">
                <h2 class="text-base font-extrabold text-slate-900">Dokumentasi Kegiatan & Sertifikat</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    @forelse($achievement->files as $file)
                        <div class="bg-[#F8FAFC] rounded-xl p-3 border border-slate-200/80 space-y-2">
                            <div class="aspect-video rounded-lg overflow-hidden bg-slate-900">
                                <img src="{{ asset('storage/' . $file->file_path) }}" alt="{{ $file->caption ?? 'Dokumentasi' }}" class="w-full h-full object-cover">
                            </div>
                            <div class="flex items-center justify-between text-xs px-1">
                                <span class="font-bold text-slate-800">{{ $file->file_type === 'certificate' ? 'Piagam Sertifikat' : 'Foto Dokumentasi' }}</span>
                                <span class="text-slate-500 text-[11px]">{{ $file->caption ?? 'Terverifikasi' }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="bg-[#F8FAFC] rounded-xl p-3 border border-slate-200/80 space-y-2">
                            <div class="aspect-video rounded-lg overflow-hidden bg-slate-900">
                                <img src="{{ $defaultImg }}" alt="Dokumentasi Kejuaraan" class="w-full h-full object-cover">
                            </div>
                            <div class="flex items-center justify-between text-xs px-1">
                                <span class="font-bold text-slate-800">Foto Dokumentasi Penyerahan</span>
                                <span class="text-slate-500 text-[11px]">Arsip Kesiswaan</span>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>

        <!-- Related Achievements -->
        @if($relatedAchievements->count() > 0)
            <div class="space-y-4">
                <h2 class="text-lg font-extrabold text-slate-900">Prestasi Terkait Lainnya</h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    @foreach($relatedAchievements as $rel)
                        <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-2xs hover:shadow-md transition-all flex flex-col justify-between space-y-3">
                            <div class="space-y-1.5">
                                <span class="inline-block px-2 py-0.5 rounded bg-slate-100 text-[#1a6a90] text-[10px] font-bold">
                                    {{ $rel->rank }} • {{ $rel->level }}
                                </span>
                                <h3 class="font-bold text-sm text-slate-900 line-clamp-2 leading-snug">
                                    <a href="{{ route('achievements.show', $rel->slug) }}" class="hover:text-[#1a6a90]">
                                        {{ $rel->title }}
                                    </a>
                                </h3>
                            </div>
                            <a href="{{ route('achievements.show', $rel->slug) }}" class="inline-flex items-center gap-1 text-xs font-bold text-[#1a6a90] hover:underline">
                                <span>Lihat Detail</span>
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>

@endsection
