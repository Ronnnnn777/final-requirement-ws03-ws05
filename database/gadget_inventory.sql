-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: May 13, 2026 at 08:10 PM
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
-- Database: `gadget_inventory`
--

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` varchar(16) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `status` enum('pending','approved','archived') NOT NULL DEFAULT 'pending',
  `created_by` varchar(16) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `name`, `description`, `quantity`, `status`, `created_by`, `created_at`) VALUES
('05764c221c84fbca', 'Meta Quest 3 128GB', 'Breakthrough mixed reality with powerful performance.', 16, 'approved', 'sa00000000000001', '2026-05-13 18:09:24'),
('0c285bf2d8a43147', 'Mac Studio M2 Max', 'Compact powerhouse for creators, with incredible performance.', 8, 'approved', 'sa00000000000001', '2026-05-13 18:09:24'),
('0c93199c183e5e87', 'Nintendo Switch OLED', 'Vivid 7-inch OLED screen, wide adjustable stand, and wired LAN port.', 50, 'approved', 'sa00000000000001', '2026-05-13 18:09:24'),
('2323bfcb80600633', 'Lenovo Legion Go', 'Handheld gaming PC with detachable controllers and 8.8\" QHD+ display.', 14, 'approved', 'sa00000000000001', '2026-05-13 18:09:24'),
('41c97dbe5c043059', 'MacBook Neo', 'A 12 inch laptop with no backlit keyboard', 1, 'pending', 'a6fad4c8d8fabb37', '2026-05-13 18:05:27'),
('52a14a9c161748a6', 'Alienware Aurora R16', 'Desktop gaming with optimized airflow and liquid cooling.', 5, 'approved', 'sa00000000000001', '2026-05-13 18:09:24'),
('5b1e55f57cf8625c', 'Sony WH-1000XM5', 'Industry-leading noise cancellation and premium sound quality.', 45, 'approved', 'sa00000000000001', '2026-05-13 18:09:24'),
('6933de817af80000', 'Xbox Series X', 'The fastest, most powerful Xbox ever.', 35, 'approved', 'sa00000000000001', '2026-05-13 18:09:24'),
('710097749474a6fe', 'Dell XPS 15', 'Powerful performance with a stunning OLED touch display.', 10, 'approved', 'sa00000000000001', '2026-05-13 18:09:24'),
('83192c27f4a94e95', 'Nothing Phone (2)', 'Unique Glyph Interface, premium performance, and refined OS.', 22, 'approved', 'sa00000000000001', '2026-05-13 18:09:24'),
('836c7dccb73055aa', 'iPhone 15 Pro Max', 'Titanium design, A17 Pro chip, Action button, and 5x Telephoto camera.', 25, 'approved', 'sa00000000000001', '2026-05-13 18:09:24'),
('9af7a04198a08dee', 'MacBook Air M3 13\"', 'Supercharged by the M3 chip, with a strikingly thin design.', 30, 'approved', 'sa00000000000001', '2026-05-13 18:09:24'),
('9ed6cc3d015d3d69', 'ASUS ROG Ally Z1 Extreme', 'A true Windows gaming handheld with stunning performance.', 18, 'approved', 'sa00000000000001', '2026-05-13 18:09:24'),
('b5f069cf94576642', 'Keychron Q1 Max', 'Full metal wireless mechanical keyboard with high-end features.', 33, 'approved', 'sa00000000000001', '2026-05-13 18:09:24'),
('b680e201c0ae59ab', 'GoPro HERO12 Black', 'Incredible image quality, even better HyperSmooth video stabilization.', 28, 'approved', 'sa00000000000001', '2026-05-13 18:09:24'),
('b78f9c0fa658808c', 'PlayStation 5 Slim', 'The best of gaming with a smaller, sleeker design.', 40, 'approved', 'sa00000000000001', '2026-05-13 18:09:24'),
('b8184f9ac69cc36b', 'Logitech G Pro X Superlight 2', 'The next evolution of our championship-winning gaming mouse.', 60, 'approved', 'sa00000000000001', '2026-05-13 18:09:24'),
('bdbe88bd55122258', 'Google Pixel 8 Pro', 'The best of Google AI, featuring the most advanced Pixel camera yet.', 12, 'approved', 'sa00000000000001', '2026-05-13 18:09:24'),
('ef0e65538e126569', 'Samsung Galaxy S24 Ultra', 'AI-powered features, Snapdragon 8 Gen 3, and Titanium frame.', 15, 'approved', 'sa00000000000001', '2026-05-13 18:09:24'),
('faac0347502e62f8', 'Razer Blade 16', 'World\'s first 16\" dual-mode Mini-LED display gaming laptop.', 7, 'approved', 'sa00000000000001', '2026-05-13 18:09:24'),
('fb1f37110f48416c', 'Steam Deck OLED 512GB', 'HDR OLED display, longer battery life, and faster downloads.', 20, 'approved', 'sa00000000000001', '2026-05-13 18:09:24');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` varchar(16) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('super_admin','admin','regular') NOT NULL DEFAULT 'regular',
  `status` enum('active','archived') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password_hash`, `role`, `status`, `created_at`) VALUES
('2c672a7480764bc1', 'jomari', '$2y$10$j7ITdA.JQi6vpfDj6QKy3eyTxnBZ413b0z7HE.96Y5tUAZdXiaGA.', 'regular', 'active', '2026-05-03 03:59:15'),
('81ca4b29ce198646', 'superadmin', '$2y$10$Qj20t9p6pV8lJV.ns7U9u.mdf8wj/ctPHBXm5OMDV6tXCU40nrm0G', 'super_admin', 'active', '2026-03-10 17:31:07'),
('a6fad4c8d8fabb37', 'Aaron', '$2y$10$0u8Tk.nd/e.g7ikmrhco/eMh.Adev6neOPOmy8kouoEwptnWr.j1a', 'regular', 'active', '2026-05-13 15:54:00'),
('bae2ab7548dd064b', 'ivan', '$2y$10$EsgwfNEzTjQ6OAvb0dbzRebuDI/hNQg0USqXb5AMj6sCFlR4bxsay', 'admin', 'active', '2026-05-03 04:00:03');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `items`
--
ALTER TABLE `items`
  ADD CONSTRAINT `items_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

--
--

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
