@extends('layouts.admin')

@section('title', 'Manajemen Agenda Sekolah')
@section('header_title', 'Kelola Agenda Kegiatan Sekolah')

@section('content')

    <div class="space-y-6">
        
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-extrabold text-slate-900">Agenda & Jadwal Kegiatan</h1>
                <p class="text-xs text-slate-500 mt-0.5">Kelola jadwal asesmen, rapat, porseni, peringatan hari besar, dan acara sekolah.</p>
            </div>
            <a href="{{ route('admin.agendas.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#1a6a90] hover:bg-[#145270] text-white font-bold text-xs shadow-xs transition-colors">
                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                <span>Buat Agenda Baru</span>
            </a>
        </div>

        <!-- Filter Bar -->
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
            <form method="GET" action="{{ route('admin.agendas.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 text-xs">
                <div class="sm:col-span-6">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama agenda atau lokasi..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white focus:outline-none focus:border-[#1a6a90] focus:ring-2 focus:ring-[#1a6a90]/15">
                </div>
                <div class="sm:col-span-3">
                    <select name="status" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white focus:outline-none focus:border-[#1a6a90] focus:ring-2 focus:ring-[#1a6a90]/15">
                        <option value="">Semua Status</option>
                        <option value="upcoming" {{ request('status') === 'upcoming' ? 'selected' : '' }}>Mendatang</option>
                        <option value="ongoing" {{ request('status') === 'ongoing' ? 'selected' : '' }}>Sedang Berlangsung</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>
                <div class="sm:col-span-3 flex gap-2">
                    <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-[#1a6a90] hover:bg-[#145270] text-white font-bold transition-colors">Filter</button>
                    @if(request()->anyFilled(['q', 'status']))
                        <a href="{{ route('admin.agendas.index') }}" class="py-2.5 px-3.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-center transition-colors">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Agendas Table -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 text-slate-700 font-bold border-b border-slate-200 text-[11px] uppercase tracking-wider">
                        <tr>
                            <th class="p-4">Nama Kegiatan</th>
                            <th class="p-4">Tanggal</th>
                            <th class="p-4">Waktu</th>
                            <th class="p-4">Lokasi</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($agendas as $agenda)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="p-4 font-bold text-slate-900 text-sm max-w-sm">
                                    {{ $agenda->title }}
                                </td>
                                <td class="p-4 whitespace-nowrap">
                                    {{ $agenda->start_date ? $agenda->start_date->format('d/m/Y') : '-' }}
                                    @if($agenda->end_date && $agenda->end_date != $agenda->start_date)
                                        <span class="text-slate-400">s/d {{ $agenda->end_date->format('d/m/Y') }}</span>
                                    @endif
                                </td>
                                <td class="p-4 whitespace-nowrap">{{ $agenda->time_info ?? '-' }}</td>
                                <td class="p-4">{{ $agenda->location }}</td>
                                <td class="p-4 whitespace-nowrap">
                                    @if($agenda->status === 'upcoming')
                                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#1a6a90]">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#1a6a90]"></span>
                                            <span>Mendatang</span>
                                        </span>
                                    @elseif($agenda->status === 'ongoing')
                                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                            <span>Sedang Berlangsung</span>
                                        </span>
                                    @elseif($agenda->status === 'completed')
                                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500">
                                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                            <span>Selesai</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-rose-600">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                            <span>Dibatalkan</span>
                                        </span>
                                    @endif
                                </td>
                                <td class="p-4 text-right space-x-2.5 whitespace-nowrap">
                                    <a href="{{ route('admin.agendas.edit', $agenda->id) }}" class="text-[#1a6a90] hover:text-[#145270] font-bold">Sunting</a>
                                    <form method="POST" action="{{ route('admin.agendas.destroy', $agenda->id) }}" class="inline" onsubmit="return confirm('Hapus agenda ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:text-rose-800 font-bold">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-8 text-center text-slate-400">Belum ada agenda kegiatan yang tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-100">
                {{ $agendas->links() }}
            </div>
        </div>

    </div>

@endsection
