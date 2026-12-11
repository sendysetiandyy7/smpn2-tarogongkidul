@extends('layouts.public')

@section('title', 'Agenda Kegiatan - SMP Negeri 2 Tarogong Kidul')

@section('content')

    <!-- Clean Photographic Banner -->
    <section class="relative h-[260px] sm:h-[320px] bg-slate-900 flex items-center overflow-hidden">
        <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=2000&q=80" 
             alt="Agenda Sekolah" 
             class="absolute inset-0 w-full h-full object-cover object-center grayscale contrast-110">
        <div class="absolute inset-0 bg-slate-950/60"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="max-w-2xl space-y-2">
                <span class="inline-block px-3 py-1 rounded bg-[#1a6a90] text-white text-[10px] font-bold uppercase tracking-widest">
                    Kalender Pendidikan
                </span>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">
                    Agenda & Jadwal Kegiatan
                </h1>
                <p class="text-xs sm:text-sm text-slate-200">
                    Jadwal asesmen, pembinaan kesiswaan, dan agenda resmi SMP Negeri 2 Tarogong Kidul.
                </p>
            </div>
        </div>
    </section>

    <!-- Filter Tabs Bar -->
    <div class="border-b border-slate-200 bg-white sticky top-20 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between overflow-x-auto py-3">
            <div class="flex items-center space-x-2">
                <a href="{{ route('agendas.index') }}" 
                   class="px-4 py-1.5 rounded-md text-xs font-semibold transition-colors {{ !request('status') ? 'bg-[#1a6a90] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    Semua Agenda
                </a>
                <a href="{{ route('agendas.index', ['status' => 'upcoming']) }}" 
                   class="px-4 py-1.5 rounded-md text-xs font-semibold transition-colors {{ request('status') === 'upcoming' ? 'bg-[#1a6a90] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    Mendatang
                </a>
                <a href="{{ route('agendas.index', ['status' => 'ongoing']) }}" 
                   class="px-4 py-1.5 rounded-md text-xs font-semibold transition-colors {{ request('status') === 'ongoing' ? 'bg-[#1a6a90] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    Sedang Berlangsung
                </a>
                <a href="{{ route('agendas.index', ['status' => 'completed']) }}" 
                   class="px-4 py-1.5 rounded-md text-xs font-semibold transition-colors {{ request('status') === 'completed' ? 'bg-[#1a6a90] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    Telah Selesai
                </a>
            </div>
            <span class="text-xs text-slate-400 hidden sm:inline-block">Total: {{ $agendas->total() }} Kegiatan</span>
        </div>
    </div>

    <!-- Agenda List -->
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="space-y-4">
            @forelse($agendas as $agenda)
                <div class="bg-white rounded-xl p-5 sm:p-6 border border-slate-200/80 shadow-2xs hover:shadow-md transition-all flex flex-col sm:flex-row items-start sm:items-center justify-between gap-5">
                    <div class="flex items-start gap-4">
                        <div class="w-16 h-16 rounded-xl bg-[#1a6a90] text-white flex flex-col items-center justify-center shrink-0">
                            <span class="text-[10px] uppercase font-semibold">{{ $agenda->start_date ? $agenda->start_date->format('M') : '-' }}</span>
                            <span class="text-2xl font-extrabold leading-none mt-0.5">{{ $agenda->start_date ? $agenda->start_date->format('d') : '-' }}</span>
                        </div>
                        <div class="space-y-1.5">
                            <div class="flex items-center gap-2">
                                <div class="flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider
                                    @if($agenda->status === 'upcoming') text-[#1a6a90]
                                    @elseif($agenda->status === 'ongoing') text-emerald-700
                                    @else text-slate-500 @endif">
                                    <span class="w-1.5 h-1.5 rounded-full 
                                        @if($agenda->status === 'upcoming') bg-[#1a6a90]
                                        @elseif($agenda->status === 'ongoing') bg-emerald-500
                                        @else bg-slate-400 @endif"></span>
                                    <span>{{ $agenda->status === 'upcoming' ? 'Mendatang' : ($agenda->status === 'ongoing' ? 'Sedang Berlangsung' : 'Selesai') }}</span>
                                </div>
                                <span class="text-xs text-slate-400">
                                    Tahun {{ $agenda->start_date ? $agenda->start_date->format('Y') : '' }}
                                </span>
                            </div>

                            <h2 class="text-base font-bold text-slate-900 hover:text-[#1a6a90] transition-colors">
                                <a href="{{ route('agendas.show', $agenda->slug) }}">
                                    {{ $agenda->title }}
                                </a>
                            </h2>

                            <div class="flex flex-wrap items-center gap-4 text-xs text-slate-500">
                                <span class="inline-flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-[#1a6a90]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                                    <span>Lokasi: <strong class="text-slate-700">{{ $agenda->location }}</strong></span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="self-end sm:self-center shrink-0">
                        <a href="{{ route('agendas.show', $agenda->slug) }}" 
                           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-slate-100 hover:bg-[#1a6a90] text-slate-700 hover:text-white font-semibold text-xs transition-colors">
                            <span>Rincian</span>
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-xl p-12 text-center border border-slate-200 text-xs text-slate-500">
                    Tidak ada agenda kegiatan pada kategori ini.
                </div>
            @endforelse
        </div>

        <div class="pt-8">
            {{ $agendas->links() }}
        </div>
    </div>

@endsection
