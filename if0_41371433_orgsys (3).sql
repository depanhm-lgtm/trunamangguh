-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: sql310.infinityfree.com
-- Waktu pembuatan: 17 Bulan Mei 2026 pada 17.37
-- Versi server: 11.4.10-MariaDB
-- Versi PHP: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `if0_41371433_orgsys`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `anggota`
--

CREATE TABLE `anggota` (
  `id` int(9) UNSIGNED NOT NULL,
  `kode_anggota` varchar(20) DEFAULT NULL,
  `nomor_absen` int(5) DEFAULT NULL,
  `pin_unik` varchar(6) DEFAULT NULL,
  `nama_lengkap` varchar(150) NOT NULL,
  `nomor_telepon` varchar(30) DEFAULT NULL,
  `surel` varchar(255) DEFAULT NULL,
  `jabatan` enum('Sayye','Kelian','Anggota','Anggota Baru') NOT NULL DEFAULT 'Anggota',
  `status_aktif` tinyint(1) NOT NULL DEFAULT 1,
  `status_pending` tinyint(1) DEFAULT 0 COMMENT '1=Pending, 0=Normal',
  `saldo_kredit` decimal(12,2) DEFAULT 0.00,
  `total_denda` int(11) DEFAULT 0,
  `total_hadir` int(11) DEFAULT 0,
  `total_ketidakhadiran` int(11) DEFAULT 0,
  `tanggal_gabung` date NOT NULL,
  `tanggal_nonaktif` date DEFAULT NULL,
  `alasan_nonaktif` varchar(255) DEFAULT NULL,
  `balance_credit` decimal(12,2) NOT NULL DEFAULT 0.00,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `total_denda_belum_bayar` int(11) NOT NULL DEFAULT 0,
  `total_denda_sudah_bayar` int(11) NOT NULL DEFAULT 0,
  `sisa_pinjaman` int(11) NOT NULL DEFAULT 0,
  `saldo_total` decimal(12,2) NOT NULL DEFAULT 0.00,
  `last_transaction_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `anggota`
--

INSERT INTO `anggota` (`id`, `kode_anggota`, `nomor_absen`, `pin_unik`, `nama_lengkap`, `nomor_telepon`, `surel`, `jabatan`, `status_aktif`, `status_pending`, `saldo_kredit`, `total_denda`, `total_hadir`, `total_ketidakhadiran`, `tanggal_gabung`, `tanggal_nonaktif`, `alasan_nonaktif`, `balance_credit`, `created_at`, `updated_at`, `deleted_at`, `total_denda_belum_bayar`, `total_denda_sudah_bayar`, `sisa_pinjaman`, `saldo_total`, `last_transaction_date`) VALUES
(1, 'TM001', 1, '281365', 'I Wayan Karjana', '081234567001', 'wayan.karjana001@gmail.com', 'Anggota', 0, 0, '0.00', 0, 0, 0, '2023-01-15', '2026-05-06', NULL, '0.00', '2026-02-27 07:47:54', '2026-05-06 08:26:35', NULL, 0, 0, 0, '0.00', NULL),
(2, 'TM002', 2, '671203', 'I Nengah Sara', '081234567002', 'nengah.sara002@yahoo.com', 'Anggota', 1, 0, '0.00', 0, 0, 0, '2023-01-20', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-02-27 07:47:54', NULL, 0, 0, 0, '0.00', NULL),
(3, 'TM003', 3, '216584', 'I Wayan Sujene', '081234567003', 'wayan.sujene003@gmail.com', 'Anggota', 1, 0, '0.00', 0, 0, 0, '2023-02-01', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-02-27 07:47:54', NULL, 0, 0, 0, '0.00', NULL),
(4, 'TM004', 4, '956730', 'I Nengah Suardana', '081234567004', 'nengah.suardana004@yahoo.com', 'Anggota', 1, 0, '0.00', 0, 0, 0, '2023-02-10', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-02-27 07:47:54', NULL, 0, 0, 0, '0.00', NULL),
(5, 'TM005', 5, '508143', 'I Kadek Seti', '081234567005', 'kadek.seti005@gmail.com', 'Anggota', 1, 0, '0.00', 0, 0, 0, '2023-02-15', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-02-27 07:47:54', NULL, 0, 0, 0, '0.00', NULL),
(6, 'TM006', 6, '318296', 'I Kadek Supriatha', '081234567006', 'kadek.supriatha006@yahoo.com', 'Anggota', 1, 0, '0.00', 0, 0, 0, '2023-03-01', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-02-27 07:47:54', NULL, 0, 0, 0, '0.00', NULL),
(7, 'TM007', 7, '302971', 'I Kadek Suteja', '081234567007', 'kadek.suteja007@gmail.com', 'Anggota', 1, 0, '0.00', 0, 0, 0, '2023-03-10', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-02-27 07:47:54', NULL, 0, 0, 0, '0.00', NULL),
(8, 'TM008', 8, '159630', 'I Komang Polos', '081234567008', 'komang.polos008@yahoo.com', 'Anggota', 1, 0, '0.00', 0, 0, 0, '2023-03-15', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-02-27 07:47:54', NULL, 0, 0, 0, '0.00', NULL),
(9, 'TM009', 9, '201467', 'I Putu Arta', '081234567009', 'putu.arta009@gmail.com', 'Anggota', 1, 0, '0.00', 0, 0, 0, '2023-04-01', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-02-27 07:47:54', NULL, 0, 0, 0, '0.00', NULL),
(10, 'TM010', 10, '564728', 'I Wayan Parta', '081234567010', 'wayan.parta010@yahoo.com', 'Anggota', 1, 0, '578000.00', 0, 0, 0, '2023-04-10', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-03-04 14:16:34', NULL, 0, 0, 0, '578000.00', '2026-03-04 14:16:34'),
(11, 'TM011', 11, '874129', 'I Putu Adi', '081234567011', 'putu.adi011@gmail.com', 'Anggota', 1, 0, '0.00', 0, 0, 0, '2023-04-15', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-02-27 07:47:54', NULL, 0, 0, 0, '0.00', NULL),
(12, 'TM012', 12, '284056', 'I Wayan Moha', '081234567012', 'wayan.moha012@yahoo.com', 'Anggota', 1, 0, '50000.00', 0, 0, 0, '2023-05-01', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-04-03 15:42:53', NULL, 0, 0, 0, '50000.00', '2026-04-03 15:42:53'),
(13, 'TM013', 13, '523867', 'I Wayan Suarjana (Klian)', '081234567013', 'wayan.suarjana013@gmail.com', 'Kelian', 1, 0, '0.00', 0, 0, 0, '2023-01-01', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-03-31 07:54:20', NULL, 0, 0, 1500000, '-1500000.00', '2026-03-31 07:54:20'),
(14, 'TM014', 14, '165394', 'I Kadek Felix', '081234567014', 'kadek.felix014@yahoo.com', 'Anggota', 1, 0, '0.00', 0, 0, 0, '2023-05-10', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-02-27 07:47:54', NULL, 0, 0, 0, '0.00', NULL),
(15, 'TM015', 15, '741259', 'I Kadek Budi', '081234567015', 'kadek.budi015@gmail.com', 'Anggota', 1, 0, '0.00', 0, 0, 0, '2023-05-15', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-03-31 07:35:41', NULL, 0, 0, 2000000, '-2000000.00', '2026-03-31 07:35:41'),
(16, 'TM016', 16, '279560', 'I Kadek Yuda', '081234567016', 'kadek.yuda016@yahoo.com', 'Anggota', 1, 0, '0.00', 0, 0, 0, '2023-06-01', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-02-27 07:47:54', NULL, 0, 0, 0, '0.00', NULL),
(17, 'TM017', 17, '607154', 'I Kadek Ongkok', '081234567017', 'kadek.ongkok017@gmail.com', 'Anggota', 1, 0, '0.00', 0, 0, 0, '2023-06-10', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-02-27 07:47:54', NULL, 0, 0, 0, '0.00', NULL),
(18, 'TM018', 18, '973682', 'I Gede Agus', '081234567018', 'gede.agus018@yahoo.com', 'Anggota', 1, 0, '0.00', 0, 0, 0, '2023-06-15', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-02-27 07:47:54', NULL, 0, 0, 0, '0.00', NULL),
(19, 'TM019', 19, '165423', 'I Kadek Dandi', '081234567019', 'kadek.dandi019@gmail.com', 'Anggota', 1, 0, '0.00', 0, 0, 0, '2023-07-01', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-02-27 07:47:54', NULL, 0, 0, 0, '0.00', NULL),
(20, 'TM020', 20, '871562', 'I Kadek Darmana', '081234567020', 'kadek.darmana020@yahoo.com', 'Anggota', 1, 0, '0.00', 0, 0, 0, '2023-07-10', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-02-27 07:47:54', NULL, 0, 0, 0, '0.00', NULL),
(21, 'TM021', 21, '352690', 'I Putu Semara', '081234567021', 'putu.semara021@gmail.com', 'Anggota', 1, 0, '0.00', 0, 0, 0, '2023-07-15', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-02-27 07:47:54', NULL, 0, 0, 0, '0.00', NULL),
(22, 'TM022', 22, '298716', 'I Komang Budi Sutresna', '081234567022', 'komang.budi.sutresna022@yahoo.com', 'Anggota', 1, 0, '0.00', 0, 0, 0, '2023-08-01', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-02-27 07:47:54', NULL, 0, 0, 0, '0.00', NULL),
(23, 'TM023', 23, '769528', 'I Made Rudi', '081234567023', 'made.rudi023@gmail.com', 'Anggota', 1, 0, '0.00', 0, 0, 0, '2023-08-10', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-03-31 02:33:12', NULL, 0, 0, 200000, '-200000.00', '2026-03-31 02:33:12'),
(24, 'TM024', 24, '713045', 'I Putu Deva Juliawan (Klian)', '081234567024', 'putu.deva.juliawan024@gmail.com', 'Kelian', 1, 0, '0.00', 0, 0, 0, '2023-01-01', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-02-27 07:47:54', NULL, 0, 0, 0, '0.00', NULL),
(25, 'TM025', 25, '617520', 'I Komang Budi', '081234567025', 'komang.budi025@yahoo.com', 'Anggota', 1, 0, '0.00', 0, 0, 0, '2023-08-15', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-02-27 07:47:54', NULL, 0, 0, 0, '0.00', NULL),
(26, 'TM026', 26, '053216', 'I Wayan Suarka', '081234567026', 'wayan.suarka026@gmail.com', 'Anggota', 1, 0, '0.00', 0, 0, 0, '2023-09-01', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-02-27 07:47:54', NULL, 0, 0, 0, '0.00', NULL),
(27, 'TM027', 27, '834627', 'I Komang Rendi', '081234567027', 'komang.rendi027@yahoo.com', 'Anggota', 1, 0, '0.00', 0, 0, 0, '2023-09-10', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-03-12 12:12:40', NULL, 0, 0, 0, '0.00', NULL),
(28, 'TM028', 28, '281943', 'I Wayan Rendi', '081234567028', 'wayan.rendi028@gmail.com', 'Anggota', 1, 0, '0.00', 0, 0, 0, '2023-09-15', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-02-27 07:47:54', NULL, 0, 0, 0, '0.00', NULL),
(29, 'TM029', 29, '768495', 'I Wayan Arip', '081234567029', 'wayan.arip029@yahoo.com', 'Anggota', 1, 0, '0.00', 0, 0, 0, '2023-10-01', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-02-27 07:47:54', NULL, 0, 0, 0, '0.00', NULL),
(30, 'TM030', 30, '308715', 'I Jero Agus', '081234567030', 'jero.agus030@gmail.com', 'Anggota', 1, 0, '0.00', 0, 0, 0, '2023-10-10', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-02-27 07:47:54', NULL, 0, 0, 0, '0.00', NULL),
(31, 'TM031', 31, '630851', 'I Putu Wisnu', '081234567031', 'putu.wisnu031@yahoo.com', 'Anggota', 1, 0, '15000.00', 0, 0, 0, '2023-10-15', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-04-03 15:44:13', NULL, 0, 0, 1000000, '-985000.00', '2026-04-03 15:44:13'),
(32, 'TM032', 32, '569830', 'I Kadek Subawa', '081234567032', 'kadek.subawa032@gmail.com', 'Anggota', 1, 0, '0.00', 0, 0, 0, '2023-11-01', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-02-27 07:47:54', NULL, 0, 0, 0, '0.00', NULL),
(33, 'TM033', 33, '086413', 'I Putu Agus Diana Putra', '081234567033', 'putu.agus.diana.putra033@yahoo.com', 'Anggota', 1, 0, '0.00', 0, 0, 0, '2023-11-10', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-02-27 07:47:54', NULL, 0, 0, 0, '0.00', NULL),
(34, 'TM034', 34, '320715', 'I Kadek Esa Bayu Permana', '081234567034', 'kadek.esa.bayu.permana034@gmail.com', 'Anggota', 1, 0, '0.00', 0, 0, 0, '2023-11-15', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-02-27 07:47:54', NULL, 0, 0, 0, '0.00', NULL),
(35, 'TM035', 35, '601725', 'I Gede Pratama', '081234567035', 'gede.pratama035@yahoo.com', 'Anggota', 1, 0, '0.00', 0, 0, 0, '2023-12-01', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-02-27 07:47:54', NULL, 0, 0, 0, '0.00', NULL),
(36, 'TM036', 36, '875213', 'Putu Rio', '081234567036', 'putu.rio036@gmail.com', 'Anggota', 1, 0, '0.00', 0, 0, 0, '2023-12-10', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-02-27 07:47:54', NULL, 0, 0, 0, '0.00', NULL),
(37, 'TM037', 37, '876239', 'Putu Topan', '081234567037', 'putu.topan037@yahoo.com', 'Anggota', 1, 0, '0.00', 0, 0, 0, '2023-12-15', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-02-27 07:47:54', NULL, 0, 0, 0, '0.00', NULL),
(38, 'TM038', 38, '829741', 'Komang Perdi', '081234567038', 'komang.perdi038@gmail.com', 'Anggota', 1, 0, '0.00', 0, 0, 0, '2024-01-01', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-02-27 07:47:54', NULL, 0, 0, 0, '0.00', NULL),
(39, 'TM039', 39, '843659', 'KadeK Saogi', '081234567039', 'kadex.saogi039@yahoo.com', 'Anggota', 1, 0, '0.00', 0, 0, 0, '2024-01-10', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-03-30 06:55:12', NULL, 0, 0, 0, '0.00', NULL),
(40, 'TM040', 40, '534126', 'Putu Adip', '081234567040', 'putu.adip040@gmail.com', 'Anggota', 1, 0, '0.00', 0, 0, 0, '2024-01-15', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-02-27 07:47:54', NULL, 0, 0, 0, '0.00', NULL),
(41, 'TM041', 41, '789425', 'Putu Kaka', '081234567041', 'utu.kaka041@yahoo.com', 'Anggota', 1, 0, '0.00', 0, 0, 0, '2024-02-01', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-03-30 06:54:59', NULL, 0, 0, 0, '0.00', NULL),
(42, 'TM042', 42, '763815', 'Putu Ega', '081234567042', 'putu.ega042@gmail.com', 'Anggota', 1, 0, '0.00', 0, 0, 0, '2024-02-10', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-02-27 07:47:54', NULL, 0, 0, 0, '0.00', NULL),
(43, 'TM043', 43, '528731', 'Putu Ngidep', '081234567043', 'putu.ngidep043@yahoo.com', 'Anggota', 1, 0, '0.00', 0, 0, 0, '2024-02-15', NULL, NULL, '0.00', '2026-02-27 07:47:54', '2026-02-27 07:47:54', NULL, 0, 0, 0, '0.00', NULL),
(44, 'TM-20260506-13F631', 44, '689135', 'Wayan ren', '081234567027', 'ren@gmail.com', 'Anggota Baru', 1, 0, '0.00', 0, 0, 0, '2026-05-06', NULL, NULL, '0.00', '2026-05-06 08:26:09', '2026-05-06 08:26:09', NULL, 0, 0, 0, '0.00', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `catatan_kehadiran_kegiatan`
--

CREATE TABLE `catatan_kehadiran_kegiatan` (
  `id` int(11) UNSIGNED NOT NULL,
  `anggota_id` int(11) UNSIGNED NOT NULL,
  `kegiatan_id` int(11) UNSIGNED NOT NULL,
  `catatan` text DEFAULT NULL,
  `dibuat_oleh` int(11) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `catatan_kehadiran_malang`
--

CREATE TABLE `catatan_kehadiran_malang` (
  `id` int(11) UNSIGNED NOT NULL,
  `rotasi_id` int(11) UNSIGNED NOT NULL,
  `catatan` text DEFAULT NULL,
  `dibuat_oleh` int(11) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `catatan_kehadiran_mekemit`
--

CREATE TABLE `catatan_kehadiran_mekemit` (
  `id` int(11) UNSIGNED NOT NULL,
  `rotasi_id` int(11) UNSIGNED NOT NULL,
  `catatan` text DEFAULT NULL,
  `dibuat_oleh` int(11) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `catatan_kehadiran_nunas`
--

CREATE TABLE `catatan_kehadiran_nunas` (
  `id` int(11) UNSIGNED NOT NULL,
  `rotasi_id` int(11) UNSIGNED NOT NULL,
  `catatan` text DEFAULT NULL,
  `dibuat_oleh` int(11) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `catatan_kehadiran_pesuan_ambu`
--

CREATE TABLE `catatan_kehadiran_pesuan_ambu` (
  `id` int(11) UNSIGNED NOT NULL,
  `rotasi_id` int(11) UNSIGNED NOT NULL,
  `catatan` text DEFAULT NULL,
  `dibuat_oleh` int(11) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `catatan_pesuan`
--

CREATE TABLE `catatan_pesuan` (
  `id` int(11) UNSIGNED NOT NULL,
  `rotasi_id` int(11) UNSIGNED NOT NULL,
  `catatan_barang` varchar(255) DEFAULT NULL,
  `dibawa` tinyint(1) NOT NULL DEFAULT 1,
  `pengali` int(11) NOT NULL DEFAULT 1,
  `dibuat_oleh` int(9) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `item_rotasi`
--

CREATE TABLE `item_rotasi` (
  `id` int(11) UNSIGNED NOT NULL,
  `rotasi_id` int(11) UNSIGNED NOT NULL,
  `jenis_item` varchar(50) NOT NULL,
  `nama_item` varchar(100) NOT NULL,
  `jumlah_wajib` int(11) NOT NULL DEFAULT 1,
  `dibawa` tinyint(1) NOT NULL DEFAULT 0,
  `catatan` varchar(255) DEFAULT NULL,
  `denda_dilipat` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `item_rotasi`
--

INSERT INTO `item_rotasi` (`id`, `rotasi_id`, `jenis_item`, `nama_item`, `jumlah_wajib`, `dibawa`, `catatan`, `denda_dilipat`, `created_at`, `updated_at`) VALUES
(23, 215, 'pesuan-ambu', 'Ambu', 1, 0, 'Tarif normal', 0, '2026-03-27 07:24:55', '2026-03-27 07:24:55'),
(24, 216, 'pesuan-ambu', 'Ambu', 1, 0, 'Eskalasi 2x karena sebelumnya tidak membawa', 1, '2026-03-27 07:24:55', '2026-03-27 07:24:55'),
(25, 217, 'pesuan-ambu', 'Ambu', 1, 0, 'Tarif normal', 0, '2026-03-27 07:25:26', '2026-03-27 07:25:26'),
(26, 218, 'pesuan-ambu', 'Ambu', 1, 0, 'Eskalasi 2x karena sebelumnya tidak membawa', 1, '2026-03-27 07:25:26', '2026-03-27 07:25:26'),
(27, 219, 'pesuan-ambu', 'Ambu', 1, 0, 'Eskalasi 2x karena sebelumnya tidak membawa', 1, '2026-03-27 07:25:26', '2026-03-27 07:25:26'),
(28, 220, 'pesuan-ambu', 'Ambu', 1, 0, 'Eskalasi 2x karena sebelumnya tidak membawa', 1, '2026-03-27 07:25:26', '2026-03-27 07:25:26'),
(29, 221, 'pesuan-ambu', 'Ambu', 1, 0, 'Eskalasi 2x karena sebelumnya tidak membawa', 1, '2026-03-27 07:25:26', '2026-03-27 07:25:26'),
(30, 222, 'pesuan-ambu', 'Ambu', 1, 0, 'Eskalasi 2x karena sebelumnya tidak membawa', 1, '2026-03-27 07:25:26', '2026-03-27 07:25:26'),
(31, 223, 'pesuan-ambu', 'Ambu', 1, 0, 'Eskalasi 2x karena sebelumnya tidak membawa', 1, '2026-03-27 07:25:26', '2026-03-27 07:25:26'),
(32, 224, 'pesuan-ambu', 'Ambu', 1, 0, 'Eskalasi 2x karena sebelumnya tidak membawa', 1, '2026-03-27 07:25:26', '2026-03-27 07:25:26'),
(33, 225, 'pesuan-ambu', 'Ambu', 1, 0, 'Eskalasi 2x karena sebelumnya tidak membawa', 1, '2026-03-27 07:25:26', '2026-03-27 07:25:26'),
(34, 226, 'pesuan-ambu', 'Ambu', 1, 0, 'Eskalasi 2x karena sebelumnya tidak membawa', 1, '2026-03-27 07:25:26', '2026-03-27 07:25:26'),
(35, 227, 'malang', 'Barang Malang', 1, 0, NULL, 0, '2026-03-27 07:28:26', '2026-03-27 07:28:26'),
(36, 228, 'malang', 'Barang Malang', 1, 0, NULL, 0, '2026-03-27 07:28:26', '2026-03-27 07:28:26'),
(37, 229, 'malang', 'Barang Malang', 1, 0, NULL, 0, '2026-03-27 07:28:58', '2026-03-27 07:28:58'),
(38, 230, 'malang', 'Barang Malang', 1, 0, NULL, 0, '2026-03-27 07:28:58', '2026-03-27 07:28:58'),
(46, 76, 'pesuan-ambu', 'Ambu', 1, 0, 'Denda 2x karena tidak hadir di Nunas', 1, '2026-03-30 06:58:44', '2026-03-30 06:58:44'),
(47, 77, 'pesuan-ambu', 'Ambu', 1, 0, 'Denda 2x karena tidak hadir di Nunas', 1, '2026-03-30 06:58:44', '2026-03-30 06:58:44'),
(48, 78, 'pesuan-ambu', 'Ambu', 1, 0, 'Denda 2x karena tidak hadir di Nunas', 1, '2026-03-30 06:58:44', '2026-03-30 06:58:44'),
(49, 79, 'pesuan-ambu', 'Ambu', 1, 0, 'Denda 2x karena tidak hadir di Nunas', 1, '2026-03-30 06:58:44', '2026-03-30 06:58:44'),
(50, 80, 'pesuan-ambu', 'Ambu', 1, 0, 'Denda 2x karena tidak hadir di Nunas', 1, '2026-03-30 06:58:44', '2026-03-30 06:58:44'),
(51, 243, 'pesuan-ambu', 'Ambu', 1, 0, 'Denda 2x karena tidak hadir di Nunas', 1, '2026-03-31 00:32:50', '2026-03-31 00:32:50'),
(52, 239, 'pesuan-ambu', 'Ambu', 1, 0, 'Denda 2x karena tidak hadir di Nunas', 1, '2026-03-31 00:32:50', '2026-03-31 00:32:50'),
(53, 240, 'pesuan-ambu', 'Ambu', 1, 0, 'Denda 2x karena tidak hadir di Nunas', 1, '2026-03-31 00:32:50', '2026-03-31 00:32:50'),
(54, 241, 'pesuan-ambu', 'Ambu', 1, 0, 'Denda 2x karena tidak hadir di Nunas', 1, '2026-03-31 00:32:50', '2026-03-31 00:32:50'),
(55, 242, 'pesuan-ambu', 'Ambu', 1, 0, 'Denda 2x karena tidak hadir di Nunas', 1, '2026-03-31 00:32:50', '2026-03-31 00:32:50'),
(56, 245, 'malang', 'Barang Malang', 1, 0, NULL, 0, '2026-03-31 11:14:53', '2026-03-31 11:14:53'),
(57, 246, 'malang', 'Barang Malang', 1, 0, NULL, 0, '2026-03-31 11:14:53', '2026-03-31 11:14:53'),
(58, 370, 'malang', 'Barang Malang', 1, 0, NULL, 0, '2026-04-18 05:13:29', '2026-04-18 05:13:29'),
(59, 371, 'malang', 'Barang Malang', 1, 0, NULL, 0, '2026-04-18 05:13:29', '2026-04-18 05:13:29'),
(60, 372, 'malang', 'Barang Malang', 1, 0, NULL, 0, '2026-04-18 05:13:48', '2026-04-18 05:13:48'),
(61, 373, 'malang', 'Barang Malang', 1, 0, NULL, 0, '2026-04-18 05:13:48', '2026-04-18 05:13:48');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jadwal_rotasi`
--

CREATE TABLE `jadwal_rotasi` (
  `id` int(11) UNSIGNED NOT NULL,
  `kode_rotasi` varchar(20) DEFAULT NULL,
  `jenis_rotasi_kode` varchar(50) NOT NULL,
  `tanggal_rotasi` date NOT NULL,
  `kuota` int(11) NOT NULL DEFAULT 1,
  `denda_dasar` int(11) NOT NULL DEFAULT 0,
  `status` enum('aktif','arsip','dibatalkan') NOT NULL DEFAULT 'aktif',
  `dibuat_oleh` int(9) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `auto_pengganti` tinyint(1) DEFAULT 0,
  `maks_pengganti` int(11) DEFAULT 0,
  `mode_grup` tinyint(1) DEFAULT 0,
  `jumlah_grup` int(11) DEFAULT 0,
  `grup_ke` int(11) DEFAULT 0,
  `sesi_ke` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jadwal_rotasi`
--

INSERT INTO `jadwal_rotasi` (`id`, `kode_rotasi`, `jenis_rotasi_kode`, `tanggal_rotasi`, `kuota`, `denda_dasar`, `status`, `dibuat_oleh`, `created_at`, `updated_at`, `auto_pengganti`, `maks_pengganti`, `mode_grup`, `jumlah_grup`, `grup_ke`, `sesi_ke`) VALUES
(24, 'RTS-NUN-20260305-5D9', 'nunas', '2026-03-05', 1, 2000, 'aktif', 2, '2026-03-05 00:51:49', '2026-03-05 00:51:49', 1, 0, 0, 0, 0, 1),
(25, 'RTS-MEK-20260306-9C0', 'mekemit', '2026-03-06', 43, 43000, 'aktif', 2, '2026-03-06 08:52:25', '2026-03-07 12:58:34', 0, 0, 0, 0, 0, 1),
(26, 'RTS-MEK-20260306-759', 'mekemit', '2026-03-05', 43, 5000, 'aktif', 2, '2026-03-06 09:17:27', '2026-03-06 09:21:51', 0, 0, 0, 0, 0, 2),
(27, 'RTS-MEK-20260307-C77', 'mekemit', '2026-03-07', 43, 43000, 'aktif', 2, '2026-03-07 12:53:48', '2026-03-07 12:53:48', 0, 0, 0, 0, 0, 1),
(28, 'RTS-PES-20260327-753', 'pesuan-ambu', '2026-03-20', 2, 0, 'aktif', 2, '2026-03-27 07:24:55', '2026-03-27 07:24:55', 0, 0, 0, 0, 0, 1),
(29, 'RTS-PES-20260327-6DE', 'pesuan-ambu', '2026-03-30', 10, 0, 'aktif', 2, '2026-03-27 07:25:26', '2026-03-27 07:25:26', 0, 0, 0, 0, 0, 1),
(30, 'RTS-MAL-20260327-A5B', 'malang', '2026-03-06', 2, 0, 'aktif', 2, '2026-03-27 07:28:26', '2026-03-27 07:28:26', 0, 0, 0, 0, 0, 1),
(31, 'RTS-MAL-20260327-A79', 'malang', '2026-03-20', 2, 0, 'aktif', 2, '2026-03-27 07:28:58', '2026-03-27 07:28:58', 0, 0, 0, 0, 0, 1),
(33, 'RTS-NUN-20260331-F13', 'nunas', '2026-03-31', 1, 2000, 'aktif', 2, '2026-03-31 00:28:15', '2026-03-31 00:28:15', 1, 0, 0, 0, 0, 1),
(34, 'RTS-MAL-20260331-D70', 'malang', '2026-03-31', 2, 0, 'aktif', 2, '2026-03-31 11:14:53', '2026-03-31 11:14:53', 0, 0, 0, 0, 0, 1),
(35, 'RTS-MEK-20260331-3DD', 'mekemit', '2026-03-31', 43, 5000, 'aktif', 2, '2026-03-31 22:37:55', '2026-03-31 22:37:55', 0, 0, 0, 0, 0, 1),
(36, 'RTS-MEK-20260402-023', 'mekemit', '2026-04-02', 43, 5000, 'aktif', 2, '2026-04-02 02:15:44', '2026-04-02 02:15:44', 0, 0, 0, 0, 0, 1),
(37, 'RTS-MEK-20260418-E73', 'mekemit', '2026-04-03', 43, 5000, 'aktif', 2, '2026-04-18 03:58:06', '2026-04-18 04:03:10', 0, 0, 0, 0, 0, 1),
(38, 'RTS-MAL-20260418-9C2', 'malang', '2026-04-18', 2, 0, 'aktif', 2, '2026-04-18 05:13:29', '2026-04-18 05:13:29', 0, 0, 0, 0, 0, 1),
(39, 'RTS-MAL-20260418-C85', 'malang', '2026-04-18', 2, 0, 'aktif', 2, '2026-04-18 05:13:48', '2026-04-18 05:13:48', 0, 0, 0, 0, 0, 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `jenis_rotasi`
--

CREATE TABLE `jenis_rotasi` (
  `id` int(9) UNSIGNED NOT NULL,
  `kode_jenis` varchar(50) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `denda_dasar` int(11) NOT NULL DEFAULT 0,
  `maksimal_kelipatan` int(11) NOT NULL DEFAULT 10,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jenis_rotasi`
--

INSERT INTO `jenis_rotasi` (`id`, `kode_jenis`, `nama`, `denda_dasar`, `maksimal_kelipatan`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 'mekemit', 'Mekemit', 0, 10, 1, '2026-03-04 14:47:24', NULL),
(2, 'nunas', 'Nunas', 0, 10, 1, '2026-03-04 14:47:24', NULL),
(3, 'malang', 'Malang', 0, 10, 1, '2026-03-04 14:47:24', NULL),
(4, 'pesuan-ambu', 'Pesuan Ambu', 0, 10, 1, '2026-03-04 14:47:24', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `kegiatan`
--

CREATE TABLE `kegiatan` (
  `id` int(9) UNSIGNED NOT NULL,
  `kode_kegiatan` varchar(20) DEFAULT NULL,
  `nama_kegiatan` varchar(150) NOT NULL,
  `lokasi` varchar(150) DEFAULT NULL,
  `tanggal_kegiatan` date NOT NULL,
  `jenis_kegiatan` enum('KEPURA','SANGKEP','NGIASIN','KHUSUS','PIKET','TUGAS_PERGI','UANG_SAKU','BARANG') NOT NULL DEFAULT 'KHUSUS',
  `denda_standar` int(11) NOT NULL DEFAULT 0,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `dikunci` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kegiatan`
--

INSERT INTO `kegiatan` (`id`, `kode_kegiatan`, `nama_kegiatan`, `lokasi`, `tanggal_kegiatan`, `jenis_kegiatan`, `denda_standar`, `status`, `dikunci`, `created_at`, `updated_at`) VALUES
(3, 'KGTN-20260304-102FDA', 'sangkep purnama', 'Bale Agung', '2026-02-04', 'SANGKEP', 2000, 'aktif', 1, '2026-03-04 10:27:45', '2026-03-04 13:17:58'),
(4, 'KGTN-20260304-CD5BAC', 'ngelungang', 'bonjaka', '2026-02-05', 'KEPURA', 20000, 'aktif', 1, '2026-03-04 10:29:00', '2026-03-06 09:28:55'),
(5, 'KGTN-20260304-56C718', 'sangkep purnama', 'Baleagung', '2026-02-06', 'SANGKEP', 2000, 'aktif', 1, '2026-03-04 10:29:57', '2026-03-04 13:18:02'),
(6, 'KGTN-20260304-C574CA', 'nukub', 'nukub', '2026-02-07', 'NGIASIN', 5000, 'aktif', 1, '2026-03-04 10:30:36', '2026-03-04 13:18:03'),
(7, 'KGTN-20260304-94D316', 'memenjor', 'ulunsui', '2026-02-08', 'NGIASIN', 5000, 'aktif', 1, '2026-03-04 10:31:21', '2026-03-04 13:30:44'),
(8, 'KGTN-20260304-26AB4F', 'kepura ulunsui', 'ulunsui', '2026-02-09', 'KEPURA', 10000, 'aktif', 1, '2026-03-04 10:31:46', '2026-03-04 13:30:48'),
(9, 'KGTN-20260304-D9E31F', 'ngiasin bantas', 'bantas', '2026-02-10', 'NGIASIN', 5000, 'aktif', 1, '2026-03-04 10:33:17', '2026-03-04 13:30:34'),
(10, 'KGTN-20260304-13EF14', 'karya bantas', 'bantas', '2026-02-11', 'KEPURA', 10000, 'aktif', 1, '2026-03-04 10:34:09', '2026-03-04 13:30:24'),
(11, 'KGTN-20260304-57BB63', 'sangkep purnama', 'baleagung', '2026-02-12', 'SANGKEP', 2000, 'aktif', 1, '2026-03-04 10:34:45', '2026-03-04 13:30:30'),
(12, 'KGT-20260304-3A727B', 'memenjor', 'Bale agung', '2026-03-01', 'NGIASIN', 5000, 'aktif', 1, '2026-03-04 13:41:07', '2026-03-06 10:16:11'),
(13, 'KGT-20260304-03C30A', 'kepura bale agung', 'bale agung', '2026-03-01', 'KEPURA', 10000, 'aktif', 1, '2026-03-04 13:41:52', '2026-03-04 13:50:07'),
(14, 'KGT-20260304-B3A08C', 'sangkep purnama', 'Baleagung', '2026-03-03', 'SANGKEP', 2000, 'aktif', 1, '2026-03-04 13:42:35', '2026-03-04 13:51:39'),
(15, 'KGT-20260305-4582D7', 'ngiasij pedati', 'bale agung', '2026-03-05', 'KHUSUS', 5000, 'aktif', 1, '2026-03-05 00:13:24', '2026-03-05 00:17:23'),
(16, 'KGT-20260306-27CC81', 'kepura melasti ', 'bale agung', '2026-03-05', 'KEPURA', 10000, 'aktif', 1, '2026-03-06 08:50:26', '2026-03-06 09:05:24'),
(17, 'KGT-20260306-B0F7E6', 'melasti', 'tegal suci', '2026-03-05', 'KEPURA', 10000, 'aktif', 1, '2026-03-06 08:50:51', '2026-03-06 09:06:01'),
(18, 'KGT-20260306-B8060E', 'ngiring', 'bale agung', '2026-03-06', 'KEPURA', 10000, 'aktif', 1, '2026-03-06 08:51:23', '2026-03-07 13:13:02'),
(19, 'KGT-20260306-E32974', 'ngiring', 'Pura alasangker', '2026-03-06', 'KEPURA', 10000, 'aktif', 1, '2026-03-06 08:51:42', '2026-03-07 13:12:22'),
(20, 'KGT-20260307-4364D0', 'Ngiring Budal ', 'Pura alasangker', '2026-03-07', 'KEPURA', 10000, 'aktif', 1, '2026-03-07 12:52:04', '2026-03-07 13:11:59'),
(21, 'KGT-20260312-A59C1C', 'Muruk Mebaris', 'Bale Banjar', '2026-03-10', 'KHUSUS', 5000, 'aktif', 1, '2026-03-12 09:00:42', '2026-03-12 09:10:45'),
(22, 'KGT-20260312-09E8F0', 'Muruk Mebaris', 'Bale Banjar', '2026-03-11', 'KHUSUS', 5000, 'aktif', 1, '2026-03-12 09:01:20', '2026-03-12 09:10:41'),
(23, 'KGT-20260312-19D2AC', 'Ngayah Mebaris', 'Taro Pura Gunung Raung', '2026-03-12', 'KEPURA', 10000, 'aktif', 1, '2026-03-12 09:02:09', '2026-03-12 09:10:36'),
(24, 'KGT-20260324-5E9ECB', 'Mekarya Penjor', 'Tegal Suci', '2026-03-24', 'NGIASIN', 5000, 'aktif', 1, '2026-03-24 00:18:13', '2026-03-24 00:21:58'),
(25, 'KGT-20260324-169360', 'Kepura', 'Tegal Suci ', '2026-03-24', 'KEPURA', 10000, 'aktif', 1, '2026-03-24 13:17:37', '2026-03-24 13:23:16'),
(26, 'KGT-20260330-66905C', 'Mekarya Penjor masang kampuh ', 'Bale agung', '2026-03-30', 'NGIASIN', 5000, 'aktif', 1, '2026-03-30 00:50:30', '2026-03-30 06:33:50'),
(27, 'KGT-20260330-57719A', 'Saput', 'Bale agung', '2026-03-30', 'KHUSUS', 0, 'aktif', 1, '2026-03-30 03:36:21', '2026-03-30 06:50:38'),
(28, 'KGT-20260330-584BA0', 'Sangkep Purnama', 'Bale agung', '2026-03-30', 'KHUSUS', 2000, 'aktif', 1, '2026-03-30 12:33:09', '2026-03-30 12:36:53'),
(29, 'KGT-20260331-0B1B88', 'Ngiasin pedati ', 'Bale agung', '2026-03-31', 'NGIASIN', 5000, 'aktif', 1, '2026-03-31 00:24:32', '2026-03-31 02:23:34'),
(30, 'KGT-20260331-3B617E', 'Kepura Nuur ngusabe bale agung ', 'Bale agung', '2026-03-31', 'KEPURA', 20000, 'aktif', 0, '2026-03-31 11:11:15', '2026-03-31 22:39:02'),
(31, 'KGT-20260401-74F9A3', 'Mauruk mebaris', 'Bale agung', '2026-04-01', 'KHUSUS', 5000, 'aktif', 1, '2026-04-01 12:52:23', '2026-04-01 12:53:38'),
(32, 'KGT-20260402-0AE051', 'Dudonan Ngunggang Banten', 'bale agung', '2026-04-02', 'KHUSUS', 5000, 'aktif', 1, '2026-04-02 02:20:32', '2026-04-18 03:42:28'),
(33, 'KGT-20260402-D3B4DE', 'Gede Karya Ngusabe', 'bale agung', '2026-04-02', 'KEPURA', 10000, 'aktif', 0, '2026-04-02 02:24:29', '2026-04-02 02:25:32'),
(34, 'KGT-20260402-F850C6', 'Mayasin', 'bale agung', '2026-04-02', 'KEPURA', 4000, 'aktif', 1, '2026-04-02 02:25:03', '2026-04-18 03:42:36'),
(35, 'KGT-20260403-11635E', 'Gede karya ngusabe', 'Bale agung', '2026-04-03', 'KEPURA', 10000, 'aktif', 0, '2026-04-03 15:45:53', '2026-04-03 15:46:00'),
(36, 'KGT-20260403-E798FA', 'Ngeles kampuh ', 'Bale agung', '2026-04-03', 'KHUSUS', 10000, 'aktif', 0, '2026-04-03 15:46:54', '2026-04-18 03:42:14'),
(37, 'KGT-20260418-8A9229', 'Mekarya Penjor', 'Bale banjar', '2026-04-18', 'NGIASIN', 5000, 'aktif', 0, '2026-04-18 03:36:08', '2026-04-18 03:42:51'),
(38, 'KGT-20260418-99945D', 'Kepura', 'Bale banjar', '2026-04-18', 'KEPURA', 10000, 'aktif', 0, '2026-04-18 03:36:41', '2026-04-18 03:36:50'),
(39, 'KGT-20260506-B75D61', 'Sangkep purnama', 'Bale agung', '2026-05-01', 'SANGKEP', 2000, 'aktif', 1, '2026-05-06 08:22:35', '2026-05-06 08:27:28');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kehadiran_kegiatan`
--

CREATE TABLE `kehadiran_kegiatan` (
  `id` int(9) UNSIGNED NOT NULL,
  `kode_kehadiran` varchar(20) DEFAULT NULL,
  `anggota_id` int(9) UNSIGNED NOT NULL,
  `kegiatan_id` int(9) UNSIGNED NOT NULL,
  `status_kehadiran` enum('Hadir','Tidak Hadir') NOT NULL DEFAULT 'Hadir',
  `jumlah_denda` int(11) NOT NULL DEFAULT 0,
  `status_pembayaran` enum('belum_bayar','lunas') NOT NULL DEFAULT 'belum_bayar',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kehadiran_kegiatan`
--

INSERT INTO `kehadiran_kegiatan` (`id`, `kode_kehadiran`, `anggota_id`, `kegiatan_id`, `status_kehadiran`, `jumlah_denda`, `status_pembayaran`, `created_at`, `updated_at`) VALUES
(1, 'HDR-20260304-C2ACD4', 1, 3, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(2, 'HDR-20260304-C2B4A9', 2, 3, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(3, 'HDR-20260304-C2C510', 3, 3, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(4, 'HDR-20260304-C2C91E', 4, 3, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(5, 'HDR-20260304-C2CCBD', 5, 3, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(6, 'HDR-20260304-C2D053', 6, 3, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(7, 'HDR-20260304-C2D3F1', 7, 3, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(8, 'HDR-20260304-C2D78A', 8, 3, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(9, 'HDR-20260304-C2DB41', 9, 3, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(10, 'HDR-20260304-C2DF9F', 10, 3, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(11, 'HDR-20260304-C2E42A', 11, 3, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(12, 'HDR-20260304-C2E800', 12, 3, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(13, 'HDR-20260304-C2EB95', 13, 3, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(14, 'HDR-20260304-C2EF18', 14, 3, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(15, 'HDR-20260304-C2F2BA', 15, 3, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(16, 'HDR-20260304-C2F663', 16, 3, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(17, 'HDR-20260304-C2F9ED', 17, 3, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(18, 'HDR-20260304-C2FDC4', 18, 3, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(19, 'HDR-20260304-C30197', 19, 3, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(20, 'HDR-20260304-C3054B', 20, 3, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(21, 'HDR-20260304-C308CE', 21, 3, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(22, 'HDR-20260304-C30C43', 22, 3, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(23, 'HDR-20260304-C30FB7', 23, 3, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(24, 'HDR-20260304-C31316', 24, 3, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(25, 'HDR-20260304-C31671', 25, 3, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(26, 'HDR-20260304-C319D5', 26, 3, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(27, 'HDR-20260304-C31E14', 27, 3, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(28, 'HDR-20260304-C3226F', 28, 3, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(29, 'HDR-20260304-C32616', 29, 3, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(30, 'HDR-20260304-C32982', 30, 3, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(31, 'HDR-20260304-C32CE8', 31, 3, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(32, 'HDR-20260304-C3304C', 32, 3, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(33, 'HDR-20260304-C333B3', 33, 3, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(34, 'HDR-20260304-C3370C', 34, 3, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(35, 'HDR-20260304-C33A68', 35, 3, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(36, 'HDR-20260304-C33E6B', 36, 3, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(37, 'HDR-20260304-C34252', 37, 3, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(38, 'HDR-20260304-C345E2', 38, 3, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(39, 'HDR-20260304-C34970', 39, 3, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(40, 'HDR-20260304-C34CCA', 40, 3, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(41, 'HDR-20260304-C35028', 41, 3, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(42, 'HDR-20260304-C35413', 42, 3, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(43, 'HDR-20260304-C357BA', 43, 3, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:05:16', '2026-03-04 13:05:16'),
(44, 'HDR-20260304-8BA39C', 1, 4, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(45, 'HDR-20260304-8BAD23', 2, 4, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(46, 'HDR-20260304-8BB179', 3, 4, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(47, 'HDR-20260304-8BB5BF', 4, 4, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(48, 'HDR-20260304-8BB9C4', 5, 4, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(49, 'HDR-20260304-8BBDF0', 6, 4, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(50, 'HDR-20260304-8BCF06', 7, 4, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(51, 'HDR-20260304-8BD39F', 8, 4, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(52, 'HDR-20260304-8BD7C3', 9, 4, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(53, 'HDR-20260304-8BDBE7', 10, 4, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(54, 'HDR-20260304-8BDFEF', 11, 4, 'Tidak Hadir', 20000, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(55, 'HDR-20260304-8BE4A2', 12, 4, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(56, 'HDR-20260304-8BE914', 13, 4, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(57, 'HDR-20260304-8BED92', 14, 4, 'Tidak Hadir', 20000, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(58, 'HDR-20260304-8BF2AE', 15, 4, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(59, 'HDR-20260304-8BF75C', 16, 4, 'Tidak Hadir', 20000, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(60, 'HDR-20260304-8BFB79', 17, 4, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(61, 'HDR-20260304-8BFF4B', 18, 4, 'Tidak Hadir', 20000, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(62, 'HDR-20260304-8C033D', 19, 4, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(63, 'HDR-20260304-8C07FE', 20, 4, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(64, 'HDR-20260304-8C0C59', 21, 4, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(65, 'HDR-20260304-8C105F', 22, 4, 'Tidak Hadir', 20000, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(66, 'HDR-20260304-8C1490', 23, 4, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(67, 'HDR-20260304-8C1844', 24, 4, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(68, 'HDR-20260304-8C1C1F', 25, 4, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(69, 'HDR-20260304-8C201B', 26, 4, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(70, 'HDR-20260304-8C2449', 27, 4, 'Tidak Hadir', 20000, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(71, 'HDR-20260304-8C290B', 28, 4, 'Tidak Hadir', 20000, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(72, 'HDR-20260304-8C2D47', 29, 4, 'Tidak Hadir', 20000, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(73, 'HDR-20260304-8C314B', 30, 4, 'Tidak Hadir', 20000, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(74, 'HDR-20260304-8C3517', 31, 4, 'Tidak Hadir', 20000, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(75, 'HDR-20260304-8C392B', 32, 4, 'Tidak Hadir', 20000, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(76, 'HDR-20260304-8C3D0D', 33, 4, 'Tidak Hadir', 20000, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(77, 'HDR-20260304-8C40FD', 34, 4, 'Tidak Hadir', 20000, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(78, 'HDR-20260304-8C4520', 35, 4, 'Tidak Hadir', 20000, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(79, 'HDR-20260304-8C49F1', 36, 4, 'Tidak Hadir', 20000, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(80, 'HDR-20260304-8C4DB4', 37, 4, 'Tidak Hadir', 20000, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(81, 'HDR-20260304-8C518B', 38, 4, 'Tidak Hadir', 20000, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(82, 'HDR-20260304-8C5535', 39, 4, 'Tidak Hadir', 20000, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(83, 'HDR-20260304-8C58CE', 40, 4, 'Tidak Hadir', 20000, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(84, 'HDR-20260304-8C5C55', 41, 4, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(85, 'HDR-20260304-8C602A', 42, 4, 'Tidak Hadir', 20000, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(86, 'HDR-20260304-8C63D6', 43, 4, 'Tidak Hadir', 20000, 'belum_bayar', '2026-03-04 13:11:20', '2026-03-06 09:28:54'),
(87, 'HDR-20260304-95D1C0', 1, 5, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(88, 'HDR-20260304-95DA07', 2, 5, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(89, 'HDR-20260304-95DE0C', 3, 5, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(90, 'HDR-20260304-95E1DA', 4, 5, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(91, 'HDR-20260304-95E5AF', 5, 5, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(92, 'HDR-20260304-95E9C6', 6, 5, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(93, 'HDR-20260304-95EE7B', 7, 5, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(94, 'HDR-20260304-95F2B7', 8, 5, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(95, 'HDR-20260304-95F6A7', 9, 5, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(96, 'HDR-20260304-95FAA2', 10, 5, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(97, 'HDR-20260304-95FE74', 11, 5, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(98, 'HDR-20260304-96023F', 12, 5, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(99, 'HDR-20260304-960614', 13, 5, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(100, 'HDR-20260304-960A2B', 14, 5, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(101, 'HDR-20260304-960E74', 15, 5, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(102, 'HDR-20260304-961280', 16, 5, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(103, 'HDR-20260304-961652', 17, 5, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(104, 'HDR-20260304-961A12', 18, 5, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(105, 'HDR-20260304-961DD8', 19, 5, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(106, 'HDR-20260304-962184', 20, 5, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(107, 'HDR-20260304-962540', 21, 5, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(108, 'HDR-20260304-962905', 22, 5, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(109, 'HDR-20260304-962E07', 23, 5, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(110, 'HDR-20260304-963226', 24, 5, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(111, 'HDR-20260304-96363F', 25, 5, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(112, 'HDR-20260304-9639F9', 26, 5, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(113, 'HDR-20260304-963DC6', 27, 5, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(114, 'HDR-20260304-96416B', 28, 5, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(115, 'HDR-20260304-9644F6', 29, 5, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(116, 'HDR-20260304-9648CD', 30, 5, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(117, 'HDR-20260304-964CDC', 31, 5, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(118, 'HDR-20260304-965122', 32, 5, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(119, 'HDR-20260304-965544', 33, 5, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(120, 'HDR-20260304-965938', 34, 5, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(121, 'HDR-20260304-965CF2', 35, 5, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(122, 'HDR-20260304-966090', 36, 5, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(123, 'HDR-20260304-966429', 37, 5, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(124, 'HDR-20260304-9667DA', 38, 5, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(125, 'HDR-20260304-966BC1', 39, 5, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(126, 'HDR-20260304-967015', 40, 5, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(127, 'HDR-20260304-967456', 41, 5, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(128, 'HDR-20260304-967874', 42, 5, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(129, 'HDR-20260304-967C67', 43, 5, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(130, 'HDR-20260304-9E4498', 1, 6, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(131, 'HDR-20260304-9E4E47', 2, 6, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(132, 'HDR-20260304-9E52B0', 3, 6, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(133, 'HDR-20260304-9E56EC', 4, 6, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(134, 'HDR-20260304-9E5AF8', 5, 6, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(135, 'HDR-20260304-9E5EF2', 6, 6, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(136, 'HDR-20260304-9E62E2', 7, 6, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(137, 'HDR-20260304-9E6747', 8, 6, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(138, 'HDR-20260304-9E6B6A', 9, 6, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(139, 'HDR-20260304-9E6FF3', 10, 6, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(140, 'HDR-20260304-9E73FD', 11, 6, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(141, 'HDR-20260304-9E77EA', 12, 6, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(142, 'HDR-20260304-9E7BC4', 13, 6, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(143, 'HDR-20260304-9E7FCE', 14, 6, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(144, 'HDR-20260304-9E83F7', 15, 6, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(145, 'HDR-20260304-9E87E7', 16, 6, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(146, 'HDR-20260304-9E8BCB', 17, 6, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(147, 'HDR-20260304-9E9031', 18, 6, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(148, 'HDR-20260304-9E945B', 19, 6, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(149, 'HDR-20260304-9E9829', 20, 6, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(150, 'HDR-20260304-9E9BDA', 21, 6, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(151, 'HDR-20260304-9E9FAF', 22, 6, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(152, 'HDR-20260304-9EA382', 23, 6, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(153, 'HDR-20260304-9EA757', 24, 6, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(154, 'HDR-20260304-9EAB43', 25, 6, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(155, 'HDR-20260304-9EAF84', 26, 6, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(156, 'HDR-20260304-9EB375', 27, 6, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(157, 'HDR-20260304-9EB777', 28, 6, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(158, 'HDR-20260304-9EBB4E', 29, 6, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(159, 'HDR-20260304-9EBF4D', 30, 6, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(160, 'HDR-20260304-9EC394', 31, 6, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(161, 'HDR-20260304-9EC782', 32, 6, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(162, 'HDR-20260304-9ECB42', 33, 6, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(163, 'HDR-20260304-9ECF25', 34, 6, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(164, 'HDR-20260304-9ED38F', 35, 6, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(165, 'HDR-20260304-9ED74A', 36, 6, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(166, 'HDR-20260304-9EDB27', 37, 6, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(167, 'HDR-20260304-9EDEF1', 38, 6, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(168, 'HDR-20260304-9EE304', 39, 6, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(169, 'HDR-20260304-9EE6EB', 40, 6, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(170, 'HDR-20260304-9EEABD', 41, 6, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(171, 'HDR-20260304-9EEE8D', 42, 6, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(172, 'HDR-20260304-9EF2A3', 43, 6, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:11:21', '2026-03-04 13:11:21'),
(173, 'HDR-20260304-D4932F', 1, 11, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(174, 'HDR-20260304-D49AE0', 2, 11, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(175, 'HDR-20260304-D4A02F', 3, 11, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(176, 'HDR-20260304-D4A4E4', 4, 11, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(177, 'HDR-20260304-D4A942', 5, 11, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(178, 'HDR-20260304-D4AD64', 6, 11, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(179, 'HDR-20260304-D4B190', 7, 11, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(180, 'HDR-20260304-D4B568', 8, 11, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(181, 'HDR-20260304-D4B95A', 9, 11, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(182, 'HDR-20260304-D4BE19', 10, 11, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(183, 'HDR-20260304-D4C243', 11, 11, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(184, 'HDR-20260304-D4C6AC', 12, 11, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(185, 'HDR-20260304-D4CB2D', 13, 11, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(186, 'HDR-20260304-D4CF81', 14, 11, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(187, 'HDR-20260304-D4D3F1', 15, 11, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(188, 'HDR-20260304-D4D7DF', 16, 11, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(189, 'HDR-20260304-D4DBBE', 17, 11, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(190, 'HDR-20260304-D4E023', 18, 11, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(191, 'HDR-20260304-D4E415', 19, 11, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(192, 'HDR-20260304-D4E877', 20, 11, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(193, 'HDR-20260304-D4EC4E', 21, 11, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(194, 'HDR-20260304-D4FB72', 22, 11, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(195, 'HDR-20260304-D50063', 23, 11, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(196, 'HDR-20260304-D504F3', 24, 11, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(197, 'HDR-20260304-D50905', 25, 11, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(198, 'HDR-20260304-D50D0F', 26, 11, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(199, 'HDR-20260304-D51154', 27, 11, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(200, 'HDR-20260304-D515A5', 28, 11, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(201, 'HDR-20260304-D51962', 29, 11, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(202, 'HDR-20260304-D51DE6', 30, 11, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(203, 'HDR-20260304-D52290', 31, 11, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(204, 'HDR-20260304-D526D3', 32, 11, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(205, 'HDR-20260304-D52A8B', 33, 11, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(206, 'HDR-20260304-D52E51', 34, 11, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(207, 'HDR-20260304-D5329D', 35, 11, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(208, 'HDR-20260304-D536B4', 36, 11, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(209, 'HDR-20260304-D53A62', 37, 11, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(210, 'HDR-20260304-D53EE6', 38, 11, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(211, 'HDR-20260304-D54338', 39, 11, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(212, 'HDR-20260304-D54717', 40, 11, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(213, 'HDR-20260304-D54B67', 41, 11, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(214, 'HDR-20260304-D54F6E', 42, 11, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(215, 'HDR-20260304-D55342', 43, 11, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:20'),
(216, 'HDR-20260304-DC69AE', 1, 10, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(217, 'HDR-20260304-DC71CE', 2, 10, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(218, 'HDR-20260304-DC75C8', 3, 10, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(219, 'HDR-20260304-DC79D0', 4, 10, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(220, 'HDR-20260304-DC7E6B', 5, 10, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(221, 'HDR-20260304-DC830B', 6, 10, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(222, 'HDR-20260304-DC872B', 7, 10, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(223, 'HDR-20260304-DC8B75', 8, 10, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(224, 'HDR-20260304-DC8FA1', 9, 10, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(225, 'HDR-20260304-DC93B5', 10, 10, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(226, 'HDR-20260304-DC97A5', 11, 10, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(227, 'HDR-20260304-DCA2CC', 12, 10, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(228, 'HDR-20260304-DCA7E7', 13, 10, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(229, 'HDR-20260304-DCAC2F', 14, 10, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(230, 'HDR-20260304-DCB065', 15, 10, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(231, 'HDR-20260304-DCB496', 16, 10, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(232, 'HDR-20260304-DCB8A6', 17, 10, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(233, 'HDR-20260304-DCBC92', 18, 10, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(234, 'HDR-20260304-DCC144', 19, 10, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(235, 'HDR-20260304-DCC5B8', 20, 10, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(236, 'HDR-20260304-DCC9AC', 21, 10, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(237, 'HDR-20260304-DCCDC6', 22, 10, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(238, 'HDR-20260304-DCD19C', 23, 10, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(239, 'HDR-20260304-DCD586', 24, 10, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(240, 'HDR-20260304-DCD93A', 25, 10, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(241, 'HDR-20260304-DCDD04', 26, 10, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(242, 'HDR-20260304-DCE1B2', 27, 10, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(243, 'HDR-20260304-DCE63B', 28, 10, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(244, 'HDR-20260304-DCEA53', 29, 10, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(245, 'HDR-20260304-DCEE4B', 30, 10, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(246, 'HDR-20260304-DCF229', 31, 10, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(247, 'HDR-20260304-DCF605', 32, 10, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(248, 'HDR-20260304-DCF9E1', 33, 10, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(249, 'HDR-20260304-DCFDD1', 34, 10, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(250, 'HDR-20260304-DD023C', 35, 10, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(251, 'HDR-20260304-DD06C3', 36, 10, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(252, 'HDR-20260304-DD0ACD', 37, 10, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(253, 'HDR-20260304-DD0EBE', 38, 10, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(254, 'HDR-20260304-DD1272', 39, 10, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(255, 'HDR-20260304-DD1627', 40, 10, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(256, 'HDR-20260304-DD19FE', 41, 10, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(257, 'HDR-20260304-DD1E1E', 42, 10, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(258, 'HDR-20260304-DD2279', 43, 10, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:17:49', '2026-03-04 13:30:21'),
(259, 'HDR-20260304-E46017', 1, 9, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(260, 'HDR-20260304-E467AF', 2, 9, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(261, 'HDR-20260304-E46BA1', 3, 9, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(262, 'HDR-20260304-E46FAD', 4, 9, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(263, 'HDR-20260304-E473C1', 5, 9, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(264, 'HDR-20260304-E477A1', 6, 9, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(265, 'HDR-20260304-E47BD0', 7, 9, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(266, 'HDR-20260304-E48078', 8, 9, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(267, 'HDR-20260304-E484A1', 9, 9, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(268, 'HDR-20260304-E4889B', 10, 9, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(269, 'HDR-20260304-E48C69', 11, 9, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(270, 'HDR-20260304-E49064', 12, 9, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(271, 'HDR-20260304-E49456', 13, 9, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(272, 'HDR-20260304-E49869', 14, 9, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(273, 'HDR-20260304-E49CF9', 15, 9, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(274, 'HDR-20260304-E4A10A', 16, 9, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(275, 'HDR-20260304-E4A4FC', 17, 9, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(276, 'HDR-20260304-E4A8CE', 18, 9, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(277, 'HDR-20260304-E4AC82', 19, 9, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(278, 'HDR-20260304-E4B02A', 20, 9, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(279, 'HDR-20260304-E4B3D9', 21, 9, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(280, 'HDR-20260304-E4B7DE', 22, 9, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(281, 'HDR-20260304-E4BC20', 23, 9, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(282, 'HDR-20260304-E4C04F', 24, 9, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(283, 'HDR-20260304-E4C464', 25, 9, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(284, 'HDR-20260304-E4C85A', 26, 9, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(285, 'HDR-20260304-E4CC57', 27, 9, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(286, 'HDR-20260304-E4D043', 28, 9, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(287, 'HDR-20260304-E4D407', 29, 9, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(288, 'HDR-20260304-E4D7C2', 30, 9, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(289, 'HDR-20260304-E4DBCF', 31, 9, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(290, 'HDR-20260304-E4E069', 32, 9, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(291, 'HDR-20260304-E4E48C', 33, 9, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(292, 'HDR-20260304-E4E870', 34, 9, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(293, 'HDR-20260304-E4EC59', 35, 9, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(294, 'HDR-20260304-E4F00D', 36, 9, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(295, 'HDR-20260304-E4F415', 37, 9, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(296, 'HDR-20260304-E4F83F', 38, 9, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(297, 'HDR-20260304-E4FC77', 39, 9, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(298, 'HDR-20260304-E5017E', 40, 9, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(299, 'HDR-20260304-E5064F', 41, 9, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(300, 'HDR-20260304-E50B33', 42, 9, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(301, 'HDR-20260304-E50F7E', 43, 9, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(302, 'HDR-20260304-EBE73A', 1, 8, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(303, 'HDR-20260304-EBEE87', 2, 8, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(304, 'HDR-20260304-EBF2BD', 3, 8, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(305, 'HDR-20260304-EBF6A0', 4, 8, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(306, 'HDR-20260304-EBFAD8', 5, 8, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(307, 'HDR-20260304-EBFF59', 6, 8, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(308, 'HDR-20260304-EC034B', 7, 8, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(309, 'HDR-20260304-EC0732', 8, 8, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(310, 'HDR-20260304-EC0B35', 9, 8, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(311, 'HDR-20260304-EC0F37', 10, 8, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(312, 'HDR-20260304-EC1334', 11, 8, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(313, 'HDR-20260304-EC17A7', 12, 8, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(314, 'HDR-20260304-EC1BDA', 13, 8, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(315, 'HDR-20260304-EC204B', 14, 8, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(316, 'HDR-20260304-EC2458', 15, 8, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(317, 'HDR-20260304-EC284E', 16, 8, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(318, 'HDR-20260304-EC2C4F', 17, 8, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(319, 'HDR-20260304-EC3034', 18, 8, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(320, 'HDR-20260304-EC3414', 19, 8, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(321, 'HDR-20260304-EC37E8', 20, 8, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(322, 'HDR-20260304-EC3BE5', 21, 8, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(323, 'HDR-20260304-EC4044', 22, 8, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(324, 'HDR-20260304-EC4413', 23, 8, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(325, 'HDR-20260304-EC480D', 24, 8, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(326, 'HDR-20260304-EC4C5C', 25, 8, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(327, 'HDR-20260304-EC5088', 26, 8, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(328, 'HDR-20260304-EC54DB', 27, 8, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(329, 'HDR-20260304-EC58B7', 28, 8, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(330, 'HDR-20260304-EC5CBE', 29, 8, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(331, 'HDR-20260304-EC60F0', 30, 8, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(332, 'HDR-20260304-EC64C0', 31, 8, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(333, 'HDR-20260304-EC6882', 32, 8, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(334, 'HDR-20260304-EC6C3E', 33, 8, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(335, 'HDR-20260304-EC704C', 34, 8, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(336, 'HDR-20260304-EC745A', 35, 8, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(337, 'HDR-20260304-EC7869', 36, 8, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(338, 'HDR-20260304-EC7C6A', 37, 8, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(339, 'HDR-20260304-EC858A', 38, 8, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(340, 'HDR-20260304-EC896F', 39, 8, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(341, 'HDR-20260304-EC8D62', 40, 8, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(342, 'HDR-20260304-EC920A', 41, 8, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(343, 'HDR-20260304-EC95FB', 42, 8, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(344, 'HDR-20260304-EC99D2', 43, 8, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:17:50', '2026-03-04 13:30:22'),
(345, 'HDR-20260304-F90404', 1, 7, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(346, 'HDR-20260304-F90BEC', 2, 7, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(347, 'HDR-20260304-F9106C', 3, 7, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(348, 'HDR-20260304-F914A9', 4, 7, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(349, 'HDR-20260304-F9193F', 5, 7, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(350, 'HDR-20260304-F91D55', 6, 7, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(351, 'HDR-20260304-F9214F', 7, 7, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(352, 'HDR-20260304-F9254F', 8, 7, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(353, 'HDR-20260304-F92965', 9, 7, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(354, 'HDR-20260304-F93E34', 10, 7, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(355, 'HDR-20260304-F94284', 11, 7, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(356, 'HDR-20260304-F946BB', 12, 7, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(357, 'HDR-20260304-F94ACA', 13, 7, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(358, 'HDR-20260304-F94F12', 14, 7, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(359, 'HDR-20260304-F95395', 15, 7, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(360, 'HDR-20260304-F957CB', 16, 7, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(361, 'HDR-20260304-F95BFC', 17, 7, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(362, 'HDR-20260304-F95FC9', 18, 7, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(363, 'HDR-20260304-F963E8', 19, 7, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(364, 'HDR-20260304-F967F4', 20, 7, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(365, 'HDR-20260304-F96BC5', 21, 7, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(366, 'HDR-20260304-F96FE5', 22, 7, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(367, 'HDR-20260304-F97429', 23, 7, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(368, 'HDR-20260304-F97813', 24, 7, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(369, 'HDR-20260304-F97C0F', 25, 7, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(370, 'HDR-20260304-F97FE2', 26, 7, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(371, 'HDR-20260304-F983B8', 27, 7, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(372, 'HDR-20260304-F987B0', 28, 7, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(373, 'HDR-20260304-F98BAA', 29, 7, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(374, 'HDR-20260304-F98FDE', 30, 7, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(375, 'HDR-20260304-F9944A', 31, 7, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(376, 'HDR-20260304-F99858', 32, 7, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(377, 'HDR-20260304-F99C63', 33, 7, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(378, 'HDR-20260304-F9A0C3', 34, 7, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(379, 'HDR-20260304-F9A538', 35, 7, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(380, 'HDR-20260304-F9A92C', 36, 7, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(381, 'HDR-20260304-F9AD2E', 37, 7, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(382, 'HDR-20260304-F9B1B1', 38, 7, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(383, 'HDR-20260304-F9B66B', 39, 7, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(384, 'HDR-20260304-F9BB05', 40, 7, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(385, 'HDR-20260304-F9BEF1', 41, 7, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(386, 'HDR-20260304-F9C2F2', 42, 7, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(387, 'HDR-20260304-F9C6C7', 43, 7, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:17:51', '2026-03-04 13:17:51'),
(388, 'HDR-20260304-F7D3CB', 1, 12, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(389, 'HDR-20260304-F7DAFF', 2, 12, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(390, 'HDR-20260304-F7DF37', 3, 12, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(391, 'HDR-20260304-F7E347', 4, 12, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(392, 'HDR-20260304-F7E73D', 5, 12, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(393, 'HDR-20260304-F7EB10', 6, 12, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(394, 'HDR-20260304-F7EEE2', 7, 12, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(395, 'HDR-20260304-F7F2A4', 8, 12, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(396, 'HDR-20260304-F7F6EE', 9, 12, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(397, 'HDR-20260304-F7FACB', 10, 12, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(398, 'HDR-20260304-F7FEC3', 11, 12, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(399, 'HDR-20260304-F802A0', 12, 12, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(400, 'HDR-20260304-F8065A', 13, 12, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(401, 'HDR-20260304-F80A9E', 14, 12, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(402, 'HDR-20260304-F80E82', 15, 12, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(403, 'HDR-20260304-F81237', 16, 12, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(404, 'HDR-20260304-F815DA', 17, 12, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(405, 'HDR-20260304-F81A73', 18, 12, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(406, 'HDR-20260304-F81F02', 19, 12, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(407, 'HDR-20260304-F8244A', 20, 12, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(408, 'HDR-20260304-F82861', 21, 12, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(409, 'HDR-20260304-F82C10', 22, 12, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(410, 'HDR-20260304-F82FCF', 23, 12, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(411, 'HDR-20260304-F83426', 24, 12, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(412, 'HDR-20260304-F838C5', 25, 12, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(413, 'HDR-20260304-F83CC7', 26, 12, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(414, 'HDR-20260304-F841CB', 27, 12, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(415, 'HDR-20260304-F845C6', 28, 12, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(416, 'HDR-20260304-F849DA', 29, 12, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(417, 'HDR-20260304-F84D8D', 30, 12, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(418, 'HDR-20260304-F85156', 31, 12, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(419, 'HDR-20260304-F855DD', 32, 12, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(420, 'HDR-20260304-F85A06', 33, 12, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(421, 'HDR-20260304-F85DF5', 34, 12, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(422, 'HDR-20260304-F861EF', 35, 12, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(423, 'HDR-20260304-F865D0', 36, 12, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(424, 'HDR-20260304-F8697F', 37, 12, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(425, 'HDR-20260304-F86D7D', 38, 12, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(426, 'HDR-20260304-F87192', 39, 12, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(427, 'HDR-20260304-F87544', 40, 12, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(428, 'HDR-20260304-F8796A', 41, 12, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(429, 'HDR-20260304-F87D5D', 42, 12, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(430, 'HDR-20260304-F8813A', 43, 12, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-04 13:46:07', '2026-03-06 10:16:11'),
(431, 'HDR-20260304-DA913D', 1, 13, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(432, 'HDR-20260304-DA9AB1', 2, 13, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(433, 'HDR-20260304-DAABDA', 3, 13, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(434, 'HDR-20260304-DAB0B7', 4, 13, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(435, 'HDR-20260304-DAB521', 5, 13, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(436, 'HDR-20260304-DAB9AC', 6, 13, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(437, 'HDR-20260304-DABDEB', 7, 13, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(438, 'HDR-20260304-DAC2C4', 8, 13, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(439, 'HDR-20260304-DAC74A', 9, 13, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(440, 'HDR-20260304-DACB98', 10, 13, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(441, 'HDR-20260304-DACFFE', 11, 13, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05');
INSERT INTO `kehadiran_kegiatan` (`id`, `kode_kehadiran`, `anggota_id`, `kegiatan_id`, `status_kehadiran`, `jumlah_denda`, `status_pembayaran`, `created_at`, `updated_at`) VALUES
(442, 'HDR-20260304-DAD4AE', 12, 13, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(443, 'HDR-20260304-DAD8BB', 13, 13, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(444, 'HDR-20260304-DADCE8', 14, 13, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(445, 'HDR-20260304-DAE141', 15, 13, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(446, 'HDR-20260304-DAE5BC', 16, 13, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(447, 'HDR-20260304-DAE9E2', 17, 13, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(448, 'HDR-20260304-DAEDDF', 18, 13, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(449, 'HDR-20260304-DAF22A', 19, 13, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(450, 'HDR-20260304-DAF6B9', 20, 13, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(451, 'HDR-20260304-DAFAD3', 21, 13, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(452, 'HDR-20260304-DAFF0C', 22, 13, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(453, 'HDR-20260304-DB0327', 23, 13, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(454, 'HDR-20260304-DB073D', 24, 13, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(455, 'HDR-20260304-DB0B38', 25, 13, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(456, 'HDR-20260304-DB0F18', 26, 13, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(457, 'HDR-20260304-DB13A8', 27, 13, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(458, 'HDR-20260304-DB1884', 28, 13, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(459, 'HDR-20260304-DB1D25', 29, 13, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(460, 'HDR-20260304-DB2121', 30, 13, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(461, 'HDR-20260304-DB2548', 31, 13, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(462, 'HDR-20260304-DB2934', 32, 13, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(463, 'HDR-20260304-DB2D02', 33, 13, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(464, 'HDR-20260304-DB315D', 34, 13, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(465, 'HDR-20260304-DB3612', 35, 13, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(466, 'HDR-20260304-DB3A21', 36, 13, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(467, 'HDR-20260304-DB3E86', 37, 13, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(468, 'HDR-20260304-DB42BF', 38, 13, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(469, 'HDR-20260304-DB46BE', 39, 13, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(470, 'HDR-20260304-DB4A9C', 40, 13, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(471, 'HDR-20260304-DB4E8C', 41, 13, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(472, 'HDR-20260304-DB5295', 42, 13, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(473, 'HDR-20260304-DB5696', 43, 13, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:50:05', '2026-03-04 13:50:05'),
(474, 'HDR-20260304-A8FA2C', 1, 14, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(475, 'HDR-20260304-A90270', 2, 14, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(476, 'HDR-20260304-A906B1', 3, 14, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(477, 'HDR-20260304-A90AE6', 4, 14, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(478, 'HDR-20260304-A90F5F', 5, 14, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(479, 'HDR-20260304-A913B5', 6, 14, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(480, 'HDR-20260304-A917F2', 7, 14, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(481, 'HDR-20260304-A91C6C', 8, 14, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(482, 'HDR-20260304-A920A7', 9, 14, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(483, 'HDR-20260304-A93031', 10, 14, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(484, 'HDR-20260304-A9353D', 11, 14, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(485, 'HDR-20260304-A939A0', 12, 14, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(486, 'HDR-20260304-A93DA4', 13, 14, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(487, 'HDR-20260304-A941B5', 14, 14, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(488, 'HDR-20260304-A945C1', 15, 14, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(489, 'HDR-20260304-A94AA7', 16, 14, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(490, 'HDR-20260304-A94EE2', 17, 14, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(491, 'HDR-20260304-A95348', 18, 14, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(492, 'HDR-20260304-A957EA', 19, 14, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(493, 'HDR-20260304-A95BE9', 20, 14, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(494, 'HDR-20260304-A95FEB', 21, 14, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(495, 'HDR-20260304-A96427', 22, 14, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(496, 'HDR-20260304-A96891', 23, 14, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(497, 'HDR-20260304-A96C8F', 24, 14, 'Hadir', 0, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(498, 'HDR-20260304-A9706E', 25, 14, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(499, 'HDR-20260304-A9748A', 26, 14, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(500, 'HDR-20260304-A97883', 27, 14, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(501, 'HDR-20260304-A97C71', 28, 14, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(502, 'HDR-20260304-A9806B', 29, 14, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(503, 'HDR-20260304-A9843B', 30, 14, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(504, 'HDR-20260304-A9887A', 31, 14, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(505, 'HDR-20260304-A98DD9', 32, 14, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(506, 'HDR-20260304-A99263', 33, 14, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(507, 'HDR-20260304-A99686', 34, 14, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(508, 'HDR-20260304-A99A59', 35, 14, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(509, 'HDR-20260304-A99E82', 36, 14, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(510, 'HDR-20260304-A9A271', 37, 14, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(511, 'HDR-20260304-A9A675', 38, 14, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(512, 'HDR-20260304-A9AAF2', 39, 14, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(513, 'HDR-20260304-A9AF17', 40, 14, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(514, 'HDR-20260304-A9B308', 41, 14, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(515, 'HDR-20260304-A9B70C', 42, 14, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(516, 'HDR-20260304-A9BB1C', 43, 14, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-04 13:51:38', '2026-03-04 13:51:38'),
(517, 'HDR-20260305-13DD67', 1, 15, 'Hadir', 0, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(518, 'HDR-20260305-13EAE4', 2, 15, 'Hadir', 0, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(519, 'HDR-20260305-13F184', 3, 15, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(520, 'HDR-20260305-13F7A5', 4, 15, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(521, 'HDR-20260305-13FCF2', 5, 15, 'Hadir', 0, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(522, 'HDR-20260305-14024B', 6, 15, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(523, 'HDR-20260305-14073C', 7, 15, 'Hadir', 0, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(524, 'HDR-20260305-140D70', 8, 15, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(525, 'HDR-20260305-141411', 9, 15, 'Hadir', 0, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(526, 'HDR-20260305-1419B9', 10, 15, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(527, 'HDR-20260305-141F0E', 11, 15, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(528, 'HDR-20260305-142476', 12, 15, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(529, 'HDR-20260305-1429DD', 13, 15, 'Hadir', 0, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(530, 'HDR-20260305-14319F', 14, 15, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(531, 'HDR-20260305-143804', 15, 15, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(532, 'HDR-20260305-143D63', 16, 15, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(533, 'HDR-20260305-1442C6', 17, 15, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(534, 'HDR-20260305-14486A', 18, 15, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(535, 'HDR-20260305-144EA5', 19, 15, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(536, 'HDR-20260305-14549A', 20, 15, 'Hadir', 0, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(537, 'HDR-20260305-1459EF', 21, 15, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(538, 'HDR-20260305-146EC3', 22, 15, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(539, 'HDR-20260305-1475E9', 23, 15, 'Hadir', 0, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(540, 'HDR-20260305-147B22', 24, 15, 'Hadir', 0, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(541, 'HDR-20260305-14801D', 25, 15, 'Hadir', 0, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(542, 'HDR-20260305-148508', 26, 15, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(543, 'HDR-20260305-1489D3', 27, 15, 'Hadir', 0, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(544, 'HDR-20260305-148F6D', 28, 15, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(545, 'HDR-20260305-14953C', 29, 15, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(546, 'HDR-20260305-149A85', 30, 15, 'Hadir', 0, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(547, 'HDR-20260305-149F74', 31, 15, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(548, 'HDR-20260305-14A466', 32, 15, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(549, 'HDR-20260305-14A98D', 33, 15, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(550, 'HDR-20260305-14AF24', 34, 15, 'Hadir', 0, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(551, 'HDR-20260305-14B503', 35, 15, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(552, 'HDR-20260305-14BA83', 36, 15, 'Hadir', 0, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(553, 'HDR-20260305-14BF62', 37, 15, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(554, 'HDR-20260305-14C475', 38, 15, 'Hadir', 0, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(555, 'HDR-20260305-14C941', 39, 15, 'Hadir', 0, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(556, 'HDR-20260305-14CE97', 40, 15, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(557, 'HDR-20260305-14D3A7', 41, 15, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(558, 'HDR-20260305-14D8E4', 42, 15, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(559, 'HDR-20260305-14DE0D', 43, 15, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-05 00:17:21', '2026-03-05 00:17:21'),
(560, 'HDR-20260306-A76AB7', 1, 16, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(561, 'HDR-20260306-A77845', 2, 16, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(562, 'HDR-20260306-A77DE2', 3, 16, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(563, 'HDR-20260306-A78257', 4, 16, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(564, 'HDR-20260306-A78D7E', 5, 16, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(565, 'HDR-20260306-A792FC', 6, 16, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(566, 'HDR-20260306-A797BB', 7, 16, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(567, 'HDR-20260306-A79D1D', 8, 16, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(568, 'HDR-20260306-A7A2B8', 9, 16, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(569, 'HDR-20260306-A7A7C4', 10, 16, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(570, 'HDR-20260306-A7AD05', 11, 16, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(571, 'HDR-20260306-A7B1BC', 12, 16, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(572, 'HDR-20260306-A7B694', 13, 16, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(573, 'HDR-20260306-A7BAEC', 14, 16, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(574, 'HDR-20260306-A7BF81', 15, 16, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(575, 'HDR-20260306-A7C41A', 16, 16, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(576, 'HDR-20260306-A7C8DA', 17, 16, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(577, 'HDR-20260306-A7CD2B', 18, 16, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(578, 'HDR-20260306-A7D18E', 19, 16, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(579, 'HDR-20260306-A7D5FC', 20, 16, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(580, 'HDR-20260306-A7DA93', 21, 16, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(581, 'HDR-20260306-A7DF7F', 22, 16, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(582, 'HDR-20260306-A7E510', 23, 16, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(583, 'HDR-20260306-A7EAA1', 24, 16, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(584, 'HDR-20260306-A7EF6B', 25, 16, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(585, 'HDR-20260306-A7F4B4', 26, 16, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(586, 'HDR-20260306-A7F99F', 27, 16, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(587, 'HDR-20260306-A7FE0E', 28, 16, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(588, 'HDR-20260306-A80328', 29, 16, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(589, 'HDR-20260306-A80881', 30, 16, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(590, 'HDR-20260306-A80CC8', 31, 16, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(591, 'HDR-20260306-A811A1', 32, 16, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(592, 'HDR-20260306-A81601', 33, 16, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(593, 'HDR-20260306-A81AA2', 34, 16, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(594, 'HDR-20260306-A81F5B', 35, 16, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(595, 'HDR-20260306-A8246A', 36, 16, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(596, 'HDR-20260306-A82910', 37, 16, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(597, 'HDR-20260306-A82D63', 38, 16, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(598, 'HDR-20260306-A831A3', 39, 16, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(599, 'HDR-20260306-A83646', 40, 16, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(600, 'HDR-20260306-A83ADA', 41, 16, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(601, 'HDR-20260306-A83EFD', 42, 16, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(602, 'HDR-20260306-A843C8', 43, 16, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:00:58', '2026-03-06 09:05:23'),
(603, 'HDR-20260306-44E808', 1, 17, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(604, 'HDR-20260306-44F29B', 2, 17, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(605, 'HDR-20260306-44F767', 3, 17, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(606, 'HDR-20260306-44FC1C', 4, 17, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(607, 'HDR-20260306-450062', 5, 17, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(608, 'HDR-20260306-4504AB', 6, 17, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(609, 'HDR-20260306-450919', 7, 17, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(610, 'HDR-20260306-450E78', 8, 17, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(611, 'HDR-20260306-451340', 9, 17, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(612, 'HDR-20260306-4517E9', 10, 17, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(613, 'HDR-20260306-451C67', 11, 17, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(614, 'HDR-20260306-452172', 12, 17, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(615, 'HDR-20260306-45259C', 13, 17, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(616, 'HDR-20260306-4529B7', 14, 17, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(617, 'HDR-20260306-452E61', 15, 17, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(618, 'HDR-20260306-453283', 16, 17, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(619, 'HDR-20260306-453705', 17, 17, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(620, 'HDR-20260306-453B47', 18, 17, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(621, 'HDR-20260306-453F7F', 19, 17, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(622, 'HDR-20260306-4543B8', 20, 17, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(623, 'HDR-20260306-4547C8', 21, 17, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(624, 'HDR-20260306-454C53', 22, 17, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(625, 'HDR-20260306-4551AA', 23, 17, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(626, 'HDR-20260306-455605', 24, 17, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(627, 'HDR-20260306-455A7D', 25, 17, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(628, 'HDR-20260306-455EC1', 26, 17, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(629, 'HDR-20260306-45631B', 27, 17, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(630, 'HDR-20260306-456717', 28, 17, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(631, 'HDR-20260306-456B69', 29, 17, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(632, 'HDR-20260306-457002', 30, 17, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(633, 'HDR-20260306-4574C3', 31, 17, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(634, 'HDR-20260306-457985', 32, 17, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(635, 'HDR-20260306-457DB1', 33, 17, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(636, 'HDR-20260306-4581CC', 34, 17, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(637, 'HDR-20260306-4585F2', 35, 17, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(638, 'HDR-20260306-458A27', 36, 17, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(639, 'HDR-20260306-458EF0', 37, 17, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(640, 'HDR-20260306-459349', 38, 17, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(641, 'HDR-20260306-459767', 39, 17, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(642, 'HDR-20260306-459B8D', 40, 17, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(643, 'HDR-20260306-459FF0', 41, 17, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(644, 'HDR-20260306-45A408', 42, 17, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(645, 'HDR-20260306-45A81B', 43, 17, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:05:24', '2026-03-06 09:05:59'),
(646, 'HDR-20260306-97D7F5', 1, 18, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(647, 'HDR-20260306-97E674', 2, 18, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(648, 'HDR-20260306-97ECF7', 3, 18, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(649, 'HDR-20260306-97F43A', 4, 18, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(650, 'HDR-20260306-97FA02', 5, 18, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(651, 'HDR-20260306-9802C6', 6, 18, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(652, 'HDR-20260306-980930', 7, 18, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(653, 'HDR-20260306-981125', 8, 18, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(654, 'HDR-20260306-9817C4', 9, 18, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(655, 'HDR-20260306-981E3D', 10, 18, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(656, 'HDR-20260306-9824D7', 11, 18, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(657, 'HDR-20260306-982B6A', 12, 18, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(658, 'HDR-20260306-983236', 13, 18, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(659, 'HDR-20260306-983C0E', 14, 18, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(660, 'HDR-20260306-98425F', 15, 18, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(661, 'HDR-20260306-98492B', 16, 18, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(662, 'HDR-20260306-984F4B', 17, 18, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(663, 'HDR-20260306-9856AF', 18, 18, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(664, 'HDR-20260306-985D10', 19, 18, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(665, 'HDR-20260306-986554', 20, 18, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(666, 'HDR-20260306-986BEB', 21, 18, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(667, 'HDR-20260306-98715E', 22, 18, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(668, 'HDR-20260306-9877E3', 23, 18, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(669, 'HDR-20260306-987D88', 24, 18, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(670, 'HDR-20260306-9882FC', 25, 18, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(671, 'HDR-20260306-98887C', 26, 18, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(672, 'HDR-20260306-989DF5', 27, 18, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(673, 'HDR-20260306-98A4E7', 28, 18, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(674, 'HDR-20260306-98AAFC', 29, 18, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(675, 'HDR-20260306-98B067', 30, 18, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(676, 'HDR-20260306-98B5BB', 31, 18, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(677, 'HDR-20260306-98BBA1', 32, 18, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(678, 'HDR-20260306-98C0C4', 33, 18, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(679, 'HDR-20260306-98C630', 34, 18, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(680, 'HDR-20260306-98CC08', 35, 18, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(681, 'HDR-20260306-98D29F', 36, 18, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(682, 'HDR-20260306-98DE86', 37, 18, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(683, 'HDR-20260306-98E717', 38, 18, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(684, 'HDR-20260306-98EF28', 39, 18, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(685, 'HDR-20260306-98F6A0', 40, 18, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(686, 'HDR-20260306-98FE3F', 41, 18, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(687, 'HDR-20260306-99040E', 42, 18, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(688, 'HDR-20260306-990B35', 43, 18, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:09', '2026-03-07 13:12:52'),
(689, 'HDR-20260306-A3C6F4', 1, 19, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(690, 'HDR-20260306-A3D626', 2, 19, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(691, 'HDR-20260306-A3DD24', 3, 19, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(692, 'HDR-20260306-A3E40B', 4, 19, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(693, 'HDR-20260306-A3EA42', 5, 19, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(694, 'HDR-20260306-A3F0B4', 6, 19, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(695, 'HDR-20260306-A3F6B6', 7, 19, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(696, 'HDR-20260306-A3FE91', 8, 19, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(697, 'HDR-20260306-A40569', 9, 19, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(698, 'HDR-20260306-A40BA0', 10, 19, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(699, 'HDR-20260306-A411FB', 11, 19, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(700, 'HDR-20260306-A41800', 12, 19, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(701, 'HDR-20260306-A41FE0', 13, 19, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(702, 'HDR-20260306-A426BE', 14, 19, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(703, 'HDR-20260306-A42D1A', 15, 19, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(704, 'HDR-20260306-A433F6', 16, 19, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(705, 'HDR-20260306-A439E1', 17, 19, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(706, 'HDR-20260306-A4402E', 18, 19, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(707, 'HDR-20260306-A44670', 19, 19, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(708, 'HDR-20260306-A44C48', 20, 19, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(709, 'HDR-20260306-A45200', 21, 19, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(710, 'HDR-20260306-A457EA', 22, 19, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(711, 'HDR-20260306-A45D78', 23, 19, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(712, 'HDR-20260306-A4645C', 24, 19, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(713, 'HDR-20260306-A46A8F', 25, 19, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(714, 'HDR-20260306-A4707E', 26, 19, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(715, 'HDR-20260306-A476D4', 27, 19, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(716, 'HDR-20260306-A47D02', 28, 19, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(717, 'HDR-20260306-A48368', 29, 19, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(718, 'HDR-20260306-A48932', 30, 19, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(719, 'HDR-20260306-A48EFC', 31, 19, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(720, 'HDR-20260306-A49770', 32, 19, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(721, 'HDR-20260306-A49DB3', 33, 19, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(722, 'HDR-20260306-A4A54E', 34, 19, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(723, 'HDR-20260306-A4AC4D', 35, 19, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(724, 'HDR-20260306-A4B39F', 36, 19, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(725, 'HDR-20260306-A4B9BE', 37, 19, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(726, 'HDR-20260306-A4C0EC', 38, 19, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(727, 'HDR-20260306-A4C985', 39, 19, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(728, 'HDR-20260306-A4CFAE', 40, 19, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(729, 'HDR-20260306-A4D875', 41, 19, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(730, 'HDR-20260306-A4DFF2', 42, 19, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(731, 'HDR-20260306-A4EB7E', 43, 19, 'Hadir', 0, 'belum_bayar', '2026-03-06 09:12:10', '2026-03-07 13:12:19'),
(732, 'HDR-20260307-C668BE', 1, 20, 'Hadir', 0, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(733, 'HDR-20260307-C678EB', 2, 20, 'Hadir', 0, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(734, 'HDR-20260307-C67F2D', 3, 20, 'Hadir', 0, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(735, 'HDR-20260307-C684AC', 4, 20, 'Hadir', 0, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(736, 'HDR-20260307-C68A3E', 5, 20, 'Hadir', 0, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(737, 'HDR-20260307-C68FCC', 6, 20, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(738, 'HDR-20260307-C69581', 7, 20, 'Hadir', 0, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(739, 'HDR-20260307-C69B10', 8, 20, 'Hadir', 0, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(740, 'HDR-20260307-C6A12D', 9, 20, 'Hadir', 0, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(741, 'HDR-20260307-C6A6E9', 10, 20, 'Hadir', 0, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(742, 'HDR-20260307-C6AC9D', 11, 20, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(743, 'HDR-20260307-C6B237', 12, 20, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(744, 'HDR-20260307-C6B7E1', 13, 20, 'Hadir', 0, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(745, 'HDR-20260307-C6BDD2', 14, 20, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(746, 'HDR-20260307-C6C36A', 15, 20, 'Hadir', 0, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(747, 'HDR-20260307-C6C97F', 16, 20, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(748, 'HDR-20260307-C6CF71', 17, 20, 'Hadir', 0, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(749, 'HDR-20260307-C6DE44', 18, 20, 'Hadir', 0, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(750, 'HDR-20260307-C6ED1D', 19, 20, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(751, 'HDR-20260307-C6F4CD', 20, 20, 'Hadir', 0, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(752, 'HDR-20260307-C6FB5D', 21, 20, 'Hadir', 0, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(753, 'HDR-20260307-C702BC', 22, 20, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(754, 'HDR-20260307-C708C2', 23, 20, 'Hadir', 0, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(755, 'HDR-20260307-C70E7E', 24, 20, 'Hadir', 0, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(756, 'HDR-20260307-C71403', 25, 20, 'Hadir', 0, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(757, 'HDR-20260307-C71989', 26, 20, 'Hadir', 0, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(758, 'HDR-20260307-C71F57', 27, 20, 'Hadir', 0, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(759, 'HDR-20260307-C727EF', 28, 20, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(760, 'HDR-20260307-C72DF4', 29, 20, 'Hadir', 0, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(761, 'HDR-20260307-C73367', 30, 20, 'Hadir', 0, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(762, 'HDR-20260307-C738DC', 31, 20, 'Hadir', 0, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(763, 'HDR-20260307-C7404F', 32, 20, 'Hadir', 0, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(764, 'HDR-20260307-C74C04', 33, 20, 'Hadir', 0, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(765, 'HDR-20260307-C75639', 34, 20, 'Hadir', 0, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(766, 'HDR-20260307-C75E0F', 35, 20, 'Hadir', 0, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(767, 'HDR-20260307-C7650A', 36, 20, 'Hadir', 0, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(768, 'HDR-20260307-C76DFF', 37, 20, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(769, 'HDR-20260307-C77350', 38, 20, 'Hadir', 0, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(770, 'HDR-20260307-C778D2', 39, 20, 'Hadir', 0, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(771, 'HDR-20260307-C77E52', 40, 20, 'Hadir', 0, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(772, 'HDR-20260307-C783F7', 41, 20, 'Hadir', 0, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(773, 'HDR-20260307-C789C6', 42, 20, 'Hadir', 0, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(774, 'HDR-20260307-C78F9A', 43, 20, 'Hadir', 0, 'belum_bayar', '2026-03-07 13:11:56', '2026-03-07 13:11:56'),
(775, 'HDR-20260312-E20A28', 1, 21, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(776, 'HDR-20260312-E2135E', 2, 21, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(777, 'HDR-20260312-E21951', 3, 21, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(778, 'HDR-20260312-E21E7C', 4, 21, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(779, 'HDR-20260312-E22358', 5, 21, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(780, 'HDR-20260312-E227BF', 6, 21, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(781, 'HDR-20260312-E22C10', 7, 21, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(782, 'HDR-20260312-E2306E', 8, 21, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(783, 'HDR-20260312-E23671', 9, 21, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(784, 'HDR-20260312-E23B62', 10, 21, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(785, 'HDR-20260312-E2401B', 11, 21, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(786, 'HDR-20260312-E244C9', 12, 21, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(787, 'HDR-20260312-E2490F', 13, 21, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(788, 'HDR-20260312-E24D3B', 14, 21, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(789, 'HDR-20260312-E257AA', 15, 21, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(790, 'HDR-20260312-E25C65', 16, 21, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(791, 'HDR-20260312-E260B9', 17, 21, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(792, 'HDR-20260312-E26535', 18, 21, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(793, 'HDR-20260312-E269B6', 19, 21, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(794, 'HDR-20260312-E27C1C', 20, 21, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(795, 'HDR-20260312-E281B7', 21, 21, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(796, 'HDR-20260312-E28623', 22, 21, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(797, 'HDR-20260312-E28A9B', 23, 21, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(798, 'HDR-20260312-E28ED5', 24, 21, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(799, 'HDR-20260312-E29349', 25, 21, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(800, 'HDR-20260312-E29831', 26, 21, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(801, 'HDR-20260312-E29C75', 27, 21, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(802, 'HDR-20260312-E2A0DC', 28, 21, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(803, 'HDR-20260312-E2A521', 29, 21, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(804, 'HDR-20260312-E2A969', 30, 21, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(805, 'HDR-20260312-E2ADA8', 31, 21, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(806, 'HDR-20260312-E2B1A8', 32, 21, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(807, 'HDR-20260312-E2B705', 33, 21, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(808, 'HDR-20260312-E2BC4C', 34, 21, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(809, 'HDR-20260312-E2C0A0', 35, 21, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(810, 'HDR-20260312-E2C4A6', 36, 21, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(811, 'HDR-20260312-E2C8B9', 37, 21, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(812, 'HDR-20260312-E2CCC5', 38, 21, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(813, 'HDR-20260312-E2D0E4', 39, 21, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(814, 'HDR-20260312-E2D504', 40, 21, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(815, 'HDR-20260312-E2D919', 41, 21, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(816, 'HDR-20260312-E2DD4B', 42, 21, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(817, 'HDR-20260312-E2E147', 43, 21, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(818, 'HDR-20260312-EA92FD', 1, 22, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(819, 'HDR-20260312-EA9C41', 2, 22, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(820, 'HDR-20260312-EAA190', 3, 22, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(821, 'HDR-20260312-EAA60B', 4, 22, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(822, 'HDR-20260312-EAAA54', 5, 22, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(823, 'HDR-20260312-EAAE88', 6, 22, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(824, 'HDR-20260312-EAB2D7', 7, 22, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(825, 'HDR-20260312-EAB747', 8, 22, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(826, 'HDR-20260312-EABBF7', 9, 22, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(827, 'HDR-20260312-EAC085', 10, 22, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(828, 'HDR-20260312-EAC50B', 11, 22, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(829, 'HDR-20260312-EAC9B2', 12, 22, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(830, 'HDR-20260312-EACE29', 13, 22, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(831, 'HDR-20260312-EAD26B', 14, 22, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(832, 'HDR-20260312-EAD6AF', 15, 22, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(833, 'HDR-20260312-EADB99', 16, 22, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(834, 'HDR-20260312-EAE010', 17, 22, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(835, 'HDR-20260312-EAE477', 18, 22, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(836, 'HDR-20260312-EAE8D7', 19, 22, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(837, 'HDR-20260312-EAED41', 20, 22, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(838, 'HDR-20260312-EAF18E', 21, 22, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(839, 'HDR-20260312-EAF604', 22, 22, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(840, 'HDR-20260312-EAFA30', 23, 22, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(841, 'HDR-20260312-EAFEC3', 24, 22, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(842, 'HDR-20260312-EB03CF', 25, 22, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(843, 'HDR-20260312-EB0839', 26, 22, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(844, 'HDR-20260312-EB0C7A', 27, 22, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(845, 'HDR-20260312-EB10B2', 28, 22, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(846, 'HDR-20260312-EB14CB', 29, 22, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(847, 'HDR-20260312-EB1A06', 30, 22, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(848, 'HDR-20260312-EB1F63', 31, 22, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(849, 'HDR-20260312-EB23CE', 32, 22, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(850, 'HDR-20260312-EB2815', 33, 22, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(851, 'HDR-20260312-EB2C74', 34, 22, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(852, 'HDR-20260312-EB30F6', 35, 22, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(853, 'HDR-20260312-EB353F', 36, 22, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(854, 'HDR-20260312-EB3A12', 37, 22, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(855, 'HDR-20260312-EB3F06', 38, 22, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(856, 'HDR-20260312-EB4355', 39, 22, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(857, 'HDR-20260312-EB47F2', 40, 22, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(858, 'HDR-20260312-EB4C36', 41, 22, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(859, 'HDR-20260312-EB506B', 42, 22, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(860, 'HDR-20260312-EB548C', 43, 22, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:09:02', '2026-03-12 09:09:02'),
(861, 'HDR-20260312-C130C1', 1, 23, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(862, 'HDR-20260312-C13975', 2, 23, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(863, 'HDR-20260312-C14A7F', 3, 23, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(864, 'HDR-20260312-C15017', 4, 23, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(865, 'HDR-20260312-C155C6', 5, 23, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(866, 'HDR-20260312-C15A7B', 6, 23, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(867, 'HDR-20260312-C15F08', 7, 23, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(868, 'HDR-20260312-C1636F', 8, 23, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(869, 'HDR-20260312-C167EF', 9, 23, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(870, 'HDR-20260312-C16C5A', 10, 23, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(871, 'HDR-20260312-C17158', 11, 23, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(872, 'HDR-20260312-C17710', 12, 23, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(873, 'HDR-20260312-C17BA5', 13, 23, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(874, 'HDR-20260312-C17FFC', 14, 23, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(875, 'HDR-20260312-C184FB', 15, 23, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(876, 'HDR-20260312-C1897D', 16, 23, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(877, 'HDR-20260312-C18DB2', 17, 23, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(878, 'HDR-20260312-C19339', 18, 23, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(879, 'HDR-20260312-C19889', 19, 23, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(880, 'HDR-20260312-C19D2A', 20, 23, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(881, 'HDR-20260312-C1A15F', 21, 23, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36');
INSERT INTO `kehadiran_kegiatan` (`id`, `kode_kehadiran`, `anggota_id`, `kegiatan_id`, `status_kehadiran`, `jumlah_denda`, `status_pembayaran`, `created_at`, `updated_at`) VALUES
(882, 'HDR-20260312-C1A5AE', 22, 23, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(883, 'HDR-20260312-C1A9D7', 23, 23, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(884, 'HDR-20260312-C1ADE3', 24, 23, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(885, 'HDR-20260312-C1B2A4', 25, 23, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(886, 'HDR-20260312-C1B758', 26, 23, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(887, 'HDR-20260312-C1BBE8', 27, 23, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(888, 'HDR-20260312-C1C03A', 28, 23, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(889, 'HDR-20260312-C1C4B2', 29, 23, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(890, 'HDR-20260312-C1C8E1', 30, 23, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(891, 'HDR-20260312-C1CCE5', 31, 23, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(892, 'HDR-20260312-C1D1EE', 32, 23, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(893, 'HDR-20260312-C1D718', 33, 23, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(894, 'HDR-20260312-C1DBEB', 34, 23, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(895, 'HDR-20260312-C1E039', 35, 23, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(896, 'HDR-20260312-C1E441', 36, 23, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(897, 'HDR-20260312-C1E872', 37, 23, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(898, 'HDR-20260312-C1EC5C', 38, 23, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(899, 'HDR-20260312-C1F0AA', 39, 23, 'Hadir', 0, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(900, 'HDR-20260312-C1F6CC', 40, 23, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(901, 'HDR-20260312-C1FB23', 41, 23, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(902, 'HDR-20260312-C1FF32', 42, 23, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(903, 'HDR-20260312-C20377', 43, 23, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-12 09:10:36', '2026-03-12 09:10:36'),
(904, 'HDR-20260324-6942A5', 1, 24, 'Hadir', 0, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(905, 'HDR-20260324-6957F0', 2, 24, 'Hadir', 0, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(906, 'HDR-20260324-696790', 3, 24, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(907, 'HDR-20260324-69762F', 4, 24, 'Hadir', 0, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(908, 'HDR-20260324-6984B4', 5, 24, 'Hadir', 0, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(909, 'HDR-20260324-69935C', 6, 24, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(910, 'HDR-20260324-69A2BA', 7, 24, 'Hadir', 0, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(911, 'HDR-20260324-69B3B4', 8, 24, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(912, 'HDR-20260324-69C3B2', 9, 24, 'Hadir', 0, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(913, 'HDR-20260324-69D41F', 10, 24, 'Hadir', 0, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(914, 'HDR-20260324-69E3A9', 11, 24, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(915, 'HDR-20260324-69F3F0', 12, 24, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(916, 'HDR-20260324-6A0362', 13, 24, 'Hadir', 0, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(917, 'HDR-20260324-6A1254', 14, 24, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(918, 'HDR-20260324-6A224D', 15, 24, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(919, 'HDR-20260324-6A326C', 16, 24, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(920, 'HDR-20260324-6A4130', 17, 24, 'Hadir', 0, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(921, 'HDR-20260324-6A4F48', 18, 24, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(922, 'HDR-20260324-6A5DE0', 19, 24, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(923, 'HDR-20260324-6A6BB1', 20, 24, 'Hadir', 0, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(924, 'HDR-20260324-6A7875', 21, 24, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(925, 'HDR-20260324-6A871A', 22, 24, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(926, 'HDR-20260324-6A9420', 23, 24, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(927, 'HDR-20260324-6AA235', 24, 24, 'Hadir', 0, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(928, 'HDR-20260324-6AAF30', 25, 24, 'Hadir', 0, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(929, 'HDR-20260324-6ABDA0', 26, 24, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(930, 'HDR-20260324-6AE1AE', 27, 24, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(931, 'HDR-20260324-6AEF5E', 28, 24, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(932, 'HDR-20260324-6AFEE6', 29, 24, 'Hadir', 0, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(933, 'HDR-20260324-6B0FF5', 30, 24, 'Hadir', 0, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(934, 'HDR-20260324-6B207A', 31, 24, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(935, 'HDR-20260324-6B3090', 32, 24, 'Hadir', 0, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(936, 'HDR-20260324-6B41AA', 33, 24, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(937, 'HDR-20260324-6B5213', 34, 24, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(938, 'HDR-20260324-6B62D3', 35, 24, 'Hadir', 0, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(939, 'HDR-20260324-6B8118', 36, 24, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(940, 'HDR-20260324-6B9200', 37, 24, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(941, 'HDR-20260324-6B9FC2', 38, 24, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(942, 'HDR-20260324-6BAD3C', 39, 24, 'Hadir', 0, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(943, 'HDR-20260324-6BB9A1', 40, 24, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(944, 'HDR-20260324-6BC70E', 41, 24, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(945, 'HDR-20260324-6BD49B', 42, 24, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(946, 'HDR-20260324-6BE1FE', 43, 24, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-24 00:21:42', '2026-03-24 00:21:55'),
(947, 'HDR-20260324-6F2D47', 1, 25, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(948, 'HDR-20260324-7014B6', 2, 25, 'Hadir', 0, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(949, 'HDR-20260324-702BB6', 3, 25, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(950, 'HDR-20260324-7041D2', 4, 25, 'Hadir', 0, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(951, 'HDR-20260324-705114', 5, 25, 'Hadir', 0, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(952, 'HDR-20260324-705FD1', 6, 25, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(953, 'HDR-20260324-706E76', 7, 25, 'Hadir', 0, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(954, 'HDR-20260324-707CF3', 8, 25, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(955, 'HDR-20260324-709123', 9, 25, 'Hadir', 0, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(956, 'HDR-20260324-70A35D', 10, 25, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(957, 'HDR-20260324-70B0BE', 11, 25, 'Hadir', 0, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(958, 'HDR-20260324-70CDF4', 12, 25, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(959, 'HDR-20260324-70F4E0', 13, 25, 'Hadir', 0, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(960, 'HDR-20260324-711808', 14, 25, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(961, 'HDR-20260324-713756', 15, 25, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(962, 'HDR-20260324-71623E', 16, 25, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(963, 'HDR-20260324-718573', 17, 25, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(964, 'HDR-20260324-71B060', 18, 25, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(965, 'HDR-20260324-71CEC2', 19, 25, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(966, 'HDR-20260324-71DD2C', 20, 25, 'Hadir', 0, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(967, 'HDR-20260324-71E9E0', 21, 25, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(968, 'HDR-20260324-71F6EC', 22, 25, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(969, 'HDR-20260324-7203B0', 23, 25, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(970, 'HDR-20260324-721076', 24, 25, 'Hadir', 0, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(971, 'HDR-20260324-721D10', 25, 25, 'Hadir', 0, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(972, 'HDR-20260324-722C28', 26, 25, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(973, 'HDR-20260324-723967', 27, 25, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(974, 'HDR-20260324-726814', 28, 25, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(975, 'HDR-20260324-728F1A', 29, 25, 'Hadir', 0, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(976, 'HDR-20260324-72B253', 30, 25, 'Hadir', 0, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(977, 'HDR-20260324-72DD54', 31, 25, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(978, 'HDR-20260324-730C3E', 32, 25, 'Hadir', 0, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(979, 'HDR-20260324-733B1F', 33, 25, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(980, 'HDR-20260324-735754', 34, 25, 'Hadir', 0, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(981, 'HDR-20260324-73670C', 35, 25, 'Hadir', 0, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(982, 'HDR-20260324-737641', 36, 25, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(983, 'HDR-20260324-73866F', 37, 25, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(984, 'HDR-20260324-73A367', 38, 25, 'Hadir', 0, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(985, 'HDR-20260324-73B3CB', 39, 25, 'Hadir', 0, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(986, 'HDR-20260324-73C5DB', 40, 25, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(987, 'HDR-20260324-73EC6D', 41, 25, 'Hadir', 0, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(988, 'HDR-20260324-7419BC', 42, 25, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(989, 'HDR-20260324-743420', 43, 25, 'Tidak Hadir', 10000, 'belum_bayar', '2026-03-24 13:23:03', '2026-03-24 13:23:03'),
(990, 'HDR-20260330-BCCD50', 1, 26, 'Hadir', 0, 'belum_bayar', '2026-03-30 05:56:11', '2026-03-30 06:31:53'),
(991, 'HDR-20260330-BCDD2B', 2, 26, 'Hadir', 0, 'belum_bayar', '2026-03-30 05:56:11', '2026-03-30 06:31:53'),
(992, 'HDR-20260330-BCE98E', 3, 26, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-30 05:56:11', '2026-03-30 06:31:53'),
(993, 'HDR-20260330-BCF5E3', 4, 26, 'Hadir', 0, 'belum_bayar', '2026-03-30 05:56:11', '2026-03-30 06:31:53'),
(994, 'HDR-20260330-BD077A', 5, 26, 'Hadir', 0, 'belum_bayar', '2026-03-30 05:56:11', '2026-03-30 06:31:53'),
(995, 'HDR-20260330-BD1CBE', 6, 26, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-30 05:56:11', '2026-03-30 06:31:53'),
(996, 'HDR-20260330-BD2C8A', 7, 26, 'Hadir', 0, 'belum_bayar', '2026-03-30 05:56:11', '2026-03-30 06:31:53'),
(997, 'HDR-20260330-BD3C8C', 8, 26, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-30 05:56:11', '2026-03-30 06:31:53'),
(998, 'HDR-20260330-BD4B5D', 9, 26, 'Hadir', 0, 'belum_bayar', '2026-03-30 05:56:11', '2026-03-30 06:31:53'),
(999, 'HDR-20260330-BD5A9B', 10, 26, 'Hadir', 0, 'belum_bayar', '2026-03-30 05:56:11', '2026-03-30 06:31:53'),
(1000, 'HDR-20260330-BD687F', 11, 26, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-30 05:56:11', '2026-03-30 06:31:53'),
(1001, 'HDR-20260330-BD767E', 12, 26, 'Hadir', 0, 'belum_bayar', '2026-03-30 05:56:11', '2026-03-30 06:31:53'),
(1002, 'HDR-20260330-BD8535', 13, 26, 'Hadir', 0, 'belum_bayar', '2026-03-30 05:56:11', '2026-03-30 06:31:53'),
(1003, 'HDR-20260330-BD9426', 14, 26, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-30 05:56:11', '2026-03-30 06:31:53'),
(1004, 'HDR-20260330-BDA3A4', 15, 26, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-30 05:56:11', '2026-03-30 06:31:53'),
(1005, 'HDR-20260330-BDB223', 16, 26, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-30 05:56:11', '2026-03-30 06:31:53'),
(1006, 'HDR-20260330-BDC0E0', 17, 26, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-30 05:56:11', '2026-03-30 06:31:53'),
(1007, 'HDR-20260330-BDCED7', 18, 26, 'Hadir', 0, 'belum_bayar', '2026-03-30 05:56:11', '2026-03-30 06:31:53'),
(1008, 'HDR-20260330-BDDD59', 19, 26, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-30 05:56:11', '2026-03-30 06:31:53'),
(1009, 'HDR-20260330-BDEA75', 20, 26, 'Hadir', 0, 'belum_bayar', '2026-03-30 05:56:11', '2026-03-30 06:31:53'),
(1010, 'HDR-20260330-BDF8AE', 21, 26, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-30 05:56:11', '2026-03-30 06:31:53'),
(1011, 'HDR-20260330-BE060B', 22, 26, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-30 05:56:11', '2026-03-30 06:31:53'),
(1012, 'HDR-20260330-BE1415', 23, 26, 'Hadir', 0, 'belum_bayar', '2026-03-30 05:56:11', '2026-03-30 06:31:53'),
(1013, 'HDR-20260330-BE22FE', 24, 26, 'Hadir', 0, 'belum_bayar', '2026-03-30 05:56:11', '2026-03-30 06:31:53'),
(1014, 'HDR-20260330-BE7BC4', 25, 26, 'Hadir', 0, 'belum_bayar', '2026-03-30 05:56:11', '2026-03-30 06:31:53'),
(1015, 'HDR-20260330-BE8CB1', 26, 26, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-30 05:56:11', '2026-03-30 06:31:53'),
(1016, 'HDR-20260330-BE9D9C', 27, 26, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-30 05:56:11', '2026-03-30 06:31:53'),
(1017, 'HDR-20260330-BEAC3C', 28, 26, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-30 05:56:11', '2026-03-30 06:31:53'),
(1018, 'HDR-20260330-BEBB47', 29, 26, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-30 05:56:11', '2026-03-30 06:31:53'),
(1019, 'HDR-20260330-BEC941', 30, 26, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-30 05:56:11', '2026-03-30 06:31:53'),
(1020, 'HDR-20260330-BED79D', 31, 26, 'Hadir', 0, 'belum_bayar', '2026-03-30 05:56:11', '2026-03-30 06:31:53'),
(1021, 'HDR-20260330-BEE636', 32, 26, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-30 05:56:11', '2026-03-30 06:31:53'),
(1022, 'HDR-20260330-BEF577', 33, 26, 'Hadir', 0, 'belum_bayar', '2026-03-30 05:56:11', '2026-03-30 06:31:53'),
(1023, 'HDR-20260330-BF035F', 34, 26, 'Hadir', 0, 'belum_bayar', '2026-03-30 05:56:11', '2026-03-30 06:31:53'),
(1024, 'HDR-20260330-BF123F', 35, 26, 'Hadir', 0, 'belum_bayar', '2026-03-30 05:56:11', '2026-03-30 06:31:53'),
(1025, 'HDR-20260330-BF213A', 36, 26, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-30 05:56:11', '2026-03-30 06:31:53'),
(1026, 'HDR-20260330-BF3072', 37, 26, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-30 05:56:11', '2026-03-30 06:31:53'),
(1027, 'HDR-20260330-BF3FAB', 38, 26, 'Hadir', 0, 'belum_bayar', '2026-03-30 05:56:12', '2026-03-30 06:31:53'),
(1028, 'HDR-20260330-C00EDA', 39, 26, 'Hadir', 0, 'belum_bayar', '2026-03-30 05:56:12', '2026-03-30 06:31:53'),
(1029, 'HDR-20260330-C01C71', 40, 26, 'Hadir', 0, 'belum_bayar', '2026-03-30 05:56:12', '2026-03-30 06:31:53'),
(1030, 'HDR-20260330-C02A5F', 41, 26, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-30 05:56:12', '2026-03-30 06:31:53'),
(1031, 'HDR-20260330-C0389D', 42, 26, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-30 05:56:12', '2026-03-30 06:31:53'),
(1032, 'HDR-20260330-C04524', 43, 26, 'Hadir', 0, 'belum_bayar', '2026-03-30 05:56:12', '2026-03-30 06:31:53'),
(1033, 'HDR-20260330-BF00AA', 1, 27, 'Hadir', 0, 'belum_bayar', '2026-03-30 06:33:47', '2026-03-30 06:33:47'),
(1034, 'HDR-20260330-BF1297', 2, 27, 'Hadir', 0, 'belum_bayar', '2026-03-30 06:33:47', '2026-03-30 06:33:47'),
(1035, 'HDR-20260330-BF1E79', 3, 27, 'Tidak Hadir', 0, 'belum_bayar', '2026-03-30 06:33:47', '2026-03-30 06:33:47'),
(1036, 'HDR-20260330-BF2AED', 4, 27, 'Hadir', 0, 'belum_bayar', '2026-03-30 06:33:47', '2026-03-30 06:33:47'),
(1037, 'HDR-20260330-BF3809', 5, 27, 'Hadir', 0, 'belum_bayar', '2026-03-30 06:33:47', '2026-03-30 06:33:47'),
(1038, 'HDR-20260330-C00243', 6, 27, 'Tidak Hadir', 0, 'belum_bayar', '2026-03-30 06:33:48', '2026-03-30 06:33:48'),
(1039, 'HDR-20260330-C00EBF', 7, 27, 'Hadir', 0, 'belum_bayar', '2026-03-30 06:33:48', '2026-03-30 06:33:48'),
(1040, 'HDR-20260330-C01C0D', 8, 27, 'Tidak Hadir', 0, 'belum_bayar', '2026-03-30 06:33:48', '2026-03-30 06:33:48'),
(1041, 'HDR-20260330-C028AE', 9, 27, 'Hadir', 0, 'belum_bayar', '2026-03-30 06:33:48', '2026-03-30 06:33:48'),
(1042, 'HDR-20260330-C03549', 10, 27, 'Hadir', 0, 'belum_bayar', '2026-03-30 06:33:48', '2026-03-30 06:33:48'),
(1043, 'HDR-20260330-C041F5', 11, 27, 'Tidak Hadir', 0, 'belum_bayar', '2026-03-30 06:33:48', '2026-03-30 06:33:48'),
(1044, 'HDR-20260330-C04F28', 12, 27, 'Hadir', 0, 'belum_bayar', '2026-03-30 06:33:48', '2026-03-30 06:33:48'),
(1045, 'HDR-20260330-C05CD1', 13, 27, 'Hadir', 0, 'belum_bayar', '2026-03-30 06:33:48', '2026-03-30 06:33:48'),
(1046, 'HDR-20260330-C06A86', 14, 27, 'Tidak Hadir', 0, 'belum_bayar', '2026-03-30 06:33:48', '2026-03-30 06:33:48'),
(1047, 'HDR-20260330-C077C8', 15, 27, 'Tidak Hadir', 0, 'belum_bayar', '2026-03-30 06:33:48', '2026-03-30 06:33:48'),
(1048, 'HDR-20260330-C08595', 16, 27, 'Tidak Hadir', 0, 'belum_bayar', '2026-03-30 06:33:48', '2026-03-30 06:33:48'),
(1049, 'HDR-20260330-C09389', 17, 27, 'Tidak Hadir', 0, 'belum_bayar', '2026-03-30 06:33:48', '2026-03-30 06:33:48'),
(1050, 'HDR-20260330-C0A11B', 18, 27, 'Hadir', 0, 'belum_bayar', '2026-03-30 06:33:48', '2026-03-30 06:33:48'),
(1051, 'HDR-20260330-C0B221', 19, 27, 'Tidak Hadir', 0, 'belum_bayar', '2026-03-30 06:33:48', '2026-03-30 06:33:48'),
(1052, 'HDR-20260330-C0C0C9', 20, 27, 'Hadir', 0, 'belum_bayar', '2026-03-30 06:33:48', '2026-03-30 06:33:48'),
(1053, 'HDR-20260330-C0CE2B', 21, 27, 'Tidak Hadir', 0, 'belum_bayar', '2026-03-30 06:33:48', '2026-03-30 06:33:48'),
(1054, 'HDR-20260330-C0DBF9', 22, 27, 'Tidak Hadir', 0, 'belum_bayar', '2026-03-30 06:33:48', '2026-03-30 06:33:48'),
(1055, 'HDR-20260330-C0E988', 23, 27, 'Hadir', 0, 'belum_bayar', '2026-03-30 06:33:48', '2026-03-30 06:33:48'),
(1056, 'HDR-20260330-C0F5FE', 24, 27, 'Hadir', 0, 'belum_bayar', '2026-03-30 06:33:48', '2026-03-30 06:33:48'),
(1057, 'HDR-20260330-C10267', 25, 27, 'Hadir', 0, 'belum_bayar', '2026-03-30 06:33:48', '2026-03-30 06:33:48'),
(1058, 'HDR-20260330-C10E4F', 26, 27, 'Tidak Hadir', 0, 'belum_bayar', '2026-03-30 06:33:48', '2026-03-30 06:33:48'),
(1059, 'HDR-20260330-C11A77', 27, 27, 'Tidak Hadir', 0, 'belum_bayar', '2026-03-30 06:33:48', '2026-03-30 06:33:48'),
(1060, 'HDR-20260330-C126AA', 28, 27, 'Tidak Hadir', 0, 'belum_bayar', '2026-03-30 06:33:48', '2026-03-30 06:33:48'),
(1061, 'HDR-20260330-C1330F', 29, 27, 'Tidak Hadir', 0, 'belum_bayar', '2026-03-30 06:33:48', '2026-03-30 06:33:48'),
(1062, 'HDR-20260330-C13F3D', 30, 27, 'Tidak Hadir', 0, 'belum_bayar', '2026-03-30 06:33:48', '2026-03-30 06:33:48'),
(1063, 'HDR-20260330-C14B4A', 31, 27, 'Hadir', 0, 'belum_bayar', '2026-03-30 06:33:48', '2026-03-30 06:33:48'),
(1064, 'HDR-20260330-C15714', 32, 27, 'Tidak Hadir', 0, 'belum_bayar', '2026-03-30 06:33:48', '2026-03-30 06:33:48'),
(1065, 'HDR-20260330-C16338', 33, 27, 'Hadir', 0, 'belum_bayar', '2026-03-30 06:33:48', '2026-03-30 06:33:48'),
(1066, 'HDR-20260330-C16F94', 34, 27, 'Hadir', 0, 'belum_bayar', '2026-03-30 06:33:48', '2026-03-30 06:33:48'),
(1067, 'HDR-20260330-C17B72', 35, 27, 'Hadir', 0, 'belum_bayar', '2026-03-30 06:33:48', '2026-03-30 06:33:48'),
(1068, 'HDR-20260330-C187BA', 36, 27, 'Tidak Hadir', 0, 'belum_bayar', '2026-03-30 06:33:48', '2026-03-30 06:33:48'),
(1069, 'HDR-20260330-C19528', 37, 27, 'Tidak Hadir', 0, 'belum_bayar', '2026-03-30 06:33:48', '2026-03-30 06:33:48'),
(1070, 'HDR-20260330-C1A1C9', 38, 27, 'Hadir', 0, 'belum_bayar', '2026-03-30 06:33:48', '2026-03-30 06:33:48'),
(1071, 'HDR-20260330-C1B187', 39, 27, 'Hadir', 0, 'belum_bayar', '2026-03-30 06:33:48', '2026-03-30 06:33:48'),
(1072, 'HDR-20260330-C1C0C1', 40, 27, 'Tidak Hadir', 0, 'belum_bayar', '2026-03-30 06:33:48', '2026-03-30 06:33:48'),
(1073, 'HDR-20260330-C1CCCF', 41, 27, 'Tidak Hadir', 0, 'belum_bayar', '2026-03-30 06:33:48', '2026-03-30 06:33:48'),
(1074, 'HDR-20260330-C1D96C', 42, 27, 'Tidak Hadir', 0, 'belum_bayar', '2026-03-30 06:33:48', '2026-03-30 06:33:48'),
(1075, 'HDR-20260330-C1E957', 43, 27, 'Hadir', 0, 'belum_bayar', '2026-03-30 06:33:48', '2026-03-30 06:33:48'),
(1076, 'HDR-20260330-8CE6B4', 1, 28, 'Hadir', 0, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1077, 'HDR-20260330-8CF91F', 2, 28, 'Hadir', 0, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1078, 'HDR-20260330-8D0686', 3, 28, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1079, 'HDR-20260330-8D1486', 4, 28, 'Hadir', 0, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1080, 'HDR-20260330-8D21D8', 5, 28, 'Hadir', 0, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1081, 'HDR-20260330-8D2F72', 6, 28, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1082, 'HDR-20260330-8D3DF3', 7, 28, 'Hadir', 0, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1083, 'HDR-20260330-8D4BA5', 8, 28, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1084, 'HDR-20260330-8D5B32', 9, 28, 'Hadir', 0, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1085, 'HDR-20260330-8D6A1D', 10, 28, 'Hadir', 0, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1086, 'HDR-20260330-8D78FB', 11, 28, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1087, 'HDR-20260330-8D86D4', 12, 28, 'Hadir', 0, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1088, 'HDR-20260330-8D952E', 13, 28, 'Hadir', 0, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1089, 'HDR-20260330-8DA3D1', 14, 28, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1090, 'HDR-20260330-8DB131', 15, 28, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1091, 'HDR-20260330-8DBF75', 16, 28, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1092, 'HDR-20260330-8DCE0A', 17, 28, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1093, 'HDR-20260330-8DDD0A', 18, 28, 'Hadir', 0, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1094, 'HDR-20260330-8DEB65', 19, 28, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1095, 'HDR-20260330-8DFA06', 20, 28, 'Hadir', 0, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1096, 'HDR-20260330-8E0800', 21, 28, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1097, 'HDR-20260330-8E166D', 22, 28, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1098, 'HDR-20260330-8E24E5', 23, 28, 'Hadir', 0, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1099, 'HDR-20260330-8E3373', 24, 28, 'Hadir', 0, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1100, 'HDR-20260330-8E41DE', 25, 28, 'Hadir', 0, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1101, 'HDR-20260330-8E5147', 26, 28, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1102, 'HDR-20260330-8E5FE1', 27, 28, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1103, 'HDR-20260330-8E6E46', 28, 28, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1104, 'HDR-20260330-8E7CF7', 29, 28, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1105, 'HDR-20260330-8E8B54', 30, 28, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1106, 'HDR-20260330-8E99C6', 31, 28, 'Hadir', 0, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1107, 'HDR-20260330-8EA808', 32, 28, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1108, 'HDR-20260330-8EB6CB', 33, 28, 'Hadir', 0, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1109, 'HDR-20260330-8EC546', 34, 28, 'Hadir', 0, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1110, 'HDR-20260330-8ED386', 35, 28, 'Hadir', 0, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1111, 'HDR-20260330-8EE300', 36, 28, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1112, 'HDR-20260330-8EF26E', 37, 28, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1113, 'HDR-20260330-8F0146', 38, 28, 'Hadir', 0, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1114, 'HDR-20260330-8F10BE', 39, 28, 'Hadir', 0, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1115, 'HDR-20260330-8F1F70', 40, 28, 'Hadir', 0, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1116, 'HDR-20260330-8F2DAD', 41, 28, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1117, 'HDR-20260330-8F3C4C', 42, 28, 'Tidak Hadir', 2000, 'belum_bayar', '2026-03-30 12:35:20', '2026-03-30 12:36:51'),
(1118, 'HDR-20260330-900927', 43, 28, 'Hadir', 0, 'belum_bayar', '2026-03-30 12:35:21', '2026-03-30 12:36:51'),
(1119, 'HDR-20260331-C907B0', 1, 29, 'Hadir', 0, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1120, 'HDR-20260331-C91BA1', 2, 29, 'Hadir', 0, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1121, 'HDR-20260331-C92B09', 3, 29, 'Hadir', 0, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1122, 'HDR-20260331-C93A9E', 4, 29, 'Hadir', 0, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1123, 'HDR-20260331-C94AAA', 5, 29, 'Hadir', 0, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1124, 'HDR-20260331-C95D0C', 6, 29, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1125, 'HDR-20260331-C96DFF', 7, 29, 'Hadir', 0, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1126, 'HDR-20260331-C97D41', 8, 29, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1127, 'HDR-20260331-C98B75', 9, 29, 'Hadir', 0, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1128, 'HDR-20260331-C99A7E', 10, 29, 'Hadir', 0, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1129, 'HDR-20260331-C9A7DD', 11, 29, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1130, 'HDR-20260331-C9B5FD', 12, 29, 'Hadir', 0, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1131, 'HDR-20260331-C9C40A', 13, 29, 'Hadir', 0, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1132, 'HDR-20260331-C9D1FB', 14, 29, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1133, 'HDR-20260331-C9DFA7', 15, 29, 'Hadir', 0, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1134, 'HDR-20260331-C9ED06', 16, 29, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1135, 'HDR-20260331-C9FB29', 17, 29, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1136, 'HDR-20260331-CA0992', 18, 29, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1137, 'HDR-20260331-CA178F', 19, 29, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1138, 'HDR-20260331-CA256C', 20, 29, 'Hadir', 0, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1139, 'HDR-20260331-CA328B', 21, 29, 'Hadir', 0, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1140, 'HDR-20260331-CA4039', 22, 29, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1141, 'HDR-20260331-CA4D08', 23, 29, 'Hadir', 0, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1142, 'HDR-20260331-CA59B9', 24, 29, 'Hadir', 0, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1143, 'HDR-20260331-CA66EE', 25, 29, 'Hadir', 0, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1144, 'HDR-20260331-CA7576', 26, 29, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1145, 'HDR-20260331-CA84D5', 27, 29, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1146, 'HDR-20260331-CA9462', 28, 29, 'Hadir', 0, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1147, 'HDR-20260331-CAA245', 29, 29, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1148, 'HDR-20260331-CAB143', 30, 29, 'Hadir', 0, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1149, 'HDR-20260331-CABE60', 31, 29, 'Hadir', 0, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1150, 'HDR-20260331-CACC8C', 32, 29, 'Hadir', 0, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1151, 'HDR-20260331-CAD9D9', 33, 29, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1152, 'HDR-20260331-CAE853', 34, 29, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1153, 'HDR-20260331-CAF675', 35, 29, 'Hadir', 0, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1154, 'HDR-20260331-CB051D', 36, 29, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1155, 'HDR-20260331-CB1327', 37, 29, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1156, 'HDR-20260331-CB1FDF', 38, 29, 'Hadir', 0, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1157, 'HDR-20260331-CB2CE2', 39, 29, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1158, 'HDR-20260331-CB3A1D', 40, 29, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1159, 'HDR-20260331-CB47A2', 41, 29, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1160, 'HDR-20260331-CB55AE', 42, 29, 'Hadir', 0, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1161, 'HDR-20260331-CB6309', 43, 29, 'Tidak Hadir', 5000, 'belum_bayar', '2026-03-31 00:33:48', '2026-03-31 02:23:32'),
(1162, 'HDR-20260331-9030A4', 1, 30, 'Hadir', 0, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1163, 'HDR-20260331-9041DD', 2, 30, 'Hadir', 0, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1164, 'HDR-20260331-904F12', 3, 30, 'Hadir', 0, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1165, 'HDR-20260331-905D06', 4, 30, 'Hadir', 0, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1166, 'HDR-20260331-906966', 5, 30, 'Hadir', 0, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1167, 'HDR-20260331-907663', 6, 30, 'Tidak Hadir', 20000, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1168, 'HDR-20260331-90837D', 7, 30, 'Hadir', 0, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1169, 'HDR-20260331-908F8C', 8, 30, 'Hadir', 0, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1170, 'HDR-20260331-909C86', 9, 30, 'Hadir', 0, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1171, 'HDR-20260331-90AAD3', 10, 30, 'Hadir', 0, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1172, 'HDR-20260331-90B932', 11, 30, 'Tidak Hadir', 20000, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1173, 'HDR-20260331-90C917', 12, 30, 'Hadir', 0, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1174, 'HDR-20260331-90D836', 13, 30, 'Hadir', 0, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1175, 'HDR-20260331-90E76E', 14, 30, 'Tidak Hadir', 20000, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1176, 'HDR-20260331-90F54C', 15, 30, 'Hadir', 0, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1177, 'HDR-20260331-9102C8', 16, 30, 'Tidak Hadir', 20000, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1178, 'HDR-20260331-910F1C', 17, 30, 'Hadir', 0, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1179, 'HDR-20260331-911B87', 18, 30, 'Hadir', 0, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1180, 'HDR-20260331-9128F2', 19, 30, 'Tidak Hadir', 20000, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1181, 'HDR-20260331-913753', 20, 30, 'Hadir', 0, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1182, 'HDR-20260331-91444A', 21, 30, 'Hadir', 0, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1183, 'HDR-20260331-9152B1', 22, 30, 'Tidak Hadir', 20000, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1184, 'HDR-20260331-91650E', 23, 30, 'Hadir', 0, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1185, 'HDR-20260331-9174B3', 24, 30, 'Hadir', 0, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1186, 'HDR-20260331-91852E', 25, 30, 'Hadir', 0, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1187, 'HDR-20260331-91943D', 26, 30, 'Hadir', 0, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1188, 'HDR-20260331-91A37F', 27, 30, 'Tidak Hadir', 20000, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1189, 'HDR-20260331-91B427', 28, 30, 'Hadir', 0, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1190, 'HDR-20260331-91C286', 29, 30, 'Tidak Hadir', 20000, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1191, 'HDR-20260331-91D119', 30, 30, 'Hadir', 0, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1192, 'HDR-20260331-91DE88', 31, 30, 'Hadir', 0, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1193, 'HDR-20260331-91EF0B', 32, 30, 'Hadir', 0, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1194, 'HDR-20260331-91FC84', 33, 30, 'Hadir', 0, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1195, 'HDR-20260331-9208B0', 34, 30, 'Hadir', 0, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1196, 'HDR-20260331-921591', 35, 30, 'Hadir', 0, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1197, 'HDR-20260331-922271', 36, 30, 'Hadir', 0, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1198, 'HDR-20260331-922EDB', 37, 30, 'Tidak Hadir', 20000, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1199, 'HDR-20260331-923B53', 38, 30, 'Hadir', 0, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1200, 'HDR-20260331-924874', 39, 30, 'Hadir', 0, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1201, 'HDR-20260331-9255F7', 40, 30, 'Hadir', 0, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1202, 'HDR-20260331-926330', 41, 30, 'Hadir', 0, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1203, 'HDR-20260331-92701E', 42, 30, 'Hadir', 0, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1204, 'HDR-20260331-927D72', 43, 30, 'Hadir', 0, 'belum_bayar', '2026-03-31 11:13:29', '2026-03-31 22:39:39'),
(1205, 'HDR-20260401-04D96B', 1, 31, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1206, 'HDR-20260401-04EF0C', 2, 31, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1207, 'HDR-20260401-0500B1', 3, 31, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1208, 'HDR-20260401-050FE9', 4, 31, 'Hadir', 0, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1209, 'HDR-20260401-051DE3', 5, 31, 'Hadir', 0, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1210, 'HDR-20260401-052C30', 6, 31, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1211, 'HDR-20260401-053AB7', 7, 31, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1212, 'HDR-20260401-0548C1', 8, 31, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1213, 'HDR-20260401-0556D0', 9, 31, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1214, 'HDR-20260401-056446', 10, 31, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1215, 'HDR-20260401-05728F', 11, 31, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1216, 'HDR-20260401-058095', 12, 31, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1217, 'HDR-20260401-058EDF', 13, 31, 'Hadir', 0, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1218, 'HDR-20260401-059D57', 14, 31, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1219, 'HDR-20260401-05AC17', 15, 31, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1220, 'HDR-20260401-05BB52', 16, 31, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1221, 'HDR-20260401-05CA5A', 17, 31, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1222, 'HDR-20260401-05D93F', 18, 31, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1223, 'HDR-20260401-05E829', 19, 31, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1224, 'HDR-20260401-05F715', 20, 31, 'Hadir', 0, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1225, 'HDR-20260401-060647', 21, 31, 'Hadir', 0, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1226, 'HDR-20260401-06151A', 22, 31, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1227, 'HDR-20260401-06243A', 23, 31, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1228, 'HDR-20260401-063207', 24, 31, 'Hadir', 0, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1229, 'HDR-20260401-063F85', 25, 31, 'Hadir', 0, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1230, 'HDR-20260401-064C46', 26, 31, 'Hadir', 0, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1231, 'HDR-20260401-0658DA', 27, 31, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1232, 'HDR-20260401-066653', 28, 31, 'Hadir', 0, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1233, 'HDR-20260401-067321', 29, 31, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1234, 'HDR-20260401-068125', 30, 31, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1235, 'HDR-20260401-068E9F', 31, 31, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1236, 'HDR-20260401-069C01', 32, 31, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1237, 'HDR-20260401-06A97F', 33, 31, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1238, 'HDR-20260401-06B5EE', 34, 31, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1239, 'HDR-20260401-06E671', 35, 31, 'Hadir', 0, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1240, 'HDR-20260401-06F553', 36, 31, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1241, 'HDR-20260401-0703F8', 37, 31, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1242, 'HDR-20260401-071276', 38, 31, 'Hadir', 0, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1243, 'HDR-20260401-0721B1', 39, 31, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1244, 'HDR-20260401-07311C', 40, 31, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1245, 'HDR-20260401-073FF2', 41, 31, 'Hadir', 0, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1246, 'HDR-20260401-074E20', 42, 31, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1247, 'HDR-20260401-075D50', 43, 31, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-01 12:53:36', '2026-04-01 12:53:36'),
(1248, 'HDR-20260402-79A71E', 1, 32, 'Hadir', 0, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1249, 'HDR-20260402-79B955', 2, 32, 'Hadir', 0, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1250, 'HDR-20260402-79C61B', 3, 32, 'Hadir', 0, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1251, 'HDR-20260402-79D394', 4, 32, 'Hadir', 0, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1252, 'HDR-20260402-79E12B', 5, 32, 'Hadir', 0, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1253, 'HDR-20260402-79EE37', 6, 32, 'Hadir', 0, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1254, 'HDR-20260402-79FB27', 7, 32, 'Hadir', 0, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1255, 'HDR-20260402-7A0837', 8, 32, 'Hadir', 0, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1256, 'HDR-20260402-7A152E', 9, 32, 'Hadir', 0, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1257, 'HDR-20260402-7A2285', 10, 32, 'Hadir', 0, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1258, 'HDR-20260402-7A2FF4', 11, 32, 'Hadir', 0, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1259, 'HDR-20260402-7A3D40', 12, 32, 'Hadir', 0, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1260, 'HDR-20260402-7A49D9', 13, 32, 'Hadir', 0, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1261, 'HDR-20260402-7A56B3', 14, 32, 'Hadir', 0, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1262, 'HDR-20260402-7A63B1', 15, 32, 'Hadir', 0, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1263, 'HDR-20260402-7A70BB', 16, 32, 'Hadir', 0, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1264, 'HDR-20260402-7A7D9A', 17, 32, 'Hadir', 0, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1265, 'HDR-20260402-7A8A5A', 18, 32, 'Hadir', 0, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1266, 'HDR-20260402-7A9730', 19, 32, 'Hadir', 0, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1267, 'HDR-20260402-7AA44F', 20, 32, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1268, 'HDR-20260402-7AB142', 21, 32, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1269, 'HDR-20260402-7ABE6F', 22, 32, 'Hadir', 0, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1270, 'HDR-20260402-7ACBAC', 23, 32, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1271, 'HDR-20260402-7AD83F', 24, 32, 'Hadir', 0, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1272, 'HDR-20260402-7AE564', 25, 32, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1273, 'HDR-20260402-7AF301', 26, 32, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1274, 'HDR-20260402-7AFFFF', 27, 32, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1275, 'HDR-20260402-7B0C30', 28, 32, 'Hadir', 0, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1276, 'HDR-20260402-7B18F1', 29, 32, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1277, 'HDR-20260402-7B2532', 30, 32, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1278, 'HDR-20260402-7B31C9', 31, 32, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1279, 'HDR-20260402-7B3DC4', 32, 32, 'Hadir', 0, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1280, 'HDR-20260402-7B4A6B', 33, 32, 'Hadir', 0, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1281, 'HDR-20260402-7B5710', 34, 32, 'Hadir', 0, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1282, 'HDR-20260402-7B63E6', 35, 32, 'Hadir', 0, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1283, 'HDR-20260402-7B702D', 36, 32, 'Hadir', 0, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1284, 'HDR-20260402-7B7D00', 37, 32, 'Hadir', 0, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1285, 'HDR-20260402-7B8A43', 38, 32, 'Hadir', 0, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1286, 'HDR-20260402-7B9866', 39, 32, 'Hadir', 0, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1287, 'HDR-20260402-7BA59E', 40, 32, 'Hadir', 0, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1288, 'HDR-20260402-7BB39C', 41, 32, 'Hadir', 0, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1289, 'HDR-20260402-7BC067', 42, 32, 'Hadir', 0, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1290, 'HDR-20260402-7BCD64', 43, 32, 'Hadir', 0, 'belum_bayar', '2026-04-02 02:21:43', '2026-04-02 02:22:10'),
(1291, 'HDR-20260402-843FA1', 1, 33, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1292, 'HDR-20260402-8456C1', 2, 33, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1293, 'HDR-20260402-846951', 3, 33, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1294, 'HDR-20260402-847C49', 4, 33, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1295, 'HDR-20260402-848EDE', 5, 33, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1296, 'HDR-20260402-84A152', 6, 33, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1297, 'HDR-20260402-84B42A', 7, 33, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1298, 'HDR-20260402-84C69B', 8, 33, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1299, 'HDR-20260402-84D83B', 9, 33, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1300, 'HDR-20260402-84EAA0', 10, 33, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1301, 'HDR-20260402-84FC55', 11, 33, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1302, 'HDR-20260402-850E96', 12, 33, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1303, 'HDR-20260402-8520B5', 13, 33, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1304, 'HDR-20260402-8532BB', 14, 33, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1305, 'HDR-20260402-8544E9', 15, 33, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1306, 'HDR-20260402-85578B', 16, 33, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1307, 'HDR-20260402-856961', 17, 33, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1308, 'HDR-20260402-857B74', 18, 33, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1309, 'HDR-20260402-858CFE', 19, 33, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1310, 'HDR-20260402-859EF5', 20, 33, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1311, 'HDR-20260402-85B064', 21, 33, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1312, 'HDR-20260402-85C081', 22, 33, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1313, 'HDR-20260402-85CFF7', 23, 33, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1314, 'HDR-20260402-85E07A', 24, 33, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1315, 'HDR-20260402-85F14F', 25, 33, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1316, 'HDR-20260402-860023', 26, 33, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1317, 'HDR-20260402-860ED6', 27, 33, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1318, 'HDR-20260402-861D23', 28, 33, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1319, 'HDR-20260402-862AA8', 29, 33, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32');
INSERT INTO `kehadiran_kegiatan` (`id`, `kode_kehadiran`, `anggota_id`, `kegiatan_id`, `status_kehadiran`, `jumlah_denda`, `status_pembayaran`, `created_at`, `updated_at`) VALUES
(1320, 'HDR-20260402-86394A', 30, 33, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1321, 'HDR-20260402-8649AE', 31, 33, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1322, 'HDR-20260402-8657C7', 32, 33, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1323, 'HDR-20260402-866673', 33, 33, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1324, 'HDR-20260402-867431', 34, 33, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1325, 'HDR-20260402-8681F7', 35, 33, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1326, 'HDR-20260402-868FDF', 36, 33, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1327, 'HDR-20260402-869E22', 37, 33, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1328, 'HDR-20260402-86ACA9', 38, 33, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1329, 'HDR-20260402-86BB13', 39, 33, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1330, 'HDR-20260402-86C922', 40, 33, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1331, 'HDR-20260402-86D731', 41, 33, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1332, 'HDR-20260402-86E4FF', 42, 33, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1333, 'HDR-20260402-86F35B', 43, 33, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:19:52', '2026-04-03 15:50:32'),
(1334, 'HDR-20260402-59D6E8', 1, 34, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1335, 'HDR-20260402-59F428', 2, 34, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1336, 'HDR-20260402-5A0AD4', 3, 34, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1337, 'HDR-20260402-5A1FB9', 4, 34, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1338, 'HDR-20260402-5A3425', 5, 34, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1339, 'HDR-20260402-5A484A', 6, 34, 'Tidak Hadir', 4000, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1340, 'HDR-20260402-5A5D98', 7, 34, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1341, 'HDR-20260402-5A7288', 8, 34, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1342, 'HDR-20260402-5A8610', 9, 34, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1343, 'HDR-20260402-5A99D1', 10, 34, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1344, 'HDR-20260402-5AAA02', 11, 34, 'Tidak Hadir', 4000, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1345, 'HDR-20260402-5AB9C1', 12, 34, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1346, 'HDR-20260402-5ACA28', 13, 34, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1347, 'HDR-20260402-5ADB81', 14, 34, 'Tidak Hadir', 4000, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1348, 'HDR-20260402-5AECD7', 15, 34, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1349, 'HDR-20260402-5AFD78', 16, 34, 'Tidak Hadir', 4000, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1350, 'HDR-20260402-5B0EAA', 17, 34, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1351, 'HDR-20260402-5B1F59', 18, 34, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1352, 'HDR-20260402-5B32AC', 19, 34, 'Tidak Hadir', 4000, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1353, 'HDR-20260402-5B42A9', 20, 34, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1354, 'HDR-20260402-5B52C5', 21, 34, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1355, 'HDR-20260402-5B6279', 22, 34, 'Tidak Hadir', 4000, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1356, 'HDR-20260402-5B8247', 23, 34, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1357, 'HDR-20260402-5B9649', 24, 34, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1358, 'HDR-20260402-5BA566', 25, 34, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1359, 'HDR-20260402-5BB89C', 26, 34, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1360, 'HDR-20260402-5BC9A2', 27, 34, 'Tidak Hadir', 4000, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1361, 'HDR-20260402-5BDA6F', 28, 34, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1362, 'HDR-20260402-5BEA5B', 29, 34, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1363, 'HDR-20260402-5BFB21', 30, 34, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1364, 'HDR-20260402-5C0BA8', 31, 34, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1365, 'HDR-20260402-5C1CB1', 32, 34, 'Tidak Hadir', 4000, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1366, 'HDR-20260402-5C2D69', 33, 34, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1367, 'HDR-20260402-5C3DF7', 34, 34, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1368, 'HDR-20260402-5C4E2A', 35, 34, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1369, 'HDR-20260402-5C5EAC', 36, 34, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1370, 'HDR-20260402-5C6F97', 37, 34, 'Tidak Hadir', 4000, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1371, 'HDR-20260402-5C801E', 38, 34, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1372, 'HDR-20260402-5C8FB1', 39, 34, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1373, 'HDR-20260402-5C9F5E', 40, 34, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1374, 'HDR-20260402-5CB4EF', 41, 34, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1375, 'HDR-20260402-5CC96D', 42, 34, 'Tidak Hadir', 4000, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1376, 'HDR-20260402-5CE002', 43, 34, 'Hadir', 0, 'belum_bayar', '2026-04-02 11:23:49', '2026-04-03 15:50:33'),
(1377, 'HDR-20260403-71AC2B', 1, 35, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1378, 'HDR-20260403-71BF4F', 2, 35, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1379, 'HDR-20260403-71CDA4', 3, 35, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1380, 'HDR-20260403-71DC73', 4, 35, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1381, 'HDR-20260403-71EB20', 5, 35, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1382, 'HDR-20260403-71F9A9', 6, 35, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1383, 'HDR-20260403-7208B5', 7, 35, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1384, 'HDR-20260403-72179C', 8, 35, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1385, 'HDR-20260403-72269D', 9, 35, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1386, 'HDR-20260403-7235CD', 10, 35, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1387, 'HDR-20260403-724934', 11, 35, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1388, 'HDR-20260403-725981', 12, 35, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1389, 'HDR-20260403-7269BA', 13, 35, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1390, 'HDR-20260403-72798C', 14, 35, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1391, 'HDR-20260403-728945', 15, 35, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1392, 'HDR-20260403-72988A', 16, 35, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1393, 'HDR-20260403-72A78B', 17, 35, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1394, 'HDR-20260403-72B6D9', 18, 35, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1395, 'HDR-20260403-72C5B2', 19, 35, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1396, 'HDR-20260403-72D50C', 20, 35, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1397, 'HDR-20260403-72E490', 21, 35, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1398, 'HDR-20260403-72F490', 22, 35, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1399, 'HDR-20260403-730620', 23, 35, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1400, 'HDR-20260403-731ADC', 24, 35, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1401, 'HDR-20260403-732C4E', 25, 35, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1402, 'HDR-20260403-733B30', 26, 35, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1403, 'HDR-20260403-7347E7', 27, 35, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1404, 'HDR-20260403-7354EF', 28, 35, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1405, 'HDR-20260403-736265', 29, 35, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1406, 'HDR-20260403-736F1C', 30, 35, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1407, 'HDR-20260403-737C60', 31, 35, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1408, 'HDR-20260403-738A1F', 32, 35, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1409, 'HDR-20260403-739837', 33, 35, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1410, 'HDR-20260403-73A527', 34, 35, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1411, 'HDR-20260403-73B1DE', 35, 35, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1412, 'HDR-20260403-73C00E', 36, 35, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1413, 'HDR-20260403-73CDC4', 37, 35, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1414, 'HDR-20260403-73DAC3', 38, 35, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1415, 'HDR-20260403-73E78D', 39, 35, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1416, 'HDR-20260403-73F418', 40, 35, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1417, 'HDR-20260403-740108', 41, 35, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1418, 'HDR-20260403-740DCA', 42, 35, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1419, 'HDR-20260403-741A29', 43, 35, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:48:55', '2026-04-03 15:50:34'),
(1420, 'HDR-20260403-C10920', 1, 36, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1421, 'HDR-20260403-C11B17', 2, 36, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1422, 'HDR-20260403-C12AB3', 3, 36, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1423, 'HDR-20260403-C138E1', 4, 36, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1424, 'HDR-20260403-C14598', 5, 36, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1425, 'HDR-20260403-C15185', 6, 36, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1426, 'HDR-20260403-C15E74', 7, 36, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1427, 'HDR-20260403-C16D59', 8, 36, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1428, 'HDR-20260403-C17C44', 9, 36, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1429, 'HDR-20260403-C18AF6', 10, 36, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1430, 'HDR-20260403-C19A56', 11, 36, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1431, 'HDR-20260403-C1A8F3', 12, 36, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1432, 'HDR-20260403-C1B7D5', 13, 36, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1433, 'HDR-20260403-C1C603', 14, 36, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1434, 'HDR-20260403-C1E4CB', 15, 36, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1435, 'HDR-20260403-C1F469', 16, 36, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1436, 'HDR-20260403-C20307', 17, 36, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1437, 'HDR-20260403-C21186', 18, 36, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1438, 'HDR-20260403-C21DDB', 19, 36, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1439, 'HDR-20260403-C22AB2', 20, 36, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1440, 'HDR-20260403-C23991', 21, 36, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1441, 'HDR-20260403-C24826', 22, 36, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1442, 'HDR-20260403-C256F0', 23, 36, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1443, 'HDR-20260403-C265B2', 24, 36, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1444, 'HDR-20260403-C2746A', 25, 36, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1445, 'HDR-20260403-C283A0', 26, 36, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1446, 'HDR-20260403-C292B7', 27, 36, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1447, 'HDR-20260403-C2A202', 28, 36, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1448, 'HDR-20260403-C2B03D', 29, 36, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1449, 'HDR-20260403-C2BE51', 30, 36, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1450, 'HDR-20260403-C2CC8A', 31, 36, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1451, 'HDR-20260403-C2DA57', 32, 36, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1452, 'HDR-20260403-C2E6E5', 33, 36, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1453, 'HDR-20260403-C2F62D', 34, 36, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1454, 'HDR-20260403-C30553', 35, 36, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1455, 'HDR-20260403-C313D1', 36, 36, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1456, 'HDR-20260403-C322B0', 37, 36, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1457, 'HDR-20260403-C3319B', 38, 36, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1458, 'HDR-20260403-C3400C', 39, 36, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1459, 'HDR-20260403-C34E84', 40, 36, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1460, 'HDR-20260403-C35D70', 41, 36, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1461, 'HDR-20260403-C36C41', 42, 36, 'Hadir', 0, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1462, 'HDR-20260403-C37AE4', 43, 36, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-03 15:50:36', '2026-04-18 03:40:07'),
(1463, 'HDR-20260418-E50AE8', 1, 37, 'Hadir', 0, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1464, 'HDR-20260418-E55419', 2, 37, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1465, 'HDR-20260418-E5625B', 3, 37, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1466, 'HDR-20260418-E56F81', 4, 37, 'Hadir', 0, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1467, 'HDR-20260418-E57D55', 5, 37, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1468, 'HDR-20260418-E58C27', 6, 37, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1469, 'HDR-20260418-E59970', 7, 37, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1470, 'HDR-20260418-E5A794', 8, 37, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1471, 'HDR-20260418-E5B4D6', 9, 37, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1472, 'HDR-20260418-E5C21D', 10, 37, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1473, 'HDR-20260418-E5CF5D', 11, 37, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1474, 'HDR-20260418-E5DDA4', 12, 37, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1475, 'HDR-20260418-E5ECC6', 13, 37, 'Hadir', 0, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1476, 'HDR-20260418-E5FA72', 14, 37, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1477, 'HDR-20260418-E60788', 15, 37, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1478, 'HDR-20260418-E614E6', 16, 37, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1479, 'HDR-20260418-E62312', 17, 37, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1480, 'HDR-20260418-E630E7', 18, 37, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1481, 'HDR-20260418-E63E9B', 19, 37, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1482, 'HDR-20260418-E64BA7', 20, 37, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1483, 'HDR-20260418-E65931', 21, 37, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1484, 'HDR-20260418-E66734', 22, 37, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1485, 'HDR-20260418-E674C5', 23, 37, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1486, 'HDR-20260418-E68151', 24, 37, 'Hadir', 0, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1487, 'HDR-20260418-E68ECF', 25, 37, 'Hadir', 0, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1488, 'HDR-20260418-E69C19', 26, 37, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1489, 'HDR-20260418-E6A90E', 27, 37, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1490, 'HDR-20260418-E6B670', 28, 37, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1491, 'HDR-20260418-E6C365', 29, 37, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1492, 'HDR-20260418-E6D02A', 30, 37, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1493, 'HDR-20260418-E6DDBF', 31, 37, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1494, 'HDR-20260418-E6EAA2', 32, 37, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1495, 'HDR-20260418-E6F724', 33, 37, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1496, 'HDR-20260418-E70395', 34, 37, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1497, 'HDR-20260418-E710E0', 35, 37, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1498, 'HDR-20260418-E71E0F', 36, 37, 'Hadir', 0, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1499, 'HDR-20260418-E72AD1', 37, 37, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1500, 'HDR-20260418-E737D6', 38, 37, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1501, 'HDR-20260418-E74515', 39, 37, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1502, 'HDR-20260418-E75343', 40, 37, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1503, 'HDR-20260418-E75F4B', 41, 37, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1504, 'HDR-20260418-E76CE1', 42, 37, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1505, 'HDR-20260418-E779BD', 43, 37, 'Tidak Hadir', 5000, 'belum_bayar', '2026-04-18 03:41:34', '2026-04-18 03:43:05'),
(1506, 'HDR-20260418-B5C963', 1, 38, 'Hadir', 0, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1507, 'HDR-20260418-B5E097', 2, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1508, 'HDR-20260418-B5F120', 3, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1509, 'HDR-20260418-B60353', 4, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1510, 'HDR-20260418-B613C8', 5, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1511, 'HDR-20260418-B6224C', 6, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1512, 'HDR-20260418-B630F7', 7, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1513, 'HDR-20260418-B63FDE', 8, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1514, 'HDR-20260418-B64E0B', 9, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1515, 'HDR-20260418-B65CE3', 10, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1516, 'HDR-20260418-B66B8E', 11, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1517, 'HDR-20260418-B678CF', 12, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1518, 'HDR-20260418-B68626', 13, 38, 'Hadir', 0, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1519, 'HDR-20260418-B692ED', 14, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1520, 'HDR-20260418-B6A018', 15, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1521, 'HDR-20260418-B6ACE4', 16, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1522, 'HDR-20260418-B6B983', 17, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1523, 'HDR-20260418-B6C7B2', 18, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1524, 'HDR-20260418-B6D521', 19, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1525, 'HDR-20260418-B6E1BB', 20, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1526, 'HDR-20260418-B6EF41', 21, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1527, 'HDR-20260418-B6FCE5', 22, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1528, 'HDR-20260418-B70A7B', 23, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1529, 'HDR-20260418-B717B7', 24, 38, 'Hadir', 0, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1530, 'HDR-20260418-B725A9', 25, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1531, 'HDR-20260418-B7335D', 26, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1532, 'HDR-20260418-B7414B', 27, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1533, 'HDR-20260418-B74F20', 28, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1534, 'HDR-20260418-B75D32', 29, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1535, 'HDR-20260418-B76D1E', 30, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1536, 'HDR-20260418-B77CA1', 31, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1537, 'HDR-20260418-B78C30', 32, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1538, 'HDR-20260418-B79B59', 33, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1539, 'HDR-20260418-B7AAE6', 34, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1540, 'HDR-20260418-B7B891', 35, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1541, 'HDR-20260418-B7C61E', 36, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1542, 'HDR-20260418-B7D4CA', 37, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1543, 'HDR-20260418-B7E2AD', 38, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1544, 'HDR-20260418-B7F0F6', 39, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1545, 'HDR-20260418-B7FED4', 40, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1546, 'HDR-20260418-B80DAB', 41, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1547, 'HDR-20260418-B81BAA', 42, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1548, 'HDR-20260418-B82934', 43, 38, 'Tidak Hadir', 10000, 'belum_bayar', '2026-04-18 03:43:07', '2026-04-18 03:43:07'),
(1549, 'HDR-20260506-5081F5', 1, 39, 'Tidak Hadir', 2000, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1550, 'HDR-20260506-509113', 2, 39, 'Tidak Hadir', 2000, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1551, 'HDR-20260506-509EC6', 3, 39, 'Hadir', 0, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1552, 'HDR-20260506-50ABCF', 4, 39, 'Hadir', 0, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1553, 'HDR-20260506-50B6F8', 5, 39, 'Tidak Hadir', 2000, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1554, 'HDR-20260506-50C2F4', 6, 39, 'Tidak Hadir', 2000, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1555, 'HDR-20260506-50CE7F', 7, 39, 'Tidak Hadir', 2000, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1556, 'HDR-20260506-50DA76', 8, 39, 'Tidak Hadir', 2000, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1557, 'HDR-20260506-50E5BE', 9, 39, 'Tidak Hadir', 2000, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1558, 'HDR-20260506-50F232', 10, 39, 'Tidak Hadir', 2000, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1559, 'HDR-20260506-50FEEB', 11, 39, 'Tidak Hadir', 2000, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1560, 'HDR-20260506-510B98', 12, 39, 'Tidak Hadir', 2000, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1561, 'HDR-20260506-51191C', 13, 39, 'Hadir', 0, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1562, 'HDR-20260506-512625', 14, 39, 'Tidak Hadir', 2000, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1563, 'HDR-20260506-5132D2', 15, 39, 'Tidak Hadir', 2000, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1564, 'HDR-20260506-513F92', 16, 39, 'Tidak Hadir', 2000, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1565, 'HDR-20260506-514C70', 17, 39, 'Tidak Hadir', 2000, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1566, 'HDR-20260506-51575B', 18, 39, 'Tidak Hadir', 2000, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1567, 'HDR-20260506-5163E5', 19, 39, 'Tidak Hadir', 2000, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1568, 'HDR-20260506-51704D', 20, 39, 'Hadir', 0, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1569, 'HDR-20260506-517CE6', 21, 39, 'Tidak Hadir', 2000, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1570, 'HDR-20260506-5189E0', 22, 39, 'Tidak Hadir', 2000, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1571, 'HDR-20260506-5196A0', 23, 39, 'Hadir', 0, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1572, 'HDR-20260506-51A356', 24, 39, 'Hadir', 0, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1573, 'HDR-20260506-51B211', 25, 39, 'Tidak Hadir', 2000, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1574, 'HDR-20260506-51BF09', 26, 39, 'Tidak Hadir', 2000, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1575, 'HDR-20260506-51CCEC', 27, 39, 'Tidak Hadir', 2000, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1576, 'HDR-20260506-51D9C5', 28, 39, 'Hadir', 0, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1577, 'HDR-20260506-51E773', 29, 39, 'Hadir', 0, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1578, 'HDR-20260506-51F4E2', 30, 39, 'Tidak Hadir', 2000, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1579, 'HDR-20260506-520198', 31, 39, 'Tidak Hadir', 2000, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1580, 'HDR-20260506-520F51', 32, 39, 'Tidak Hadir', 2000, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1581, 'HDR-20260506-521BEA', 33, 39, 'Tidak Hadir', 2000, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1582, 'HDR-20260506-522944', 34, 39, 'Tidak Hadir', 2000, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1583, 'HDR-20260506-523560', 35, 39, 'Tidak Hadir', 2000, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1584, 'HDR-20260506-524220', 36, 39, 'Tidak Hadir', 2000, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1585, 'HDR-20260506-52512F', 37, 39, 'Tidak Hadir', 2000, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1586, 'HDR-20260506-526101', 38, 39, 'Tidak Hadir', 2000, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1587, 'HDR-20260506-526FDA', 39, 39, 'Tidak Hadir', 2000, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1588, 'HDR-20260506-528071', 40, 39, 'Tidak Hadir', 2000, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1589, 'HDR-20260506-528F50', 41, 39, 'Tidak Hadir', 2000, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1590, 'HDR-20260506-529E7C', 42, 39, 'Tidak Hadir', 2000, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1591, 'HDR-20260506-52AD3A', 43, 39, 'Tidak Hadir', 2000, 'belum_bayar', '2026-05-06 08:24:53', '2026-05-06 08:27:22'),
(1592, 'HDR-20260506-A2474D', 44, 39, 'Tidak Hadir', 0, 'belum_bayar', '2026-05-06 08:27:22', '2026-05-06 08:27:22');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kehadiran_rotasi`
--

CREATE TABLE `kehadiran_rotasi` (
  `id` int(11) UNSIGNED NOT NULL,
  `kode_kehadiran` varchar(20) DEFAULT NULL,
  `rotasi_id` int(11) UNSIGNED NOT NULL,
  `status_kehadiran` enum('Hadir','Tidak Hadir','Membawa','Tidak Membawa') NOT NULL DEFAULT 'Hadir',
  `streak_absen` int(11) DEFAULT 0,
  `pengali` int(11) DEFAULT 1,
  `jumlah_denda` int(11) DEFAULT 0,
  `status_pembayaran` enum('belum_bayar','lunas') DEFAULT 'belum_bayar',
  `dibuat_oleh` int(9) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `master_jenis_kegiatan`
--

CREATE TABLE `master_jenis_kegiatan` (
  `id` int(11) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `denda_default` decimal(15,2) DEFAULT 0.00,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `master_jenis_kegiatan`
--

INSERT INTO `master_jenis_kegiatan` (`id`, `nama`, `keterangan`, `denda_default`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Gotong Royong', NULL, '0.00', 'aktif', '2026-03-04 16:01:52', NULL, NULL),
(2, 'Sangkep', NULL, '0.00', 'aktif', '2026-03-04 16:01:52', NULL, NULL),
(3, 'Ngiasin', NULL, '0.00', 'aktif', '2026-03-04 16:01:52', NULL, NULL),
(4, 'Piodalan', NULL, '0.00', 'aktif', '2026-03-04 16:01:52', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `master_kategori_keuangan`
--

CREATE TABLE `master_kategori_keuangan` (
  `id` int(11) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jenis` enum('pemasukan','pengeluaran') NOT NULL DEFAULT 'pemasukan',
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `master_kategori_keuangan`
--

INSERT INTO `master_kategori_keuangan` (`id`, `nama`, `jenis`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Iuran Wajib', 'pemasukan', 'aktif', '2026-03-04 16:01:52', NULL, NULL),
(2, 'Sumbangan Sukarela', 'pemasukan', 'aktif', '2026-03-04 16:01:52', NULL, NULL),
(3, 'Denda', 'pemasukan', 'aktif', '2026-03-04 16:01:52', NULL, NULL),
(4, 'Konsumsi', 'pengeluaran', 'aktif', '2026-03-04 16:01:52', NULL, NULL),
(5, 'Perlengkapan', 'pengeluaran', 'aktif', '2026-03-04 16:01:52', NULL, NULL),
(6, 'Upakara', 'pengeluaran', 'aktif', '2026-03-04 16:01:52', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `master_sumber_dana`
--

CREATE TABLE `master_sumber_dana` (
  `id` int(11) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nomor_rekening` varchar(50) DEFAULT NULL,
  `saldo_awal` decimal(15,2) NOT NULL DEFAULT 0.00,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `master_sumber_dana`
--

INSERT INTO `master_sumber_dana` (`id`, `nama`, `nomor_rekening`, `saldo_awal`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Kas Tunai', NULL, '0.00', 'aktif', '2026-03-04 16:01:52', NULL, NULL),
(2, 'LPD Desa', NULL, '0.00', 'aktif', '2026-03-04 16:01:52', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2026-02-27-000100', 'App\\Database\\Migrations\\RefaktorDatabaseToHybrid', 'default', 'App', 1772176026, 1),
(2, '2026-02-27-000200', 'App\\Database\\Migrations\\TambahIdentitasProfesional', 'default', 'App', 1772176026, 1),
(3, '2026-02-27-000300', 'App\\Database\\Migrations\\TambahIndeksPerforma', 'default', 'App', 1772176026, 1),
(4, '2026-02-27-000400', 'App\\Database\\Migrations\\MigrasiDataExisting', 'default', 'App', 1772176026, 1),
(5, '2026-02-27-054100', 'App\\Database\\Migrations\\BuatSkemaOrgsysProV2', 'default', 'App', 1772176026, 1),
(6, '2026-02-27-060000', 'App\\Database\\Migrations\\TambahPengaturanSistem', 'default', 'App', 1772179164, 2),
(7, '2026-02-27-070000', 'App\\Database\\Migrations\\UpdateStrukturRotasi', 'default', 'App', 1772179918, 3),
(8, '2026-02-27-080000', 'App\\Database\\Migrations\\TambahForeignKeyDanIndex', 'default', 'App', 1772185049, 4),
(9, '2026-02-27-090000', 'App\\Database\\Migrations\\TambahKodeKehadiranKegiatan', 'default', 'App', 1772190560, 5),
(10, '2026-02-18-095500', 'App\\Database\\Migrations\\CreateCoreTables', 'default', 'App', 1772239890, 6),
(11, '2026-02-18-120000', 'App\\Database\\Migrations\\UpdateFinanceTable', 'default', 'App', 1772239890, 6),
(12, '2026-02-18-143500', 'App\\Database\\Migrations\\AddLockedToActivities', 'default', 'App', 1772239890, 6),
(13, '2026-02-18-160200', 'App\\Database\\Migrations\\UpdateTablesStructure', 'default', 'App', 1772239890, 6),
(14, '2026-02-19-090000', 'App\\Database\\Migrations\\AddBalanceCreditToMembers', 'default', 'App', 1772239890, 6),
(15, '2026-02-19-100000', 'App\\Database\\Migrations\\UpdateReceiptsTable', 'default', 'App', 1772239890, 6),
(16, '2026-02-19-130000', 'App\\Database\\Migrations\\AddEmailToMembers', 'default', 'App', 1772239890, 6),
(17, '2026-02-19-140000', 'App\\Database\\Migrations\\UpdateLoansTableDate', 'default', 'App', 1772239890, 6),
(18, '2026-02-21-093500', 'App\\Database\\Migrations\\UpdateFinanceAndLoansTables', 'default', 'App', 1772239890, 6),
(19, '2026-02-21-103000', 'App\\Database\\Migrations\\AddRotationTables', 'default', 'App', 1772239890, 6),
(20, '2026-02-21-120000', 'App\\Database\\Migrations\\CreateAdminsTable', 'default', 'App', 1772239890, 6),
(21, '2026-02-21-180000', 'App\\Database\\Migrations\\AddStatusToTables', 'default', 'App', 1772239890, 6),
(22, '2026-02-22-061458', 'App\\Database\\Migrations\\CreateRotationPointersTable', 'default', 'App', 1772239890, 6),
(23, '2026-02-22-090000', 'App\\Database\\Migrations\\CreateRotationTables', 'default', 'App', 1772240966, 7),
(24, '2026-02-22-120000', 'App\\Database\\Migrations\\CleanupRotationSchema', 'default', 'App', 1772240966, 7),
(25, '2026-02-25-090123', 'App\\Database\\Migrations\\AddReceiptCodeToFinance', 'default', 'App', 1772240966, 7),
(26, '2026-02-25-120000', 'App\\Database\\Migrations\\CreateRotationSchedulesAndAttendances', 'default', 'App', 1772240966, 7),
(27, '2026-02-25-130000', 'App\\Database\\Migrations\\AddAdminTrackingToRotations', 'default', 'App', 1772240966, 7),
(28, '2026-02-25-131000', 'App\\Database\\Migrations\\AddAutoFillToRotationSchedules', 'default', 'App', 1772240966, 7),
(29, '2026-02-25-132000', 'App\\Database\\Migrations\\CreateRotationCarryNotes', 'default', 'App', 1772240966, 7),
(30, '2026-02-26-000100', 'App\\Database\\Migrations\\RefactorRotasiSchema', 'default', 'App', 1772241122, 8),
(31, '2026-02-26-000200', 'App\\Database\\Migrations\\RenameCoreTablesToIndonesian', 'default', 'App', 1772241122, 8),
(32, '2026-02-27-090000', 'App\\Database\\Migrations\\FixRotasiConstraints', 'default', 'App', 1772241122, 8),
(33, '2026-02-28-005100', 'App\\Database\\Migrations\\UpgradeKeuanganSystem', 'default', 'App', 1772241122, 8),
(34, '2026-02-28-013933', 'App\\Database\\Migrations\\UpdateJabatanDanStatusAnggota', 'default', 'App', 1772242867, 9),
(35, '2026-02-28-025247', 'App\\Database\\Migrations\\UpdateNotaTableStructure', 'default', 'App', 1772247228, 10),
(36, '2026-02-28-025424', 'App\\Database\\Migrations\\AddCodesToTables', 'default', 'App', 1772247387, 11),
(37, '2026-02-28-031043', 'App\\Database\\Migrations\\ImplementSystemMapKeuangan', 'default', 'App', 1772248294, 12),
(38, '2026-02-28-050250', 'App\\Database\\Migrations\\AddTaxAndDeductionsToTransactions', 'default', 'App', 1772255004, 13),
(39, '2026-03-02-151140', 'App\\Database\\Migrations\\AddCreatedAtToPenunjukRotasi', 'default', 'App', 1772464340, 14),
(40, '2026-03-02-152015', 'App\\Database\\Migrations\\AddDendaDiperolehToRotasi', 'default', 'App', 1772464979, 15),
(41, '2026-03-02-152051', 'App\\Database\\Migrations\\EnsureJenisRotasiCodes', 'default', 'App', 1772464979, 15),
(42, '2026-03-02-153740', 'App\\Database\\Migrations\\AddNunasPenggantiAndMekemitGroups', 'default', 'App', 1772465923, 16),
(43, '2026-03-02-155342', 'App\\Database\\Migrations\\AddSesiKeToJadwalRotasi', 'default', 'App', 1772466888, 17),
(44, '2026-03-02-163901', 'App\\Database\\Migrations\\AddDanaKasToTransaksiKeuangan', 'default', 'App', 1772469604, 18),
(45, '2026-03-04-110000', 'App\\Database\\Migrations\\AddCatatanKehadiranTables', 'default', 'App', 1772623638, 19),
(46, '2026-03-04-160118', 'App\\Database\\Migrations\\CreateMasterSettingsTables', 'default', 'App', 1772640112, 20),
(47, '2026-03-04-161923', 'App\\Database\\Migrations\\UpgradeSettingsAndMasterData', 'default', 'App', 1772641191, 21);

-- --------------------------------------------------------

--
-- Struktur dari tabel `nota`
--

CREATE TABLE `nota` (
  `id` int(9) UNSIGNED NOT NULL,
  `kode_nota` varchar(20) NOT NULL,
  `tanggal_nota` date DEFAULT NULL,
  `jenis_nota` varchar(50) DEFAULT NULL,
  `total_nominal` decimal(12,2) DEFAULT 0.00,
  `keterangan` text DEFAULT NULL,
  `dibuat_oleh` int(11) UNSIGNED DEFAULT NULL,
  `nomor_struk` varchar(50) DEFAULT NULL,
  `anggota_id` int(9) UNSIGNED DEFAULT NULL,
  `jenis_transaksi` enum('Pembayaran Denda','Pinjaman','Cicilan','Pemasukan','Pengeluaran') NOT NULL,
  `jumlah` decimal(12,2) NOT NULL,
  `status` enum('menunggu','selesai','dibatalkan') NOT NULL DEFAULT 'selesai',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `transaksi_keuangan_id` int(9) UNSIGNED DEFAULT NULL,
  `pinjaman_id` int(9) UNSIGNED DEFAULT NULL,
  `kehadiran_rotasi_id` int(11) UNSIGNED DEFAULT NULL,
  `saldo_sebelum` decimal(12,2) DEFAULT NULL,
  `saldo_sesudah` decimal(12,2) DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `total_bruto` decimal(12,2) DEFAULT NULL,
  `pajak_persen` decimal(5,2) DEFAULT NULL,
  `pajak_nominal` decimal(12,2) DEFAULT 0.00,
  `potongan_admin` decimal(12,2) DEFAULT 0.00,
  `potongan_lain` decimal(12,2) DEFAULT 0.00,
  `total_netto` decimal(12,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `nota`
--

INSERT INTO `nota` (`id`, `kode_nota`, `tanggal_nota`, `jenis_nota`, `total_nominal`, `keterangan`, `dibuat_oleh`, `nomor_struk`, `anggota_id`, `jenis_transaksi`, `jumlah`, `status`, `created_at`, `updated_at`, `transaksi_keuangan_id`, `pinjaman_id`, `kehadiran_rotasi_id`, `saldo_sebelum`, `saldo_sesudah`, `file_path`, `total_bruto`, `pajak_persen`, `pajak_nominal`, `potongan_admin`, `potongan_lain`, `total_netto`) VALUES
(1, 'NOTA-20260304-8C4684', '2026-03-04', 'pemasukan', '3800000.00', 'Terima dari: desa adat | APBN (Bantuan Pemerintah)', 2, 'STR-20260304141448-7107', NULL, 'Pembayaran Denda', '0.00', '', '2026-03-04 14:14:48', '2026-03-04 14:14:48', 1, NULL, NULL, '0.00', '3800000.00', NULL, '3800000.00', NULL, '0.00', '0.00', '0.00', '3800000.00'),
(2, 'NOTA-20260304-26364C', '2026-03-04', 'pemasukan', '578000.00', 'Terima dari: klian lama | Uang sisa (Iuran Wajib)', 2, 'STR-20260304141634-7806', 10, 'Pembayaran Denda', '0.00', '', '2026-03-04 14:16:34', '2026-03-04 14:16:34', 2, NULL, NULL, '3800000.00', '4378000.00', NULL, '578000.00', NULL, '0.00', '0.00', '0.00', '578000.00'),
(3, 'NOTA-20260304-4069F7', '2026-03-04', 'pemasukan', '25000.00', 'Terima dari: we budi ani | dana dagang (Sumbangan Sukarela)', 2, 'STR-20260304141740-3998', NULL, 'Pembayaran Denda', '0.00', '', '2026-03-04 14:17:40', '2026-03-04 14:17:40', 3, NULL, NULL, '4378000.00', '4403000.00', NULL, '25000.00', NULL, '0.00', '0.00', '0.00', '25000.00'),
(4, 'NOTA-20260306-FAE4A5', '2026-03-06', 'pemasukan', '30000.00', 'Terima dari: mas jawa | dana dagang (Sumbangan Sukarela)', 2, 'STR-20260306092431-5987', NULL, 'Pembayaran Denda', '0.00', '', '2026-03-06 09:24:31', '2026-03-06 09:24:31', 4, NULL, NULL, '4403000.00', '4433000.00', NULL, '30000.00', NULL, '0.00', '0.00', '0.00', '30000.00'),
(5, 'NOTA-20260331-57DF6E', '2026-03-31', 'pemasukan', '250000.00', 'Terima dari: klian desa | belin baas (Hasil Usaha)', 2, 'STR-20260331022525-7173', NULL, 'Pembayaran Denda', '0.00', '', '2026-03-31 02:25:25', '2026-03-31 02:25:25', 5, NULL, NULL, '4433000.00', '4683000.00', NULL, '250000.00', NULL, '0.00', '0.00', '0.00', '250000.00'),
(6, 'NOTA-20260331-827DAA', '2026-03-31', 'pinjaman', '200000.00', 'Pinjaman Anggota: I Made Rudi | 200000', 2, 'STR-20260331023312-1185', 23, 'Pembayaran Denda', '0.00', '', '2026-03-31 02:33:12', '2026-03-31 02:33:12', 6, 1, NULL, '4683000.00', '4483000.00', NULL, NULL, NULL, '0.00', '0.00', '0.00', NULL),
(7, 'NOTA-20260331-D062B2', '2026-03-31', 'pinjaman', '2000000.00', 'Pinjaman Anggota: I Kadek Budi | Pinjaman', 2, 'STR-20260331073541-5830', 15, 'Pembayaran Denda', '0.00', '', '2026-03-31 07:35:41', '2026-03-31 07:35:41', 7, 2, NULL, '4483000.00', '2483000.00', NULL, NULL, NULL, '0.00', '0.00', '0.00', NULL),
(8, 'NOTA-20260331-DEA4F6', '2026-03-31', 'pinjaman', '1000000.00', 'Pinjaman Anggota: I Putu Wisnu | Pinjaman', 2, 'STR-20260331073733-7313', 31, 'Pembayaran Denda', '0.00', '', '2026-03-31 07:37:33', '2026-03-31 07:37:33', 8, 3, NULL, '2483000.00', '1483000.00', NULL, NULL, NULL, '0.00', '0.00', '0.00', NULL),
(9, 'NOTA-20260331-C1B431', '2026-03-31', 'pemasukan', '20000.00', 'Terima dari: Belin roko ketaro  | Belin roko (Hasil Usaha)', 2, 'STR-20260331075244-4905', NULL, 'Pembayaran Denda', '0.00', '', '2026-03-31 07:52:44', '2026-03-31 07:52:44', 9, NULL, NULL, '1483000.00', '1503000.00', NULL, '20000.00', NULL, '0.00', '0.00', '0.00', '20000.00'),
(10, 'NOTA-20260331-C05F02', '2026-03-31', 'pinjaman', '1500000.00', 'Pinjaman Anggota: I Wayan Suarjana (Klian) | Pinjaman', 2, 'STR-20260331075420-8928', 13, 'Pembayaran Denda', '0.00', '', '2026-03-31 07:54:20', '2026-03-31 07:54:20', 10, 4, NULL, '1503000.00', '3000.00', NULL, NULL, NULL, '0.00', '0.00', '0.00', NULL),
(11, 'NOTA-20260403-D65F5C', '2026-04-03', 'pemasukan', '50000.00', 'Terima dari: Lelang malang | P (Hasil Usaha)', 2, 'STR-20260403154253-1198', 12, 'Pembayaran Denda', '0.00', '', '2026-04-03 15:42:53', '2026-04-03 15:42:53', 11, NULL, NULL, '3000.00', '53000.00', NULL, '50000.00', NULL, '0.00', '0.00', '0.00', '50000.00'),
(12, 'NOTA-20260403-DD6A18', '2026-04-03', 'pemasukan', '15000.00', 'Terima dari: Lelang baas | P (Hasil Usaha)', 2, 'STR-20260403154413-4941', 31, 'Pembayaran Denda', '0.00', '', '2026-04-03 15:44:13', '2026-04-03 15:44:13', 12, NULL, NULL, '53000.00', '68000.00', NULL, '15000.00', NULL, '0.00', '0.00', '0.00', '15000.00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id` int(11) UNSIGNED NOT NULL,
  `anggota_id` int(11) UNSIGNED DEFAULT NULL,
  `pinjaman_id` int(11) UNSIGNED DEFAULT NULL,
  `jumlah_pembayaran` int(11) NOT NULL DEFAULT 0,
  `jenis_pembayaran` enum('tunai','transfer','lainnya') NOT NULL DEFAULT 'tunai',
  `tanggal_pembayaran` date NOT NULL,
  `deskripsi` varchar(255) DEFAULT NULL,
  `jumlah_denda` int(11) NOT NULL DEFAULT 0,
  `total_pembayaran` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengaturan_rotasi`
--

CREATE TABLE `pengaturan_rotasi` (
  `id` int(11) UNSIGNED NOT NULL,
  `jenis_rotasi_kode` varchar(50) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `denda_dasar` int(11) NOT NULL DEFAULT 0,
  `kuota_default` int(11) NOT NULL DEFAULT 1,
  `dengan_eskalasi` tinyint(1) NOT NULL DEFAULT 0,
  `tipe_eskalasi` enum('none','doubling','linear') NOT NULL DEFAULT 'none',
  `multiplier_eskalasi` int(11) NOT NULL DEFAULT 2,
  `maksimal_kelipatan` int(11) DEFAULT NULL,
  `harus_membawa_item` tinyint(1) NOT NULL DEFAULT 0,
  `nama_item` varchar(100) DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengaturan_sistem`
--

CREATE TABLE `pengaturan_sistem` (
  `id` int(11) UNSIGNED NOT NULL,
  `kunci` varchar(100) NOT NULL,
  `nilai` text NOT NULL,
  `tipe` enum('text','number','boolean','json') NOT NULL DEFAULT 'text',
  `kategori` varchar(50) NOT NULL,
  `deskripsi` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengaturan_sistem`
--

INSERT INTO `pengaturan_sistem` (`id`, `kunci`, `nilai`, `tipe`, `kategori`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'denda_mekemit', '10000', 'number', 'denda', 'Denda dasar Mekemit', NULL, NULL),
(2, 'denda_nunas', '2000', 'number', 'denda', 'Denda dasar Nunas', NULL, NULL),
(3, 'denda_malang', '0', 'number', 'denda', 'Denda dasar Malang', NULL, NULL),
(4, 'denda_pesuan', '5000', 'number', 'denda', 'Denda dasar Pesuan Ambu', NULL, NULL),
(5, 'kuota_mekemit', '3', 'number', 'rotasi', 'Kuota anggota Mekemit', NULL, NULL),
(6, 'kuota_nunas', '1', 'number', 'rotasi', 'Kuota anggota Nunas', NULL, NULL),
(7, 'kuota_malang', '2', 'number', 'rotasi', 'Kuota anggota Malang', NULL, NULL),
(8, 'kuota_pesuan', '1', 'number', 'rotasi', 'Kuota anggota Pesuan', NULL, NULL),
(9, 'maksimal_kelipatan', '10', 'number', 'denda', 'Max multiplier denda', NULL, NULL),
(10, 'eskalasi_denda', 'true', 'boolean', 'denda', 'Aktifkan eskalasi denda', NULL, NULL),
(11, 'auto_generate_rotasi', 'false', 'boolean', 'rotasi', 'Auto generate jadwal', NULL, NULL),
(12, 'notif_email', 'false', 'boolean', 'umum', 'Aktifkan notifikasi email', NULL, NULL),
(13, 'nama_organisasi', 'OrgSys Pro', 'text', 'umum', 'Nama organisasi', NULL, NULL),
(14, 'app_name', 'Sistem Rotasi & Absensi', 'text', 'umum', NULL, NULL, NULL),
(15, 'app_address', 'Alamat Organisasi', 'text', 'umum', NULL, NULL, NULL),
(16, 'app_phone', '-', 'text', 'umum', NULL, NULL, NULL),
(17, 'member_grace_period', '30', 'number', 'keanggotaan', NULL, NULL, NULL),
(18, 'member_initial_fee', '50000', 'number', 'keanggotaan', NULL, NULL, NULL),
(19, 'member_resignation_notice', '7', 'number', 'keanggotaan', NULL, NULL, NULL),
(20, 'finance_currency_symbol', 'Rp', 'text', 'keuangan', NULL, NULL, NULL),
(21, 'finance_fiscal_year_start', '1', 'number', 'keuangan', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengguna_sistem`
--

CREATE TABLE `pengguna_sistem` (
  `id` int(11) UNSIGNED NOT NULL,
  `nama_pengguna` varchar(100) NOT NULL,
  `kata_sandi` varchar(255) NOT NULL,
  `peran` enum('superadmin','admin') NOT NULL DEFAULT 'admin',
  `anggota_id` int(11) UNSIGNED DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengguna_sistem`
--

INSERT INTO `pengguna_sistem` (`id`, `nama_pengguna`, `kata_sandi`, `peran`, `anggota_id`, `aktif`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'superadmin', '$2y$10$vR9AFXqbJpTKRa4cTTVBiuybVEoh.tGXuZs5bdGIFhrF4Ny.hAeka', 'superadmin', NULL, 1, '2026-02-27 07:07:06', NULL, NULL),
(2, 'deva', '$2y$10$28BHXxts6nmaFjogxKRqD.os0.4FBUEZlyJin26mh0WSreznPoFke', 'superadmin', NULL, 1, '2026-02-27 07:16:25', '2026-02-27 07:16:25', NULL),
(3, 'Jana', '$2y$10$gkXebpDUp6TF6YOWuJcqG.SgNSS4qWlx5xzpdVvI4Z3JhSZl/HgUm', 'admin', 13, 1, '2026-03-12 12:13:18', '2026-03-12 12:13:18', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `penunjuk_rotasi`
--

CREATE TABLE `penunjuk_rotasi` (
  `id` int(11) UNSIGNED NOT NULL,
  `jenis_rotasi_kode` varchar(50) NOT NULL,
  `anggota_id_terakhir` int(11) UNSIGNED DEFAULT NULL,
  `nomor_absen_terakhir` int(5) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `penunjuk_rotasi`
--

INSERT INTO `penunjuk_rotasi` (`id`, `jenis_rotasi_kode`, `anggota_id_terakhir`, `nomor_absen_terakhir`, `created_at`, `updated_at`) VALUES
(2, 'nunas', 2, 2, '2026-03-04 14:49:20', '2026-03-31 00:33:09'),
(3, 'pesuan-ambu', 27, 27, '2026-03-04 15:06:44', '2026-03-30 06:56:59'),
(4, 'mekemit', 40, 40, '2026-03-06 08:52:27', '2026-04-18 04:02:01'),
(5, 'malang', 10, 10, '2026-03-27 07:28:02', '2026-04-18 05:13:45');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pinjaman`
--

CREATE TABLE `pinjaman` (
  `id` int(9) UNSIGNED NOT NULL,
  `kode_pinjaman` varchar(20) NOT NULL,
  `anggota_id` int(9) UNSIGNED NOT NULL,
  `pemberi_pinjaman_id` int(9) UNSIGNED DEFAULT NULL COMMENT 'Kelian (Anggota ID) yang memberi pinjaman',
  `jumlah_pinjaman` int(11) NOT NULL DEFAULT 0,
  `jumlah_pembayaran` decimal(12,2) NOT NULL DEFAULT 0.00,
  `sisa_tagihan` int(11) NOT NULL DEFAULT 0,
  `status` enum('aktif','lunas') NOT NULL DEFAULT 'aktif',
  `tanggal_transaksi` date NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pinjaman`
--

INSERT INTO `pinjaman` (`id`, `kode_pinjaman`, `anggota_id`, `pemberi_pinjaman_id`, `jumlah_pinjaman`, `jumlah_pembayaran`, `sisa_tagihan`, `status`, `tanggal_transaksi`, `created_at`, `updated_at`) VALUES
(1, 'LOAN-20260331-8249BD', 23, 24, 200000, '0.00', 200000, 'aktif', '2026-03-31', '2026-03-31 02:33:12', '2026-03-31 02:33:12'),
(2, 'LOAN-20260331-D03442', 15, 13, 2000000, '0.00', 2000000, 'aktif', '2026-03-31', '2026-03-31 07:35:41', '2026-03-31 07:35:41'),
(3, 'LOAN-20260331-DE85FC', 31, 13, 1000000, '0.00', 1000000, 'aktif', '2026-03-31', '2026-03-31 07:37:33', '2026-03-31 07:37:33'),
(4, 'LOAN-20260331-C01655', 13, 13, 1500000, '0.00', 1500000, 'aktif', '2026-03-31', '2026-03-31 07:54:20', '2026-03-31 07:54:20');

-- --------------------------------------------------------

--
-- Struktur dari tabel `riwayat_denda_nunas`
--

CREATE TABLE `riwayat_denda_nunas` (
  `id` int(11) UNSIGNED NOT NULL,
  `siklus_nunas_id` int(11) UNSIGNED NOT NULL,
  `rotasi_id` int(11) UNSIGNED NOT NULL,
  `anggota_id` int(11) UNSIGNED NOT NULL,
  `urutan_dalam_siklus` int(11) NOT NULL,
  `denda_dasar` int(11) NOT NULL,
  `denda_aktual` int(11) NOT NULL,
  `status_kehadiran` enum('Hadir','Tidak Hadir') NOT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `riwayat_denda_nunas`
--

INSERT INTO `riwayat_denda_nunas` (`id`, `siklus_nunas_id`, `rotasi_id`, `anggota_id`, `urutan_dalam_siklus`, `denda_dasar`, `denda_aktual`, `status_kehadiran`, `created_at`) VALUES
(54, 1, 76, 34, 1, 2000, 2000, 'Tidak Hadir', NULL),
(55, 1, 77, 35, 2, 2000, 4000, 'Tidak Hadir', NULL),
(56, 1, 78, 36, 3, 2000, 8000, 'Tidak Hadir', NULL),
(57, 1, 79, 37, 4, 2000, 16000, 'Tidak Hadir', NULL),
(58, 1, 80, 38, 5, 2000, 32000, 'Tidak Hadir', NULL),
(59, 1, 81, 39, 6, 2000, 64000, 'Hadir', NULL),
(78, 1, 239, 40, 1, 2000, 2000, 'Tidak Hadir', NULL),
(79, 1, 240, 41, 2, 2000, 4000, 'Tidak Hadir', NULL),
(80, 1, 241, 42, 3, 2000, 8000, 'Tidak Hadir', NULL),
(81, 1, 242, 43, 4, 2000, 16000, 'Tidak Hadir', NULL),
(82, 1, 243, 1, 5, 2000, 32000, 'Tidak Hadir', NULL),
(83, 1, 244, 2, 6, 2000, 64000, 'Hadir', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `riwayat_sayye`
--

CREATE TABLE `riwayat_sayye` (
  `id` int(11) UNSIGNED NOT NULL,
  `anggota_id` int(9) UNSIGNED NOT NULL,
  `bulan` int(2) NOT NULL,
  `tahun` int(4) NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `status` enum('aktif','selesai') NOT NULL DEFAULT 'aktif',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `riwayat_transaksi_anggota`
--

CREATE TABLE `riwayat_transaksi_anggota` (
  `id` int(11) UNSIGNED NOT NULL,
  `anggota_id` int(9) UNSIGNED NOT NULL,
  `transaksi_keuangan_id` int(9) UNSIGNED DEFAULT NULL,
  `nota_id` int(9) UNSIGNED DEFAULT NULL,
  `jenis_transaksi` enum('pemasukan','pengeluaran','pinjaman','pembayaran_denda','cicilan','pengembalian_saldo') NOT NULL,
  `nominal` decimal(12,2) NOT NULL,
  `saldo_sebelum` decimal(12,2) NOT NULL DEFAULT 0.00,
  `saldo_sesudah` decimal(12,2) NOT NULL DEFAULT 0.00,
  `denda_dibayar` int(11) NOT NULL DEFAULT 0,
  `pinjaman_dibayar` int(11) NOT NULL DEFAULT 0,
  `keterangan` varchar(255) DEFAULT NULL,
  `dibuat_oleh` int(9) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `riwayat_transaksi_anggota`
--

INSERT INTO `riwayat_transaksi_anggota` (`id`, `anggota_id`, `transaksi_keuangan_id`, `nota_id`, `jenis_transaksi`, `nominal`, `saldo_sebelum`, `saldo_sesudah`, `denda_dibayar`, `pinjaman_dibayar`, `keterangan`, `dibuat_oleh`, `created_at`) VALUES
(1, 10, 2, 2, 'pemasukan', '578000.00', '0.00', '578000.00', 0, 0, 'Terima dari: klian lama | Uang sisa (Iuran Wajib)', 2, '2026-03-04 14:16:34'),
(2, 23, 6, NULL, 'pinjaman', '200000.00', '0.00', '-200000.00', 0, 0, 'Pinjaman Anggota: I Made Rudi | 200000', 2, '2026-03-31 02:33:12'),
(3, 15, 7, NULL, 'pinjaman', '2000000.00', '0.00', '-2000000.00', 0, 0, 'Pinjaman Anggota: I Kadek Budi | Pinjaman', 2, '2026-03-31 07:35:41'),
(4, 31, 8, NULL, 'pinjaman', '1000000.00', '0.00', '-1000000.00', 0, 0, 'Pinjaman Anggota: I Putu Wisnu | Pinjaman', 2, '2026-03-31 07:37:33'),
(5, 13, 10, NULL, 'pinjaman', '1500000.00', '0.00', '-1500000.00', 0, 0, 'Pinjaman Anggota: I Wayan Suarjana (Klian) | Pinjaman', 2, '2026-03-31 07:54:20'),
(6, 12, 11, 11, 'pemasukan', '50000.00', '0.00', '50000.00', 0, 0, 'Terima dari: Lelang malang | P (Hasil Usaha)', 2, '2026-04-03 15:42:53'),
(7, 31, 12, 12, 'pemasukan', '15000.00', '-1000000.00', '-985000.00', 0, 0, 'Terima dari: Lelang baas | P (Hasil Usaha)', 2, '2026-04-03 15:44:13');

-- --------------------------------------------------------

--
-- Struktur dari tabel `rotasi`
--

CREATE TABLE `rotasi` (
  `id` int(11) UNSIGNED NOT NULL,
  `kode_penugasan` varchar(20) DEFAULT NULL,
  `jadwal_rotasi_id` int(11) UNSIGNED NOT NULL,
  `anggota_id` int(9) UNSIGNED NOT NULL,
  `nomor_absen_saatiitu` int(5) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'aktif',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `denda_diperoleh` int(11) NOT NULL DEFAULT 0,
  `is_pengganti` tinyint(1) DEFAULT 0,
  `urutan_pengganti` int(11) DEFAULT 0,
  `grup_ke` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `rotasi`
--

INSERT INTO `rotasi` (`id`, `kode_penugasan`, `jadwal_rotasi_id`, `anggota_id`, `nomor_absen_saatiitu`, `status`, `created_at`, `updated_at`, `denda_diperoleh`, `is_pengganti`, `urutan_pengganti`, `grup_ke`) VALUES
(76, NULL, 24, 34, 34, 'Tidak Hadir', '2026-03-05 00:51:49', '2026-03-30 06:58:49', 2000, 0, 0, 0),
(77, NULL, 24, 35, 35, 'Tidak Hadir', '2026-03-05 00:52:39', '2026-03-30 06:58:49', 4000, 1, 1, 0),
(78, NULL, 24, 36, 36, 'Tidak Hadir', '2026-03-05 00:53:08', '2026-03-30 06:58:49', 8000, 1, 2, 0),
(79, NULL, 24, 37, 37, 'Tidak Hadir', '2026-03-05 00:53:21', '2026-03-30 06:58:49', 16000, 1, 3, 0),
(80, NULL, 24, 38, 38, 'Tidak Hadir', '2026-03-05 00:53:29', '2026-03-30 06:58:49', 32000, 1, 4, 0),
(81, NULL, 24, 39, 39, 'Hadir', '2026-03-05 00:53:36', '2026-03-30 06:58:49', 0, 1, 5, 0),
(92, NULL, 25, 1, 1, 'Hadir', '2026-03-06 08:52:25', '2026-03-06 10:16:28', 0, 0, 0, 0),
(93, NULL, 25, 2, 2, 'Hadir', '2026-03-06 08:52:25', '2026-03-06 08:52:28', 0, 0, 0, 0),
(94, NULL, 25, 3, 3, 'Hadir', '2026-03-06 08:52:25', '2026-03-06 08:52:29', 0, 0, 0, 0),
(95, NULL, 25, 4, 4, 'Hadir', '2026-03-06 08:52:25', '2026-03-06 08:52:30', 0, 0, 0, 0),
(96, NULL, 25, 5, 5, 'Hadir', '2026-03-06 08:52:25', '2026-03-06 08:52:31', 0, 0, 0, 0),
(97, NULL, 25, 6, 6, 'Tidak Hadir', '2026-03-06 08:52:25', '2026-03-06 08:53:04', 43000, 0, 0, 0),
(98, NULL, 25, 7, 7, 'Hadir', '2026-03-06 08:52:25', '2026-03-06 08:53:06', 0, 0, 0, 0),
(99, NULL, 25, 8, 8, 'Tidak Hadir', '2026-03-06 08:52:25', '2026-03-06 08:53:08', 43000, 0, 0, 0),
(100, NULL, 25, 9, 9, 'Hadir', '2026-03-06 08:52:25', '2026-03-06 08:53:09', 0, 0, 0, 0),
(101, NULL, 25, 10, 10, 'Hadir', '2026-03-06 08:52:25', '2026-03-06 08:53:11', 0, 0, 0, 0),
(102, NULL, 25, 11, 11, 'Tidak Hadir', '2026-03-06 08:52:25', '2026-03-06 08:53:12', 43000, 0, 0, 0),
(103, NULL, 25, 12, 12, 'Hadir', '2026-03-06 08:52:25', '2026-03-06 08:53:15', 0, 0, 0, 0),
(104, NULL, 25, 14, 14, 'Tidak Hadir', '2026-03-06 08:52:25', '2026-03-06 08:53:18', 43000, 0, 0, 0),
(105, NULL, 25, 15, 15, 'Hadir', '2026-03-06 08:52:25', '2026-03-06 08:53:19', 0, 0, 0, 0),
(106, NULL, 25, 16, 16, 'Tidak Hadir', '2026-03-06 08:52:25', '2026-03-06 08:53:26', 43000, 0, 0, 0),
(107, NULL, 25, 17, 17, 'Hadir', '2026-03-06 08:52:25', '2026-03-06 08:53:32', 0, 0, 0, 0),
(108, NULL, 25, 18, 18, 'Tidak Hadir', '2026-03-06 08:52:25', '2026-03-06 08:53:36', 43000, 0, 0, 0),
(109, NULL, 25, 19, 19, 'Tidak Hadir', '2026-03-06 08:52:25', '2026-03-06 08:53:38', 43000, 0, 0, 0),
(110, NULL, 25, 20, 20, 'Hadir', '2026-03-06 08:52:25', '2026-03-06 08:53:40', 0, 0, 0, 0),
(111, NULL, 25, 21, 21, 'Hadir', '2026-03-06 08:52:25', '2026-03-06 08:53:41', 0, 0, 0, 0),
(112, NULL, 25, 22, 22, 'Tidak Hadir', '2026-03-06 08:52:25', '2026-03-06 08:53:43', 43000, 0, 0, 0),
(113, NULL, 25, 23, 23, 'Hadir', '2026-03-06 08:52:25', '2026-03-06 08:53:45', 0, 0, 0, 0),
(114, NULL, 25, 25, 25, 'Hadir', '2026-03-06 08:52:25', '2026-03-06 08:53:47', 0, 0, 0, 0),
(115, NULL, 25, 26, 26, 'Hadir', '2026-03-06 08:52:25', '2026-03-06 08:53:49', 0, 0, 0, 0),
(116, NULL, 25, 27, 27, 'Tidak Hadir', '2026-03-06 08:52:25', '2026-03-06 08:53:51', 43000, 0, 0, 0),
(117, NULL, 25, 28, 28, 'Tidak Hadir', '2026-03-06 08:52:25', '2026-03-06 08:53:55', 43000, 0, 0, 0),
(118, NULL, 25, 29, 29, 'Tidak Hadir', '2026-03-06 08:52:25', '2026-03-06 08:54:00', 43000, 0, 0, 0),
(119, NULL, 25, 30, 30, 'Hadir', '2026-03-06 08:52:25', '2026-03-06 08:54:01', 0, 0, 0, 0),
(120, NULL, 25, 31, 31, 'Hadir', '2026-03-06 08:52:25', '2026-03-06 08:54:02', 0, 0, 0, 0),
(121, NULL, 25, 32, 32, 'Hadir', '2026-03-06 08:52:25', '2026-03-06 08:54:04', 0, 0, 0, 0),
(122, NULL, 25, 33, 33, 'Hadir', '2026-03-06 08:52:25', '2026-03-06 09:36:27', 0, 0, 0, 0),
(123, NULL, 25, 34, 34, 'Hadir', '2026-03-06 08:52:25', '2026-03-06 08:54:09', 0, 0, 0, 0),
(124, NULL, 25, 35, 35, 'Hadir', '2026-03-06 08:52:25', '2026-03-06 08:54:10', 0, 0, 0, 0),
(125, NULL, 25, 36, 36, 'Hadir', '2026-03-06 08:52:25', '2026-03-06 08:54:13', 0, 0, 0, 0),
(126, NULL, 25, 37, 37, 'Tidak Hadir', '2026-03-06 08:52:25', '2026-03-06 08:54:38', 43000, 0, 0, 0),
(127, NULL, 25, 38, 38, 'Hadir', '2026-03-06 08:52:25', '2026-03-07 12:58:41', 0, 0, 0, 0),
(128, NULL, 25, 39, 39, 'Hadir', '2026-03-06 08:52:25', '2026-03-06 08:54:45', 0, 0, 0, 0),
(129, NULL, 25, 40, 40, 'Hadir', '2026-03-06 08:52:25', '2026-03-06 08:54:46', 0, 0, 0, 0),
(130, NULL, 25, 41, 41, 'Hadir', '2026-03-06 08:52:25', '2026-03-06 08:54:48', 0, 0, 0, 0),
(131, NULL, 25, 42, 42, 'Tidak Hadir', '2026-03-06 08:52:25', '2026-03-06 08:54:50', 43000, 0, 0, 0),
(132, NULL, 25, 43, 43, 'Hadir', '2026-03-06 08:52:25', '2026-03-06 08:54:56', 0, 0, 0, 0),
(133, NULL, 26, 1, 1, 'Tidak Hadir', '2026-03-06 09:17:27', '2026-03-06 09:17:30', 5000, 0, 0, 0),
(134, NULL, 26, 2, 2, 'Hadir', '2026-03-06 09:17:27', '2026-03-06 09:17:33', 0, 0, 0, 0),
(135, NULL, 26, 3, 3, 'Hadir', '2026-03-06 09:17:27', '2026-03-06 09:17:34', 0, 0, 0, 0),
(136, NULL, 26, 4, 4, 'Tidak Hadir', '2026-03-06 09:17:27', '2026-03-06 09:17:36', 5000, 0, 0, 0),
(137, NULL, 26, 5, 5, 'Hadir', '2026-03-06 09:17:27', '2026-03-06 09:17:38', 0, 0, 0, 0),
(138, NULL, 26, 6, 6, 'Tidak Hadir', '2026-03-06 09:17:27', '2026-03-06 09:17:41', 5000, 0, 0, 0),
(139, NULL, 26, 7, 7, 'Hadir', '2026-03-06 09:17:27', '2026-03-06 09:17:47', 0, 0, 0, 0),
(140, NULL, 26, 8, 8, 'Tidak Hadir', '2026-03-06 09:17:27', '2026-03-06 09:17:50', 5000, 0, 0, 0),
(141, NULL, 26, 9, 9, 'Tidak Hadir', '2026-03-06 09:17:27', '2026-03-06 09:17:53', 5000, 0, 0, 0),
(142, NULL, 26, 10, 10, 'Tidak Hadir', '2026-03-06 09:17:27', '2026-03-06 09:17:58', 5000, 0, 0, 0),
(143, NULL, 26, 11, 11, 'Tidak Hadir', '2026-03-06 09:17:27', '2026-03-06 09:18:00', 5000, 0, 0, 0),
(144, NULL, 26, 12, 12, 'Tidak Hadir', '2026-03-06 09:17:27', '2026-03-06 09:18:03', 5000, 0, 0, 0),
(145, NULL, 26, 14, 14, 'Tidak Hadir', '2026-03-06 09:17:27', '2026-03-06 09:18:05', 5000, 0, 0, 0),
(146, NULL, 26, 15, 15, 'Tidak Hadir', '2026-03-06 09:17:27', '2026-03-06 09:18:08', 5000, 0, 0, 0),
(147, NULL, 26, 16, 16, 'Tidak Hadir', '2026-03-06 09:17:27', '2026-03-06 09:18:11', 5000, 0, 0, 0),
(148, NULL, 26, 17, 17, 'Hadir', '2026-03-06 09:17:27', '2026-03-06 09:18:14', 0, 0, 0, 0),
(149, NULL, 26, 18, 18, 'Tidak Hadir', '2026-03-06 09:17:27', '2026-03-06 09:18:18', 5000, 0, 0, 0),
(150, NULL, 26, 19, 19, 'Tidak Hadir', '2026-03-06 09:17:27', '2026-03-06 09:18:19', 5000, 0, 0, 0),
(151, NULL, 26, 20, 20, 'Tidak Hadir', '2026-03-06 09:17:27', '2026-03-06 09:18:29', 5000, 0, 0, 0),
(152, NULL, 26, 21, 21, 'Hadir', '2026-03-06 09:17:27', '2026-03-06 09:18:31', 0, 0, 0, 0),
(153, NULL, 26, 22, 22, 'Tidak Hadir', '2026-03-06 09:17:27', '2026-03-06 09:18:33', 5000, 0, 0, 0),
(154, NULL, 26, 23, 23, 'Tidak Hadir', '2026-03-06 09:17:27', '2026-03-06 09:18:35', 5000, 0, 0, 0),
(155, NULL, 26, 25, 25, 'Tidak Hadir', '2026-03-06 09:17:27', '2026-03-06 09:18:38', 5000, 0, 0, 0),
(156, NULL, 26, 26, 26, 'Tidak Hadir', '2026-03-06 09:17:27', '2026-03-06 09:18:41', 5000, 0, 0, 0),
(157, NULL, 26, 27, 27, 'Tidak Hadir', '2026-03-06 09:17:27', '2026-03-06 09:18:44', 5000, 0, 0, 0),
(158, NULL, 26, 28, 28, 'Tidak Hadir', '2026-03-06 09:17:27', '2026-03-06 09:18:47', 5000, 0, 0, 0),
(159, NULL, 26, 29, 29, 'Tidak Hadir', '2026-03-06 09:17:27', '2026-03-06 09:18:48', 5000, 0, 0, 0),
(160, NULL, 26, 30, 30, 'Hadir', '2026-03-06 09:17:27', '2026-03-06 09:18:59', 0, 0, 0, 0),
(161, NULL, 26, 31, 31, 'Hadir', '2026-03-06 09:17:27', '2026-03-06 09:18:57', 0, 0, 0, 0),
(162, NULL, 26, 32, 32, 'Tidak Hadir', '2026-03-06 09:17:27', '2026-03-06 09:19:02', 5000, 0, 0, 0),
(163, NULL, 26, 33, 33, 'Tidak Hadir', '2026-03-06 09:17:27', '2026-03-06 09:19:04', 5000, 0, 0, 0),
(164, NULL, 26, 34, 34, 'Tidak Hadir', '2026-03-06 09:17:27', '2026-03-06 09:19:07', 5000, 0, 0, 0),
(165, NULL, 26, 35, 35, 'Tidak Hadir', '2026-03-06 09:17:27', '2026-03-06 09:19:10', 5000, 0, 0, 0),
(166, NULL, 26, 36, 36, 'Hadir', '2026-03-06 09:17:27', '2026-03-06 09:19:11', 0, 0, 0, 0),
(167, NULL, 26, 37, 37, 'Tidak Hadir', '2026-03-06 09:17:27', '2026-03-06 09:19:14', 5000, 0, 0, 0),
(168, NULL, 26, 38, 38, 'Tidak Hadir', '2026-03-06 09:17:27', '2026-03-06 09:19:16', 5000, 0, 0, 0),
(169, NULL, 26, 39, 39, 'Tidak Hadir', '2026-03-06 09:17:27', '2026-03-06 09:19:22', 5000, 0, 0, 0),
(170, NULL, 26, 40, 40, 'Hadir', '2026-03-06 09:17:27', '2026-03-06 09:19:24', 0, 0, 0, 0),
(171, NULL, 26, 41, 41, 'Tidak Hadir', '2026-03-06 09:17:27', '2026-03-06 09:19:27', 5000, 0, 0, 0),
(172, NULL, 26, 42, 42, 'Tidak Hadir', '2026-03-06 09:17:27', '2026-03-06 09:19:33', 5000, 0, 0, 0),
(173, NULL, 26, 43, 43, 'Hadir', '2026-03-06 09:17:27', '2026-03-06 09:20:24', 0, 0, 0, 0),
(174, NULL, 27, 1, 1, 'Hadir', '2026-03-07 12:53:48', '2026-03-07 12:53:51', 0, 0, 0, 0),
(175, NULL, 27, 2, 2, 'Hadir', '2026-03-07 12:53:48', '2026-03-07 12:53:52', 0, 0, 0, 0),
(176, NULL, 27, 3, 3, 'Hadir', '2026-03-07 12:53:48', '2026-03-07 12:53:53', 0, 0, 0, 0),
(177, NULL, 27, 4, 4, 'Hadir', '2026-03-07 12:53:48', '2026-03-07 12:53:59', 0, 0, 0, 0),
(178, NULL, 27, 5, 5, 'Hadir', '2026-03-07 12:53:48', '2026-03-07 12:54:00', 0, 0, 0, 0),
(179, NULL, 27, 6, 6, 'Tidak Hadir', '2026-03-07 12:53:48', '2026-03-07 12:54:02', 43000, 0, 0, 0),
(180, NULL, 27, 7, 7, 'Hadir', '2026-03-07 12:53:48', '2026-03-07 12:54:03', 0, 0, 0, 0),
(181, NULL, 27, 8, 8, 'Hadir', '2026-03-07 12:53:48', '2026-03-07 12:54:05', 0, 0, 0, 0),
(182, NULL, 27, 9, 9, 'Hadir', '2026-03-07 12:53:48', '2026-03-07 12:54:07', 0, 0, 0, 0),
(183, NULL, 27, 10, 10, 'Hadir', '2026-03-07 12:53:48', '2026-03-07 12:54:08', 0, 0, 0, 0),
(184, NULL, 27, 11, 11, 'Tidak Hadir', '2026-03-07 12:53:48', '2026-03-07 12:54:10', 43000, 0, 0, 0),
(185, NULL, 27, 12, 12, 'Hadir', '2026-03-07 12:53:48', '2026-03-07 12:54:11', 0, 0, 0, 0),
(186, NULL, 27, 14, 14, 'Tidak Hadir', '2026-03-07 12:53:48', '2026-03-07 12:54:15', 43000, 0, 0, 0),
(187, NULL, 27, 15, 15, 'Hadir', '2026-03-07 12:53:48', '2026-03-07 12:54:17', 0, 0, 0, 0),
(188, NULL, 27, 16, 16, 'Tidak Hadir', '2026-03-07 12:53:48', '2026-03-07 12:54:21', 43000, 0, 0, 0),
(189, NULL, 27, 17, 17, 'Hadir', '2026-03-07 12:53:48', '2026-03-07 12:54:22', 0, 0, 0, 0),
(190, NULL, 27, 18, 18, 'Tidak Hadir', '2026-03-07 12:53:48', '2026-03-07 12:54:25', 43000, 0, 0, 0),
(191, NULL, 27, 19, 19, 'Tidak Hadir', '2026-03-07 12:53:48', '2026-03-07 12:54:27', 43000, 0, 0, 0),
(192, NULL, 27, 20, 20, 'Hadir', '2026-03-07 12:53:48', '2026-03-07 12:54:27', 0, 0, 0, 0),
(193, NULL, 27, 21, 21, 'Hadir', '2026-03-07 12:53:48', '2026-03-07 12:54:30', 0, 0, 0, 0),
(194, NULL, 27, 22, 22, 'Tidak Hadir', '2026-03-07 12:53:48', '2026-03-07 12:54:32', 43000, 0, 0, 0),
(195, NULL, 27, 23, 23, 'Hadir', '2026-03-07 12:53:48', '2026-03-07 12:54:34', 0, 0, 0, 0),
(196, NULL, 27, 25, 25, 'Hadir', '2026-03-07 12:53:48', '2026-03-07 12:54:35', 0, 0, 0, 0),
(197, NULL, 27, 26, 26, 'Hadir', '2026-03-07 12:53:48', '2026-03-07 12:54:36', 0, 0, 0, 0),
(198, NULL, 27, 27, 27, 'Hadir', '2026-03-07 12:53:48', '2026-03-07 12:54:39', 0, 0, 0, 0),
(199, NULL, 27, 28, 28, 'Tidak Hadir', '2026-03-07 12:53:48', '2026-03-07 12:54:44', 43000, 0, 0, 0),
(200, NULL, 27, 29, 29, 'Hadir', '2026-03-07 12:53:48', '2026-03-07 12:54:47', 0, 0, 0, 0),
(201, NULL, 27, 30, 30, 'Hadir', '2026-03-07 12:53:48', '2026-03-07 12:54:48', 0, 0, 0, 0),
(202, NULL, 27, 31, 31, 'Hadir', '2026-03-07 12:53:48', '2026-03-07 12:54:49', 0, 0, 0, 0),
(203, NULL, 27, 32, 32, 'Hadir', '2026-03-07 12:53:48', '2026-03-07 12:55:01', 0, 0, 0, 0),
(204, NULL, 27, 33, 33, 'Hadir', '2026-03-07 12:53:48', '2026-03-07 12:55:09', 0, 0, 0, 0),
(205, NULL, 27, 34, 34, 'Hadir', '2026-03-07 12:53:48', '2026-03-07 12:55:10', 0, 0, 0, 0),
(206, NULL, 27, 35, 35, 'Hadir', '2026-03-07 12:53:48', '2026-03-07 13:05:32', 0, 0, 0, 0),
(207, NULL, 27, 36, 36, 'Hadir', '2026-03-07 12:53:48', '2026-03-07 12:55:13', 0, 0, 0, 0),
(208, NULL, 27, 37, 37, 'Tidak Hadir', '2026-03-07 12:53:48', '2026-03-07 12:55:15', 43000, 0, 0, 0),
(209, NULL, 27, 38, 38, 'Hadir', '2026-03-07 12:53:48', '2026-03-07 12:55:17', 0, 0, 0, 0),
(210, NULL, 27, 39, 39, 'Hadir', '2026-03-07 12:53:48', '2026-03-07 12:55:19', 0, 0, 0, 0),
(211, NULL, 27, 40, 40, 'Hadir', '2026-03-07 12:53:48', '2026-03-07 12:55:20', 0, 0, 0, 0),
(212, NULL, 27, 41, 41, 'Hadir', '2026-03-07 12:53:48', '2026-03-07 12:55:21', 0, 0, 0, 0),
(213, NULL, 27, 42, 42, 'Hadir', '2026-03-07 12:53:48', '2026-03-07 13:05:41', 0, 0, 0, 0),
(214, NULL, 27, 43, 43, 'Hadir', '2026-03-07 12:53:48', '2026-03-07 12:55:25', 0, 0, 0, 0),
(215, NULL, 28, 16, 16, 'Hadir', '2026-03-27 07:24:55', '2026-03-30 06:56:59', 0, 0, 0, 0),
(216, NULL, 28, 17, 17, 'Hadir', '2026-03-27 07:24:55', '2026-03-30 06:56:59', 0, 0, 0, 0),
(217, NULL, 29, 18, 18, 'Hadir', '2026-03-27 07:25:26', '2026-03-30 06:56:09', 0, 0, 0, 0),
(218, NULL, 29, 19, 19, 'Hadir', '2026-03-27 07:25:26', '2026-03-30 06:56:09', 0, 0, 0, 0),
(219, NULL, 29, 20, 20, 'Hadir', '2026-03-27 07:25:26', '2026-03-30 06:56:09', 0, 0, 0, 0),
(220, NULL, 29, 21, 21, 'Hadir', '2026-03-27 07:25:26', '2026-03-30 06:56:09', 0, 0, 0, 0),
(221, NULL, 29, 22, 22, 'Hadir', '2026-03-27 07:25:26', '2026-03-30 06:56:09', 0, 0, 0, 0),
(222, NULL, 29, 23, 23, 'Hadir', '2026-03-27 07:25:26', '2026-03-30 06:56:09', 0, 0, 0, 0),
(223, NULL, 29, 24, 24, 'Hadir', '2026-03-27 07:25:26', '2026-03-30 06:56:09', 0, 0, 0, 0),
(224, NULL, 29, 25, 25, 'Hadir', '2026-03-27 07:25:26', '2026-03-30 06:56:09', 0, 0, 0, 0),
(225, NULL, 29, 26, 26, 'Hadir', '2026-03-27 07:25:26', '2026-03-30 06:56:09', 0, 0, 0, 0),
(226, NULL, 29, 27, 27, 'Hadir', '2026-03-27 07:25:26', '2026-03-30 06:56:09', 0, 0, 0, 0),
(227, NULL, 30, 5, 5, 'Hadir', '2026-03-27 07:28:26', '2026-03-30 06:58:23', 0, 0, 0, 0),
(228, NULL, 30, 6, 6, 'Hadir', '2026-03-27 07:28:26', '2026-03-30 06:58:23', 0, 0, 0, 0),
(229, NULL, 31, 7, 7, 'Hadir', '2026-03-27 07:28:58', '2026-03-30 06:58:07', 0, 0, 0, 0),
(230, NULL, 31, 8, 8, 'Hadir', '2026-03-27 07:28:58', '2026-03-30 06:58:07', 0, 0, 0, 0),
(239, NULL, 33, 40, 40, 'Tidak Hadir', '2026-03-31 00:28:15', '2026-03-31 00:33:09', 2000, 0, 0, 0),
(240, NULL, 33, 41, 41, 'Tidak Hadir', '2026-03-31 00:28:23', '2026-03-31 00:33:09', 4000, 1, 1, 0),
(241, NULL, 33, 42, 42, 'Tidak Hadir', '2026-03-31 00:28:27', '2026-03-31 00:33:09', 8000, 1, 2, 0),
(242, NULL, 33, 43, 43, 'Tidak Hadir', '2026-03-31 00:28:51', '2026-03-31 00:33:09', 16000, 1, 3, 0),
(243, NULL, 33, 1, 1, 'Tidak Hadir', '2026-03-31 00:28:56', '2026-03-31 00:33:09', 32000, 1, 4, 0),
(244, NULL, 33, 2, 2, 'Hadir', '2026-03-31 00:32:32', '2026-03-31 00:33:09', 0, 1, 5, 0),
(245, NULL, 34, 9, 9, 'Hadir', '2026-03-31 11:14:53', '2026-03-31 11:15:09', 0, 0, 0, 0),
(246, NULL, 34, 10, 10, 'Hadir', '2026-03-31 11:14:53', '2026-03-31 11:15:09', 0, 0, 0, 0),
(247, NULL, 35, 1, 1, 'Tidak Hadir', '2026-03-31 22:37:55', '2026-04-02 02:08:45', 5000, 0, 0, 0),
(248, NULL, 35, 2, 2, 'Hadir', '2026-03-31 22:37:55', '2026-04-02 02:08:50', 0, 0, 0, 0),
(249, NULL, 35, 3, 3, 'Tidak Hadir', '2026-03-31 22:37:55', '2026-04-02 02:08:55', 5000, 0, 0, 0),
(250, NULL, 35, 4, 4, 'Hadir', '2026-03-31 22:37:55', '2026-04-02 02:10:56', 0, 0, 0, 0),
(251, NULL, 35, 5, 5, 'Tidak Hadir', '2026-03-31 22:37:55', '2026-04-02 02:11:02', 5000, 0, 0, 0),
(252, NULL, 35, 6, 6, 'Tidak Hadir', '2026-03-31 22:37:55', '2026-04-02 02:11:21', 5000, 0, 0, 0),
(253, NULL, 35, 7, 7, 'Hadir', '2026-03-31 22:37:55', '2026-04-02 02:11:31', 0, 0, 0, 0),
(254, NULL, 35, 8, 8, 'Tidak Hadir', '2026-03-31 22:37:55', '2026-04-02 02:11:34', 5000, 0, 0, 0),
(255, NULL, 35, 9, 9, 'Hadir', '2026-03-31 22:37:55', '2026-04-02 02:11:37', 0, 0, 0, 0),
(256, NULL, 35, 10, 10, 'Tidak Hadir', '2026-03-31 22:37:55', '2026-04-02 02:11:44', 5000, 0, 0, 0),
(257, NULL, 35, 11, 11, 'Tidak Hadir', '2026-03-31 22:37:55', '2026-04-02 02:11:53', 5000, 0, 0, 0),
(258, NULL, 35, 12, 12, 'Hadir', '2026-03-31 22:37:55', '2026-04-02 02:11:57', 0, 0, 0, 0),
(259, NULL, 35, 14, 14, 'Tidak Hadir', '2026-03-31 22:37:55', '2026-04-02 02:12:02', 5000, 0, 0, 0),
(260, NULL, 35, 15, 15, 'Hadir', '2026-03-31 22:37:55', '2026-04-02 02:12:08', 0, 0, 0, 0),
(261, NULL, 35, 16, 16, 'Tidak Hadir', '2026-03-31 22:37:55', '2026-04-02 02:12:11', 5000, 0, 0, 0),
(262, NULL, 35, 17, 17, 'Hadir', '2026-03-31 22:37:55', '2026-04-02 02:12:14', 0, 0, 0, 0),
(263, NULL, 35, 18, 18, 'Tidak Hadir', '2026-03-31 22:37:55', '2026-04-02 02:12:21', 5000, 0, 0, 0),
(264, NULL, 35, 19, 19, 'Tidak Hadir', '2026-03-31 22:37:55', '2026-04-02 02:12:27', 5000, 0, 0, 0),
(265, NULL, 35, 20, 20, 'Tidak Hadir', '2026-03-31 22:37:55', '2026-04-02 02:12:32', 5000, 0, 0, 0),
(266, NULL, 35, 21, 21, 'Tidak Hadir', '2026-03-31 22:37:55', '2026-04-02 02:12:38', 5000, 0, 0, 0),
(267, NULL, 35, 22, 22, 'Tidak Hadir', '2026-03-31 22:37:55', '2026-04-02 02:12:40', 5000, 0, 0, 0),
(268, NULL, 35, 23, 23, 'Hadir', '2026-03-31 22:37:55', '2026-04-02 02:12:43', 0, 0, 0, 0),
(269, NULL, 35, 25, 25, 'Hadir', '2026-03-31 22:37:55', '2026-04-02 02:10:17', 0, 0, 0, 0),
(270, NULL, 35, 26, 26, 'Tidak Hadir', '2026-03-31 22:37:55', '2026-04-02 02:12:51', 5000, 0, 0, 0),
(271, NULL, 35, 27, 27, 'Tidak Hadir', '2026-03-31 22:37:55', '2026-04-02 02:12:54', 5000, 0, 0, 0),
(272, NULL, 35, 28, 28, 'Tidak Hadir', '2026-03-31 22:37:55', '2026-04-02 02:12:57', 5000, 0, 0, 0),
(273, NULL, 35, 29, 29, 'Hadir', '2026-03-31 22:37:55', '2026-04-02 02:13:05', 0, 0, 0, 0),
(274, NULL, 35, 30, 30, 'Tidak Hadir', '2026-03-31 22:37:55', '2026-04-02 02:13:11', 5000, 0, 0, 0),
(275, NULL, 35, 31, 31, 'Tidak Hadir', '2026-03-31 22:37:55', '2026-04-02 02:13:16', 5000, 0, 0, 0),
(276, NULL, 35, 32, 32, 'Tidak Hadir', '2026-03-31 22:37:55', '2026-04-02 02:13:19', 5000, 0, 0, 0),
(277, NULL, 35, 33, 33, 'Hadir', '2026-03-31 22:37:55', '2026-04-02 02:14:45', 0, 0, 0, 0),
(278, NULL, 35, 34, 34, 'Tidak Hadir', '2026-03-31 22:37:55', '2026-04-02 02:13:37', 5000, 0, 0, 0),
(279, NULL, 35, 35, 35, 'Hadir', '2026-03-31 22:37:55', '2026-04-01 12:55:57', 0, 0, 0, 0),
(280, NULL, 35, 36, 36, 'Hadir', '2026-03-31 22:37:55', '2026-04-02 02:13:41', 0, 0, 0, 0),
(281, NULL, 35, 37, 37, 'Tidak Hadir', '2026-03-31 22:37:55', '2026-04-02 02:13:46', 5000, 0, 0, 0),
(282, NULL, 35, 38, 38, 'Hadir', '2026-03-31 22:37:55', '2026-04-01 12:55:14', 0, 0, 0, 0),
(283, NULL, 35, 39, 39, 'Tidak Hadir', '2026-03-31 22:37:55', '2026-04-02 02:13:50', 5000, 0, 0, 0),
(284, NULL, 35, 40, 40, 'Hadir', '2026-03-31 22:37:55', '2026-04-02 02:10:28', 0, 0, 0, 0),
(285, NULL, 35, 41, 41, 'Tidak Hadir', '2026-03-31 22:37:55', '2026-04-02 02:13:53', 5000, 0, 0, 0),
(286, NULL, 35, 42, 42, 'Tidak Hadir', '2026-03-31 22:37:55', '2026-04-02 02:13:56', 5000, 0, 0, 0),
(287, NULL, 35, 43, 43, 'Tidak Hadir', '2026-03-31 22:37:55', '2026-04-02 02:13:59', 5000, 0, 0, 0),
(288, NULL, 36, 41, 41, 'Tidak Hadir', '2026-04-02 02:15:44', '2026-04-02 02:18:00', 5000, 0, 0, 0),
(289, NULL, 36, 42, 42, 'Tidak Hadir', '2026-04-02 02:15:44', '2026-04-02 02:18:03', 5000, 0, 0, 0),
(290, NULL, 36, 43, 43, 'Tidak Hadir', '2026-04-02 02:15:44', '2026-04-02 02:18:07', 5000, 0, 0, 0),
(291, NULL, 36, 1, 1, 'Tidak Hadir', '2026-04-02 02:15:44', '2026-04-02 02:15:50', 5000, 0, 0, 0),
(292, NULL, 36, 2, 2, 'Tidak Hadir', '2026-04-02 02:15:44', '2026-04-02 02:15:53', 5000, 0, 0, 0),
(293, NULL, 36, 3, 3, 'Hadir', '2026-04-02 02:15:44', '2026-04-02 02:15:54', 0, 0, 0, 0),
(294, NULL, 36, 4, 4, 'Hadir', '2026-04-02 02:15:44', '2026-04-02 02:15:56', 0, 0, 0, 0),
(295, NULL, 36, 5, 5, 'Hadir', '2026-04-02 02:15:44', '2026-04-02 02:16:03', 0, 0, 0, 0),
(296, NULL, 36, 6, 6, 'Tidak Hadir', '2026-04-02 02:15:44', '2026-04-02 02:16:09', 5000, 0, 0, 0),
(297, NULL, 36, 7, 7, 'Hadir', '2026-04-02 02:15:44', '2026-04-02 02:16:05', 0, 0, 0, 0),
(298, NULL, 36, 8, 8, 'Tidak Hadir', '2026-04-02 02:15:44', '2026-04-02 02:16:12', 5000, 0, 0, 0),
(299, NULL, 36, 9, 9, 'Hadir', '2026-04-02 02:15:44', '2026-04-02 02:16:14', 0, 0, 0, 0),
(300, NULL, 36, 10, 10, 'Tidak Hadir', '2026-04-02 02:15:44', '2026-04-02 02:16:16', 5000, 0, 0, 0),
(301, NULL, 36, 11, 11, 'Tidak Hadir', '2026-04-02 02:15:44', '2026-04-02 02:16:20', 5000, 0, 0, 0),
(302, NULL, 36, 12, 12, 'Tidak Hadir', '2026-04-02 02:15:44', '2026-04-02 02:16:23', 5000, 0, 0, 0),
(303, NULL, 36, 14, 14, 'Tidak Hadir', '2026-04-02 02:15:44', '2026-04-02 02:16:26', 5000, 0, 0, 0),
(304, NULL, 36, 15, 15, 'Hadir', '2026-04-02 02:15:44', '2026-04-02 02:16:27', 0, 0, 0, 0),
(305, NULL, 36, 16, 16, 'Tidak Hadir', '2026-04-02 02:15:44', '2026-04-02 02:16:30', 5000, 0, 0, 0),
(306, NULL, 36, 17, 17, 'Tidak Hadir', '2026-04-02 02:15:44', '2026-04-02 02:16:35', 5000, 0, 0, 0),
(307, NULL, 36, 18, 18, 'Tidak Hadir', '2026-04-02 02:15:44', '2026-04-02 02:16:36', 5000, 0, 0, 0),
(308, NULL, 36, 19, 19, 'Tidak Hadir', '2026-04-02 02:15:44', '2026-04-02 02:16:38', 5000, 0, 0, 0),
(309, NULL, 36, 20, 20, 'Tidak Hadir', '2026-04-02 02:15:44', '2026-04-02 02:16:42', 5000, 0, 0, 0),
(310, NULL, 36, 21, 21, 'Hadir', '2026-04-02 02:15:44', '2026-04-02 02:16:43', 0, 0, 0, 0),
(311, NULL, 36, 22, 22, 'Tidak Hadir', '2026-04-02 02:15:44', '2026-04-02 02:16:46', 5000, 0, 0, 0),
(312, NULL, 36, 23, 23, 'Tidak Hadir', '2026-04-02 02:15:44', '2026-04-02 02:16:55', 5000, 0, 0, 0),
(313, NULL, 36, 25, 25, 'Hadir', '2026-04-02 02:15:44', '2026-04-02 02:17:08', 0, 0, 0, 0),
(314, NULL, 36, 26, 26, 'Tidak Hadir', '2026-04-02 02:15:44', '2026-04-02 02:17:11', 5000, 0, 0, 0),
(315, NULL, 36, 27, 27, 'Tidak Hadir', '2026-04-02 02:15:44', '2026-04-02 02:17:14', 5000, 0, 0, 0),
(316, NULL, 36, 28, 28, 'Hadir', '2026-04-02 02:15:44', '2026-04-02 02:17:15', 0, 0, 0, 0),
(317, NULL, 36, 29, 29, 'Tidak Hadir', '2026-04-02 02:15:44', '2026-04-02 02:17:18', 5000, 0, 0, 0),
(318, NULL, 36, 30, 30, 'Tidak Hadir', '2026-04-02 02:15:44', '2026-04-02 02:17:24', 5000, 0, 0, 0),
(319, NULL, 36, 31, 31, 'Hadir', '2026-04-02 02:15:44', '2026-04-02 02:17:31', 0, 0, 0, 0),
(320, NULL, 36, 32, 32, 'Tidak Hadir', '2026-04-02 02:15:44', '2026-04-02 02:17:34', 5000, 0, 0, 0),
(321, NULL, 36, 33, 33, 'Hadir', '2026-04-02 02:15:44', '2026-04-02 02:17:35', 0, 0, 0, 0),
(322, NULL, 36, 34, 34, 'Hadir', '2026-04-02 02:15:44', '2026-04-02 02:17:38', 0, 0, 0, 0),
(323, NULL, 36, 35, 35, 'Tidak Hadir', '2026-04-02 02:15:44', '2026-04-02 02:17:41', 5000, 0, 0, 0),
(324, NULL, 36, 36, 36, 'Hadir', '2026-04-02 02:15:44', '2026-04-02 02:17:43', 0, 0, 0, 0),
(325, NULL, 36, 37, 37, 'Tidak Hadir', '2026-04-02 02:15:44', '2026-04-02 02:17:47', 5000, 0, 0, 0),
(326, NULL, 36, 38, 38, 'Tidak Hadir', '2026-04-02 02:15:44', '2026-04-02 02:17:49', 5000, 0, 0, 0),
(327, NULL, 36, 39, 39, 'Tidak Hadir', '2026-04-02 02:15:44', '2026-04-02 02:17:52', 5000, 0, 0, 0),
(328, NULL, 36, 40, 40, 'Tidak Hadir', '2026-04-02 02:15:44', '2026-04-02 02:17:57', 5000, 0, 0, 0),
(329, NULL, 37, 37, 37, 'Tidak Hadir', '2026-04-18 03:58:06', '2026-04-18 03:59:55', 10000, 0, 0, 0),
(330, NULL, 37, 38, 38, 'Tidak Hadir', '2026-04-18 03:58:06', '2026-04-18 03:59:53', 10000, 0, 0, 0),
(331, NULL, 37, 39, 39, 'Hadir', '2026-04-18 03:58:06', '2026-04-18 03:58:57', 0, 0, 0, 0),
(332, NULL, 37, 40, 40, 'Hadir', '2026-04-18 03:58:06', '2026-04-18 03:58:56', 0, 0, 0, 0),
(333, NULL, 37, 41, 41, 'Tidak Hadir', '2026-04-18 03:58:06', '2026-04-18 03:59:50', 10000, 0, 0, 0),
(334, NULL, 37, 42, 42, 'Tidak Hadir', '2026-04-18 03:58:06', '2026-04-18 03:59:50', 10000, 0, 0, 0),
(335, NULL, 37, 43, 43, 'Tidak Hadir', '2026-04-18 03:58:06', '2026-04-18 03:59:49', 10000, 0, 0, 0),
(336, NULL, 37, 1, 1, 'Tidak Hadir', '2026-04-18 03:58:06', '2026-04-18 03:58:21', 10000, 0, 0, 0),
(337, NULL, 37, 2, 2, 'Hadir', '2026-04-18 03:58:06', '2026-04-18 03:58:14', 0, 0, 0, 0),
(338, NULL, 37, 3, 3, 'Tidak Hadir', '2026-04-18 03:58:06', '2026-04-18 03:58:24', 10000, 0, 0, 0),
(339, NULL, 37, 4, 4, 'Hadir', '2026-04-18 03:58:06', '2026-04-18 03:58:26', 0, 0, 0, 0),
(340, NULL, 37, 5, 5, 'Hadir', '2026-04-18 03:58:06', '2026-04-18 03:58:17', 0, 0, 0, 0),
(341, NULL, 37, 6, 6, 'Tidak Hadir', '2026-04-18 03:58:06', '2026-04-18 04:00:48', 10000, 0, 0, 0),
(342, NULL, 37, 7, 7, 'Hadir', '2026-04-18 03:58:06', '2026-04-18 03:58:33', 0, 0, 0, 0),
(343, NULL, 37, 8, 8, 'Tidak Hadir', '2026-04-18 03:58:06', '2026-04-18 04:00:45', 10000, 0, 0, 0),
(344, NULL, 37, 9, 9, 'Tidak Hadir', '2026-04-18 03:58:06', '2026-04-18 04:00:44', 10000, 0, 0, 0),
(345, NULL, 37, 10, 10, 'Tidak Hadir', '2026-04-18 03:58:06', '2026-04-18 04:00:41', 10000, 0, 0, 0),
(346, NULL, 37, 11, 11, 'Tidak Hadir', '2026-04-18 03:58:06', '2026-04-18 04:00:39', 10000, 0, 0, 0),
(347, NULL, 37, 12, 12, 'Tidak Hadir', '2026-04-18 03:58:06', '2026-04-18 04:00:38', 10000, 0, 0, 0),
(348, NULL, 37, 14, 14, 'Tidak Hadir', '2026-04-18 03:58:06', '2026-04-18 03:58:37', 10000, 0, 0, 0),
(349, NULL, 37, 15, 15, 'Hadir', '2026-04-18 03:58:06', '2026-04-18 03:58:36', 0, 0, 0, 0),
(350, NULL, 37, 16, 16, 'Tidak Hadir', '2026-04-18 03:58:06', '2026-04-18 04:00:33', 10000, 0, 0, 0),
(351, NULL, 37, 17, 17, 'Hadir', '2026-04-18 03:58:06', '2026-04-18 04:01:41', 0, 0, 0, 0),
(352, NULL, 37, 18, 18, 'Tidak Hadir', '2026-04-18 03:58:06', '2026-04-18 04:00:30', 10000, 0, 0, 0),
(353, NULL, 37, 19, 19, 'Tidak Hadir', '2026-04-18 03:58:06', '2026-04-18 04:00:29', 10000, 0, 0, 0),
(354, NULL, 37, 20, 20, 'Tidak Hadir', '2026-04-18 03:58:06', '2026-04-18 04:00:28', 10000, 0, 0, 0),
(355, NULL, 37, 21, 21, 'Tidak Hadir', '2026-04-18 03:58:06', '2026-04-18 04:00:28', 10000, 0, 0, 0),
(356, NULL, 37, 22, 22, 'Tidak Hadir', '2026-04-18 03:58:06', '2026-04-18 04:00:25', 10000, 0, 0, 0),
(357, NULL, 37, 23, 23, 'Hadir', '2026-04-18 03:58:06', '2026-04-18 04:02:01', 0, 0, 0, 0),
(358, NULL, 37, 25, 25, 'Hadir', '2026-04-18 03:58:06', '2026-04-18 03:58:48', 0, 0, 0, 0),
(359, NULL, 37, 26, 26, 'Tidak Hadir', '2026-04-18 03:58:06', '2026-04-18 04:00:20', 10000, 0, 0, 0),
(360, NULL, 37, 27, 27, 'Tidak Hadir', '2026-04-18 03:58:06', '2026-04-18 04:00:18', 10000, 0, 0, 0),
(361, NULL, 37, 28, 28, 'Tidak Hadir', '2026-04-18 03:58:06', '2026-04-18 04:00:18', 10000, 0, 0, 0),
(362, NULL, 37, 29, 29, 'Tidak Hadir', '2026-04-18 03:58:06', '2026-04-18 04:00:17', 10000, 0, 0, 0),
(363, NULL, 37, 30, 30, 'Tidak Hadir', '2026-04-18 03:58:06', '2026-04-18 04:00:06', 10000, 0, 0, 0),
(364, NULL, 37, 31, 31, 'Hadir', '2026-04-18 03:58:06', '2026-04-18 03:58:45', 0, 0, 0, 0),
(365, NULL, 37, 32, 32, 'Tidak Hadir', '2026-04-18 03:58:06', '2026-04-18 04:00:03', 10000, 0, 0, 0),
(366, NULL, 37, 33, 33, 'Hadir', '2026-04-18 03:58:06', '2026-04-18 03:58:44', 0, 0, 0, 0),
(367, NULL, 37, 34, 34, 'Hadir', '2026-04-18 03:58:06', '2026-04-18 03:58:43', 0, 0, 0, 0),
(368, NULL, 37, 35, 35, 'Hadir', '2026-04-18 03:58:06', '2026-04-18 03:58:59', 0, 0, 0, 0),
(369, NULL, 37, 36, 36, 'Hadir', '2026-04-18 03:58:06', '2026-04-18 03:58:58', 0, 0, 0, 0),
(370, NULL, 38, 9, 9, 'Hadir', '2026-04-18 05:13:29', '2026-04-18 05:13:45', 0, 0, 0, 0),
(371, NULL, 38, 10, 10, 'Hadir', '2026-04-18 05:13:29', '2026-04-18 05:13:45', 0, 0, 0, 0),
(372, NULL, 39, 11, 11, 'Menunggu', '2026-04-18 05:13:48', '2026-04-18 05:13:48', 0, 0, 0, 0),
(373, NULL, 39, 12, 12, 'Menunggu', '2026-04-18 05:13:48', '2026-04-18 05:13:48', 0, 0, 0, 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `siklus_nunas`
--

CREATE TABLE `siklus_nunas` (
  `id` int(11) UNSIGNED NOT NULL,
  `kode_siklus` varchar(20) NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `total_jadwal` int(11) NOT NULL DEFAULT 0,
  `total_hadir` int(11) NOT NULL DEFAULT 0,
  `denda_tertinggi` int(11) NOT NULL DEFAULT 0,
  `status` enum('aktif','selesai') NOT NULL DEFAULT 'aktif',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `siklus_nunas`
--

INSERT INTO `siklus_nunas` (`id`, `kode_siklus`, `tanggal_mulai`, `tanggal_selesai`, `total_jadwal`, `total_hadir`, `denda_tertinggi`, `status`, `created_at`, `updated_at`) VALUES
(1, 'NUN-CYC-20260304-5C3', '2026-03-04', NULL, 79, 0, 2048000, 'aktif', '2026-03-04 14:49:41', '2026-03-31 00:32:32');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi_keuangan`
--

CREATE TABLE `transaksi_keuangan` (
  `id` int(9) UNSIGNED NOT NULL,
  `kode_transaksi` varchar(20) DEFAULT NULL,
  `kode_struk` varchar(50) DEFAULT NULL,
  `tanggal_transaksi` date NOT NULL,
  `deskripsi` varchar(255) NOT NULL,
  `kategori_id` int(11) UNSIGNED DEFAULT NULL,
  `rekening_id` int(11) UNSIGNED DEFAULT NULL,
  `kegiatan_id` int(9) UNSIGNED DEFAULT NULL,
  `kehadiran_rotasi_id` int(11) UNSIGNED DEFAULT NULL,
  `kehadiran_kegiatan_id` int(9) UNSIGNED DEFAULT NULL,
  `jumlah_pemasukan` decimal(12,2) NOT NULL DEFAULT 0.00,
  `jumlah_pengeluaran` decimal(12,2) NOT NULL DEFAULT 0.00,
  `sisa_saldo` decimal(12,2) NOT NULL DEFAULT 0.00,
  `jenis_transaksi` enum('pemasukan','pengeluaran','pembayaran') NOT NULL DEFAULT 'pemasukan',
  `dana_kas` enum('denda','sumbangan','pendapatan') DEFAULT 'pendapatan',
  `status_bayar` enum('belum_bayar','lunas') NOT NULL DEFAULT 'lunas',
  `lampiran` varchar(255) DEFAULT NULL,
  `dibuat_oleh` int(9) UNSIGNED DEFAULT NULL,
  `pemberi_id` int(9) UNSIGNED DEFAULT NULL COMMENT 'Kelian (Anggota ID) yang memberi uang',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `penerima_id` int(9) UNSIGNED DEFAULT NULL COMMENT 'Kelian (Anggota ID) yang menerima uang',
  `anggota_id` int(9) UNSIGNED DEFAULT NULL,
  `nota_id` int(9) UNSIGNED DEFAULT NULL,
  `saldo_sebelum` decimal(12,2) DEFAULT NULL,
  `total_bruto` decimal(12,2) DEFAULT NULL,
  `pajak_persen` decimal(5,2) DEFAULT NULL,
  `pajak_nominal` decimal(12,2) DEFAULT 0.00,
  `potongan_admin` decimal(12,2) DEFAULT 0.00,
  `potongan_lain` decimal(12,2) DEFAULT 0.00,
  `total_netto` decimal(12,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transaksi_keuangan`
--

INSERT INTO `transaksi_keuangan` (`id`, `kode_transaksi`, `kode_struk`, `tanggal_transaksi`, `deskripsi`, `kategori_id`, `rekening_id`, `kegiatan_id`, `kehadiran_rotasi_id`, `kehadiran_kegiatan_id`, `jumlah_pemasukan`, `jumlah_pengeluaran`, `sisa_saldo`, `jenis_transaksi`, `dana_kas`, `status_bayar`, `lampiran`, `dibuat_oleh`, `pemberi_id`, `created_at`, `updated_at`, `penerima_id`, `anggota_id`, `nota_id`, `saldo_sebelum`, `total_bruto`, `pajak_persen`, `pajak_nominal`, `potongan_admin`, `potongan_lain`, `total_netto`) VALUES
(1, 'TRX-20260304-8C30B8', NULL, '2026-03-04', 'Terima dari: desa adat | APBN (Bantuan Pemerintah)', NULL, NULL, NULL, NULL, NULL, '3800000.00', '0.00', '3800000.00', 'pemasukan', 'sumbangan', 'lunas', NULL, 2, NULL, '2026-03-04 14:14:48', '2026-03-04 14:14:48', 13, NULL, 1, '0.00', '3800000.00', NULL, '0.00', '0.00', '0.00', '3800000.00'),
(2, 'TRX-20260304-2627D8', NULL, '2026-03-04', 'Terima dari: klian lama | Uang sisa (Iuran Wajib)', NULL, NULL, NULL, NULL, NULL, '578000.00', '0.00', '4378000.00', 'pemasukan', 'pendapatan', 'lunas', NULL, 2, NULL, '2026-03-04 14:16:34', '2026-03-04 14:16:34', 13, 10, 2, '3800000.00', '578000.00', NULL, '0.00', '0.00', '0.00', '578000.00'),
(3, 'TRX-20260304-405BE8', NULL, '2026-03-04', 'Terima dari: we budi ani | dana dagang (Sumbangan Sukarela)', NULL, NULL, NULL, NULL, NULL, '25000.00', '0.00', '4403000.00', 'pemasukan', 'pendapatan', 'lunas', NULL, 2, NULL, '2026-03-04 14:17:40', '2026-03-04 14:17:40', 13, NULL, 3, '4378000.00', '25000.00', NULL, '0.00', '0.00', '0.00', '25000.00'),
(4, 'TRX-20260306-FAD342', NULL, '2026-03-06', 'Terima dari: mas jawa | dana dagang (Sumbangan Sukarela)', NULL, NULL, NULL, NULL, NULL, '30000.00', '0.00', '4433000.00', 'pemasukan', 'pendapatan', 'lunas', NULL, 2, NULL, '2026-03-06 09:24:31', '2026-03-06 09:24:31', 24, NULL, 4, '4403000.00', '30000.00', NULL, '0.00', '0.00', '0.00', '30000.00'),
(5, 'TRX-20260331-57CCE4', NULL, '2026-03-31', 'Terima dari: klian desa | belin baas (Hasil Usaha)', NULL, NULL, NULL, NULL, NULL, '250000.00', '0.00', '4683000.00', 'pemasukan', 'pendapatan', 'lunas', NULL, 2, NULL, '2026-03-31 02:25:25', '2026-03-31 02:25:25', 24, NULL, 5, '4433000.00', '250000.00', NULL, '0.00', '0.00', '0.00', '250000.00'),
(6, 'TRX-20260331-825ACE', NULL, '2026-03-31', 'Pinjaman Anggota: I Made Rudi | 200000', NULL, NULL, NULL, NULL, NULL, '0.00', '200000.00', '4483000.00', 'pengeluaran', 'pendapatan', 'lunas', NULL, 2, 24, '2026-03-31 02:33:12', '2026-03-31 02:33:12', NULL, 23, 6, '4683000.00', NULL, NULL, '0.00', '0.00', '0.00', NULL),
(7, 'TRX-20260331-D03FFF', NULL, '2026-03-31', 'Pinjaman Anggota: I Kadek Budi | Pinjaman', NULL, NULL, NULL, NULL, NULL, '0.00', '2000000.00', '2483000.00', 'pengeluaran', 'pendapatan', 'lunas', NULL, 2, 13, '2026-03-31 07:35:41', '2026-03-31 07:35:41', NULL, 15, 7, '4483000.00', NULL, NULL, '0.00', '0.00', '0.00', NULL),
(8, 'TRX-20260331-DE91DF', NULL, '2026-03-31', 'Pinjaman Anggota: I Putu Wisnu | Pinjaman', NULL, NULL, NULL, NULL, NULL, '0.00', '1000000.00', '1483000.00', 'pengeluaran', 'pendapatan', 'lunas', NULL, 2, 13, '2026-03-31 07:37:33', '2026-03-31 07:37:33', NULL, 31, 8, '2483000.00', NULL, NULL, '0.00', '0.00', '0.00', NULL),
(9, 'TRX-20260331-C1A908', NULL, '2026-03-31', 'Terima dari: Belin roko ketaro  | Belin roko (Hasil Usaha)', NULL, NULL, NULL, NULL, NULL, '20000.00', '0.00', '1503000.00', 'pemasukan', 'pendapatan', 'lunas', NULL, 2, NULL, '2026-03-31 07:52:44', '2026-03-31 07:52:44', 24, NULL, 9, '1483000.00', '20000.00', NULL, '0.00', '0.00', '0.00', '20000.00'),
(10, 'TRX-20260331-C02D62', NULL, '2026-03-31', 'Pinjaman Anggota: I Wayan Suarjana (Klian) | Pinjaman', NULL, NULL, NULL, NULL, NULL, '0.00', '1500000.00', '3000.00', 'pengeluaran', 'pendapatan', 'lunas', NULL, 2, 13, '2026-03-31 07:54:20', '2026-03-31 07:54:20', NULL, 13, 10, '1503000.00', NULL, NULL, '0.00', '0.00', '0.00', NULL),
(11, 'TRX-20260403-D64F40', NULL, '2026-04-03', 'Terima dari: Lelang malang | P (Hasil Usaha)', NULL, NULL, NULL, NULL, NULL, '50000.00', '0.00', '53000.00', 'pemasukan', 'pendapatan', 'lunas', NULL, 2, NULL, '2026-04-03 15:42:53', '2026-04-03 15:42:53', 13, 12, 11, '3000.00', '50000.00', NULL, '0.00', '0.00', '0.00', '50000.00'),
(12, 'TRX-20260403-DD5BEF', NULL, '2026-04-03', 'Terima dari: Lelang baas | P (Hasil Usaha)', NULL, NULL, NULL, NULL, NULL, '15000.00', '0.00', '68000.00', 'pemasukan', 'sumbangan', 'lunas', NULL, 2, NULL, '2026-04-03 15:44:13', '2026-04-03 15:44:13', 13, 31, 12, '53000.00', '15000.00', NULL, '0.00', '0.00', '0.00', '15000.00');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `anggota`
--
ALTER TABLE `anggota`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_anggota` (`kode_anggota`),
  ADD UNIQUE KEY `nomor_absen` (`nomor_absen`),
  ADD UNIQUE KEY `pin_unik` (`pin_unik`),
  ADD KEY `idx_anggota_status_aktif` (`status_aktif`),
  ADD KEY `idx_anggota_saldo` (`saldo_total`,`status_aktif`);

--
-- Indeks untuk tabel `catatan_kehadiran_kegiatan`
--
ALTER TABLE `catatan_kehadiran_kegiatan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `anggota_id_kegiatan_id` (`anggota_id`,`kegiatan_id`),
  ADD KEY `catatan_kehadiran_kegiatan_kegiatan_id_foreign` (`kegiatan_id`);

--
-- Indeks untuk tabel `catatan_kehadiran_malang`
--
ALTER TABLE `catatan_kehadiran_malang`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `rotasi_id` (`rotasi_id`);

--
-- Indeks untuk tabel `catatan_kehadiran_mekemit`
--
ALTER TABLE `catatan_kehadiran_mekemit`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `rotasi_id` (`rotasi_id`);

--
-- Indeks untuk tabel `catatan_kehadiran_nunas`
--
ALTER TABLE `catatan_kehadiran_nunas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `rotasi_id` (`rotasi_id`);

--
-- Indeks untuk tabel `catatan_kehadiran_pesuan_ambu`
--
ALTER TABLE `catatan_kehadiran_pesuan_ambu`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `rotasi_id` (`rotasi_id`);

--
-- Indeks untuk tabel `catatan_pesuan`
--
ALTER TABLE `catatan_pesuan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `rotasi_id` (`rotasi_id`);

--
-- Indeks untuk tabel `item_rotasi`
--
ALTER TABLE `item_rotasi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `rotasi_id` (`rotasi_id`);

--
-- Indeks untuk tabel `jadwal_rotasi`
--
ALTER TABLE `jadwal_rotasi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_rotasi` (`kode_rotasi`),
  ADD UNIQUE KEY `uniq_jadwal_jenis_tanggal_sesi` (`jenis_rotasi_kode`,`tanggal_rotasi`,`sesi_ke`),
  ADD KEY `idx_jadwal_rotasi_tanggal` (`tanggal_rotasi`),
  ADD KEY `idx_jadwal_rotasi_status` (`status`),
  ADD KEY `idx_jadwal_jenis_tanggal` (`jenis_rotasi_kode`,`tanggal_rotasi`);

--
-- Indeks untuk tabel `jenis_rotasi`
--
ALTER TABLE `jenis_rotasi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_jenis` (`kode_jenis`);

--
-- Indeks untuk tabel `kegiatan`
--
ALTER TABLE `kegiatan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_kegiatan` (`kode_kegiatan`),
  ADD KEY `idx_kegiatan_tanggal` (`tanggal_kegiatan`),
  ADD KEY `idx_kegiatan_status` (`status`);

--
-- Indeks untuk tabel `kehadiran_kegiatan`
--
ALTER TABLE `kehadiran_kegiatan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_kehadiran_kegiatan` (`anggota_id`,`kegiatan_id`),
  ADD KEY `idx_kehadiran_kegiatan_anggota_id` (`anggota_id`),
  ADD KEY `idx_kehadiran_kegiatan_kegiatan_id` (`kegiatan_id`),
  ADD KEY `idx_kehadiran_kegiatan_status` (`status_kehadiran`),
  ADD KEY `idx_kehadiran_kegiatan_status_pembayaran` (`status_pembayaran`);

--
-- Indeks untuk tabel `kehadiran_rotasi`
--
ALTER TABLE `kehadiran_rotasi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `rotasi_id` (`rotasi_id`),
  ADD UNIQUE KEY `kode_kehadiran` (`kode_kehadiran`),
  ADD KEY `idx_status_kehadiran` (`status_kehadiran`),
  ADD KEY `idx_kehadiran_rotasi_status` (`status_kehadiran`),
  ADD KEY `idx_kehadiran_rotasi_status_pembayaran` (`status_pembayaran`);

--
-- Indeks untuk tabel `master_jenis_kegiatan`
--
ALTER TABLE `master_jenis_kegiatan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `master_kategori_keuangan`
--
ALTER TABLE `master_kategori_keuangan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `master_sumber_dana`
--
ALTER TABLE `master_sumber_dana`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `nota`
--
ALTER TABLE `nota`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_nota` (`kode_nota`),
  ADD KEY `idx_nota_anggota_id` (`anggota_id`),
  ADD KEY `idx_nota_status` (`status`),
  ADD KEY `idx_nota_transaksi` (`transaksi_keuangan_id`);

--
-- Indeks untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pembayaran_anggota_id` (`anggota_id`),
  ADD KEY `idx_pembayaran_pinjaman_id` (`pinjaman_id`);

--
-- Indeks untuk tabel `pengaturan_rotasi`
--
ALTER TABLE `pengaturan_rotasi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `jenis_rotasi_kode` (`jenis_rotasi_kode`);

--
-- Indeks untuk tabel `pengaturan_sistem`
--
ALTER TABLE `pengaturan_sistem`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kunci` (`kunci`),
  ADD KEY `kategori` (`kategori`);

--
-- Indeks untuk tabel `pengguna_sistem`
--
ALTER TABLE `pengguna_sistem`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama_pengguna` (`nama_pengguna`),
  ADD KEY `idx_pengguna_sistem_anggota_id` (`anggota_id`);

--
-- Indeks untuk tabel `penunjuk_rotasi`
--
ALTER TABLE `penunjuk_rotasi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `jenis_rotasi_kode` (`jenis_rotasi_kode`),
  ADD KEY `idx_penunjuk_rotasi_anggota_id_terakhir` (`anggota_id_terakhir`);

--
-- Indeks untuk tabel `pinjaman`
--
ALTER TABLE `pinjaman`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_pinjaman` (`kode_pinjaman`),
  ADD KEY `idx_pinjaman_anggota_id` (`anggota_id`),
  ADD KEY `idx_pinjaman_tanggal_transaksi` (`tanggal_transaksi`),
  ADD KEY `idx_pinjaman_status` (`status`);

--
-- Indeks untuk tabel `riwayat_denda_nunas`
--
ALTER TABLE `riwayat_denda_nunas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `siklus_nunas_id` (`siklus_nunas_id`),
  ADD KEY `rotasi_id` (`rotasi_id`),
  ADD KEY `fk_riwayat_denda_nunas_anggota` (`anggota_id`);

--
-- Indeks untuk tabel `riwayat_sayye`
--
ALTER TABLE `riwayat_sayye`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bulan_tahun` (`bulan`,`tahun`);

--
-- Indeks untuk tabel `riwayat_transaksi_anggota`
--
ALTER TABLE `riwayat_transaksi_anggota`
  ADD PRIMARY KEY (`id`),
  ADD KEY `anggota_id` (`anggota_id`),
  ADD KEY `transaksi_keuangan_id` (`transaksi_keuangan_id`),
  ADD KEY `nota_id` (`nota_id`),
  ADD KEY `created_at` (`created_at`),
  ADD KEY `idx_transaksi_anggota` (`anggota_id`,`created_at`),
  ADD KEY `idx_transaksi_jenis` (`jenis_transaksi`,`created_at`);

--
-- Indeks untuk tabel `rotasi`
--
ALTER TABLE `rotasi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_penugasan` (`kode_penugasan`),
  ADD KEY `idx_rotasi_jadwal_rotasi_id` (`jadwal_rotasi_id`),
  ADD KEY `idx_rotasi_anggota_id` (`anggota_id`),
  ADD KEY `idx_rotasi_status` (`status`);

--
-- Indeks untuk tabel `siklus_nunas`
--
ALTER TABLE `siklus_nunas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_siklus` (`kode_siklus`);

--
-- Indeks untuk tabel `transaksi_keuangan`
--
ALTER TABLE `transaksi_keuangan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_transaksi` (`kode_transaksi`),
  ADD KEY `idx_tanggal_transaksi` (`tanggal_transaksi`),
  ADD KEY `idx_jenis_transaksi` (`jenis_transaksi`),
  ADD KEY `idx_transaksi_tanggal` (`tanggal_transaksi`),
  ADD KEY `idx_transaksi_jenis` (`jenis_transaksi`),
  ADD KEY `idx_transaksi_status_bayar` (`status_bayar`),
  ADD KEY `idx_transaksi_kegiatan_id` (`kegiatan_id`),
  ADD KEY `idx_transaksi_kehadiran_rotasi_id` (`kehadiran_rotasi_id`),
  ADD KEY `idx_transaksi_kehadiran_kegiatan_id` (`kehadiran_kegiatan_id`),
  ADD KEY `idx_transaksi_dibuat_oleh` (`dibuat_oleh`),
  ADD KEY `idx_dana_kas` (`dana_kas`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `anggota`
--
ALTER TABLE `anggota`
  MODIFY `id` int(9) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT untuk tabel `catatan_kehadiran_kegiatan`
--
ALTER TABLE `catatan_kehadiran_kegiatan`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `catatan_kehadiran_malang`
--
ALTER TABLE `catatan_kehadiran_malang`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `catatan_kehadiran_mekemit`
--
ALTER TABLE `catatan_kehadiran_mekemit`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `catatan_kehadiran_nunas`
--
ALTER TABLE `catatan_kehadiran_nunas`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `catatan_kehadiran_pesuan_ambu`
--
ALTER TABLE `catatan_kehadiran_pesuan_ambu`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `catatan_pesuan`
--
ALTER TABLE `catatan_pesuan`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `item_rotasi`
--
ALTER TABLE `item_rotasi`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT untuk tabel `jadwal_rotasi`
--
ALTER TABLE `jadwal_rotasi`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT untuk tabel `jenis_rotasi`
--
ALTER TABLE `jenis_rotasi`
  MODIFY `id` int(9) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `kegiatan`
--
ALTER TABLE `kegiatan`
  MODIFY `id` int(9) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT untuk tabel `kehadiran_kegiatan`
--
ALTER TABLE `kehadiran_kegiatan`
  MODIFY `id` int(9) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1593;

--
-- AUTO_INCREMENT untuk tabel `kehadiran_rotasi`
--
ALTER TABLE `kehadiran_rotasi`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `master_jenis_kegiatan`
--
ALTER TABLE `master_jenis_kegiatan`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `master_kategori_keuangan`
--
ALTER TABLE `master_kategori_keuangan`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `master_sumber_dana`
--
ALTER TABLE `master_sumber_dana`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT untuk tabel `nota`
--
ALTER TABLE `nota`
  MODIFY `id` int(9) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pengaturan_rotasi`
--
ALTER TABLE `pengaturan_rotasi`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pengaturan_sistem`
--
ALTER TABLE `pengaturan_sistem`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT untuk tabel `pengguna_sistem`
--
ALTER TABLE `pengguna_sistem`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `penunjuk_rotasi`
--
ALTER TABLE `penunjuk_rotasi`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `pinjaman`
--
ALTER TABLE `pinjaman`
  MODIFY `id` int(9) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `riwayat_denda_nunas`
--
ALTER TABLE `riwayat_denda_nunas`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=84;

--
-- AUTO_INCREMENT untuk tabel `riwayat_sayye`
--
ALTER TABLE `riwayat_sayye`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `riwayat_transaksi_anggota`
--
ALTER TABLE `riwayat_transaksi_anggota`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `rotasi`
--
ALTER TABLE `rotasi`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=374;

--
-- AUTO_INCREMENT untuk tabel `siklus_nunas`
--
ALTER TABLE `siklus_nunas`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `transaksi_keuangan`
--
ALTER TABLE `transaksi_keuangan`
  MODIFY `id` int(9) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `catatan_kehadiran_kegiatan`
--
ALTER TABLE `catatan_kehadiran_kegiatan`
  ADD CONSTRAINT `catatan_kehadiran_kegiatan_anggota_id_foreign` FOREIGN KEY (`anggota_id`) REFERENCES `anggota` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `catatan_kehadiran_kegiatan_kegiatan_id_foreign` FOREIGN KEY (`kegiatan_id`) REFERENCES `kegiatan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `catatan_kehadiran_malang`
--
ALTER TABLE `catatan_kehadiran_malang`
  ADD CONSTRAINT `catatan_kehadiran_malang_rotasi_id_foreign` FOREIGN KEY (`rotasi_id`) REFERENCES `rotasi` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `catatan_kehadiran_mekemit`
--
ALTER TABLE `catatan_kehadiran_mekemit`
  ADD CONSTRAINT `catatan_kehadiran_mekemit_rotasi_id_foreign` FOREIGN KEY (`rotasi_id`) REFERENCES `rotasi` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `catatan_kehadiran_nunas`
--
ALTER TABLE `catatan_kehadiran_nunas`
  ADD CONSTRAINT `catatan_kehadiran_nunas_rotasi_id_foreign` FOREIGN KEY (`rotasi_id`) REFERENCES `rotasi` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `catatan_kehadiran_pesuan_ambu`
--
ALTER TABLE `catatan_kehadiran_pesuan_ambu`
  ADD CONSTRAINT `catatan_kehadiran_pesuan_ambu_rotasi_id_foreign` FOREIGN KEY (`rotasi_id`) REFERENCES `rotasi` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `catatan_pesuan`
--
ALTER TABLE `catatan_pesuan`
  ADD CONSTRAINT `fk_catatan_pesuan_rotasi` FOREIGN KEY (`rotasi_id`) REFERENCES `rotasi` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `item_rotasi`
--
ALTER TABLE `item_rotasi`
  ADD CONSTRAINT `fk_item_rotasi_rotasi` FOREIGN KEY (`rotasi_id`) REFERENCES `rotasi` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `jadwal_rotasi`
--
ALTER TABLE `jadwal_rotasi`
  ADD CONSTRAINT `fk_jadwal_rotasi_jenis` FOREIGN KEY (`jenis_rotasi_kode`) REFERENCES `jenis_rotasi` (`kode_jenis`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `kehadiran_kegiatan`
--
ALTER TABLE `kehadiran_kegiatan`
  ADD CONSTRAINT `fk_kehadiran_kegiatan_anggota` FOREIGN KEY (`anggota_id`) REFERENCES `anggota` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_kehadiran_kegiatan_kegiatan` FOREIGN KEY (`kegiatan_id`) REFERENCES `kegiatan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `kehadiran_rotasi`
--
ALTER TABLE `kehadiran_rotasi`
  ADD CONSTRAINT `fk_kehadiran_rotasi_rotasi` FOREIGN KEY (`rotasi_id`) REFERENCES `rotasi` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `nota`
--
ALTER TABLE `nota`
  ADD CONSTRAINT `fk_nota_anggota` FOREIGN KEY (`anggota_id`) REFERENCES `anggota` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `fk_pembayaran_anggota` FOREIGN KEY (`anggota_id`) REFERENCES `anggota` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pembayaran_pinjaman` FOREIGN KEY (`pinjaman_id`) REFERENCES `pinjaman` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pengaturan_rotasi`
--
ALTER TABLE `pengaturan_rotasi`
  ADD CONSTRAINT `fk_pengaturan_rotasi_jenis` FOREIGN KEY (`jenis_rotasi_kode`) REFERENCES `jenis_rotasi` (`kode_jenis`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pengguna_sistem`
--
ALTER TABLE `pengguna_sistem`
  ADD CONSTRAINT `fk_pengguna_sistem_anggota` FOREIGN KEY (`anggota_id`) REFERENCES `anggota` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `penunjuk_rotasi`
--
ALTER TABLE `penunjuk_rotasi`
  ADD CONSTRAINT `fk_penunjuk_rotasi_anggota_terakhir` FOREIGN KEY (`anggota_id_terakhir`) REFERENCES `anggota` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_penunjuk_rotasi_jenis` FOREIGN KEY (`jenis_rotasi_kode`) REFERENCES `jenis_rotasi` (`kode_jenis`) ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pinjaman`
--
ALTER TABLE `pinjaman`
  ADD CONSTRAINT `fk_pinjaman_anggota` FOREIGN KEY (`anggota_id`) REFERENCES `anggota` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `riwayat_denda_nunas`
--
ALTER TABLE `riwayat_denda_nunas`
  ADD CONSTRAINT `fk_riwayat_denda_nunas_anggota` FOREIGN KEY (`anggota_id`) REFERENCES `anggota` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_riwayat_denda_nunas_rotasi` FOREIGN KEY (`rotasi_id`) REFERENCES `rotasi` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_riwayat_denda_nunas_siklus` FOREIGN KEY (`siklus_nunas_id`) REFERENCES `siklus_nunas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `rotasi`
--
ALTER TABLE `rotasi`
  ADD CONSTRAINT `fk_rotasi_anggota` FOREIGN KEY (`anggota_id`) REFERENCES `anggota` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_rotasi_jadwal` FOREIGN KEY (`jadwal_rotasi_id`) REFERENCES `jadwal_rotasi` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `transaksi_keuangan`
--
ALTER TABLE `transaksi_keuangan`
  ADD CONSTRAINT `fk_transaksi_keuangan_dibuat_oleh` FOREIGN KEY (`dibuat_oleh`) REFERENCES `pengguna_sistem` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_transaksi_keuangan_kegiatan` FOREIGN KEY (`kegiatan_id`) REFERENCES `kegiatan` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_transaksi_keuangan_kehadiran_kegiatan` FOREIGN KEY (`kehadiran_kegiatan_id`) REFERENCES `kehadiran_kegiatan` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_transaksi_keuangan_kehadiran_rotasi` FOREIGN KEY (`kehadiran_rotasi_id`) REFERENCES `kehadiran_rotasi` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
