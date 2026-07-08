-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 01, 2026 at 08:24 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `car_rental`
--

-- --------------------------------------------------------

--
-- Table structure for table `ads`
--

CREATE TABLE `ads` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci,
  `expiry` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint UNSIGNED NOT NULL,
  `author_id` bigint UNSIGNED DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `short_description` text COLLATE utf8mb4_unicode_ci,
  `content` longtext COLLATE utf8mb4_unicode_ci,
  `thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `banner` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` bigint UNSIGNED NOT NULL,
  `booking_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `booking_date` datetime DEFAULT NULL,
  `status` enum('pending','confirmed','ongoing','completed','cancelled') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vehicle_id` bigint UNSIGNED DEFAULT NULL,
  `driver_id` bigint UNSIGNED DEFAULT NULL,
  `customer_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customer_phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customer_email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customer_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `trip_rent` int DEFAULT NULL,
  `payment_status` enum('unpaid','partial','paid') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_method` enum('cash','card','bkash','nagad','rocket','others') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `has_agent_commission` tinyint(1) NOT NULL DEFAULT '0',
  `agent_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `agent_phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `agent_commission` int DEFAULT NULL,
  `has_vendor_shared` tinyint(1) NOT NULL DEFAULT '0',
  `vendor_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vendor_vehicle_info` text COLLATE utf8mb4_unicode_ci,
  `vendor_number_plate` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vendor_driver_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vendor_cost` int DEFAULT NULL,
  `pickup_location` text COLLATE utf8mb4_unicode_ci,
  `pickup_time` datetime DEFAULT NULL,
  `drop_location` text COLLATE utf8mb4_unicode_ci,
  `drop_time` datetime DEFAULT NULL,
  `purpose` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `trip_notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `booking_id`, `booking_date`, `status`, `vehicle_id`, `driver_id`, `customer_name`, `customer_phone`, `customer_email`, `customer_address`, `trip_rent`, `payment_status`, `payment_method`, `has_agent_commission`, `agent_name`, `agent_phone`, `agent_commission`, `has_vendor_shared`, `vendor_name`, `vendor_vehicle_info`, `vendor_number_plate`, `vendor_driver_number`, `vendor_cost`, `pickup_location`, `pickup_time`, `drop_location`, `drop_time`, `purpose`, `trip_notes`, `created_at`, `updated_at`) VALUES
(1, NULL, '2026-04-24 08:30:00', 'pending', 2, 1, 'Akash', '01823030714', NULL, 'Kamal Kasna', 5400, 'unpaid', 'cash', 0, 'Sazal', '01899227471', 1000, 0, 'Maa Rent A Car', 'Sedan', '10293402394', '01922817263', 4800, 'Rangpur', '2026-04-27 00:20:00', 'Dhaka', NULL, NULL, 'This is a trip note', '2026-04-22 16:23:34', '2026-04-22 16:23:34'),
(2, NULL, '2026-04-24 08:30:00', 'pending', 2, 1, 'Ram Das', '01820430714', NULL, 'Kamal Kasna', 5400, 'unpaid', 'cash', 0, 'Sazal', '01899227471', 1000, 0, 'Maa Rent A Car', 'Sedan', '10293402394', '01922817263', 4800, 'Rangpur', '2026-04-27 00:20:00', 'Dhaka', NULL, NULL, 'This is a trip note', '2026-04-22 16:41:09', '2026-04-22 16:41:09'),
(3, NULL, '2026-04-24 08:30:00', 'pending', 2, 1, 'Tirtho', '01820030714', NULL, 'Kamal Kasna', 5400, 'unpaid', 'cash', 0, 'Sazal', '01899227471', 1000, 0, 'Maa Rent A Car', 'Sedan', '10293402394', '01922817263', 4800, 'Rangpur', '2026-04-27 00:20:00', 'Dhaka', NULL, NULL, 'This is a trip note', '2026-04-22 16:45:33', '2026-04-22 16:45:33'),
(4, NULL, '2026-04-24 08:30:00', 'pending', 2, 1, 'Sammo', '01820030700', NULL, 'Kamal Kasna', 5400, 'unpaid', 'cash', 0, 'Sazal', '01899227471', 1000, 0, 'Maa Rent A Car', 'Sedan', '10293402394', '01922817263', 4800, 'Rangpur', '2026-04-27 00:20:00', 'Dhaka', NULL, NULL, 'This is a trip note', '2026-04-22 16:46:20', '2026-04-22 16:46:20'),
(5, 'TANDHA-260425-SZIY', '2026-04-23 01:56:00', 'confirmed', 2, 1, 'Sazal', '01820030714', NULL, 'Kamal Kasna', 5400, 'paid', 'cash', 1, 'Sazal', '01899227471', 1000, 1, 'Maa Rent A Car', 'Sedan', '10293402394', '01922817263', 4800, 'Tangail', '2026-04-27 00:20:00', 'Dhaka', '2026-04-27 00:20:00', NULL, 'This is a trip note', '2026-04-22 16:46:51', '2026-04-25 12:07:37'),
(6, 'DHARAN-260426-4CUD', '2026-04-26 21:55:00', 'completed', 2, 1, 'Sham Das', '01820030714', 'apondas280@gmail.com', 'Kamal Kasna', 9000, 'unpaid', 'bkash', 0, 'Sazal', '01899227471', 300, 0, 'Maa Rent A Car', 'Toyota', '10293402394', '01922817263', 7000, 'Dhaka', '2026-04-28 21:51:00', 'Rangpur', '2026-04-28 21:51:00', NULL, NULL, '2026-04-26 15:56:54', '2026-04-26 16:01:24'),
(7, 'DHARAN-260510-RXMF', '2026-04-26 22:11:00', 'completed', 2, 2, 'Ferdous', '01789337820', NULL, NULL, 13500, 'paid', 'cash', 1, 'Sazal', '01899227471', 1200, 1, 'Maa Rent A Car', 'Nowa', '10293402394', '01922817263', 7500, 'Dhaka, Biman Bandar Thana', '2026-04-27 14:00:00', 'Rangpur, Rangpur Sadar', '2026-04-27 14:00:00', NULL, NULL, '2026-04-26 16:16:33', '2026-05-09 21:38:57'),
(8, 'DHABOG-260426-ZODM', '2026-04-26 22:38:00', 'pending', 2, 2, 'Sham Das', '018299827190', NULL, NULL, 14000, 'paid', 'bkash', 0, 'Sazal', '01899227471', 500, 0, 'Maa Rent A Car', 'Toyota', '10293402394', '01922817263', 12000, 'Dhaka, Banani Thana', '2026-04-27 23:43:00', 'Bogra, Gabtali', NULL, NULL, '12jon passenger', '2026-04-26 16:54:16', '2026-04-26 16:54:16'),
(9, 'DHARAN-260510-CH3Q', '2026-05-10 04:03:00', 'pending', 2, 2, 'Sazal Barman', '01988227390', NULL, NULL, 13500, 'paid', 'cash', 0, 'Apon', '01922776620', 3500, 0, NULL, NULL, NULL, NULL, NULL, 'Dhaka, Biman Bandar Thana', '2026-05-12 08:00:00', 'Rangpur, Rangpur Sadar', NULL, NULL, NULL, '2026-05-09 22:04:44', '2026-05-09 22:04:44'),
(10, NULL, '2026-05-15 00:00:00', 'pending', NULL, NULL, NULL, '01722987321', NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, 'Bagerhat, Bagerhat Sadar', '2026-05-21 14:59:00', 'Bagerhat, Sharankhola', NULL, NULL, NULL, '2026-05-15 18:59:29', '2026-05-15 18:59:29'),
(11, 'BAGBAG-260515-A080', '2026-05-15 00:00:00', 'completed', 3, 2, 'Sham Das', '01820030715', NULL, 'Kamal Kasna', 13000, 'unpaid', 'cash', 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, 'Bagerhat, Bagerhat Sadar', '2026-05-20 15:25:00', 'Bagerhat, Kachua', '2026-05-20 15:25:00', 'Wedding', NULL, '2026-05-15 19:26:54', '2026-05-15 19:34:08');

-- --------------------------------------------------------

--
-- Table structure for table `booking_expenses`
--

