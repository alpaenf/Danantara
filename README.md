# Danantara Indonesia - Sistem Informasi Investasi Nasional

![Danantara Indonesia](https://img.shields.io/badge/Laravel-11.46.1-red.svg)
![Vue.js](https://img.shields.io/badge/Vue.js-3-green.svg)
![Filament](https://img.shields.io/badge/Filament-3-orange.svg)
![Vite](https://img.shields.io/badge/Vite-5.4.21-purple.svg)
![i18n](https://img.shields.io/badge/i18n-ID%2FEN-blue.svg)

Portal transparansi investasi nasional PT Danantara (Persero) yang menampilkan data real-time tentang total investasi, proyek aktif, persebaran proyek di seluruh Indonesia, serta laporan keuangan publik. Website ini mendukung **multi-bahasa (Indonesia & English)** dengan desain modern dan responsif.

## 🚀 Fitur Utama

### Frontend Publik
- **Multi-Language Support** - Bahasa Indonesia & English (vue-i18n 9)
- **Advanced Sidebar Navigation** - Collapsible sidebar dengan auto-color adaptation
- **Dashboard Interaktif** - Statistik real-time dengan Chart.js
- **Portofolio Proyek** - Daftar lengkap proyek dengan status, nilai, dan mitra
- **Peta Interaktif** - Persebaran proyek di seluruh Indonesia (Leaflet.js)
- **Berita & Governance** - Sistem berita dengan filter kategori dan pencarian
- **Laporan Publik** - Download laporan PDF (tahunan, triwulanan, keuangan, sustainability)
- **Animasi Halus** - AOS.js untuk user experience yang elegan
- **Responsive Design** - Optimized untuk semua perangkat
- **Professional UI/UX** - Gradient headers, badge systems, dan modern card designs

### Admin Panel
- **Filament 3** - Admin panel modern dan powerful
- **CRUD Lengkap** - Manajemen Projects, Partners, News, Reports, Investments
- **Media Library** - Upload dan kelola gambar/file
- **Activity Log** - Audit trail untuk transparansi (Spatie Activity Log)
- **Rich Text Editor** - Konten yang kaya dan terstruktur

### Backend API
- **REST API** - Endpoint lengkap untuk semua data
- **Laravel Sanctum** - Autentikasi API yang aman
- **Pagination** - Performance optimal untuk data besar
- **Filtering & Search** - Pencarian advanced

## 🛠️ Tech Stack

### Backend
- Laravel 11
- Filament 3.2
- Laravel Sanctum 4.0
- Spatie Activity Log 4.8
- Spatie Media Library 11.0
- MySQL/MariaDB

### Frontend
- Vue.js 3.4
- Vue Router 4.2
- Pinia 2.1
- Vite 5.0
- Tailwind CSS 3.4
- Chart.js 4.4
- Leaflet.js 1.9
- AOS.js 2.3

## 📋 Prasyarat

- PHP >= 8.2
- Composer
- Node.js >= 18
- MySQL/MariaDB
- Laragon/XAMPP/Laravel Valet

## ⚙️ Instalasi

### 1. Clone Repository
```powershell
cd C:\laragon\www
git clone <repository-url> danantara
cd danantara
```

### 2. Install Dependencies

#### Backend (PHP)
```powershell
composer install
```

#### Frontend (Node.js)
```powershell
npm install
```

### 3. Konfigurasi Environment
```powershell
cp .env.example .env
```

Edit file `.env`:
```env
APP_NAME="Danantara Indonesia"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=danantara_db
DB_USERNAME=root
DB_PASSWORD=

# Optional: Atur timezone
APP_TIMEZONE=Asia/Jakarta
APP_LOCALE=id
```

### 4. Generate Application Key
```powershell
php artisan key:generate
```

### 5. Buat Database
Buat database baru di MySQL:
```sql
CREATE DATABASE danantara_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 6. Jalankan Migrasi
```powershell
php artisan migrate
```

### 7. Create Storage Link
```powershell
php artisan storage:link
```

### 8. Buat Admin User (Filament)
```powershell
php artisan make:filament-user
```
Ikuti prompt untuk membuat user admin.

### 9. Seed Data (Opsional)
Untuk data contoh:
```powershell
php artisan db:seed
```

## 🚀 Menjalankan Aplikasi

### Development Mode

#### Terminal 1 - Laravel Backend
```powershell
php artisan serve
```
Backend akan berjalan di `http://localhost:8000`

#### Terminal 2 - Vite Frontend
```powershell
npm run dev
```
Vite dev server akan berjalan di `http://localhost:5173`

### Akses Aplikasi

- **Frontend Publik**: `http://localhost:8000`
- **Admin Panel**: `http://localhost:8000/admin`
- **API Endpoint**: `http://localhost:8000/api/v1`

## 📁 Struktur Proyek

```
danantara/
├── app/
│   ├── Filament/          # Filament admin resources
│   ├── Http/
│   │   └── Controllers/
│   │       └── API/       # API Controllers
│   └── Models/            # Eloquent Models
├── database/
│   ├── migrations/        # Database migrations
│   └── seeders/           # Database seeders
├── resources/
│   ├── css/
│   │   └── app.css        # Tailwind CSS
│   ├── js/
│   │   ├── components/    # Vue components
│   │   ├── layouts/       # Layout components
│   │   ├── pages/         # Page components
│   │   ├── router/        # Vue Router
│   │   ├── services/      # API services
│   │   ├── stores/        # Pinia stores
│   │   └── app.js         # Vue entry point
│   └── views/
│       └── app.blade.php  # Main blade template
├── routes/
│   ├── api.php            # API routes
│   └── web.php            # Web routes
├── public/                # Public assets
├── .env.example           # Environment template
├── composer.json          # PHP dependencies
├── package.json           # Node dependencies
├── tailwind.config.js     # Tailwind configuration
└── vite.config.js         # Vite configuration
```

## 🎨 Desain & Tema

### Warna Utama
- **Primary (Biru Tua)**: `#1e2875` - Kesan elegan institusional
- **Gold (Emas)**: `#d97706` - Aksen premium
- **White**: `#ffffff` - Background bersih

### Typography
- **Display Font**: Poppins (Headings)
- **Body Font**: Inter (Content)

## 📝 API Documentation

### Endpoints Utama

#### Dashboard
```
GET /api/v1/dashboard
```
Response: Stats, charts, recent projects, latest news

#### Projects
```
GET /api/v1/projects
GET /api/v1/projects/{slug}
GET /api/v1/projects/featured
GET /api/v1/projects/map
```

#### News
```
GET /api/v1/news
GET /api/v1/news/{slug}
GET /api/v1/news/featured
```

#### Reports
```
GET /api/v1/reports
GET /api/v1/reports/{slug}
GET /api/v1/reports/{slug}/download
GET /api/v1/reports/years
```

#### Partners
```
GET /api/v1/partners
GET /api/v1/partners/type/{type}
```

## 🔒 Keamanan

- Laravel Sanctum untuk API authentication
- CSRF Protection
- XSS Protection
- SQL Injection Prevention (Eloquent ORM)
- Activity Logging untuk audit trail

## 🚢 Deployment ke VPS

### 1. Persiapan Server
```bash
sudo apt update
sudo apt install php8.2 php8.2-fpm php8.2-mysql php8.2-mbstring php8.2-xml php8.2-curl
sudo apt install nginx mysql-server
sudo apt install nodejs npm
```

### 2. Clone & Setup
```bash
cd /var/www
git clone <repository-url> danantara
cd danantara
composer install --optimize-autoloader --no-dev
npm install
npm run build
```

### 3. Konfigurasi
```bash
cp .env.example .env
php artisan key:generate
php artisan migrate --force
php artisan storage:link
```

### 4. Permissions
```bash
sudo chown -R www-data:www-data /var/www/danantara
sudo chmod -R 755 /var/www/danantara
sudo chmod -R 775 /var/www/danantara/storage
sudo chmod -R 775 /var/www/danantara/bootstrap/cache
```

### 5. Nginx Configuration
Buat file `/etc/nginx/sites-available/danantara`:
```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /var/www/danantara/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Enable site:
```bash
sudo ln -s /etc/nginx/sites-available/danantara /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

### 6. SSL (Let's Encrypt)
```bash
sudo apt install certbot python3-certbot-nginx
sudo certbot --nginx -d your-domain.com
```

## 📊 Performance Optimization

### Production Build
```powershell
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Database Optimization
```powershell
php artisan optimize
```

## 🧪 Testing
```powershell
php artisan test
```

## 📞 Support & Kontak

- **Email**: info@danantara.id
- **GitHub**: [Repository URL]
- **Documentation**: [Docs URL]

## 📄 License

This project is licensed under the MIT License.

## 👥 Contributors

- Development Team
- Design Team
- Content Team

---

**Dibuat dengan ❤️ untuk transparansi investasi Indonesia**
