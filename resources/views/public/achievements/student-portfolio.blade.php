@extends('layouts.public')

@section('title', 'E-Portofolio Siswa - ' . $student->name)

@section('content')

    <!-- Student Header Banner -->
    <section class="relative bg-[#1a6a90] text-white py-12 lg:py-16 overflow-hidden print:bg-white print:text-slate-900 print:py-4">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            
            <a href="{{ route('achievements.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-200 hover:text-white transition-colors print:hidden">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                <span>Kembali ke Katalog Prestasi</span>
            </a>

            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-xl bg-white text-[#1a6a90] flex items-center justify-center text-2xl font-extrabold shadow-sm shrink-0">
                        {{ strtoupper(substr($student->name, 0, 1)) }}
                    </div>
                    <div class="space-y-1">
                        <span class="inline-block px-2.5 py-0.5 rounded bg-blue-900/60 text-blue-100 text-[10px] font-bold uppercase tracking-wider border border-blue-700">
                            E-Portofolio Resmi Peserta Didik
                        </span>
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-white print:text-slate-900">
                            {{ $student->name }}
                        </h1>
                        <div class="flex flex-wrap items-center gap-3 text-xs text-blue-100 print:text-slate-600">
                            <span>NISN: <strong>{{ $student->nisn }}</strong></span>
                            <span>•</span>
                            <span>Kelas: <strong>{{ $student->class_name }}</strong></span>
                            <span>•</span>
                            <span>SMP Negeri 2 Tarogong Kidul</span>
                        </div>
                    </div>
                </div>

                <button onclick="window.print()" class="px-4 py-2.5 rounded-lg bg-white text-[#1a6a90] hover:bg-blue-50 font-bold text-xs shadow-xs transition-colors inline-flex items-center gap-2 print:hidden">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/></svg>
                    <span>Cetak Portofolio</span>
                </button>
            </div>

            <!-- Summary Stats -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-2 text-xs">
                <div class="bg-white/10 rounded-xl p-4 border border-white/15 print:bg-slate-50 print:border-slate-200">
                    <span class="text-blue-200 print:text-slate-500 block text-[11px]">Total Kejuaraan</span>
                    <span class="text-2xl font-extrabold text-white print:text-slate-900 mt-0.5 block">{{ $totalAchievements }}</span>
                </div>
                <div class="bg-white/10 rounded-xl p-4 border border-white/15 print:bg-slate-50 print:border-slate-200">
                    <span class="text-blue-200 print:text-slate-500 block text-[11px]">Nasional / Internasional</span>
                    <span class="text-2xl font-extrabold text-white print:text-slate-900 mt-0.5 block">{{ $nationalCount }}</span>
                </div>
                <div class="bg-white/10 rounded-xl p-4 border border-white/15 print:bg-slate-50 print:border-slate-200">
                    <span class="text-blue-200 print:text-slate-500 block text-[11px]">Tingkat Provinsi</span>
                    <span class="text-2xl font-extrabold text-white print:text-slate-900 mt-0.5 block">{{ $provinsiCount }}</span>
                </div>
                <div class="bg-white/10 rounded-xl p-4 border border-white/15 print:bg-slate-50 print:border-slate-200">
                    <span class="text-blue-200 print:text-slate-500 block text-[11px]">Tingkat Kabupaten</span>
                    <span class="text-2xl font-extrabold text-white print:text-slate-900 mt-0.5 block">{{ $kabupatenCount }}</span>
                </div>
            </div>

        </div>
    </section>

    <!-- Achievements Stream -->
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
        @if($student->achievements->count() > 0)
            @foreach($achievementsByYear as $year => $yearAchievements)
                <div class="space-y-4">
                    <div class="flex items-center gap-2.5 border-b border-slate-200 pb-2.5">
                        <svg class="w-5 h-5 text-[#1a6a90]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/></svg>
                        <h2 class="text-lg font-extrabold text-slate-900">Tahun Peraihan {{ $year }}</h2>
                        <span class="text-xs text-slate-400">({{ $yearAchievements->count() }} Prestasi)</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($yearAchievements as $ach)
                            <div class="bg-white rounded-xl p-5 border border-slate-200/80 shadow-2xs hover:shadow-md transition-all flex flex-col justify-between space-y-4">
                                <div class="space-y-2.5">
                                    <div class="flex items-center justify-between">
                                        <span class="px-2.5 py-1 rounded bg-[#1a6a90] text-white text-[10px] font-bold uppercase">
                                            {{ $ach->rank }}
                                        </span>
                                        <span class="text-xs font-semibold text-slate-500">
                                            Tingkat {{ $ach->level }}
                                        </span>
                                    </div>

                                    <h3 class="text-sm font-bold text-slate-900 leading-snug">
                                        <a href="{{ route('achievements.show', $ach->slug) }}" class="hover:text-[#1a6a90]">
                                            {{ $ach->title }}
                                        </a>
                                    </h3>

                                    <div class="text-xs text-slate-500 space-y-1">
                                        <div>Penyelenggara: <strong class="text-slate-700">{{ $ach->organizer ?? '-' }}</strong></div>
                                        <div>Kategori: <strong class="text-slate-700">{{ $ach->category->name ?? 'Umum' }}</strong></div>
                                        <div>Peran: <span class="font-semibold text-[#1a6a90]">{{ $ach->pivot->role_in_team ?? 'Peserta' }}</span></div>
                                    </div>
                                </div>

                                <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                                    <span class="text-slate-400">{{ $ach->event_date ? $ach->event_date->translatedFormat('d M Y') : '-' }}</span>
                                    <a href="{{ route('achievements.show', $ach->slug) }}" class="inline-flex items-center gap-1 font-bold text-[#1a6a90] hover:underline print:hidden">
                                        <span>Detail & Sertifikat</span>
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        @else
            <div class="bg-white rounded-xl p-12 text-center border border-slate-200 text-xs text-slate-500">
                Belum ada catatan kejuaraan publik untuk siswa ini.
            </div>
        @endif
    </div>

@endsection
