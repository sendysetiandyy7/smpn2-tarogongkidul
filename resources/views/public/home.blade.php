@extends('layouts.public')

@section('title', 'Beranda - SMP Negeri 2 Tarogong Kidul')

@section('content')

@php
    // Curated realistic educational & competition photography pool (ensures zero empty placeholder boxes)
    $schoolPhotos = [
        'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1000&q=80',
        'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1000&q=80',
        'https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=1000&q=80',
        'https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?auto=format&fit=crop&w=1000&q=80',
        'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1000&q=80',
        'https://images.unsplash.com/photo-1546410531-bb4caa6b424d?auto=format&fit=crop&w=1000&q=80',
        'https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=1000&q=80',
        'https://images.unsplash.com/photo-1529390079861-591de354faf5?auto=format&fit=crop&w=1000&q=80',
    ];

    $achievementPhotos = [
        'https://images.unsplash.com/photo-1578269174936-2709b6aeb913?auto=format&fit=crop&w=1000&q=80',
        'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=1000&q=80',
        'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1000&q=80',
        'https://images.unsplash.com/photo-1517486808906-6ca8b3f04846?auto=format&fit=crop&w=1000&q=80',
        'https://images.unsplash.com/photo-1543269865-cbf427effbad?auto=format&fit=crop&w=1000&q=80',
        'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1000&q=80',
        'https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=1000&q=80',
    ];

    $principalPortraits = [
        'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=600&q=80',
    ];
