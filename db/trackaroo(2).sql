-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Oct 17, 2025 at 09:06 AM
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
-- Database: `trackaroo`
--

-- --------------------------------------------------------

--
-- Table structure for table `add_routes`
--

CREATE TABLE `add_routes` (
  `id` int(11) NOT NULL,
  `route_number` varchar(50) NOT NULL,
  `route` varchar(50) NOT NULL,
  `time` varchar(50) NOT NULL,
  `bus_number` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `latitude` double DEFAULT 12.9716,
  `longitude` double DEFAULT 77.5946
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `add_routes`
--

INSERT INTO `add_routes` (`id`, `route_number`, `route`, `time`, `bus_number`, `created_at`, `latitude`, `longitude`) VALUES
(0, 'R102', 'Main Street to uptown', '07:45 AM', 'BUS145', '2025-06-15 08:05:34', 12.9716, 77.5946),
(0, 'R102', 'Main Street to uptown', '07:45 AM', 'BUS145', '2025-06-15 08:05:34', 12.9716, 77.5946),
(0, 'R103', 'Maintown to uptown', '07:45 AM', 'BUS146', '2025-06-16 03:36:46', 12.9716, 77.5946),
(0, 'R104', 'Oragadam to Redhills', '07:45 AM', 'BUS147', '2025-08-17 05:51:48', 12.9716, 77.5946),
(0, 'R105', 'Pudhur to Redhills', '7.30 AM', 'BUS147', '2025-09-11 14:08:24', 12.9716, 77.5946),
(0, 'R106', 'Ambattur Ot to Thatchur', '7.50 AM', 'BUS148', '2025-09-11 14:10:34', 12.9716, 77.5946),
(0, 'R108', 'Ayyapakam to poonamalle', '7.50 AM', 'BUS123', '2025-09-15 02:47:13', 12.9716, 77.5946);

-- --------------------------------------------------------

--
-- Table structure for table `admin_contacts`
--

CREATE TABLE `admin_contacts` (
  `id` int(11) NOT NULL,
  `transport` varchar(15) DEFAULT NULL,
  `admin` varchar(15) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_contacts`
--

INSERT INTO `admin_contacts` (`id`, `transport`, `admin`, `created_at`) VALUES
(1, '9944199664', '7200920730', '2025-09-20 13:26:35');

-- --------------------------------------------------------

--
-- Table structure for table `admin_otp`
--

CREATE TABLE `admin_otp` (
  `id` int(11) NOT NULL,
  `admin_id` varchar(50) NOT NULL,
  `otp` varchar(10) NOT NULL,
  `expiry` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_otp`
--

INSERT INTO `admin_otp` (`id`, `admin_id`, `otp`, `expiry`, `created_at`) VALUES
(1, 'admin005', '802874', '2025-08-16 08:23:16', '2025-08-16 06:18:16');

-- --------------------------------------------------------

--
-- Table structure for table `admin_signup`
--

CREATE TABLE `admin_signup` (
  `id` int(11) NOT NULL,
  `admin_id` varchar(50) NOT NULL,
  `phone_number` varchar(15) DEFAULT NULL,
  `admin_email` varchar(255) DEFAULT NULL,
  `password` varchar(225) NOT NULL,
  `created_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_signup`
--

INSERT INTO `admin_signup` (`id`, `admin_id`, `phone_number`, `admin_email`, `password`, `created_at`) VALUES
(0, 'admin001', NULL, NULL, '$2y$10$2e2N9Ly5k69fmhRj3VHd0O5PyTeNsX1IlOVmmJB9PfE4moaikGauu', '2025-06-15 07:54:02.184160'),
(0, 'admin002', '+1234567890', NULL, '$2y$10$8kOj4pbFXKreYasr1NBWVuaSr7wjaPFlNAO43f8Vr2jPAPvqsFfTO', '2025-08-10 15:39:46.796321'),
(0, 'admin003', '7200920730', NULL, '$2y$10$0T9zuRup5XU5/v.12Jy3tuVAQGrYSoQL6ka1PKwFNRKmjyEdor/3S', '2025-08-16 06:12:14.316211'),
(0, 'admin004', '7200920730', NULL, '$2y$10$b.eZEiJkoMlKh3Rq/PznBu9rTa2NtUXKsZqw5gIsWooR1ejF42jsW', '2025-08-16 06:13:14.121386'),
(0, 'admin005', '9876543210', 'yeshvikaa1212@gmail.com', '$2y$10$0lzKRJZAXIe6Trh6waGCneIyPluZgVSfejYJ3Y1k9gRUn9u8EPovy', '2025-09-08 05:04:08.556859'),
(0, 'admin006', '7200920730', 'yeshvikaahari@gmail.com', '$2y$10$S/x9f1Wj7CzH1.nUarqd4uF392XHJFdgFOJXLwe2N//RpKPopHX.a', '2025-09-10 16:59:05.923954');

-- --------------------------------------------------------

--
-- Table structure for table `assign_driver_3`
--

CREATE TABLE `assign_driver_3` (
  `id` int(11) NOT NULL,
  `route_number` varchar(50) NOT NULL,
  `driver_id` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `assign_driver_3`
--

INSERT INTO `assign_driver_3` (`id`, `route_number`, `driver_id`) VALUES
(0, 'R104', 'D124'),
(0, 'R105', 'D124'),
(0, 'R106', 'D125'),
(0, 'R108', 'D126'),
(0, 'R103', 'D127'),
(0, 'R102', 'D124');

-- --------------------------------------------------------

--
-- Table structure for table `assign_driver_contacts`
--

CREATE TABLE `assign_driver_contacts` (
  `id` int(11) NOT NULL,
  `phone_number` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `assign_driver_contacts`
--

INSERT INTO `assign_driver_contacts` (`id`, `phone_number`) VALUES
(0, '9876543210');

-- --------------------------------------------------------

--
-- Table structure for table `attendance_log`
--

CREATE TABLE `attendance_log` (
  `id` int(11) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `student_name` varchar(100) NOT NULL,
  `status` enum('boarded','departed') NOT NULL,
  `bus_number` varchar(20) NOT NULL,
  `timestamp` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance_log`
--

INSERT INTO `attendance_log` (`id`, `student_id`, `student_name`, `status`, `bus_number`, `timestamp`) VALUES
(1, 'S1234', 'Asha Rao', 'boarded', 'BUS145', '2025-08-17 11:07:12'),
(2, 'S1234', 'Asha Rao', 'boarded', 'BUS145', '2025-08-17 11:09:00'),
(3, 'S1234', 'Asha Rao', 'boarded', 'BUS145', '2025-08-17 11:11:02'),
(4, 'S1234', 'Asha Rao', 'boarded', 'BUS145', '2025-08-17 11:16:22'),
(5, 'S1238', 'yeshvikaa', 'boarded', 'BUS147', '2025-08-17 11:27:09'),
(6, 'S1238', 'yeshvikaa', 'boarded', 'BUS147', '2025-08-18 10:38:30'),
(7, '192224186', 'Yeshvikaa.H', 'boarded', 'N/A', '2025-09-24 16:50:35'),
(8, '192224186', 'Yeshvikaa.H', 'boarded', 'N/A', '2025-09-24 16:54:43'),
(9, '192224186', 'Yeshvikaa.H', 'boarded', 'N/A', '2025-09-24 17:16:13'),
(10, '192224186', 'Yeshvikaa.H', 'boarded', 'N/A', '2025-09-24 17:16:15'),
(11, '192224186', 'Yeshvikaa.H', 'boarded', 'N/A', '2025-09-24 17:18:01'),
(12, '192224186', 'Yeshvikaa.H', 'boarded', 'N/A', '2025-09-24 17:18:03'),
(13, '192224186', 'Yeshvikaa.H', 'boarded', 'N/A', '2025-09-24 17:22:09'),
(14, '192224186', 'Yeshvikaa.H', 'boarded', 'N/A', '2025-09-24 17:22:12'),
(15, '192224186', 'Yeshvikaa.H', 'boarded', 'N/A', '2025-09-24 17:30:36'),
(16, '192224186', 'Yeshvikaa.H', 'boarded', 'N/A', '2025-09-24 17:30:38'),
(17, '192224186', 'Yeshvikaa.H', 'boarded', 'N/A', '2025-09-24 17:32:56'),
(18, '192224186', 'Yeshvikaa.H', 'boarded', 'N/A', '2025-09-24 17:32:58'),
(19, '192224186', 'Yeshvikaa.H', 'boarded', 'N/A', '2025-09-24 17:34:12'),
(20, '192224186', 'Yeshvikaa.H', 'boarded', 'N/A', '2025-09-24 17:34:15'),
(21, '192224186', 'Yeshvikaa.H', 'boarded', 'N/A', '2025-09-24 19:50:57'),
(22, '192224186', 'Yeshvikaa.H', 'boarded', 'N/A', '2025-09-24 19:51:00'),
(23, '192224186', 'Yeshvikaa.H', 'boarded', 'N/A', '2025-09-25 08:58:25'),
(24, '192224186', 'Yeshvikaa.H', 'boarded', 'N/A', '2025-09-25 08:58:27'),
(25, '192224186', 'Yeshvikaa.H', 'boarded', 'N/A', '2025-09-25 09:40:22'),
(26, '192224186', 'Yeshvikaa.H', 'boarded', 'N/A', '2025-09-25 09:40:24'),
(27, '192224186', 'Yeshvikaa.H', 'boarded', 'BUS147', '2025-09-25 11:04:40'),
(28, '192224186', 'Yeshvikaa.H', 'boarded', 'BUS147', '2025-09-25 11:04:42'),
(29, '192224186', 'Yeshvikaa.H', 'boarded', 'BUS147', '2025-09-25 11:05:50'),
(30, '192224186', 'Yeshvikaa.H', 'boarded', 'BUS147', '2025-09-25 11:05:53');

-- --------------------------------------------------------

--
-- Table structure for table `driver_account_setup`
--

CREATE TABLE `driver_account_setup` (
  `id` int(11) NOT NULL,
  `driver_id` varchar(50) NOT NULL,
  `driver_email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `driver_account_setup`
--

INSERT INTO `driver_account_setup` (`id`, `driver_id`, `driver_email`, `created_at`) VALUES
(1, 'D124', 'yeshvikaa1212@gmail.com', '2025-08-16 15:17:52'),
(3, 'D126', 'yeshvikaahari@gmail.com', '2025-09-20 09:32:20'),
(7, 'D128', 'miniversion12@gmail.com', '2025-09-23 03:18:35');

-- --------------------------------------------------------

--
-- Table structure for table `driver_emergency_messages`
--

CREATE TABLE `driver_emergency_messages` (
  `id` int(11) NOT NULL,
  `driver_id` varchar(50) NOT NULL,
  `message` text NOT NULL,
  `role` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `driver_emergency_messages`
--

INSERT INTO `driver_emergency_messages` (`id`, `driver_id`, `message`, `role`, `created_at`) VALUES
(1, 'D123', 'Bus 45 broke down near Main Street. Need immediate help.', 'parent', '2025-08-17 16:09:49'),
(2, 'ADMIN', 'Send alert to student about bus delay', 'student', '2025-08-18 05:03:38'),
(3, 'D123', 'Bus 45 broke down near Main Street. Need immediate help.', 'parent', '2025-08-18 05:04:10');

-- --------------------------------------------------------

--
-- Table structure for table `driver_navigation`
--

CREATE TABLE `driver_navigation` (
  `id` int(11) NOT NULL,
  `driver_id` varchar(50) NOT NULL,
  `route_number` varchar(50) NOT NULL,
  `route` varchar(255) NOT NULL,
  `time` time NOT NULL,
  `bus_number` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `driver_navigation`
--

INSERT INTO `driver_navigation` (`id`, `driver_id`, `route_number`, `route`, `time`, `bus_number`, `created_at`) VALUES
(1, '', 'R102', 'Main Street to uptown', '07:45:00', 'BUS145', '2025-08-17 04:37:13'),
(4, '', 'R102', 'Main Street to uptown', '07:45:00', 'BUS145', '2025-09-14 17:07:58'),
(5, '', 'R102', 'Main Street to uptown', '07:45:00', 'BUS145', '2025-09-14 17:22:39'),
(6, '', 'R102', 'Main Street to uptown', '07:45:00', 'BUS145', '2025-09-14 17:35:45'),
(8, 'D124', 'R104', 'Oragadam to Redhills', '07:45:00', 'BUS147', '2025-09-15 15:08:06'),
(9, 'D124', 'R104', 'Oragadam to Redhills', '07:45:00', 'BUS147', '2025-09-15 15:10:46'),
(10, 'D124', 'R104', 'Oragadam to Redhills', '07:45:00', 'BUS147', '2025-09-17 13:34:19'),
(11, 'D124', 'R104', 'Oragadam to Redhills', '07:45:00', 'BUS147', '2025-09-17 13:40:49'),
(12, 'D124', 'R104', 'Oragadam to Redhills', '07:45:00', 'BUS147', '2025-09-17 13:42:17'),
(13, '', 'R102', 'Main Street to uptown', '07:45:00', 'BUS145', '2025-09-17 14:03:49'),
(14, 'D124', 'R105', 'Pudhur to Redhills', '00:00:07', 'BUS147', '2025-09-18 13:14:36'),
(15, '', 'R102', 'Main Street to uptown', '07:45:00', 'BUS145', '2025-09-18 13:16:15'),
(16, 'D125', 'R106', 'Ambattur Ot to Thatchur', '00:00:07', 'BUS148', '2025-09-18 13:19:34'),
(17, '', 'R102', 'Main Street to uptown', '07:45:00', 'BUS145', '2025-09-19 06:25:40'),
(18, '', 'R102', 'Main Street to uptown', '07:45:00', 'BUS145', '2025-09-19 06:58:57'),
(19, '', 'R102', 'Main Street to uptown', '07:45:00', 'BUS145', '2025-09-20 09:29:36'),
(20, 'D126', 'R108', 'Ayyapakam to poonamalle', '00:00:07', 'BUS123', '2025-09-20 09:48:31'),
(21, '', 'R102', 'Main Street to uptown', '07:45:00', 'BUS145', '2025-09-21 05:38:41'),
(22, '', 'R102', 'Main Street to uptown', '07:45:00', 'BUS145', '2025-09-21 05:39:22'),
(23, 'D127', 'R103', 'Maintown to uptown', '07:45:00', 'BUS146', '2025-09-22 04:11:12'),
(24, '', 'R102', 'Main Street to uptown', '07:45:00', 'BUS145', '2025-09-22 07:38:39'),
(25, '', 'R102', 'Main Street to uptown', '07:45:00', 'BUS145', '2025-09-23 05:06:15'),
(26, '', 'R102', 'Main Street to uptown', '07:45:00', 'BUS145', '2025-09-24 16:17:22'),
(27, '', 'R102', 'Main Street to uptown', '07:45:00', 'BUS145', '2025-09-25 04:11:12'),
(28, 'D124', 'R102', 'Main Street to uptown', '07:45:00', 'BUS145', '2025-10-16 09:27:55'),
(29, '', 'R102', 'Main Street to uptown', '07:45:00', 'BUS145', '2025-10-16 09:30:07');

-- --------------------------------------------------------

--
-- Table structure for table `driver_otp`
--

CREATE TABLE `driver_otp` (
  `id` int(11) NOT NULL,
  `driver_id` varchar(50) NOT NULL,
  `otp` varchar(10) NOT NULL,
  `expiry` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `driver_otp`
--

INSERT INTO `driver_otp` (`id`, `driver_id`, `otp`, `expiry`, `created_at`) VALUES
(1, 'D123', '630062', '2025-08-16 18:38:31', '2025-08-16 16:33:31'),
(11, 'D128', '886811', '2025-09-23 07:10:36', '2025-09-23 01:35:36');

-- --------------------------------------------------------

--
-- Table structure for table `driver_signup`
--

CREATE TABLE `driver_signup` (
  `id` int(11) NOT NULL,
  `driver_id` varchar(50) NOT NULL,
  `driver_name` varchar(100) NOT NULL,
  `phone_number` varchar(15) NOT NULL,
  `license_number` varchar(100) NOT NULL,
  `password` varchar(225) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `driver_signup`
--

INSERT INTO `driver_signup` (`id`, `driver_id`, `driver_name`, `phone_number`, `license_number`, `password`, `created_at`) VALUES
(1, 'D124', 'John Peter', '9944499664', 'LIC2025XYZ', '$2y$10$OKXfTz4.331JLKhMT7GxWOzyM2q22Bei7.q8zqJukzfSbEcF.lnza', '2025-09-15 14:50:24'),
(2, 'D125', 'Micheal Smith', '9944199664', 'TN20A22345', '$2y$10$GfwCnn9b5HXchdGOTOA4sO6BruAtQ2JljaY0I.iE.DHgsvWsU5kPq', '2025-09-18 13:17:39'),
(3, 'D126', 'Joe', '7200920730', 'TN30A32345', '$2y$10$GQRmbmBfqaNapFm44g8czecVN1Jtxo8/VOLPKaPIS8/Vz35XgwUAC', '2025-09-20 09:31:50'),
(4, 'D127', 'Kanna', '9042862257', 'LIC2025ABC', '$2y$10$WoP1iIENQraLcdcH.n9fTuxJMUTv9mT.T7GFor6l38j9A9kCvyJ/q', '2025-09-21 05:19:09'),
(6, 'D128', 'Hari', '7200920730', 'LIC2026XYZ', '$2y$10$hXn1EhevlXTpJRx3pg5FRe8poc7Aq1h9CgjEGAE253JeAB4J.ZaOW', '2025-09-23 03:16:10');

-- --------------------------------------------------------

--
-- Table structure for table `emergency_alerts`
--

CREATE TABLE `emergency_alerts` (
  `id` int(11) NOT NULL,
  `user_id` varchar(50) DEFAULT NULL,
  `user_type` varchar(20) DEFAULT NULL,
  `route_number` varchar(50) DEFAULT NULL,
  `target` enum('students','parents','admin','all') NOT NULL,
  `message_original` text NOT NULL,
  `message_lang` varchar(10) DEFAULT NULL,
  `message_en` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `emergency_alerts`
--

INSERT INTO `emergency_alerts` (`id`, `user_id`, `user_type`, `route_number`, `target`, `message_original`, `message_lang`, `message_en`, `created_at`) VALUES
(1, 'D123', NULL, 'R104', 'all', 'பஸ் 30 நிமிடம் தாமதமாக வரும்', NULL, NULL, '2025-08-17 11:22:40'),
(2, 'D123', NULL, 'R104', 'all', 'பஸ் 30 நிமிடம் தாமதமாக வரும்', NULL, NULL, '2025-08-17 11:24:26'),
(3, 'DRIVER123', 'driver', 'R101', 'students', 'Bus is late by 30 minutes', NULL, NULL, '2025-09-20 16:29:19'),
(4, 'ADMIN123', 'admin', 'R101', 'students', 'பயர் இந்த பஸ் ஸ்டாண்ட் பேரன்ட்ஸ்', NULL, NULL, '2025-09-20 16:31:27'),
(5, 'ADMIN123', 'admin', 'R101', 'students', 'பயர் இந்த பஸ் இன்பார்ம் பேரன்ட்ஸ்', NULL, NULL, '2025-09-20 16:32:08'),
(6, 'DRIVER123', 'driver', 'R101', 'students', 'சன் டைரக்ட் டு பேரன்ட்ஸ்', NULL, NULL, '2025-09-21 05:58:02'),
(7, 'DRIVER123', 'driver', 'R101', 'students', 'ஹாய்', NULL, NULL, '2025-09-21 05:58:51'),
(8, 'DRIVER123', 'driver', 'R101', 'students', 'ஹலோ சார் பஸ் நம்பர் என்ன', NULL, NULL, '2025-09-21 05:59:30'),
(9, 'DRIVER123', 'driver', 'R101', 'students', 'பயர் ஆன் தி பஸ் எமர்ஜென்சி', NULL, NULL, '2025-09-21 06:04:46'),
(10, 'DRIVER123', 'driver', 'R101', 'students', 'பயர் இந்த பஸ் எமர்ஜென்சி', NULL, NULL, '2025-09-21 06:05:30'),
(11, 'DRIVER123', 'driver', 'R101', 'students', 'பயர் இந்த பஸ்', NULL, NULL, '2025-09-21 06:20:03'),
(12, 'DRIVER123', 'driver', 'R101', 'students', 'திஸ் இஸ் ஆன் எமர்ஜென்சி ஹெல்ப்', NULL, NULL, '2025-09-21 06:22:14'),
(13, 'DRIVER123', 'driver', 'R101', 'students', 'Bus is fire', NULL, NULL, '2025-09-21 06:26:42'),
(14, 'DRIVER123', 'driver', 'R101', 'students', 'எமர்ஜென்சி ஃபயர் இன் தி பஸ்', NULL, NULL, '2025-09-21 06:31:51'),
(15, 'DRIVER123', 'driver', 'R101', 'students', 'எமர்ஜென்சி ஹெல்ப்', NULL, NULL, '2025-09-21 06:35:56'),
(16, 'DRIVER123', 'driver', 'R101', 'students', 'எமர்ஜென்சி', NULL, NULL, '2025-09-21 06:36:58'),
(17, 'DRIVER123', 'driver', 'R101', 'students', 'emergency', NULL, NULL, '2025-09-21 06:41:09'),
(18, 'DRIVER123', 'driver', 'R101', 'students', 'அட்டென்ஷன் emergency', NULL, NULL, '2025-09-21 06:41:46'),
(19, 'ADMIN123', 'admin', 'R101', 'students', 'emergency', NULL, NULL, '2025-09-21 06:57:43'),
(20, 'DRIVER123', 'driver', 'R101', 'students', 'பயர் இந்த பஸ்', NULL, NULL, '2025-09-21 06:59:18'),
(21, 'DRIVER123', 'driver', 'R101', 'students', 'fire இந்த பஸ்', NULL, NULL, '2025-09-21 07:01:42'),
(22, 'ADMIN123', 'admin', 'R101', 'students', 'emergency', NULL, NULL, '2025-09-21 09:12:48'),
(23, 'ADMIN123', 'admin', 'R101', 'students', 'emergency', NULL, NULL, '2025-09-21 09:13:14'),
(24, 'ADMIN123', 'admin', 'R101', 'students', 'fire இன் பஸ்', NULL, NULL, '2025-09-21 09:46:17'),
(25, 'ADMIN123', 'admin', 'R101', 'students', 'emergency ஃfire இன் பஸ்', NULL, NULL, '2025-09-21 09:49:01'),
(26, 'DRIVER123', 'driver', 'R101', 'students', 'emergency', NULL, NULL, '2025-09-21 09:50:19'),
(27, 'DRIVER123', 'driver', 'R101', 'students', 'emergency', NULL, NULL, '2025-09-21 09:51:10'),
(28, 'DRIVER123', 'driver', 'R101', 'students', 'emergency', NULL, NULL, '2025-09-21 09:51:21'),
(29, 'DRIVER123', 'driver', 'R101', 'students', 'emergency fire இந்த பஸ்', NULL, NULL, '2025-09-21 09:52:23'),
(30, 'ADMIN123', 'admin', 'R101', 'students', 'emergency', NULL, NULL, '2025-09-22 04:12:11'),
(31, 'ADMIN123', 'admin', 'R101', 'students', 'emergency', NULL, NULL, '2025-09-22 07:39:09'),
(32, 'DRIVER123', 'driver', 'R101', 'students', 'emergency ஃfire இன் தி பஸ்', NULL, NULL, '2025-09-22 17:39:29'),
(33, 'ADMIN123', 'admin', 'R101', 'students', 'emergency சண்டாலட்', NULL, NULL, '2025-09-23 05:07:14'),
(34, 'ADMIN123', 'admin', 'R101', 'students', 'emergency', NULL, NULL, '2025-09-23 06:32:42'),
(35, 'ADMIN123', 'admin', 'R101', 'students', 'இப்ப emergency', NULL, NULL, '2025-09-25 04:08:48'),
(36, 'DRIVER123', 'driver', 'R101', 'students', 'emergency ஃfire அண்ட் பெஸ்ட்', NULL, NULL, '2025-09-25 05:51:32'),
(37, 'ADMIN123', 'admin', 'R101', 'students', 'emergency', NULL, NULL, '2025-10-16 09:29:03');

-- --------------------------------------------------------

--
-- Table structure for table `notification_tokens`
--

CREATE TABLE `notification_tokens` (
  `id` int(11) NOT NULL,
  `user_id` varchar(50) NOT NULL,
  `role` varchar(20) NOT NULL,
  `device_token` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `parent_otp`
--

CREATE TABLE `parent_otp` (
  `id` int(11) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `otp` varchar(10) NOT NULL,
  `expiry` datetime NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `parent_otp`
--

INSERT INTO `parent_otp` (`id`, `student_id`, `otp`, `expiry`, `created_at`) VALUES
(1, 'S1236', '854444', '2025-08-14 06:53:32', '2025-08-14 06:48:32'),
(2, 'S1236', '496194', '2025-08-14 07:07:10', '2025-08-14 07:02:10'),
(3, 'S1236', '826877', '2025-08-14 07:10:09', '2025-08-14 07:05:09'),
(4, 'S1236', '178412', '2025-08-14 07:13:12', '2025-08-14 07:08:12'),
(5, 'S1236', '341373', '2025-08-15 07:11:08', '2025-08-15 07:06:08'),
(6, 'S1236', '616655', '2025-08-15 07:15:06', '2025-08-15 07:10:06'),
(7, 'S1236', '513486', '2025-08-15 07:17:07', '2025-08-15 07:12:07'),
(8, 'S1236', '369443', '2025-08-15 07:18:25', '2025-08-15 07:13:25'),
(9, 'S1236', '262467', '2025-08-15 07:21:08', '2025-08-15 07:16:08'),
(10, 'S1236', '443421', '2025-08-15 07:35:54', '2025-08-15 07:30:54'),
(11, 'S1236', '980854', '2025-08-15 10:26:44', '2025-08-15 10:21:44'),
(12, 'S1236', '431673', '2025-08-15 10:36:38', '2025-08-15 10:31:38'),
(13, 'S1236', '420802', '2025-08-15 10:57:57', '2025-08-15 10:52:57'),
(14, 'S1236', '609088', '2025-08-15 11:03:58', '2025-08-15 10:58:58'),
(15, 'S1237', '132414', '2025-08-15 16:49:55', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `parent_signup`
--

CREATE TABLE `parent_signup` (
  `parent_id` int(11) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `student_name` varchar(255) DEFAULT NULL,
  `phone_number` varchar(15) NOT NULL,
  `parent_email` varchar(255) DEFAULT NULL,
  `password` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `parent_signup`
--

INSERT INTO `parent_signup` (`parent_id`, `student_id`, `student_name`, `phone_number`, `parent_email`, `password`) VALUES
(0, 'S1234', NULL, '9876543210', NULL, '$2y$10$QHKBHoeAqM1uPsPIprzSE.OlnfHIfl48Y8N/14L4K7ygIWMDzG9MS'),
(0, 'S1235', NULL, '9876587610', NULL, '$2y$10$K5tnx5CE3fQKyUm9Ft3mkuAl9A84lYMmFvpvFVLJvMKTXCuQj6sa2'),
(0, 'S1235', NULL, '9876543210', NULL, '$2y$10$cn6tkRxfhItgtx0qHakKHu/dJZ2UgcTBdYoBua6UP9XLPiqmuaQii'),
(0, 'S1235', 'John Doe', '9876543210', NULL, '$2y$10$cEiGfmQU26GyAYG4ZYRJv.ZZHhPMleQj1/wV66NUMJqf5o3CFKlti'),
(0, 'S1236', 'yeshvi', '7200920730', NULL, '$2y$10$/8M.Y7sGfWr0BnjAE81Jw.3H5ZPFH7FicPOrMYY/eowzagAlOgsIC'),
(0, 'S1237', 'yazhi', '7200920730', 'yeshvikaahari@gmail.com', '$2y$10$ZwYEKypNRzRlQDROYnx.8ON1ijTofKOh3hmylevImpsHJbOqX.jGC'),
(0, 'S1237', 'yazhi', '7200920730', 'yeshvikaahari@gmail.com', '$2y$10$ZwYEKypNRzRlQDROYnx.8ON1ijTofKOh3hmylevImpsHJbOqX.jGC'),
(0, 'S1234', 'Asha Rao', '7200920730', 'yeshvikaa1212@gmail.com', '$2y$10$yJJygqyq1.uAXGfaMcU8iO15onRUUjECvp/.6R14wIOinLxUZHzce'),
(0, 'S1238', 'yeshvikaa', '7200920730', 'yeshvikaa1212@gmail.com', '$2y$10$/wSDFNtgw3lvyBhPm75LxusNHtFnc0uyD7UtQdHE7IWjmOUtDhS5K'),
(0, 'S1240', 'H.Sonith kumar', '7200920730', 'yeshvikaa1212@gmail.com', '$2y$10$j/rZuXM.IFpoNzahpJkv3uG2KKtte.v6t.ZqHcUujU7HI20HbJHWi'),
(0, '192224186', 'Yeshvikaa.H', '7200920730', 'yeshvikaa1212@gmail.com', '$2y$10$QhWEWg4P4oLOs.JX12op8u4buE9kQwCCRn5HgQtJM/NC5/qce0Kou');

-- --------------------------------------------------------

--
-- Table structure for table `student_account_setup`
--

CREATE TABLE `student_account_setup` (
  `id` int(11) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `student_email` varchar(255) DEFAULT NULL,
  `password` varchar(225) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_account_setup`
--

INSERT INTO `student_account_setup` (`id`, `student_id`, `student_email`, `password`, `created_at`) VALUES
(0, 'S1234', NULL, '$2y$10$YKQKiwT46UB.eZ6cYplIJeDPBglCVHyTRxe83/A2RYaJtfOODGLXK', '2025-08-13 12:49:56'),
(0, 'S1234', NULL, '$2y$10$YKQKiwT46UB.eZ6cYplIJeDPBglCVHyTRxe83/A2RYaJtfOODGLXK', '2025-08-13 12:49:56'),
(0, 'S1234', NULL, '$2y$10$YKQKiwT46UB.eZ6cYplIJeDPBglCVHyTRxe83/A2RYaJtfOODGLXK', '2025-08-13 12:49:56'),
(0, 'S1234', 'student@gmail.com', '$2y$10$YKQKiwT46UB.eZ6cYplIJeDPBglCVHyTRxe83/A2RYaJtfOODGLXK', '2025-08-13 12:49:56'),
(0, 'S1236', 'yeshvikaa1212@gmail.com', '$2y$10$HWOQY3ogzZoOiX3AAxO4fOLGIoJ5u6rpTRbZRWOysutK80QwQZ1jy', '2025-08-14 04:08:08'),
(0, 'S1237', 'yeshvikaa1212@gmail.com', '$2y$10$e5pHfNyBNZhwLqQR2G6qO.1fdzkVTsRIyRmyLDA.63VhIEG/E3vTC', '2025-08-15 14:29:15'),
(0, 'S1239', 'yeshvikaa1212@gmail.com', '$2y$10$dgrB6WVm9rbMP27fD31oMODnfnCmIlxcXTWdAc5870MG0e58GFJJ.', '2025-09-02 14:06:37'),
(0, 'S1240', 'yeshvikaa1212@gmail.com', '$2y$10$MGgT56NCBh.mnbeh.73T4Ok.SJAuSNxaGc1O0HZIch3gZGzkM2dAa', '2025-09-14 16:15:11'),
(0, '192224186', 'miniversion12@gmail.com', '$2y$10$gWAaMCOVj6usvY5N6BoUuOesEmTADebQpmmIgyIFvsOOYbe4wnuFG', '2025-09-23 05:23:06');

-- --------------------------------------------------------

--
-- Table structure for table `student_otp`
--

CREATE TABLE `student_otp` (
  `id` int(11) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `otp` varchar(6) NOT NULL,
  `expiry` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_otp`
--

INSERT INTO `student_otp` (`id`, `student_id`, `otp`, `expiry`, `created_at`) VALUES
(4, 'S1234', '411073', '2025-08-13 16:31:25', '2025-08-13 14:26:25'),
(7, 'S1236', '663618', '2025-08-14 05:57:01', '2025-08-14 03:52:01');

-- --------------------------------------------------------

--
-- Table structure for table `student_signup`
--

CREATE TABLE `student_signup` (
  `id` int(11) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `age` int(11) NOT NULL,
  `grade` varchar(50) NOT NULL,
  `school` varchar(100) NOT NULL,
  `address` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `route_number` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_signup`
--

INSERT INTO `student_signup` (`id`, `student_id`, `name`, `age`, `grade`, `school`, `address`, `created_at`, `route_number`) VALUES
(1, 'S1234', 'Asha Rao', 13, '8-B', 'Little Flower High', '123 Gandhi Road, Chennai', '2025-06-15 06:17:37', 'R102'),
(5, 'S1235', 'yeshu', 14, '9-B', 'Little Flower High', 'maintown', '2025-06-16 03:37:22', NULL),
(7, 'S1236', 'yeshvi', 15, '9-C', 'Little Flower High', 'Maintown', '2025-08-13 14:32:31', NULL),
(8, 'S1237', 'yazhi', 16, '10-C', 'Little Flower High', 'Maintown', '2025-08-15 14:28:36', NULL),
(9, 'S1238', 'yeshvikaa', 18, '12-C', 'Ebenernezer Marcus', 'Oragadam', '2025-08-17 05:49:49', 'R104'),
(10, 'S1239', 'yeshvi', 14, '9-C', 'Ebenernezer Marcus', 'Oragadam', '2025-09-02 14:04:34', 'R104'),
(11, 'S1239', 'yeshvi', 14, '9-C', 'Ebenernezer Marcus', 'Oragadam', '2025-09-10 05:18:29', NULL),
(13, 'S1240', 'H.Sonith kumar', 11, '1 A', 'Ebenernezer Marcus', 'Oragadam', '2025-09-14 16:14:39', 'R104'),
(14, '192224186', 'Yeshvikaa.H', 20, 'B.Tech AI DS', 'Simats', 'Oragadam', '2025-09-23 05:22:13', 'R104'),
(15, '192224187', 'Yeshvika', 11, '7 A', 'Simats', 'Oragadam', '2025-10-17 07:05:14', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_contacts`
--
ALTER TABLE `admin_contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_otp`
--
ALTER TABLE `admin_otp`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `attendance_log`
--
ALTER TABLE `attendance_log`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `driver_account_setup`
--
ALTER TABLE `driver_account_setup`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `driver_id` (`driver_id`),
  ADD UNIQUE KEY `driver_email` (`driver_email`);

--
-- Indexes for table `driver_emergency_messages`
--
ALTER TABLE `driver_emergency_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `driver_navigation`
--
ALTER TABLE `driver_navigation`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `driver_otp`
--
ALTER TABLE `driver_otp`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `driver_signup`
--
ALTER TABLE `driver_signup`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `emergency_alerts`
--
ALTER TABLE `emergency_alerts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notification_tokens`
--
ALTER TABLE `notification_tokens`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `parent_otp`
--
ALTER TABLE `parent_otp`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `student_otp`
--
ALTER TABLE `student_otp`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `student_signup`
--
ALTER TABLE `student_signup`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_contacts`
--
ALTER TABLE `admin_contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admin_otp`
--
ALTER TABLE `admin_otp`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `attendance_log`
--
ALTER TABLE `attendance_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `driver_account_setup`
--
ALTER TABLE `driver_account_setup`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `driver_emergency_messages`
--
ALTER TABLE `driver_emergency_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `driver_navigation`
--
ALTER TABLE `driver_navigation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `driver_otp`
--
ALTER TABLE `driver_otp`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `driver_signup`
--
ALTER TABLE `driver_signup`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `emergency_alerts`
--
ALTER TABLE `emergency_alerts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `notification_tokens`
--
ALTER TABLE `notification_tokens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `parent_otp`
--
ALTER TABLE `parent_otp`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `student_otp`
--
ALTER TABLE `student_otp`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `student_signup`
--
ALTER TABLE `student_signup`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
