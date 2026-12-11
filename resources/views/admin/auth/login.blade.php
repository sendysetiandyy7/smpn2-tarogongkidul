<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Portal Staf & Administrator - SMP Negeri 2 Tarogong Kidul</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-smpn2.jpg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-academic-texture text-slate-800 antialiased min-h-screen flex flex-col font-sans relative">
    <!-- Subtle Ambient Noise Texture -->
    <div class="fixed inset-0 pointer-events-none z-0 opacity-[0.025] mix-blend-multiply bg-canvas-noise"></div>

    <!-- Top Institutional Bar -->
    <div class="relative z-10 bg-[#1a6a90] text-white text-xs py-2.5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
            <span class="font-semibold tracking-wide text-[11px] text-white/90">
                Sistem Informasi Terpadu SMP Negeri 2 Tarogong Kidul
            </span>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-white/90 hover:text-white transition-colors">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
                <span>Kembali ke Portal Publik</span>
            </a>
        </div>
    </div>

    <!-- Centered Login Container -->
    <main class="relative z-10 flex-grow flex items-center justify-center px-4 py-10">
        <div class="w-full max-w-md space-y-6"
             x-data="{
                 email: @js(old('email', '')),
                 password: '',
                 fillAccount(addr) {
                     this.email = addr;
                     this.password = 'password';
                 }
             }">

            <!-- Login Card -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-lg shadow-slate-900/5 overflow-hidden">
                <!-- Institutional Card Header -->
                <div class="bg-[#1a6a90] px-8 py-7 text-center text-white space-y-3">
                    <div class="inline-flex w-16 h-16 rounded-xl bg-white p-1.5 items-center justify-center shadow-sm">
                        <img src="{{ asset('images/logo-smpn2.jpg') }}" alt="Logo SMP Negeri 2 Tarogong Kidul" class="w-full h-full object-contain">
                    </div>
                    <div class="space-y-1">
                        <div class="text-[11px] font-bold uppercase tracking-widest text-white/80">
                            Portal Staf & Pengelola
                        </div>
                        <h1 class="text-xl font-extrabold tracking-tight text-white">
                            SMP Negeri 2 Tarogong Kidul
                        </h1>
                        <p class="text-xs text-white/80">
                            Masuk untuk mengelola konten, agenda, dan basis data prestasi
                        </p>
                    </div>
                </div>

                <!-- Form Body -->
                <div class="p-7 sm:p-8 space-y-5">
                    @if(session('success'))
                        <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-medium flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-emerald-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/></svg>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-xs font-medium flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-rose-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg>
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
                        @csrf

                        <div>
                            <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Alamat Email Staf
                            </label>
                            <input id="email"
                                   type="email"
                                   name="email"
                                   x-model="email"
                                   required
                                   autofocus
                                   placeholder="nama@smpn2tarogongkidul.sch.id"
                                   class="w-full px-3.5 py-2.5 rounded-lg border border-slate-200 bg-slate-50/70 text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-[#1a6a90] focus:ring-2 focus:ring-[#1a6a90]/15 transition-all @error('email') border-rose-400 bg-rose-50/30 @enderror">
                            @error('email')
                                <span class="text-[11px] font-medium text-rose-600 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Kata Sandi
                            </label>
                            <input id="password"
                                   type="password"
                                   name="password"
                                   x-model="password"
                                   required
                                   placeholder="Masukkan kata sandi"
                                   class="w-full px-3.5 py-2.5 rounded-lg border border-slate-200 bg-slate-50/70 text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-[#1a6a90] focus:ring-2 focus:ring-[#1a6a90]/15 transition-all @error('password') border-rose-400 bg-rose-50/30 @enderror">
                            @error('password')
                                <span class="text-[11px] font-medium text-rose-600 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between text-xs pt-0.5">
                            <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer select-none">
                                <input type="checkbox" name="remember" class="rounded border-slate-300 text-[#1a6a90] focus:ring-[#1a6a90]/25">
                                <span>Ingat sesi di perangkat ini</span>
                            </label>
                        </div>

                        <button type="submit"
                                class="w-full py-2.5 px-4 rounded-lg bg-[#1a6a90] hover:bg-[#145270] text-white font-bold text-xs shadow-xs transition-colors inline-flex items-center justify-center gap-2">
                            <span>Masuk ke Dashboard</span>
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </button>
                    </form>

                    <!-- Quick Fill Test Accounts -->
                    <div class="pt-5 border-t border-slate-100 space-y-2.5">
                        <div class="flex items-center justify-between text-[11px]">
                            <span class="font-bold text-slate-700">Akun Demo Pengujian</span>
                            <span class="text-slate-400">Kata sandi: <strong class="text-slate-600">password</strong></span>
                        </div>
                        <div class="space-y-1.5 text-[11px]">
                            <button type="button"
                                    @click="fillAccount('superadmin@smpn2tarogongkidul.sch.id')"
                                    class="w-full px-3 py-2 rounded-lg bg-slate-50 hover:bg-slate-100 border border-slate-200/80 flex items-center justify-between text-left transition-colors group">
                                <span class="font-bold text-[#1a6a90]">Super Admin</span>
                                <span class="text-slate-500 group-hover:text-slate-800 truncate ml-2">superadmin@smpn2tarogongkidul.sch.id</span>
                            </button>
                            <button type="button"
                                    @click="fillAccount('kesiswaan@smpn2tarogongkidul.sch.id')"
                                    class="w-full px-3 py-2 rounded-lg bg-slate-50 hover:bg-slate-100 border border-slate-200/80 flex items-center justify-between text-left transition-colors group">
                                <span class="font-bold text-slate-700">Admin Kesiswaan</span>
                                <span class="text-slate-500 group-hover:text-slate-800 truncate ml-2">kesiswaan@smpn2tarogongkidul.sch.id</span>
                            </button>
                            <button type="button"
                                    @click="fillAccount('konten@smpn2tarogongkidul.sch.id')"
                                    class="w-full px-3 py-2 rounded-lg bg-slate-50 hover:bg-slate-100 border border-slate-200/80 flex items-center justify-between text-left transition-colors group">
                                <span class="font-bold text-slate-700">Admin Konten</span>
                                <span class="text-slate-500 group-hover:text-slate-800 truncate ml-2">konten@smpn2tarogongkidul.sch.id</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center text-[11px] text-slate-400">
                Hak Akses Terproteksi &bull; SMP Negeri 2 Tarogong Kidul
            </div>
        </div>
    </main>

</body>
</html>
