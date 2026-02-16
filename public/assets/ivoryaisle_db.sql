-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 17, 2025 at 12:40 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ivoryaisle_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `venue_id` bigint(20) UNSIGNED NOT NULL,
  `booking_date` date NOT NULL,
  `duration` int(11) NOT NULL,
  `notes` text DEFAULT NULL,
  `total_price` decimal(12,2) NOT NULL,
  `status` enum('pending','waiting_payment','verified','rejected','paid') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `venue_id`, `booking_date`, `duration`, `notes`, `total_price`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 1, '2026-01-13', 0, '', 75000000.00, 'pending', '2025-12-14 08:31:35', '2025-12-14 08:31:35'),
(2, 3, 2, '2026-01-28', 0, '', 45000000.00, 'paid', '2025-12-14 08:31:35', '2025-12-14 08:31:35'),
(3, 4, 3, '2026-02-12', 0, '', 60000000.00, 'pending', '2025-12-14 08:31:35', '2025-12-14 08:31:35'),
(4, 2, 5, '2026-03-14', 0, '', 85000000.00, 'pending', '2025-12-14 08:31:35', '2025-12-14 08:31:35'),
(5, 2, 1, '2025-12-19', 0, 'tes', 75000000.00, 'pending', '2025-12-14 08:32:52', '2025-12-14 08:32:52'),
(6, 2, 1, '2025-12-23', 0, 'tes', 150000000.00, 'pending', '2025-12-14 15:09:29', '2025-12-14 15:09:29'),
(14, 18, 10, '2025-12-29', 4, 'one day', 340000000.00, 'pending', '2025-12-17 00:18:08', '2025-12-17 00:18:08'),
(15, 19, 13, '2025-12-25', 2, 'berhasil', 360000000.00, 'pending', '2025-12-17 00:21:44', '2025-12-17 00:21:44'),
(16, 19, 15, '2025-12-18', 2, 'tes', 400000000.00, 'pending', '2025-12-17 00:30:50', '2025-12-17 00:30:50'),
(17, 20, 14, '2025-12-25', 3, 'wow cool', 360000000.00, 'waiting_payment', '2025-12-17 01:18:29', '2025-12-17 01:28:33'),
(18, 20, 14, '2026-01-09', 9, 'yeay', 1080000000.00, 'waiting_payment', '2025-12-17 01:56:25', '2025-12-17 01:56:49'),
(19, 20, 8, '2025-12-31', 3, 'hii', 285000000.00, 'waiting_payment', '2025-12-17 03:04:49', '2025-12-17 03:05:43'),
(20, 20, 7, '2025-12-30', 3, 'yes', 45000000.00, 'waiting_payment', '2025-12-17 03:15:19', '2025-12-17 03:15:36'),
(21, 22, 14, '2025-12-31', 2, 'I want something new in this place', 240000000.00, 'waiting_payment', '2025-12-17 03:44:04', '2025-12-17 03:44:50'),
(22, 20, 8, '2025-12-31', 2, 'special', 190000000.00, 'pending', '2025-12-17 04:09:07', '2025-12-17 04:26:00'),
(23, 24, 13, '2026-01-07', 2, 'nice place', 360000000.00, 'waiting_payment', '2025-12-17 04:28:30', '2025-12-17 04:29:06');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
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

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_12_14_122502_create_venues_table', 1),
(5, '2025_12_14_122503_create_bookings_table', 1),
(6, '2025_12_14_122505_create_payments_table', 1),
(7, '2025_12_14_151813_add_notes_to_bookings_table', 1),
(8, '2025_12_16_124333_add_duration_to_bookings_table', 2),
(9, '2025_12_17_051533_add_is_active_to_users_table', 3),
(10, '2025_12_17_053610_add_default_value_to_phone_in_users_table', 4),
(11, '2025_12_17_054007_make_phone_nullable_in_users_table', 5),
(12, '2025_12_17_082309_add_missing_columns_to_payments_table', 6),
(13, '2025_12_17_082507_add_waiting_payment_to_bookings_status_enum', 7),
(14, '2025_12_17_082739_add_waiting_payment_to_bookings_status_enum', 7);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `booking_id` bigint(20) UNSIGNED NOT NULL,
  `invoice_number` varchar(255) DEFAULT NULL,
  `payment_method` varchar(255) NOT NULL,
  `payment_date` date DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `proof` varchar(255) DEFAULT NULL,
  `bank_name` varchar(255) DEFAULT NULL,
  `account_name` varchar(255) DEFAULT NULL,
  `account_number` varchar(255) DEFAULT NULL,
  `proof_image` varchar(255) DEFAULT NULL,
  `status` enum('pending','verified','rejected','paid') NOT NULL DEFAULT 'pending',
  `paid_at` timestamp NULL DEFAULT NULL,
  `transaction_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `booking_id`, `invoice_number`, `payment_method`, `payment_date`, `amount`, `proof`, `bank_name`, `account_name`, `account_number`, `proof_image`, `status`, `paid_at`, `transaction_id`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'Bank Transfer', '2025-12-09', 75000000.00, 'bukti-transfer-001.jpg', NULL, NULL, NULL, NULL, 'verified', NULL, NULL, '2025-12-14 08:31:35', '2025-12-14 08:31:35'),
(2, 2, NULL, 'E-wallet', '2025-12-12', 45000000.00, 'bukti-ewallet-002.jpg', NULL, NULL, NULL, NULL, 'verified', NULL, NULL, '2025-12-14 08:31:35', '2025-12-14 08:31:35'),
(3, 3, NULL, 'Bank Transfer', NULL, 30000000.00, NULL, NULL, NULL, NULL, NULL, 'pending', NULL, NULL, '2025-12-14 08:31:35', '2025-12-14 08:31:35'),
(4, 4, NULL, 'Credit Card', '2025-12-04', 85000000.00, 'bukti-cc-003.jpg', NULL, NULL, NULL, NULL, 'rejected', NULL, NULL, '2025-12-14 08:31:35', '2025-12-14 08:31:35'),
(6, 17, 'INV-20251217-15AW3E', 'bank_transfer', '2025-12-17', 360000000.00, 'payment_proofs/2pM1BvZEN9QyK5A2pFvYhYfDdPvfvdkYLCGF8ptY.png', NULL, NULL, NULL, NULL, 'pending', NULL, NULL, '2025-12-17 01:28:33', '2025-12-17 01:28:33'),
(7, 18, 'INV-20251217-AOASVF', 'ewallet', '2025-12-17', 1080000000.00, 'payment_proofs/BmDL76xCTqdkxiGE5VnX4Zi7EX0PYbLez9afsP13.png', NULL, NULL, NULL, NULL, 'pending', NULL, NULL, '2025-12-17 01:56:49', '2025-12-17 01:56:49'),
(8, 19, 'INV-20251217-2OXJD4', 'bank_transfer', '2025-12-17', 285000000.00, 'payment_proofs/dkwePCdXVbxYoppdgSSsXNBQ6UCCegtOxkhqfqY5.png', NULL, NULL, NULL, NULL, 'pending', NULL, NULL, '2025-12-17 03:05:43', '2025-12-17 03:05:43'),
(9, 20, 'INV-20251217-J3J2RR', 'ewallet', '2025-12-17', 45000000.00, 'payment_proofs/L9Hew6z3BERLeIOcRL7qeyknUDzuuwcuOITrFxsS.png', NULL, NULL, NULL, NULL, 'pending', NULL, NULL, '2025-12-17 03:15:36', '2025-12-17 03:15:36'),
(10, 21, 'INV-20251217-3FEMDT', 'bank_transfer', '2025-12-17', 240000000.00, 'payment_proofs/6HN3ejrN6Ud5tuEbKrqIDokLxucgB4ZMNHFGLbXG.jpg', NULL, NULL, NULL, NULL, 'pending', NULL, NULL, '2025-12-17 03:44:50', '2025-12-17 03:44:50'),
(11, 22, 'INV-20251217-1CQX5J', 'bank_transfer', '2025-12-17', 190000000.00, 'payment_proofs/OdlHtNY949yXWdiOKIYbW7orgs4PrvPih0ylDD89.jpg', NULL, NULL, NULL, NULL, 'rejected', NULL, NULL, '2025-12-17 04:13:57', '2025-12-17 04:26:00'),
(12, 23, 'INV-20251217-EL8CIW', 'bank_transfer', '2025-12-17', 360000000.00, 'payment_proofs/hQNVOUd36DwxeOnTXVzSmt1kRsYolioFek5PyekG.jpg', NULL, NULL, NULL, NULL, 'pending', NULL, NULL, '2025-12-17 04:29:06', '2025-12-17 04:29:06');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `phone` varchar(20) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `is_active`, `phone`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin IvoryAisle', 'admin@ivoryaisle.com', '2025-12-14 08:31:34', '$2y$12$bPUM08.gUvDOGvFs/dOPYOqzj.iQH7IqY5vQZP2AogUacOrR.YVj.', 'admin', 1, '081234567890', NULL, '2025-12-14 08:31:34', '2025-12-15 04:11:41'),
(2, 'Budi Santoso', 'budi@example.com', '2025-12-14 08:31:34', '$2y$12$yvAYYEsxXE13VUFRMQ99c.N87fox9/nHvJcN78st4lEh0WOk0mM7a', 'user', 1, '08111222333', NULL, '2025-12-14 08:31:34', '2025-12-14 08:31:34'),
(3, 'Sari Dewi', 'sari@example.com', '2025-12-14 08:31:35', '$2y$12$X0lMwGA3IbmbdrXxpUjHUe.2WwjueLdZ.RY2CSB.eBxMbQgVBepR6', 'user', 1, '08222333444', NULL, '2025-12-14 08:31:35', '2025-12-14 08:31:35'),
(4, 'Ahmad Fauzi', 'ahmad@example.com', '2025-12-14 08:31:35', '$2y$12$f4tOOTSts5rZpM3NUnTLKeX5B7YEjmpE9OwAEQOXtrt/kFvdHsLrO', 'user', 1, '08333444555', NULL, '2025-12-14 08:31:35', '2025-12-14 08:31:35'),
(17, 'raelis', 'raelis@gmail.com', '2025-12-17 06:21:04', '$2y$12$Cwm0BAsy2BnTSft3JMHKK.WcB4Hq8g4NPxratM7otvq15TLvXNh3W', 'user', 1, '+628123333333', NULL, '2025-12-16 23:21:04', '2025-12-16 23:21:04'),
(18, 'noelis', 'noelis@gmail.com', '2025-12-17 06:24:46', '$2y$12$Kqb3rqL4F4f.4AFlDvBdI.l6UafFwH1dw2wBN/yjju5P2Wa8N8eWi', 'user', 1, '+629222222222', NULL, '2025-12-16 23:24:46', '2025-12-16 23:24:46'),
(19, 'sophia', 'sophia@gmail.com', '2025-12-17 07:20:26', '$2y$12$UCojfhEFVsejyhM1kWWpCeaCkRIgyOOUJAZREq0VjR64WQnbPh3Wq', 'user', 1, '+628782783787', NULL, '2025-12-17 00:20:26', '2025-12-17 00:20:26'),
(20, 'zizah', 'zizah01@gmail.com', '2025-12-17 11:22:08', '$2y$12$TtBvz5aUz1s.1ZeA46yRXuVkSCTL9JOUCLEpvyIrSHbSmANjLqg2C', 'user', 1, '+628887876767', 'N454Zf5slIDTqWkcsqGUyIHSKj4Ql7Co42barzsYECswyt35E8fQv8yjg1WS', '2025-12-17 01:17:53', '2025-12-17 01:17:53'),
(21, 'sirlyn', 'sirlyn@gmail.com', '2025-12-17 10:40:51', '$2y$12$nvmiPiFW9NF0PbBdtKx38eQcs2/8uKjWXUNhYGwUVR7KOY72heADu', 'user', 1, '+6288-8787-2132', NULL, '2025-12-17 03:40:51', '2025-12-17 03:40:51'),
(22, 'Dayana mekarsarii', 'dayana@gmail.com', '2025-12-17 11:26:13', '$2y$12$QXYdzXssyfnLhr.xLiSzNeeGaOTbrjVUYvXjPFFRI3qvpBfb5gJqq', 'user', 1, '+628526674322', NULL, '2025-12-17 03:42:26', '2025-12-17 04:26:13'),
(24, 'denada', 'denada@gmail.com', '2025-12-17 11:27:46', '$2y$12$KyHhUAmDknruTLWXusHeqen0YEJEWqyD0ZiMhQ3s8CLsVnzurfpUm', 'user', 1, '+628928228345', NULL, '2025-12-17 04:27:46', '2025-12-17 04:27:46');

-- --------------------------------------------------------

--
-- Table structure for table `venues`
--

CREATE TABLE `venues` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `location` varchar(255) NOT NULL,
  `capacity` int(11) NOT NULL,
  `price` bigint(20) UNSIGNED DEFAULT NULL,
  `description` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('available','unavailable') NOT NULL DEFAULT 'available',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `venues`
--

INSERT INTO `venues` (`id`, `name`, `location`, `capacity`, `price`, `description`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Grand Ballroom Jakarta', 'Jl. Sudirman No. 1, Jakarta Pusat', 500, 7500000000, 'Ballroom mewah dengan kapasitas besar, dilengkapi AC, sound system profesional, lighting modern, dan dekorasi elegan. Cocok untuk pernikahan eksklusif.', 'venues/sk6z4pZ6NUPk5rmFzcGJxLjkKHJZMO8fagNTvEVO.jpg', 'available', '2025-12-14 08:31:35', '2025-12-17 03:29:48'),
(2, 'Garden Palace Bogor', 'Jl. Pajajaran No. 45, Bogor', 300, 4500000000, 'A wedding garden with beautiful natural scenery, cool air, and a romantic atmosphere. Equipped with a gazebo, a fish pond, and a photo area.', 'venues/maqazoj6TJ9hTCarg1plQRmxQK6ALGMd19qZE5A2.jpg', 'available', '2025-12-14 08:31:35', '2025-12-17 03:31:10'),
(3, 'Royal Hall Bandung', 'Jl. Dago No. 123, Bandung', 400, 6000000000, 'A multipurpose hall with a modern design, fully equipped facilities including VIP rooms, a catering area, and ample parking.', 'venues/KMwOy6iaR61Cbx1WYiTAMmNcgdfxQqkFgCGfMeQ6.jpg', 'available', '2025-12-14 08:31:35', '2025-12-17 03:35:25'),
(4, 'Beach Resort Bali', 'Jl. Pantai Kuta, Bali', 250, 9500000000, 'A beachfront resort with direct sunset views, perfect for a romantic wedding with a beach wedding concept', 'venues/Po1L4B9P4BVpSHwlC6uZQ4nc1BbisEvT6PrSfj9s.jpg', 'unavailable', '2025-12-14 08:31:35', '2025-12-17 03:36:12'),
(5, 'Plaza Surabaya Convention', 'Jl. Tunjungan No. 78, Surabaya', 600, 8500000000, 'A modern convention center with advanced audiovisual technology, ideal for large and grand weddings.', 'venues/lTDtKV5Y54itBmt7vjmK2MOxz7oDYM1a8HtCGy7s.jpg', 'available', '2025-12-14 08:31:35', '2025-12-17 03:37:00'),
(6, 'Rose Garden Venue', 'Jl. Kenanga No.5, Bandung', 300, 9500000000, 'Located on Jl. Kenanga No.5 in Bandung, this charming wedding venue offers a serene and elegant setting surrounded by lush greenery. Perfect for intimate and grand celebrations alike, it features a beautiful garden, a gazebo, and plenty of space for photography and outdoor activities.', 'venues/RKI55huZFx9Ug5H1v7qwmorHf5hlkN9uogQW8rVg.jpg', 'available', '2025-12-15 04:30:43', '2025-12-17 03:34:24'),
(7, 'Ivory Grand Hall', 'South Jakarta', 500, 15000000, 'A luxurious ballroom with elegant interior and crystal chandeliers', 'venues/dxYn3IePlSJDPy2PQP1kwtnIIZD5TvRiSG4tamnv.jpg', 'available', '2025-12-16 12:00:08', '2025-12-16 12:09:51'),
(8, 'Aisle Garden Venue', 'Bandung', 300, 95000000, 'An outdoor garden venue with a romantic green atmosphere', 'venues/hhgRyYUJidVM1wPp2k1AEk0nI6PpzuZ3R1qoFcCH.jpg', 'available', '2025-12-16 12:02:47', '2025-12-16 12:09:34'),
(9, 'Royal Orchid Ballroom', 'Surabaya', 600, 175000000, 'A spacious ballroom featuring modern luxury design', 'venues/pmwQruMP5UknEasCiAlxwYv4fMsRPHYAbDSDbag7.jpg', 'available', '2025-12-16 12:11:34', '2025-12-16 12:11:34'),
(10, 'Azure Sky Rooftop', 'Central Jakarta', 200, 85000000, 'A rooftop venue offering stunning city views', 'venues/38Mud1rV8en8LkTMKjEvdM2uropVAfCh3EqtUTZm.jpg', 'available', '2025-12-16 12:13:18', '2025-12-16 12:13:18'),
(11, 'Serenity Lake Venue', 'Bogor', 250, 25000000000, 'A peaceful lakeside venue with a natural ambiance', 'venues/UiepFeL8nyLcz5uDvsbnQnWL4bDxOZf30uUJiuqy.jpg', 'available', '2025-12-16 12:16:12', '2025-12-17 04:25:29'),
(13, 'Golden Crown Hall', 'Medan', 700, 180000000, 'A grand hall suitable for large-scale events', 'venues/BmGZgNcujdiAimqBYPhCk3MuTXfxTGnZSq6Y08en.jpg', 'available', '2025-12-16 12:20:16', '2025-12-16 12:20:16'),
(14, 'White Pearl Chapel', 'Bali', 150, 120000000, 'An exclusive white chapel with an elegant and intimate setting', 'venues/FX99ysDPMRfQ7kXOCwhAWVjJ3Nnul7l9MJcmSeNN.jpg', 'available', '2025-12-16 12:21:41', '2025-12-16 12:21:41'),
(15, 'Emerald Convention Centerr', 'Semarang', 800, 20000000000, 'A modern convention center with large capacity', 'venues/5QaElYd8sGVqyhrB3PwoFxTZgs3zhVE5p9GM0p2y.jpg', 'available', '2025-12-16 12:23:27', '2025-12-17 04:25:08');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bookings_user_id_foreign` (`user_id`),
  ADD KEY `bookings_venue_id_foreign` (`venue_id`);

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
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payments_booking_id_foreign` (`booking_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `venues`
--
ALTER TABLE `venues`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `venues`
--
ALTER TABLE `venues`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_venue_id_foreign` FOREIGN KEY (`venue_id`) REFERENCES `venues` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
