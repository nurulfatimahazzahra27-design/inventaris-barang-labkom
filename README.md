# Inventaris Labkom - Pengelolaan Barang Laboratorium Komputer

**Proyek UTS (Milestone 1: Back-End) - Mata Kuliah Pengembangan Web (IT23310)**
Universitas Mega Buana Palopo - Dosen: Abdul Malik, S.Kom., M.Cs.

> Catatan penyusun: bagian bertanda **CEK** atau **ISI** harus disamakan dengan kode asli di repositori sebelum dikumpulkan. Hapus catatan ini setelah semuanya sesuai.

## Teknologi

Laravel, MySQL (XAMPP), Git/GitHub, Postman, Tailwind CSS (Vite).

## Tautan Penting

- Repositori: https://github.com/nurulfatimahazzahra27-design/inventaris-barang-labkom
- Branch utama: `laravel-base` (basis proyek Laravel)
- Tag penilaian UTS: `uts-v1.0`
- Akses dosen: **ISI** (username GitHub dosen sudah ditambahkan sebagai collaborator, atau repositori publik)

## fitur utama:
1. login dan role:admin(kepala lab) dan laboran(petugas)
2. kelola kategori barang:pc, monitor, proyektor,perangkat jaringan dsb
3. kelola lokasi: lab 1, lab 2, gudang lab
4. kelola data barang: kode aset unik, nama kategori, lokasi, kondisi(baik/rusak), tahun pengadaan.
5. mutasi barang: pindah barang antar lokasi, dengan riwayat lokasi asal, tujuan, alasan, dan pencatat nya.
6. laporan kerusakan: laboran lapor barang rusak, admin mengubah status penanganannya.

## Ini alur penggunaan sistem per peran.

--Admin (kepala lab)
1. **Login** dengan akun admin.
2. **Siapkan data master:**
   - Tambah kategori (PC, monitor, proyektor, jaringan).
   - Tambah lokasi (Lab 1, Lab 2, gudang).
1. **Input data barang:** kode aset, nama, kategori, lokasi, kondisi, tahun pengadaan.
2. **Pantau barang:** lihat daftar, cari, dan filter berdasarkan lokasi atau kondisi.
3. **Tangani laporan kerusakan:** buka laporan dari laboran, ubah statusnya (dilaporkan → diperbaiki → selesai), dan ubah kondisi barang kalau perlu.
4. **Cek riwayat mutasi** untuk melihat siapa memindahkan barang apa.
5. **Logout.**

--Laboran
1. **Login** dengan akun laboran.
2. **Cari barang** yang mau dipindahkan.
3. **Catat mutasi:** pilih barang, lokasi tujuan, dan isi alasan. Sistem otomatis memperbarui lokasi barang dan menyimpan lokasi asalnya.
4. **Laporkan kerusakan:** pilih barang, tulis deskripsi kerusakan, lalu kirim.
5. **Lihat data** barang, kategori, dan lokasi (tanpa bisa mengubah data master).
6. **Logout.**

--Contoh satu alur utuh
Monitor `MON-012` rusak di Lab 1:
1. Laboran melapor kerusakan → status "dilaporkan".
2. Admin mengubah status jadi "diperbaiki" dan kondisi barang jadi "rusak".
3. Laboran memindahkan monitor ke gudang → tercatat di riwayat mutasi.
4. Selesai diperbaiki → admin mengubah kondisi jadi "baik", laboran memindahkannya kembali ke Lab 1.

--Aturan yang berlaku
- Barang berkondisi "rusak berat" tidak bisa dimutasi.
- Laboran tidak bisa menambah, mengubah, atau menghapus data master (akan ditolak dengan status 403).
- Semua pengguna harus login dulu (kalau belum, ditolak dengan status 401).

Alur seperti ini dipakai saat demo UTS, dan nanti di UAS jadi bagian "panduan pengguna". Mau aku lanjutkan ke **migration**-nya?

![ERD Inventaris Labkom](docs/ERD.png)

## 4.1 Persyaratan Minimum UTS

### 1. Analisis dan ERD

- **Masalah:** Pengelolaan barang laboratorium masih manual, sulit melacak mutasi lokasi dan laporan kerusakan.
- **Aktor:**
    - Kepala Lab (`admin`): mengelola semua data, mutasi, dan persetujuan kerusakan.
    - Petugas Lab (`laboran`): melihat barang dan melaporkan kerusakan.
