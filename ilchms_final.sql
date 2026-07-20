-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 19, 2026 at 11:55 PM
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
-- Database: `ilchms_final`
--

-- --------------------------------------------------------

--
-- Table structure for table `cultural_heritage`
--

CREATE TABLE `cultural_heritage` (
  `heritage_id` int(11) NOT NULL,
  `primary_language_id` int(11) DEFAULT NULL,
  `common_name` varchar(150) NOT NULL,
  `native_name` varchar(150) DEFAULT NULL,
  `heritage_type` enum('Tangible','Intangible','Natural') NOT NULL,
  `heritage_subtype` varchar(100) DEFAULT NULL,
  `community_of_origin` varchar(150) DEFAULT NULL,
  `origin_location` varchar(150) DEFAULT NULL,
  `historical_period` varchar(100) DEFAULT NULL,
  `description` text NOT NULL,
  `cultural_significance` text DEFAULT NULL,
  `threat_level` enum('Safe','Vulnerable','Endangered','Critical') DEFAULT NULL,
  `legal_protection_status` varchar(150) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cultural_heritage`
--

INSERT INTO `cultural_heritage` (`heritage_id`, `primary_language_id`, `common_name`, `native_name`, `heritage_type`, `heritage_subtype`, `community_of_origin`, `origin_location`, `historical_period`, `description`, `cultural_significance`, `threat_level`, `legal_protection_status`, `created_at`) VALUES
(1, 1, 'Ngajat Dance', 'Ngajat', '', 'Ceremonial Dance', 'Iban', 'Sarawak', 'Traditional era', 'A traditional Iban dance performed during cultural celebrations and important community events.\r\nCultural Significance: The Ngajat dance represents Iban identity, bravery, community pride and cultural continuity.', '', '', NULL, '2026-07-20 05:21:36');

-- --------------------------------------------------------

--
-- Table structure for table `heritage_vocabulary`
--

CREATE TABLE `heritage_vocabulary` (
  `heritage_id` int(11) NOT NULL,
  `vocabulary_id` int(11) NOT NULL,
  `context_of_use` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `language`
--

CREATE TABLE `language` (
  `language_id` int(11) NOT NULL,
  `english_name` varchar(100) NOT NULL,
  `native_name` varchar(100) DEFAULT NULL,
  `iso_639_3` char(3) DEFAULT NULL,
  `script` varchar(100) DEFAULT NULL,
  `text_direction` enum('LTR','RTL') NOT NULL DEFAULT 'LTR',
  `language_family` varchar(100) DEFAULT NULL,
  `vitality_status` enum('Safe','Vulnerable','Endangered','Critically Endangered','Extinct') DEFAULT NULL,
  `estimated_speakers` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `language`
--

INSERT INTO `language` (`language_id`, `english_name`, `native_name`, `iso_639_3`, `script`, `text_direction`, `language_family`, `vitality_status`, `estimated_speakers`, `description`, `created_at`) VALUES
(1, 'Iban', 'Jaku Iban', 'iba', 'Latin', 'LTR', 'Austronesian', 'Safe', 75000, 'An indigenous language mainly spoken by the Iban community in Sarawak.', '2026-07-20 04:46:33');

-- --------------------------------------------------------

--
-- Table structure for table `submission`
--

CREATE TABLE `submission` (
  `submission_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `submission_type` enum('Language','Vocabulary','Heritage') NOT NULL,
  `submission_title` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `region_location` varchar(150) DEFAULT NULL,
  `additional_notes` text DEFAULT NULL,
  `status` enum('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
  `submission_date` datetime NOT NULL DEFAULT current_timestamp(),
  `reviewed_by` int(11) DEFAULT NULL,
  `review_notes` text DEFAULT NULL,
  `reviewed_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `submission`
--

INSERT INTO `submission` (`submission_id`, `user_id`, `submission_type`, `submission_title`, `description`, `region_location`, `additional_notes`, `status`, `submission_date`, `reviewed_by`, `review_notes`, `reviewed_at`) VALUES
(1, 1, 'Language', 'test', 'test', 'test', 'test', 'Rejected', '2026-07-20 04:25:33', 3, 'unacceptable', '2026-07-20 04:39:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('Admin','User') NOT NULL DEFAULT 'User',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `email`, `password_hash`, `role`, `created_at`) VALUES
(1, 'sofia', 'testuser@gmail.com', '$2y$10$s9DkkGql6d8XUPwytw08DeUnD55KYczYUiIValtNr5VSOzP6TlroG', 'User', '2026-07-19 20:07:04'),
(3, 'System Administrator', 'admin@ilchms.com', '$2y$10$YrFmtxq8FjQw2byVv6euQuzdYA.6XOwb7In6HoTH3xrsvlMPZZL56', 'Admin', '2026-07-19 20:32:40');

-- --------------------------------------------------------

--
-- Table structure for table `vocabulary`
--

CREATE TABLE `vocabulary` (
  `vocabulary_id` int(11) NOT NULL,
  `language_id` int(11) NOT NULL,
  `word` varchar(100) NOT NULL,
  `part_of_speech` varchar(45) DEFAULT NULL,
  `definition` text NOT NULL,
  `pronunciation` varchar(200) DEFAULT NULL,
  `example_sentence` text DEFAULT NULL,
  `record_status` enum('Active','Inactive') NOT NULL DEFAULT 'Active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cultural_heritage`
--
ALTER TABLE `cultural_heritage`
  ADD PRIMARY KEY (`heritage_id`),
  ADD KEY `fk_heritage_language_idx` (`primary_language_id`);

--
-- Indexes for table `heritage_vocabulary`
--
ALTER TABLE `heritage_vocabulary`
  ADD PRIMARY KEY (`heritage_id`,`vocabulary_id`),
  ADD KEY `fk_hv_vocabulary_idx` (`vocabulary_id`);

--
-- Indexes for table `language`
--
ALTER TABLE `language`
  ADD PRIMARY KEY (`language_id`),
  ADD UNIQUE KEY `iso_639_3_UNIQUE` (`iso_639_3`);

--
-- Indexes for table `submission`
--
ALTER TABLE `submission`
  ADD PRIMARY KEY (`submission_id`),
  ADD KEY `fk_submission_user_idx` (`user_id`),
  ADD KEY `fk_submission_reviewer_idx` (`reviewed_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email_UNIQUE` (`email`);

--
-- Indexes for table `vocabulary`
--
ALTER TABLE `vocabulary`
  ADD PRIMARY KEY (`vocabulary_id`),
  ADD KEY `fk_vocabulary_language_idx` (`language_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cultural_heritage`
--
ALTER TABLE `cultural_heritage`
  MODIFY `heritage_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `language`
--
ALTER TABLE `language`
  MODIFY `language_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `submission`
--
ALTER TABLE `submission`
  MODIFY `submission_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `vocabulary`
--
ALTER TABLE `vocabulary`
  MODIFY `vocabulary_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cultural_heritage`
--
ALTER TABLE `cultural_heritage`
  ADD CONSTRAINT `fk_heritage_language` FOREIGN KEY (`primary_language_id`) REFERENCES `language` (`language_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `heritage_vocabulary`
--
ALTER TABLE `heritage_vocabulary`
  ADD CONSTRAINT `fk_hv_heritage` FOREIGN KEY (`heritage_id`) REFERENCES `cultural_heritage` (`heritage_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_hv_vocabulary` FOREIGN KEY (`vocabulary_id`) REFERENCES `vocabulary` (`vocabulary_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `submission`
--
ALTER TABLE `submission`
  ADD CONSTRAINT `fk_submission_reviewer` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_submission_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON UPDATE CASCADE;

--
-- Constraints for table `vocabulary`
--
ALTER TABLE `vocabulary`
  ADD CONSTRAINT `fk_vocabulary_language` FOREIGN KEY (`language_id`) REFERENCES `language` (`language_id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
