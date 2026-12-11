# Sistem Inventaris Barang - Labkom
Mata Kuliah: Pengembangan Web - UTS
Universitas Mega Buana Palopo

## Anggota Kelompok
- A. Kayla Candra - IK2511032 - PIC: Barang & Kategori
- Amelia Agestina - IK2511016 - PIC: Peminjaman & Logika Bisnis
- Reskia - IK2511060 - PIC: Auth / Role / API
- Nurul Fatimah Az-zahra - IK2511031 - PIC: Dokumentasi & Testing
- Difa Ridwan - IK2511023 - PIC: Lokasi & UI

## Cara Menjalankan
1. composer install
2. cp .env.example .env
3. php artisan key:generate
4. php artisan migrate --seed
5. php artisan serve

## Akun Uji
- Admin: admin@test.com / password
- Petugas: petugas@test.com / password

## Fitur UTS
- CRUD Kategori, Lokasi, Barang, Peminjaman
- Login + 2 Role (Admin & Petugas)
- Peminjaman & Pengembalian mengubah stok
- RESTful API 10+ endpoint

## ERD
users (1) - (N) peminjaman
kategori (1) - (N) barang
lokasi (1) - (N) barang
barang (1) - (N) peminjaman