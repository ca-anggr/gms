-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 11 Jun 2026 pada 08.19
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
-- Database: `insta`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `photos`
--

CREATE TABLE `photos` (
  `id` int(5) NOT NULL,
  `user_id` int(5) NOT NULL,
  `file_name` varchar(100) NOT NULL,
  `file_path` varchar(150) NOT NULL,
  `caption` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data untuk tabel `photos`
--

INSERT INTO `photos` (`id`, `user_id`, `file_name`, `file_path`, `caption`) VALUES
(1, 2, '20260611_062011_download (3).jpg', 'uploads/20260611_062011_download (3).jpg', 'A lighthouse and the sea'),
(2, 2, '20260611_062418_download (1).jpg', 'uploads/20260611_062418_download (1).jpg', 'Golden hour in the train'),
(4, 2, '20260611_062624_download.jpg', 'uploads/20260611_062624_download.jpg', 'Love'),
(5, 2, '20260611_063138_book.jpg', 'uploads/20260611_063138_book.jpg', 'Book is heaven'),
(6, 2, '20260611_063203_download (2).jpg', 'uploads/20260611_063203_download (2).jpg', 'coffee');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(5) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(150) NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `name`, `created_at`) VALUES
(1, 'cemongmong', 'cemong@gmail.com', '$2y$10$HiBfXMFSLlKDDNAUNu.Hou6usdu0mkdPhc/CBt0RgU427s2HVRTEa', 'Cemong', '2026-06-10 13:58:57'),
(2, 'Samsulsul', 'samsul@gmail.com', '$2y$10$kCBbhtdLIdJH0Qsiyr3PDOrpFJsfPCHf2OcGauFnZzGDdcwKqDsei', 'Samsul', '2026-06-11 04:03:36');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `photos`
--
ALTER TABLE `photos`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `photos`
--
ALTER TABLE `photos`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
