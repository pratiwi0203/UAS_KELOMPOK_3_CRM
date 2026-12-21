-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 21, 2026 at 12:48 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mini_crm_wjl`
--
CREATE DATABASE IF NOT EXISTS `mini_crm_wjl` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `mini_crm_wjl`;

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

DROP TABLE IF EXISTS `contacts`;
CREATE TABLE `contacts` (
  `contact_id` int NOT NULL,
  `contact_code` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_type` enum('Individual','Company') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Company',
  `company_name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_person` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `position` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `whatsapp` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `city` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `province` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `postal_code` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Indonesia',
  `website` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `industry` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `source` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lifecycle_status` enum('Prospect','Customer') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Prospect',
  `assigned_sales_id` int DEFAULT NULL,
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`contact_id`, `contact_code`, `contact_type`, `company_name`, `contact_person`, `position`, `email`, `phone`, `whatsapp`, `address`, `city`, `province`, `postal_code`, `country`, `website`, `industry`, `source`, `lifecycle_status`, `assigned_sales_id`, `notes`, `created_at`, `updated_at`) VALUES
(6, 'CNT-0001', 'Company', 'PT Abadi Nan Jaya', 'Yulia Juleika', 'Manager', 'abadinanjaya@gmail.com', '087654328914', '085876321957', 'LAWEYAN, SURAKARTA, PROVINSI JAWA TENGAH', 'Surakarta, Laweyan', 'Jawa Tengah', '02502', 'Indonesia', '-', 'Makanan', 'Pameran', 'Customer', 1, '', '2026-12-09 19:50:34', '2026-12-09 19:54:57'),
(7, 'CNT-0002', 'Company', 'PT Abadi Nan Jaya', 'Yulia Juleika', 'Manager', 'abadinanjaya@gmail.com', '087654328914', '085876321957', 'PROVINSI JAWA TENGAH, KABUPATEN SURAKARTA', 'Surakarta, Laweyan', 'Jawa Tengah', '02502', 'Indonesia', '-', 'Makanan', 'Pameran', 'Customer', 2, '-', '2026-12-09 19:52:39', '2026-12-09 19:52:39'),
(8, 'CNT-0003', 'Company', 'PT Makmur Jaya', 'Rudi', 'Manager', 'rudi@gmail.com', '083104980677', '083104980677', 'Jl. Slamet Riyadi No. 120, Laweyan', 'Surakarta', 'Jawa Tengah', '57148', 'Indonesia', 'https://makmurjaya.co.id', 'Manufaktur', 'website', 'Customer', 2, '', '2026-12-09 20:28:33', '2026-12-09 20:52:16'),
(10, 'CNT-0004', 'Individual', 'Toko Bucket Mamoy', 'Nadia Omara', 'Pemilik Usaha', 'nadia012@gmail.com', '0123-456789', '085745678912', 'Jl. Kampung Baru. RT 5, RW 5', 'Bandung', 'Jawa Barat', '889966', 'Indonesia', '-', 'Foshion', 'Referensi', 'Customer', 2, 'Membutuhkan suplai kemasan/box khusus untuk buket bunga dan aksesoris.', '2026-12-19 21:40:39', '2026-12-19 21:40:39');

-- --------------------------------------------------------

--
-- Table structure for table `followups`
--

DROP TABLE IF EXISTS `followups`;
CREATE TABLE `followups` (
  `followup_id` int NOT NULL,
  `lead_id` int NOT NULL,
  `activity_datetime` datetime NOT NULL,
  `channel` enum('Phone','WhatsApp','Email','Meeting') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'WhatsApp',
  `activity_summary` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `followup_result` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `next_action` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `next_followup_at` datetime DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `followups`
--

INSERT INTO `followups` (`followup_id`, `lead_id`, `activity_datetime`, `channel`, `activity_summary`, `followup_result`, `next_action`, `next_followup_at`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-12-09 13:02:00', 'WhatsApp', 'Mengirimkan rincian penawaran harga Box', 'PIC sudah menerima penawaran harga dan sedang mengajukan persetujuan anggaran kebagian pengadaan atau manager', 'Follow up keputusan persetujuan penawaran', '2026-12-10 09:00:00', 1, '2026-12-09 13:08:21', '2026-12-09 20:08:21'),
(2, 2, '2026-12-09 20:59:00', 'Phone', 'Menghubungi Pak Rudi (Manager) via telepon untuk perkenalan awal dan konfirmasi detail kebutuhan spesifikasi Master Box Corrugated Double Wall 60x40x40 cm sebanyak 5.000 pcs.', 'meminta penawaran harga & sampel bahan', 'jadwalkan pengiriman sampel fisik box', '2026-12-10 09:00:00', 2, '2026-12-09 13:49:55', '2026-12-09 20:49:55'),
(3, 2, '2026-12-09 13:50:00', 'Phone', 'Mengirimkan dokumen penawaran harga (quotation) dan sampel fisik Master Box ke Pak Rudi untuk ditinjau bersama tim purchasing.', 'Sampel disetujui, klien siap menerbitkan PO minggu ini.', 'Konfirmasi penerbitan dokumen PO (Purchase Order) resmi dan jadwal pengiriman perdana.', '2026-12-10 09:00:00', 2, '2026-12-09 13:52:16', '2026-12-09 20:52:16'),
(4, 3, '2026-12-19 14:51:00', 'WhatsApp', 'Sudah menghubungi Kak Nadia via WhatsApp untuk mengirimkan penawaran harga (quotation) dan foto contoh bahan Paper Bag Kraft', 'PIC sudah menerima penawaran dan tertarik dengan bahan kraft', 'Kirim estimasi waktu pengerjaan dan tanyakan kepastian desain logo (file PDF/AI) untuk pembuatan sampel digital (mockup).', '2026-12-20 09:00:00', 2, '2026-12-19 14:57:46', '2026-12-19 21:57:46');

-- --------------------------------------------------------

--
-- Table structure for table `leads`
--

DROP TABLE IF EXISTS `leads`;
CREATE TABLE `leads` (
  `lead_id` int NOT NULL,
  `lead_code` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_id` int NOT NULL,
  `lead_title` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `product_category` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estimated_qty` int DEFAULT '0',
  `notes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `lead_source` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estimated_value` decimal(15,2) NOT NULL DEFAULT '0.00',
  `priority` enum('Low','Medium','High') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Medium',
  `pipeline_status` enum('New','Contacted','Qualified','Won','Lost') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'New',
  `assigned_sales_id` int DEFAULT NULL,
  `expected_close_date` date DEFAULT NULL,
  `lost_reason` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `closed_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `leads`
