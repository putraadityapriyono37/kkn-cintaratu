<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'KKN 126 Cintaratu — UIN Saifuddin Zuhri')</title>
    <meta name="description" content="KKN 126 Cintaratu UIN Prof. K.H. Saifuddin Zuhri. Pengabdian masyarakat di Desa Cintaratu, Pangandaran." />

    <!-- Favicon dengan rasio 1:1 agar tidak gepeng -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo-kkn.png') }}" sizes="32x32" />
    <style>
        link[rel="icon"] {
            border-radius: 0;
            aspect-ratio: 1/1;
            object-fit: cover;
        }
    </style>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #f8fafc;
            color: #0f172a;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }
        .font-display { font-family: 'Space Grotesk', 'Inter', sans-serif; }

        ::-webkit-scrollbar { width:6px; }
        ::-webkit-scrollbar-track { background:#e2e8f0; }
        ::-webkit-scrollbar-thumb { background:#0ea5e9; border-radius:10px; }

        .navbar {
            position: fixed;
            top:0; left:0; right:0;
            z-index:1000;
            padding:0.8rem 0;
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom:1px solid rgba(203,213,225,0.3);
        }
        .navbar .container {
            display:flex;
            align-items:center;
            justify-content:space-between;
            max-width:1200px;
            margin:0 auto;
            padding:0 1.5rem;
        }
        .navbar .logo {
            display:flex;
            align-items:center;
            gap:0.5rem;
            text-decoration:none;
            color:#0f172a;
            font-weight:700;
            font-size:1.1rem;
        }
        .navbar .logo img { height:32px; width:auto; }
        .navbar .logo span { font-family:'Space Grotesk',sans-serif; }

        .navbar .nav-links {
            display:flex;
            align-items:center;
            gap:2rem;
            list-style:none;
        }
        .navbar .nav-links a {
            color:#475569;
            text-decoration:none;
            font-size:0.875rem;
            font-weight:500;
            transition:color 0.2s;
        }
        .navbar .nav-links a:hover { color:#0ea5e9; }
        .navbar .menu-toggle {
            display:none;
            background:none;
            border:none;
            color:#0f172a;
            font-size:1.5rem;
            cursor:pointer;
        }
        .mobile-menu {
            display:none;
            position:absolute;
            top:100%; left:0; right:0;
            background:rgba(255,255,255,0.96);
            backdrop-filter:blur(16px);
            padding:1.5rem;
            flex-direction:column;
            gap:1rem;
            box-shadow:0 12px 40px rgba(0,0,0,0.06);
        }
        .mobile-menu.open { display:flex; }
        .mobile-menu a {
            color:#0f172a;
            text-decoration:none;
            font-weight:500;
            padding:0.5rem 0;
            border-bottom:1px solid #f1f5f9;
        }
        .mobile-menu a:hover { color:#0ea5e9; }

        @media (max-width:768px) {
            .navbar .nav-links { display:none; }
            .navbar .menu-toggle { display:block; }
        }

        .section-label {
            font-size:0.75rem;
            font-weight:600;
            text-transform:uppercase;
            letter-spacing:0.12em;
            color:#0ea5e9;
        }
        .section-title {
            font-family:'Space Grotesk',sans-serif;
            font-size:2rem;
            font-weight:700;
            line-height:1.2;
            letter-spacing:-0.02em;
            color:#0f172a;
        }
        .section-title .highlight {
            background:linear-gradient(135deg, #0ea5e9, #10b981);
            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
            background-clip:text;
        }
        @media (min-width:768px) {
            .section-title { font-size:2.75rem; }
        }

        .card-hover {
            transition: all 0.3s cubic-bezier(0.23,1,0.32,1);
        }
        .card-hover:hover {
            transform:translateY(-6px);
            box-shadow:0 20px 40px -12px rgba(14,165,233,0.15);
        }

        .counter-number {
            font-family:'Space Grotesk',sans-serif;
            font-size:2.25rem;
            font-weight:700;
            background:linear-gradient(135deg, #0ea5e9, #10b981);
            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
            background-clip:text;
        }
        @media (min-width:768px) {
            .counter-number { font-size:3rem; }
        }

        .gallery-grid {
            display:grid;
            grid-template-columns:repeat(auto-fill, minmax(220px,1fr));
            gap:1.25rem;
        }
        .gallery-item {
            position:relative;
            border-radius:1rem;
            overflow:hidden;
            aspect-ratio:4/3;
            background:#e2e8f0;
            cursor:pointer;
        }
        .gallery-item img {
            width:100%;
            height:100%;
            object-fit:cover;
            transition:transform 0.5s ease;
        }
        .gallery-item:hover img { transform:scale(1.05); }
        .gallery-item .overlay {
            position:absolute;
            inset:0;
            background:linear-gradient(to top, rgba(15,23,42,0.5), transparent 60%);
            opacity:0;
            transition:opacity 0.3s;
            display:flex;
            align-items:flex-end;
            padding:1rem;
        }
        .gallery-item:hover .overlay { opacity:1; }
        .gallery-item .overlay span { color:#fff; font-weight:500; font-size:0.875rem; }

        @media (max-width:640px) {
            .section-title { font-size:1.75rem; }
            .counter-number { font-size:2rem; }
        }
    </style>
</head>
<body>

    <!-- ====== NAVBAR ====== -->
    <nav class="navbar">
        <div class="container">
            <a href="{{ route('home') }}" class="logo">
                <img src="{{ asset('images/logo-kkn.png') }}" alt="Logo KKN 126" />
                <span>KKN 126</span>
            </a>
            <ul class="nav-links">
                <li><a href="{{ route('home') }}">Beranda</a></li>
                <li><a href="{{ route('anggota.index') }}">Tim</a></li>
                <li><a href="{{ route('kegiatan.index') }}">Kegiatan</a></li>
                <li><a href="#kontak">Kontak</a></li>
                <!-- TIKTOK TIDAK ADA DI HEADER -->
            </ul>
            <button class="menu-toggle" id="menuToggle" aria-label="Menu">☰</button>
        </div>
        <div class="mobile-menu" id="mobileMenu">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('anggota.index') }}">Tim</a>
            <a href="{{ route('kegiatan.index') }}">Kegiatan</a>
            <a href="#kontak">Kontak</a>
            <!-- TIKTOK TIDAK ADA DI HEADER MOBILE -->
        </div>
    </nav>

    <!-- ====== MAIN ====== -->
    <main>@yield('content')</main>

    <footer class="bg-white border-t border-sky-100 py-12">
    <div class="container max-w-6xl mx-auto px-4 md:px-6">
        <div class="grid md:grid-cols-4 gap-8">
            <div>
                <div class="flex items-center gap-2 mb-3">
                    <img src="{{ asset('images/logo-kkn.png') }}" alt="Logo" class="h-7 w-auto" />
                    <span class="font-display font-bold text-slate-800">KKN 126</span>
                </div>
                <p class="text-sm text-slate-500 leading-relaxed">Pengabdian masyarakat Universitas Islam Negeri Prof. K.H. Saifuddin Zuhri Purwokerto di Desa Cintaratu, Pangandaran.</p>
            </div>
            <div>
                <h4 class="font-semibold text-sm text-slate-800 mb-3">Tautan</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('home') }}" class="text-slate-500 hover:text-sky-500 transition">Beranda</a></li>
                    <li><a href="{{ route('anggota.index') }}" class="text-slate-500 hover:text-sky-500 transition">Tim</a></li>
                    <li><a href="{{ route('kegiatan.index') }}" class="text-slate-500 hover:text-sky-500 transition">Kegiatan</a></li>
                    <!-- TIDAK ADA TIKTOK DI TAUTAN -->
                </ul>
            </div>
            <div>
                <h4 class="font-semibold text-sm text-slate-800 mb-3">Kontak</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="https://www.instagram.com/kkn126.cintaratu/" target="_blank" class="text-slate-500 hover:text-sky-500 transition flex items-center gap-2">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                        Instagram
                    </a></li>
                    <li><a href="mailto:cintaratukkn@gmail.com" class="text-slate-500 hover:text-sky-500 transition flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        Email
                    </a></li>
                    <li><a href="https://www.tiktok.com/@kkn.126.cintaratu" target="_blank" class="text-slate-500 hover:text-sky-500 transition flex items-center gap-2">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.013 2.61-.018 3.92-.02.063 1.6.526 3.18 1.38 4.59.865 1.42 2.08 2.51 3.58 3.15.75.32 1.56.48 2.38.48v4.43a11.06 11.06 0 01-5.38-1.4 9.55 9.55 0 01-2.9-2.8v8.52c0 2.97-1.39 5.18-3.77 6.42-1.14.6-2.44.87-3.76.8-1.32-.07-2.59-.44-3.75-1.09-2.34-1.29-3.76-3.47-3.76-6.43 0-3.72 2.72-6.17 6.08-6.17.53 0 1.05.07 1.55.2v4.43c-.48-.13-.98-.2-1.48-.2-1.8 0-3.27 1.25-3.27 3.02 0 1.77 1.47 3.02 3.27 3.02 1.8 0 3.27-1.25 3.27-3.02V.02z"/></svg>
                        TikTok
                    </a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold text-sm text-slate-800 mb-3">Lokasi</h4>
                <p class="text-sm text-slate-500">Desa Cintaratu</p>
                <p class="text-sm text-slate-500">Kec. Parigi, Kab. Pangandaran</p>
            </div>
        </div>
        <div class="border-t border-sky-100 mt-8 pt-6 text-center text-xs text-slate-400">
            &copy; 2026 KKN 126 Cintaratu — Universitas Islam Negeri Prof. K.H. Saifuddin Zuhri Purwokerto
        </div>
    </div>
</footer>

    <!-- ====== SCRIPTS ====== -->
    <script>
        const toggle = document.getElementById('menuToggle');
        const mobile = document.getElementById('mobileMenu');
        if (toggle && mobile) {
            toggle.addEventListener('click', () => mobile.classList.toggle('open'));
        }

        document.addEventListener('DOMContentLoaded', function() {
            const counters = document.querySelectorAll('.counter');
            if (!counters.length) return;

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const el = entry.target;
                        const target = parseInt(el.getAttribute('data-target'), 10);
                        if (isNaN(target)) return;
                        let current = 0;
                        const increment = Math.ceil(target / 40);
                        const timer = setInterval(() => {
                            current += increment;
                            if (current >= target) {
                                el.textContent = target;
                                clearInterval(timer);
                            } else {
                                el.textContent = current;
                            }
                        }, 30);
                        observer.unobserve(el);
                    }
                });
            }, { threshold: 0.5 });

            counters.forEach(el => observer.observe(el));
        });
    </script>

</body>
</html>