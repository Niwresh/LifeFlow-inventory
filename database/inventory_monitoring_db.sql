-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 05, 2026 at 03:03 AM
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
-- Database: `inventory_monitoring_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(10) UNSIGNED NOT NULL,
  `username` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password_hash`, `last_login`, `created_at`) VALUES
(1, 'admin', '$2y$10$SEk/EpV1xOpD9liSDtsugey1MDR3ezA6ogH.WzYhhB8p.Y7X8vH6m', '2026-12-05 09:04:20', '2026-11-27 00:19:12');

-- --------------------------------------------------------

--
-- Table structure for table `stock_out`
--

CREATE TABLE `stock_out` (
  `id` int(10) UNSIGNED NOT NULL,
  `supply_id` int(10) UNSIGNED NOT NULL,
  `quantity_out` int(10) UNSIGNED NOT NULL,
  `quantity_before` int(10) UNSIGNED NOT NULL,
  `quantity_after` int(10) UNSIGNED NOT NULL,
  `out_date` date NOT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `stock_out`
--

INSERT INTO `stock_out` (`id`, `supply_id`, `quantity_out`, `quantity_before`, `quantity_after`, `out_date`, `remarks`, `created_by`, `created_at`) VALUES
(1, 11, 5, 18, 13, '2026-12-01', 'for nurses and technicians', 1, '2026-12-01 02:58:04'),
(2, 13, 1, 60, 59, '2026-12-02', '', 1, '2026-12-02 07:01:22'),
(3, 13, 4, 59, 55, '2026-12-02', '', 1, '2026-12-02 07:10:01'),
(4, 12, 2, 60, 58, '2026-12-02', '', 1, '2026-12-02 07:10:18'),
(5, 15, 13, 25, 12, '2026-12-05', '', 1, '2026-12-05 01:10:58'),
(6, 24, 3, 3, 0, '2026-12-05', '', 1, '2026-12-05 01:12:11'),
(7, 25, 3, 3, 0, '2026-12-05', '', 1, '2026-12-05 01:12:18'),
(8, 28, 10, 10, 0, '2026-12-05', '', 1, '2026-12-05 01:52:23'),
(9, 27, 100, 300, 200, '2026-12-05', '', 1, '2026-12-05 01:52:38');

-- --------------------------------------------------------

--
-- Table structure for table `supplies`
--

CREATE TABLE `supplies` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `category` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `quantity` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `unit` varchar(20) NOT NULL DEFAULT 'pcs',
  `min_stock` int(10) UNSIGNED NOT NULL DEFAULT 10,
  `supplier` varchar(150) DEFAULT NULL,
  `cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `supply_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `supplies`
--

INSERT INTO `supplies` (`id`, `name`, `category`, `description`, `quantity`, `unit`, `min_stock`, `supplier`, `cost`, `created_at`, `updated_at`, `supply_date`) VALUES
(11, 'Clean Gloves', 'Medical Supplies', 'Clean Gloves (Large, Medium, Small)', 13, 'box', 10, 'Luke Medical Supplies', 0.00, '2026-11-27 00:59:44', '2026-12-01 02:58:04', '2026-11-27'),
(12, 'Trash Bag Yellow (XXL)', 'Janitor Supplies', 'Trash Bag Yellow (XXL)', 58, 'roll', 10, 'BrightLink', 0.00, '2026-12-02 05:02:47', '2026-12-02 07:10:18', '2026-12-02'),
(13, 'Trash Bag Black (XXL)', 'Janitor Supplies', 'Trash Bag black(XXL)', 55, 'roll', 10, 'BrightLink', 0.00, '2026-12-02 05:03:15', '2026-12-02 07:10:01', '2026-12-02'),
(14, 'Trash Bag Green (XXL)', 'Janitor Supplies', 'Trash Bag Green (XXL)', 60, 'roll', 10, 'BrightLink', 0.00, '2026-12-02 05:03:37', '2026-12-02 05:03:37', '2026-12-02'),
(15, 'SODIUM BICARB. PE-BAGS 8.4KG', 'Technician Supply', 'SODIUM BICARB. PE-BAGS 8.4KG', 12, 'pcs', 5, 'AMZ Medical Supplies', 0.00, '2026-12-02 06:47:16', '2026-12-05 01:10:58', '2026-12-02'),
(16, 'Trash Bag Yellow (SMALL)', 'Janitor Supplies', 'Trash Bag Yellow (SMALL)', 120, 'roll', 10, 'BrightLink', 0.00, '2026-12-02 07:10:56', '2026-12-02 07:10:56', '2026-12-02'),
(17, 'AMICAL DIALYZER 18H', 'Medical Supplies', 'AMICAL DIALYZER 18H', 100, 'pcs', 10, 'AMZ Medical Supplies', 0.00, '2026-12-05 01:06:49', '2026-12-05 01:06:49', '2026-12-04'),
(18, 'AMICAL DIALYZER 18P', 'Medical Supplies', 'AMICAL DIALYZER 18P', 20, 'pcs', 10, 'AMZ Medical Supplies', 0.00, '2026-12-05 01:07:11', '2026-12-05 01:07:11', '2026-12-04'),
(19, '0.9% SODIUM CHLORIDE', 'Medical Supplies', '0.9% SODIUM CHLORIDE', 200, 'pcs', 10, 'AMZ Medical Supplies', 0.00, '2026-12-05 01:08:45', '2026-12-05 01:08:45', '2026-12-04'),
(20, 'AMICAL FISTULA NEEDLE SET 16A', 'Medical Supplies', 'AMICAL FISTULA NEEDLE SET 16A', 500, 'pcs', 10, 'AMZ Medical Supplies', 0.00, '2026-12-05 01:09:31', '2026-12-05 01:09:31', '2026-12-04'),
(21, 'AMICAL FISTULA NEEDLE SET 16V', 'Medical Supplies', 'AMICAL FISTULA NEEDLE SET 16V', 500, 'pcs', 10, 'AMZ Medical Supplies', 0.00, '2026-12-05 01:09:53', '2026-12-05 01:09:53', '2026-12-04'),
(22, 'AMICAL FISTULA NEEDLE SET 17A', 'Medical Supplies', 'AMICAL FISTULA NEEDLE SET 17A', 100, 'pcs', 10, 'AMZ Medical Supplies', 0.00, '2026-12-05 01:10:15', '2026-12-05 01:10:15', '2026-12-04'),
(23, 'AMICAL FISTULA NEEDLE SET 17V', 'Medical Supplies', 'AMICAL FISTULA NEEDLE SET 17V', 100, 'pcs', 10, 'AMZ Medical Supplies', 0.00, '2026-12-05 01:10:35', '2026-12-05 01:10:35', '2026-12-04'),
(24, 'SEDIMENT 1 MICRON', 'Technician Supply', 'SEDIMENT 1 MICRON', 0, 'pcs', 5, 'AMZ Medical Supplies', 0.00, '2026-12-05 01:11:40', '2026-12-05 01:12:11', '2026-12-04'),
(25, 'SEDIMENT 5 MICRON', 'Technician Supply', 'SEDIMENT 5 MICRON', 0, 'pcs', 10, 'AMZ Medical Supplies', 0.00, '2026-12-05 01:12:00', '2026-12-05 01:12:18', '2026-12-04'),
(26, '3M MICROPORE 1 INCH ADHESIVE TAPE', 'Medical Supplies', '3M MICROPORE 1 INCH ADHESIVE TAPE', 84, 'pcs', 10, 'PHARMACY', 0.00, '2026-12-05 01:37:33', '2026-12-05 01:37:33', '2026-12-04'),
(27, '10 CC SYRINGE', 'Medical Supplies', '10 CC SYRINGE', 200, 'pcs', 10, 'PHARMACY', 0.00, '2026-12-05 01:38:31', '2026-12-05 01:52:38', '2026-12-04'),
(28, 'NASAL CANNULA', 'Medical Supplies', 'NASAL CANNULA', 0, 'pcs', 5, 'PHARMACY', 0.00, '2026-12-05 01:39:12', '2026-12-05 01:52:23', '2026-12-04');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `stock_out`
--
ALTER TABLE `stock_out`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_supply` (`supply_id`),
  ADD KEY `idx_out_date` (`out_date`);

--
-- Indexes for table `supplies`
--
ALTER TABLE `supplies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_name` (`name`),
  ADD KEY `idx_category` (`category`),
  ADD KEY `idx_quantity` (`quantity`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `stock_out`
--
ALTER TABLE `stock_out`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `supplies`
--
ALTER TABLE `supplies`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `stock_out`
--
ALTER TABLE `stock_out`
  ADD CONSTRAINT `stock_out_ibfk_1` FOREIGN KEY (`supply_id`) REFERENCES `supplies` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
