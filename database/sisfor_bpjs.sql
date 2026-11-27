-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 27, 2026 at 05:33 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sisfor_bpjs`
--

-- --------------------------------------------------------

--
-- Table structure for table `bpjs`
--

CREATE TABLE `bpjs` (
  `id_bpjs` bigint UNSIGNED NOT NULL,
  `nip` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `periode` char(7) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kelas_bpjs` tinyint UNSIGNED NOT NULL,
  `jumlah_tanggungan` int UNSIGNED NOT NULL,
  `tarif_per_orang` decimal(15,2) NOT NULL,
  `persentase_perusahaan` tinyint UNSIGNED NOT NULL DEFAULT '60',
  `total_premi` decimal(15,2) NOT NULL,
  `subsidi_perusahaan` decimal(15,2) NOT NULL,
  `potongan_pegawai` decimal(15,2) NOT NULL,
  `biaya_tambahan` decimal(15,2) NOT NULL DEFAULT '0.00',
  `gaji_pokok_eksternal` decimal(15,2) DEFAULT NULL,
  `status_proses` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bpjs`
--

INSERT INTO `bpjs` (`id_bpjs`, `nip`, `periode`, `kelas_bpjs`, `jumlah_tanggungan`, `tarif_per_orang`, `persentase_perusahaan`, `total_premi`, `subsidi_perusahaan`, `potongan_pegawai`, `biaya_tambahan`, `gaji_pokok_eksternal`, `status_proses`, `created_at`, `updated_at`) VALUES
(1, 'PG001', '2026-11', 2, 3, 100000.00, 60, 300000.00, 180000.00, 120000.00, 250000.00, 5000000.00, 'final', '2026-11-27 10:24:03', '2026-11-27 10:24:03'),
(2, 'PG002', '2026-11', 3, 1, 80000.00, 60, 80000.00, 48000.00, 32000.00, 0.00, 4500000.00, 'final', '2026-11-27 10:24:03', '2026-11-27 10:24:03');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba', 'i:2;', 1795800484),
('laravel-cache-5c785c036466adea360111aa28563bfd556b5fba:timer', 'i:1795800484;', 1795800484);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `divisi`
--

CREATE TABLE `divisi` (
  `id_divisi` bigint UNSIGNED NOT NULL,
  `nama_divisi` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `divisi`
--

INSERT INTO `divisi` (`id_divisi`, `nama_divisi`, `created_at`, `updated_at`) VALUES
(1, 'Operasional', '2026-11-27 10:24:03', '2026-11-27 10:24:03'),
(2, 'Keuangan', '2026-11-27 10:24:03', '2026-11-27 10:24:03'),
(3, 'Teknologi', '2026-11-27 10:24:03', '2026-11-27 10:24:03'),
(4, 'SDM', '2026-11-27 10:24:03', '2026-11-27 10:24:03');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `golongan_kelas`
--

CREATE TABLE `golongan_kelas` (
  `id_golongan` bigint UNSIGNED NOT NULL,
  `nama_golongan` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_tarif` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `golongan_kelas`
--

INSERT INTO `golongan_kelas` (`id_golongan`, `nama_golongan`, `id_tarif`, `created_at`, `updated_at`) VALUES
(1, 'G1', 2, '2026-11-27 10:24:03', '2026-11-27 10:24:03'),
(2, 'G2', 3, '2026-11-27 10:24:03', '2026-11-27 10:24:03'),
(3, 'G3', 1, '2026-11-27 10:24:03', '2026-11-27 10:24:03');

-- --------------------------------------------------------

--
-- Table structure for table `jabatan`
--

