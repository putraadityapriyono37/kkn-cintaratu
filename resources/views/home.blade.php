@extends('layouts.app')

@section('title', 'KKN 126 Cintaratu — Saizu Memberdaya')

@section('content')

<!-- ====== HERO ====== -->
<section class="min-h-[92vh] flex items-center bg-gradient-to-br from-sky-400 via-teal-300 to-emerald-200/40 relative overflow-hidden pt-24 pb-16">
    <!-- Dekorasi lembut -->
    <div class="absolute inset-0 opacity-20">
        <div class="absolute top-[-20%] right-[-10%] w-[500px] h-[500px] rounded-full bg-white/30 blur-[120px]"></div>
        <div class="absolute bottom-[-20%] left-[-10%] w-[400px] h-[400px] rounded-full bg-amber-200/30 blur-[100px]"></div>
    </div>

    <div class="container max-w-6xl mx-auto px-4 md:px-6 relative z-10">
        <div class="max-w-2xl mx-auto md:mx-0 text-center md:text-left">
            <!-- Nama universitas -->
            <p class="text-sm font-medium text-white/90 bg-white/20 backdrop-blur-sm inline-block px-5 py-2 rounded-full mb-6 tracking-wide">
                Universitas Islam Negeri Prof. K.H. Saifuddin Zuhri Purwokerto
            </p>

            <!-- Judul utama -->
            <h1 class="font-display text-4xl md:text-6xl lg:text-7xl font-bold leading-[1.1] tracking-tight text-slate-800">
                KKN 126 <br />
                <span class="text-white drop-shadow-lg">Cintaratu</span>
            </h1>

            <!-- Tagline tema -->
            <div class="mt-5 space-y-1">
                <p class="text-lg md:text-xl font-semibold text-slate-800">
                    Saizu Memberdaya:
                </p>
                <p class="text-base md:text-lg text-slate-700/90 max-w-lg leading-relaxed font-medium mx-auto md:mx-0">
                    Menguatkan Umat, Menghijaukan Desa, <br class="hidden sm:block" />
                    Menggerakkan Ekonomi Masyarakat.
                </p>
            </div>

            <!-- Tombol -->
            <div class="flex flex-wrap justify-center md:justify-start gap-4 mt-8">
                <a href="{{ route('anggota.index') }}" 
                   class="px-8 py-3 bg-emerald-600 text-white font-semibold rounded-full hover:bg-emerald-700 transition shadow-lg hover:shadow-emerald-600/25">
                    Kenali Tim
                </a>
                <a href="{{ route('kegiatan.index') }}" 
                   class="px-8 py-3 bg-white/80 backdrop-blur-sm text-slate-700 font-semibold rounded-full hover:bg-white transition shadow-md">
                    Lihat Kegiatan
                </a>
            </div>
        </div>
    </div>

    <!-- Gelombang bawah -->
    <div class="absolute bottom-0 left-0 right-0 h-16 overflow-hidden">
        <svg viewBox="0 0 1440 70" preserveAspectRatio="none" style="width:100%; height:100%; display:block;">
            <path d="M0 40 C360 70 720 10 1080 40 C1260 55 1380 45 1440 40 L1440 70 L0 70 Z" fill="#f8fafc"/>
        </svg>
    </div>
</section>

<!-- ====== STATISTIK ====== -->
<section class="py-12 bg-[#f8fafc]">
    <div class="container max-w-4xl mx-auto px-4">
        <div class="grid grid-cols-3 gap-4 md:gap-8">
            <div class="text-center bg-white rounded-2xl p-6 shadow-sm border border-sky-100 card-hover">
                <div class="counter-number counter" data-target="15">0</div>
                <p class="text-sm text-slate-500 mt-1">Mahasiswa</p>
            </div>
            <div class="text-center bg-white rounded-2xl p-6 shadow-sm border border-sky-100 card-hover">
                <div class="counter-number counter" data-target="1">0</div>
                <p class="text-sm text-slate-500 mt-1">Desa Binaan</p>
            </div>
            <div class="text-center bg-white rounded-2xl p-6 shadow-sm border border-sky-100 card-hover">
                <div class="counter-number counter" data-target="40">0</div>
                <p class="text-sm text-slate-500 mt-1">Hari Pengabdian</p>
            </div>
        </div>
    </div>
</section>

