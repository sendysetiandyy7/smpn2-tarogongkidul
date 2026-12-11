<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda') - SMP Negeri 2 Tarogong Kidul</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-smpn2.jpg') }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-academic-texture text-slate-800 antialiased min-h-screen flex flex-col font-sans relative" x-data="{ mobileMenuOpen: false }">
    <!-- Subtle Ambient Noise Texture (Non-blocking tactile canvas) -->
    <div class="fixed inset-0 pointer-events-none z-30 opacity-[0.025] mix-blend-multiply bg-canvas-noise"></div>

    <!-- 1. TOP UTILITY BAR (Full Width Right-Aligned) -->
    <div class="bg-[#1a6a90] text-white text-xs py-2">
        <div class="w-full px-4 sm:px-6 lg:px-8 flex items-center justify-end">
            <div class="flex items-center justify-end space-x-6 text-[11px]">
                <a href="tel:0262233214" class="inline-flex items-center gap-1.5 text-white hover:text-blue-200 transition-colors">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    <span>(0262) 233214</span>
                </a>
                <a href="mailto:info@smpn2tarogongkidul.sch.id" class="inline-flex items-center gap-1.5 text-white hover:text-blue-200 transition-colors">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                    <span>info@smpn2tarogongkidul.sch.id</span>
                </a>
                <a href="{{ route('admin.login') }}" class="inline-flex items-center gap-1 text-blue-200 hover:text-white transition-colors pl-4 border-l border-blue-700">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" x2="3" y1="12" y2="12"/></svg>
                    <span>Portal Staf</span>
                </a>
            </div>
        </div>
    </div>

    <!-- 2. MAIN WHITE NAVBAR (Full Width - Logo Left, Nav Right) -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-[0_2px_12px_-4px_rgba(0,0,0,0.05)]">
        <div class="w-full px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                
                <!-- Brand Crest & School Name -->
                <a href="{{ route('home') }}" class="flex items-center gap-3.5 group shrink-0 outline-none focus:outline-none">
                    <img src="{{ asset('images/logo-smpn2.jpg') }}" 
                         alt="Logo SMP Negeri 2 Tarogong Kidul" 
                         class="w-11 h-11 object-contain shrink-0 drop-shadow-xs">
                    <div class="leading-none">
                        <div class="text-[15px] font-extrabold text-[#1a6a90] tracking-tight">
                            SMP NEGERI 2
                        </div>
                        <div class="text-[11px] font-bold text-slate-500 tracking-wider uppercase mt-1">
                            TAROGONG KIDUL
                        </div>
                    </div>
                </a>

                <!-- Desktop Navigation Links -->
                <nav class="hidden lg:flex items-center space-x-1 text-[13.5px] font-semibold text-slate-600">
                    <a href="{{ route('home') }}" 
                       class="relative group py-2.5 px-3 rounded-lg transition-all duration-150 outline-none focus:outline-none select-none {{ request()->routeIs('home') ? 'text-[#1a6a90] font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/70' }}">
                        <span>Beranda</span>
                        @if(request()->routeIs('home'))
                            <span class="absolute bottom-0 inset-x-2.5 h-[2.5px] bg-[#1a6a90] rounded-full shadow-xs"></span>
                        @else
                            <span class="absolute bottom-0 inset-x-2.5 h-[2px] bg-slate-300 scale-x-0 group-hover:scale-x-100 transition-transform duration-200 rounded-full origin-center"></span>
                        @endif
                    </a>

                    <a href="{{ route('profile') }}" 
                       class="relative group py-2.5 px-3 rounded-lg transition-all duration-150 outline-none focus:outline-none select-none {{ request()->routeIs('profile') ? 'text-[#1a6a90] font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/70' }}">
                        <span>Tentang Kami</span>
                        @if(request()->routeIs('profile'))
                            <span class="absolute bottom-0 inset-x-2.5 h-[2.5px] bg-[#1a6a90] rounded-full shadow-xs"></span>
                        @else
                            <span class="absolute bottom-0 inset-x-2.5 h-[2px] bg-slate-300 scale-x-0 group-hover:scale-x-100 transition-transform duration-200 rounded-full origin-center"></span>
                        @endif
                    </a>

                    <a href="{{ route('profile') }}#ekstrakurikuler" 
                       class="relative group py-2.5 px-3 rounded-lg transition-all duration-150 outline-none focus:outline-none select-none text-slate-600 hover:text-slate-900 hover:bg-slate-100/70">
                        <span>Ekstrakurikuler</span>
                        <span class="absolute bottom-0 inset-x-2.5 h-[2px] bg-slate-300 scale-x-0 group-hover:scale-x-100 transition-transform duration-200 rounded-full origin-center"></span>
                    </a>

                    <a href="{{ route('principals.index') }}" 
                       class="relative group py-2.5 px-3 rounded-lg transition-all duration-150 outline-none focus:outline-none select-none {{ request()->routeIs('principals.*') ? 'text-[#1a6a90] font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/70' }}">
                        <span>Histori Kepsek</span>
                        @if(request()->routeIs('principals.*'))
                            <span class="absolute bottom-0 inset-x-2.5 h-[2.5px] bg-[#1a6a90] rounded-full shadow-xs"></span>
                        @else
                            <span class="absolute bottom-0 inset-x-2.5 h-[2px] bg-slate-300 scale-x-0 group-hover:scale-x-100 transition-transform duration-200 rounded-full origin-center"></span>
                        @endif
                    </a>

                    <a href="{{ route('achievements.index') }}" 
                       class="relative group py-2.5 px-3 rounded-lg transition-all duration-150 outline-none focus:outline-none select-none {{ request()->routeIs('achievements.*') ? 'text-[#1a6a90] font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/70' }}">
                        <span>Prestasi</span>
                        @if(request()->routeIs('achievements.*'))
                            <span class="absolute bottom-0 inset-x-2.5 h-[2.5px] bg-[#1a6a90] rounded-full shadow-xs"></span>
                        @else
                            <span class="absolute bottom-0 inset-x-2.5 h-[2px] bg-slate-300 scale-x-0 group-hover:scale-x-100 transition-transform duration-200 rounded-full origin-center"></span>
                        @endif
                    </a>

                    <a href="{{ route('posts.index') }}" 
                       class="relative group py-2.5 px-3 rounded-lg transition-all duration-150 outline-none focus:outline-none select-none {{ request()->routeIs('posts.*') ? 'text-[#1a6a90] font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/70' }}">
                        <span>Berita</span>
                        @if(request()->routeIs('posts.*'))
                            <span class="absolute bottom-0 inset-x-2.5 h-[2.5px] bg-[#1a6a90] rounded-full shadow-xs"></span>
                        @else
                            <span class="absolute bottom-0 inset-x-2.5 h-[2px] bg-slate-300 scale-x-0 group-hover:scale-x-100 transition-transform duration-200 rounded-full origin-center"></span>
                        @endif
                    </a>

                    <a href="{{ route('agendas.index') }}" 
                       class="relative group py-2.5 px-3 rounded-lg transition-all duration-150 outline-none focus:outline-none select-none {{ request()->routeIs('agendas.*') ? 'text-[#1a6a90] font-bold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/70' }}">
                        <span>Agenda</span>
                        @if(request()->routeIs('agendas.*'))
                            <span class="absolute bottom-0 inset-x-2.5 h-[2.5px] bg-[#1a6a90] rounded-full shadow-xs"></span>
                        @else
                            <span class="absolute bottom-0 inset-x-2.5 h-[2px] bg-slate-300 scale-x-0 group-hover:scale-x-100 transition-transform duration-200 rounded-full origin-center"></span>
                        @endif
                    </a>

                    <!-- Subtle Separator -->
                    <div class="h-5 w-px bg-slate-200 mx-1.5 self-center"></div>

                    <!-- Kontak Button (Tactile, Refined Institutional Button) -->
                    <a href="{{ route('contact.index') }}" 
                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-bold transition-all duration-150 outline-none focus:outline-none select-none {{ request()->routeIs('contact.*') ? 'bg-[#1a6a90] text-white shadow-xs' : 'border border-slate-200/90 bg-slate-50/80 hover:bg-[#1a6a90] hover:border-[#1a6a90] text-slate-700 hover:text-white shadow-2xs hover:shadow-xs' }}">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        <span>Kontak</span>
                    </a>
                </nav>

                <!-- Mobile Hamburger Button -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="lg:hidden p-2 rounded-lg text-slate-700 hover:bg-slate-100 transition-colors outline-none focus:outline-none" aria-label="Toggle Menu">
                    <svg x-show="!mobileMenuOpen" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
                    <svg x-show="mobileMenuOpen" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display: none;"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>

            </div>
        </div>

        <!-- Mobile Drawer -->
        <div x-show="mobileMenuOpen" 
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="lg:hidden border-t border-slate-100 bg-white px-4 pt-2 pb-5 space-y-1 shadow-lg"
             style="display: none;">
            <a href="{{ route('home') }}" class="block px-3 py-2.5 rounded-md text-sm font-semibold transition-colors {{ request()->routeIs('home') ? 'border-l-4 border-[#1a6a90] bg-slate-50 text-[#1a6a90]' : 'border-l-4 border-transparent text-slate-700 hover:bg-slate-50 hover:text-[#1a6a90]' }}">Beranda</a>
            <a href="{{ route('profile') }}" class="block px-3 py-2.5 rounded-md text-sm font-semibold transition-colors {{ request()->routeIs('profile') ? 'border-l-4 border-[#1a6a90] bg-slate-50 text-[#1a6a90]' : 'border-l-4 border-transparent text-slate-700 hover:bg-slate-50 hover:text-[#1a6a90]' }}">Tentang Kami</a>
            <a href="{{ route('profile') }}#ekstrakurikuler" class="block px-3 py-2.5 rounded-md text-sm font-semibold transition-colors border-l-4 border-transparent text-slate-700 hover:bg-slate-50 hover:text-[#1a6a90]">Ekstrakurikuler</a>
            <a href="{{ route('principals.index') }}" class="block px-3 py-2.5 rounded-md text-sm font-semibold transition-colors {{ request()->routeIs('principals.*') ? 'border-l-4 border-[#1a6a90] bg-slate-50 text-[#1a6a90]' : 'border-l-4 border-transparent text-slate-700 hover:bg-slate-50 hover:text-[#1a6a90]' }}">Histori Kepala Sekolah</a>
            <a href="{{ route('achievements.index') }}" class="block px-3 py-2.5 rounded-md text-sm font-semibold transition-colors {{ request()->routeIs('achievements.*') ? 'border-l-4 border-[#1a6a90] bg-slate-50 text-[#1a6a90]' : 'border-l-4 border-transparent text-slate-700 hover:bg-slate-50 hover:text-[#1a6a90]' }}">Prestasi</a>
            <a href="{{ route('posts.index') }}" class="block px-3 py-2.5 rounded-md text-sm font-semibold transition-colors {{ request()->routeIs('posts.*') ? 'border-l-4 border-[#1a6a90] bg-slate-50 text-[#1a6a90]' : 'border-l-4 border-transparent text-slate-700 hover:bg-slate-50 hover:text-[#1a6a90]' }}">Berita & Pengumuman</a>
            <a href="{{ route('agendas.index') }}" class="block px-3 py-2.5 rounded-md text-sm font-semibold transition-colors {{ request()->routeIs('agendas.*') ? 'border-l-4 border-[#1a6a90] bg-slate-50 text-[#1a6a90]' : 'border-l-4 border-transparent text-slate-700 hover:bg-slate-50 hover:text-[#1a6a90]' }}">Agenda</a>
            <a href="{{ route('contact.index') }}" class="block px-3 py-2.5 rounded-md text-sm font-semibold transition-colors {{ request()->routeIs('contact.*') ? 'border-l-4 border-[#1a6a90] bg-slate-50 text-[#1a6a90]' : 'border-l-4 border-transparent text-slate-700 hover:bg-slate-50 hover:text-[#1a6a90]' }}">Kontak</a>
            <div class="pt-2 mt-2 border-t border-slate-100">
                <a href="{{ route('admin.login') }}" class="flex items-center justify-center gap-2 w-full py-2.5 rounded-md bg-[#1a6a90] text-white font-semibold text-xs shadow-xs">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" x2="3" y1="12" y2="12"/></svg>
                    <span>Masuk Portal Staf</span>
                </a>
            </div>
        </div>
    </header>

    <!-- 3. FLASH NOTIFICATION -->
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm flex items-center gap-3">
                <svg class="w-5 h-5 text-emerald-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    <!-- 4. MAIN PAGE CONTENT -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- 5. CLEAN WHITE INSTITUTIONAL FOOTER (SMAN 1 Denpasar Style) -->
    <footer class="bg-white text-slate-600 pt-16 pb-10 border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10 pb-12 border-b border-slate-100">
                
                <!-- Left Column: Brand & Address Description (5 cols) -->
                <div class="md:col-span-5 space-y-4">
                    <div class="flex items-center gap-3.5">
                        <img src="{{ asset('images/logo-smpn2.jpg') }}" 
                             alt="Logo SMP Negeri 2 Tarogong Kidul" 
                             class="w-12 h-12 object-contain shrink-0">
                        <div class="leading-none">
                            <div class="text-sm font-extrabold text-[#1a6a90] tracking-tight">
                                SMP NEGERI 2
                            </div>
                            <div class="text-xs font-bold text-slate-700 tracking-wide mt-0.5">
                                TAROGONG KIDUL
                            </div>
                        </div>
                    </div>

                    <p class="text-xs text-slate-500 leading-relaxed max-w-sm">
                        SMP Negeri 2 Tarogong Kidul berkomitmen menyelenggarakan pendidikan berkualitas yang memadukan keunggulan akademik, pembinaan prestasi siswa, serta penguatan karakter luhur di Kabupaten Garut, Jawa Barat.
                    </p>

                    <!-- Social Media Icons (Monochrome SVG) -->
                    <div class="flex items-center space-x-3 pt-2">
                        <a href="https://facebook.com" target="_blank" rel="noopener" aria-label="Facebook" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-[#1a6a90] text-slate-600 hover:text-white flex items-center justify-center transition-colors">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                        </a>
                        <a href="https://instagram.com" target="_blank" rel="noopener" aria-label="Instagram" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-[#1a6a90] text-slate-600 hover:text-white flex items-center justify-center transition-colors">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/></svg>
                        </a>
                        <a href="https://youtube.com" target="_blank" rel="noopener" aria-label="YouTube" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-[#1a6a90] text-slate-600 hover:text-white flex items-center justify-center transition-colors">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17"/><path d="m10 15 5-3-5-3v6Z"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Middle Column: Menu Links (3 cols) -->
                <div class="md:col-span-3 space-y-3">
                    <h3 class="text-sm font-bold text-slate-900">Menu</h3>
                    <ul class="space-y-2 text-xs text-slate-500">
                        <li><a href="{{ route('home') }}" class="hover:text-[#1a6a90] transition-colors">Beranda</a></li>
                        <li><a href="{{ route('profile') }}" class="hover:text-[#1a6a90] transition-colors">Tentang Kami</a></li>
                        <li><a href="{{ route('profile') }}#ekstrakurikuler" class="hover:text-[#1a6a90] transition-colors">Ekstrakurikuler</a></li>
                        <li><a href="{{ route('principals.index') }}" class="hover:text-[#1a6a90] transition-colors">Pojok Histori Kepala Sekolah</a></li>
                        <li><a href="{{ route('achievements.index') }}" class="hover:text-[#1a6a90] transition-colors">Prestasi</a></li>
                        <li><a href="{{ route('posts.index') }}" class="hover:text-[#1a6a90] transition-colors">Berita & Pengumuman</a></li>
                        <li><a href="{{ route('agendas.index') }}" class="hover:text-[#1a6a90] transition-colors">Agenda Kegiatan</a></li>
                        <li><a href="{{ route('contact.index') }}" class="hover:text-[#1a6a90] transition-colors">Kontak</a></li>
                    </ul>
                </div>

                <!-- Right Column: Kontak with Royal Blue Lucide Icons (4 cols) -->
                <div class="md:col-span-4 space-y-3">
                    <h3 class="text-sm font-bold text-slate-900">Kontak</h3>
                    <div class="space-y-3.5 text-xs">
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-slate-100 text-[#1a6a90] flex items-center justify-center shrink-0 mt-0.5 border border-slate-200/60">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                            </div>
                            <div>
                                <div class="font-bold text-slate-800">Email</div>
                                <div class="text-slate-500">info@smpn2tarogongkidul.sch.id</div>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-slate-100 text-[#1a6a90] flex items-center justify-center shrink-0 mt-0.5 border border-slate-200/60">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            </div>
                            <div>
                                <div class="font-bold text-slate-800">Telepon</div>
                                <div class="text-slate-500">(0262) 233214</div>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-slate-100 text-[#1a6a90] flex items-center justify-center shrink-0 mt-0.5 border border-slate-200/60">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                            </div>
                            <div>
                                <div class="font-bold text-slate-800">Alamat</div>
                                <div class="text-slate-500 leading-relaxed">Jl. Pembangunan No. 125, Tarogong Kidul, Kabupaten Garut, Jawa Barat 44151</div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Bottom Copyright -->
            <div class="pt-6 text-center text-[11px] text-slate-400">
                <div>Copyright &copy; {{ date('Y') }} SMP Negeri 2 Tarogong Kidul. All rights reserved.</div>
            </div>
        </div>
    </footer>

</body>
</html>