@endphp

    <!-- 1. HERO BANNER SLIDER (SMAN 1 Denpasar Clean Photographic Banner) -->
    <section class="relative bg-slate-900 overflow-hidden" 
             x-data="{ 
                activeSlide: 0, 
                slides: [
                    {
                        title: 'Membentuk Generasi\nUnggul & Berkarakter',
                        subtitle: 'SMP Negeri 2 Tarogong Kidul — Satuan Pendidikan Terakreditasi A',
                        image: '{{ asset('images/banners/hero-1.jpg') }}'
                    },
                    {
                        title: 'Mengukir Prestasi\ndi Kancah Nasional',
                        subtitle: 'Wadah Pembinaan Akademik, Sains, Olahraga, dan Seni Budaya',
                        image: '{{ asset('images/banners/hero-2.jpg') }}'
                    },
                    {
                        title: 'Lingkungan Belajar\nInklusif & Modern',
                        subtitle: 'Menyiapkan Pemimpin Masa Depan yang Berdaya Saing Global',
                        image: '{{ asset('images/banners/hero-3.jpg') }}'
                    }
                ],
                init() {
                    setInterval(() => {
                        this.activeSlide = (this.activeSlide + 1) % this.slides.length;
                    }, 6500);
                }
             }">
        
        <div class="relative h-[360px] sm:h-[440px] lg:h-[480px] w-full">
            <template x-for="(slide, index) in slides" :key="index">
                <div x-show="activeSlide === index"
                     x-transition:enter="transition ease-out duration-500"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-300"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="absolute inset-0">
                    <img :src="slide.image" :alt="slide.title" class="w-full h-full object-cover object-center brightness-95">
                    <div class="absolute inset-0 bg-gradient-to-r from-slate-950/85 via-slate-950/50 to-slate-950/25"></div>
                </div>
            </template>

            <!-- Hero Text Content -->
            <div class="relative z-10 max-w-7xl mx-auto px-12 sm:px-16 lg:px-20 h-full flex flex-col justify-center">
                <div class="max-w-xl space-y-3">
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight leading-tight whitespace-pre-line"
                        x-text="slides[activeSlide].title">
                        Membentuk Generasi Unggul & Berkarakter
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-200 font-medium"
                       x-text="slides[activeSlide].subtitle">
                        SMP Negeri 2 Tarogong Kidul — Satuan Pendidikan Terakreditasi A
                    </p>
                </div>
            </div>

            <!-- Slide Dots Indicator -->
            <div class="absolute bottom-4 left-1/2 -translate-x-1/2 z-20 flex items-center space-x-2">
                <template x-for="(slide, index) in slides" :key="index">
                    <button @click="activeSlide = index" 
                            :class="activeSlide === index ? 'w-8 bg-white' : 'w-2 bg-white/40 hover:bg-white/70'"
                            class="h-2 rounded-full transition-all duration-300"
                            :aria-label="'Slide ' + (index + 1)"></button>
                </template>
            </div>

            <!-- Left Slider Button -->
            <button @click="activeSlide = activeSlide === 0 ? slides.length - 1 : activeSlide - 1" 
                    aria-label="Slide Sebelumnya"
                    class="absolute left-3 sm:left-5 top-1/2 -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-slate-900/50 hover:bg-[#1a6a90] text-white flex items-center justify-center transition-colors">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
            </button>

            <!-- Right Slider Button -->
            <button @click="activeSlide = activeSlide === slides.length - 1 ? 0 : activeSlide + 1" 
                    aria-label="Slide Berikutnya"
                    class="absolute right-3 sm:right-5 top-1/2 -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-slate-900/50 hover:bg-[#1a6a90] text-white flex items-center justify-center transition-colors">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
            </button>
        </div>
    </section>

    <!-- 2. SAMBUTAN KEPALA SEKOLAH (SMAN 1 Denpasar Circular Ring Portrait + Off-White Section) -->
    <section class="relative bg-transparent py-16 lg:py-24 overflow-hidden border-b border-slate-200/60">
        <!-- Subtle Decorative Dot Pattern Top-Right -->
        <div class="absolute top-6 right-6 opacity-25 pointer-events-none hidden lg:block">
            <svg width="120" height="120" fill="none" viewBox="0 0 120 120">
                <pattern id="dots-top" x="0" y="0" width="16" height="16" patternUnits="userSpaceOnUse">
                    <circle cx="2" cy="2" r="1.5" class="text-slate-400" fill="currentColor" />
                </pattern>
                <rect width="120" height="120" fill="url(#dots-top)" />
            </svg>
        </div>

        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- Left Column: Artistic Circular Ring Frame & Nameplate (5 cols) -->
                <div class="lg:col-span-5 flex flex-col items-center">
                    <div class="relative w-64 h-64 sm:w-72 sm:h-72 flex items-center justify-center">
                        <!-- Outer Decorative Concentric Rings -->
                        <div class="absolute inset-0 rounded-full border border-amber-700/25 scale-105"></div>
                        <div class="absolute inset-2 rounded-full border border-amber-700/35"></div>
                        <!-- Dark Navy Crescent Accent Top-Right -->
                        <div class="absolute -top-2 -right-2 w-28 h-28 rounded-full bg-[#1a6a90]/85 -z-0"></div>
                        <!-- Decorative Small Circles -->
                        <div class="absolute top-4 left-2 w-6 h-6 rounded-full bg-amber-600/30"></div>
                        <div class="absolute top-12 -left-2 w-3 h-3 rounded-full bg-[#1a6a90]"></div>
                        <div class="absolute bottom-8 left-0 w-7 h-7 rounded-full bg-amber-700/30"></div>

                        <!-- Main Circular Portrait -->
                        <div class="relative z-10 w-56 h-56 sm:w-64 sm:h-64 rounded-full overflow-hidden border-4 border-white shadow-lg bg-slate-200">
                            @if($sambutan && $sambutan->image)
                                <img src="{{ asset('storage/' . $sambutan->image) }}" alt="{{ $currentPrincipal->name ?? 'Kepala Sekolah' }}" class="w-full h-full object-cover object-top">
                            @elseif($currentPrincipal && $currentPrincipal->photo)
                                <img src="{{ asset('storage/' . $currentPrincipal->photo) }}" alt="{{ $currentPrincipal->name }}" class="w-full h-full object-cover object-top">
                            @else
                                <img src="{{ $principalPortraits[0] }}" alt="{{ $currentPrincipal->name ?? 'Kepala Sekolah' }}" class="w-full h-full object-cover object-top">
                            @endif
                        </div>
                    </div>

                    <!-- Curved Accent Line & Floating Name Card -->
                    <div class="w-64 h-1 bg-[#1a6a90] rounded-full -mt-2 relative z-20"></div>
                    <div class="bg-white px-6 py-3 rounded-lg shadow-sm border border-slate-200/80 text-center mt-3">
                        <div class="font-extrabold text-xs sm:text-sm text-slate-900 tracking-wide uppercase">
                            {{ $currentPrincipal->name ?? 'Drs. H. Dadang Sutisna, M.Pd.' }}
                        </div>
                        <div class="text-[11px] text-slate-500 font-medium mt-0.5">
                            Kepala Sekolah
                        </div>
                    </div>
                </div>

                <!-- Right Column: Welcome Text & Royal Blue Button (7 cols) -->
                <div class="lg:col-span-7 space-y-4">
                    <span class="text-xs font-semibold text-slate-400 tracking-wide block">
                        Sambutan
                    </span>
                    <div class="text-xs sm:text-[13px] text-slate-600 leading-[1.8] space-y-4">
                        @if($sambutan && $sambutan->content)
                            {!! nl2br(e(Str::limit($sambutan->content, 680))) !!}
                        @else
                            <p>
                                Puji syukur kita panjatkan ke hadirat Tuhan Yang Maha Esa karena atas rahmat dan karunia-Nya, kita dapat terus hadir memberikan layanan pendidikan terbaik melalui portal informasi terpadu SMP Negeri 2 Tarogong Kidul. Website ini merupakan wujud transparansi, akuntabilitas, serta jembatan komunikasi resmi antara sekolah, peserta didik, orang tua, dan masyarakat luas.
                            </p>
                            <p>
                                Kami berharap kehadiran sistem informasi yang mengintegrasikan profil akademik, dokumentasi sejarah kepemimpinan kepala sekolah, serta basis data prestasi siswa ini dapat menginspirasi seluruh warga sekolah untuk terus berkarya dan berprestasi di tingkat daerah, nasional, maupun internasional.
                            </p>
                        @endif
                    </div>
                    <div class="pt-2">
                        <a href="{{ route('profile') }}" 
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md bg-[#1a6a90] hover:bg-[#145270] text-white font-semibold text-xs transition-colors shadow-xs">
                            <span>Selengkapnya</span>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 3. INFORMASI TERKINI: BERITA & PRESTASI (Interactive Tabbed Filter + Staggered Cards) -->
    <section class="py-16 lg:py-20 bg-transparent border-b border-slate-200/60" x-data="{ filterTab: 'all' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            
            <!-- Section Heading & Interactive Filter -->
            <div class="text-center space-y-3">
                <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-widest block">
                    Informasi Terkini
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Berita & Prestasi Terbaru
                </h2>

                <!-- Interactive Filter Tabs -->
                <div class="inline-flex items-center p-1 rounded-xl bg-slate-100/90 border border-slate-200/80 gap-1 text-xs font-semibold">
                    <button @click="filterTab = 'all'" 
                            :class="filterTab === 'all' ? 'bg-[#1a6a90] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                            class="px-4 py-1.5 rounded-lg transition-all duration-200">
                        Semua Informasi
                    </button>
                    <button @click="filterTab = 'posts'" 
                            :class="filterTab === 'posts' ? 'bg-[#1a6a90] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                            class="px-4 py-1.5 rounded-lg transition-all duration-200">
                        Warta & Pengumuman
                    </button>
                    <button @click="filterTab = 'achievements'" 
                            :class="filterTab === 'achievements' ? 'bg-[#1a6a90] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900'"
                            class="px-4 py-1.5 rounded-lg transition-all duration-200">
                        Prestasi Siswa
                    </button>
                </div>
            </div>

            <!-- ROW 1: Top 3 News Cards -->
            <div x-show="filterTab === 'all' || filterTab === 'posts'" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-3"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($posts->take(3) as $index => $post)
                    @php
                        $thumb = $post->thumbnail ? asset('storage/' . $post->thumbnail) : $schoolPhotos[$index % count($schoolPhotos)];
                    @endphp
                    <article class="reveal-item bg-white rounded-xl border border-slate-200/80 overflow-hidden shadow-xs hover:shadow-md transition-all flex flex-col group">
                        <div class="aspect-[16/10] bg-slate-100 relative overflow-hidden">
                            <img src="{{ $thumb }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded bg-[#1a6a90] text-white text-[10px] font-bold uppercase tracking-wider">
                                {{ $post->category->name ?? 'Berita' }}
                            </span>
                        </div>

                        <div class="p-5 flex-grow flex flex-col justify-between space-y-3">
                            <div class="space-y-2">
                                <div class="flex items-center gap-4 text-[11px] text-slate-400">
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5 text-[#1a6a90]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                                        <span>{{ $post->published_at ? $post->published_at->translatedFormat('d F Y') : now()->translatedFormat('d F Y') }}</span>
                                    </span>
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5 text-[#1a6a90]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                        <span>{{ $post->user->name ?? 'Humas' }}</span>
                                    </span>
                                </div>

                                <h3 class="text-sm font-bold text-slate-900 group-hover:text-[#1a6a90] transition-colors line-clamp-2 leading-snug">
                                    <a href="{{ route('posts.show', $post->slug) }}">
                                        {{ $post->title }}
                                    </a>
                                </h3>

                                <p class="text-xs text-slate-500 line-clamp-3 leading-relaxed">
                                    {{ $post->excerpt }}
                                </p>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- ROW 2: Asymmetric Featured Achievement Banner (Left 8 Cols) + Compact Side List (Right 4 Cols) -->
            @php
                $featuredAchievement = $achievements->first();
                $featuredPhoto = ($featuredAchievement && $featuredAchievement->files->where('file_type', 'photo')->first())
                    ? asset('storage/' . $featuredAchievement->files->where('file_type', 'photo')->first()->file_path)
                    : $achievementPhotos[0];
            @endphp
            <div x-show="filterTab === 'all' || filterTab === 'achievements'" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-3"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                
                <!-- Left Featured Large Card (8 cols) -->
                <div class="lg:col-span-8">
                    @if($featuredAchievement)
                        <a href="{{ route('achievements.show', $featuredAchievement->slug) }}" 
                           class="block relative rounded-2xl overflow-hidden h-full min-h-[320px] sm:min-h-[380px] group shadow-sm">
                            <img src="{{ $featuredPhoto }}" alt="{{ $featuredAchievement->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-900/40 to-transparent"></div>

                            <span class="absolute top-4 left-4 px-3 py-1 rounded bg-[#1a6a90] text-white text-[10px] font-bold uppercase tracking-wider">
                                Prestasi Utama • {{ $featuredAchievement->rank }}
                            </span>

                            <div class="absolute bottom-0 inset-x-0 p-6 sm:p-8 space-y-2">
                                <h3 class="text-lg sm:text-2xl font-extrabold text-white leading-snug group-hover:text-blue-200 transition-colors">
                                    {{ $featuredAchievement->title }} — Tingkat {{ $featuredAchievement->level }} ({{ $featuredAchievement->organizer }})
                                </h3>
                                <div class="flex items-center gap-3 text-xs text-slate-300">
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                                        <span>{{ $featuredAchievement->event_date ? $featuredAchievement->event_date->translatedFormat('d F Y') : '-' }}</span>
                                    </span>
                                    @if($featuredAchievement->students->count() > 0)
                                        <span>•</span>
                                        <span>Delegasi: {{ $featuredAchievement->students->pluck('name')->join(', ') }}</span>
                                    @endif
                                </div>
                            </div>
                        </a>
                    @endif
                </div>

                <!-- Right Side Stack List (4 cols) -->
                <div class="lg:col-span-4 flex flex-col justify-between space-y-3">
                    @foreach($achievements->slice(1, 4) as $idx => $sideAch)
                        @php
                            $sideThumb = $sideAch->files->where('file_type', 'photo')->first()
                                ? asset('storage/' . $sideAch->files->where('file_type', 'photo')->first()->file_path)
                                : $achievementPhotos[($idx + 1) % count($achievementPhotos)];
                        @endphp
                        <a href="{{ route('achievements.show', $sideAch->slug) }}" 
                           class="flex items-center gap-3.5 p-2 rounded-xl hover:bg-slate-50 transition-colors group">
                            <div class="w-24 h-20 rounded-lg overflow-hidden bg-slate-100 shrink-0">
                                <img src="{{ $sideThumb }}" alt="{{ $sideAch->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            </div>
                            <div class="space-y-1 min-w-0">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-[#1a6a90] block">
                                    {{ $sideAch->rank }} • {{ $sideAch->level }}
                                </span>
                                <h4 class="text-xs font-bold text-slate-800 group-hover:text-[#1a6a90] transition-colors line-clamp-2 leading-snug">
                                    {{ $sideAch->title }}
                                </h4>
                                <div class="flex items-center gap-1 text-[10px] text-slate-400">
                                    <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                                    <span>{{ $sideAch->event_date ? $sideAch->event_date->translatedFormat('d M Y') : '-' }}</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

            </div>

            <!-- ROW 3: Bottom 3 Achievement / News Cards -->
            <div x-show="filterTab === 'all' || filterTab === 'achievements'" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-3"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($achievements->slice(0, 3) as $idx => $achCard)
                    @php
                        $cardImg = $achCard->files->where('file_type', 'photo')->first()
                            ? asset('storage/' . $achCard->files->where('file_type', 'photo')->first()->file_path)
                            : $schoolPhotos[($idx + 3) % count($schoolPhotos)];
                    @endphp
                    <article class="reveal-item bg-white rounded-xl border border-slate-200/80 overflow-hidden shadow-xs hover:shadow-md transition-all flex flex-col group">
                        <div class="aspect-[16/10] bg-slate-100 relative overflow-hidden">
                            <img src="{{ $cardImg }}" alt="{{ $achCard->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <span class="absolute bottom-3 left-3 px-2.5 py-1 rounded bg-[#1a6a90] text-white text-[10px] font-bold uppercase tracking-wider">
                                {{ $achCard->rank }}
                            </span>
                        </div>

                        <div class="relative p-5 flex-grow flex flex-col justify-between space-y-3">
                            <!-- Overlapping School Logo Badge (SMAN 1 Denpasar Style) -->
                            <div class="absolute right-4 -top-6 w-11 h-11 rounded-full bg-white p-1 border border-slate-200 shadow-md flex items-center justify-center overflow-hidden">
                                <img src="{{ asset('images/logo-smpn2.jpg') }}" alt="Logo SMPN 2 Tarogong Kidul" class="w-full h-full object-contain">
                            </div>
                            <div class="space-y-2">
                                <div class="flex items-center gap-4 text-[11px] text-slate-400">
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5 text-[#1a6a90]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                                        <span>{{ $achCard->event_date ? $achCard->event_date->translatedFormat('d F Y') : '-' }}</span>
                                    </span>
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5 text-[#1a6a90]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/></svg>
                                        <span>Tingkat {{ $achCard->level }}</span>
                                    </span>
                                </div>

                                <h3 class="text-sm font-bold text-slate-900 group-hover:text-[#1a6a90] transition-colors line-clamp-2 leading-snug">
                                    <a href="{{ route('achievements.show', $achCard->slug) }}">
                                        {{ $achCard->title }}
                                    </a>
                                </h3>

                                <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">
                                    {{ $achCard->description }}
                                </p>
                            </div>

                            @if($achCard->students->first())
                                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                                    <a href="{{ route('achievements.student-portfolio', $achCard->students->first()->id) }}" class="text-slate-600 hover:text-[#1a6a90] font-semibold inline-flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5 text-[#1a6a90]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                        <span>{{ $achCard->students->first()->name }} ({{ $achCard->students->first()->class_name }})</span>
                                    </a>
                                </div>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- Centered Action Button -->
            <div class="text-center pt-2">
                <a href="{{ route('posts.index') }}" 
                   class="inline-flex items-center gap-2 px-6 py-2.5 rounded-md bg-[#1a6a90] hover:bg-[#145270] text-white font-semibold text-xs transition-colors shadow-xs">
                    <span>Lihat Semua Berita</span>
                </a>
            </div>

        </div>
    </section>

    <!-- 4. POJOK HISTORI KEPALA SEKOLAH (SMAN 1 Denpasar Stacked Gallery Card Style) -->
    <section class="py-16 bg-transparent border-b border-slate-200/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            
            <!-- Centered Heading -->
            <div class="text-center space-y-1">
                <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-widest block">
                    Arsip Kepemimpinan Sekolah
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Pojok Histori Kepala Sekolah
                </h2>
                <p class="text-xs text-slate-500">
                    Jejak rekam pengabdian kepala sekolah dari masa ke masa di SMP Negeri 2 Tarogong Kidul
                </p>
            </div>

            <!-- Stacked Cards Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-7">
                @foreach($principals->take(4) as $pIndex => $p)
                    @php
                        $pPhoto = $p->photo ? asset('storage/' . $p->photo) : $principalPortraits[$pIndex % count($principalPortraits)];
                        $periodText = $p->periods->first() 
                            ? $p->periods->first()->period_start . ' - ' . ($p->periods->first()->period_end ?? 'Sekarang') 
                            : 'Masa Bakti';
                    @endphp
                    <a href="{{ route('principals.show', $p->id) }}" class="reveal-item group block">
                        <div class="bg-white rounded-2xl border border-slate-200/90 p-3.5 shadow-xs hover:shadow-lg hover:-translate-y-1 transition-all duration-300 space-y-3.5">
                            <!-- Stacked Image Effect -->
                            <div class="relative pt-2 px-1">
                                <div class="absolute top-0 inset-x-4 h-full rounded-xl bg-slate-200 -rotate-2 transition-transform group-hover:-rotate-3"></div>
                                <div class="relative aspect-[4/3] rounded-xl overflow-hidden bg-slate-100 shadow-xs">
                                    <img src="{{ $pPhoto }}" alt="{{ $p->name }}" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                                </div>
                            </div>

                            <div class="px-1 space-y-1">
                                <div class="flex items-center gap-1.5 text-[11px] text-[#1a6a90] font-semibold">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                    <span>Periode {{ $periodText }}</span>
                                </div>
                                <h3 class="text-sm font-bold text-slate-900 group-hover:text-[#1a6a90] transition-colors line-clamp-1">
                                    {{ $p->name }}
                                </h3>
                                <p class="text-[11px] text-slate-500 line-clamp-2 leading-relaxed">
                                    {{ $p->achievements_summary ?? $p->biography }}
                                </p>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- Centered Button -->
            <div class="text-center pt-2">
                <a href="{{ route('principals.index') }}" 
                   class="inline-flex items-center gap-2 px-6 py-2.5 rounded-md bg-[#1a6a90] hover:bg-[#145270] text-white font-semibold text-xs transition-colors shadow-xs">
                    <span>Lihat Semua Histori</span>
                </a>
            </div>

        </div>
    </section>

    <!-- 5. PORTAL BASIS DATA PRESTASI & E-PORTOFOLIO (Clean Institutional Showcase with Animated Counters & Live Search) -->
    <section class="py-16 bg-transparent border-b border-slate-200/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            
            <div class="text-center max-w-2xl mx-auto space-y-2">
                <span class="text-xs font-bold uppercase tracking-widest text-[#1a6a90] block">
                    Basis Data Resmi
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Basis Data Prestasi & E-Portofolio Siswa
                </h2>
                <p class="text-xs sm:text-sm text-slate-500">
                    Telusuri capaian medali, sertifikat kejuaraan terverifikasi, serta rekam jejak e-portofolio peserta didik SMP Negeri 2 Tarogong Kidul
                </p>
            </div>

            <!-- Quick Search & Stats Row -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                
                <!-- Left Featured Achievement Card (4 cols) -->
                <div class="reveal-item lg:col-span-4 bg-white rounded-2xl p-5 border border-slate-200/90 shadow-2xs space-y-4 hover:shadow-md transition-all">
                    <div class="flex items-center gap-2 text-xs font-bold text-[#1a6a90]">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/></svg>
                        <span>Sorotan Prestasi Terbaru</span>
                    </div>

                    @if($featuredAchievement)
                        <div class="aspect-video rounded-xl overflow-hidden bg-slate-100">
                            <img src="{{ $featuredPhoto }}" alt="{{ $featuredAchievement->title }}" class="w-full h-full object-cover">
                        </div>
                        <div class="space-y-1.5">
                            <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-[#1a6a90]">
                                <span>{{ $featuredAchievement->rank }}</span>
                                <span class="text-slate-300">&bull;</span>
                                <span class="text-slate-500 font-semibold normal-case">Tingkat {{ $featuredAchievement->level }}</span>
                            </div>
                            <h3 class="text-sm font-bold text-slate-900 leading-snug line-clamp-2">
                                {{ $featuredAchievement->title }}
                            </h3>
                            <p class="text-[11px] text-slate-500 line-clamp-2">
                                {{ $featuredAchievement->organizer }}
                            </p>
                        </div>
                    @endif
                </div>

                <!-- Right Search Filter & Stats Counter (8 cols) -->
                <div class="lg:col-span-8 space-y-6">
                    <!-- Animated Stat Counters on Scroll -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        <div class="reveal-item bg-white p-4 rounded-xl border border-slate-200/80 shadow-2xs hover:border-[#1a6a90]/35 transition-colors">
                            <div class="text-2xl sm:text-3xl font-extrabold text-[#1a6a90]" x-data="animatedCounter({{ $stats['achievements_count'] ?? 7 }})">
                                <span x-text="displayValue">0</span>+
                            </div>
                            <div class="text-[11px] font-semibold text-slate-500 mt-1">Kejuaraan Terdata</div>
                        </div>
                        <div class="reveal-item bg-white p-4 rounded-xl border border-slate-200/80 shadow-2xs hover:border-[#1a6a90]/30 transition-colors">
                            <div class="flex items-baseline gap-1.5">
                                <span class="text-2xl sm:text-3xl font-extrabold text-[#1a6a90]">A</span>
                                <span class="text-xs font-bold text-slate-500">(Unggul)</span>
                            </div>
                            <div class="text-[11px] font-semibold text-slate-500 mt-1">Akreditasi Sekolah</div>
                        </div>
                        <div class="reveal-item bg-white p-4 rounded-xl border border-slate-200/80 shadow-2xs hover:border-[#1a6a90]/35 transition-colors">
                            <div class="text-2xl sm:text-3xl font-extrabold text-[#1a6a90]" x-data="animatedCounter({{ $stats['students_count'] ?? 840 }})">
                                <span x-text="displayValue">0</span>+
                            </div>
                            <div class="text-[11px] font-semibold text-slate-500 mt-1">Peserta Didik</div>
                        </div>
                        <div class="reveal-item bg-white p-4 rounded-xl border border-slate-200/80 shadow-2xs hover:border-amber-200 transition-colors">
                            <div class="text-2xl sm:text-3xl font-extrabold text-amber-700" x-data="animatedCounter({{ $stats['principals_count'] ?? 5 }})">
                                <span x-text="displayValue">0</span>
                            </div>
                            <div class="text-[11px] font-semibold text-slate-500 mt-1">Era Kepemimpinan</div>
                        </div>
                    </div>

                    <!-- Direct Search Form with Instant Live Search Dropdown -->
                    <div x-data="{
                        searchQuery: '',
                        results: [],
                        loading: false,
                        isOpen: false,
                        performSearch() {
                            if (this.searchQuery.trim().length < 2) {
                                this.results = [];
                                this.isOpen = false;
                                return;
                            }
                            this.loading = true;
                            fetch('{{ route('api.search-prestasi') }}?q=' + encodeURIComponent(this.searchQuery))
                                .then(res => res.json())
                                .then(data => {
                                    this.results = data;
                                    this.isOpen = true;
                                    this.loading = false;
                                })
                                .catch(() => { this.loading = false; });
                        }
                    }" @click.outside="isOpen = false" class="relative">
                        <form method="GET" action="{{ route('achievements.index') }}" class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-2xs space-y-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-700">
                                    Pencarian Cepat Prestasi & E-Portofolio Siswa
                                </label>
                            </div>

                            <div class="relative flex flex-col sm:flex-row gap-3">
                                <div class="relative flex-grow">
                                    <input type="text" 
                                           name="q" 
                                           x-model="searchQuery" 
                                           @input.debounce.250ms="performSearch()" 
                                           @focus="if(results.length > 0) isOpen = true"
                                           placeholder="Ketik nama siswa, NISN, atau ajang lomba (contoh: Sains, Catur)..." 
                                           autocomplete="off"
                                           class="w-full px-4 py-2.5 rounded-lg bg-slate-50 border border-slate-200 text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-[#1a6a90] focus:ring-2 focus:ring-[#1a6a90]/15 transition-all">
                                    
                                    <!-- Search spinner -->
                                    <div x-show="loading" class="absolute right-3 top-1/2 -translate-y-1/2" style="display: none;">
                                        <svg class="animate-spin w-4 h-4 text-[#1a6a90]" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                                    </div>
                                </div>

                                <button type="submit" class="px-6 py-2.5 rounded-lg bg-[#1a6a90] hover:bg-[#145270] text-white font-semibold text-xs inline-flex items-center justify-center gap-2 shrink-0 transition-colors shadow-xs">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                                    <span>Cari Prestasi</span>
                                </button>
                            </div>
                        </form>

                        <!-- Instant Live Search Dropdown Popup -->
                        <div x-show="isOpen && searchQuery.length >= 2" 
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 translate-y-2"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 translate-y-2"
                             class="absolute left-0 right-0 mt-2 bg-white rounded-2xl border border-slate-200 shadow-xl overflow-hidden z-50 p-2 space-y-1"
                             style="display: none;">
                            <div class="px-3 py-2 text-[11px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-100 flex items-center justify-between">
                                <span>Hasil Pencarian Cepat</span>
                                <span x-text="results.length + ' Ditemukan'"></span>
                            </div>

                            <template x-for="item in results" :key="item.url">
                                <a :href="item.url" class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors group">
                                    <img :src="item.photo" alt="" class="w-12 h-12 rounded-lg object-cover bg-slate-100 shrink-0">
                                    <div class="min-w-0 flex-grow">
                                        <div class="flex items-center gap-1.5 mb-0.5 text-[11px]">
                                            <span class="font-bold uppercase tracking-wider text-[#1a6a90]" x-text="item.rank"></span>
                                            <span class="text-slate-300">&bull;</span>
                                            <span class="text-slate-500" x-text="'Tingkat ' + item.level"></span>
                                        </div>
                                        <h4 class="text-xs font-bold text-slate-800 group-hover:text-[#1a6a90] truncate" x-text="item.title"></h4>
                                        <p class="text-[10px] text-slate-500 truncate" x-text="item.student + (item.class ? ' (' + item.class + ')' : '')"></p>
                                    </div>
                                    <svg class="w-4 h-4 text-slate-400 group-hover:text-[#1a6a90] group-hover:translate-x-0.5 transition-all shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                                </a>
                            </template>

                            <template x-if="results.length === 0 && !loading">
                                <div class="p-6 text-center text-xs text-slate-400">
                                    Tidak ditemukan prestasi dengan kata kunci "<span class="font-bold text-slate-600" x-text="searchQuery"></span>"
                                </div>
                            </template>

                            <div class="p-2 border-t border-slate-100 text-center">
                                <a :href="'{{ route('achievements.index') }}?q=' + encodeURIComponent(searchQuery)" class="text-xs font-bold text-[#1a6a90] hover:underline inline-flex items-center gap-1">
                                    <span>Lihat semua hasil di katalog prestasi &rarr;</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="text-center pt-2">
                <a href="{{ route('achievements.index') }}" 
                   class="inline-flex items-center gap-2 px-6 py-2.5 rounded-md bg-[#1a6a90] hover:bg-[#145270] text-white font-semibold text-xs transition-colors shadow-xs">
                    <span>Buka Galeri Prestasi Lengkap</span>
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
            </div>

        </div>
    </section>

    <!-- 6. BENTO GRID: PRESTASI & WARTA POPULER TERATAS (SMAN 1 Denpasar 1 Left + 2x2 Right Bento) -->
    <section class="py-16 bg-transparent">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            
            <div class="text-center space-y-1">
                <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-widest block">
                    Sorotan Utama
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Prestasi & Liputan Populer Teratas
                </h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                
                <!-- Left Large Square/Tall Card (6 cols) -->
                @php $bentoMain = $achievements->skip(1)->first() ?? $achievements->first(); @endphp
                @if($bentoMain)
                    <div class="reveal-item lg:col-span-6">
                        <a href="{{ route('achievements.show', $bentoMain->slug) }}" 
                           class="block relative rounded-2xl overflow-hidden h-[360px] sm:h-[400px] group shadow-xs">
                            <img src="{{ $achievementPhotos[2] }}" alt="{{ $bentoMain->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-900/30 to-transparent"></div>
                            <span class="absolute top-4 left-4 px-2.5 py-1 rounded bg-[#1a6a90] text-white text-[10px] font-bold uppercase">
                                Prestasi
                            </span>
                            <div class="absolute bottom-0 inset-x-0 p-6 space-y-1.5">
                                <h3 class="text-lg sm:text-xl font-extrabold text-white leading-snug group-hover:text-blue-200 transition-colors">
                                    {{ $bentoMain->title }}
                                </h3>
                                <div class="flex items-center gap-1.5 text-[11px] text-slate-300">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                                    <span>{{ $bentoMain->event_date ? $bentoMain->event_date->translatedFormat('d F Y') : '-' }}</span>
                                </div>
                            </div>
                        </a>
                    </div>
                @endif

                <!-- Right 2x2 Grid (6 cols) -->
                <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-6">
                    @foreach($achievements->slice(2, 4) as $bIdx => $bentoItem)
                        <a href="{{ route('achievements.show', $bentoItem->slug) }}" 
                           class="reveal-item block relative rounded-2xl overflow-hidden h-[188px] group shadow-xs">
                            <img src="{{ $achievementPhotos[($bIdx + 3) % count($achievementPhotos)] }}" alt="{{ $bentoItem->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-900/35 to-transparent"></div>
                            <span class="absolute top-3 left-3 px-2 py-0.5 rounded bg-[#1a6a90] text-white text-[9px] font-bold uppercase">
                                {{ $bentoItem->level }}
                            </span>
                            <div class="absolute bottom-0 inset-x-0 p-4 space-y-1">
                                <h4 class="text-xs font-bold text-white leading-snug line-clamp-2 group-hover:text-blue-200 transition-colors">
                                    {{ $bentoItem->title }}
                                </h4>
                                <div class="flex items-center gap-1 text-[10px] text-slate-300">
                                    <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                                    <span>{{ $bentoItem->event_date ? $bentoItem->event_date->translatedFormat('d M Y') : '-' }}</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

            </div>

        </div>
    </section>

    <!-- 7. ROYAL BLUE TOPOGRAPHIC CONTACT & SCROLL-TO-TOP BANNER (Exact SMAN 1 Denpasar Divider) -->
    <section class="relative bg-[#1a6a90] text-white py-12 overflow-hidden">
        <!-- Subtle Topographic Contour Pattern -->
        <div class="absolute inset-0 opacity-10 pointer-events-none">
            <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg" width="100%" height="100%">
                <defs>
                    <pattern id="topo-pattern" width="100" height="100" patternUnits="userSpaceOnUse">
                        <path d="M0 50 Q 25 25, 50 50 T 100 50" fill="none" stroke="currentColor" stroke-width="1"/>
                        <path d="M0 80 Q 25 55, 50 80 T 100 80" fill="none" stroke="currentColor" stroke-width="1"/>
                        <path d="M0 20 Q 25 -5, 50 20 T 100 20" fill="none" stroke="currentColor" stroke-width="1"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#topo-pattern)" />
            </svg>
        </div>

        <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-center text-center">
                
                <!-- Left: Email -->
                <div class="space-y-1">
                    <div class="text-xs font-bold text-blue-200">Email Resmi</div>
                    <div class="text-xs sm:text-sm font-medium text-white">
                        {{ $setting->email ?? 'info@smpn2tarogongkidul.sch.id' }}
                    </div>
                </div>

                <!-- Center: Scroll to Top Circle Button -->
                <div class="flex justify-center">
                    <button onclick="window.scrollTo({top: 0, behavior: 'smooth'})" 
                            aria-label="Kembali ke atas"
                            class="w-11 h-11 rounded-full border border-white/40 hover:bg-white hover:text-[#1a6a90] text-white flex items-center justify-center transition-colors">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m18 15-6-6-6 6"/></svg>
                    </button>
                </div>

                <!-- Right: Social Media -->
                <div class="space-y-2">
                    <div class="text-xs font-bold text-blue-200">Media Sosial</div>
                    <div class="flex items-center justify-center space-x-4">
                        <a href="https://facebook.com" target="_blank" rel="noopener" aria-label="Facebook" class="text-white hover:text-blue-200 transition-colors">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                        </a>
                        <a href="https://instagram.com" target="_blank" rel="noopener" aria-label="Instagram" class="text-white hover:text-blue-200 transition-colors">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/></svg>
                        </a>
                        <a href="https://youtube.com" target="_blank" rel="noopener" aria-label="YouTube" class="text-white hover:text-blue-200 transition-colors">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17"/><path d="m10 15 5-3-5-3v6Z"/></svg>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 8. AGENDA & SARANA SEKOLAH (SMAN 1 Denpasar Clean 2-Col Testimonial/Quote Card Style) -->
    <section class="py-16 lg:py-20 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            
            <div class="text-center space-y-1">
                <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-widest block">
                    Agenda & Fasilitas
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Jadwal Kegiatan & Sarana Pendidikan
                </h2>
            </div>

            <!-- 2-Column Clean Bordered Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @foreach($agendas->take(2) as $ag)
                    <div class="bg-white rounded-xl border border-slate-200/90 p-8 text-center space-y-4 shadow-2xs hover:shadow-md transition-all flex flex-col justify-between">
                        <div class="space-y-3">
                            <div class="w-14 h-14 rounded-2xl bg-slate-100 text-[#1a6a90] flex items-center justify-center mx-auto border border-slate-200/80">
                                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                            </div>
                            <div class="text-xs font-bold text-[#1a6a90] uppercase tracking-wider">
                                {{ $ag->start_date ? $ag->start_date->translatedFormat('d F Y') : 'Agenda Sekolah' }} • {{ $ag->location }}
                            </div>
                            <h3 class="text-base font-extrabold text-slate-900">
                                <a href="{{ route('agendas.show', $ag->slug) }}" class="hover:text-[#1a6a90] transition-colors">
                                    {{ $ag->title }}
                                </a>
                            </h3>
                            <p class="text-xs text-slate-500 leading-relaxed max-w-md mx-auto">
                                "{{ Str::limit($ag->description, 180) }}"
                            </p>
                        </div>

                        <div class="pt-2 flex justify-center text-[#1a6a90]">
                            <svg class="w-6 h-6 opacity-80" viewBox="0 0 24 24" fill="currentColor"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Dual Action Buttons -->
            <div class="flex items-center justify-center gap-3 pt-2">
                <a href="{{ route('agendas.index') }}" class="px-5 py-2.5 rounded-md bg-[#1a6a90] hover:bg-[#145270] text-white text-xs font-semibold transition-colors shadow-xs">
                    Semua Agenda
                </a>
                <a href="{{ route('profile') }}#fasilitas" class="px-5 py-2.5 rounded-md border border-slate-300 hover:border-[#1a6a90] text-slate-700 hover:text-[#1a6a90] text-xs font-semibold transition-colors bg-white">
                    Fasilitas Sekolah
                </a>
            </div>

        </div>
    </section>

    <!-- 9. ROYAL BLUE BOTTOM CTA BANNER (Exact SMAN 1 Denpasar Closing Banner) -->
    <section class="relative bg-[#1a6a90] py-16 text-white text-center overflow-hidden">
        <!-- Corner Dot Matrices -->
        <div class="absolute top-4 right-4 opacity-20 pointer-events-none">
            <svg width="80" height="80" fill="none" viewBox="0 0 80 80">
                <pattern id="dots-cta-1" x="0" y="0" width="12" height="12" patternUnits="userSpaceOnUse">
                    <circle cx="2" cy="2" r="1.5" fill="currentColor" />
                </pattern>
                <rect width="80" height="80" fill="url(#dots-cta-1)" />
            </svg>
        </div>
        <div class="absolute bottom-4 left-4 opacity-20 pointer-events-none">
            <svg width="80" height="80" fill="none" viewBox="0 0 80 80">
                <pattern id="dots-cta-2" x="0" y="0" width="12" height="12" patternUnits="userSpaceOnUse">
                    <circle cx="2" cy="2" r="1.5" fill="currentColor" />
                </pattern>
                <rect width="80" height="80" fill="url(#dots-cta-2)" />
            </svg>
        </div>

        <div class="relative z-10 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-white leading-snug">
                Mari Jelajahi Lingkungan <br>
                Belajar Berkualitas di SMPN 2 <br>
                Tarogong Kidul
            </h2>
        </div>
    </section>

@endsection
