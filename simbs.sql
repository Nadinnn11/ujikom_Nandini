-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 29, 2025 at 05:06 AM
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
-- Database: `simbs`
--

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `id` int(11) NOT NULL,
  `isbn` varchar(20) NOT NULL,
  `judul` varchar(100) NOT NULL,
  `jmlhal` int(11) NOT NULL,
  `penulis` text NOT NULL,
  `penerbit` varchar(250) NOT NULL,
  `tahun_terbit` date NOT NULL,
  `gambar` varchar(500) NOT NULL,
  `id_kategori` int(11) DEFAULT NULL,
  `tanggal_input` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`id`, `isbn`, `judul`, `jmlhal`, `penulis`, `penerbit`, `tahun_terbit`, `gambar`, `id_kategori`, `tanggal_input`) VALUES
(149, '9786235953083', 'Laut Tengah', 272, 'Berliana Kimberly', 'Kawah media', '2022-04-29', '692a70e66a89e.png', 36, '2025-11-28 05:08:22'),
(176, '9786024250812', 'Pendidikan Matematika Realistik', 280, 'Sutarto Hadi', 'Rajagrafindo', '2017-02-14', '692a70429e318.png', 26, '2025-11-28 05:08:52'),
(223, '9786028811712', 'Novel Akar: Supernova', 202, 'Dewi Lestari', 'Bentang Pustaka', '2012-03-04', '692a6f84c0ccd.png', 36, '2025-11-28 05:09:50'),
(227, '9794211974', 'Psikologi Remaja Edisi Revisi', 322, 'Sarlito Wirawan Sarwono', 'Prenada', '2017-09-15', '9794211974_Psikologi Remaja Edisi Revisi.png', 28, '2025-11-28 05:09:50'),
(236, '9786020380050', 'Buku Ajar Infrastruktur dan Arsitektur Internet Of Things', 175, 'Hanifudin Sukri;dkk', ' Media Nusa Creative', '2025-10-14', '692a6f0e08882.png', 26, '2025-11-28 05:09:50'),
(238, '9786020531328', 'Seporsi mie ayam sebelum mati', 216, 'Brian Khrisna', 'Gramedia', '2025-01-22', '9786020531328_Seporsi mie ayam sebelum mati.png', 36, '2025-11-28 05:09:50');

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `tanggal_input` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`, `tanggal_input`) VALUES
(26, 'Pendidikan', '2025-11-28 05:01:43'),
(27, 'Fiksi Ilmiah', '2025-11-28 05:01:43'),
(28, 'Psikologi', '2025-11-28 05:01:43'),
(29, 'Teknologi', '2025-11-28 05:01:43'),
(36, 'Novel', '2025-11-28 05:03:19');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_buku` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_buku`, `username`, `email`, `password`) VALUES
(6, 'nandini', 'nandini@gmail.com', '$2y$10$QuWPz69GMd3mXWhXxIIVWuKS3LfB.ufasd4rWPWyVPShgX7U2Vo4O'),
(7, 'syifa', 'syifa@gmail.com', '$2y$10$nj4xC78c3m/T6IHmrioYI..Xoe646gmVWIl8FsvZD5aMP9cNraGJC'),
(8, 'nadin amizah', 'nadin@gmail.com', '$2y$10$H3KrT9ZvrLVONd2jcAlsVeFfvyDQim2LU9D2AKN2zCHpieRR2fvu2'),
(9, 'dewi', 'dewi@gmail.com', '$2y$10$A.otSBgUkfQSZNp/MkjlIe0YAEz2wt0u4VuKEuKyih7W8FDPaPfG.'),
(10, 'nyoba', 'nyoba@gmail.com', 'nyoba123'),
(11, 'sd', 'sd@gmail.com', '$2y$10$h26h6XtAj1shM.PXBe7.yOUQkhJlBg048jB..1I4bICQDCzQGGUGa');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_buku`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `buku`
--
ALTER TABLE `buku`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=243;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_buku` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `buku`
--
ALTER TABLE `buku`
  ADD CONSTRAINT `buku_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
