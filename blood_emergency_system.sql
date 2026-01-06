-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 05, 2026 at 05:26 AM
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
-- Database: `blood_emergency_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `blood_donations`
--

CREATE TABLE `blood_donations` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `donation_date` date NOT NULL,
  `blood_group` varchar(5) NOT NULL,
  `location` varchar(200) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blood_donations`
--

INSERT INTO `blood_donations` (`id`, `user_id`, `donation_date`, `blood_group`, `location`, `created_at`) VALUES
(1, 2, '2026-01-04', 'A-', 'Gulshan 1', '2026-01-04 06:16:45'),
(2, 6, '2026-01-04', 'B+', 'afdaeadaw', '2026-01-04 18:53:40'),
(3, 9, '2025-02-11', 'AB-', 'Gulshan 1', '2026-01-04 18:56:10'),
(4, 9, '2025-12-25', 'B+', 'DeFuniak Springs', '2026-01-04 18:56:57');

-- --------------------------------------------------------

--
-- Table structure for table `blood_requests`
--

CREATE TABLE `blood_requests` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `blood_group` varchar(5) NOT NULL,
  `location` varchar(200) NOT NULL,
  `urgency` enum('Low','Medium','High','Critical') DEFAULT 'Medium',
  `status` enum('Pending','Fulfilled','Cancelled') DEFAULT 'Pending',
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `fulfilled_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blood_requests`
--

INSERT INTO `blood_requests` (`id`, `user_id`, `blood_group`, `location`, `urgency`, `status`, `description`, `created_at`, `fulfilled_at`) VALUES
(1, 3, 'A-', 'Gulshan 1', 'High', 'Fulfilled', 'fewef we fw', '2026-01-04 06:18:31', '2026-01-04 06:35:40'),
(2, 3, 'O+', 'East Setauket', 'Critical', 'Fulfilled', 'ffff', '2026-01-04 06:36:25', '2026-01-04 07:08:42'),
(3, 3, 'O+', 'Bangladesh', 'Critical', 'Fulfilled', 'sefse', '2026-01-04 06:36:39', '2026-01-04 06:53:02'),
(4, 4, 'B+', 'East Setauket', 'Critical', 'Pending', 'ddd', '2026-01-04 06:46:03', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `emergencies`
--

CREATE TABLE `emergencies` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `category` enum('Marathon','Earthquake','Flood','Fire','Blood Donation') NOT NULL,
  `description` text DEFAULT NULL,
  `poster` varchar(255) DEFAULT NULL,
  `location` varchar(200) NOT NULL,
  `posted_by` int(11) NOT NULL,
  `status` enum('Active','Completed','Cancelled') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `emergencies`
--

INSERT INTO `emergencies` (`id`, `title`, `category`, `description`, `poster`, `location`, `posted_by`, `status`, `created_at`) VALUES
(1, 'Mirpur BLOOD', 'Blood Donation', 'grgs gsge sg', 'uploads/events/event_1767550444_695aadec10dfc.jpg', 'Bangladesh', 6, 'Active', '2026-01-04 18:14:04');

-- --------------------------------------------------------

--
-- Table structure for table `emergency_contacts`
--

CREATE TABLE `emergency_contacts` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `designation` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `emergency_contacts`
--

INSERT INTO `emergency_contacts` (`id`, `name`, `phone`, `email`, `designation`, `created_at`) VALUES
(1, 'Jojo Rio', '01445745572', 'fexanov617@fantastu.com', 'AdmibnA', '2026-01-04 06:55:35');

-- --------------------------------------------------------

--
-- Table structure for table `event_participants`
--

CREATE TABLE `event_participants` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `emergency_id` int(11) NOT NULL,
  `participation_type` enum('Participant','Volunteer') NOT NULL DEFAULT 'Participant',
  `status` enum('Applied','Approved','Completed','Cancelled') DEFAULT 'Applied',
  `applied_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `approved_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_participants`
--

INSERT INTO `event_participants` (`id`, `user_id`, `emergency_id`, `participation_type`, `status`, `applied_at`, `approved_at`, `completed_at`) VALUES
(1, 6, 1, 'Participant', 'Approved', '2026-01-04 18:14:35', '2026-01-04 18:14:35', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `from_user_id` int(11) NOT NULL,
  `to_user_id` int(11) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `body` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `related_request_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `from_user_id`, `to_user_id`, `subject`, `body`, `is_read`, `related_request_id`, `created_at`) VALUES