CREATE TABLE `booking_expenses` (
  `id` bigint UNSIGNED NOT NULL,
  `booking_id` bigint UNSIGNED DEFAULT NULL,
  `label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `amount` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `booking_expenses`
--

INSERT INTO `booking_expenses` (`id`, `booking_id`, `label`, `amount`, `created_at`, `updated_at`) VALUES
(1, 7, 'New', '500', '2026-05-08 16:37:00', '2026-05-08 16:37:00'),
(3, 7, 'Food', '500', '2026-05-08 17:01:23', '2026-05-08 17:01:23'),
(4, 7, 'Apple', '800', '2026-05-08 17:01:40', '2026-05-08 17:01:40');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('admin@gmail.com|::1', 'i:1;', 1774804704),
('admin@gmail.com|::1:timer', 'i:1774804704;', 1774804704),
('sham@example.com|::1', 'i:1;', 1775492834),
('sham@example.com|::1:timer', 'i:1775492834;', 1775492834);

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
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`id`, `title`, `created_at`, `updated_at`) VALUES
(1, 'Bagerhat, Bagerhat Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(2, 'Bagerhat, Chitalmari', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(3, 'Bagerhat, Fakirhat', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(4, 'Bagerhat, Kachua', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(5, 'Bagerhat, Mollahat', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(6, 'Bagerhat, Mongla', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(7, 'Bagerhat, Morrelganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(8, 'Bagerhat, Rampal', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(9, 'Bagerhat, Sharankhola', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(10, 'Bandarban, Alikadam', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(11, 'Bandarban, Bandarban Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(12, 'Bandarban, Lama', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(13, 'Bandarban, Naikhongchhari', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(14, 'Bandarban, Rowangchhari', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(15, 'Bandarban, Ruma', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(16, 'Bandarban, Thanchi', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(17, 'Barguna, Amtali', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(18, 'Barguna, Bamna', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(19, 'Barguna, Barguna Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(20, 'Barguna, Betagi', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(21, 'Barguna, Patharghata', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(22, 'Barguna, Taltali', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(23, 'Barisal, Agailjhara', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(24, 'Barisal, Airport Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(25, 'Barisal, Babuganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(26, 'Barisal, Bakerganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(27, 'Barisal, Banari Para', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(28, 'Barisal, Barishal Sadar (Kotwali)', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(29, 'Barisal, Bondar Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(30, 'Barisal, Gaurnadi', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(31, 'Barisal, Hijla', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(32, 'Barisal, Kawnia Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(33, 'Barisal, Kazirhat Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(34, 'Barisal, Mehendiganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(35, 'Barisal, Muladi', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(36, 'Barisal, Wazirpur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(37, 'Bhola, Bhola Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(38, 'Bhola, Burhanuddin', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(39, 'Bhola, Char Fasson', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(40, 'Bhola, Dakshin Aich Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(41, 'Bhola, Daulat khan', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(42, 'Bhola, Dularhat Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(43, 'Bhola, Lalmohan', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(44, 'Bhola, Mahipur Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(45, 'Bhola, Manpura', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(46, 'Bhola, Shasihushan Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(47, 'Bhola, Tazumuddin', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(48, 'Bogra, Adamdighi', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(49, 'Bogra, Bogra Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(50, 'Bogra, Dhunat', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(51, 'Bogra, Dupchachia', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(52, 'Bogra, Gabtali', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(53, 'Bogra, Kahaloo', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(54, 'Bogra, Nandigram', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(55, 'Bogra, Sariakandi', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(56, 'Bogra, Shajahanpur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(57, 'Bogra, Sherpur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(58, 'Bogra, Shibganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(59, 'Bogra, Sonatala', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(60, 'Brahmanbaria, Akhaura', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(61, 'Brahmanbaria, Ashuganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(62, 'Brahmanbaria, Banchharampur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(63, 'Brahmanbaria, Bijoynagar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(64, 'Brahmanbaria, Brahmanbaria Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(65, 'Brahmanbaria, Kasba', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(66, 'Brahmanbaria, Nabinagar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(67, 'Brahmanbaria, Nasirnagar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(68, 'Brahmanbaria, Sarail', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(69, 'Chandpur, Chandpur Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(70, 'Chandpur, Faridganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(71, 'Chandpur, Haim Char', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(72, 'Chandpur, Hajiganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(73, 'Chandpur, Kachua', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(74, 'Chandpur, Matlab Dakshin', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(75, 'Chandpur, Matlab Uttar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(76, 'Chandpur, Shahrasti', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(77, 'Chapai Nababganj, Bholahat', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(78, 'Chapai Nababganj, Chapai Nababganj Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(79, 'Chapai Nababganj, Gomastapur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(80, 'Chapai Nababganj, Nachole', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(81, 'Chapai Nababganj, Shibganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(82, 'Chittagong, Akborsah Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(83, 'Chittagong, Anwara', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(84, 'Chittagong, Bakalia Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(85, 'Chittagong, Bandar Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(86, 'Chittagong, Banshkhali', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(87, 'Chittagong, Bayejid Bostami', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(88, 'Chittagong, Bhujpur Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(89, 'Chittagong, Boalkhali', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(90, 'Chittagong, Chakbazar Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(91, 'Chittagong, Chandanaish', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(92, 'Chittagong, Chandgaon Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(93, 'Chittagong, Dakshin Rangunia Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(94, 'Chittagong, Double Mooring Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(95, 'Chittagong, EPZ Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(96, 'Chittagong, Fatikchhari', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(97, 'Chittagong, Halishahar Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(98, 'Chittagong, Hathazari', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(99, 'Chittagong, Karnafuli', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(100, 'Chittagong, Khulshi Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(101, 'Chittagong, Kotwali Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(102, 'Chittagong, Lohagara', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(103, 'Chittagong, Mirsarai', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(104, 'Chittagong, Pahartali Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(105, 'Chittagong, Panchlaish Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(106, 'Chittagong, Patenga Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(107, 'Chittagong, Patiya', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(108, 'Chittagong, Rangunia', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(109, 'Chittagong, Raozan', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(110, 'Chittagong, Sandwip', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(111, 'Chittagong, Satkania', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(112, 'Chittagong, Shadarghat Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(113, 'Chittagong, Sitakunda', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(114, 'Chittagong, Zorarganj Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(115, 'Chuadanga, Alamdanga', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(116, 'Chuadanga, Chuadanga Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(117, 'Chuadanga, Damurhuda', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(118, 'Chuadanga, Darshana Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(119, 'Chuadanga, Jiban Nagar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(120, 'Comilla, Bangara Bazar Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(121, 'Comilla, Barura', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(122, 'Comilla, Brahman Para', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(123, 'Comilla, Burichang', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(124, 'Comilla, Chandina', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(125, 'Comilla, Chauddagram', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(126, 'Comilla, Comilla Adarsha Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(127, 'Comilla, Comilla Sadar Dakshin', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(128, 'Comilla, Daudkandi', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(129, 'Comilla, Debidwar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(130, 'Comilla, Homna', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(131, 'Comilla, Laksam', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(132, 'Comilla, Lalmai', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(133, 'Comilla, Manoharganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(134, 'Comilla, Meghna', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(135, 'Comilla, Muradnagar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(136, 'Comilla, Nangalkot', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(137, 'Comilla, Titas', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(138, 'Cox\'s Bazar, Chakaria', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(139, 'Cox\'s Bazar, Cox\'s Bazar Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(140, 'Cox\'s Bazar, Eidgaon', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(141, 'Cox\'s Bazar, Eidgaon Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(142, 'Cox\'s Bazar, Kutubdia', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(143, 'Cox\'s Bazar, Maheshkhali', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(144, 'Cox\'s Bazar, Pekua', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(145, 'Cox\'s Bazar, Ramu', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(146, 'Cox\'s Bazar, Teknaf', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(147, 'Cox\'s Bazar, Ukhia', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(148, 'Dhaka, Adabor Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(149, 'Dhaka, Ashulia Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(150, 'Dhaka, Badda Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(151, 'Dhaka, Banani Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(152, 'Dhaka, Bangshal Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(153, 'Dhaka, Bhasan Tek Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(154, 'Dhaka, Bhatara Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(155, 'Dhaka, Biman Bandar Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(156, 'Dhaka, Cantonment Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(157, 'Dhaka, Chak Bazar Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(158, 'Dhaka, Dakshinkhan Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(159, 'Dhaka, Darus Salam Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(160, 'Dhaka, Demra Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(161, 'Dhaka, Dhamrai', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(162, 'Dhaka, Dhanmondi Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(163, 'Dhaka, Dohar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(164, 'Dhaka, Gendaria Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(165, 'Dhaka, Gulshan Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(166, 'Dhaka, Hatirjheel Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(167, 'Dhaka, Hazaribagh Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(168, 'Dhaka, Jatrabari Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(169, 'Dhaka, Kadamtali Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(170, 'Dhaka, Kafrul Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(171, 'Dhaka, Kalabagan Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(172, 'Dhaka, Kamrangir Char Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(173, 'Dhaka, Keraniganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(174, 'Dhaka, Keraniganj Model Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(175, 'Dhaka, Khilgaon Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(176, 'Dhaka, Khilkhet Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(177, 'Dhaka, Kotwali Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(178, 'Dhaka, Lalbagh Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(179, 'Dhaka, Mirpur Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(180, 'Dhaka, Mohammadpur Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(181, 'Dhaka, Motijheel Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(182, 'Dhaka, Mugda Para Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(183, 'Dhaka, Nawabganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(184, 'Dhaka, New Market Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(185, 'Dhaka, Pallabi Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(186, 'Dhaka, Paltan Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(187, 'Dhaka, Ramna Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(188, 'Dhaka, Rampura Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(189, 'Dhaka, Rupnagar Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(190, 'Dhaka, Sabujbagh Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(191, 'Dhaka, Savar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(192, 'Dhaka, Shah Ali Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(193, 'Dhaka, Shahbagh Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(194, 'Dhaka, Shahjahanpur Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(195, 'Dhaka, Sher-E-Bangla Nagar Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(196, 'Dhaka, Shyampur Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(197, 'Dhaka, Sutrapur Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(198, 'Dhaka, Tejgaon Ind. Area Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(199, 'Dhaka, Tejgaon Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(200, 'Dhaka, Turag Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(201, 'Dhaka, Uttar Khan Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(202, 'Dhaka, Uttara Paschim Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(203, 'Dhaka, Uttara Purba Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(204, 'Dhaka, Wari Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(205, 'Dinajpur, Biral', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(206, 'Dinajpur, Birampur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(207, 'Dinajpur, Birganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(208, 'Dinajpur, Bochaganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(209, 'Dinajpur, Chirirbandar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(210, 'Dinajpur, Dinajpur Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(211, 'Dinajpur, Fulbari', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(212, 'Dinajpur, Ghoraghat', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(213, 'Dinajpur, Hakimpur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(214, 'Dinajpur, Kaharole', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(215, 'Dinajpur, Khansama', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(216, 'Dinajpur, Nawabganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(217, 'Dinajpur, Parbatipur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(218, 'Faridpur, Alfadanga', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(219, 'Faridpur, Bhanga', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(220, 'Faridpur, Boalmari', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(221, 'Faridpur, Char Bhadrasan', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(222, 'Faridpur, Faridpur Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(223, 'Faridpur, Madhukhali', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(224, 'Faridpur, Nagarkanda', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(225, 'Faridpur, Sadarpur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(226, 'Faridpur, Saltha', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(227, 'Feni, Chhagalnaiya', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(228, 'Feni, Daganbhuiyan', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(229, 'Feni, Feni Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(230, 'Feni, Fulgazi', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(231, 'Feni, Parshuram', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(232, 'Feni, Sonagazi', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(233, 'Gaibandha, Gaibandha Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(234, 'Gaibandha, Gobindaganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(235, 'Gaibandha, Palashbari', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(236, 'Gaibandha, Phulchhari', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(237, 'Gaibandha, Sadullapur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(238, 'Gaibandha, Saghata', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(239, 'Gaibandha, Sundarganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(240, 'Gazipur, Basan Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(241, 'Gazipur, Gacha Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(242, 'Gazipur, Gazipur Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(243, 'Gazipur, Joydevpur Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(244, 'Gazipur, Kaliakair', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(245, 'Gazipur, Kaliganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(246, 'Gazipur, Kapasia', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(247, 'Gazipur, Kashimpur Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(248, 'Gazipur, Konabari Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(249, 'Gazipur, Pubail Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(250, 'Gazipur, Sreepur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(251, 'Gazipur, Tongi Paschim Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(252, 'Gazipur, Tongi Purba Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(253, 'Gazipur, Tongi Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(254, 'Gopalganj, Gopalganj Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(255, 'Gopalganj, Kashiani', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(256, 'Gopalganj, Kotalipara', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(257, 'Gopalganj, Muksudpur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(258, 'Gopalganj, Tungipara', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(259, 'Habiganj, Ajmiriganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(260, 'Habiganj, Bahubal', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(261, 'Habiganj, Baniachong', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(262, 'Habiganj, Chunarughat', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(263, 'Habiganj, Habiganj Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(264, 'Habiganj, Lakhai', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(265, 'Habiganj, Madhabpur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(266, 'Habiganj, Nabiganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(267, 'Habiganj, Shayestaganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(268, 'Jamalpur, Bakshiganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(269, 'Jamalpur, Dewanganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(270, 'Jamalpur, Islampur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(271, 'Jamalpur, Jamalpur Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(272, 'Jamalpur, Madarganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(273, 'Jamalpur, Melandaha', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(274, 'Jamalpur, Sarishabari', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(275, 'Jessore, Abhaynagar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(276, 'Jessore, Bagharpara', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(277, 'Jessore, Benapole Port Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(278, 'Jessore, Chaugachha', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(279, 'Jessore, Jessore Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(280, 'Jessore, Jhikargachha', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(281, 'Jessore, Keshabpur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(282, 'Jessore, Manirampur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(283, 'Jessore, Sharsha', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(284, 'Jhalokati, Jhalokati Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(285, 'Jhalokati, Kanthalia', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(286, 'Jhalokati, Nalchhity', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(287, 'Jhalokati, Rajapur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(288, 'Jhenaidah, Harinakunda', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(289, 'Jhenaidah, Jhenaidah Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(290, 'Jhenaidah, Kaliganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(291, 'Jhenaidah, Kotchandpur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(292, 'Jhenaidah, Maheshpur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(293, 'Jhenaidah, Shailkupa', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(294, 'Joypurhat, Akkelpur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(295, 'Joypurhat, Joypurhat Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(296, 'Joypurhat, Kalai', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(297, 'Joypurhat, Khetlal', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(298, 'Joypurhat, Panchbibi', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(299, 'Khagrachhari, Dighinala', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(300, 'Khagrachhari, Guimara', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(301, 'Khagrachhari, Khagrachhari Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(302, 'Khagrachhari, Lakkhichhari', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(303, 'Khagrachhari, Mahalchhari', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(304, 'Khagrachhari, Manikchhari', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(305, 'Khagrachhari, Matiranga', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(306, 'Khagrachhari, Panchhari', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(307, 'Khagrachhari, Ramgarh', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(308, 'Khulna, Aronghata Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(309, 'Khulna, Batiaghata', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(310, 'Khulna, Dacope', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(311, 'Khulna, Daulatpur Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(312, 'Khulna, Dighalia', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(313, 'Khulna, Dumuria', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(314, 'Khulna, Harintana Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(315, 'Khulna, Khalishpur Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(316, 'Khulna, Khan Jahan Ali Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(317, 'Khulna, Khulna Sadar Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(318, 'Khulna, Koyra', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(319, 'Khulna, Labonchara Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(320, 'Khulna, Paikgachha', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(321, 'Khulna, Phultala', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(322, 'Khulna, Rupsa', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(323, 'Khulna, Sonadanga Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(324, 'Khulna, Terokhada', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(325, 'Kishoreganj, Austagram', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(326, 'Kishoreganj, Bajitpur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(327, 'Kishoreganj, Bhairab', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(328, 'Kishoreganj, Hossainpur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(329, 'Kishoreganj, Itna', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(330, 'Kishoreganj, Karimganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(331, 'Kishoreganj, Katiadi', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(332, 'Kishoreganj, Kishoreganj Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(333, 'Kishoreganj, Kuliar Char', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(334, 'Kishoreganj, Mithamain', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(335, 'Kishoreganj, Nikli', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(336, 'Kishoreganj, Pakundia', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(337, 'Kishoreganj, Tarail', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(338, 'Kurigram, Bhurungamari', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(339, 'Kurigram, Chilmari', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(340, 'Kurigram, Kachakata Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(341, 'Kurigram, Kurigram Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(342, 'Kurigram, Nageshwari', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(343, 'Kurigram, Phulbari', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(344, 'Kurigram, Rajarhat', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(345, 'Kurigram, Rajibpur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(346, 'Kurigram, Raumari', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(347, 'Kurigram, Ulipur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(348, 'Kushtia, Bheramara', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(349, 'Kushtia, Daulatpur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(350, 'Kushtia, EB Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(351, 'Kushtia, Khoksa', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(352, 'Kushtia, Kumarkhali', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(353, 'Kushtia, Kushtia Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(354, 'Kushtia, Mirpur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(355, 'Lakshmipur, Kamalnagar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(356, 'Lakshmipur, Lakshmipur Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(357, 'Lakshmipur, Raipur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(358, 'Lakshmipur, Ramganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(359, 'Lakshmipur, Ramgati', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(360, 'Lalmonirhat, Aditmari', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(361, 'Lalmonirhat, Hatibandha', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(362, 'Lalmonirhat, Kaliganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(363, 'Lalmonirhat, Lalmonirhat Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(364, 'Lalmonirhat, Patgram', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(365, 'Madaripur, Dasar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(366, 'Madaripur, Dasar Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(367, 'Madaripur, Kalkini', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(368, 'Madaripur, Madaripur Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(369, 'Madaripur, Rajoir', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(370, 'Madaripur, Shibchar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(371, 'Magura, Magura Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(372, 'Magura, Mohammadpur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(373, 'Magura, Shalikha', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(374, 'Magura, Sreepur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(375, 'Manikganj, Daulatpur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(376, 'Manikganj, Ghior', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(377, 'Manikganj, Harirampur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(378, 'Manikganj, Manikganj Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(379, 'Manikganj, Saturia', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(380, 'Manikganj, Shibalay', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(381, 'Manikganj, Singair', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(382, 'Meherpur, Gangni', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(383, 'Meherpur, Meherpur Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(384, 'Meherpur, Mujib Nagar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(385, 'Moulvibazar, Barlekha', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(386, 'Moulvibazar, Juri', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(387, 'Moulvibazar, Kamalganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(388, 'Moulvibazar, Kulaura', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(389, 'Moulvibazar, Maulvibazar Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(390, 'Moulvibazar, Rajnagar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(391, 'Moulvibazar, Sreemangal', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(392, 'Munshiganj, Gazaria', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(393, 'Munshiganj, Louhajang', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(394, 'Munshiganj, Munshiganj Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(395, 'Munshiganj, Padmasetu Uttar Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(396, 'Munshiganj, Sirajdikhan', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(397, 'Munshiganj, Sreenagar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(398, 'Munshiganj, Tongibari', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(399, 'Mymensingh, Bhaluka', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(400, 'Mymensingh, Dhobaura', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(401, 'Mymensingh, Fulbaria', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(402, 'Mymensingh, Gafargaon', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(403, 'Mymensingh, Gouripur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(404, 'Mymensingh, Haluaghat', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(405, 'Mymensingh, Ishwarganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(406, 'Mymensingh, Muktagachha', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(407, 'Mymensingh, Mymensingh Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(408, 'Mymensingh, Nandail', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(409, 'Mymensingh, Pagla Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(410, 'Mymensingh, Phulpur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(411, 'Mymensingh, Tarakanda', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(412, 'Mymensingh, Trishal', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(413, 'Naogaon, Atrai', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(414, 'Naogaon, Badalgachhi', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(415, 'Naogaon, Dhamoirhat', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(416, 'Naogaon, Mahadebpur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(417, 'Naogaon, Manda', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(418, 'Naogaon, Naogaon Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(419, 'Naogaon, Niamatpur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(420, 'Naogaon, Patnitala', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(421, 'Naogaon, Porsha', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(422, 'Naogaon, Raninagar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(423, 'Naogaon, Sapahar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(424, 'Narail, Kalia', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(425, 'Narail, Lohagara', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(426, 'Narail, Naragati Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(427, 'Narail, Narail Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(428, 'Narayanganj, Araihazar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(429, 'Narayanganj, Bandar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(430, 'Narayanganj, Fatullah Model Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(431, 'Narayanganj, Narayanganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(432, 'Narayanganj, Narayanganj Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(433, 'Narayanganj, Rupganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(434, 'Narayanganj, Siddirganj Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(435, 'Narayanganj, Sonargaon', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(436, 'Narsingdi, Belabo', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(437, 'Narsingdi, Madhavdi Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(438, 'Narsingdi, Manohardi', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(439, 'Narsingdi, Narsingdi Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(440, 'Narsingdi, Palash', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(441, 'Narsingdi, Raipura', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(442, 'Narsingdi, Shibpur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(443, 'Natore, Bagatipara', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(444, 'Natore, Baraigram', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(445, 'Natore, Gurudaspur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(446, 'Natore, Lalpur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(447, 'Natore, Naldanga', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(448, 'Natore, Natore Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(449, 'Natore, Singra', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(450, 'Netrakona, Atpara', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(451, 'Netrakona, Barhatta', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(452, 'Netrakona, Durgapur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(453, 'Netrakona, Kalmakanda', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(454, 'Netrakona, Kendua', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(455, 'Netrakona, Khaliajuri', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(456, 'Netrakona, Madan', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(457, 'Netrakona, Mohanganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(458, 'Netrakona, Netrakona Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(459, 'Netrakona, Purbadhala', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(460, 'Nilphamari, Dimla', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(461, 'Nilphamari, Domar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(462, 'Nilphamari, Jaldhaka', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(463, 'Nilphamari, Kishoreganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(464, 'Nilphamari, Nilphamari Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(465, 'Nilphamari, Saidpur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(466, 'Noakhali, Begumganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(467, 'Noakhali, Bhasanchar Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(468, 'Noakhali, Chatkhil', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(469, 'Noakhali, Companiganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(470, 'Noakhali, Hatiya', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(471, 'Noakhali, Kabirhat', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(472, 'Noakhali, Noakhali Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(473, 'Noakhali, Senbag', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(474, 'Noakhali, Sonaimuri', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(475, 'Noakhali, Subarnachar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(476, 'Pabna, Aminpur Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(477, 'Pabna, Ataikula Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(478, 'Pabna, Atgharia', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(479, 'Pabna, Bera', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(480, 'Pabna, Bhangura', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(481, 'Pabna, Chatmohar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(482, 'Pabna, Faridpur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(483, 'Pabna, Ishwardi', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(484, 'Pabna, Pabna Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(485, 'Pabna, Santhia', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(486, 'Pabna, Sujanagar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(487, 'Panchagarh, Atwari', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(488, 'Panchagarh, Boda', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(489, 'Panchagarh, Debiganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(490, 'Panchagarh, Panchagarh Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(491, 'Panchagarh, Tentulia', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(492, 'Patuakhali, Bauphal', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(493, 'Patuakhali, Dashmina', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(494, 'Patuakhali, Dumki', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(495, 'Patuakhali, Galachipa', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(496, 'Patuakhali, Kalapara', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(497, 'Patuakhali, Mahipur Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(498, 'Patuakhali, Mirzaganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(499, 'Patuakhali, Patuakhali Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(500, 'Patuakhali, Rangabali', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(501, 'Pirojpur, Bhandaria', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(502, 'Pirojpur, Indurkani', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(503, 'Pirojpur, Kawkhali', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(504, 'Pirojpur, Mathbaria', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(505, 'Pirojpur, Nazirpur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(506, 'Pirojpur, Nesarabad ', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(507, 'Pirojpur, Pirojpur Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(508, 'Rajbari, Baliakandi', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(509, 'Rajbari, Goalanda', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(510, 'Rajbari, Kalukhali', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(511, 'Rajbari, Pangsha', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(512, 'Rajbari, Rajbari Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(513, 'Rajshahi, Airport Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(514, 'Rajshahi, Bagha', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(515, 'Rajshahi, Bagmara', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(516, 'Rajshahi, Belpukur Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(517, 'Rajshahi, Boalia Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(518, 'Rajshahi, Chandrima Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(519, 'Rajshahi, Charghat', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(520, 'Rajshahi, Damkura Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(521, 'Rajshahi, Durgapur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(522, 'Rajshahi, Godagari', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(523, 'Rajshahi, Karnahat Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(524, 'Rajshahi, Kashiadanga Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(525, 'Rajshahi, Katakhali Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(526, 'Rajshahi, Matihar Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(527, 'Rajshahi, Mohanpur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(528, 'Rajshahi, Paba', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(529, 'Rajshahi, Puthia', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(530, 'Rajshahi, Rajpara Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(531, 'Rajshahi, Shah Makhdum Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(532, 'Rajshahi, Tanore', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(533, 'Rangamati, Baghaichhari', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(534, 'Rangamati, Barkal', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(535, 'Rangamati, Belaichhari', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(536, 'Rangamati, Chandraghona Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(537, 'Rangamati, Farua Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(538, 'Rangamati, Jurachhari', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(539, 'Rangamati, Kaptai', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(540, 'Rangamati, Kawkhali', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(541, 'Rangamati, Langadu', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(542, 'Rangamati, Naniarchar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(543, 'Rangamati, Rajasthali', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(544, 'Rangamati, Rangamati Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(545, 'Rangamati, Sajek Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(546, 'Rangpur, Badarganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(547, 'Rangpur, Gangachara', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(548, 'Rangpur, Haragacha Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(549, 'Rangpur, Hazirhat Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(550, 'Rangpur, Kaunia', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(551, 'Rangpur, Mahiganj Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(552, 'Rangpur, Mitha Pukur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(553, 'Rangpur, Parshuram Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(554, 'Rangpur, Pirgachha', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(555, 'Rangpur, Pirganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(556, 'Rangpur, Rangpur Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(557, 'Rangpur, Tajhat Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(558, 'Rangpur, Taraganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(559, 'Satkhira, Ashashuni', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(560, 'Satkhira, Debhata', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(561, 'Satkhira, Kalaroa', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(562, 'Satkhira, Kaliganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(563, 'Satkhira, Patkelghat Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(564, 'Satkhira, Satkhira Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(565, 'Satkhira, Shyamnagar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(566, 'Satkhira, Tala', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(567, 'Shariatpur, Bhedarganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(568, 'Shariatpur, Damudya', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(569, 'Shariatpur, Gosairhat', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(570, 'Shariatpur, Naria', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(571, 'Shariatpur, Padmasetu Dakshin Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(572, 'Shariatpur, Palong Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(573, 'Shariatpur, Sakhipur Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(574, 'Shariatpur, Shariatpur Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(575, 'Shariatpur, Zajira', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(576, 'Sherpur, Jhenaigati', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(577, 'Sherpur, Nakla', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(578, 'Sherpur, Nalitabari', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(579, 'Sherpur, Sherpur Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(580, 'Sherpur, Sreebardi', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(581, 'Sirajganj, Bangabandhu Setu Paschim Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(582, 'Sirajganj, Belkuchi', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(583, 'Sirajganj, Chauhali', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(584, 'Sirajganj, Chowhali Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(585, 'Sirajganj, Enayetpur Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(586, 'Sirajganj, Kamarkhanda', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(587, 'Sirajganj, Kazipur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(588, 'Sirajganj, Rayganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(589, 'Sirajganj, Salonga Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(590, 'Sirajganj, Shahjadpur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(591, 'Sirajganj, Sirajganj Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(592, 'Sirajganj, Tarash', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(593, 'Sirajganj, Ullah Para', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(594, 'Sunamganj, Bishwambarpur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(595, 'Sunamganj, Chhatak', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(596, 'Sunamganj, Dakshin Sunamganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(597, 'Sunamganj, Derai', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(598, 'Sunamganj, Dharampasha', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(599, 'Sunamganj, Dowarabazar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(600, 'Sunamganj, Jagannathpur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(601, 'Sunamganj, Jamalganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(602, 'Sunamganj, Madheanagar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(603, 'Sunamganj, Madhyanagar Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(604, 'Sunamganj, Shalla', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(605, 'Sunamganj, Sunamganj Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(606, 'Sunamganj, Tahirpur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(607, 'Sylhet, Airport Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(608, 'Sylhet, Balaganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(609, 'Sylhet, Beani Bazar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(610, 'Sylhet, Bishwanath', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(611, 'Sylhet, Companiganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(612, 'Sylhet, Dakshin Surma', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(613, 'Sylhet, Fenchuganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(614, 'Sylhet, Golapganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(615, 'Sylhet, Gowainghat', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(616, 'Sylhet, Jaintapur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(617, 'Sylhet, Jalalabad thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(618, 'Sylhet, Kanaighat', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(619, 'Sylhet, Moglabazar Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(620, 'Sylhet, Osmaninagar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(621, 'Sylhet, Sahporan Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(622, 'Sylhet, Sylhet Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(623, 'Sylhet, Zakiganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(624, 'Tangail, Bangabandhu Purbasetu Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(625, 'Tangail, Basail', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(626, 'Tangail, Bhuanpur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(627, 'Tangail, Delduar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(628, 'Tangail, Dhanbari', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(629, 'Tangail, Ghatail', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(630, 'Tangail, Gopalpur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(631, 'Tangail, Kalihati', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(632, 'Tangail, Madhupur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(633, 'Tangail, Mirzapur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(634, 'Tangail, Nagarpur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(635, 'Tangail, Sakhipur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(636, 'Tangail, Tangail Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(637, 'Thakurgaon, Baliadangi', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(638, 'Thakurgaon, Bhulli Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(639, 'Thakurgaon, Haripur', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(640, 'Thakurgaon, Pirganj', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(641, 'Thakurgaon, Ranishankail', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(642, 'Thakurgaon, Ruhia Thana', '2026-04-06 18:59:53', '2026-04-06 18:59:53'),
(643, 'Thakurgaon, Thakurgaon Sadar', '2026-04-06 18:59:53', '2026-04-06 18:59:53');

-- --------------------------------------------------------

--
-- Table structure for table `destinations`
--

CREATE TABLE `destinations` (
  `id` bigint UNSIGNED NOT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `destinations`
--

INSERT INTO `destinations` (`id`, `location`, `created_at`, `updated_at`) VALUES
(1, 'Dhaka', '2026-03-19 15:55:24', '2026-03-19 15:55:24'),
(2, 'Rangpur', '2026-03-19 15:55:32', '2026-03-19 15:55:32');

-- --------------------------------------------------------

--
-- Table structure for table `destination_rents`
--

CREATE TABLE `destination_rents` (
  `id` bigint UNSIGNED NOT NULL,
  `from` bigint UNSIGNED DEFAULT NULL,
  `to` bigint UNSIGNED DEFAULT NULL,
  `rent` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `destination_rents`
--

INSERT INTO `destination_rents` (`id`, `from`, `to`, `rent`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 6500, '2026-05-09 19:50:47', '2026-05-09 20:00:00'),
(2, 155, 556, 13500, '2026-05-09 19:53:00', '2026-05-09 20:41:05');

-- --------------------------------------------------------

--
-- Table structure for table `divisions`
--

CREATE TABLE `divisions` (
  `id` bigint UNSIGNED NOT NULL,
  `menu_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `section_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date` date DEFAULT NULL,
  `regarding_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `regarding_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `regarding_description` text COLLATE utf8mb4_unicode_ci,
  `terms_conditions` longtext COLLATE utf8mb4_unicode_ci,
  `order` int DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `divisions`
--

INSERT INTO `divisions` (`id`, `menu_title`, `slug`, `section_title`, `reference`, `date`, `regarding_name`, `regarding_email`, `regarding_description`, `terms_conditions`, `order`, `status`, `created_at`, `updated_at`) VALUES
(2, 'Sylhet Division', 'sylhet-division', 'Dhaka to Sylhet Division Rental Rates', 'SRAC/DR/Sy/2026', '2026-04-03', 'Sham Das', 'apondas280@gmail.com', '01611 511 616 (Booking & Support)😊', '<ul><li><strong>1. Fare Coverage:</strong>&nbsp;The quoted fare includes fuel cost and all standard toll charges for the&nbsp;<strong>Sylhet</strong>&nbsp;route.</li><li><strong>2. Rate Variations:</strong>&nbsp;The fare may vary depending on special time, vehicle demand, specific locations, and road conditions.</li><li><strong>3. Holding Charge (Overnight):</strong>&nbsp;An additional BDT 4,000 – 6,000 per day may apply for vehicle staying overnight, depending on vehicle type (e.g.,&nbsp;<strong>Hiace / X- Noah</strong>,&nbsp;<strong>esquire noah 6 seater</strong>, or&nbsp;<strong>Fresh Private car A/C 4 seater</strong>) and situation.</li><li><strong>4. Tax &amp; VAT:</strong>&nbsp;The mentioned fare does not include government tax and VAT. If required, tax and VAT will be added and a revised fare or official bill will be provided.</li><li><strong>5. Estimation &amp; Booking:</strong>&nbsp;The listed fares are for estimation purposes only. To get the exact and final fare, please confirm your booking one day before the required service date.</li><li><strong>6. Requirements:</strong>&nbsp;Before booking, please send your requirements via WhatsApp text message:&nbsp;<strong>📲 +880 1611 511 616</strong></li></ul>', NULL, 1, '2026-04-06 18:48:37', '2026-04-07 07:10:36'),
(3, 'Khulna Division', 'khulna-division', 'Dhaka to Khulna Division Rental Rates', 'SRAC/DR/KH/2026', '2026-04-10', 'Sham Das', 'apondas280@gmail.com', '01611 511 616 (Booking & Support)', '<ul><li><strong>1. Fare Coverage:</strong>&nbsp;The quoted fare includes fuel cost and all standard toll charges for the&nbsp;<strong>Khulna</strong>&nbsp;route.</li><li><strong>2. Rate Variations:</strong>&nbsp;The fare may vary depending on special time, vehicle demand, specific locations, and road conditions.</li><li><strong>3. Holding Charge (Overnight):</strong>&nbsp;An additional BDT 4,000 – 6,000 per day may apply for vehicle staying overnight, depending on vehicle type (e.g.,&nbsp;<strong>Hiace / X- Noah</strong>,&nbsp;<strong>esquire noah 6 seater</strong>, or&nbsp;<strong>Fresh Private car A/C 4 seater</strong>) and situation.</li><li><strong>4. Tax &amp; VAT:</strong>&nbsp;The mentioned fare does not include government tax and VAT. If required, tax and VAT will be added and a revised fare or official bill will be provided.</li><li><strong>5. Estimation &amp; Booking:</strong>&nbsp;The listed fares are for estimation purposes only. To get the exact and final fare, please confirm your booking one day before the required service date.</li><li><strong>6. Requirements:</strong>&nbsp;Before booking, please send your requirements via WhatsApp text message:&nbsp;<strong>📲 +880 1611 511 616</strong></li></ul><p><br></p>', NULL, 1, '2026-04-06 19:27:50', '2026-04-06 19:32:08');

-- --------------------------------------------------------

--
-- Table structure for table `division_rents`
--

CREATE TABLE `division_rents` (
  `id` bigint UNSIGNED NOT NULL,
  `division_id` bigint UNSIGNED DEFAULT NULL,
  `city_id` bigint UNSIGNED NOT NULL,
  `vehicle_id` bigint UNSIGNED DEFAULT NULL,
  `drop_price` int DEFAULT NULL,
  `round_price` int DEFAULT NULL,
  `order` int DEFAULT NULL,
  `status` tinyint(1) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `division_rents`
--

INSERT INTO `division_rents` (`id`, `division_id`, `city_id`, `vehicle_id`, `drop_price`, `round_price`, `order`, `status`, `created_at`, `updated_at`) VALUES
(5, 2, 1, 2, 500, 800, NULL, NULL, '2026-04-06 18:49:46', '2026-04-06 20:02:23'),
(6, 2, 7, 1, 400, 700, NULL, NULL, '2026-04-06 18:49:54', '2026-04-06 19:20:03'),
(7, 2, 2, 1, 400, 900, NULL, NULL, '2026-04-06 19:18:05', '2026-04-06 19:18:05');

-- --------------------------------------------------------

--
-- Table structure for table `drivers`
--

CREATE TABLE `drivers` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` enum('male','female','other') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nid` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `driving_license` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `drivers`
--

INSERT INTO `drivers` (`id`, `name`, `phone`, `email`, `address`, `photo`, `gender`, `nid`, `driving_license`, `created_at`, `updated_at`) VALUES
(1, 'Sammo', '01750756133', 'sammoo@example.com', 'Rangpur, Tatipara', 'upload/drivers/photo/qgwq60Jxf2dQgwamt8U3.webp', 'male', 'upload/drivers/nid/f08hewuIv2gJ29jUUi88.webp', 'upload/drivers/driving_license/XKebnh3tVqnLWXcc1JsS.webp', '2026-04-07 09:07:42', '2026-04-07 09:07:42'),
(2, 'Sham Das', '01820030714', NULL, 'Kamal Kasna', 'upload/drivers/photo/zbbqQSyddfJElnVgIScg.png', 'male', 'upload/drivers/nid/XJZ0McjKrQylPfwQUuDm.png', 'upload/drivers/driving_license/xAyOKtpDIhRwGKSofQCq.png', '2026-04-26 16:06:43', '2026-04-26 16:06:43'),
(3, 'Ram', '01770877493', 'ram@example.com', 'Rangpur', 'upload/drivers/photo/lbAa2vdcgk0wWfEQBdWh.jpg', 'male', 'upload/drivers/nid/wcnHjfJddat3ov0b32uu.jpg', 'upload/drivers/driving_license/gzUBKngHglbsiF3ihsn6.jpg', '2026-06-03 06:53:47', '2026-06-03 06:53:47'),
(4, 'Ram', '01770877492', 'ramdas@example.com', 'Rangpur', 'upload/drivers/photo/N4icvfsrnoXL5MC3wgGy.jpg', 'male', 'upload/drivers/nid/zSS12NQKpzgk44Ij8qnO.jpg', 'upload/drivers/driving_license/OE6I2uROsFcvt2x6XUfU.webp', '2026-06-03 07:02:08', '2026-06-03 07:02:08');

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `id` bigint UNSIGNED NOT NULL,
  `booking_id` bigint UNSIGNED DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `amount` int DEFAULT NULL,
  `date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `expenses`
--

INSERT INTO `expenses` (`id`, `booking_id`, `title`, `amount`, `date`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Electricity Bill', 2700, '2026-05-10', '2026-05-09 22:49:03', '2026-05-09 22:49:03'),
(2, 9, 'Driver Food (Lunch + Dinner)', 600, '2026-05-15', '2026-05-15 19:31:07', '2026-05-15 19:31:07'),
(3, 8, 'Food', 500, '2026-06-03', '2026-06-03 13:04:10', '2026-06-03 13:04:10');

-- --------------------------------------------------------

--
-- Table structure for table `expense_labels`
--

CREATE TABLE `expense_labels` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `amount` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `expense_labels`
--

INSERT INTO `expense_labels` (`id`, `title`, `amount`, `created_at`, `updated_at`) VALUES
(2, 'Food', 500, '2026-05-08 15:51:07', '2026-05-08 15:51:07'),
(3, 'New', NULL, '2026-05-08 16:36:41', '2026-05-08 16:36:41'),
(4, 'CNG', NULL, '2026-05-08 16:41:32', '2026-05-08 16:41:32'),
(5, 'Apple', NULL, '2026-05-08 17:01:40', '2026-05-08 17:01:40'),
(6, 'Demo', NULL, '2026-05-09 21:20:16', '2026-05-09 21:20:16'),
(7, 'Driver Food', NULL, '2026-05-09 21:23:27', '2026-05-09 21:23:27'),
(8, 'Demos New food', NULL, '2026-05-09 21:26:35', '2026-05-09 21:26:35'),
(9, 'Driver Food (Lunch + Dinner)', NULL, '2026-05-09 21:27:02', '2026-05-09 21:27:02');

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
-- Table structure for table `home_sliders`
--

CREATE TABLE `home_sliders` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `img` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `home_sliders`
--

INSERT INTO `home_sliders` (`id`, `title`, `img`, `created_at`, `updated_at`) VALUES
(1, 'Demo', 'upload/home_slider/9BBqXvfRIUTLy2wpNh7e.webp', '2026-05-14 21:17:05', '2026-05-14 21:17:05'),
(2, 'New Slider', 'upload/home_slider/bd6dPl8zQP5Mostfm3xC.jpg', '2026-05-15 17:33:57', '2026-05-15 17:33:57');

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
(4, '2024_11_04_160027_create_vehicle_brands_table', 1),
(5, '2024_11_04_160039_create_vehicle_models_table', 1),
(6, '2024_11_04_162048_create_vehicles_table', 1),
(7, '2024_11_08_181237_create_blogs_table', 1),
(8, '2024_11_12_164631_create_vehicle_rents_table', 1),
(9, '2024_11_13_190755_create_ads_table', 1),
(10, '2024_11_17_163847_create_reviews_table', 1),
(11, '2024_11_24_223129_create_reservations_table', 1),
(12, '2024_12_10_232057_create_payment_options_table', 1),
(13, '2024_12_13_173851_create_destinations_table', 1),
(16, '2024_12_17_010127_create_home_sliders_table', 1),
(18, '2026_04_06_224708_create_divisions_table', 2),
(19, '2026_04_07_001016_create_division_rents_table', 3),
(20, '2026_04_07_142653_create_drivers_table', 4),
(21, '2026_04_22_221513_create_bookings_table', 5),
(22, '2026_05_08_010031_create_expenses_table', 6),
(23, '2026_05_08_010036_create_expense_labels_table', 6),
(24, '2026_05_08_223142_create_booking_expenses_table', 7),
(25, '2026_05_10_013135_create_destination_rents_table', 8),
(26, '2024_12_13_184811_create_quotations_table', 9),
(27, '2026_05_16_145532_create_quotation_columns_table', 9),
(28, '2026_05_16_173506_create_quotation_rows_table', 10),
(29, '2026_06_01_133258_create_our_services_table', 11);

-- --------------------------------------------------------

--
-- Table structure for table `our_services`
--

CREATE TABLE `our_services` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `our_services`
--

INSERT INTO `our_services` (`id`, `title`, `description`, `thumbnail`, `created_at`, `updated_at`) VALUES
(1, 'Wedding Ceremony', 'A small river named Duden flows by their place and supplies it with the necessary regelialia.', 'upload/our_services/9DvPSyvUEQsjtv8anltE.jpg', '2026-06-01 07:46:40', '2026-06-01 07:50:49'),
(3, 'City Transfer\r\n', 'A small river named Duden flows by their place and supplies it with the necessary regelialia.', 'upload/our_services/9DvPSyvUEQsjtv8anltE.jpg', '2026-06-01 07:46:40', '2026-06-01 07:50:49'),
(4, 'Airport Transfer', 'A small river named Duden flows by their place and supplies it with the necessary regelialia.', 'upload/our_services/9DvPSyvUEQsjtv8anltE.jpg', '2026-06-01 07:46:40', '2026-06-01 07:50:49'),
(5, 'Whole City Tour\r\n', 'A small river named Duden flows by their place and supplies it with the necessary regelialia.', 'upload/our_services/9DvPSyvUEQsjtv8anltE.jpg', '2026-06-01 07:46:40', '2026-06-01 07:50:49');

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
-- Table structure for table `payment_options`
--

CREATE TABLE `payment_options` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `banner` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `info` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `optional_info` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payment_options`
--

INSERT INTO `payment_options` (`id`, `title`, `banner`, `info`, `optional_info`, `created_at`, `updated_at`) VALUES
(1, 'Bkash', 'upload/payment_options/puLiA2ruLIaNVg06Y1vZ.webp', 'Personal', '01720030714', '2026-05-15 19:35:03', '2026-05-15 19:35:03');

-- --------------------------------------------------------

--
-- Table structure for table `quotations`
--

CREATE TABLE `quotations` (
  `id` bigint UNSIGNED NOT NULL,
  `menu_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `section_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reference` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `regarding_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `regarding_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `regarding_description` text COLLATE utf8mb4_unicode_ci,
  `terms_conditions` longtext COLLATE utf8mb4_unicode_ci,
  `order` int DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quotations`
--

INSERT INTO `quotations` (`id`, `menu_title`, `slug`, `section_title`, `reference`, `date`, `regarding_name`, `regarding_email`, `regarding_description`, `terms_conditions`, `order`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Drop & Pickup Rent', 'drop-pickup-rent', 'Drop & Pickup Rent', 'SRAC/DR/Sy/2026', '2026-05-16', 'Sham Das', 'apondas280@gmail.com', '01722990087', '<p><strong>This is terms and conditions</strong></p>', NULL, 1, '2026-05-16 10:04:18', '2026-05-16 10:04:18'),
(2, 'Rate for Hiace monthly', 'rate-for-hiace-monthly', 'Quotation for Monthly Rental of Hiace Microbus (11 Seated)', '03/M-H', '2026-05-16', 'Sham Das', 'apondas280@gmail.com', 'This is demo description', '<ol><li class=\"ql-align-justify\"><strong>Duty Days</strong>: Saturday to Thursday (Friday off). Maximum <strong>26 working days</strong> per month.</li><li class=\"ql-align-justify\"><strong>Duty Hours</strong>: <strong>10 hours</strong> per day. Overtime: <strong>BDT 60/hour</strong>.</li><li class=\"ql-align-justify\"><strong>Driver\'s Meal</strong>: Lunch - <strong>BDT 150/day</strong>. Dinner cost required if duty continues after 9 PM.</li><li class=\"ql-align-justify\"><strong>Fuel &amp; Toll</strong>: Client will bear <strong>fuel, bridge tolls, ferries, and parking charges</strong>.</li><li class=\"ql-align-justify\"><strong>Start-up Fuel</strong>: Client should provide <strong>30 liters of octane</strong> per month for standby use.</li><li class=\"ql-align-justify\"><strong>Extra Usage</strong>: Usage beyond 26 days will be charged at the daily rental rate.</li><li class=\"ql-align-justify\"><strong>Night Restriction</strong>: Vehicle cannot be used between <strong>11:00 PM and 6:00 AM</strong>.</li><li class=\"ql-align-justify\"><strong>Out-of-Dhaka</strong>: Additional <strong>BDT 1,000/night</strong> for night stay outside Dhaka.</li><li class=\"ql-align-justify\"><strong>Payment</strong>: Monthly rent must be paid <strong>in advance</strong> via bank or cash.</li><li class=\"ql-align-justify\"><strong>Tax/VAT</strong>: All prices are <strong>exclusive of VAT and taxes</strong>.</li><li class=\"ql-align-justify\"><strong>Notification</strong>: Contract changes require at least <strong>1 month advance notice</strong>.</li></ol>', NULL, 1, '2026-05-16 13:06:02', '2026-05-16 13:06:02');

-- --------------------------------------------------------

--
-- Table structure for table `quotation_columns`
--

CREATE TABLE `quotation_columns` (
  `id` bigint UNSIGNED NOT NULL,
  `quotation_id` bigint UNSIGNED DEFAULT NULL,
  `parent_id` bigint UNSIGNED DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order` int DEFAULT NULL,
  `status` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quotation_columns`
--

INSERT INTO `quotation_columns` (`id`, `quotation_id`, `parent_id`, `title`, `slug`, `order`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'Vehicle Type', 'vehicle-type', 1, 1, '2026-05-16 12:51:27', '2026-05-16 13:14:18'),
(2, 1, NULL, 'Model', 'model', 2, 1, '2026-05-16 12:51:44', '2026-05-16 13:14:18'),
(3, 1, NULL, 'Within Dhaka', 'within-dhaka', 3, 1, '2026-05-16 12:52:11', '2026-05-16 13:14:18'),
(4, 1, 3, 'Body Rent', 'body-rent', 1, 1, '2026-05-16 12:52:11', '2026-05-16 13:18:42'),
(5, 1, 3, 'Package (80 KM)', 'package-80-km', 2, 1, '2026-05-16 12:52:11', '2026-05-16 13:18:42'),
(6, 1, NULL, 'Outside Dhakas', 'outside-dhakas', 4, 1, '2026-05-16 12:52:51', '2026-05-16 13:14:18'),
(7, 1, 6, 'Body Rent', 'body-rent', 3, 1, '2026-05-16 12:53:10', '2026-05-16 13:18:42'),
(8, 1, 6, 'Package (150 KM)', 'package-150-km', 4, 1, '2026-05-16 12:53:10', '2026-05-16 13:18:42'),
(10, 1, NULL, 'Fuel Cost/KM', 'fuel-costkm', 5, 1, '2026-05-16 13:02:25', '2026-05-16 13:14:18'),
(11, 1, 10, 'Gas (m3/43)', 'gas-m343', 5, 1, '2026-05-16 13:02:46', '2026-05-16 13:18:42'),
(12, 1, 10, 'Octane (L/130)', 'octane-l130', 6, 1, '2026-05-16 13:02:46', '2026-05-16 13:18:42'),
(14, 2, NULL, 'Vehicle Type', 'vehicle-type', 0, 1, '2026-05-16 13:06:24', '2026-05-16 13:06:24'),
(15, 2, NULL, 'Model', 'model', 0, 1, '2026-05-16 13:06:32', '2026-05-16 13:06:32'),
(16, 2, NULL, 'Monthly Rent', 'monthly-rent', 0, 1, '2026-05-16 13:06:39', '2026-05-16 13:06:53'),
(17, 2, NULL, 'Fuel Cost Per Km', 'fuel-cost-per-km', 0, 1, '2026-05-16 13:06:56', '2026-05-16 13:06:56');

-- --------------------------------------------------------

--
-- Table structure for table `quotation_rows`
--

CREATE TABLE `quotation_rows` (
  `id` bigint UNSIGNED NOT NULL,
  `quotation_id` bigint UNSIGNED NOT NULL,
  `values` json NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `quotation_rows`
--

INSERT INTO `quotation_rows` (`id`, `quotation_id`, `values`, `created_at`, `updated_at`) VALUES
(1, 1, '{\"1\": \"Hiace Microbus (Old Shape)\", \"2\": \"2004-2007\", \"4\": \"3,500/-\", \"5\": \"4,500/-\", \"7\": \"4,500/-\", \"8\": \"5,500/-\", \"11\": \"15/-\", \"12\": \"18/-\", \"13\": \"check\"}', '2026-05-16 13:03:52', '2026-05-16 13:04:28'),
(2, 2, '{\"14\": \"Hiace, Dual A/C\", \"15\": \"2009-2010\", \"16\": \"60,000/-\", \"17\": \"CNG: 14/- | Oct: 20/-\"}', '2026-05-16 13:07:24', '2026-05-16 13:07:24');

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `id` bigint UNSIGNED NOT NULL,
  `vehicle_id` bigint UNSIGNED DEFAULT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `rent_id` bigint UNSIGNED DEFAULT NULL,
  `pick_up_location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pick_up_time` datetime DEFAULT NULL,
  `drop_off_location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `needs_borrowing` tinyint(1) NOT NULL DEFAULT '0',
  `borrowed_from` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `borrowed_car_license_plate` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `vehicle_id` bigint UNSIGNED DEFAULT NULL,
  `rating` int DEFAULT NULL,
  `comment` longtext COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
('0xVPnvUyioq0YgikgEGH8PZy1aXRyoivnPifr2rn', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiQU9SbkVGV3ZqUDRHb2F2ZzdhbTRwTDBWdEt2NHhNS1RrWWJKbWV6biI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjU1OiJodHRwOi8vbG9jYWxob3N0L3Byb2plY3RzL2Nhci9hZG1pbi9yZXNlcnZhdGlvbnMvZWRpdC84Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1780495150),
('mgP5RZnkZWaTqZ4bUmpmYw4TaedwTticD4T6zyfq', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiaGpPSURnWG5JaHI3M1VDVGJ0akZ3M281QUNkSjlPQjQ1SkxPR1hrdSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NTY6Imh0dHA6Ly9sb2NhbGhvc3QvcHJvamVjdHMvY2FyL2FkbWluL3Jlc2VydmF0aW9ucy9lZGl0LzExIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1782936282),
('Ra3eHPCxyska1foi1xjNQJQYw2zWGoo8XZNnukpp', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiVTVVV3V5WExraVVzeVpZdDNWRUNMOTkzdlZiQ1NYYnV0dlUyU28xaCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NTY6Imh0dHA6Ly9sb2NhbGhvc3QvcHJvamVjdHMvY2FyL2FkbWluL3Jlc2VydmF0aW9ucy9lZGl0LzExIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1782384142);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint UNSIGNED NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `value` longtext COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `type`, `value`, `created_at`, `updated_at`) VALUES
(1, 'system_title', 'My System', NULL, '2026-06-03 06:52:16'),
(2, 'system_email', 'admin@example.com', NULL, '2026-06-03 06:52:16'),
(3, 'system_phone', '+8801750756133', NULL, '2026-06-03 06:52:16'),
(4, 'slogan', 'Best service in town check', NULL, '2026-06-03 06:52:16'),
(5, 'time', '9 AM - 6 PM', NULL, NULL),
(6, 'address', 'Rangpur, Bangladesh', NULL, NULL),
(7, 'facebook', 'https://facebook.com/example', NULL, '2026-06-03 06:52:16'),
(8, 'linkedin', 'https://linkedin.com/company/example', NULL, '2026-06-03 06:52:16'),
(9, 'twitter', 'https://twitter.com/example', NULL, '2026-06-03 06:52:16'),
(10, 'instagram', 'https://instagram.com/example', NULL, '2026-06-03 06:52:16'),
(11, 'whatsapp', '+8801750756133', NULL, '2026-06-03 06:52:16'),
(12, 'map_api', 'AIzaSyExampleKey123456', NULL, '2026-06-03 06:52:16'),
(13, 'owner_one_info', 'AIzaSyExampleKey123456', NULL, '2026-05-14 21:08:54'),
(14, 'owner_one_photo', 'upload/system/owner/VzxCLOipJ76a9DlBdWdJ.jpg', NULL, '2026-05-14 21:08:54'),
(15, 'owner_two_info', 'AIzaSyExampleKey123456', NULL, '2026-05-14 21:08:54'),
(16, 'owner_two_photo', 'upload/system/owner/h1vymjaLke2jTaTToIQp.jpg', NULL, '2026-05-14 21:08:54'),
(17, 'legal_docs', '[\"upload\\/legal_docs\\/W3A2MiEYvjPfOt3DXvyY.png\",\"upload\\/legal_docs\\/1gQXWQp9yAIJd0JNVHJJ.png\",\"upload\\/legal_docs\\/Tyapf38O8uvlECvhKCxc.png\"]', NULL, '2026-05-14 21:11:52'),
(18, 'logo', 'upload/system/logo/rKQLlMBRg5xTsR4YLrGI.webp', NULL, '2026-05-14 21:11:23'),
(19, 'favicon', 'upload/system/favicon/HGwy6VtU20jpD64K0LaN.webp', NULL, '2026-05-14 21:11:32'),
(20, 'about_us', 'this is about us section', NULL, '2026-05-14 21:13:12'),
(21, 'privacy_policy', 'this is about policy section', NULL, '2026-05-14 21:13:12'),
(22, 'terms_and_conditions', 'this is about conditions section', NULL, '2026-05-14 21:13:12'),
(23, 'smtp_transport', 'smtp', NULL, NULL),
(24, 'smtp_url', '', NULL, NULL),
(25, 'smtp_host', 'smtp.gmail.com', NULL, NULL),
(26, 'smtp_port', '587', NULL, NULL),
(27, 'smtp_encryption', 'tls', NULL, NULL),
(28, 'smtp_username', 'admin@example.com', NULL, NULL),
(29, 'smtp_password', 'secret123', NULL, NULL),
(30, 'footer_text', 'this is simple footer design', NULL, NULL),
(31, 'about_title', 'This is about title', NULL, '2026-06-01 07:27:24'),
(32, 'about_description', 'this is a simple description where user can write', NULL, '2026-06-01 07:27:24'),
(33, 'about_thumb', 'upload/system/about/0aXX7P1CQoRqyoKQMprf.jpg', NULL, '2026-06-01 07:27:24');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nid` json DEFAULT NULL,
  `passport` json DEFAULT NULL,
  `license` json DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `phone`, `dob`, `address`, `photo`, `nid`, `passport`, `license`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Sham Das', 'admin@example.com', 'admin', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-19 15:54:22', '$2y$12$dHfqbeYdpgWWeQM1sKZJQuRc8X0.d38/YheLlTd50WQwoGHpLiA5i', NULL, '2026-03-19 15:53:57', '2026-03-19 15:53:57');

-- --------------------------------------------------------

--
-- Table structure for table `vehicles`
--

CREATE TABLE `vehicles` (
  `id` bigint UNSIGNED NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `model_id` bigint UNSIGNED DEFAULT NULL,
  `year` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `chassis_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `license_plate` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `seating_capacity` int DEFAULT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci,
  `transmission` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fuel` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `features` json DEFAULT NULL,
  `thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gallery` json DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vehicles`
--

INSERT INTO `vehicles` (`id`, `code`, `model_id`, `year`, `chassis_number`, `license_plate`, `seating_capacity`, `description`, `transmission`, `fuel`, `status`, `features`, `thumbnail`, `gallery`, `created_at`, `updated_at`) VALUES
(1, 'yMAiGW4tpLGKWFqUdyJG', 1, '2010', '09876543wsazxcfg', 'iuhdsg', 8, '', NULL, NULL, NULL, '{\"gps\": true, \"fuel\": \"\", \"roof_rack\": true, \"sound_system\": true, \"transmission\": \"\", \"air_condition\": true}', 'upload/vehicle/thumbnail/kUm0sUQiutZ9JNjvPuE0.webp', NULL, '2026-03-19 15:58:55', '2026-05-14 20:37:52'),
(2, 'yMAiGW4tpLGKWFqUdyJS', 1, '2015', '09876543wsazxcfs', 'iuhdsaasasa', 8, '', 'auto', 'lpg', NULL, '{\"gps\": true, \"roof_rack\": true, \"sound_system\": true, \"air_condition\": true}', 'upload/vehicle/thumbnail/kUm0sUQiutZ9JNjvPuE0.webp', NULL, '2026-03-19 15:58:55', '2026-05-14 20:39:03'),
(3, '1svDcu69ZivNSsOp5j8r', 1, '2019', 'XMKLS32JNKJN9', 'this_is_a_license', 10, 'this is description', 'manual', 'lpg', NULL, '{\"gps\": true, \"roof_rack\": true, \"sound_system\": true, \"air_condition\": true}', 'upload/vehicle/thumbnail/qTgrIDAFTmdzedxAspPT.webp', '[\"upload/vehicle/gallery/VcqYMCyLT0cSVpPXaWFL.webp\", \"upload/vehicle/gallery/Zyd51X6ykH6VZfMwXdZu.webp\", \"upload/vehicle/gallery/DChLhhuAuvZ6DWv69WoZ.webp\", \"upload/vehicle/gallery/61EfdBBUjH21ppYEG0uS.jpg\", \"upload/vehicle/gallery/nKjXKcnvu0l3ncsljHHj.webp\", \"upload/vehicle/gallery/jEzCQ9unaYgzXmSlbebW.jpg\", \"upload/vehicle/gallery/wAYrGRmKamQ1lZ9qA7Is.jpg\"]', '2026-05-14 20:47:01', '2026-05-14 20:55:14');

-- --------------------------------------------------------

--
-- Table structure for table `vehicle_brands`
--

CREATE TABLE `vehicle_brands` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vehicle_brands`
--

INSERT INTO `vehicle_brands` (`id`, `title`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'BMW', 'bmw', '2026-03-19 15:57:24', '2026-03-19 15:57:24');

-- --------------------------------------------------------

--
-- Table structure for table `vehicle_models`
--

CREATE TABLE `vehicle_models` (
  `id` bigint UNSIGNED NOT NULL,
  `brand_id` bigint UNSIGNED DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `vehicle_models`
--

INSERT INTO `vehicle_models` (`id`, `brand_id`, `title`, `slug`, `created_at`, `updated_at`) VALUES
(1, 1, '2009', '2009', '2026-03-19 15:57:34', '2026-03-19 15:57:34');

-- --------------------------------------------------------

--
-- Table structure for table `vehicle_rents`
--

CREATE TABLE `vehicle_rents` (
  `id` bigint UNSIGNED NOT NULL,
  `vehicle_id` bigint UNSIGNED DEFAULT NULL,
  `period` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rent` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ads`
--
ALTER TABLE `ads`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `blogs_author_id_foreign` (`author_id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `booking_expenses`
--
ALTER TABLE `booking_expenses`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `destinations`
--
ALTER TABLE `destinations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `destination_rents`
--
ALTER TABLE `destination_rents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `divisions`
--
ALTER TABLE `divisions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `division_rents`
--
ALTER TABLE `division_rents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `drivers`
--
ALTER TABLE `drivers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `expense_labels`
--
ALTER TABLE `expense_labels`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `home_sliders`
--
ALTER TABLE `home_sliders`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `our_services`
--
ALTER TABLE `our_services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payment_options`
--
ALTER TABLE `payment_options`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `quotations`
--
ALTER TABLE `quotations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `quotation_columns`
--
ALTER TABLE `quotation_columns`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `quotation_rows`
--
ALTER TABLE `quotation_rows`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reservations_vehicle_id_foreign` (`vehicle_id`),
  ADD KEY `reservations_user_id_foreign` (`user_id`),
  ADD KEY `reservations_rent_id_foreign` (`rent_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reviews_user_id_foreign` (`user_id`),
  ADD KEY `reviews_vehicle_id_foreign` (`vehicle_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `vehicles`
--
ALTER TABLE `vehicles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vehicles_model_id_foreign` (`model_id`);

--
-- Indexes for table `vehicle_brands`
--
ALTER TABLE `vehicle_brands`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vehicle_models`
--
ALTER TABLE `vehicle_models`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vehicle_models_brand_id_foreign` (`brand_id`);

--
-- Indexes for table `vehicle_rents`
--
ALTER TABLE `vehicle_rents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `vehicle_rents_vehicle_id_foreign` (`vehicle_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ads`
--
ALTER TABLE `ads`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `booking_expenses`
--
ALTER TABLE `booking_expenses`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=644;

--
-- AUTO_INCREMENT for table `destinations`
--
ALTER TABLE `destinations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `destination_rents`
--
ALTER TABLE `destination_rents`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `divisions`
--
ALTER TABLE `divisions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `division_rents`
--
ALTER TABLE `division_rents`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `drivers`
--
ALTER TABLE `drivers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `expense_labels`
--
ALTER TABLE `expense_labels`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `home_sliders`
--
ALTER TABLE `home_sliders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `our_services`
--
ALTER TABLE `our_services`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `payment_options`
--
ALTER TABLE `payment_options`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `quotations`
--
ALTER TABLE `quotations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `quotation_columns`
--
ALTER TABLE `quotation_columns`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `quotation_rows`
--
ALTER TABLE `quotation_rows`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `vehicles`
--
ALTER TABLE `vehicles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `vehicle_brands`
--
ALTER TABLE `vehicle_brands`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `vehicle_models`
--
ALTER TABLE `vehicle_models`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `vehicle_rents`
--
ALTER TABLE `vehicle_rents`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `blogs`
--
ALTER TABLE `blogs`
  ADD CONSTRAINT `blogs_author_id_foreign` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_rent_id_foreign` FOREIGN KEY (`rent_id`) REFERENCES `vehicle_rents` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reservations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reservations_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vehicles`
--
ALTER TABLE `vehicles`
  ADD CONSTRAINT `vehicles_model_id_foreign` FOREIGN KEY (`model_id`) REFERENCES `vehicle_models` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vehicle_models`
--
ALTER TABLE `vehicle_models`
  ADD CONSTRAINT `vehicle_models_brand_id_foreign` FOREIGN KEY (`brand_id`) REFERENCES `vehicle_brands` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `vehicle_rents`
--
ALTER TABLE `vehicle_rents`
  ADD CONSTRAINT `vehicle_rents_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
