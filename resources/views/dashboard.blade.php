<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Practice Laravel</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --primary-light: #818cf8;
            --secondary: #ec4899;
            --dark: #0f172a;
            --dark-light: #1e293b;
            --gray: #64748b;
            --gray-light: #94a3b8;
            --light: #f1f5f9;
            --white: #ffffff;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--light);
            min-height: 100vh;
        }

        /* Navbar */
        .navbar {
            background: var(--white);
            padding: 16px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .navbar-brand i {
            font-size: 28px;
            color: var(--primary);
        }

        .navbar-brand span {
            font-size: 22px;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .navbar-menu {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .nav-link {
            color: var(--gray);
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            padding: 10px 20px;
            border-radius: 10px;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-link:hover {
            background: var(--light);
            color: var(--primary);
        }

        .nav-link.active {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: var(--white);
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 15px;
            padding-left: 20px;
            border-left: 2px solid var(--light);
        }

        .user-avatar {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-weight: 700;
            font-size: 16px;
        }

        .user-info {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 700;
            color: var(--dark);
            font-size: 14px;
        }

        .user-role {
            font-size: 12px;
            color: var(--gray-light);
        }

        .btn-logout {
            background: none;
            border: 2px solid var(--danger);
            color: var(--danger);
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-logout:hover {
            background: var(--danger);
            color: var(--white);
        }

        /* Main Content */
        .main-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 40px;
        }

        /* Welcome Section */
        .welcome-section {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            border-radius: 24px;
            padding: 50px;
            color: var(--white);
            margin-bottom: 40px;
            position: relative;
            overflow: hidden;
        }

        .welcome-section::before {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            top: -200px;
            right: -100px;
        }

        .welcome-section::after {
            content: '';
            position: absolute;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            bottom: -50px;
            left: 100px;
        }

        .welcome-content {
            position: relative;
            z-index: 1;
        }

        .welcome-content h1 {
            font-size: 36px;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .welcome-content p {
            font-size: 18px;
            opacity: 0.9;
            max-width: 600px;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: var(--white);
            border-radius: 20px;
            padding: 30px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .stat-icon.blue {
            background: rgba(99, 102, 241, 0.1);
            color: var(--primary);
        }

        .stat-icon.pink {
            background: rgba(236, 72, 153, 0.1);
            color: var(--secondary);
        }

        .stat-icon.green {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }

        .stat-icon.orange {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning);
        }

        .stat-info h3 {
            font-size: 28px;
            font-weight: 800;
            color: var(--dark);
        }

        .stat-info p {
            color: var(--gray);
            font-size: 14px;
            margin-top: 5px;
        }

        /* Quick Actions */
        .section-title {
            font-size: 22px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .section-title i {
            color: var(--primary);
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .action-card {
            background: var(--white);
            border-radius: 16px;
            padding: 25px;
            text-align: center;
            text-decoration: none;
            transition: all 0.3s;
            border: 2px solid transparent;
        }

        .action-card:hover {
            border-color: var(--primary);
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.15);
        }

        .action-card i {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: var(--white);
            margin: 0 auto 15px;
        }

        .action-card h4 {
            color: var(--dark);
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .action-card p {
            color: var(--gray);
            font-size: 13px;
        }

        /* User Info Card */
        .info-card {
            background: var(--white);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            margin-top: 40px;
        }

        .info-card-header {
            display: flex;
            align-items: center;
            gap: 20px;
            padding-bottom: 25px;
            border-bottom: 2px solid var(--light);
            margin-bottom: 25px;
        }

        .info-avatar {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 32px;
            font-weight: 800;
        }

        .info-details h3 {
            font-size: 24px;
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 5px;
        }

        .info-details p {
            color: var(--gray);
            font-size: 15px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            margin-top: 10px;
        }

        .badge-admin {
            background: rgba(99, 102, 241, 0.1);
            color: var(--primary);
        }

        .badge-user {
            background: rgba(100, 116, 139, 0.1);
            color: var(--gray);
        }

        .info-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .info-item-icon {
            width: 45px;
            height: 45px;
            background: var(--light);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 18px;
        }

        .info-item-text span {
            display: block;
            font-size: 12px;
            color: var(--gray-light);
            margin-bottom: 3px;
        }

        .info-item-text strong {
            color: var(--dark);
            font-size: 15px;
        }

        /* Success Message */
        .alert {
            padding: 18px 24px;
            border-radius: 14px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 14px;
            font-weight: 500;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success {
            background: #ecfdf5;
            color: var(--success);
            border: 1px solid #a7f3d0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .navbar {
                padding: 16px 20px;
                flex-wrap: wrap;
                gap: 15px;
            }

            .navbar-menu {
                order: 3;
                width: 100%;
                justify-content: center;
            }

            .user-menu {
                border: none;
                padding: 0;
            }

            .main-content {
                padding: 20px;
            }

            .welcome-section {
                padding: 30px;
            }

            .welcome-content h1 {
                font-size: 26px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar">
        <a href="{{ route('landing') }}" class="navbar-brand">
            <i class="fas fa-code"></i>
            <span>Laravel</span>
        </a>

        <div class="navbar-menu">
            <a href="{{ route('dashboard') }}" class="nav-link active">
                <i class="fas fa-home"></i> Dashboard
            </a>
            <a href="{{ route('landing') }}" class="nav-link">
                <i class="fas fa-globe"></i> Website
            </a>
            @if(auth()->user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="nav-link">
                <i class="fas fa-cog"></i> Admin Panel
            </a>
            @endif
        </div>

        <div class="user-menu">
            <div class="user-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="user-info">
                <span class="user-name">{{ auth()->user()->name }}</span>
                <span class="user-role">{{ ucfirst(auth()->user()->role) }}</span>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
        @endif

        <!-- Welcome Section -->
        <section class="welcome-section">
            <div class="welcome-content">
                <h1>Selamat Datang, {{ auth()->user()->name }}! 👋</h1>
                <p>Anda berhasil login ke dashboard. Dari sini Anda dapat mengakses berbagai fitur dan mengelola akun Anda dengan mudah.</p>
            </div>
        </section>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ now()->format('d') }}</h3>
                    <p>{{ now()->format('F Y') }}</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon pink">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-info">
                    <!-- waktu hari ini indonesia (WIB - Bandung) -->
                    <h3>{{ now()->format('H:i') }}</h3>
                    <p>Waktu Bandung (WIB)</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="fas fa-user-check"></i>
                </div>
                <div class="stat-info">
                    <h3>Active</h3>
                    <p>Status Akun</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon orange">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div class="stat-info">
                    <h3>{{ ucfirst(auth()->user()->role) }}</h3>
                    <p>Role Anda</p>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <h2 class="section-title"><i class="fas fa-bolt"></i> Aksi Cepat</h2>
        <div class="actions-grid">
            <a href="{{ route('landing') }}" class="action-card">
                <i class="fas fa-globe"></i>
                <h4>Lihat Website</h4>
                <p>Buka halaman utama</p>
            </a>
            @if(auth()->user()->role === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="action-card">
                <i class="fas fa-cog"></i>
                <h4>Admin Panel</h4>
                <p>Kelola konten website</p>
            </a>
            <a href="{{ route('admin.dashboard') }}?section=users" class="action-card">
                <i class="fas fa-users"></i>
                <h4>Kelola Users</h4>
                <p>Manajemen pengguna</p>
            </a>
            <a href="{{ route('admin.dashboard') }}?section=gallery" class="action-card">
                <i class="fas fa-images"></i>
                <h4>Kelola Gallery</h4>
                <p>Upload & edit foto</p>
            </a>
            @else
            <a href="#" class="action-card">
                <i class="fas fa-user-edit"></i>
                <h4>Edit Profil</h4>
                <p>Ubah data akun Anda</p>
            </a>
            <a href="#" class="action-card">
                <i class="fas fa-bell"></i>
                <h4>Notifikasi</h4>
                <p>Lihat pemberitahuan</p>
            </a>
            <a href="#" class="action-card">
                <i class="fas fa-question-circle"></i>
                <h4>Bantuan</h4>
                <p>Pusat bantuan</p>
            </a>
            @endif
        </div>

        <!-- User Info Card -->
        <div class="info-card">
            <div class="info-card-header">
                <div class="info-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="info-details">
                    <h3>{{ auth()->user()->name }}</h3>
                    <p>{{ auth()->user()->email }}</p>
                    <span class="badge {{ auth()->user()->role === 'admin' ? 'badge-admin' : 'badge-user' }}">
                        <i class="fas fa-{{ auth()->user()->role === 'admin' ? 'crown' : 'user' }}"></i>
                        {{ ucfirst(auth()->user()->role) }}
                    </span>
                </div>
            </div>
            <div class="info-list">
                <div class="info-item">
                    <div class="info-item-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="info-item-text">
                        <span>Email</span>
                        <strong>{{ auth()->user()->email }}</strong>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-item-icon">
                        <i class="fas fa-calendar"></i>
                    </div>
                    <div class="info-item-text">
                        <span>Bergabung Sejak</span>
                        <strong>{{ auth()->user()->created_at->format('d F Y') }}</strong>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-item-icon">
                        <i class="fas fa-fingerprint"></i>
                    </div>
                    <div class="info-item-text">
                        <span>ID Pengguna</span>
                        <strong>#{{ auth()->user()->id }}</strong>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-item-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="info-item-text">
                        <span>Last Updated</span>
                        <strong>{{ auth()->user()->updated_at->diffForHumans() }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Auto-hide alerts
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(alert => {
                alert.style.transition = 'all 0.5s';
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-10px)';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    </script>
</body>

</html>