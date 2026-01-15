-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 15, 2026 at 05:25 AM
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
-- Database: `db_baju`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int NOT NULL,
  `email` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `username` varchar(35) NOT NULL,
  `password` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `nama_lengkap` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `email`, `username`, `password`, `nama_lengkap`) VALUES
(1, 'admin@gmail.com', 'admin', '202cb962ac59075b964b07152d234b70', 'liawkonen');

-- --------------------------------------------------------

--
-- Table structure for table `anggota`
--

CREATE TABLE `anggota` (
  `id_anggota` int NOT NULL,
  `nama_lengkap` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `email` varchar(128) NOT NULL,
  `password` varchar(128) NOT NULL,
  `alamat` varchar(128) NOT NULL,
  `no_telepon` varchar(15) NOT NULL,
  `foto_profil` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `anggota`
--

INSERT INTO `anggota` (`id_anggota`, `nama_lengkap`, `email`, `password`, `alamat`, `no_telepon`, `foto_profil`) VALUES
(1, 'Erick Oktavianto', 'Jln.Engthai No.27', '202cb962ac59075b964b07152d234b70', 'Jln.Engthai No.27', '081377786476', '1762584374_Screenshot (1).png'),
(2, 'Suep', 'valhogrowtopia@gmail.com', 'f632fa6f8c3d5f551c5df867588381ab', 'Jln Gagak No. 2', '081337844232', '1762584815_Screenshot 2024-02-25 143057.png'),
(3, 'Juanda', 'gasakunjual@gmail.com', '79a90fc4de4f129ce0befa1c9ce30998', 'Jln.Engthai No.29', '081377786472', '1762586788_Screenshot 2024-02-25 221555.png');

-- --------------------------------------------------------

--
-- Table structure for table `baju`
--

CREATE TABLE `baju` (
  `id_baju` int NOT NULL,
  `merek` varchar(64) NOT NULL,
  `ukuran` varchar(2) NOT NULL,
  `stok` int NOT NULL,
  `cover_baju` varchar(256) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `baju`
--

INSERT INTO `baju` (`id_baju`, `merek`, `ukuran`, `stok`, `cover_baju`) VALUES
(1, 'ADLV', 'M', 3, '1768369299_ADLV2.jpg'),
(2, 'ADLV Baby Face', 'S', 2, '1768369319_BajuADLV.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `kategori2`
--

CREATE TABLE `kategori2` (
  `id_kategori` int NOT NULL,
  `nama_kategori` varchar(24) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kategori2`
--

INSERT INTO `kategori2` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Kaos'),
(2, 'T-Shirt');

-- --------------------------------------------------------

--
-- Table structure for table `kategori_baju`
--

CREATE TABLE `kategori_baju` (
  `id_baju` int NOT NULL,
  `id_kategori` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `kategori_baju`
--

INSERT INTO `kategori_baju` (`id_baju`, `id_kategori`) VALUES
(1, 2),
(2, 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `anggota`
--
ALTER TABLE `anggota`
  ADD PRIMARY KEY (`id_anggota`);

--
-- Indexes for table `baju`
--
ALTER TABLE `baju`
  ADD PRIMARY KEY (`id_baju`);

--
-- Indexes for table `kategori2`
--
ALTER TABLE `kategori2`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `kategori_baju`
--
ALTER TABLE `kategori_baju`
  ADD PRIMARY KEY (`id_baju`),
  ADD KEY `id_kBaju_fk` (`id_kategori`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `anggota`
--
ALTER TABLE `anggota`
  MODIFY `id_anggota` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `baju`
--
ALTER TABLE `baju`
  MODIFY `id_baju` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `kategori2`
--
ALTER TABLE `kategori2`
  MODIFY `id_kategori` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `kategori_baju`
--
ALTER TABLE `kategori_baju`
  MODIFY `id_baju` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `kategori_baju`
--
ALTER TABLE `kategori_baju`
  ADD CONSTRAINT `id_baju_fk` FOREIGN KEY (`id_baju`) REFERENCES `baju` (`id_baju`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `id_kBaju_fk` FOREIGN KEY (`id_kategori`) REFERENCES `kategori2` (`id_kategori`) ON DELETE RESTRICT ON UPDATE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
