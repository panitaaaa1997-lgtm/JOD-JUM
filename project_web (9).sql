-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Mar 02, 2026 at 10:50 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `project_web(7)`
--

-- --------------------------------------------------------

--
-- Table structure for table `seller`
--

CREATE TABLE `seller` (
  `product_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `category` varchar(100) NOT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `cover_image` varchar(255) NOT NULL,
  `views` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `seller`
--

INSERT INTO `seller` (`product_id`, `user_id`, `title`, `description`, `price`, `category`, `file_path`, `cover_image`, `views`, `created_at`) VALUES
(1, 10, 'CU-TED Reading Speed Test', 'CU-TED Reading Speed Test', '30.00', 'ภาษอังกฤษ', '1771354841_CH8-Assignment.pdf', 'JOD-JUM All Covers_page-0001.jpg', 0, '2026-03-02 09:06:53'),
(2, 10, 'CU-AAT Math Logic', 'CU-AAT Math Logic', '30.00', 'คณิตศาสตร์', '1771355351_Group+Project-954246-2-2024.pdf', 'JOD-JUM All Covers_page-0002,jpg', 0, '2026-03-02 09:10:55'),
(3, 10, 'วิทย์พื้นฐานสอบเข้า Chula', 'วิทย์พื้นฐานสอบเข้า Chula', '30.00', 'วิทยาศาสตร์', '1771355519_Ch7-Assignment.pdf', 'JOD-JUM All Covers_page-0003.jpg', 0, '2026-03-02 09:12:28'),
(4, 10, 'เจาะลึกPAT1/PAT2สไตล์จุฬาฯ', 'เจาะลึกPAT1/PAT2สไตล์จุฬาฯ', '20.00', 'วิทยาศาสตร์', '1771357337_Operating System 1.pdf', 'JOD-JUM All Covers_page-0004.jpg', 0, '2026-03-02 09:13:20'),
(5, 10, 'TU Star English Prep', 'TU Star English Prep', '33.00', 'ภาษาอังกฤษ', '1771357390_Group+Projec-954246-2-2024.pdf', 'JOD-JUM All Covers_page-0005.jpg', 0, '2026-03-02 09:14:39'),
(6, 10, 'จิตวิทยาเบื้องต้นสอบเข้า มธ.', 'จิตวิทยาเบื้องต้นสอบเข้า มธ.', '30.00', 'วิทยาศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM All Covers_page-0007.jpg', 0, '2026-03-02 09:15:31'),
(7, 10, 'ตรรกศาสตร์และการใช้เหตุผล', 'ตรรกศาสตร์และการใช้เหตุผล', '30.00', 'คณิตศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM All Covers_page-0008.jpg', 0, '2026-03-02 09:17:49'),
(8, 10, 'อังกฤษโควตา มช. (ย้อนหลัง5ปี)', 'อังกฤษโควตา มช. (ย้อนหลัง5ปี)', '30.00', 'ภาษาอังกฤษ', '1771354841_CH8-Assignment.pdf', 'JOD-JUM All Covers_page-0009.jpg', 0, '2026-03-02 09:18:38'),
(9, 10, 'คณิตโควตา มช.', 'คณิตโควตา มช.', '30.00', 'คณิตศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM All Covers_page-00011.jpg', 0, '2026-03-02 09:20:08'),
(10, 10, 'วิทย์ประยุกต์แนวข้อสอบ', 'วิทย์ประยุกต์แนวข้อสอบ', '30.00', 'วิทยาศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM All Covers_page-00012.jpg', 0, '2026-03-02 09:21:04'),
(11, 10, 'BU English 1', 'BU English 1', '30.00', 'ภาษาอังกฤษ', '1771354841_CH8-Assignment.pdf', 'JOD-JUM All Covers_page-00016.jpg', 0, '2026-03-02 09:27:39'),
(12, 10, 'General Biology for Health', 'General Biology for Health', '30.00', 'วิทยาศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM All Covers_page-00019.jpg', 0, '2026-03-02 09:28:35'),
(13, 10, 'Calculus for Life Science', 'Calculus for Life Science', '30.00', 'คณิตศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM All Covers_page-00021.jpg', 0, '2026-03-02 09:29:30'),
(14, 10, 'English for Academic Purpose', 'English for Academic Purpose', '30.00', 'ภาษาอังกฤษ', '1771354841_CH8-Assignment.pdf', 'JOD-JUM All Covers_page-00022.jpg', 0, '2026-03-02 09:30:11'),
(15, 10, 'General Psychology', 'General Psychology', '30.00', 'วิทยาศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM All Covers_page-00024.jpg', 0, '2026-03-02 09:30:55'),
(16, 10, 'Thai for Communication', 'Thai for Communication', '30.00', 'ภาษาไทย', '1771354841_CH8-Assignment.pdf', 'JOD-JUM All Covers_page-00025.jpg', 0, '2026-03-02 09:31:39'),
(17, 10, 'Elementary Statistics', 'Elementary Statistics', '30.00', 'คณิตศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM All Covers_page-00027.jpg', 0, '2026-03-02 09:33:06'),
(18, 10, 'SU General Science', 'SU General Science', '30.00', 'วิทยาศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM All Covers_page-00028.jpg', 0, '2026-03-02 09:34:30'),
(19, 10, 'KKU General Chemistry', 'KKU General Chemistry', '30.00', 'วิทยาศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM All Covers_page-00034.jpg', 0, '2026-03-02 09:39:06'),
(20, 10, 'KKU Physiology', 'KKU Physiology', '30.00', 'วิทยาศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM All Covers_page-00036.jpg', 0, '2026-03-02 09:39:46'),
(21, 10, 'English Exit Eaxm KKU', 'English Exit Eaxm KKU', '30.00', 'ภาษาอังกฤษ', '1771354841_CH8-Assignment.pdf', 'JOD-JUM All Covers_page-00037.jpg', 0, '2026-03-02 09:40:25'),
(22, 10, 'KMUTNB Calculus Expert', 'KMUTNB Calculus Expert', '30.00', 'คณิตศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM All Covers_page-00038.jpg', 0, '2026-03-02 09:41:02'),
(23, 10, 'Material Science', 'Material Science', '30.00', 'วิทยาศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM All Covers_page-00042.jpg', 0, '2026-03-02 09:41:41'),
(24, 10, 'NU Comprehensive Anatomy', 'NU Comprehensive Anatomy', '30.00', 'วิทยาศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM All Covers_page-00043.jpg', 0, '2026-03-02 09:42:18'),
(25, 10, 'Accounting Principles', 'Accounting Principles', '30.00', 'คณิตศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM All Covers_page-00046.jpg', 0, '2026-03-02 09:42:55'),
(26, 10, 'Professional English', 'Professional English', '30.00', 'ภาษาอังกฤษ', '1771354841_CH8-Assignment.pdf', 'JOD-JUM All Covers_page-00047.jpg', 0, '2026-03-02 09:44:15'),
(27, 10, 'PSU Biochemistry', 'PSU Biochemistry', '30.00', 'วิทยาศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM All Covers_page-00048.jpg', 0, '2026-03-02 09:44:58'),
(28, 10, 'Marine Science PSU', 'Marine Science PSU', '30.00', 'วิทยาศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM All Covers_page-00049.jpg', 0, '2026-03-02 09:47:32'),
(29, 10, 'PSU Statistics', 'PSU Statistics', '30.00', 'คณิตศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM All Covers_page-00050.jpg', 0, '2026-03-02 09:48:12'),
(30, 10, 'Pharmacology Summary', 'Pharmacology Summary', '30.00', 'วิทยาศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM All Covers_page-00051.jpg', 0, '2026-03-02 09:49:11'),
(31, 10, 'Microeconomics', 'Microeconomics', '30.00', 'คณิตศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM All Covers_page-00055.jpg', 0, '2026-03-02 09:49:59'),
(32, 10, 'MSU English Genius', 'MSU English Genius', '30.00', 'ภาษาอังกฤษ', '1771354841_CH8-Assignment.pdf', 'JOD-JUM All Covers_page-00056.jpg', 0, '2026-03-02 09:50:40');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `seller`
--
ALTER TABLE `seller`
  ADD PRIMARY KEY (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `seller`
--
ALTER TABLE `seller`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
