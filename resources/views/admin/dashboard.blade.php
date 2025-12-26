<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Practice Laravel</title>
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
            --lighter: #f8fafc;
            --white: #ffffff;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --sidebar-width: 280px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--lighter);
            color: var(--dark);
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--dark);
            padding: 30px 0;
            overflow-y: auto;
            z-index: 1000;
            transition: transform 0.3s;
        }

        .sidebar-header {
            padding: 0 25px 30px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            margin-bottom: 8px;
        }

        .sidebar-logo i {
            font-size: 28px;
            color: var(--primary-light);
        }

        .sidebar-logo span {
            font-size: 22px;
            font-weight: 800;
            color: var(--white);
        }

        .sidebar-subtitle {
            font-size: 13px;
            color: var(--gray-light);
        }

        .sidebar-menu {
            padding: 25px 0;
        }

        .menu-label {
            padding: 0 25px;
            font-size: 11px;
            font-weight: 700;
            color: var(--gray);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 15px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 25px;
            color: var(--gray-light);
            text-decoration: none;
            font-size: 15px;
            font-weight: 500;
            transition: all 0.3s;
            cursor: pointer;
            border-left: 3px solid transparent;
            margin-bottom: 5px;
        }

        .menu-item:hover {
            background: rgba(255, 255, 255, 0.05);
            color: var(--white);
        }

        .menu-item.active {
            background: rgba(99, 102, 241, 0.15);
            color: var(--primary-light);
            border-left-color: var(--primary-light);
        }

        .menu-item i {
            font-size: 18px;
            width: 22px;
            text-align: center;
        }

        .sidebar-footer {
            padding: 25px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: auto;
        }

        .sidebar-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 14px 18px;
            background: rgba(255, 255, 255, 0.1);
            border: none;
            border-radius: 12px;
            color: var(--white);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            margin-bottom: 10px;
        }

        .sidebar-btn:hover {
            background: rgba(255, 255, 255, 0.15);
        }

        .sidebar-btn.danger {
            background: rgba(239, 68, 68, 0.2);
            color: #fca5a5;
        }

        .sidebar-btn.danger:hover {
            background: rgba(239, 68, 68, 0.3);
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }

        /* Top Bar */
        .topbar {
            background: var(--white);
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .topbar-title h1 {
            font-size: 24px;
            font-weight: 800;
            color: var(--dark);
        }

        .topbar-title p {
            font-size: 14px;
            color: var(--gray);
            margin-top: 4px;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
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
            text-align: right;
        }

        .user-name {
            font-weight: 700;
            color: var(--dark);
            font-size: 14px;
        }

        .user-role {
            font-size: 12px;
            color: var(--gray);
        }

        /* Content Area */
        .content-area {
            padding: 40px;
        }

        .content-section {
            display: none;
        }

        .content-section.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Alert Messages */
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

        .alert-error {
            background: #fef2f2;
            color: var(--danger);
            border: 1px solid #fecaca;
        }

        /* Cards */
        .card {
            background: var(--white);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.02);
            margin-bottom: 25px;
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--light);
        }

        .card-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-title i {
            color: var(--primary);
        }

        /* Form Styles */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: var(--dark);
            font-size: 14px;
        }

        .form-control {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid var(--light);
            border-radius: 12px;
            font-size: 15px;
            font-family: inherit;
            transition: all 0.3s;
            background: var(--lighter);
            color: var(--dark);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            background: var(--white);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        .helper-text {
            font-size: 13px;
            color: var(--gray);
            margin-top: 8px;
        }

        .helper-text a {
            color: var(--primary);
        }

        /* Buttons */
        .btn {
            padding: 14px 28px;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            border: none;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: var(--white);
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(99, 102, 241, 0.4);
        }

        .btn-success {
            background: linear-gradient(135deg, var(--success), #059669);
            color: var(--white);
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(16, 185, 129, 0.4);
        }

        .btn-danger {
            background: var(--danger);
            color: var(--white);
        }

        .btn-danger:hover {
            background: #dc2626;
        }

        .btn-sm {
            padding: 10px 18px;
            font-size: 13px;
        }

        /* Tables */
        .table-wrapper {
            overflow-x: auto;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th {
            background: var(--light);
            padding: 16px;
            text-align: left;
            font-weight: 700;
            font-size: 13px;
            color: var(--gray);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table th:first-child {
            border-radius: 12px 0 0 12px;
        }

        .table th:last-child {
            border-radius: 0 12px 12px 0;
        }

        .table td {
            padding: 18px 16px;
            border-bottom: 1px solid var(--light);
            font-size: 14px;
        }

        .table tr:hover {
            background: var(--lighter);
        }

        .table-actions {
            display: flex;
            gap: 10px;
        }

        /* Badge */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .badge-admin {
            background: rgba(99, 102, 241, 0.1);
            color: var(--primary);
        }

        .badge-user {
            background: rgba(100, 116, 139, 0.1);
            color: var(--gray);
        }

        /* Gallery Grid */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
        }

        .gallery-item {
            position: relative;
            border-radius: 16px;
            overflow: hidden;
            aspect-ratio: 4/3;
            group: gallery;
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s;
        }

        .gallery-item:hover img {
            transform: scale(1.1);
        }

        .gallery-item-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.8), transparent);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 20px;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .gallery-item:hover .gallery-item-overlay {
            opacity: 1;
        }

        .gallery-item-title {
            color: var(--white);
            font-weight: 700;
            margin-bottom: 12px;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--white);
            border-radius: 16px;
            padding: 25px;
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .stat-icon {
            width: 55px;
            height: 55px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .stat-icon.primary {
            background: rgba(99, 102, 241, 0.1);
            color: var(--primary);
        }

        .stat-icon.success {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }

        .stat-icon.warning {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning);
        }

        .stat-icon.danger {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }

        .stat-info h3 {
            font-size: 26px;
            font-weight: 800;
            color: var(--dark);
        }

        .stat-info p {
            font-size: 13px;
            color: var(--gray);
            margin-top: 4px;
        }

        /* Select */
        select.form-control {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%2364748b' viewBox='0 0 16 16'%3E%3Cpath d='M8 11L3 6h10l-5 5z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
            padding-right: 40px;
        }

        /* Upload Area Styles */
        .upload-type-toggle {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
        }

        .toggle-btn {
            flex: 1;
            padding: 14px 20px;
            border: 2px solid var(--light);
            border-radius: 12px;
            background: var(--lighter);
            cursor: pointer;
            text-align: center;
            font-weight: 600;
            color: var(--gray);
            transition: all 0.3s;
        }

        .toggle-btn:hover {
            border-color: var(--gray-light);
        }

        .toggle-btn.active {
            border-color: var(--primary);
            background: rgba(99, 102, 241, 0.05);
            color: var(--primary);
        }

        .toggle-btn i {
            margin-right: 8px;
        }

        .upload-option {
            display: none;
        }

        .upload-option.active {
            display: block;
        }

        .drop-zone {
            border: 2px dashed var(--gray-light);
            border-radius: 16px;
            padding: 40px 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            background: var(--lighter);
            position: relative;
        }

        .drop-zone:hover {
            border-color: var(--primary);
            background: rgba(99, 102, 241, 0.02);
        }

        .drop-zone.drag-over {
            border-color: var(--primary);
            background: rgba(99, 102, 241, 0.08);
            transform: scale(1.01);
        }

        .drop-zone-icon {
            font-size: 48px;
            color: var(--gray-light);
            margin-bottom: 15px;
            transition: all 0.3s;
        }

        .drop-zone:hover .drop-zone-icon {
            color: var(--primary);
            transform: translateY(-5px);
        }

        .drop-zone-text {
            color: var(--gray);
            font-size: 15px;
            margin-bottom: 10px;
        }

        .drop-zone-text strong {
            color: var(--primary);
        }

        .drop-zone-hint {
            font-size: 13px;
            color: var(--gray-light);
        }

        .drop-zone input[type="file"] {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            opacity: 0;
            cursor: pointer;
        }

        .preview-container {
            margin-top: 20px;
            display: none;
        }

        .preview-container.has-preview {
            display: block;
        }

        .preview-wrapper {
            position: relative;
            display: inline-block;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .preview-image {
            max-width: 200px;
            max-height: 150px;
            display: block;
        }

        .preview-icon {
            width: 80px;
            height: 80px;
            object-fit: contain;
            background: var(--light);
            padding: 10px;
            border-radius: 12px;
        }

        .preview-remove {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 28px;
            height: 28px;
            background: var(--danger);
            color: white;
            border: none;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            transition: all 0.2s;
        }

        .preview-remove:hover {
            transform: scale(1.1);
            background: #dc2626;
        }

        .file-info {
            margin-top: 10px;
            font-size: 13px;
            color: var(--gray);
        }

        .file-info i {
            color: var(--success);
            margin-right: 5px;
        }

        /* Feature Icon Display */
        .feature-icon-display {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .feature-icon-display img {
            width: 32px;
            height: 32px;
            object-fit: contain;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .content-area {
                padding: 20px;
            }
        }

        @media (max-width: 768px) {
            .topbar {
                padding: 15px 20px;
                flex-wrap: wrap;
                gap: 15px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="{{ route('landing') }}" class="sidebar-logo">
                <i class="fas fa-code"></i>
                <span>Admin</span>
            </a>
            <p class="sidebar-subtitle">Content Management System</p>
        </div>

        <nav class="sidebar-menu">
            <p class="menu-label">Main Menu</p>
            <div class="menu-item active" onclick="showSection('hero')">
                <i class="fas fa-home"></i>
                <span>Hero Section</span>
            </div>
            <div class="menu-item" onclick="showSection('features')">
                <i class="fas fa-star"></i>
                <span>Features</span>
            </div>
            <div class="menu-item" onclick="showSection('gallery')">
                <i class="fas fa-images"></i>
                <span>Gallery</span>
            </div>
            <div class="menu-item" onclick="showSection('cta')">
                <i class="fas fa-bullhorn"></i>
                <span>Call to Action</span>
            </div>

            <p class="menu-label" style="margin-top: 30px;">Settings</p>
            <div class="menu-item" onclick="showSection('settings')">
                <i class="fas fa-cog"></i>
                <span>Site Settings</span>
            </div>
            <div class="menu-item" onclick="showSection('users')">
                <i class="fas fa-users"></i>
                <span>User Management</span>
            </div>
        </nav>

        <div class="sidebar-footer">
            <a href="{{ route('landing') }}" class="sidebar-btn" target="_blank">
                <i class="fas fa-external-link-alt"></i> View Website
            </a>
            <a href="{{ route('dashboard') }}" class="sidebar-btn">
                <i class="fas fa-th-large"></i> User Dashboard
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="sidebar-btn danger">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Top Bar -->
        <header class="topbar">
            <div class="topbar-title">
                <h1>Admin Dashboard</h1>
                <p>Kelola semua konten website Anda</p>
            </div>
            <div class="topbar-actions">
                <div class="user-profile">
                    <div class="user-info">
                        <span class="user-name">{{ auth()->user()->name }}</span>
                        <span class="user-role">Administrator</span>
                    </div>
                    <div class="user-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                </div>
            </div>
        </header>

        <!-- Content Area -->
        <div class="content-area">
            @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                {{ session('error') }}
            </div>
            @endif

            <!-- Hero Section -->
            <div id="hero-section" class="content-section active">
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title"><i class="fas fa-home"></i> Edit Hero Section</h2>
                    </div>
                    <form action="{{ route('admin.hero.update') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="hero_title">Judul Hero</label>
                            <input type="text" name="title" id="hero_title" class="form-control"
                                value="{{ $hero->title ?? '' }}" placeholder="Masukkan judul hero" required>
                        </div>
                        <div class="form-group">
                            <label for="hero_subtitle">Subtitle Hero</label>
                            <textarea name="subtitle" id="hero_subtitle" class="form-control"
                                placeholder="Masukkan deskripsi hero" required>{{ $hero->subtitle ?? '' }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>

            <!-- Features Section -->
            <div id="features-section" class="content-section">
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title"><i class="fas fa-plus-circle"></i> Tambah Feature Baru</h2>
                    </div>
                    <form action="{{ route('admin.feature.store') }}" method="POST" enctype="multipart/form-data" id="featureForm">
                        @csrf
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="feature_title">Judul Feature</label>
                                <input type="text" name="title" id="feature_title" class="form-control"
                                    placeholder="Contoh: Cepat & Efisien" required>
                            </div>
                            <div class="form-group">
                                <label>Icon Feature</label>
                                <input type="hidden" name="icon_type" id="icon_type" value="fontawesome">

                                <!-- Toggle Buttons -->
                                <div class="upload-type-toggle">
                                    <div class="toggle-btn active" onclick="switchIconType('fontawesome')">
                                        <i class="fas fa-font-awesome"></i> Font Awesome
                                    </div>
                                    <div class="toggle-btn" onclick="switchIconType('upload')">
                                        <i class="fas fa-upload"></i> Upload File
                                    </div>
                                </div>

                                <!-- Option: Font Awesome -->
                                <div id="icon-fontawesome" class="upload-option active">
                                    <input type="text" name="icon" id="feature_icon" class="form-control"
                                        placeholder="fas fa-rocket" value="fas fa-star">
                                    <p class="helper-text">Cari icon di <a href="https://fontawesome.com/icons" target="_blank">fontawesome.com/icons</a></p>
                                </div>

                                <!-- Option: Upload File -->
                                <div id="icon-upload" class="upload-option">
                                    <div class="drop-zone" id="iconDropZone">
                                        <i class="fas fa-cloud-upload-alt drop-zone-icon"></i>
                                        <p class="drop-zone-text"><strong>Klik untuk upload</strong> atau drag & drop file icon</p>
                                        <p class="drop-zone-hint">PNG, JPG, SVG, ICO (Max 2MB)</p>
                                        <input type="file" name="icon_file" id="icon_file" accept=".png,.jpg,.jpeg,.gif,.svg,.webp,.ico">
                                    </div>
                                    <div class="preview-container" id="iconPreviewContainer">
                                        <div class="preview-wrapper">
                                            <img src="" alt="Preview" class="preview-icon" id="iconPreview">
                                            <button type="button" class="preview-remove" onclick="removeIconPreview()">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                        <div class="file-info" id="iconFileInfo"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group full-width">
                                <label for="feature_description">Deskripsi</label>
                                <textarea name="description" id="feature_description" class="form-control"
                                    placeholder="Deskripsi feature..." required></textarea>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-plus"></i> Tambah Feature
                        </button>
                    </form>
                </div>

                @if($features->count() > 0)
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title"><i class="fas fa-list"></i> Daftar Features ({{ $features->count() }})</h2>
                    </div>
                    <div class="table-wrapper">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Icon</th>
                                    <th>Judul</th>
                                    <th>Deskripsi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($features as $feature)
                                <tr>
                                    <td>
                                        <div class="feature-icon-display">
                                            @if(str_starts_with($feature->icon, '/storage/') || str_starts_with($feature->icon, 'http'))
                                            <img src="{{ $feature->icon }}" alt="Icon">
                                            @else
                                            <i class="{{ $feature->icon }}" style="font-size: 24px; color: var(--primary);"></i>
                                            @endif
                                        </div>
                                    </td>
                                    <td><strong>{{ $feature->title }}</strong></td>
                                    <td>{{ Str::limit($feature->description, 50) }}</td>
                                    <td>
                                        <form action="{{ route('admin.feature.delete', $feature->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif
            </div>

            <!-- Gallery Section -->
            <div id="gallery-section" class="content-section">
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title"><i class="fas fa-plus-circle"></i> Tambah Foto Gallery</h2>
                    </div>
                    <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data" id="galleryForm">
                        @csrf
                        <div class="form-group">
                            <label for="gallery_title">Judul Foto</label>
                            <input type="text" name="title" id="gallery_title" class="form-control"
                                placeholder="Judul foto" required>
                        </div>

                        <div class="form-group">
                            <label>Gambar Gallery</label>
                            <input type="hidden" name="image_type" id="image_type" value="upload">

                            <!-- Toggle Buttons -->
                            <div class="upload-type-toggle">
                                <div class="toggle-btn" onclick="switchImageType('url')">
                                    <i class="fas fa-link"></i> URL Gambar
                                </div>
                                <div class="toggle-btn active" onclick="switchImageType('upload')">
                                    <i class="fas fa-upload"></i> Upload File
                                </div>
                            </div>

                            <!-- Option: URL -->
                            <div id="image-url" class="upload-option">
                                <input type="url" name="image" id="gallery_image" class="form-control"
                                    placeholder="https://images.unsplash.com/...">
                                <p class="helper-text">Gunakan URL dari <a href="https://unsplash.com" target="_blank">Unsplash</a></p>
                            </div>

                            <!-- Option: Upload File -->
                            <div id="image-upload" class="upload-option active">
                                <div class="drop-zone" id="galleryDropZone">
                                    <i class="fas fa-cloud-upload-alt drop-zone-icon"></i>
                                    <p class="drop-zone-text"><strong>Klik untuk upload</strong> atau drag & drop gambar di sini</p>
                                    <p class="drop-zone-hint">PNG, JPG, GIF, WEBP (Max 5MB)</p>
                                    <input type="file" name="image_file" id="gallery_file" accept=".png,.jpg,.jpeg,.gif,.webp">
                                </div>
                                <div class="preview-container" id="galleryPreviewContainer">
                                    <div class="preview-wrapper">
                                        <img src="" alt="Preview" class="preview-image" id="galleryPreview">
                                        <button type="button" class="preview-remove" onclick="removeGalleryPreview()">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                    <div class="file-info" id="galleryFileInfo"></div>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-plus"></i> Tambah Gallery
                        </button>
                    </form>
                </div>

                @if($galleries->count() > 0)
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title"><i class="fas fa-images"></i> Gallery ({{ $galleries->count() }} foto)</h2>
                    </div>
                    <div class="gallery-grid">
                        @foreach($galleries as $gallery)
                        <div class="gallery-item">
                            <img src="{{ $gallery->image }}" alt="{{ $gallery->title }}">
                            <div class="gallery-item-overlay">
                                <span class="gallery-item-title">{{ $gallery->title }}</span>
                                <form action="{{ route('admin.gallery.delete', $gallery->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            <!-- CTA Section -->
            <div id="cta-section" class="content-section">
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title"><i class="fas fa-bullhorn"></i> Edit Call to Action</h2>
                    </div>
                    <form action="{{ route('admin.cta.update') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="cta_title">Judul CTA</label>
                            <input type="text" name="title" id="cta_title" class="form-control"
                                value="{{ $cta->title ?? '' }}" placeholder="Judul ajakan" required>
                        </div>
                        <div class="form-group">
                            <label for="cta_subtitle">Subtitle CTA</label>
                            <textarea name="subtitle" id="cta_subtitle" class="form-control"
                                placeholder="Deskripsi ajakan" required>{{ $cta->subtitle ?? '' }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>

            <!-- Settings Section -->
            <div id="settings-section" class="content-section">
                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title"><i class="fas fa-cog"></i> Pengaturan Website</h2>
                    </div>
                    <form action="{{ route('admin.settings.update') }}" method="POST">
                        @csrf
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="site_name">Nama Website</label>
                                <input type="text" name="site_name" id="site_name" class="form-control"
                                    value="{{ $settings->site_name ?? '' }}" placeholder="Nama website" required>
                                <p class="helper-text">Muncul di navbar & footer</p>
                            </div>
                            <div class="form-group">
                                <label for="site_title">Title Website</label>
                                <input type="text" name="site_title" id="site_title" class="form-control"
                                    value="{{ $settings->site_title ?? '' }}" placeholder="Title di browser" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" name="email" id="email" class="form-control"
                                    value="{{ $settings->email ?? '' }}" placeholder="email@contoh.com">
                            </div>
                            <div class="form-group">
                                <label for="phone">Telepon</label>
                                <input type="text" name="phone" id="phone" class="form-control"
                                    value="{{ $settings->phone ?? '' }}" placeholder="+62 xxx xxx xxx">
                            </div>
                            <div class="form-group full-width">
                                <label for="address">Alamat</label>
                                <input type="text" name="address" id="address" class="form-control"
                                    value="{{ $settings->address ?? '' }}" placeholder="Alamat lengkap">
                            </div>
                            <div class="form-group full-width">
                                <label for="footer_about">Deskripsi Footer</label>
                                <textarea name="footer_about" id="footer_about" class="form-control"
                                    placeholder="Deskripsi singkat di footer">{{ $settings->footer_about ?? '' }}</textarea>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> Simpan Pengaturan
                        </button>
                    </form>
                </div>
            </div>

            <!-- Users Section -->
            <div id="users-section" class="content-section">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon primary">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-info">
                            <h3>{{ $users->count() }}</h3>
                            <p>Total Users</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon warning">
                            <i class="fas fa-crown"></i>
                        </div>
                        <div class="stat-info">
                            <h3>{{ $users->where('role', 'admin')->count() }}</h3>
                            <p>Administrators</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon success">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="stat-info">
                            <h3>{{ $users->where('role', 'user')->count() }}</h3>
                            <p>Regular Users</p>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h2 class="card-title"><i class="fas fa-users-cog"></i> Manajemen User</h2>
                    </div>
                    @if($users->count() > 0)
                    <div class="table-wrapper">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Bergabung</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $index => $user)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><strong>{{ $user->name }}</strong></td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        <span class="badge {{ $user->role === 'admin' ? 'badge-admin' : 'badge-user' }}">
                                            <i class="fas fa-{{ $user->role === 'admin' ? 'crown' : 'user' }}"></i>
                                            {{ ucfirst($user->role) }}
                                        </span>
                                    </td>
                                    <td>{{ $user->created_at->format('d M Y') }}</td>
                                    <td class="table-actions">
                                        <form action="{{ route('admin.user.updateRole', $user->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('PUT')
                                            <select name="role" onchange="this.form.submit()" class="form-control" style="width: auto; padding: 8px 35px 8px 12px;">
                                                <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
                                                <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                            </select>
                                        </form>
                                        @if($user->id !== auth()->id())
                                        <form action="{{ route('admin.user.delete', $user->id) }}" method="POST" style="display: inline;"
                                            onsubmit="return confirm('Yakin ingin menghapus user {{ $user->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                        @else
                                        <span class="badge badge-admin">You</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <p style="text-align: center; color: var(--gray); padding: 40px 0;">Belum ada user terdaftar.</p>
                    @endif
                </div>
            </div>
        </div>
    </main>

    <script>
        // Function to show section
        function showSection(sectionName, scrollToTop = true) {
            // Hide all sections
            document.querySelectorAll('.content-section').forEach(section => {
                section.classList.remove('active');
            });

            // Remove active from all menu items
            document.querySelectorAll('.menu-item').forEach(item => {
                item.classList.remove('active');
            });

            // Show selected section
            document.getElementById(sectionName + '-section').classList.add('active');

            // Add active to clicked menu item
            const menuItems = document.querySelectorAll('.menu-item');
            menuItems.forEach(item => {
                if (item.getAttribute('onclick')?.includes(sectionName)) {
                    item.classList.add('active');
                }
            });

            // Update URL without reload
            const url = new URL(window.location);
            url.searchParams.set('section', sectionName);
            window.history.pushState({}, '', url);
        }

        // Check URL parameter for section on page load
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const section = urlParams.get('section');
            if (section) {
                showSection(section, false);
            }

            // Initialize drag and drop
            initDragAndDrop();
        });

        // Auto hide alerts after 5 seconds
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(alert => {
                alert.style.transition = 'all 0.5s';
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-10px)';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);

        // Mobile sidebar toggle
        const toggleSidebar = () => {
            document.getElementById('sidebar').classList.toggle('active');
        };

        // ==========================================
        // ICON TYPE TOGGLE (Feature Form)
        // ==========================================
        function switchIconType(type) {
            document.getElementById('icon_type').value = type;

            // Update toggle buttons
            document.querySelectorAll('#features-section .toggle-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.closest('.toggle-btn').classList.add('active');

            // Show/hide options
            document.getElementById('icon-fontawesome').classList.remove('active');
            document.getElementById('icon-upload').classList.remove('active');

            if (type === 'fontawesome') {
                document.getElementById('icon-fontawesome').classList.add('active');
                document.getElementById('feature_icon').required = true;
                document.getElementById('icon_file').required = false;
            } else {
                document.getElementById('icon-upload').classList.add('active');
                document.getElementById('feature_icon').required = false;
                // Only require file if no preview exists
                const hasPreview = document.getElementById('iconPreviewContainer').classList.contains('has-preview');
                document.getElementById('icon_file').required = !hasPreview;
            }
        }

        // ==========================================
        // IMAGE TYPE TOGGLE (Gallery Form)
        // ==========================================
        function switchImageType(type) {
            document.getElementById('image_type').value = type;

            // Update toggle buttons
            document.querySelectorAll('#gallery-section .toggle-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.closest('.toggle-btn').classList.add('active');

            // Show/hide options
            document.getElementById('image-url').classList.remove('active');
            document.getElementById('image-upload').classList.remove('active');

            if (type === 'url') {
                document.getElementById('image-url').classList.add('active');
                document.getElementById('gallery_image').required = true;
                document.getElementById('gallery_file').required = false;
            } else {
                document.getElementById('image-upload').classList.add('active');
                document.getElementById('gallery_image').required = false;
                // Only require file if no preview exists
                const hasPreview = document.getElementById('galleryPreviewContainer').classList.contains('has-preview');
                document.getElementById('gallery_file').required = !hasPreview;
            }
        }

        // ==========================================
        // DRAG AND DROP FUNCTIONALITY
        // ==========================================
        function initDragAndDrop() {
            // Gallery Drop Zone
            const galleryDropZone = document.getElementById('galleryDropZone');
            const galleryFileInput = document.getElementById('gallery_file');

            if (galleryDropZone && galleryFileInput) {
                setupDropZone(galleryDropZone, galleryFileInput, 'gallery');
            }

            // Icon Drop Zone
            const iconDropZone = document.getElementById('iconDropZone');
            const iconFileInput = document.getElementById('icon_file');

            if (iconDropZone && iconFileInput) {
                setupDropZone(iconDropZone, iconFileInput, 'icon');
            }
        }

        function setupDropZone(dropZone, fileInput, type) {
            // Prevent default drag behaviors
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                dropZone.addEventListener(eventName, preventDefaults, false);
            });

            function preventDefaults(e) {
                e.preventDefault();
                e.stopPropagation();
            }

            // Highlight drop zone when item is dragged over it
            ['dragenter', 'dragover'].forEach(eventName => {
                dropZone.addEventListener(eventName, () => {
                    dropZone.classList.add('drag-over');
                }, false);
            });

            ['dragleave', 'drop'].forEach(eventName => {
                dropZone.addEventListener(eventName, () => {
                    dropZone.classList.remove('drag-over');
                }, false);
            });

            // Handle dropped files
            dropZone.addEventListener('drop', (e) => {
                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    fileInput.files = files;
                    handleFileSelect(files[0], type);
                }
            }, false);

            // Handle file input change
            fileInput.addEventListener('change', (e) => {
                if (e.target.files.length > 0) {
                    handleFileSelect(e.target.files[0], type);
                }
            });
        }

        function handleFileSelect(file, type) {
            // Validate file type
            const validImageTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml', 'image/x-icon'];

            if (!validImageTypes.includes(file.type)) {
                alert('Format file tidak didukung. Gunakan PNG, JPG, GIF, WEBP, SVG, atau ICO.');
                return;
            }

            // Validate file size
            const maxSize = type === 'gallery' ? 5 * 1024 * 1024 : 2 * 1024 * 1024; // 5MB for gallery, 2MB for icon
            if (file.size > maxSize) {
                const maxSizeMB = type === 'gallery' ? '5MB' : '2MB';
                alert(`Ukuran file terlalu besar. Maksimal ${maxSizeMB}.`);
                return;
            }

            // Show preview
            const reader = new FileReader();
            reader.onload = function(e) {
                if (type === 'gallery') {
                    showGalleryPreview(e.target.result, file);
                } else {
                    showIconPreview(e.target.result, file);
                }
            };
            reader.readAsDataURL(file);
        }

        function showGalleryPreview(src, file) {
            const container = document.getElementById('galleryPreviewContainer');
            const preview = document.getElementById('galleryPreview');
            const fileInfo = document.getElementById('galleryFileInfo');
            const dropZone = document.getElementById('galleryDropZone');

            preview.src = src;
            fileInfo.innerHTML = `<i class="fas fa-check-circle"></i> ${file.name} (${formatFileSize(file.size)})`;
            container.classList.add('has-preview');
            dropZone.style.display = 'none';

            // File is selected, so it's not required anymore
            document.getElementById('gallery_file').required = false;
        }

        function showIconPreview(src, file) {
            const container = document.getElementById('iconPreviewContainer');
            const preview = document.getElementById('iconPreview');
            const fileInfo = document.getElementById('iconFileInfo');
            const dropZone = document.getElementById('iconDropZone');

            preview.src = src;
            fileInfo.innerHTML = `<i class="fas fa-check-circle"></i> ${file.name} (${formatFileSize(file.size)})`;
            container.classList.add('has-preview');
            dropZone.style.display = 'none';

            // File is selected, so it's not required anymore
            document.getElementById('icon_file').required = false;
        }

        function removeGalleryPreview() {
            const container = document.getElementById('galleryPreviewContainer');
            const preview = document.getElementById('galleryPreview');
            const fileInput = document.getElementById('gallery_file');
            const dropZone = document.getElementById('galleryDropZone');

            preview.src = '';
            container.classList.remove('has-preview');
            fileInput.value = '';
            dropZone.style.display = 'block';

            // Restore required if upload is active
            if (document.getElementById('image_type').value === 'upload') {
                fileInput.required = true;
            }
        }

        function removeIconPreview() {
            const container = document.getElementById('iconPreviewContainer');
            const preview = document.getElementById('iconPreview');
            const fileInput = document.getElementById('icon_file');
            const dropZone = document.getElementById('iconDropZone');

            preview.src = '';
            container.classList.remove('has-preview');
            fileInput.value = '';
            dropZone.style.display = 'block';

            // Restore required if upload is active
            if (document.getElementById('icon_type').value === 'upload') {
                fileInput.required = true;
            }
        }

        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }
    </script>
</body>

</html>