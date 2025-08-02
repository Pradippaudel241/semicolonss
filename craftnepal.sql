-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Aug 02, 2025 at 12:38 AM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `craftnepal`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

DROP TABLE IF EXISTS `admin`;
CREATE TABLE IF NOT EXISTS `admin` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(1000) NOT NULL,
  `password` varchar(200) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `email`, `password`) VALUES
(1, 'admin123@gmail.com', 'admin@12345'),
(2, 'admin123@gmail.com', 'admin@12345');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

DROP TABLE IF EXISTS `courses`;
CREATE TABLE IF NOT EXISTS `courses` (
  `course_id` int NOT NULL AUTO_INCREMENT,
  `course_name` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `status` enum('critical','endangered') NOT NULL,
  `location` varchar(100) NOT NULL,
  `masters_left` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`course_id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`course_id`, `course_name`, `description`, `status`, `location`, `masters_left`, `created_at`) VALUES
(1, 'Tharu Basketry', 'Traditional basket weaving by the Tharu community, at risk of extinction.', 'critical', 'Terai, Southern Nepal', 10, '2025-08-01 14:12:44'),
(2, 'Traditional Woodcarving', 'Intricate woodcarving techniques from Bhaktapur.', 'critical', 'Bhaktapur, Kathmandu Valley', 15, '2025-08-01 14:12:44'),
(3, 'Lokta Paper Making', 'Ancient paper-making using Lokta plants, now reaching global markets.', 'endangered', 'Dolakha, Central Nepal', 47, '2025-08-01 14:12:44'),
(4, 'Pauwa (Paubha) Painting', 'Traditional Newari religious painting, a cultural treasure.', 'critical', 'Kathmandu Valley', 12, '2025-08-01 14:12:44'),
(5, 'Yak Hide Crafting', 'Unique crafting using yak hide in the Himalayas.', 'critical', 'Himalayan Region, Nepal', 8, '2025-08-01 14:12:44'),
(6, 'Shamanic Craft Objects', 'Sacred objects crafted by shamans in Eastern Nepal.', 'critical', 'Eastern Nepal', 9, '2025-08-01 14:12:44');

-- --------------------------------------------------------

--
-- Table structure for table `course_requests`
--

DROP TABLE IF EXISTS `course_requests`;
CREATE TABLE IF NOT EXISTS `course_requests` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `user_email` varchar(100) NOT NULL,
  `course_id` int NOT NULL,
  `course_name` varchar(100) NOT NULL,
  `request_type` varchar(50) NOT NULL,
  `user_category` varchar(50) NOT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `course_requests`
--

INSERT INTO `course_requests` (`id`, `user_id`, `user_email`, `course_id`, `course_name`, `request_type`, `user_category`, `status`, `created_at`) VALUES
(1, 1, 'gokarnashrestha15@gmail.com', 1, 'Tharu Basketry', 'subscribe', 'general', 'pending', '2025-08-01 15:10:33');

-- --------------------------------------------------------

--
-- Table structure for table `priority_users`
--

DROP TABLE IF EXISTS `priority_users`;
CREATE TABLE IF NOT EXISTS `priority_users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `password` varchar(255) NOT NULL,
  `location` varchar(50) NOT NULL,
  `category` varchar(50) NOT NULL,
  `craft_training` varchar(50) NOT NULL,
  `reason` text NOT NULL,
  `government_id_path` varchar(255) DEFAULT NULL,
  `disability_cert_path` varchar(255) DEFAULT NULL,
  `minority_doc_path` varchar(255) DEFAULT NULL,
  `verification_status` enum('pending','verified','rejected') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `password` varchar(255) NOT NULL,
  `location` varchar(50) NOT NULL,
  `craft_interest` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `phone`, `password`, `location`, `craft_interest`, `created_at`) VALUES
(1, 'Gokarna Shrestha', 'gokarnashrestha15@gmail.com', '9801234569', '$2y$10$BrHf74etRnCo5EmSnqVJbOnghQyHE1iG4VESVVVbTbBoLeg4LD29i', 'kathmandu', 'bamboo-crafts', '2025-07-31 10:46:26'),
(2, 'pradip paudel', 'paudelpradip241@gmail.com', '9808778188', '$2y$10$jBFUDMCRkFPv/vPpgydVEeWYx7n0APir0E.L9/yUnPD.ELA11M5Xy', 'other', 'dhaka-weaving', '2025-08-01 05:09:13');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
