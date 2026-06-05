-- phpMyAdmin SQL Dump
-- version 5.1.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 22, 2025 at 09:55 AM
-- Server version: 5.7.24
-- PHP Version: 8.3.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `crm_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `company` varchar(100) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `assigned_to` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `name`, `company`, `email`, `phone`, `address`, `created_at`, `assigned_to`) VALUES
(1, 'John Doe', 'Tech Solutions Ltd', 'john.doe@example.com', '123456789', '123 Main St, New York', '2025-03-26 05:59:27', 7),
(2, 'Jane Smith', 'ABC Industries', 'jane.smith@example.com', '987654321', '456 Market St, San Francisco', '2025-03-26 05:59:27', 7),
(3, 'Michael Johnson', 'XYZ Corp', 'michael.johnson@example.com', '555444333', '789 Sunset Blvd, Los Angeles', '2025-03-26 05:59:27', 5),
(4, 'Sarah Lee', 'Global Tech', 'sarah.lee@example.com', '666777888', '321 Ocean Drive, Miami', '2025-03-26 05:59:27', 7),
(5, 'David Brown', 'Innovate Ltd', 'david.brown@example.com', '999888777', '654 Silicon Ave, Seattle', '2025-03-26 05:59:27', 7);

-- --------------------------------------------------------

--
-- Table structure for table `interactions`
--

CREATE TABLE `interactions` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `interaction_type` enum('Call','Meeting','Email') DEFAULT NULL,
  `interaction_date` date DEFAULT NULL,
  `notes` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `interactions`
--

INSERT INTO `interactions` (`id`, `customer_id`, `user_id`, `interaction_type`, `interaction_date`, `notes`, `created_at`) VALUES
(1, 1, NULL, 'Call', '2025-03-01', 'Discussed project requirements.', '2025-03-26 06:05:50'),
(2, 2, NULL, 'Meeting', '2025-03-05', 'Demo presentation scheduled.', '2025-03-26 06:05:50'),
(3, 3, NULL, 'Email', '2025-03-07', 'Sent proposal document.', '2025-03-26 06:05:50'),
(4, 4, NULL, 'Call', '2025-03-10', 'Follow-up on pricing and contract.', '2025-03-26 06:05:50'),
(5, 5, NULL, 'Meeting', '2025-03-15', 'Negotiated contract terms.', '2025-03-26 06:05:50'),
(6, 1, 4, 'Call', '2025-04-22', 'Test', '2025-04-22 07:42:32');

-- --------------------------------------------------------

--
-- Table structure for table `leads`
--

CREATE TABLE `leads` (
  `id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `status` enum('New','Contacted','In Progress','Closed') DEFAULT 'New',
  `assigned_to` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `leads`
--

INSERT INTO `leads` (`id`, `customer_id`, `status`, `assigned_to`, `created_at`) VALUES
(11, 1, 'Contacted', 7, '2025-03-26 06:03:27'),
(12, 2, 'Contacted', 7, '2025-03-26 06:03:27'),
(13, 3, 'Contacted', 5, '2025-03-26 06:03:27'),
(14, 4, 'New', 7, '2025-03-26 06:03:27'),
(15, 5, 'New', 7, '2025-03-26 06:03:27');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Admin','Sales') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`) VALUES
(4, 'Admin', 'admin@gmail.com', '$2y$10$DFDkrwCJeQjXJk6WglTDxei2ZqptkSkmSozKdkVYJi2ARzr6Cc/T6', 'Admin'),
(5, 'sales1', 'sales1@gmail.com', '$2y$10$/tXJ2FWyVVoxtCXI/F5Qouc7QkLW8YYJWOlzEJib8xn/g7w55dVmm', 'Sales'),
(7, 'sales2', 'sales2@gmail.com', '$2y$10$.4bTUpbMcN5t3USHfjuPOOPivYmI.PV21ANhhN3t/JfxmyGyDObma', 'Sales');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `assigned_to` (`assigned_to`);

--
-- Indexes for table `interactions`
--
ALTER TABLE `interactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `leads`
--
ALTER TABLE `leads`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `assigned_to` (`assigned_to`);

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
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `interactions`
--
ALTER TABLE `interactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `leads`
--
ALTER TABLE `leads`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `customers`
--
ALTER TABLE `customers`
  ADD CONSTRAINT `customers_ibfk_1` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`);

--
-- Constraints for table `interactions`
--
ALTER TABLE `interactions`
  ADD CONSTRAINT `interactions_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  ADD CONSTRAINT `interactions_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `leads`
--
ALTER TABLE `leads`
  ADD CONSTRAINT `leads_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  ADD CONSTRAINT `leads_ibfk_2` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
