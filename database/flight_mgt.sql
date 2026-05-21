-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:1221
-- Generation Time: Nov 16, 2024 at 04:01 PM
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
-- Database: `flight_mgt`
--

-- --------------------------------------------------------

--
-- Table structure for table `airports`
--

CREATE TABLE `airports` (
  `airport_id` int(11) NOT NULL,
  `airport_name` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `country` varchar(255) NOT NULL,
  `city_code` varchar(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `airports`
--

INSERT INTO `airports` (`airport_id`, `airport_name`, `city`, `country`, `city_code`) VALUES
(1, 'John F. Kennedy International Airport', 'New York', 'USA', 'NYC'),
(2, 'Los Angeles International Airport', 'Los Angeles', 'USA', 'LA'),
(3, 'Heathrow Airport', 'London', 'UK', 'LDN'),
(4, 'Paris Charles de Gaulle Airport', 'Paris', 'France', 'PAR'),
(5, 'Dubai International Airport', 'Dubai', 'UAE', 'DUB'),
(6, 'Tokyo Haneda Airport', 'Tokyo', 'Japan', 'TKY');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `flight_id` int(11) NOT NULL,
  `passenger_id` int(11) NOT NULL,
  `promo_code` varchar(100) DEFAULT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `booking_date` datetime DEFAULT current_timestamp(),
  `contact_name` varchar(255) DEFAULT NULL,
  `contact_email` varchar(255) DEFAULT NULL,
  `passenger_count` int(11) DEFAULT NULL,
  `booking_reference` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`booking_id`, `user_id`, `flight_id`, `passenger_id`, `promo_code`, `total_price`, `booking_date`, `contact_name`, `contact_email`, `passenger_count`, `booking_reference`) VALUES
(2, 2, 22, 10, '', 600.00, '2024-11-10 20:50:03', NULL, NULL, 1, ''),
(3, 2, 22, 11, '', 600.00, '2024-11-10 20:50:48', NULL, NULL, 1, ''),
(4, 2, 22, 11, '', 600.00, '2024-11-10 20:50:48', NULL, NULL, 1, ''),
(5, 2, 22, 12, '', 1200.00, '2024-11-10 20:57:32', NULL, NULL, 2, ''),
(8, 2, 19, 14, '', 500.00, '2024-11-11 21:03:37', 'AJ', 'atigo@strst.com', 1, 'BOOK-6732463d1befe'),
(9, 2, 19, 15, '', 500.00, '2024-11-11 21:13:13', 'AJ', 'atigo@strst.com', 1, 'BOOK-6732463d1befe'),
(10, 2, 22, 16, '', 1800.00, '2024-11-11 23:13:38', 'Ogundipe', 'John@meow.com', 3, 'BOOK-67326551b4d10'),
(11, 4, 22, 17, '', 600.00, '2024-11-12 00:14:34', 'Ogundipe', 'og@ogtest.com', 1, 'BOOK-67327398e64e2'),
(12, 4, 22, 18, '', 1800.00, '2024-11-12 00:16:26', 'Walai Job', 'WJ@nah.com', 3, 'BOOK-67327406a7be2'),
(13, 6, 22, 19, '', 3600.00, '2024-11-12 12:58:17', 'Himothy', 'him@him.com', 3, 'BOOK-673326935aea4');

-- --------------------------------------------------------

--
-- Table structure for table `flights`
--

CREATE TABLE `flights` (
  `flight_id` int(11) NOT NULL,
  `departure_airport_id` int(11) NOT NULL,
  `arrival_airport_id` int(11) NOT NULL,
  `departure_time` datetime NOT NULL,
  `arrival_time` datetime NOT NULL,
  `flight_duration` time NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `flight_class` enum('Economy','Business','First Class') DEFAULT 'Economy'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `flights`
--

INSERT INTO `flights` (`flight_id`, `departure_airport_id`, `arrival_airport_id`, `departure_time`, `arrival_time`, `flight_duration`, `price`, `flight_class`) VALUES
(19, 1, 2, '2024-12-15 08:00:00', '2024-12-15 11:00:00', '06:00:00', 500.00, 'Economy'),
(20, 2, 3, '2024-12-16 14:00:00', '2024-12-16 22:00:00', '10:00:00', 750.00, 'Economy'),
(21, 3, 4, '2024-12-17 06:00:00', '2024-12-17 09:00:00', '03:00:00', 300.00, 'Economy'),
(22, 4, 5, '2024-12-18 10:00:00', '2024-12-18 14:00:00', '06:00:00', 600.00, 'Economy'),
(23, 5, 6, '2024-12-19 11:00:00', '2024-12-19 19:00:00', '08:00:00', 900.00, 'Economy'),
(24, 6, 1, '2024-12-20 07:00:00', '2024-12-20 12:00:00', '13:00:00', 1000.00, 'Economy');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `message_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`message_id`, `name`, `email`, `message`, `submitted_at`) VALUES
(1, 'Atigo', 'test@test.com', 'Dope service', '2024-11-12 07:53:27'),
(2, 'Atigo', 'test@test.com', 'Asht', '2024-11-12 07:58:31'),
(3, 'Atigo', 'test@test.com', 'Asht sebbo', '2024-11-12 07:59:47');

-- --------------------------------------------------------

--
-- Table structure for table `passengers`
--

CREATE TABLE `passengers` (
  `passenger_id` int(11) NOT NULL,
  `flight_id` int(11) NOT NULL,
  `number_of_passengers` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `passengers`
--

INSERT INTO `passengers` (`passenger_id`, `flight_id`, `number_of_passengers`, `name`, `email`) VALUES
(10, 22, 0, 'Atigo', 'sgf@mail.com'),
(11, 22, 0, 'Ogundipe', 'og@gmail.com'),
(12, 22, 0, 'Ald', 'ald@momma.co'),
(13, 19, 1, 'AJ', 'atigo@strst.com'),
(14, 19, 1, 'AJ', 'atigo@strst.com'),
(15, 19, 1, 'AJ', 'atigo@strst.com'),
(16, 22, 3, 'Ogundipe', 'John@meow.com'),
(17, 22, 1, 'Ogundipe', 'og@ogtest.com'),
(18, 22, 3, 'Walai Job', 'WJ@nah.com'),
(19, 22, 3, 'Himothy', 'him@him.com');

-- --------------------------------------------------------

--
-- Table structure for table `promotions`
--

CREATE TABLE `promotions` (
  `promo_id` int(11) NOT NULL,
  `promo_code` varchar(100) NOT NULL,
  `discount_percentage` decimal(5,2) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `promotions`
--

INSERT INTO `promotions` (`promo_id`, `promo_code`, `discount_percentage`, `start_date`, `end_date`) VALUES
(1, 'SUMMER2024', 10.00, '2024-06-01', '2024-09-30'),
(2, 'WINTER2024', 15.00, '2024-12-01', '2024-12-31'),
(3, 'NEWYEAR2024', 20.00, '2024-12-25', '2025-01-01');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`) VALUES
(2, 'atg', 'me@me.com', '$2y$10$4o.t800m9zXdv.xN7p5HQuZBfWHBXI3TVg9V8SDIIXroZzHeV985u'),
(4, 'HIM', 'test@test.com', '$2y$10$3WOSQlJmCCqlX0tB0XioWuJYFSPVoV.71oL83J5uWt0PMRv0Ww21C'),
(5, 'Timo', 'tim@tim.com', '$2y$10$UVCup2m3zGXHXi83LsuA4.aSOAN0sVNeux63NTR/xW1x2X9PCCbTi'),
(6, 'Himothy', 'him@him.com', '$2y$10$YOCrOETcWmsQphq.nMVwOOt7XvbpJHdYnIdWANfd5Hw0BDY/B.viu');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `airports`
--
ALTER TABLE `airports`
  ADD PRIMARY KEY (`airport_id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `flight_id` (`flight_id`),
  ADD KEY `passenger_id` (`passenger_id`);

--
-- Indexes for table `flights`
--
ALTER TABLE `flights`
  ADD PRIMARY KEY (`flight_id`),
  ADD KEY `departure_airport_id` (`departure_airport_id`),
  ADD KEY `arrival_airport_id` (`arrival_airport_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`message_id`);

--
-- Indexes for table `passengers`
--
ALTER TABLE `passengers`
  ADD PRIMARY KEY (`passenger_id`),
  ADD KEY `flight_id` (`flight_id`);

--
-- Indexes for table `promotions`
--
ALTER TABLE `promotions`
  ADD PRIMARY KEY (`promo_id`);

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
-- AUTO_INCREMENT for table `airports`
--
ALTER TABLE `airports`
  MODIFY `airport_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `flights`
--
ALTER TABLE `flights`
  MODIFY `flight_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `message_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `passengers`
--
ALTER TABLE `passengers`
  MODIFY `passenger_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `promotions`
--
ALTER TABLE `promotions`
  MODIFY `promo_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`flight_id`) REFERENCES `flights` (`flight_id`),
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`passenger_id`) REFERENCES `passengers` (`passenger_id`);

--
-- Constraints for table `flights`
--
ALTER TABLE `flights`
  ADD CONSTRAINT `flights_ibfk_1` FOREIGN KEY (`departure_airport_id`) REFERENCES `airports` (`airport_id`),
  ADD CONSTRAINT `flights_ibfk_2` FOREIGN KEY (`arrival_airport_id`) REFERENCES `airports` (`airport_id`);

--
-- Constraints for table `passengers`
--
ALTER TABLE `passengers`
  ADD CONSTRAINT `passengers_ibfk_1` FOREIGN KEY (`flight_id`) REFERENCES `flights` (`flight_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
