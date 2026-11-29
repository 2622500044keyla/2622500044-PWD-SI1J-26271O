-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 17, 2026 at 01:32 PM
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
-- Database: `db-pwd-2622500044`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_kontak_2622500044`
--

CREATE TABLE `tbl_kontak_2622500044` (
  `Id` int NOT NULL,
  `Nama` varchar(50) NOT NULL,
  `Email` varchar(255) NOT NULL,
  `Semester` tinyint NOT NULL,
  `tanggal` date NOT NULL,
  `jenis_pesan` varchar(20) NOT NULL,
  `minat` varchar(50) NOT NULL,
  `prodi` varchar(2) NOT NULL,
  `pesan` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_kontak_2622500044`
--

INSERT INTO `tbl_kontak_2622500044` (`Id`, `Nama`, `Email`, `Semester`, `tanggal`, `jenis_pesan`, `minat`, `prodi`, `pesan`) VALUES
(1, 'keyla', '2622500044@mahasiswa.atmaluhur.ac.id', 1, '2026-11-17', 'Saran', 'HTML,CSS', 'SI', 'Belajarlah lebih giat lagi ya!!!!'),
(2, 'mustofa', 'mustofa@gmail.com', 2, '2026-11-15', 'saran', 'html', 'TI', 'makan yang banyak ya'),
(3, 'keyla', '2622500044@mahasiswa.atmaluhur.ac.id', 1, '2026-11-17', 'Saran', 'HTML,CSS', 'SI', 'Belajarlah lebih giat lagi ya!!!!'),
(4, 'mustofa', 'mustofa@gmail.com', 2, '2026-11-15', 'saran', 'html', 'TI', 'makan yang banyak ya');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_kontak_2622500044`
--
ALTER TABLE `tbl_kontak_2622500044`
  ADD PRIMARY KEY (`Id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_kontak_2622500044`
--
ALTER TABLE `tbl_kontak_2622500044`
  MODIFY `Id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
