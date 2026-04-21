<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Peduli Lingkungan Community - PLC')</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        :root {
            --primary-green: #4A7C59;     
            --accent-green: #89c29a;       
            --light-green: #A8D5BA;      
            --off-white: #F1F8F4;        
            --text-dark: #2C3E32;
            --text-muted: #6C757D;
        }
        body {
            font-family: 'Figtree', sans-serif;
            background-color: var(--off-white);
            color: #333;
        }
        .navbar {
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 12px 0;
        }
        .navbar-brand {
            font-weight: 700;
            color: var(--primary-green) !important;
            font-size: 1.4rem;
        }
        .nav-link {
            color: #555 !important;
            font-weight: 500;
        }
        .nav-link:hover {
            color: var(--primary-green) !important;
        }
        .btn-nav-login {
            background-color: var(--primary-green);
            color: #fff;
            border-radius: 50px;
            padding: 8px 25px;
            border: none;
        }
        .btn-nav-login:hover {
            background-color: var(--accent-green);
            color: #fff;
        }
        .hero {
            background: linear-gradient(rgba(46,89,54,0.7), rgba(46,89,54,0.7)), url('https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 140px 0 100px 0;
            text-align: center;
        }
        .hero-logo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            margin-bottom: 20px;
            border: 4px solid #fff;
        }
        .hero h1 {
            font-size: 2.8rem;
            font-weight: 700;
            margin-bottom: 15px;
        }
        .hero p {
            font-size: 1.1rem;
            margin-bottom: 30px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        .btn-primary-custom {
            background-color: var(--primary-green);
            color: #fff;
            border-radius: 50px;
            padding: 12px 30px;
            font-weight: 600;
            border: none;
        }
        .btn-primary-custom:hover {
            background-color: var(--accent-green);
            color: #fff;
        }
        .btn-secondary-custom {
            background-color: transparent;
            color: #fff;
            border: 2px solid #fff;
            border-radius: 50px;
            padding: 12px 30px;
            font-weight: 600;
        }
        .btn-secondary-custom:hover {
            background-color: #fff;
            color: var(--primary-green);
        }
        .btn-outline-custom {
            border: 2px solid var(--primary-green);
            color: var(--primary-green);
            border-radius: 50px;
            padding: 8px 25px;
            font-weight: 600;
            background: transparent;
        }
        .btn-outline-custom:hover {
            background-color: var(--primary-green);
            color: #fff;
        }
        .section {
            padding: 80px 0;
        }
        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }
        .section-title h2 {
            color: var(--primary-green);
            font-weight: 700;
            font-size: 2rem;
        }
        .section-title p {
            color: #666;
            max-width: 600px;
            margin: 0 auto;
        }
        .stats-section {
            background: linear-gradient(135deg, var(--primary-green), var(--accent-green));
            color: #fff;
        }
        .stat-card {
            text-align: center;
            padding: 30px 15px;
        }
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
        }
        .stat-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        .program-card, .article-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            height: 100%;
            transition: transform 0.3s;
            background: #fff;
        }
        .program-card:hover, .article-card:hover {
            transform: translateY(-5px);
        }
        .program-img, .article-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .program-body, .article-body {
            padding: 20px;
        }
        .program-badge {
            background-color: var(--light-green);
            color: var(--primary-green);
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .program-date {
            color: #888;
            font-size: 0.85rem;
            margin-bottom: 10px;
        }
        .article-meta {
            color: #888;
            font-size: 0.85rem;
            margin-bottom: 8px;
        }
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }
        .gallery-item {
            position: relative;
            border-radius: 15px;
            overflow: hidden;
            height: 250px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }
        .gallery-item:hover img {
            transform: scale(1.1);
        }
        .gallery-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0,0,0,0.7));
            color: #fff;
            padding: 20px;
            opacity: 0;
            transition: opacity 0.3s;
        }
        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }
        .vm-card {
            background: #fff;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            height: 100%;
        }
        .vm-card h4 {
            color: var(--primary-green);
            font-weight: 600;
            margin-bottom: 15px;
        }
        .about-section {
            background-color: var(--light-green);
        }
        .cta-section {
            background: linear-gradient(135deg, var(--primary-green), var(--accent-green));
            color: #fff;
            text-align: center;
        }
        .cta-section h2 {
            font-weight: 700;
            margin-bottom: 15px;
        }
        .cta-section p {
            margin-bottom: 30px;
            opacity: 0.9;
        }
        footer {
            background-color: var(--primary-green);
            color: #fff;
            padding: 50px 0 20px 0;
        }
        footer a {
            color: #ccc;
            text-decoration: none;
        }
        footer a:hover {
            color: #fff;
        }
        .alert-custom {
            border-left: 4px solid var(--primary-green);
        }
        .active-toggle {
            background-color: var(--primary-green) !important;
            color: #fff !important;
        }
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2rem;
            }
            .hero p {
                font-size: 1rem;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <i class="bi bi-tree-fill me-2"></i>PLC
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center">
                    <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('programs') }}">Program</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('articles') }}">Edukasi</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('gallery') }}">Galeri</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">Tentang Kami</a></li>
                    @auth
                    <li class="nav-item ms-lg-3">
                        <a href="{{ url('/dashboard') }}" class="btn btn-nav-login">
                            Dashboard <i class="bi bi-arrow-right-short"></i>
                        </a>
                    </li>
                    @else
                    <li class="nav-item ms-lg-3">
                        <a href="{{ route('login') }}" class="btn btn-nav-login">
                            Login <i class="bi bi-arrow-right-short"></i>
                        </a>
                    </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-tree-fill me-2"></i>Peduli Lingkungan Community</h5>
                    <p class="small text-white-50">Wadah masyarakat untuk peduli terhadap lingkungan melalui aksi nyata dan edukasi berkelanjutan.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h6 class="fw-bold mb-3">Tautan Cepat</h6>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                        <li><a href="{{ route('programs') }}">Program & Kegiatan</a></li>
                        <li><a href="{{ route('volunteers.create') }}">Daftar Relawan</a></li>
                        <li><a href="{{ route('donasi.create') }}">Donasi</a></li>
                        <li><a href="{{ route('mitra.create') }}">Ajukan Kemitraan</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h6 class="fw-bold mb-3">Kantor Pusat</h6>
                    <p class="small text-white-50">
                        <i class="bi bi-geo-alt me-2"></i>Desa Kedaleman, Karangsari<br>
                        <i class="bi bi-whatsapp me-2"></i>+62 812 3456 7890
                    </p>
                </div>
            </div>
            <hr class="border-secondary">
            <div class="text-center small text-white-50">
                &copy; {{ date('Y') }} Peduli Lingkungan Community. All rights reserved.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>