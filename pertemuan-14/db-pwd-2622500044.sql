-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versi server:                 8.4.3 - MySQL Community Server - GPL
-- OS Server:                    Win64
-- HeidiSQL Versi:               12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Membuang struktur basisdata untuk db-pwd-2622500044
CREATE DATABASE IF NOT EXISTS `db-pwd-2622500044` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `db-pwd-2622500044`;

-- membuang struktur untuk table db-pwd-2622500044.tbl_kontak_2622500044
CREATE TABLE IF NOT EXISTS `tbl_kontak_2622500044` (
  `Id` int NOT NULL AUTO_INCREMENT,
  `Nama` varchar(50) NOT NULL,
  `Email` varchar(255) NOT NULL,
  `Semester` tinyint NOT NULL,
  `tanggal` date NOT NULL,
  `jenis_pesan` varchar(20) NOT NULL,
  `minat` varchar(50) NOT NULL,
  `prodi` varchar(2) NOT NULL,
  `pesan` varchar(300) NOT NULL,
  PRIMARY KEY (`Id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Membuang data untuk tabel db-pwd-2622500044.tbl_kontak_2622500044: ~5 rows (lebih kurang)
INSERT INTO `tbl_kontak_2622500044` (`Id`, `Nama`, `Email`, `Semester`, `tanggal`, `jenis_pesan`, `minat`, `prodi`, `pesan`) VALUES
	(1, 'keyla', '2622500044@mahasiswa.atmaluhur.ac.id', 1, '2026-11-17', 'Saran', 'HTML,CSS', 'SI', 'Belajarlah lebih giat lagi ya!!!!'),
	(2, 'mustofa', 'mustofa@gmail.com', 2, '2026-11-15', 'saran', 'html', 'TI', 'makan yang banyak ya'),
	(3, 'keyla', '2622500044@mahasiswa.atmaluhur.ac.id', 1, '2026-11-17', 'Saran', 'HTML,CSS', 'SI', 'Belajarlah lebih giat lagi ya!!!!'),
	(4, 'mustofa', 'mustofa@gmail.com', 2, '2026-11-15', 'saran', 'html', 'TI', 'makan yang banyak ya'),
	(5, 'sooyas', 'keylapgk@gmail.com', 1, '2026-02-12', 'pertanyaan', 'CSS', 'SI', 'oke');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
