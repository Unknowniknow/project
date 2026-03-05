-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 19, 2025 at 05:37 PM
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
-- Database: `school_fee_management`
--

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `course_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `course_name`) VALUES
(23, 'BS Accountancy'),
(24, 'BS Architecture'),
(25, 'BS Business Administration'),
(26, 'BS Civil Engineering'),
(27, 'BS Computer Science'),
(28, 'BS Education'),
(29, 'BS Electrical Engineering'),
(30, 'BS Information Technology'),
(31, 'BS Mechanical Engineering'),
(32, 'BS Nursing'),
(33, 'BS Psychology'),
(34, 'BS Tourism');

-- --------------------------------------------------------

--
-- Table structure for table `fees`
--

CREATE TABLE `fees` (
  `id` int(11) NOT NULL,
  `fee_name` varchar(100) DEFAULT NULL,
  `course` varchar(100) DEFAULT NULL,
  `year_level` varchar(20) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `balance` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fees`
--

INSERT INTO `fees` (`id`, `fee_name`, `course`, `year_level`, `amount`, `created_at`, `balance`) VALUES
(20, 'Miscellaneous', 'BS Information Technology', '1st Year', 5000.00, '2025-05-19 13:32:54', 0.00),
(21, 'Miscellaneous', 'BS Information Technology', '2nd Year', 5000.00, '2025-05-19 13:33:06', 0.00),
(22, 'Miscellaneous', 'BS Information Technology', '3rd Year', 5000.00, '2025-05-19 13:33:16', 0.00),
(23, 'Miscellaneous', 'BS Information Technology', '4th Year', 5000.00, '2025-05-19 13:33:26', 0.00),
(24, 'Books', 'BS Information Technology', '1st Year', 500.00, '2025-05-19 13:33:38', 0.00),
(25, 'Books', 'BS Information Technology', '2nd Year', 500.00, '2025-05-19 13:33:46', 0.00),
(26, 'Books', 'BS Information Technology', '3rd Year', 500.00, '2025-05-19 13:33:57', 0.00),
(27, 'Books', 'BS Information Technology', '4th Year', 500.00, '2025-05-19 13:34:07', 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `student_id` varchar(20) NOT NULL,
  `amount_paid` decimal(10,2) NOT NULL,
  `payment_method` varchar(20) NOT NULL,
  `payment_for` varchar(100) NOT NULL,
  `reference_no` varchar(50) DEFAULT NULL,
  `date_paid` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `fee_id` int(11) DEFAULT NULL,
  `semester` varchar(20) NOT NULL DEFAULT '1st Semester'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `student_id`, `amount_paid`, `payment_method`, `payment_for`, `reference_no`, `date_paid`, `created_at`, `fee_id`, `semester`) VALUES