- **Kebutuhan fungsional:** CRUD Kategori, Lokasi, Barang, Mutasi; laporan kerusakan; login dengan role.
- **ERD:** lihat `docs/ERD.png` (**ISI**: tambahkan file ERD ke repositori).
- **Tabel bisnis (minimal 5, tabel bawaan seperti `cache` dan `jobs` tidak dihitung):**
    - `users` (id, nama, username, password, role)
    - `kategoris` (id, nama, deskripsi)
    - `lokasis` (id, nama, deskripsi)
    - `barangs` (id, kode_aset UNIQUE, nama_barang, kategori_id FK, lokasi_id FK, kondisi, tahun_perolehan)
    - `mutasis` (id, barang_id FK, lokasi_asal FK, lokasi_tujuan FK, alasan, pencatat_id FK)
    - **CEK:** tabel kerusakan dan tabel lain (misalnya peminjaman, pivot `barang_user`) sesuai folder `database/migrations`.

### 2. Migration, Seeder, ORM

- Semua tabel aplikasi dibuat lewat migration di `database/migrations/`.
- Data uji tersedia lewat seeder di `database/seeders/` (akun admin dan laboran, kategori, lokasi, barang contoh). **CEK:** samakan isi seeder.
- Foreign key: `kategori_id`, `lokasi_id`, `barang_id`, dan seterusnya. **CEK:** aturan `onDelete`.
- Reproduksibilitas: seluruh struktur dan data dapat dibangun ulang dengan `php artisan migrate:fresh --seed`.

### 3. Relasi Basis Data (Eloquent)

- **One-to-Many:** Kategori 1-N Barang, Lokasi 1-N Barang, Barang 1-N Mutasi.
- Di Model: `Barang belongsTo Kategori` dan `Lokasi`; `Kategori hasMany Barang`; `Lokasi hasMany Barang`.
- **CEK:** tambahkan relasi one-to-one atau many-to-many bila memang diterapkan, dan jelaskan di ERD.

### 4. MVC dan CRUD

- **Routing:** `routes/web.php` (halaman web), `routes/api.php` (API), `routes/auth.php` (autentikasi).
- **Controller dan Model:** di `app/Http/Controllers` dan `app/Models`.
- **View:** Blade di `resources/views` (barang, kategori, lokasi, mutasi, peminjaman).
- **Middleware:** pembatasan akses berdasarkan role. **CEK:** nama middleware.
- **CRUD lengkap (minimal 3 entitas):** Kategori, Lokasi, Barang.
- **Aturan bisnis (selain CRUD sederhana):**
    1. Mutasi: memindahkan barang antar lokasi, mencatat riwayat di tabel mutasi, dan memperbarui `lokasi_id` barang.
    2. Kerusakan: melaporkan kerusakan dan otomatis mengubah kondisi barang menjadi "Rusak". **CEK**

### 5. Validasi dan Error

- Validasi memakai Form Request atau `$request->validate()`: `kode_aset` wajib dan unik, `nama_barang` wajib, `kategori_id` dan `lokasi_id` harus ada di tabel terkait. **CEK**
- Input tidak valid ditolak dengan pesan informatif. Respons API: `422` validasi gagal, `404` data tidak ditemukan, `403` akses ditolak.

### 6. Autentikasi dan RBAC

- Login dan logout berbasis sesi Laravel; password di-hash (`Hash` / bcrypt).
- Perlindungan CSRF lewat `@csrf` pada form.
- **2 role:**
    - `admin` (Kepala Lab): akses penuh ke kategori, lokasi, barang, mutasi, dan persetujuan kerusakan.
    - `laboran` (Petugas Lab): melihat barang dan melapor kerusakan.
- Pembatasan akses dicek di sisi server (middleware/policy), bukan hanya di tampilan.
- Token API (misalnya Sanctum) merupakan pengembangan setelah UTS sesuai panduan.

### 7. RESTful API (minimal 10 kombinasi method dan endpoint, JSON)

Base URL lokal: `http://127.0.0.1:8000/api`

> **CEK:** ganti tabel ini dengan hasil `php artisan route:list --path=api`, lalu pastikan setiap endpoint sudah diuji di Postman.

| No | Method | Endpoint | Status | Keterangan |
| --- | --- | --- | --- | --- |
| 1 | GET | /api/kategoris | 200 | Daftar kategori |
| 2 | POST | /api/kategoris | 201, 422 | Tambah kategori / validasi gagal |
| 3 | GET | /api/barangs | 200 | Daftar barang beserta kategori dan lokasi |
| 4 | GET | /api/barangs/{id} | 200, 404 | Detail barang / tidak ditemukan |
| 5 | POST | /api/barangs | 201, 422 | Tambah barang |
| 6 | PUT | /api/barangs/{id} | 200, 404, 422 | Ubah barang |
| 7 | DELETE | /api/barangs/{id} | 204, 404 | Hapus barang |
| 8 | POST | /api/login | 200, 401 | Login sukses / gagal |
| 9 | GET | /api/mutasis | 200, 403 | Riwayat mutasi, hanya role yang berhak |
| 10 | POST | /api/mutasis | 201, 403, 422 | Catat mutasi barang |

