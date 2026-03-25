-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jan 23, 2026 at 12:01 PM
-- Server version: 8.4.7
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `city_administration_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `approval_logs`
--

DROP TABLE IF EXISTS `approval_logs`;
CREATE TABLE IF NOT EXISTS `approval_logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `member_id` int NOT NULL,
  `approved_by` int NOT NULL,
  `decision` enum('approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL,
  `decision_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `member_id` (`member_id`),
  KEY `approved_by` (`approved_by`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `approval_logs`
--

INSERT INTO `approval_logs` (`id`, `member_id`, `approved_by`, `decision`, `decision_date`) VALUES
(1, 3, 5, 'approved', '2026-01-23 11:49:28'),
(2, 3, 5, 'approved', '2026-01-23 11:51:19');

-- --------------------------------------------------------

--
-- Table structure for table `kebeles`
--

DROP TABLE IF EXISTS `kebeles`;
CREATE TABLE IF NOT EXISTS `kebeles` (
  `id` int NOT NULL AUTO_INCREMENT,
  `kebele_number` int NOT NULL,
  `subcity_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `subcity_id` (`subcity_id`)
) ENGINE=MyISAM AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kebeles`
--

INSERT INTO `kebeles` (`id`, `kebele_number`, `subcity_id`) VALUES
(1, 1, 1),
(2, 2, 1),
(3, 3, 1),
(4, 4, 2),
(5, 5, 2),
(6, 11, 2),
(7, 12, 2),
(8, 6, 3),
(9, 7, 3),
(10, 8, 3),
(11, 9, 3),
(12, 10, 3),
(13, 13, 4),
(14, 14, 4),
(15, 15, 4),
(16, 17, 4),
(17, 16, 5),
(18, 18, 5),
(19, 19, 6),
(20, 20, 6);

-- --------------------------------------------------------

--
-- Table structure for table `kebele_members`
--

DROP TABLE IF EXISTS `kebele_members`;
CREATE TABLE IF NOT EXISTS `kebele_members` (
  `id` int NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gender` enum('Male','Female') COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kebele_id` int NOT NULL,
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `registered_by` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `house_no` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `birth_place` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `education_status` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `kebele_id` (`kebele_id`),
  KEY `registered_by` (`registered_by`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kebele_members`
--

INSERT INTO `kebele_members` (`id`, `full_name`, `gender`, `phone`, `kebele_id`, `status`, `registered_by`, `created_at`, `photo`, `address`, `house_no`, `birth_place`, `education_status`) VALUES
(1, 'abebe', 'Male', '1234567890', 2, 'pending', 4, '2026-01-23 10:41:54', NULL, NULL, NULL, NULL, NULL),
(2, 'alem', 'Male', '1234567890', 2, 'pending', 4, '2026-01-23 11:42:58', NULL, 'MARAKI', '1234', 'gondar', 'Masters'),
(3, 'YEABSRA ZEWDU ALEMAY', 'Female', '0989069804', 2, 'approved', 4, '2026-01-23 11:49:02', '1769168942_photo_2026-01-04_19-16-04.jpg', 'MARAKI', '1234', 'gondar', 'Degree');

-- --------------------------------------------------------

--
-- Table structure for table `subcities`
--

DROP TABLE IF EXISTS `subcities`;
CREATE TABLE IF NOT EXISTS `subcities` (
  `id` int NOT NULL AUTO_INCREMENT,
  `subcity_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subcities`
--

INSERT INTO `subcities` (`id`, `subcity_name`) VALUES
(1, 'Fasil'),
(2, 'Jantekel'),
(3, 'Arada'),
(4, 'Zoble'),
(5, 'Maraki'),
(6, 'Azezo');

-- --------------------------------------------------------

--
-- Table structure for table `system_logs`
--

DROP TABLE IF EXISTS `system_logs`;
CREATE TABLE IF NOT EXISTS `system_logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `action` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `action_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('super_admin','city_admin','subcity_admin','kebele_admin') COLLATE utf8mb4_unicode_ci NOT NULL,
  `subcity_id` int DEFAULT NULL,
  `kebele_id` int DEFAULT NULL,
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  KEY `subcity_id` (`subcity_id`),
  KEY `kebele_id` (`kebele_id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `username`, `password`, `role`, `subcity_id`, `kebele_id`, `status`, `created_at`) VALUES
(2, 'super admin', 'super', '$2y$10$pSO2UX12S.oPhRHStYLIaeE5egFItfreZwOSQ5o1EkQ2AIoJ0b.GG', 'super_admin', NULL, NULL, 'active', '2026-01-23 10:27:06'),
(4, 'selam alemu', 'selam', '$2y$10$h05RgWDPcay2GmLUHO27Ku6rIDW3qK/AnFmracYHuvbPH/rWSJy4.', 'kebele_admin', 1, 2, 'active', '2026-01-23 10:38:04'),
(5, 'fasil', 'fasil', '$2y$10$2iwfiw8casu6NDq//UMf0elnoraLapVBEttDpBbbrB7QLMOy0lH4i', 'subcity_admin', 1, 1, 'active', '2026-01-23 10:43:29'),
(6, 'city admin', 'city', '$2y$10$WkiNAXrNOeHow018E3vQEeFzFvfeen.T0SpJn.ZYZ.qLUreU64Bn6', 'city_admin', NULL, NULL, 'active', '2026-01-23 10:45:19'),
(7, 'subcity', 'subcity', '$2y$10$yqZkHduqGdjW4/Zi9Eu4aOsugkuFxD0agSpy11LUNlMkLBDjwWMHm', 'subcity_admin', 1, NULL, 'active', '2026-01-23 11:36:13');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
