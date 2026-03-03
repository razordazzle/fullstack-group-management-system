-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 13, 2026 at 05:00 PM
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
-- Database: `fullstack`
--

-- --------------------------------------------------------

--
-- Table structure for table `akun`
--

CREATE TABLE `akun` (
  `username` varchar(20) NOT NULL,
  `password` varchar(100) DEFAULT NULL,
  `nrp_mahasiswa` char(9) DEFAULT NULL,
  `npk_dosen` char(6) DEFAULT NULL,
  `isadmin` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `akun`
--

INSERT INTO `akun` (`username`, `password`, `nrp_mahasiswa`, `npk_dosen`, `isadmin`) VALUES
('001000001', '$2y$10$HJwiNtPMLOl4xEcOr0t/XO3ok1LskleED7MIxLlh/CvD8eCtWT2iG', '001000001', NULL, 0),
('001000002', '$2y$10$IfPzpXC98FSsN9OEm4V1V.EEv9PHHkf.QhghIjFSXzY3k043L/l5m', '001000002', NULL, 0),
('001000003', '$2y$10$wTBxkVj0ldZ4GyED6uOZq.fFIuKPpejsqXnVLezifIaRJ4nd3CtGi', '001000003', NULL, 0),
('001000004', '$2y$10$nWRkcQZ.8LncJgdAo3W0V.iNFk4HHsjtKSz5La0d3MGS3A1mNRrsm', '001000004', NULL, 0),
('001000005', '$2y$10$IimG9LmLvRB92RIs142C8OcYtj3ezevhOG7BsxdQdJOAOV8v9LUMu', '001000005', NULL, 0),
('001000006', '$2y$10$nXYLMIcGIr3MBQe52mjCku3WpW4QzeIn72MR.4fZPVmqj295UkKp.', '001000006', NULL, 0),
('001000007', '$2y$10$8OJq70gh3SUhn4cJ4AOfdOLXtf2qAKbreDStClafitHgQPD4hFrhC', '001000007', NULL, 0),
('001000008', '$2y$10$ACq0kJDsRWmmKsgc/Gfheuz8ukgFXSLYqso8xuqFvkG9jhbthPm4a', '001000008', NULL, 0),
('001000009', '$2y$10$NABRLcO2rBTtpbLaiiqNY.fnD7/JRFvhpnlP.K05eoEMJ2S7gm.hi', '001000009', NULL, 0),
('001000010', '$2y$10$FluxQtlYlNsUp//RiTyIQ.8LsMWYAUHl2f6Tej3Ou6WHHx7TOiwke', '001000010', NULL, 0),
('001000011', '$2y$10$1AQiVxPMEXfCGO8PlONjfeKZ9kYF.EFo9DBHSDYl.qUWHJ.VN7Pa.', '001000011', NULL, 0),
('001000012', '$2y$10$Il.bzX8z/YfFePpmPQVfm.UEOqYLTJ51z0SYIHow/HN7Da50tPrnG', '001000012', NULL, 0),
('admin', '$2y$10$JHqD9Z5Xa30tFRQ2q23G.eqYtSDHbT2R/Weu9HQZEVYkTTq5d6XUi', NULL, NULL, 1),
('D00011', '$2y$10$tn10vwTbYbg.O8WHgid5uOYSS59jILLRi9i6amLf1eaFJvzKcONB2', NULL, 'D00011', 0),
('D00012', '$2y$10$osjr.Yvu2sCPfSiUQmezsuffJ9zhqDjEFCYnJjDhdzr01ykfXn.Bu', NULL, 'D00012', 0),
('D00013', '$2y$10$KFjv7FApZsgcLamecH9r.u02lyxm7j9hQtUyl4gUvlAieiN.L4Ghq', NULL, 'D00013', 0),
('D00014', '$2y$10$2TzYIxya2pifPbdMEnSFReDD/pdN4yZ7dOR24F9RzBks8lEZ91BS6', NULL, 'D00014', 0),
('D00015', '$2y$10$jf9RPg6n.6jd3JCh330W2ebf0hk2zbsSjl/z80OtbYYT4RsIcPsMO', NULL, 'D00015', 0),
('D00016', '$2y$10$I2vBvsjj71rh8tZNJ7FVKedVO5A/fB6Kow2/bNtS5OPcf9Din7urS', NULL, 'D00016', 0),
('D00017', '$2y$10$jjfQVmTXMdxiBOG0Wm2IS.i5vIpwpJJdQ813GxB.YU36Acr7EFDZ.', NULL, 'D00017', 0),
('D00018', '$2y$10$TnmVA3wR5pHr10UD6smPa.6KPmE1ogXFrtcLE.63GRfh8A9AhnpEK', NULL, 'D00018', 0),
('D00019', '$2y$10$ZZkp.sZKakJe0OZYldbZr.G34eSw9Uc/edJsmSfGutbrHV.lIOsBu', NULL, 'D00019', 0),
('D00020', '$2y$10$iPuLH4j8GLKWMqNImnvgjeiRTyYwUKZ7qdbGQHwCK8z6HS25ONLWe', NULL, 'D00020', 0);

-- --------------------------------------------------------

--
-- Table structure for table `chat`
--

CREATE TABLE `chat` (
  `idchat` int(11) NOT NULL,
  `idthread` int(11) NOT NULL,
  `username_pembuat` varchar(20) NOT NULL,
  `isi` text DEFAULT NULL,
  `tanggal_pembuatan` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `chat`
--

INSERT INTO `chat` (`idchat`, `idthread`, `username_pembuat`, `isi`, `tanggal_pembuatan`) VALUES
(15, 7, 'D00011', 'test', '2026-01-13 21:23:19'),
(16, 7, '001000004', 'test', '2026-01-13 21:23:22');

-- --------------------------------------------------------

--
-- Table structure for table `dosen`
--

CREATE TABLE `dosen` (
  `npk` char(6) NOT NULL,
  `nama` varchar(45) DEFAULT NULL,
  `foto_extension` varchar(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `dosen`
--

INSERT INTO `dosen` (`npk`, `nama`, `foto_extension`) VALUES
('D00011', 'Dr. Hadi Ramli', '.jpg'),
('D00012', 'Dr. Desi Anggraini', '.jpg'),
('D00013', 'Ir. Rony Firmansyah, M.T.', '.jpg'),
('D00014', 'Dr. Maria Yosefina', '.jpg'),
('D00015', 'Prof. Aditya Kurniawan', '.jpg'),
('D00016', 'Dr. Lina Oktaviani', '.jpg'),
('D00017', 'Drs. Yoga Prasetyo, M.Kom', '.jpg'),
('D00018', 'Dr. Taufik Hidayat', '.jpg'),
('D00019', 'Dr. Ratna Dewi', '.jpg'),
('D00020', 'Dr. Joko Priambodo', '.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `event`
--

CREATE TABLE `event` (
  `idevent` int(11) NOT NULL,
  `idgrup` int(11) NOT NULL,
  `judul` varchar(45) DEFAULT NULL,
  `judul-slug` varchar(45) DEFAULT NULL,
  `tanggal` datetime DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `jenis` enum('Privat','Publik') DEFAULT NULL,
  `poster_extension` varchar(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `event`
--

INSERT INTO `event` (`idevent`, `idgrup`, `judul`, `judul-slug`, `tanggal`, `keterangan`, `jenis`, `poster_extension`) VALUES
(3, 4, 'test', 'test', '2025-12-21 23:15:00', 'test', 'Publik', '.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `grup`
--

CREATE TABLE `grup` (
  `idgrup` int(11) NOT NULL,
  `username_pembuat` varchar(20) NOT NULL,
  `nama` varchar(45) DEFAULT NULL,
  `deskripsi` varchar(45) DEFAULT NULL,
  `tanggal_pembentukan` datetime DEFAULT NULL,
  `jenis` enum('Privat','Publik') DEFAULT NULL,
  `kode_pendaftaran` varchar(45) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `grup`
--

INSERT INTO `grup` (`idgrup`, `username_pembuat`, `nama`, `deskripsi`, `tanggal_pembentukan`, `jenis`, `kode_pendaftaran`) VALUES
(4, 'D00011', 'Grup Publik', 'Ini adalah sebuah grup publik.', '2025-12-21 12:37:10', 'Publik', 'GRP-i16bkp'),
(5, 'D00011', 'Grup Private', 'Ini adalah sebuah grup yang private.', '2025-12-21 12:37:26', 'Privat', 'GRP-kci6h8'),
(6, 'D00011', 'Grup Publik yang Sudah Ada Member', 'Ini adalah contoh grup publik yang sudah ada ', '2025-12-21 12:38:15', 'Publik', 'GRP-6xpwsc');

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `nrp` char(9) NOT NULL,
  `nama` varchar(45) DEFAULT NULL,
  `gender` enum('Pria','Wanita') DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `angkatan` year(4) DEFAULT NULL,
  `foto_extention` varchar(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `mahasiswa`
--

INSERT INTO `mahasiswa` (`nrp`, `nama`, `gender`, `tanggal_lahir`, `angkatan`, `foto_extention`) VALUES
('001000001', 'Rafi Pratama', 'Pria', '2001-05-22', '2019', '.jpg'),
('001000002', 'Nadia Putri', 'Wanita', '2002-01-17', '2020', '.jpg'),
('001000003', 'Dimas Saputra', 'Pria', '2000-08-30', '2018', '.jpg'),
('001000004', 'Aulia Rahman', 'Pria', '2001-03-05', '2019', '.jpg'),
('001000005', 'Siti Nurhaliza', 'Wanita', '2001-09-11', '2019', '.jpg'),
('001000006', 'Kevin Santoso', 'Pria', '2000-12-08', '2018', '.jpg'),
('001000007', 'Melisa Wijaya', 'Wanita', '2002-06-19', '2020', '.jpg'),
('001000008', 'Farhan Rizky', 'Pria', '2001-07-03', '2019', '.jpg'),
('001000009', 'Clara Anggraini', 'Wanita', '2000-11-26', '2018', '.jpg'),
('001000010', 'Yusuf Maulana', 'Pria', '2002-02-14', '2020', '.jpg'),
('001000011', 'Intan Amelia', 'Wanita', '2001-10-09', '2019', '.jpg'),
('001000012', 'Bayu Nugroho', 'Pria', '2000-04-27', '2018', '.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `member_grup`
--

CREATE TABLE `member_grup` (
  `idgrup` int(11) NOT NULL,
  `username` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `member_grup`
--

INSERT INTO `member_grup` (`idgrup`, `username`) VALUES
(4, '001000004'),
(6, '001000004');

-- --------------------------------------------------------

--
-- Table structure for table `thread`
--

CREATE TABLE `thread` (
  `idthread` int(11) NOT NULL,
  `username_pembuat` varchar(20) NOT NULL,
  `idgrup` int(11) NOT NULL,
  `tanggal_pembuatan` datetime DEFAULT NULL,
  `status` enum('Open','Close') DEFAULT 'Open'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `thread`
--

INSERT INTO `thread` (`idthread`, `username_pembuat`, `idgrup`, `tanggal_pembuatan`, `status`) VALUES
(7, 'D00011', 6, '2026-01-13 21:07:17', 'Open'),
(8, 'D00011', 6, '2026-01-13 21:45:38', 'Open'),
(9, 'D00011', 6, '2026-01-13 21:46:08', 'Close'),
(10, '001000004', 6, '2026-01-13 22:18:44', 'Close');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `akun`
--
ALTER TABLE `akun`
  ADD PRIMARY KEY (`username`),
  ADD KEY `fk_akun_mahasiswa_idx` (`nrp_mahasiswa`),
  ADD KEY `fk_akun_dosen1_idx` (`npk_dosen`);

--
-- Indexes for table `chat`
--
ALTER TABLE `chat`
  ADD PRIMARY KEY (`idchat`),
  ADD KEY `fk_chat_thread1_idx` (`idthread`),
  ADD KEY `fk_chat_akun1_idx` (`username_pembuat`);

--
-- Indexes for table `dosen`
--
ALTER TABLE `dosen`
  ADD PRIMARY KEY (`npk`);

--
-- Indexes for table `event`
--
ALTER TABLE `event`
  ADD PRIMARY KEY (`idevent`),
  ADD KEY `fk_event_grup1_idx` (`idgrup`);

--
-- Indexes for table `grup`
--
ALTER TABLE `grup`
  ADD PRIMARY KEY (`idgrup`),
  ADD KEY `fk_grup_akun1_idx` (`username_pembuat`);

--
-- Indexes for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`nrp`);

--
-- Indexes for table `member_grup`
--
ALTER TABLE `member_grup`
  ADD PRIMARY KEY (`idgrup`,`username`),
  ADD KEY `fk_grup_has_akun_akun1_idx` (`username`),
  ADD KEY `fk_grup_has_akun_grup1_idx` (`idgrup`);

--
-- Indexes for table `thread`
--
ALTER TABLE `thread`
  ADD PRIMARY KEY (`idthread`),
  ADD KEY `fk_thread_akun1_idx` (`username_pembuat`),
  ADD KEY `fk_thread_grup1_idx` (`idgrup`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `chat`
--
ALTER TABLE `chat`
  MODIFY `idchat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `event`
--
ALTER TABLE `event`
  MODIFY `idevent` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `grup`
--
ALTER TABLE `grup`
  MODIFY `idgrup` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `thread`
--
ALTER TABLE `thread`
  MODIFY `idthread` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `akun`
--
ALTER TABLE `akun`
  ADD CONSTRAINT `fk_akun_dosen1` FOREIGN KEY (`npk_dosen`) REFERENCES `dosen` (`npk`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_akun_mahasiswa` FOREIGN KEY (`nrp_mahasiswa`) REFERENCES `mahasiswa` (`nrp`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `chat`
--
ALTER TABLE `chat`
  ADD CONSTRAINT `fk_chat_akun1` FOREIGN KEY (`username_pembuat`) REFERENCES `akun` (`username`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_chat_thread1` FOREIGN KEY (`idthread`) REFERENCES `thread` (`idthread`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `event`
--
ALTER TABLE `event`
  ADD CONSTRAINT `fk_event_grup1` FOREIGN KEY (`idgrup`) REFERENCES `grup` (`idgrup`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `grup`
--
ALTER TABLE `grup`
  ADD CONSTRAINT `fk_grup_akun1` FOREIGN KEY (`username_pembuat`) REFERENCES `akun` (`username`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `member_grup`
--
ALTER TABLE `member_grup`
  ADD CONSTRAINT `fk_grup_has_akun_akun1` FOREIGN KEY (`username`) REFERENCES `akun` (`username`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_grup_has_akun_grup1` FOREIGN KEY (`idgrup`) REFERENCES `grup` (`idgrup`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `thread`
--
ALTER TABLE `thread`
  ADD CONSTRAINT `fk_thread_akun1` FOREIGN KEY (`username_pembuat`) REFERENCES `akun` (`username`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_thread_grup1` FOREIGN KEY (`idgrup`) REFERENCES `grup` (`idgrup`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
