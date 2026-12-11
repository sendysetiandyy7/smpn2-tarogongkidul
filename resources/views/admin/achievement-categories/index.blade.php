@extends('layouts.admin')

@section('title', 'Kategori Prestasi')
@section('header_title', 'Kelola Kategori Prestasi Siswa')

@section('content')

    <div class="space-y-6 max-w-5xl">
        
        <div class="flex items-center justify-between border-b border-slate-200 pb-4">
            <div>
                <h1 class="text-xl font-extrabold text-slate-900">Kategori Bidang Prestasi</h1>
                <p class="text-xs text-slate-500 mt-0.5">Kelola klasifikasi bidang perlombaan seperti Sains, Olahraga, Seni Budaya, IT/Robotika, dan Keagamaan.</p>
            </div>
            <button @click="$refs.modalAddCat.showModal()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#1a6a90] hover:bg-[#145270] text-white font-bold text-xs shadow-xs transition-colors">
                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                <span>Tambah Kategori Prestasi</span>
            </button>
        </div>

        <!-- Categories Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($categories as $cat)
                <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-xs flex flex-col justify-between space-y-4">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200/70 text-[#1a6a90] flex items-center justify-center font-bold">
                                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/></svg>
                            </span>
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-black bg-slate-100 text-slate-700">
                                {{ $cat->achievements_count }} Kejuaraan
                            </span>
                        </div>
                        <h3 class="font-bold text-base text-slate-900 leading-snug">{{ $cat->name }}</h3>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">{{ $cat->description ?? 'Tidak ada deskripsi.' }}</p>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-[11px] text-slate-400 font-mono">/{{ $cat->slug }}</span>
                        <div class="space-x-2">
                            <form method="POST" action="{{ route('admin.achievement-categories.destroy', $cat->id) }}" class="inline" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:text-rose-800 font-bold text-xs">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>

    <!-- Modal Tambah Kategori -->
    <dialog x-ref="modalAddCat" class="m-auto rounded-2xl p-6 sm:p-7 max-w-md w-full backdrop:bg-slate-950/60 shadow-xl border border-slate-200">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
            <h3 class="font-extrabold text-slate-900 text-sm">Tambah Kategori Prestasi Baru</h3>
            <button @click="$refs.modalAddCat.close()" class="text-slate-400 hover:text-slate-700 text-xl font-bold">&times;</button>
        </div>

        <form method="POST" action="{{ route('admin.achievement-categories.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Kategori *</label>
                <input type="text" name="name" required placeholder="Contoh: Debat & Bahasa Asing" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#1a6a90] focus:ring-2 focus:ring-[#1a6a90]/15">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Kategori</label>
                <textarea name="description" rows="3" placeholder="Uraian bidang kejuaraan..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-[#1a6a90] focus:ring-2 focus:ring-[#1a6a90]/15"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" @click="$refs.modalAddCat.close()" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#1a6a90] hover:bg-[#145270] text-white font-bold text-xs transition-colors">Simpan Kategori</button>
            </div>
        </form>
    </dialog>

@endsection
