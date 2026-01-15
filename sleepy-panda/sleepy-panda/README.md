# Sleepy Panda - Admin Dashboard

Aplikasi web admin dashboard untuk tracking tidur pengguna, dibangun dengan Laravel dan Bootstrap.

## Fitur

### Authentication
- **Login** dengan validasi:
  - Username dan password tidak boleh kosong
  - Username harus berupa email yang valid (validasi domain)
  - Password harus lebih dari 8 karakter
  - Pesan error: "username/password incorrect"

- **Registrasi** dengan validasi:
  - Username dan password tidak boleh kosong
  - Validasi format email dan domain
  - Password harus lebih dari 8 karakter
  - Tombol tidak aktif jika validasi tidak terpenuhi

- **Forgot Password**:
  - Validasi email tidak boleh kosong (pesan: "email tidak boleh kosong")
  - Validasi email harus valid (pesan: "Email Anda Salah")
  - Pengiriman OTP via SMTP
  - Reset password dengan token

### Dashboard
- Statistik pengguna (Total Users, Active Users, Sleep Records, Avg Sleep Time)
- Chart Daily, Weekly, Monthly Report
- Dark theme modern UI

### User Data
- CRUD pengguna
- Tabel data dengan pagination
- Search dan filter

### Jurnal Tidur
- Daily Report dengan line chart
- Weekly Report dengan bar chart
- Monthly Report dengan bar chart

## Teknologi

- **Backend**: Laravel 10
- **Frontend**: Bootstrap 5, Chart.js
- **Database**: MySQL (sleepypanda)
- **Authentication**: Laravel Passport (OAuth2)
- **JWT**: HS256 dengan token expire 30 menit

## Instalasi

### Prasyarat
- PHP >= 8.1
- Composer
- MySQL
- Node.js & NPM (opsional, untuk asset compilation)

### Langkah Instalasi

1. **Clone atau copy project ke direktori web server**
```bash
cd /path/to/your/webserver
git clone [repository-url] sleepy-panda
cd sleepy-panda
```

2. **Install dependencies**
```bash
composer install
```

3. **Copy file environment**
```bash
cp .env.example .env
```

4. **Generate application key**
```bash
php artisan key:generate
```

5. **Buat database MySQL**
```sql
CREATE DATABASE sleepypanda CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
```

6. **Konfigurasi file .env**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sleepypanda
DB_USERNAME=root
DB_PASSWORD=your_password

# SMTP Configuration untuk Forgot Password
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@sleepypanda.com
MAIL_FROM_NAME="Sleepy Panda"

# JWT Configuration
JWT_SECRET=your-secret-key-min-32-characters
JWT_TTL=30
```

7. **Jalankan migrasi database**
```bash
php artisan migrate
```

8. **Seed database dengan data sample (opsional)**
```bash
php artisan db:seed
```

9. **Install Passport (untuk OAuth2)**
```bash
php artisan passport:install
```

10. **Jalankan server development**
```bash
php artisan serve
```

11. **Akses aplikasi**
```
http://localhost:8000
```

## Login Default

Setelah menjalankan seeder:
- **Email**: admin@sleepypanda.com
- **Password**: password123

## Struktur Database

### Tabel users
```sql
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255),
    `email` VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
    `hashed_password` VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `reset_token` VARCHAR(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `email` (`email`),
    KEY `ide_email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=218 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
```

## Validasi

### Login
1. Username dan password tidak boleh kosong → "username/password incorrect"
2. Email harus valid (contoh @ganteng.com tidak valid) → "username/password incorrect"
3. Password < 8 karakter → "username/password incorrect"
4. Jika lupa password → redirect ke halaman forgot password

### Registrasi
1. Username dan password tidak boleh kosong → tombol daftar tidak aktif
2. Email tidak valid → tombol daftar tidak aktif
3. Password < 8 karakter → tombol daftar tidak aktif

### Forgot Password
1. Email kosong → "email tidak boleh kosong"
2. Email tidak valid/domain tidak benar → "Email Anda Salah"

## JWT Token

- Algorithm: HS256
- Token Expire: 30 menit
- Password disimpan dengan hash di kolom `hashed_password`

## License

MIT License
