@extends('layouts.admin')

@section('title', 'Dashboard Utama')
@section('header_title', 'Ringkasan Sistem Informasi Terpadu')

@section('content')

    <div class="space-y-6">

        <!-- Welcome Institutional Banner -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="h-1.5 bg-[#1a6a90]"></div>
            <div class="p-6 sm:p-7 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                <div class="space-y-1.5">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-[#1a6a90]">
                        Hak Akses Aktif &bull; {{ $user->role->name ?? 'Administrator' }}
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                        Selamat Bertugas, {{ $user->name }}
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-500 max-w-2xl leading-relaxed">
                        Anda berada di pusat kendali data SMP Negeri 2 Tarogong Kidul. Seluruh pembaruan warta, agenda, histori kepemimpinan, dan data prestasi siswa secara otomatis tersinkronisasi ke portal publik.
                    </p>
                </div>
                <div class="flex items-center gap-3 px-4 py-3 rounded-xl bg-slate-50 border border-slate-200/80 shrink-0">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shrink-0"></span>
                    <div class="text-xs">
                        <div class="font-bold text-slate-800">Sistem Terhubung</div>
                        <div class="text-[11px] text-slate-500">Basis Data MySQL Aktif</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Metric Summary Cards (6 KPIs) -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">

            <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs hover:border-[#1a6a90]/40 transition-colors">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-semibold text-slate-500">Prestasi</span>
                    <div class="w-8 h-8 rounded-lg bg-slate-100 text-[#1a6a90] flex items-center justify-center border border-slate-200/60">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/></svg>
                    </div>
                </div>
                <div class="text-2xl font-extrabold text-[#1a6a90]">{{ $totalAchievements }}</div>
                <div class="text-[11px] text-slate-400 mt-0.5">Kejuaraan terdata</div>
            </div>

            <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs hover:border-[#1a6a90]/40 transition-colors">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-semibold text-slate-500">Siswa</span>
                    <div class="w-8 h-8 rounded-lg bg-slate-100 text-[#1a6a90] flex items-center justify-center border border-slate-200/60">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                </div>
                <div class="text-2xl font-extrabold text-slate-900">{{ $totalStudents }}</div>
                <div class="text-[11px] text-slate-400 mt-0.5">Peserta didik</div>
            </div>

            <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs hover:border-[#1a6a90]/40 transition-colors">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-semibold text-slate-500">Berita</span>
                    <div class="w-8 h-8 rounded-lg bg-slate-100 text-[#1a6a90] flex items-center justify-center border border-slate-200/60">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/><path d="M18 14h-8"/><path d="M15 18h-5"/><path d="M10 6h8v4h-8V6Z"/></svg>
                    </div>
                </div>
                <div class="text-2xl font-extrabold text-slate-900">{{ $totalPosts }}</div>
                <div class="text-[11px] text-slate-400 mt-0.5">Artikel publikasi</div>
            </div>

            <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs hover:border-[#1a6a90]/40 transition-colors">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-semibold text-slate-500">Agenda</span>
                    <div class="w-8 h-8 rounded-lg bg-slate-100 text-[#1a6a90] flex items-center justify-center border border-slate-200/60">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                    </div>
                </div>
                <div class="text-2xl font-extrabold text-slate-900">{{ $totalAgendas }}</div>
                <div class="text-[11px] text-slate-400 mt-0.5">Jadwal kegiatan</div>
            </div>

            <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs hover:border-[#1a6a90]/40 transition-colors">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-semibold text-slate-500">Histori</span>
                    <div class="w-8 h-8 rounded-lg bg-slate-100 text-[#1a6a90] flex items-center justify-center border border-slate-200/60">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M12 7v5l4 2"/></svg>
                    </div>
                </div>
                <div class="text-2xl font-extrabold text-slate-900">{{ $totalPrincipals }}</div>
                <div class="text-[11px] text-slate-400 mt-0.5">Kepala sekolah</div>
            </div>

            <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs hover:border-[#1a6a90]/40 transition-colors">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-[11px] font-semibold text-slate-500">Pengelola</span>
                    <div class="w-8 h-8 rounded-lg bg-slate-100 text-[#1a6a90] flex items-center justify-center border border-slate-200/60">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/></svg>
                    </div>
                </div>
                <div class="text-2xl font-extrabold text-slate-900">{{ $totalUsers }}</div>
                <div class="text-[11px] text-slate-400 mt-0.5">Akun staf aktif</div>
            </div>

        </div>

        <!-- Quick Actions & Achievement Distribution Row -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            <!-- Quick Action Shortcuts (7 cols) -->
            <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 space-y-4">
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">Navigasi Pintas & Aksi Cepat</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Akses langsung ke modul pencatatan dan publikasi sesuai hak akses Anda.</p>
                </div>

                <div class="flex flex-wrap gap-2.5 text-xs font-semibold">
                    @if(auth()->user()->isAdminKesiswaan() || auth()->user()->isSuperAdmin())
                        <a href="{{ route('admin.achievements.create') }}"
                           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#1a6a90] hover:bg-[#145270] text-white shadow-xs transition-colors">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                            <span>Catat Prestasi Baru</span>
                        </a>
                        <a href="{{ route('admin.students.create') }}"
                           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:border-[#1a6a90] hover:text-[#1a6a90] text-slate-700 transition-colors">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" x2="19" y1="8" y2="14"/><line x1="22" x2="16" y1="11" y2="11"/></svg>
                            <span>Tambah Siswa</span>
                        </a>
                        <a href="{{ route('admin.reports.index') }}"
                           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 hover:border-[#1a6a90] hover:text-[#1a6a90] text-slate-700 transition-colors">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>
                            <span>Ekspor Laporan CSV</span>
                        </a>
                    @endif

                    @if(auth()->user()->isAdminKonten() || auth()->user()->isSuperAdmin())
                        <a href="{{ route('admin.posts.create') }}"
                           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#1a6a90] hover:bg-[#145270] text-white shadow-xs transition-colors">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                            <span>Tulis Warta Baru</span>
                        </a>
                        <a href="{{ route('admin.agendas.create') }}"
                           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:border-[#1a6a90] hover:text-[#1a6a90] text-slate-700 transition-colors">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                            <span>Buat Agenda</span>
                        </a>
                        <a href="{{ route('admin.principals.create') }}"
                           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 hover:border-[#1a6a90] hover:text-[#1a6a90] text-slate-700 transition-colors">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
                            <span>Tambah Histori Kepsek</span>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Achievement Level Distribution (5 cols) -->
            <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-extrabold text-slate-900">Sebaran Tingkat Prestasi</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Rekapitulasi berdasarkan jenjang kejuaraan</p>
                    </div>
                    <span class="text-xs font-bold text-[#1a6a90]">{{ $totalAchievements }} Total</span>
                </div>

                @php
                    $levels = ['Internasional', 'Nasional', 'Provinsi', 'Kabupaten', 'Kecamatan', 'Sekolah'];
                    $maxCount = max(1, (int) (count($achievementsByLevel) ? max($achievementsByLevel) : 1));
                @endphp

                <div class="space-y-2.5">
                    @foreach($levels as $lvl)
                        @php
                            $cnt = $achievementsByLevel[$lvl] ?? 0;
                            $pct = $totalAchievements > 0 ? round(($cnt / $maxCount) * 100) : 0;
                        @endphp
                        <div class="space-y-1">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-semibold text-slate-700">{{ $lvl }}</span>
                                <span class="font-bold text-slate-900">{{ $cnt }}</span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-full rounded-full bg-[#1a6a90] transition-all duration-500" style="width: {{ $cnt > 0 ? max(8, $pct) : 0 }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>

        <!-- 2 Columns: Prestasi Terkini & Agenda Mendatang -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            <!-- Prestasi Terbaru (7 cols) -->
            <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3.5">
                    <div>
                        <h2 class="text-sm font-extrabold text-slate-900">Catatan Prestasi Siswa Terbaru</h2>
                        <p class="text-[11px] text-slate-500 mt-0.5">Pembaruan kejuaraan terbaru dari modul kesiswaan</p>
                    </div>
                    @if(auth()->user()->isAdminKesiswaan() || auth()->user()->isSuperAdmin())
                        <a href="{{ route('admin.achievements.index') }}" class="text-xs font-bold text-[#1a6a90] hover:underline">
                            Semua Data &rarr;
                        </a>
                    @endif
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse($recentAchievements as $ach)
                        <div class="py-3.5 flex items-start justify-between gap-4">
                            <div class="space-y-1 min-w-0">
                                <div class="flex items-center gap-2 text-[11px] font-bold">
                                    <span class="text-[#1a6a90] uppercase tracking-wider">{{ $ach->rank }}</span>
                                    <span class="text-slate-300">&bull;</span>
                                    <span class="text-slate-500 font-semibold">Tingkat {{ $ach->level }}</span>
                                </div>
                                <h4 class="text-sm font-bold text-slate-900 leading-snug">
                                    @if(auth()->user()->isAdminKesiswaan() || auth()->user()->isSuperAdmin())
                                        <a href="{{ route('admin.achievements.edit', $ach->id) }}" class="hover:text-[#1a6a90] transition-colors">
                                            {{ $ach->title }}
                                        </a>
                                    @else
                                        {{ $ach->title }}
                                    @endif
                                </h4>
                                <div class="text-xs text-slate-500 truncate">
                                    Delegasi: {{ $ach->students->pluck('name')->join(', ') ?: '-' }}
                                </div>
                            </div>
                            <span class="text-[11px] font-medium text-slate-400 whitespace-nowrap pt-1">
                                {{ $ach->event_date ? $ach->event_date->format('d/m/Y') : '-' }}
                            </span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-8">Belum ada data prestasi tercatat.</p>
                    @endforelse
                </div>
            </div>

            <!-- Agenda Mendatang (5 cols) -->
            <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3.5">
                    <div>
                        <h2 class="text-sm font-extrabold text-slate-900">Agenda Mendatang</h2>
                        <p class="text-[11px] text-slate-500 mt-0.5">Jadwal kegiatan sekolah terdekat</p>
                    </div>
                    @if(auth()->user()->isAdminKonten() || auth()->user()->isSuperAdmin())
                        <a href="{{ route('admin.agendas.index') }}" class="text-xs font-bold text-[#1a6a90] hover:underline">
                            Semua Agenda &rarr;
                        </a>
                    @endif
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse($upcomingAgendas as $ag)
                        <div class="py-3.5 flex items-start gap-3.5">
                            <div class="w-12 rounded-xl border border-slate-200 bg-slate-50 p-2 text-center shrink-0">
                                <span class="text-[10px] font-bold uppercase text-[#1a6a90] block leading-tight">{{ $ag->start_date ? $ag->start_date->translatedFormat('M') : '-' }}</span>
                                <span class="text-base font-extrabold text-slate-900 block leading-none mt-0.5">{{ $ag->start_date ? $ag->start_date->format('d') : '-' }}</span>
                            </div>
                            <div class="space-y-0.5 min-w-0">
                                <h4 class="text-sm font-bold text-slate-900 leading-snug">
                                    @if(auth()->user()->isAdminKonten() || auth()->user()->isSuperAdmin())
                                        <a href="{{ route('admin.agendas.edit', $ag->id) }}" class="hover:text-[#1a6a90] transition-colors">
                                            {{ $ag->title }}
                                        </a>
                                    @else
                                        {{ $ag->title }}
                                    @endif
                                </h4>
                                <p class="text-xs text-slate-500 truncate">{{ $ag->location }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-8">Belum ada agenda mendatang.</p>
                    @endforelse
                </div>
            </div>

        </div>

    </div>

@endsection
