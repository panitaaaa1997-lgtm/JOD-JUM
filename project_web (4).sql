-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 03, 2026 at 06:44 PM
-- Server version: 8.0.44
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `project_web`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cart_id` int NOT NULL,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `added_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`cart_id`, `user_id`, `product_id`, `quantity`, `added_at`) VALUES
(41, 14, 1, 1, '2026-03-03 17:13:43');

-- --------------------------------------------------------

--
-- Table structure for table `promotions`
--

CREATE TABLE `promotions` (
  `promo_id` int NOT NULL,
  `promo_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `promo_type` enum('bundle','volume') COLLATE utf8mb4_unicode_ci NOT NULL,
  `discount_percent` decimal(5,2) DEFAULT NULL,
  `bundle_qty` int DEFAULT NULL,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `promotions`
--

INSERT INTO `promotions` (`promo_id`, `promo_name`, `promo_type`, `discount_percent`, `bundle_qty`, `start_date`, `end_date`, `is_active`, `description`, `created_at`) VALUES
(1, 'โปรสายแบก (The Carry Bundle) 🎒', 'bundle', 20.00, 4, '2026-02-22 14:16:27', '2026-03-24 14:16:27', 1, 'ซื้อยกหมวด 4 เล่ม ลดทันที 20% + แถมฟรี Checklist', '2026-02-22 07:16:27'),
(2, 'โปรตี้เรียนถล่มคลัง (Study Squad Sale) 👯‍♀️', 'volume', 25.00, 3, '2026-02-22 14:16:27', '2026-03-09 14:16:27', 1, 'ซื้อ 3 เล่มลด 10%, 5 เล่มลด 15%, 10 เล่มลด 25%', '2026-02-22 07:16:27');

-- --------------------------------------------------------

--
-- Table structure for table `promotion_items`
--

CREATE TABLE `promotion_items` (
  `id` int NOT NULL,
  `promo_id` int NOT NULL,
  `category_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `promotion_items`
--

INSERT INTO `promotion_items` (`id`, `promo_id`, `category_name`) VALUES
(1, 1, 'วิทยาศาสตร์'),
(2, 1, 'คณิตศาสตร์'),
(3, 1, 'ภาษาอังกฤษ'),
(4, 2, 'ทุกหมวดหมู่สินค้า');

-- --------------------------------------------------------

--
-- Table structure for table `register`
--

CREATE TABLE `register` (
  `id` int NOT NULL,
  `firstname` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `lastname` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `register`
--

INSERT INTO `register` (`id`, `firstname`, `lastname`, `email`, `password`) VALUES
(1, 'สมชาย', 'ตามใจ', 'abc@gmail', '$2y$10$IYbpOdo1cnX0gkIJeGchHuOplK0h2j1IcPOTmSNcJBAEy0hqBSlUa'),
(2, 'สมชาย', 'ตามใจ', 'abc@gmail', '$2y$10$Kqo1KAl1MuszItBo1N0i8./O9x9WnRC7yIqsnWntTF6f5QxWZIjki'),
(3, 'พิม', 'นารา', 'asc@gmail.com', '$2y$10$XHAuv4eOcDqVHd4eS0BbcOX/Fk/bRsb3O851t3xTH2dXVoq2ZuOpe'),
(4, 'สมหญิง', 'สมใจ', 'pimnara@gmail.com', '$2y$10$rTPqifI8WcSuXR1WjR8t8ujQyaneU2hR/kAEf3wHp/DrY2ICGpKAC'),
(5, 'ชชช', 'หหห', 'svv@gmail.com', '$2y$10$KIBwPIjw0B4aZ0t7Oxx5ouDe9gXURLYCpLgOFJxW8VsAfPZ/gtt6u');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `review_id` int NOT NULL,
  `product_id` int NOT NULL,
  `user_id` int NOT NULL,
  `rating` int NOT NULL,
  `comment` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`review_id`, `product_id`, `user_id`, `rating`, `comment`, `created_at`) VALUES
(1, 2, 4, 4, 'test', '2026-02-12 16:59:09'),
(2, 6, 13, 5, '20202', '2026-02-22 09:06:47'),
(3, 6, 13, 5, '111111', '2026-02-22 09:09:34'),
(4, 6, 13, 5, '5555555', '2026-02-22 09:15:07'),
(5, 6, 13, 5, 'ยอดเย่ยม', '2026-02-22 09:15:30'),
(6, 6, 13, 5, 'เริ่ด', '2026-02-22 09:15:34'),
(7, 6, 13, 5, 'เริ่ดมากเลยอะเเม่', '2026-02-22 09:24:56');

-- --------------------------------------------------------

--
-- Table structure for table `sales_history`
--

CREATE TABLE `sales_history` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `seller_id` int NOT NULL,
  `buyer_id` int NOT NULL,
  `product_id` int NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `sale_date` datetime NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_general_ci DEFAULT 'completed'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales_history`
--

INSERT INTO `sales_history` (`id`, `user_id`, `seller_id`, `buyer_id`, `product_id`, `amount`, `payment_method`, `sale_date`, `status`) VALUES
(1, 0, 10, 10, 7, 150.00, 'qr_promptpay', '2026-02-20 21:02:28', 'completed'),
(2, 0, 10, 10, 10, 160.00, 'qr_promptpay', '2026-02-20 21:02:28', 'completed'),
(3, 0, 10, 10, 8, 10.00, 'qr_promptpay', '2026-02-20 21:02:28', 'completed'),
(4, 0, 5, 10, 6, 80.00, 'truemoney', '2026-02-20 21:06:11', 'completed'),
(5, 0, 10, 10, 10, 240.00, 'truemoney', '2026-02-20 21:11:17', 'completed'),
(6, 0, 10, 10, 9, 10.00, 'truemoney', '2026-02-21 13:12:46', 'completed'),
(7, 0, 10, 11, 11, 600.00, 'truemoney', '2026-02-21 13:51:42', 'completed'),
(8, 0, 10, 11, 11, 600.00, 'bank_transfer', '2026-02-21 13:59:22', 'completed'),
(9, 0, 5, 12, 5, 33.00, 'qr_promptpay', '2026-02-21 14:23:27', 'completed'),
(10, 0, 5, 12, 6, 80.00, 'qr_promptpay', '2026-02-21 14:23:27', 'completed'),
(11, 0, 10, 12, 11, 600.00, 'qr_promptpay', '2026-02-21 14:29:56', 'completed'),
(12, 0, 10, 12, 9, 100.00, 'qr_promptpay', '2026-02-22 14:44:10', 'completed'),
(13, 0, 5, 12, 3, 200.00, 'bank_transfer', '2026-02-22 14:46:21', 'completed'),
(14, 0, 10, 13, 8, 70.00, 'bank_transfer', '2026-02-22 15:06:00', 'completed'),
(15, 0, 10, 13, 11, 4200.00, 'bank_transfer', '2026-02-22 15:06:00', 'completed'),
(16, 0, 5, 13, 6, 80.00, 'qr_promptpay', '2026-02-22 15:21:15', 'completed'),
(17, 0, 10, 13, 13, 9000000.00, 'qr_promptpay', '2026-02-22 15:23:20', 'completed'),
(18, 0, 10, 10, 14, 10.00, 'qr_promptpay', '2026-02-22 15:29:00', 'completed'),
(19, 0, 10, 10, 15, 88.00, 'qr_promptpay', '2026-02-22 15:31:05', 'completed'),
(20, 0, 5, 13, 6, 80.00, 'qr_promptpay', '2026-02-22 15:48:37', 'completed'),
(21, 0, 5, 13, 5, 33.00, 'qr_promptpay', '2026-02-22 16:33:02', 'completed');

-- --------------------------------------------------------

--
-- Table structure for table `seller`
--

CREATE TABLE `seller` (
  `product_id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_general_ci NOT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `category` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `cover_image` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `views` int DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `seller`
--

INSERT INTO `seller` (`product_id`, `user_id`, `title`, `description`, `price`, `category`, `file_path`, `cover_image`, `views`, `created_at`) VALUES
(1, 10, 'CU-TED Reading Speed Test', 'เทคนิค Scan & Skim และคลังคำศัพท์วิชาการที่พบบ่อยในข้อสอบ', 129.00, 'ภาษาอังกฤษ', '1771354841_CH8-Assignment.pdf', 'JOD-JUM-All-Covers_page-0001.jpg', 0, '2026-03-02 09:06:53'),
(2, 10, 'CU-AAT Math Logic', 'สรุปคณิตศาสตร์พาร์ทเชาวน์ เน้นการตีความโจทย์ที่ซับซ้อน', 250.00, 'คณิตศาสตร์', '1771355351_Group+Project-954246-2-2024.pdf', 'JOD-JUM-All-Covers_page-0002.jpg', 0, '2026-03-02 09:10:55'),
(3, 10, 'วิทย์พื้นฐานสอบเข้า Chula', 'รวมคอนเซปต์สำคัญของฟิสิกส์ เคมี และชีววิทยา ที่เป็นพื้นฐานหลักของข้อสอบรับตรงจุฬาฯ', 239.00, 'วิทยาศาสตร์', '1771355519_Ch7-Assignment.pdf', 'JOD-JUM-All-Covers_page-0003.jpg', 0, '2026-03-02 09:12:28'),
(4, 10, 'เจาะลึกPAT1/PAT2สไตล์จุฬาฯ', 'วิเคราะห์แนวข้อสอบย้อนหลัง 5 ปี เจาะจงบทที่ออกคะแนนเยอะที่สุด', 99.00, 'วิทยาศาสตร์', '1771357337_Operating System 1.pdf', 'JOD-JUM-All-Covers_page-0004.jpg', 0, '2026-03-02 09:13:20'),
(5, 10, 'TU Star English Prep', 'สรุปโครงสร้างไวยากรณ์ (Grammar) และแนวข้อสอบ Reading ที่เป็นเอกลักษณ์เฉพาะของระบบ TU Star', 250.00, 'ภาษาอังกฤษ', '1771357390_Group+Projec-954246-2-2024.pdf', 'JOD-JUM-All-Covers_page-0005.jpg', 0, '2026-03-02 09:14:39'),
(6, 10, 'จิตวิทยาเบื้องต้นสอบเข้า มธ.', 'นิยามพื้นฐานของจิตวิทยา ทฤษฎีบุคลิกภาพ และความรู้ทั่วไป', 250.00, 'วิทยาศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM-All-Covers_page-0007.jpg', 0, '2026-03-02 09:15:31'),
(7, 10, 'ตรรกศาสตร์และการใช้เหตุผล', 'สรุปหลักการคิดเชิงวิพากษ์ (Critical Thinking) เพื่อแก้โจทย์พาร์ทการใช้เหตุผล', 99.00, 'คณิตศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM-All-Covers_page-0008.jpg', 0, '2026-03-02 09:17:49'),
(8, 10, 'อังกฤษโควตา มช. (ย้อนหลัง5ปี)', 'วิเคราะห์สถิติคำศัพท์และไวยากรณ์ที่ออกซ้ำบ่อยในข้อสอบโควตาภาคเหนือ', 159.00, 'ภาษาอังกฤษ', '1771354841_CH8-Assignment.pdf', 'JOD-JUM-All-Covers_page-0009.jpg', 0, '2026-03-02 09:18:38'),
(9, 10, 'คณิตโควตา มช.', 'สรุปสูตรคณิตศาสตร์พื้นฐานและเพิ่มเติมที่เน้นการประยุกต์ใช้กับโจทย์แนวโควตา', 250.00, 'คณิตศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM-All-Covers_page-00011.jpg', 0, '2026-03-02 09:20:08'),
(10, 10, 'วิทย์ประยุกต์แนวข้อสอบ มช.', 'สรุปพาร์ทการทดลองและการคิดวิเคราะห์ผลแล็บตามมาตรฐานข้อสอบของมหาวิทยาลัย', 199.00, 'วิทยาศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM-All-Covers_page-00012.jpg', 0, '2026-03-02 09:21:04'),
(11, 10, 'BU English 1', 'เน้น Tense และ Vocab ที่มักจะเจอในข้อสอบ Quiz ของ ม.กรุงเทพ', 0.00, 'ภาษาอังกฤษ', '1771354841_CH8-Assignment.pdf', 'JOD-JUM-All-Covers_page-00016.jpg', 0, '2026-03-02 09:27:39'),
(12, 10, 'General Biology for Health', 'เน้นเรื่องเซลล์และระบบร่างกาย สรุปด้วย Mind Map สีสันสวยงาม', 89.00, 'วิทยาศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM-All-Covers_page-00019.jpg', 0, '2026-03-02 09:28:35'),
(13, 10, 'Calculus for Life Science', 'สรุปสูตรดิฟ-อินทิเกรต พร้อมวิธีทำโจทย์แบบ Step-by-Step', 69.00, 'คณิตศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM-All-Covers_page-00021.jpg', 0, '2026-03-02 09:29:30'),
(14, 10, 'English for Academic Purpose', 'เทคนิคการอ่านบทความวิจัยและการเขียน Essay เบื้องต้น', 50.00, 'ภาษาอังกฤษ', '1771354841_CH8-Assignment.pdf', 'JOD-JUM-All-Covers_page-00022.jpg', 0, '2026-03-02 09:30:11'),
(15, 10, 'General Psychology', 'สรุปทฤษฎีจิตวิทยาที่สำคัญและการประยุกต์ใช้ในการเรียน', 49.00, 'วิทยาศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM-All-Covers_page-00024.jpg', 0, '2026-03-02 09:30:55'),
(16, 10, 'Thai for Communication', 'เน้นเรื่องการเขียนจดหมาย การใช้ภาษา และการวิเคราะห์ข้อความ', 0.00, 'ภาษาไทย', '1771354841_CH8-Assignment.pdf', 'JOD-JUM-All-Covers_page-00025.jpg', 0, '2026-03-02 09:31:39'),
(17, 10, 'Elementary Statistics', 'เน้นการแปลผลข้อมูลและการเลือกใช้สถิติให้ถูกบท', 59.00, 'คณิตศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM-All-Covers_page-00027.jpg', 0, '2026-03-02 09:33:06'),
(18, 10, 'SU General Science', 'สรุปเนื้อหาวิทยาศาสตร์พื้นฐานสำหรับเด็กสายศิลป์ อ่านเข้าใจง่าย', 0.00, 'วิทยาศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM-All-Covers_page-00028.jpg', 0, '2026-03-02 09:34:30'),
(19, 10, 'KKU General Chemistry', 'สรุปเนื้อหาทั้งเทอม 1+2 พร้อมสรุปแล็บที่ต้องใช้สอบ (ไฟล์สี 100+ หน้า)', 250.00, 'วิทยาศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM-All-Covers_page-00034.jpg', 0, '2026-03-02 09:39:06'),
(20, 10, 'KKU Physiology', 'สรุปกลไกการทำงานของร่างกายแบบละเอียด พร้อมแผนภาพ Infographic สวยงามจำง่าย', 189.00, 'วิทยาศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM-All-Covers_page-00036.jpg', 0, '2026-03-02 09:39:46'),
(21, 10, 'English Exit Exam KKU', 'รวบรวมแนวข้อสอบจริงของมหาวิทยาลัย เทคนิคการตัดช้อยส์ และ Vocab List ที่ต้องรู้', 199.00, 'ภาษาอังกฤษ', '1771354841_CH8-Assignment.pdf', 'JOD-JUM-All-Covers_page-00037.jpg', 0, '2026-03-02 09:40:25'),
(22, 10, 'KMUTNB Calculus Expert', 'สรุปสูตรทั้งหมดพร้อมวิธีทำโจทย์ \"ข้อสอบเก่า\" ย้อนหลัง 5 ปี (เน้นสไตล์โจทย์ของพระนครเหนือโดยเฉพาะ)', 249.00, 'คณิตศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM-All-Covers_page-00038.jpg', 0, '2026-03-02 09:41:02'),
(23, 10, 'Material Science', 'สรุปโครงสร้างผลึก แผนภาพเฟส และคุณสมบัติวัสดุ (เนื้อหาแน่นเหมือนอ่าน Text)', 149.00, 'วิทยาศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM-All-Covers_page-00042.jpg', 0, '2026-03-02 09:41:41'),
(24, 10, 'NU Comprehensive Anatomy', 'สรุปโครงสร้างร่างกายมนุษย์ เน้นการจำตำแหน่งและหน้าที่ (เหมาะสำหรับนิสิตพยาบาลและสาธารณสุข)', 239.00, 'วิทยาศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM-All-Covers_page-00043.jpg', 0, '2026-03-02 09:42:18'),
(25, 10, 'Accounting Principles', 'สอนการลงบันทึกบัญชี แยกประเภท และงบดุลแบบละเอียด พร้อมโจทย์ฝึกหัด', 169.00, 'คณิตศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM-All-Covers_page-00046.jpg', 0, '2026-03-02 09:42:55'),
(26, 10, 'Professional English', 'เน้นการเขียนอีเมลทางธุรกิจและการนำเสนอ งานนี้เน้นการใช้ Grammar ที่ถูกต้อง', 139.00, 'ภาษาอังกฤษ', '1771354841_CH8-Assignment.pdf', 'JOD-JUM-All-Covers_page-00047.jpg', 0, '2026-03-02 09:44:15'),
(27, 10, 'PSU Biochemistry', 'สรุปเส้นทาง Metabolic Pathways แบบครบถ้วน พร้อมเทคนิคการท่องจำ', 220.00, 'วิทยาศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM-All-Covers_page-00048.jpg', 0, '2026-03-02 09:44:58'),
(28, 10, 'Marine Science PSU', 'เนื้อหาเกี่ยวกับระบบนิเวศทางทะเลภาคใต้ (วิชาเอกเด่นของ มอ.)', 129.00, 'วิทยาศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM-All-Covers_page-00049.jpg', 0, '2026-03-02 09:47:32'),
(29, 10, 'PSU Statistics', 'สอนการใช้ SPSS และการแปลผลสถิติสำหรับทำโปรเจกต์จบ', 189.00, 'คณิตศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM-All-Covers_page-00050.jpg', 0, '2026-03-02 09:48:12'),
(30, 10, 'Pharmacology Summary', 'รวมกลุ่มยา กลไกการออกฤทธิ์ และผลข้างเคียง (จัดทำโดยรุ่นพี่เกียรตินิยม)', 250.00, 'วิทยาศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM-All-Covers_page-00051.jpg', 0, '2026-03-02 09:49:11'),
(31, 10, 'Microeconomics', 'เน้นกราฟอุปสงค์-อุปทาน และการวิเคราะห์ตลาด (สรุปจากชีทอาจารย์ดัง)', 139.00, 'คณิตศาสตร์', '1771354841_CH8-Assignment.pdf', 'JOD-JUM-All-Covers_page-00055.jpg', 0, '2026-03-02 09:49:59'),
(32, 10, 'MSU English Genius', 'รวม Grammar ทุกเรื่องที่ออกสอบในวิชาพื้นฐาน พร้อมไฟล์เสียงฝึกฟัง', 199.00, 'ภาษาอังกฤษ', '1771354841_CH8-Assignment.pdf', 'JOD-JUM-All-Covers_page-00056.jpg', 0, '2026-03-02 09:50:40');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int NOT NULL,
  `firstname` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `lastname` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('admin','user') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'user',
  `status` enum('active','banned') COLLATE utf8mb4_general_ci DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `firstname`, `lastname`, `email`, `password`, `role`, `status`, `created_at`) VALUES
