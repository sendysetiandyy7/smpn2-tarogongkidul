@extends('layouts.admin')

@section('title', 'Manajemen Data Siswa')
@section('header_title', 'Kelola Basis Data Siswa')

@section('content')

    <div class="space-y-6">

        <!-- Header Actions -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-extrabold text-slate-900">Basis Data Siswa & Peserta Didik</h1>
                <p class="text-xs text-slate-500 mt-0.5">Identitas resmi, penempatan rombongan belajar, serta peraihan e-portofolio kejuaraan.</p>
            </div>
            <a href="{{ route('admin.students.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#1a6a90] hover:bg-[#145270] text-white font-bold text-xs shadow-xs transition-colors">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                <span>Tambah Siswa Baru</span>
            </a>
        </div>

        <!-- Filter & Search Bar -->
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
            <form method="GET" action="{{ route('admin.students.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 text-xs">
                <div class="sm:col-span-6">
                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           placeholder="Cari nama siswa, NISN, atau kelas..."
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white focus:outline-none focus:border-[#1a6a90] focus:ring-2 focus:ring-[#1a6a90]/15 transition-all">
                </div>
                <div class="sm:col-span-3">
                    <select name="class_name"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white focus:outline-none focus:border-[#1a6a90] focus:ring-2 focus:ring-[#1a6a90]/15 transition-all">
                        <option value="">Semua Rombel / Kelas</option>
                        @foreach($classes as $c)
                            <option value="{{ $c }}" {{ request('class_name') === $c ? 'selected' : '' }}>Kelas {{ $c }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-3 flex gap-2">
                    <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-[#1a6a90] hover:bg-[#145270] text-white font-bold transition-colors">
                        Cari Siswa
                    </button>
                    @if(request()->anyFilled(['q', 'class_name', 'gender']))
                        <a href="{{ route('admin.students.index') }}" class="py-2.5 px-3.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-center transition-colors">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Students Table -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 text-slate-700 font-bold border-b border-slate-200 text-[11px] uppercase tracking-wider">
                        <tr>
                            <th class="p-4">NISN</th>
                            <th class="p-4">Nama Lengkap Siswa</th>
                            <th class="p-4">Jenis Kelamin</th>
                            <th class="p-4">Kelas</th>
                            <th class="p-4">Prestasi Terdata</th>
                            <th class="p-4">Visibilitas Publik</th>
                            <th class="p-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($students as $student)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="p-4 font-semibold text-slate-600 whitespace-nowrap">
                                    {{ $student->nisn }}
                                </td>
                                <td class="p-4">
                                    <div class="text-sm font-bold text-slate-900 leading-snug">
                                        <a href="{{ route('admin.students.edit', $student->id) }}" class="hover:text-[#1a6a90] transition-colors">
                                            {{ $student->name }}
                                        </a>
                                    </div>
                                    <div class="text-[11px] text-slate-400 mt-0.5">
                                        ID Registrasi: STU-{{ $student->id }}
                                    </div>
                                </td>
                                <td class="p-4 text-slate-600 whitespace-nowrap">
                                    {{ $student->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                </td>
                                <td class="p-4 font-bold text-slate-800 whitespace-nowrap">
                                    {{ $student->class_name }}
                                </td>
                                <td class="p-4 whitespace-nowrap">
                                    @if($student->achievements_count > 0)
                                        <a href="{{ route('achievements.student-portfolio', $student->id) }}" target="_blank" class="text-[#1a6a90] hover:underline font-bold">
                                            {{ $student->achievements_count }} Kejuaraan &rarr;
                                        </a>
                                    @else
                                        <span class="text-slate-400">0 Kejuaraan</span>
                                    @endif
                                </td>
                                <td class="p-4 whitespace-nowrap">
                                    @if($student->is_public)
                                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                            <span>Publik</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-400">
                                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                            <span>Terproteksi</span>
                                        </span>
                                    @endif
                                </td>
                                <td class="p-4 text-right space-x-2.5 whitespace-nowrap">
                                    @if($student->is_public)
                                        <a href="{{ route('achievements.student-portfolio', $student->id) }}" target="_blank" class="text-slate-500 hover:text-slate-900 font-semibold">Portofolio</a>
                                    @endif
                                    <a href="{{ route('admin.students.edit', $student->id) }}" class="text-[#1a6a90] hover:text-[#145270] font-bold">Sunting</a>
                                    <form method="POST" action="{{ route('admin.students.destroy', $student->id) }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data siswa ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:text-rose-800 font-bold">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-10 text-center text-xs text-slate-400">
                                    Tidak ada data siswa yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($students->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $students->links() }}
                </div>
            @endif
        </div>

    </div>

@endsection
