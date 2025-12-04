-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 04, 2025 at 01:57 PM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 8.1.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `furniture_management`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart_item`
--

CREATE TABLE `cart_item` (
  `cart_item_id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `furniture_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `cart_item`
--

INSERT INTO `cart_item` (`cart_item_id`, `customer_id`, `furniture_id`, `quantity`) VALUES
(6, 23, 8, 1);

-- --------------------------------------------------------

--
-- Table structure for table `furniture`
--

CREATE TABLE `furniture` (
  `f_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` varchar(23) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `s_quqntity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `furniture`
--

INSERT INTO `furniture` (`f_id`, `name`, `category`, `price`, `s_quqntity`) VALUES
(1, 'office stand', 'table', '30000.00', 12),
(2, 'tv stand', 'table', '500000.00', 40),
(8, 'kichen chair', 'table', '1000000.00', 3000);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','processed','shipped','cancelled') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `customer_id`, `order_date`, `status`) VALUES
(1, 23, '2025-11-30 06:47:16', 'processed'),
(2, 23, '2025-11-30 06:48:02', 'processed'),
(3, 23, '2025-11-30 06:58:32', 'processed'),
(4, 23, '2025-11-30 07:26:54', 'processed'),
(5, 23, '2025-11-30 07:35:05', 'processed'),
(6, 23, '2025-11-30 08:28:03', 'processed'),
(7, 23, '2025-11-30 08:29:53', 'processed'),
(8, 23, '2025-12-01 08:04:57', 'processed'),
(9, 23, '2025-12-01 08:05:22', 'processed'),
(10, 23, '2025-12-01 08:05:58', 'processed');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `furniture_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`order_item_id`, `order_id`, `furniture_id`, `quantity`, `price`) VALUES
(1, 1, 1, 0, '30000.00'),
(2, 1, 2, 0, '500000.00'),
(3, 2, 1, 1, '30000.00'),
(4, 2, 2, 0, '500000.00'),
(5, 3, 1, 7, '30000.00'),
(6, 4, 1, 3, '30000.00'),
(7, 5, 1, 2, '30000.00'),
(8, 6, 8, 25, '1000000.00'),
(9, 7, 8, 5, '1000000.00'),
(10, 8, 8, 8, '1000000.00'),
(11, 9, 8, 3, '1000000.00'),
(12, 9, 1, 2, '30000.00'),
(13, 9, 2, 2, '500000.00'),
(14, 10, 1, 1, '30000.00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(23) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `relo` enum('admin','customer') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `relo`) VALUES
(1, 'Adimn', 'A123', 'admin'),
(3, 'Admin', 'AD123', 'admin'),
(6, 'Emmanuel', 'E123', 'admin'),
(15, 'Masengesho', '$2y$10$Kkhw6x4EvYtDc8XGPMd2BuR/2puSYo.uhAdYkASZN6PociAV1HOyC', 'admin'),
(22, 'emmanuel100', '$2y$10$zOYIOcCFo6HsYQ/1Opt9cOw1NBwa59S1S9F0z1xfZhtygM1s22sMW', 'customer'),
(23, 'ME14', '$2y$10$HYQjjccUOm.UWFakTU..wumYsUEzFfYoEIBsMe6eXJBABaGBIjRcK', 'customer'),
(24, 'Group6', '$2y$10$YoqNU.KU/bbp.YobfsacA.gAzhvWEs6hMq/AmcGMTp8xPf//3wSA6', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart_item`
--
ALTER TABLE `cart_item`
  ADD PRIMARY KEY (`cart_item_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `furniture_id` (`furniture_id`);

--
-- Indexes for table `furniture`
--
ALTER TABLE `furniture`
  ADD PRIMARY KEY (`f_id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `furniture_id` (`furniture_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart_item`
--
ALTER TABLE `cart_item`
  MODIFY `cart_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `furniture`
--
ALTER TABLE `furniture`
  MODIFY `f_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart_item`
--
ALTER TABLE `cart_item`
  ADD CONSTRAINT `cart_item_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `cart_item_ibfk_2` FOREIGN KEY (`furniture_id`) REFERENCES `furniture` (`f_id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`furniture_id`) REFERENCES `furniture` (`f_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
