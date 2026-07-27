-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 27, 2026 at 04:01 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fishchain`
--

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `user_role` enum('Supplier','Transporter','Buyer','Admin') NOT NULL DEFAULT 'Buyer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `user_role`, `created_at`) VALUES
(1, 'John Supplier', 'supplier@fishchain.com', '$2y$10$4.9M3xYg.N0L7qO6M8gELe7x.6i2wY3sJkX1kZ2y3x4v5w6a7b8c', 'Supplier', '2026-07-27 12:45:33'),
(2, 'Tom Transporter', 'transporter@fishchain.com', '$2y$10$4.9M3xYg.N0L7qO6M8gELe7x.6i2wY3sJkX1kZ2y3x4v5w6a7b8c', 'Transporter', '2026-07-27 12:45:33'),
(3, 'Betty Buyer', 'buyer@fishchain.com', '$2y$10$4.9M3xYg.N0L7qO6M8gELe7x.6i2wY3sJkX1kZ2y3x4v5w6a7b8c', 'Buyer', '2026-07-27 12:45:33'),
(4, 'Alice Admin', 'admin@fishchain.com', '$2y$10$4.9M3xYg.N0L7qO6M8gELe7x.6i2wY3sJkX1kZ2y3x4v5w6a7b8c', 'Admin', '2026-07-27 12:45:33'),
(5, 'Supplier', 'supplier@email.com', '$2y$10$D6IQ1SLZ3KdTqKGRsN8vneYrg6LIc./7o5MMftNF4V73EvrD3xo5K', 'Supplier', '2026-07-27 13:04:32'),
(6, 'trasnporter', 'transporter@email.com', '$2y$10$SdekYO5H0V76lEYPY9IyqeXE7u4wB5cLLVrcuHholXpMSN9s.5AOW', 'Transporter', '2026-07-27 13:05:59'),
(7, 'buyer', 'buyer@email.com', '$2y$10$M2yk/HS3z1ix16v7TYGb7uus80HryorhJVrVAUR9o2Lim0Ja.25bK', 'Buyer', '2026-07-27 13:06:44');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