(1, 'สมชาย', 'ตามใจ', 'abc1@gmail.com', '$2y$10$IYbpOdo1cnX0gkIJeGchHuOplK0h2j1IcPOTmSNcJBAEy0hqBSlUa', 'admin', 'active', '2026-02-12 10:15:36'),
(2, 'พิม', 'นารา', 'abc2@gmail.com', '$2y$10$XHAuv4eOcDqVHd4eS0BbcOX/Fk/bRsb3O851t3xTH2dXVoq2ZuOpe', 'user', 'active', '2026-02-12 10:15:36'),
(3, 'สมหญิง', 'สมใจ', 'abc3@gmail.com', '$2y$10$rTPqifI8WcSuXR1WjR8t8ujQyaneU2hR/kAEf3wHp/DrY2ICGpKAC', 'user', 'active', '2026-02-12 10:15:36'),
(4, 'Test', 'user', 'test1@example.com', '$2y$10$hjTclG71cGg5PlDWmLQWn.VwxdpFpH9K4b9R.WieoG/.xR39FJFqu', 'admin', 'active', '2026-02-12 11:40:17'),
(5, 'ชชช', 'หหห', 'svv@gmail.com', '$2y$10$srs9a/C9OzKy63Rw1w4Xp.UgVCfSErKfyc7mks2lQh8Alnibg0j2i', 'user', 'active', '2026-02-13 14:01:11'),
(6, 'เกี้ยว', 'ซ่า', 'ooooo@gamil.com', '$2y$10$ADLdyx5hpWGvv9QDqN/9C.ryfienlhlhXE0a4ZGHqq7ymPRzoUNvm', 'user', 'active', '2026-02-17 18:28:10'),
(7, 'หมู', 'ชิ้น', 'ggg@gamil.com', '$2y$10$9qouCHCHPbYR4ZwnC..73OS0KpnEuFUzzR9IEK14Y03a0Ng0Ya/R.', 'user', 'active', '2026-02-17 18:28:46'),
(8, 'มุม', 'สี่', 'opop@gmail.com', '$2y$10$TI47tCHaeW.PsE/yGUHciONmthB4R3FsWkMjaAylbMzUGkvePaKYu', 'user', 'active', '2026-02-17 18:34:13'),
(9, 'นนน', 'กก', 'ojop@gmail.com', '$2y$10$DcWEdm.0nucBBTmjXHwrdOqfzNXVxhgAso8NlHBk/ll6vq4jY0HPa', 'user', 'active', '2026-02-17 18:47:31'),
(10, 'น้น้นน', 'ยยย', 'pimnara_klaykaew@555', '$2y$10$Xwad2cRArbw7Tw3N7kDUfei8hX0x6qEYxgDhbP5P/Deja4sC7QjSC', 'user', 'active', '2026-02-17 18:50:25'),
(11, 'ดดดด', 'ดดดดด', 'jjjj@hhh', '$2y$10$og/WZyke5HVbhKWxQxnRMuP9gknn1mUD.HeYinRLqzw2ChLaDNtKK', 'admin', 'active', '2026-02-21 06:48:07'),
(12, 'เกี้ยว', 'น้ำ', 'gg@g.com', '$2y$10$ytInhQUIww3UNCeBvA3bW.Khb/pOlRWfll.yDF6rkpsYCHkinx/FK', 'admin', 'active', '2026-02-21 07:14:07'),
(13, 'ดำ', 'ขาว', 'btpimnara2@gmail.com', '$2y$10$N3fKv/5Fm0n1p7fSI3xtSenkKbpn9BiU3TDkNtnyFru1TB5FeJ1me', 'admin', 'active', '2026-02-22 07:54:59'),
(14, 'po', 'lo', 'nanana@gmail.com', '$2y$10$HFzBHFXip8.SUxxC/6FQXOYAzsKkRz1IIhooJegFLO496C77jK/z.', 'admin', 'active', '2026-03-03 16:01:30');

