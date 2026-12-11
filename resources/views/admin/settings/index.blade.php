@extends('layouts.admin')

@section('title', 'Pengaturan Website')
@section('header_title', 'Pengaturan Website & Identitas Sekolah')

@section('content')

    <div class="max-w-4xl space-y-6">
        
        <div>
            <h1 class="text-xl font-extrabold text-slate-900">Konfigurasi Identitas Institusi & Portal</h1>
            <p class="text-xs text-slate-500 mt-0.5">Pengaturan informasi sekolah yang tampil pada kop, footer, hero banner, dan kontak resmi.</p>
        </div>

        <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Identitas Sekolah -->
            <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-4">
                <h3 class="font-bold text-sm text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#1a6a90]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/><path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/></svg>
                    <span>Data Lembaga & Legalitas</span>
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Resmi Sekolah *</label>
                        <input type="text" name="school_name" value="{{ old('school_name', $setting->school_name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">NPSN (Nomor Pokok Sekolah Nasional) *</label>
                        <input type="text" name="npsn" value="{{ old('npsn', $setting->npsn) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Akreditasi *</label>
                        <input type="text" name="accreditation" value="{{ old('accreditation', $setting->accreditation) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Telepon</label>
                        <input type="text" name="phone" value="{{ old('phone', $setting->phone) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Email Resmi</label>
                        <input type="email" name="email" value="{{ old('email', $setting->email) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Lengkap</label>
                    <textarea name="address" rows="2" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">{{ old('address', $setting->address) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">URL Embed Google Maps</label>
                    <input type="text" name="map_embed" value="{{ old('map_embed', $setting->map_embed) }}" placeholder="https://www.google.com/maps/embed?..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                </div>
            </div>

            <!-- Hero Section Teks & Slogan -->
            <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-4">
                <h3 class="font-bold text-sm text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#1a6a90]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>
                    <span>Slogan & Teks Hero Beranda</span>
                </h3>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Headline Utama (Hero Heading)</label>
                    <input type="text" name="hero_heading" value="{{ old('hero_heading', $setting->hero_heading) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Sub-Headline (Deskripsi Singkat Beranda)</label>
                    <textarea name="hero_subheading" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:outline-none focus:border-[#1a6a90] focus:ring-[#1a6a90]/20">{{ old('hero_subheading', $setting->hero_subheading) }}</textarea>
                </div>
            </div>

            <!-- Media Sosial -->
            <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-xs space-y-4">
                <h3 class="font-bold text-sm text-slate-900 border-b border-slate-100 pb-3 flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#1a6a90]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>
                    <span>Tautan Media Sosial Resmi</span>
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Facebook URL</label>
                        <input type="url" name="facebook" value="{{ old('facebook', $setting->social_links['facebook'] ?? '') }}" placeholder="https://facebook.com/..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Instagram URL</label>
                        <input type="url" name="instagram" value="{{ old('instagram', $setting->social_links['instagram'] ?? '') }}" placeholder="https://instagram.com/..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">YouTube Channel URL</label>
                        <input type="url" name="youtube" value="{{ old('youtube', $setting->social_links['youtube'] ?? '') }}" placeholder="https://youtube.com/@..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs">
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-6 py-3 rounded-xl bg-[#1a6a90] hover:bg-[#145270] text-white font-bold text-xs shadow-md transition-colors">
                    Simpan Semua Pengaturan Website &rarr;
                </button>
            </div>
        </form>

    </div>

@endsection
