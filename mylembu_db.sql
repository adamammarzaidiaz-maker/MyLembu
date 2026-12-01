-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 01, 2026 at 02:54 AM
-- Server version: 10.11.16-MariaDB
-- PHP Version: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mylembu_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cattles`
--

CREATE TABLE `cattles` (
  `cattle_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `tag_number` varchar(50) NOT NULL,
  `age_months` int(11) NOT NULL,
  `weight_kg` decimal(6,2) NOT NULL,
  `feeding_info` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `photo_url` varchar(255) NOT NULL,
  `status` enum('Available','Reserved','Sold') NOT NULL DEFAULT 'Available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cattles`
--

INSERT INTO `cattles` (`cattle_id`, `category_id`, `tag_number`, `age_months`, `weight_kg`, `feeding_info`, `price`, `photo_url`, `status`) VALUES
(1, 1, '#ML-204', 28, 340.00, 'Grass-fed with daily palm kernel supplement. Dewormed.', 4200.00, 'https://images.unsplash.com/photo-1546445317-29f4545e9d53?w=600', 'Available'),
(2, 2, '#ML-208', 32, 410.00, 'Organic Napier grass & mineral block diet. Healthy appetite.', 5100.00, 'https://images.unsplash.com/photo-1570042225831-d98fa7577f1e?w=600', 'Available'),
(3, 2, '#ML-195', 24, 310.00, 'Free-range grazing with vitamin boosters. Certified healthy.', 3850.00, 'https://images.unsplash.com/photo-1500595046743-cd271d694d30?w=600', 'Available');

-- --------------------------------------------------------

--
-- Table structure for table `cattle_categories`
--

CREATE TABLE `cattle_categories` (
  `category_id` int(11) NOT NULL,
  `breed_name` varchar(100) NOT NULL,
  `purpose` varchar(100) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cattle_categories`
--

INSERT INTO `cattle_categories` (`category_id`, `breed_name`, `purpose`, `description`) VALUES
(1, 'Brahman Cross', 'Qurban, Meat', 'High-yield beef breed suitable for Qurban and commercial meat.'),
(2, 'Kedah-Kelantan', 'Aqiqah, Qurban', 'Hardy local Malaysian cattle breed, ideal for Aqiqah and Qurban.'),
(3, 'Droughtmaster', 'Meat, Qurban', 'Heavyweight Australian-developed beef cattle breed.');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `buyer_id` int(11) NOT NULL,
  `order_ref` varchar(50) NOT NULL,
  `delivery_method` enum('Pickup','Farm_Delivery') NOT NULL DEFAULT 'Pickup',
  `delivery_address` text DEFAULT NULL,
  `delivery_fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(10,2) NOT NULL,
  `receipt_url` varchar(255) DEFAULT NULL,
  `order_status` enum('Pending','Confirmed','Out_for_Delivery','Ready_for_Pickup','Completed','Cancelled','Expired') NOT NULL DEFAULT 'Pending',
  `payment_status` enum('Pending','Paid') NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_item_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `cattle_id` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `phone_no` varchar(20) NOT NULL,
  `role` enum('Admin','Farmer','Buyer') NOT NULL DEFAULT 'Buyer',
  `status` enum('Active','Inactive') NOT NULL DEFAULT 'Active',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `email`, `password_hash`, `phone_no`, `role`, `status`, `created_at`) VALUES
(1, 'System Admin', 'admin@mylembu.my', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '012-3456789', 'Admin', 'Active', '2026-11-21 10:54:35'),
(2, 'Melaka Agro Farm (Owner)', 'owner@melaka-agrofarm.my', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '013-8889999', 'Farmer', 'Active', '2026-11-21 10:54:35'),
(9, 'mirul maizie', 'mirulmaizie@gmail.com', '$2y$10$do0NifZu.6.ZIg85xxbTru0/eIZXAWml2sXN6cBl5k1.vpqlTw1bq', '0127402677', 'Buyer', 'Active', '2026-11-28 12:24:19'),
(10, 'ADAM AMMAR', 'adamammarzaidi.az@gmail.com', '$2y$10$WHETAyJ90K1srjlWoB7ckOK0yENAlqNgSTz.0L1p5Hlm6qrJ1HFk6', '0173812145', 'Buyer', 'Active', '2026-11-30 08:49:27');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cattles`
--
ALTER TABLE `cattles`
  ADD PRIMARY KEY (`cattle_id`),
  ADD UNIQUE KEY `tag_number` (`tag_number`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `cattle_categories`
--
ALTER TABLE `cattle_categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD UNIQUE KEY `order_ref` (`order_ref`),
  ADD KEY `buyer_id` (`buyer_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`order_item_id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `cattle_id` (`cattle_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cattles`
--
ALTER TABLE `cattles`
  MODIFY `cattle_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `cattle_categories`
--
ALTER TABLE `cattle_categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cattles`
--
ALTER TABLE `cattles`
  ADD CONSTRAINT `cattles_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `cattle_categories` (`category_id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`buyer_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`cattle_id`) REFERENCES `cattles` (`cattle_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