(263, '00001', 2000.00, 'Cash', 'Miscellaneous', 'CASH-682B40CE17744', '2025-05-19 14:31:42', '2025-05-19 14:31:42', NULL, '2nd Semester'),
(264, '00002', 2000.00, 'Cash', 'Miscellaneous', 'CASH-682B40D87A473', '2025-05-19 14:31:52', '2025-05-19 14:31:52', NULL, '2nd Semester'),
(265, '00003', 2000.00, 'GCash', 'Miscellaneous', 'GC23456789123', '2025-05-19 14:33:35', '2025-05-19 14:33:35', NULL, '2nd Semester'),
(266, '00004', 2000.00, 'Cash', 'Miscellaneous', 'CASH-682B41504DADB', '2025-05-19 14:33:52', '2025-05-19 14:33:52', NULL, '2nd Semester'),
(267, '00005', 2000.00, 'Cash', 'Miscellaneous', 'CASH-682B415948B8D', '2025-05-19 14:34:01', '2025-05-19 14:34:01', NULL, '2nd Semester'),
(268, '00006', 2000.00, 'Maya', 'Miscellaneous', 'MPY1234567890', '2025-05-19 14:34:21', '2025-05-19 14:34:21', NULL, '2nd Semester'),
(269, '00007', 2000.00, 'Cash', 'Miscellaneous', 'CASH-682B417BA63C3', '2025-05-19 14:34:35', '2025-05-19 14:34:35', NULL, '2nd Semester'),
(270, '00008', 2000.00, 'Cash', 'Miscellaneous', 'CASH-682B4191AE54C', '2025-05-19 14:34:57', '2025-05-19 14:34:57', NULL, '1st Semester'),
(271, '00009', 2000.00, 'Hello Money', 'Miscellaneous', 'HMBP2024051001', '2025-05-19 14:35:36', '2025-05-19 14:35:36', NULL, '2nd Semester'),
(272, '00010', 2000.00, 'Cash', 'Miscellaneous', 'CASH-682B41C941B84', '2025-05-19 14:35:53', '2025-05-19 14:35:53', NULL, '2nd Semester'),
(273, '00011', 2000.00, 'Cash', 'Miscellaneous', 'CASH-682B41EB2215B', '2025-05-19 14:36:27', '2025-05-19 14:36:27', NULL, '2nd Semester'),
(279, '00013', 2000.00, 'Cash', 'Miscellaneous', 'CASH-682B433149493', '2025-05-19 14:41:53', '2025-05-19 14:41:53', NULL, '2nd Semester'),
(280, '00014', 2000.00, 'GCash', 'Miscellaneous', 'GC76543210456', '2025-05-19 14:42:10', '2025-05-19 14:42:10', NULL, '2nd Semester'),
(281, '00041', 2000.00, 'Cash', 'Miscellaneous', 'CASH-682B444BF2CC6', '2025-05-19 14:46:35', '2025-05-19 14:46:35', NULL, '2nd Semester'),
(282, '00015', 2000.00, 'Cash', 'Miscellaneous', 'CASH-682B44A396A7F', '2025-05-19 14:48:03', '2025-05-19 14:48:03', NULL, '2nd Semester'),
(283, '00016', 2000.00, 'Cash', 'Miscellaneous', 'CASH-682B44D9C7CBB', '2025-05-19 14:48:57', '2025-05-19 14:48:57', NULL, '2nd Semester'),
(284, '00017', 2000.00, 'Cash', 'Miscellaneous', 'CASH-682B44E9C02F7', '2025-05-19 14:49:13', '2025-05-19 14:49:13', NULL, '2nd Semester'),
(285, '00018', 2000.00, 'Maya', 'Miscellaneous', 'MAYA024051901', '2025-05-19 14:49:54', '2025-05-19 14:49:54', NULL, '2nd Semester'),
(286, '00019', 2000.00, 'Cash', 'Miscellaneous', 'CASH-682B4524D3594', '2025-05-19 14:50:12', '2025-05-19 14:50:12', NULL, '2nd Semester'),
(287, '00020', 2000.00, 'Hello Money', 'Miscellaneous', 'HMBP876543210', '2025-05-19 14:50:57', '2025-05-19 14:50:57', NULL, '2nd Semester'),
(288, '00021', 2000.00, 'Cash', 'Miscellaneous', 'CASH-682B4583B3456', '2025-05-19 14:51:47', '2025-05-19 14:51:47', NULL, '2nd Semester'),
(289, '00022', 2000.00, 'Cash', 'Miscellaneous', 'CASH-682B4591432B1', '2025-05-19 14:52:01', '2025-05-19 14:52:01', NULL, '2nd Semester'),
(290, '00023', 2000.00, 'GCash', 'Miscellaneous', 'GC12345678901', '2025-05-19 14:52:43', '2025-05-19 14:52:43', NULL, '2nd Semester'),
(291, '00024', 2000.00, 'Cash', 'Miscellaneous', 'CASH-682B45C9459C9', '2025-05-19 14:52:57', '2025-05-19 14:52:57', NULL, '2nd Semester'),
(292, '00025', 2000.00, 'Cash', 'Miscellaneous', 'CASH-682B45D384193', '2025-05-19 14:53:07', '2025-05-19 14:53:07', NULL, '2nd Semester'),
(293, '00026', 2000.00, 'Maya', 'Miscellaneous', 'MAYA0987654321', '2025-05-19 14:53:30', '2025-05-19 14:53:30', NULL, '2nd Semester'),
(294, '00027', 2000.00, 'Cash', 'Miscellaneous', 'CASH-682B45FB7D7D4', '2025-05-19 14:53:47', '2025-05-19 14:53:47', NULL, '2nd Semester'),
(295, '00028', 2000.00, 'Cash', 'Miscellaneous', 'CASH-682B46066C5FD', '2025-05-19 14:53:58', '2025-05-19 14:53:58', NULL, '2nd Semester'),
(296, '00029', 2000.00, 'Hello Money', 'Miscellaneous', 'HMBPO20240519', '2025-05-19 14:54:41', '2025-05-19 14:54:41', NULL, '2nd Semester'),
(297, '00030', 2000.00, 'Cash', 'Miscellaneous', 'CASH-682B463F2DB8F', '2025-05-19 14:54:55', '2025-05-19 14:54:55', NULL, '2nd Semester'),
(298, '00031', 2000.00, 'Cash', 'Miscellaneous', 'CASH-682B46513039F', '2025-05-19 14:55:13', '2025-05-19 14:55:13', NULL, '2nd Semester'),
(299, '00032', 2000.00, 'GCash', 'Miscellaneous', 'GC024051700012', '2025-05-19 14:55:42', '2025-05-19 14:55:42', NULL, '2nd Semester'),
(300, '00033', 2000.00, 'Cash', 'Miscellaneous', 'CASH-682B468619F45', '2025-05-19 14:56:06', '2025-05-19 14:56:06', NULL, '2nd Semester'),
(301, '00034', 2000.00, 'Maya', 'Miscellaneous', 'MAYA204050012', '2025-05-19 14:56:56', '2025-05-19 14:56:56', NULL, '2nd Semester'),
(302, '00035', 2000.00, 'Cash', 'Miscellaneous', 'CASH-682B46C5DC458', '2025-05-19 14:57:09', '2025-05-19 14:57:09', NULL, '2nd Semester'),
(303, '00036', 2000.00, 'Hello Money', 'Miscellaneous', 'HMBP234567890', '2025-05-19 14:57:34', '2025-05-19 14:57:34', NULL, '2nd Semester'),
(304, '00037', 2000.00, 'Cash', 'Miscellaneous', 'CASH-682B46E9AF5A7', '2025-05-19 14:57:45', '2025-05-19 14:57:45', NULL, '2nd Semester'),
(305, '00038', 2000.00, 'Cash', 'Miscellaneous', 'CASH-682B46F296B25', '2025-05-19 14:57:54', '2025-05-19 14:57:54', NULL, '2nd Semester'),
(306, '00039', 2000.00, 'Cash', 'Miscellaneous', 'CASH-682B46FBA11DF', '2025-05-19 14:58:03', '2025-05-19 14:58:03', NULL, '2nd Semester'),
(307, '00040', 2000.00, 'Cash', 'Miscellaneous', 'CASH-682B470422644', '2025-05-19 14:58:12', '2025-05-19 14:58:12', NULL, '2nd Semester'),
(308, '00001', 200.00, 'Cash', 'Books', 'CASH-682B48786BD5B', '2025-05-19 15:04:24', '2025-05-19 15:04:24', NULL, '2nd Semester'),
(309, '00002', 200.00, 'GCash', 'Books', 'GC456789124', '2025-05-19 15:05:53', '2025-05-19 15:05:53', NULL, '2nd Semester'),
(310, '00003', 200.00, 'Cash', 'Books', 'CASH-682B48E5527B6', '2025-05-19 15:06:13', '2025-05-19 15:06:13', NULL, '2nd Semester'),
(311, '00004', 200.00, 'Maya', 'Books', 'MPY1234567899', '2025-05-19 15:06:38', '2025-05-19 15:06:38', NULL, '2nd Semester'),
(312, '00005', 200.00, 'Cash', 'Books', 'CASH-682B490A62400', '2025-05-19 15:06:50', '2025-05-19 15:06:50', NULL, '2nd Semester'),
(313, '00006', 200.00, 'Hello Money', 'Books', 'HMBP024051002', '2025-05-19 15:07:18', '2025-05-19 15:07:18', NULL, '2nd Semester'),
(314, '00007', 200.00, 'Cash', 'Books', 'CASH-682B4933B1AF5', '2025-05-19 15:07:31', '2025-05-19 15:07:31', NULL, '2nd Semester'),
(315, '00008', 200.00, 'Cash', 'Books', 'CASH-682B493FB15C4', '2025-05-19 15:07:43', '2025-05-19 15:07:43', NULL, '2nd Semester'),
(316, '00009', 200.00, 'Cash', 'Books', 'CASH-682B49493BB56', '2025-05-19 15:07:53', '2025-05-19 15:07:53', NULL, '2nd Semester'),
(317, '00010', 200.00, 'Cash', 'Books', 'CASH-682B49598FBB7', '2025-05-19 15:08:09', '2025-05-19 15:08:09', NULL, '2nd Semester'),
(318, '00011', 200.00, 'Cash', 'Books', 'CASH-682B496726F37', '2025-05-19 15:08:23', '2025-05-19 15:08:23', NULL, '2nd Semester'),
(319, '00041', 200.00, 'Cash', 'Books', 'CASH-682B499914360', '2025-05-19 15:09:13', '2025-05-19 15:09:13', NULL, '2nd Semester'),
(320, '00013', 200.00, 'GCash', 'Books', 'GC76543210455', '2025-05-19 15:09:52', '2025-05-19 15:09:52', NULL, '2nd Semester'),
(321, '00014', 200.00, 'Cash', 'Books', 'CASH-682B49CE722A7', '2025-05-19 15:10:06', '2025-05-19 15:10:06', NULL, '2nd Semester'),
(322, '00015', 200.00, 'Cash', 'Books', 'CASH-682B49D549DA2', '2025-05-19 15:10:13', '2025-05-19 15:10:13', NULL, '2nd Semester'),
(324, '00016', 200.00, 'Maya', 'Books', 'MAYA024051911', '2025-05-19 15:13:10', '2025-05-19 15:13:10', NULL, '2nd Semester'),
(325, '00017', 200.00, 'Cash', 'Books', 'CASH-682B4A9159DE1', '2025-05-19 15:13:21', '2025-05-19 15:13:21', NULL, '2nd Semester'),
(326, '00018', 200.00, 'Cash', 'Books', 'CASH-682B4A9974C97', '2025-05-19 15:13:29', '2025-05-19 15:13:29', NULL, '2nd Semester'),
(327, '00019', 200.00, 'Hello Money', 'Books', 'HMBP210SWS1', '2025-05-19 15:13:55', '2025-05-19 15:13:55', NULL, '2nd Semester'),
(328, '00020', 200.00, 'Cash', 'Books', 'CASH-682B4AC3B3072', '2025-05-19 15:14:11', '2025-05-19 15:14:11', NULL, '2nd Semester'),
(329, '00021', 200.00, 'Cash', 'Books', 'CASH-682B4B674579B', '2025-05-19 15:16:55', '2025-05-19 15:16:55', NULL, '2nd Semester'),
(330, '00022', 200.00, 'Cash', 'Books', 'CASH-682B4B732356A', '2025-05-19 15:17:07', '2025-05-19 15:17:07', NULL, '2nd Semester'),
(331, '00023', 200.00, 'Cash', 'Books', 'CASH-682B4B7CD8782', '2025-05-19 15:17:16', '2025-05-19 15:17:16', NULL, '2nd Semester'),
(332, '00024', 200.00, 'GCash', 'Books', 'GC12345678910', '2025-05-19 15:17:47', '2025-05-19 15:17:47', NULL, '2nd Semester'),
(333, '00025', 200.00, 'Cash', 'Books', 'CASH-682B4BA9849A0', '2025-05-19 15:18:01', '2025-05-19 15:18:01', NULL, '2nd Semester'),
(334, '00026', 200.00, 'Cash', 'Books', 'CASH-682B4BB510BC6', '2025-05-19 15:18:13', '2025-05-19 15:18:13', NULL, '2nd Semester'),
(335, '00027', 200.00, 'Cash', 'Books', 'CASH-682B4BBD9B2B2', '2025-05-19 15:18:21', '2025-05-19 15:18:21', NULL, '2nd Semester'),
(336, '00028', 200.00, 'Maya', 'Books', 'MAYA0987654331', '2025-05-19 15:18:42', '2025-05-19 15:18:42', NULL, '2nd Semester'),
(337, '00029', 200.00, 'Cash', 'Books', 'CASH-682B4BE2C88AE', '2025-05-19 15:18:58', '2025-05-19 15:18:58', NULL, '2nd Semester'),
(338, '00030', 200.00, 'Hello Money', 'Books', 'HMBP21SSAW1', '2025-05-19 15:19:19', '2025-05-19 15:19:19', NULL, '2nd Semester'),
(339, '00031', 200.00, 'Cash', 'Books', 'CASH-682B4C0818545', '2025-05-19 15:19:36', '2025-05-19 15:19:36', NULL, '2nd Semester'),
(340, '00032', 200.00, 'GCash', 'Books', 'GC024051700013', '2025-05-19 15:19:59', '2025-05-19 15:19:59', NULL, '2nd Semester'),
(341, '00033', 200.00, 'Cash', 'Books', 'CASH-682B4C2A860A5', '2025-05-19 15:20:10', '2025-05-19 15:20:10', NULL, '2nd Semester'),
(342, '00034', 200.00, 'Maya', 'Books', 'MAYA0987654322', '2025-05-19 15:20:34', '2025-05-19 15:20:34', NULL, '2nd Semester'),
(343, '00035', 200.00, 'Cash', 'Books', 'CASH-682B4C4F99F6C', '2025-05-19 15:20:47', '2025-05-19 15:20:47', NULL, '2nd Semester'),
(344, '00036', 200.00, 'Hello Money', 'Books', 'HMBP21SA21', '2025-05-19 15:21:01', '2025-05-19 15:21:01', NULL, '2nd Semester'),
(345, '00037', 200.00, 'Cash', 'Books', 'CASH-682B4C6E96981', '2025-05-19 15:21:18', '2025-05-19 15:21:18', NULL, '2nd Semester'),
(346, '00038', 200.00, 'Cash', 'Books', 'CASH-682B4C77A9B24', '2025-05-19 15:21:27', '2025-05-19 15:21:27', NULL, '2nd Semester'),
(347, '00039', 200.00, 'Cash', 'Books', 'CASH-682B4C8196B92', '2025-05-19 15:21:37', '2025-05-19 15:21:37', NULL, '2nd Semester'),
(348, '00040', 200.00, 'Cash', 'Books', 'CASH-682B4C8A71511', '2025-05-19 15:21:46', '2025-05-19 15:21:46', NULL, '2nd Semester');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `student_name` varchar(100) NOT NULL,
  `contact_no` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `parent_name` varchar(100) DEFAULT NULL,
  `parent_contact` varchar(20) DEFAULT NULL,
  `course` varchar(50) DEFAULT NULL,
  `year_level` varchar(20) DEFAULT NULL,
  `section` varchar(50) NOT NULL,
  `balance` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `student_id`, `student_name`, `contact_no`, `address`, `parent_name`, `parent_contact`, `course`, `year_level`, `section`, `balance`) VALUES