<!-- ====== TENTANG KAMI ====== -->
<section class="py-16 md:py-24 bg-white">
    <div class="container max-w-5xl mx-auto px-4 md:px-6">
        <div class="text-center max-w-3xl mx-auto">
            <span class="section-label">Tentang Kami</span>
            <h2 class="section-title mt-2">Saizu <span class="highlight">Memberdaya</span></h2>
            <div class="mt-6 text-slate-600 text-base md:text-lg leading-relaxed space-y-4 text-left">
                <p>
                    <strong>KKN 126 Cintaratu</strong> hadir dengan semangat <strong>"Saizu Memberdaya"</strong> — 
                    sebuah gerakan pengabdian dari <strong>Universitas Islam Negeri Prof. K.H. Saifuddin Zuhri Purwokerto</strong> 
                    yang berfokus pada tiga pilar utama: <strong>Menguatkan Umat, Menghijaukan Desa, dan Menggerakkan Ekonomi Masyarakat</strong>.
                </p>
                <p>
                    Berlokasi di <strong>Desa Cintaratu</strong>, Kecamatan Parigi, Kabupaten Pangandaran, 
                    kelompok yang terdiri dari 15 mahasiswa ini mengintegrasikan nilai-nilai keislaman, 
                    kearifan lokal, dan inovasi untuk menciptakan dampak yang berkelanjutan bagi masyarakat.
                </p>
                <p>
                    Melalui program-program yang terstruktur, kami berkomitmen untuk menjadi katalis perubahan 
                    yang memberdayakan umat, melestarikan lingkungan, dan mendorong pertumbuhan ekonomi kreatif 
                    di desa binaan.
                </p>
            </div>
        </div>

        <!-- Visi & Misi -->
        <div class="grid md:grid-cols-2 gap-6 max-w-4xl mx-auto mt-12">
            <div class="bg-sky-50/60 p-8 rounded-2xl border border-sky-100 card-hover">
                <h3 class="font-display text-xl font-bold text-slate-800 mb-3">Visi</h3>
                <p class="text-slate-600 text-sm md:text-base leading-relaxed">
                    Mewujudkan Desa Cintaratu yang religius, hijau, dan mandiri secara ekonomi 
                    melalui pemberdayaan masyarakat yang berkelanjutan dan berbasis nilai-nilai Islam.
                </p>
            </div>
            <div class="bg-emerald-50/60 p-8 rounded-2xl border border-emerald-100 card-hover">
                <h3 class="font-display text-xl font-bold text-slate-800 mb-3">Misi</h3>
                <ul class="text-slate-600 text-sm md:text-base space-y-1 list-disc list-inside leading-relaxed">
                    <li><strong>Menguatkan Umat:</strong> Meningkatkan literasi keagamaan dan sosial kemasyarakatan.</li>
                    <li><strong>Menghijaukan Desa:</strong> Menanamkan kesadaran lingkungan dan pengelolaan sumber daya alam berkelanjutan.</li>
                    <li><strong>Menggerakkan Ekonomi:</strong> Mengembangkan UMKM berbasis potensi lokal dan digitalisasi.</li>
                    <li>Membangun sinergi antara mahasiswa, masyarakat, dan pemerintah desa.</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- ====== GALERI ====== -->
<section class="py-16 md:py-24 bg-[#f8fafc]">
    <div class="container max-w-6xl mx-auto px-4 md:px-6">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <span class="section-label">Dokumentasi</span>
            <h2 class="section-title mt-2">Momen <span class="highlight">Pengabdian</span></h2>
            <p class="text-slate-500 mt-3">Setiap langkah kami abadikan sebagai bukti nyata pengabdian kepada masyarakat.</p>
        </div>

        <div class="gallery-grid">
            <div class="gallery-item">
                <img src="https://picsum.photos/seed/kkn1/400/300" alt="Kegiatan 1" />
                <div class="overlay"><span>Pembukaan KKN</span></div>
            </div>
            <div class="gallery-item">
                <img src="https://picsum.photos/seed/kkn2/400/300" alt="Kegiatan 2" />
                <div class="overlay"><span>Kegiatan Bersama Warga</span></div>
            </div>
            <div class="gallery-item">
                <img src="https://picsum.photos/seed/kkn3/400/300" alt="Kegiatan 3" />
                <div class="overlay"><span>Edukasi Anak-anak</span></div>
            </div>
            <div class="gallery-item">
                <img src="https://picsum.photos/seed/kkn4/400/300" alt="Kegiatan 4" />
                <div class="overlay"><span>Penguatan UMKM</span></div>
            </div>
            <div class="gallery-item">
                <img src="https://picsum.photos/seed/kkn5/400/300" alt="Kegiatan 5" />
                <div class="overlay"><span>Kebersihan Lingkungan</span></div>
            </div>
            <div class="gallery-item">
                <img src="https://picsum.photos/seed/kkn6/400/300" alt="Kegiatan 6" />
                <div class="overlay"><span>Penutupan KKN</span></div>
            </div>
        </div>
        <p class="text-center text-sm text-slate-400 mt-6">*Foto dokumentasi akan diisi oleh tim KKN</p>
    </div>
</section>

