-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 07, 2022 at 06:37 PM
-- Server version: 10.4.26-MariaDB
-- PHP Version: 7.4.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `raffjong_Raff`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(45) NOT NULL,
  `password` varchar(45) NOT NULL,
  `firstname` varchar(45) NOT NULL,
  `lastname` varchar(45) NOT NULL,
  `telephone` varchar(15) NOT NULL,
  `email` varchar(45) NOT NULL,
  `admin_profile` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `firstname`, `lastname`, `telephone`, `email`, `admin_profile`) VALUES
(2, 'admin', 'admin', 'ณัฐชา', 'ทองสุข', '0987013178', 'admin@gmail.com', 'admin.JPG'),
(3, 'admin2', '123456', 'จอมใจ', 'สายบุญ', '0987013178', 'serorock19@gmail.com', 'A0931629-292D-4454-81CB-0D2BA5BCAC84.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `store_id` int(11) NOT NULL,
  `users_id` int(11) NOT NULL,
  `chairs_id` int(11) NOT NULL,
  `receive_date` date NOT NULL,
  `receive_time` time NOT NULL,
  `booking_status` tinyint(1) NOT NULL,
  `takers_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `store_id`, `users_id`, `chairs_id`, `receive_date`, `receive_time`, `booking_status`, `takers_id`) VALUES
(29, 3, 3, 8, '2565-12-01', '19:00:00', 3, 3),
(30, 2, 3, 5, '2565-12-02', '20:00:00', 2, 3),
(31, 3, 3, 7, '2565-12-02', '21:00:00', 2, 3),
(32, 1, 3, 1, '2565-12-01', '18:00:00', 3, 3),
(33, 1, 3, 2, '2565-12-01', '19:00:00', 0, 0),
(34, 1, 3, 1, '2565-12-01', '20:00:00', 2, 3),
(35, 2, 3, 6, '2565-12-01', '21:00:00', 3, 3),
(36, 1, 3, 1, '2565-12-01', '19:00:00', 3, 3),
(37, 3, 3, 7, '2565-12-01', '19:00:00', 0, 0),
(38, 2, 3, 5, '2565-12-01', '19:00:00', 0, 3),
(39, 2, 3, 5, '2565-12-01', '20:00:00', 0, 3),
(40, 1, 3, 2, '2565-12-02', '20:00:00', 1, 0),
(41, 1, 3, 3, '2565-12-10', '20:00:00', 1, 0),
(42, 2, 3, 6, '2565-12-03', '21:00:00', 0, 3),
(43, 3, 3, 7, '2565-12-16', '19:00:00', 0, 3),
(44, 3, 3, 7, '2565-12-02', '20:00:00', 3, 8),
(45, 6, 3, 16, '2565-12-01', '20:00:00', 3, 3),
(46, 6, 16, 16, '2565-12-01', '19:00:00', 2, 7),
(47, 2, 15, 6, '2566-12-02', '20:00:00', 0, 0),
(48, 7, 16, 19, '2565-12-01', '19:00:00', 1, 0),
(49, 3, 16, 9, '2565-12-01', '19:00:00', 3, 9),
(50, 6, 15, 17, '2565-12-04', '20:00:00', 0, 0),
(51, 7, 15, 20, '2565-12-02', '20:00:00', 2, 7),
(52, 2, 3, 5, '2565-12-01', '21:00:00', 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `chairs`
--

CREATE TABLE `chairs` (
  `id` int(11) NOT NULL,
  `stores_id` int(11) NOT NULL,
  `chair_type` varchar(150) NOT NULL,
  `chair_amount` int(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `chairs`
--

INSERT INTO `chairs` (`id`, `stores_id`, `chair_type`, `chair_amount`) VALUES
(1, 1, 'โต๊ะ 2 ที่นั่ง', 6),
(2, 1, 'โต๊ะ 4 ที่นั่ง', 8),
(3, 1, 'โต๊ะ 6 ที่นั่ง', 5),
(4, 1, 'โต๊ะ 8 ที่นั่ง', 5),
(5, 2, 'โต๊ะ 2 ที่นั่ง', 5),
(6, 2, 'โต๊ะ 4 ที่นั่ง', 7),
(7, 3, '4 ที่นั่ง', 12),
(8, 3, '8 ที่นั่ง', 7),
(9, 3, '10 ที่นั่ง', 4),
(10, 4, 'โต๊ะ 4 ที่นั่ง', 10),
(11, 4, 'โต๊ะ 6 ที่นั่ง', 5),
(12, 5, 'โต๊ะ 2 ที่นั่ง', 10),
(13, 0, '2 คน', 5),
(14, 0, '5 คน', 5),
(15, 0, '10 คน', 5),
(16, 6, '2 คน', 2),
(17, 6, '5 คน', 5),
(18, 6, '10 คน', 5),
(19, 7, '2 คน', 10),
(20, 7, '5 คน', 4),
(21, 7, '10 คน', 6),
(22, 8, '2 คน', 10),
(23, 8, '5 คน', 8),
(24, 8, '10 คน', 3);

-- --------------------------------------------------------

--
-- Table structure for table `stores`
--

CREATE TABLE `stores` (
  `id` int(11) NOT NULL,
  `store_name` varchar(255) NOT NULL,
  `store_detail` varchar(255) NOT NULL,
  `store_phone` varchar(15) NOT NULL,
  `store_image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `stores`
--

INSERT INTO `stores` (`id`, `store_name`, `store_detail`, `store_phone`, `store_image`) VALUES
(1, 'FLIP Rangsit', 'ร้านเปิด : 18:00 - 00:00\r\nLine: @Fliprangsit\r\nIG: flip_rangsit\r\n', '092 405 0019', 'ดาวน์โหลด.png'),
(2, 'Hashtag Rangsit', 'ร้านเปิดทุกวัน : 18:00 - 00:00\r\n** อายุ 20 ปีบริบูรณ์ขึ้นไปเท่านั้น **', ' 086 667 7704', 'h.png'),
(3, 'Blur', 'เวลาทำการ : เปิดทุกวัน เวลา  18:00 - 23:30\r\nFacebook : Blur ร้านเหล้าเมาหัวทิ่ม\r\nตรวจ ATK ก่อนเข้าร้าน\r\nมีที่จอดรถ', '062 462 6886', 'blur.jpg'),
(6, 'บ้านเพื่อน', 'ร้านชิลล์ แถว ท่องหล่อ', '086 123 4567', '82049556_2776139805835996_8388624514149253120_n.jpg'),
(7, 'Swing Bar', 'ที่อยู่ : ชั้น 6 โฮสเทล Ching Cha เสาชิงช้า ถนนศิริพงษ์ แขวงสำราญราษฎร์ กรุงเทพฯ\r\nเปิดบริการ : 17.00 - 24.00 น.\r\nที่จอดรถ : มี', '063 231 2017', '61483808_442152379896809_7135492901311610880_n.jpg'),
(8, 'OVERSEOUL BKK', 'ที่อยู่ : 3rd fl 1029/12 ถ.พหลโยธิน แขวงสามเสนใน เขตพญาไท กรุงเทพฯ\r\nเปิดบริการ : 16.30 - 21.30 น.\r\nที่จอดรถ : มี', '086 414 6974', 'fb_img_1596116320982.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `takers`
--

CREATE TABLE `takers` (
  `id` int(11) NOT NULL,
  `username` varchar(45) NOT NULL,
  `password` varchar(45) NOT NULL,
  `firstname` varchar(45) NOT NULL,
  `lastname` varchar(45) NOT NULL,
  `telephone` varchar(15) NOT NULL,
  `email` varchar(45) NOT NULL,
  `taker_profile` varchar(255) NOT NULL,
  `taker_citizen` varchar(255) NOT NULL,
  `taker_bookbank` varchar(255) NOT NULL,
  `taker_actives` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `takers`
--

INSERT INTO `takers` (`id`, `username`, `password`, `firstname`, `lastname`, `telephone`, `email`, `taker_profile`, `taker_citizen`, `taker_bookbank`, `taker_actives`) VALUES
(3, 'belly', '1234', 'ธนากร', 'โอภาษี', '0987013178', 'thanakorn.opha@bumail.net', 'imgfacebook.jpg', 'Screenshot_2022-10-27_222622.png', 'BookBank-7.png', 2),
(6, 'Jomjai', '1234', 'จอมใจ', 'สายบุญ', '0949697337', 'pornnapat.suel@bumail.net', '8C757FCF-1626-4034-A24A-B9317D283520.jpg', 'BookBank-7.png', 'imgfacebook.jpg', 1),
(7, 'fang23598', 'Supriya_555', 'สุปรียา', 'สุกุ', '+66850979440', 'fang16477@gmail.com', '01A72ABA-A473-4D25-934D-C1C4B978D84D.jpg', 'fc8d893aac0c08d5fb13529fcef56c29.jpg', '31ccb1f6d2ddaec7fbfc17a90a3f259f.jpg', 2),
(8, 'Parn', '12345', 'Pornnapat', 'Suelueng', '0926785326', 'pornnapat101@gmail.com', '74C2F2A9-13FB-4661-8403-ADACFD09DD29.jpeg', '21326ECF-350C-47B8-BFF4-83B2E2F99B12.jpeg', 'image.jpg', 2),
(9, 'tt', 'tt', 'tttt', 'tt', '0202020', 'tt@tt', 'Untitled.png', 'Untitled.png', 'Untitled.png', 2);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(45) NOT NULL,
  `password` varchar(45) NOT NULL,
  `firstname` varchar(45) NOT NULL,
  `lastname` varchar(45) NOT NULL,
  `telephone` varchar(15) NOT NULL,
  `email` varchar(45) NOT NULL,
  `user_citizen` varchar(255) NOT NULL,
  `user_profile` varchar(255) NOT NULL,
  `user_actives` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `firstname`, `lastname`, `telephone`, `email`, `user_citizen`, `user_profile`, `user_actives`) VALUES
(3, 'sero1', '1234', 'จิรัฐติกาล', 'บุญชุม', '0949697337', 'jiradtigan.boon@bumail.net', '23.jpg', '400B85BB-B681-4E09-A008-AB4CB6CE7354.jpeg', 2),
(13, 'raffjong', '123456', 'raffjong', 'raffjong', '1111', 'raffjong@gmail.com', 'appointmentType-thumb-23954729.png', 'Bart_Simpson_200px.png', 2),
(14, 'fang23598', 'Supriya_555', 'สุปรียา', 'สุกุ', '+66850979440', 'fang16477@gmail.com', '184cdbcba38c9b7a2c1eb3e2efe29ae5.jpg', '01A72ABA-A473-4D25-934D-C1C4B978D84D.jpg', 1),
(15, 'bank1', '123456', 'ธนากร', 'โอภาษี', '0941234568', 'serorock19@gmail.com', 'Screenshot_2022-10-27_222622.png', 'imgfacebook.jpg', 2),
(16, 'suebsak1', '12345678', 'Suebsak', 'S', '1234567890', 'xx@xx.com', 'user_ico.png', 'user_ico.png', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `chairs`
--
ALTER TABLE `chairs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stores`
--
ALTER TABLE `stores`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `takers`
--
ALTER TABLE `takers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `chairs`
--
ALTER TABLE `chairs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `stores`
--
ALTER TABLE `stores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `takers`
--
ALTER TABLE `takers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
