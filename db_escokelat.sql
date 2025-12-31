-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 29, 2025 at 04:38 PM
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
-- Database: `db_escokelat`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `email` varchar(20) NOT NULL,
  `password` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `email`, `password`) VALUES
(1, 'escokelat@gmail.com', 'EsCokelat');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kontak`
--

CREATE TABLE `kontak` (
  `id` int(11) NOT NULL,
  `platform` varchar(50) NOT NULL,
  `link` varchar(255) NOT NULL,
  `icon_class` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `harga` int(11) NOT NULL,
  `deskripsi` text NOT NULL,
  `gambar` varchar(100) NOT NULL,
  `kategori_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id`, `nama`, `harga`, `deskripsi`, `gambar`, `kategori_id`) VALUES
(10, 'AYAM GEPREK ORIGINAL', 17000, 'Tingkat kepedasan dan rasa yang authentic', 'geprek.JPG', 0),
(20, 'AYAM KATSU', 23000, 'Ayam katsu bumbu rumahan dengan pilihan saus favorit', '1.JPG', 0),
(21, 'AYAM GEPREK BAKAR', 19000, 'Sambal geprek dengan di torch, menghadirkan rasa yang lebih smookie', 'geprek bakar.JPG', 0),
(22, 'MIE GORENG KATSU', 18000, 'Mie goreng dengan topping katsu khas coklat cokot', 'mi katsu.JPG', 0),
(23, 'MIE GORENG TELUR', 13000, 'Mie goreng authentic coklat cokot', 'mi telur.JPG', 0),
(24, 'MIE KUAH TELUR', 13000, 'Mie kuah yang khas dengan topping telur', 'mi kuah telut.JPG', 0),
(25, 'TAHU CABAI GARAM', 15000, '', 'tahu.JPG', 0),
(26, 'FRECNHFRIES', 12000, '', 'kentang.JPG', 0),
(27, 'BAKSO IKAN', 3000, '', 'bola ikan bkar.JPG', 0),
(28, 'FISHROLL', 3000, '', 'sosis putih bakar.JPG', 0),
(29, 'SCALLOP', 4000, '', 'scalop bkar.JPG', 0),
(30, 'SOSIS', 5000, '', 'sosis bakar.JPG', 0),
(31, 'ES COKLAT COKOT', 8000, 'Coklat authentic yang disajikan dingin menjadi teman nongkrong yang asik', 'es.jpeg', 0),
(32, 'ES TEH', 5000, 'Kini hadir teh jawa yang khas dengan size besar', 'es teh.png', 0),
(33, 'COKLAT PANAS', 10000, 'Coklat authentic yang disajikan hangat, cocok untuk teman santai', 'coklat panas.png', 0),
(34, 'MIX PLATTER', 20000, '', 'mix.JPG', 0);

-- --------------------------------------------------------

--
-- Table structure for table `testimoni`
--

CREATE TABLE `testimoni` (
  `id` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `komentar` text NOT NULL,
  `rating` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `testimoni`
--

INSERT INTO `testimoni` (`id`, `nama`, `komentar`, `rating`) VALUES
(2, 'Salsaimut', 'SANGAT ENAK SEGAR DAN LUMER JOSSS', 5),
(3, 'Cici', 'es coklat yang manisnya pas dan sesuai', 5),
(4, 'Friska', 'nasi gorengnya gurihnya pas dan es tehnya jumbo juga segar', 5);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kontak`
--
ALTER TABLE `kontak`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimoni`
--
ALTER TABLE `testimoni`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kontak`
--
ALTER TABLE `kontak`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `testimoni`
--
ALTER TABLE `testimoni`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
