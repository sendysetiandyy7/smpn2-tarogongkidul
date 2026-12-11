@extends('layouts.admin')

@section('title', 'Kelola Profil & Fasilitas Sekolah')
@section('header_title', 'Kelola Profil & Fasilitas Sekolah')

@section('content')

    <div class="space-y-8 max-w-5xl">
        
        <!-- Tab Navigation / Header -->
        <div class="flex items-center justify-between border-b border-slate-200 pb-4">
            <div>
                <h1 class="text-xl font-extrabold text-slate-900">Profil & Sarana Prasarana Sekolah</h1>
                <p class="text-xs text-slate-500 mt-1">Sunting narasi sejarah, visi-misi, sambutan pimpinan, dan sarana fasilitas sekolah.</p>
            </div>
        </div>

        <!-- Form Profil Sekolah (Sejarah, Visi Misi, Sambutan) -->
        <form method="POST" action="{{ route('admin.profiles.update') }}" class="space-y-6">
            @csrf

            <!-- Sambutan Kepala Sekolah -->
            <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-4">
                <h3 class="font-bold text-sm text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#1a6a90]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                    <span>Sambutan Kepala Sekolah</span>
                </h3>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Judul Sambutan</label>
                    <input type="text" name="sambutan_title" value="{{ old('sambutan_title', $profiles['sambutan_kepsek']->title ?? 'Sambutan Kepala Sekolah') }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Isi Sambutan</label>
                    <textarea name="sambutan_content" rows="5" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">{{ old('sambutan_content', $profiles['sambutan_kepsek']->content ?? '') }}</textarea>
                </div>
            </div>

            <!-- Sejarah Sekolah -->
            <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-4">
                <h3 class="font-bold text-sm text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#1a6a90]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M12 7v5l4 2"/></svg>
                    <span>Sejarah Sekolah</span>
                </h3>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Judul Sejarah</label>
                    <input type="text" name="sejarah_title" value="{{ old('sejarah_title', $profiles['sejarah']->title ?? 'Sejarah SMP Negeri 2 Tarogong Kidul') }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Narasi Sejarah</label>
                    <textarea name="sejarah_content" rows="6" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">{{ old('sejarah_content', $profiles['sejarah']->content ?? '') }}</textarea>
                </div>
            </div>

            <!-- Visi dan Misi -->
            <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-4">
                <h3 class="font-bold text-sm text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#1a6a90]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                    <span>Visi, Misi, dan Tujuan Sekolah</span>
                </h3>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Judul Visi & Misi</label>
                    <input type="text" name="visi_misi_title" value="{{ old('visi_misi_title', $profiles['visi_misi']->title ?? 'Visi, Misi, dan Tujuan Sekolah') }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Konten Visi & Misi</label>
                    <textarea name="visi_misi_content" rows="6" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">{{ old('visi_misi_content', $profiles['visi_misi']->content ?? '') }}</textarea>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-6 py-3 rounded-xl bg-[#1a6a90] hover:bg-[#145270] text-white font-bold text-xs shadow-md transition-colors">
                    Simpan Perubahan Profil Sekolah &rarr;
                </button>
            </div>
        </form>

        <!-- Fasilitas Sekolah Management Section -->
        <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-4">
                <div>
                    <h3 class="font-extrabold text-base text-slate-900">Kelola Fasilitas / Sarana Prasarana</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Daftar sarana fisik pendukung kegiatan belajar mengajar.</p>
                </div>
                <button @click="$refs.modalAddFacility.showModal()" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#1a6a90] text-white font-bold text-xs hover:bg-[#145270] transition-colors">
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                    <span>Tambah Fasilitas</span>
                </button>
            </div>

            <!-- Facilities Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 text-slate-800 font-bold border-b border-slate-200">
                        <tr>
                            <th class="p-3">Nama Fasilitas</th>
                            <th class="p-3">Kondisi</th>
                            <th class="p-3">Kapasitas</th>
                            <th class="p-3">Deskripsi Singkat</th>
                            <th class="p-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($facilities as $fac)
                            <tr class="hover:bg-slate-50/50">
                                <td class="p-3 font-bold text-slate-800">{{ $fac->name }}</td>
                                <td class="p-3">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        {{ $fac->condition }}
                                    </span>
                                </td>
                                <td class="p-3">{{ $fac->capacity ? $fac->capacity . ' Orang' : '-' }}</td>
                                <td class="p-3 max-w-xs truncate">{{ $fac->description }}</td>
                                <td class="p-3 text-right space-x-2">
                                    <form method="POST" action="{{ route('admin.facilities.destroy', $fac->id) }}" class="inline" onsubmit="return confirm('Hapus fasilitas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:text-rose-800 font-bold text-xs">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-6 text-center text-slate-400">Belum ada data fasilitas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Modal Tambah Fasilitas -->
    <dialog x-ref="modalAddFacility" class="rounded-2xl p-6 sm:p-8 max-w-lg w-full backdrop:bg-slate-900/60 shadow-2xl border border-slate-200">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
            <h3 class="font-extrabold text-slate-900 text-sm">Tambah Fasilitas Baru</h3>
            <button @click="$refs.modalAddFacility.close()" class="text-slate-400 hover:text-slate-700 text-xl font-bold">&times;</button>
        </div>

        <form method="POST" action="{{ route('admin.facilities.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Fasilitas *</label>
                <input type="text" name="name" required placeholder="Laboratorium Bahasa, Lapangan Futsal, dsb" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kondisi *</label>
                    <select name="condition" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                        <option value="Sangat Baik">Sangat Baik</option>
                        <option value="Baik">Baik</option>
                        <option value="Dalam Perawatan">Dalam Perawatan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kapasitas (Orang)</label>
                    <input type="number" name="capacity" placeholder="40" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Fasilitas</label>
                <textarea name="description" rows="3" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" @click="$refs.modalAddFacility.close()" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-semibold text-xs">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#1a6a90] text-white font-bold text-xs hover:bg-[#145270]">Simpan Fasilitas</button>
            </div>
        </form>
    </dialog>

@endsection
