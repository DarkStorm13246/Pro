-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 10, 2025 at 06:14 PM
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
-- Database: `project_01`
--

-- --------------------------------------------------------

--
-- Table structure for table `advisor_requests`
--

CREATE TABLE `advisor_requests` (
  `request_id` int(11) NOT NULL,
  `group_id` int(11) NOT NULL,
  `pj_id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `status` varchar(20) DEFAULT 'รอดำเนินการ',
  `request_desc` text DEFAULT NULL,
  `request_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `advisor_requests`
--

INSERT INTO `advisor_requests` (`request_id`, `group_id`, `pj_id`, `teacher_id`, `status`, `request_desc`, `request_date`) VALUES
(1, 5, 10, 2, 'ไม่อนุมัติ', 'ทดลอง', '2025-07-21 16:45:26'),
(2, 5, 10, 2, 'ไม่อนุมัติ', 'ทดลองต่อ', '2025-07-21 16:50:22'),
(3, 5, 10, 2, 'อนุมัติ', 'รับหน่อบ', '2025-07-21 17:10:16'),
(4, 5, 10, 2, 'อนุมัติ', 'หฟกฟก', '2025-07-21 17:13:03'),
(5, 5, 10, 2, 'อนุมัติ', 'ผฟ', '2025-07-21 17:16:52'),
(6, 5, 10, 2, 'อนุมัติ', 'กดหฟด', '2025-07-21 17:21:01'),
(7, 5, 10, 2, 'อนุมัติ', 'กดหก', '2025-07-22 20:23:44'),
(8, 6, 11, 2, 'อนุมัติ', 'eddq', '2025-07-30 10:55:22'),
(9, 7, 12, 35, 'อนุมัติ', 'อาจารย์รับหน่อยครับ', '2025-07-30 11:06:16'),
(10, 7, 12, 36, 'รอดำเนินการ', 'ระบบจัดการหอพัก', '2025-07-30 12:56:40'),
(11, 8, 13, 35, 'อนุมัติ', 'hesgdhg', '2025-07-30 16:22:42'),
(12, 4, 14, 2, 'อนุมัติ', 'adwad', '2025-08-23 21:22:24'),
(13, 4, 14, 2, 'อนุมัติ', 'uillyl', '2025-08-23 21:25:42'),
(14, 7, 12, 2, 'อนุมัติ', 'ระบบจัดการ', '2025-08-24 21:21:41'),
(15, 9, 15, 2, 'อนุมัติ', 'ไฟกฟก', '2025-08-24 21:34:05'),
(16, 9, 15, 2, 'รอดำเนินการ', 'awdads', '2025-09-08 21:06:10'),
(17, 9, 15, 2, 'รอดำเนินการ', 'ไฟดไไดฟ', '2025-09-10 21:06:40');

-- --------------------------------------------------------

--
-- Table structure for table `calendar`
--

CREATE TABLE `calendar` (
  `calendar_id` int(255) NOT NULL,
  `text` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `calendar`
--

INSERT INTO `calendar` (`calendar_id`, `text`, `date`, `time`) VALUES
(33, '535212313', '2025-09-06', '2025-09-10 11:03:13'),
(35, '147852369', '2025-09-30', '2025-09-10 11:13:41');

-- --------------------------------------------------------

--
-- Table structure for table `group`
--

CREATE TABLE `group` (
  `g_id` int(11) NOT NULL,
  `groupname` varchar(255) NOT NULL,
  `create` date NOT NULL,
  `status` varchar(11) NOT NULL,
  `teacher_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `group`
--

INSERT INTO `group` (`g_id`, `groupname`, `create`, `status`, `teacher_id`) VALUES
(4, 'มด1', '2025-07-10', 'มีที่ปรึกษา', 2),
(7, 'มดดำ', '2025-07-30', 'มีที่ปรึกษา', 2),
(8, 'มดเเดง', '2025-07-30', 'มีที่ปรึกษา', 35),
(9, 'มดเขียว', '2025-08-24', 'มีที่ปรึกษา', 2),
(10, 'ระบบจัดการหอพัก', '2025-09-08', 'active', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `project`
--

CREATE TABLE `project` (
  `pj_id` int(11) NOT NULL,
  `project_file` varchar(255) NOT NULL,
  `group1_id` varchar(255) NOT NULL,
  `datetime` timestamp NOT NULL DEFAULT current_timestamp(),
  `project_name` varchar(255) DEFAULT NULL,
  `project_desc` text DEFAULT NULL,
  `doc_type` varchar(50) DEFAULT NULL,
  `chapter_no` int(11) DEFAULT NULL,
  `approve_status` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `project`
--

INSERT INTO `project` (`pj_id`, `project_file`, `group1_id`, `datetime`, `project_name`, `project_desc`, `doc_type`, `chapter_no`, `approve_status`) VALUES
(9, '../../upload/1752167148_บทที่ 4  ระบบโครงงานนักศึกษาด้านเทคโนโลยีสารสนเทศ.docx', '1', '2025-07-10 17:05:48', 'ระบบจัดการ', 'ไฟกหก', NULL, NULL, NULL),
(10, '../upload/1753087086_ระบบโครงงานนักศึกษาด้านเทคโนโลยีสารสนเท-1.pdf', '5', '2025-07-21 08:38:06', 'ระบบจัดการ', '-', NULL, NULL, 'not_pass'),
(11, '../upload/1753847712_65-40-654230011-ผลงานนำเสนอสินค้า.pdf', '6', '2025-07-30 03:55:12', 'dfdf', 'erwr', NULL, NULL, 'not_pass'),
(12, '../upload/1753848353_65-40-654230011-ผลงานนำเสนอสินค้า.pdf', '7', '2025-07-30 04:05:53', 'ระบบจัดการหอพัก', 'ระบบจัดการหอพัก', NULL, NULL, 'pass'),
(13, '../upload/1753867349_ใบงาน-Microsoft-Excel-365.docx', '8', '2025-07-30 09:22:29', 'ระบบ IOT', 'efdf', NULL, NULL, NULL),
(14, '../upload/1755958936_PMN-2.pdf', '4', '2025-08-23 14:22:16', 'it', 'awdsd', NULL, NULL, 'not_pass'),
(15, '../upload/1756046039_PMN-2.pdf', '9', '2025-08-24 14:33:59', 'ระบบพัฒนา', 'ฟไกฟก', NULL, NULL, 'pass'),
(16, '../upload/1756046202_PMN-2.pdf', '9', '2025-08-24 14:36:42', 'ระบบพัฒนา (หัวข้อ)', '่วีวรร', 'หัวข้อ', NULL, 'pass'),
(17, '../upload/1756046205_PMN-2.pdf', '9', '2025-08-24 14:36:45', 'ระบบพัฒนา (หัวข้อ)', '่วีวรร', 'หัวข้อ', NULL, 'pass'),
(18, '../upload/1756046265_ตัวอย่างนโยบาย (1).PDF', '9', '2025-08-24 14:37:45', 'ระบบพัฒนา (บทที่ 1)', 'รสัรส', 'บท', 1, 'pass'),
(19, '../upload/1756047268_แบบสอบถามเพื่อหาคุณภาพ (1).pdf', '9', '2025-08-24 14:54:28', 'ระบบพัฒนา (บทที่ 2)', 'พเหเหดำหด', 'บท', 2, 'pass'),
(20, '../upload/1756047371_ตัวอย่างนโยบาย (1).PDF', '9', '2025-08-24 14:56:11', 'ระบบพัฒนา (บทที่ 3)', 'gncnxn', 'บท', 3, 'pass'),
(21, '../upload/1756047601_chap_3.pdf', '7', '2025-08-24 15:00:01', 'ระบบจัดการหอพัก (บทที่ 1)', '.', 'บท', 1, 'pass'),
(22, '../upload/1756266849_65-ch-6-การป้องกันทางกายภาพ.pdf', '7', '2025-08-27 03:54:09', 'ระบบจัดการหอพัก (บทที่ 2)', '....', 'บท', 2, 'not_pass'),
(23, '../upload/1756266943_65-ch-2 การวางแผนและจัดการระบบความปลอดภัยในระบบฐานข้อมูล.pdf', '7', '2025-08-27 03:55:43', 'ระบบจัดการหอพัก (บทที่ 2)', '.', 'บท', 2, 'pass'),
(24, '../upload/1756267301_65-40 654230011-Laws-คำถามทบทวนบทที่ 6.pdf', '7', '2025-08-27 04:01:41', 'ระบบจัดการหอพัก (บทที่ 3)', '.', 'บท', 3, 'pass'),
(25, '../upload/1756267365_65-40 653230011-Laws-คำถามทบทวนบทที่ 3.pdf', '7', '2025-08-27 04:02:45', 'ระบบจัดการหอพัก (บทที่ 5)', '.', 'บท', 5, 'pass'),
(26, '../upload/1756280844_chap2_patterns.pdf', '9', '2025-08-27 07:47:24', 'ระบบพัฒนา (บทที่ 5)', '.', 'บท', 5, 'pass'),
(27, '../upload/1756280948_chap2_patterns.pdf', '9', '2025-08-27 07:49:08', 'ระบบพัฒนา (บทที่ 4)', '.', 'บท', 4, 'pass'),
(28, '../upload/1756646732_65-40-654230007.pdf', '4', '2025-08-31 13:25:32', 'it (บทที่ )', 'awdasd', 'บท', NULL, 'pass'),
(29, '../upload/1756646823_65-40-654230007.pdf', '4', '2025-08-31 13:27:03', 'it (บทที่ 2)', 'awdad', 'บท', 2, 'pass'),
(30, '../upload/1756647172_65-40-654230007.pdf', '4', '2025-08-31 13:32:52', 'it (บทที่ 1)', 'ฟดหด', 'บท', 1, 'pass'),
(31, '../upload/1756647298_นำเสนออุปกรณ์ป้องกันทุ่นระเบิด PMN2.pdf', '4', '2025-08-31 13:34:58', 'it (บทที่ 3)', 'ฟหกฟหก', 'บท', 3, 'pass'),
(32, '../upload/1756647432_นำเสนออุปกรณ์ป้องกันทุ่นระเบิด PMN2.pdf', '4', '2025-08-31 13:37:12', 'it (บทที่ 4)', 'ฟไกหก', 'บท', 4, 'pass'),
(33, '../upload/1756647472_นำเสนออุปกรณ์ป้องกันทุ่นระเบิด PMN2.pdf', '4', '2025-08-31 13:37:52', 'it (บทที่ 5)', 'ฟหกฟหกไฟ', 'บท', 5, 'pass'),
(34, '../upload/1756647499_ตัวอย่างนโยบาย (1).PDF', '4', '2025-08-31 13:38:19', 'it (บทที่ 5)', 'ฟหกฟห', 'บท', 5, 'pass'),
(35, '../upload/1756647722_นำเสนออุปกรณ์ป้องกันทุ่นระเบิด PMN2.pdf', '4', '2025-08-31 13:42:02', 'it (บทที่ 1)', 'ฟหกฟหก', 'บท', 1, 'pass'),
(36, '../upload/1756647799_แบบสอบถามเพื่อหาคุณภาพ.pdf', '4', '2025-08-31 13:43:19', 'it (บทที่ 1)', 'ฟกห', 'บท', 1, 'pass'),
(37, '../upload/1756648028_แบบสอบถามเพื่อหาคุณภาพ.pdf', '4', '2025-08-31 13:47:08', 'it (บทที่ 5)', 'ฟหกหฟกห', 'บท', 5, 'pass'),
(38, '../upload/1757340363_แบบสอบถามเพื่อหาคุณภาพ (1).pdf', '9', '2025-09-08 14:06:03', 'ระบบพัฒนา', 'awda', NULL, NULL, 'pass'),
(39, '../upload/1757343618_บทพูดสัมนา.pdf', '7', '2025-09-08 15:00:18', 'ระบบจัดการหอพัก (IT01-แบบขอสอบหัวข้อโครงงาน)', '222', 'IT01-แบบขอสอบหัวข้อโครงงาน', NULL, 'pass');

-- --------------------------------------------------------

--
-- Table structure for table `project_feedback`
--

CREATE TABLE `project_feedback` (
  `feedback_id` int(11) NOT NULL,
  `pj_id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `feedback_text` text DEFAULT NULL,
  `feedback_file` varchar(255) DEFAULT NULL,
  `feedback_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `project_feedback`
--

INSERT INTO `project_feedback` (`feedback_id`, `pj_id`, `teacher_id`, `feedback_text`, `feedback_file`, `feedback_date`) VALUES
(1, 10, 2, 'ยังไม่ดี', 'upload/feedback_files/68872fed401bf_1753087086_ระบบโครงงานนักศึกษาด้านเทคโนโลยีสารสนเท-1.pdf', '2025-07-28 15:08:13'),
(2, 10, 2, 'ไม่ผ่าน', 'upload/feedback_files/6887321e56d16_1753087086_ระบบโครงงานนักศึกษาด้านเทคโนโลยีสารสนเท-1.pdf', '2025-07-28 15:17:34'),
(3, 10, 2, 'กลับไปแก้ไขเพิ่ม', 'upload/feedback_files/688734f0e419c_1753087086_ระบบโครงงานนักศึกษาด้านเทคโนโลยีสารสนเท-1.pdf', '2025-07-28 15:29:36'),
(4, 13, 35, 'gjsdgjk', NULL, '2025-07-30 16:23:33'),
(5, 25, 2, 'ยังไม่ดี', 'upload/feedback_files/68b456f7879d5_65-40 654230011.pdf', '2025-08-31 21:06:47');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(255) NOT NULL,
  `student_id` varchar(255) NOT NULL COMMENT '255',
  `fullname` varchar(255) DEFAULT NULL COMMENT '255',
  `password` varchar(255) NOT NULL COMMENT '255',
  `level` int(11) NOT NULL COMMENT 'role',
  `project_id` varchar(255) DEFAULT NULL,
  `group_id` varchar(11) DEFAULT NULL,
  `create_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(22) DEFAULT NULL,
  `profile_img` varchar(400) DEFAULT NULL,
  `class` varchar(22) DEFAULT NULL,
  `teacher_id` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `student_id`, `fullname`, `password`, `level`, `project_id`, `group_id`, `create_date`, `email`, `phone`, `profile_img`, `class`, `teacher_id`) VALUES
(1, '000', 'Beer 01', '$2y$10$c2vV5pdjUtkGTAmnE21GsegXIKOR/LYh4mGT3f.hGThYwwkzuUOmW', 0, NULL, NULL, '2025-07-09 16:44:11', 'beer@beer', NULL, NULL, '', ''),
(2, '654230007', 'Thanawat Jibsamarnboon7', '$2y$10$QxtC3RgHniTWTURNA7BR7OitkuTqL8kfaV2sDUMj.rPyjh/jsTNQa', 1, NULL, NULL, '2025-07-09 16:49:15', 'b@b', '0627818899', 'uploads/1756048401_b19e75cf-8141-4184-9256-0d4b1b76ee85.jpg', '', ''),
(16, '0000', 'ธนวัฒน์ ผ่องเพรช', '$2y$10$ie2TdQE7M3LaxjLGt6NVV.vPJFfP0OgmDqvYbcI9eOUqLV34BNSbK', 1, NULL, NULL, '2025-07-10 14:58:55', NULL, NULL, '', NULL, ''),
(30, '04', 'dasd', '$2y$10$TqSaxJ9ITicmRMzrLb579eDzG69He13AbR1.X.2w6UPk.HvJwaVOS', 2, NULL, '4', '2025-07-10 16:28:56', NULL, NULL, '', NULL, ''),
(31, '05', 'fefaw', '$2y$10$FFL0ppKtFPN5GIw9kzwh6e/a..vFDoWKGSJzeF7DnmfAirRVcoktm', 2, NULL, '4', '2025-07-10 16:41:00', NULL, NULL, '', NULL, ''),
(32, '06', 'awdsd', '$2y$10$CTiDnjZvSf2L4lEDZ9NdnuveHGv1aFTb8.GVgHqxpWgbRuPxb31U6', 2, NULL, '4', '2025-07-10 16:41:19', NULL, NULL, '', NULL, ''),
(33, '654230000', 'ทิพพา แดนสว่าง', '$2y$10$DdJcOAH.F/B23hN0rG8y0evY9QQqr9sl26NSFpoBQZyTIO8Q1UAum', 2, NULL, '5', '2025-07-11 07:51:18', NULL, NULL, '', NULL, ''),
(34, '654230001', 'ทิพพา แดนมืด', '$2y$10$w0K3x1Y76YLhumka1f31Y.SAh/1od0a1lyxVE9BPEENF5s/.BcwxG', 2, NULL, '6', '2025-07-15 13:45:20', NULL, NULL, '', NULL, ''),
(35, '111', 'พิชยา สุขปลั่ง', '$2y$10$RYA/OB4ulMiZRa8rmAsvaeRAABF9cla0EAmdJyCJymYF79BqJ3NTG', 1, NULL, NULL, '2025-07-30 04:00:26', NULL, NULL, '', NULL, ''),
(36, '222', 'ศุภกฤษ นาคป้อมฉิน', '$2y$10$Ihs7xr8Tf5jjGBiJPA0Lb.LKTlZBVineLfBVUnBPy4eobcQbYX6Dy', 1, NULL, NULL, '2025-07-30 04:01:23', NULL, NULL, '', NULL, ''),
(37, '654230002', 'นันทกร ศิลปชัย', '$2y$10$1QsnbxM0/pBRIZeEOiBfG.ecWu2vDTBilFgm0d01gnZT.6QDFxRza', 2, NULL, '7', '2025-07-30 04:04:12', '', '', '../uploads/1757515856_PP.jpg', '', ''),
(38, '654230004', 'ธนวัฒน์ จิบสมานบุญ', '$2y$10$B/W3PMxJnzvZ2hq1orSh9eXfsc7Mqhkb7FR.EpbH/wmAnFmHKaadC', 2, NULL, '8', '2025-07-30 09:21:03', NULL, NULL, '', NULL, ''),
(39, '', 'ัีีefasfdafaw', '$2y$10$wNoXzaoqIpHy5w0xcRB0WepO/so6zMz/ygfZ9kdwtcXDViRJa2sl2', 1, NULL, NULL, '2025-08-23 14:57:46', 'Man@Man', NULL, '', NULL, ''),
(40, '654230050', 'ธนวัฒน์ ผ่องเเพร', '$2y$10$TXy/juwxLfM6IR7Xztzfq.BIIx2dZ2q2A9oCXi8Ig98CLNVgUC78.', 2, NULL, '9', '2025-08-24 14:03:15', '', '', '', '', ''),
(41, '', 'Jaturapat Polrob', '$2y$10$Zc7q4gnHj2L8aM2sBkCexunvEriSRJgFDsH0CJZh7MpAKc2aUUesK', 1, NULL, NULL, '2025-09-08 14:10:16', 'admin@example.com', '0987439887', '', NULL, ''),
(42, '654230018', '654230018', '$2y$10$wqtrDAF5I.oNNbhGAsA42.wiKIjU.J1uBTfPiTgN691hIvcb3tQNS', 2, NULL, '10', '2025-09-08 14:11:33', '', NULL, '', NULL, ''),
(43, '', 'นาย นาง นางสาว', '$2y$10$VWdMzgXwnq/51osJVBGh.Oh29KKA4KRDgpFaX/lzluqnm30wwMehC', 1, NULL, NULL, '2025-09-10 14:43:11', 'p@p', '', '../uploads/profiles/68c18f89974ba.png', NULL, ''),
(44, '', 'gesgfasf', '$2y$10$s.LARv2kPrnCdlzXyTLGUuJT/ISifThFbh8sxDBwGW3kmqrpcJkzi', 1, NULL, NULL, '2025-09-10 14:48:02', 'k@k', '', '../uploads/profiles/68c18ffb32170.png', NULL, '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `advisor_requests`
--
ALTER TABLE `advisor_requests`
  ADD PRIMARY KEY (`request_id`);

--
-- Indexes for table `calendar`
--
ALTER TABLE `calendar`
  ADD PRIMARY KEY (`calendar_id`);

--
-- Indexes for table `group`
--
ALTER TABLE `group`
  ADD PRIMARY KEY (`g_id`);

--
-- Indexes for table `project`
--
ALTER TABLE `project`
  ADD PRIMARY KEY (`pj_id`);

--
-- Indexes for table `project_feedback`
--
ALTER TABLE `project_feedback`
  ADD PRIMARY KEY (`feedback_id`),
  ADD KEY `pj_id` (`pj_id`),
  ADD KEY `teacher_id` (`teacher_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `advisor_requests`
--
ALTER TABLE `advisor_requests`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `calendar`
--
ALTER TABLE `calendar`
  MODIFY `calendar_id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `group`
--
ALTER TABLE `group`
  MODIFY `g_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `project`
--
ALTER TABLE `project`
  MODIFY `pj_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `project_feedback`
--
ALTER TABLE `project_feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `project_feedback`
--
ALTER TABLE `project_feedback`
  ADD CONSTRAINT `project_feedback_ibfk_1` FOREIGN KEY (`pj_id`) REFERENCES `project` (`pj_id`),
  ADD CONSTRAINT `project_feedback_ibfk_2` FOREIGN KEY (`teacher_id`) REFERENCES `users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
