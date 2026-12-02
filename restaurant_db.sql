-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 02, 2026 at 06:32 AM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `restaurant_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `id` int(11) NOT NULL,
  `dish_name` varchar(50) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `food_type` varchar(50) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `available_date` date DEFAULT NULL,
  `description` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`id`, `dish_name`, `category`, `food_type`, `price`, `available_date`, `description`) VALUES
(1, 'Fried Rice', 'Vegetarian', 'Chinese', 150.00, '2026-12-03', 'Chinese Veg fried rice'),
(2, 'Pizza', 'Non-Vegetarian', 'Italian', 450.00, '2026-12-02', 'Italian Non veg pizza'),
(3, 'Burger', 'Non-Vegetarian', 'American', 250.00, '2026-12-02', 'American Non veg burger'),
(4, 'Dosa', 'Vegetarian', 'South Indian', 100.00, '2026-12-03', 'South Indian dosa'),
(5, 'Pasta', 'Vegetarian', 'Italian', 400.00, '2026-12-01', 'Italian veg pasta'),
(6, 'Idli', 'Vegetarian', 'South Indian', 150.00, '2026-12-02', 'South Indian Idli'),
(7, 'Thekua', 'Vegetarian', 'Bihari', 100.00, '2026-12-03', 'Bihari biscuit thekua'),
(8, 'Butter chicken', 'Non-Vegetarian', 'Punjabi', 450.00, '2026-12-03', 'punjabi butter chicken');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `mobile` varchar(20) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `food_pref` enum('Vegetarian','Non-Vegetarian') DEFAULT NULL,
  `city` enum('Mumbai','Pune','Nashik') DEFAULT NULL,
  `address` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `mobile`, `dob`, `food_pref`, `city`, `address`) VALUES
(1, 'lucas', 'lucas@gmail.com', '$2y$12$qia9f0acOVenHvy9CoVm/ur0bypRduPNAfJrnMWDHiJ8W.rUp/kdi', '9004884337', '2006-12-13', '', '', 'borivali'),
(2, 'william', 'will@gmail.com', '$2y$12$D410qPDUjQOFfaQ7pqzLo.VlcctC6pzc5jSnC3.snHyfDsytljji6', '9793736037', '2008-02-13', 'Vegetarian', 'Mumbai', 'Andheri'),
(3, 'Henil', 'henil@gmail.com', '$2y$12$L9p5itenrg5e1Qo9jAWmH.A6r5COyWB.94l0OcCdUVnjboqHH3uxG', '9594256104', '2005-11-23', 'Vegetarian', 'Mumbai', 'Malad'),
(4, 'Amul', 'amul@gmail.com', '$2y$12$1VdMvau9O8b/s7yHqLbVHOu2jqQ77E9w6n1HmCJSlQAcHJAKfUVgu', '9793736037', '2006-12-26', 'Non-Vegetarian', 'Mumbai', 'Jogeshwari');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `menu`
--
ALTER TABLE `menu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