-- --------------------------------------------------------

--
-- Table structure for table `writer`
--

CREATE TABLE `writer` (
  `author_id` int NOT NULL,
  `user_id` int NOT NULL,
  `pen_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `bio` text COLLATE utf8mb4_general_ci NOT NULL,
  `profile_img` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `contact_line` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `writer`
--

INSERT INTO `writer` (`author_id`, `user_id`, `pen_name`, `bio`, `profile_img`, `contact_line`, `created_at`) VALUES
(1, 0, 'กขค', ',,,', 'default_author.png', '123', '2026-02-13 18:09:56'),
(2, 5, 'สสส', '...', 'default_author.png', '8555', '2026-02-13 18:36:43'),
(3, 10, 'เเมวดำ', '', 'default_author.png', '6544788', '2026-02-17 18:51:27'),
(4, 11, 'ffff', 'ffff', 'default_author.png', 'ffff', '2026-02-21 06:48:28'),
(5, 12, 'สสส', '', 'default_author.png', '555555', '2026-02-21 07:28:19'),
(6, 13, 'สสส', '000', 'default_author.png', '555555', '2026-02-22 10:00:35'),
(7, 14, 'polo', 'hi', 'default_author.png', '@nanana', '2026-03-03 17:14:48');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`),
  ADD KEY `fk_cart_user_v2` (`user_id`),
  ADD KEY `fk_cart_product_v2` (`product_id`);

