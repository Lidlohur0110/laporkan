-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 09, 2025 at 03:30 PM
-- Server version: 8.0.30
-- PHP Version: 8.3.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `laporkan`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `kode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_kategori` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `kode`, `jenis_kategori`, `created_at`, `updated_at`) VALUES
(1, 'L01', 'PPM', '2025-04-12 23:11:48', '2025-05-02 14:02:45'),
(2, 'L02', 'RENVAL', '2025-04-12 23:12:02', '2025-04-12 23:12:02'),
(3, 'L03', 'UMPEG', '2025-04-12 23:12:23', '2025-04-12 23:12:23'),
(10, 'L04', 'PEMTRANTIB', '2025-04-20 12:29:02', '2025-04-24 14:33:16'),
(28, 'L05', 'Perbaikan Jembatan', '2025-05-06 15:43:38', '2025-05-06 15:43:38');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` bigint UNSIGNED NOT NULL,
  `complaint_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `admin_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `attachment` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `complaint_id`, `user_id`, `admin_name`, `comment`, `status`, `attachment`, `created_at`, `updated_at`) VALUES
(1, 12, 2, NULL, 'jalan sudah diperbaiki dan sudah bisa di lalui', NULL, 'attachments/z23uOnUdMEeDV9FKI8aGuQx5z00kA5k1dSKUMRtb.png', '2025-04-17 23:15:08', '2025-04-17 23:15:08'),
(2, 12, 2, NULL, 'jalan sudah diperbaiki dan sudah bisa di lalui', NULL, 'attachments/ZvuJ4WBpMsFXedaDBBRPpjmJg76N3hFi61jzgLH1.png', '2025-04-17 23:18:36', '2025-04-17 23:18:36'),
(3, 12, 2, NULL, 'jalan sudah diperbaiki dan sudah bisa di lalui', NULL, 'attachments/93PtYttYXrgTv069TNLv98jFqDDlRwUwmj3C123I.png', '2025-04-17 23:18:37', '2025-04-17 23:18:37'),
(4, 12, 2, NULL, 'jalan sudah diperbaiki dan sudah bisa di lalui', NULL, 'attachments/X7b2AXCwuSeZahNE9vF6bD4Fn0RAIRevRQLuk8sR.png', '2025-04-17 23:18:38', '2025-04-17 23:18:38'),
(5, 13, 2, NULL, 'maaf pengaduan anda di tolak karena bukti tidak sesuai', NULL, 'attachments/WIooLrWacTV4FVb8Uham8p5TpknLK3wiDTo1MhRE.pdf', '2025-04-18 00:27:20', '2025-04-18 00:27:20'),
(9, 13, 3, NULL, 'oke kami terima', NULL, 'attachments/mxRw6AzBnIBatMu7zYBcEzy8wirWQwdC5vMZvfEo.xlsx', '2025-04-18 07:53:43', '2025-04-18 07:53:43'),
(10, 13, 3, NULL, 'baik', NULL, 'attachments/lFFU382zNQYD5ut2PyHKCUlGYF9WFjH2CMN4TTlX.pdf', '2025-04-18 08:01:43', '2025-04-18 08:01:43'),
(11, 13, 2, NULL, 'oke sip', NULL, 'attachments/djoBdSRO1KuPUlUs4GjYWTkXN92ZjNINRsIyRu7a.jpg', '2025-04-19 14:09:08', '2025-04-19 14:09:08'),
(12, 13, 2, NULL, 'ditolak', NULL, 'attachments/7RovyX5z5HC2CIKyBsQAdUgXV2OVnVn5pL8IPyDc.jpg', '2025-04-19 14:22:11', '2025-04-19 14:22:11'),
(13, 13, 2, NULL, 'selesai', NULL, 'attachments/wKTG4fZh3jpCNaYo0MeGB6mwbNZbL7DKdl40f1bL.jpg', '2025-04-19 14:22:47', '2025-04-19 14:22:47'),
(14, 13, 2, NULL, 'ppppp', NULL, NULL, '2025-04-19 14:36:42', '2025-04-19 14:36:42'),
(15, 13, 2, NULL, 'Laporan anda sudah di terima dan akan segera ditindak lanjuti', NULL, NULL, '2025-04-19 14:41:56', '2025-04-19 14:41:56'),
(16, 17, 2, 'Admin Kecamatan', 'sip', NULL, 'attachments/Wsxwv0NfkNmk2P6MILbGsnuClOeg4dkYxuAIjHcw.png', '2025-04-20 16:20:28', '2025-04-20 16:20:28'),
(17, 16, 2, 'Admin Kecamatan', 'tertangani', NULL, NULL, '2025-04-20 16:31:06', '2025-04-20 16:31:06'),
(18, 11, 2, 'Admin Kecamatan', 'iya', NULL, NULL, '2025-04-21 02:55:45', '2025-04-21 02:55:45'),
(19, 14, 2, 'Admin Kecamatan', 'iya', NULL, NULL, '2025-04-21 03:04:07', '2025-04-21 03:04:07'),
(20, 3, 2, 'Admin Kecamatan', 'pop', NULL, NULL, '2025-04-21 03:17:38', '2025-04-21 03:17:38'),
(21, 9, 2, 'Admin Kecamatan', 'oke', NULL, NULL, '2025-04-21 03:36:01', '2025-04-21 03:36:01'),
(22, 18, 2, 'Admin Kecamatan', 'ditolak tidak sesuai', NULL, 'attachments/hYk6JkTs6KnV84yOcUEFjh1mNhzhs6YIZZgF2FAS.jpg', '2025-04-21 04:48:10', '2025-04-21 04:48:10'),
(23, 13, 2, 'Admin Kecamatan', 'lurah segera ditindak lanjuti', NULL, 'attachments/1F00onwrGNKsYkJx9gRPvHKuovkQZmmB2eHG1lWF.jpg', '2025-04-21 04:58:14', '2025-04-21 04:58:14'),
(24, 13, 2, 'Admin Kecamatan', 'lurah kami amankan', NULL, 'attachments/DhgNBlmNtoduaCZycvLhoryYvAZr2XhjYm3DfNaI.png', '2025-04-21 05:00:16', '2025-04-21 05:00:16'),
(25, 12, 2, 'Admin Kecamatan', 'lurang segera kami tangani', NULL, NULL, '2025-04-21 13:15:27', '2025-04-21 13:15:27'),
(26, 12, 2, 'Admin Kecamatan', 'oke sudah kami tangani', NULL, NULL, '2025-04-21 13:19:53', '2025-04-21 13:19:53'),
(27, 19, 2, 'Admin Kecamatan', 'oke kami akan beli', NULL, 'attachments/rcoAf3n3nQ5jdEwqVsfXPnwGELmTvNQIIWdiK099.jpg', '2025-04-22 13:00:03', '2025-04-22 13:00:03'),
(28, 19, 2, 'Admin Kecamatan', 'sip sudah tertangani', NULL, NULL, '2025-04-23 11:23:56', '2025-04-23 11:23:56'),
(29, 17, 2, 'Admin Kecamatan', 'ditolak', NULL, 'attachments/owsmiUbuuLfm6wW6PFzhRtKfvSE8t4H6xBFvtKJ9.jpg', '2025-04-25 08:18:51', '2025-04-25 08:18:51'),
(30, 12, 2, 'Admin Kecamatan', 'selesai tertangani', NULL, NULL, '2025-04-25 08:19:58', '2025-04-25 08:19:58'),
(31, 13, 2, 'Admin Kecamatan', 'oke sudah kami lakukan', NULL, 'attachments/AfVOIbRsLX8gIWAkQJsyACNQnGNOxZ7cPK6b6nku.png', '2025-05-03 14:31:11', '2025-05-03 14:31:11'),
(32, 1, 2, 'Admin Kecamatan', 'sadadad', NULL, NULL, '2025-05-03 14:32:06', '2025-05-03 14:32:06'),
(33, 9, 2, 'Admin Kecamatan', 'woke', NULL, NULL, '2025-05-03 14:34:49', '2025-05-03 14:34:49'),
(34, 20, 2, 'Admin Kecamatan', 'baik akan segera kami tindk lanjut i', NULL, 'attachments/ZZ6X8q1XobSqwhmv1imazJxVxI0ZuQ1mdFkifTTe.jpg', '2025-05-03 15:10:45', '2025-05-03 15:10:45'),
(35, 21, 2, 'Admin Kecamatan', 'oek oke oke', NULL, 'attachments/ihfqbD2h2dmQjpgQiD20jU6OT4Ct5A0NAr7R5E2K.docx', '2025-05-04 04:54:35', '2025-05-04 04:54:35'),
(36, 30, 2, 'Admin Kecamatan', 'faficon', 'proses', 'attachments/xiuT1ZjaOt0TdNMR6ZFpqTi9bQha5a21cmEtcQHJ.jpg', '2025-05-06 15:28:14', '2025-05-06 15:28:14'),
(37, 32, 2, 'Admin Kecamatan', 'kami bantu', 'proses', NULL, '2025-05-06 15:45:17', '2025-05-06 15:45:17'),
(38, 35, 2, 'Admin Kecamatan', 'Akan segera kami tangani', 'proses', 'attachments/Vhx2jtVxZYWNP9LtB6yNXipU8YXbiOIEMwcTsJvS.pdf', '2025-05-06 23:54:31', '2025-05-06 23:54:31'),
(39, 36, 2, 'Admin Kecamatan', 'sudah diadakan koordinasi masuk usulan tahun 2026', 'proses', 'attachments/YC5wiKwgafwjua6tLf5rDE1k8vkCxeVCH4NafUTY.docx', '2025-05-07 06:17:32', '2025-05-07 06:17:32');

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `id` bigint UNSIGNED NOT NULL,
  `kode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_aduan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alamat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jenis_aduan` enum('public','privat') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `status` enum('terkirim','proses','ditolak','selesai') COLLATE utf8mb4_unicode_ci DEFAULT 'terkirim',
  `bukti` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_hp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_sesuai_ktp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `complaints`
--

INSERT INTO `complaints` (`id`, `kode`, `nama_aduan`, `alamat`, `jenis_aduan`, `category_id`, `status`, `bukti`, `no_hp`, `nama_sesuai_ktp`, `email`, `created_at`, `updated_at`) VALUES
(1, 'AD-Z9URWXWN', 'Jalan di kelurahan abc mengalami kerusakan yang menyebabkan sulit dilewati', 'kelurahan abc, kecamatan ab', 'public', 2, 'proses', 'aduan_bukti/AD-Z9URWXWN.jpg', '089877556689', 'ahmad musadeng', 'ahmadmusadeng@gmail.com', '2025-04-12 23:14:50', '2025-04-13 00:37:05'),
(2, 'AD-COOBBZKQ', 'jalan berlubang dan membuat pengendara montor keslutian melewati jalan dan bisa mengakibatkan kecelakaan', 'kelurahan puyuh', 'public', 1, 'selesai', 'aduan_bukti/AD-COOBBZKQ.jpg', '087712992188', 'dodi', 'dodi@gmail.com', '2025-04-13 07:28:46', '2025-04-13 08:45:42'),
(3, 'AD-XGYSIZ0Y', 'kabel malang melintang dijalan dan mengakibatkan pengendara kesulitan melewati jalan bahkan dapat menimbulkan ancaman bahaya utuk pengendara yang lewat', 'kelurahan burung', 'public', 3, 'proses', 'aduan_bukti/AD-XGYSIZ0Y.jpeg', '089877556667', 'ahmad', 'ahmad@gmail.com', '2025-04-13 07:30:51', '2025-04-21 03:17:38'),
(4, 'AD-GU7823OE', 'banyak genangan air disekitar jalan', 'keurahan api', 'privat', 1, 'terkirim', 'aduan_bukti/AD-GU7823OE.jpg', '089877556670', 'agus', 'agus@gmail.com', '2025-04-13 07:31:56', '2025-04-13 07:31:56'),
(6, 'AD-YMGSS2Z6', 'jalan di kelurahan gepuk menjadi rusak dan sulit dilewati', 'kelurahan gepuk', 'public', 1, 'terkirim', 'aduan_bukti/AD-YMGSS2Z6.jpg', '089944567808', 'kokip', 'kokip@gmail.com', '2025-04-13 08:33:08', '2025-04-13 08:33:08'),
(7, 'AD-KHUYMRLS', 'jalan rusak pemerintah tidur', 'kelurahan rapi', 'public', 2, 'ditolak', 'aduan_bukti/AD-KHUYMRLS.jpg', '089877556689', 'dino', 'dino@gmail.com', '2025-04-13 08:35:15', '2025-04-13 08:46:08'),
(9, 'AD-33DLHN6E', 'Jalan rusak lubang menganga, Katanya anggaran sudah cair.\r\nJanji manis saat kampanye saja, Giliran kerja malah mengabur.', 'kelurahan baru', 'public', 1, 'proses', 'aduan_bukti/AD-33DLHN6E.jpg', '089877556667', 'dinasaurus', 'dinasaurus@gmail.com', '2025-04-13 08:39:14', '2025-04-21 03:36:01'),
(11, 'AD-6L8PFWTV', 'lurah menikah lagi, desa tidak diurus', 'kelurahan yupi', 'public', 1, 'proses', 'aduan_bukti/AD-6L8PFWTV.png', '089877556676', 'pino', 'pino@gmail.com', '2025-04-13 08:43:39', '2025-04-21 02:55:45'),
(12, 'AD-Z2XP7PF7', 'lurah goblok, anjing tolol', 'kelurahan abg', 'public', 1, 'selesai', 'aduan_bukti/AD-Z2XP7PF7.jpeg', '089877556689', 'slametun', 'slametun@gmail.com', '2025-04-13 22:00:05', '2025-04-25 08:19:58'),
(13, 'AD-NTQCQPB0', 'lurah tai ngentot gak guna, jalan rusak tidak diperbaiki', 'kelurahan agun', 'public', 1, 'selesai', 'aduan_bukti/AD-NTQCQPB0.jpg', '087712992188', 'ahmad', 'ahmad18@gmail.com', '2025-04-15 04:46:40', '2025-05-03 14:31:10'),
(14, 'AD-7ZESLW0N', 'ppppppppppppppppppppppppppppp', 'kelurahan pppppppp', 'public', 3, 'proses', 'aduan_bukti/AD-7ZESLW0N.jpeg', '089877556670', 'condet', 'condet@gmail.com', '2025-04-19 14:57:40', '2025-04-21 03:04:07'),
(15, 'AD-OWOYYK1J', 'khjghjfghdfdsvcxvbcsvz', 'kluoihhg', 'public', 1, 'terkirim', 'aduan_bukti/AD-OWOYYK1J.jpeg', '087712992188', 'kokipu', 'kokipu@gmail.com', '2025-04-19 15:17:14', '2025-04-19 15:17:14'),
(16, 'AD-M7NZTZNA', 'kopi luwaku', 'kabupaten luwaku', 'public', 3, 'proses', 'aduan_bukti/AD-M7NZTZNA.jpg', '089877556667', 'indo', 'indo@gmail.com', '2025-04-20 15:30:51', '2025-04-20 16:31:06'),
(17, 'AD-XKHLSYYF', 'tetap semangat', 'kelurahan semangat', 'public', 1, 'ditolak', 'aduan_bukti/AD-XKHLSYYF.jpg', '087712992188', 'luwak', 'lawak@gmail.com', '2025-04-20 15:39:51', '2025-04-25 08:18:50'),
(18, 'AD-9TPBMAMF', 'dahan pohong membahayakan jalan', 'kelrahan aku', 'public', 10, 'ditolak', 'aduan_bukti/AD-9TPBMAMF.png', '087712992188', 'agustin', 'agustin@gmail.com', '2025-04-21 04:27:57', '2025-04-21 04:48:09'),
(19, 'AD-9DH4RURI', 'robotku kurang laku', 'kelurahan robotka', 'public', 1, 'selesai', 'aduan_bukti/AD-9DH4RURI.jpg', '089877556689', 'radioku', 'radio@gmail.com', '2025-04-22 12:58:45', '2025-04-23 11:23:56'),
(20, 'AD-275QVKBT', 'Jalannya mulus banget', 'Kelurahan pupus harapan', 'public', 1, 'proses', 'aduan_bukti/AD-275QVKBT.png', '087712992199', 'Toti', 'toti@gmail.com', '2025-04-29 15:06:51', '2025-05-03 15:10:45'),
(21, 'AD-0PMVLPK0', 'oke oke oke', 'kelurahan oke', 'public', 1, 'proses', 'aduan_bukti/AD-0PMVLPK0.pdf', '089877556667', 'adasdasdad', 'ahmad18@gmail.com', '2025-05-03 15:13:34', '2025-05-04 04:54:35'),
(22, 'AD-IUCI4ZB2', 'dhslafhsjslakfhlsafh', 'dfd;lkgj;adgkdj;agdj;', 'public', 1, 'terkirim', 'aduan_bukti/AD-IUCI4ZB2.jpeg', '089877556689', 'dodikan', 'dodikan@gmail.com', '2025-05-04 08:32:04', '2025-05-04 08:32:04'),
(23, 'AD-J8WKZD24', 'gkgdj;gl;dhg;adhgalkdg', 'dsflsdglkasdjbglsabgagbgb', 'public', 3, 'terkirim', 'aduan_bukti/AD-J8WKZD24.jpg', '087712992188', 'warundo', 'warundo@gmail.com', '2025-05-04 08:53:55', '2025-05-04 08:53:55'),
(24, 'AD-IMC0AOEW', 'dsajfskjflsfjsjlflASJF', 'FSSJKFS;FJ;SKFJASLKDFJLASFJAKSL', 'public', 3, 'terkirim', 'aduan_bukti/AD-IMC0AOEW.jpg', '089877556667', 'waliluyo', 'waliluyo@gmail.com', '2025-05-04 09:01:51', '2025-05-04 09:01:51'),
(25, 'AD-MXM52NHD', 'ddhasHDhdhdhdashdhHD', 'ADADNAKDASKHKAhkk', 'privat', 2, 'terkirim', 'aduan_bukti/AD-MXM52NHD.jpeg', '089877556689', 'ahmad', 'kokip@gmail.com', '2025-05-04 14:25:14', '2025-05-04 14:25:14'),
(26, 'AD-GAIBJLBW', 'sakdljaslfhkASFGaks', 'sfkjaSFKLagsfkGAFG', 'public', 2, 'terkirim', 'aduan_bukti/AD-GAIBJLBW.rar', '089877556677', 'slamet', 'kokip@gmail.com', '2025-05-05 14:16:42', '2025-05-05 14:16:42'),
(27, 'AD-NWYANHLQ', 'SDFSDGASDG', 'SDGAAGSDGASDG', 'public', 1, 'terkirim', 'aduan_bukti/AD-NWYANHLQ.pdf', '087712992188', 'ahmad musadeng', 'kokip@gmail.com', '2025-05-05 14:22:30', '2025-05-05 14:22:30'),
(28, 'AD-FRFTW0QJ', 'dsgdagadgg', 'dgshesrhdfjfj', 'public', 1, 'terkirim', 'aduan_bukti/AD-FRFTW0QJ.docx', '089877556670', 'slamet', 'camat@gmail.com', '2025-05-05 15:29:49', '2025-05-05 15:29:49'),
(29, 'AD-5YCM2IIC', 'fdhdfhdzfhdfhdfs', 'dfhafhjfgjdgjgjgd', 'public', 10, 'terkirim', 'aduan_bukti/AD-5YCM2IIC.txt', '089877556667', 'ahmad musadeng', 'kokip@gmail.com', '2025-05-05 15:31:44', '2025-05-05 15:31:44'),
(30, 'AD-F7N0AECH', 'sdgsdhfdjsfj', 'dfhsjrstujtyjdy', 'public', 10, 'proses', 'aduan_bukti/AD-F7N0AECH.xlsx', '087712992188', 'dfhdsfjhsjfd', 'ahmad18@gmail.com', '2025-05-05 15:32:44', '2025-05-06 15:18:20'),
(31, 'AD-LYZ8GI8B', 'sfsfasfgad', 'sadgadgdg', 'public', 1, 'terkirim', 'aduan_bukti/AD-LYZ8GI8B.pdf', '089877556667', 'agus', 'ppm@gmail.com', '2025-05-05 15:55:01', '2025-05-05 15:55:01'),
(32, 'AD-IUNVGJCQ', 'wfFsdgdsdflhasdgasdg', 'sf220473-73-685-3196513563', 'public', 3, 'proses', 'aduan_bukti/AD-IUNVGJCQ.xlsx', '089877556667', 'agus', 'camat@gmail.com', '2025-05-05 15:57:11', '2025-05-06 15:45:16'),
(34, 'AD-H0XT0LWV', 'Kelurahan maneh, mengalami penurunan kinerja', 'Kelurahan maneh', 'privat', 10, 'ditolak', 'aduan_bukti/AD-H0XT0LWV.doc', '087712992199', 'Toto', 'toto@gmail.com', '2025-05-06 10:17:45', '2025-05-06 15:14:47'),
(35, 'AD-NOTMCY4X', 'Depan masjid nur ada lubang yang mengganggu aktivitas pengendara motor', 'Kelurahan opi gang rowa', 'public', 10, 'proses', 'aduan_bukti/AD-NOTMCY4X.doc', '08771299219', 'Rosalin', 'rosalin@gmail.com', '2025-05-06 23:49:23', '2025-05-06 23:54:30'),
(36, 'AD-DDRSBXSD', 'kerusakan jalan', 'hostcokroaminoto', 'public', 1, 'proses', 'aduan_bukti/AD-DDRSBXSD.jpg', '087712992188', 'slamet', 'kokip@gmail.com', '2025-05-07 06:10:45', '2025-05-07 06:17:31');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `katakasar`
--

CREATE TABLE `katakasar` (
  `id` bigint UNSIGNED NOT NULL,
  `word` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `katakasar`
--

INSERT INTO `katakasar` (`id`, `word`, `created_at`, `updated_at`) VALUES
(2, 'bodoh', '2025-04-13 21:02:53', '2025-04-13 21:02:53'),
(3, 'anjing', '2025-04-13 21:02:53', '2025-04-13 21:02:53'),
(4, 'goblok', '2025-04-13 21:02:53', '2025-04-13 21:02:53'),
(5, 'tolol', '2025-04-13 21:02:53', '2025-04-13 21:02:53'),
(6, 'bangsat', '2025-04-13 21:02:53', '2025-04-13 21:02:53'),
(7, 'ngentot', '2025-04-13 21:22:14', '2025-04-13 21:22:14'),
(8, 'asu', '2025-04-15 01:25:40', '2025-04-15 01:25:40'),
(10, 'picek', '2025-04-15 01:38:05', '2025-04-15 01:38:05'),
(12, 'celeng', '2025-04-15 01:40:07', '2025-04-15 01:40:07'),
(13, 'tempe', '2025-04-15 01:40:07', '2025-04-15 01:40:07'),
(14, 'kontol', '2025-04-15 01:40:07', '2025-04-15 01:40:07'),
(15, 'babi', '2025-04-15 01:40:07', '2025-04-15 01:40:07'),
(16, 'memek', '2025-04-15 01:40:07', '2025-04-15 01:40:07'),
(17, 'mmk', '2025-04-15 01:40:07', '2025-04-15 01:40:07'),
(18, 'kire', '2025-04-15 01:40:07', '2025-04-15 01:40:07'),
(19, 'kirek', '2025-04-15 01:40:07', '2025-04-15 01:40:07'),
(20, 'tai', '2025-04-15 01:40:07', '2025-04-15 01:40:07'),
(21, 'jingkontot', '2025-04-15 01:41:27', '2025-04-15 01:41:27'),
(22, 'Run', '2025-05-06 14:05:47', '2025-05-06 14:05:47');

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
(3, '2024_11_14_074541_create_categories_table', 1),
(4, '2024_11_14_074638_create_complaints_table', 1),
(5, '2025_03_25_063115_create_jobs_table', 1),
(6, '2025_03_25_072008_create_failed_jobs_table', 1),
(7, '2025_04_03_031227_create_katakasar_table', 2),
(8, '2025_04_09_075708_create_kata_kasars_table', 2),
(9, '2025_04_15_133338_create_comments_table', 3),
(10, '2025_04_17_050018_add_status_to_comments_table', 4),
(11, '2025_04_17_050701_add_admin_name_to_comments_table', 5),
(13, '2025_04_29_223448_create_permission_tables', 7),
(15, '2025_04_19_205951_add_status_to_comments_table', 8);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'view dashboard', 'web', '2025-04-29 15:40:14', '2025-04-29 15:40:14'),
(2, 'view pengaduan', 'web', '2025-04-29 15:40:14', '2025-04-29 15:40:14'),
(3, 'manage pengaduan', 'web', '2025-04-29 15:40:14', '2025-04-29 15:40:14'),
(4, 'view kategori', 'web', '2025-04-29 15:40:14', '2025-04-29 15:40:14'),
(5, 'manage kategori', 'web', '2025-04-29 15:40:14', '2025-04-29 15:40:14'),
(6, 'view users', 'web', '2025-04-29 15:40:14', '2025-04-29 15:40:14'),
(7, 'manage users', 'web', '2025-04-29 15:40:14', '2025-04-29 15:40:14');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'superadmin', 'web', '2025-04-29 15:40:14', '2025-04-29 15:40:14'),
(2, 'admin', 'web', '2025-04-29 15:40:14', '2025-04-29 15:40:14'),
(3, 'support', 'web', '2025-04-29 15:40:14', '2025-04-29 15:40:14'),
(4, 'user', 'web', '2025-04-29 15:40:14', '2025-04-29 15:40:14');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(6, 1),
(7, 1),
(1, 2),
(2, 2),
(3, 2),
(1, 3),
(2, 3),
(4, 3);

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
('10zyjzBxKAsJ1V8hHEkQ8imbn5oJesIK23Pok6uM', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36', 'YTo3OntzOjY6Il90b2tlbiI7czo0MDoiNGFwZEdmYkI3VDMzZ2FwZ1EzOE00UjZPQVUwc0V1SWZ2ZkFSMUlzOCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjU6Im5vX2hwIjtzOjEyOiIwODk4Nzc1NTY2NzciO3M6MTU6Im5hbWFfc2VzdWFpX2t0cCI7czo0OiJhZ3VzIjtzOjU6ImVtYWlsIjtzOjE2OiJzZWtjYW1AZ21haWwuY29tIjtzOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO30=', 1746763967),
('Gi3gMpYS1diTqplpVlJ1m62dgfPSIThfskct4ap8', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiM3VQUGhGc25qek1vM29zS3k1ZFNLaWlRVTQ3c294dHN1T1ExUWdoVyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wZW5nYWR1YW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1746633496),
('mxoOWCExe35BI8i4HQXyB4jvuY5OcdVAFE0YxK3t', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoieTM3ZTZtemc0bGV2TjVIclNJRDQ0bUFvWDRLQXVaU0NCY3I2UklRaCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC90YWJlbF91c2VyIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6Mjt9', 1746804371),
('NM6rYo6yr8n1KI9NqtANjX3DpHq4o6CZltFlM5yk', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoicnMwSzFmMnNkeU9IUHdCeWE3bHdRcEcydHI4RUkzT0FIWXJVVGdUUiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjI7fQ==', 1746599440),
('oZB1rk3xj9XbS1gQpuH9bdV38RApd2yjSsnum61J', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiQ0trOXRzN2t4M1A2bDc2Yk52U3pES2J1V1dWbXJaaVd3VEpUaFR5TSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO30=', 1746771703),
('XlIWibOICKjtxQsFjwUtfc2pDRf8NFgtpj4cjOYL', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiR1loRUw0Wml4UG5wZGpnYW1ON2UzeGxsQUlTbmZ2VWtCaUNpN0d3OCI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czozMToiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2Rhc2hib2FyZCI7fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjM0OiJodHRwOi8vMTI3LjAuMC4xOjgwMDAvdmVyaWZ5LWVtYWlsIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1746787476),
('Yt5N4YRRaunqzDQd1obzk6OGyDI3In9kOXjlaRcc', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Safari/537.36', 'YTo3OntzOjY6Il90b2tlbiI7czo0MDoiUjFCSnk4akhjMkxMbXRBNXcyZlAxNk9sMWlRempPcWpMQlBWaWp0cSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NToibm9faHAiO3M6MTI6IjA4NzcxMjk5MjE4OCI7czoxNToibmFtYV9zZXN1YWlfa3RwIjtzOjU6ImFobWFkIjtzOjU6ImVtYWlsIjtzOjE1OiJjYW1hdEBnbWFpbC5jb20iO3M6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjI7fQ==', 1746694486);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('superadmin','user','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(2, 'Admin Kecamatan', 'adminkecamatan@gmail.com', '2025-04-12 23:11:01', '$2y$12$IE8srNyoqTKXsA0u/MeL4usnOBDyRXG9KmXMXwGLprDLBuRiK4Kr6', 'superadmin', NULL, '2025-04-12 23:10:19', '2025-04-12 23:11:25'),
(3, 'ADMIN PEMTRANTIB', 'pemtrantib@gmail.com', '2025-04-18 07:51:37', '$2y$12$ncurA1tHt.gnIdZswQeFKuMqbBN8P7A/R7EtWLiQcvCkihw5JZnoW', 'admin', NULL, '2025-04-18 00:30:38', '2025-05-03 12:39:31'),
(22, 'SEKCAM', 'sekcam@gmail.com', NULL, '$2y$12$LalRhKQE.TXbal/bgT4IJuD84LLpdJDyi5xkbGUxXKXMXzH2H9qoG', 'user', NULL, '2025-05-03 14:14:23', '2025-05-09 15:26:10'),
(24, 'PPM', 'ppm@gmail.com', NULL, '$2y$12$aSpfUum.qZ.48XqTyDQ0cuHkVwX/VQIBFbUWOz/3Ch9Xy1b41p1ry', 'admin', NULL, '2025-05-06 15:47:42', '2025-05-06 15:47:42');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_kode_unique` (`kode`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `comments_complaint_id_foreign` (`complaint_id`),
  ADD KEY `comments_user_id_foreign` (`user_id`);

--
-- Indexes for table `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `complaints_kode_unique` (`kode`),
  ADD KEY `complaints_category_id_foreign` (`category_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `katakasar`
--
ALTER TABLE `katakasar`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `katakasar_word_unique` (`word`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `complaints`
--
ALTER TABLE `complaints`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `katakasar`
--
ALTER TABLE `katakasar`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_complaint_id_foreign` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `complaints`
--
ALTER TABLE `complaints`
  ADD CONSTRAINT `complaints_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
