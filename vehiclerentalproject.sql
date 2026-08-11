-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Jul 28, 2025 at 08:01 PM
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
-- Database: `vehiclerentalproject`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `ADMIN_ID` varchar(255) NOT NULL,
  `ADMIN_PASSWORD` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`ADMIN_ID`, `ADMIN_PASSWORD`) VALUES
('ADMIN', 'ADMIN'),
('admin123', 'securepass');

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `BOOK_ID` int(11) NOT NULL,
  `VEHICLE_ID` int(11) NOT NULL,
  `EMAIL` varchar(255) NOT NULL,
  `BOOK_PLACE` varchar(255) NOT NULL,
  `BOOK_DATE` date NOT NULL,
  `DURATION` int(11) NOT NULL,
  `PHONE_NUMBER` bigint(20) NOT NULL,
  `DESTINATION` varchar(255) NOT NULL,
  `RETURN_DATE` date NOT NULL,
  `PRICE` int(11) NOT NULL,
  `BOOK_STATUS` varchar(255) NOT NULL DEFAULT 'UNDER PROCESSING'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`BOOK_ID`, `VEHICLE_ID`, `EMAIL`, `BOOK_PLACE`, `BOOK_DATE`, `DURATION`, `PHONE_NUMBER`, `DESTINATION`, `RETURN_DATE`, `PRICE`, `BOOK_STATUS`) VALUES
(89, 46, 'saimonchhetri29@gmail.com', 'Baneshwor', '2025-07-28', 3, 9812451492, 'pokhara', '2025-08-01', 18000, 'UNDER PROCESSING'),
(91, 46, 'ankitpokharel9@gmail.com', 'Kapan', '2025-07-30', 4, 9800003000, 'Chitwan', '2025-08-04', 24000, 'UNDER PROCESSING'),
(92, 47, 'aakritigautam0615@gmail.com', 'Chandrgiri', '2025-07-28', 2, 9823370669, 'Chitlang', '2025-07-31', 1400, 'UNDER PROCESSING'),
(94, 46, 'bikeshshahi97@gmail.com', 'lalitpur', '2025-07-29', 3, 9812451492, 'chitwan', '2025-08-01', 18000, 'UNDER PROCESSING');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `FED_ID` int(11) NOT NULL,
  `EMAIL` varchar(255) NOT NULL,
  `COMMENT` text NOT NULL,
  `feedback_date` date NOT NULL DEFAULT curdate(),
  `RATING` int(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_email` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `status` varchar(20) DEFAULT 'unread',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_email`, `message`, `status`, `created_at`) VALUES
(1, 'saimon@gmail.com', 'Your booking for bugati has been confirmed.', 'read', '2025-07-27 15:35:46'),
(5, 'saimon9@gmail.com', 'Your booking for R15 v3 has been confirmed.', 'read', '2025-07-27 20:29:33'),
(6, 'saimon9@gmail.com', 'Your booking for R15 v3 has been confirmed.', 'read', '2025-07-27 20:34:32'),
(7, 'saimon9@gmail.com', 'Your booking for R15 v3 has been confirmed.', 'read', '2025-07-27 21:11:45'),
(16, 'saimonchhetri29@gmail.com', 'Your booking for BYD Dolphin has been confirmed.', 'unread', '2025-07-28 10:14:22'),
(17, 'bikeshshahi97@gmail.com', 'Your booking for Royal Enfield Classic 350 has been confirmed.', 'unread', '2025-07-28 10:22:48'),
(18, 'ankitpokharel9@gmail.com', 'Your booking for BYD Dolphin has been confirmed.', 'unread', '2025-07-28 10:26:10'),
(19, 'aakritigautam0615@gmail.com', 'Your booking for Yamaha RayZr  has been confirmed.', 'unread', '2025-07-28 10:29:11'),
(20, 'bikeshshahi97@gmail.com', 'Your booking for R15 v3 has been confirmed.', 'unread', '2025-07-28 13:47:02'),
(21, 'bikeshshahi97@gmail.com', 'Your booking for BYD Dolphin has been confirmed.', 'unread', '2025-07-28 14:03:13');

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `PAY_ID` int(11) NOT NULL,
  `BOOK_ID` int(11) NOT NULL,
  `CARD_NO` varchar(255) NOT NULL,
  `EXP_DATE` varchar(255) NOT NULL,
  `CVV` int(11) NOT NULL,
  `PRICE` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment`
--

INSERT INTO `payment` (`PAY_ID`, `BOOK_ID`, `CARD_NO`, `EXP_DATE`, `CVV`, `PRICE`) VALUES
(32, 89, '1234 5678 9987 7777', '11/27', 123, 18000),
(34, 91, '2345 6654 3211 1111', '01/26', 567, 24000),
(35, 92, '9876 3526 3727 2322', '03/26', 890, 1400),
(37, 94, '4444 4455 5555 5555', '05/27', 123, 18000);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `FNAME` varchar(255) NOT NULL,
  `LNAME` varchar(255) NOT NULL,
  `EMAIL` varchar(255) NOT NULL,
  `LIC_NUM` varchar(255) NOT NULL,
  `PHONE_NUMBER` bigint(20) NOT NULL,
  `PASSWORD` varchar(255) NOT NULL,
  `GENDER` varchar(255) NOT NULL,
  `ADDRESS` varchar(255) DEFAULT NULL,
  `PHOTO` varchar(255) DEFAULT NULL,
  `password_reset_token` varchar(255) DEFAULT NULL,
  `token_expiry` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`FNAME`, `LNAME`, `EMAIL`, `LIC_NUM`, `PHONE_NUMBER`, `PASSWORD`, `GENDER`, `ADDRESS`, `PHOTO`, `password_reset_token`, `token_expiry`) VALUES
('Aakriti', 'Gautam', 'aakritigautam0615@gmail.com', '9873456738213', 9823370669, '12e99719f660a29101cfef013f3185c8', 'female', 'Chandragiri', NULL, NULL, NULL),
('Ankit', 'Pokharel', 'ankitpokharel9@gmail.com', '7123946570', 9800003000, '5de52ea9d787966e8b598720255a37a7', 'male', 'Kapan', NULL, NULL, NULL),
('Bikesh', 'Shahi', 'bikeshshahi97@gmail.com', '1234567890', 9863467834, 'b4d4583f1622879d8387cd1384d78646', 'Male', 'kirtipur', NULL, NULL, NULL),
('Saimon', 'Chhetri', 'saimonchhetri29@gmail.com', '0987654321', 9812451492, '1534356e27efcd049a0132207457976b', 'male', 'Baneshwor', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `vehicle`
--

CREATE TABLE `vehicle` (
  `VEHICLE_ID` int(11) NOT NULL,
  `VEHICLE_NAME` varchar(255) NOT NULL,
  `FUEL_TYPE` varchar(255) NOT NULL,
  `CAPACITY` int(11) NOT NULL,
  `PRICE` int(11) NOT NULL,
  `IMAGE` varchar(255) DEFAULT NULL,
  `VEHICLE_IMG` varchar(255) NOT NULL,
  `AVAILABLE` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vehicle`
