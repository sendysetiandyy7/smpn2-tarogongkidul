@extends('layouts.public')

@section('title', $principal->name . ' - Histori Kepala Sekolah')

@section('content')

@php
    $principalPortraits = [
        'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=600&q=80',
    ];
    $photoUrl = $principal->photo ? asset('storage/' . $principal->photo) : $principalPortraits[($principal->order_number - 1) % count($principalPortraits)];
    $firstPeriod = $principal->periods->first();
    $periodLabel = $firstPeriod ? $firstPeriod->period_start . ' - ' . ($firstPeriod->period_end ?? 'Sekarang') : 'Masa Bakti';
@endphp

    <!-- Clean Photographic Banner -->
    <section class="relative h-[240px] sm:h-[280px] bg-slate-900 flex items-center overflow-hidden">
        <img src="https://images.unsplash.com/photo-1541829070764-84a7d30dd3f3?auto=format&fit=crop&w=2000&q=80" 
             alt="{{ $principal->name }}" 
             class="absolute inset-0 w-full h-full object-cover object-center grayscale contrast-110">
        <div class="absolute inset-0 bg-slate-950/65"></div>

        <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 w-full space-y-2">
            <a href="{{ route('principals.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-200 hover:text-white transition-colors">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                <span>Kembali ke Pojok Histori Kepala Sekolah</span>
            </a>
            <div class="pt-1">
                <span class="inline-block px-3 py-1 rounded bg-[#1a6a90] text-white text-[10px] font-bold uppercase tracking-wider">
                    Kepala Sekolah Ke-{{ $principal->order_number }} • Periode {{ $periodLabel }}
                </span>
            </div>
            <h1 class="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">
                {{ $principal->name }}
            </h1>
        </div>
    </section>

    <!-- Main Content -->
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
        
        <div class="bg-white rounded-2xl p-6 sm:p-10 border border-slate-200/80 shadow-xs space-y-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-start">
                
                <!-- Left Portrait (4 cols) -->
                <div class="md:col-span-4 space-y-3">
                    <div class="aspect-[3/4] rounded-xl overflow-hidden bg-slate-100 border border-slate-200 shadow-xs">
                        <img src="{{ $photoUrl }}" alt="{{ $principal->name }}" class="w-full h-full object-cover object-top">
                    </div>
                    <div class="p-3.5 rounded-lg bg-[#F8FAFC] border border-slate-200/80 text-xs space-y-1">
                        <div class="text-slate-400">Nomor Induk Pegawai (NIP):</div>
                        <div class="font-bold text-slate-800">{{ $principal->nip ?? '-' }}</div>
                    </div>
                </div>

                <!-- Right Biography & Achievements (8 cols) -->
                <div class="md:col-span-8 space-y-6">
                    <div class="space-y-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-[#1a6a90]">Biografi & Riwayat Pengabdian</span>
                        <h2 class="text-xl font-extrabold text-slate-900">Profil Kepemimpinan</h2>
                    </div>

                    <div class="text-xs sm:text-sm text-slate-600 leading-[1.8] space-y-4">
                        {!! nl2br(e($principal->biography ?? 'Tidak ada catatan biografi tambahan.')) !!}
                    </div>

                    @if($principal->achievements_summary)
                        <div class="p-5 rounded-xl bg-slate-50 border border-slate-200/80 space-y-2">
                            <div class="flex items-center gap-2 text-[#1a6a90] font-bold text-xs uppercase tracking-wider">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/></svg>
                                <span>Capaian & Warisan Kebijakan Selama Menjabat</span>
                            </div>
                            <p class="text-xs sm:text-sm text-slate-700 leading-relaxed">
                                {{ $principal->achievements_summary }}
                            </p>
                        </div>
                    @endif

                    <!-- Period List -->
                    @if($principal->periods->count() > 0)
                        <div class="pt-4 border-t border-slate-100 space-y-3">
                            <h3 class="text-sm font-bold text-slate-900">Rincian Masa Jabatan</h3>
                            <div class="space-y-2">
                                @foreach($principal->periods as $per)
                                    <div class="p-3.5 rounded-lg bg-[#F8FAFC] border border-slate-200/80 flex items-center justify-between text-xs">
                                        <div>
                                            <span class="font-bold text-slate-900">{{ $per->period_start }} – {{ $per->period_end ?? 'Sekarang' }}</span>
                                            @if($per->description)
                                                 <p class="text-slate-500 mt-0.5">{{ $per->description }}</p>
                                            @endif
                                        </div>
                                        <span class="text-[11px] font-semibold text-slate-500 inline-flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                                            <span>Tercatat Resmi</span>
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

            </div>
        </div>

    </div>

@endsection
