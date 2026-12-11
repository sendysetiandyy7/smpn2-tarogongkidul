@extends('layouts.admin')

@section('title', 'Catat Prestasi Baru')
@section('header_title', 'Catat Prestasi Siswa Baru')

@section('content')

    <div class="max-w-4xl space-y-6">
        <a href="{{ route('admin.achievements.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800">
            &larr; Kembali ke Basis Data Prestasi
        </a>

        <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-6">
            <h1 class="text-xl font-extrabold text-slate-900 border-b border-slate-100 pb-3">Formulir Pencatatan Kejuaraan Siswa</h1>

            <form method="POST" action="{{ route('admin.achievements.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Basic Information -->
                <div class="space-y-4">
                    <div class="text-xs font-extrabold text-slate-900 uppercase tracking-wider text-[#1a6a90]">
                        1. Informasi Kegiatan & Kejuaraan
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Judul Prestasi *</label>
                        <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Juara 1 Medali Emas OSN Matematika Tingkat Kabupaten" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Ajang Perlombaan / Kegiatan *</label>
                        <input type="text" name="event_name" value="{{ old('event_name') }}" required placeholder="Contoh: Olimpiade Sains Nasional (OSN) Jenjang SMP 2026" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Kategori Lomba *</label>
                            <select name="category_id" required class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                                <option value="">Pilih Kategori</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Tingkat Perlombaan *</label>
                            <select name="level" required class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                                @foreach($levels as $lvl)
                                    <option value="{{ $lvl }}" {{ old('level', 'Kabupaten') === $lvl ? 'selected' : '' }}>Tingkat {{ $lvl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Peringkat / Capaian *</label>
                            <input type="text" name="rank" value="{{ old('rank', 'Juara 1') }}" required placeholder="Juara 1, Medali Emas, Harapan 1, dsb" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Pelaksanaan *</label>
                            <input type="date" name="event_date" value="{{ old('event_date', date('Y-m-d')) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Penyelenggara Kegiatan</label>
                            <input type="text" name="organizer" value="{{ old('organizer') }}" placeholder="Contoh: Balai Pengembangan Talenta Indonesia (BPTI)" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi & Catatan Prestasi</label>
                        <textarea name="description" rows="3" placeholder="Uraian tahapan lomba, skor akhir, atau tantangan yang dihadapi..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">{{ old('description') }}</textarea>
                    </div>
                </div>

                <!-- Delegasi Siswa (Multi-Selection N-to-N) -->
                <div class="space-y-4 pt-4 border-t border-slate-100">
                    <div class="flex items-center justify-between">
                        <div class="text-xs font-extrabold text-slate-900 uppercase tracking-wider text-[#1a6a90]">
                            2. Siswa Delegasi / Peraih Prestasi (Pilih 1 atau Lebih) *
                        </div>
                    </div>
                    <p class="text-xs text-slate-500">Centang siswa yang meraih prestasi ini dan tentukan perannya (Peserta Tunggal, Ketua Tim, Anggota, dsb).</p>

                    <div class="max-h-72 overflow-y-auto border border-slate-200 rounded-2xl p-4 bg-slate-50 space-y-2.5">
                        @foreach($students as $st)
                            <div class="flex items-center justify-between gap-3 p-2 bg-white rounded-xl border border-slate-100 text-xs" x-data="{ checked: {{ in_array($st->id, old('students', [])) ? 'true' : 'false' }} }">
                                <label class="flex items-center gap-2.5 cursor-pointer flex-grow">
                                    <input type="checkbox" name="students[]" value="{{ $st->id }}" x-model="checked" class="rounded border-slate-300 text-[#1a6a90] focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                                    <span class="font-bold text-slate-800">{{ $st->name }}</span>
                                    <span class="text-[10px] text-slate-500 bg-slate-100 px-1.5 py-0.5 rounded">{{ $st->class_name }}</span>
                                    <span class="text-[10px] text-slate-400 font-mono">NISN: {{ $st->nisn }}</span>
                                </label>
                                <div x-show="checked" class="flex items-center gap-1.5">
                                    <span class="text-[10px] text-slate-500">Peran:</span>
                                    <input type="text" name="roles[{{ $st->id }}]" value="{{ old('roles.'.$st->id, 'Peserta') }}" placeholder="Peran dalam tim" class="px-2 py-1 border border-slate-200 rounded text-xs w-32">
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Upload Sertifikat & Dokumentasi -->
                <div class="space-y-4 pt-4 border-t border-slate-100">
                    <div class="text-xs font-extrabold text-slate-900 uppercase tracking-wider text-emerald-800">
                        3. Berkas Sertifikat & Foto Dokumentasi
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                            <label class="block text-xs font-bold text-slate-800 mb-1">File Piagam / Sertifikat Resmi</label>
                            <input type="file" name="certificate_file" accept=".jpg,.jpeg,.png,.pdf,.webp" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-100 file:text-emerald-900">
                            <span class="text-[10px] text-slate-400 mt-1 block">Format: JPG, PNG, PDF. Maksimal 5MB.</span>
                        </div>

                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                            <label class="block text-xs font-bold text-slate-800 mb-1">Foto Dokumentasi Kegiatan (Bisa Banyak)</label>
                            <input type="file" name="photos[]" multiple accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-[#1a6a90]">
                            <span class="text-[10px] text-slate-400 mt-1 block">Foto penyerahan medali, podium, atau tim delegasi.</span>
                        </div>
                    </div>

                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                        <label class="flex items-center gap-2 cursor-pointer text-xs font-bold text-slate-800">
                            <input type="checkbox" name="is_public" value="1" {{ old('is_public', true) ? 'checked' : '' }} class="rounded border-slate-300 text-[#1a6a90]">
                            <span>Tampilkan prestasi ini pada galeri publik dan portofolio sekolah</span>
                        </label>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-3">
                    <a href="{{ route('admin.achievements.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 font-bold text-xs">Batal</a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#1a6a90] hover:bg-[#145270] text-white font-bold text-xs shadow-md">Simpan Prestasi Siswa</button>
                </div>
            </form>
        </div>
    </div>

@endsection
