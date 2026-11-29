-- Update struktur database untuk sistem rotasi baru
-- Jalankan SQL ini untuk update database

-- 1. Update tabel jadwal_rotasi untuk mendukung malang penjor (pembagian barang)
ALTER TABLE `jadwal_rotasi` 
ADD COLUMN `jenis_denda` ENUM('uang', 'barang', 'ambu') DEFAULT 'uang' COMMENT 'Jenis denda: uang (mekemit/nunas), barang (malang), ambu (pesuan-ambu)' AFTER `denda_dasar`,
ADD COLUMN `jumlah_barang` INT(11) DEFAULT 0 COMMENT 'Jumlah barang untuk malang penjor' AFTER `jenis_denda`,
ADD COLUMN `keterangan_barang` TEXT NULL COMMENT 'Keterangan barang untuk malang penjor' AFTER `jumlah_barang`,
ADD COLUMN `jumlah_ambu_target` INT(11) DEFAULT 0 COMMENT 'Target jumlah ambu untuk pesuan-ambu' AFTER `keterangan_barang`;

-- 2. Update tabel rotasi untuk mendukung denda ambu
ALTER TABLE `rotasi` 
ADD COLUMN `denda_ambu` INT(11) DEFAULT 0 COMMENT 'Denda ambu (untuk pesuan-ambu)' AFTER `denda_diperoleh`,
ADD COLUMN `jumlah_barang_diterima` INT(11) DEFAULT 0 COMMENT 'Jumlah barang yang diterima (untuk malang)' AFTER `denda_ambu`,
ADD COLUMN `status_pembawaan` ENUM('membawa', 'tidak_membawa', 'pending') DEFAULT 'pending' COMMENT 'Status pembawaan (untuk pesuan-ambu)' AFTER `jumlah_barang_diterima`,
ADD COLUMN `urutan_ketidakhadiran` INT(11) DEFAULT 0 COMMENT 'Urutan ketidakhadiran untuk perhitungan denda ambu' AFTER `status_pembawaan`;

-- 3. Update tabel kehadiran_rotasi untuk mendukung berbagai jenis denda
ALTER TABLE `kehadiran_rotasi` 
ADD COLUMN `jenis_denda` ENUM('uang', 'barang', 'ambu') DEFAULT 'uang' COMMENT 'Jenis denda' AFTER `jumlah_denda`,
ADD COLUMN `jumlah_barang` INT(11) DEFAULT 0 COMMENT 'Jumlah barang (untuk malang)' AFTER `jenis_denda`,
ADD COLUMN `denda_ambu` INT(11) DEFAULT 0 COMMENT 'Denda ambu (untuk pesuan-ambu)' AFTER `jumlah_barang`;

-- 4. Buat tabel baru untuk tracking denda ambu per anggota
CREATE TABLE `denda_ambu_tracking` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `anggota_id` INT(9) UNSIGNED NOT NULL,
  `rotasi_id` INT(11) UNSIGNED NOT NULL,
  `jumlah_ambu_dibutuhkan` INT(11) DEFAULT 1,
  `status_pembawaan` ENUM('membawa', 'tidak_membawa', 'pending') DEFAULT 'pending',
  `denda_ambu` INT(11) DEFAULT 0 COMMENT 'Denda ambu (1, 2, 4, 8, ...)',
  `urutan_ketidakhadiran` INT(11) DEFAULT 0 COMMENT 'Urutan untuk perhitungan geometric progression',
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `anggota_id` (`anggota_id`),
  KEY `rotasi_id` (`rotasi_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 5. Buat tabel baru untuk manajemen keuangan per anggota
CREATE TABLE `keuangan_anggota` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `anggota_id` INT(9) UNSIGNED NOT NULL,
  `jenis_transaksi` ENUM('denda_kehadiran', 'denda_rotasi', 'denda_ambu', 'pinjaman', 'pemasukan', 'pengeluaran', 'cicilan') DEFAULT 'denda_kehadiran',
  `nominal` DECIMAL(12,2) DEFAULT 0.00,
  `status_pembayaran` ENUM('belum_bayar', 'sebagian', 'lunas') DEFAULT 'belum_bayar',
  `jumlah_dibayar` DECIMAL(12,2) DEFAULT 0.00,
  `sisa` DECIMAL(12,2) DEFAULT 0.00,
  `keterangan` TEXT NULL,
  `referensi_id` INT(11) UNSIGNED NULL COMMENT 'ID referensi (kehadiran_id, rotasi_id, transaksi_keuangan_id, dll)',
  `referensi_tipe` VARCHAR(50) NULL COMMENT 'Tipe referensi (kehadiran_kegiatan, kehadiran_rotasi, pinjaman, dll)',
  `tanggal_transaksi` DATE NULL,
  `dibuat_oleh` INT(9) UNSIGNED NULL,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  KEY `anggota_id` (`anggota_id`),
  KEY `jenis_transaksi` (`jenis_transaksi`),
  KEY `status_pembayaran` (`status_pembayaran`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 6. Update existing data untuk malang (set jenis_denda = 'barang')
UPDATE `jadwal_rotasi` SET `jenis_denda` = 'barang' WHERE `jenis_rotasi_kode` = 'malang';

-- 7. Update existing data untuk pesuan-ambu (set jenis_denda = 'ambu')
UPDATE `jadwal_rotasi` SET `jenis_denda` = 'ambu' WHERE `jenis_rotasi_kode` = 'pesuan-ambu';

-- 8. Update existing data untuk mekemit dan nunas (set jenis_denda = 'uang')
UPDATE `jadwal_rotasi` SET `jenis_denda` = 'uang' WHERE `jenis_rotasi_kode` IN ('mekemit', 'nunas');