(3, 3, 4, 'i want diascus abot life', 'wfww', 1, NULL, '2026-01-04 06:37:28'),
(4, 4, 3, 'i want diascus abot life', 'ffff', 1, 2, '2026-01-04 06:45:00'),
(5, 3, 4, 'Re: i want diascus abot life', '--- Original Message ---\r\nffff\r\nfffa', 0, 2, '2026-01-04 06:52:42'),
(6, 6, 4, 'donor mamnage', 'dasdsa daa', 0, 4, '2026-01-04 18:30:35');

-- --------------------------------------------------------

--
-- Table structure for table `rewards`
--

CREATE TABLE `rewards` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `points_required` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rewards`
--

INSERT INTO `rewards` (`id`, `name`, `points_required`, `description`, `stock`, `is_active`, `created_at`) VALUES
(1, 'Blood Donor Certificate', 30, 'Official certificate recognizing your contribution', 99, 1, '2026-01-04 06:11:51'),
(2, 'Emergency Kit', 60, 'Complete emergency first aid kit', 50, 1, '2026-01-04 06:11:51'),
(3, 'Volunteer Badge', 30, 'Special volunteer recognition badge', 200, 1, '2026-01-04 06:11:51'),
(4, 'Premium First Aid Kit', 90, 'Advanced first aid kit with premium items', 30, 1, '2026-01-04 06:11:51'),
(5, 'Recognition Plaque', 120, 'Custom recognition plaque for outstanding service', 20, 1, '2026-01-04 06:11:51');

-- --------------------------------------------------------

--
-- Table structure for table `reward_redemptions`
--

CREATE TABLE `reward_redemptions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `reward_id` int(11) NOT NULL,
  `points_used` int(11) NOT NULL,
  `redeemed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reward_redemptions`
--

