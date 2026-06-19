-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 19, 2026 at 03:47 AM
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
-- Database: `week2_im102_ebasan`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'Electronics'),
(2, 'Food'),
(3, 'Office Supplies'),
(4, 'Clothing'),
(5, 'Home Appliances');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) DEFAULT 0,
  `category_id` int(11) DEFAULT NULL,
  `supplier_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `stock`, `category_id`, `supplier_id`, `created_at`) VALUES
(4, 'Bread', 'Fresh loaf bread', 50.00, 100, 2, 2, '2026-06-15 01:28:21'),
(5, 'Milk', '1 liter fresh milk', 90.00, 60, 2, 2, '2026-06-15 01:28:21'),
(6, 'Coffee', 'Premium coffee pack', 250.00, 40, 2, 2, '2026-06-15 01:28:21'),
(7, 'Notebook', '80-page notebook', 35.00, 150, 3, 3, '2026-06-15 01:28:21'),
(8, 'Ballpen', 'Blue ink pen', 15.00, 300, 3, 3, '2026-06-15 01:28:21'),
(9, 'T-Shirt', 'Cotton t-shirt', 350.00, 80, 4, 3, '2026-06-15 01:28:21'),
(10, 'Jeans', 'Denim jeans', 950.00, 45, 4, 3, '2026-06-15 01:28:21'),
(11, 'Electric Fan', 'Stand fan', 1800.00, 20, 5, 1, '2026-06-15 01:28:21'),
(12, 'Rice Cooker', '1.8L rice cooker', 2200.00, 15, 5, 1, '2026-06-15 01:28:21'),
(13, 'Laptop', '15-inch business laptop', 45000.00, 10, 1, 1, '2026-06-15 01:28:21'),
(14, 'Wireless Mouse', 'Optical wireless mouse', 500.00, 50, 1, 1, '2026-06-15 01:28:21'),
(15, 'Keyboard', 'Mechanical keyboard', 1200.00, 25, 1, 1, '2026-06-15 01:28:21'),
(16, 'Bread', 'Fresh loaf bread', 50.00, 100, 2, 2, '2026-06-15 01:28:21'),
(17, 'Milk', '1 liter fresh milk', 90.00, 60, 2, 2, '2026-06-15 01:28:21'),
(18, 'Coffee', 'Premium coffee pack', 250.00, 40, 2, 2, '2026-06-15 01:28:21'),
(19, 'Notebook', '80-page notebook', 35.00, 150, 3, 3, '2026-06-15 01:28:21'),
(20, 'Ballpen', 'Blue ink pen', 15.00, 300, 3, 3, '2026-06-15 01:28:21'),
(21, 'T-Shirt', 'Cotton t-shirt', 350.00, 80, 4, 3, '2026-06-15 01:28:21'),
(22, 'Jeans', 'Denim jeans', 950.00, 45, 4, 3, '2026-06-15 01:28:21'),
(23, 'Electric Fan', 'Stand fan', 1800.00, 20, 5, 1, '2026-06-15 01:28:21'),
(26, 'ANGELO', 'YOBMOT', 10.00, 1, 1, 2, '2026-06-19 01:26:33');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `contact_person` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `name`, `contact_person`, `phone`) VALUES
(1, 'TechCorp', 'Ruben Ebasan', '09123456789'),
(2, 'Fresh Foods Inc.', 'Albhend Bacalso', '09187654321'),
(3, 'SupplyHub', 'Carey Estomo', '09221112222');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `supplier_id` (`supplier_id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
