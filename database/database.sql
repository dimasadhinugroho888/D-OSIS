-- ============================================================
--  D-OSIS - Digital Organization Information System
--  Database : MySQL
--  Cara pakai: import file ini melalui phpMyAdmin / MySQL CLI
-- ============================================================

CREATE DATABASE IF NOT EXISTS `dosis_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `dosis_db`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `arsip`;
DROP TABLE IF EXISTS `pengumuman`;
DROP TABLE IF EXISTS `dokumentasi_video`;
DROP TABLE IF EXISTS `dokumentasi_foto`;
DROP TABLE IF EXISTS `dokumentasi`;
DROP TABLE IF EXISTS `dokumen`;
DROP TABLE IF EXISTS `surat`;
DROP TABLE IF EXISTS `inventaris`;
DROP TABLE IF EXISTS `keuangan`;
DROP TABLE IF EXISTS `agenda`;
DROP TABLE IF EXISTS `program_kerja`;
DROP TABLE IF EXISTS `anggota`;
DROP TABLE IF EXISTS `periode`;
DROP TABLE IF EXISTS `pengaturan`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;

-- ------------------------------------------------------------
-- Tabel Users (Akun Pengguna)
-- ------------------------------------------------------------
CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `nama` VARCHAR(100) NOT NULL,
  `role` ENUM('administrator','pembina','pengurus') NOT NULL DEFAULT 'pengurus',
  `status` ENUM('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif',
  `last_login` DATETIME DEFAULT NULL,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel Pengaturan (Key-Value)
-- ------------------------------------------------------------
CREATE TABLE `pengaturan` (
  `pengaturan_key` VARCHAR(50) NOT NULL,
  `pengaturan_value` TEXT DEFAULT NULL,
  PRIMARY KEY (`pengaturan_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel Periode Kepengurusan
