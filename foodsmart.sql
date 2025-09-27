-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 26, 2025 at 08:48 AM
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
-- Database: `foodsmart`
--

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `customer_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `contact_number` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`customer_id`, `name`, `contact_number`) VALUES
(1, 'aziah', '0187894578'),
(2, 'Aina Azli', '0132343232'),
(3, 'Fatimah', '0126292178'),
(4, 'Anuar', '0198876777'),
(5, 'sjA afar', '0126292178'),
(6, 'Anis', '0123216782'),
(7, 'jennie', '0196845786');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `feedback_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `contact_number` varchar(20) DEFAULT NULL,
  `message` text NOT NULL,
  `feedback_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`feedback_id`, `name`, `email`, `contact_number`, `message`, `feedback_date`) VALUES
(1, 'aziah', 'aziah@gmail.com', '0167898765', 'tak sedap tapi kedai bersih', '2025-06-10 06:41:06'),
(2, 'Aina Azli', 'ainaazli@gmail.com', '0132343232', 'Makanan sedap , sambal pedas', '2025-06-10 13:26:58'),
(3, 'Fatimah', 'fatimahsafiqah@gmail.com', '0176558561', 'Bolehla', '2025-06-10 13:36:08'),
(4, 'anis miasarah', 'anisa@gmail.com', '-', 'restaurant bersih keep up ', '2025-06-11 16:15:02'),
(5, 'Anis', 'anis@gmail.com', '0123216782', 'memang sedap ', '2025-06-16 08:51:45');

-- --------------------------------------------------------

--
-- Table structure for table `feedback_online`
--

CREATE TABLE `feedback_online` (
  `feedback_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `contact_number` varchar(20) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `feedback_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback_online`
--

INSERT INTO `feedback_online` (`feedback_id`, `name`, `email`, `contact_number`, `message`, `feedback_date`) VALUES
(1, 'mail', 'mail@gmail.com', '0123456789', 'bagus', '2025-06-26 05:50:12');

-- --------------------------------------------------------

--
-- Table structure for table `online_orders`
--

CREATE TABLE `online_orders` (
  `order_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `contact_number` varchar(20) NOT NULL,
  `address` text DEFAULT NULL,
  `payment_method` varchar(20) NOT NULL,
  `instructions` text DEFAULT NULL,
  `qty_A` int(11) DEFAULT 0,
  `qty_B` int(11) DEFAULT 0,
  `qty_C` int(11) DEFAULT 0,
  `qty_D` int(11) DEFAULT 0,
  `total_price` decimal(6,2) NOT NULL,
  `status` enum('pending','in_progress','completed') DEFAULT 'pending',
  `order_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `online_orders`
--

INSERT INTO `online_orders` (`order_id`, `name`, `email`, `contact_number`, `address`, `payment_method`, `instructions`, `qty_A`, `qty_B`, `qty_C`, `qty_D`, `total_price`, `status`, `order_date`) VALUES
(7, 'abu', '', '0198246753', 'Blok 2-3 Vista Lavida', 'onlinebanking', 'Nak ayam isi ', 1, 0, 1, 1, 50.00, 'completed', '2025-06-25 16:21:33'),
(8, 'ali', '', '0132343232', '', 'cash', '', 0, 0, 0, 2, 34.00, 'completed', '2025-06-25 16:36:28'),
(9, 'anis', '', '0198765432', '', 'tng', 'nak sambal lebih', 0, 0, 0, 1, 17.00, 'pending', '2025-06-25 17:30:26'),
(10, 'nis', '', '0198765432', '', 'tng', 'taknak ayam isi', 0, 1, 0, 0, 14.00, 'completed', '2025-06-25 17:34:06'),
(11, 'anis', '', '0198765432', '', 'onlinebanking', 'nak kicap lebih', 0, 3, 0, 0, 42.00, 'pending', '2025-06-25 17:41:22'),
(12, 'anis', '', '0198765432', '', 'onlinebanking', 'nak kicap lebih', 0, 3, 0, 0, 42.00, 'pending', '2025-06-25 17:43:37'),
(13, 'mai', '', '0198246753', '', 'onlinebanking', 'nak ayam kepak', 0, 1, 0, 0, 14.00, 'completed', '2025-06-26 05:10:43'),
(14, 'mail', '', '0123456789', 'Blok 3-2-1 Jalan Setia', 'tng', 'letak kat bakul', 0, 0, 2, 0, 37.00, 'completed', '2025-06-26 05:41:00');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `order_type` enum('Dine-in','Takeaway') NOT NULL,
  `instructions` text DEFAULT NULL,
  `total_price` decimal(6,2) NOT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `qty_A` int(11) DEFAULT 0,
  `qty_B` int(11) DEFAULT 0,
  `qty_C` int(11) DEFAULT 0,
  `qty_D` int(11) DEFAULT 0,
  `table_num` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `customer_id`, `order_type`, `instructions`, `total_price`, `order_date`, `qty_A`, `qty_B`, `qty_C`, `qty_D`, `table_num`) VALUES
(1, 1, 'Takeaway', 'sambal biasa kurang pedas', 29.00, '2025-06-10 06:40:23', 1, 0, 0, 1, NULL),
(2, 2, 'Dine-in', 'Saya nak bahagian isi', 33.00, '2025-06-10 07:24:07', 0, 0, 1, 1, 3),
(3, 3, 'Dine-in', 'Tak nak isi', 12.00, '2025-06-10 13:35:07', 1, 0, 0, 0, 5),
(4, 4, 'Dine-in', 'Kicap lebih', 16.00, '2025-06-11 15:08:34', 0, 0, 1, 0, 2),
(5, 5, 'Takeaway', 'i allergic to chicken ', 16.00, '2025-06-11 16:12:23', 0, 0, 1, 0, 0),
(6, 6, 'Dine-in', '-', 29.00, '2025-06-16 08:51:07', 1, 0, 0, 1, 3),
(7, 7, '', '', 34.00, '2025-06-25 13:02:32', 0, 0, 0, 2, 10);

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `staff_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`staff_id`, `username`, `password`) VALUES
(1, 'staff1', '6ca13d52ca70c883e0f0bb101e425a89e8624de51db2d2392593af6a84118090');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`feedback_id`);

--
-- Indexes for table `feedback_online`
--
ALTER TABLE `feedback_online`
  ADD PRIMARY KEY (`feedback_id`);

--
-- Indexes for table `online_orders`
--
ALTER TABLE `online_orders`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`staff_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `feedback_online`
--
ALTER TABLE `feedback_online`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `online_orders`
--
ALTER TABLE `online_orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `staff_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
