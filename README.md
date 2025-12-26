# Practice Laravel - Landing Page CMS

Proyek Laravel untuk membuat Landing Page dengan Content Management System (CMS) untuk admin.

## 📋 Fitur

### Public
- ✅ Landing Page yang responsif dan modern
- ✅ Hero Section dinamis
- ✅ Features Section dengan icon (Font Awesome / Upload)
- ✅ Gallery dengan upload gambar atau URL
- ✅ Call to Action Section
- ✅ Footer dengan informasi kontak

### Authentication
- ✅ Register & Login
- ✅ Role-based Access Control (Admin & User)
- ✅ Protected Routes

### Admin Dashboard
- ✅ Kelola Hero Section
- ✅ Kelola Features (CRUD) dengan upload icon
- ✅ Kelola Gallery (CRUD) dengan drag & drop upload
- ✅ Kelola CTA Section
- ✅ Site Settings
- ✅ User Management (CRUD + Role Management)

### User Dashboard
- ✅ Dashboard personal untuk user
- ✅ Menampilkan informasi akun
- ✅ Quick actions berdasarkan role

## 🛠️ Tech Stack

- **Framework:** Laravel 11
- **Database:** SQLite
- **Frontend:** Blade Templates, CSS3
- **Icons:** Font Awesome 6
- **Font:** Plus Jakarta Sans (Google Fonts)

## 📦 Instalasi

### Prasyarat
- PHP >= 8.2
- Composer
- Node.js & NPM (optional, untuk assets)

### Langkah Instalasi

1. **Clone repository**
   ```bash
   git clone https://github.com/username/practice-laravel.git
   cd practice-laravel
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Setup environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Setup database**
   ```bash
   touch database/database.sqlite
   php artisan migrate
   php artisan db:seed
   ```

5. **Create storage link**
   ```bash
   php artisan storage:link
   ```

6. **Jalankan server**
   ```bash
   php artisan serve
   ```

7. **Akses aplikasi**
   - Landing Page: http://localhost:8000
   - Login: http://localhost:8000/login
   - Register: http://localhost:8000/register

## 👤 Default Admin Account

Setelah menjalankan seeder:
- **Email:** admin@example.com
- **Password:** password

## 📁 Struktur Folder Penting

```
├── app/
│   ├── Http/Controllers/
│   │   ├── AdminController.php    # Controller untuk admin
│   │   └── UserController.php     # Controller untuk auth & user
│   └── Models/                    # Eloquent Models
├── database/
│   ├── migrations/                # Database migrations
│   └── seeders/                   # Database seeders
├── resources/views/
│   ├── admin/
│   │   └── dashboard.blade.php    # Admin dashboard
│   ├── landing.blade.php          # Landing page
│   ├── dashboard.blade.php        # User dashboard
│   ├── login.blade.php            # Login page
│   └── register.blade.php         # Register page
├── routes/
│   └── web.php                    # Web routes
└── storage/app/public/
    ├── galleries/                 # Uploaded gallery images
    └── icons/                     # Uploaded feature icons
```

## 🔐 Routes

| Method | URI | Middleware | Keterangan |
|--------|-----|------------|------------|
| GET | `/` | - | Landing Page |
| GET | `/login` | guest | Halaman Login |
| POST | `/login` | guest | Proses Login |
| GET | `/register` | guest | Halaman Register |
| POST | `/register` | guest | Proses Register |
| POST | `/logout` | auth | Proses Logout |
| GET | `/dashboard` | auth | User Dashboard |
| GET | `/admin/dashboard` | auth, admin | Admin Dashboard |

## 📝 License

Open source under [MIT License](LICENSE).

## 👨‍💻 Author

Dibuat untuk Practice Laravel Assessment.
