-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 11 Des 2025 pada 05.54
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
-- Database: `db_pengadaian`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `gadai`
--

CREATE TABLE `gadai` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `nama_pelanggan` varchar(255) NOT NULL,
  `deskripsi_barang` text NOT NULL,
  `pinjaman_diajukan` decimal(10,2) NOT NULL,
  `nilai_taksiran` decimal(10,2) NOT NULL,
  `pinjaman_disetujui` decimal(10,2) DEFAULT NULL,
  `tanggal_gadai` date NOT NULL,
  `jatuh_tempo` date NOT NULL,
  `status` varchar(50) DEFAULT 'Aktif',
  `status_pengajuan` varchar(50) NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `gadai`
--

INSERT INTO `gadai` (`id`, `user_id`, `nama_pelanggan`, `deskripsi_barang`, `pinjaman_diajukan`, `nilai_taksiran`, `pinjaman_disetujui`, `tanggal_gadai`, `jatuh_tempo`, `status`, `status_pengajuan`) VALUES
(1, 0, 'Arsita', 'kontol davi', 0.00, 100000.00, 2000000.00, '0000-00-00', '2026-01-10', 'Aktif', 'Pending');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `no_telp` varchar(15) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `no_telp`, `password`, `role`) VALUES
(3, 'bian', NULL, '$2y$10$FHvgklQyRM3AILLkbUibOukK849/it7mYyVW/fYCoByQQeuUSsSR2', 'user'),
(4, 'admin', NULL, '$2y$10$.4S.zFmVFXiwv77jXRM4vep7GjOTkdugv639RGwWIeWaQ7uqHEooq', 'admin'),
(5, 'rudi', NULL, '$2y$10$3RrN3h0l1fScevSVAWqPNOlsnHM0VnGLBw1EzJvkcS/IcfB/klI1.', 'user'),
(6, 'dewi', '12345678', '$2y$10$A4q1sBerjXa66yZaZd7DDu89rCXKGWcjnHGbNcGot91LfEJPBF8Oi', 'user'),
(7, 'jaki', '08979775454', '$2y$10$fb1BlFibSXvPuVPqqEDmkuf.2XVHbE0GJT2UtsEZ2YeQUVkl96Zbe', 'user'),
(8, 'iksan', '087654321', '$2y$10$ZEjO24fA4WX61B.wlhXQZeqe3H.aI1QBFVyPL7w.v23qXyuSr3l4G', 'user'),
(9, 'deden', '085881162335', '$2y$10$tuc9i6vrMFZVEUeRzb8j3.BypdHSgR7cQLc/XOWTDp05BUDC.TEoK', 'user');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `gadai`
--
ALTER TABLE `gadai`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `gadai`
--
ALTER TABLE `gadai`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
