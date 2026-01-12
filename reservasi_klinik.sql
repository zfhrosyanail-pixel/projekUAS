-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 12, 2026 at 02:56 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `reservasi_klinik`
--

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `treatment` varchar(100) NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`id`, `name`, `phone`, `email`, `treatment`, `date`, `time`, `notes`, `created_at`, `updated_at`) VALUES
(1, 'Siti Nurhaliza', '081234567890', 'siti@email.com', 'Facial Treatment', '2026-01-10', '10:00:00', 'Kulit sensitif', '2026-01-06 11:55:25', '2026-01-06 11:55:25'),
(4, 'Dewi Lestari', '084567890123', 'dewi@email.com', 'Whitening Treatment', '2026-01-18', '13:00:00', 'First time customer', '2026-01-06 11:55:25', '2026-01-06 11:55:25'),
(8, 'halisa', '082396131236', 'halisa@gmail.com', 'Filler Injection', '2026-01-22', '11:09:00', '', '2026-01-07 13:46:34', '2026-01-07 13:46:34'),
(11, 'lana', '0892371763812', 'lanadreyy@gmail.com', 'Facial Treatment', '2026-01-19', '12:31:00', '', '2026-01-09 03:27:55', '2026-01-09 03:29:52'),
(14, 'nanam', '987235724381', 'mdemk@jjwkk', 'Botox Treatment', '2026-01-09', '13:39:00', '', '2026-01-09 06:38:48', '2026-01-09 06:38:48');

-- --------------------------------------------------------

--
-- Table structure for table `treatments`
--

CREATE TABLE `treatments` (
  `id` int(11) NOT NULL,
  `treatment_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `duration` int(11) DEFAULT NULL COMMENT 'Durasi dalam menit',
  `price` decimal(10,2) DEFAULT NULL COMMENT 'Harga treatment',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `treatments`
--

INSERT INTO `treatments` (`id`, `treatment_name`, `description`, `duration`, `price`, `created_at`) VALUES
(1, 'Facial Treatment', 'Perawatan wajah lengkap untuk kulit sehat', 60, 250000.00, '2026-01-06 11:56:19'),
(2, 'Chemical Peeling', 'Pengelupasan kulit untuk regenerasi', 45, 350000.00, '2026-01-06 11:56:19'),
(3, 'Laser Hair Removal', 'Penghilangan bulu permanen dengan laser', 30, 500000.00, '2026-01-06 11:56:19'),
(4, 'Botox Treatment', 'Perawatan anti-aging dengan botox', 20, 1500000.00, '2026-01-06 11:56:19'),
(5, 'Filler Injection', 'Pengisian untuk kulit kencang', 30, 2000000.00, '2026-01-06 11:56:19'),
(6, 'Acne Treatment', 'Perawatan untuk mengatasi jerawat', 45, 300000.00, '2026-01-06 11:56:19'),
(7, 'Whitening Treatment', 'Perawatan pemutihan kulit', 60, 400000.00, '2026-01-06 11:56:19'),
(8, 'Hair Care Treatment', 'Perawatan rambut dan kulit kepala', 90, 350000.00, '2026-01-06 11:56:19');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('admin','staff') DEFAULT 'staff',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `full_name`, `role`, `created_at`) VALUES
(13, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin', '2026-01-07 05:10:43'),
(14, 'staff', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Staff Klinik', 'staff', '2026-01-07 05:10:43');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `treatments`
--
ALTER TABLE `treatments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `treatments`
--
ALTER TABLE `treatments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
