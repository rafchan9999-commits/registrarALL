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
-- Database: `prototype`
--

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `id` int(11) NOT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`id`, `username`, `password`) VALUES
(1, 'eli', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `student_form`
--

CREATE TABLE `student_form` (
  `student_id` varchar(255) NOT NULL,
  `fname` varchar(50) NOT NULL,
  `lname` varchar(50) NOT NULL,
  `mname` varchar(50) NOT NULL,
  `sname` varchar(50) NOT NULL,
  `gender` varchar(50) NOT NULL,
  `age` int(50) NOT NULL,
  `bday` date NOT NULL,
  `bplace` varchar(50) NOT NULL,
  `addr` varchar(50) NOT NULL,
  `fathersName` varchar(50) NOT NULL,
  `fatherOccupation` varchar(50) NOT NULL,
  `mothersName` varchar(50) NOT NULL,
  `motherOccupation` varchar(50) NOT NULL,
  `Grdn` varchar(50) NOT NULL,
  `contactNo` int(50) NOT NULL,
  `religion` varchar(50) NOT NULL,
  `yearGrad` year(4) NOT NULL,
  `lastSchoolAttanded` varchar(50) NOT NULL,
  `genAve` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_form`
--

INSERT INTO `student_form` (`student_id`, `fname`, `lname`, `mname`, `sname`, `gender`, `age`, `bday`, `bplace`, `addr`, `fathersName`, `fatherOccupation`, `mothersName`, `motherOccupation`, `Grdn`, `contactNo`, `religion`, `yearGrad`, `lastSchoolAttanded`, `genAve`) VALUES
('136532140109', 'Elijah Gwain', 'Mangente', 'Sacariz', 'n/a', 'Male', 20, '4655-08-08', 'asd', 'dsa', 'asd', 'asd', 'sadasd', 'sda', 'asd', 123, 'asd', '0000', 'sda', 0);

-- --------------------------------------------------------

--
-- Table structure for table `transfer`
--

CREATE TABLE `transfer` (
  `id` int(11) NOT NULL,
  `student_id` varchar(255) NOT NULL,
  `strand` varchar(100) DEFAULT NULL,
  `grade_level` varchar(50) DEFAULT NULL,
  `section` varchar(50) DEFAULT NULL,
  `transfer_status` varchar(50) DEFAULT 'Pending',
  `transfer_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transfer`
--

INSERT INTO `transfer` (`id`, `student_id`, `strand`, `grade_level`, `section`, `transfer_status`, `transfer_date`, `notes`, `created_at`, `updated_at`) VALUES
(4, '136532140109', 'TVL', '12', 'Rossum', 'Archived', '2025-10-18 08:53:22', NULL, '2025-10-18 08:53:22', '2025-10-20 06:51:37');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `student_form`
--
ALTER TABLE `student_form`
  ADD PRIMARY KEY (`student_id`),
  ADD KEY `idx_student_id` (`student_id`),
  ADD KEY `idx_fname` (`fname`),
  ADD KEY `idx_lname` (`lname`);

--
-- Indexes for table `transfer`
--
ALTER TABLE `transfer`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_student_id` (`student_id`),
  ADD KEY `idx_transfer_status` (`transfer_status`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `transfer`
--
ALTER TABLE `transfer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `transfer`
--
ALTER TABLE `transfer`
  ADD CONSTRAINT `fk_transfer_student` FOREIGN KEY (`student_id`) REFERENCES `student_form` (`student_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
