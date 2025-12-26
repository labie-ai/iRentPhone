-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jun 11, 2025 at 11:17 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rental_iphonee`
--

-- --------------------------------------------------------

--
-- Table structure for table `data_pelanggan`
--

CREATE TABLE `data_pelanggan` (
  `id` int(11) NOT NULL,
  `nama_pelanggan` varchar(25) NOT NULL,
  `no_nik` varchar(15) NOT NULL,
  `email` varchar(25) NOT NULL,
  `nomor_wa` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jenis_iphone`
--

CREATE TABLE `jenis_iphone` (
  `id` int(11) NOT NULL,
  `nama_iphone` varchar(20) NOT NULL,
  `kapasitas_penyimpanan` varchar(25) NOT NULL,
  `warna` varchar(25) NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `harga_perjam` int(15) NOT NULL,
  `harga_perhari` int(15) NOT NULL,
  `harga_perminggu` int(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jenis_iphone`
--

INSERT INTO `jenis_iphone` (`id`, `nama_iphone`, `kapasitas_penyimpanan`, `warna`, `gambar`, `harga_perjam`, `harga_perhari`, `harga_perminggu`) VALUES
(1, 'iPhone X', '128', 'Midnight', 'images/iphone_x.jpg', 5000, 20000, 300000),
(2, 'iPhone Xr ', '128', 'Starlight', 'images/iphone_xr.jpg', 6000, 25000, 350000),
(3, 'iPhone Xs', '128', 'Midnight', 'images/iphone_xs.jpg', 6000, 70000, 400000),
(4, 'iPhone Xs Max', '128', 'Midnight', 'images/iphone_xs_max.jpg', 7000, 75000, 450000),
(5, 'iPhone 11 ', '128', 'Starlight', 'images/iphone_11.jpg', 10000, 120000, 500000),
(6, 'iPhone 11 Promax', '258', 'Midnight', 'images/iphone_11_pro_max.jpg', 11000, 130000, 650000),
(7, 'iPhone 12', '258', 'Midnight', 'images/iphone_12.jpg', 12000, 140000, 700000),
(8, 'iPhone 13', '128', 'Starlight', 'images/iphone_13.jpg', 13000, 150000, 750000),
(9, 'iPhone 14', '258', 'Starlight', 'images/iphone_14.jpg', 14000, 160000, 800000),
(10, 'iPhone 15', '258', 'Starlight', 'images/iphone_15.jpg', 15000, 170000, 900000);

-- --------------------------------------------------------

--
-- Table structure for table `transaksi_sewa`
--

CREATE TABLE `transaksi_sewa` (
  `id` int(11) NOT NULL,
  `nama_pelanggan` varchar(25) NOT NULL,
  `iphone_id` int(11) NOT NULL,
  `waktu_mulai_sewa` datetime NOT NULL,
  `waktu_berakhir_sewa` datetime NOT NULL,
  `tipe_durasi` enum('jam','hari','minggu') NOT NULL,
  `durasi` int(11) NOT NULL,
  `total_harga` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi_sewa`
--

INSERT INTO `transaksi_sewa` (`id`, `nama_pelanggan`, `iphone_id`, `waktu_mulai_sewa`, `waktu_berakhir_sewa`, `tipe_durasi`, `durasi`, `total_harga`) VALUES
(1, '1', 15, '2025-06-09 04:12:00', '2025-06-09 04:12:00', 'jam', 2, 300.00);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `data_pelanggan`
--
ALTER TABLE `data_pelanggan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jenis_iphone`
--
ALTER TABLE `jenis_iphone`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transaksi_sewa`
--
ALTER TABLE `transaksi_sewa`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `data_pelanggan`
--
ALTER TABLE `data_pelanggan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `jenis_iphone`
--
ALTER TABLE `jenis_iphone`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `transaksi_sewa`
--
ALTER TABLE `transaksi_sewa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
