<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Website Desa Petang')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }

        :root {
            --primary: #1a56db;
            --primary-dark: #1e429f;
            --secondary: #e8f0fe;
            --accent: #f59e0b;
        }

        body { background-color: #f8fafc; }

        /* NAVBAR */
        .navbar {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary)) !important;
            box-shadow: 0 2px 15px rgba(0,0,0,0.2);
            padding: 12px 0;
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.3rem;
            letter-spacing: 0.5px;
        }
        .nav-link {
            font-weight: 500;
            font-size: 0.95rem;
            padding: 8px 15px !important;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .nav-link:hover, .nav-link.active {
            background: rgba(255,255,255,0.2) !important;
        }

        /* HERO */
                .hero {
                    background: linear-gradient(rgba(189, 177, 177, 0.75), rgba(13, 30, 80, 0.6)),
                        url('https://images.unsplash.com/photo-1500382017468-9049fed747ef?w=1600&q=80') center/cover no-repeat fixed;
                }
        .hero h1 { font-size: 1.3rem; font-weight: 400; letter-spacing: 3px; text-transform: uppercase; }
        .hero h2 { font-size: 3.5rem; font-weight: 700; line-height: 1.2; }
        .hero p { font-size: 1.1rem; opacity: 0.9; }
        .hero-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255,255,255,0.3);
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 0.85rem;
            margin-bottom: 20px;
            backdrop-filter: blur(5px);
        }

        /* CARDS */
        .card {
            border: none !important;
            border-radius: 12px !important;
            box-shadow: 0 2px 15px rgba(0,0,0,0.07) !important;
            transition: all 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.12) !important;
        }

        /* STAT CARDS */
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            border-top: 4px solid var(--primary) !important;
        }
        .stat-card .icon {
            width: 60px; height: 60px;
            background: var(--secondary);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 15px;
            font-size: 1.5rem;
            color: var(--primary);
        }
        .stat-card h3 { font-weight: 700; color: var(--primary); font-size: 1.8rem; }

        /* SECTION TITLE */
        .section-title {
            font-weight: 700;
            color: #1e293b;
            position: relative;
            padding-bottom: 12px;
            margin-bottom: 35px;
        }
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0; left: 50%;
            transform: translateX(-50%);
            width: 60px; height: 4px;
            background: var(--primary);
            border-radius: 2px;
        }

        /* BERITA CARD */
        .berita-card .card-img-top {
            height: 200px;
            object-fit: cover;
            border-radius: 12px 12px 0 0 !important;
        }
        .berita-card .badge-kategori {
            background: var(--primary);
            color: white;
            font-size: 0.75rem;
            padding: 4px 10px;
            border-radius: 50px;
        }
        .berita-card .card-title {
            font-weight: 600;
            font-size: 1rem;
            color: #1e293b;
            line-height: 1.5;
        }
        .btn-primary {
            background: var(--primary) !important;
            border-color: var(--primary) !important;
            border-radius: 8px;
            font-weight: 500;
        }
        .btn-primary:hover {
            background: var(--primary-dark) !important;
            border-color: var(--primary-dark) !important;
        }
        .btn-outline-primary {
            color: var(--primary) !important;
            border-color: var(--primary) !important;
            border-radius: 8px;
            font-weight: 500;
        }
        .btn-outline-primary:hover {
            background: var(--primary) !important;
            color: white !important;
        }

        /* FOOTER */
        footer {
            background: linear-gradient(135deg, var(--primary-dark), #0f172a);
            color: white;
        }
        footer a { color: rgba(255,255,255,0.7); text-decoration: none; }
        footer a:hover { color: white; }

        /* PAGE HEADER */
        .page-header {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            color: white;
            padding: 50px 0 30px;
            margin-bottom: 40px;
        }
        .page-header h2 { font-weight: 700; margin: 0; }
    </style>
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('beranda') }}">
            <div style="background:rgba(255,255,255,0.2); width:38px; height:38px; border-radius:8px;
                        display:flex; align-items:center; justify-content:center; font-size:1.2rem;">
                🏡
            </div>
            Desa Petang
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto gap-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}"
                       href="{{ route('beranda') }}">
                        <i class="bi bi-house me-1"></i>Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('profil') ? 'active' : '' }}"
                       href="{{ route('profil') }}">
                        <i class="bi bi-info-circle me-1"></i>Profil
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('berita*') ? 'active' : '' }}"
                       href="{{ route('berita') }}">
                        <i class="bi bi-newspaper me-1"></i>Berita
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('galeri') ? 'active' : '' }}"
                       href="{{ route('galeri') }}">
                        <i class="bi bi-images me-1"></i>Galeri
                    </a>
                </li>

                                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('potensi') ? 'active' : '' }}"
                    href="{{ route('potensi') }}">
                        <i class="bi bi-shop me-1"></i>Potensi
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}"
                       href="{{ route('kontak') }}">
                        <i class="bi bi-envelope me-1"></i>Kontak
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

{{-- KONTEN --}}
@yield('content')

{{-- FOOTER --}}
<footer class="py-5 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <h5 class="fw-bold mb-3">🏡 Desa Petang</h5>
                <p class="text-white-50 small">Website resmi Desa Petang, Kecamatan Petang, Kabupaten Badung, Provinsi Bali.</p>
            </div>
            <div class="col-md-4">
                <h6 class="fw-bold mb-3">Menu</h6>
                <ul class="list-unstyled small">
                    <li class="mb-1"><a href="{{ route('beranda') }}">Beranda</a></li>
                    <li class="mb-1"><a href="{{ route('profil') }}">Profil Desa</a></li>
                    <li class="mb-1"><a href="{{ route('berita') }}">Berita</a></li>
                    <li class="mb-1"><a href="{{ route('galeri') }}">Galeri</a></li>
                    <li class="mb-1"><a href="{{ route('kontak') }}">Kontak</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h6 class="fw-bold mb-3">Kontak</h6>
                <ul class="list-unstyled small text-white-50">
                    <li class="mb-2"><i class="bi bi-geo-alt me-2"></i>Jl. Raya Petang, Kab. Badung, Bali</li>
                    <li class="mb-2"><i class="bi bi-telephone me-2"></i>(0361) 123456</li>
                    <li class="mb-2"><i class="bi bi-envelope me-2"></i>desapetang@gmail.com</li>
                </ul>
            </div>
        </div>
        <hr class="border-secondary mt-4">
        <p class="text-center text-white-50 small mb-0">© {{ date('Y') }} Website Desa Petang. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>