(144, '00001', 'Angela Dela Cruz', '09171234567', 'Luzon Ave.', 'Maria Dela Cruz', '09181234567', 'BS Information Technology', '1st Year', '1201', 3300.00),
(145, '00002', 'Joshua Santos', '09981231234', 'Luzon Ave.', 'Roberto Santos', '09281231234', 'BS Information Technology', '1st Year', '1202', 3300.00),
(146, '00003', 'Camille Reyes', '09191239876', 'Luzon Ave.', 'Cecilia Reyes', '09181239876', 'BS Information Technology', '1st Year', '1203', 3300.00),
(147, '00004', 'Daniel Robles', '09081237654', 'Luzon Ave.', 'Arturo Robles', '09091237654', 'BS Information Technology', '1st Year', '1204', 3300.00),
(148, '00005', 'Michaela Gutierrez', '09271238765', 'Luzon Ave.', 'Gina Gutierrez', '09281238765', 'BS Information Technology', '1st Year', '1205', 3300.00),
(149, '00006', 'Kevin Lim', '09351231239', 'Luzon Ave.', 'Peter Lim', '09361231239', 'BS Information Technology', '1st Year', '1206', 3300.00),
(150, '00007', 'Bianca Tan', '09491232221', 'Luzon Ave.', 'Linda Tan', '09501232221', 'BS Information Technology', '1st Year', '1207', 3300.00),
(151, '00008', 'Arvin Mendoza', '09181236789', 'Luzon Ave.', 'Raul Mendoza', '09191236789', 'BS Information Technology', '1st Year', '1208', 3300.00),
(152, '00009', 'Liza Ramos', '09091230123', 'Luzon Ave.', 'Clarita Ramos', '09101230123', 'BS Information Technology', '1st Year', '1209', 3300.00),
(153, '00010', 'Nathaniel Torres', '09211239987', 'Luzon Ave.', 'Jorge Torres', '09221239987', 'BS Information Technology', '1st Year', '1210', 3300.00),
(154, '00011', 'Trisha Bautista', '09391236666', 'Visayas Ave.', 'Eliza Bautista', '09401236666', 'BS Information Technology', '2nd Year', '2201', 3300.00),
(157, '00013', 'Nina Chua', '09161234456', 'Visayas Ave.', 'Felicia Chua', '09171234456', 'BS Information Technology', '2nd Year', '2203', 3300.00),
(158, '00014', 'Mark Anthony David', '09231231234', 'Visayas Ave.', 'Leo David', '09241231234', 'BS Information Technology', '2nd Year', '2204', 3300.00),
(159, '00015', 'Erika Salazar', '09191235555', 'Visayas Ave.', 'Carmela Salazar', '09201235555', 'BS Information Technology', '2nd Year', '2205', 3300.00),
(160, '00016', 'Gabriel Cruz', '09321234567', 'Visayas Ave.', 'Antonio Cruz', '09331234567', 'BS Information Technology', '2nd Year', '2206', 3300.00),
(161, '00017', 'Andrea Lopez', '09451236789', 'Visayas Ave.', 'Marissa Lopez', '09461236789', 'BS Information Technology', '2nd Year', '2207', 3300.00),
(162, '00018', 'Kyle Navarro', '09081231111', 'Visayas Ave.', 'Rey Navarro', '09091231111', 'BS Information Technology', '2nd Year', '2208', 3300.00),
(163, '00019', 'Jasmine Sy', '09181237890', 'Visayas Ave.', 'Caroline Sy', '09191237890', 'BS Information Technology', '2nd Year', '2209', 3300.00),
(164, '00020', 'Lance Garcia', '09291235432', 'Visayas Ave.', 'Marvin Garcia', '09301235432', 'BS Information Technology', '2nd Year', '2210', 3300.00),
(165, '00021', 'Sofia Aquino', '09951236666', 'Mindanao Ave.', 'Venus Aquino', '09961236666', 'BS Information Technology', '3rd Year', '3201', 3300.00),
(166, '00022', 'Tristan Fernandez', '09051238888', 'Mindanao Ave.', 'Mario Fernandez', '09061238888', 'BS Information Technology', '3rd Year', '3202', 3300.00),
(167, '00023', 'Denise Carpio', '09101230000', 'Mindanao Ave.', 'Juliet Carpio', '09111230000', 'BS Information Technology', '3rd Year', '3203', 3300.00),
(168, '00024', 'Rico De Leon', '09211234567', 'Mindanao Ave.', 'Ernesto De Leon', '09221234567', 'BS Information Technology', '3rd Year', '3204', 3300.00),
(169, '00025', 'Hannah Uy', '09381237654', 'Mindanao Ave.', 'Katrina Uy', '09391237654', 'BS Information Technology', '3rd Year', '3205', 3300.00),
(171, '00026', 'Adrian Pascual', '09471239876', 'Mindanao Ave.', 'Noel Pascual', '09481239876', 'BS Information Technology', '3rd Year', '3206', 3300.00),
(172, '00027', 'Clarisse Manalo', '09151231234', 'Mindanao Ave.', 'Rochelle Manalo', '09161231234', 'BS Information Technology', '3rd Year', '3207', 3300.00),
(173, '00028', 'Josephine Abad', '09271237777', 'Mindanao Ave.', 'Linda Abad', '09281237777', 'BS Information Technology', '3rd Year', '3208', 3300.00),
(174, '00029', 'Dominic Tan', '09981235555', 'Mindanao Ave.', 'Arnold Tan', '09991235555', 'BS Information Technology', '3rd Year', '3209', 3300.00),
(175, '00030', 'Angela Lim', '09061239999', 'Mindanao Ave.', 'Monica Lim', '09071239999', 'BS Information Technology', '3rd Year', '3210', 3300.00),
(176, '00031', 'Cedric Gomez', '09121231111', 'Quirino Ave.', 'Sonia Gomez', '09131231111', 'BS Information Technology', '4th Year', '4201', 3300.00),
(177, '00032', 'Mae Francisco', '09231234444', 'Quirino Ave.', 'Veronica Francisco', '09241234444', 'BS Information Technology', '4th Year', '4202', 3300.00),
(178, '00033', 'Paolo Castillo', '09341232222', 'Quirino Ave.', 'Edwin Castillo', '09351232222', 'BS Information Technology', '4th Year', '4203', 3300.00),
(179, '00034', 'Carla Evangelista', '09491236666', 'Quirino Ave.', 'Rowena Evangelista', '09501236666', 'BS Information Technology', '4th Year', '4204', 3300.00),
(180, '00035', 'Joaquin Rivera', '09071235555', 'Quirino Ave.', 'Eduardo Rivera', '09081235555', 'BS Information Technology', '4th Year', '4205', 3300.00),
(181, '00036', 'Aira Lopez', '09191238888', 'Quirino Ave.', 'Teresa Lopez', '09201238888', 'BS Information Technology', '4th Year', '4206', 3300.00),
(182, '00037', 'Dylan Ramos', '09261234444', 'Quirino Ave.', 'Miguel Ramos', '09271234444', 'BS Information Technology', '4th Year', '4207', 3300.00),
(183, '00038', 'Shaira Ignacio', '09321230000', 'Quirino Ave.', 'Alicia Ignacio', '09331230000', 'BS Information Technology', '4th Year', '4208', 3300.00),
(184, '00039', 'Brent Delos Reyes', '09461239999', 'Quirino Ave.', 'Leticia Delos Reyes', '09471239999', 'BS Information Technology', '4th Year', '4209', 3300.00),
(185, '00040', 'Fiona Magpantay', '09581238888', 'Quirino Ave.', 'Aurora Magpantay', '09591238888', 'BS Information Technology', '4th Year', '4210', 3300.00),
(186, '00041', 'Carl Villanueva', '09991233321', 'Visayas Ave.', 'Alvin Villanueva', '09001233321', 'BS Information Technology', '2nd Year', '2202', 3300.00);

