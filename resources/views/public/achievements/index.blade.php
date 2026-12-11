@extends('layouts.public')

@section('title', 'Basis Data Prestasi Siswa - SMP Negeri 2 Tarogong Kidul')

@section('content')

@php
    $achievementPhotos = [
        'https://images.unsplash.com/photo-1567427017947-545c5f8d16ad?auto=format&fit=crop&w=1000&q=80',
        'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=1000&q=80',
        'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1000&q=80',
        'https://images.unsplash.com/photo-1517486808906-6ca8b3f04846?auto=format&fit=crop&w=1000&q=80',
        'https://images.unsplash.com/photo-1543269865-cbf427effbad?auto=format&fit=crop&w=1000&q=80',
        'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1000&q=80',
        'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1000&q=80',
    ];
@endphp

    <!-- Clean Photographic Banner -->
    <section class="relative h-[260px] sm:h-[320px] bg-slate-900 flex items-center overflow-hidden">
        <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=2000&q=80" 
             alt="Basis Data Prestasi Siswa" 
             class="absolute inset-0 w-full h-full object-cover object-center grayscale contrast-110">
        <div class="absolute inset-0 bg-slate-950/60"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="max-w-2xl space-y-2">
                <span class="inline-block px-3 py-1 rounded bg-[#1a6a90] text-white text-[10px] font-bold uppercase tracking-widest">
                    Galeri & Portofolio Kejuaraan
                </span>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">
                    Basis Data Prestasi Siswa
                </h1>
                <p class="text-xs sm:text-sm text-slate-200">
                    Rekapitulasi medali, penghargaan, dan e-portofolio kejuaraan siswa-siswi SMP Negeri 2 Tarogong Kidul.
                </p>
            </div>
        </div>
    </section>

    <!-- Filter & Search Box -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-7 relative z-20">
        <div class="bg-white rounded-xl p-5 shadow-md border border-slate-200/90">
            <form method="GET" action="{{ route('achievements.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 text-xs">
                <div class="sm:col-span-4">
                    <label class="block font-bold text-slate-700 mb-1">Pencarian Nama Siswa / Lomba</label>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Ketik nama siswa atau kejuaraan..." 
                           class="w-full px-3.5 py-2 rounded-lg border border-slate-200 text-xs focus:outline-none focus:border-[#1a6a90]">
                </div>

                <div class="sm:col-span-3">
                    <label class="block font-bold text-slate-700 mb-1">Kategori Bidang</label>
                    <select name="category" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-xs focus:outline-none focus:border-[#1a6a90]">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->slug }}" {{ request('category') === $c->slug ? 'selected' : '' }}>
                                {{ $c->name }} ({{ $c->achievements_count }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label class="block font-bold text-slate-700 mb-1">Tingkat</label>
                    <select name="level" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-xs focus:outline-none focus:border-[#1a6a90]">
                        <option value="">Semua Tingkat</option>
                        @foreach(['Sekolah', 'Kecamatan', 'Kabupaten', 'Provinsi', 'Nasional', 'Internasional'] as $lvl)
                            <option value="{{ $lvl }}" {{ request('level') === $lvl ? 'selected' : '' }}>{{ $lvl }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-1">
                    <label class="block font-bold text-slate-700 mb-1">Tahun</label>
                    <select name="year" class="w-full px-2 py-2 rounded-lg border border-slate-200 text-xs focus:outline-none focus:border-[#1a6a90]">
                        <option value="">Semua</option>
                        @foreach($years as $yr)
                            <option value="{{ $yr }}" {{ request('year') == $yr ? 'selected' : '' }}>{{ $yr }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2 flex items-end gap-2">
                    <button type="submit" class="w-full py-2 px-3 rounded-lg bg-[#1a6a90] hover:bg-[#145270] text-white font-semibold text-xs inline-flex items-center justify-center gap-1.5 transition-colors">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                        <span>Filter</span>
                    </button>
                    @if(request()->anyFilled(['q', 'category', 'level', 'year', 'rank']))
                        <a href="{{ route('achievements.index') }}" class="py-2 px-3 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs text-center">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Achievements Grid -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
        
        <div class="flex items-center justify-between text-xs text-slate-500">
            <span>Menampilkan <strong class="text-slate-900">{{ $achievements->total() }}</strong> arsip prestasi terverifikasi</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($achievements as $idx => $ach)
                @php
                    $photoFile = $ach->files->where('file_type', 'photo')->first();
                    $imgUrl = $photoFile ? asset('storage/' . $photoFile->file_path) : $achievementPhotos[$idx % count($achievementPhotos)];
                @endphp
                <article class="bg-white rounded-xl border border-slate-200/80 overflow-hidden shadow-xs hover:shadow-md transition-all flex flex-col justify-between group">
                    <div>
                        <div class="aspect-[16/10] bg-slate-100 relative overflow-hidden">
                            <img src="{{ $imgUrl }}" alt="{{ $ach->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute top-3 left-3 flex items-center gap-1.5">
                                <span class="px-2.5 py-1 rounded bg-[#1a6a90] text-white text-[10px] font-bold uppercase tracking-wider">
                                    {{ $ach->rank }}
                                </span>
                                <span class="px-2.5 py-1 rounded bg-slate-900/80 text-white text-[10px] font-semibold">
                                    Tingkat {{ $ach->level }}
                                </span>
                            </div>
                        </div>

                        <div class="p-5 space-y-3">
                            <div class="flex items-center justify-between text-[11px] text-slate-400">
                                <span class="inline-flex items-center gap-1 font-medium text-[#1a6a90]">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/></svg>
                                    <span>{{ $ach->category->name ?? 'Kejuaraan' }}</span>
                                </span>
                                <span class="inline-flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                                    <span>{{ $ach->event_date ? $ach->event_date->translatedFormat('d M Y') : '-' }}</span>
                                </span>
                            </div>

                            <h3 class="text-sm font-bold text-slate-900 group-hover:text-[#1a6a90] transition-colors line-clamp-2 leading-snug">
                                <a href="{{ route('achievements.show', $ach->slug) }}">
                                    {{ $ach->title }}
                                </a>
                            </h3>

                            <p class="text-xs text-slate-500 line-clamp-1">
                                Penyelenggara: <strong class="text-slate-700">{{ $ach->organizer ?? '-' }}</strong>
                            </p>

                            <div class="pt-1 space-y-1.5">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Delegasi Peserta Didik:</span>
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach($ach->students as $st)
                                        <a href="{{ route('achievements.student-portfolio', $st->id) }}" 
                                           class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-slate-100 hover:bg-[#1a6a90] text-slate-700 hover:text-white text-[11px] font-semibold border border-slate-200/80 transition-colors">
                                            <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                            <span>{{ $st->name }} ({{ $st->class_name }})</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="px-5 py-3.5 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-slate-400">Tahun {{ $ach->year }}</span>
                        <a href="{{ route('achievements.show', $ach->slug) }}" class="inline-flex items-center gap-1 font-bold text-[#1a6a90] hover:underline">
                            <span>Detail Prestasi</span>
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-3 bg-white rounded-2xl p-14 text-center border border-slate-200 space-y-3">
                    <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center mx-auto">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900">Tidak ada arsip prestasi yang ditemukan</h3>
                    <p class="text-xs text-slate-500 max-w-md mx-auto">
                        Silakan ubah kata kunci pencarian atau reset parameter filter untuk menampilkan seluruh data.
                    </p>
                    <a href="{{ route('achievements.index') }}" class="inline-block px-5 py-2 rounded-md bg-[#1a6a90] text-white font-semibold text-xs">
                        Tampilkan Semua Prestasi
                    </a>
                </div>
            @endforelse
        </div>

        <div class="pt-6">
            {{ $achievements->links() }}
        </div>

    </div>

@endsection
