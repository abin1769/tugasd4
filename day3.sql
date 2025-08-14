-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 13 Agu 2025 pada 18.18
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `day3`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `id` int(11) NOT NULL,
  `nama_mahasiswa` varchar(255) NOT NULL,
  `nim` varchar(255) NOT NULL,
  `jk` enum('Laki-laki','Perempuan','','') NOT NULL,
  `fakultas` varchar(255) NOT NULL,
  `prodi` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `mahasiswa`
--

INSERT INTO `mahasiswa` (`id`, `nama_mahasiswa`, `nim`, `jk`, `fakultas`, `prodi`) VALUES
(19, 'SHAFWAN ABHINAYA', '26192836', 'Laki-laki', 'Sekolah Teknik Elektro dan Informatika (STEI)', 'Teknik Elektro'),
(21, 'PUTRA RAMADHAN', '25102948', 'Laki-laki', 'Sekolah Bisnis dan Manajemen (SBM)', 'Bisnis Internasional'),
(22, 'MAULIDAH HABIBAH', '22102938', 'Perempuan', 'Fakultas Matematika dan Ilmu Pengetahuan Alam (FMIPA)', 'Astronomi'),
(28, 'SHEZINA ALIQA GABRIEL', '22138602', 'Perempuan', 'Fakultas Teknik Mesin dan Dirgantara (FTMD)', 'Teknik Dirgantara'),
(29, 'REYNA AGNELA CHARLES', '24109332', 'Perempuan', 'Fakultas Seni Rupa dan Desain (FSRD)', 'Desain Interior'),
(30, 'FAAIZ MUFARAQ', '25019384', 'Laki-laki', 'Sekolah Teknik Elektro dan Informatika (STEI)', 'Teknik Biomedis'),
(31, 'KALILAH KHAIRIYAH', '2510293', 'Perempuan', 'Fakultas Teknik Mesin dan Dirgantara (FTMD)', 'Teknik Mesin'),
(32, 'BINTANG', '23917873', 'Perempuan', 'Sekolah Teknik Elektro dan Informatika (STEI)', 'Teknik Tenaga Listrik');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `mahasiswa`
--
ALTER TABLE `mahasiswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
