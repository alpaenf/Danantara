# Setup Script untuk Danantara Indonesia
# Jalankan script ini di PowerShell dengan: .\setup.ps1

Write-Host "==================================" -ForegroundColor Cyan
Write-Host "Danantara Indonesia - Setup Script" -ForegroundColor Cyan
Write-Host "==================================" -ForegroundColor Cyan
Write-Host ""

# Check if running in correct directory
if (!(Test-Path "composer.json")) {
    Write-Host "Error: File composer.json tidak ditemukan!" -ForegroundColor Red
    Write-Host "Pastikan Anda menjalankan script ini di folder root proyek." -ForegroundColor Red
    exit 1
}

# Step 1: Install PHP Dependencies
Write-Host "Step 1: Installing PHP dependencies..." -ForegroundColor Yellow
composer install
if ($LASTEXITCODE -ne 0) {
    Write-Host "Error: Composer install gagal!" -ForegroundColor Red
    exit 1
}

# Step 2: Install Node Dependencies
Write-Host "`nStep 2: Installing Node dependencies..." -ForegroundColor Yellow
npm install
if ($LASTEXITCODE -ne 0) {
    Write-Host "Error: NPM install gagal!" -ForegroundColor Red
    exit 1
}

# Step 3: Copy .env file
Write-Host "`nStep 3: Creating .env file..." -ForegroundColor Yellow
if (!(Test-Path ".env")) {
    Copy-Item ".env.example" ".env"
    Write-Host ".env file created successfully!" -ForegroundColor Green
} else {
    Write-Host ".env file already exists, skipping..." -ForegroundColor Yellow
}

# Step 4: Generate Application Key
Write-Host "`nStep 4: Generating application key..." -ForegroundColor Yellow
php artisan key:generate

# Step 5: Database Setup
Write-Host "`nStep 5: Database Setup" -ForegroundColor Yellow
Write-Host "Pastikan database MySQL sudah dibuat dengan nama: danantara_db" -ForegroundColor Cyan
$continue = Read-Host "Sudah membuat database? (Y/N)"
if ($continue -eq "Y" -or $continue -eq "y") {
    Write-Host "Running migrations..." -ForegroundColor Yellow
    php artisan migrate
    
    $seed = Read-Host "Ingin menambahkan data contoh? (Y/N)"
    if ($seed -eq "Y" -or $seed -eq "y") {
        php artisan db:seed
        Write-Host "Data contoh berhasil ditambahkan!" -ForegroundColor Green
    }
} else {
    Write-Host "Silakan buat database terlebih dahulu, lalu jalankan:" -ForegroundColor Yellow
    Write-Host "  php artisan migrate" -ForegroundColor Cyan
}

# Step 6: Storage Link
Write-Host "`nStep 6: Creating storage link..." -ForegroundColor Yellow
php artisan storage:link

# Step 7: Create Admin User
Write-Host "`nStep 7: Create Filament Admin User" -ForegroundColor Yellow
$createAdmin = Read-Host "Ingin membuat admin user sekarang? (Y/N)"
if ($createAdmin -eq "Y" -or $createAdmin -eq "y") {
    php artisan make:filament-user
}

Write-Host "`n==================================" -ForegroundColor Green
Write-Host "Setup selesai!" -ForegroundColor Green
Write-Host "==================================" -ForegroundColor Green
Write-Host ""
Write-Host "Untuk menjalankan aplikasi:" -ForegroundColor Cyan
Write-Host "  1. Terminal 1: php artisan serve" -ForegroundColor White
Write-Host "  2. Terminal 2: npm run dev" -ForegroundColor White
Write-Host ""
Write-Host "Akses aplikasi:" -ForegroundColor Cyan
Write-Host "  - Frontend: http://localhost:8000" -ForegroundColor White
Write-Host "  - Admin: http://localhost:8000/admin" -ForegroundColor White
Write-Host "  - API: http://localhost:8000/api/v1" -ForegroundColor White
Write-Host ""
