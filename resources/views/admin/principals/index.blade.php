@extends('layouts.admin')

@section('title', 'Manajemen Histori Kepala Sekolah')
@section('header_title', 'Kelola Pojok Histori Kepala Sekolah')

@section('content')

    <div class="space-y-6">
        
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-extrabold text-slate-900">Histori & Arsip Kepemimpinan Kepala Sekolah</h1>
                <p class="text-xs text-slate-500 mt-0.5">Kelola dokumentasi kronologis masa jabatan, narasi biografi, dan rekam capaian para kepala sekolah.</p>
            </div>
            <a href="{{ route('admin.principals.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#1a6a90] hover:bg-[#145270] text-white font-bold text-xs shadow-sm transition-colors">
                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                <span>Tambah Arsip Kepala Sekolah</span>
            </a>
        </div>

        <!-- Principals List Table -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 text-slate-800 font-bold border-b border-slate-200">
                        <tr>
                            <th class="p-4">Urutan</th>
                            <th class="p-4">Foto & Nama Kepala Sekolah</th>
                            <th class="p-4">NIP</th>
                            <th class="p-4">Masa Jabatan</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($principals as $pr)
                            @php $period = $pr->periods->first(); @endphp
                            <tr class="hover:bg-slate-50/50">
                                <td class="p-4 font-black text-slate-400">
                                    #{{ $pr->order_number }}
                                </td>
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200/70 text-[#1a6a90] font-bold flex items-center justify-center flex-shrink-0 overflow-hidden">
                                            @if($pr->photo)
                                                <img src="{{ asset('storage/' . $pr->photo) }}" alt="{{ $pr->name }}" class="w-full h-full object-cover">
                                            @else
                                                <span>KS</span>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="font-bold text-slate-900 text-sm">{{ $pr->name }}</div>
                                            <div class="text-[11px] text-[#1a6a90] font-medium">{{ $period->notes ?? 'Kepala Sekolah' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4">{{ $pr->nip ?? '-' }}</td>
                                <td class="p-4 font-semibold text-slate-800 whitespace-nowrap">
                                    {{ $period ? $period->formatted_period : '-' }}
                                </td>
                                <td class="p-4">
                                    <span class="px-2.5 py-1 rounded-md text-[10px] font-bold {{ $period && $period->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $period && $period->is_active ? 'Aktif Menjabat' : 'Purnatugas / Selesai' }}
                                    </span>
                                </td>
                                <td class="p-4 text-right space-x-2 whitespace-nowrap">
                                    <a href="{{ route('principals.show', $pr->id) }}" target="_blank" class="text-slate-500 hover:text-slate-800 font-bold">Lihat ↗</a>
                                    <a href="{{ route('admin.principals.edit', $pr->id) }}" class="text-[#1a6a90] hover:text-[#145270] font-bold">Sunting</a>
                                    <form method="POST" action="{{ route('admin.principals.destroy', $pr->id) }}" class="inline" onsubmit="return confirm('Hapus data riwayat kepemimpinan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:text-rose-800 font-bold">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-8 text-center text-slate-400">Belum ada data histori kepala sekolah.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

@endsection
