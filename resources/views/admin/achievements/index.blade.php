@extends('layouts.admin')

@section('title', 'Basis Data Prestasi Siswa')
@section('header_title', 'Kelola Basis Data Prestasi Siswa')

@section('content')

    <div class="space-y-6">

        <!-- Header Actions -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-extrabold text-slate-900">Basis Data Prestasi Siswa</h1>
                <p class="text-xs text-slate-500 mt-0.5">Pencatatan kejuaraan, delegasi tim peraih, sertifikat piagam, dan dokumentasi foto.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5 text-xs font-semibold">
                <a href="{{ route('admin.reports.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:border-[#1a6a90] hover:text-[#1a6a90] text-slate-700 shadow-2xs transition-colors">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>
                    <span>Ekspor CSV</span>
                </a>
                <a href="{{ route('admin.achievements.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#1a6a90] hover:bg-[#145270] text-white font-bold shadow-xs transition-colors">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                    <span>Catat Prestasi Baru</span>
                </a>
            </div>
        </div>

        <!-- Filter & Search Bar -->
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
            <form method="GET" action="{{ route('admin.achievements.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 text-xs">
                <div class="sm:col-span-4">
                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           placeholder="Cari judul kejuaraan atau nama siswa..."
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white focus:outline-none focus:border-[#1a6a90] focus:ring-2 focus:ring-[#1a6a90]/15 transition-all">
                </div>
                <div class="sm:col-span-3">
                    <select name="category_id"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white focus:outline-none focus:border-[#1a6a90] focus:ring-2 focus:ring-[#1a6a90]/15 transition-all">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <select name="level"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white focus:outline-none focus:border-[#1a6a90] focus:ring-2 focus:ring-[#1a6a90]/15 transition-all">
                        <option value="">Semua Tingkat</option>
                        @foreach(['Sekolah', 'Kecamatan', 'Kabupaten', 'Provinsi', 'Nasional', 'Internasional'] as $lvl)
                            <option value="{{ $lvl }}" {{ request('level') === $lvl ? 'selected' : '' }}>{{ $lvl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-3 flex gap-2">
                    <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-[#1a6a90] hover:bg-[#145270] text-white font-bold transition-colors">
                        Cari & Filter
                    </button>
                    @if(request()->anyFilled(['q', 'category_id', 'level', 'year']))
                        <a href="{{ route('admin.achievements.index') }}" class="py-2.5 px-3.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-center transition-colors">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Achievements Table -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 text-slate-700 font-bold border-b border-slate-200 text-[11px] uppercase tracking-wider">
                        <tr>
                            <th class="p-4">Kejuaraan / Perlombaan</th>
                            <th class="p-4">Kategori</th>
                            <th class="p-4">Peringkat & Tingkat</th>
                            <th class="p-4">Peserta Didik</th>
                            <th class="p-4">Tanggal</th>
                            <th class="p-4">Visibilitas</th>
                            <th class="p-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($achievements as $ach)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="p-4">
                                    <div class="text-sm font-bold text-slate-900 leading-snug max-w-xs">
                                        <a href="{{ route('admin.achievements.edit', $ach->id) }}" class="hover:text-[#1a6a90] transition-colors">
                                            {{ $ach->title }}
                                        </a>
                                    </div>
                                    <div class="text-[11px] text-slate-400 mt-0.5">
                                        {{ $ach->organizer ?? 'Penyelenggara tidak dicantumkan' }}
                                    </div>
                                </td>
                                <td class="p-4 font-semibold text-slate-700 whitespace-nowrap">
                                    {{ $ach->category->name ?? 'Umum' }}
                                </td>
                                <td class="p-4 whitespace-nowrap">
                                    <span class="text-xs font-bold text-[#1a6a90] block">
                                        {{ $ach->rank }}
                                    </span>
                                    <span class="text-[11px] text-slate-500 block mt-0.5">
                                        Tingkat {{ $ach->level }}
                                    </span>
                                </td>
                                <td class="p-4">
                                    <div class="space-y-0.5">
                                        @forelse($ach->students as $st)
                                            <div class="text-xs text-slate-700">
                                                {{ $st->name }} <span class="text-slate-400">({{ $st->class_name }})</span>
                                            </div>
                                        @empty
                                            <span class="text-slate-400">-</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="p-4 text-slate-600 whitespace-nowrap">
                                    {{ $ach->event_date ? $ach->event_date->format('d/m/Y') : '-' }}
                                </td>
                                <td class="p-4 whitespace-nowrap">
                                    @if($ach->is_public)
                                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                            <span>Publik</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-400">
                                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                            <span>Privat</span>
                                        </span>
                                    @endif
                                </td>
                                <td class="p-4 text-right space-x-2.5 whitespace-nowrap">
                                    <a href="{{ route('achievements.show', $ach->slug) }}" target="_blank" class="text-slate-500 hover:text-slate-900 font-semibold">Lihat</a>
                                    <a href="{{ route('admin.achievements.edit', $ach->id) }}" class="text-[#1a6a90] hover:text-[#145270] font-bold">Sunting</a>
                                    <form method="POST" action="{{ route('admin.achievements.destroy', $ach->id) }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data prestasi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:text-rose-800 font-bold">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-10 text-center text-xs text-slate-400">
                                    Belum ada data prestasi yang tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($achievements->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $achievements->links() }}
                </div>
            @endif
        </div>

    </div>

@endsection