INSERT INTO `reward_redemptions` (`id`, `user_id`, `reward_id`, `points_used`, `redeemed_at`) VALUES
(1, 9, 1, 30, '2026-01-04 19:00:33');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `blood_group` varchar(5) DEFAULT NULL,
  `gender` enum('Male','Female','Other') DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `address` text DEFAULT NULL,
  `participant_badge_count` int(11) DEFAULT 0,
  `event_volunteer_badge_count` int(11) DEFAULT 0,
  `role` enum('User','Volunteer','Admin') DEFAULT 'User',
  `last_donation_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `full_name`, `phone`, `blood_group`, `gender`, `dob`, `address`, `participant_badge_count`, `event_volunteer_badge_count`, `role`, `last_donation_date`, `created_at`) VALUES
(2, 'rohanislam36888', 'rohanislam36888@gmail.com', '$2y$10$m.RU59Y8Q8CIP1GQFw.P5.LBPWzvzheQaSydRKmoYo5NuSvTGcq7q', 'Jojo Rio', '01445748965', 'A-', NULL, NULL, NULL, 0, 0, 'User', '2026-01-04', '2026-01-04 06:16:09'),
(3, 'nerojj', 'nerojj@gmail.com', '$2y$10$bUC7mRPWsM9eDF5OXgDWoufPBzKRh.cNd.VtfJk14sc52XaUfX9Je', 'gg', 'nerojj@gmail.com', 'O+', 'Male', '2001-01-30', NULL, 0, 0, 'Volunteer', NULL, '2026-01-04 06:17:54'),
(4, 'ero', 'ero@gmail.com', '$2y$10$6RNBXGZGtvOQFZCYo3pMw.3iwahiEZowt43IBOqGj68nuK8tYGZPy', 'ero', '01445748965', 'O+', NULL, NULL, NULL, 0, 0, 'User', NULL, '2026-01-04 06:19:16'),
(6, 'admin', 'admin@demo.com', '$2y$10$rbC6LZpvpgb44yYqiK3ESuFqcm4ttKq1tQ4o5zsK8EYos7jsrdJvO', 'admin', '01445745572', 'B+', NULL, NULL, NULL, 0, 0, 'Admin', '2026-01-04', '2026-01-04 06:32:06'),
(7, 'rohanislam3f6888@gmail.com', 'rohanislam3f6888@gmail.com', '$2y$10$9oTW/GyKMxKyNqRrq7Vzyuo2zqy8hvYvl0TmRFgfkVm9AU5Vte5b6', 'rohanislam3f6888@gmail.com', '0144524244554', 'B+', NULL, NULL, NULL, 0, 0, 'User', NULL, '2026-01-04 06:47:24'),
(8, 'tato', 'tato@gmail.com', '$2y$10$QMJYMGMUmIzfFMXwzkxrK.sg8J8IBDSmcIAeDuprTcsupKDxPooMO', 'tato', 'tato@gmail.com', 'AB+', NULL, NULL, NULL, 0, 0, 'User', NULL, '2026-01-04 06:57:28'),
(9, 'tatto@gmail.com', 'tatto@gmail.com', '$2y$10$dIxjU.w6JyhWJtHOubbu6.1YxeGqZ6BLAg/uaA8Xh2VRX5hjc.MYy', 'tatto@gmail.com', 'tatto@gmail.com', 'B+', NULL, NULL, NULL, 0, 0, 'User', '2025-12-25', '2026-01-04 06:59:19');

-- --------------------------------------------------------

--
-- Table structure for table `user_points`
--

CREATE TABLE `user_points` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_points` int(11) DEFAULT 0,
  `blood_donation_count` int(11) DEFAULT 0,
  `volunteer_activity_count` int(11) DEFAULT 0,
  `last_updated` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_points`
--

INSERT INTO `user_points` (`id`, `user_id`, `total_points`, `blood_donation_count`, `volunteer_activity_count`, `last_updated`) VALUES
(1, 2, 0, 1, 0, '2026-01-04 06:16:45'),
(2, 3, 0, 0, 0, '2026-01-04 06:17:54'),
(3, 4, 0, 0, 0, '2026-01-04 06:19:16'),
(4, 6, 20, 1, 0, '2026-01-04 18:53:40'),
(5, 7, 0, 0, 0, '2026-01-04 06:47:24'),
(6, 8, 0, 0, 0, '2026-01-04 06:57:28'),
(7, 9, 0, 6, 0, '2026-01-04 19:00:33');

-- --------------------------------------------------------

--
-- Table structure for table `volunteers`
--

CREATE TABLE `volunteers` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `registered_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `approved_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `volunteers`
--

INSERT INTO `volunteers` (`id`, `user_id`, `status`, `registered_at`, `approved_at`) VALUES
(1, 3, 'Approved', '2026-01-04 07:06:43', '2026-01-04 07:07:47'),
(2, 9, 'Pending', '2026-01-04 18:51:50', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `volunteer_activities`
--

CREATE TABLE `volunteer_activities` (
  `id` int(11) NOT NULL,
  `volunteer_id` int(11) NOT NULL,
  `emergency_id` int(11) NOT NULL,
  `activity_type` enum('Marathon','Earthquake','Flood','Fire') NOT NULL,
  `assigned_by` int(11) DEFAULT NULL,
  `completed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `volunteer_event_assignments`
--

