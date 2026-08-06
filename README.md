# 🏫 D-OSIS — Digital Organization Information System

Sistem Informasi OSIS (Organisasi Siswa Intra Sekolah) berbasis **PHP Native (tanpa framework)** dengan arsitektur sederhana (MVC). Dibuat agar mudah dipasang di **XAMPP**, **Laragon**, maupun di **hosting gratis InfinityFree**.

---

## 📋 Daftar Isi

1. [Fitur](#fitur)
2. [Struktur Proyek](#struktur-proyek)
3. [Kebutuhan Sistem](#kebutuhan-sistem)
4. [Cara Pasang di Laragon (Rekomendasi)](#cara-pasang-di-laragon)
5. [Cara Pasang di XAMPP](#cara-pasang-di-xampp)
6. [Akun Login Bawaan](#akun-login-bawaan)
7. [Cara Hosting di InfinityFree (Gratis)](#cara-hosting-di-infinityfree)
8. [Perbedaan 3 Lingkungan](#perbedaan-3-lingkungan)
9. [Troubleshooting](#troubleshooting)
10. [Keamanan](#keamanan)

---

## ✨ Fitur

| Modul | Keterangan |
|---|---|
| **Dashboard** | Statistik anggota, program kerja, keuangan, agenda terdekat, grafik rekap keuangan |
| **Data Anggota** | CRUD anggota OSIS, upload foto, filter periode |
| **Struktur Organisasi** | Input pengurus & tampilan bagan organisasi |
| **Program Kerja** | CRUD program kerja + progress & status |
| **Agenda** | CRUD agenda + tampilan kalender |
| **Keuangan** | Pemasukan/pengeluaran, saldo, laporan bulanan, export PDF/Excel |
| **Inventaris** | CRUD barang inventaris |
| **Surat Menyurat** | Surat masuk/keluar, **auto nomor surat** sesuai format, upload PDF |
| **Proposal & LPJ** | CRUD dokumen, status Draft/Disetujui/Revisi, unduh |
| **Dokumentasi** | Galeri foto + embed video (YouTube/Drive/Vimeo) |
| **Pengumuman** | CRUD pengumuman + lampiran |
| **Arsip** | SK, AD/ART, Sertifikat, Dokumen Penting |
| **Pengguna** | Manajemen akun (administrator, pembina, pengurus) |
| **Pengaturan** | Profil sekolah, periode, format surat, backup database |
| **Laporan** | Anggota, program, keuangan, inventaris (PDF & Excel) |
| **Pencarian Global** | Pencarian di semua modul sekaligus |
| **Hak Akses** | Administrator (semua), Pembina (baca), Pengurus (edit modulnya) |

---

## 🗂️ Struktur Proyek

```
D-OSIS/
├── index.php                 # Front controller (entry point)
├── .htaccess                 # Rewrite URL (hilangkan index.php)
├── config/
│   ├── config.php            # Konstanta aplikasi, base_url otomatis
│   └── database.php          # ⚙️ KONFIGURASI DATABASE (diubah saat deploy)
├── routes/
│   └── web.php               # Daftar route GET/POST
├── controllers/              # Logika tiap modul
├── models/                   # Query database
├── views/                    # Template (per modul + layouts/partials)
├── helpers/                  # Fungsi bantu (auth, upload, export, csrf, dll)
├── middleware/
│   └── AuthMiddleware.php    # Routing + autentikasi
├── assets/                   # CSS, JS, gambar
├── uploads/                  # ⚙️ Folder file upload (wajib writable)
│   ├── surat/  anggota/  arsip/  pengumuman/  dokumentasi/ ...
├── database/
│   └── database.sql          # Struktur + seed (import ke MySQL)
└── README.md
```

---

## ⚙️ Kebutuhan Sistem

| Komponen | Minimal |
|---|---|
| **PHP** | 8.0+ (disarankan 8.2 / 8.3) |
| **MySQL** | 5.7+ / MariaDB 10.x |
| **Web Server** | Apache (XAMPP / Laragon) atau built-in `php -S` |

> Aplikasi ini memakai fitur PHP 8+ (`str_contains`, `str_starts_with`, arrow function `fn`), jadi **tidak bisa** jalan di PHP 7 ke bawah.

---

## 🚀 Cara Pasang di Laragon

Laragon paling mudah karena **otomatis membuat virtual host** (domain `.test`).

### Langkah 1 — Letakkan folder
Salin folder `D-OSIS` ke:
```
C:\laragon\www\D-OSIS
```

### Langkah 2 — Buat virtual host otomatis
1. Klik kanan ikon **Laragon** di system tray.
2. Pilih **Root** → klik folder **D-OSIS** → pilih **"Create a virtual host"** (atau "Open in Browser").
3. Laragon otomatis menambahkan ke `hosts` + membuat konfigurasi vhost Apache, lalu me-restart Apache.

> 💡 Jika belum otomatis, pastikan di Laragon: **Menu → Laragon → Auto Hostname** aktif.
>
> Atau buat manual:
> - Tambahkan di `C:\Windows\System32\drivers\etc\hosts`:
>   ```
>   127.0.0.1   d-osis.test
>   ```
> - Buat file `C:\laragon\etc\apache2\sites-enabled\auto.d-osis.test.conf`:
>   ```
>   define ROOT "C:/laragon/www/D-OSIS"
>   define SITE "d-osis.test"
>   <VirtualHost *:80>
>       DocumentRoot "${ROOT}"
>       ServerName ${SITE}
>       <Directory "${ROOT}">
>           AllowOverride All
>           Require all granted
>       </Directory>
>   </VirtualHost>
>   ```

### Langkah 3 — Buat database
1. Buka **http://localhost/phpmyadmin** (di Laragon: klik kanan → **Database**).
2. Klik **Import** → pilih `database/database.sql` → **Go**.
   (Atau di menu laragon: klik kanan ikon → **Database** → import SQL.)
3. Database `dosis_db` terbentuk lengkap dengan akun login bawaan.

### Langkah 4 — Cek koneksi database
Pastikan isi `config/database.php` cocok dengan Laragon (default sudah benar):

```php
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'dosis_db');
define('DB_USER', 'root');
define('DB_PASS', ''); // Laragon default: kosong
```

### Langkah 5 — Jalankan
Buka browser:
```
http://d-osis.test
```
Login dengan akun bawaan (lihat [Akun Login](#akun-login-bawaan)).

---

## 🚀 Cara Pasang di XAMPP

### Langkah 1 — Letakkan folder
Salin folder `D-OSIS` ke:
```
C:\xampp\htdocs\D-OSIS
```

### Langkah 2 — Konfigurasi database
Buka **phpMyAdmin** → `http://localhost/phpmyadmin` → **Import** → pilih `database/database.sql` → **Go**.

`config/database.php` default XAMPP (root, password kosong) sudah cocok, tidak perlu diubah.

### Langkah 3 — Jalankan
Karena XAMPP tidak membuat virtual host, akses lewat sub-folder:
```
http://localhost/D-OSIS
```

> ✅ `base_url()` dibuat **otomatis** dari `SCRIPT_NAME`, jadi semua link, asset, dan upload sudah menyesuaikan folder (`/D-OSIS/...`) — tidak perlu ubah konfigurasi apa pun.

---

## 👤 Akun Login Bawaan

| Username | Password | Role | Hak Akses |
|---|---|---|---|
| `admin` | `admin123` | Administrator | Semua fitur, termasuk pengaturan & user |
| `pembina` | `admin123` | Pembina | Melihat semua laporan/data (baca saja) |
| `pengurus` | `admin123` | Pengurus | Mengelola modul (anggota, program, dll) |

> 🔐 **Sangat disarankan** langsung ganti password setelah login pertama (via menu **Profil Saya**).

---

## 🌐 Cara Hosting di InfinityFree

InfinityFree menyediakan hosting **PHP + MySQL gratis** (tanpa iklan paksa, tanpa kartu kredit). Cocok untuk mem-publish aplikasi ini.

### Langkah 1 — Daftar akun
1. Buka **https://www.infinityfree.com** → **Create Account**.
2. Isi email, username (dipakai sebagai prefix database), dan password.
3. Verifikasi email → masuk ke **Client Area**.

### Langkah 2 — Buat database MySQL
1. Di Client Area → **MySQL Databases** → **Create Database**.
2. Catat:
   - **Host** (contoh: `sql123.infinityfree.com`)
   - **Database Name** (contoh: `if0_12345678_dosis`)
   - **Username** (contoh: `if0_12345678`)
   - **Password** (buat sendiri)

### Langkah 3 — Import database
1. Buat akun database (atau gunakan akun utama) dan catat datanya.
2. Buka **phpMyAdmin** dari panel InfinityFree (di bawah menu Databases).
3. Pilih database yang tadi dibuat → tab **Import** → pilih file `database/database.sql` → **Go**.

> ⚠️ InfinityFree memberi nama database dengan prefix akun, contoh `if0_12345678_dosis`. Nama ini **wajib dipakai** di `config/database.php`.

### Langkah 4 — Ubah konfigurasi database
Edit `config/database.php` agar sesuai data dari InfinityFree:

```php
define('DB_HOST', 'sql123.infinityfree.com'); // ganti dengan host MySQL kamu
define('DB_PORT', '3306');
define('DB_NAME', 'if0_12345678_dosis');      // pakai prefix akun
define('DB_USER', 'if0_12345678');            // username database
define('DB_PASS', 'PasswordDB_Kamu');         // password database
define('DB_CHARSET', 'utf8mb4');
```

### Langkah 5 — Upload file website
1. Buka **File Manager** di Client Area (atau gunakan FTP).
2. Masuk ke folder **`htdocs`**.
3. Upload **seluruh isi folder `D-OSIS`** (kecuali `database/database.sql` bila mau, karena DB sudah di-import). Bisa:
   - **File Manager** → Upload zip → Extract (paling mudah).
   - **FTP**: buat akun FTP di panel, upload pakai FileZilla.

> ⚠️ **JANGAN** upload folder `database/` jika tidak ingin database bisa diunduh publik. File `.sql` sudah diblokir oleh `.htaccess`, tapi lebih aman dihapus.

### Langkah 6 — Pastikan folder `uploads` writable
1. Di File Manager, klik kanan folder **`uploads`** (dan semua subfolder di dalamnya).
2. Pilih **Permissions** → set ke **755** (atau 775/777 jika upload gagal).

### Langkah 7 — Pilih versi PHP
1. Di panel → **Tools → PHP Settings** (atau **Addon Domains → manage → PHP version**).
2. Pilih versi **PHP 8.2** atau **8.3** (aplikasi butuh PHP 8+).

### Langkah 8 — Akses website
Buka domain gratismu (contoh: `https://d-osis.infinityfreeapp.com`) → login dengan akun bawaan.

---

## 🔄 Perbedaan 3 Lingkungan

| Aspek | Laragon | XAMPP | InfinityFree |
|---|---|---|---|
| URL | `http://d-osis.test` | `http://localhost/D-OSIS` | `https://domain.infinityfreeapp.com` |
| Virtual host | Otomatis | Tidak ada (sub-folder) | Otomatis (domain) |
| Database host | `127.0.0.1` | `127.0.0.1` | `sqlXXX.infinityfree.com` |
| DB user | `root` | `root` | `if0_xxx` |
| DB password | (kosong) | (kosong) | Diisi saat buat DB |
| PHP | 8.x | 8.x | Pilih 8.2/8.3 di panel |
| Uploads | Writable (Windows) | Writable (Windows) | Set izin 755 |

Yang **hanya perlu diubah antar lingkungan** hanyalah **`config/database.php`** — sisanya otomatis.

---

## 🔧 Troubleshooting

### 1. Halaman 404 "Halaman tidak ditemukan" setelah klik menu
- Pastikan `.htaccess` ikut terupload (pada hosting).
- Pastikan server punya `mod_rewrite` aktif (Apache default).

### 2. Upload file gagal / tidak muncul
- Cek folder `uploads` dan subfoldernya writable (755/775).
- File dibatasi 2 MB dan jenis tertentu (jpg/png/pdf/dll) — cek notifikasi error.

### 3. "Token keamanan tidak valid"
- Refresh halaman lalu submit ulang (token CSRF kedaluwarsa).

### 4. HTTPS tidak bisa dibuka di Laragon
- Sertifikat self-signed Laragon (`C:\laragon\etc\ssl\laragon.crt`) belum ditrust browser.
- Solusi: install sertifikat ke *Trusted Root Certification Authorities*, atau cukup pakai `http://`.

### 5. Login gagal meski password benar
- Pastikan tabel `users` terisi dari `database.sql` (seed bawaan).
- Pastikan kolom `status` = `Aktif`.

### 6. Tanggal/jam salah
- Di `config/config.php` timezone sudah `Asia/Jakarta`. Pastikan server hosting juga mendukungnya (InfinityFree default UTC — data tetap tersimpan benar, hanya tampilan menyesuaikan).

---

## 🔒 Keamanan

- ✅ **CSRF protection** di semua form (`csrf_field()`).
- ✅ **Password hashed** dengan `password_hash` (bcrypt).
- ✅ **Sanitasi output** (`e()`) anti XSS.
- ✅ **Prepared statements** anti SQL injection.
- ✅ File `.sql` / `.env` / `.log` diblokir via `.htaccess`.
- ✅ Folder `uploads/` menolak eksekusi file PHP.

> ⚠️ **Sebelum go-live di hosting:**
> 1. Ganti password akun `admin` bawaan.
> 2. Edit `config/config.php` → `ini_set('display_errors', '0')` agar error tidak tampil ke publik.
> 3. Hapus file `database/database.sql` dari server.

---

## 📦 Backup

Backup tersedia lewat menu **Pengaturan → Backup Database** yang menghasilkan file SQL untuk diunduh. Simpan rutin sebagai cadangan.

---
## Dukung Pengembang

Proyek ini dikembangkan secara mandiri. Jika aplikasi ini bermanfaat dan kamu ingin mendukung pengembangannya, kamu bisa berdonasi melalui:

🔗 **https://saweria.co/dimasnugroho888**

Dukungan kamu sangat berarti untuk pengembangan dan perbaikan fitur ke depannya. Terima kasih!

© 2026 D-OSIS — Digital Organization Information System. 
