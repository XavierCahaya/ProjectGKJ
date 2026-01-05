-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 06, 2025 at 03:20 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.1.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `projectgkj`
--

-- --------------------------------------------------------

--
-- Table structure for table `data_inventaris`
--

CREATE TABLE `data_inventaris` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_barang` varchar(255) NOT NULL,
  `nomor_barang` int(11) DEFAULT NULL,
  `kepemilikan` varchar(255) NOT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `data_jemaat`
--

CREATE TABLE `data_jemaat` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_kepala_keluarga` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `warga_blok` varchar(255) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `ayah` varchar(255) DEFAULT NULL,
  `ibu` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL,
  `suami` varchar(255) DEFAULT NULL,
  `istri` varchar(255) DEFAULT NULL,
  `jenis_kelamin` varchar(255) NOT NULL,
  `tanggal_baptis_anak` date DEFAULT NULL,
  `tanggal_baptis_sidi` date DEFAULT NULL,
  `tanggal_baptis_dewasa` date DEFAULT NULL,
  `tempat_baptis_anak` varchar(255) DEFAULT NULL,
  `tempat_baptis_sidi` varchar(255) DEFAULT NULL,
  `tempat_baptis_dewasa` varchar(255) DEFAULT NULL,
  `anak_dibaptis_oleh` varchar(255) DEFAULT NULL,
  `sidi_dibaptis_oleh` varchar(255) DEFAULT NULL,
  `dewasa_dibaptis_oleh` varchar(255) DEFAULT NULL,
  `tanggal_pemberkatan_nikah` date DEFAULT NULL,
  `tempat_pemberkatan_nikah` varchar(255) DEFAULT NULL,
  `pemberkatan_oleh` varchar(255) DEFAULT NULL,
  `dari` varchar(255) DEFAULT NULL,
  `ke` varchar(255) DEFAULT NULL,
  `status_hidup` varchar(255) NOT NULL,
  `nomor` varchar(255) DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `data_jemaat`
--

INSERT INTO `data_jemaat` (`id`, `nama_kepala_keluarga`, `nama`, `tanggal_lahir`, `warga_blok`, `alamat`, `ayah`, `ibu`, `status`, `suami`, `istri`, `jenis_kelamin`, `tanggal_baptis_anak`, `tanggal_baptis_sidi`, `tanggal_baptis_dewasa`, `tempat_baptis_anak`, `tempat_baptis_sidi`, `tempat_baptis_dewasa`, `anak_dibaptis_oleh`, `sidi_dibaptis_oleh`, `dewasa_dibaptis_oleh`, `tanggal_pemberkatan_nikah`, `tempat_pemberkatan_nikah`, `pemberkatan_oleh`, `dari`, `ke`, `status_hidup`, `nomor`, `keterangan`, `created_at`, `updated_at`) VALUES
(3, 'Eko', 'Rana', '2025-08-04', 'C', 'tesss', NULL, NULL, 'Belum Kawin', NULL, NULL, 'Laki-laki', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Hidup', '-', NULL, '2025-08-04 13:49:45', '2025-08-04 13:56:21');

-- --------------------------------------------------------

--
-- Table structure for table `data_kematian`
--

CREATE TABLE `data_kematian` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `jemaat_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal_meninggal` date NOT NULL,
  `alasan_kematian` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `evaluasi`
--

CREATE TABLE `evaluasi` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` text NOT NULL,
  `isi_evaluasi` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `evaluasi`
--

INSERT INTO `evaluasi` (`id`, `nama`, `isi_evaluasi`, `created_at`, `updated_at`) VALUES
(1, 'Tes', 'Tes isi evaluasi', '2025-08-05 13:54:58', '2025-08-05 13:54:58');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kunjungan`
--

CREATE TABLE `kunjungan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` text NOT NULL,
  `nomor` text NOT NULL,
  `blok` text NOT NULL,
  `alamat` text NOT NULL,
  `tanggal_kunjungan` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kunjungan`
--

INSERT INTO `kunjungan` (`id`, `nama`, `nomor`, `blok`, `alamat`, `tanggal_kunjungan`, `created_at`, `updated_at`) VALUES
(1, 'Tes', '1234', 'C', 'Jl. Tes', '2025-08-05', '2025-08-05 13:55:27', '2025-08-05 13:55:27');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_04_07_093911_create_data_jemaat_table', 1),
(6, '2025_04_07_114004_create_data_inventaris_table', 1),
(7, '2025_04_09_121944_create_evaluasi_table', 1),
(8, '2025_04_10_080910_create_kunjungan_table', 1),
(9, '2025_04_14_113232_table_warta_kegiatan', 1),
(10, '2025_04_14_113250_table_warta_terkini', 1),
(11, '2025_08_04_114751_create_data_kematian_table', 1);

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
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `warta_kegiatan`
--

CREATE TABLE `warta_kegiatan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_kegiatan` text NOT NULL,
  `blok` text NOT NULL,
  `tempat` text NOT NULL,
  `alamat` text NOT NULL,
  `tanggal` date NOT NULL,
  `jam` time NOT NULL,
  `keterangan` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `warta_kegiatan`
--

INSERT INTO `warta_kegiatan` (`id`, `nama_kegiatan`, `blok`, `tempat`, `alamat`, `tanggal`, `jam`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 'tes kegiatan', 'Semua Blok', 'tes', 'Jl. Tes', '2025-08-05', '07:00:00', 'tes', '2025-08-05 14:09:15', '2025-08-05 14:09:15');

-- --------------------------------------------------------

--
-- Table structure for table `warta_terkini`
--

CREATE TABLE `warta_terkini` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_terkini` text NOT NULL,
  `nama` text NOT NULL,
  `blok` text NOT NULL,
  `tempat` text NOT NULL,
  `alamat` text NOT NULL,
  `tanggal` date NOT NULL,
  `jam` time NOT NULL,
  `keterangan` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `warta_terkini`
--

INSERT INTO `warta_terkini` (`id`, `nama_terkini`, `nama`, `blok`, `tempat`, `alamat`, `tanggal`, `jam`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 'tes info terkini', 'tes', 'Semua Blok', 'tes', 'Jl. Tes', '2025-08-05', '07:00:00', 'tes', '2025-08-05 14:09:49', '2025-08-05 14:09:49');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `data_inventaris`
--
ALTER TABLE `data_inventaris`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `data_jemaat`
--
ALTER TABLE `data_jemaat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `data_kematian`
--
ALTER TABLE `data_kematian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `data_kematian_jemaat_id_foreign` (`jemaat_id`);

--
-- Indexes for table `evaluasi`
--
ALTER TABLE `evaluasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `kunjungan`
--
ALTER TABLE `kunjungan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `warta_kegiatan`
--
ALTER TABLE `warta_kegiatan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `warta_terkini`
--
ALTER TABLE `warta_terkini`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `data_inventaris`
--
ALTER TABLE `data_inventaris`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `data_jemaat`
--
ALTER TABLE `data_jemaat`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `data_kematian`
--
ALTER TABLE `data_kematian`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `evaluasi`
--
ALTER TABLE `evaluasi`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kunjungan`
--
ALTER TABLE `kunjungan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `warta_kegiatan`
--
ALTER TABLE `warta_kegiatan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `warta_terkini`
--
ALTER TABLE `warta_terkini`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `data_kematian`
--
ALTER TABLE `data_kematian`
  ADD CONSTRAINT `data_kematian_jemaat_id_foreign` FOREIGN KEY (`jemaat_id`) REFERENCES `data_jemaat` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
