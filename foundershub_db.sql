-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 24, 2025 at 01:50 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `foundershub_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `event_date` date NOT NULL,
  `event_time` time NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `audience` varchar(100) DEFAULT NULL,
  `rsvp_deadline` datetime DEFAULT NULL,
  `max_attendees` int(11) DEFAULT NULL,
  `status` enum('upcoming','completed','cancelled') DEFAULT 'upcoming',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `event_attendees`
--

CREATE TABLE `event_attendees` (
  `event_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `investor_profiles`
--

CREATE TABLE `investor_profiles` (
  `user_id` int(11) NOT NULL,
  `linkedin_url` varchar(255) NOT NULL,
  `firm_name` varchar(100) DEFAULT NULL,
  `investor_type` enum('vc_firm','angel','independent','other') NOT NULL,
  `portfolio_url` varchar(255) DEFAULT NULL,
  `investment_history_file` varchar(255) DEFAULT NULL,
  `proof_of_funds_file` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `saved_startups`
--

CREATE TABLE `saved_startups` (
  `investor_id` int(11) NOT NULL,
  `startup_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `startups`
--

CREATE TABLE `startups` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `business_name` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `idea_explanation` text DEFAULT NULL,
  `industry` varchar(100) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `pitch_deck_file` varchar(255) NOT NULL,
  `powerpoint_file` varchar(255) DEFAULT NULL,
  `income_proof_file` varchar(255) NOT NULL,
  `marketing_budget_file` varchar(255) NOT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `reason_investment` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `startups`
--

INSERT INTO `startups` (`id`, `user_id`, `business_name`, `description`, `idea_explanation`, `industry`, `website`, `pitch_deck_file`, `powerpoint_file`, `income_proof_file`, `marketing_budget_file`, `status`, `created_at`, `reason_investment`) VALUES
(2, 7, 'Neptune calls', 'fyxydtiydtiy', NULL, 'Other', 'https://www.internlink.io/', 'pitch_deck_6877a6386f745.pdf', 'income_proof_6877a6386f880.jpg', 'marketing_budget_6877a6386f9bf.jpg', 'approved', '2025-07-16 13:16:40', NULL),
(3, 12, 'sadasd', 'asdsad', NULL, 'sadasd', 'sdad', 'pitch_deck_687a4fb3c356f.pdf', 'income_proof_687a4fb3c3785.jpg', 'marketing_budget_687a4fb3c390d.png', 'approved', '2025-07-18 13:44:19', 'sadasd'),
(9, 12, 'dsfsdf', 'dfdsfd', NULL, 'sdasd', 'sdads', '', '', '', 'rejected', '2025-07-19 13:33:23', 'adsdasdasd');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `password_hash` text NOT NULL,
  `role` enum('entrepreneur','investor','admin','superadmin') NOT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `date_of_birth`, `country`, `city`, `phone`, `password_hash`, `role`, `status`, `created_at`) VALUES
(7, 'ALMASOOM MOHAMED', 'Almasoomwork@gmail.com', '2004-01-12', 'Türkiye', 'Ankara', '05364096461', '$2y$10$Gb.MkQx7RB6G9AHRb6srPegjeEP6.o2v/lg/o9P03Qu0jDR8xFJvW', 'entrepreneur', 'approved', '2025-07-16 13:16:40'),
(11, 'ALMASOOM MOHAMED', 'Almasoomwork22@gmail.com', NULL, NULL, NULL, NULL, '$2y$10$xXTtT4CV.pU2ol5h225PX.u0BjVT8iPFs.T.e9vvpIa8nMpc1HGri', 'investor', 'approved', '2025-07-17 12:04:40'),
(12, 'ALMASOOM MOHAMED', 'Almasoomwork2112@gmail.com', '0000-00-00', 'Türkiye', 'Ankara', '05364096461', '$2y$10$Dd.1zMmCuj9wrx06dguBNO4h2rm1XaJJHiItADsNIRewG.vbQl4mm', 'entrepreneur', 'approved', '2025-07-18 13:44:19'),
(14, 'ALMASOOM MOHAMED', 'Almasoomwork222@gmail.com', '2004-01-12', 'Türkiye', 'Ankara', '05364096461', '$2y$10$on.FGRGIhBTnuUEiVDg/ReOnm1jSAApm4gvrk34oYsQED5GNNiWcm', 'investor', 'approved', '2025-07-19 21:34:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `event_attendees`
--
ALTER TABLE `event_attendees`
  ADD PRIMARY KEY (`event_id`,`user_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `investor_profiles`
--
ALTER TABLE `investor_profiles`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `saved_startups`
--
ALTER TABLE `saved_startups`
  ADD PRIMARY KEY (`investor_id`,`startup_id`),
  ADD KEY `startup_id` (`startup_id`);

--
-- Indexes for table `startups`
--
ALTER TABLE `startups`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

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
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `startups`
--
ALTER TABLE `startups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `event_attendees`
--
ALTER TABLE `event_attendees`
  ADD CONSTRAINT `event_attendees_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `event_attendees_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `investor_profiles`
--
ALTER TABLE `investor_profiles`
  ADD CONSTRAINT `investor_profiles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `saved_startups`
--
ALTER TABLE `saved_startups`
  ADD CONSTRAINT `saved_startups_ibfk_1` FOREIGN KEY (`investor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `saved_startups_ibfk_2` FOREIGN KEY (`startup_id`) REFERENCES `startups` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `startups`
--
ALTER TABLE `startups`
  ADD CONSTRAINT `startups_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