Semua respons berformat JSON dengan status code yang sesuai.

### 8. Pengujian dan Git

- **Postman Collection:** `Postman_collection.json` (di root repositori) berisi skenario sukses, validasi gagal (422), data tidak ditemukan (404), dan akses ditolak (403/401).
- **Riwayat kontribusi:** commit bermakna per anggota di branch fitur (lihat Logbook).
- **README:** file ini.

---

## 4.2 Skenario Demonstrasi

1. **Migration dan seeder:** jalankan `php artisan migrate:fresh --seed`, lalu tampilkan tabel di phpMyAdmin.
2. **Login dan role:** masuk sebagai `admin` dan `laboran`, tunjukkan perbedaan menu.
3. **CRUD:** tambah kategori, lokasi, dan barang baru.
4. **Proses bisnis:** mutasi barang dari satu lokasi ke lokasi lain (lokasi barang berubah dan riwayat tercatat); lapor kerusakan (kondisi barang berubah).
5. **Relasi data:** tampilkan barang beserta nama kategori dan lokasinya.
6. **Respons API:** tunjukkan respons sukses (200/201) dan gagal (401/403/404/422) di Postman.

## Cara Menjalankan (Setup)

Prasyarat: PHP, Composer, Node.js, XAMPP (Apache dan MySQL).

```bash
git clone https://github.com/nurulfatimahazzahra27-design/inventaris-barang-labkom.git
cd inventaris-barang-labkom
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
```

1. Nyalakan **Apache** dan **MySQL** di XAMPP.
2. Buka `http://localhost/phpmyadmin`, buat database `inventaris_labkom`.
3. Di file `.env`, pastikan:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventaris_labkom
DB_USERNAME=root
DB_PASSWORD=
```

4. Bangun database dan isi data uji, lalu jalankan aplikasi:

```bash
php artisan migrate --seed
php artisan serve
```

5. Buka `http://127.0.0.1:8000`.

**Akun uji (dummy):**

| Role | Username | Password |
| --- | --- | --- |
| Kepala Lab (admin) | **ISI** | **ISI** |
| Petugas Lab (laboran) | **ISI** | **ISI** |

File `.env`, token, dan password asli tidak boleh masuk Git. Hanya `.env.example` yang diunggah.

## Alur Kolaborasi Git

- Satu repositori per kelompok; branch utama `laravel-base` dijaga stabil.
- Tiap anggota bekerja di branch fitur, misalnya `feat/database-klp6`, memakai akun GitHub sendiri.
- Commit memakai pesan bermakna, misalnya `feat(db): tambah kode unik lokasi`.
- Penandaan rilis UTS:

```bash
git tag uts-v1.0
git push origin uts-v1.0
```

## Logbook Kontribusi

| Tanggal | Anggota | Tugas / hasil | Bukti commit/PR/issue | Status |
| --- | --- | --- | --- | --- |
| 27 Nov 2026 | Nurul | Migration tabel lokasis, kategoris, barangs | **ISI** (tautan commit) | Selesai |
| 12 Des 2026 | Nurul | Push basis proyek Laravel ke branch `laravel-base` | **ISI** (tautan commit) | Selesai |
| **ISI** | Reskia | **ISI** | **ISI** | **ISI** |
| **ISI** | Amelia (eel) | **ISI** | **ISI** | **ISI** |
| **ISI** | Difa | **ISI** | **ISI** | **ISI** |
| **ISI** | Kayla | **ISI** | **ISI** | **ISI** |


Setiap anggota wajib memahami, menguji, dan bertanggung jawab atas kode yang diserahkan.

## Checklist Kesiapan UTS

- [ ] Topik, ERD, dan fitur disetujui; 5 tabel bisnis terkait; migration dan seeder berjalan.
- [ ] CRUD 3 entitas, logika bisnis, relasi ORM, validasi, autentikasi, dan 2 role berfungsi.
- [ ] Minimal 10 endpoint; JSON, status code, dan pengujian Postman terverifikasi.
- [ ] README, ERD, Postman Collection, logbook, bukti kontribusi, dan tag `uts-v1.0` tersedia.
- [ ] Semua anggota siap menjelaskan dan memodifikasi kode secara mandiri.

## Pengumpulan (LMS Edlink)

Satu pengumpulan per kelompok berisi identitas anggota, judul, tautan repositori dan tag/commit yang dinilai, serta tautan dokumen. Format nama: `PW_Kelas_KelompokXX_UTS`. **ISI:** kelas dan nomor kelompok. Tanggal pengumpulan mengikuti pengumuman dosen di LMS.

---

Dibuat untuk memenuhi Proyek UTS Pengembangan Web - Universitas Mega Buana Palopo.

