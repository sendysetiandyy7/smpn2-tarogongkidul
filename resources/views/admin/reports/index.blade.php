@extends('layouts.admin')

@section('title', 'Laporan Rekapitulasi Prestasi')
@section('header_title', 'Laporan & Rekapitulasi Prestasi Siswa')

@section('content')

    <div class="space-y-6">

        <!-- Header & Export Action -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-extrabold text-slate-900">Rekapitulasi Prestasi & Ekspor CSV</h1>
                <p class="text-xs text-slate-500 mt-0.5">Filter data kejuaraan berdasarkan rentang tahun, tingkat, dan kategori bidang perlombaan.</p>
            </div>

            <a href="{{ route('admin.reports.export', ['year' => request('year'), 'category_id' => request('category_id'), 'level' => request('level')]) }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#1a6a90] hover:bg-[#145270] text-white font-bold text-xs shadow-xs transition-colors">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>
                <span>Unduh Dokumen CSV</span>
            </a>
        </div>

        <!-- Filter Parameters -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs space-y-3">
            <div class="text-xs font-bold text-slate-800">
                Parameter Filter Rekapitulasi
            </div>

            <form method="GET" action="{{ route('admin.reports.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 text-xs">

                <!-- Filter Tahun -->
                <div class="sm:col-span-3">
                    <label class="block text-[11px] font-semibold text-slate-500 mb-1">Tahun Kejuaraan</label>
                    <select name="year" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white focus:outline-none focus:border-[#1a6a90] focus:ring-2 focus:ring-[#1a6a90]/15">
                        <option value="">Semua Tahun</option>
                        @foreach($years as $yr)
                            <option value="{{ $yr }}" {{ request('year') == $yr ? 'selected' : '' }}>Tahun {{ $yr }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Kategori -->
                <div class="sm:col-span-4">
                    <label class="block text-[11px] font-semibold text-slate-500 mb-1">Kategori Bidang</label>
                    <select name="category_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white focus:outline-none focus:border-[#1a6a90] focus:ring-2 focus:ring-[#1a6a90]/15">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Tingkat -->
                <div class="sm:col-span-2">
                    <label class="block text-[11px] font-semibold text-slate-500 mb-1">Tingkat</label>
                    <select name="level" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white focus:outline-none focus:border-[#1a6a90] focus:ring-2 focus:ring-[#1a6a90]/15">
                        <option value="">Semua</option>
                        @foreach(['Sekolah', 'Kecamatan', 'Kabupaten', 'Provinsi', 'Nasional', 'Internasional'] as $lvl)
                            <option value="{{ $lvl }}" {{ request('level') === $lvl ? 'selected' : '' }}>{{ $lvl }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-3 flex items-end gap-2">
                    <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-[#1a6a90] hover:bg-[#145270] text-white font-bold transition-colors">
                        Terapkan
                    </button>
                    @if(request()->anyFilled(['year', 'category_id', 'level']))
                        <a href="{{ route('admin.reports.index') }}" class="py-2.5 px-3.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-center transition-colors">
                            Reset
                        </a>
                    @endif
                </div>

            </form>
        </div>

        <!-- Summary Stats -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-500 block">Total Kejuaraan Sesuai Filter</span>
                    <div class="text-2xl font-extrabold text-[#1a6a90] mt-1">{{ $totalItems }} Prestasi</div>
                </div>
                <div class="w-11 h-11 rounded-xl bg-slate-100 text-[#1a6a90] flex items-center justify-center border border-slate-200/70">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/></svg>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-slate-500 block">Total Siswa Delegasi / Tim</span>
                    <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $totalParticipants }} Partisipan</div>
                </div>
                <div class="w-11 h-11 rounded-xl bg-slate-100 text-[#1a6a90] flex items-center justify-center border border-slate-200/70">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
            </div>
        </div>

        <!-- Preview Table -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-5 py-4 bg-slate-50/80 border-b border-slate-200/80 flex items-center justify-between text-xs">
                <span class="font-extrabold text-slate-900">Pratinjau Dokumen Rekapitulasi</span>
                <span class="font-semibold text-slate-500">{{ $totalItems }} baris data</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 text-slate-700 font-bold border-b border-slate-200 text-[11px] uppercase tracking-wider">
                        <tr>
                            <th class="p-3.5">No</th>
                            <th class="p-3.5">Nama Kejuaraan / Judul</th>
                            <th class="p-3.5">Kategori</th>
                            <th class="p-3.5">Tingkat</th>
                            <th class="p-3.5">Peringkat</th>
                            <th class="p-3.5">Tanggal</th>
                            <th class="p-3.5">Siswa Peraih</th>
                            <th class="p-3.5">Kelas</th>
                            <th class="p-3.5">Peran Tim</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($achievements as $ach)
                            @if($ach->students->isEmpty())
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="p-3.5 text-slate-400 font-medium">{{ $loop->iteration }}</td>
                                    <td class="p-3.5 font-bold text-slate-900">{{ $ach->title }}</td>
                                    <td class="p-3.5">{{ $ach->category->name ?? '-' }}</td>
                                    <td class="p-3.5">{{ $ach->level }}</td>
                                    <td class="p-3.5 font-bold text-[#1a6a90]">{{ $ach->rank }}</td>
                                    <td class="p-3.5 whitespace-nowrap">{{ $ach->event_date ? $ach->event_date->format('d/m/Y') : '-' }}</td>
                                    <td class="p-3.5 text-slate-400">-</td>
                                    <td class="p-3.5 text-slate-400">-</td>
                                    <td class="p-3.5 text-slate-400">-</td>
                                </tr>
                            @else
                                @foreach($ach->students as $student)
                                    <tr class="hover:bg-slate-50/70 transition-colors">
                                        <td class="p-3.5 text-slate-400 font-medium">{{ $loop->parent->iteration }}.{{ $loop->iteration }}</td>
                                        <td class="p-3.5 font-bold text-slate-900">{{ $ach->title }}</td>
                                        <td class="p-3.5">{{ $ach->category->name ?? '-' }}</td>
                                        <td class="p-3.5">{{ $ach->level }}</td>
                                        <td class="p-3.5 font-bold text-[#1a6a90]">{{ $ach->rank }}</td>
                                        <td class="p-3.5 whitespace-nowrap">{{ $ach->event_date ? $ach->event_date->format('d/m/Y') : '-' }}</td>
                                        <td class="p-3.5 font-bold text-slate-800">{{ $student->name }}</td>
                                        <td class="p-3.5 whitespace-nowrap">{{ $student->class_name }}</td>
                                        <td class="p-3.5 text-slate-600">{{ $student->pivot->role_in_team ?? 'Peserta' }}</td>
                                    </tr>
                                @endforeach
                            @endif
                        @empty
                            <tr>
                                <td colspan="9" class="p-10 text-center text-xs text-slate-400">
                                    Tidak ada data prestasi yang sesuai dengan filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

@endsection
