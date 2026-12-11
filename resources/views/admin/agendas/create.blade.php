@extends('layouts.admin')

@section('title', 'Buat Agenda Baru')
@section('header_title', 'Buat Agenda Kegiatan Baru')

@section('content')

    <div class="max-w-3xl space-y-6">
        <a href="{{ route('admin.agendas.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800">
            &larr; Kembali ke Daftar Agenda
        </a>

        <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-6">
            <h1 class="text-xl font-extrabold text-slate-900 border-b border-slate-100 pb-3">Formulir Agenda Baru</h1>

            <form method="POST" action="{{ route('admin.agendas.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Kegiatan *</label>
                    <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Rapat Pleno Komite & Orang Tua Murid" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Mulai *</label>
                        <input type="date" name="start_date" value="{{ old('start_date', date('Y-m-d')) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Selesai (Opsional)</label>
                        <input type="date" name="end_date" value="{{ old('end_date') }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Waktu / Pukul</label>
                        <input type="text" name="time_info" value="{{ old('time_info', '08.00 - 12.00 WIB') }}" placeholder="Contoh: 08.00 - 12.00 WIB" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Status Kegiatan *</label>
                        <select name="status" required class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                            <option value="upcoming" {{ old('status') === 'upcoming' ? 'selected' : '' }}>Mendatang (Upcoming)</option>
                            <option value="ongoing" {{ old('status') === 'ongoing' ? 'selected' : '' }}>Sedang Berlangsung (Ongoing)</option>
                            <option value="completed" {{ old('status') === 'completed' ? 'selected' : '' }}>Selesai (Completed)</option>
                            <option value="cancelled" {{ old('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan (Cancelled)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Lokasi / Tempat Pelaksanaan *</label>
                    <input type="text" name="location" value="{{ old('location') }}" required placeholder="Contoh: Aula Serbaguna Graha Wiyata / Lapangan Utama" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi & Keterangan</label>
                    <textarea name="description" rows="4" placeholder="Uraian agenda, peserta yang diwajibkan hadir, atau ketentuan pakaian..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">{{ old('description') }}</textarea>
                </div>

                <div class="flex justify-end gap-3 pt-3">
                    <a href="{{ route('admin.agendas.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 font-bold text-xs">Batal</a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#1a6a90] hover:bg-[#145270] text-white font-bold text-xs shadow-md">Simpan Agenda</button>
                </div>
            </form>
        </div>
    </div>

@endsection
