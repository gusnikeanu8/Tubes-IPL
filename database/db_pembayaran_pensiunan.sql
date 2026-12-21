-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 29, 2026 at 01:04 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_pembayaran_pensiunan`
--

-- --------------------------------------------------------

--
-- Table structure for table `aturan_perhitungan`
--

CREATE TABLE `aturan_perhitungan` (
  `id_aturan` bigint UNSIGNED NOT NULL,
  `min_bulan` smallint UNSIGNED NOT NULL,
  `max_bulan` smallint UNSIGNED DEFAULT NULL,
  `bulan_up` tinyint UNSIGNED NOT NULL,
  `bulan_upmk` tinyint UNSIGNED NOT NULL,
  `faktor_up` decimal(5,2) NOT NULL DEFAULT '2.00',
  `faktor_upmk` decimal(5,2) NOT NULL DEFAULT '1.00',
  `mulai` date NOT NULL,
  `sampai` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `aturan_perhitungan`
--

INSERT INTO `aturan_perhitungan` (`id_aturan`, `min_bulan`, `max_bulan`, `bulan_up`, `bulan_upmk`, `faktor_up`, `faktor_upmk`, `mulai`, `sampai`, `created_at`, `updated_at`) VALUES
(1, 0, 12, 1, 0, '2.00', '1.00', '2025-01-01', NULL, NULL, NULL),
(2, 12, 24, 2, 0, '2.00', '1.00', '2025-01-01', NULL, NULL, NULL),
(3, 24, 36, 3, 0, '2.00', '1.00', '2025-01-01', NULL, NULL, NULL),
(4, 36, 48, 4, 2, '2.00', '1.00', '2025-01-01', NULL, NULL, NULL),
(5, 48, 60, 5, 2, '2.00', '1.00', '2025-01-01', NULL, NULL, NULL),
(6, 60, 72, 6, 2, '2.00', '1.00', '2025-01-01', NULL, NULL, NULL),
(7, 72, 84, 7, 3, '2.00', '1.00', '2025-01-01', NULL, NULL, NULL),
(8, 84, 96, 8, 3, '2.00', '1.00', '2025-01-01', NULL, NULL, NULL),
(9, 96, 108, 9, 3, '2.00', '1.00', '2025-01-01', NULL, NULL, NULL),
(10, 108, 120, 9, 4, '2.00', '1.00', '2025-01-01', NULL, NULL, NULL),
(11, 120, 132, 9, 4, '2.00', '1.00', '2025-01-01', NULL, NULL, NULL),
(12, 132, 144, 9, 4, '2.00', '1.00', '2025-01-01', NULL, NULL, NULL),
(13, 144, 156, 9, 5, '2.00', '1.00', '2025-01-01', NULL, NULL, NULL),
(14, 156, 168, 9, 5, '2.00', '1.00', '2025-01-01', NULL, NULL, NULL),
(15, 168, 180, 9, 5, '2.00', '1.00', '2025-01-01', NULL, NULL, NULL),
(16, 180, 192, 9, 6, '2.00', '1.00', '2025-01-01', NULL, NULL, NULL),
(17, 192, 204, 9, 6, '2.00', '1.00', '2025-01-01', NULL, NULL, NULL),
(18, 204, 216, 9, 6, '2.00', '1.00', '2025-01-01', NULL, NULL, NULL),
(19, 216, 228, 9, 7, '2.00', '1.00', '2025-01-01', NULL, NULL, NULL),
(20, 228, 240, 9, 7, '2.00', '1.00', '2025-01-01', NULL, NULL, NULL),
(21, 240, 252, 9, 7, '2.00', '1.00', '2025-01-01', NULL, NULL, NULL),
(22, 252, 264, 9, 8, '2.00', '1.00', '2025-01-01', NULL, NULL, NULL),
(23, 264, 276, 9, 8, '2.00', '1.00', '2025-01-01', NULL, NULL, NULL),
(24, 276, 288, 9, 8, '2.00', '1.00', '2025-01-01', NULL, NULL, NULL),
(25, 288, NULL, 9, 10, '2.00', '1.00', '2025-01-01', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `gaji_pensiun`
--

CREATE TABLE `gaji_pensiun` (
  `id_gaji` bigint UNSIGNED NOT NULL,
  `nip` varchar(30) NOT NULL,
  `jabatan` varchar(100) DEFAULT NULL,
  `pokok` decimal(15,2) DEFAULT NULL,
  `tunjangan` decimal(15,2) DEFAULT NULL,
  `total` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `gaji_pensiun`
--

INSERT INTO `gaji_pensiun` (`id_gaji`, `nip`, `jabatan`, `pokok`, `tunjangan`, `total`, `created_at`, `updated_at`) VALUES
(1, '198501001', 'Kepala Grup Senior', '25000000.00', '10000000.00', '35000000.00', NULL, NULL),
(2, '198501002', 'Kepala Grup', '22000000.00', '8000000.00', '30000000.00', NULL, NULL),
(3, '198501003', 'Manajer Umum Senior', '20000000.00', '7000000.00', '27000000.00', NULL, NULL),
(4, '198501004', 'Kepala Departemen', '17000000.00', '6000000.00', '23000000.00', NULL, NULL),
(5, '198501005', 'Manajer Senior', '15000000.00', '5000000.00', '20000000.00', NULL, NULL),
(6, '198501006', 'Manajer Proyek', '14000000.00', '5000000.00', '19000000.00', NULL, NULL),
(7, '198501007', 'Kepala Bagian', '12000000.00', '4000000.00', '16000000.00', NULL, NULL),
(8, '198501008', 'Spesialis', '10000000.00', '3000000.00', '13000000.00', NULL, NULL),
(9, '198501009', 'Staf Senior', '8000000.00', '2500000.00', '10500000.00', NULL, NULL),
(10, '198501010', 'Staf', '7000000.00', '2000000.00', '9000000.00', NULL, NULL),
(11, '198501011', 'Asisten', '5500000.00', '1500000.00', '7000000.00', NULL, NULL),
(12, '198501012', 'Manajer Senior', '15000000.00', '5000000.00', '20000000.00', NULL, NULL),
(13, '198501013', 'Manajer Proyek', '14000000.00', '5000000.00', '19000000.00', NULL, NULL),
(14, '198501014', 'Kepala Bagian', '12000000.00', '4000000.00', '16000000.00', NULL, NULL),
(15, '198501015', 'Spesialis', '10000000.00', '3000000.00', '13000000.00', NULL, NULL),
(16, '198501016', 'Staf Senior', '8000000.00', '2500000.00', '10500000.00', NULL, NULL),
(17, '198501017', 'Staf', '7000000.00', '2000000.00', '9000000.00', NULL, NULL),
(18, '198501018', 'Asisten', '5500000.00', '1500000.00', '7000000.00', NULL, NULL),
(19, '198501019', 'Kepala Departemen', '17000000.00', '6000000.00', '23000000.00', NULL, NULL),
(20, '198501020', 'Kepala Grup', '22000000.00', '8000000.00', '30000000.00', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `rekap_pencairan`
--

CREATE TABLE `rekap_pencairan` (
  `id_pencairan` bigint UNSIGNED NOT NULL,
  `nip` varchar(30) NOT NULL,
  `id_perhitungan` bigint UNSIGNED NOT NULL,
  `periode_bulan` varchar(7) NOT NULL,
  `tanggal_disetujui` date NOT NULL,
  `jumlah` decimal(15,2) NOT NULL,
  `status` varchar(30) NOT NULL,
  `tanggal_ekspor` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `id_keuangan` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `rekap_pencairan`
--

INSERT INTO `rekap_pencairan` (`id_pencairan`, `nip`, `id_perhitungan`, `periode_bulan`, `tanggal_disetujui`, `jumlah`, `status`, `tanggal_ekspor`, `created_at`, `updated_at`, `id_keuangan`) VALUES
(1, '198501001', 1, '2026-11', '2026-11-29', '980000000.00', 'Diekspor ke Pusat', '2026-11-30 09:30:00', NULL, NULL, 2001),
(2, '198501002', 2, '2026-11', '2026-11-29', '840000000.00', 'Diekspor ke Pusat', '2026-11-30 09:30:00', NULL, NULL, 2001),
(3, '198501003', 3, '2026-11', '2026-11-29', '756000000.00', 'Diekspor ke Pusat', '2026-11-30 09:30:00', NULL, NULL, 2002),
(4, '198501004', 4, '2026-11', '2026-11-29', '644000000.00', 'Diekspor ke Pusat', '2026-11-30 09:30:00', NULL, NULL, 2002),
(5, '198501005', 5, '2026-11', '2026-11-29', '560000000.00', 'Diekspor ke Pusat', '2026-11-30 09:30:00', NULL, NULL, 2001),
(6, '198501006', 6, '2026-11', '2026-11-29', '532000000.00', 'Diekspor ke Pusat', '2026-11-30 09:30:00', NULL, NULL, 2002),
(7, '198501007', 7, '2026-12', '2026-12-10', '448000000.00', 'Disetujui', NULL, NULL, NULL, 2001),
(8, '198501008', 8, '2026-12', '2026-12-12', '364000000.00', 'Diekspor ke Pusat', '2026-12-15 10:15:00', NULL, NULL, 2002),
(9, '198501009', 9, '2026-12', '2026-12-12', '294000000.00', 'Diekspor ke Pusat', '2026-12-15 10:15:00', NULL, NULL, 2001),
(10, '198501010', 10, '2026-12', '2026-12-18', '252000000.00', 'Disetujui', NULL, NULL, NULL, 2002);

-- --------------------------------------------------------

--
-- Table structure for table `pensiunan`
--

CREATE TABLE `pensiunan` (
  `nip` varchar(30) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `golongan` varchar(30) NOT NULL,
  `tanggal_masuk` date DEFAULT NULL,
  `tanggal_pensiunan` date NOT NULL,
  `status` varchar(30) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `nama_bank` varchar(100) DEFAULT NULL,
  `nomor_rekening` varchar(30) DEFAULT NULL,
  `nama_pemilik_rekening` varchar(100) DEFAULT NULL,
  `id_user` bigint UNSIGNED NOT NULL,
  `id_hrd` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pensiunan`