--

INSERT INTO `vehicle` (`VEHICLE_ID`, `VEHICLE_NAME`, `FUEL_TYPE`, `CAPACITY`, `PRICE`, `IMAGE`, `VEHICLE_IMG`, `AVAILABLE`) VALUES
(43, 'Pulsar 150', 'Petrol', 2, 1000, NULL, 'IMG-68874ad1028a58.06386588.jpg', 'Y'),
(44, 'Maruti Swift', 'Petrol', 5, 4000, NULL, 'IMG-68874af0a15c53.90361636.jpg', 'Y'),
(45, 'Ford Everest', 'Petrol', 8, 8000, NULL, 'IMG-68874b4260df26.77370482.jpg', 'Y'),
(46, 'BYD Dolphin', 'EV', 5, 6000, NULL, 'IMG-68874b90a5be70.79755197.jpg', 'Y'),
(47, 'Yamaha RayZr ', 'Petrol', 2, 700, NULL, 'IMG-68874baf818974.03881881.jpeg', 'Y'),
(48, 'Ather', 'EV', 2, 800, NULL, 'IMG-68874c0285ad26.50471500.jpg', 'Y'),
(49, 'TVS Ntorq 125', 'Petrol', 2, 900, NULL, 'IMG-68874ccfdbfd91.60594425.jpeg', 'Y');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`ADMIN_ID`);

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`BOOK_ID`),
  ADD KEY `VEHICLE_ID` (`VEHICLE_ID`),
  ADD KEY `EMAIL` (`EMAIL`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`FED_ID`),
  ADD KEY `TEST` (`EMAIL`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`PAY_ID`),
  ADD UNIQUE KEY `BOOK_ID` (`BOOK_ID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`EMAIL`);

--
-- Indexes for table `vehicle`
--
ALTER TABLE `vehicle`
  ADD PRIMARY KEY (`VEHICLE_ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `BOOK_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=95;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `FED_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `PAY_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `vehicle`
--
ALTER TABLE `vehicle`
  MODIFY `VEHICLE_ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `booking`
--
ALTER TABLE `booking`
  ADD CONSTRAINT `booking_ibfk_1` FOREIGN KEY (`VEHICLE_ID`) REFERENCES `vehicle` (`VEHICLE_ID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `booking_ibfk_2` FOREIGN KEY (`EMAIL`) REFERENCES `users` (`EMAIL`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `TEST` FOREIGN KEY (`EMAIL`) REFERENCES `users` (`EMAIL`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `payment`
--
ALTER TABLE `payment`
  ADD CONSTRAINT `payment_ibfk_1` FOREIGN KEY (`BOOK_ID`) REFERENCES `booking` (`BOOK_ID`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
