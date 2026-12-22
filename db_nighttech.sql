-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 22, 2026 at 12:31 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_nighttech`
--

-- --------------------------------------------------------

--
-- Table structure for table `laptops`
--

CREATE TABLE `laptops` (
  `id` int(11) NOT NULL,
  `nama` varchar(120) NOT NULL,
  `tier` varchar(10) NOT NULL DEFAULT 'S',
  `kondisi` varchar(20) NOT NULL DEFAULT 'Baru',
  `badge` varchar(40) NOT NULL DEFAULT 'PILIHAN NIGHTTECH',
  `spesifikasi` varchar(200) NOT NULL,
  `harga` int(11) NOT NULL,
  `toko_utama` varchar(80) NOT NULL,
  `harga_toko_utama` int(11) NOT NULL,
  `toko_lain` varchar(80) DEFAULT '',
  `harga_toko_lain` int(11) DEFAULT 0,
  `stok` int(11) NOT NULL DEFAULT 1,
  `gambar` varchar(150) NOT NULL DEFAULT 'default-laptop.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `laptops`
--

INSERT INTO `laptops` (`id`, `nama`, `tier`, `kondisi`, `badge`, `spesifikasi`, `harga`, `toko_utama`, `harga_toko_utama`, `toko_lain`, `harga_toko_lain`, `stok`, `gambar`) VALUES
(1, 'ROG Strix G16', 'S', 'Baru', '#1 TERLARIS', 'Intel i7-13650HX, RTX 4060 8GB, RAM 16GB, SSD 512GB', 24500000, 'NightTech Official', 24500000, 'Partner Store', 24950000, 5, 'rog-strix.jpg'),
(2, 'TUF Gaming A15', 'A', 'Baru', 'PILIHAN NIGHTTECH', 'Ryzen 7 7735HS, RTX 4050 6GB, RAM 16GB, SSD 512GB', 16800000, 'NightTech Official', 16800000, 'Partner Store', 17250000, 4, 'tuf-a15.jpg'),
(3, 'Legion Pro 5', 'A+', 'Baru', 'PILIHAN NIGHTTECH', 'Ryzen 7 7745HX, RTX 4070 8GB, RAM 16GB, SSD 1TB', 27900000, 'NightTech Official', 27900000, 'Partner Store', 28300000, 3, 'legion-5.jpg'),
(4, 'LOQ 15IRX9', 'B+', 'Bekas', 'HEMAT', 'Intel i5-13450HX, RTX 3050 6GB, RAM 16GB, SSD 512GB', 12400000, 'NightTech Outlet', 12400000, 'Partner Store', 12900000, 2, 'loq-15.jpg'),
(5, 'Victus 16', 'A', 'Baru', 'HEMAT', 'Intel i7-14700HX, RTX 4060 8GB, RAM 16GB, SSD 512GB', 19500000, 'NightTech Official', 19500000, 'Partner Store', 19950000, 6, 'victus-16.jpg'),
(6, 'Omen Transcend 14', 'S', 'Baru', 'PILIHAN NIGHTTECH', 'Core Ultra 7 155H, RTX 4060 8GB, RAM 16GB, SSD 1TB', 26200000, 'NightTech Official', 26200000, 'Partner Store', 26800000, 0, 'omen-14.jpg'),
(7, 'Pongo 750', 'B+', 'Baru', 'LOKAL GAMING', 'Intel i7-13620H, RTX 4050 6GB, RAM 16GB, SSD 512GB', 14300000, 'NightTech Official', 14300000, 'Partner Store', 14750000, 7, 'pongo-750.jpg'),
(8, 'Pongo 725', 'B', 'Bekas', 'HEMAT', 'Intel i7-12650H, RTX 3050 4GB, RAM 16GB, SSD 512GB', 10800000, 'NightTech Outlet', 10800000, 'Partner Store', 11200000, 2, 'pongo-725.jpg'),
(9, 'Evol P15', 'A', 'Baru', 'PILIHAN NIGHTTECH', 'Intel i7-13700H, RTX 4060 8GB, RAM 16GB, SSD 512GB', 17400000, 'NightTech Official', 17400000, 'Partner Store', 17900000, 4, 'evol-p15.jpg'),
(10, 'X15 AT 23', 'B', 'Bekas', 'HEMAT', 'Intel i5-12500H, RTX 3050 4GB, RAM 16GB, SSD 512GB', 11100000, 'NightTech Outlet', 11100000, 'Partner Store', 11500000, 0, 'x15-at23.jpg'),
(11, 'Katana 15 B13V', 'A+', 'Baru', '#1 TERLARIS', 'Intel i7-13620H, RTX 4070 8GB, RAM 16GB, SSD 1TB', 22800000, 'NightTech Official', 22800000, 'Partner Store', 23350000, 5, 'katana-15.jpg'),
(12, 'Cyborg 15 A13V', 'B+', 'Baru', 'SLIM GAMING', 'Intel i5-13420H, RTX 4050 6GB, RAM 16GB, SSD 512GB', 14900000, 'NightTech Official', 14900000, 'Partner Store', 15300000, 3, 'cyborg-15.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `laptops`
--
ALTER TABLE `laptops`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `laptops`
--
ALTER TABLE `laptops`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
