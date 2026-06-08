-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 31 Bulan Mei 2026 pada 09.31
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `smps`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `absensi`
--

CREATE TABLE `absensi` (
  `id` int(10) UNSIGNED NOT NULL,
  `siswa_id` int(10) UNSIGNED NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `tanggal` date NOT NULL,
  `sholat` varchar(30) NOT NULL,
  `status` varchar(30) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `absensi`
--

INSERT INTO `absensi` (`id`, `siswa_id`, `jenis_kelamin`, `tanggal`, `sholat`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'P', '2026-05-26', 'Dhuha', 'Uzur', '2026-05-25 23:19:33', NULL),
(2, 7, 'P', '2026-05-28', 'Dzuhur', 'Hadir', '2026-05-28 04:25:29', NULL),
(3, 6, 'P', '2026-05-28', 'Dzuhur', 'Uzur', '2026-05-28 04:25:41', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `menstruasi`
--

CREATE TABLE `menstruasi` (
  `id` int(10) UNSIGNED NOT NULL,
  `siswi_id` int(10) UNSIGNED NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `siswa`
--

CREATE TABLE `siswa` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama` varchar(150) NOT NULL,
  `nis` varchar(50) NOT NULL,
  `kelas` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `siswa`
--

INSERT INTO `siswa` (`id`, `nama`, `nis`, `kelas`, `created_at`, `updated_at`) VALUES
(1, 'Luqman', '260101', 'X TSM 1', '2026-05-25 01:04:56', '2026-05-25 01:05:34'),
(2, 'Angga', '240102', 'X TSM 1', '2026-05-25 23:26:58', NULL),
(3, 'Permana', '260103', 'X TSM 2', '2026-05-25 23:27:31', NULL),
(4, 'Putra', '260104', 'X TSM 2', '2026-05-25 23:27:57', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `siswi`
--

CREATE TABLE `siswi` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama` varchar(150) NOT NULL,
  `nis` varchar(50) NOT NULL,
  `kelas` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `siswi`
--

INSERT INTO `siswi` (`id`, `nama`, `nis`, `kelas`, `created_at`, `updated_at`) VALUES
(1, 'Rohayati', '260201', 'X TKJ 1', '2026-05-25 01:06:26', NULL),
(2, 'Anis', '260202', 'X TKJ 1', '2026-05-25 23:20:37', '2026-05-25 23:21:25'),
(3, 'Tria', '260203', 'X TKJ 1', '2026-05-25 23:21:09', '2026-05-25 23:21:40'),
(4, 'Fauziah', '260204', 'X TKJ 2', '2026-05-25 23:23:09', NULL),
(6, 'Ibnatus', '260205', 'X TKJ 2', '2026-05-25 23:24:37', NULL),
(7, 'Shalihah', '260206', 'X TKJ 2', '2026-05-25 23:25:09', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama` varchar(150) DEFAULT NULL,
  `email` varchar(190) NOT NULL,
  `role` enum('admin','guru_laki_laki','guru_perempuan') NOT NULL,
  `foto` text DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `role`, `foto`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 'Lita', 'ryati7239@gmail.com', 'admin', NULL, 1, '2026-05-25 00:54:05', NULL),
(2, 'Ade', 'roha9474@gmail.com', 'guru_laki_laki', NULL, 1, '2026-05-25 00:54:05', NULL),
(3, 'Suyati', '1901rohayati@gmail.com', 'guru_perempuan', NULL, 1, '2026-05-25 00:54:05', NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `absensi`
--
ALTER TABLE `absensi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_absensi_orang_sholat` (`siswa_id`,`jenis_kelamin`,`tanggal`,`sholat`),
  ADD KEY `idx_absensi_tanggal` (`tanggal`),
  ADD KEY `idx_absensi_sholat` (`sholat`),
  ADD KEY `idx_absensi_status` (`status`);

-- Indeks untuk tabel `menstruasi`
--
ALTER TABLE `menstruasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_menstruasi_siswi` (`siswi_id`),
  ADD KEY `idx_menstruasi_tanggal` (`tanggal_mulai`,`tanggal_selesai`);

--
-- Indeks untuk tabel `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_siswa_nis` (`nis`);

--
-- Indeks untuk tabel `siswi`
--
ALTER TABLE `siswi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_siswi_nis` (`nis`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_users_email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `absensi`
--
ALTER TABLE `absensi`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

-- AUTO_INCREMENT untuk tabel `menstruasi`
--
ALTER TABLE `menstruasi`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `siswi`
--
ALTER TABLE `siswi`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `menstruasi`
--
ALTER TABLE `menstruasi`
  ADD CONSTRAINT `fk_menstruasi_siswi` FOREIGN KEY (`siswi_id`) REFERENCES `siswi` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