CREATE TABLE `jabatan` (
  `id_jabatan` bigint UNSIGNED NOT NULL,
  `nama_jabatan` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jabatan`
--

INSERT INTO `jabatan` (`id_jabatan`, `nama_jabatan`, `created_at`, `updated_at`) VALUES
(1, 'Staf', '2026-11-27 10:24:03', '2026-11-27 10:24:03'),
(2, 'Analis', '2026-11-27 10:24:03', '2026-11-27 10:24:03');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `keluarga`
--

CREATE TABLE `keluarga` (
  `id_keluarga` bigint UNSIGNED NOT NULL,
  `nip` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hubungan` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_aktif` tinyint(1) NOT NULL DEFAULT '1',
  `tanggal_mulai_aktif` date DEFAULT NULL,
  `tanggal_akhir_aktif` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `keluarga`
--

INSERT INTO `keluarga` (`id_keluarga`, `nip`, `nama`, `hubungan`, `status_aktif`, `tanggal_mulai_aktif`, `tanggal_akhir_aktif`, `created_at`, `updated_at`) VALUES
(1, 'PG001', 'Dina Pratama', 'Pasangan', 1, '2017-10-02', NULL, '2026-11-27 10:24:03', '2026-11-27 10:24:03'),
(2, 'PG001', 'Arka Pratama', 'Anak', 1, '2026-11-03', NULL, '2026-11-27 10:24:03', '2026-11-27 10:24:03');

-- --------------------------------------------------------

--
-- Table structure for table `klaim_exception`
--

CREATE TABLE `klaim_exception` (
  `id_klaim` bigint UNSIGNED NOT NULL,
  `nip` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_klaim` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah_biaya` decimal(15,2) NOT NULL,
  `status_persetujuan` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `penanggung_jawab` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_kejadian` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `klaim_exception`
--

INSERT INTO `klaim_exception` (`id_klaim`, `nip`, `jenis_klaim`, `jumlah_biaya`, `status_persetujuan`, `penanggung_jawab`, `tanggal_kejadian`, `created_at`, `updated_at`) VALUES
(1, 'PG001', 'Obat di luar tanggungan', 150000.00, 'Disetujui', 'Perusahaan', '2026-11-10', '2026-11-27 10:24:03', '2026-11-27 10:24:03');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_27_163029_create_bpjs_core_tables', 1),
(5, '2026_11_27_163225_add_username_and_role_to_users_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `naik_kelas`
--

CREATE TABLE `naik_kelas` (
  `id_naik_kelas` bigint UNSIGNED NOT NULL,
  `nip` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kelas_asal` tinyint UNSIGNED NOT NULL,
  `kelas_tujuan` tinyint UNSIGNED NOT NULL,
  `alasan` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `selisih_tarif` decimal(15,2) NOT NULL,
  `penanggung_selisih` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_kejadian` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `naik_kelas`
--

INSERT INTO `naik_kelas` (`id_naik_kelas`, `nip`, `kelas_asal`, `kelas_tujuan`, `alasan`, `selisih_tarif`, `penanggung_selisih`, `tanggal_kejadian`, `created_at`, `updated_at`) VALUES
(1, 'PG001', 2, 1, 'Darurat/kelas penuh', 100000.00, 'Perusahaan', '2026-11-18', '2026-11-27 10:24:03', '2026-11-27 10:24:03');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pegawai`
--

CREATE TABLE `pegawai` (
  `nip` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kelamin` char(1) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `pendidikan_terakhir` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_mulai_kerja` date NOT NULL,
  `status_pernikahan` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_hp` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_divisi` bigint UNSIGNED NOT NULL,
  `id_jabatan` bigint UNSIGNED NOT NULL,
  `id_golongan` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pegawai`
--

INSERT INTO `pegawai` (`nip`, `nama`, `jenis_kelamin`, `tanggal_lahir`, `pendidikan_terakhir`, `tanggal_mulai_kerja`, `status_pernikahan`, `no_hp`, `id_divisi`, `id_jabatan`, `id_golongan`, `created_at`, `updated_at`) VALUES
('PG001', 'Raka Pratama', 'L', '1990-05-14', 'S1', '2018-02-01', 'Menikah', '081234560001', 1, 1, 1, '2026-11-27 10:24:03', '2026-11-27 10:24:03'),
('PG002', 'Sinta Lestari', 'P', '1993-08-21', 'S1', '2020-06-15', 'Belum menikah', '081234560002', 2, 2, 2, '2026-11-27 10:24:03', '2026-11-27 10:24:03');

-- --------------------------------------------------------

--
-- Table structure for table `potongan_gaji`
--

CREATE TABLE `potongan_gaji` (
  `id_potongan` bigint UNSIGNED NOT NULL,
  `id_bpjs` bigint UNSIGNED NOT NULL,
  `potongan_bpjs` decimal(15,2) NOT NULL,
  `potongan_selisih_rs` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_potongan` decimal(15,2) NOT NULL,
  `difinalisasi_pada` timestamp NULL DEFAULT NULL,
  `difinalisasi_oleh` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `potongan_gaji`
--

INSERT INTO `potongan_gaji` (`id_potongan`, `id_bpjs`, `potongan_bpjs`, `potongan_selisih_rs`, `total_potongan`, `difinalisasi_pada`, `difinalisasi_oleh`, `created_at`, `updated_at`) VALUES
(1, 1, 120000.00, 200000.00, 320000.00, '2026-11-27 10:24:04', NULL, '2026-11-27 10:24:04', '2026-11-27 10:24:04'),
(2, 2, 32000.00, 0.00, 32000.00, '2026-11-27 10:24:04', NULL, '2026-11-27 10:24:04', '2026-11-27 10:24:04');

-- --------------------------------------------------------

--
-- Table structure for table `potongan_gaji_item`
--

CREATE TABLE `potongan_gaji_item` (
  `id` bigint UNSIGNED NOT NULL,
  `id_potongan` bigint UNSIGNED NOT NULL,
  `sumber_tipe` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sumber_id` bigint UNSIGNED NOT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `keterangan` varchar(160) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `potongan_gaji_item`
--

INSERT INTO `potongan_gaji_item` (`id`, `id_potongan`, `sumber_tipe`, `sumber_id`, `nominal`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 1, 'tagihan_rs', 1, 200000.00, 'Selisih RS yang disetujui untuk simulasi periode November 2026.', '2026-11-27 10:24:04', '2026-11-27 10:24:04');

-- --------------------------------------------------------

--
-- Table structure for table `riwayat_keluarga`
--

CREATE TABLE `riwayat_keluarga` (
  `id_riwayat` bigint UNSIGNED NOT NULL,
  `id_keluarga` bigint UNSIGNED NOT NULL,
  `jenis_perubahan` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_perubahan` date NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `riwayat_keluarga`
--

INSERT INTO `riwayat_keluarga` (`id_riwayat`, `id_keluarga`, `jenis_perubahan`, `tanggal_perubahan`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 2, 'Kelahiran', '2026-11-03', 'Pencatatan kelahiran dalam data simulasi.', '2026-11-27 10:24:03', '2026-11-27 10:24:03');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('gcuci7qBdnzLtiHcvHW0guIZnW1s2RX1m1ReyAxB', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiI0TnFQMmNGWTZKNWtZVmpvUUtVbVVYcmNyeVl5eTE4ekZFdE8xa3BLIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1795800458),
('XaMH5yLIBugK0gBUs8MKmT7ODC4zDl4k6Mj97mqi', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJnajh3aHlPYUZ0NlE0STJQWlB2UlViNEFveXQ3SUcySTBXdzZNblRSIiwidXJsIjpbXSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2Rhc2hib2FyZCIsInJvdXRlIjoiZGFzaGJvYXJkIn0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxLCJwYXNzd29yZF9oYXNoX3dlYiI6ImNkYzQ2ZmQ5ZDViMzg2OTBmOTEyZDcwOGQ3OTI4Nzc2ZDliMWMyYjI0NDgzMDNkYzBiZmU1YWZmYTE4YTNmYjMifQ==', 1795800568);

-- --------------------------------------------------------

--
-- Table structure for table `tagihan_rs`
--

CREATE TABLE `tagihan_rs` (
  `id_tagihan` bigint UNSIGNED NOT NULL,
  `nip` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_rs` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_tagihan` decimal(15,2) NOT NULL,
  `ditanggung_bpjs` decimal(15,2) NOT NULL,
  `selisih_biaya` decimal(15,2) NOT NULL,
  `status_bayar` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_tagihan` date DEFAULT NULL,
  `status_pembebanan` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum_ditinjau',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tagihan_rs`
--

INSERT INTO `tagihan_rs` (`id_tagihan`, `nip`, `nama_rs`, `total_tagihan`, `ditanggung_bpjs`, `selisih_biaya`, `status_bayar`, `tanggal_tagihan`, `status_pembebanan`, `created_at`, `updated_at`) VALUES
(1, 'PG001', 'RS Contoh Sejahtera', 1500000.00, 1300000.00, 200000.00, 'Belum bayar', '2026-11-18', 'disetujui_pegawai', '2026-11-27 10:24:03', '2026-11-27 10:24:03');

-- --------------------------------------------------------

--
-- Table structure for table `tarif_kelas`
--

CREATE TABLE `tarif_kelas` (
  `id_tarif` bigint UNSIGNED NOT NULL,
  `kelas_bpjs` tinyint UNSIGNED NOT NULL,
  `tarif_per_orang` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tarif_kelas`
--

INSERT INTO `tarif_kelas` (`id_tarif`, `kelas_bpjs`, `tarif_per_orang`, `created_at`, `updated_at`) VALUES
(1, 1, 0.00, '2026-11-27 10:24:03', '2026-11-27 10:24:03'),
(2, 2, 100000.00, '2026-11-27 10:24:03', '2026-11-27 10:24:03'),
(3, 3, 80000.00, '2026-11-27 10:24:03', '2026-11-27 10:24:03');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pegawai',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Aditya Pranata', 'admin.sdm', 'admin.sdm@example.test', NULL, '$2y$12$cB5lX7KaIgSdp6IEs4yieuQwpCowlpPj/7VQROFOLJc/aLi9Xke0W', 'admin', NULL, '2026-11-27 10:24:04', '2026-11-27 10:24:04'),
(2, 'Pimpinan Perusahaan', 'pimpinan', 'pimpinan@example.test', NULL, '$2y$12$w4RDjOL5C4YhWVenoubK9.g1TDfg9cJHg0zYi56uUF2xhFjTXUd9C', 'pimpinan', NULL, '2026-11-27 10:24:04', '2026-11-27 10:24:04');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bpjs`
--
ALTER TABLE `bpjs`
  ADD PRIMARY KEY (`id_bpjs`),
  ADD UNIQUE KEY `bpjs_nip_periode_unique` (`nip`,`periode`),
  ADD KEY `bpjs_periode_kelas_bpjs_index` (`periode`,`kelas_bpjs`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `divisi`
--
ALTER TABLE `divisi`
  ADD PRIMARY KEY (`id_divisi`),
  ADD UNIQUE KEY `divisi_nama_divisi_unique` (`nama_divisi`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `golongan_kelas`
--
ALTER TABLE `golongan_kelas`
  ADD PRIMARY KEY (`id_golongan`),
  ADD UNIQUE KEY `golongan_kelas_nama_golongan_unique` (`nama_golongan`),
  ADD KEY `golongan_kelas_id_tarif_foreign` (`id_tarif`);

--
-- Indexes for table `jabatan`
--
ALTER TABLE `jabatan`
  ADD PRIMARY KEY (`id_jabatan`),
  ADD UNIQUE KEY `jabatan_nama_jabatan_unique` (`nama_jabatan`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `keluarga`
--
ALTER TABLE `keluarga`
  ADD PRIMARY KEY (`id_keluarga`),
  ADD KEY `keluarga_nip_status_aktif_index` (`nip`,`status_aktif`);

--
-- Indexes for table `klaim_exception`
--
ALTER TABLE `klaim_exception`
  ADD PRIMARY KEY (`id_klaim`),
  ADD KEY `klaim_exception_nip_status_persetujuan_index` (`nip`,`status_persetujuan`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `naik_kelas`
--
ALTER TABLE `naik_kelas`
  ADD PRIMARY KEY (`id_naik_kelas`),
  ADD KEY `naik_kelas_nip_tanggal_kejadian_index` (`nip`,`tanggal_kejadian`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pegawai`
--
ALTER TABLE `pegawai`
  ADD PRIMARY KEY (`nip`),
  ADD KEY `pegawai_id_jabatan_foreign` (`id_jabatan`),
  ADD KEY `pegawai_id_golongan_foreign` (`id_golongan`),
  ADD KEY `pegawai_id_divisi_id_golongan_index` (`id_divisi`,`id_golongan`);

--
-- Indexes for table `potongan_gaji`
--
ALTER TABLE `potongan_gaji`
  ADD PRIMARY KEY (`id_potongan`),
  ADD UNIQUE KEY `potongan_gaji_id_bpjs_unique` (`id_bpjs`),
  ADD KEY `potongan_gaji_difinalisasi_oleh_foreign` (`difinalisasi_oleh`);

--
-- Indexes for table `potongan_gaji_item`
--
ALTER TABLE `potongan_gaji_item`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `potongan_gaji_item_sumber_tipe_sumber_id_unique` (`sumber_tipe`,`sumber_id`),
  ADD KEY `potongan_gaji_item_id_potongan_foreign` (`id_potongan`);

--
-- Indexes for table `riwayat_keluarga`
--
ALTER TABLE `riwayat_keluarga`
  ADD PRIMARY KEY (`id_riwayat`),
  ADD KEY `riwayat_keluarga_id_keluarga_foreign` (`id_keluarga`),
  ADD KEY `riwayat_keluarga_tanggal_perubahan_jenis_perubahan_index` (`tanggal_perubahan`,`jenis_perubahan`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `tagihan_rs`
--
ALTER TABLE `tagihan_rs`
  ADD PRIMARY KEY (`id_tagihan`),
  ADD KEY `tagihan_rs_nip_status_bayar_index` (`nip`,`status_bayar`);

--
-- Indexes for table `tarif_kelas`
--
ALTER TABLE `tarif_kelas`
  ADD PRIMARY KEY (`id_tarif`),
  ADD UNIQUE KEY `tarif_kelas_kelas_bpjs_unique` (`kelas_bpjs`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_username_unique` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bpjs`
--
ALTER TABLE `bpjs`
  MODIFY `id_bpjs` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `divisi`
--
ALTER TABLE `divisi`
  MODIFY `id_divisi` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `golongan_kelas`
--
ALTER TABLE `golongan_kelas`
  MODIFY `id_golongan` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `jabatan`
--
ALTER TABLE `jabatan`
  MODIFY `id_jabatan` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `keluarga`
--
ALTER TABLE `keluarga`
  MODIFY `id_keluarga` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `klaim_exception`
--
ALTER TABLE `klaim_exception`
  MODIFY `id_klaim` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `naik_kelas`
--
ALTER TABLE `naik_kelas`
  MODIFY `id_naik_kelas` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `potongan_gaji`
--
ALTER TABLE `potongan_gaji`
  MODIFY `id_potongan` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `potongan_gaji_item`
--
ALTER TABLE `potongan_gaji_item`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `riwayat_keluarga`
--
ALTER TABLE `riwayat_keluarga`
  MODIFY `id_riwayat` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tagihan_rs`
--
ALTER TABLE `tagihan_rs`
  MODIFY `id_tagihan` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tarif_kelas`
--
ALTER TABLE `tarif_kelas`
  MODIFY `id_tarif` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bpjs`
--
ALTER TABLE `bpjs`
  ADD CONSTRAINT `bpjs_nip_foreign` FOREIGN KEY (`nip`) REFERENCES `pegawai` (`nip`) ON DELETE RESTRICT;

--
-- Constraints for table `golongan_kelas`
--
ALTER TABLE `golongan_kelas`
  ADD CONSTRAINT `golongan_kelas_id_tarif_foreign` FOREIGN KEY (`id_tarif`) REFERENCES `tarif_kelas` (`id_tarif`) ON DELETE RESTRICT;

--
-- Constraints for table `keluarga`
--
ALTER TABLE `keluarga`
  ADD CONSTRAINT `keluarga_nip_foreign` FOREIGN KEY (`nip`) REFERENCES `pegawai` (`nip`) ON DELETE RESTRICT;

--
-- Constraints for table `klaim_exception`
--
ALTER TABLE `klaim_exception`
  ADD CONSTRAINT `klaim_exception_nip_foreign` FOREIGN KEY (`nip`) REFERENCES `pegawai` (`nip`) ON DELETE RESTRICT;

--
-- Constraints for table `naik_kelas`
--
ALTER TABLE `naik_kelas`
  ADD CONSTRAINT `naik_kelas_nip_foreign` FOREIGN KEY (`nip`) REFERENCES `pegawai` (`nip`) ON DELETE RESTRICT;

--
-- Constraints for table `pegawai`
--
ALTER TABLE `pegawai`
  ADD CONSTRAINT `pegawai_id_divisi_foreign` FOREIGN KEY (`id_divisi`) REFERENCES `divisi` (`id_divisi`) ON DELETE RESTRICT,
  ADD CONSTRAINT `pegawai_id_golongan_foreign` FOREIGN KEY (`id_golongan`) REFERENCES `golongan_kelas` (`id_golongan`) ON DELETE RESTRICT,
  ADD CONSTRAINT `pegawai_id_jabatan_foreign` FOREIGN KEY (`id_jabatan`) REFERENCES `jabatan` (`id_jabatan`) ON DELETE RESTRICT;

--
-- Constraints for table `potongan_gaji`
--
ALTER TABLE `potongan_gaji`
  ADD CONSTRAINT `potongan_gaji_difinalisasi_oleh_foreign` FOREIGN KEY (`difinalisasi_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `potongan_gaji_id_bpjs_foreign` FOREIGN KEY (`id_bpjs`) REFERENCES `bpjs` (`id_bpjs`) ON DELETE RESTRICT;

--
-- Constraints for table `potongan_gaji_item`
--
ALTER TABLE `potongan_gaji_item`
  ADD CONSTRAINT `potongan_gaji_item_id_potongan_foreign` FOREIGN KEY (`id_potongan`) REFERENCES `potongan_gaji` (`id_potongan`) ON DELETE CASCADE;

--
-- Constraints for table `riwayat_keluarga`
--
ALTER TABLE `riwayat_keluarga`
  ADD CONSTRAINT `riwayat_keluarga_id_keluarga_foreign` FOREIGN KEY (`id_keluarga`) REFERENCES `keluarga` (`id_keluarga`) ON DELETE RESTRICT;

--
-- Constraints for table `tagihan_rs`
--
ALTER TABLE `tagihan_rs`
  ADD CONSTRAINT `tagihan_rs_nip_foreign` FOREIGN KEY (`nip`) REFERENCES `pegawai` (`nip`) ON DELETE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
