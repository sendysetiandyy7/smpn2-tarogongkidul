@extends('layouts.admin')

@section('title', 'Sunting Prestasi')
@section('header_title', 'Sunting Data Prestasi Siswa')

@section('content')

    <div class="max-w-4xl space-y-6">
        <a href="{{ route('admin.achievements.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800">
            &larr; Kembali ke Basis Data Prestasi
        </a>

        <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-6">
            <h1 class="text-xl font-extrabold text-slate-900 border-b border-slate-100 pb-3">Sunting Prestasi: {{ $achievement->title }}</h1>

            <form method="POST" action="{{ route('admin.achievements.update', $achievement->id) }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Basic Information -->
                <div class="space-y-4">
                    <div class="text-xs font-extrabold text-slate-900 uppercase tracking-wider text-[#1a6a90]">
                        1. Informasi Kegiatan & Kejuaraan
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Judul Prestasi *</label>
                        <input type="text" name="title" value="{{ old('title', $achievement->title) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Ajang Perlombaan / Kegiatan *</label>
                        <input type="text" name="event_name" value="{{ old('event_name', $achievement->event_name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Kategori Lomba *</label>
                            <select name="category_id" required class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id', $achievement->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Tingkat Perlombaan *</label>
                            <select name="level" required class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                                @foreach($levels as $lvl)
                                    <option value="{{ $lvl }}" {{ old('level', $achievement->level) === $lvl ? 'selected' : '' }}>Tingkat {{ $lvl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Peringkat / Capaian *</label>
                            <input type="text" name="rank" value="{{ old('rank', $achievement->rank) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Pelaksanaan *</label>
                            <input type="date" name="event_date" value="{{ old('event_date', $achievement->event_date ? $achievement->event_date->format('Y-m-d') : '') }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Penyelenggara Kegiatan</label>
                            <input type="text" name="organizer" value="{{ old('organizer', $achievement->organizer) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi & Catatan Prestasi</label>
                        <textarea name="description" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">{{ old('description', $achievement->description) }}</textarea>
                    </div>
                </div>

                <!-- Delegasi Siswa -->
                <div class="space-y-4 pt-4 border-t border-slate-100">
                    <div class="text-xs font-extrabold text-slate-900 uppercase tracking-wider text-[#1a6a90]">
                        2. Siswa Delegasi / Peraih Prestasi (Pilih 1 atau Lebih) *
                    </div>

                    <div class="max-h-72 overflow-y-auto border border-slate-200 rounded-2xl p-4 bg-slate-50 space-y-2.5">
                        @foreach($students as $st)
                            @php
                                $isSelected = in_array($st->id, old('students', $selectedStudentIds));
                                $roleVal = old('roles.'.$st->id, $studentRoles[$st->id] ?? 'Peserta');
                            @endphp
                            <div class="flex items-center justify-between gap-3 p-2 bg-white rounded-xl border border-slate-100 text-xs" x-data="{ checked: {{ $isSelected ? 'true' : 'false' }} }">
                                <label class="flex items-center gap-2.5 cursor-pointer flex-grow">
                                    <input type="checkbox" name="students[]" value="{{ $st->id }}" x-model="checked" class="rounded border-slate-300 text-[#1a6a90] focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                                    <span class="font-bold text-slate-800">{{ $st->name }}</span>
                                    <span class="text-[10px] text-slate-500 bg-slate-100 px-1.5 py-0.5 rounded">{{ $st->class_name }}</span>
                                </label>
                                <div x-show="checked" class="flex items-center gap-1.5">
                                    <span class="text-[10px] text-slate-500">Peran:</span>
                                    <input type="text" name="roles[{{ $st->id }}]" value="{{ $roleVal }}" placeholder="Peran dalam tim" class="px-2 py-1 border border-slate-200 rounded text-xs w-32">
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Existing Attached Files -->
                @if($achievement->files->count() > 0)
                    <div class="space-y-3 pt-4 border-t border-slate-100">
                        <div class="text-xs font-extrabold text-slate-900 uppercase tracking-wider text-slate-700">
                            Berkas Lampiran Saat Ini:
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                            @foreach($achievement->files as $file)
                                <div class="p-2 rounded-xl border border-slate-200 bg-slate-50 flex flex-col justify-between text-center relative group">
                                    @if($file->file_type === 'certificate')
                                        <div class="p-3 bg-slate-100 rounded text-[#1a6a90] font-bold text-xs mb-1 inline-flex items-center justify-center gap-1.5">
                                            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/></svg>
                                            <span>Piagam</span>
                                        </div>
                                    @else
                                        <img src="{{ asset('storage/' . $file->file_path) }}" alt="Foto" class="h-16 w-full object-cover rounded mb-1">
                                    @endif
                                    <span class="text-[10px] text-slate-500 truncate">{{ $file->caption ?? 'File' }}</span>
                                    <button type="button" 
                                            onclick="if(confirm('Hapus lampiran ini?')) { document.getElementById('form-del-file-{{ $file->id }}').submit(); }"
                                            class="text-[11px] text-rose-600 font-bold hover:underline mt-1">
                                        Hapus File
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Upload New Files -->
                <div class="space-y-4 pt-4 border-t border-slate-100">
                    <div class="text-xs font-extrabold text-slate-900 uppercase tracking-wider text-emerald-800">
                        3. Tambah Berkas Sertifikat / Dokumentasi Baru
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                            <label class="block text-xs font-bold text-slate-800 mb-1">Tambah File Piagam Baru</label>
                            <input type="file" name="certificate_file" accept=".jpg,.jpeg,.png,.pdf,.webp" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-100 file:text-emerald-900">
                        </div>

                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                            <label class="block text-xs font-bold text-slate-800 mb-1">Tambah Foto Dokumentasi Baru</label>
                            <input type="file" name="photos[]" multiple accept="image/*" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-[#1a6a90]">
                        </div>
                    </div>

                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                        <label class="flex items-center gap-2 cursor-pointer text-xs font-bold text-slate-800">
                            <input type="checkbox" name="is_public" value="1" {{ old('is_public', $achievement->is_public) ? 'checked' : '' }} class="rounded border-slate-300 text-[#1a6a90]">
                            <span>Tampilkan prestasi ini pada galeri publik</span>
                        </label>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-3">
                    <a href="{{ route('admin.achievements.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 font-bold text-xs">Batal</a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#1a6a90] hover:bg-[#145270] text-white font-bold text-xs shadow-md">Simpan Perubahan</button>
                </div>
            </form>

            <!-- Hidden Delete File Forms -->
            @foreach($achievement->files as $file)
                <form id="form-del-file-{{ $file->id }}" method="POST" action="{{ route('admin.achievements.delete-file', $file->id) }}" class="hidden">
                    @csrf
                    @method('DELETE')
                </form>
            @endforeach

        </div>
    </div>

@endsection