--

INSERT INTO `pensiunan` (`nip`, `nama`, `golongan`, `tanggal_masuk`, `tanggal_pensiunan`, `status`, `created_at`, `updated_at`, `nama_bank`, `nomor_rekening`, `nama_pemilik_rekening`, `id_user`, `id_hrd`) VALUES
('198501001', 'Bambang Wijaya', 'IV/a', '1987-01-01', '2020-01-01', 'Aktif', NULL, NULL, 'Bank Mandiri', '1000000001', 'Bambang Wijaya', 3001, 1001),
('198501002', 'Siti Rahmawati', 'III/d', '1989-03-01', '2021-03-01', 'Aktif', NULL, NULL, 'BRI', '1000000002', 'Siti Rahmawati', 3002, 1001),
('198501003', 'Joko Prasetyo', 'IV/b', '1987-06-01', '2019-06-01', 'Aktif', NULL, NULL, 'BNI', '1000000003', 'Joko Prasetyo', 3003, 1002),
('198501004', 'Ratna Puspitasari', 'III/c', '1993-02-01', '2022-02-01', 'Aktif', NULL, NULL, 'BCA', '1000000004', 'Ratna Puspitasari', 3004, 1002),
('198501005', 'Agus Setiawan', 'III/b', '1990-09-01', '2020-09-01', 'Aktif', NULL, NULL, 'Bank Mandiri', '1000000005', 'Agus Setiawan', 3005, 1001),
('198501006', 'Melati Kusuma', 'IV/a', '1995-01-01', '2023-01-01', 'Aktif', NULL, NULL, 'BRI', '1000000006', 'Melati Kusuma', 3006, 1002),
('198501007', 'Dedi Kurniawan', 'II/d', '1995-07-01', '2021-07-01', 'Aktif', NULL, NULL, 'BNI', '1000000007', 'Dedi Kurniawan', 3007, 1001),
('198501008', 'Nia Kartika', 'III/d', '1996-05-01', '2022-05-01', 'Aktif', NULL, NULL, 'BCA', '1000000008', 'Nia Kartika', 3008, 1002),
('198501009', 'Rudi Hartono', 'IV/c', '1992-11-01', '2018-11-01', 'Aktif', NULL, NULL, 'Bank Mandiri', '1000000009', 'Rudi Hartono', 3009, 1001),
('198501010', 'Citra Lestari', 'III/a', '1999-06-01', '2023-06-01', 'Aktif', NULL, NULL, 'BRI', '1000000010', 'Citra Lestari', 3010, 1002),
('198501011', 'Farhan Nugraha', 'III/c', '1998-04-01', '2021-04-01', 'Aktif', NULL, NULL, 'BRI', '1000000011', 'Farhan Nugraha', 3011, 1001),
('198501012', 'Laras Wulandari', 'IV/a', '1990-08-01', '2020-08-01', 'Aktif', NULL, NULL, 'BCA', '1000000012', 'Laras Wulandari', 3012, 1002),
('198501013', 'Fajar Ramadhan', 'III/d', '1994-01-01', '2022-01-01', 'Aktif', NULL, NULL, 'BNI', '1000000013', 'Fajar Ramadhan', 3013, 1001),
('198501014', 'Ayu Permatasari', 'III/b', '1993-11-01', '2021-11-01', 'Aktif', NULL, NULL, 'Mandiri', '1000000014', 'Ayu Permatasari', 3014, 1002),
('198501015', 'Hendra Saputra', 'IV/b', '1995-05-01', '2019-05-01', 'Aktif', NULL, NULL, 'BRI', '1000000015', 'Hendra Saputra', 3015, 1001),
('198501016', 'Sekar Ayuningtyas', 'III/c', '1997-02-01', '2023-02-01', 'Aktif', NULL, NULL, 'BNI', '1000000016', 'Sekar Ayuningtyas', 3016, 1002),
('198501017', 'Bayu Firmansyah', 'II/d', '1996-10-01', '2020-10-01', 'Aktif', NULL, NULL, 'BCA', '1000000017', 'Bayu Firmansyah', 3017, 1001),
('198501018', 'Nadira Safitri', 'IV/a', '1999-07-01', '2022-07-01', 'Aktif', NULL, NULL, 'Mandiri', '1000000018', 'Nadira Safitri', 3018, 1002),
('198501019', 'Reza Maulana', 'III/a', '1991-06-01', '2021-06-01', 'Aktif', NULL, NULL, 'BRI', '1000000019', 'Reza Maulana', 3019, 1001),
('198501020', 'Kirana Maharani', 'III/d', '1991-04-01', '2023-04-01', 'Aktif', NULL, NULL, 'BNI', '1000000020', 'Kirana Maharani', 3020, 1002);

