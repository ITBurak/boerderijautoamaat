-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Gegenereerd op: 05 jan 2025 om 22:10
-- Serverversie: 10.4.28-MariaDB
-- PHP-versie: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `farm_vending_machine`
--

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Gegevens worden geëxporteerd voor tabel `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `created_at`) VALUES
(2, 'admin', '$2y$10$ojOPM.W/iLDiLJB5nRuOGO5oT6hV0Zz5ABUFlbHO4cq.YVvP3Eg/S', '2024-12-29 09:47:38');

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `session_id` varchar(255) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Gegevens worden geëxporteerd voor tabel `messages`
--

INSERT INTO `messages` (`id`, `name`, `email`, `message`, `created_at`) VALUES
(4, 'burak', 'burakatalay92@live.nl', 'test', '2025-01-01 12:19:13'),
(5, 'burak', 'burakatalay92@live.nl', 'test', '2025-01-01 12:28:19'),
(6, 'burak', 'burakatalay92@live.nl', 'hello world', '2025-01-01 12:47:26');

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `slot_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Gegevens worden geëxporteerd voor tabel `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `stock`, `image_path`, `created_at`, `slot_id`) VALUES
(1, 'Eggs', 2.99, 26, 'public/images/eggs.jpg', '2024-12-27 21:46:04', 1),
(2, 'Milk', 1.49, 19, 'public/images/milk.jpg', '2024-12-27 21:46:04', 2),
(3, 'Cheese', 4.50, 47, 'public/images/cheese.jpg', '2024-12-28 08:40:43', 3),
(4, 'Butter', 3.25, 34, 'public/images/butter.jpg', '2024-12-28 08:40:43', 4),
(5, 'Yogurt', 2.00, 21, 'public/images/yogurt.jpg', '2024-12-28 08:40:43', 5),
(6, 'Honey', 5.00, 10, 'public/images/honey.jpg', '2024-12-28 08:40:43', 6),
(7, 'Apples', 1.20, 59, 'public/images/apples.jpg', '2024-12-28 08:40:43', 7),
(8, 'Oranges', 1.50, 46, 'public/images/oranges.jpg', '2024-12-28 08:40:43', 8),
(9, 'Bread', 2.75, 32, 'public/images/bread.jpg', '2024-12-28 08:40:43', 9),
(10, 'Carrots', 1.00, 67, 'public/images/carrots.jpg', '2024-12-28 08:40:43', 10);

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `slots`
--

CREATE TABLE `slots` (
  `id` int(11) NOT NULL,
  `slot_number` int(11) NOT NULL,
  `status` enum('empty','occupied','unlocked','open') DEFAULT 'empty',
  `product_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `image_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Gegevens worden geëxporteerd voor tabel `slots`
--

INSERT INTO `slots` (`id`, `slot_number`, `status`, `product_id`, `created_at`, `image_path`) VALUES
(1, 1, 'occupied', 1, '2024-12-28 08:15:54', 'public/images/eggs.jpg'),
(2, 2, 'occupied', 2, '2024-12-28 08:15:54', 'public/images/milk.jpg'),
(3, 3, 'occupied', 3, '2024-12-28 08:15:54', 'public/images/cheese.jpg'),
(4, 4, 'occupied', 4, '2024-12-28 12:46:33', 'public/images/butter.jpg'),
(5, 5, 'occupied', 5, '2024-12-28 12:46:33', 'public/images/yogurt.jpg'),
(6, 6, 'occupied', 6, '2024-12-28 12:46:33', 'public/images/honey.jpg'),
(7, 7, 'occupied', 7, '2024-12-28 12:46:33', 'public/images/apples.jpg'),
(8, 8, 'occupied', 8, '2024-12-28 12:46:33', 'public/images/oranges.jpg'),
(9, 9, 'occupied', 9, '2024-12-28 12:46:33', 'public/images/bread.jpg'),
(10, 10, 'occupied', 10, '2024-12-28 12:46:33', 'public/images/carrots.jpg');

--
-- Indexen voor geëxporteerde tabellen
--

--
-- Indexen voor tabel `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexen voor tabel `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexen voor tabel `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexen voor tabel `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexen voor tabel `slots`
--
ALTER TABLE `slots`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- AUTO_INCREMENT voor geëxporteerde tabellen
--

--
-- AUTO_INCREMENT voor een tabel `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT voor een tabel `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT voor een tabel `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT voor een tabel `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT voor een tabel `slots`
--
ALTER TABLE `slots`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Beperkingen voor geëxporteerde tabellen
--

--
-- Beperkingen voor tabel `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Beperkingen voor tabel `slots`
--
ALTER TABLE `slots`
  ADD CONSTRAINT `slots_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
