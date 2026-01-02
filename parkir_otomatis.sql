-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 15, 2025 at 05:49 AM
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
-- Database: `parkir_otomatis`
--

-- --------------------------------------------------------

--
-- Table structure for table `t_kendaraan`
--

CREATE TABLE `t_kendaraan` (
  `id` int(50) NOT NULL,
  `id_sensor` int(10) NOT NULL,
  `status` int(2) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `plat_nomor` varchar(20) DEFAULT NULL,
  `waktu_masuk` datetime DEFAULT NULL,
  `waktu_keluar` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `t_kendaraan`
--

INSERT INTO `t_kendaraan` (`id`, `id_sensor`, `status`, `nama`, `plat_nomor`, `waktu_masuk`, `waktu_keluar`) VALUES
(5, 11, 0, 'Zaky Kurniawan', 'BM 1874 AAX', '2025-12-14 13:22:27', '2025-12-14 14:13:01'),
(6, 17, 0, 'REDAP', 'BM 6645 BB', '2025-12-14 13:24:07', '2025-12-14 14:14:14'),
(7, 5, 0, 'rifki', 'BM 7782 XS', '2025-12-14 13:37:49', '2025-12-14 14:15:41'),
(8, 14, 0, 'yola', 'BM 1777 BAB', '2025-12-14 13:57:41', '2025-12-14 13:57:51'),
(9, 18, 0, 'yola', 'BM 1777 BAB', '2025-12-14 13:58:07', '2025-12-14 13:58:10'),
(10, 8, 0, 'yola', 'BM 1777 BAB', '2025-12-14 13:58:27', '2025-12-14 14:13:29'),
(11, 20, 0, 'TANNY', 'BM 1777 BB', '2025-12-14 14:04:40', '2025-12-14 14:04:50'),
(12, 10, 1, 'Zaky Kurniawan', 'BM 1874 AAX', '2025-12-14 14:16:35', '2025-12-14 14:00:51'),
(13, 19, 1, 'Kevin', 'BM 4444 L', '2025-12-14 15:43:16', '2025-12-14 14:04:34'),
(14, 7, 0, 'REDAP', 'BM 6645 BB', '2025-12-14 14:14:18', '2025-12-14 14:15:18'),
(15, 1, 1, 'rifki', 'BM 7782 XS', '2025-12-14 14:16:19', NULL),
(16, 16, 0, 'Kevin', 'BM 4444 L', '2025-12-14 14:16:51', '2025-12-14 15:43:12');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `t_kendaraan`
--
ALTER TABLE `t_kendaraan`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `t_kendaraan`
--
ALTER TABLE `t_kendaraan`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
