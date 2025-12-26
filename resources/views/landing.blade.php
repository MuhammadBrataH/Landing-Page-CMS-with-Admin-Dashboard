<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $settings->site_title ?? 'Practice Laravel' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --primary-light: #818cf8;
            --secondary: #ec4899;
            --accent: #f43f5e;
            --dark: #0f172a;
            --dark-light: #1e293b;
            --gray: #64748b;
            --gray-light: #94a3b8;
            --light: #f1f5f9;
            --white: #ffffff;
            --success: #10b981;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--dark);
            background: var(--white);
            overflow-x: hidden;
        }

        /* Navbar */
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            padding: 20px 0;
            z-index: 1000;
            transition: all 0.4s ease;
        }

        .navbar.scrolled {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            padding: 15px 0;
        }

        .nav-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 26px;
            font-weight: 800;
            text-decoration: none;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo i {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-links {
            display: flex;
            gap: 8px;
            list-style: none;
            align-items: center;
        }

        .nav-links a {
            color: var(--dark);
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            padding: 10px 20px;
            border-radius: 10px;
            transition: all 0.3s;
        }

        .nav-links a:hover {
            background: var(--light);
            color: var(--primary);
        }

        .btn-nav {
            padding: 12px 28px !important;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: var(--white) !important;
            border-radius: 12px !important;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4);
        }

        .btn-nav:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(99, 102, 241, 0.5) !important;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark)) !important;
        }

        .mobile-toggle {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            padding: 5px;
        }

        .mobile-toggle span {
            width: 25px;
            height: 3px;
            background: var(--dark);
            border-radius: 3px;
            transition: all 0.3s;
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            background: linear-gradient(135deg, var(--dark) 0%, var(--dark-light) 100%);
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            padding: 120px 24px 80px;
        }

        .hero::before {
            content: '';
            position: absolute;
            width: 800px;
            height: 800px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 50%;
            top: -400px;
            right: -200px;
            opacity: 0.15;
            filter: blur(80px);
        }

        .hero::after {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            background: linear-gradient(135deg, var(--secondary), var(--accent));
            border-radius: 50%;
            bottom: -300px;
            left: -200px;
            opacity: 0.1;
            filter: blur(80px);
        }

        .hero-container {
            max-width: 1280px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        .hero-content {
            color: var(--white);
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: rgba(99, 102, 241, 0.2);
            border: 1px solid rgba(99, 102, 241, 0.3);
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            color: var(--primary-light);
            margin-bottom: 30px;
        }

        .hero-badge i {
            font-size: 12px;
        }

        .hero h1 {
            font-size: 60px;
            font-weight: 900;
            line-height: 1.1;
            margin-bottom: 25px;
        }

        .hero h1 span {
            background: linear-gradient(135deg, var(--primary-light), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero p {
            font-size: 20px;
            color: var(--gray-light);
            line-height: 1.7;
            margin-bottom: 40px;
            max-width: 500px;
        }

        .hero-buttons {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 16px 32px;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
            cursor: pointer;
            border: none;
            font-family: inherit;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: var(--white);
            box-shadow: 0 8px 30px rgba(99, 102, 241, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 40px rgba(99, 102, 241, 0.5);
        }

        .btn-outline {
            background: transparent;
            color: var(--white);
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .btn-outline:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.5);
        }

        .hero-visual {
            position: relative;
        }

        .hero-image-wrapper {
            position: relative;
            padding: 20px;
        }

        .hero-image {
            width: 100%;
            border-radius: 24px;
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.4);
        }

        .floating-card {
            position: absolute;
            background: var(--white);
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
            animation: float 4s ease-in-out infinite;
        }

        .floating-card.card-1 {
            top: 20%;
            left: -40px;
            animation-delay: 0s;
        }

        .floating-card.card-2 {
            bottom: 20%;
            right: -40px;
            animation-delay: 1s;
        }

        .floating-card i {
            font-size: 24px;
            color: var(--primary);
            margin-bottom: 10px;
        }

        .floating-card h4 {
            font-size: 14px;
            color: var(--dark);
            font-weight: 700;
        }

        .floating-card p {
            font-size: 12px;
            color: var(--gray);
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-15px);
            }
        }

        /* Features Section */
        .features {
            padding: 120px 24px;
            background: var(--light);
        }

        .section-container {
            max-width: 1280px;
            margin: 0 auto;
        }

        .section-header {
            text-align: center;
            max-width: 700px;
            margin: 0 auto 70px;
        }

        .section-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 20px;
            background: rgba(99, 102, 241, 0.1);
            border-radius: 50px;
            font-size: 14px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 20px;
        }

        .section-header h2 {
            font-size: 44px;
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .section-header p {
            font-size: 18px;
            color: var(--gray);
            line-height: 1.7;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }

        .feature-card {
            background: var(--white);
            padding: 40px;
            border-radius: 24px;
            transition: all 0.4s;
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            transform: scaleX(0);
            transition: transform 0.4s;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.1);
            border-color: var(--light);
        }

        .feature-card:hover::before {
            transform: scaleX(1);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 25px;
            font-size: 28px;
            color: var(--white);
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.3);
        }

        .feature-card h3 {
            font-size: 22px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 15px;
        }

        .feature-card p {
            color: var(--gray);
            line-height: 1.7;
            font-size: 15px;
        }

        /* Gallery Section */
        .gallery {
            padding: 120px 24px;
            background: var(--white);
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .gallery-item {
            position: relative;
            border-radius: 24px;
            overflow: hidden;
            aspect-ratio: 4/3;
            cursor: pointer;
            group: gallery;
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s;
        }

        .gallery-item:hover img {
            transform: scale(1.1);
        }

        .gallery-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(15, 23, 42, 0.9), transparent 60%);
            display: flex;
            align-items: flex-end;
            padding: 30px;
            opacity: 0;
            transition: opacity 0.4s;
        }

        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }

        .gallery-overlay h3 {
            color: var(--white);
            font-size: 20px;
            font-weight: 700;
            transform: translateY(20px);
            transition: transform 0.4s;
        }

        .gallery-item:hover .gallery-overlay h3 {
            transform: translateY(0);
        }

        /* CTA Section */
        .cta {
            padding: 120px 24px;
            background: linear-gradient(135deg, var(--dark) 0%, var(--dark-light) 100%);
            position: relative;
            overflow: hidden;
        }

        .cta::before {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            background: var(--primary);
            border-radius: 50%;
            top: -300px;
            left: -200px;
            opacity: 0.1;
            filter: blur(100px);
        }

        .cta-container {
            max-width: 900px;
            margin: 0 auto;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .cta h2 {
            font-size: 50px;
            font-weight: 900;
            color: var(--white);
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .cta p {
            font-size: 20px;
            color: var(--gray-light);
            margin-bottom: 40px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .cta .btn-primary {
            padding: 20px 40px;
            font-size: 18px;
        }

        /* Footer */
        .footer {
            background: var(--dark);
            color: var(--white);
            padding: 80px 24px 30px;
        }

        .footer-container {
            max-width: 1280px;
            margin: 0 auto;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr repeat(3, 1fr);
            gap: 60px;
            padding-bottom: 60px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .footer-brand p {
            color: var(--gray-light);
            line-height: 1.8;
            margin-top: 20px;
            font-size: 15px;
        }

        .social-links {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        .social-links a {
            width: 45px;
            height: 45px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 18px;
            transition: all 0.3s;
        }

        .social-links a:hover {
            background: var(--primary);
            transform: translateY(-3px);
        }

        .footer-links h4 {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 25px;
            color: var(--white);
        }

        .footer-links ul {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 15px;
        }

        .footer-links a {
            color: var(--gray-light);
            text-decoration: none;
            font-size: 15px;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: var(--primary-light);
        }

        .footer-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 30px;
            color: var(--gray-light);
            font-size: 14px;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .hero-container {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .hero h1 {
                font-size: 46px;
            }

            .hero p {
                margin: 0 auto 40px;
            }

            .hero-buttons {
                justify-content: center;
            }

            .hero-visual {
                display: none;
            }

            .features-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .gallery-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .footer-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                background: var(--white);
                flex-direction: column;
                padding: 20px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            }

            .nav-links.active {
                display: flex;
            }

            .mobile-toggle {
                display: flex;
            }

            .hero {
                padding: 100px 20px 60px;
            }

            .hero h1 {
                font-size: 36px;
            }

            .hero p {
                font-size: 16px;
            }

            .section-header h2 {
                font-size: 32px;
            }

            .features-grid,
            .gallery-grid {
                grid-template-columns: 1fr;
            }

            .cta h2 {
                font-size: 32px;
            }

            .footer-grid {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .footer-bottom {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <a href="#" class="logo">
                <i class="fas fa-code"></i>
                {{ $settings->site_name ?? 'Laravel' }}
            </a>
            <ul class="nav-links" id="navLinks">
                <li><a href="#home">Home</a></li>
                <li><a href="#features">Fitur</a></li>
                <li><a href="#gallery">Galeri</a></li>
                <li><a href="#contact">Kontak</a></li>
                @auth
                <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-nav" style="cursor: pointer;">Logout</button>
                    </form>
                </li>
                @else
                <li><a href="{{ route('login') }}" class="btn btn-nav">Login</a></li>
                @endauth
            </ul>
            <div class="mobile-toggle" id="mobileToggle">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-container">
            <div class="hero-content">
                <div class="hero-badge">
                    <i class="fas fa-sparkles"></i>
                    Platform Modern & Inovatif
                </div>
                <h1>{{ $hero->title ?? 'Bangun Masa Depan <span>Digital</span> Anda' }}</h1>
                <p>{{ $hero->subtitle ?? 'Solusi terbaik untuk kebutuhan digital Anda dengan teknologi terkini, desain modern, dan pengalaman pengguna yang luar biasa.' }}</p>
                <div class="hero-buttons">
                    <a href="{{ route('register') }}" class="btn btn-primary">
                        <i class="fas fa-rocket"></i> Mulai Sekarang
                    </a>
                    <a href="#features" class="btn btn-outline">
                        <i class="fas fa-play"></i> Pelajari Lebih
                    </a>
                </div>
            </div>
            <div class="hero-visual">
                <div class="hero-image-wrapper">
                    <img src="https://images.unsplash.com/photo-1551434678-e076c223a692?w=800" alt="Hero" class="hero-image">
                    <div class="floating-card card-1">
                        <i class="fas fa-chart-line"></i>
                        <h4>Analytics</h4>
                        <p>Real-time data</p>
                    </div>
                    <div class="floating-card card-2">
                        <i class="fas fa-shield-alt"></i>
                        <h4>Secure</h4>
                        <p>100% Protected</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
        <div class="section-container">
            <div class="section-header">
                <span class="section-badge"><i class="fas fa-star"></i> FITUR UNGGULAN</span>
                <h2>Semua Yang Anda Butuhkan Dalam Satu Platform</h2>
                <p>Berbagai fitur canggih yang dirancang untuk memudahkan pekerjaan Anda dan meningkatkan produktivitas.</p>
            </div>
            <div class="features-grid">
                @if($features->count() > 0)
                @foreach($features as $feature)
                <div class="feature-card">
                    <div class="feature-icon">
                        @if(str_starts_with($feature->icon, '/storage/') || str_starts_with($feature->icon, 'http'))
                        <img src="{{ $feature->icon }}" alt="{{ $feature->title }}" style="width: 32px; height: 32px; object-fit: contain;">
                        @else
                        <i class="{{ $feature->icon }}"></i>
                        @endif
                    </div>
                    <h3>{{ $feature->title }}</h3>
                    <p>{{ $feature->description }}</p>
                </div>
                @endforeach
                @else
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h3>Super Cepat</h3>
                    <p>Performa tinggi dengan waktu loading yang minimal untuk pengalaman pengguna terbaik.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>Keamanan Maksimal</h3>
                    <p>Sistem keamanan berlapis untuk melindungi data dan privasi Anda setiap saat.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3>Responsif</h3>
                    <p>Tampilan yang sempurna di semua perangkat, dari desktop hingga mobile.</p>
                </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="gallery" id="gallery">
        <div class="section-container">
            <div class="section-header">
                <span class="section-badge"><i class="fas fa-images"></i> GALERI</span>
                <h2>Koleksi Karya & Portfolio Kami</h2>
                <p>Lihat berbagai proyek dan pencapaian yang telah kami raih bersama klien kami.</p>
            </div>
            <div class="gallery-grid">
                @if($galleries->count() > 0)
                @foreach($galleries as $gallery)
                <div class="gallery-item">
                    <img src="{{ $gallery->image }}" alt="{{ $gallery->title }}">
                    <div class="gallery-overlay">
                        <h3>{{ $gallery->title }}</h3>
                    </div>
                </div>
                @endforeach
                @else
                <div class="gallery-item">
                    <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=800" alt="Technology">
                    <div class="gallery-overlay">
                        <h3>Teknologi Modern</h3>
                    </div>
                </div>
                <div class="gallery-item">
                    <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=800" alt="Team">
                    <div class="gallery-overlay">
                        <h3>Tim Profesional</h3>
                    </div>
                </div>
                <div class="gallery-item">
                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=800" alt="Analytics">
                    <div class="gallery-overlay">
                        <h3>Data Analytics</h3>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta" id="contact">
        <div class="cta-container">
            <h2>{{ $cta->title ?? 'Siap Untuk Memulai Perjalanan Digital Anda?' }}</h2>
            <p>{{ $cta->subtitle ?? 'Bergabunglah dengan ribuan pengguna yang telah mempercayai platform kami untuk mengembangkan bisnis mereka.' }}</p>
            <a href="{{ route('register') }}" class="btn btn-primary">
                <i class="fas fa-user-plus"></i> Daftar Gratis Sekarang
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <a href="#" class="logo">
                        <i class="fas fa-code"></i>
                        {{ $settings->site_name ?? 'Laravel' }}
                    </a>
                    <p>{{ $settings->footer_about ?? 'Platform terbaik untuk solusi digital Anda dengan teknologi modern dan layanan profesional yang dapat diandalkan.' }}</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="footer-links">
                    <h4>Navigasi</h4>
                    <ul>
                        <li><a href="#home">Home</a></li>
                        <li><a href="#features">Fitur</a></li>
                        <li><a href="#gallery">Galeri</a></li>
                        <li><a href="#contact">Kontak</a></li>
                    </ul>
                </div>
                <div class="footer-links">
                    <h4>Layanan</h4>
                    <ul>
                        <li><a href="#">Web Development</a></li>
                        <li><a href="#">Mobile App</a></li>
                        <li><a href="#">UI/UX Design</a></li>
                        <li><a href="#">Consulting</a></li>
                    </ul>
                </div>
                <div class="footer-links">
                    <h4>Kontak</h4>
                    <ul>
                        <li><a href="mailto:{{ $settings->email ?? 'hello@example.com' }}">{{ $settings->email ?? 'hello@example.com' }}</a></li>
                        <li><a href="tel:{{ $settings->phone ?? '+62123456789' }}">{{ $settings->phone ?? '+62 123 456 789' }}</a></li>
                        <li><a href="#">{{ $settings->address ?? 'Jakarta, Indonesia' }}</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} {{ $settings->site_name ?? 'Laravel' }}. All rights reserved.</p>
                <p>Made with <i class="fas fa-heart" style="color: var(--secondary);"></i> in Indonesia</p>
            </div>
        </div>
    </footer>

    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Mobile menu toggle
        const mobileToggle = document.getElementById('mobileToggle');
        const navLinks = document.getElementById('navLinks');

        mobileToggle.addEventListener('click', function() {
            navLinks.classList.toggle('active');
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                    navLinks.classList.remove('active');
                }
            });
        });
    </script>
</body>

</html>