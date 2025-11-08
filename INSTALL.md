# 🚀 INSTRUKSI INSTALASI DANANTARA INDONESIA

## ✨ Selamat! Proyek Sudah Siap

Semua file sudah dibuat dengan lengkap. Sekarang ikuti langkah-langkah berikut:

## 📋 Langkah Instalasi

### 1️⃣ Buka Terminal PowerShell di Folder Proyek
```powershell
cd C:\laragon\www\danantara
```

### 2️⃣ Install Dependencies PHP
```powershell
composer install
```
**Catatan:** Proses ini akan download semua package Laravel, Filament, dll. Tunggu sampai selesai.

### 3️⃣ Install Dependencies JavaScript
```powershell
npm install
```
**Catatan:** Proses ini akan download Vue.js, Tailwind, Chart.js, Leaflet, dll.

### 4️⃣ Copy File Environment
```powershell
Copy-Item .env.example .env
```

### 5️⃣ Generate Application Key
```powershell
php artisan key:generate
```

### 6️⃣ Buat Database
Buka **HeidiSQL** atau **phpMyAdmin** di Laragon, lalu jalankan:
```sql
CREATE DATABASE danantara_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Atau via command line:
```powershell
mysql -u root -e "CREATE DATABASE danantara_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### 7️⃣ Edit File .env
Buka file `.env` dan pastikan konfigurasi database benar:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=danantara_db
DB_USERNAME=root
DB_PASSWORD=
```

### 8️⃣ Jalankan Migrasi Database
```powershell
php artisan migrate
```
Ketik `yes` jika ditanya konfirmasi.

### 9️⃣ Seed Data Contoh (Opsional tapi Recommended)
```powershell
php artisan db:seed
```

### 🔟 Buat Storage Link
```powershell
php artisan storage:link
```

### 1️⃣1️⃣ Buat Admin User
```powershell
php artisan make:filament-user
```
Masukkan:
- **Name:** Admin
- **Email:** admin@danantara.id  
- **Password:** password (atau password pilihan Anda)

## 🎯 Menjalankan Aplikasi

### Buka 2 Terminal

**Terminal 1 - Backend Laravel:**
```powershell
php artisan serve
```
Output: `Server running on [http://127.0.0.1:8000]`

**Terminal 2 - Frontend Vite:**
```powershell
npm run dev
```
Output: `VITE ready in XXXms`

## 🌐 Akses Aplikasi

Buka browser dan kunjungi:

### Frontend Publik
```
http://localhost:8000
```
Akan menampilkan homepage dengan:
- Dashboard statistik
- Proyek unggulan
- Berita terkini
- Dan lainnya

### Admin Panel
```
http://localhost:8000/admin
```
Login dengan:
- **Email:** admin@danantara.id
- **Password:** password (yang Anda buat tadi)

### API Endpoint (untuk testing)
```
http://localhost:8000/api/v1/dashboard
http://localhost:8000/api/v1/projects
http://localhost:8000/api/v1/news
```

## ✅ Checklist Verifikasi

Pastikan semua ini berfungsi:

- [ ] Homepage loading dengan baik
- [ ] Menu navigasi berfungsi
- [ ] Halaman /proyek menampilkan daftar proyek
- [ ] Halaman /peta-proyek menampilkan peta
- [ ] Halaman /berita menampilkan berita
- [ ] Halaman /laporan menampilkan laporan
- [ ] Admin panel bisa diakses di /admin
- [ ] Bisa login ke admin panel
- [ ] Di admin bisa create/edit/delete Projects
- [ ] Di admin bisa create/edit/delete News
- [ ] Di admin bisa create/edit/delete Reports
- [ ] Upload gambar berfungsi

## 🎨 Kustomisasi (Opsional)

### Ubah Warna Tema
Edit file `tailwind.config.js`:
```javascript
colors: {
  primary: { ... }, // Ubah warna biru
  gold: { ... },    // Ubah warna emas
}
```

### Tambah Data Real
1. Login ke admin panel
2. Masuk ke menu Projects
3. Klik "New Project"
4. Isi semua field
5. Upload gambar
6. Save

Lakukan hal yang sama untuk Partners, News, dan Reports.

## 🐛 Troubleshooting

### Error: "SQLSTATE[HY000] [1045] Access denied"
**Solusi:** Cek username/password MySQL di file `.env`

### Error: "Class 'XXX' not found"
**Solusi:** 
```powershell
composer dump-autoload
```

### Error: "Vite manifest not found"
**Solusi:**
```powershell
npm run build
```

### Error: Port 8000 already in use
**Solusi:**
```powershell
php artisan serve --port=8001
```

### Gambar tidak muncul
**Solusi:**
```powershell
php artisan storage:link
```

### CSS tidak loading
**Solusi:** Pastikan `npm run dev` sedang berjalan

## 📚 Dokumentasi Lengkap

- **README.md** - Dokumentasi lengkap proyek
- **QUICKSTART.md** - Panduan cepat
- **SETUP_COMPLETE.md** - Rangkuman fitur

## 🎉 Selamat!

Website **Danantara Indonesia** sudah siap digunakan!

Fitur yang sudah tersedia:
- ✅ Dashboard publik dengan statistik
- ✅ Portofolio proyek interaktif
- ✅ Peta persebaran proyek
- ✅ Berita & governance
- ✅ Download laporan PDF
- ✅ Admin panel lengkap
- ✅ REST API
- ✅ Responsive design
- ✅ Animasi smooth

## 📞 Bantuan

Jika ada pertanyaan:
1. Baca file README.md
2. Cek file QUICKSTART.md
3. Lihat log error di `storage/logs/laravel.log`

---

**Happy Coding! 🚀**

Built with ❤️ for Indonesia's Investment Transparency
