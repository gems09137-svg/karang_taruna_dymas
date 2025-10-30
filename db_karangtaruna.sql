-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 30, 2025 at 06:27 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_karangtaruna`
--

-- --------------------------------------------------------

--
-- Table structure for table `jabatan`
--

CREATE TABLE `jabatan` (
  `id` int(11) NOT NULL,
  `nama_jabatan` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jabatan`
--

INSERT INTO `jabatan` (`id`, `nama_jabatan`, `deskripsi`) VALUES
(1, 'Ketua', 'Ketua Umum Karang Taruna'),
(2, 'Sekretaris', 'Sekretaris Karang Taruna'),
(3, 'Bendahara', 'Bendahara Karang Taruna'),
(4, 'Anggota', 'Anggota Biasa Karang Taruna');

-- --------------------------------------------------------

--
-- Table structure for table `kegiatan`
--

CREATE TABLE `kegiatan` (
  `id` int(11) NOT NULL,
  `nama_kegiatan` varchar(255) NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `tempat` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kegiatan`
--

INSERT INTO `kegiatan` (`id`, `nama_kegiatan`, `tanggal_mulai`, `tanggal_selesai`, `tempat`, `deskripsi`) VALUES
(1, 'Bakti Sosial Ramadhan', '2024-03-10', '2024-03-10', 'Masjid Al-Hikmah', 'Pembagian takjil dan santunan anak yatim.'),
(2, 'Lomba 17 Agustusan', '2024-08-15', '2024-08-17', 'Lapangan Desa', 'Berbagai macam lomba untuk memeriahkan HUT RI.'),
(3, 'Pelatihan Kewirausahaan', '2024-09-20', '2024-09-21', 'Aula Kantor Desa', 'Pelatihan cara membuat kerajinan tangan dari limbah.');

-- --------------------------------------------------------

--
-- Table structure for table `keuangan`
--

CREATE TABLE `keuangan` (
  `id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `jenis_transaksi` enum('Masuk','Keluar') NOT NULL,
  `keterangan` text NOT NULL,
  `jumlah` decimal(15,2) NOT NULL,
  `id_user` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `keuangan`
--

INSERT INTO `keuangan` (`id`, `tanggal`, `jenis_transaksi`, `keterangan`, `jumlah`, `id_user`) VALUES
(1, '2024-05-05', 'Keluar', 'Pembelian Alat Tulis Kantor', 25000.00, NULL),
(2, '2025-10-23', 'Masuk', '200000', 3000.00, 2),
(3, '2025-10-23', 'Masuk', 'hhhh', 30000.00, 2);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nik` varchar(50) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `tempat_lahir` varchar(100) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `alamat` text DEFAULT NULL,
  `no_hp` varchar(15) DEFAULT NULL,
  `id_jabatan` int(11) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','anggota') NOT NULL DEFAULT 'anggota'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nik`, `nama`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `alamat`, `no_hp`, `id_jabatan`, `password`, `role`) VALUES
(1, 'ADMIN001', 'Admin Karang Taruna', 'Jakarta', '1990-01-01', 'Laki-laki', 'Alamat Admin', '08123456789', 1, '0000', 'admin'),
(2, '0237346646', 'awe', 'ngalian', '2025-10-08', 'Perempuan', 'jalan palangka raya', '082133782365', NULL, '$2y$10$q5joZV0TjM7n1JMB7sZOEuucxOPDpxccOFiyCwwLR82/0uPq/HCay', 'anggota'),
(3, '023734664621', 'awe2', 'ngalian', '2025-10-22', 'Perempuan', 'dwdasd', '21321', NULL, '$2y$10$r6TvwDxLGlKN./HLHj5.G.gr7bwCovoPr3DP7If2YxECb16.K2PF2', 'anggota'),
(4, '001', 'awe', 'ngalian', '2025-10-11', 'Laki-laki', 'rumah', '21321', NULL, '$2y$10$/hEB4.GkTeaJBY8kcH0GD.vKipHEWNDZxGdL8Ha95yWlq2uO/KbQa', 'anggota'),
(5, '0237346648', 'dymas', 'ngalian', '2025-10-23', 'Laki-laki', 'dwadssadw', '3843947913', NULL, '$2y$10$AIPsCon8UIUkb3PPjntTDuyeVNrlENg6ZAh1Xg44gGIhXVK8YutFy', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `jabatan`
--
ALTER TABLE `jabatan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama_jabatan` (`nama_jabatan`);

--
-- Indexes for table `kegiatan`
--
ALTER TABLE `kegiatan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `keuangan`
--
ALTER TABLE `keuangan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_keuangan_users1_idx` (`id_user`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nik` (`nik`),
  ADD KEY `fk_users_jabatan_idx` (`id_jabatan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `jabatan`
--
ALTER TABLE `jabatan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `kegiatan`
--
ALTER TABLE `kegiatan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `keuangan`
--
ALTER TABLE `keuangan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `keuangan`
--
ALTER TABLE `keuangan`
  ADD CONSTRAINT `fk_keuangan_users1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE NO ACTION;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_jabatan` FOREIGN KEY (`id_jabatan`) REFERENCES `jabatan` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
