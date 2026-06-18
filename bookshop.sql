-- phpMyAdmin SQL Dump
-- version 4.6.4
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jan 08, 2026 at 04:53 AM
-- Server version: 5.7.15-log
-- PHP Version: 7.0.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bookshop`
--

-- --------------------------------------------------------

--
-- Table structure for table `account`
--

CREATE TABLE `account` (
  `id_account` int(50) NOT NULL,
  `username_account` varchar(40) DEFAULT NULL,
  `email_account` varchar(40) DEFAULT NULL,
  `password_account` varchar(97) DEFAULT NULL,
  `salt_account` varchar(256) DEFAULT NULL,
  `role_account` varchar(6) DEFAULT NULL,
  `image_account` varchar(50) DEFAULT NULL,
  `login_count_account` int(1) NOT NULL,
  `lock_account` int(1) NOT NULL,
  `ban_account` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `account`
--

INSERT INTO `account` (`id_account`, `username_account`, `email_account`, `password_account`, `salt_account`, `role_account`, `image_account`, `login_count_account`, `lock_account`, `ban_account`) VALUES
(1, 'admin2', 'admin@test.com', '$2y$10$3nFK81pmEVsNC4IXHsKJKunauMXmvE6GiAEpBnPH8fDgleohbOu2u', '11d9aa4e19cd3b6edd19b54d6092a661', 'admin', 'default_images_account.jpg', 0, 0, NULL),
(2, 'admin2', 'admin@gmail.com', '$2y$10$1hV7zsNCwBJAesK.dxPCSeJe/jN5fv1zrbShUQkmYFfQHN3OXcSkW', '4fa28152572641e922b25cd285c08b23', 'admin', 'default_images_account.jpg', 0, 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `book`
--

CREATE TABLE `book` (
  `book_ID` int(3) NOT NULL,
  `book_NAME` varchar(50) NOT NULL,
  `book_price` double NOT NULL,
  `category_ID` int(2) NOT NULL,
  `book_img` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `book`
--

INSERT INTO `book` (`book_ID`, `book_NAME`, `book_price`, `category_ID`, `book_img`) VALUES
(1, 'Linux for Beginners', 200, 1, 'image/001.jpg'),
(2, 'Insight PHP ฉบับสมบูรณ์', 109, 1, 'image/002.jpg'),
(3, 'การเขียนโปรเเกรมด้วย Python ฉบับพื้นฐาน', 89, 1, 'image/003.jpg'),
(4, 'SketchUp 2024 Professional Guide', 150, 1, 'image/004.jpg'),
(5, 'AI Tools คู่มือปฏิบัติการสำหรับคนยุคใหม่\n', 149, 1, 'image/005.jpg'),
(6, 'ชุดคดีฆาตกรรมในคฤหาสน์นาฬิกา เล่ม 1-2\n', 299, 2, 'image/006.jpg'),
(7, 'เรื่องเล่าพิสดารของเหล่าเด็กสาวผู้ถอดกระดูก\n', 319, 2, 'image/007.jpg'),
(8, 'ฆาตกรกางเขนคู่ (The Crucifix Killer)\n', 249, 2, 'image/008.jpg'),
(9, 'ความลับของเฮาส์เมด\n', 239, 2, 'image/009.jpg'),
(10, 'EGO IS THE ENEMY ตัวคุณคือศัตรู\n', 169, 2, 'image/010.jpg'),
(11, 'BLUE LOCK ขังดวลแข้ง เล่ม 1\n', 133, 3, 'image/011.jpg'),
(12, 'BLUE LOCK ขังดวลแข้ง เล่ม 3\n', 133, 3, 'image/012.jpg'),
(13, 'เรเลียนา พระเอกของฉันเป็นท่านดยุก เล่ม 7 (Mg)\n', 270, 3, 'image/013-1.jpg'),
(14, 'เรเลียนา พระเอกของฉันเป็นท่านดยุก เล่ม 1 (Mg)\n', 250, 3, 'image/014-1.jpg'),
(15, 'เรเลียนา พระเอกของฉันเป็นท่านดยุก เล่ม 12(Mg)\n', 270, 3, 'image/015.jpg'),
(16, '86 (เอทตี้ซิกซ์) เล่ม 1 (LN)\n', 250, 4, 'image/016.jpg'),
(17, '86 (เอทตี้ซิกซ์) เล่ม 4 (LN)\n', 260, 4, 'image/017.jpg'),
(18, '86 -เอทตี้ซิกซ์- Alter เล่ม 1 (LN)\n', 260, 4, 'image/018.jpg'),
(19, '86 (เอทตี้ซิกซ์) เล่ม 5 (LN)\n', 270, 4, 'image/019.jpg'),
(20, 'ใครฆ่าผู้กล้า (LN)\n', 251, 4, 'image/020.jpg'),
(21, 'ตะลุยโจทย์คณิตฯ พิชิตสอบเข้า ม.1 โรงเรียนดัง', 265, 5, 'image/021.jpg'),
(22, 'แกรมมาร์ภาษาอังกฤษฉบับครบจบในเล่มเดียว\n', 379, 5, 'image/022.jpg'),
(23, 'วิทยาศาสตร์กิฟเตด ม.3\n', 265, 5, 'image/023.jpg'),
(24, 'Quick สอบเข้าม.1 ครบ 5 วิชาหลัก โรงเรียนดังทั่วประ', 284, 5, 'image/024.jpg'),
(25, 'ตะลุยโจทย์สอบเข้า ม.4 เตรียมอุดมฯ และเครือสาธิตฯ', 269, 5, 'image/025.jpg'),
(26, 'Home Expert Vol.1 รอบรู้เรื่องบ้าน\n', 256, 6, 'image/026.jpg'),
(27, 'Home Expert Vol.02 สารพันปัญหา บ้านและการซ่อมแซม\n', 256, 6, 'image/027.jpg'),
(28, 'Cafe design Handbook\n', 449, 6, 'image/028.jpg'),
(29, 'ปลูกไม้ผลทำเงิน Money Making Orchards\n', 490, 6, 'image/029.jpg'),
(30, 'ระบบให้น้ำในสวน (บาร์ใหม่)\n', 292, 6, 'image/030.jpg'),
(31, 'The New Happinessต่อไปนี้...ฉันจะมีความสุข\n', 315, 7, 'image/031.jpg'),
(32, 'จิตวิทยาสายดาร์ก\n', 212, 7, 'image/032.jpg'),
(33, 'เปลี่ยนตัวเองให้คนยอมรับ (ปกใหม่)\n', 265, 7, 'image/033.jpg'),
(34, 'พระญี่ปุ่นบอกว่าโกรธคือโง่ โมโหทำไมโยม\n', 213, 7, 'image/034.jpg'),
(35, 'เลิกยึกยักแล้วทำซะที\n', 250, 7, 'image/035.jpg'),
(36, 'เหล่าหนูน้อยไอศกรีม (ปกอ่อน)\n', 139, 8, 'image/036.jpg'),
(37, 'MY LITTLE PONYสนุกกับภาพระบายสีและเกม\n', 33, 8, 'image/037.jpg'),
(38, 'บ้านตอไม้กับเจ้าแมวน้อย (ปกแข็ง)\n', 274, 8, 'image/038.jpg'),
(39, 'ฉันพร้อมบินแล้วจ้ะ\n', 166, 8, 'image/039.jpg'),
(40, 'เพื่อนซี้ในป่าใหญ่, นิทานเด็ก, หนังสือภาพ', 261, 8, 'image/040.jpg'),
(41, 'ปีศาจยามวิกาล\n', 123, 9, 'image/041.jpg'),
(42, 'Bloodborne:บลัดบอร์น จุดดับแห่งนิทรา\n', 318, 9, 'image/042.jpg'),
(43, 'ยุคเรืองอำนาจแห่งมังกร (ปกแข็ง)\n', 1435, 9, 'image/043.jpg'),
(44, 'เทพพยากรณ์ผู้ซ่อนเร้น ชุด APOLLO(ปกใหม่)\n', 355, 9, 'image/044.jpg'),
(45, 'อัคคีและโลหิต 1.1 (บาร์ใหม่)\n', 375, 9, 'image/045.jpg'),
(46, 'มุมมองนักอ่านพระเจ้า เล่ม 1 (พิมพ์ใหม่)\n', 300, 10, 'image/046.jpg'),
(47, 'มุมมองนักอ่านพระเจ้า เล่ม 23 (เล่มจบ)\n', 250, 10, 'image/047.jpg'),
(48, 'เวทมนตร์ของผู้กลับมาต้องไม่ธรรมดา 5\n', 390, 10, 'image/048.jpg'),
(49, 'เวทมนตร์ของผู้กลับมาต้องไม่ธรรมดา 8 จบ\n', 425, 10, 'image/049.jpg'),
(50, 'มุมมองนักอ่านพระเจ้า เล่ม 13\n', 170, 10, 'image/050.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `category_ID` int(2) NOT NULL,
  `category_NAME` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`category_ID`, `category_NAME`) VALUES
(1, '000'),
(2, '100'),
(3, '200'),
(4, '300'),
(5, '400'),
(6, '500'),
(7, '600'),
(8, '700'),
(9, '800'),
(10, '900');

-- --------------------------------------------------------

--
-- Table structure for table `order_detail`
--

CREATE TABLE `order_detail` (
  `order_ID` int(13) NOT NULL,
  `book_ID` int(3) NOT NULL,
  `book_price` double NOT NULL,
  `quantity` int(3) NOT NULL,
  `detail_id` int(13) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `order_detail`
--

INSERT INTO `order_detail` (`order_ID`, `book_ID`, `book_price`, `quantity`, `detail_id`) VALUES
(1603527918, 50, 365, 1, 1),
(1603528048, 50, 365, 1, 2),
(1603529429, 49, 213, 1, 3),
(1603529508, 49, 213, 1, 4),
(1603529748, 49, 213, 1, 5),
(1603529793, 49, 213, 1, 6),
(1603530414, 49, 213, 1, 7),
(1603782547, 1, 200, 1, 8),
(1603782547, 6, 299, 1, 9),
(1767687809, 50, 308, 5, 10);

-- --------------------------------------------------------

--
-- Table structure for table `_order`
--

CREATE TABLE `_order` (
  `order_ID` int(13) NOT NULL,
  `customer_NAME` varchar(50) NOT NULL,
  `customer_TEL` varchar(15) NOT NULL,
  `customer_email` varchar(50) NOT NULL,
  `customer_ADD` varchar(120) NOT NULL,
  `post_type` varchar(1) NOT NULL,
  `order_total` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `_order`
--

INSERT INTO `_order` (`order_ID`, `customer_NAME`, `customer_TEL`, `customer_email`, `customer_ADD`, `post_type`, `order_total`) VALUES
(1603529793, 'นางสาวชัญญาทิพย์ ลำจวน', '0922819341', 'chanyathip.lum@gmail.com', '77/14', '1', 213),
(1603530414, 'นางสาวชัญญาทิพย์ ลำจวน', '0922819341', 'chanyathip.lum@gmail.com', '77/14', '1', 213),
(1603782547, 'นายธนากร เมฆพันธ์', '0922819341', 'chanyathip.lum@gmail.com', '1981 ม.2', '2', 499);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `account`
--
ALTER TABLE `account`
  ADD PRIMARY KEY (`id_account`);

--
-- Indexes for table `book`
--
ALTER TABLE `book`
  ADD PRIMARY KEY (`book_ID`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`category_ID`);

--
-- Indexes for table `order_detail`
--
ALTER TABLE `order_detail`
  ADD PRIMARY KEY (`detail_id`);

--
-- Indexes for table `_order`
--
ALTER TABLE `_order`
  ADD PRIMARY KEY (`order_ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `account`
--
ALTER TABLE `account`
  MODIFY `id_account` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `book`
--
ALTER TABLE `book`
  MODIFY `book_ID` int(3) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;
--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `category_ID` int(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
--
-- AUTO_INCREMENT for table `order_detail`
--
ALTER TABLE `order_detail`
  MODIFY `detail_id` int(13) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
--
-- AUTO_INCREMENT for table `_order`
--
ALTER TABLE `_order`
  MODIFY `order_ID` int(13) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1603782548;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
