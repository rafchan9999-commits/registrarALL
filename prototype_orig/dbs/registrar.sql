-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 22, 2026 at 12:06 PM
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
-- Database: `registrar`
--

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `id` int(11) NOT NULL,
  `class_name` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`id`, `class_name`, `description`, `created_at`) VALUES
(1, 'STEM', 'Science, Technology, Engineering, and Mathematics', '2025-10-17 11:44:49'),
(2, 'ABM', 'Accountancy, Business, and Management', '2025-10-17 11:44:49'),
(3, 'HUMMS', 'Humanities and Social Sciences', '2025-10-17 11:44:49'),
(4, 'TVL', 'Technical-Vocational Livelihood', '2025-10-17 11:44:49'),
(5, 'Academics', 'Grade 11 Academics Track', '2025-10-17 12:34:13'),
(6, 'Techpro', 'Grade 11 Technical/Professional Track', '2025-10-17 12:34:13');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `student_name` varchar(100) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `class` varchar(50) NOT NULL,
  `grade_level` int(11) NOT NULL,
  `gender` enum('Male','Female') NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `student_name`, `student_id`, `class`, `grade_level`, `gender`, `email`, `phone`, `created_at`) VALUES
(1, 'John Smith', 'G11-AC-001', 'Academics', 11, 'Male', NULL, NULL, '2025-10-17 12:39:21'),
(2, 'Maria Garcia', 'G11-AC-002', 'Academics', 11, 'Female', NULL, NULL, '2025-10-17 12:39:21'),
(3, 'James Johnson', 'G11-AC-003', 'Academics', 11, 'Male', NULL, NULL, '2025-10-17 12:39:21'),
(4, 'Sarah Williams', 'G11-AC-004', 'Academics', 11, 'Female', NULL, NULL, '2025-10-17 12:39:21'),
(5, 'Michael Brown', 'G11-AC-005', 'Academics', 11, 'Male', NULL, NULL, '2025-10-17 12:39:21'),
(6, 'Emily Davis', 'G11-AC-006', 'Academics', 11, 'Female', NULL, NULL, '2025-10-17 12:39:21'),
(7, 'David Miller', 'G11-AC-007', 'Academics', 11, 'Male', NULL, NULL, '2025-10-17 12:39:21'),
(8, 'Jessica Wilson', 'G11-AC-008', 'Academics', 11, 'Female', NULL, NULL, '2025-10-17 12:39:21'),
(9, 'Robert Moore', 'G11-AC-009', 'Academics', 11, 'Male', NULL, NULL, '2025-10-17 12:39:21'),
(10, 'Amanda Taylor', 'G11-AC-010', 'Academics', 11, 'Female', NULL, NULL, '2025-10-17 12:39:21'),
(11, 'Christopher Anderson', 'G11-AC-011', 'Academics', 11, 'Male', NULL, NULL, '2025-10-17 12:39:21'),
(12, 'Lauren Thomas', 'G11-AC-012', 'Academics', 11, 'Female', NULL, NULL, '2025-10-17 12:39:21'),
(13, 'Daniel Jackson', 'G11-AC-013', 'Academics', 11, 'Male', NULL, NULL, '2025-10-17 12:39:21'),
(14, 'Sophia White', 'G11-AC-014', 'Academics', 11, 'Female', NULL, NULL, '2025-10-17 12:39:21'),
(15, 'Matthew Harris', 'G11-AC-015', 'Academics', 11, 'Male', NULL, NULL, '2025-10-17 12:39:21'),
(16, 'Andrew Martin', 'G11-TP-001', 'Techpro', 11, 'Male', NULL, NULL, '2025-10-17 12:39:21'),
(17, 'Olivia Thompson', 'G11-TP-002', 'Techpro', 11, 'Female', NULL, NULL, '2025-10-17 12:39:21'),
(18, 'Joshua Garcia', 'G11-TP-003', 'Techpro', 11, 'Male', NULL, NULL, '2025-10-17 12:39:21'),
(19, 'Ava Martinez', 'G11-TP-004', 'Techpro', 11, 'Female', NULL, NULL, '2025-10-17 12:39:21'),
(20, 'Ryan Robinson', 'G11-TP-005', 'Techpro', 11, 'Male', NULL, NULL, '2025-10-17 12:39:21'),
(21, 'Isabella Clark', 'G11-TP-006', 'Techpro', 11, 'Female', NULL, NULL, '2025-10-17 12:39:21'),
(22, 'Brandon Rodriguez', 'G11-TP-007', 'Techpro', 11, 'Male', NULL, NULL, '2025-10-17 12:39:21'),
(23, 'Mia Lewis', 'G11-TP-008', 'Techpro', 11, 'Female', NULL, NULL, '2025-10-17 12:39:21'),
(24, 'Kevin Lee', 'G11-TP-009', 'Techpro', 11, 'Male', NULL, NULL, '2025-10-17 12:39:21'),
(25, 'Charlotte Walker', 'G11-TP-010', 'Techpro', 11, 'Female', NULL, NULL, '2025-10-17 12:39:21'),
(26, 'Jason Hall', 'G11-TP-011', 'Techpro', 11, 'Male', NULL, NULL, '2025-10-17 12:39:21'),
(27, 'Amelia Allen', 'G11-TP-012', 'Techpro', 11, 'Female', NULL, NULL, '2025-10-17 12:39:21'),
(28, 'Justin Young', 'G11-TP-013', 'Techpro', 11, 'Male', NULL, NULL, '2025-10-17 12:39:21'),
(29, 'Harper Hernandez', 'G11-TP-014', 'Techpro', 11, 'Female', NULL, NULL, '2025-10-17 12:39:21'),
(30, 'Tyler King', 'G11-TP-015', 'Techpro', 11, 'Male', NULL, NULL, '2025-10-17 12:39:21'),
(31, 'Nathan Wright', 'G12-ST-001', 'STEM', 12, 'Male', NULL, NULL, '2025-10-17 12:39:28'),
(32, 'Evelyn Lopez', 'G12-ST-002', 'STEM', 12, 'Female', NULL, NULL, '2025-10-17 12:39:28'),
(33, 'Ethan Hill', 'G12-ST-003', 'STEM', 12, 'Male', NULL, NULL, '2025-10-17 12:39:28'),
(34, 'Abigail Scott', 'G12-ST-004', 'STEM', 12, 'Female', NULL, NULL, '2025-10-17 12:39:28'),
(35, 'Alexander Green', 'G12-ST-005', 'STEM', 12, 'Male', NULL, NULL, '2025-10-17 12:39:28'),
(36, 'Elizabeth Adams', 'G12-ST-006', 'STEM', 12, 'Female', NULL, NULL, '2025-10-17 12:39:28'),
(37, 'Jacob Nelson', 'G12-ST-007', 'STEM', 12, 'Male', NULL, NULL, '2025-10-17 12:39:28'),
(38, 'Sofia Carter', 'G12-ST-008', 'STEM', 12, 'Female', NULL, NULL, '2025-10-17 12:39:28'),
(39, 'Logan Mitchell', 'G12-ST-009', 'STEM', 12, 'Male', NULL, NULL, '2025-10-17 12:39:28'),
(40, 'Ella Roberts', 'G12-ST-010', 'STEM', 12, 'Female', NULL, NULL, '2025-10-17 12:39:28'),
(41, 'Mason Phillips', 'G12-ST-011', 'STEM', 12, 'Male', NULL, NULL, '2025-10-17 12:39:28'),
(42, 'Avery Campbell', 'G12-ST-012', 'STEM', 12, 'Female', NULL, NULL, '2025-10-17 12:39:28'),
(43, 'Oliver Parker', 'G12-ST-013', 'STEM', 12, 'Male', NULL, NULL, '2025-10-17 12:39:28'),
(44, 'Scarlett Evans', 'G12-ST-014', 'STEM', 12, 'Female', NULL, NULL, '2025-10-17 12:39:28'),
(45, 'Benjamin Edwards', 'G12-ST-015', 'STEM', 12, 'Male', NULL, NULL, '2025-10-17 12:39:28'),
(46, 'Lucas Collins', 'G12-AB-001', 'ABM', 12, 'Male', NULL, NULL, '2025-10-17 12:39:28'),
(47, 'Isabella Reeves', 'G12-AB-002', 'ABM', 12, 'Female', NULL, NULL, '2025-10-17 12:39:28'),
(48, 'Henry Morris', 'G12-AB-003', 'ABM', 12, 'Male', NULL, NULL, '2025-10-17 12:39:28'),
(49, 'Mia Rogers', 'G12-AB-004', 'ABM', 12, 'Female', NULL, NULL, '2025-10-17 12:39:28'),
(50, 'Alexander Morgan', 'G12-AB-005', 'ABM', 12, 'Male', NULL, NULL, '2025-10-17 12:39:28'),
(51, 'Charlotte Peterson', 'G12-AB-006', 'ABM', 12, 'Female', NULL, NULL, '2025-10-17 12:39:28'),
(52, 'Benjamin Cooper', 'G12-AB-007', 'ABM', 12, 'Male', NULL, NULL, '2025-10-17 12:39:28'),
(53, 'Amelia Reed', 'G12-AB-008', 'ABM', 12, 'Female', NULL, NULL, '2025-10-17 12:39:28'),
(54, 'Jacob Bell', 'G12-AB-009', 'ABM', 12, 'Male', NULL, NULL, '2025-10-17 12:39:28'),
(55, 'Harper Howard', 'G12-AB-010', 'ABM', 12, 'Female', NULL, NULL, '2025-10-17 12:39:28'),
(56, 'Michael Ward', 'G12-AB-011', 'ABM', 12, 'Male', NULL, NULL, '2025-10-17 12:39:28'),
(57, 'Evelyn Cox', 'G12-AB-012', 'ABM', 12, 'Female', NULL, NULL, '2025-10-17 12:39:28'),
(58, 'Daniel Richardson', 'G12-AB-013', 'ABM', 12, 'Male', NULL, NULL, '2025-10-17 12:39:28'),
(59, 'Abigail Wood', 'G12-AB-014', 'ABM', 12, 'Female', NULL, NULL, '2025-10-17 12:39:28'),
(60, 'Matthew Watson', 'G12-AB-015', 'ABM', 12, 'Male', NULL, NULL, '2025-10-17 12:39:28'),
(61, 'Joseph Brooks', 'G12-HM-001', 'HUMMS', 12, 'Male', NULL, NULL, '2025-10-17 12:39:28'),
(62, 'Olivia Chavez', 'G12-HM-002', 'HUMMS', 12, 'Female', NULL, NULL, '2025-10-17 12:39:28'),
(63, 'Samuel Kelly', 'G12-HM-003', 'HUMMS', 12, 'Male', NULL, NULL, '2025-10-17 12:39:28'),
(64, 'Sophia Sanders', 'G12-HM-004', 'HUMMS', 12, 'Female', NULL, NULL, '2025-10-17 12:39:28'),
(65, 'Gabriel Bennett', 'G12-HM-005', 'HUMMS', 12, 'Male', NULL, NULL, '2025-10-17 12:39:28'),
(66, 'Ava Barnes', 'G12-HM-006', 'HUMMS', 12, 'Female', NULL, NULL, '2025-10-17 12:39:28'),
(67, 'Anthony Ross', 'G12-HM-007', 'HUMMS', 12, 'Male', NULL, NULL, '2025-10-17 12:39:28'),
(68, 'Isabella Henderson', 'G12-HM-008', 'HUMMS', 12, 'Female', NULL, NULL, '2025-10-17 12:39:28'),
(69, 'Dylan Coleman', 'G12-HM-009', 'HUMMS', 12, 'Male', NULL, NULL, '2025-10-17 12:39:28'),
(70, 'Mia Jenkins', 'G12-HM-010', 'HUMMS', 12, 'Female', NULL, NULL, '2025-10-17 12:39:28'),
(71, 'Jayden Perry', 'G12-HM-011', 'HUMMS', 12, 'Male', NULL, NULL, '2025-10-17 12:39:28'),
(72, 'Charlotte Powell', 'G12-HM-012', 'HUMMS', 12, 'Female', NULL, NULL, '2025-10-17 12:39:28'),
(73, 'Luke Long', 'G12-HM-013', 'HUMMS', 12, 'Male', NULL, NULL, '2025-10-17 12:39:28'),
(74, 'Amelia Patterson', 'G12-HM-014', 'HUMMS', 12, 'Female', NULL, NULL, '2025-10-17 12:39:28'),
(75, 'Jackson Hughes', 'G12-HM-015', 'HUMMS', 12, 'Male', NULL, NULL, '2025-10-17 12:39:28'),
(76, 'Aiden Flores', 'G12-TV-001', 'TVL', 12, 'Male', NULL, NULL, '2025-10-17 12:39:28'),
(77, 'Harper Washington', 'G12-TV-002', 'TVL', 12, 'Female', NULL, NULL, '2025-10-17 12:39:28'),
(78, 'Caden Butler', 'G12-TV-003', 'TVL', 12, 'Male', NULL, NULL, '2025-10-17 12:39:28'),
(79, 'Scarlett Simmons', 'G12-TV-004', 'TVL', 12, 'Female', NULL, NULL, '2025-10-17 12:39:28'),
(80, 'Liam Bryant', 'G12-TV-005', 'TVL', 12, 'Male', NULL, NULL, '2025-10-17 12:39:28'),
(81, 'Evelyn Alexander', 'G12-TV-006', 'TVL', 12, 'Female', NULL, NULL, '2025-10-17 12:39:28'),
(82, 'Noah Russell', 'G12-TV-007', 'TVL', 12, 'Male', NULL, NULL, '2025-10-17 12:39:28'),
(83, 'Abigail Griffin', 'G12-TV-008', 'TVL', 12, 'Female', NULL, NULL, '2025-10-17 12:39:28'),
(84, 'Elijah Hayes', 'G12-TV-009', 'TVL', 12, 'Male', NULL, NULL, '2025-10-17 12:39:28'),
(85, 'Elizabeth Myers', 'G12-TV-010', 'TVL', 12, 'Female', NULL, NULL, '2025-10-17 12:39:28'),
(86, 'James Ford', 'G12-TV-011', 'TVL', 12, 'Male', NULL, NULL, '2025-10-17 12:39:28'),
(87, 'Sofia Hamilton', 'G12-TV-012', 'TVL', 12, 'Female', NULL, NULL, '2025-10-17 12:39:28'),
(88, 'Benjamin Graham', 'G12-TV-013', 'TVL', 12, 'Male', NULL, NULL, '2025-10-17 12:39:28'),
(89, 'Olivia Sullivan', 'G12-TV-014', 'TVL', 12, 'Female', NULL, NULL, '2025-10-17 12:39:28'),
(90, 'Lucas Wallace', 'G12-TV-015', 'TVL', 12, 'Male', NULL, NULL, '2025-10-17 12:39:28');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `class_name` (`class_name`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`),
  ADD KEY `idx_class_grade` (`class`,`grade_level`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_ibfk_1` FOREIGN KEY (`class`) REFERENCES `classes` (`class_name`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
