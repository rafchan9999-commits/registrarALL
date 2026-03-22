-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 22, 2026 at 02:09 PM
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
-- Database: `registrardb`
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
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `id` int(11) NOT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(11) NOT NULL,
  `role` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`id`, `username`, `password`, `role`) VALUES
(1, 'eli', 'admin', 'admin'),
(2, 'raf', 'teacher', 'teacher');

-- --------------------------------------------------------

--
-- Table structure for table `sections`
--

CREATE TABLE `sections` (
  `id` int(11) NOT NULL,
  `section_name` varchar(100) NOT NULL,
  `grade_level` int(11) NOT NULL,
  `adviser` varchar(100) NOT NULL,
  `room_number` varchar(50) DEFAULT NULL,
  `school_year` varchar(20) DEFAULT NULL,
  `total_students` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sections`
--

INSERT INTO `sections` (`id`, `section_name`, `grade_level`, `adviser`, `room_number`, `school_year`, `total_students`, `created_at`, `updated_at`) VALUES
(1, 'Zuckerberg', 11, 'Maam Beverly', '204', '2025', 35, '2025-10-20 15:12:26', '2025-10-20 15:37:05'),
(2, 'Rossum', 12, 'Rafael Garcia', '204', '2025-2026', 0, '2025-10-20 15:37:19', '2026-03-22 12:59:47'),
(3, 'Ritchie', 12, 'Maam Castillio', '403', '2025-2026', 0, '2025-10-22 18:01:33', '2025-10-22 18:01:33');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `lrn` varchar(20) NOT NULL,
  `fname` varchar(50) NOT NULL,
  `lname` varchar(50) NOT NULL,
  `mname` varchar(50) DEFAULT NULL,
  `sname` varchar(50) DEFAULT NULL,
  `gender` enum('Male','Female') NOT NULL,
  `age` int(11) DEFAULT NULL,
  `bday` date DEFAULT NULL,
  `bplace` varchar(100) DEFAULT NULL,
  `addr` varchar(255) DEFAULT NULL,
  `fathersName` varchar(100) DEFAULT NULL,
  `fatherOccupation` varchar(100) DEFAULT NULL,
  `mothersName` varchar(100) DEFAULT NULL,
  `motherOccupation` varchar(100) DEFAULT NULL,
  `Grdn` varchar(100) DEFAULT NULL,
  `contactNo` varchar(20) DEFAULT NULL,
  `religion` varchar(50) DEFAULT NULL,
  `yearGrad` year(4) DEFAULT NULL,
  `lastSchoolAttanded` varchar(100) DEFAULT NULL,
  `genAve` decimal(5,2) DEFAULT NULL,
  `class` varchar(50) DEFAULT NULL,
  `grade_level` int(11) DEFAULT NULL,
  `section_id` int(11) DEFAULT NULL,
  `adviser` varchar(100) DEFAULT NULL,
  `gen_ave_1st_sem` decimal(5,2) DEFAULT NULL,
  `gen_ave_2nd_sem` decimal(5,2) DEFAULT NULL,
  `status` enum('Enrolled','Not Enrolled','Graduated') DEFAULT 'Enrolled',
  `year_graduated` year(4) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `lastschoolid` varchar(50) DEFAULT '-',
  `shsAdmission` date DEFAULT NULL,
  `peptRating` varchar(50) DEFAULT '-',
  `alsRating` varchar(50) DEFAULT '-',
  `examDate` date DEFAULT NULL,
  `others` varchar(100) DEFAULT '-',
  `communityCenter` varchar(255) DEFAULT '-'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `student_id`, `lrn`, `fname`, `lname`, `mname`, `sname`, `gender`, `age`, `bday`, `bplace`, `addr`, `fathersName`, `fatherOccupation`, `mothersName`, `motherOccupation`, `Grdn`, `contactNo`, `religion`, `yearGrad`, `lastSchoolAttanded`, `genAve`, `class`, `grade_level`, `section_id`, `adviser`, `gen_ave_1st_sem`, `gen_ave_2nd_sem`, `status`, `year_graduated`, `created_at`, `updated_at`, `lastschoolid`, `shsAdmission`, `peptRating`, `alsRating`, `examDate`, `others`, `communityCenter`) VALUES
(0, 'STU-15665456-1774094245', '15665456', '451451', '5165415', '56589', '0255189948', 'Male', 8, '2018-03-01', '41899148', '4849', '74788289', '28988', '521928', '198198', '51959', '2562526', '512989', '0000', '5258', 198.00, 'Academics', 12, 5989, NULL, NULL, NULL, 'Not Enrolled', NULL, '2026-03-21 11:57:25', '2026-03-21 11:57:25', '25565', '2026-03-06', '8825', '58998198', '2026-03-09', '5262+', '58982'),
(10, 'STU-136536130601-1760985826', '136536130601', 'Dezcartes Rey', 'Bermudez', 'Ferrer', 'na', 'Male', 21, '2004-08-08', '213', 'Blk 7 Lot 8 Carinosa St.', '123', '123', 'asd', 'asdas', 'asd', '123', '123', '0000', 'asd', 0.00, 'TVL', 12, 2, NULL, NULL, NULL, 'Enrolled', NULL, '2025-10-20 18:43:46', '2025-10-20 18:58:37', '-', NULL, '-', '-', NULL, '-', '-'),
(12, 'STU-136532140109-1761147316', '136532140109', 'Elijah Gwain', 'Mangente', 'Calicdan', 'N/A', 'Male', 18, '2007-05-28', 'Quezon City', '24B 3rd Floor Bristol Street North Fairview', 'N/A', 'N/A', 'Mary Ann C. Mangente', 'Caregiver', 'Mary Ann C. Mangente', '09393421208', 'Christian', '2023', 'Lagro High School', 94.00, 'TVL', 12, 2, NULL, NULL, NULL, 'Enrolled', NULL, '2025-10-22 15:35:16', '2026-03-22 12:47:30', '-', NULL, '-', '-', NULL, '-', '-'),
(13, 'STU-123-1771228180', '123', '123', '123', '123', '123', 'Male', 123, '8232-08-08', '123', '123', '123', '123', '123', '123', '123', '123', '123', '0000', '2', 90.00, NULL, NULL, NULL, NULL, NULL, NULL, 'Enrolled', NULL, '2026-02-16 07:49:40', '2026-02-16 07:50:14', '-', NULL, '-', '-', NULL, '-', '-');

-- --------------------------------------------------------

--
-- Table structure for table `student_grades`
--

CREATE TABLE `student_grades` (
  `id` int(11) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `section_id` int(11) NOT NULL,
  `strand` varchar(100) NOT NULL,
  `quarter` int(1) DEFAULT 1,
  `subjects_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`subjects_data`)),
  `subject_1` varchar(100) DEFAULT 'Subject 1',
  `grade_1` decimal(5,2) DEFAULT NULL,
  `subject_2` varchar(100) DEFAULT 'Subject 2',
  `grade_2` decimal(5,2) DEFAULT NULL,
  `subject_3` varchar(100) DEFAULT 'Subject 3',
  `grade_3` decimal(5,2) DEFAULT NULL,
  `subject_4` varchar(100) DEFAULT 'Subject 4',
  `grade_4` decimal(5,2) DEFAULT NULL,
  `subject_5` varchar(100) DEFAULT 'Subject 5',
  `grade_5` decimal(5,2) DEFAULT NULL,
  `subject_6` varchar(100) DEFAULT 'Subject 6',
  `grade_6` decimal(5,2) DEFAULT NULL,
  `subject_7` varchar(100) DEFAULT 'Subject 7',
  `grade_7` decimal(5,2) DEFAULT NULL,
  `subject_8` varchar(100) DEFAULT 'Subject 8',
  `grade_8` decimal(5,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_grades`
--

INSERT INTO `student_grades` (`id`, `student_id`, `section_id`, `strand`, `quarter`, `subjects_data`, `subject_1`, `grade_1`, `subject_2`, `grade_2`, `subject_3`, `grade_3`, `subject_4`, `grade_4`, `subject_5`, `grade_5`, `subject_6`, `grade_6`, `subject_7`, `grade_7`, `subject_8`, `grade_8`, `created_at`, `updated_at`) VALUES
(2, 'STU-136536130601-1760985826', 2, 'TVL', 1, '[{\"subject\":\"Philosopy\",\"grade\":93},{\"subject\":\"Entrepreneurship\",\"grade\":92},{\"subject\":\".NET\",\"grade\":96},{\"subject\":\"Filipino sa Piling Larangan\",\"grade\":90},{\"subject\":\"English\",\"grade\":97},{\"subject\":\"PR2\",\"grade\":85},{\"subject\":\"P.E\",\"grade\":90}]', 'Philosopy', 93.00, 'Entrepreneurship', 92.00, '.NET', 96.00, 'Filipino sa Piling Larangan', 90.00, 'English ', 97.00, 'PR2', 85.00, 'P.E', 90.00, 'Subject 8', 90.00, '2025-10-22 15:50:14', '2025-10-22 16:29:39');

-- --------------------------------------------------------

--
-- Table structure for table `transfer`
--

CREATE TABLE `transfer` (
  `id` int(11) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `strand` varchar(100) DEFAULT NULL,
  `grade_level` varchar(50) DEFAULT NULL,
  `section` varchar(50) DEFAULT NULL,
  `transfer_status` varchar(50) DEFAULT 'Pending',
  `transfer_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `notes` text DEFAULT NULL,
  `reason` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `transfer`
--

INSERT INTO `transfer` (`id`, `student_id`, `strand`, `grade_level`, `section`, `transfer_status`, `transfer_date`, `notes`, `reason`, `created_at`, `updated_at`) VALUES
(1, '136536130601', 'TVL', '12', 'Rossum', 'Transferred In', '2025-10-22 17:44:38', NULL, 'ad', '2025-10-22 17:44:38', '2026-02-16 07:52:17');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(20) NOT NULL,
  `userName` varchar(50) NOT NULL,
  `passsword` varchar(20) NOT NULL,
  `firstName` varchar(30) NOT NULL,
  `lastName` varchar(30) NOT NULL,
  `middleName` varchar(30) NOT NULL,
  `gender` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `userName`, `passsword`, `firstName`, `lastName`, `middleName`, `gender`) VALUES
(1, 'raf', 'teacher', 'Rafael', 'Garcia', '', 'Male'),
(2, 'eli', 'admin', 'Eli', 'Admin', '', 'Male');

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
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sections`
--
ALTER TABLE `sections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_grade_level` (`grade_level`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`),
  ADD UNIQUE KEY `lrn` (`lrn`);

--
-- Indexes for table `student_grades`
--
ALTER TABLE `student_grades`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_student_section` (`student_id`,`section_id`),
  ADD KEY `idx_subjects_data` (`subjects_data`(100));

--
-- Indexes for table `transfer`
--
ALTER TABLE `transfer`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_transfer_status` (`transfer_status`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `sections`
--
ALTER TABLE `sections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
