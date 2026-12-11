@extends('layouts.public')

@section('title', 'Kontak & Lokasi — SMP Negeri 2 Tarogong Kidul')

@section('content')

    <!-- Page Header Banner -->
    <div class="relative bg-[#1E242B] text-white py-16 lg:py-20 overflow-hidden">
        <div class="absolute inset-0 opacity-20 bg-cover bg-center grayscale" style="background-image: url('https://images.unsplash.com/photo-1541829070764-84a7d30dd3f3?auto=format&fit=crop&w=2000&q=80');"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-[#1E242B] via-[#1E242B]/90 to-[#1a6a90]/70"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-3">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider text-blue-200 bg-blue-900/50 border border-blue-700">
                Pusat Layanan Informasi
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold text-white tracking-tight">
                Hubungi SMP Negeri 2 Tarogong Kidul
            </h1>
            <p class="text-slate-300 text-sm sm:text-base max-w-2xl leading-relaxed">
                Kami siap melayani kebutuhan informasi seputar penerimaan siswa, verifikasi portofolio kejuaraan, edaran dinas, serta kemitraan pendidikan.
            </p>
        </div>
    </div>

    <!-- Contact Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            
            <!-- Contact Form (7 cols) -->
            <div class="lg:col-span-7 bg-white rounded-2xl p-8 sm:p-10 border border-slate-200 shadow-sm space-y-6">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-[#1a6a90]">Formulir Pesan</span>
                    <h2 class="text-2xl font-extrabold text-slate-900 mt-1">Kirimkan Surat / Pertanyaan Resmi</h2>
                    <p class="text-xs text-slate-500 mt-1">
                        Pesan Anda akan diteruskan secara otomatis ke bagian Tata Usaha dan Humas SMPN 2 Tarogong Kidul.
                    </p>
                </div>

                @if(session('success'))
                    <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('contact.submit') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap Pemohon *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required 
                               class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#1a6a90] focus:outline-none @error('name') border-rose-500 @enderror"
                               placeholder="Nama lengkap atau instansi...">
                        @error('name') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Email *</label>
                            <input type="email" name="email" value="{{ old('email') }}" required 
                                   class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#1a6a90] focus:outline-none @error('email') border-rose-500 @enderror"
                                   placeholder="nama@domain.com">
                            @error('email') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Perihal / Subjek *</label>
                            <input type="text" name="subject" value="{{ old('subject') }}" required 
                                   class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#1a6a90] focus:outline-none @error('subject') border-rose-500 @enderror"
                                   placeholder="Contoh: Konfirmasi Sertifikat Prestasi">
                            @error('subject') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Isi Pesan Pertanyaan *</label>
                        <textarea name="message" rows="5" required 
                                  class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#1a6a90] focus:outline-none @error('message') border-rose-500 @enderror"
                                  placeholder="Tuliskan pesan pertanyaan secara lengkap...">{{ old('message') }}</textarea>
                        @error('message') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit" 
                            class="w-full py-3.5 px-6 rounded-xl bg-[#1a6a90] hover:bg-[#145270] text-white font-bold text-sm shadow-md transition-colors inline-flex items-center justify-center gap-2">
                        <span>Kirimkan Pesan Sekarang</span>
                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
                    </button>
                </form>
            </div>

            <!-- School Details & Google Maps Embed (5 cols) -->
            <div class="lg:col-span-5 space-y-6">
                
                <!-- School Coordinates -->
                <div class="bg-white rounded-2xl p-8 border border-slate-200 shadow-sm space-y-5">
                    <h3 class="text-lg font-extrabold text-slate-900 border-b border-slate-100 pb-3">Informasi Kontak & Jam Kerja</h3>
                    
                    <div class="space-y-4 text-xs text-slate-600">
                        <div class="flex items-start gap-3.5">
                            <span class="w-9 h-9 rounded-lg bg-slate-100 text-[#1a6a90] border border-slate-200/70 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                            </span>
                            <div>
                                <span class="font-bold text-slate-900 block mb-0.5">Alamat Kampus</span>
                                <span class="leading-relaxed">{{ $setting->address }}</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-3.5">
                            <span class="w-9 h-9 rounded-lg bg-slate-100 text-[#1a6a90] border border-slate-200/70 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            </span>
                            <div>
                                <span class="font-bold text-slate-900 block mb-0.5">Telepon Kantor</span>
                                <span>{{ $setting->phone }}</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-3.5">
                            <span class="w-9 h-9 rounded-lg bg-slate-100 text-[#1a6a90] border border-slate-200/70 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                            </span>
                            <div>
                                <span class="font-bold text-slate-900 block mb-0.5">Email Resmi</span>
                                <span>{{ $setting->email }}</span>
                            </div>
                        </div>

                        <div class="flex items-start gap-3.5 pt-3 border-t border-slate-100">
                            <span class="w-9 h-9 rounded-lg bg-slate-100 text-[#1a6a90] border border-slate-200/70 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            </span>
                            <div>
                                <span class="font-bold text-slate-900 block mb-0.5">Jam Pelayanan Tata Usaha</span>
                                <span class="text-slate-600">Senin – Kamis: 07.30 – 14.30 WIB</span><br>
                                <span class="text-slate-600">Jumat: 07.30 – 11.30 WIB</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Google Maps Embed -->
                <div class="bg-white rounded-2xl p-2 border border-slate-200 shadow-sm overflow-hidden">
                    @if($setting->map_embed)
                        <iframe src="{{ $setting->map_embed }}" width="100%" height="280" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="rounded-xl"></iframe>
                    @else
                        <div class="h-64 bg-slate-100 rounded-xl flex items-center justify-center text-xs text-slate-500 font-semibold">
                            Peta Digital Kampus SMPN 2 Tarogong Kidul
                        </div>
                    @endif
                </div>

            </div>

        </div>
    </div>

@endsection
