@extends('layouts.public')

@section('title', 'Tentang Kami - SMP Negeri 2 Tarogong Kidul')

@section('content')

    <!-- Centered Internal Hero Banner (Identical to SMAN 1 Denpasar /tentang-kami) -->
    <section class="relative flex min-h-[250px] md:min-h-[360px] w-full items-center justify-center bg-slate-900 bg-cover bg-center overflow-hidden">
        <img src="{{ asset('images/banners/hero-1.jpg') }}" 
             alt="Tentang Kami - SMP Negeri 2 Tarogong Kidul" 
             class="absolute inset-0 w-full h-full object-cover object-center brightness-95">
        <div class="absolute inset-0 bg-slate-950/60"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white">
            <h1 class="mb-2 text-2xl font-extrabold md:mb-3 md:text-4xl tracking-tight">Tentang Kami</h1>
            <div class="text-xs sm:text-sm text-slate-200 font-medium flex items-center justify-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-white hover:underline transition-colors">Beranda</a>
                <span>/</span>
                <span class="text-white font-semibold">Tentang Kami</span>
            </div>
        </div>
    </section>

    <!-- Main Tentang Kami Content (8 Cols Content + 4 Cols "Menu Lainnya" Sidebar) -->
    <section class="py-14 lg:py-20 bg-transparent">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
                
                <!-- Left Column (8 Cols): Sejarah, Visi & Misi, Identitas Sekolah -->
                <div class="lg:col-span-8 space-y-12">
                    
                    <!-- Sejarah Section -->
                    <div>
                        <h2 class="mb-4 text-xl font-extrabold text-[#222] md:mb-6 md:text-3xl tracking-tight">
                            Sejarah
                        </h2>
                        <div class="text-xs sm:text-sm text-slate-600 leading-[1.85] space-y-4">
                            @if($sejarah && $sejarah->content)
                                @php
                                    $cleanSejarah = preg_replace('/^#+\s*/m', '', $sejarah->content);
                                @endphp
                                {!! nl2br(e(trim($cleanSejarah))) !!}
                            @else
                                <p>
                                    SMP Negeri 2 Tarogong Kidul merupakan salah satu Sekolah Menengah Pertama Negeri unggulan di Kabupaten Garut, Provinsi Jawa Barat. Beralamat di Jl. Pembangunan No. 125, Kecamatan Tarogong Kidul, sekolah ini berada di bawah naungan Dinas Pendidikan Kabupaten Garut dan berkomitmen menghadirkan layanan pendidikan berkualitas tinggi.
                                </p>
                            @endif
                        </div>
                    </div>

                    <!-- Visi dan Misi Section (Clean without any ### hashes) -->
                    <div>
                        <h2 class="mb-5 text-xl font-extrabold text-[#222] md:mb-6 md:text-3xl tracking-tight">
                            Visi dan Misi
                        </h2>

                        <div class="space-y-8">
                            <!-- Visi -->
                            <div>
                                <h3 class="mb-3 text-lg font-bold text-[#222] md:text-2xl">Visi</h3>
                                <div class="p-5 sm:p-6 rounded-xl bg-[#F8FAFC] border-l-4 border-[#1a6a90]">
                                    <p class="text-sm sm:text-base font-bold text-slate-800 leading-relaxed">
                                        &ldquo;Terwujudnya Peserta Didik yang Berakhlak Mulia, Unggul dalam Prestasi Akademik maupun Non-Akademik, Berwawasan Lingkungan, serta Mampu Beradaptasi dengan Kemajuan Teknologi Global.&rdquo;
                                    </p>
                                </div>
                            </div>

                            <!-- Misi -->
                            <div>
                                <h3 class="mb-3 text-lg font-bold text-[#222] md:text-2xl">Misi</h3>
                                @php
                                    $misiLines = [
                                        'Menanamkan nilai-nilai keimanan, ketaqwaan, dan budi pekerti luhur dalam setiap sendi kehidupan sekolah.',
                                        'Mengembangkan proses pembelajaran yang aktif, inovatif, kreatif, efektif, dan menyenangkan (PAIKEM) berbasis teknologi informasi.',
                                        'Membina bakat, minat, dan potensi istimewa siswa dalam bidang sains, olahraga, seni budaya, serta teknologi secara terprogram dan berkesinambungan.',
                                        'Mewujudkan lingkungan sekolah yang asri, bersih, aman, ramah anak, dan berbudaya adiwiyata.',
                                        'Meningkatkan profesionalisme tenaga pendidik dan kependidikan sejalan dengan standar nasional pendidikan.',
                                    ];

                                    if ($visiMisi && $visiMisi->content) {
                                        $rawLines = preg_split('/\r\n|\r|\n/', $visiMisi->content);
                                        $parsed = [];
                                        foreach ($rawLines as $line) {
                                            $trimmed = trim($line);
                                            if ($trimmed === '') continue;
                                            // Skip markdown headers or Visi quote lines
                                            if (str_starts_with($trimmed, '#')) continue;
                                            if (stripos($trimmed, 'VISI SEKOLAH') !== false || stripos($trimmed, 'MISI SEKOLAH') !== false) continue;
                                            if (str_starts_with($trimmed, '"') || str_starts_with($trimmed, '“')) continue;
                                            // Strip leading numbering like "1. "
                                            $cleanLine = preg_replace('/^\d+[\.\)]\s*/', '', $trimmed);
                                            if ($cleanLine !== '') {
                                                $parsed[] = $cleanLine;
                                            }
                                        }
                                        if (count($parsed) > 0) {
                                            $misiLines = $parsed;
                                        }
                                    }
                                @endphp
                                <ol class="list-decimal pl-5 space-y-3 text-xs sm:text-sm text-slate-600 leading-[1.8]">
                                    @foreach($misiLines as $misiItem)
                                        <li class="pl-1">{{ $misiItem }}</li>
                                    @endforeach
                                </ol>
                            </div>
                        </div>
                    </div>

                    <!-- Identitas Satuan Pendidikan -->
                    <div class="pt-4">
                        <h2 class="mb-4 text-xl font-extrabold text-[#222] md:text-2xl tracking-tight">
                            Identitas Satuan Pendidikan
                        </h2>
                        <div class="bg-[#F8FAFC] rounded-xl p-6 border border-slate-200/80 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-5 text-xs">
                            <div class="space-y-1">
                                <span class="text-slate-400 font-medium block">Nama Sekolah</span>
                                <span class="font-bold text-slate-900 block">{{ $setting->school_name ?? 'SMP Negeri 2 Tarogong Kidul' }}</span>
                            </div>
                            <div class="space-y-1">
                                <span class="text-slate-400 font-medium block">NPSN</span>
                                <span class="font-bold text-slate-900 block">{{ $setting->npsn ?? '20209355' }}</span>
                            </div>
                            <div class="space-y-1">
                                <span class="text-slate-400 font-medium block">Status Akreditasi</span>
                                <span class="font-bold text-[#1a6a90] block">{{ $setting->accreditation ?? 'A (Unggul)' }}</span>
                            </div>
                            <div class="space-y-1">
                                <span class="text-slate-400 font-medium block">Bentuk Pendidikan</span>
                                <span class="font-bold text-slate-900 block">SMP Negeri</span>
                            </div>
                            <div class="space-y-1">
                                <span class="text-slate-400 font-medium block">Naungan</span>
                                <span class="font-bold text-slate-900 block">Dinas Pendidikan Kab. Garut</span>
                            </div>
                            <div class="space-y-1">
                                <span class="text-slate-400 font-medium block">Alamat</span>
                                <span class="font-bold text-slate-900 block">{{ $setting->address ?? 'Jl. Pembangunan No. 125, Tarogong Kidul' }}</span>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Right Column (4 Cols): "Menu Lainnya" Sidebar Card (Identical to SMAN 1 Denpasar) -->
                <div class="lg:col-span-4">
                    <div style="box-shadow: 0 10px 50px 0 rgb(26 46 85 / 7%);" class="bg-white p-6 md:p-9 rounded-xl border border-slate-100 sticky top-28">
                        <div class="mb-3 text-lg font-extrabold text-[#222] md:mb-5 md:text-xl">
                            Menu Lainnya
                        </div>

                        <div class="text-xs sm:text-sm font-medium text-slate-700">
                            <a href="{{ route('home') }}" class="block hover:text-[#1a6a90] transition-colors">
                                <div class="border-b border-gray-100 py-3 md:py-3.5 flex items-center justify-between">
                                    <span>Beranda</span>
                                    <svg class="w-4 h-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                                </div>
                            </a>
                            <a href="#ekstrakurikuler" class="block hover:text-[#1a6a90] transition-colors">
                                <div class="border-b border-gray-100 py-3 md:py-3.5 flex items-center justify-between">
                                    <span>Ekstrakurikuler</span>
                                    <svg class="w-4 h-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                                </div>
                            </a>
                            <a href="#fasilitas" class="block hover:text-[#1a6a90] transition-colors">
                                <div class="border-b border-gray-100 py-3 md:py-3.5 flex items-center justify-between">
                                    <span>Fasilitas</span>
                                    <svg class="w-4 h-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                                </div>
                            </a>
                            <a href="{{ route('principals.index') }}" class="block hover:text-[#1a6a90] transition-colors">
                                <div class="border-b border-gray-100 py-3 md:py-3.5 flex items-center justify-between">
                                    <span>Histori Kepala Sekolah</span>
                                    <svg class="w-4 h-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                                </div>
                            </a>
                            <a href="{{ route('achievements.index') }}" class="block hover:text-[#1a6a90] transition-colors">
                                <div class="border-b border-gray-100 py-3 md:py-3.5 flex items-center justify-between">
                                    <span>Prestasi</span>
                                    <svg class="w-4 h-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                                </div>
                            </a>
                            <a href="{{ route('posts.index') }}" class="block hover:text-[#1a6a90] transition-colors">
                                <div class="border-b border-gray-100 py-3 md:py-3.5 flex items-center justify-between">
                                    <span>Informasi & Berita</span>
                                    <svg class="w-4 h-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                                </div>
                            </a>
                            <a href="{{ route('contact.index') }}" class="block hover:text-[#1a6a90] transition-colors">
                                <div class="py-3 md:py-3.5 flex items-center justify-between">
                                    <span>Kontak</span>
                                    <svg class="w-4 h-4 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- EKSTRAKURIKULER SECTION (Identical to SMAN 1 Denpasar /extrakurikuler Card Design) -->
    <section id="ekstrakurikuler" class="py-14 lg:py-20 bg-transparent border-t border-slate-200/60 scroll-mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10 md:mb-12">
                <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-slate-400">Ekstrakurikuler</p>
                <h2 class="text-2xl font-extrabold text-[#222] md:text-3xl tracking-tight">
                    Wadah Pengembangan Bakat & Minat Siswa
                </h2>
            </div>

            @php
                $extracurriculars = [
                    [
                        'name' => 'Pramuka (Praja Muda Karana)',
                        'desc' => 'Ekstrakurikuler Pramuka di SMP Negeri 2 Tarogong Kidul merupakan wadah pembinaan karakter, kedisiplinan, dan kepemimpinan bagi para siswa. Kegiatan ini dilaksanakan secara rutin mencakup keterampilan kepramukaan, tali-temali, baris-berbaris, hingga perkemahan.',
                        'schedule' => 'Setiap Jumat',
                        'coach' => 'Pembina Pramuka',
                        'img' => 'https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=900&q=80',
                    ],
                    [
                        'name' => 'Paskibra (Pasukan Pengibar Bendera)',
                        'desc' => 'Membentuk ketangkasan baris-berbaris (LKBB), tata upacara bendera, serta menanamkan sikap disiplin tinggi, tanggung jawab, dan jiwa nasionalisme bagi generasi muda SMP Negeri 2 Tarogong Kidul.',
                        'schedule' => 'Rabu & Sabtu',
                        'coach' => 'Pembina Paskibra',
                        'img' => 'https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&w=900&q=80',
                    ],
                    [
                        'name' => 'Pencak Silat & Bela Diri',
                        'desc' => 'Pencak Silat SMPN 2 Tarogong Kidul adalah ekstrakurikuler bela diri tradisional yang bertujuan membentuk siswa yang tangguh, disiplin, dan berkarakter serta aktif berlaga pada kejuaraan O2SN.',
                        'schedule' => 'Selasa & Jumat',
                        'coach' => 'Pelatih Bela Diri',
                        'img' => 'https://images.unsplash.com/photo-1555597673-b21d5c935865?auto=format&fit=crop&w=900&q=80',
                    ],
                    [
                        'name' => 'Klub Olimpiade Sains & Matematika (OSN)',
                        'desc' => 'Wadah pembinaan akademik intensif dalam bidang Matematika, IPA Terpadu, dan IPS untuk melatih kemampuan berpikir kritis, analitis, dan menyiapkan delegasi sekolah pada Olimpiade Sains Nasional.',
                        'schedule' => 'Senin & Kamis',
                        'coach' => 'Tim Pembina OSN',
                        'img' => 'https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&w=900&q=80',
                    ],
                    [
                        'name' => 'Robotika & Informatika (IT Club)',
                        'desc' => 'Mengembangkan talenta literasi digital, pemrograman dasar, desain kreatif, dan inovasi teknologi terapan untuk mempersiapkan siswa menghadapi kompetisi teknologi tingkat regional hingga nasional.',
                        'schedule' => 'Setiap Kamis',
                        'coach' => 'Pembina TIK',
                        'img' => 'https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=900&q=80',
                    ],
                    [
                        'name' => 'Seni Degung, Angklung & Paduan Suara',
                        'desc' => 'Pelestarian seni budaya tradisional Sunda karawitan, ansambel musik angklung, serta olah vokal paduan suara yang rutin tampil dalam acara resmi dan Festival Lomba Seni Siswa Nasional (FLS2N).',
                        'schedule' => 'Rabu & Jumat',
                        'coach' => 'Pembina Kesenian',
                        'img' => 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?auto=format&fit=crop&w=900&q=80',
                    ],
                ];
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
                @foreach($extracurriculars as $ekskul)
                    <div class="block overflow-hidden rounded-[6px] bg-[#f7f5f2] border border-slate-200/60 hover:shadow-md transition-all group">
                        <div class="aspect-[33/23] overflow-hidden bg-slate-200">
                            <img class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" 
                                 src="{{ $ekskul['img'] }}" 
                                 alt="{{ $ekskul['name'] }}">
                        </div>
                        <div class="relative p-5 pb-8 md:p-[30px]">
                            <!-- Overlapping School Emblem Badge (Identical to SMAN 1 Denpasar /extrakurikuler) -->
                            <div class="absolute right-[24px] top-[-28px] h-[56px] w-[56px] rounded-full bg-white p-1 border-2 border-slate-100 shadow-md flex items-center justify-center overflow-hidden">
                                <img src="{{ asset('images/logo-smpn2.jpg') }}" alt="Logo SMPN 2 Tarogong Kidul" class="w-full h-full object-contain">
                            </div>

                            <div class="inline-block rounded bg-[#1a6a90] px-2.5 py-1 text-[9px] font-semibold uppercase tracking-wider text-white">
                                extrakurikuler
                            </div>

                            <h3 class="mb-2 mt-3 text-base font-bold text-[#222] md:text-lg group-hover:text-[#1a6a90] transition-colors">
                                {{ $ekskul['name'] }}
                            </h3>

                            <p class="mb-5 line-clamp-3 text-xs leading-6 text-slate-500 md:text-sm">
                                {{ $ekskul['desc'] }}
                            </p>

                            <div class="flex items-center gap-5 pt-2 border-t border-slate-200/70">
                                <div class="flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5 text-[#1ab69d]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                    <span class="text-xs font-medium text-[#222]">{{ $ekskul['schedule'] }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5 text-[#1ab69d]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                    <span class="text-xs font-medium text-[#222]">{{ $ekskul['coach'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- FASILITAS SEKOLAH SECTION -->
    @if($facilities && $facilities->count() > 0)
        <section id="fasilitas" class="py-14 lg:py-20 bg-[#F8FAFC] border-t border-slate-200/70 scroll-mt-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-10 md:mb-12">
                    <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-slate-400">Fasilitas</p>
                    <h2 class="text-2xl font-extrabold text-[#222] md:text-3xl tracking-tight">
                        Sarana & Prasarana Pembelajaran
                    </h2>
                </div>

                @php
                    $facilityPhotos = [
                        'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=900&q=80',
                        'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&w=900&q=80',
                        'https://images.unsplash.com/photo-1532094349884-543bc11b234d?auto=format&fit=crop&w=900&q=80',
                        'https://images.unsplash.com/photo-1546519638-68e109498ffc?auto=format&fit=crop&w=900&q=80',
                        'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?auto=format&fit=crop&w=900&q=80',
                        'https://images.unsplash.com/photo-1580582932707-520aed937b7b?auto=format&fit=crop&w=900&q=80',
                    ];
                @endphp

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
                    @foreach($facilities as $idx => $f)
                        <div class="bg-white rounded-[6px] overflow-hidden border border-slate-200/80 shadow-2xs hover:shadow-md transition-all flex flex-col justify-between group">
                            <div>
                                <div class="aspect-[33/23] overflow-hidden bg-slate-200">
                                    <img src="{{ $f->photo ? asset('storage/' . $f->photo) : $facilityPhotos[$idx % count($facilityPhotos)] }}" 
                                         alt="{{ $f->name }}" 
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                </div>
                                <div class="p-6 space-y-2.5">
                                    <div class="inline-block rounded bg-[#1a6a90] px-2.5 py-1 text-[9px] font-semibold uppercase tracking-wider text-white">
                                        fasilitas
                                    </div>
                                    <h3 class="text-base font-bold text-[#222]">{{ $f->name }}</h3>
                                    <p class="text-xs text-slate-500 leading-relaxed">{{ $f->description }}</p>
                                </div>
                            </div>
                            <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-100 flex items-center justify-between text-[11px]">
                                <span class="text-slate-500">Kapasitas: <strong class="text-slate-800">{{ $f->capacity ?? '-' }} Orang</strong></span>
                                <span class="text-xs font-bold text-emerald-700">{{ $f->condition ?? 'Kondisi Baik' }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Royal Blue Topographic Divider Banner (Identical to SMAN 1 Denpasar /tentang-kami bottom banner) -->
    <section class="relative bg-[#294894] py-12 md:py-20 text-white overflow-hidden">
        <div class="absolute inset-0 opacity-10 pointer-events-none" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 24px 24px;"></div>
        <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-8 text-center">
            <div class="flex-1 space-y-1.5">
                <div class="text-lg font-bold text-white">Email</div>
                <a href="mailto:{{ $setting->email ?? 'info@smpn2tarogongkidul.sch.id' }}" class="text-xs sm:text-sm text-blue-100 hover:text-white transition-colors">
                    {{ $setting->email ?? 'info@smpn2tarogongkidul.sch.id' }}
                </a>
            </div>

            <div class="flex h-14 w-14 md:h-16 md:w-16 items-center justify-center rounded-full border-2 border-white/80 bg-transparent font-bold text-sm text-white shrink-0">
                OR
            </div>

            <div class="flex-1 space-y-2">
                <div class="text-lg font-bold text-white">Sosial Media</div>
                <div class="flex items-center justify-center gap-6 text-white">
                    <a href="https://facebook.com" target="_blank" rel="noopener" class="hover:text-blue-200 transition-colors" aria-label="Facebook">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                    </a>
                    <a href="https://instagram.com" target="_blank" rel="noopener" class="hover:text-blue-200 transition-colors" aria-label="Instagram">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/></svg>
                    </a>
                    <a href="https://youtube.com" target="_blank" rel="noopener" class="hover:text-blue-200 transition-colors" aria-label="YouTube">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17"/><path d="m10 15 5-3-5-3v6Z"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

@endsection
