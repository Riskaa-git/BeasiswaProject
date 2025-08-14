-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 13, 2025 at 07:38 PM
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
-- Database: `beasiswa_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `beasiswa`
--

CREATE TABLE `beasiswa` (
  `id` int(11) NOT NULL,
  `nama_beasiswa` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `syarat` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `beasiswa`
--

INSERT INTO `beasiswa` (`id`, `nama_beasiswa`, `deskripsi`, `syarat`) VALUES
(1, 'Akademik', 'Beasiswa prestasi akademik untuk mahasiswa ber-IPK tinggi.', 'IPK minimal 3.0'),
(2, 'Non Akademik', 'Beasiswa untuk prestasi non akademik seperti olahraga atau seni.', 'IPK minimal 3.0');

-- --------------------------------------------------------

--
-- Table structure for table `pendaftar`
--

CREATE TABLE `pendaftar` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `hp` varchar(20) NOT NULL,
  `semester` int(11) NOT NULL,
  `ipk` decimal(3,2) NOT NULL,
  `beasiswa` varchar(50) NOT NULL,
  `berkas` varchar(255) NOT NULL,
  `status_ajuan` varchar(50) DEFAULT 'belum diverifikasi',
  `waktu_daftar` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pendaftar`
--

INSERT INTO `pendaftar` (`id`, `nama`, `email`, `hp`, `semester`, `ipk`, `beasiswa`, `berkas`, `status_ajuan`, `waktu_daftar`) VALUES
(3, 'Sasa', 'sasa@gmail.com', '088643256908', 5, 3.40, 'Non-Akademik', '1754830487_Cuplikan_layar_2025-01-10_175442.png', 'belum diverifikasi', '2025-08-10 12:54:47'),
(4, 'Namasaya', 'namasaya@gmail.com', '08338347672', 1, 3.40, 'Non-Akademik', '1754830582_Cuplikan_layar_2025-01-11_000045.png', 'Terverifikasi', '2025-08-10 12:56:22'),
(5, 'lala', 'lala@gmail.com', '08338347672', 3, 3.21, 'Akademik', '1754923828_Cuplikan_layar_2025-08-11_212828.png', 'belum diverifikasi', '2025-08-11 14:50:28'),
(6, 'Chaica', 'chaica@gmail.com', '08338347672', 6, 3.46, 'Akademik', '1754924252_Cuplikan_layar_2025-01-10_175442.png', 'belum diverifikasi', '2025-08-11 14:57:32'),
(12, 'tiko', 'chaica@gmail.com', '08338347672', 1, 3.40, 'Akademik', '1754925355_Cuplikan_layar_2024-12-30_102624.png', 'belum diverifikasi', '2025-08-11 15:15:55'),
(14, 'tiko', 'tiko@gmail.com', '08338347672', 5, 3.40, 'Non Akademik', '1754925569_Cuplikan_layar_2025-01-11_000045.png', 'belum diverifikasi', '2025-08-11 15:19:29'),
(15, 'tiko', 'tiko@gmail.com', '08338347672', 1, 3.40, 'Non Akademik', '1754926157_Cuplikan_layar_2024-12-30_102302.png', 'belum diverifikasi', '2025-08-11 15:29:17'),
(16, 'Namasaya', 'lala@gmail.com', '08338347672', 1, 3.40, 'Akademik', '1754926766_Cuplikan_layar_2025-08-11_194216.png', 'belum diverifikasi', '2025-08-11 15:39:26'),
(17, 'lala', 'lala@gmail.com', '08338347672', 6, 3.29, 'Akademik', '1755081245_Cuplikan_layar_2024-12-30_101550.png', 'Terverifikasi', '2025-08-13 10:34:05'),
(18, 'Nama', '', '', 0, 0.00, '', '1755104607_Cuplikan_layar_2025-01-10_175442.png', 'belum diverifikasi', '2025-08-13 17:03:27'),
(19, 'Nama', 'namasaya@gmail.com', '08338347672', 1, 3.40, 'Non Akademik', '1755104607_Cuplikan_layar_2025-01-10_175442.png', 'belum diverifikasi', '2025-08-13 17:03:27');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `beasiswa`
--
ALTER TABLE `beasiswa`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pendaftar`
--
ALTER TABLE `pendaftar`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `beasiswa`
--
ALTER TABLE `beasiswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pendaftar`
--
ALTER TABLE `pendaftar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
