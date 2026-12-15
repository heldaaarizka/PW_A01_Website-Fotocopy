# CopyKuy – Modul Pengambilan (UAS Pemrograman Web)

UAS Pemrograman Web – Hilda Rizka Amrillah (25091397006), Kelompok A01, D4 MI 2025.
Topik: **Sistem Website Fotocopy (CopyKuy)**. Modul: **pengambilan hasil cetak**.
Lanjutan dari UTS (HTML/CSS/JS statis) menjadi aplikasi **PHP native + MySQL**, tanpa framework.

## Struktur
| Path | Fungsi |
|---|---|
| `index.php` | Layout utama (wajib login), menu dimuat Ajax (`$.load`) |
| `login.php`, `logout.php` | Autentikasi petugas (`password_hash`, sesi, CSRF) |
| `pages/*.php` | Konten: dashboard, estimasi, pengambilan, riwayat |
| `api/*.php` | Endpoint JSON (dashboard, pesanan, estimasi, pengambilan, riwayat) |
| `src/*.php` | Class PHP (PSR-4 namespace `CopyKuy\`, autoload Composer) |
| `database/copykuy.sql` | Skema + data awal MySQL |
| `js/app.js`, `css/style.css` | Logika klien (jQuery/Ajax) dan gaya |

Class: `Database` (PDO), `Auth`, `Validator`, `Estimator`, `PesananRepository`, `PengambilanService`.

## Fitur
- Login petugas (admin/kasir), sesi aman, proteksi CSRF pada POST.
- **Dashboard**: statistik dan daftar pesanan Selesai yang belum diambil.
- **Estimasi waktu**: `menit = ceil((antrean + halaman pesanan) / kecepatan)`; antrean bisa diisi otomatis dari database.
- **Pengambilan**: validasi di klien dan server. Status dan pembayaran dibaca dari **database** (bukan dari isian), dalam transaksi `FOR UPDATE`; pesanan hanya bisa diambil jika **Selesai + Lunas + belum pernah diambil** (kolom `id_pesanan` di tabel `pengambilan` bersifat `UNIQUE`).
- **Riwayat** pengambilan dengan pencarian.

## Menjalankan
```bash
composer install
mysql -u root -p < database/copykuy.sql     # membuat database copykuy
php -S localhost:8000                       # atau taruh di htdocs XAMPP/Laragon
```
Kredensial DB lewat env `DB_HOST DB_NAME DB_USER DB_PASS` atau file `config/local.php` (return array).

Login: `admin / admin123`, `kasir / kasir123`.
ID uji: `CK-0001`, `CK-0002` (valid), `CK-0003` (belum lunas), `CK-0004` (masih diproses), `CK-0005` (sudah diambil).
