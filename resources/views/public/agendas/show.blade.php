@extends('layouts.public')

@section('title', $agenda->title . ' - Agenda SMP Negeri 2 Tarogong Kidul')

@section('content')

    <!-- Clean Photographic Banner -->
    <section class="relative h-[240px] sm:h-[280px] bg-slate-900 flex items-center overflow-hidden">
        <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=2000&q=80" 
             alt="{{ $agenda->title }}" 
             class="absolute inset-0 w-full h-full object-cover object-center grayscale contrast-110">
        <div class="absolute inset-0 bg-slate-950/65"></div>

        <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 w-full space-y-2">
            <a href="{{ route('agendas.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-200 hover:text-white transition-colors">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                <span>Kembali ke Daftar Agenda</span>
            </a>

            <div class="pt-1">
                <span class="px-2.5 py-1 rounded bg-[#1a6a90] text-white text-[10px] font-bold uppercase">
                    Status: {{ $agenda->status }}
                </span>
            </div>

            <h1 class="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">
                {{ $agenda->title }}
            </h1>
        </div>
    </section>

    <!-- Agenda Detail -->
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 p-5 rounded-xl bg-[#F8FAFC] border border-slate-200/70 text-xs">
                <div>
                    <span class="text-slate-400 block">Tanggal Pelaksanaan</span>
                    <span class="font-bold text-slate-900 text-sm block mt-1">
                        {{ $agenda->start_date ? $agenda->start_date->translatedFormat('d F Y') : '-' }}
                    </span>
                </div>
                <div>
                    <span class="text-slate-400 block">Waktu Kegiatan</span>
                    <span class="font-bold text-slate-900 text-sm block mt-1">
                        {{ $agenda->time_info ?? '07.30 WIB - Selesai' }}
                    </span>
                </div>
                <div>
                    <span class="text-slate-400 block">Lokasi / Tempat</span>
                    <span class="font-bold text-[#1a6a90] text-sm block mt-1">
                        {{ $agenda->location }}
                    </span>
                </div>
            </div>

            <div class="space-y-2.5">
                <h2 class="text-base font-extrabold text-slate-900">Uraian & Deskripsi Kegiatan</h2>
                <div class="text-xs sm:text-sm text-slate-600 leading-[1.8] space-y-3">
                    {!! nl2br(e($agenda->description ?? 'Tidak ada rincian uraian tambahan.')) !!}
                </div>
            </div>
        </div>
    </div>

@endsection
