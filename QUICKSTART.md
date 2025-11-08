# Quick Start Guide - Danantara Indonesia

## Instalasi Cepat (Windows - Laragon)

### 1. Clone Project
```powershell
cd C:\laragon\www
# Clone atau copy folder danantara ke sini
```

### 2. Jalankan Setup Script
```powershell
cd danantara
.\setup.ps1
```

Script akan otomatis:
- Install dependencies PHP (Composer)
- Install dependencies Node.js (NPM)
- Membuat file .env
- Generate application key
- Setup database (jika sudah dibuat)
- Membuat storage link
- Membuat admin user

### 3. Buat Database Manual
Buka MySQL di Laragon atau via command:
```sql
CREATE DATABASE danantara_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 4. Jalankan Aplikasi

**Terminal 1 - Backend:**
```powershell
php artisan serve
```

**Terminal 2 - Frontend:**
```powershell
npm run dev
```

### 5. Akses Aplikasi
- **Frontend Publik**: http://localhost:8000
- **Admin Panel**: http://localhost:8000/admin
- **API Endpoint**: http://localhost:8000/api/v1

## Default Admin Credentials
Setelah menjalankan setup script, gunakan email dan password yang Anda buat.

## Troubleshooting

### Error: Port 8000 sudah digunakan
```powershell
php artisan serve --port=8001
```

### Error: NPM dependencies
```powershell
rm -r node_modules
npm install
```

### Error: Composer dependencies
```powershell
composer install --ignore-platform-reqs
```

### Error: Permission denied (storage/cache)
```powershell
# Windows biasanya tidak ada masalah permission
# Pastikan folder storage dan bootstrap/cache bisa diwrite
```

## Tambah Data Contoh
```powershell
php artisan db:seed
```

## Reset Database (Hati-hati!)
```powershell
php artisan migrate:fresh --seed
```

## Build untuk Production
```powershell
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## Bantuan
Jika ada masalah, cek:
1. PHP version >= 8.2: `php -v`
2. Composer installed: `composer -V`
3. Node.js installed: `node -v`
4. MySQL running di Laragon
5. File .env sudah dikonfigurasi dengan benar

## Features Testing Checklist
- [ ] Dashboard menampilkan statistik
- [ ] Daftar proyek bisa difilter
- [ ] Detail proyek menampilkan info lengkap
- [ ] Peta interaktif menampilkan marker
- [ ] Berita bisa diakses dan dibaca
- [ ] Laporan bisa diunduh (PDF)
- [ ] Admin panel bisa login
- [ ] CRUD Projects di admin
- [ ] CRUD News di admin
- [ ] CRUD Reports di admin
- [ ] Upload gambar berfungsi

Selamat mencoba! 🚀
