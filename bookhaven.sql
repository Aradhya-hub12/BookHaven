-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 30, 2026 at 04:51 PM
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
-- Database: `bookhaven`
--

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `email`, `password`, `created_at`) VALUES
(1, 'Shaily Mishra', 'nritydhya@gmail.com', '$2y$10$nogBmj1Kd.DcJgnux8jG.uaYaeHZPxrpm35ki83MbW3MN3tt11RBW', '2026-07-28 10:39:19'),
(2, 'amal', 'cpmi777@gmail.com', '$2y$10$x4hVN6LJyvDhlVsTb6qpV.HbIipR6x5e.GnjEuDd2kMUPPB.mNBqu', '2026-07-28 10:48:29'),
(3, 'ram', 'abc123@gmail.com', '$2y$10$/Ld6PWVXa8vi/za7TXhu9ek63v9LtlbyFOlfELA4T6Buk7SPm5SWG', '2026-07-28 12:33:45'),
(5, 'shyam', 'pqr@gmail.com', '$2y$10$2.Gg/vNgIqfBBPvzZYMWJeRN7hEDK9PK5I1g1iK9f/XKCvC8CjpV2', '2026-07-28 12:36:54'),
(6, 'manu', 'def@gmail.com', '$2y$10$RWvhn.5NMt6./bi5YjOkPeWK5JiqbKUpK7PgqwMFymHQUOsXUTpuK', '2026-07-28 16:38:27');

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
