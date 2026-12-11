@extends('layouts.public')

@section('title', 'Pojok Histori Kepala Sekolah - SMP Negeri 2 Tarogong Kidul')

@section('content')

@php
    $principalPortraits = [
        'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=600&q=80',
    ];
@endphp

    <!-- Clean Photographic Banner -->
    <section class="relative h-[260px] sm:h-[320px] bg-slate-900 flex items-center overflow-hidden">
        <img src="https://images.unsplash.com/photo-1541829070764-84a7d30dd3f3?auto=format&fit=crop&w=2000&q=80" 
             alt="Pojok Histori Kepala Sekolah" 
             class="absolute inset-0 w-full h-full object-cover object-center grayscale contrast-110">
        <div class="absolute inset-0 bg-slate-950/60"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="max-w-2xl space-y-2">
                <span class="inline-block px-3 py-1 rounded bg-[#1a6a90] text-white text-[10px] font-bold uppercase tracking-widest">
                    Arsip Kepemimpinan
                </span>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">
                    Pojok Histori Kepala Sekolah
                </h1>
                <p class="text-xs sm:text-sm text-slate-200">
                    Dokumentasi kronologis masa bakti, biografi singkat, dan capaian strategis para kepala sekolah dari masa ke masa.
                </p>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-10">
        
        <!-- Notice Banner for Official Archive -->
        <div class="bg-[#F8FAFC] border border-slate-200 rounded-xl p-4 flex items-start gap-3 text-xs text-slate-600">
            <svg class="w-5 h-5 text-[#1a6a90] shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="16" y2="12"/><line x1="12" x2="12.01" y1="8" y2="8"/></svg>
            <div>
                <strong class="text-slate-900">Catatan Dokumentasi Arsip:</strong> Data di bawah ini disusun secara kronologis berdasarkan urutan masa jabatan kepemimpinan kepala sekolah di SMP Negeri 2 Tarogong Kidul.
            </div>
        </div>

        <!-- Leadership Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($principals as $idx => $principal)
                @php
                    $photoUrl = $principal->photo ? asset('storage/' . $principal->photo) : $principalPortraits[$idx % count($principalPortraits)];
                    $firstPeriod = $principal->periods->first();
                    $periodLabel = $firstPeriod ? $firstPeriod->period_start . ' - ' . ($firstPeriod->period_end ?? 'Sekarang') : 'Masa Bakti';
                @endphp
                <div class="bg-white rounded-2xl border border-slate-200/90 overflow-hidden shadow-xs hover:shadow-lg transition-all flex flex-col justify-between group">
                    <div>
                        <div class="aspect-[4/3] bg-slate-100 relative overflow-hidden">
                            <img src="{{ $photoUrl }}" alt="{{ $principal->name }}" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                            <span class="absolute top-3 left-3 px-3 py-1 rounded bg-[#1a6a90] text-white text-[11px] font-bold">
                                Kepemimpinan Ke-{{ $principal->order_number }}
                            </span>
                        </div>

                        <div class="p-6 space-y-3">
                            <div class="flex items-center gap-1.5 text-xs font-bold text-[#1a6a90]">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                                <span>Periode {{ $periodLabel }}</span>
                            </div>

                            <h2 class="text-lg font-extrabold text-slate-900 group-hover:text-[#1a6a90] transition-colors">
                                <a href="{{ route('principals.show', $principal->id) }}">
                                    {{ $principal->name }}
                                </a>
                            </h2>

                            <p class="text-xs text-slate-500 line-clamp-3 leading-relaxed">
                                {{ $principal->biography }}
                            </p>

                            @if($principal->achievements_summary)
                                <div class="p-3 rounded-lg bg-[#F8FAFC] border border-slate-100 text-xs text-slate-600">
                                    <span class="font-bold text-slate-800 block text-[11px] mb-0.5">Fokus & Capaian Masa Jabatan:</span>
                                    <span class="line-clamp-2">{{ $principal->achievements_summary }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-slate-400">NIP: {{ $principal->nip ?? '-' }}</span>
                        <a href="{{ route('principals.show', $principal->id) }}" class="inline-flex items-center gap-1 font-bold text-[#1a6a90] hover:underline">
                            <span>Detail Biografi</span>
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-3 p-12 text-center bg-slate-50 rounded-2xl border border-slate-200 text-xs text-slate-500">
                    Belum ada data histori kepemimpinan yang tercatat.
                </div>
            @endforelse
        </div>

    </div>

@endsection
