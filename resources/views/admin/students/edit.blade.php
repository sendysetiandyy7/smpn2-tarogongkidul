@extends('layouts.admin')

@section('title', 'Sunting Data Siswa')
@section('header_title', 'Sunting Data Siswa')

@section('content')

    <div class="max-w-2xl space-y-6">
        <a href="{{ route('admin.students.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800">
            &larr; Kembali ke Daftar Siswa
        </a>

        <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-6">
            <h1 class="text-xl font-extrabold text-slate-900 border-b border-slate-100 pb-3">Sunting Siswa: {{ $student->name }}</h1>

            <form method="POST" action="{{ route('admin.students.update', $student->id) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Induk Siswa Nasional (NISN) *</label>
                    <input type="text" name="nisn" value="{{ old('nisn', $student->nisn) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap Siswa *</label>
                    <input type="text" name="name" value="{{ old('name', $student->name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Kelamin *</label>
                        <select name="gender" required class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                            <option value="L" {{ old('gender', $student->gender) === 'L' ? 'selected' : '' }}>Laki-laki (L)</option>
                            <option value="P" {{ old('gender', $student->gender) === 'P' ? 'selected' : '' }}>Perempuan (P)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kelas / Rombel *</label>
                        <input type="text" name="class_name" value="{{ old('class_name', $student->class_name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">No. Kontak / HP</label>
                    <input type="text" name="phone" value="{{ old('phone', $student->phone) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                </div>

                <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                    <label class="flex items-center gap-2 cursor-pointer text-xs font-bold text-slate-800">
                        <input type="checkbox" name="is_public" value="1" {{ old('is_public', $student->is_public) ? 'checked' : '' }} class="rounded border-slate-300 text-[#1a6a90]">
                        <span>Tampilkan siswa & e-portofolionya pada pencarian publik</span>
                    </label>
                </div>

                <div class="flex justify-end gap-3 pt-3">
                    <a href="{{ route('admin.students.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 font-bold text-xs">Batal</a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#1a6a90] hover:bg-[#145270] text-white font-bold text-xs shadow-md">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

@endsection