-- --------------------------------------------------------

--
-- Table structure for table `perhitungan_pensiun`
--

CREATE TABLE `perhitungan_pensiun` (
  `id_perhitungan` bigint UNSIGNED NOT NULL,
  `nip` varchar(30) NOT NULL,
  `id_gaji` bigint UNSIGNED NOT NULL,
  `id_aturan` bigint UNSIGNED NOT NULL,
  `id_keuangan` bigint UNSIGNED DEFAULT NULL,
  `tanggal` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `masa_kerja` smallint UNSIGNED NOT NULL,
  `masa_kerja_bulat` smallint UNSIGNED NOT NULL,
  `total_upah` decimal(15,2) NOT NULL,
  `bulan_up` tinyint UNSIGNED NOT NULL,
  `bulan_upmk` tinyint UNSIGNED NOT NULL,
  `faktor_up` decimal(5,2) NOT NULL,
  `faktor_upmk` decimal(5,2) NOT NULL,
  `up` decimal(16,2) NOT NULL,
  `upmk` decimal(16,2) NOT NULL,
  `total` decimal(16,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `perhitungan_pensiun`
--

INSERT INTO `perhitungan_pensiun` (`id_perhitungan`, `nip`, `id_gaji`, `id_aturan`, `id_keuangan`, `tanggal`, `masa_kerja`, `masa_kerja_bulat`, `total_upah`, `bulan_up`, `bulan_upmk`, `faktor_up`, `faktor_upmk`, `up`, `upmk`, `total`) VALUES
(1, '198501001', 1, 25, 2001, '2026-11-29 19:09:59', 396, 33, '35000000.00', 9, 10, '2.00', '1.00', '630000000.00', '350000000.00', '980000000.00'),
(2, '198501002', 2, 25, 2001, '2026-11-29 19:09:59', 384, 32, '30000000.00', 9, 10, '2.00', '1.00', '540000000.00', '300000000.00', '840000000.00'),
(3, '198501003', 3, 25, 2001, '2026-11-29 19:09:59', 384, 32, '27000000.00', 9, 10, '2.00', '1.00', '486000000.00', '270000000.00', '756000000.00'),
(4, '198501004', 4, 25, 2001, '2026-11-29 19:09:59', 348, 29, '23000000.00', 9, 10, '2.00', '1.00', '414000000.00', '230000000.00', '644000000.00'),
(5, '198501005', 5, 25, 2002, '2026-11-29 19:09:59', 360, 30, '20000000.00', 9, 10, '2.00', '1.00', '360000000.00', '200000000.00', '560000000.00'),
(6, '198501006', 6, 25, 2002, '2026-11-29 19:09:59', 336, 28, '19000000.00', 9, 10, '2.00', '1.00', '342000000.00', '190000000.00', '532000000.00'),
(7, '198501007', 7, 25, 2002, '2026-11-29 19:09:59', 312, 26, '16000000.00', 9, 10, '2.00', '1.00', '288000000.00', '160000000.00', '448000000.00'),
(8, '198501008', 8, 25, 2002, '2026-11-29 19:09:59', 312, 26, '13000000.00', 9, 10, '2.00', '1.00', '234000000.00', '130000000.00', '364000000.00'),
(9, '198501009', 9, 25, 2003, '2026-11-29 19:09:59', 312, 26, '10500000.00', 9, 10, '2.00', '1.00', '189000000.00', '105000000.00', '294000000.00'),
(10, '198501010', 10, 25, 2003, '2026-11-29 19:09:59', 288, 24, '9000000.00', 9, 10, '2.00', '1.00', '162000000.00', '90000000.00', '252000000.00'),
(11, '198501011', 11, 24, 2003, '2026-11-29 19:09:59', 276, 23, '7000000.00', 9, 8, '2.00', '1.00', '126000000.00', '56000000.00', '182000000.00'),
(12, '198501012', 12, 25, 2003, '2026-11-29 19:09:59', 360, 30, '20000000.00', 9, 10, '2.00', '1.00', '360000000.00', '200000000.00', '560000000.00'),
(13, '198501013', 13, 25, 2004, '2026-11-29 19:09:59', 336, 28, '19000000.00', 9, 10, '2.00', '1.00', '342000000.00', '190000000.00', '532000000.00'),
(14, '198501014', 14, 25, 2004, '2026-11-29 19:09:59', 336, 28, '16000000.00', 9, 10, '2.00', '1.00', '288000000.00', '160000000.00', '448000000.00'),
(15, '198501015', 15, 25, 2004, '2026-11-29 19:09:59', 288, 24, '13000000.00', 9, 10, '2.00', '1.00', '234000000.00', '130000000.00', '364000000.00'),
(16, '198501016', 16, 25, 2004, '2026-11-29 19:09:59', 312, 26, '10500000.00', 9, 10, '2.00', '1.00', '189000000.00', '105000000.00', '294000000.00'),
(17, '198501017', 17, 25, 2005, '2026-11-29 19:09:59', 288, 24, '9000000.00', 9, 10, '2.00', '1.00', '162000000.00', '90000000.00', '252000000.00'),
(18, '198501018', 18, 24, 2005, '2026-11-29 19:09:59', 276, 23, '7000000.00', 9, 8, '2.00', '1.00', '126000000.00', '56000000.00', '182000000.00'),
(19, '198501019', 19, 25, 2005, '2026-11-29 19:09:59', 360, 30, '23000000.00', 9, 10, '2.00', '1.00', '414000000.00', '230000000.00', '644000000.00'),
(20, '198501020', 20, 25, 2005, '2026-11-29 19:09:59', 384, 32, '30000000.00', 9, 10, '2.00', '1.00', '540000000.00', '300000000.00', '840000000.00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1001, 'Bunga Cempaka', 'bunga.hrd@example.com', '$2y$12$8b1QxUToqCEvUXftwjLd/eZjymtaVaOaa3meMq5Q29N1JX0WiEnue', 'hrd', NULL, NULL),
(1002, 'Rara Melati', 'rara.hrd@example.com', '$2y$12$8b1QxUToqCEvUXftwjLd/eZjymtaVaOaa3meMq5Q29N1JX0WiEnue', 'hrd', NULL, NULL),
(2001, 'Dinda Anggraini', 'dinda.keuangan@example.com', '$2y$12$8b1QxUToqCEvUXftwjLd/eZjymtaVaOaa3meMq5Q29N1JX0WiEnue', 'keuangan', NULL, NULL),
(2002, 'Nadia Puspita', 'nadia.keuangan@example.com', '$2y$12$8b1QxUToqCEvUXftwjLd/eZjymtaVaOaa3meMq5Q29N1JX0WiEnue', 'keuangan', NULL, NULL),
(2003, 'Arman Pratama', 'arman.keuangan@example.com', '$2y$12$8b1QxUToqCEvUXftwjLd/eZjymtaVaOaa3meMq5Q29N1JX0WiEnue', 'keuangan', NULL, NULL),
(2004, 'Clara Maharani', 'clara.keuangan@example.com', '$2y$12$8b1QxUToqCEvUXftwjLd/eZjymtaVaOaa3meMq5Q29N1JX0WiEnue', 'keuangan', NULL, NULL),
(2005, 'Putri Amelia', 'putri.keuangan@example.com', '$2y$12$8b1QxUToqCEvUXftwjLd/eZjymtaVaOaa3meMq5Q29N1JX0WiEnue', 'keuangan', NULL, NULL),
(3001, 'Bambang Wijaya', 'bambang@example.com', '$2y$12$8b1QxUToqCEvUXftwjLd/eZjymtaVaOaa3meMq5Q29N1JX0WiEnue', 'pensiunan', NULL, NULL),
(3002, 'Siti Rahmawati', 'siti@example.com', '$2y$12$8b1QxUToqCEvUXftwjLd/eZjymtaVaOaa3meMq5Q29N1JX0WiEnue', 'pensiunan', NULL, NULL),
(3003, 'Joko Prasetyo', 'joko@example.com', '$2y$12$8b1QxUToqCEvUXftwjLd/eZjymtaVaOaa3meMq5Q29N1JX0WiEnue', 'pensiunan', NULL, NULL),
(3004, 'Ratna Puspitasari', 'ratna@example.com', '$2y$12$8b1QxUToqCEvUXftwjLd/eZjymtaVaOaa3meMq5Q29N1JX0WiEnue', 'pensiunan', NULL, NULL),
(3005, 'Agus Setiawan', 'agus@example.com', '$2y$12$8b1QxUToqCEvUXftwjLd/eZjymtaVaOaa3meMq5Q29N1JX0WiEnue', 'pensiunan', NULL, NULL),
(3006, 'Melati Kusuma', 'melati@example.com', '$2y$12$8b1QxUToqCEvUXftwjLd/eZjymtaVaOaa3meMq5Q29N1JX0WiEnue', 'pensiunan', NULL, NULL),
(3007, 'Dedi Kurniawan', 'dedi@example.com', '$2y$12$8b1QxUToqCEvUXftwjLd/eZjymtaVaOaa3meMq5Q29N1JX0WiEnue', 'pensiunan', NULL, NULL),
(3008, 'Nia Kartika', 'nia@example.com', '$2y$12$8b1QxUToqCEvUXftwjLd/eZjymtaVaOaa3meMq5Q29N1JX0WiEnue', 'pensiunan', NULL, NULL),
(3009, 'Rudi Hartono', 'rudi@example.com', '$2y$12$8b1QxUToqCEvUXftwjLd/eZjymtaVaOaa3meMq5Q29N1JX0WiEnue', 'pensiunan', NULL, NULL),
(3010, 'Citra Lestari', 'citra@example.com', '$2y$12$8b1QxUToqCEvUXftwjLd/eZjymtaVaOaa3meMq5Q29N1JX0WiEnue', 'pensiunan', NULL, NULL),
(3011, 'Farhan Nugraha', 'farhan@example.com', '$2y$12$8b1QxUToqCEvUXftwjLd/eZjymtaVaOaa3meMq5Q29N1JX0WiEnue', 'pensiunan', NULL, NULL),
(3012, 'Laras Wulandari', 'laras@example.com', '$2y$12$8b1QxUToqCEvUXftwjLd/eZjymtaVaOaa3meMq5Q29N1JX0WiEnue', 'pensiunan', NULL, NULL),
(3013, 'Fajar Ramadhan', 'fajar@example.com', '$2y$12$8b1QxUToqCEvUXftwjLd/eZjymtaVaOaa3meMq5Q29N1JX0WiEnue', 'pensiunan', NULL, NULL),
(3014, 'Ayu Permatasari', 'ayu@example.com', '$2y$12$8b1QxUToqCEvUXftwjLd/eZjymtaVaOaa3meMq5Q29N1JX0WiEnue', 'pensiunan', NULL, NULL),
(3015, 'Hendra Saputra', 'hendra@example.com', '$2y$12$8b1QxUToqCEvUXftwjLd/eZjymtaVaOaa3meMq5Q29N1JX0WiEnue', 'pensiunan', NULL, NULL),
(3016, 'Sekar Ayuningtyas', 'sekar@example.com', '$2y$12$8b1QxUToqCEvUXftwjLd/eZjymtaVaOaa3meMq5Q29N1JX0WiEnue', 'pensiunan', NULL, NULL),
(3017, 'Bayu Firmansyah', 'bayu@example.com', '$2y$12$8b1QxUToqCEvUXftwjLd/eZjymtaVaOaa3meMq5Q29N1JX0WiEnue', 'pensiunan', NULL, NULL),
(3018, 'Nadira Safitri', 'nadira@example.com', '$2y$12$8b1QxUToqCEvUXftwjLd/eZjymtaVaOaa3meMq5Q29N1JX0WiEnue', 'pensiunan', NULL, NULL),
(3019, 'Reza Maulana', 'reza@example.com', '$2y$12$8b1QxUToqCEvUXftwjLd/eZjymtaVaOaa3meMq5Q29N1JX0WiEnue', 'pensiunan', NULL, NULL),
(3020, 'Kirana Maharani', 'kirana@example.com', '$2y$12$8b1QxUToqCEvUXftwjLd/eZjymtaVaOaa3meMq5Q29N1JX0WiEnue', 'pensiunan', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `aturan_perhitungan`
--
ALTER TABLE `aturan_perhitungan`
  ADD PRIMARY KEY (`id_aturan`),
  ADD KEY `idx_aturan_masa_kerja` (`min_bulan`,`max_bulan`);

--
-- Indexes for table `gaji_pensiun`
--
ALTER TABLE `gaji_pensiun`
  ADD PRIMARY KEY (`id_gaji`),
  ADD UNIQUE KEY `uq_gaji_nip` (`nip`),
  ADD KEY `idx_gaji_pensiun_nip` (`nip`);

--
-- Indexes for table `rekap_pencairan`
--
ALTER TABLE `rekap_pencairan`
  ADD PRIMARY KEY (`id_pencairan`),
  ADD UNIQUE KEY `uq_rekap_perhitungan` (`id_perhitungan`),
  ADD KEY `idx_rekap_nip_periode` (`nip`,`periode_bulan`),
  ADD KEY `idx_rekap_periode_status` (`periode_bulan`,`status`),
  ADD KEY `fk_rekap_user_keuangan` (`id_keuangan`);

--
-- Indexes for table `pensiunan`
--
ALTER TABLE `pensiunan`
  ADD PRIMARY KEY (`nip`),
  ADD UNIQUE KEY `uq_pensiunan_user_id` (`id_user`),
  ADD KEY `fk_pensiunan_hrd_user` (`id_hrd`);

--
-- Indexes for table `perhitungan_pensiun`
--
ALTER TABLE `perhitungan_pensiun`
  ADD PRIMARY KEY (`id_perhitungan`),
  ADD KEY `fk_perhitungan_gaji` (`id_gaji`),
  ADD KEY `fk_perhitungan_aturan` (`id_aturan`),
  ADD KEY `idx_perhitungan_nip_tanggal` (`nip`,`tanggal`),
  ADD KEY `idx_perhitungan_keuangan` (`id_keuangan`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_users_email` (`email`),
  ADD KEY `idx_users_role` (`role`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `aturan_perhitungan`
--
ALTER TABLE `aturan_perhitungan`
  MODIFY `id_aturan` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `gaji_pensiun`
--
ALTER TABLE `gaji_pensiun`
  MODIFY `id_gaji` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `rekap_pencairan`
--
ALTER TABLE `rekap_pencairan`
  MODIFY `id_pencairan` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `perhitungan_pensiun`
--
ALTER TABLE `perhitungan_pensiun`
  MODIFY `id_perhitungan` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3021;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `gaji_pensiun`
--
ALTER TABLE `gaji_pensiun`
  ADD CONSTRAINT `fk_gaji_pensiun_pensiunan` FOREIGN KEY (`nip`) REFERENCES `pensiunan` (`nip`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `rekap_pencairan`
--
ALTER TABLE `rekap_pencairan`
  ADD CONSTRAINT `fk_rekap_pensiunan` FOREIGN KEY (`nip`) REFERENCES `pensiunan` (`nip`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_rekap_perhitungan` FOREIGN KEY (`id_perhitungan`) REFERENCES `perhitungan_pensiun` (`id_perhitungan`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_rekap_user_keuangan` FOREIGN KEY (`id_keuangan`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `pensiunan`
--
ALTER TABLE `pensiunan`
  ADD CONSTRAINT `fk_pensiunan_hrd_user` FOREIGN KEY (`id_hrd`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pensiunan_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `perhitungan_pensiun`
--
ALTER TABLE `perhitungan_pensiun`
  ADD CONSTRAINT `fk_perhitungan_aturan` FOREIGN KEY (`id_aturan`) REFERENCES `aturan_perhitungan` (`id_aturan`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_perhitungan_gaji` FOREIGN KEY (`id_gaji`) REFERENCES `gaji_pensiun` (`id_gaji`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_perhitungan_keuangan_user` FOREIGN KEY (`id_keuangan`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_perhitungan_pensiunan` FOREIGN KEY (`nip`) REFERENCES `pensiunan` (`nip`) ON DELETE RESTRICT ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
