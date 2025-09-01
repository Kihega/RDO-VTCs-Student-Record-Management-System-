-- phpMyAdmin SQL Dump
-- version 5.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 01, 2025 at 10:21 AM
-- Server version: 10.4.11-MariaDB
-- PHP Version: 7.4.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rdovtc`
--

-- --------------------------------------------------------

--
-- Table structure for table `branches`
--

CREATE TABLE `branches` (
  `id` int(11) NOT NULL,
  `branch_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `branches`
--

INSERT INTO `branches` (`id`, `branch_name`) VALUES
(3, 'VTC-Ibwanzi'),
(2, 'VTC-Kilolo'),
(4, 'VTC-Mafinga'),
(1, 'VTC-Mdabulo');

-- --------------------------------------------------------

--
-- Table structure for table `branches_courses`
--

CREATE TABLE `branches_courses` (
  `branch_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `branches_courses`
--

INSERT INTO `branches_courses` (`branch_id`, `course_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(1, 6),
(1, 7),
(1, 8),
(1, 9),
(2, 2),
(2, 4),
(2, 9),
(2, 10),
(2, 11),
(2, 12),
(2, 13),
(2, 14),
(2, 15),
(2, 18),
(3, 9),
(3, 10),
(3, 11),
(3, 12),
(4, 9),
(4, 12),
(4, 16),
(4, 17);

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `course_code` varchar(20) NOT NULL,
  `course_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `course_code`, `course_name`) VALUES
(1, 'AHP', 'Animal Health and Production (AHP)'),
(2, 'EI', 'Electrical Installation (EI)'),
(3, 'MVM', 'Motor Vehicle Mechanics (MVM)'),
(4, 'FP', 'Food Production (FP)'),
(5, 'WMF', 'Welding and Metal Fabrication (WMF)'),
(6, 'CPPF', 'Plumbing and Pipe Fittings (CPPF)'),
(7, 'CBK', 'Beekeeping (CBK)'),
(8, 'MRI', 'Motor Rewinding and Installation (MRI)'),
(9, 'CA', 'Computer Application (CA)'),
(10, 'CJ', 'Carpentry and Joinery (CJ)'),
(11, 'MB', 'Masonry and Brick laying (MB)'),
(12, 'DSCT', 'Design, Sewing and Cloth Technology (DSCT)'),
(13, 'RE', 'Renewable Energy (RE)'),
(14, 'Wf', 'Welding and Metal Fabrication (WF)'),
(15, 'Driving', 'Driving'),
(16, 'BN', 'Basing Knitting (BN)'),
(17, 'LG', 'Leather Goods (LG)'),
(18, 'ICT', 'Information and Communication Technology (ICT)');

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

CREATE TABLE `student` (
  `id` int(11) NOT NULL,
  `First_Name` varchar(100) DEFAULT NULL,
  `Middle_Name` varchar(100) DEFAULT NULL,
  `Surname` varchar(100) DEFAULT NULL,
  `Gender` enum('Male','Female','Other') NOT NULL,
  `course` varchar(50) DEFAULT NULL,
  `Date_Of_Birth` date DEFAULT NULL,
  `Village` varchar(100) DEFAULT NULL,
  `Ward` varchar(100) DEFAULT NULL,
  `District` varchar(100) DEFAULT NULL,
  `Region` varchar(100) DEFAULT NULL,
  `education_level` varchar(100) DEFAULT NULL,
  `Student_Telephone` varchar(255) DEFAULT NULL,
  `Registration_Number` varchar(100) DEFAULT NULL,
  `Registration_Date` date DEFAULT NULL,
  `Residential_Status` enum('day','boarding') DEFAULT NULL,
  `Prem_No` varchar(100) DEFAULT NULL,
  `Std_VII_Index_No` varchar(100) DEFAULT NULL,
  `Form_IV_Index_No` varchar(100) DEFAULT NULL,
  `status` varchar(200) DEFAULT NULL,
  `Sponsor` varchar(255) DEFAULT NULL,
  `duration` varchar(200) DEFAULT NULL,
  `Branch_Name` varchar(200) DEFAULT NULL,
  `Guardian_Full_Name` varchar(255) DEFAULT NULL,
  `Guardian_Address` varchar(255) DEFAULT NULL,
  `Guardian_Telephone` varchar(255) DEFAULT NULL,
  `Occupation` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`id`, `First_Name`, `Middle_Name`, `Surname`, `Gender`, `course`, `Date_Of_Birth`, `Village`, `Ward`, `District`, `Region`, `education_level`, `Student_Telephone`, `Registration_Number`, `Registration_Date`, `Residential_Status`, `Prem_No`, `Std_VII_Index_No`, `Form_IV_Index_No`, `status`, `Sponsor`, `duration`, `Branch_Name`, `Guardian_Full_Name`, `Guardian_Address`, `Guardian_Telephone`, `Occupation`, `created_at`) VALUES
(4, 'HARUNI', 'DAUDI', 'ABEL', 'Male', 'AHP', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/AHP/2025/001', '2025-01-10', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 06:08:02'),
(5, 'IRENE', 'MELAN', 'PERAMIHO', 'Female', 'AHP', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/AHP/2025/002', '2025-01-10', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 06:09:55'),
(6, 'YUSUPH', 'HELENA', 'KIHWELO', 'Male', 'AHP', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/AHP/2025/003', '2025-01-10', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 06:13:08'),
(7, 'ABINELY', 'FRANCIS', 'TOSSY', 'Male', 'EI', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/EL/2025/001', '2025-01-15', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 06:16:18'),
(8, 'AMOS', 'SIMON', 'LUOGA', 'Male', 'EI', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/EL/2025/002', '2025-01-15', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 06:18:20'),
(9, 'ANTONY', 'KAIZER', 'MDUVIKE', 'Male', 'EI', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/EL/2025/003', '2025-01-15', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 06:21:00'),
(10, 'BONITHA', 'JUMA', 'NYANG\'IMBO', 'Female', 'EI', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/EL/2025/004', '2025-01-15', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 06:23:45'),
(11, 'DANIEL', 'EMMANUEL', 'MWALUKASA', 'Male', 'EI', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/EL/2025/005', '2025-01-15', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 06:26:41'),
(12, 'EMMANUEL', 'RICHARD', 'KASIGALA', 'Male', 'EI', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/EL/2025/006', '2025-01-15', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 06:33:06'),
(13, 'FESTO', 'RAPHAEL', 'MWASHIGALA', 'Male', 'EI', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/EL/2025/007', '2025-01-15', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 06:39:30'),
(14, 'GILIFORD', '', 'MFILINGE', 'Male', 'EI', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/EL/2025/008', '2025-01-15', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 06:45:28'),
(15, 'GROLIA', 'METHOD', 'MAKOMBE', 'Female', 'EI', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/EL/2025/009', '2025-01-15', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 06:51:35'),
(16, 'IBRAHIM', 'MICHUSI', 'NGIGWA', 'Male', 'EI', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/EL/2025/010', '2025-01-15', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 06:53:20'),
(17, 'JACOB', 'MAULID', 'KALINGA', 'Male', 'EI', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/EL/2025/011', '2025-01-15', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 06:55:00'),
(18, 'JANETH', 'FREDY', 'KIKALAO', 'Female', 'EI', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/EL/2025/012', '2025-01-15', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 06:56:26'),
(19, 'JOHN', 'FURAHA', 'LYELU', 'Male', 'EI', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/EL/2025/013', '2025-01-15', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 06:57:49'),
(20, 'KALOS', 'JASTIN', 'MLOMO', 'Female', 'EI', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/EL/2025/014', '2025-01-15', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 06:58:49'),
(21, 'MARENZIANA', 'RENATUS', 'MLWILO', 'Female', 'EI', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/EL/2025/015', '2025-01-15', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 07:00:16'),
(22, 'NEHEMIA', 'NIKORAUS', 'MWICHE', 'Male', 'EI', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/EL/2025/016', '2025-01-15', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 07:02:08'),
(23, 'NICOLAO', 'STEPHANO', 'KIPAMBE', 'Male', 'EI', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/EL/2025/017', '2025-01-15', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 07:03:18'),
(24, 'RACHEL', 'FRANCIS', 'KYANDO', 'Female', 'EI', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/EL/2025/018', '2025-01-15', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 07:04:38'),
(25, 'RAJA', 'CHESCO', 'LUBIDA', 'Male', 'EI', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/EL/2025/019', '2025-01-15', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 07:05:52'),
(26, 'STEPHANO', 'TIMOTI', 'KINYELE', 'Male', 'EI', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/EL/2025/020', '2025-01-15', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 07:07:54'),
(27, 'JASMIN', 'OFEDY', 'NYUNZA', 'Female', 'FP', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/FP/2025/001', '2025-01-20', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 07:09:26'),
(28, 'JOHARI', 'SIFA', 'SANGA', 'Female', 'FP', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/FP/2025/002', '2025-01-20', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 07:11:45'),
(29, 'MAGRETH', 'BOSCO', 'VATING\'A', 'Female', 'FP', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/FP/2025/003', '2025-01-20', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 07:12:59'),
(30, 'VICTORIA', 'DANIEL', 'MADENGE', 'Female', 'FP', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/FP/2025/004', '2025-01-20', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 07:14:51'),
(31, 'YUDITHA', 'KARETI', 'KILOSA', 'Female', 'FP', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/AHP/2025/005', '2025-01-20', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 07:16:32'),
(32, 'NOOSUPAT', '', 'MEITAYA', 'Female', 'FP', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/FP/2025/006', '2025-03-20', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 07:18:22'),
(33, 'EMMANUEL', 'KOIKOI', 'PYANDO', 'Male', 'FP', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/FP/2025/007', '2025-01-20', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 07:19:43'),
(34, 'ALLY', 'SEMBOGA', 'MKUNGU', 'Male', 'MVM', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/MVM/2025/001', '2025-01-25', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 07:21:41'),
(35, 'HANZIROB', 'RASHID', 'MPONZI', 'Male', 'MVM', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/MVM/2025/002', '2025-01-25', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 07:23:58'),
(37, 'NASHONI', 'GALUS', 'MWAGALA', 'Male', 'MVM', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/MVM/2025/003', '2025-01-25', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 07:39:06'),
(38, 'RASHID', 'ANDREA', 'WITIKE', 'Male', 'MVM', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/MVM/2025/004', '2025-01-25', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 07:40:14'),
(39, 'SAID', 'JUMA', 'MKWEPU', 'Male', 'MVM', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/MVM/2025/005', '2025-01-25', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 07:41:41'),
(40, 'SAMSON', 'ALDO', 'UPETE', 'Male', 'MVM', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/MVM/2025/006', '2025-01-25', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 07:42:50'),
(41, 'SHEMLACK', 'KITWANA', 'MSOKILE', 'Male', 'MVM', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/MVM/2025/007', '2025-01-25', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 07:44:15'),
(42, 'ABILI', 'ALUMELUS', 'CHALAMILA', 'Male', 'CPPF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/PPF/2025/001', '2025-01-25', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 07:49:21'),
(43, 'ALEUTERY', 'GOLDI', 'NGIMBA', 'Male', 'CPPF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/PPF/2025/002', '2025-01-25', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 07:51:30'),
(44, 'ALEX', 'WILLIAM', 'PONEKA', 'Male', 'CPPF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/PPF/2025/003', '2025-01-25', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 07:53:00'),
(45, 'ANNA', 'JACKOSN', 'CHILAMBA', 'Female', 'CPPF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/PPF/2025/004', '2025-01-25', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 07:55:36'),
(46, 'GOZBERTH', 'EMMANUEL', 'MAKONGO', 'Male', 'CPPF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/PPF/2025/005', '2025-01-25', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 07:57:12'),
(47, 'MICHAEL', 'BARAKA', 'KALINGA', 'Male', 'CPPF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/PPF/2025/006', '2025-01-25', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 07:58:46'),
(48, 'PIUS', 'ANDREW', 'LEBA', 'Male', 'CPPF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/PPF/2025/007', '2025-01-25', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 07:59:57'),
(49, 'THOMASO', 'MAJUTO', 'SANGA', 'Male', 'CPPF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/PPF/2025/008', '2025-01-25', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 08:01:49'),
(50, 'LUCY', 'ABGAST', 'MGENI', 'Female', 'CPPF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/PPF/2025/009', '2025-01-25', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 08:02:58'),
(51, 'ADRIAN', 'PASKALI', 'MYINGA', 'Male', 'WMF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/WF/2025/001', '2025-01-25', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 08:07:46'),
(52, 'ALPHA', 'GASPAL', 'KALINGA', 'Male', 'WMF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/WF/2025/002', '2025-01-25', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 08:11:07'),
(53, 'AMAN', 'AMOSS', 'ALEXANDA', 'Male', 'WMF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/WF/2025/003', '2025-01-25', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 08:15:51'),
(54, 'ELIA', 'EZEKIA', 'NYAGANILWA', 'Male', 'WMF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/WF/2025/004', '2025-01-25', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 08:17:13'),
(55, 'EVARIST', 'NESTUS', 'KAHULO', 'Male', 'WMF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/WF/2025/005', '2025-01-25', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 08:18:32'),
(56, 'GIMSON', 'BARAKA', 'LUVINGA', 'Male', 'WMF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/WF/2025/006', '2025-01-25', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 08:21:43'),
(57, 'HARUNI', 'GAUDENCE', 'MTUNG\'E', 'Male', 'WMF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/WF/2025/007', '2025-01-25', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 08:23:29'),
(58, 'JAMES', 'ENOCK', 'LONGO', 'Male', 'WMF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/WF/2025/008', '2025-01-25', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 08:25:06'),
(59, 'JOSEPH', 'OFEDY', 'NYUNZA', 'Male', 'WMF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/WF/2025/009', '2025-01-25', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 08:26:28'),
(60, 'MSIFUNI', 'NICKOLAUS', 'MLIWA', 'Male', 'WMF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/WF/2025/010', '2025-01-25', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 08:40:04'),
(61, 'SHEDREACK', 'ZAKARIA', 'CHISINA', 'Male', 'WMF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/WF/2025/011', '2025-01-25', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 08:44:39'),
(62, 'JOHNSON', 'CAILO', 'KIKOTI', 'Male', 'WMF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/WF/2025/012', '2025-01-25', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 08:45:54'),
(63, 'ELIAS', 'MASANJA', 'MABULA', 'Male', 'WMF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/WF/2025/013', '2025-01-25', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-28 08:46:53'),
(66, 'KITUMI', '', 'KAPOLONDO', 'Male', 'AHP', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/AHP/2024/001', '2024-01-05', '', '', '', '', 'Long Course', '$OSP', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 05:10:01'),
(67, 'RATIPHA', '', 'NYONGOLE', 'Female', 'AHP', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/AHP/2024/002', '2024-01-05', '', '', '', '', 'Long Course', '$OSP', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 05:11:35'),
(68, 'FEDRICK', '', 'LITA', 'Male', 'EI', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/EL/2024/001', '2024-01-05', '', '', '', '', 'Long Course', '$PRIVATE', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 05:12:48'),
(69, 'STEVEN', '', 'DOMBA', 'Male', 'EI', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/EL/2024/002', '2024-01-10', '', '', '', '', 'Long Course', '$PRIVATE', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 05:14:21'),
(70, 'SHABAN', 'SALIM', 'KIHIYO', 'Male', 'EI', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/EL/2024/003', '2024-01-10', '', '', '', '', 'Long Course', '$PRIVATE', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 05:15:58'),
(71, 'GEOFREY', 'ZUBERI', 'NJOBELO', 'Male', 'EI', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/EL/2024/004', '2024-01-10', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 05:17:15'),
(72, 'GELADI', '', 'MYINGA', 'Male', 'EI', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/EL/2024/005', '2024-01-10', '', '', '', '', 'Long Course', '$PRIVATE', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 05:18:46'),
(73, 'ATANASY', '', 'MBIGI', 'Male', 'EI', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/EL/2024/006', '2024-01-10', '', '', '', '', 'Long Course', '$PRIVATE', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 05:28:24'),
(74, 'JOHN', 'GABRIEL', 'ISAYA', 'Male', 'EI', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/EL/2024/007', '2024-01-10', '', '', '', '', 'Long Course', '$PRIVATE', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 05:31:01'),
(75, 'JOHN', 'JUMA', 'CHONYA', 'Male', 'EI', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/EL/2024/008', '2024-01-10', '', '', '', '', 'Long Course', '$OSP', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 05:32:46'),
(76, 'CHRISTIAN', 'ALEX', 'MPONZI', 'Male', 'EI', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/EL/2024/009', '2024-01-10', '', '', '', '', 'Long Course', '$PRIVATE', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 05:35:59'),
(77, 'ZAIDA', 'NICHOLOUS', 'KISONGA', 'Female', 'FP', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/FP/2024/001', '2024-01-10', '', '', '', '', 'Long Course', '$OSP', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 05:40:35'),
(78, 'NAIMA', 'ADRIAN', 'LUTEGO', 'Female', 'FP', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/FP/2024/002', '2024-01-12', '', '', '', '', 'Long Course', '$PRIVATE', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 05:42:39'),
(79, 'YASINTWA', '', 'NGIGWA', 'Female', 'FP', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/FP/2024/003', '2024-01-18', '', '', '', '', 'Long Course', '$OSP', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 05:44:08'),
(80, 'BARACKA', 'HAKIDA', 'MBETA', 'Male', 'FP', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/FP/2024/004', '2024-01-16', '', '', '', '', 'Long Course', '$OSP', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 05:45:47'),
(81, 'TUYES', '', 'NDOINYO', 'Female', 'FP', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/FP/2024/005', '2024-01-18', '', '', '', '', 'Long Course', '$OSP', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 05:50:16'),
(82, 'SPORAH', '', 'MGENI', 'Female', 'AHP', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/AHP/2023/001', '2023-01-11', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 06:08:10'),
(83, 'MAGRETH', '', 'LYUVALE', 'Female', 'AHP', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/AHP/2023/002', '2023-01-18', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 06:11:11'),
(84, 'HAMIDU', '', 'KALOLOMA', 'Male', 'AHP', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/AHP/2023/003', '2023-01-19', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 06:14:47'),
(85, 'AMOSI', '', 'GODIWE', 'Male', 'EI', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/EL/2023/001', '2023-01-24', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 06:15:52'),
(86, 'JOHNSON', 'JOHN', 'MWAKATULA', 'Male', 'EI', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/EL/2023/002', '2023-01-09', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 06:17:02'),
(87, 'NOVATH', 'RENALD', 'MASSAWE', 'Male', 'EI', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/EL/2023/003', '2023-01-10', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 06:18:15'),
(88, 'HARUNI', '', 'KIHWELO', 'Male', 'EI', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/EL/2023/004', '2023-01-13', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 06:19:18'),
(89, 'NEHEMIA', '', 'KALINGA', 'Male', 'EI', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/EL/2023/005', '2023-01-06', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 06:20:45'),
(90, 'MASCO', 'ELENESTO', 'CHELESI', 'Male', 'EI', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/EL/2023/006', '2023-01-08', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 06:22:24'),
(91, 'FRANKO', '', 'MGUNDA', 'Male', 'EI', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/EL/2023/007', '2023-01-09', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 06:23:42'),
(92, 'LUCY', '', 'LALIKA', 'Female', 'EI', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/EL/2023/008', '2023-01-18', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 06:24:54'),
(93, 'CHRISTOPHER', 'BARTON', 'KIBONA', 'Male', 'EI', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/EL/2023/009', '2023-01-04', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 06:40:55'),
(94, 'EZRA', '', 'LUSUNGU', 'Male', 'MVM', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/MVM/2023/001', '2023-01-18', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 06:42:36'),
(95, 'DEUSI', '', 'LUSUNGU', 'Male', 'MVM', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/MVM/2023/002', '2023-01-10', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 06:43:53'),
(96, 'FREDY', 'PATRICK', 'NDENGA', 'Male', 'MVM', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/MVM/2023/003', '2023-01-16', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 06:46:00'),
(97, 'JOCTAN', '', 'SANGA', 'Male', 'MVM', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/MVM/2023/004', '2023-01-11', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 06:47:22'),
(98, 'OWEN ', '', 'NYAVANGA', 'Male', 'MVM', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/MVM/2023/005', '2023-01-17', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 06:48:35'),
(99, 'KOILEKENI', '', 'NAMODU', 'Male', 'MVM', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/MVM/2023/006', '2023-01-16', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 06:52:38'),
(100, 'SIXTON', '', 'MDEDE', 'Male', 'MVM', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/MVM/2023/007', '2023-01-20', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 06:53:45'),
(101, 'BISLAHI', '', 'LOVA', 'Male', 'MVM', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/MVM/2023/008', '2023-02-17', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 06:55:51'),
(102, 'TEKRA', '', 'SIMFUKWE', 'Female', 'CPPF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/PPF/2023/001', '2023-03-07', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 07:03:15'),
(103, 'GRADNESS', '', 'BANGI', 'Female', 'CPPF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/PPF/2023/002', '2023-01-20', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 07:06:48'),
(104, 'JIMSON', '', 'MPONZI', 'Male', 'CPPF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/PPF/2023/003', '2023-01-23', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 07:09:52'),
(105, 'SIMIONI', '', 'MAKOO', 'Male', 'CPPF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/PPF/2023/004', '2023-01-15', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 07:13:06'),
(106, 'ALICIA', '', 'LINUS', 'Female', 'CPPF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/PPF/2023/005', '2023-04-08', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 07:14:46'),
(107, 'CHARLES', '', 'KAVENUKE', 'Male', 'WMF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/WF/2023/001', '2023-01-19', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 07:16:48'),
(108, 'GIVEN', '', 'MTISI', 'Male', 'WMF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/WF/2023/002', '2023-01-12', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 07:19:11'),
(109, 'ELYUDI', '', 'NG\'INGO', 'Male', 'WMF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/WF/2023/003', '2023-01-11', '', '', '', '', 'Long Course', '$', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 07:20:58'),
(110, 'EVODIA', 'BARAKA', 'NGAYA', 'Female', 'FP', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/FP/2024/007', '2024-01-08', '', '', '', '', 'Long Course', '$OSP', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 07:31:09'),
(111, 'YUNISIA', '', 'TOSSY', 'Female', 'FP', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/FP/2024/008', '2024-01-12', '', '', '', '', 'Long Course', '$OSP', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 07:33:22'),
(112, 'EMMANUEL', 'KOIKAI', 'PYANDO', 'Male', 'FP', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/FP/2024/009', '2024-01-18', '', '', '', '', 'Long Course', '$OSP', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 07:36:05'),
(113, 'SENEYA', 'YOHANA', 'TOMBOY', 'Female', 'FP', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/FP/2024/010', '2024-03-13', '', '', '', '', 'Long Course', '$OSP', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 07:39:23'),
(114, 'JAMES', 'OKWAR', 'TERTA', 'Male', 'FP', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/FP/2024/011', '2024-01-18', '', '', '', '', 'Long Course', '$OSP', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 07:46:11'),
(115, 'RESIATU', 'THOMAS', 'KARETO', 'Female', 'FP', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/FP/2024/012', '2024-01-10', '', '', '', '', 'Long Course', '$OSP', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 08:01:44'),
(116, 'REHEMA', '', 'KILIWA', 'Female', 'FP', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/FP/2024/013', '2024-01-17', '', '', '', '', 'Long Course', '$OSP', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 08:04:50'),
(117, 'DAUDI', '', 'CHIWUYA', 'Male', 'MVM', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/MVM/2024/002', '2024-02-01', '', '', '', '', 'Long Course', '$PRIVATE', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 08:10:25'),
(118, 'JAMES', '', 'DEULE', 'Male', 'MVM', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/MVM/2024/003', '2024-01-15', '', '', '', '', 'Long Course', '$PRIVATE', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 08:15:40'),
(119, 'NOEL', 'HASSAN', 'KALINGA', 'Male', 'MVM', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/MVM/2024/011', '2024-01-12', '', '', '', '', 'Long Course', '$OSP', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 08:21:01'),
(120, 'LAMOTH', 'EVASRISTO', 'KANYIKA', 'Male', 'MVM', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/MVM/2024/012', '2024-02-21', '', '', '', '', 'Long Course', '$OSP', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 08:27:07'),
(121, 'OWEN', '', 'AZIZI', 'Male', 'MVM', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/MVM/2024/013', '2024-01-18', '', '', '', '', 'Long Course', '$OSP', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 08:29:30'),
(122, 'BASIL', '', 'MDEMU', 'Male', 'MVM', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/MVM/2024/014', '2024-01-17', '', '', '', '', 'Long Course', '$OSP', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 08:35:38'),
(123, 'AMOS', 'FABIAN', 'NGUBI', 'Male', 'CPPF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/PPF/2024/001', '2024-01-17', '', '', '', '', 'Long Course', '$PRIVATE', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 08:40:00'),
(124, 'JOSEPH', '', 'SANGA', 'Male', 'CPPF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/PPF/2024/002', '2024-01-20', '', '', '', '', 'Long Course', '$PRIVATE', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 08:43:41'),
(125, 'MODESTA', '', 'MBUGANO', 'Female', 'CPPF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/PPF/2024/003', '2024-01-09', '', '', '', '', 'Long Course', '$OSP', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 08:45:38'),
(126, 'RITTA', 'PATRICK', 'MKALAWA', 'Female', 'CPPF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/PPF/2024/004', '2024-01-25', '', '', '', '', 'Long Course', '$PRIVATE', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 09:13:02'),
(127, 'ELISHA', 'GOFREY', 'MWAMLIMA', 'Male', 'CPPF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/PPF/2024/005', '2024-04-10', '', '', '', '', 'Long Course', '$PRIVATE', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 09:16:29'),
(128, 'DICKSON', 'NORBETH', 'LUOGA', 'Male', 'CPPF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/PPF/2024/006', '2024-01-24', '', '', '', '', 'Long Course', '$OSP', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 09:25:59'),
(129, 'ZAKARIA', 'MLIMKA', 'MAFUMBI', 'Male', 'CPPF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/PPF/2024/007', '2024-06-05', '', '', '', '', 'Long Course', '$OSP', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 09:30:24'),
(132, 'SALOME', 'PAULO', 'MPILI', 'Male', 'CPPF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/PPF/2024/010', '2024-01-15', '', '', '', '', 'Long Course', '$OSP', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 09:47:20'),
(133, 'MAGRETH', '', 'THOMAS', 'Female', 'CPPF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/PPF/2024/011', '2024-01-17', '', '', '', '', 'Long Course', '$OSP', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 09:48:56'),
(134, 'ESTOMI', 'WAZIRI', 'MDEMU', 'Male', 'WMF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/WF/2024/002', '2024-01-26', '', '', '', '', 'Long Course', '$OSP', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 09:50:16'),
(135, 'LILIAN', 'ADOLF', 'KIMBINDU', 'Female', 'CPPF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/PPF/2024/008', '2024-01-09', '', '', '', '', 'Long Course', '$OSP', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 09:55:18'),
(136, 'FARIJI', '', 'MLEMBE', 'Female', 'CPPF', '0000-00-00', '', '', '', '', '', '', 'RDO/MD/PPF/2024/009', '2024-01-16', '', '', '', '', 'Long Course', '$OSP', '', 'VTC-Mdabulo', '', '', '', '', '2025-08-29 09:56:31');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `role` varchar(50) NOT NULL,
  `Branch_Name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `role`, `Branch_Name`, `phone`, `password`, `created_at`) VALUES
