-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 05, 2023 at 08:56 AM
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
-- Database: `msib`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `kd_admin` varchar(30) NOT NULL,
  `nama_admin` varchar(30) NOT NULL,
  `email_admin` varchar(30) NOT NULL,
  `pswd_admin` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`kd_admin`, `nama_admin`, `email_admin`, `pswd_admin`) VALUES
('10', 'Rachmat', 'rachmat@gmail.com', '202cb962ac59075b964b07152d234b70'),
('109', 'Halim', 'Halim@gmail.com', '202cb962ac59075b964b07152d234b70');

-- --------------------------------------------------------

--
-- Table structure for table `dosen_pembimbing`
--

CREATE TABLE `dosen_pembimbing` (
  `NIP_Dosen_Pembimbing` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `Nama` char(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `email` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `dosen_pembimbing`
--

INSERT INTO `dosen_pembimbing` (`NIP_Dosen_Pembimbing`, `Nama`, `email`) VALUES
('00213', 'Pak Agus', 'agus@gmail.com'),
('0210', 'Pak Somad', 'somad@gmail.com'),
('1', '2', '2');

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `NIM_Mahasiswa` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `nama` char(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `alamat` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `Kd_Prodi` varchar(30) DEFAULT NULL,
  `NIP_Dosen_Pembimbing` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `mahasiswa`
--

INSERT INTO `mahasiswa` (`NIM_Mahasiswa`, `nama`, `alamat`, `Kd_Prodi`, `NIP_Dosen_Pembimbing`) VALUES
('213100219', 'Rachmat Darmawan', 'Bandung, Jawa Barat', '0012', '0210'),
('213100247', 'Dzakiyatul Husni', 'Magelang, Jawa Tengah', '0013', '00213'),
('213100259', 'Haneda Halim', 'Bantul, Yogyakarta', '001', '0210');

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswa_program_msib`
--

CREATE TABLE `mahasiswa_program_msib` (
  `no_mhs_msib` varchar(30) NOT NULL,
  `NIM_Mahasiswa` varchar(30) NOT NULL,
  `kode_mitra` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `mahasiswa_program_msib`
--

INSERT INTO `mahasiswa_program_msib` (`no_mhs_msib`, `NIM_Mahasiswa`, `kode_mitra`) VALUES
('1', '213100259', '003'),
('1009', '213100219', '003'),
('2131', '213100259', '003');

-- --------------------------------------------------------

--
-- Table structure for table `prodi`
--

CREATE TABLE `prodi` (
  `Kd_Prodi` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `Jenjang` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `Nama_prodi` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `prodi`
--

INSERT INTO `prodi` (`Kd_Prodi`, `Jenjang`, `Nama_prodi`) VALUES
('001', 'S1', 'Manajemen'),
('0012', 'S1', 'Sistem Informasi'),
('0013', 'S1', 'Informatika');

-- --------------------------------------------------------

--
-- Table structure for table `program_mbkmmsib`
--

CREATE TABLE `program_mbkmmsib` (
  `kode_mitra` varchar(20) NOT NULL,
  `jenis_program` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `PT_Mitra` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `program_mbkmmsib`
--

INSERT INTO `program_mbkmmsib` (`kode_mitra`, `jenis_program`, `PT_Mitra`) VALUES
('003', 'Studi Independent', 'Dicoding'),
('101', 'Studi Independent', 'Skilfull'),
('105', 'Magang Bersertifikat', 'Bank BCA'),
('107', 'Studi Independent', 'MySkill');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`kd_admin`);

--
-- Indexes for table `dosen_pembimbing`
--
ALTER TABLE `dosen_pembimbing`
  ADD PRIMARY KEY (`NIP_Dosen_Pembimbing`);

--
-- Indexes for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`NIM_Mahasiswa`),
  ADD KEY `mahasiswa_ibfk_4` (`Kd_Prodi`),
  ADD KEY `NIP_Dosen_Pembimbing` (`NIP_Dosen_Pembimbing`);

--
-- Indexes for table `mahasiswa_program_msib`
--
ALTER TABLE `mahasiswa_program_msib`
  ADD PRIMARY KEY (`no_mhs_msib`),
  ADD KEY `NIM_Mahasiswa` (`NIM_Mahasiswa`),
  ADD KEY `kode_mitra` (`kode_mitra`);

--
-- Indexes for table `prodi`
--
ALTER TABLE `prodi`
  ADD PRIMARY KEY (`Kd_Prodi`);

--
-- Indexes for table `program_mbkmmsib`
--
ALTER TABLE `program_mbkmmsib`
  ADD PRIMARY KEY (`kode_mitra`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD CONSTRAINT `mahasiswa_ibfk_4` FOREIGN KEY (`Kd_Prodi`) REFERENCES `prodi` (`Kd_Prodi`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `mahasiswa_ibfk_5` FOREIGN KEY (`NIP_Dosen_Pembimbing`) REFERENCES `dosen_pembimbing` (`NIP_Dosen_Pembimbing`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `mahasiswa_program_msib`
--
ALTER TABLE `mahasiswa_program_msib`
  ADD CONSTRAINT `mahasiswa_program_msib_ibfk_1` FOREIGN KEY (`NIM_Mahasiswa`) REFERENCES `mahasiswa` (`NIM_Mahasiswa`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `mahasiswa_program_msib_ibfk_2` FOREIGN KEY (`kode_mitra`) REFERENCES `program_mbkmmsib` (`kode_mitra`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