-- --------------------------------------------------------

--
-- Table structure for table `student_fees`
--

CREATE TABLE `student_fees` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `fee_id` int(11) NOT NULL,
  `balance` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_fees`
--

INSERT INTO `student_fees` (`id`, `student_id`, `fee_id`, `balance`) VALUES
(119, 144, 20, 3000.00),
(120, 145, 20, 3000.00),
(121, 146, 20, 3000.00),
(122, 147, 20, 3000.00),
(123, 148, 20, 3000.00),
(124, 149, 20, 3000.00),
(125, 150, 20, 3000.00),
(126, 151, 20, 3000.00),
(127, 152, 20, 3000.00),
(128, 153, 20, 3000.00),
(129, 154, 21, 3000.00),
(131, 157, 21, 3000.00),
(132, 158, 21, 3000.00),
(134, 186, 21, 3000.00),
(135, 159, 21, 3000.00),
(136, 160, 21, 3000.00),
(137, 161, 21, 3000.00),
(138, 162, 21, 3000.00),
(139, 163, 21, 3000.00),
(140, 164, 21, 3000.00),
(141, 165, 22, 3000.00),
(142, 166, 22, 3000.00),
(143, 167, 22, 3000.00),
(144, 168, 22, 3000.00),
(145, 169, 22, 3000.00),
(146, 171, 22, 3000.00),
(147, 172, 22, 3000.00),
(148, 173, 22, 3000.00),
(149, 174, 22, 3000.00),
(150, 175, 22, 3000.00),
(151, 176, 23, 3000.00),
(152, 177, 23, 3000.00),
(153, 178, 23, 3000.00),
(154, 179, 23, 3000.00),
(155, 180, 23, 3000.00),
(156, 181, 23, 3000.00),
(157, 182, 23, 3000.00),
(158, 183, 23, 3000.00),
(159, 184, 23, 3000.00),
(160, 185, 23, 3000.00),
(161, 144, 24, 300.00),
(162, 145, 24, 300.00),
(163, 146, 24, 300.00),
(164, 147, 24, 300.00),
(165, 148, 24, 300.00),
(166, 149, 24, 300.00),
(167, 150, 24, 300.00),
(168, 151, 24, 300.00),
(169, 152, 24, 300.00),
(170, 153, 24, 300.00),
(171, 154, 25, 300.00),
(172, 186, 25, 300.00),
(173, 157, 25, 300.00),
(174, 158, 25, 300.00),
(175, 159, 25, 300.00),
(176, 160, 25, 300.00),
(177, 161, 25, 300.00),
(178, 162, 25, 300.00),
(179, 163, 25, 300.00),
(180, 164, 25, 300.00),
(181, 165, 26, 300.00),
(182, 166, 26, 300.00),
(183, 167, 26, 300.00),
(184, 168, 26, 300.00),
(185, 169, 26, 300.00),
(186, 171, 26, 300.00),
(187, 172, 26, 300.00),
(188, 173, 26, 300.00),
(189, 174, 26, 300.00),
(190, 175, 26, 300.00),
(191, 176, 27, 300.00),
(192, 177, 27, 300.00),
(193, 178, 27, 300.00),
(194, 179, 27, 300.00),
(195, 180, 27, 300.00),
(196, 181, 27, 300.00),
(197, 182, 27, 300.00),
(198, 183, 27, 300.00),
(199, 184, 27, 300.00),
(200, 185, 27, 300.00);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','staff') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`) VALUES
(4, 'Jovan', '$2y$10$pelylpV1DvDvt7dgO5TZ8ebU34.hfKZOgKZ4OghXp0dvqWCNSXnNS', 'admin', '2025-05-03 18:04:11'),
(14, 'Alden', '$2y$10$B5WeP5IepmR59Hi69.dFLOGbHy2Vm0wHwmlJec7IkZqBKtwAz6zaG', 'admin', '2025-05-19 15:31:56'),
(15, 'Kobe', '$2y$10$sbFyReR3Po3oj1.GHzg3SOlvcKh8YjI1ax07GaCFN.ApeipKDxuKK', 'admin', '2025-05-19 15:32:06'),
(16, 'Kokoy', '$2y$10$YnPUoJ4NF4Klom0ZU0xowuaGV6DN/W8TN9U6INwckVSFp72r1gDSG', 'admin', '2025-05-19 15:32:18'),
(17, 'Lolong', '$2y$10$jcLpGDdmqRnkPTOWMlpDnuCOailC4arWvzJIJXP5QKxRRJwCo2F02', 'admin', '2025-05-19 15:32:28'),
(18, 'Yomer', '$2y$10$rfg/5m3R9O6WMjNEqeMjxuDS6OyJAcZ/SY79hBgVuzrFS/npBe9fW', 'staff', '2025-05-19 15:32:46'),
(19, 'Shin', '$2y$10$B2MAtLv6lPn/EgcSHxw5F.ZCdTED0bpVe0CZ2NLi6VWO2ztfTNNTe', 'staff', '2025-05-19 15:32:58'),
(20, 'Guzman', '$2y$10$qjZbk79vdRak6T4GyhVJ8e/HFI6mxu/yGmbt7sIxI4d.vNq73fI.K', 'staff', '2025-05-19 15:33:24'),
(21, 'Richard', '$2y$10$9QIZTmKj7aGxzDu2zTSkq.t2IDIuI1hYr5cfzW5HXu1TfTqNhTxlG', 'staff', '2025-05-19 15:33:35'),
(22, 'Jerome', '$2y$10$cxOJs/kwdKwZlEDYNtzq8u/nu0LOtqcaxdtNVfoeEhLL09GblG.Aa', 'staff', '2025-05-19 15:33:51'),
(23, 'Kian', '$2y$10$bLEkhakADTT54/JjPwSApeXE.JiGdmQmDVeqlKgtXAxtpixU3etoC', 'staff', '2025-05-19 15:33:59'),
(24, 'Eris', '$2y$10$4mbw8GZIRmpCqG5tqVhYOOtTDjX4o3tXWqmRY/lPG6I2ClshRqHfm', 'staff', '2025-05-19 15:34:07'),
(25, 'Henderson', '$2y$10$75w1SN4wmAuju1.mcQWnqOUejn53uYVKETi7cdHHOc8x3FGCXo20y', 'staff', '2025-05-19 15:34:24'),
(26, 'Senna', '$2y$10$PXArsL92GwXW5hZKfyX9K.ayMwckDYXS.fmC0qF/5POBpb2QjKVia', 'staff', '2025-05-19 15:34:41'),
(27, 'Atlas', '$2y$10$JjGFv881HkibkV3XYORjqeSsvSfP6RlknfGC.mwVRct9.hYpCU3mm', 'staff', '2025-05-19 15:34:52');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fees`
--
ALTER TABLE `fees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `student_fees`
--
ALTER TABLE `student_fees`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_fee` (`student_id`,`fee_id`),
  ADD KEY `fee_id` (`fee_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `fees`
--
ALTER TABLE `fees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=349;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=187;

--
-- AUTO_INCREMENT for table `student_fees`
--
ALTER TABLE `student_fees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=201;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `student_fees`
--
ALTER TABLE `student_fees`
  ADD CONSTRAINT `student_fees_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`),
  ADD CONSTRAINT `student_fees_ibfk_2` FOREIGN KEY (`fee_id`) REFERENCES `fees` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
