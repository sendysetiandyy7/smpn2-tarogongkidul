@extends('layouts.admin')

@section('title', 'Sunting Arsip Kepala Sekolah')
@section('header_title', 'Sunting Riwayat Kepala Sekolah')

@section('content')

    <div class="max-w-4xl space-y-6">
        <a href="{{ route('admin.principals.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800">
            &larr; Kembali ke Histori Kepala Sekolah
        </a>

        <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-6">
            <h1 class="text-xl font-extrabold text-slate-900 border-b border-slate-100 pb-3">Sunting Riwayat: {{ $principal->name }}</h1>

            <form method="POST" action="{{ route('admin.principals.update', $principal->id) }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                    <div class="sm:col-span-8">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap Kepala Sekolah *</label>
                        <input type="text" name="name" value="{{ old('name', $principal->name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                    </div>
                    <div class="sm:col-span-4">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Urutan Kronologis *</label>
                        <input type="number" name="order_number" value="{{ old('order_number', $principal->order_number) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">NIP (Nomor Induk Pegawai)</label>
                        <input type="text" name="nip" value="{{ old('nip', $principal->nip) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Foto Formal Kepala Sekolah</label>
                        @if($principal->photo)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $principal->photo) }}" alt="Foto" class="w-14 h-14 object-cover rounded-xl border border-slate-200">
                            </div>
                        @endif
                        <input type="file" name="photo" accept="image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-[#1a6a90] hover:file:bg-slate-100 border border-slate-200/70">
                    </div>
                </div>

                <!-- Masa Jabatan -->
                <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 space-y-4">
                    <div class="text-xs font-bold text-slate-900">Periode Masa Jabatan:</div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Tahun Mulai Menjabat *</label>
                            <input type="number" name="period_start" value="{{ old('period_start', $latestPeriod ? $latestPeriod->period_start : '') }}" required min="1950" max="2099" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Tahun Akhir (Kosongkan jika aktif)</label>
                            <input type="number" name="period_end" value="{{ old('period_end', $latestPeriod ? $latestPeriod->period_end : '') }}" min="1950" max="2099" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                        </div>
                        <div class="flex items-center pt-5">
                            <label class="flex items-center gap-2 cursor-pointer text-xs font-bold text-emerald-800">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $latestPeriod && $latestPeriod->is_active) ? 'checked' : '' }} class="rounded border-slate-300 text-emerald-600">
                                <span>Sedang Aktif Menjabat</span>
                            </label>
                        </div>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Catatan / Tema Periode</label>
                        <input type="text" name="period_notes" value="{{ old('period_notes', $latestPeriod ? $latestPeriod->notes : '') }}" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Biografi Singkat</label>
                    <textarea name="biography" rows="4" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">{{ old('biography', $principal->biography) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Narasi & Capaian Selama Menjabat</label>
                    <textarea name="achievements_summary" rows="5" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">{{ old('achievements_summary', $principal->achievements_summary) }}</textarea>
                </div>

                <div class="flex justify-end gap-3 pt-3">
                    <a href="{{ route('admin.principals.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 font-bold text-xs">Batal</a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#1a6a90] hover:bg-[#145270] text-white font-bold text-xs shadow-md">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

@endsection
