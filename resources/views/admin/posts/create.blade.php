@extends('layouts.admin')

@section('title', 'Tulis Berita Baru')
@section('header_title', 'Tulis Berita & Pengumuman Baru')

@section('content')

    <div class="max-w-4xl space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <a href="{{ route('admin.posts.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800">
                    &larr; Kembali ke Daftar Berita
                </a>
                <h1 class="text-xl font-extrabold text-slate-900 mt-1">Publikasikan Artikel Baru</h1>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.posts.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-4">
                
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Judul Artikel *</label>
                    <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Siswa SMPN 2 Meraih Juara 1 OSN Matematika" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kategori *</label>
                        <select name="category_id" required class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Status Publikasi *</label>
                        <select name="status" required class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                            <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Publikasikan Sekarang (Published)</option>
                            <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Simpan Sebagai Konsep (Draft)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Ringkasan Singkat (Excerpt)</label>
                    <textarea name="excerpt" rows="2" placeholder="Ringkasan 1-2 kalimat untuk preview di halaman beranda..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">{{ old('excerpt') }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Foto Sampul (Thumbnail)</label>
                    <input type="file" name="thumbnail" accept="image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-[#1a6a90] hover:file:bg-slate-200">
                    <span class="text-[11px] text-slate-400 mt-1 block">Format: JPG, PNG, WEBP. Maksimal 3MB.</span>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Konten Lengkap Artikel *</label>
                    <textarea name="content" rows="10" required placeholder="Tuliskan isi warta atau pengumuman secara lengkap di sini..." class="w-full px-4 py-3 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20 font-sans leading-relaxed">{{ old('content') }}</textarea>
                </div>

            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.posts.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 font-bold text-xs">Batal</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#1a6a90] hover:bg-[#145270] text-white font-bold text-xs shadow-md">Simpan & Terbitkan</button>
            </div>
        </form>
    </div>

@endsection
