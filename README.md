# Sleepy Panda Admin (P2–P4)

Project ini dibuat mengikuti requirement pada dokumen UAS (mulai dari nomor 2–4, nomor 1 diabaikan).

## Tech Stack
- Laravel 10
- Bootstrap 5 (CDN, tanpa build step)
- Chart.js (CDN)
- Laravel Passport (OAuth2)
- Firebase PHP-JWT (HS256, exp 30 menit)

## Cara Menjalankan (Paling Mudah)

### 1) Install dependensi
Pastikan laptop Anda punya:
- PHP >= 8.1
- Composer
- MySQL/MariaDB (disarankan sesuai dokumen) **atau** SQLite (opsional)

### 2) Setup project
```bash
composer install
cp .env.example .env
php artisan key:generate
```

### 3) Setup database (MySQL sesuai dokumen)
1. Buat database: `sleepypanda`
2. Atur `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sleepypanda
DB_USERNAME=root
DB_PASSWORD=
```

Lalu jalankan:
```bash
php artisan migrate --seed
```

### 4) (Opsional) Setup Passport (OAuth2)
Untuk endpoint Passport agar aktif:
```bash
php artisan passport:install
```

### 5) Jalankan server
```bash
php artisan serve
```

Buka:
- http://127.0.0.1:8000

## Akun Default (Seeder)
- Email: `anthony@gmail.com`
- Password: `admin12345`

## Validasi yang Diimplementasikan (P2)
- Login:
  - username/email & password tidak boleh kosong → `username/password incorrect`
  - username harus format email & tidak boleh domain `@ganteng.com` → `username/password incorrect`
  - password minimal 8 karakter → `username/password incorrect`
  - jika format sudah valid tapi password salah / akun tidak ada → diarahkan ke halaman **Forgot Password**
- Register:
  - tombol **Daftar** nonaktif jika input tidak valid
  - username/email format tidak valid atau domain `@ganteng.com` → `username/password incorrect`
  - password minimal 8 karakter → tombol nonaktif + pesan
- Forgot password:
  - email kosong → `email tidak boleh kosong`
  - email format salah / tidak terdaftar → `Email Anda Salah`
  - mengirim **password (hasil decrypt)** + **OTP** via email (SMTP)

> Default mailer = `log`, jadi email akan masuk ke `storage/logs/laravel.log`.
> Jika ingin benar-benar kirim via SMTP, isi `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, dll di `.env`.

## API (JWT HS256 exp 30 menit)
- POST `/api/jwt/login`  
  Body JSON: `{ "email": "...", "password": "..." }`  
  Response: `{ access_token, expires_in }`
- GET `/api/jwt/me`  
  Header: `Authorization: Bearer <token>`

Contoh:
```bash
curl -X POST http://127.0.0.1:8000/api/jwt/login \
  -H "Content-Type: application/json" \
  -d '{"email":"anthony@gmail.com","password":"admin12345"}'
```

## API (Passport)
- POST `/api/passport/token` (menghasilkan personal access token)
- GET `/api/passport/me` (butuh bearer token passport)

> Pastikan sudah menjalankan `php artisan passport:install`.

## Catatan Keamanan
Sesuai requirement dokumen, password disimpan di kolom `hashed_password` **namun** di project ini disimpan dalam bentuk **encrypted string** agar bisa di-decrypt saat login (dokumen meminta proses decrypt).
