-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Gostitelj: 127.0.0.1
-- Čas nastanka: 24. sep 2025 ob 21.31
-- Različica strežnika: 10.4.32-MariaDB
-- Različica PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Zbirka podatkov: `chirp`
--

-- --------------------------------------------------------

--
-- Struktura tabele `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `author` varchar(255) NOT NULL,
  `content` mediumtext NOT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Odloži podatke za tabelo `posts`
--

INSERT INTO `posts` (`id`, `author`, `content`, `date`) VALUES
(11, 'test', '1', '2025-09-22 17:40:53'),
(12, 'test', '2', '2025-09-22 17:41:14'),
(13, 'test', '3', '2025-09-22 17:41:51'),
(14, 'test', '4', '2025-09-22 17:42:18'),
(18, 'test', 'ssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssss', '2025-09-22 20:46:46'),
(19, 'test', 'hello', '2025-09-23 20:13:42'),
(20, 'test', '232', '2025-09-23 20:14:14');

-- --------------------------------------------------------

--
-- Struktura tabele `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `age` int(15) NOT NULL,
  `privacy` varchar(15) NOT NULL DEFAULT 'public',
  `friends` varchar(255) DEFAULT NULL,
  `bio` text NOT NULL DEFAULT '[Empty]',
  `school` varchar(255) NOT NULL DEFAULT '[Empty]',
  `interests` text DEFAULT NULL,
  `verify` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Odloži podatke za tabelo `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `fullname`, `email`, `age`, `privacy`, `friends`, `bio`, `school`, `interests`, `verify`) VALUES
(6, 'test', '$2y$10$Y7qGUof5J8aH30Yh4nNFvu1rlQkCWIDolWLxKLcm2Kuw.5OwR.p/W', 'Test Test', 'qwqw', 12345, 'hc', NULL, 'hello', 'OŠTB', 'idk', 0),
(7, 'test1', '$2y$10$GbLsm3PWFcfDApxycKzSZ.qAihOJ5hPRQBOW7BFRuj.qCi5wX4KGO', '1212', 'lenko@12.com', 12, 'public', NULL, '[Empty]', '', NULL, 0),
(8, 'rt', '$2y$10$sATbGPhc66xov5PQ6g7amujgv94PW1zRifP2YoBtGMP8YPMlZwaTG', '', NULL, 0, 'public', NULL, '[Empty]', '', NULL, 0);

--
-- Indeksi zavrženih tabel
--

--
-- Indeksi tabele `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`);

--
-- Indeksi tabele `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT zavrženih tabel
--

--
-- AUTO_INCREMENT tabele `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT tabele `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
