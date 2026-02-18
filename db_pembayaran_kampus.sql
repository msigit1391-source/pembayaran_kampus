-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 18, 2026 at 02:11 AM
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
-- Database: `db_pembayaran_kampus`
--

-- --------------------------------------------------------

--
-- Table structure for table `kategori_pembayaran`
--

CREATE TABLE `kategori_pembayaran` (
  `id` int(11) NOT NULL,
  `nama_pembayaran` varchar(50) NOT NULL,
  `kode` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori_pembayaran`
--

INSERT INTO `kategori_pembayaran` (`id`, `nama_pembayaran`, `kode`) VALUES
(1, 'SPP Semester 1', 'SPP01'),
(2, 'Uang Gedung', 'GDG'),
(3, 'Seragam Almamater', 'SRG'),
(4, 'Buku Paket', 'BKU'),
(5, 'Wisuda', 'WSD');

-- --------------------------------------------------------

--
-- Table structure for table `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `id` int(11) NOT NULL,
  `nim` varchar(20) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `jurusan` varchar(50) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `angkatan` year(4) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mahasiswa`
--

INSERT INTO `mahasiswa` (`id`, `nim`, `nama_lengkap`, `jurusan`, `no_hp`, `angkatan`, `created_at`) VALUES
(1, '2024001', 'Budi Santoso', 'Teknik Informatika', '', '2024', '2026-02-17 15:09:50'),
(2, '2024002', 'Siti Aminah', 'Akuntansi', '', '2024', '2026-02-17 15:09:50'),
(3, '2024123', 'Yono Bakri', 'Manajemen', '', '2026', '2026-02-17 16:22:45'),
(4, '2026005', 'Yunan Sanjaya', 'Teknik Informatika', '0895371055128', '2026', '2026-02-18 00:06:30');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int(11) NOT NULL,
  `no_referensi` varchar(50) NOT NULL,
  `mahasiswa_id` int(11) NOT NULL,
  `tgl_bayar` date NOT NULL,
  `total_bayar` decimal(15,2) NOT NULL,
  `metode_bayar` enum('Transfer','Tunai','QRIS','VA') DEFAULT 'Transfer',
  `bukti_foto` varchar(255) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi`
--

INSERT INTO `transaksi` (`id`, `no_referensi`, `mahasiswa_id`, `tgl_bayar`, `total_bayar`, `metode_bayar`, `bukti_foto`, `keterangan`, `created_at`) VALUES
(1, 'TRX-2024-001', 1, '2024-02-17', 5750000.00, 'Transfer', NULL, 'Lunas SPP dan perlengkapan', '2026-02-17 15:09:50'),
(2, 'TRX-20260217162259634', 1, '2026-02-17', 400000.00, 'Transfer', NULL, 'Input via Web App', '2026-02-17 15:22:59'),
(3, 'TRX-20260217162646278', 2, '2026-02-17', 400000.00, 'Transfer', NULL, 'Input via Web App', '2026-02-17 15:26:46'),
(4, 'TRX-20260217173229920', 3, '2026-02-17', 5000000.00, 'Transfer', NULL, 'Input via Web App', '2026-02-17 16:32:29'),
(5, 'TRX-20260218012206138', 4, '2026-02-18', 400000.00, 'Transfer', NULL, 'Input via Web App', '2026-02-18 00:22:06'),
(6, 'TRX-20260218012532791', 4, '2026-02-18', 200000.00, 'Transfer', NULL, 'Input via Web App', '2026-02-18 00:25:32');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi_detail`
--

CREATE TABLE `transaksi_detail` (
  `id` int(11) NOT NULL,
  `transaksi_id` int(11) NOT NULL,
  `kategori_id` int(11) NOT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `status_pembayaran` enum('Lunas','Cicilan') DEFAULT 'Lunas',
  `cicilan_ke` int(11) DEFAULT 1,
  `sisa_tagihan` decimal(15,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transaksi_detail`
--

INSERT INTO `transaksi_detail` (`id`, `transaksi_id`, `kategori_id`, `nominal`, `status_pembayaran`, `cicilan_ke`, `sisa_tagihan`) VALUES
(1, 1, 1, 3000000.00, 'Lunas', 1, 0.00),
(2, 1, 2, 2000000.00, 'Lunas', 1, 0.00),
(3, 1, 3, 500000.00, 'Lunas', 1, 0.00),
(4, 1, 4, 250000.00, 'Lunas', 1, 0.00),
(5, 1, 1, 3000000.00, 'Cicilan', 1, 2000000.00),
(6, 1, 2, 2000000.00, 'Cicilan', 1, 8000000.00),
(7, 1, 3, 500000.00, 'Lunas', 1, 0.00),
(8, 2, 2, 100000.00, 'Lunas', 1, 0.00),
(9, 2, 1, 100000.00, 'Lunas', 1, 0.00),
(10, 2, 3, 100000.00, 'Lunas', 1, 0.00),
(11, 2, 4, 100000.00, 'Lunas', 1, 0.00),
(12, 3, 1, 400000.00, 'Lunas', 1, 0.00),
(13, 4, 2, 3000000.00, 'Lunas', 1, 0.00),
(14, 4, 1, 500000.00, 'Lunas', 1, 0.00),
(15, 4, 3, 1500000.00, 'Lunas', 1, 0.00),
(16, 5, 1, 400000.00, 'Lunas', 1, 0.00),
(17, 6, 1, 200000.00, 'Cicilan', 1, 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','mahasiswa') NOT NULL,
  `mahasiswa_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `mahasiswa_id`) VALUES
(1, 'admin', '$2a$12$ZmSO1WpjG16lo2sa/03Vtu5nBBNVXEYCZsxF8NUH9twfD9POvZGKu', 'admin', NULL),
(2, 'budi', '$2a$12$ZmSO1WpjG16lo2sa/03Vtu5nBBNVXEYCZsxF8NUH9twfD9POvZGKu', 'mahasiswa', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kategori_pembayaran`
--
ALTER TABLE `kategori_pembayaran`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nim_unique` (`nim`);

--
-- Indexes for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ref_unique` (`no_referensi`),
  ADD KEY `fk_transaksi_mhs` (`mahasiswa_id`);

--
-- Indexes for table `transaksi_detail`
--
ALTER TABLE `transaksi_detail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_detail_trx` (`transaksi_id`),
  ADD KEY `fk_detail_kategori` (`kategori_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kategori_pembayaran`
--
ALTER TABLE `kategori_pembayaran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `mahasiswa`
--
ALTER TABLE `mahasiswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `transaksi_detail`
--
ALTER TABLE `transaksi_detail`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `fk_transaksi_mhs` FOREIGN KEY (`mahasiswa_id`) REFERENCES `mahasiswa` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `transaksi_detail`
--
ALTER TABLE `transaksi_detail`
  ADD CONSTRAINT `fk_detail_kategori` FOREIGN KEY (`kategori_id`) REFERENCES `kategori_pembayaran` (`id`),
  ADD CONSTRAINT `fk_detail_trx` FOREIGN KEY (`transaksi_id`) REFERENCES `transaksi` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