(12, 'kihega2025@gmail.com', 'Admin', '', '+255732378671', '$2y$10$BzQhH7V84X.gBapLrDoTkuwUmwsqX3E/l.eCcD9fw2jesA.5TAySm', '2025-08-19 10:16:54'),
(13, 'babuu@gmail.com', 'Executive director', '', '+255732378671', '$2y$10$1/TDhTpYaaPlQ6SulsCfwO752aMMiUmbGzuHRyrrYawB9khWaSZx2', '2025-08-19 11:04:45'),
(15, 'jogit@gmail.com', 'VET Coordinator', '', '+255747689977', '$2y$10$3jZW1lR8HNJtoGS8rm3rx.qRsnpSCQ8oeiWaVrY6l2WkG84eTpUH2', '2025-08-19 11:06:23'),
(16, 'christopherisack64@gmail.com', 'Principal/TC', 'VTC-Mdabulo', '+255747689977', '$2y$10$yIimvJ/FgiKnB5X5xd6kUO2J.7DzfpCHkDotsn3bBjEWyK9AlGHc2', '2025-08-19 11:26:13'),
(17, 'kilonzompemba@gmail.com', 'Principal/TC', 'VTC-Ibwanzi', '+255747689977', '$2y$10$97UDeUcq/sbtkG/D16fwgeW8Sa6y2X4ctOId4Yw/HXeGUTiq/02N2', '2025-08-19 11:26:44'),
(19, 'kibwengo@gmail.com', 'Principal/TC', 'VTC-Kilolo', '+255747689977', '$2y$10$BmsDf5Hpcc08bvEFTuJ4ce2AlcoGKJlQ7ZiZpcKP/1MB5F3e3uLrC', '2025-08-19 11:28:19'),
(20, 'kabanzamaisa@gmail.com', 'Admin', '', '+255747689977', '$2y$10$KDH6sDZCfkdkxqnYBgpQ..yWU2pBH4IVCiG/FYefpg7jLROhbVIHq', '2025-08-20 11:55:45');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `branches`
--
ALTER TABLE `branches`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `branch_name` (`branch_name`);

--
-- Indexes for table `branches_courses`
--
ALTER TABLE `branches_courses`
  ADD PRIMARY KEY (`branch_id`,`course_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `course_code` (`course_code`);

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `branches`
--
ALTER TABLE `branches`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `student`
--
ALTER TABLE `student`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=137;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `branches_courses`
--
ALTER TABLE `branches_courses`
  ADD CONSTRAINT `branches_courses_ibfk_1` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `branches_courses_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
