# Sistem Informasi Perpustakaan

Aplikasi web berbasis **Laravel** untuk mengelola perpustakaan: data buku dan anggota, peminjaman,
pengembalian dengan hitung denda otomatis, dan laporan peminjaman.

- **Mata kuliah**: Pemrograman Web 2 (22TIF0433) - S1 Teknik Informatika, Universitas Pamulang
- **Dosen pengampu**: Jaka Sutresna, S.Kom., M.Kom.
- **Nama / NIM / Kelas**: _(Pedro Yong, 231011402925, 07TPLP021)_
- **Judul projek**: Sistem Informasi Perpustakaan (judul no. 1)

## Fitur

| Fitur | Admin | Petugas | Anggota |
|---|:---:|:---:|:---:|
| Login, logout, registrasi mandiri (jadi anggota) | ✔ | ✔ | ✔ |
| Dashboard (statistik / ringkasan pinjaman) | ✔ | ✔ | ✔ |
| Katalog & pencarian buku | ✔ | ✔ | ✔ |
| CRUD data buku (stok, rak, kategori) | ✔ | ✔ | - |
| CRUD data anggota (+ akun login) | ✔ | ✔ | - |
| Pencatatan peminjaman (validasi stok, batas pinjam) | ✔ | ✔ | - |
| Pengembalian + denda otomatis | ✔ | ✔ | - |
| Laporan peminjaman (filter, cetak/PDF, ekspor CSV/Excel) | ✔ | ✔ | - |
| Kelola akun petugas | ✔ | - | - |
| Riwayat & denda pinjaman sendiri | - | - | ✔ |

**Aturan bisnis** (bisa diubah di `config/perpustakaan.php`):
- Lama pinjam standar 7 hari, denda Rp 1.000 per hari keterlambatan.
- Maksimal 3 buku pinjaman aktif per anggota.
- Anggota yang punya pinjaman terlambat atau berstatus nonaktif tidak bisa meminjam.
- Stok berkurang saat dipinjam dan bertambah saat dikembalikan.
- Buku/anggota yang sudah punya riwayat peminjaman tidak bisa dihapus.

## Teknologi

PHP 8.4+ (sesuai composer.lock), Laravel 13, MySQL/MariaDB, Blade + Bootstrap 5 (CDN, butuh internet saat dijalankan).

## Instalasi

1. Pastikan PHP, Composer, dan MySQL/MariaDB (mis. XAMPP) sudah terpasang dan MySQL berjalan.
2. Install dependensi:
   ```bash
   composer install
   ```
3. Salin konfigurasi dan buat app key:
   ```bash
   cp .env.example .env        # Windows: copy .env.example .env
   php artisan key:generate
   ```
4. Cek pengaturan database di `.env` (default: database `db_perpustakaan`, user `root`, tanpa password).
5. Siapkan database, **pilih salah satu**:
   - **Lewat migration + seeder** (disarankan):
     ```bash
     php artisan migrate --seed
     ```
     (Laravel akan menawarkan membuat database `db_perpustakaan` bila belum ada. Atau buat dulu lewat phpMyAdmin.)
   - **Lewat file SQL**: import `db_perpustakaan.sql` lewat phpMyAdmin.
6. Jalankan:
   ```bash
   php artisan serve
   ```
   lalu buka http://127.0.0.1:8000

## Akun contoh

Semua akun memakai password **`password`**.

| Role | Email |
|---|---|
| Admin | admin@perpus.test |
| Petugas | petugas@perpus.test |
| Anggota | andi@perpus.test (juga budi@, citra@, deni@, eka@ perpus.test) |

## Keamanan

- Password di-hash (bcrypt), proteksi CSRF pada semua form, query lewat Eloquent (anti SQL injection),
  output Blade ter-escape otomatis (anti XSS), validasi input server-side.
- Hak akses per role lewat middleware `role` (`app/Http/Middleware/RoleMiddleware.php`).
- Session di-regenerate saat login/logout, login dibatasi (throttle) 10x per menit.
- Halaman error kustom 403, 404, 419, 429, 500.

## Struktur singkat

```
app/Models            User, Anggota, Buku, Peminjaman
app/Http/Controllers  Auth, Dashboard, Buku, Anggota, Petugas, Peminjaman, Laporan
app/Http/Middleware   RoleMiddleware
database/migrations   struktur tabel     database/seeders  data contoh
resources/views       tampilan Blade     routes/web.php    daftar route
```

## Catatan penggunaan AI / referensi

_(Isi sesuai ketentuan tugas: sebutkan bila memakai AI atau tutorial. Kerangka awal projek ini dibantu
Claude (Anthropic), lalu dipelajari dan disesuaikan oleh penyusun.)_
