# CopyKuy - Website Fotocopy (Modul Pengambilan Hasil Cetak)

Tugas Ujian Akhir Semester (UAS) Mata Kuliah **Pemrograman Web**
Program Studi **D4 Manajemen Informatika** — Fakultas Vokasi, Universitas Negeri Surabaya (2026)

## Anggota Kelompok A01 (Kelas 2025A)

1. **Hilda Rizka Amrillah** (25091397006) Arsitektur OOP, Database, Autentikasi, Modul Pengambilan, Estimasi Waktu, Dashboard, & Riwayat
2. **Muhammad Wira Pratama**  (25091397005) filter dan simulasi antrean, form pembayaran tunai
3. **Mochammad Zacky Firmansyah**  (25091397020) kalkulator biaya cetak, form pemesanan cetak

## Teknologi yang Digunakan

- **Frontend:** HTML5, CSS3, JavaScript (ES6), jQuery (Ajax)
- **Backend:** PHP Native berbasis Object-Oriented Programming (OOP) dengan **Composer PSR-4** (`CopyKuy\`) tanpa framework PHP
- **Database:** MySQL / MariaDB (`database/copykuy.sql`)

## Fitur Utama

- **Login petugas** (admin/kasir) dengan `password_hash`, sesi aman, dan proteksi CSRF.
- **Dashboard:** statistik dan daftar pesanan berstatus Selesai yang belum diambil.
- **Estimasi waktu:** `menit = ceil((antrean + halaman pesanan) / kecepatan)`; antrean dapat diisi otomatis dari database.
- **Pengambilan:** validasi di klien dan server. Pesanan hanya bisa diambil jika **Selesai + Lunas + belum pernah diambil** (transaksi `FOR UPDATE`, kolom `id_pesanan` bersifat `UNIQUE`).
- **Riwayat** pengambilan dengan fitur pencarian.

## Struktur Proyek

| Path | Fungsi |
|---|---|
| `index.php` | Layout utama (wajib login), menu dimuat via Ajax |
| `login.php`, `logout.php` | Autentikasi petugas |
| `pages/*.php` | Konten halaman: dashboard, estimasi, pengambilan, riwayat |
| `api/*.php` | Endpoint JSON |
| `src/*.php` | Class PHP: `Database`, `Auth`, `Validator`, `Estimator`, `PesananRepository`, `PengambilanService` |
| `database/copykuy.sql` | Skema + data awal MySQL |
| `js/app.js`, `css/style.css` | Logika klien dan gaya |

## Cara Instalasi Lokal

1. Clone repositori ini ke folder `htdocs/` (XAMPP) atau `www/` (Laragon).
2. Jalankan `composer install` (atau `composer dump-autoload`) pada terminal di dalam folder proyek.
3. Import file `database/copykuy.sql` melalui phpMyAdmin (database `copykuy` akan dibuat otomatis).
4. Sesuaikan kredensial database pada `config/config.php` atau buat `config/local.php` jika diperlukan.
5. Akses aplikasi melalui browser di `http://localhost/copykuy/`.

## Akun & Data Uji

- Login: `admin / admin123` atau `kasir / kasir123`
- ID pesanan uji: `CK-0001`, `CK-0002` (valid), `CK-0003` (belum lunas), `CK-0004` (masih diproses), `CK-0005` (sudah diambil)
