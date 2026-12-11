@extends('layouts.admin')

@section('title', 'Tambah Data Siswa')
@section('header_title', 'Tambah Siswa Baru')

@section('content')

    <div class="max-w-2xl space-y-6">
        <a href="{{ route('admin.students.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800">
            &larr; Kembali ke Daftar Siswa
        </a>

        <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-6">
            <h1 class="text-xl font-extrabold text-slate-900 border-b border-slate-100 pb-3">Formulir Pendaftaran Siswa</h1>

            <form method="POST" action="{{ route('admin.students.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Induk Siswa Nasional (NISN) *</label>
                    <input type="text" name="nisn" value="{{ old('nisn') }}" required placeholder="Contoh: 0089123456" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20 @error('nisn') border-rose-500 @enderror">
                    @error('nisn') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap Siswa *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Muhammad Fakhri Ramadhan" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20 @error('name') border-rose-500 @enderror">
                    @error('name') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Kelamin *</label>
                        <select name="gender" required class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                            <option value="L" {{ old('gender') === 'L' ? 'selected' : '' }}>Laki-laki (L)</option>
                            <option value="P" {{ old('gender') === 'P' ? 'selected' : '' }}>Perempuan (P)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kelas / Rombel *</label>
                        <input type="text" name="class_name" value="{{ old('class_name', 'IX-A') }}" required placeholder="Contoh: IX-A, VIII-C, VII-B" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">No. Kontak / HP Orang Tua (Opsional, Disimpan Privat)</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" placeholder="081234567890" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                </div>

                <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                    <label class="flex items-center gap-2 cursor-pointer text-xs font-bold text-slate-800">
                        <input type="checkbox" name="is_public" value="1" {{ old('is_public', true) ? 'checked' : '' }} class="rounded border-slate-300 text-[#1a6a90]">
                        <span>Izinkan profil & e-portofolio siswa ini tampil pada pencarian publik</span>
                    </label>
                    <p class="text-[11px] text-slate-500 mt-1 pl-6">
                        Jika dimatikan, data pribadi dan portofolio hanya dapat dilihat oleh tim kesiswaan sekolah di dashboard.
                    </p>
                </div>

                <div class="flex justify-end gap-3 pt-3">
                    <a href="{{ route('admin.students.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 font-bold text-xs">Batal</a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#1a6a90] hover:bg-[#145270] text-white font-bold text-xs shadow-md">Simpan Siswa</button>
                </div>
            </form>
        </div>
    </div>

@endsection
