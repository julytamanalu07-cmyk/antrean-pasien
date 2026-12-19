# Sistem Informasi Antrean Pasien

Aplikasi web antrean pasien berbasis Laravel 10 (PHP 8.1, MySQL).

## Fitur
- Halaman publik: beranda, jadwal dokter, cek status antrean via NIK
- Login admin/petugas
- CRUD dokter, pasien, jadwal
- Pengambilan nomor antrean otomatis (cek kuota dan duplikat)
- Kelola status antrean (panggil, selesai, batal)
- Laporan antrean dengan filter dan cetak PDF

## Instalasi
1. `composer install`
2. `copy .env.example .env`
3. `php artisan key:generate`
4. Buat database `antrean_pasien`, lalu sesuaikan `DB_DATABASE` di `.env`
5. `php artisan migrate`
6. `php artisan db:seed --class=AdminSeeder`
7. `php artisan db:seed --class=DemoSeeder`
8. `php artisan serve`

## Akun
- Admin: `admin@klinik.test` / `password123`
- Petugas: `petugas@klinik.test` / `password123`