--

INSERT INTO `leads` (`lead_id`, `lead_code`, `contact_id`, `lead_title`, `product_category`, `estimated_qty`, `notes`, `lead_source`, `estimated_value`, `priority`, `pipeline_status`, `assigned_sales_id`, `expected_close_date`, `lost_reason`, `closed_at`, `created_at`, `updated_at`) VALUES
(1, 'LEAD-0001', 7, 'Box Ukuran 30 x 20 cm', 'Paper Bag & Kraft', 10, 'Butuh penawaran harga', 'Website / WhatsApp', 50000.00, 'Medium', 'Won', 2, '2026-12-10', NULL, '2026-12-09 13:15:27', '2026-12-09 20:02:43', '2026-12-09 20:15:27'),
(2, 'LEAD-0002', 8, 'Pengadaan Master Box Corrugated Karton Double Wall (60x40x40 cm)', 'Corrugated Box', 5000, 'Membutuhkan pengiriman sampel fisik', 'Referensi Klien', 100000.00, 'Medium', 'Won', 2, '2026-12-10', NULL, '2026-12-09 13:52:16', '2026-12-09 20:42:36', '2026-12-09 20:52:16'),
(3, 'LEAD-0003', 10, 'pengadaan box buket bunga & paper bag', 'Paper Bag & Kraft', 500, 'Paper bag bahan kraft cokelat tebal 200 gsm, ukuran 30 x 15 x 40 cm', 'Referensi Klien', 4500000.00, 'High', 'Qualified', 2, '2026-12-28', NULL, NULL, '2026-12-19 21:50:58', '2026-12-19 21:57:46');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `user_id` int NOT NULL,
  `full_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password_hash` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('Admin','Sales') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Sales',
  `account_status` enum('Aktif','Nonaktif') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif',
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `username`, `email`, `phone`, `avatar`, `password_hash`, `role`, `account_status`, `last_login`, `created_at`, `updated_at`) VALUES
(1, 'Administrator WJL', 'admin', 'admin@wajatricorp.co.id', '081226001100', NULL, '$2y$10$yS.yPCQrIOkzY/IRVtRq0.gFz8gTOjuUfBCZXsYOIQXJJd06XamSK', 'Admin', 'Aktif', '2026-12-21 17:42:58', '2026-12-01 07:40:31', '2026-12-21 17:42:58'),
(2, 'anisa sugiana', 'nisa.sales', 'anisasugiana@gmail.com', '085876541122', NULL, '$2y$10$Gi45A1x2Bz348CLMZ3M/GedlFoyFCeRxj9ylK35YWLuDl/tHPerJe', 'Sales', 'Aktif', '2026-12-21 17:40:32', '2026-12-09 12:52:07', '2026-12-21 17:40:32'),
(3, 'Nanda Eka', 'Nanda Sales', 'nanda@gmail.com', '083104980677', NULL, '$2y$10$z7MDaRAgN98lF2y2Xm0OVO0Uh5UybzbIVl1JWky/fLhnVUVCl2jOq', 'Sales', 'Aktif', '2026-12-19 21:41:08', '2026-12-19 13:22:07', '2026-12-19 21:41:08');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`contact_id`),
  ADD UNIQUE KEY `contact_code` (`contact_code`),
  ADD KEY `fk_contact_sales` (`assigned_sales_id`);

--
-- Indexes for table `followups`
--
ALTER TABLE `followups`
  ADD PRIMARY KEY (`followup_id`),
  ADD KEY `fk_fu_lead` (`lead_id`),
  ADD KEY `fk_fu_user` (`created_by`);

--
-- Indexes for table `leads`
--
ALTER TABLE `leads`
  ADD PRIMARY KEY (`lead_id`),
  ADD UNIQUE KEY `lead_code` (`lead_code`),
  ADD KEY `fk_lead_contact` (`contact_id`),
  ADD KEY `fk_lead_sales` (`assigned_sales_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `contact_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `followups`
--
ALTER TABLE `followups`
  MODIFY `followup_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `leads`
--
ALTER TABLE `leads`
  MODIFY `lead_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `contacts`
--
ALTER TABLE `contacts`
  ADD CONSTRAINT `fk_contact_sales` FOREIGN KEY (`assigned_sales_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `followups`
--
ALTER TABLE `followups`
  ADD CONSTRAINT `fk_fu_lead` FOREIGN KEY (`lead_id`) REFERENCES `leads` (`lead_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_fu_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `leads`
--
ALTER TABLE `leads`
  ADD CONSTRAINT `fk_lead_contact` FOREIGN KEY (`contact_id`) REFERENCES `contacts` (`contact_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_lead_sales` FOREIGN KEY (`assigned_sales_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
