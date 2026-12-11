@extends('layouts.admin')

@section('title', 'Manajemen Berita & Pengumuman')
@section('header_title', 'Kelola Berita & Pengumuman Sekolah')

@section('content')

    <div class="space-y-6">

        <!-- Header & Action Button -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-extrabold text-slate-900">Daftar Berita & Pengumuman</h1>
                <p class="text-xs text-slate-500 mt-0.5">Publikasi warta institusi, laporan kegiatan, liputan prestasi, dan edaran resmi.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5 text-xs font-semibold">
                <button type="button"
                        @click="$refs.modalManageCategories.showModal()"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:border-[#1a6a90] hover:text-[#1a6a90] text-slate-700 shadow-2xs transition-colors">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 5 6.3 6.3a2.4 2.4 0 0 1 0 3.4L17 19"/><path d="M9.586 5.586A2 2 0 0 0 8.172 5H3a1 1 0 0 0-1 1v5.172a2 2 0 0 0 .586 1.414L8.29 18.29a2.426 2.426 0 0 0 3.42 0l3.58-3.58a2.426 2.426 0 0 0 0-3.42z"/><circle cx="6.5" cy="9.5" r=".5" fill="currentColor"/></svg>
                    <span>Kelola Kategori</span>
                </button>
                <a href="{{ route('admin.posts.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#1a6a90] hover:bg-[#145270] text-white font-bold shadow-xs transition-colors">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                    <span>Tulis Warta Baru</span>
                </a>
            </div>
        </div>

        <!-- Filter and Search Bar -->
        <div class="bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs">
            <form method="GET" action="{{ route('admin.posts.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 text-xs">
                <div class="sm:col-span-6">
                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           placeholder="Cari judul artikel atau berita..."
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
                <div class="sm:col-span-3 flex gap-2">
                    <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-[#1a6a90] hover:bg-[#145270] text-white font-bold transition-colors">
                        Filter
                    </button>
                    @if(request()->anyFilled(['q', 'category_id', 'status']))
                        <a href="{{ route('admin.posts.index') }}" class="py-2.5 px-3.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-center transition-colors">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Posts Table -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 text-slate-700 font-bold border-b border-slate-200 text-[11px] uppercase tracking-wider">
                        <tr>
                            <th class="p-4">Judul Artikel</th>
                            <th class="p-4">Kategori</th>
                            <th class="p-4">Status</th>
                            <th class="p-4">Tanggal Rilis</th>
                            <th class="p-4">Tayangan</th>
                            <th class="p-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($posts as $post)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="p-4">
                                    <div class="text-sm font-bold text-slate-900 max-w-md line-clamp-1">
                                        <a href="{{ route('admin.posts.edit', $post->id) }}" class="hover:text-[#1a6a90] transition-colors">
                                            {{ $post->title }}
                                        </a>
                                    </div>
                                    <div class="text-[11px] text-slate-400 mt-0.5">
                                        Penulis: {{ $post->user->name ?? 'Humas' }}
                                    </div>
                                </td>
                                <td class="p-4 font-semibold text-slate-700 whitespace-nowrap">
                                    {{ $post->category->name ?? 'Warta' }}
                                </td>
                                <td class="p-4 whitespace-nowrap">
                                    @if($post->status === 'published')
                                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                            <span>Terbit</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500">
                                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                            <span>Konsep</span>
                                        </span>
                                    @endif
                                </td>
                                <td class="p-4 text-slate-600 whitespace-nowrap">
                                    {{ $post->published_at ? $post->published_at->format('d/m/Y H:i') : '-' }}
                                </td>
                                <td class="p-4 text-slate-600 whitespace-nowrap">
                                    {{ number_format($post->views) }} kali
                                </td>
                                <td class="p-4 text-right space-x-2.5 whitespace-nowrap">
                                    <a href="{{ route('posts.show', $post->slug) }}" target="_blank" class="text-slate-500 hover:text-slate-900 font-semibold">Lihat</a>
                                    <a href="{{ route('admin.posts.edit', $post->id) }}" class="text-[#1a6a90] hover:text-[#145270] font-bold">Sunting</a>
                                    <form method="POST" action="{{ route('admin.posts.destroy', $post->id) }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus warta ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:text-rose-800 font-bold">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-10 text-center text-xs text-slate-400">
                                    Belum ada artikel warta atau pengumuman.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($posts->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $posts->links() }}
                </div>
            @endif
        </div>

    </div>

    <!-- Modal Kelola Kategori -->
    <dialog x-ref="modalManageCategories" class="m-auto rounded-2xl border border-slate-200 p-6 max-w-lg w-full bg-white shadow-xl backdrop:bg-slate-950/60">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3.5 mb-4">
            <h3 class="text-sm font-extrabold text-slate-900">Kelola Kategori Warta & Pengumuman</h3>
            <button type="button" @click="$refs.modalManageCategories.close()" class="w-8 h-8 rounded-lg hover:bg-slate-100 text-slate-400 hover:text-slate-700 flex items-center justify-center text-lg font-bold transition-colors">&times;</button>
        </div>

        <!-- Add Category Form -->
        <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-3 mb-5 bg-slate-50 p-4 rounded-xl border border-slate-200/80 text-xs">
            @csrf
            <div class="font-bold text-slate-800">Tambah Kategori Baru</div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                <input type="text" name="name" required placeholder="Nama Kategori..." class="px-3 py-2 rounded-lg border border-slate-200 bg-white focus:outline-none focus:border-[#1a6a90]">
                <select name="type" required class="px-3 py-2 rounded-lg border border-slate-200 bg-white focus:outline-none focus:border-[#1a6a90]">
                    <option value="berita">Jenis: Berita</option>
                    <option value="pengumuman">Jenis: Pengumuman</option>
                </select>
            </div>
            <button type="submit" class="w-full py-2.5 rounded-lg bg-[#1a6a90] hover:bg-[#145270] text-white font-bold transition-colors">
                Simpan Kategori
            </button>
        </form>

        <!-- Category List -->
        <div class="divide-y divide-slate-100 max-h-60 overflow-y-auto text-xs">
            @foreach($categories as $cat)
                <div class="py-2.5 flex items-center justify-between">
                    <div>
                        <span class="font-bold text-slate-900">{{ $cat->name }}</span>
                        <span class="text-slate-400 ml-1.5 text-[11px] capitalize">({{ $cat->type }})</span>
                    </div>
                    <form method="POST" action="{{ route('admin.categories.destroy', $cat->id) }}" onsubmit="return confirm('Hapus kategori ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-rose-600 hover:text-rose-800 font-bold">Hapus</button>
                    </form>
                </div>
            @endforeach
        </div>
    </dialog>

@endsection