--
-- Indexes for table `promotions`
--
ALTER TABLE `promotions`
  ADD PRIMARY KEY (`promo_id`);

--
-- Indexes for table `promotion_items`
--
ALTER TABLE `promotion_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_promo` (`promo_id`);

--
-- Indexes for table `register`
--
ALTER TABLE `register`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`review_id`),
  ADD KEY `fk_reviews_product` (`product_id`),
  ADD KEY `fk_reviews_user` (`user_id`);

--
-- Indexes for table `sales_history`
--
ALTER TABLE `sales_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `seller`
--
ALTER TABLE `seller`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `writer`
--
ALTER TABLE `writer`
  ADD PRIMARY KEY (`author_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `promotions`
--
ALTER TABLE `promotions`
  MODIFY `promo_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `promotion_items`
--
ALTER TABLE `promotion_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `register`
--
ALTER TABLE `register`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `review_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `sales_history`
--
ALTER TABLE `sales_history`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `seller`
--
ALTER TABLE `seller`
  MODIFY `product_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `writer`
--
ALTER TABLE `writer`
  MODIFY `author_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `promotion_items`
--
ALTER TABLE `promotion_items`
  ADD CONSTRAINT `fk_promo` FOREIGN KEY (`promo_id`) REFERENCES `promotions` (`promo_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