<!-- ====== KEGIATAN TERBARU ====== -->
@if($kegiatans->count())
<section class="py-16 md:py-24 bg-white">
    <div class="container max-w-6xl mx-auto px-4 md:px-6">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-10">
            <div>
                <span class="section-label">Update</span>
                <h2 class="section-title mt-1">Kegiatan <span class="highlight">Terbaru</span></h2>
            </div>
            <a href="{{ route('kegiatan.index') }}" class="text-sm text-sky-600 font-medium hover:underline">
                Lihat Semua →
            </a>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            @foreach($kegiatans as $k)
            <div class="bg-white rounded-2xl overflow-hidden border border-sky-100 shadow-sm card-hover">
                <div class="aspect-video bg-sky-50 overflow-hidden">
                    @if($k->gambar)
                        <img src="{{ asset('storage/' . $k->gambar) }}" alt="{{ $k->judul }}" class="w-full h-full object-cover" />
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-sky-100 to-emerald-100 flex items-center justify-center text-3xl text-sky-300">📸</div>
                    @endif
                </div>
                <div class="p-5">
                    <span class="text-xs text-sky-600 font-medium">{{ \Carbon\Carbon::parse($k->tanggal)->format('d F Y') }}</span>
                    <h3 class="font-bold text-lg text-slate-800 mt-1 line-clamp-1">{{ $k->judul }}</h3>
                    <p class="text-slate-500 text-sm mt-2 line-clamp-2">{{ $k->deskripsi }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- ====== LOKASI ====== -->
<section id="lokasi" class="py-16 md:py-24 bg-[#f8fafc]">
    <div class="container max-w-5xl mx-auto px-4 md:px-6">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <span class="section-label">Lokasi</span>
            <h2 class="section-title mt-2">Desa <span class="highlight">Cintaratu</span></h2>
            <p class="text-slate-500 mt-3">Kecamatan Parigi, Kabupaten Pangandaran, Jawa Barat.</p>
        </div>

        <div class="rounded-2xl overflow-hidden shadow-lg border border-sky-200">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d26032.325981212914!2d108.50029084266555!3d-7.653296511215785!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e65941fb680ff79%3A0x65be25887ac28fc5!2sCintaratu%2C%20Kec.%20Parigi%2C%20Kab.%20Pangandaran%2C%20Jawa%20Barat!5e1!3m2!1sid!2sid!4v1783251359890!5m2!1sid!2sid" 
                width="100%" 
                height="380" 
                style="border:0; display:block;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="strict-origin-when-cross-origin">
            </iframe>
        </div>
    </div>
</section>

<!-- ====== KONTAK ====== -->
<section id="kontak" class="py-16 md:py-24 bg-white">
    <div class="container max-w-4xl mx-auto px-4 md:px-6">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <span class="section-label">Hubungi Kami</span>
            <h2 class="section-title mt-2">Tetap <span class="highlight">Terhubung</span></h2>
            <p class="text-slate-500 mt-3">Ikuti perjalanan kami atau sampaikan pesan untuk masyarakat Cintaratu.</p>
        </div>

        <div class="flex flex-wrap justify-center gap-6">
            <!-- Instagram -->
            <a href="https://www.instagram.com/kkn126.cintaratu/" target="_blank" 
               class="flex items-center gap-4 bg-gradient-to-br from-pink-500 to-orange-400 text-white px-8 py-4 rounded-2xl shadow-lg hover:shadow-xl transition hover:scale-105 min-w-[200px]">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                <div class="text-left">
                    <p class="font-semibold">Instagram</p>
                    <p class="text-sm text-white/80">@kkn126.cintaratu</p>
                </div>
            </a>

            <!-- Email -->
            <a href="mailto:cintaratukkn@gmail.com" 
               class="flex items-center gap-4 bg-gradient-to-br from-sky-500 to-emerald-500 text-white px-8 py-4 rounded-2xl shadow-lg hover:shadow-xl transition hover:scale-105 min-w-[200px]">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                <div class="text-left">
                    <p class="font-semibold">Email</p>
                    <p class="text-sm text-white/80">cintaratukkn@gmail.com</p>
                </div>
            </a>

            <!-- TikTok -->
            <a href="https://www.tiktok.com/@kkn.126.cintaratu" target="_blank" 
               class="flex items-center gap-4 bg-gradient-to-br from-black to-gray-700 text-white px-8 py-4 rounded-2xl shadow-lg hover:shadow-xl transition hover:scale-105 min-w-[200px]">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.013 2.61-.018 3.92-.02.063 1.6.526 3.18 1.38 4.59.865 1.42 2.08 2.51 3.58 3.15.75.32 1.56.48 2.38.48v4.43a11.06 11.06 0 01-5.38-1.4 9.55 9.55 0 01-2.9-2.8v8.52c0 2.97-1.39 5.18-3.77 6.42-1.14.6-2.44.87-3.76.8-1.32-.07-2.59-.44-3.75-1.09-2.34-1.29-3.76-3.47-3.76-6.43 0-3.72 2.72-6.17 6.08-6.17.53 0 1.05.07 1.55.2v4.43c-.48-.13-.98-.2-1.48-.2-1.8 0-3.27 1.25-3.27 3.02 0 1.77 1.47 3.02 3.27 3.02 1.8 0 3.27-1.25 3.27-3.02V.02z"/></svg>
                <div class="text-left">
                    <p class="font-semibold">TikTok</p>
                    <p class="text-sm text-white/80">@kkn.126.cintaratu</p>
                </div>
            </a>
        </div>
    </div>
</section>

@endsection