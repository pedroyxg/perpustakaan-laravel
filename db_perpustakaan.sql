-- Dump database Sistem Informasi Perpustakaan (Laravel)
-- Dibuat: Nov 30, 2026
-- Server version: 10.4.32-MariaDB | PHP 8.2+
--
-- Cara pakai: import file ini lewat phpMyAdmin (tab Import) atau
--   mysql -u root < db_perpustakaan.sql
-- Semua akun contoh memakai password: password
--

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

CREATE DATABASE IF NOT EXISTS `db_perpustakaan` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db_perpustakaan`;

-- Hapus tabel lama (jika ada) agar import bisa diulang
SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS `peminjamans`;
DROP TABLE IF EXISTS `anggotas`;
DROP TABLE IF EXISTS `bukus`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `migrations`;
DROP TABLE IF EXISTS `job_batches`;
DROP TABLE IF EXISTS `jobs`;
DROP TABLE IF EXISTS `failed_jobs`;
DROP TABLE IF EXISTS `cache_locks`;
DROP TABLE IF EXISTS `cache`;
SET FOREIGN_KEY_CHECKS=1;

-- --------------------------------------------------------

--
-- Table structure for table `anggotas`
--

CREATE TABLE `anggotas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nomor_anggota` varchar(20) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `alamat` text DEFAULT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'aktif',
  `tgl_daftar` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bukus`
--