CREATE TABLE `volunteer_event_assignments` (
  `id` int(11) NOT NULL,
  `volunteer_id` int(11) NOT NULL,
  `emergency_id` int(11) NOT NULL,
  `assigned_by` int(11) NOT NULL,
  `assigned_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('Assigned','Accepted','Completed','Cancelled') DEFAULT 'Assigned'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blood_donations`
--
ALTER TABLE `blood_donations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_donation_date` (`donation_date`),
  ADD KEY `idx_blood_group` (`blood_group`);

--
-- Indexes for table `blood_requests`
--
ALTER TABLE `blood_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_blood_group` (`blood_group`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_urgency` (`urgency`);

--
-- Indexes for table `emergencies`
--
ALTER TABLE `emergencies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_category` (`category`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_posted_by` (`posted_by`);

--
-- Indexes for table `emergency_contacts`
--
ALTER TABLE `emergency_contacts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_name` (`name`);

--
-- Indexes for table `event_participants`
--
ALTER TABLE `event_participants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_participation` (`user_id`,`emergency_id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_emergency_id` (`emergency_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_participation_type` (`participation_type`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_from_user` (`from_user_id`),
  ADD KEY `idx_to_user` (`to_user_id`),
  ADD KEY `idx_is_read` (`is_read`),
  ADD KEY `idx_related_request` (`related_request_id`);

--
-- Indexes for table `rewards`
--
ALTER TABLE `rewards`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_points_required` (`points_required`),
  ADD KEY `idx_is_active` (`is_active`);

--
-- Indexes for table `reward_redemptions`
--
ALTER TABLE `reward_redemptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_reward_id` (`reward_id`),
  ADD KEY `idx_redeemed_at` (`redeemed_at`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_username` (`username`),
  ADD KEY `idx_blood_group` (`blood_group`),
  ADD KEY `idx_role` (`role`),
  ADD KEY `idx_gender` (`gender`);

--
-- Indexes for table `user_points`
--
ALTER TABLE `user_points`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_total_points` (`total_points`);

--
-- Indexes for table `volunteers`
--
ALTER TABLE `volunteers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `volunteer_activities`
--
ALTER TABLE `volunteer_activities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_volunteer_id` (`volunteer_id`),
  ADD KEY `idx_emergency_id` (`emergency_id`),
  ADD KEY `idx_activity_type` (`activity_type`),
  ADD KEY `fk_assigned_by` (`assigned_by`);

--
-- Indexes for table `volunteer_event_assignments`
--
ALTER TABLE `volunteer_event_assignments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `assigned_by` (`assigned_by`),
  ADD KEY `idx_volunteer_id` (`volunteer_id`),
  ADD KEY `idx_emergency_id` (`emergency_id`),
  ADD KEY `idx_status` (`status`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blood_donations`
--
ALTER TABLE `blood_donations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `blood_requests`
--
ALTER TABLE `blood_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `emergencies`
--
ALTER TABLE `emergencies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `emergency_contacts`
--
ALTER TABLE `emergency_contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `event_participants`
--
ALTER TABLE `event_participants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `rewards`
--
ALTER TABLE `rewards`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `reward_redemptions`
--
ALTER TABLE `reward_redemptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `user_points`
--
ALTER TABLE `user_points`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `volunteers`
--
ALTER TABLE `volunteers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `volunteer_activities`
--
ALTER TABLE `volunteer_activities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `volunteer_event_assignments`
--
ALTER TABLE `volunteer_event_assignments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `blood_donations`
--
ALTER TABLE `blood_donations`
  ADD CONSTRAINT `blood_donations_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `blood_requests`
--
ALTER TABLE `blood_requests`
  ADD CONSTRAINT `blood_requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `emergencies`
--
ALTER TABLE `emergencies`
  ADD CONSTRAINT `emergencies_ibfk_1` FOREIGN KEY (`posted_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `event_participants`
--
ALTER TABLE `event_participants`
  ADD CONSTRAINT `event_participants_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `event_participants_ibfk_2` FOREIGN KEY (`emergency_id`) REFERENCES `emergencies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`from_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`to_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_ibfk_3` FOREIGN KEY (`related_request_id`) REFERENCES `blood_requests` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `reward_redemptions`
--
ALTER TABLE `reward_redemptions`
  ADD CONSTRAINT `reward_redemptions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reward_redemptions_ibfk_2` FOREIGN KEY (`reward_id`) REFERENCES `rewards` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_points`
--
ALTER TABLE `user_points`
  ADD CONSTRAINT `user_points_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `volunteers`
--
ALTER TABLE `volunteers`
  ADD CONSTRAINT `volunteers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `volunteer_activities`
--
ALTER TABLE `volunteer_activities`
  ADD CONSTRAINT `fk_assigned_by` FOREIGN KEY (`assigned_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `volunteer_activities_ibfk_1` FOREIGN KEY (`volunteer_id`) REFERENCES `volunteers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `volunteer_activities_ibfk_2` FOREIGN KEY (`emergency_id`) REFERENCES `emergencies` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `volunteer_event_assignments`
--
ALTER TABLE `volunteer_event_assignments`
  ADD CONSTRAINT `volunteer_event_assignments_ibfk_1` FOREIGN KEY (`volunteer_id`) REFERENCES `volunteers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `volunteer_event_assignments_ibfk_2` FOREIGN KEY (`emergency_id`) REFERENCES `emergencies` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `volunteer_event_assignments_ibfk_3` FOREIGN KEY (`assigned_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
