-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Apr 20, 2026 at 04:28 PM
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
-- Database: `complaint_box`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` varchar(20) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `name`, `email`, `password`) VALUES
('A1', 'Admin', 'admin@ulab.com', '$2y$10$BeQ8UAT8gI7Vs9r7jkA1xuJ5SGwKOQhlk7.ygkXLtoyuSUokAEqri');

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `id` int(11) NOT NULL,
  `complaint_id` varchar(50) DEFAULT NULL,
  `user_id` varchar(20) DEFAULT NULL,
  `role` varchar(20) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `title` varchar(200) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `date_submitted` datetime DEFAULT NULL,
  `updated_by` varchar(20) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `complaints`
--

INSERT INTO `complaints` (`id`, `complaint_id`, `user_id`, `role`, `category`, `title`, `description`, `status`, `date_submitted`, `updated_by`, `updated_at`) VALUES
(2, 'CMP1776668938', 'S1001', 'student', 'Academic', 'Assignment.', 'Too many assignments in one week.', 'Resolved', '2026-04-20 13:08:58', 'A1', '2026-04-20 14:19:12'),
(3, 'CMP1776669038', 'T2001', 'teacher', 'Administration', 'miscommunication', 'Important notices are not communicated properly.', 'Assigned', '2026-04-20 13:10:38', 'A1', '2026-04-20 14:19:09'),
(4, 'CMP1776669115', 'S1004', 'student', 'Others', 'Cafe Food', 'Limited menu options', 'Pending', '2026-04-20 13:11:55', NULL, NULL),
(5, 'CMP1776669150', 'S1004', 'student', 'Others', 'Bus system', 'University bus arrives late every day.', 'Resolved', '2026-04-20 13:12:30', 'A1', '2026-04-20 14:19:02'),
(7, 'CMP1776669300', 'S1004', 'student', 'IT', 'student portal down', 'The student portal is down during exam registration.', 'Assigned', '2026-04-20 13:15:00', 'A1', '2026-04-20 14:19:05'),
(8, 'CMP1776669413', 'S1002', 'student', 'Administration', 'cafe seating', 'Not enough seating in cafeteria.', 'Resolved', '2026-04-20 13:16:53', 'A1', '2026-04-20 14:18:55');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `complaint_id` varchar(50) DEFAULT NULL,
  `user_id` varchar(20) DEFAULT NULL,
  `role` varchar(20) DEFAULT NULL,
  `feedback_text` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `complaint_id`, `user_id`, `role`, `feedback_text`) VALUES
(1, 'CMP1776668938', 'S1001', 'student', 'Satisfied'),
(2, 'CMP1776669150', 'S1004', 'student', 'Buses are still not on time'),
(3, 'CMP1776669413', 'S1002', 'student', 'I think its still not enough.');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `student_id` varchar(20) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `registered` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`student_id`, `name`, `email`, `password`, `registered`) VALUES
('S1001', 'Rahim Uddin', 'rahim@student.com', '$2y$10$sVbjaz13M9EChZamLqbb0e/FBYhQpQEB6x3f5Mf.65rFFV1uz6hy6', 1),
('S1002', 'Karim Hasan', 'karim@student.com', '$2y$10$7UaPM9XUF1xn7TIib.YB1eU9E/vDF.NuwqWJfz62jlshXdsnQfi/S', 1),
('S1003', 'Nusrat Jahan', 'nusrat@student.com', NULL, 0),
('S1004', 'Tanvir Ahmed', 'tanvir@student.com', '$2y$10$UsyhqHqMYEI3Gl2rJQECWOaHRsaIKvcZIE63A01TwCWI6D7t7E.se', 1),
('S1005', 'Sadia Islam', 'sadia@student.com', NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `teacher_id` varchar(20) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `registered` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`teacher_id`, `name`, `email`, `password`, `registered`) VALUES
('T2001', 'Dr. Anwar Hossain', 'anwar@teacher.com', '$2y$10$Bnh/x5EqJZ/fF9YkZfKTcet3b6KylS8WJBeFiBTzUdQCnh5Kncm6C', 1),
('T2002', 'Prof. Sharmeen Akter', 'sharmeen@teacher.com', NULL, 0),
('T2003', 'Rezaul Karim', 'rezaul@teacher.com', NULL, 0),
('T2004', 'Farhana Rahman', 'farhana@teacher.com', NULL, 0),
('T2005', 'Imran Kabir', 'imran@teacher.com', NULL, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`id`),
  ADD KEY `updated_by` (`updated_by`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`student_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`teacher_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `complaints`
--
ALTER TABLE `complaints`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `complaints`
--
ALTER TABLE `complaints`
  ADD CONSTRAINT `complaints_ibfk_1` FOREIGN KEY (`updated_by`) REFERENCES `admin` (`admin_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