CREATE TABLE `bukus` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode` varchar(20) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `pengarang` varchar(255) NOT NULL,
  `penerbit` varchar(255) DEFAULT NULL,
  `tahun_terbit` smallint(5) UNSIGNED DEFAULT NULL,
  `kategori` varchar(50) NOT NULL,
  `rak` varchar(20) DEFAULT NULL,
  `stok` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `peminjamans`
--

CREATE TABLE `peminjamans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `anggota_id` bigint(20) UNSIGNED NOT NULL,
  `buku_id` bigint(20) UNSIGNED NOT NULL,
  `petugas_id` bigint(20) UNSIGNED DEFAULT NULL,
  `tgl_pinjam` date NOT NULL,
  `tgl_jatuh_tempo` date NOT NULL,
  `tgl_kembali` date DEFAULT NULL,
  `denda` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `status` varchar(15) NOT NULL DEFAULT 'dipinjam',
  `catatan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'anggota',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin@perpus.test', NULL, '$2y$12$fXfKW7Zb55w/.LZfa.11p.SxxiNSjt0OZa/TjUABxbmD/YJkw7N4S', 'admin', NULL, '2026-11-30 05:30:00', '2026-11-30 05:30:00'),
(2, 'Petugas Perpustakaan', 'petugas@perpus.test', NULL, '$2y$12$fXfKW7Zb55w/.LZfa.11p.SxxiNSjt0OZa/TjUABxbmD/YJkw7N4S', 'petugas', NULL, '2026-11-30 05:30:00', '2026-11-30 05:30:00'),
(3, 'Andi Saputra', 'andi@perpus.test', NULL, '$2y$12$fXfKW7Zb55w/.LZfa.11p.SxxiNSjt0OZa/TjUABxbmD/YJkw7N4S', 'anggota', NULL, '2026-11-30 05:30:00', '2026-11-30 05:30:00'),
(4, 'Budi Santoso', 'budi@perpus.test', NULL, '$2y$12$fXfKW7Zb55w/.LZfa.11p.SxxiNSjt0OZa/TjUABxbmD/YJkw7N4S', 'anggota', NULL, '2026-11-30 05:30:00', '2026-11-30 05:30:00'),
(5, 'Citra Lestari', 'citra@perpus.test', NULL, '$2y$12$fXfKW7Zb55w/.LZfa.11p.SxxiNSjt0OZa/TjUABxbmD/YJkw7N4S', 'anggota', NULL, '2026-11-30 05:30:00', '2026-11-30 05:30:00'),
(6, 'Deni Pratama', 'deni@perpus.test', NULL, '$2y$12$fXfKW7Zb55w/.LZfa.11p.SxxiNSjt0OZa/TjUABxbmD/YJkw7N4S', 'anggota', NULL, '2026-11-30 05:30:00', '2026-11-30 05:30:00'),
(7, 'Eka Putri', 'eka@perpus.test', NULL, '$2y$12$fXfKW7Zb55w/.LZfa.11p.SxxiNSjt0OZa/TjUABxbmD/YJkw7N4S', 'anggota', NULL, '2026-11-30 05:30:00', '2026-11-30 05:30:00');


--
-- Dumping data for table `anggotas`
--

INSERT INTO `anggotas` (`id`, `user_id`, `nomor_anggota`, `nama`, `alamat`, `telepon`, `status`, `tgl_daftar`, `created_at`, `updated_at`) VALUES
(1, 3, 'AGT0001', 'Andi Saputra', 'Jl. Melati No. 1, Pamulang', '081234567801', 'aktif', '2026-11-30', '2026-11-30 05:30:00', '2026-11-30 05:30:00'),
(2, 4, 'AGT0002', 'Budi Santoso', 'Jl. Mawar No. 2, Pamulang', '081234567802', 'aktif', '2026-11-30', '2026-11-30 05:30:00', '2026-11-30 05:30:00'),
(3, 5, 'AGT0003', 'Citra Lestari', 'Jl. Anggrek No. 3, Pamulang', '081234567803', 'aktif', '2026-11-30', '2026-11-30 05:30:00', '2026-11-30 05:30:00'),
(4, 6, 'AGT0004', 'Deni Pratama', 'Jl. Kenanga No. 4, Pamulang', '081234567804', 'aktif', '2026-11-30', '2026-11-30 05:30:00', '2026-11-30 05:30:00'),
(5, 7, 'AGT0005', 'Eka Putri', 'Jl. Dahlia No. 5, Pamulang', '081234567805', 'aktif', '2026-11-30', '2026-11-30 05:30:00', '2026-11-30 05:30:00');


--
-- Dumping data for table `bukus`
--

INSERT INTO `bukus` (`id`, `kode`, `judul`, `pengarang`, `penerbit`, `tahun_terbit`, `kategori`, `rak`, `stok`, `created_at`, `updated_at`) VALUES
(1, 'BK001', 'Pemrograman Web dengan PHP dan MySQL', 'Budi Raharjo', 'Informatika', 2021, 'Teknologi', 'A1', 5, '2026-11-30 05:30:00', '2026-11-30 05:30:00'),
(2, 'BK002', 'Belajar Laravel untuk Pemula', 'Rizky Pratama', 'Elex Media', 2023, 'Teknologi', 'A1', 3, '2026-11-30 05:30:00', '2026-11-30 05:30:00'),
(3, 'BK003', 'Basis Data: Konsep dan Implementasi', 'Abdul Kadir', 'Andi Offset', 2019, 'Teknologi', 'A2', 2, '2026-11-30 05:30:00', '2026-11-30 05:30:00'),
(4, 'BK004', 'Algoritma dan Struktur Data', 'Rinaldi Munir', 'Informatika', 2020, 'Teknologi', 'A2', 3, '2026-11-30 05:30:00', '2026-11-30 05:30:00'),
(5, 'BK005', 'Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 2005, 'Novel', 'B1', 4, '2026-11-30 05:30:00', '2026-11-30 05:30:00'),
(6, 'BK006', 'Bumi Manusia', 'Pramoedya Ananta Toer', 'Lentera Dipantara', 1980, 'Novel', 'B1', 2, '2026-11-30 05:30:00', '2026-11-30 05:30:00'),
(7, 'BK007', 'Negeri 5 Menara', 'Ahmad Fuadi', 'Gramedia', 2009, 'Novel', 'B2', 3, '2026-11-30 05:30:00', '2026-11-30 05:30:00'),
(8, 'BK008', 'Sejarah Indonesia Modern', 'M.C. Ricklefs', 'Serambi', 2008, 'Sejarah', 'C1', 2, '2026-11-30 05:30:00', '2026-11-30 05:30:00'),
(9, 'BK009', 'Atomic Habits', 'James Clear', 'Gramedia', 2019, 'Pengembangan Diri', 'D1', 3, '2026-11-30 05:30:00', '2026-11-30 05:30:00'),
(10, 'BK010', 'Matematika Diskrit', 'Rinaldi Munir', 'Informatika', 2016, 'Matematika', 'E1', 3, '2026-11-30 05:30:00', '2026-11-30 05:30:00'),
(11, 'BK011', 'Kalkulus Jilid 1', 'Purcell', 'Erlangga', 2010, 'Matematika', 'E1', 2, '2026-11-30 05:30:00', '2026-11-30 05:30:00'),
(12, 'BK012', 'Jaringan Komputer', 'Andrew S. Tanenbaum', 'Pearson', 2012, 'Teknologi', 'A3', 3, '2026-11-30 05:30:00', '2026-11-30 05:30:00');


--
-- Dumping data for table `peminjamans`
--

INSERT INTO `peminjamans` (`id`, `anggota_id`, `buku_id`, `petugas_id`, `tgl_pinjam`, `tgl_jatuh_tempo`, `tgl_kembali`, `denda`, `status`, `catatan`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 2, '2026-11-10', '2026-11-17', '2026-11-20', 3000, 'dikembalikan', NULL, '2026-11-30 05:30:00', '2026-11-30 05:30:00'),
(2, 2, 5, 2, '2026-11-25', '2026-12-02', '2026-11-28', 0, 'dikembalikan', NULL, '2026-11-30 05:30:00', '2026-11-30 05:30:00'),
(3, 3, 2, 2, '2026-11-27', '2026-12-04', NULL, 0, 'dipinjam', NULL, '2026-11-30 05:30:00', '2026-11-30 05:30:00'),
(4, 4, 3, 2, '2026-11-16', '2026-11-23', NULL, 0, 'dipinjam', NULL, '2026-11-30 05:30:00', '2026-11-30 05:30:00'),
(5, 1, 9, 2, '2026-11-28', '2026-12-05', NULL, 0, 'dipinjam', NULL, '2026-11-30 05:30:00', '2026-11-30 05:30:00');


--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_30_000001_add_role_to_users_table', 1),
(5, '2026_11_30_000002_create_anggotas_table', 1),
(6, '2026_11_30_000003_create_bukus_table', 1),
(7, '2026_11_30_000004_create_peminjamans_table', 1);

--
-- Indexes for dumped tables
--

ALTER TABLE `anggotas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `anggotas_nomor_anggota_unique` (`nomor_anggota`),
  ADD UNIQUE KEY `anggotas_user_id_unique` (`user_id`);

ALTER TABLE `bukus`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `bukus_kode_unique` (`kode`);

ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

ALTER TABLE `peminjamans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `peminjamans_anggota_id_foreign` (`anggota_id`),
  ADD KEY `peminjamans_buku_id_foreign` (`buku_id`),
  ADD KEY `peminjamans_petugas_id_foreign` (`petugas_id`),
  ADD KEY `peminjamans_status_index` (`status`);

ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_role_index` (`role`);

--
-- AUTO_INCREMENT for dumped tables
--

ALTER TABLE `anggotas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

ALTER TABLE `bukus`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

ALTER TABLE `peminjamans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

ALTER TABLE `anggotas`
  ADD CONSTRAINT `anggotas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

ALTER TABLE `peminjamans`
  ADD CONSTRAINT `peminjamans_anggota_id_foreign` FOREIGN KEY (`anggota_id`) REFERENCES `anggotas` (`id`),
  ADD CONSTRAINT `peminjamans_buku_id_foreign` FOREIGN KEY (`buku_id`) REFERENCES `bukus` (`id`),
  ADD CONSTRAINT `peminjamans_petugas_id_foreign` FOREIGN KEY (`petugas_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
