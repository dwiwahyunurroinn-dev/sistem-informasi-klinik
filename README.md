# Sistem Informasi Klinik

Aplikasi web Laravel untuk manajemen klinik: pasien, dokter, poli, pendaftaran/antrean, dashboard, laporan, dan REST API.

## Fitur Utama
- Authentication & role (admin, doctor, registration)
- CRUD Pasien, Dokter, Poli
- Pendaftaran & antrean (queue) berbasis transaksi
- Dashboard & laporan
- REST API Doctors
- Upload foto pasien

## Teknologi
- PHP 8.2+, Laravel 11
- MySQL / SQLite (testing)
- Tailwind CSS + Vite
- PHPUnit

## Instalasi
1. git clone https://github.com/dwiwahyunurroinn-dev/sistem-informasi-klinik.git
2. cd sistem-informasi-klinik
3. composer install
4. cp .env.example .env
5. php artisan key:generate
6. Konfigurasi DB di .env
7. php artisan migrate --seed
8. php artisan storage:link
9. npm install && npm run build
10. php artisan serve

## Akun Demo
- Admin: admin@klinik.test / password
- Doctor: doctor@klinik.test / password
- Registration: registration@klinik.test / password

## Endpoint API Utama
- GET /api/doctors
- POST /api/doctors
- GET /api/doctors/{id}
- PUT /api/doctors/{id}
- DELETE /api/doctors/{id}

## Testing
php artisan test
Hasil: 26 passed (61 assertions).

## Versi
- Release: v1.0-final
- Tag: v1.0.0-rc1, v1.0-final