-- ------------------------------------------------------------
CREATE TABLE `periode` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` VARCHAR(100) NOT NULL,
  `tahun_awal` YEAR NOT NULL,
  `tahun_akhir` YEAR NOT NULL,
  `status` ENUM('Aktif','Nonaktif') NOT NULL DEFAULT 'Nonaktif',
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel Anggota OSIS
-- ------------------------------------------------------------
CREATE TABLE `anggota` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nis` VARCHAR(20) NOT NULL,
  `nama` VARCHAR(100) NOT NULL,
  `jenis_kelamin` ENUM('Laki-laki','Perempuan') NOT NULL,
  `kelas` VARCHAR(20) DEFAULT NULL,
  `jabatan` VARCHAR(50) DEFAULT 'Anggota',
  `divisi` VARCHAR(100) DEFAULT NULL,
  `nomor_hp` VARCHAR(20) DEFAULT NULL,
  `email` VARCHAR(100) DEFAULT NULL,
  `alamat` TEXT DEFAULT NULL,
  `foto` VARCHAR(255) DEFAULT NULL,
  `periode_id` INT UNSIGNED DEFAULT NULL,
  `status` ENUM('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif',
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_nis` (`nis`),
  KEY `fk_anggota_periode` (`periode_id`),
  CONSTRAINT `fk_anggota_periode` FOREIGN KEY (`periode_id`) REFERENCES `periode` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel Program Kerja
-- ------------------------------------------------------------
CREATE TABLE `program_kerja` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_program` VARCHAR(150) NOT NULL,
  `divisi` VARCHAR(100) DEFAULT NULL,
  `penanggung_jawab` VARCHAR(100) DEFAULT NULL,
  `deskripsi` TEXT DEFAULT NULL,
  `target` VARCHAR(255) DEFAULT NULL,
  `tanggal_mulai` DATE DEFAULT NULL,
  `tanggal_selesai` DATE DEFAULT NULL,
  `progress` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `status` ENUM('Perencanaan','Berjalan','Selesai') NOT NULL DEFAULT 'Perencanaan',
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel Agenda
-- ------------------------------------------------------------
CREATE TABLE `agenda` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_agenda` VARCHAR(150) NOT NULL,
  `lokasi` VARCHAR(150) DEFAULT NULL,
  `deskripsi` TEXT DEFAULT NULL,
  `tanggal` DATE NOT NULL,
  `jam` TIME DEFAULT NULL,
  `penanggung_jawab` VARCHAR(100) DEFAULT NULL,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel Keuangan (Pemasukan & Pengeluaran)
-- ------------------------------------------------------------
CREATE TABLE `keuangan` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `jenis` ENUM('pemasukan','pengeluaran') NOT NULL,
  `tanggal` DATE NOT NULL,
  `kategori` VARCHAR(100) NOT NULL,
  `nominal` DECIMAL(15,2) NOT NULL DEFAULT 0,
  `keterangan` TEXT DEFAULT NULL,
  `bukti` VARCHAR(255) DEFAULT NULL,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel Inventaris
-- ------------------------------------------------------------
CREATE TABLE `inventaris` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_barang` VARCHAR(150) NOT NULL,
  `kategori` VARCHAR(100) DEFAULT NULL,
  `jumlah` INT UNSIGNED NOT NULL DEFAULT 1,
  `kondisi` ENUM('Baik','Rusak Ringan','Rusak Berat') NOT NULL DEFAULT 'Baik',
  `lokasi_penyimpanan` VARCHAR(150) DEFAULT NULL,
  `tanggal_pembelian` DATE DEFAULT NULL,
  `foto` VARCHAR(255) DEFAULT NULL,
  `keterangan` TEXT DEFAULT NULL,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel Surat (Masuk & Keluar)
-- ------------------------------------------------------------
CREATE TABLE `surat` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `jenis` ENUM('masuk','keluar') NOT NULL,
  `nomor_surat` VARCHAR(100) NOT NULL,
  `asal_tujuan` VARCHAR(150) DEFAULT NULL,
  `perihal` VARCHAR(200) NOT NULL,
  `tanggal` DATE NOT NULL,
  `file` VARCHAR(255) DEFAULT NULL,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel Dokumen (Proposal & LPJ)
-- ------------------------------------------------------------
CREATE TABLE `dokumen` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_kegiatan` VARCHAR(200) NOT NULL,
  `jenis` ENUM('Proposal','LPJ') NOT NULL,
  `file` VARCHAR(255) DEFAULT NULL,
  `status` ENUM('Draft','Disetujui','Revisi') NOT NULL DEFAULT 'Draft',
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel Dokumentasi Kegiatan
-- ------------------------------------------------------------
CREATE TABLE `dokumentasi` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_kegiatan` VARCHAR(200) NOT NULL,
  `deskripsi` TEXT DEFAULT NULL,
  `tanggal` DATE DEFAULT NULL,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel Foto Dokumentasi
-- ------------------------------------------------------------
CREATE TABLE `dokumentasi_foto` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `dokumentasi_id` INT UNSIGNED NOT NULL,
  `file` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_foto_dokumentasi` (`dokumentasi_id`),
  CONSTRAINT `fk_foto_dokumentasi` FOREIGN KEY (`dokumentasi_id`) REFERENCES `dokumentasi` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel Video Dokumentasi (Link Eksternal)
-- ------------------------------------------------------------
CREATE TABLE `dokumentasi_video` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `dokumentasi_id` INT UNSIGNED NOT NULL,
  `judul` VARCHAR(200) DEFAULT NULL,
  `link` VARCHAR(500) NOT NULL,
  `tipe` VARCHAR(50) DEFAULT 'YouTube',
  PRIMARY KEY (`id`),
  KEY `fk_video_dokumentasi` (`dokumentasi_id`),
  CONSTRAINT `fk_video_dokumentasi` FOREIGN KEY (`dokumentasi_id`) REFERENCES `dokumentasi` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel Pengumuman
-- ------------------------------------------------------------
CREATE TABLE `pengumuman` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `judul` VARCHAR(200) NOT NULL,
  `isi` TEXT NOT NULL,
  `lampiran` VARCHAR(255) DEFAULT NULL,
  `tanggal_publikasi` DATETIME NOT NULL,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Tabel Arsip
-- ------------------------------------------------------------
CREATE TABLE `arsip` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `judul` VARCHAR(200) NOT NULL,
  `kategori` ENUM('SK','AD/ART','Sertifikat','Dokumen Penting') NOT NULL,
  `file` VARCHAR(255) DEFAULT NULL,
  `keterangan` TEXT DEFAULT NULL,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  SEED DATA (Hanya Akun Login & Pengaturan Bawaan)
--  Data lain dibiarkan kosong, silakan diisi lewat aplikasi.
-- ============================================================

-- ---------- Pengaturan ----------
-- Pengaturan bawaan. Format nomor surat & kode dapat diubah
-- dari menu Pengaturan > Surat.
INSERT INTO `pengaturan` (`pengaturan_key`, `pengaturan_value`) VALUES
('nama_sekolah', 'SMA Negeri 1 Sukamaju'),
('nama_osis', 'OSIS SMA Negeri 1 Sukamaju'),
('logo_sekolah', ''),
('alamat_sekolah', 'Jl. Pendidikan No. 1, Sukamaju'),
('email_sekolah', 'osis@sman1sukamaju.sch.id'),
('telepon_sekolah', '(021) 1234-5678'),
('format_nomor_surat', '{no}/{OSIS}/{kode}/{bulan}/{tahun}'),
('kode_surat_masuk', 'SM'),
('kode_surat_keluar', 'SK'),
('tahun_ajaran', '2025/2026');

-- ---------- Users ----------
-- Password default: admin123 (untuk semua akun demo)
INSERT INTO `users` (`username`, `password`, `nama`, `role`, `status`, `created_at`, `updated_at`) VALUES
('admin', '$2y$10$A2PDbHAyW/W8nQZD1TGx3OyEsX7ay4LSMvfsIKNGhDrOtcgQriPOm', 'Administrator', 'administrator', 'Aktif', NOW(), NOW()),
('pembina', '$2y$10$A2PDbHAyW/W8nQZD1TGx3OyEsX7ay4LSMvfsIKNGhDrOtcgQriPOm', 'Bapak Bambang S.Pd', 'pembina', 'Aktif', NOW(), NOW()),
('pengurus', '$2y$10$A2PDbHAyW/W8nQZD1TGx3OyEsX7ay4LSMvfsIKNGhDrOtcgQriPOm', 'Andi Pratama', 'pengurus', 'Aktif', NOW(), NOW());
