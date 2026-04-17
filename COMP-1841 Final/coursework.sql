-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 17, 2026 at 06:01 PM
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
-- Database: `coursework`
--

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `admin_reply` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(50) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `name`, `email`, `message`, `admin_reply`, `created_at`, `status`) VALUES
(1, 'MInh Tam', 'tomhuynhavd@gmail.com', 'can you change my review', 'yes', '2026-04-17 07:56:22', 'Replied'),
(3, 'nguyên', 'nguyenle@gmail.com', 'ông code web đỉnh quá', 'oke ông', '2026-04-17 04:11:28', 'Replied');

-- --------------------------------------------------------

--
-- Table structure for table `film`
--

CREATE TABLE `film` (
  `id` int(11) NOT NULL,
  `movie` text DEFAULT NULL,
  `date` datetime DEFAULT NULL,
  `description` varchar(500) DEFAULT NULL,
  `poster` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `film`
--

INSERT INTO `film` (`id`, `movie`, `date`, `description`, `poster`) VALUES
(2, 'Slient Hillll', '2026-02-01 11:28:19', 'Horror movie about the death town', 'slienthill.jpg'),
(3, 'Zootopia', '2026-01-21 17:28:39', 'A world run by animal', 'zootopia.jpg'),
(4, 'Tom & Jerry', '0000-00-00 00:00:00', 'The never-ending battle between cat and mouse', 'tomandjerry.jpg'),
(5, 'Tho Oii', '2026-04-17 13:29:36', 'A movie about the family\r\n', 'thooi.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `review`
--

CREATE TABLE `review` (
  `id` int(11) NOT NULL,
  `information` text DEFAULT NULL,
  `date` date DEFAULT NULL,
  `filmid` int(11) DEFAULT NULL,
  `poster` varchar(255) DEFAULT NULL,
  `userid` int(11) NOT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `review`
--

INSERT INTO `review` (`id`, `information`, `date`, `filmid`, `poster`, `userid`, `image`) VALUES
(21, 'nice', '2026-04-13', 4, NULL, 1, NULL),
(23, 'phim hay quá em ơi', '2026-04-15', 3, NULL, 1, NULL),
(26, 'nicee', '2026-04-17', 5, 'Hoppers-022726-04-60288b7e510d491a8f351de388dc1b29.jpg', 1, NULL),
(27, 'ád', '2026-04-17', 3, '', 1, NULL),
(28, 'woahh', '2026-04-17', 5, 'Hoppers-022726-04-60288b7e510d491a8f351de388dc1b29.jpg', 1, NULL),
(30, 'nicee', '2026-04-17', 3, 'Hoppers-022726-04-60288b7e510d491a8f351de388dc1b29.jpg', 3, NULL),
(32, 'nice', '2026-04-17', 2, '0f390072-1c19-4161-888c-34b7374af5e1_text.gif', 2, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(500) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `name`, `email`, `password`) VALUES
(1, 'Alex', 'alexabd@gmail.com', '1234'),
(2, 'Tom', 'tomedf@gmail.com', '1234'),
(3, 'Bob', 'bobxyz@gmail.com', '1234'),
(4, 'Sarah', 'sarahomg@gmail.com', '$2y$10$d6/071TKjeZe3aUDpMcY0u8bQY2UPPgOvkJWaQhPCJzK4uecCK9xK');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `film`
--
ALTER TABLE `film`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `review`
--
ALTER TABLE `review`
  ADD PRIMARY KEY (`id`),
  ADD KEY `flimid` (`filmid`),
  ADD KEY `userid` (`userid`),
  ADD KEY `image` (`image`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `film`
--
ALTER TABLE `film`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `review`
--
ALTER TABLE `review`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `review`
--
ALTER TABLE `review`
  ADD CONSTRAINT `review_ibfk_1` FOREIGN KEY (`userid`) REFERENCES `user` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `review_ibfk_2` FOREIGN KEY (`filmid`) REFERENCES `film` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
