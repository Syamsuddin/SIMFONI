-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:8889
-- Generation Time: Aug 11, 2025 at 01:45 AM
-- Server version: 8.0.40
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `simfoni`
--

-- --------------------------------------------------------

--
-- Table structure for table `access_rights`
--

CREATE TABLE `access_rights` (
  `id` int NOT NULL,
  `level_id` int NOT NULL,
  `menu_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `access_rights`
--

INSERT INTO `access_rights` (`id`, `level_id`, `menu_id`) VALUES
(1, 1, 1),
(2, 1, 2),
(3, 1, 3),
(4, 1, 4),
(5, 1, 5),
(6, 1, 6),
(7, 1, 7),
(8, 1, 10),
(9, 1, 11),
(10, 1, 12),
(11, 1, 13),
(12, 1, 14),
(13, 1, 15),
(14, 1, 16),
(15, 1, 17),
(17, 1, 19),
(18, 1, 20),
(19, 1, 21),
(20, 1, 22),
(21, 1, 23),
(22, 1, 24),
(23, 1, 25),
(24, 1, 26),
(25, 1, 27),
(26, 1, 28),
(27, 1, 29),
(28, 1, 30),
(29, 1, 31),
(30, 1, 32),
(31, 1, 33),
(32, 1, 34),
(33, 1, 35),
(34, 1, 36),
(35, 1, 37),
(36, 1, 38),
(37, 1, 39),
(38, 1, 40),
(39, 1, 41),
(40, 1, 42),
(44, 4, 1),
(45, 4, 6),
(46, 4, 35),
(47, 4, 36),
(48, 4, 37),
(49, 4, 38),
(50, 4, 39),
(51, 4, 7),
(52, 4, 40),
(53, 4, 41),
(54, 4, 42),
(56, 2, 1),
(57, 2, 6),
(58, 2, 35),
(59, 2, 36),
(60, 2, 37),
(61, 2, 38),
(62, 2, 39),
(63, 2, 7),
(64, 2, 40),
(65, 2, 41),
(66, 2, 42),
(68, 2, 5),
(69, 2, 29),
(70, 2, 30),
(71, 2, 31),
(72, 2, 32),
(73, 2, 33),
(74, 2, 34),
(77, 3, 1),
(78, 3, 6),
(79, 3, 35),
(80, 3, 36),
(81, 3, 37),
(82, 3, 38),
(83, 3, 39),
(84, 3, 7),
(85, 3, 40),
(86, 3, 41),
(87, 3, 42),
(89, 3, 3),
(90, 3, 19),
(91, 3, 20),
(92, 3, 21),
(93, 3, 22),
(94, 3, 23),
(130, 4, 4),
(131, 4, 24),
(132, 4, 25),
(133, 4, 26),
(134, 4, 27),
(135, 4, 28),
(136, 5, 7),
(137, 5, 40),
(138, 5, 41),
(139, 5, 43),
(140, 1, 44),
(141, 2, 44),
(142, 3, 44),
(143, 4, 44),
(144, 1, 45),
(145, 2, 45),
(146, 3, 45),
(147, 4, 45),
(148, 1, 47);

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `menu_token` varchar(10) NOT NULL,
  `menu_label` varchar(100) NOT NULL,
  `module_path` varchar(255) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `access_time` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `session_id` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `menu_token`, `menu_label`, `module_path`, `ip_address`, `user_agent`, `access_time`, `session_id`) VALUES
(1, 6, 'syam', 'ek8d9s2v', 'Pengaturan', './page/master/pengaturan.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-03 15:01:10', '8m74eh19cld3rhl820dhd117ur'),
(2, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-03 15:01:16', '8m74eh19cld3rhl820dhd117ur'),
(3, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-03 15:01:18', '8m74eh19cld3rhl820dhd117ur'),
(4, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-03 15:01:21', '8m74eh19cld3rhl820dhd117ur'),
(5, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-03 15:01:23', '8m74eh19cld3rhl820dhd117ur'),
(6, 6, 'syam', 'ek8d9s2v', 'Pengaturan', './page/master/pengaturan.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-03 15:01:25', '8m74eh19cld3rhl820dhd117ur'),
(7, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-03 15:02:18', '8m74eh19cld3rhl820dhd117ur'),
(8, 6, 'syam', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-03 15:03:24', '8m74eh19cld3rhl820dhd117ur'),
(9, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-03 15:03:36', '8m74eh19cld3rhl820dhd117ur'),
(10, 6, 'syam', 'ek8d9s2v', 'Pengaturan', './page/master/pengaturan.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-03 15:03:41', '8m74eh19cld3rhl820dhd117ur'),
(11, 6, 'syam', 'ek8d9s2v', 'Pengaturan', './page/master/pengaturan.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-03 15:06:45', '8m74eh19cld3rhl820dhd117ur'),
(12, 6, 'syam', 'ek8d9s2v', 'Pengaturan', './page/master/pengaturan.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-03 15:06:53', '8m74eh19cld3rhl820dhd117ur'),
(13, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-03 15:06:57', '8m74eh19cld3rhl820dhd117ur'),
(14, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-03 15:07:00', '8m74eh19cld3rhl820dhd117ur'),
(15, 6, 'syam', 'b0w3cpvm', 'Master User', './page/master/masterUser.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-03 15:07:03', '8m74eh19cld3rhl820dhd117ur'),
(16, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-03 15:07:07', '8m74eh19cld3rhl820dhd117ur'),
(17, 6, 'syam', 'n7xv0zpd', 'Master UK', './page/master/masterUK.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-03 15:07:10', '8m74eh19cld3rhl820dhd117ur'),
(18, 6, 'syam', 'u6p3km2c', 'Master UP', './page/master/masterUP.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-03 15:07:13', '8m74eh19cld3rhl820dhd117ur'),
(19, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-03 15:07:17', '8m74eh19cld3rhl820dhd117ur'),
(20, 6, 'syam', 'v4pqw8sj', 'Pembagian OPD Auditor', './page/master/masterJob.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-03 15:07:20', '8m74eh19cld3rhl820dhd117ur'),
(21, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-03 15:07:24', '8m74eh19cld3rhl820dhd117ur'),
(22, 6, 'syam', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-03 15:07:27', '8m74eh19cld3rhl820dhd117ur'),
(23, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-03 15:10:37', '8m74eh19cld3rhl820dhd117ur'),
(24, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-03 15:10:39', '8m74eh19cld3rhl820dhd117ur'),
(25, 6, 'syam', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-03 15:10:42', '8m74eh19cld3rhl820dhd117ur'),
(26, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 08:46:50', 'go0bqj68rot6an42a7o7q2kr0b'),
(27, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 08:46:54', 'go0bqj68rot6an42a7o7q2kr0b'),
(28, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 08:55:44', 'go0bqj68rot6an42a7o7q2kr0b'),
(29, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:01:24', 'go0bqj68rot6an42a7o7q2kr0b'),
(30, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:07:11', 'go0bqj68rot6an42a7o7q2kr0b'),
(31, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:07:29', 'go0bqj68rot6an42a7o7q2kr0b'),
(32, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:07:55', 'go0bqj68rot6an42a7o7q2kr0b'),
(33, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:08:17', 'go0bqj68rot6an42a7o7q2kr0b'),
(34, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:12:07', 'go0bqj68rot6an42a7o7q2kr0b'),
(35, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:12:24', 'go0bqj68rot6an42a7o7q2kr0b'),
(36, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:12:36', 'go0bqj68rot6an42a7o7q2kr0b'),
(37, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:13:09', 'go0bqj68rot6an42a7o7q2kr0b'),
(38, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:18:15', 'go0bqj68rot6an42a7o7q2kr0b'),
(39, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:18:37', 'go0bqj68rot6an42a7o7q2kr0b'),
(40, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:18:55', 'go0bqj68rot6an42a7o7q2kr0b'),
(41, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:19:17', 'go0bqj68rot6an42a7o7q2kr0b'),
(42, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:19:27', 'go0bqj68rot6an42a7o7q2kr0b'),
(43, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:20:28', 'go0bqj68rot6an42a7o7q2kr0b'),
(44, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:20:58', 'go0bqj68rot6an42a7o7q2kr0b'),
(45, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:21:00', 'go0bqj68rot6an42a7o7q2kr0b'),
(46, 6, 'syam', 'ek8d9s2v', 'Pengaturan', './page/master/pengaturan.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:21:11', 'go0bqj68rot6an42a7o7q2kr0b'),
(47, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:21:26', 'go0bqj68rot6an42a7o7q2kr0b'),
(48, 6, 'syam', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:21:33', 'go0bqj68rot6an42a7o7q2kr0b'),
(49, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:21:43', 'go0bqj68rot6an42a7o7q2kr0b'),
(50, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:21:45', 'go0bqj68rot6an42a7o7q2kr0b'),
(51, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:21:48', 'go0bqj68rot6an42a7o7q2kr0b'),
(52, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:21:52', 'go0bqj68rot6an42a7o7q2kr0b'),
(53, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:21:57', 'go0bqj68rot6an42a7o7q2kr0b'),
(54, 6, 'syam', 'v4pqw8sj', 'Pembagian OPD Auditor', './page/master/masterJob.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:22:13', 'go0bqj68rot6an42a7o7q2kr0b'),
(55, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:22:31', 'go0bqj68rot6an42a7o7q2kr0b'),
(56, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:27:18', 'go0bqj68rot6an42a7o7q2kr0b'),
(57, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:27:18', 'go0bqj68rot6an42a7o7q2kr0b'),
(58, 6, 'syam', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:27:22', 'go0bqj68rot6an42a7o7q2kr0b'),
(59, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:29:00', 'go0bqj68rot6an42a7o7q2kr0b'),
(60, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:29:03', 'go0bqj68rot6an42a7o7q2kr0b'),
(61, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:29:07', 'go0bqj68rot6an42a7o7q2kr0b'),
(62, 6, 'syam', 'n7xv0zpd', 'Master UK', './page/master/masterUK.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:29:10', 'go0bqj68rot6an42a7o7q2kr0b'),
(63, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:29:54', 'go0bqj68rot6an42a7o7q2kr0b'),
(64, 6, 'syam', 'n7xv0zpd', 'Master Form UK', './page/master/masterUK.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:29:57', 'go0bqj68rot6an42a7o7q2kr0b'),
(65, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:30:02', 'go0bqj68rot6an42a7o7q2kr0b'),
(66, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:30:08', 'go0bqj68rot6an42a7o7q2kr0b'),
(67, 6, 'syam', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:30:14', 'go0bqj68rot6an42a7o7q2kr0b'),
(68, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:34:12', 'go0bqj68rot6an42a7o7q2kr0b'),
(69, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:34:15', 'go0bqj68rot6an42a7o7q2kr0b'),
(70, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:34:23', 'go0bqj68rot6an42a7o7q2kr0b'),
(71, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:34:44', 'go0bqj68rot6an42a7o7q2kr0b'),
(72, 19, 'uk_23', 'f7xw2mzn', 'RHAS', './page/UK/RHAS.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:34:56', 'go0bqj68rot6an42a7o7q2kr0b'),
(73, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:35:03', 'go0bqj68rot6an42a7o7q2kr0b'),
(74, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:37:06', 'go0bqj68rot6an42a7o7q2kr0b'),
(75, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:37:07', 'go0bqj68rot6an42a7o7q2kr0b'),
(76, 19, 'uk_23', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:37:11', 'go0bqj68rot6an42a7o7q2kr0b'),
(77, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:37:23', 'go0bqj68rot6an42a7o7q2kr0b'),
(78, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:37:44', 'go0bqj68rot6an42a7o7q2kr0b'),
(79, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:43:48', 'go0bqj68rot6an42a7o7q2kr0b'),
(80, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:46:18', 'go0bqj68rot6an42a7o7q2kr0b'),
(81, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:53:52', 'go0bqj68rot6an42a7o7q2kr0b'),
(82, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:53:58', 'go0bqj68rot6an42a7o7q2kr0b'),
(83, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:54:00', 'go0bqj68rot6an42a7o7q2kr0b'),
(84, 19, 'uk_23', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:54:10', 'go0bqj68rot6an42a7o7q2kr0b'),
(85, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:54:44', 'go0bqj68rot6an42a7o7q2kr0b'),
(86, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:54:47', 'go0bqj68rot6an42a7o7q2kr0b'),
(87, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 10:27:11', 'go0bqj68rot6an42a7o7q2kr0b'),
(88, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 10:27:46', 'go0bqj68rot6an42a7o7q2kr0b'),
(89, 19, 'uk_23', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 10:27:52', 'go0bqj68rot6an42a7o7q2kr0b'),
(90, 19, 'uk_23', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 10:32:26', 'go0bqj68rot6an42a7o7q2kr0b'),
(91, 19, 'uk_23', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 10:32:28', 'go0bqj68rot6an42a7o7q2kr0b'),
(92, 19, 'uk_23', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 10:32:29', 'go0bqj68rot6an42a7o7q2kr0b'),
(93, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 10:35:03', 'go0bqj68rot6an42a7o7q2kr0b'),
(94, 19, 'uk_23', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 10:35:05', 'go0bqj68rot6an42a7o7q2kr0b'),
(95, 19, 'uk_23', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 10:35:10', 'go0bqj68rot6an42a7o7q2kr0b'),
(96, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 10:35:21', 'go0bqj68rot6an42a7o7q2kr0b'),
(97, 6, 'syam', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 10:35:24', 'go0bqj68rot6an42a7o7q2kr0b'),
(98, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 10:35:30', 'go0bqj68rot6an42a7o7q2kr0b'),
(99, 6, 'syam', 'ek8d9s2v', 'Pengaturan', './page/master/pengaturan.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 10:36:05', 'go0bqj68rot6an42a7o7q2kr0b'),
(100, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 10:36:10', 'go0bqj68rot6an42a7o7q2kr0b'),
(101, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 10:36:13', 'go0bqj68rot6an42a7o7q2kr0b'),
(102, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 10:58:19', 'go0bqj68rot6an42a7o7q2kr0b'),
(103, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 10:58:25', 'go0bqj68rot6an42a7o7q2kr0b'),
(104, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 11:02:03', 'go0bqj68rot6an42a7o7q2kr0b'),
(105, 6, 'syam', 'hij12klm34', 'Master Organisasi', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 11:02:06', 'go0bqj68rot6an42a7o7q2kr0b'),
(106, 6, 'syam', 'hij12klm34', 'Master Organisasi', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 11:51:27', 'go0bqj68rot6an42a7o7q2kr0b'),
(107, 6, 'syam', 'hij12klm34', 'Master Organisasi', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 11:56:12', 'go0bqj68rot6an42a7o7q2kr0b'),
(108, 6, 'syam', 'hij12klm34', 'Master Organisasi', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 11:58:34', 'go0bqj68rot6an42a7o7q2kr0b'),
(109, 6, 'syam', 'hij12klm34', 'Master Organisasi', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 12:00:52', 'go0bqj68rot6an42a7o7q2kr0b'),
(110, 6, 'syam', 'hij12klm34', 'Master Organisasi', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 12:02:14', 'go0bqj68rot6an42a7o7q2kr0b'),
(111, 6, 'syam', 'hij12klm34', 'Master Organisasi', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 12:05:50', 'go0bqj68rot6an42a7o7q2kr0b'),
(112, 6, 'syam', 'hij12klm34', 'Master Organisasi', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 12:10:14', 'go0bqj68rot6an42a7o7q2kr0b'),
(113, 6, 'syam', 'hij12klm34', 'Master Organisasi', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 12:10:36', 'go0bqj68rot6an42a7o7q2kr0b'),
(114, 6, 'syam', 'hij12klm34', 'Master Organisasi', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 12:10:50', 'go0bqj68rot6an42a7o7q2kr0b'),
(115, 6, 'syam', 'hij12klm34', 'Master Organisasi', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 12:11:05', 'go0bqj68rot6an42a7o7q2kr0b'),
(116, 6, 'syam', 'hij12klm34', 'Master Organisasi', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 12:13:34', 'go0bqj68rot6an42a7o7q2kr0b'),
(117, 6, 'syam', 'hij12klm34', 'Master Organisasi', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 12:13:53', 'go0bqj68rot6an42a7o7q2kr0b'),
(118, 6, 'syam', 'hij12klm34', 'Master Organisasi', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 12:16:45', 'go0bqj68rot6an42a7o7q2kr0b'),
(119, 6, 'syam', 'hij12klm34', 'Master Organisasi', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 12:22:14', 'go0bqj68rot6an42a7o7q2kr0b'),
(120, 6, 'syam', 'hij12klm34', 'Master Organisasi', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 12:28:38', 'go0bqj68rot6an42a7o7q2kr0b'),
(121, 6, 'syam', 'hij12klm34', 'Master Organisasi', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 12:28:53', 'go0bqj68rot6an42a7o7q2kr0b'),
(122, 6, 'syam', 'hij12klm34', 'Master Organisasi', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 12:29:05', 'go0bqj68rot6an42a7o7q2kr0b'),
(123, 6, 'syam', 'hij12klm34', 'Master Organisasi', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 12:29:11', 'go0bqj68rot6an42a7o7q2kr0b'),
(124, 6, 'syam', 'hij12klm34', 'Master Organisasi', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 13:02:31', 'go0bqj68rot6an42a7o7q2kr0b'),
(125, 6, 'syam', 'hij12klm34', 'Master Organisasi', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 13:02:47', 'go0bqj68rot6an42a7o7q2kr0b'),
(126, 6, 'syam', 'hij12klm34', 'Master Organisasi', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 13:02:51', 'go0bqj68rot6an42a7o7q2kr0b'),
(127, 6, 'syam', 'hij12klm34', 'Master Organisasi', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 13:06:19', 'go0bqj68rot6an42a7o7q2kr0b'),
(128, 6, 'syam', 'hij12klm34', 'Master Organisasi', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 13:06:20', 'go0bqj68rot6an42a7o7q2kr0b'),
(129, 6, 'syam', 'hij12klm34', 'Master Organisasi', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 13:06:37', 'go0bqj68rot6an42a7o7q2kr0b'),
(130, 6, 'syam', 'hij12klm34', 'Master Organisasi', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 13:06:56', 'go0bqj68rot6an42a7o7q2kr0b'),
(131, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 13:07:37', 'go0bqj68rot6an42a7o7q2kr0b'),
(132, 6, 'syam', 'hij12klm34', 'Master Organisasi', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 13:07:42', 'go0bqj68rot6an42a7o7q2kr0b'),
(133, 6, 'syam', 'hij12klm34', 'Master Organisasi', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 13:08:26', 'go0bqj68rot6an42a7o7q2kr0b'),
(134, 6, 'syam', 'hij12klm34', 'Master Organisasi', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 13:08:43', 'go0bqj68rot6an42a7o7q2kr0b'),
(135, 6, 'syam', 'hij12klm34', 'Master Organisasi', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 13:17:19', 'go0bqj68rot6an42a7o7q2kr0b'),
(136, 6, 'syam', 'hij12klm34', 'Master Organisasi', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 13:17:30', 'go0bqj68rot6an42a7o7q2kr0b'),
(137, 6, 'syam', 'hij12klm34', 'Master Organisasi', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 13:17:39', 'go0bqj68rot6an42a7o7q2kr0b'),
(138, 6, 'syam', 'hij12klm34', 'Master Organisasi', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 13:17:57', 'go0bqj68rot6an42a7o7q2kr0b'),
(139, 6, 'syam', 'hij12klm34', 'Master Organisasi', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 13:18:02', 'go0bqj68rot6an42a7o7q2kr0b'),
(140, 6, 'syam', 'hij12klm34', 'Organisasi Kearsipan', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 13:27:00', 'go0bqj68rot6an42a7o7q2kr0b'),
(141, 6, 'syam', 'hij12klm34', 'Organisasi Kearsipan', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 13:27:11', 'go0bqj68rot6an42a7o7q2kr0b'),
(142, 6, 'syam', 'hij12klm34', 'Organisasi Kearsipan', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 13:27:20', 'go0bqj68rot6an42a7o7q2kr0b'),
(143, 6, 'syam', 'hij12klm34', 'Organisasi Kearsipan', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 13:27:36', 'go0bqj68rot6an42a7o7q2kr0b'),
(144, 6, 'syam', 'hij12klm34', 'Organisasi Kearsipan', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 13:27:46', 'go0bqj68rot6an42a7o7q2kr0b'),
(145, 6, 'syam', 'hij12klm34', 'Organisasi Kearsipan', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 13:28:19', 'go0bqj68rot6an42a7o7q2kr0b'),
(146, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 13:28:29', 'go0bqj68rot6an42a7o7q2kr0b'),
(147, 6, 'syam', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 13:28:43', 'go0bqj68rot6an42a7o7q2kr0b'),
(148, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 14:32:24', 'go0bqj68rot6an42a7o7q2kr0b'),
(149, 6, 'syam', 'ek8d9s2v', 'Pengaturan', './page/master/pengaturan.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 14:32:28', 'go0bqj68rot6an42a7o7q2kr0b'),
(150, 6, 'syam', 'ek8d9s2v', 'Pengaturan', './page/master/pengaturan.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 14:32:53', 'go0bqj68rot6an42a7o7q2kr0b'),
(151, 6, 'syam', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 14:33:01', 'go0bqj68rot6an42a7o7q2kr0b'),
(152, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 14:33:12', 'go0bqj68rot6an42a7o7q2kr0b'),
(153, 6, 'syam', 'ek8d9s2v', 'Pengaturan', './page/master/pengaturan.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 14:33:19', 'go0bqj68rot6an42a7o7q2kr0b'),
(154, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 14:33:37', 'go0bqj68rot6an42a7o7q2kr0b'),
(155, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 14:33:49', 'go0bqj68rot6an42a7o7q2kr0b'),
(156, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 14:33:53', 'go0bqj68rot6an42a7o7q2kr0b'),
(157, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 14:34:05', 'go0bqj68rot6an42a7o7q2kr0b'),
(158, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 14:34:14', 'go0bqj68rot6an42a7o7q2kr0b'),
(159, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 14:42:23', 'go0bqj68rot6an42a7o7q2kr0b'),
(160, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 14:46:15', 'go0bqj68rot6an42a7o7q2kr0b'),
(161, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 14:46:52', 'go0bqj68rot6an42a7o7q2kr0b'),
(162, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 14:46:52', 'go0bqj68rot6an42a7o7q2kr0b'),
(163, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 14:46:52', 'go0bqj68rot6an42a7o7q2kr0b'),
(164, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 14:46:52', 'go0bqj68rot6an42a7o7q2kr0b'),
(165, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 14:46:53', 'go0bqj68rot6an42a7o7q2kr0b'),
(166, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 14:46:53', 'go0bqj68rot6an42a7o7q2kr0b'),
(167, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 14:46:56', 'go0bqj68rot6an42a7o7q2kr0b'),
(168, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 14:51:42', 'go0bqj68rot6an42a7o7q2kr0b'),
(169, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 14:51:49', 'go0bqj68rot6an42a7o7q2kr0b'),
(170, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 14:51:53', 'go0bqj68rot6an42a7o7q2kr0b'),
(171, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 14:52:22', 'go0bqj68rot6an42a7o7q2kr0b'),
(172, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 14:52:53', 'go0bqj68rot6an42a7o7q2kr0b'),
(173, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 14:52:58', 'go0bqj68rot6an42a7o7q2kr0b'),
(174, 6, 'syam', 'b0w3cpvm', 'Master User', './page/master/masterUser.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 14:53:11', 'go0bqj68rot6an42a7o7q2kr0b'),
(175, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 14:53:38', 'go0bqj68rot6an42a7o7q2kr0b'),
(176, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 14:53:40', 'go0bqj68rot6an42a7o7q2kr0b'),
(177, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 14:56:03', 'go0bqj68rot6an42a7o7q2kr0b'),
(178, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 14:56:06', 'go0bqj68rot6an42a7o7q2kr0b'),
(179, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 14:56:12', 'go0bqj68rot6an42a7o7q2kr0b'),
(180, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 14:56:27', 'go0bqj68rot6an42a7o7q2kr0b'),
(181, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 14:59:18', 'go0bqj68rot6an42a7o7q2kr0b'),
(182, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 15:03:51', 'go0bqj68rot6an42a7o7q2kr0b'),
(183, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 15:03:53', 'go0bqj68rot6an42a7o7q2kr0b'),
(184, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 15:03:53', 'go0bqj68rot6an42a7o7q2kr0b'),
(185, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 15:03:53', 'go0bqj68rot6an42a7o7q2kr0b'),
(186, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 15:03:57', 'go0bqj68rot6an42a7o7q2kr0b'),
(187, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 15:04:06', 'go0bqj68rot6an42a7o7q2kr0b'),
(188, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 15:04:12', 'go0bqj68rot6an42a7o7q2kr0b'),
(189, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 15:08:47', 'go0bqj68rot6an42a7o7q2kr0b'),
(190, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 15:09:37', 'go0bqj68rot6an42a7o7q2kr0b'),
(191, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 15:09:44', 'go0bqj68rot6an42a7o7q2kr0b'),
(192, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 15:20:09', 'go0bqj68rot6an42a7o7q2kr0b'),
(193, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 15:20:11', 'go0bqj68rot6an42a7o7q2kr0b'),
(194, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 15:20:23', 'go0bqj68rot6an42a7o7q2kr0b'),
(195, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 15:20:34', 'go0bqj68rot6an42a7o7q2kr0b'),
(196, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 15:20:46', 'go0bqj68rot6an42a7o7q2kr0b'),
(197, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 15:20:49', 'go0bqj68rot6an42a7o7q2kr0b'),
(198, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 15:26:17', 'go0bqj68rot6an42a7o7q2kr0b'),
(199, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 15:33:20', 'go0bqj68rot6an42a7o7q2kr0b'),
(200, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 23:43:58', 'v49t0egs2onb2mmqtop5o15dfk'),
(201, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 23:44:01', 'v49t0egs2onb2mmqtop5o15dfk'),
(202, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 23:44:08', 'v49t0egs2onb2mmqtop5o15dfk'),
(203, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 23:44:12', 'v49t0egs2onb2mmqtop5o15dfk'),
(204, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 23:49:56', 'v49t0egs2onb2mmqtop5o15dfk'),
(205, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 23:50:09', 'v49t0egs2onb2mmqtop5o15dfk'),
(206, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 23:50:12', 'v49t0egs2onb2mmqtop5o15dfk'),
(207, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 23:50:25', 'v49t0egs2onb2mmqtop5o15dfk'),
(208, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 23:50:31', 'v49t0egs2onb2mmqtop5o15dfk'),
(209, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 23:53:22', 'v49t0egs2onb2mmqtop5o15dfk'),
(210, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 23:53:25', 'v49t0egs2onb2mmqtop5o15dfk'),
(211, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 23:55:19', 'v49t0egs2onb2mmqtop5o15dfk'),
(212, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 23:55:23', 'v49t0egs2onb2mmqtop5o15dfk'),
(213, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 23:55:39', 'v49t0egs2onb2mmqtop5o15dfk'),
(214, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 23:57:44', 'v49t0egs2onb2mmqtop5o15dfk'),
(215, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 23:58:17', 'v49t0egs2onb2mmqtop5o15dfk'),
(216, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 23:58:29', 'v49t0egs2onb2mmqtop5o15dfk'),
(217, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 23:58:33', 'v49t0egs2onb2mmqtop5o15dfk'),
(218, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 23:58:46', 'v49t0egs2onb2mmqtop5o15dfk'),
(219, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 00:02:34', 'v49t0egs2onb2mmqtop5o15dfk');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `menu_token`, `menu_label`, `module_path`, `ip_address`, `user_agent`, `access_time`, `session_id`) VALUES
(220, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 00:02:37', 'v49t0egs2onb2mmqtop5o15dfk'),
(221, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 00:02:48', 'v49t0egs2onb2mmqtop5o15dfk'),
(222, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 00:02:54', 'v49t0egs2onb2mmqtop5o15dfk'),
(223, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 00:03:28', 'v49t0egs2onb2mmqtop5o15dfk'),
(224, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 00:11:57', 'v49t0egs2onb2mmqtop5o15dfk'),
(225, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 00:11:59', 'v49t0egs2onb2mmqtop5o15dfk'),
(226, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 00:13:42', 'v49t0egs2onb2mmqtop5o15dfk'),
(227, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 00:13:45', 'v49t0egs2onb2mmqtop5o15dfk'),
(228, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 00:13:57', 'v49t0egs2onb2mmqtop5o15dfk'),
(229, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 00:14:43', 'v49t0egs2onb2mmqtop5o15dfk'),
(230, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 00:14:46', 'v49t0egs2onb2mmqtop5o15dfk'),
(231, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 00:14:59', 'v49t0egs2onb2mmqtop5o15dfk'),
(232, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 00:15:04', 'v49t0egs2onb2mmqtop5o15dfk'),
(233, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 00:15:26', 'v49t0egs2onb2mmqtop5o15dfk'),
(234, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 00:15:53', 'v49t0egs2onb2mmqtop5o15dfk'),
(235, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 00:16:18', 'v49t0egs2onb2mmqtop5o15dfk'),
(236, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 00:16:25', 'v49t0egs2onb2mmqtop5o15dfk'),
(237, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 00:16:32', 'v49t0egs2onb2mmqtop5o15dfk'),
(238, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 00:16:43', 'v49t0egs2onb2mmqtop5o15dfk'),
(239, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 00:18:18', 'v49t0egs2onb2mmqtop5o15dfk'),
(240, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 00:19:48', 'v49t0egs2onb2mmqtop5o15dfk'),
(241, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 00:19:50', 'v49t0egs2onb2mmqtop5o15dfk'),
(242, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 00:19:51', 'v49t0egs2onb2mmqtop5o15dfk'),
(243, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 09:48:59', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(244, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 09:49:01', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(245, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 09:49:02', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(246, 6, 'syam', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 09:49:05', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(247, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 09:49:24', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(248, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 09:49:37', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(249, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 09:49:46', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(250, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 09:50:18', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(251, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 10:20:19', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(252, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 10:20:38', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(253, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 10:20:42', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(254, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 10:22:28', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(255, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 10:25:42', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(256, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 10:26:40', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(257, 6, 'syam', 'b0w3cpvm', 'Master User', './page/master/masterUser.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 10:30:24', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(258, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 10:35:05', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(259, 6, 'syam', 'b0w3cpvm', 'Master User', './page/master/masterUser.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 10:35:12', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(260, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 10:43:45', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(261, 6, 'syam', 'b0w3cpvm', 'Master User', './page/master/masterUser.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 10:43:48', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(262, 6, 'syam', 'b0w3cpvm', 'Master User', './page/master/masterUser.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 10:44:07', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(263, 6, 'syam', 'b0w3cpvm', 'Master User', './page/master/masterUser.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 10:44:13', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(264, 6, 'syam', 'b0w3cpvm', 'Master User', './page/master/masterUser.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 10:45:14', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(265, 6, 'syam', 'b0w3cpvm', 'Master User', './page/master/masterUser.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 10:45:35', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(266, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 10:49:22', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(267, 6, 'syam', 'b0w3cpvm', 'Master User', './page/master/masterUser.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 10:49:25', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(268, 6, 'syam', 'b0w3cpvm', 'Master User', './page/master/masterUser.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 10:49:40', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(269, 6, 'syam', 'b0w3cpvm', 'Master User', './page/master/masterUser.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 10:49:59', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(270, 6, 'syam', 'b0w3cpvm', 'Master User', './page/master/masterUser.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 10:50:31', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(271, 6, 'syam', 'b0w3cpvm', 'Master User', './page/master/masterUser.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:02:03', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(272, 6, 'syam', 'b0w3cpvm', 'Master User', './page/master/masterUser.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:02:16', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(273, 6, 'syam', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:02:26', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(274, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:09:06', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(275, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:09:41', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(276, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:09:59', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(277, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:10:17', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(278, 6, 'syam', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:10:23', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(283, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:35:36', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(284, 6, 'syam', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:35:38', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(285, 6, 'syam', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:44:46', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(286, 6, 'syam', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:44:47', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(287, 6, 'syam', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:44:47', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(288, 6, 'syam', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:44:48', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(289, 6, 'syam', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:44:48', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(290, 6, 'syam', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:44:48', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(291, 6, 'syam', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:44:48', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(292, 6, 'syam', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:44:48', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(293, 6, 'syam', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:44:49', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(294, 6, 'syam', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:44:49', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(295, 6, 'syam', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:44:49', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(296, 6, 'syam', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:44:57', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(301, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:49:58', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(302, 6, 'syam', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:50:00', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(303, 6, 'syam', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:52:27', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(304, 6, 'syam', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:52:31', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(311, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:59:23', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(312, 6, 'syam', 'ek8d9s2v', 'Pengaturan', './page/master/pengaturan.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:59:26', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(313, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:59:30', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(314, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:59:33', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(315, 6, 'syam', 'hij12klm34', 'Organisasi Kearsipan', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:59:36', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(316, 6, 'syam', 'b0w3cpvm', 'Master User', './page/master/masterUser.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:59:40', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(317, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:59:45', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(318, 6, 'syam', 'n7xv0zpd', 'Master Form UK', './page/master/masterUK.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:59:47', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(319, 6, 'syam', 'u6p3km2c', 'Master Form UP', './page/master/masterUP.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:59:50', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(320, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:59:53', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(321, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:00:33', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(322, 6, 'syam', 'ek8d9s2v', 'Pengaturan', './page/master/pengaturan.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:00:37', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(323, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:01:06', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(324, 6, 'syam', 'ek8d9s2v', 'Pengaturan', './page/master/pengaturan.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:01:10', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(325, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:01:13', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(326, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:02:55', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(327, 6, 'syam', 'ek8d9s2v', 'Pengaturan', './page/master/pengaturan.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:02:57', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(328, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:02:59', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(329, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:03:02', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(330, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:03:04', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(331, 6, 'syam', 'hij12klm34', 'Organisasi Kearsipan', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:03:06', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(332, 6, 'syam', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:03:14', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(353, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:12:48', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(354, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:12:49', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(355, 6, 'syam', 'ek8d9s2v', 'Pengaturan', './page/master/pengaturan.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:12:51', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(356, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:12:53', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(357, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:16:35', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(358, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:16:43', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(359, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:16:46', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(360, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:16:47', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(361, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:16:49', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(362, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:30:25', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(363, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:30:35', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(364, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:30:50', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(365, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:30:56', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(366, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:33:26', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(367, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:33:28', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(368, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:34:58', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(369, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:35:00', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(370, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:36:41', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(371, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:36:43', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(372, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:36:45', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(373, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:36:48', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(374, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:36:51', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(375, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:36:53', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(376, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:36:56', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(377, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:37:01', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(378, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:40:38', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(379, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:40:56', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(380, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:40:59', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(381, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:41:02', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(382, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:41:06', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(383, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:41:08', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(384, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:00:07', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(385, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:02:51', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(386, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:03:01', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(387, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:03:05', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(388, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:03:09', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(389, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:03:12', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(390, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:07:03', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(391, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:13:20', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(392, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:13:32', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(393, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:13:35', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(394, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:14:04', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(395, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:15:01', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(396, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:15:07', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(397, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:15:09', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(398, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:15:15', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(399, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:15:20', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(400, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:15:23', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(401, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:15:25', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(402, 6, 'syam', 'ek8d9s2v', 'Pengaturan', './page/master/pengaturan.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:15:38', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(403, 6, 'syam', 'ek8d9s2v', 'Pengaturan', './page/master/pengaturan.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:18:25', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(404, 6, 'syam', 'ek8d9s2v', 'Pengaturan', './page/master/pengaturan.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:19:04', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(405, 6, 'syam', 'ek8d9s2v', 'Pengaturan', './page/master/pengaturan.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:19:18', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(406, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:19:28', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(407, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:19:32', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(408, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:19:44', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(409, 6, 'syam', 'ek8d9s2v', 'Pengaturan', './page/master/pengaturan.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:19:55', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(410, 6, 'syam', 'ek8d9s2v', 'Pengaturan', './page/master/pengaturan.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:20:05', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(411, 6, 'syam', 'ek8d9s2v', 'Pengaturan', './page/master/pengaturan.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:20:11', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(412, 6, 'syam', 'ek8d9s2v', 'Pengaturan', './page/master/pengaturan.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:22:26', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(413, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:22:52', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(414, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:25:56', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(415, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:26:00', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(416, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:26:03', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(417, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:26:10', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(418, 6, 'syam', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:26:43', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(419, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:27:17', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(420, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:27:29', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(421, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:27:36', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(422, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:27:45', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(423, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:29:58', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(424, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:30:15', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(425, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:30:28', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(426, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:30:32', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(427, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:30:39', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(428, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:30:43', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(429, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:30:50', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(430, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:30:57', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(431, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:36:15', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(432, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:36:17', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(433, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:36:29', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(434, 6, 'syam', 'ek8d9s2v', 'Pengaturan', './page/master/pengaturan.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:36:49', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(435, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:36:51', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(436, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:37:59', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(437, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:38:01', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(438, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:38:03', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(439, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:38:10', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(440, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:38:15', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(441, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:38:20', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(442, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:38:23', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(443, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:38:26', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(444, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 14:04:30', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(445, 6, 'syam', 'ek8d9s2v', 'Pengaturan', './page/master/pengaturan.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 14:04:33', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(446, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 14:04:37', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(447, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 14:04:46', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(448, 6, 'syam', 'hij12klm34', 'Organisasi Kearsipan', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 14:04:59', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(449, 6, 'syam', 'hij12klm34', 'Organisasi Kearsipan', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 14:05:17', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(450, 6, 'syam', 'hij12klm34', 'Organisasi Kearsipan', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 14:05:40', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(451, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 14:23:40', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(452, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 14:24:38', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(453, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 14:26:34', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(454, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 14:34:46', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(455, 6, 'syam', 'ek8d9s2v', 'Pengaturan', './page/master/pengaturan.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 14:35:22', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(456, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 14:35:27', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(457, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 15:06:12', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(458, 6, 'syam', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 15:06:23', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(459, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 15:06:28', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(460, 6, 'syam', 'ek8d9s2v', 'Pengaturan', './page/master/pengaturan.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 15:06:38', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(461, 6, 'syam', 'ek8d9s2v', 'Pengaturan', './page/master/pengaturan.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 15:07:03', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(462, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 15:07:05', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(463, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 15:07:07', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(464, 6, 'syam', 'hij12klm34', 'Organisasi Kearsipan', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 15:07:11', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(465, 6, 'syam', 'b0w3cpvm', 'Master User', './page/master/masterUser.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 15:07:16', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(466, 6, 'syam', 'b0w3cpvm', 'Master User', './page/master/masterUser.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 15:09:24', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(467, 6, 'syam', 'b0w3cpvm', 'Master User', './page/master/masterUser.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 15:10:41', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(468, 6, 'syam', 'b0w3cpvm', 'Master User', './page/master/masterUser.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 15:10:50', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(469, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 15:11:54', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(470, 6, 'syam', 'ek8d9s2v', 'Pengaturan', './page/master/pengaturan.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 15:12:02', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(471, 6, 'syam', 'ek8d9s2v', 'Pengaturan', './page/master/pengaturan.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 15:21:54', 'iptcj42nhaopfgcmf4l5p7p7ui'),
(472, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 15:21:56', 'iptcj42nhaopfgcmf4l5p7p7ui');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `menu_token`, `menu_label`, `module_path`, `ip_address`, `user_agent`, `access_time`, `session_id`) VALUES
(473, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 17:16:32', '9isc0is2j8huep9o7nrfn4eq88'),
(474, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 17:16:43', '9isc0is2j8huep9o7nrfn4eq88'),
(475, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 02:23:25', 'oadeek8p5fogqf6jgh63ugpjr8'),
(476, 6, 'syam', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 02:23:32', 'oadeek8p5fogqf6jgh63ugpjr8'),
(477, 6, 'syam', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 02:25:47', 'oadeek8p5fogqf6jgh63ugpjr8'),
(478, 6, 'syam', 'ek8d9s2v', 'Pengaturan', './page/master/pengaturan.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 02:25:53', 'oadeek8p5fogqf6jgh63ugpjr8'),
(479, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 02:26:07', 'oadeek8p5fogqf6jgh63ugpjr8'),
(480, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 02:26:10', 'oadeek8p5fogqf6jgh63ugpjr8'),
(481, 6, 'syam', 'hij12klm34', 'Organisasi Kearsipan', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 02:26:13', 'oadeek8p5fogqf6jgh63ugpjr8'),
(482, 6, 'syam', 'hij12klm34', 'Organisasi Kearsipan', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 02:41:57', 'oadeek8p5fogqf6jgh63ugpjr8'),
(483, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 02:42:01', 'oadeek8p5fogqf6jgh63ugpjr8'),
(484, 6, 'syam', 'b0w3cpvm', 'Master User', './page/master/masterUser.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 02:42:03', 'oadeek8p5fogqf6jgh63ugpjr8'),
(485, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 02:42:12', 'oadeek8p5fogqf6jgh63ugpjr8'),
(486, 6, 'syam', 'n7xv0zpd', 'Master Form UK', './page/master/masterUK.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 02:42:18', 'oadeek8p5fogqf6jgh63ugpjr8'),
(487, 6, 'syam', 'u6p3km2c', 'Master Form UP', './page/master/masterUP.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 02:42:21', 'oadeek8p5fogqf6jgh63ugpjr8'),
(488, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 02:42:24', 'oadeek8p5fogqf6jgh63ugpjr8'),
(489, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 02:42:29', 'oadeek8p5fogqf6jgh63ugpjr8'),
(490, 6, 'syam', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 02:42:31', 'oadeek8p5fogqf6jgh63ugpjr8'),
(491, 6, 'syam', 'hij12klm34', 'Organisasi Kearsipan', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 02:50:34', 'oadeek8p5fogqf6jgh63ugpjr8'),
(492, 6, 'syam', 'hij12klm34', 'Organisasi Kearsipan', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 02:50:36', 'oadeek8p5fogqf6jgh63ugpjr8'),
(493, 6, 'syam', 'hij12klm34', 'Organisasi Kearsipan', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 02:58:39', 'oadeek8p5fogqf6jgh63ugpjr8'),
(494, 6, 'syam', 'hij12klm34', 'Organisasi Kearsipan', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 02:59:11', 'oadeek8p5fogqf6jgh63ugpjr8'),
(495, 6, 'syam', 'hij12klm34', 'Organisasi Kearsipan', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 02:59:19', 'oadeek8p5fogqf6jgh63ugpjr8'),
(496, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:02:41', 'oadeek8p5fogqf6jgh63ugpjr8'),
(497, 6, 'syam', 'hij12klm34', 'Organisasi Kearsipan', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:02:44', 'oadeek8p5fogqf6jgh63ugpjr8'),
(498, 6, 'syam', 'hij12klm34', 'Organisasi Kearsipan', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:02:52', 'oadeek8p5fogqf6jgh63ugpjr8'),
(499, 6, 'syam', 'hij12klm34', 'Organisasi Kearsipan', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:03:01', 'oadeek8p5fogqf6jgh63ugpjr8'),
(500, 6, 'syam', 'hij12klm34', 'Organisasi Kearsipan', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:03:21', 'oadeek8p5fogqf6jgh63ugpjr8'),
(501, 6, 'syam', 'hij12klm34', 'Organisasi Kearsipan', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:03:32', 'oadeek8p5fogqf6jgh63ugpjr8'),
(502, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:03:32', 'oadeek8p5fogqf6jgh63ugpjr8'),
(503, 6, 'syam', 'b0w3cpvm', 'Master User', './page/master/masterUser.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:03:35', 'oadeek8p5fogqf6jgh63ugpjr8'),
(504, 6, 'syam', 'hij12klm34', 'Organisasi Kearsipan', './page/master/masterOrganisasi.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:03:45', 'oadeek8p5fogqf6jgh63ugpjr8'),
(505, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:03:57', 'oadeek8p5fogqf6jgh63ugpjr8'),
(506, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:09:51', 'oadeek8p5fogqf6jgh63ugpjr8'),
(507, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:11:01', 'oadeek8p5fogqf6jgh63ugpjr8'),
(508, 6, 'syam', 'b0w3cpvm', 'Master User', './page/master/masterUser.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:11:21', 'oadeek8p5fogqf6jgh63ugpjr8'),
(509, 6, 'syam', 'b0w3cpvm', 'Master User', './page/master/masterUser.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:11:24', 'oadeek8p5fogqf6jgh63ugpjr8'),
(510, 6, 'syam', 'b0w3cpvm', 'Master User', './page/master/masterUser.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:11:29', 'oadeek8p5fogqf6jgh63ugpjr8'),
(511, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:11:33', 'oadeek8p5fogqf6jgh63ugpjr8'),
(512, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:11:36', 'oadeek8p5fogqf6jgh63ugpjr8'),
(513, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:28:14', 'oadeek8p5fogqf6jgh63ugpjr8'),
(514, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:28:17', 'oadeek8p5fogqf6jgh63ugpjr8'),
(515, 6, 'syam', 'b0w3cpvm', 'Master User', './page/master/masterUser.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:28:29', 'oadeek8p5fogqf6jgh63ugpjr8'),
(516, 6, 'syam', 'b0w3cpvm', 'Master User', './page/master/masterUser.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:28:57', 'oadeek8p5fogqf6jgh63ugpjr8'),
(517, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:36:56', 'oadeek8p5fogqf6jgh63ugpjr8'),
(518, 6, 'syam', 'b0w3cpvm', 'Master User', './page/master/masterUser.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:36:58', 'oadeek8p5fogqf6jgh63ugpjr8'),
(519, 6, 'syam', 'b0w3cpvm', 'Master User', './page/master/masterUser.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:37:25', 'oadeek8p5fogqf6jgh63ugpjr8'),
(520, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:37:30', 'oadeek8p5fogqf6jgh63ugpjr8'),
(521, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:42:24', 'oadeek8p5fogqf6jgh63ugpjr8'),
(522, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:42:26', 'oadeek8p5fogqf6jgh63ugpjr8'),
(523, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:51:55', 'oadeek8p5fogqf6jgh63ugpjr8'),
(524, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:51:58', 'oadeek8p5fogqf6jgh63ugpjr8'),
(525, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:52:08', 'oadeek8p5fogqf6jgh63ugpjr8'),
(526, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:52:46', 'oadeek8p5fogqf6jgh63ugpjr8'),
(527, 6, 'syam', 'n7xv0zpd', 'Master Form UK', './page/master/masterUK.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:52:55', 'oadeek8p5fogqf6jgh63ugpjr8'),
(528, 6, 'syam', 'u6p3km2c', 'Master Form UP', './page/master/masterUP.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:52:57', 'oadeek8p5fogqf6jgh63ugpjr8'),
(529, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:52:59', 'oadeek8p5fogqf6jgh63ugpjr8'),
(530, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:53:02', 'oadeek8p5fogqf6jgh63ugpjr8'),
(531, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:53:05', 'oadeek8p5fogqf6jgh63ugpjr8'),
(532, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:53:07', 'oadeek8p5fogqf6jgh63ugpjr8'),
(533, 6, 'syam', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:53:12', 'oadeek8p5fogqf6jgh63ugpjr8'),
(534, 6, 'syam', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:53:20', 'oadeek8p5fogqf6jgh63ugpjr8'),
(535, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:05:17', '7472vau5l4o786fh9crskg8i7e'),
(536, 6, 'syam', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:05:31', '7472vau5l4o786fh9crskg8i7e'),
(537, 6, 'syam', 'ek8d9s2v', 'Pengaturan', './page/master/pengaturan.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:05:36', '7472vau5l4o786fh9crskg8i7e'),
(538, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:05:47', '7472vau5l4o786fh9crskg8i7e'),
(539, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:05:53', '7472vau5l4o786fh9crskg8i7e'),
(540, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:07:20', '7472vau5l4o786fh9crskg8i7e'),
(541, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:07:31', '7472vau5l4o786fh9crskg8i7e'),
(542, 6, 'syam', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:12:18', '7472vau5l4o786fh9crskg8i7e'),
(543, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:12:30', '7472vau5l4o786fh9crskg8i7e'),
(544, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:12:32', '7472vau5l4o786fh9crskg8i7e'),
(545, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:26:18', '7472vau5l4o786fh9crskg8i7e'),
(546, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:26:19', '7472vau5l4o786fh9crskg8i7e'),
(547, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:26:19', '7472vau5l4o786fh9crskg8i7e'),
(548, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:26:20', '7472vau5l4o786fh9crskg8i7e'),
(549, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:26:20', '7472vau5l4o786fh9crskg8i7e'),
(550, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:26:22', '7472vau5l4o786fh9crskg8i7e'),
(551, 19, 'uk_23', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:26:24', '7472vau5l4o786fh9crskg8i7e'),
(552, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:27:12', '7472vau5l4o786fh9crskg8i7e'),
(553, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:36:40', '7472vau5l4o786fh9crskg8i7e'),
(554, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:36:41', '7472vau5l4o786fh9crskg8i7e'),
(555, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:36:42', '7472vau5l4o786fh9crskg8i7e'),
(556, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:36:42', '7472vau5l4o786fh9crskg8i7e'),
(557, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:36:42', '7472vau5l4o786fh9crskg8i7e'),
(558, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:36:42', '7472vau5l4o786fh9crskg8i7e'),
(559, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:36:42', '7472vau5l4o786fh9crskg8i7e'),
(560, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:36:45', '7472vau5l4o786fh9crskg8i7e'),
(561, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:36:46', '7472vau5l4o786fh9crskg8i7e'),
(562, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:37:29', '7472vau5l4o786fh9crskg8i7e'),
(563, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:37:34', '7472vau5l4o786fh9crskg8i7e'),
(564, 19, 'uk_23', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:37:36', '7472vau5l4o786fh9crskg8i7e'),
(565, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:37:45', '7472vau5l4o786fh9crskg8i7e'),
(566, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:38:08', '7472vau5l4o786fh9crskg8i7e'),
(567, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:38:09', '7472vau5l4o786fh9crskg8i7e'),
(568, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:38:09', '7472vau5l4o786fh9crskg8i7e'),
(569, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:38:09', '7472vau5l4o786fh9crskg8i7e'),
(570, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:38:10', '7472vau5l4o786fh9crskg8i7e'),
(571, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:38:10', '7472vau5l4o786fh9crskg8i7e'),
(572, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:38:10', '7472vau5l4o786fh9crskg8i7e'),
(573, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:38:10', '7472vau5l4o786fh9crskg8i7e'),
(574, 19, 'uk_23', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:38:32', '7472vau5l4o786fh9crskg8i7e'),
(575, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:38:45', '7472vau5l4o786fh9crskg8i7e'),
(576, 19, 'uk_23', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:38:47', '7472vau5l4o786fh9crskg8i7e'),
(577, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:38:50', '7472vau5l4o786fh9crskg8i7e'),
(578, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:57:25', '7472vau5l4o786fh9crskg8i7e'),
(579, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:57:25', '7472vau5l4o786fh9crskg8i7e'),
(580, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:57:26', '7472vau5l4o786fh9crskg8i7e'),
(581, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:57:26', '7472vau5l4o786fh9crskg8i7e'),
(582, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:57:26', '7472vau5l4o786fh9crskg8i7e'),
(583, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:57:26', '7472vau5l4o786fh9crskg8i7e'),
(584, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:00:57', '7472vau5l4o786fh9crskg8i7e'),
(585, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:00:57', '7472vau5l4o786fh9crskg8i7e'),
(586, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:00:58', '7472vau5l4o786fh9crskg8i7e'),
(587, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:00:58', '7472vau5l4o786fh9crskg8i7e'),
(588, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:00:58', '7472vau5l4o786fh9crskg8i7e'),
(589, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:00:59', '7472vau5l4o786fh9crskg8i7e'),
(590, 19, 'uk_23', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:01:02', '7472vau5l4o786fh9crskg8i7e'),
(591, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:01:14', '7472vau5l4o786fh9crskg8i7e'),
(592, 19, 'uk_23', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:01:16', '7472vau5l4o786fh9crskg8i7e'),
(593, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:01:23', '7472vau5l4o786fh9crskg8i7e'),
(594, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:02:11', '7472vau5l4o786fh9crskg8i7e'),
(595, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:02:12', '7472vau5l4o786fh9crskg8i7e'),
(596, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:02:12', '7472vau5l4o786fh9crskg8i7e'),
(597, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:02:13', '7472vau5l4o786fh9crskg8i7e'),
(598, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:02:38', '7472vau5l4o786fh9crskg8i7e'),
(599, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:02:38', '7472vau5l4o786fh9crskg8i7e'),
(600, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:02:38', '7472vau5l4o786fh9crskg8i7e'),
(601, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:02:39', '7472vau5l4o786fh9crskg8i7e'),
(602, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:02:39', '7472vau5l4o786fh9crskg8i7e'),
(603, 19, 'uk_23', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:03:21', '7472vau5l4o786fh9crskg8i7e'),
(604, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:03:38', '7472vau5l4o786fh9crskg8i7e'),
(605, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:03:40', '7472vau5l4o786fh9crskg8i7e'),
(606, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:04:17', '7472vau5l4o786fh9crskg8i7e'),
(607, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:07:14', '7472vau5l4o786fh9crskg8i7e'),
(608, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:07:15', '7472vau5l4o786fh9crskg8i7e'),
(609, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:07:15', '7472vau5l4o786fh9crskg8i7e'),
(610, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:07:15', '7472vau5l4o786fh9crskg8i7e'),
(611, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:07:15', '7472vau5l4o786fh9crskg8i7e'),
(612, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:07:15', '7472vau5l4o786fh9crskg8i7e'),
(613, 19, 'uk_23', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:07:29', '7472vau5l4o786fh9crskg8i7e'),
(614, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:07:56', '7472vau5l4o786fh9crskg8i7e'),
(615, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:07:59', '7472vau5l4o786fh9crskg8i7e'),
(616, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:26:35', '7472vau5l4o786fh9crskg8i7e'),
(617, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:26:36', '7472vau5l4o786fh9crskg8i7e'),
(618, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:26:36', '7472vau5l4o786fh9crskg8i7e'),
(619, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:26:36', '7472vau5l4o786fh9crskg8i7e'),
(620, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:26:36', '7472vau5l4o786fh9crskg8i7e'),
(621, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:26:37', '7472vau5l4o786fh9crskg8i7e'),
(622, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:26:37', '7472vau5l4o786fh9crskg8i7e'),
(623, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:26:38', '7472vau5l4o786fh9crskg8i7e'),
(624, 19, 'uk_23', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:26:47', '7472vau5l4o786fh9crskg8i7e'),
(625, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:26:59', '7472vau5l4o786fh9crskg8i7e'),
(626, 19, 'uk_23', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:27:01', '7472vau5l4o786fh9crskg8i7e'),
(627, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:27:05', '7472vau5l4o786fh9crskg8i7e'),
(628, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:30:33', '7472vau5l4o786fh9crskg8i7e'),
(629, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:30:33', '7472vau5l4o786fh9crskg8i7e'),
(630, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:30:34', '7472vau5l4o786fh9crskg8i7e'),
(631, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:30:34', '7472vau5l4o786fh9crskg8i7e'),
(632, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:30:34', '7472vau5l4o786fh9crskg8i7e'),
(633, 19, 'uk_23', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:30:38', '7472vau5l4o786fh9crskg8i7e'),
(634, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:30:51', '7472vau5l4o786fh9crskg8i7e'),
(635, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:30:54', '7472vau5l4o786fh9crskg8i7e'),
(636, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:32:00', '7472vau5l4o786fh9crskg8i7e'),
(637, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:33:58', '7472vau5l4o786fh9crskg8i7e'),
(638, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:36:27', '7472vau5l4o786fh9crskg8i7e'),
(639, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:36:37', '7472vau5l4o786fh9crskg8i7e'),
(640, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:36:39', '7472vau5l4o786fh9crskg8i7e'),
(641, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:36:43', '7472vau5l4o786fh9crskg8i7e'),
(642, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:36:44', '7472vau5l4o786fh9crskg8i7e'),
(643, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:36:45', '7472vau5l4o786fh9crskg8i7e'),
(644, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:36:45', '7472vau5l4o786fh9crskg8i7e'),
(645, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:36:47', '7472vau5l4o786fh9crskg8i7e'),
(646, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:43:34', '7472vau5l4o786fh9crskg8i7e'),
(647, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:43:36', '7472vau5l4o786fh9crskg8i7e'),
(648, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:43:45', '7472vau5l4o786fh9crskg8i7e'),
(649, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:46:21', '7472vau5l4o786fh9crskg8i7e'),
(650, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:46:23', '7472vau5l4o786fh9crskg8i7e'),
(651, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:46:46', '7472vau5l4o786fh9crskg8i7e'),
(652, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:46:46', '7472vau5l4o786fh9crskg8i7e'),
(653, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:46:51', '7472vau5l4o786fh9crskg8i7e'),
(654, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:47:04', '7472vau5l4o786fh9crskg8i7e'),
(655, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:47:04', '7472vau5l4o786fh9crskg8i7e'),
(656, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:47:08', '7472vau5l4o786fh9crskg8i7e'),
(657, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:47:12', '7472vau5l4o786fh9crskg8i7e'),
(658, 19, 'uk_23', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:47:15', '7472vau5l4o786fh9crskg8i7e'),
(659, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:47:35', '7472vau5l4o786fh9crskg8i7e'),
(660, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:47:38', '7472vau5l4o786fh9crskg8i7e'),
(661, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:48:02', '7472vau5l4o786fh9crskg8i7e'),
(662, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:48:02', '7472vau5l4o786fh9crskg8i7e'),
(663, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:54:53', '7472vau5l4o786fh9crskg8i7e'),
(664, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:54:55', '7472vau5l4o786fh9crskg8i7e'),
(665, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:55:48', '7472vau5l4o786fh9crskg8i7e'),
(666, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:55:48', '7472vau5l4o786fh9crskg8i7e'),
(667, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:55:49', '7472vau5l4o786fh9crskg8i7e'),
(668, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:56:00', '7472vau5l4o786fh9crskg8i7e'),
(669, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:56:00', '7472vau5l4o786fh9crskg8i7e'),
(670, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:56:01', '7472vau5l4o786fh9crskg8i7e'),
(671, 19, 'uk_23', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:56:38', '7472vau5l4o786fh9crskg8i7e'),
(672, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:56:50', '7472vau5l4o786fh9crskg8i7e'),
(673, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:56:54', '7472vau5l4o786fh9crskg8i7e'),
(674, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:04:51', '7472vau5l4o786fh9crskg8i7e'),
(675, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:04:54', '7472vau5l4o786fh9crskg8i7e'),
(676, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:04:57', '7472vau5l4o786fh9crskg8i7e'),
(677, 6, 'syam', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:05:37', '7472vau5l4o786fh9crskg8i7e'),
(678, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:05:49', '7472vau5l4o786fh9crskg8i7e'),
(679, 6, 'syam', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:06:03', '7472vau5l4o786fh9crskg8i7e'),
(680, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:06:07', '7472vau5l4o786fh9crskg8i7e'),
(681, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:14:51', '7472vau5l4o786fh9crskg8i7e'),
(682, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:15:01', '7472vau5l4o786fh9crskg8i7e'),
(683, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:15:04', '7472vau5l4o786fh9crskg8i7e'),
(684, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:15:10', '7472vau5l4o786fh9crskg8i7e'),
(685, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:15:12', '7472vau5l4o786fh9crskg8i7e'),
(686, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:15:16', '7472vau5l4o786fh9crskg8i7e'),
(687, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:15:20', '7472vau5l4o786fh9crskg8i7e'),
(688, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:19:48', '7472vau5l4o786fh9crskg8i7e'),
(689, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:19:50', '7472vau5l4o786fh9crskg8i7e'),
(690, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:19:53', '7472vau5l4o786fh9crskg8i7e'),
(691, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:20:01', '7472vau5l4o786fh9crskg8i7e'),
(692, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:20:10', '7472vau5l4o786fh9crskg8i7e'),
(693, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:20:28', '7472vau5l4o786fh9crskg8i7e'),
(694, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:20:37', '7472vau5l4o786fh9crskg8i7e');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `menu_token`, `menu_label`, `module_path`, `ip_address`, `user_agent`, `access_time`, `session_id`) VALUES
(695, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:20:37', '7472vau5l4o786fh9crskg8i7e'),
(696, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:20:39', '7472vau5l4o786fh9crskg8i7e'),
(697, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:20:45', '7472vau5l4o786fh9crskg8i7e'),
(698, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:20:53', '7472vau5l4o786fh9crskg8i7e'),
(699, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:25:33', '7472vau5l4o786fh9crskg8i7e'),
(700, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:25:36', '7472vau5l4o786fh9crskg8i7e'),
(701, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:25:36', '7472vau5l4o786fh9crskg8i7e'),
(702, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:25:38', '7472vau5l4o786fh9crskg8i7e'),
(703, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:25:45', '7472vau5l4o786fh9crskg8i7e'),
(704, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:25:50', '7472vau5l4o786fh9crskg8i7e'),
(705, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:25:54', '7472vau5l4o786fh9crskg8i7e'),
(706, 6, 'syam', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:26:00', '7472vau5l4o786fh9crskg8i7e'),
(707, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:26:12', '7472vau5l4o786fh9crskg8i7e'),
(708, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:26:15', '7472vau5l4o786fh9crskg8i7e'),
(709, 19, 'uk_23', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:28:32', '7472vau5l4o786fh9crskg8i7e'),
(710, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:28:45', '7472vau5l4o786fh9crskg8i7e'),
(711, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:28:47', '7472vau5l4o786fh9crskg8i7e'),
(712, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:28:56', '7472vau5l4o786fh9crskg8i7e'),
(713, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:32:22', '7472vau5l4o786fh9crskg8i7e'),
(714, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:32:23', '7472vau5l4o786fh9crskg8i7e'),
(715, 19, 'uk_23', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:45:27', '7472vau5l4o786fh9crskg8i7e'),
(716, 19, 'uk_23', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:50:08', '7472vau5l4o786fh9crskg8i7e'),
(717, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 08:44:20', '7472vau5l4o786fh9crskg8i7e'),
(718, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 08:44:22', '7472vau5l4o786fh9crskg8i7e'),
(719, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 08:44:28', '7472vau5l4o786fh9crskg8i7e'),
(720, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 08:45:10', '7472vau5l4o786fh9crskg8i7e'),
(721, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 08:45:36', '7472vau5l4o786fh9crskg8i7e'),
(722, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 15:24:55', 'vipvi3tgjpr77tsphs21vdj60i'),
(723, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 15:25:06', 'vipvi3tgjpr77tsphs21vdj60i'),
(724, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 15:31:05', 'vipvi3tgjpr77tsphs21vdj60i'),
(725, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 15:34:16', 'vipvi3tgjpr77tsphs21vdj60i'),
(726, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 15:38:02', 'vipvi3tgjpr77tsphs21vdj60i'),
(727, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 15:38:04', 'vipvi3tgjpr77tsphs21vdj60i'),
(728, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 15:44:32', 'vipvi3tgjpr77tsphs21vdj60i'),
(729, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 15:44:35', 'vipvi3tgjpr77tsphs21vdj60i'),
(730, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 15:58:56', 'vipvi3tgjpr77tsphs21vdj60i'),
(731, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 15:58:57', 'vipvi3tgjpr77tsphs21vdj60i'),
(732, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 15:59:22', 'vipvi3tgjpr77tsphs21vdj60i'),
(733, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 07:04:50', '7cg6k6d4p69qi57k3dhht7mrgh'),
(734, 19, 'uk_23', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 07:05:01', '7cg6k6d4p69qi57k3dhht7mrgh'),
(735, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 07:05:08', '7cg6k6d4p69qi57k3dhht7mrgh'),
(736, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 07:05:20', '7cg6k6d4p69qi57k3dhht7mrgh'),
(737, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 07:18:41', '7cg6k6d4p69qi57k3dhht7mrgh'),
(738, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 07:18:48', '7cg6k6d4p69qi57k3dhht7mrgh'),
(739, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 07:18:57', '7cg6k6d4p69qi57k3dhht7mrgh'),
(740, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 07:18:59', '7cg6k6d4p69qi57k3dhht7mrgh'),
(741, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 07:19:01', '7cg6k6d4p69qi57k3dhht7mrgh'),
(742, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 07:19:08', '7cg6k6d4p69qi57k3dhht7mrgh'),
(743, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 07:19:35', '7cg6k6d4p69qi57k3dhht7mrgh'),
(744, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 07:37:22', '7cg6k6d4p69qi57k3dhht7mrgh'),
(745, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 07:37:30', '7cg6k6d4p69qi57k3dhht7mrgh'),
(746, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 07:37:35', '7cg6k6d4p69qi57k3dhht7mrgh'),
(747, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 07:37:48', '7cg6k6d4p69qi57k3dhht7mrgh'),
(748, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 07:38:01', '7cg6k6d4p69qi57k3dhht7mrgh'),
(749, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 07:48:17', '7cg6k6d4p69qi57k3dhht7mrgh'),
(750, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 07:48:22', '7cg6k6d4p69qi57k3dhht7mrgh'),
(751, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 07:48:32', '7cg6k6d4p69qi57k3dhht7mrgh'),
(752, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 07:48:44', '7cg6k6d4p69qi57k3dhht7mrgh'),
(753, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 07:52:46', '7cg6k6d4p69qi57k3dhht7mrgh'),
(754, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 07:52:54', '7cg6k6d4p69qi57k3dhht7mrgh'),
(755, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 07:52:54', '7cg6k6d4p69qi57k3dhht7mrgh'),
(756, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 07:53:03', '7cg6k6d4p69qi57k3dhht7mrgh'),
(757, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 07:53:03', '7cg6k6d4p69qi57k3dhht7mrgh'),
(758, 19, 'uk_23', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 08:44:49', '7cg6k6d4p69qi57k3dhht7mrgh'),
(759, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 08:45:01', '7cg6k6d4p69qi57k3dhht7mrgh'),
(760, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 08:45:09', '7cg6k6d4p69qi57k3dhht7mrgh'),
(761, 6, 'syam', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 08:45:45', '7cg6k6d4p69qi57k3dhht7mrgh'),
(762, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 08:45:48', '7cg6k6d4p69qi57k3dhht7mrgh'),
(763, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 08:46:01', '7cg6k6d4p69qi57k3dhht7mrgh'),
(764, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 08:46:16', '7cg6k6d4p69qi57k3dhht7mrgh'),
(765, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 08:46:19', '7cg6k6d4p69qi57k3dhht7mrgh'),
(766, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 08:55:11', '7cg6k6d4p69qi57k3dhht7mrgh'),
(767, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 08:55:12', '7cg6k6d4p69qi57k3dhht7mrgh'),
(768, 6, 'syam', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 08:55:15', '7cg6k6d4p69qi57k3dhht7mrgh'),
(769, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 07:31:59', 'gsgcls10oro4fusicfe81ci68q'),
(770, 6, 'syam', 'ek8d9s2v', 'Pengaturan', './page/master/pengaturan.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 07:32:05', 'gsgcls10oro4fusicfe81ci68q'),
(771, 6, 'syam', 'd2rbv0kz', 'Master Tahun', './page/master/masterTahun.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 07:32:14', 'gsgcls10oro4fusicfe81ci68q'),
(772, 6, 'syam', 'b0w3cpvm', 'Master User', './page/master/masterUser.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 07:32:49', 'gsgcls10oro4fusicfe81ci68q'),
(773, 6, 'syam', 'jx0kw13v', 'Master OPD', './page/master/masterOPD.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 07:33:02', 'gsgcls10oro4fusicfe81ci68q'),
(774, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 07:33:09', 'gsgcls10oro4fusicfe81ci68q'),
(775, 6, 'syam', 'a9d2g8qs', 'Master Auditor', './page/master/masterAuditor.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 08:31:24', 'gsgcls10oro4fusicfe81ci68q'),
(776, 6, 'syam', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 08:31:28', 'gsgcls10oro4fusicfe81ci68q'),
(777, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 08:32:03', 'gsgcls10oro4fusicfe81ci68q'),
(778, 6, 'syam', 'plhppgnw', 'Profil', './page/auth/profile.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 08:32:16', 'gsgcls10oro4fusicfe81ci68q'),
(779, 6, 'syam', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 08:32:24', 'gsgcls10oro4fusicfe81ci68q'),
(780, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 08:32:39', 'gsgcls10oro4fusicfe81ci68q'),
(781, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 11:49:20', 'sbtsuflnaeolq3n0pe4m90oo09'),
(782, 6, 'syam', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 11:49:36', 'sbtsuflnaeolq3n0pe4m90oo09'),
(783, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 11:49:49', 'sbtsuflnaeolq3n0pe4m90oo09'),
(784, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 11:49:53', 'sbtsuflnaeolq3n0pe4m90oo09'),
(785, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 11:50:08', 'sbtsuflnaeolq3n0pe4m90oo09'),
(786, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 11:50:37', 'sbtsuflnaeolq3n0pe4m90oo09'),
(787, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 11:50:50', 'sbtsuflnaeolq3n0pe4m90oo09'),
(788, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 11:51:04', 'sbtsuflnaeolq3n0pe4m90oo09'),
(789, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 11:51:16', 'sbtsuflnaeolq3n0pe4m90oo09'),
(790, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 11:51:38', 'sbtsuflnaeolq3n0pe4m90oo09'),
(791, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 11:56:11', 'sbtsuflnaeolq3n0pe4m90oo09'),
(792, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 11:56:14', 'sbtsuflnaeolq3n0pe4m90oo09'),
(793, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 11:57:11', 'sbtsuflnaeolq3n0pe4m90oo09'),
(794, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 11:57:26', 'sbtsuflnaeolq3n0pe4m90oo09'),
(795, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 11:57:56', 'sbtsuflnaeolq3n0pe4m90oo09'),
(796, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 11:58:23', 'sbtsuflnaeolq3n0pe4m90oo09'),
(797, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 11:58:31', 'sbtsuflnaeolq3n0pe4m90oo09'),
(798, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:02:36', 'sbtsuflnaeolq3n0pe4m90oo09'),
(799, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:02:40', 'sbtsuflnaeolq3n0pe4m90oo09'),
(800, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:02:48', 'sbtsuflnaeolq3n0pe4m90oo09'),
(801, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:02:53', 'sbtsuflnaeolq3n0pe4m90oo09'),
(802, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:03:34', 'sbtsuflnaeolq3n0pe4m90oo09'),
(803, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:03:47', 'sbtsuflnaeolq3n0pe4m90oo09'),
(804, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:03:51', 'sbtsuflnaeolq3n0pe4m90oo09'),
(805, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:07:06', 'sbtsuflnaeolq3n0pe4m90oo09'),
(806, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:07:09', 'sbtsuflnaeolq3n0pe4m90oo09'),
(807, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:08:21', 'sbtsuflnaeolq3n0pe4m90oo09'),
(808, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:08:27', 'sbtsuflnaeolq3n0pe4m90oo09'),
(809, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:08:33', 'sbtsuflnaeolq3n0pe4m90oo09'),
(810, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:08:42', 'sbtsuflnaeolq3n0pe4m90oo09'),
(811, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:08:45', 'sbtsuflnaeolq3n0pe4m90oo09'),
(812, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:08:48', 'sbtsuflnaeolq3n0pe4m90oo09'),
(813, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:08:49', 'sbtsuflnaeolq3n0pe4m90oo09'),
(814, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:09:01', 'sbtsuflnaeolq3n0pe4m90oo09'),
(815, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:09:05', 'sbtsuflnaeolq3n0pe4m90oo09'),
(816, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:12:45', 'sbtsuflnaeolq3n0pe4m90oo09'),
(817, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:12:46', 'sbtsuflnaeolq3n0pe4m90oo09'),
(818, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:12:46', 'sbtsuflnaeolq3n0pe4m90oo09'),
(819, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:12:46', 'sbtsuflnaeolq3n0pe4m90oo09'),
(820, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:12:46', 'sbtsuflnaeolq3n0pe4m90oo09'),
(821, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:12:47', 'sbtsuflnaeolq3n0pe4m90oo09'),
(822, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:12:47', 'sbtsuflnaeolq3n0pe4m90oo09'),
(823, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:12:47', 'sbtsuflnaeolq3n0pe4m90oo09'),
(824, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:12:47', 'sbtsuflnaeolq3n0pe4m90oo09'),
(825, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:12:50', 'sbtsuflnaeolq3n0pe4m90oo09'),
(826, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:12:51', 'sbtsuflnaeolq3n0pe4m90oo09'),
(827, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:13:08', 'sbtsuflnaeolq3n0pe4m90oo09'),
(828, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:13:18', 'sbtsuflnaeolq3n0pe4m90oo09'),
(829, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:13:29', 'sbtsuflnaeolq3n0pe4m90oo09'),
(830, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:13:38', 'sbtsuflnaeolq3n0pe4m90oo09'),
(831, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:13:41', 'sbtsuflnaeolq3n0pe4m90oo09'),
(832, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:13:41', 'sbtsuflnaeolq3n0pe4m90oo09'),
(833, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:13:44', 'sbtsuflnaeolq3n0pe4m90oo09'),
(834, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:13:56', 'sbtsuflnaeolq3n0pe4m90oo09'),
(835, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:14:06', 'sbtsuflnaeolq3n0pe4m90oo09'),
(836, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:14:22', 'sbtsuflnaeolq3n0pe4m90oo09'),
(837, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:14:31', 'sbtsuflnaeolq3n0pe4m90oo09'),
(838, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:14:41', 'sbtsuflnaeolq3n0pe4m90oo09'),
(839, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:14:48', 'sbtsuflnaeolq3n0pe4m90oo09'),
(840, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:14:54', 'sbtsuflnaeolq3n0pe4m90oo09'),
(841, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:15:43', 'sbtsuflnaeolq3n0pe4m90oo09'),
(842, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:15:43', 'sbtsuflnaeolq3n0pe4m90oo09'),
(843, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:15:45', 'sbtsuflnaeolq3n0pe4m90oo09'),
(844, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:15:53', 'sbtsuflnaeolq3n0pe4m90oo09'),
(845, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:15:58', 'sbtsuflnaeolq3n0pe4m90oo09'),
(846, 19, 'uk_23', 'f7xw2mzn', 'RHAS', './page/UK/RHAS.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:16:03', 'sbtsuflnaeolq3n0pe4m90oo09'),
(847, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:16:18', 'sbtsuflnaeolq3n0pe4m90oo09'),
(848, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:16:30', 'sbtsuflnaeolq3n0pe4m90oo09'),
(849, 19, 'uk_23', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:16:34', 'sbtsuflnaeolq3n0pe4m90oo09'),
(850, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:16:44', '3csfadkr62f27ljiuskshb5gq4'),
(851, 6, 'syam', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:16:48', '3csfadkr62f27ljiuskshb5gq4'),
(852, 6, 'syam', 'f7xw2mzn', 'RHAS', './page/UK/RHAS.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:17:07', '3csfadkr62f27ljiuskshb5gq4'),
(853, 6, 'syam', 'ek8d9s2v', 'Pengaturan', './page/master/pengaturan.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:17:11', '3csfadkr62f27ljiuskshb5gq4'),
(854, 6, 'syam', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:17:16', '3csfadkr62f27ljiuskshb5gq4'),
(855, 6, 'syam', 't19uvm8k', 'Data Umum', './page/UP/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:17:27', '3csfadkr62f27ljiuskshb5gq4'),
(856, 6, 'syam', 'z2vx7r1p', 'Evaluasi Mandiri', './page/UP/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:17:29', '3csfadkr62f27ljiuskshb5gq4'),
(857, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:17:30', '3csfadkr62f27ljiuskshb5gq4'),
(858, 6, 'syam', 'f7xw2mzn', 'RHAS', './page/UK/RHAS.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:17:34', '3csfadkr62f27ljiuskshb5gq4'),
(859, 6, 'syam', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:17:46', '3csfadkr62f27ljiuskshb5gq4'),
(860, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:17:58', '8mrvc3l1b2916q93n9sap65pav'),
(861, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:18:02', '8mrvc3l1b2916q93n9sap65pav'),
(862, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:18:04', '8mrvc3l1b2916q93n9sap65pav'),
(863, 19, 'uk_23', 'f7xw2mzn', 'RHAS', './page/UK/RHAS.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:18:12', '8mrvc3l1b2916q93n9sap65pav'),
(864, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:18:19', '8mrvc3l1b2916q93n9sap65pav'),
(865, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:18:27', '8mrvc3l1b2916q93n9sap65pav'),
(866, 19, 'uk_23', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:18:38', '8mrvc3l1b2916q93n9sap65pav'),
(867, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:18:47', 'osnmtnc10a47h73mtoj14mq0rb'),
(868, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:18:50', 'osnmtnc10a47h73mtoj14mq0rb'),
(869, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:19:11', 'osnmtnc10a47h73mtoj14mq0rb'),
(870, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:19:20', 'osnmtnc10a47h73mtoj14mq0rb'),
(871, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:19:26', 'osnmtnc10a47h73mtoj14mq0rb'),
(872, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:19:41', 'osnmtnc10a47h73mtoj14mq0rb'),
(873, 6, 'syam', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:19:45', 'osnmtnc10a47h73mtoj14mq0rb'),
(874, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:20:00', '7dkv3lmvhrjjopon00uc8b04hf'),
(875, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:20:04', '7dkv3lmvhrjjopon00uc8b04hf'),
(876, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:20:14', '7dkv3lmvhrjjopon00uc8b04hf'),
(877, 19, 'uk_23', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:20:20', '7dkv3lmvhrjjopon00uc8b04hf'),
(878, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:20:52', 'tq4nieemdrq37lsumnnmq7ld96'),
(879, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:37:43', 'tq4nieemdrq37lsumnnmq7ld96'),
(880, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:37:49', 'tq4nieemdrq37lsumnnmq7ld96'),
(881, 19, 'uk_23', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:38:06', 'tq4nieemdrq37lsumnnmq7ld96'),
(882, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:38:16', 'n0f4javjffiehh2mkuq9l4eum9'),
(883, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:38:20', 'n0f4javjffiehh2mkuq9l4eum9'),
(884, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:38:31', 'n0f4javjffiehh2mkuq9l4eum9'),
(885, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:38:57', 'n0f4javjffiehh2mkuq9l4eum9'),
(886, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:38:59', 'n0f4javjffiehh2mkuq9l4eum9'),
(887, 6, 'syam', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:39:04', 'n0f4javjffiehh2mkuq9l4eum9'),
(888, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:39:16', '891c90nk6qf724bfo45fh1pf7l'),
(889, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:39:20', '891c90nk6qf724bfo45fh1pf7l'),
(890, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:45:29', '891c90nk6qf724bfo45fh1pf7l'),
(891, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:45:34', '891c90nk6qf724bfo45fh1pf7l'),
(892, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 13:07:44', '891c90nk6qf724bfo45fh1pf7l'),
(893, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 13:07:45', '891c90nk6qf724bfo45fh1pf7l'),
(894, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 13:08:05', '891c90nk6qf724bfo45fh1pf7l'),
(895, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 13:08:09', '891c90nk6qf724bfo45fh1pf7l'),
(896, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 13:08:11', '891c90nk6qf724bfo45fh1pf7l'),
(897, 19, 'uk_23', 'f7xw2mzn', 'RHAS', './page/UK/RHAS.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 13:08:32', '891c90nk6qf724bfo45fh1pf7l'),
(898, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 13:08:49', '891c90nk6qf724bfo45fh1pf7l'),
(899, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 15:47:03', '3bjjal29t9hhekieef94a4u96h'),
(900, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 15:47:07', '3bjjal29t9hhekieef94a4u96h'),
(901, 19, 'uk_23', 'f7xw2mzn', 'RHAS', './page/UK/RHAS.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 15:47:25', '3bjjal29t9hhekieef94a4u96h'),
(902, 19, 'uk_23', 'f7xw2mzn', 'RHAS', './page/UK/RHAS.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 15:47:54', '3bjjal29t9hhekieef94a4u96h'),
(903, 19, 'uk_23', 'f7xw2mzn', 'RHAS', './page/UK/RHAS.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 15:48:06', '3bjjal29t9hhekieef94a4u96h'),
(904, 19, 'uk_23', 'k5l3mz9x', 'RHAS', './page/laporan/RHAS.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 15:48:44', '3bjjal29t9hhekieef94a4u96h'),
(905, 19, 'uk_23', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 15:49:00', '3bjjal29t9hhekieef94a4u96h'),
(906, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 15:49:12', 'b6u9toor2fe2oac3n1s68578ec'),
(907, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 15:49:17', 'b6u9toor2fe2oac3n1s68578ec'),
(908, 6, 'syam', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 15:49:22', 'b6u9toor2fe2oac3n1s68578ec'),
(909, 6, 'syam', 'f7xw2mzn', 'RHAS', './page/UK/RHAS.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 15:49:25', 'b6u9toor2fe2oac3n1s68578ec'),
(910, 6, 'syam', 'h4k8p1ds', 'Evaluasi Final', './page/UK/evaluasiFinal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 15:49:33', 'b6u9toor2fe2oac3n1s68578ec'),
(911, 6, 'syam', 'g1z7b9xu', 'LAKI', './page/UK/LAKI.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 15:49:35', 'b6u9toor2fe2oac3n1s68578ec'),
(912, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 15:49:37', 'b6u9toor2fe2oac3n1s68578ec'),
(913, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 16:20:57', 'b6u9toor2fe2oac3n1s68578ec');
INSERT INTO `activity_logs` (`id`, `user_id`, `username`, `menu_token`, `menu_label`, `module_path`, `ip_address`, `user_agent`, `access_time`, `session_id`) VALUES
(914, 6, 'syam', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 16:21:12', 'b6u9toor2fe2oac3n1s68578ec'),
(915, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 16:21:14', 'b6u9toor2fe2oac3n1s68578ec'),
(916, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 16:42:46', 'b6u9toor2fe2oac3n1s68578ec'),
(917, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 16:42:48', 'b6u9toor2fe2oac3n1s68578ec'),
(918, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 20:29:06', '5shuhdo77d1omt0cmpmu6tl19j'),
(919, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 20:29:11', '5shuhdo77d1omt0cmpmu6tl19j'),
(920, 6, 'syam', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 20:29:15', '5shuhdo77d1omt0cmpmu6tl19j'),
(921, 6, 'syam', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 20:29:40', '5shuhdo77d1omt0cmpmu6tl19j'),
(922, 6, 'syam', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 20:29:40', '5shuhdo77d1omt0cmpmu6tl19j'),
(923, 6, 'syam', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 20:29:40', '5shuhdo77d1omt0cmpmu6tl19j'),
(924, 6, 'syam', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 20:29:41', '5shuhdo77d1omt0cmpmu6tl19j'),
(925, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 20:29:42', '5shuhdo77d1omt0cmpmu6tl19j'),
(926, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 20:29:45', '5shuhdo77d1omt0cmpmu6tl19j'),
(927, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:09:10', 'ipgd3ulm4hp3agfkogg40p091h'),
(928, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:09:23', 'ipgd3ulm4hp3agfkogg40p091h'),
(929, 6, 'syam', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:09:26', 'ipgd3ulm4hp3agfkogg40p091h'),
(930, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:10:41', 'ipgd3ulm4hp3agfkogg40p091h'),
(931, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:10:56', 'ipgd3ulm4hp3agfkogg40p091h'),
(932, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:10:56', 'ipgd3ulm4hp3agfkogg40p091h'),
(933, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:10:57', 'ipgd3ulm4hp3agfkogg40p091h'),
(934, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:10:57', 'ipgd3ulm4hp3agfkogg40p091h'),
(935, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:11:05', 'ipgd3ulm4hp3agfkogg40p091h'),
(936, 6, 'syam', 'e9p3as2w', 'Master Jadwal', './page/master/masterJadwal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:11:18', 'ipgd3ulm4hp3agfkogg40p091h'),
(937, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:11:20', 'ipgd3ulm4hp3agfkogg40p091h'),
(938, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:11:25', 'ipgd3ulm4hp3agfkogg40p091h'),
(939, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:11:45', 'ipgd3ulm4hp3agfkogg40p091h'),
(940, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:11:46', 'ipgd3ulm4hp3agfkogg40p091h'),
(941, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:11:46', 'ipgd3ulm4hp3agfkogg40p091h'),
(942, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:11:46', 'ipgd3ulm4hp3agfkogg40p091h'),
(943, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:11:46', 'ipgd3ulm4hp3agfkogg40p091h'),
(944, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:11:46', 'ipgd3ulm4hp3agfkogg40p091h'),
(945, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:11:46', 'ipgd3ulm4hp3agfkogg40p091h'),
(946, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:11:47', 'ipgd3ulm4hp3agfkogg40p091h'),
(947, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:16:59', 'ipgd3ulm4hp3agfkogg40p091h'),
(948, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:17:00', 'ipgd3ulm4hp3agfkogg40p091h'),
(949, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:17:02', 'ipgd3ulm4hp3agfkogg40p091h'),
(950, 6, 'syam', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:17:04', 'ipgd3ulm4hp3agfkogg40p091h'),
(951, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:17:17', 'jipe8s33lv7p6cfsf78pe8miej'),
(952, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:17:21', 'jipe8s33lv7p6cfsf78pe8miej'),
(953, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:17:27', 'jipe8s33lv7p6cfsf78pe8miej'),
(954, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:19:13', 'jipe8s33lv7p6cfsf78pe8miej'),
(955, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:19:13', 'jipe8s33lv7p6cfsf78pe8miej'),
(956, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:19:15', 'jipe8s33lv7p6cfsf78pe8miej'),
(957, 6, 'syam', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:19:21', 'jipe8s33lv7p6cfsf78pe8miej'),
(958, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:20:01', 'v3b7e74mlfkrvok68i2enms814'),
(959, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:20:03', 'v3b7e74mlfkrvok68i2enms814'),
(960, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:40:14', 'lldh8bqs8ctn9m94rdb4phn6sn'),
(961, 6, 'syam', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:40:18', 'lldh8bqs8ctn9m94rdb4phn6sn'),
(962, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:40:34', 'lldh8bqs8ctn9m94rdb4phn6sn'),
(963, 6, 'syam', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:40:42', 'lldh8bqs8ctn9m94rdb4phn6sn'),
(964, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:40:46', 'lldh8bqs8ctn9m94rdb4phn6sn'),
(965, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:40:49', 'lldh8bqs8ctn9m94rdb4phn6sn'),
(966, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:40:50', 'lldh8bqs8ctn9m94rdb4phn6sn'),
(967, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:40:50', 'lldh8bqs8ctn9m94rdb4phn6sn'),
(968, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:40:51', 'lldh8bqs8ctn9m94rdb4phn6sn'),
(969, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:40:51', 'lldh8bqs8ctn9m94rdb4phn6sn'),
(970, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:41:30', 'lldh8bqs8ctn9m94rdb4phn6sn'),
(971, 6, 'syam', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:41:32', 'lldh8bqs8ctn9m94rdb4phn6sn'),
(972, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:41:35', 'lldh8bqs8ctn9m94rdb4phn6sn'),
(973, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:44:12', 'lldh8bqs8ctn9m94rdb4phn6sn'),
(974, 6, 'syam', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:44:14', 'lldh8bqs8ctn9m94rdb4phn6sn'),
(975, 6, 'syam', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:44:17', 'lldh8bqs8ctn9m94rdb4phn6sn'),
(976, 6, 'syam', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:44:25', 'lldh8bqs8ctn9m94rdb4phn6sn'),
(977, 6, 'syam', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:44:31', 'lldh8bqs8ctn9m94rdb4phn6sn'),
(978, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:47:18', 'lldh8bqs8ctn9m94rdb4phn6sn'),
(979, 6, 'syam', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:47:22', 'lldh8bqs8ctn9m94rdb4phn6sn'),
(980, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:48:42', 'lldh8bqs8ctn9m94rdb4phn6sn'),
(981, 6, 'syam', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:48:45', 'lldh8bqs8ctn9m94rdb4phn6sn'),
(982, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:48:56', 'kacetr5jqm24ibgj8bh40ohmt8'),
(983, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:48:59', 'kacetr5jqm24ibgj8bh40ohmt8'),
(984, 19, 'uk_23', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:49:02', 'kacetr5jqm24ibgj8bh40ohmt8'),
(985, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:49:16', 'kacetr5jqm24ibgj8bh40ohmt8'),
(986, 19, 'uk_23', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:49:19', 'kacetr5jqm24ibgj8bh40ohmt8'),
(987, 19, 'uk_23', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:50:37', 'kacetr5jqm24ibgj8bh40ohmt8'),
(988, 19, 'uk_23', 'wzpraoep', 'Logout', './page/auth/logout.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:50:41', 'kacetr5jqm24ibgj8bh40ohmt8'),
(989, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:50:50', '8ftpeefou4364lt2b118g905c8'),
(990, 6, 'syam', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:50:53', '8ftpeefou4364lt2b118g905c8'),
(991, 6, 'syam', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:52:45', '8ftpeefou4364lt2b118g905c8'),
(992, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:52:50', '8ftpeefou4364lt2b118g905c8'),
(993, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:52:53', '8ftpeefou4364lt2b118g905c8'),
(994, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:52:56', '8ftpeefou4364lt2b118g905c8'),
(995, 6, 'syam', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:52:58', '8ftpeefou4364lt2b118g905c8'),
(996, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:58:40', '8ftpeefou4364lt2b118g905c8'),
(997, 6, 'syam', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:58:42', '8ftpeefou4364lt2b118g905c8'),
(998, 6, 'syam', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 01:01:37', '8ftpeefou4364lt2b118g905c8'),
(999, 6, 'syam', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 01:01:38', '8ftpeefou4364lt2b118g905c8'),
(1000, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 01:12:41', '8ftpeefou4364lt2b118g905c8'),
(1001, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 01:12:42', '8ftpeefou4364lt2b118g905c8'),
(1002, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 01:12:44', '8ftpeefou4364lt2b118g905c8'),
(1003, 6, 'syam', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 01:12:46', '8ftpeefou4364lt2b118g905c8'),
(1004, 6, 'syam', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 01:12:52', '8ftpeefou4364lt2b118g905c8'),
(1005, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 01:21:17', '8ftpeefou4364lt2b118g905c8'),
(1006, 6, 'syam', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 01:21:22', '8ftpeefou4364lt2b118g905c8'),
(1007, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 01:22:06', '8ftpeefou4364lt2b118g905c8'),
(1008, 6, 'syam', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 01:22:08', '8ftpeefou4364lt2b118g905c8'),
(1009, 6, 'syam', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 01:22:14', '8ftpeefou4364lt2b118g905c8'),
(1010, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 01:22:31', '8ftpeefou4364lt2b118g905c8'),
(1011, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 01:22:41', '8ftpeefou4364lt2b118g905c8'),
(1012, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 01:22:41', '8ftpeefou4364lt2b118g905c8'),
(1013, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 01:22:46', '8ftpeefou4364lt2b118g905c8'),
(1014, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 01:22:51', '8ftpeefou4364lt2b118g905c8'),
(1015, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 01:36:24', '8ftpeefou4364lt2b118g905c8'),
(1016, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 01:44:33', '8ftpeefou4364lt2b118g905c8'),
(1017, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 01:44:35', '8ftpeefou4364lt2b118g905c8'),
(1018, 6, 'syam', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 01:44:37', '8ftpeefou4364lt2b118g905c8'),
(1019, 6, 'syam', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 01:44:46', '8ftpeefou4364lt2b118g905c8'),
(1020, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 01:50:41', '8ftpeefou4364lt2b118g905c8'),
(1021, 6, 'syam', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 01:50:44', '8ftpeefou4364lt2b118g905c8'),
(1022, 6, 'syam', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 01:50:55', '8ftpeefou4364lt2b118g905c8'),
(1023, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 02:16:07', '8ftpeefou4364lt2b118g905c8'),
(1024, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 02:16:10', '8ftpeefou4364lt2b118g905c8'),
(1025, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 02:16:16', '8ftpeefou4364lt2b118g905c8'),
(1026, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 02:16:21', '8ftpeefou4364lt2b118g905c8'),
(1027, 6, 'syam', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 02:16:25', '8ftpeefou4364lt2b118g905c8'),
(1028, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 02:17:00', '8ftpeefou4364lt2b118g905c8'),
(1029, 6, 'syam', 'q4c8a1vn', 'Data Umum', './page/UK/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 02:17:02', '8ftpeefou4364lt2b118g905c8'),
(1030, 6, 'syam', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 02:17:06', '8ftpeefou4364lt2b118g905c8'),
(1031, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 02:17:12', '8ftpeefou4364lt2b118g905c8'),
(1032, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 02:18:10', '8ftpeefou4364lt2b118g905c8'),
(1033, 6, 'syam', 'y1v9mtcz', 'Evaluasi Mandiri', './page/UK/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 02:18:13', '8ftpeefou4364lt2b118g905c8'),
(1034, 6, 'syam', 'f7xw2mzn', 'RHAS', './page/UK/RHAS.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 02:19:48', '8ftpeefou4364lt2b118g905c8'),
(1035, 6, 'syam', 'h4k8p1ds', 'Evaluasi Final', './page/UK/evaluasiFinal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 02:19:55', '8ftpeefou4364lt2b118g905c8'),
(1036, 6, 'syam', 'w3z8rpqd', 'Beranda', './page/beranda.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 02:19:58', '8ftpeefou4364lt2b118g905c8'),
(1037, 6, 'syam', 't19uvm8k', 'Data Umum', './page/UP/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 02:20:07', '8ftpeefou4364lt2b118g905c8'),
(1038, 6, 'syam', 'z2vx7r1p', 'Evaluasi Mandiri', './page/UP/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 02:20:09', '8ftpeefou4364lt2b118g905c8'),
(1039, 6, 'syam', 'a1p9sd8e', 'Data Umum', './page/auditor/dataUmum.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 02:21:44', '8ftpeefou4364lt2b118g905c8'),
(1040, 6, 'syam', 'e5u3vm9s', 'Evaluasi Mandiri', './page/auditor/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 02:21:46', '8ftpeefou4364lt2b118g905c8'),
(1041, 6, 'syam', 'u8k5x2qn', 'RHAS', './page/auditor/RHAS.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 02:21:52', '8ftpeefou4364lt2b118g905c8'),
(1042, 6, 'syam', 'e5u3vm9s', 'Evaluasi Mandiri', './page/auditor/evaluasiMandiri.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 02:21:54', '8ftpeefou4364lt2b118g905c8'),
(1043, 6, 'syam', 'q7w1nd3z', 'Evaluasi Final', './page/auditor/evaluasiFinal.php', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 02:21:57', '8ftpeefou4364lt2b118g905c8');

-- --------------------------------------------------------

--
-- Table structure for table `data_umum_uk`
--

CREATE TABLE `data_umum_uk` (
  `id` int NOT NULL,
  `tahun_id` int NOT NULL,
  `opd_id` int NOT NULL,
  `unit_kearsipan_id` int DEFAULT NULL,
  `user_id_penanggung_jawab` int DEFAULT NULL,
  `nama_unit` varchar(100) NOT NULL,
  `alamat_unit` varchar(255) DEFAULT NULL,
  `nama_penanggung_jawab` varchar(100) DEFAULT NULL,
  `jumlah_arsiparis` int DEFAULT '0',
  `jumlah_pengelola_arsip` int DEFAULT '0',
  `volume_arsip_inaktif` int DEFAULT '0',
  `jumlah_arsip_inaktif_terdaftar` int DEFAULT '0',
  `jumlah_pengguna_arsip` int DEFAULT '0',
  `tahun_arsip_inaktif_tertua` varchar(4) DEFAULT NULL,
  `nama_narahubung` varchar(100) DEFAULT NULL,
  `nomor_hp` varchar(20) DEFAULT NULL,
  `arsip_permanen` text,
  `arsip_non_teks` text,
  `kebijakan_pemda` text,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `data_umum_uk`
--

INSERT INTO `data_umum_uk` (`id`, `tahun_id`, `opd_id`, `unit_kearsipan_id`, `user_id_penanggung_jawab`, `nama_unit`, `alamat_unit`, `nama_penanggung_jawab`, `jumlah_arsiparis`, `jumlah_pengelola_arsip`, `volume_arsip_inaktif`, `jumlah_arsip_inaktif_terdaftar`, `jumlah_pengguna_arsip`, `tahun_arsip_inaktif_tertua`, `nama_narahubung`, `nomor_hp`, `arsip_permanen`, `arsip_non_teks`, `kebijakan_pemda`, `updated_at`) VALUES
(1, 2, 1, NULL, NULL, 'UK Sekretariat Daerah', 'Jl P Antassari Kandangan', 'Muhamamd Noor', 2, 4, 250, 100, 85, '1999', 'Yeni Aprilia, S.SPt', '081346558899', 'Arsip permanen adalah', 'Arsip non teknis adalah', 'Kebijakna resmi pemda adalah', '2025-07-31 07:52:12'),
(2, 2, 2, NULL, NULL, 'Unit Kearsipan Sekretariat DPRD', '', '', 0, 0, 0, 0, 0, '', '', '', '', '', '', '2025-07-31 07:53:16'),
(3, 2, 23, NULL, NULL, 'Unit Kearsipan Bappelitbangda', 'Jl. Ahmad Yani No.14, Kandangan Kota, Kec. Kandangan, Kabupaten Hulu Sungai Selatan, Kalimantan Selatan 71217', 'Rina Julaili, ST, MT.', 2, 3, 100, 34, 36, '2005', 'Muhammad Ifansyah, SE', '0812-5000-4545', 'Arsip permanen: sebanyak 1 buah', 'Arsip non teks: sebanyak 2 buah', 'Arsip kebijakan pemda: sebanyak 3 buah', '2025-08-09 07:19:13'),
(4, 2, 15, NULL, NULL, 'UK Diskominfo', '', '', 0, 0, 0, 0, 0, '', '', '', '', '', '', '2025-08-06 15:20:37');

-- --------------------------------------------------------

--
-- Table structure for table `data_umum_up`
--

CREATE TABLE `data_umum_up` (
  `id` int NOT NULL,
  `tahun_id` int NOT NULL,
  `opd_id` int NOT NULL,
  `nama_unit` varchar(100) NOT NULL,
  `alamat_unit` varchar(255) DEFAULT NULL,
  `nama_opd` varchar(100) DEFAULT NULL,
  `nama_penanggung_jawab` varchar(100) DEFAULT NULL,
  `jumlah_arsiparis` int DEFAULT '0',
  `jumlah_pengelola_arsip` int DEFAULT '0',
  `volume_arsip_aktif` int DEFAULT '0',
  `jumlah_arsip_aktif_terdaftar` int DEFAULT '0',
  `jumlah_pengguna_arsip` int DEFAULT '0',
  `tahun_arsip_aktif_tertua` varchar(4) DEFAULT NULL,
  `nama_narahubung` varchar(100) DEFAULT NULL,
  `nomor_hp` varchar(20) DEFAULT NULL,
  `arsip_vital` text,
  `arsip_terjaga` text,
  `arsip_non_teks` text,
  `naskah_dinas_khas` text,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `evaluation_files`
--

CREATE TABLE `evaluation_files` (
  `id` int NOT NULL,
  `workflow_id` int NOT NULL,
  `stage_id` int NOT NULL,
  `instrumen_id` int DEFAULT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_size` bigint NOT NULL,
  `file_type` varchar(100) NOT NULL,
  `uploaded_by` int NOT NULL,
  `upload_notes` text,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `evaluation_files`
--

INSERT INTO `evaluation_files` (`id`, `workflow_id`, `stage_id`, `instrumen_id`, `file_name`, `file_path`, `file_size`, `file_type`, `uploaded_by`, `upload_notes`, `is_active`, `created_at`) VALUES
(1, 1, 2, 1, 'Dasar Pemrograman Bahasa C.pdf', 'evaluasi/2/19/2_UK_UK01_19_20250807071848_001.pdf', 234423, 'application/pdf', 19, '{\"original_filename\":\"Dasar Pemrograman Bahasa C.pdf\",\"kode_instrumen\":\"UK01\",\"unit_type\":\"UK\",\"upload_timestamp\":\"20250807071848\",\"counter\":1,\"tahun_evaluasi\":2}', 0, '2025-08-07 07:18:48'),
(2, 1, 2, 1, 'Dasar Pemrograman Bahasa C-1.pdf', 'evaluasi/2/19/2_UK_UK01_19_20250807071908_001.pdf', 234423, 'application/pdf', 19, '{\"original_filename\":\"Dasar Pemrograman Bahasa C-1.pdf\",\"kode_instrumen\":\"UK01\",\"unit_type\":\"UK\",\"upload_timestamp\":\"20250807071908\",\"counter\":1,\"tahun_evaluasi\":2}', 0, '2025-08-07 07:19:08'),
(3, 1, 2, 1, 'OSNP Jawaban Komputer Informatika.pdf', 'evaluasi/2/19/2_UK_UK01_19_20250807071935_001.pdf', 36210, 'application/pdf', 19, '{\"original_filename\":\"OSNP Jawaban Komputer Informatika.pdf\",\"kode_instrumen\":\"UK01\",\"unit_type\":\"UK\",\"upload_timestamp\":\"20250807071935\",\"counter\":1,\"tahun_evaluasi\":2}', 0, '2025-08-07 07:19:35'),
(4, 1, 2, 1, 'forecasting dan profit simulation.pdf', 'evaluasi/2025/Bappelitbangda/2025_UK_UK01_Bappelitbangda_20250807073748_001.pdf', 150978, 'application/pdf', 19, '{\"original_filename\":\"forecasting dan profit simulation.pdf\",\"kode_instrumen\":\"UK01\",\"unit_type\":\"UK\",\"upload_timestamp\":\"20250807073748\",\"counter\":1,\"tahun_evaluasi\":\"2025\",\"opd_singkatan\":\"Bappelitbangda\",\"folder_structure\":\"2025\\/Bappelitbangda\"}', 0, '2025-08-07 07:37:48'),
(5, 1, 2, 2, 'JAWABAN SOAL PEMROGRAMAN F.pdf', 'evaluasi/2025/Bappelitbangda/2025_UK_UK02_Bappelitbangda_20250808115037_001.pdf', 692756, 'application/pdf', 19, '{\"original_filename\":\"JAWABAN SOAL PEMROGRAMAN F.pdf\",\"kode_instrumen\":\"UK02\",\"unit_type\":\"UK\",\"upload_timestamp\":\"20250808115037\",\"counter\":1,\"tahun_evaluasi\":\"2025\",\"opd_singkatan\":\"Bappelitbangda\",\"folder_structure\":\"2025\\/Bappelitbangda\"}', 0, '2025-08-08 11:50:37'),
(6, 1, 2, 3, 'Analisis Kritis RPJMD HSS 2018-2023.pdf', 'evaluasi/2025/Bappelitbangda/2025_UK_UK03_Bappelitbangda_20250808115104_001.pdf', 219666, 'application/pdf', 19, '{\"original_filename\":\"Analisis Kritis RPJMD HSS 2018-2023.pdf\",\"kode_instrumen\":\"UK03\",\"unit_type\":\"UK\",\"upload_timestamp\":\"20250808115104\",\"counter\":1,\"tahun_evaluasi\":\"2025\",\"opd_singkatan\":\"Bappelitbangda\",\"folder_structure\":\"2025\\/Bappelitbangda\"}', 1, '2025-08-08 11:51:04'),
(7, 1, 2, 1, '25 silaturrahmi penutup.pdf', 'evaluasi/2025/Bappelitbangda/2025_UK_UK01_Bappelitbangda_20250808115726_001.pdf', 389258, 'application/pdf', 19, '{\"original_filename\":\"25 silaturrahmi penutup.pdf\",\"kode_instrumen\":\"UK01\",\"unit_type\":\"UK\",\"upload_timestamp\":\"20250808115726\",\"counter\":1,\"tahun_evaluasi\":\"2025\",\"opd_singkatan\":\"Bappelitbangda\",\"folder_structure\":\"2025\\/Bappelitbangda\"}', 1, '2025-08-08 11:57:26'),
(8, 1, 2, 2, 'Daftar Modul Simfoni Arsip.pdf', 'evaluasi/2025/Bappelitbangda/2025_UK_UK02_Bappelitbangda_20250808115756_001.pdf', 89466, 'application/pdf', 19, '{\"original_filename\":\"Daftar Modul Simfoni Arsip.pdf\",\"kode_instrumen\":\"UK02\",\"unit_type\":\"UK\",\"upload_timestamp\":\"20250808115756\",\"counter\":1,\"tahun_evaluasi\":\"2025\",\"opd_singkatan\":\"Bappelitbangda\",\"folder_structure\":\"2025\\/Bappelitbangda\"}', 1, '2025-08-08 11:57:56'),
(9, 1, 2, 4, 'DED TILANG ELEKTRONIK.pdf', 'evaluasi/2025/Bappelitbangda/2025_UK_UK04_Bappelitbangda_20250808115823_001.pdf', 650360, 'application/pdf', 19, '{\"original_filename\":\"DED TILANG ELEKTRONIK.pdf\",\"kode_instrumen\":\"UK04\",\"unit_type\":\"UK\",\"upload_timestamp\":\"20250808115823\",\"counter\":1,\"tahun_evaluasi\":\"2025\",\"opd_singkatan\":\"Bappelitbangda\",\"folder_structure\":\"2025\\/Bappelitbangda\"}', 1, '2025-08-08 11:58:23'),
(10, 1, 2, 5, 'Dasar Pemrograman Bahasa C.pdf', 'evaluasi/2025/Bappelitbangda/2025_UK_UK05_Bappelitbangda_20250808120334_001.pdf', 234423, 'application/pdf', 19, '{\"original_filename\":\"Dasar Pemrograman Bahasa C.pdf\",\"kode_instrumen\":\"UK05\",\"unit_type\":\"UK\",\"upload_timestamp\":\"20250808120334\",\"counter\":1,\"tahun_evaluasi\":\"2025\",\"opd_singkatan\":\"Bappelitbangda\",\"folder_structure\":\"2025\\/Bappelitbangda\"}', 1, '2025-08-08 12:03:34'),
(11, 1, 2, 6, 'OSNP Komputer Informatika-2.pdf', 'evaluasi/2025/Bappelitbangda/2025_UK_UK06_Bappelitbangda_20250808120347_001.pdf', 412747, 'application/pdf', 19, '{\"original_filename\":\"OSNP Komputer Informatika-2.pdf\",\"kode_instrumen\":\"UK06\",\"unit_type\":\"UK\",\"upload_timestamp\":\"20250808120347\",\"counter\":1,\"tahun_evaluasi\":\"2025\",\"opd_singkatan\":\"Bappelitbangda\",\"folder_structure\":\"2025\\/Bappelitbangda\"}', 1, '2025-08-08 12:03:47'),
(12, 1, 2, 7, 'Keterangan+Paket+Utilitas.pdf', 'evaluasi/2025/Bappelitbangda/2025_UK_UK07_Bappelitbangda_20250808120821_001.pdf', 489670, 'application/pdf', 19, '{\"original_filename\":\"Keterangan+Paket+Utilitas.pdf\",\"kode_instrumen\":\"UK07\",\"unit_type\":\"UK\",\"upload_timestamp\":\"20250808120821\",\"counter\":1,\"tahun_evaluasi\":\"2025\",\"opd_singkatan\":\"Bappelitbangda\",\"folder_structure\":\"2025\\/Bappelitbangda\"}', 1, '2025-08-08 12:08:21'),
(13, 1, 2, 8, 'JAWABAN SOAL PEMROGRAMAN F.pdf', 'evaluasi/2025/Bappelitbangda/2025_UK_UK08_Bappelitbangda_20250808120901_001.pdf', 692756, 'application/pdf', 19, '{\"original_filename\":\"JAWABAN SOAL PEMROGRAMAN F.pdf\",\"kode_instrumen\":\"UK08\",\"unit_type\":\"UK\",\"upload_timestamp\":\"20250808120901\",\"counter\":1,\"tahun_evaluasi\":\"2025\",\"opd_singkatan\":\"Bappelitbangda\",\"folder_structure\":\"2025\\/Bappelitbangda\"}', 1, '2025-08-08 12:09:01'),
(14, 1, 2, 9, '25 silaturrahmi penutup.pdf', 'evaluasi/2025/Bappelitbangda/2025_UK_UK09_Bappelitbangda_20250808121308_001.pdf', 389258, 'application/pdf', 19, '{\"original_filename\":\"25 silaturrahmi penutup.pdf\",\"kode_instrumen\":\"UK09\",\"unit_type\":\"UK\",\"upload_timestamp\":\"20250808121308\",\"counter\":1,\"tahun_evaluasi\":\"2025\",\"opd_singkatan\":\"Bappelitbangda\",\"folder_structure\":\"2025\\/Bappelitbangda\"}', 1, '2025-08-08 12:13:08'),
(15, 1, 2, 10, 'Alur Proses Bisnis SIMFONI ARSIP.pdf', 'evaluasi/2025/Bappelitbangda/2025_UK_UK10_Bappelitbangda_20250808121318_001.pdf', 269504, 'application/pdf', 19, '{\"original_filename\":\"Alur Proses Bisnis SIMFONI ARSIP.pdf\",\"kode_instrumen\":\"UK10\",\"unit_type\":\"UK\",\"upload_timestamp\":\"20250808121318\",\"counter\":1,\"tahun_evaluasi\":\"2025\",\"opd_singkatan\":\"Bappelitbangda\",\"folder_structure\":\"2025\\/Bappelitbangda\"}', 1, '2025-08-08 12:13:18'),
(16, 1, 2, 11, 'Sistem Kajian Teknis Hukum.pdf', 'evaluasi/2025/Bappelitbangda/2025_UK_UK11_Bappelitbangda_20250808121329_001.pdf', 193350, 'application/pdf', 19, '{\"original_filename\":\"Sistem Kajian Teknis Hukum.pdf\",\"kode_instrumen\":\"UK11\",\"unit_type\":\"UK\",\"upload_timestamp\":\"20250808121329\",\"counter\":1,\"tahun_evaluasi\":\"2025\",\"opd_singkatan\":\"Bappelitbangda\",\"folder_structure\":\"2025\\/Bappelitbangda\"}', 1, '2025-08-08 12:13:29'),
(17, 1, 2, 12, 'JAWABAN SOAL PEMROGRAMAN F.pdf', 'evaluasi/2025/Bappelitbangda/2025_UK_UK12_Bappelitbangda_20250808121338_001.pdf', 692756, 'application/pdf', 19, '{\"original_filename\":\"JAWABAN SOAL PEMROGRAMAN F.pdf\",\"kode_instrumen\":\"UK12\",\"unit_type\":\"UK\",\"upload_timestamp\":\"20250808121338\",\"counter\":1,\"tahun_evaluasi\":\"2025\",\"opd_singkatan\":\"Bappelitbangda\",\"folder_structure\":\"2025\\/Bappelitbangda\"}', 1, '2025-08-08 12:13:38'),
(18, 1, 2, 13, 'JAWABAN SOAL PEMROGRAMAN F.pdf', 'evaluasi/2025/Bappelitbangda/2025_UK_UK13_Bappelitbangda_20250808121356_001.pdf', 692756, 'application/pdf', 19, '{\"original_filename\":\"JAWABAN SOAL PEMROGRAMAN F.pdf\",\"kode_instrumen\":\"UK13\",\"unit_type\":\"UK\",\"upload_timestamp\":\"20250808121356\",\"counter\":1,\"tahun_evaluasi\":\"2025\",\"opd_singkatan\":\"Bappelitbangda\",\"folder_structure\":\"2025\\/Bappelitbangda\"}', 1, '2025-08-08 12:13:56'),
(19, 1, 2, 14, 'skp 2024-muka.pdf', 'evaluasi/2025/Bappelitbangda/2025_UK_UK14_Bappelitbangda_20250808121406_001.pdf', 823767, 'application/pdf', 19, '{\"original_filename\":\"skp 2024-muka.pdf\",\"kode_instrumen\":\"UK14\",\"unit_type\":\"UK\",\"upload_timestamp\":\"20250808121406\",\"counter\":1,\"tahun_evaluasi\":\"2025\",\"opd_singkatan\":\"Bappelitbangda\",\"folder_structure\":\"2025\\/Bappelitbangda\"}', 1, '2025-08-08 12:14:06'),
(20, 1, 2, 15, 'Analisis Kritis RPJMD HSS 2018-2023.pdf', 'evaluasi/2025/Bappelitbangda/2025_UK_UK15_Bappelitbangda_20250808121422_001.pdf', 219666, 'application/pdf', 19, '{\"original_filename\":\"Analisis Kritis RPJMD HSS 2018-2023.pdf\",\"kode_instrumen\":\"UK15\",\"unit_type\":\"UK\",\"upload_timestamp\":\"20250808121422\",\"counter\":1,\"tahun_evaluasi\":\"2025\",\"opd_singkatan\":\"Bappelitbangda\",\"folder_structure\":\"2025\\/Bappelitbangda\"}', 1, '2025-08-08 12:14:22'),
(21, 1, 2, 16, 'Daftar Modul Simfoni Arsip.pdf', 'evaluasi/2025/Bappelitbangda/2025_UK_UK16_Bappelitbangda_20250808121431_001.pdf', 89466, 'application/pdf', 19, '{\"original_filename\":\"Daftar Modul Simfoni Arsip.pdf\",\"kode_instrumen\":\"UK16\",\"unit_type\":\"UK\",\"upload_timestamp\":\"20250808121431\",\"counter\":1,\"tahun_evaluasi\":\"2025\",\"opd_singkatan\":\"Bappelitbangda\",\"folder_structure\":\"2025\\/Bappelitbangda\"}', 1, '2025-08-08 12:14:31'),
(22, 1, 2, 17, 'Sistem Jaringan.pdf', 'evaluasi/2025/Bappelitbangda/2025_UK_UK17_Bappelitbangda_20250808121441_001.pdf', 276938, 'application/pdf', 19, '{\"original_filename\":\"Sistem Jaringan.pdf\",\"kode_instrumen\":\"UK17\",\"unit_type\":\"UK\",\"upload_timestamp\":\"20250808121441\",\"counter\":1,\"tahun_evaluasi\":\"2025\",\"opd_singkatan\":\"Bappelitbangda\",\"folder_structure\":\"2025\\/Bappelitbangda\"}', 1, '2025-08-08 12:14:41'),
(23, 1, 2, 18, 'JAWABAN SOAL PEMROGRAMAN F.pdf', 'evaluasi/2025/Bappelitbangda/2025_UK_UK18_Bappelitbangda_20250808121448_001.pdf', 692756, 'application/pdf', 19, '{\"original_filename\":\"JAWABAN SOAL PEMROGRAMAN F.pdf\",\"kode_instrumen\":\"UK18\",\"unit_type\":\"UK\",\"upload_timestamp\":\"20250808121448\",\"counter\":1,\"tahun_evaluasi\":\"2025\",\"opd_singkatan\":\"Bappelitbangda\",\"folder_structure\":\"2025\\/Bappelitbangda\"}', 1, '2025-08-08 12:14:48'),
(24, 1, 2, 19, '25 silaturrahmi penutup.pdf', 'evaluasi/2025/Bappelitbangda/2025_UK_UK19_Bappelitbangda_20250808121454_001.pdf', 389258, 'application/pdf', 19, '{\"original_filename\":\"25 silaturrahmi penutup.pdf\",\"kode_instrumen\":\"UK19\",\"unit_type\":\"UK\",\"upload_timestamp\":\"20250808121454\",\"counter\":1,\"tahun_evaluasi\":\"2025\",\"opd_singkatan\":\"Bappelitbangda\",\"folder_structure\":\"2025\\/Bappelitbangda\"}', 1, '2025-08-08 12:14:54');

-- --------------------------------------------------------

--
-- Table structure for table `evaluation_notes`
--

CREATE TABLE `evaluation_notes` (
  `id` int NOT NULL,
  `workflow_id` int NOT NULL,
  `stage_id` int NOT NULL,
  `instrumen_id` int DEFAULT NULL,
  `note_type` enum('general','instrumen','review','correction') NOT NULL DEFAULT 'general',
  `notes` text NOT NULL,
  `created_by` int NOT NULL,
  `is_private` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `instrumen`
--

CREATE TABLE `instrumen` (
  `id` int NOT NULL,
  `tahun_id` int NOT NULL,
  `kode` varchar(10) NOT NULL,
  `aspek` varchar(100) DEFAULT NULL,
  `sub_aspek` varchar(100) DEFAULT NULL,
  `pernyataan` text NOT NULL,
  `tipe` enum('uk','up','auditor') NOT NULL,
  `urutan` int DEFAULT '0',
  `aktif` tinyint(1) DEFAULT '1',
  `definisi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `instrumen`
--

INSERT INTO `instrumen` (`id`, `tahun_id`, `kode`, `aspek`, `sub_aspek`, `pernyataan`, `tipe`, `urutan`, `aktif`, `definisi`) VALUES
(1, 2, 'UK01', 'Pengelolaan Arsip Dinamis', 'Pengendalian Naskah Dinas', 'Pengendalian naskah dinas masuk', 'uk', 1, 1, '<p><strong>1.</strong><strong style=\"font-family: Times New Roman;\">&nbsp;&nbsp;&nbsp;&nbsp;</strong><strong>Penerimaan naskah dinas masuk</strong></p><ul><li>Penerimaan naskah dinas dianggap sah apabila diterima oleh petugas atau pihak yang berhak menerima di unit kearsipan</li><li>Bukti dukung berupa dokumentasi yang menunjukkan penerimaan naskah dinas masuk oleh unit kearsipan. </li><li>pada kegiatan ini belum dilaksanakan pencatatan naskah dinas masuk.</li><li>Pada tahap penerimaan, Naskah Dinas masuk yang diterima dalam sampul tertutup dikelompokkan berdasarkan kategori klasifikasi keamanan: sangat rahasia (SR), rahasia (R), terbatas (T), biasa (B).</li></ul><p><strong>2.</strong><strong style=\"font-family: Times New Roman;\">&nbsp;&nbsp;&nbsp;&nbsp;</strong><strong>Pencatatan/registrasi naskah dinas masuk</strong></p><p>Bukti dukung berupa dokumentasi yang menunjukkan pencatatan/registrasi naskah dinas masuk dan naskah dinas keluar oleh unit kearsipan. Contoh: Sarana pengendalian naskah dinas, berupa: buku agenda naskah dinas masuk dan keluar, kartu kendali, buku ekspedisi dan agenda elektronik.</p><p>Pencatatan/Registrasi paling sedikit memuat:</p><ul><li>nomor urut;</li><li>tanggal penerimaan;</li><li>tanggal dan nomor Naskah Dinas;</li><li>asal Naskah Dinas;</li><li>isi ringkas Naskah Dinas;</li><li>unit kerja yang dituju; dan</li><li>g. keterangan.</li></ul><p><strong>3.</strong><strong style=\"font-family: Times New Roman;\">&nbsp;&nbsp;&nbsp;&nbsp;</strong><strong>Pengarahan naskah dinas masuk</strong></p><ul><li>Bukti dukung berupa dokumentasi yang menunjukkan pengarahan naskah dinas sesuai dengan tujuan naskah.</li><li>Pengarahan Naskah Dinas masuk dengan klasifikasi keamanan sangat rahasia, rahasia, dan terbatas disampaikan langsung kepada Unit Pengolah yang dituju.</li><li>Pengarahan Naskah Dinas masuk dengan kategori biasa/terbuka dilakukan dengan membuka, membaca dan memahami keseluruhan isi dan maksud Naskah Dinas untuk mengetahui Unit Pengolah yang akan menindaklanjuti Naskah Dinas tersebut.</li></ul><p>4.<span style=\"font-family: Times New Roman;\">&nbsp;&nbsp;&nbsp;&nbsp;</span>Penyampaian naskah dinas masuk</p><p>Bukti dukung berupa dokumentasi yang menunjukkan penyampaian naskah dinas/telah diterima sesuai unit yang tertuju. Contoh: Buku ekspedisi naskah dinas masuk atau lembar tanda terima penyampaian.</p><p>Bukti penyampaian memuat informasi tentang:</p><ul><li>a. nomor urut pencatatan;</li><li>b. tanggal dan nomor Naskah Dinas;</li></ul><p>1. Peraturan Arsip Nasional Republik Indonesia Nomor 5 Tahun 2021 Tentang Pedoman Umum Tata Naskah Dinas</p><p>2. Peraturan terkait Penyelenggaraan Kearsipan, Pengelolaan Arsip Dinamis, dan Tata Naskah Dinas yang berlaku di masing-masing instansi.</p>'),
(2, 2, 'UK02', 'Pengelolaan Arsip Dinamis', 'Pengendalian Naskah Dinas', 'Pengendalian naskah dinas keluar', 'uk', 2, 1, '<p><span style=\"color: black;\">Bukti dukung berupa dokumentasi yang menunjukkan pencatatan/registrasi&nbsp;naskah dinas keluar oleh unit kearsipan. Contoh: Sarana pengendalian naskah dinas, berupa: buka agenda naskah dinas keluar, dan agenda elektronik.</span></p><p><span style=\"color: black;\"> </span></p><p><span style=\"color: black;\"> Pencatatan/Registrasi paling sedikit memuat:</span></p><p><span style=\"color: black;\"> a. nomor urut;</span></p><p><span style=\"color: black;\"> b. tanggal naskah dinas;</span></p><p><span style=\"color: black;\"> c. nomor Naskah Dinas;</span></p><p><span style=\"color: black;\"> d. tujuan Naskah Dinas;</span></p><p><span style=\"color: black;\"> e. isi ringkas Naskah Dinas;</span></p><p><span style=\"color: black;\"> f.&nbsp;unit kerja yang membuat surat; dan</span></p><p><span style=\"color: black;\"> g. keterangan.</span></p><p><span style=\"color: black;\">&nbsp;</span></p><p><span style=\"color: black;\">Penggandaan naskah dinas keluar dilakukan untuk naskah dinas konvensional dan terdapat lebih dari 1 tujuan surat atau tembusan. Kegiatan ini dibuktikan dengan buku ekspedisi. Uji petik terhadap naskah dinas yang ditujukan lebih dari 1 atau terdapat tembusan naskah dinas.</span></p><p><span style=\"color: black;\"> </span></p><p><span style=\"color: black;\"> Penggandaan naskah dinas tidak dilakukan untuk naskah dinas elektronik, sehingga pilihan pada kriteria ini adalah \"Ya\"</span></p><p><span style=\"color: black;\">&nbsp;</span></p><p><span style=\"color: black;\">Khusus untuk unit kersipan yang masih melakukan pengiriman naskah dinas secara konvensional, bukti dukung berupa dokumentasi yang menunjukkan pengiriman naskah dinas keluar oleh unit kearsipan. Contoh : Buku ekspedisi keluar</span></p><p><span style=\"color: black;\"> </span></p><p><span style=\"color: black;\"> Pengiriman naskah dinas keluar elektronik dibuktikan dengan tangkapan layar pengiriman naskah dinas pada aplikasi SRIKANDI.</span></p><p><span style=\"color: black;\">&nbsp;</span></p><p><span style=\"color: black;\">Jika penyimpanan pertinggal naskah dinas dilakukan oleh unit pengolah maka dibuktikan dengan buku ekspedisi penyerahan pertinggal naskah dinas kepada unit pengolah.</span></p><p><span style=\"color: black;\"> Jika penyimpanan pertinggal naskah dinas dilakukan oleh unit kearsipan maka dibuktikan dengan dokumentasi penyimpanan pertinggal naskah dinas berupa daftar arsip.</span></p>'),
(3, 2, 'UK03', 'Pengelolaan Arsip Dinamis', 'Penggunaan', 'Layanan arsip inaktif berdasarkan SKKAAD', 'uk', 3, 1, ''),
(4, 2, 'UK04', 'Pengelolaan Arsip Dinamis', 'Pemeliharaan', 'Penataan arsip inaktif', 'uk', 4, 1, ''),
(5, 2, 'UK05', 'Pengelolaan Arsip Dinamis', 'Pemeliharaan', 'Daftar arsip inaktif tersedia', 'uk', 5, 1, ''),
(6, 2, 'UK06', 'Pengelolaan Arsip Dinamis', 'Pemeliharaan', 'Daftar arsip sesuai ketentuan', 'uk', 6, 1, ''),
(7, 2, 'UK07', 'Pengelolaan Arsip Dinamis', 'Pemeliharaan', 'Retensi arsip sesuai JRA', 'uk', 7, 1, ''),
(8, 2, 'UK08', 'Pengelolaan Arsip Dinamis', 'Pemeliharaan', 'Penyimpanan sesuai bentuk & media', 'uk', 8, 1, ''),
(9, 2, 'UK09', 'Pengelolaan Arsip Dinamis', 'Pemeliharaan', 'Alih media arsip inaktif permanen', 'uk', 9, 1, ''),
(10, 2, 'UK10', 'Pengelolaan Arsip Dinamis', 'Penyusutan', 'Pemindahan UP ke UK (<10 tahun)', 'uk', 10, 1, ''),
(11, 2, 'UK11', 'Pengelolaan Arsip Dinamis', 'Penyusutan', 'Pemindahan ke UK I (≥10 tahun)', 'uk', 11, 1, ''),
(12, 2, 'UK12', 'Pengelolaan Arsip Dinamis', 'Penyusutan', 'Pemusnahan arsip (<10 tahun)', 'uk', 12, 1, ''),
(13, 2, 'UK13', 'Pengelolaan Arsip Dinamis', 'Penyusutan', 'Penyerahan arsip statis ke LKD', 'uk', 13, 1, ''),
(14, 2, 'UK14', 'Sumber Daya Kearsipan', 'SDM Kearsipan', 'Ketersediaan arsiparis tersertifikasi', 'uk', 14, 1, ''),
(15, 2, 'UK15', 'Sumber Daya Kearsipan', 'SDM Kearsipan', 'Jumlah arsiparis tersertifikasi', 'uk', 15, 1, ''),
(16, 2, 'UK16', 'Sumber Daya Kearsipan', 'SDM Kearsipan', 'Pengembangan kompetensi arsiparis', 'uk', 16, 1, ''),
(17, 2, 'UK17', 'Sumber Daya Kearsipan', 'SDM Kearsipan', 'Kompetensi teknis pengelola arsip', 'uk', 17, 1, ''),
(18, 2, 'UK18', 'Sumber Daya Kearsipan', 'Sarana & Prasarana', 'Ruangan penyimpanan sesuai kriteria', 'uk', 18, 1, ''),
(19, 2, 'UK19', 'Sumber Daya Kearsipan', 'Sarana & Prasarana', 'Peralatan penyimpanan sesuai dan berfungsi', 'uk', 19, 1, ''),
(20, 2, 'UP01', 'Pengelolaan Arsip Dinamis', 'Penciptaan – Elektronik', 'Unit pengolah membuat naskah dinas sesuai dengan tata naskah dinas yang berlaku.', 'up', 1, 1, '<p>Akun unit pengolah adalah akun kepala perangkat daerah untuk wilayah timur dan untuk wilayah barat disesuaikan dengan akun kepala bidang dan memiliki minimal 10 sampel naskah dinas yang minimal terdiri dari 3 jenis naskah dinas.</p><p>Bukti dukung yang disampaikan berupa tangkapan layar tampilan pada menu \"Daftar Naskah Keluar\" dan unduhan sampel naskah dinas dari akun Kepala Unit Pengolah. </p><p>Jika menggunakan aplikasi SRIKANDI:</p><ol><li>Sampel naskah dinas diambil pada saat kegiatan self assesment/verifikasi lapangan.</li><li>Sampel naskah dinas berupa 10 naskah yang ditampilkan melalui menu \"Daftar Naskah Keluar\" dengan filter TERKIRIM pada kolom STATUS KIRIM. (Naskah Dinas Khas hanya berupa lampiran di SRIKANDI dan untuk produk final hukum harus di lihat dari JDIH)</li><li>Sampel naskah dinas sebanyak 10 naskah dinas dengan ketentuan:</li><li>a) Apabila unit pengolah menghasilkan naskah dinas khas (naskah dinas yang secara spesifik dihasilkan sesuai dengan fungsi unit pengolah), maka jumlah sampel sebanyak 9 naskah dinas ditambah 1 naskah dinas khas di menu \"Daftar Naskah Keluar\". </li></ol><ul><li>b) Apabila unit pengolah tidak menghasilkan naskah dinas khas (naskah dinas yang secara spesifik dihasilkan sesuai dengan fungsi unit pengolah), maka jumlah sampel sebanyak 10 naskah dinas di menu \"Daftar Naskah Keluar\".</li></ul><p>Contoh naskah dinas khas:</p><ul><li>Unit dengan fungsi Pelatihan dan Pendidikan = STTPL</li><li>Unit dengan fungsi Hukum = Produk Hukum</li><li>Unit dengan fungsi Kerjasama = MoU</li><li>(disesuaikan dengan fungsi dari unit pengolah yang menjadi objek pengawasan).</li></ul><p>4. Kesesuaian naskah dinas yang diperiksa meliputi:</p><ol><li>Penomoran naskah dinas (pemberian nomor dan pencantuman kode klasifikasi). (Untuk di SRIKANDI penomoran naskah dinas tersentral di UK)</li><li>Struktur naskah dinas (kepala, batang tubuh/isi, dan kaki naskah).</li><li>Format naskah dinas (jenis huruf, ukuran huruf, nomor halaman, tembusan, lampiran, dan penggunaan logo/lambang negara).</li></ol><p>Apabila salah satu kesesuaian tidak terpenuhi, maka diputuskan tidak sesuai dengan Tata Naskah Dinas yang berlaku.</p><p>&nbsp;</p><p>*) Pengambilan 10 sampel naskah dinas pada aplikasi sejenis SRIKANDI dapat menyesuaikan dengan menu yang memiliki proses bisnis serupa. </p><p>&nbsp;</p><p>Catatan Aplikasi sejenis ketentuan:</p><p>1. Legalitas melalui kebijakan yang ditetapkan oleh pimpinan</p><p>2. Koordinasi dengan kominfo terkait data aplikasi sejenis SRIKANDI (menunggu koordinasi)</p><p>&nbsp;</p><p>Proses Bisnis Kearsipan:</p><p>&nbsp;1. Penciptaan;</p><p>&nbsp;2. Penggunaan; dan</p><p>&nbsp;3. Pemeliharaan (pemberkasan).</p><p>&nbsp;</p><ul><li>Untuk melihat pemberkasan: menggunakan fitur naskah masuk dan naskah keluar pada akun pencatat surat utama, kemudian pada kolom pencarian, cari berdasarkan tahun dan status berkas.</li></ul>'),
(21, 2, 'UP02', 'Pengelolaan Arsip Dinamis', 'Penciptaan – Elektronik', 'Pimpinan unit pengolah menandatangani naskah dinas yang dibuat oleh unit pengolah menggunakan TTE terverifikasi.', 'up', 2, 1, ''),
(22, 2, 'UP03', 'Pengelolaan Arsip Dinamis', 'Penciptaan – Elektronik', 'Jumlah naskah dinas yang telah ditandatangani dan dikirim melalui aplikasi SRIKANDI/aplikasi sejenis.', 'up', 3, 1, ''),
(23, 2, 'UP04', 'Pengelolaan Arsip Dinamis', 'Penciptaan – Elektronik', 'Jumlah naskah dinas yang ditindaklanjuti melalui aplikasi SRIKANDI/aplikasi sejenis.', 'up', 4, 1, ''),
(24, 2, 'UP05', 'Pengelolaan Arsip Dinamis', 'Penciptaan – Konvensional', 'Pembuatan naskah dinas sesuai dengan Tata Naskah Dinas yang berlaku.', 'up', 5, 1, ''),
(25, 2, 'UP06', 'Pengelolaan Arsip Dinamis', 'Penciptaan – Konvensional', 'Unit pengolah mengendalikan naskah dinas masuk konvensional.', 'up', 6, 1, ''),
(26, 2, 'UP07', 'Pengelolaan Arsip Dinamis', 'Penciptaan – Konvensional', 'Unit pengolah mengendalikan naskah dinas keluar konvensional.', 'up', 7, 1, ''),
(27, 2, 'UP08', 'Pengelolaan Arsip Dinamis', 'Penggunaan – Elektronik', 'Penggunaan SRIKANDI/aplikasi sejenis di Pemerintah Daerah.', 'up', 8, 1, ''),
(28, 2, 'UP09', 'Pengelolaan Arsip Dinamis', 'Penggunaan – Konvensional', 'Unit pengolah melayankan arsip aktif konvensional berdasarkan SKKAAD.', 'up', 9, 1, ''),
(29, 2, 'UP10', 'Pengelolaan Arsip Dinamis', 'Pemeliharaan – Elektronik', 'Pemberkasan arsip aktif pada aplikasi.', 'up', 10, 1, ''),
(30, 2, 'UP11', 'Pengelolaan Arsip Dinamis', 'Pemeliharaan – Elektronik', 'Persentase pemberkasan arsip aktif.', 'up', 11, 1, ''),
(31, 2, 'UP12', 'Pengelolaan Arsip Dinamis', 'Pemeliharaan – Elektronik', 'Penyusunan dan penyampaian daftar arsip aktif.', 'up', 12, 1, ''),
(32, 2, 'UP13', 'Pengelolaan Arsip Dinamis', 'Pemeliharaan – Elektronik', 'Berkas yang ditutup tidak melewati retensi aktif.', 'up', 13, 1, ''),
(33, 2, 'UP14', 'Pengelolaan Arsip Dinamis', 'Pemeliharaan – Konvensional', 'Pemberkasan arsip aktif konvensional.', 'up', 14, 1, ''),
(34, 2, 'UP15', 'Pengelolaan Arsip Dinamis', 'Pemeliharaan – Konvensional', 'Persentase pemberkasan arsip aktif konvensional.', 'up', 15, 1, ''),
(35, 2, 'UP16', 'Pengelolaan Arsip Dinamis', 'Pemeliharaan – Konvensional', 'Penyusunan dan penyampaian daftar arsip aktif konvensional.', 'up', 16, 1, ''),
(36, 2, 'UP17', 'Pengelolaan Arsip Dinamis', 'Pemeliharaan – Konvensional', 'Berkas yang ditutup tidak melewati retensi aktif konvensional.', 'up', 17, 1, ''),
(37, 2, 'UP18', 'Pengelolaan Arsip Dinamis', 'Pemeliharaan – Konvensional', 'Penyimpanan arsip aktif konvensional sesuai media.', 'up', 18, 1, ''),
(38, 2, 'UP19', 'Pengelolaan Arsip Dinamis', 'Pemeliharaan – Konvensional', 'Alih media arsip aktif konvensional.', 'up', 19, 1, ''),
(39, 2, 'UP20', 'Pengelolaan Arsip Dinamis', 'Pemeliharaan – Konvensional', 'Arsip vital.', 'up', 20, 1, ''),
(40, 2, 'UP21', 'Pengelolaan Arsip Dinamis', 'Penyusutan – Elektronik', 'Pemindahan arsip inaktif pada aplikasi.', 'up', 21, 1, ''),
(41, 2, 'UP22', 'Pengelolaan Arsip Dinamis', 'Penyusutan – Konvensional', 'Pemindahan arsip inaktif konvensional (5 tahun terakhir).', 'up', 22, 1, ''),
(42, 2, 'UP23', 'Pengelolaan Arsip Dinamis', 'Penyusutan – Konvensional', 'Intensitas pemindahan arsip inaktif konvensional.', 'up', 23, 1, ''),
(43, 2, 'UP24', 'Sumber Daya Kearsipan', 'SDM Kearsipan', 'Ketersediaan arsiparis tersertifikasi.', 'up', 24, 1, ''),
(44, 2, 'UP25', 'Sumber Daya Kearsipan', 'SDM Kearsipan', 'Jumlah arsiparis tersertifikasi.', 'up', 25, 1, ''),
(45, 2, 'UP26', 'Sumber Daya Kearsipan', 'SDM Kearsipan', 'Kompetensi teknis pengelola arsip.', 'up', 26, 1, ''),
(46, 2, 'UP27', 'Sumber Daya Kearsipan', 'Sarana dan Prasarana – Konvensional', 'Ketersediaan sarana penyimpanan arsip aktif konvensional.', 'up', 27, 1, ''),
(47, 2, 'UP28', 'Sumber Daya Kearsipan', 'Sarana dan Prasarana – Konvensional', 'Penyimpanan arsip kartografi/kearsitekturan/media baru.', 'up', 28, 1, '');

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_evaluasi`
--

CREATE TABLE `jadwal_evaluasi` (
  `id` int NOT NULL,
  `tahun_id` int NOT NULL,
  `tahapan_id` int DEFAULT NULL,
  `tahapan` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `mulai` date NOT NULL,
  `selesai` date NOT NULL,
  `aktif` tinyint(1) DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `jadwal_evaluasi`
--

INSERT INTO `jadwal_evaluasi` (`id`, `tahun_id`, `tahapan_id`, `tahapan`, `mulai`, `selesai`, `aktif`) VALUES
(1, 2, 1, 'Persiapan', '2025-07-01', '2025-08-01', 1),
(2, 2, 2, 'Evaluasi Mandiri', '2025-08-01', '2025-08-23', 1),
(3, 2, 3, 'Review Auditor/RHAS', '2025-08-08', '2025-09-15', 1),
(4, 2, 4, 'Perbaikan Evaluasi Mandiri', '2025-09-16', '2025-10-01', 1),
(5, 2, 5, 'Evaluasi Final', '2025-10-02', '2025-11-02', 1),
(6, 2, 6, 'Penyampaian LAKI', '2025-11-03', '2026-11-10', 1),
(7, 3, 1, 'Pengisian data umum Unit', '2026-08-01', '2026-08-07', 1),
(8, 3, 2, 'Evaluasi Mandiri Unit', '2026-08-08', '2026-09-08', 1),
(9, 3, 3, 'Penyampaian Laporan RHAS', '2026-09-09', '2026-09-15', 1),
(10, 3, 4, 'Perbaikan Evaluasi Mandiri Unit', '2026-09-16', '2026-10-01', 1),
(11, 3, 5, 'Evaluasi Final Auditor', '2026-10-02', '2026-11-02', 1),
(12, 3, 6, 'Penyampaian LAKI Unit', '2026-11-03', '2026-11-10', 1);

-- --------------------------------------------------------

--
-- Table structure for table `jawaban_evaluasi`
--

CREATE TABLE `jawaban_evaluasi` (
  `id` int NOT NULL,
  `tahun_id` int NOT NULL,
  `user_id` int NOT NULL,
  `unit_kearsipan_id` int DEFAULT NULL,
  `unit_pengolah_id` int DEFAULT NULL,
  `workflow_id` int DEFAULT NULL,
  `stage_id` int DEFAULT NULL,
  `instrumen_id` int NOT NULL,
  `skor_mandiri` decimal(5,2) DEFAULT NULL,
  `skor_review` decimal(5,2) DEFAULT NULL,
  `skor_review_mandiri` decimal(5,2) DEFAULT NULL,
  `catatan_review_mandiri` text,
  `skor_final` decimal(5,2) DEFAULT NULL,
  `last_updated_stage` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `bukti_file` json DEFAULT NULL COMMENT 'JSON array of file paths/info',
  `skor_review_final` decimal(5,2) DEFAULT NULL,
  `catatan_review_final` text,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `jawaban_evaluasi`
--

INSERT INTO `jawaban_evaluasi` (`id`, `tahun_id`, `user_id`, `unit_kearsipan_id`, `unit_pengolah_id`, `workflow_id`, `stage_id`, `instrumen_id`, `skor_mandiri`, `skor_review`, `skor_review_mandiri`, `catatan_review_mandiri`, `skor_final`, `last_updated_stage`, `updated_by`, `bukti_file`, `skor_review_final`, `catatan_review_final`, `updated_at`, `created_at`, `created_by`) VALUES
(2, 2, 19, NULL, NULL, NULL, NULL, 1, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-08-08 19:51:38', '2025-08-08 11:51:38', NULL),
(3, 2, 19, NULL, NULL, NULL, NULL, 2, 2.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-08-08 20:15:43', '2025-08-08 11:51:38', NULL),
(4, 2, 19, NULL, NULL, NULL, NULL, 3, 3.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-08-08 19:51:38', '2025-08-08 11:51:38', NULL),
(5, 2, 19, NULL, NULL, NULL, NULL, 4, 4.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-08-08 20:15:43', '2025-08-08 11:58:31', NULL),
(6, 2, 19, NULL, NULL, NULL, NULL, 5, 5.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-08-08 20:15:43', '2025-08-08 12:03:51', NULL),
(7, 2, 19, NULL, NULL, NULL, NULL, 6, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-08-08 20:15:43', '2025-08-08 12:03:51', NULL),
(8, 2, 19, NULL, NULL, NULL, NULL, 7, 2.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-08-08 20:15:43', '2025-08-08 12:08:27', NULL),
(9, 2, 19, NULL, NULL, NULL, NULL, 8, 3.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-08-08 20:15:43', '2025-08-08 12:09:05', NULL),
(10, 2, 19, NULL, NULL, NULL, NULL, 9, 4.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-08-08 20:15:43', '2025-08-08 12:13:41', NULL),
(11, 2, 19, NULL, NULL, NULL, NULL, 10, 5.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-08-08 20:15:43', '2025-08-08 12:13:41', NULL),
(12, 2, 19, NULL, NULL, NULL, NULL, 11, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-08-08 20:15:43', '2025-08-08 12:13:41', NULL),
(13, 2, 19, NULL, NULL, NULL, NULL, 12, 2.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-08-08 20:15:43', '2025-08-08 12:13:41', NULL),
(14, 2, 19, NULL, NULL, NULL, NULL, 13, 3.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-08-08 20:15:43', '2025-08-08 12:15:43', NULL),
(15, 2, 19, NULL, NULL, NULL, NULL, 14, 4.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-08-08 20:15:43', '2025-08-08 12:15:43', NULL),
(16, 2, 19, NULL, NULL, NULL, NULL, 15, 5.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-08-08 20:15:43', '2025-08-08 12:15:43', NULL),
(17, 2, 19, NULL, NULL, NULL, NULL, 16, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-08-08 20:15:43', '2025-08-08 12:15:43', NULL),
(18, 2, 19, NULL, NULL, NULL, NULL, 17, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-08-08 20:15:43', '2025-08-08 12:15:43', NULL),
(19, 2, 19, NULL, NULL, NULL, NULL, 18, 3.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-08-08 20:15:43', '2025-08-08 12:15:43', NULL),
(20, 2, 19, NULL, NULL, NULL, NULL, 19, 4.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-08-08 20:15:43', '2025-08-08 12:15:43', NULL),
(22, 2, 6, 1, NULL, NULL, NULL, 1, 3.00, NULL, NULL, NULL, NULL, NULL, 6, NULL, NULL, NULL, '2025-08-09 09:21:52', '2025-08-09 01:21:52', 6);

-- --------------------------------------------------------

--
-- Table structure for table `levels`
--

CREATE TABLE `levels` (
  `id` int NOT NULL,
  `nama_level` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `levels`
--

INSERT INTO `levels` (`id`, `nama_level`) VALUES
(1, 'admin'),
(2, 'auditor'),
(3, 'penanggungjawab_uk'),
(4, 'penanggungjawab_up'),
(5, 'Publik');

-- --------------------------------------------------------

--
-- Table structure for table `login_attempts`
--

CREATE TABLE `login_attempts` (
  `id` int NOT NULL,
  `username` varchar(100) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `user_agent` text,
  `attempt_time` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `success` tinyint(1) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `login_attempts`
--

INSERT INTO `login_attempts` (`id`, `username`, `ip_address`, `user_agent`, `attempt_time`, `success`) VALUES
(1, 'syams', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.102.3 Chrome/134.0.6998.205 Electron/35.6.0 Safari/537.36', '2025-08-02 08:58:07', 0),
(2, 'sysyam', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-03 01:50:09', 0),
(7, 'andi', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:02:38', 0),
(9, 'vk_23', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:07:42', 0);

-- --------------------------------------------------------

--
-- Table structure for table `login_logs`
--

CREATE TABLE `login_logs` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `login_time` datetime DEFAULT CURRENT_TIMESTAMP,
  `logout_time` datetime DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `status` enum('success','failed','logout') DEFAULT 'success',
  `message` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `login_logs`
--

INSERT INTO `login_logs` (`id`, `user_id`, `username`, `login_time`, `logout_time`, `ip_address`, `user_agent`, `status`, `message`) VALUES
(9, 6, 'syam', '2025-01-03 08:30:00', '2025-01-03 17:45:00', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7)', 'logout', 'Logout berhasil'),
(10, 6, 'syam', '2025-01-03 09:15:30', '2025-08-03 22:52:23', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7)', 'logout', 'Logout berhasil'),
(12, 6, 'syam', '2025-01-02 07:45:00', '2025-01-02 16:20:30', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7)', 'logout', 'Logout berhasil'),
(13, 19, 'uk_23', '2025-01-01 10:30:00', '2025-01-01 15:45:30', '192.168.1.150', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)', 'logout', 'Logout berhasil'),
(14, 6, 'syam', '2025-01-01 08:00:00', NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7)', 'failed', 'Password salah'),
(16, 6, 'syam', '2024-12-31 09:30:00', '2024-12-31 18:45:00', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7)', 'logout', 'Logout berhasil'),
(19, 6, 'syam', '2025-08-03 22:52:41', '2025-08-03 23:03:24', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(20, 6, 'syam', '2025-08-03 23:03:34', '2025-08-03 23:10:42', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(21, 6, 'syam', '2025-08-04 16:45:42', NULL, 'unknown', 'unknown', 'success', 'Login berhasil'),
(22, 6, 'syam', '2025-08-04 16:46:48', '2025-08-04 17:30:14', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(23, 19, 'uk_23', '2025-08-04 17:34:10', '2025-08-04 17:37:11', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(24, 19, 'uk_23', '2025-08-04 17:37:21', '2025-08-04 17:54:10', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(25, 19, 'uk_23', '2025-08-04 17:54:42', '2025-08-04 18:35:10', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(26, 6, 'syam', '2025-08-04 18:35:19', '2025-08-04 21:28:43', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(27, 6, 'syam', '2025-08-04 22:32:21', '2025-08-04 22:33:01', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(28, 6, 'syam', '2025-08-04 22:33:10', '2025-08-05 07:42:20', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(29, 6, 'syam', '2025-08-05 07:43:56', NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'success', 'Login berhasil'),
(30, 6, 'syam', '2025-08-05 17:43:04', NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'success', 'Login berhasil'),
(31, 6, 'syam', '2025-08-05 17:43:22', '2025-08-05 17:49:05', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(32, 6, 'syam', '2025-08-05 17:49:22', '2025-08-05 19:02:26', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(33, 6, 'syam', '2025-08-05 19:09:04', '2025-08-05 19:10:23', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(35, 6, 'syam', '2025-08-05 19:35:34', '2025-08-05 19:44:57', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(37, 6, 'syam', '2025-08-05 19:49:56', '2025-08-05 19:52:31', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(39, 6, 'syam', '2025-08-05 19:59:21', '2025-08-05 20:03:14', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(41, 6, 'syam', '2025-08-05 20:12:46', '2025-08-05 21:26:43', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(42, 6, 'syam', '2025-08-05 21:27:15', '2025-08-06 01:16:10', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(43, 19, 'uk_23', '2025-08-06 01:16:30', '2025-08-06 10:23:09', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(44, 6, 'syam', '2025-08-06 10:23:23', '2025-08-06 11:53:20', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(45, 6, 'syam', '2025-08-06 13:05:17', '2025-08-06 13:12:18', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(46, 19, 'uk_23', '2025-08-06 13:12:27', '2025-08-06 13:38:32', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(47, 19, 'uk_23', '2025-08-06 13:38:43', '2025-08-06 14:01:02', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(48, 19, 'uk_23', '2025-08-06 14:01:12', '2025-08-06 14:03:21', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(49, 19, 'uk_23', '2025-08-06 14:03:36', '2025-08-06 14:07:29', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(50, 19, 'uk_23', '2025-08-06 14:07:54', '2025-08-06 14:26:47', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(51, 19, 'uk_23', '2025-08-06 14:26:57', '2025-08-06 14:30:38', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(52, 19, 'uk_23', '2025-08-06 14:30:49', '2025-08-06 14:47:15', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(53, 19, 'uk_23', '2025-08-06 14:47:33', '2025-08-06 14:56:38', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(54, 6, 'syam', '2025-08-06 14:56:48', '2025-08-06 15:05:37', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(55, 6, 'syam', '2025-08-06 15:05:47', '2025-08-06 15:26:00', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(56, 19, 'uk_23', '2025-08-06 15:26:10', '2025-08-06 15:28:32', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(57, 19, 'uk_23', '2025-08-06 15:28:43', '2025-08-06 21:20:32', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(58, 19, 'uk_23', '2025-08-06 23:24:53', NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'success', 'Login berhasil'),
(59, 19, 'uk_23', '2025-08-07 15:04:50', '2025-08-07 16:44:49', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(60, 6, 'syam', '2025-08-07 16:44:59', '2025-08-07 16:55:15', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(61, 6, 'syam', '2025-08-08 15:31:57', '2025-08-08 16:31:28', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(62, 6, 'syam', '2025-08-08 16:32:01', '2025-08-08 16:32:24', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(63, 19, 'uk_23', '2025-08-08 16:32:37', '2025-08-08 19:48:51', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(64, 6, 'syam', '2025-08-08 19:49:18', '2025-08-08 19:49:36', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(65, 19, 'uk_23', '2025-08-08 19:49:47', '2025-08-08 20:16:34', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(66, 6, 'syam', '2025-08-08 20:16:44', '2025-08-08 20:17:46', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(67, 19, 'uk_23', '2025-08-08 20:17:58', '2025-08-08 20:18:38', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(68, 6, 'syam', '2025-08-08 20:18:47', '2025-08-08 20:19:45', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(69, 19, 'uk_23', '2025-08-08 20:20:00', '2025-08-08 20:20:20', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(70, 19, 'uk_23', '2025-08-08 20:20:52', '2025-08-08 20:38:06', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(71, 6, 'syam', '2025-08-08 20:38:16', '2025-08-08 20:39:04', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(72, 19, 'uk_23', '2025-08-08 20:39:16', '2025-08-08 23:46:50', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(73, 19, 'uk_23', '2025-08-08 23:47:03', '2025-08-08 23:49:00', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(74, 6, 'syam', '2025-08-08 23:49:12', '2025-08-09 04:28:50', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(75, 6, 'syam', '2025-08-09 04:29:06', '2025-08-09 07:08:40', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(76, 6, 'syam', '2025-08-09 07:09:10', '2025-08-09 07:17:04', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(77, 6, 'syam', '2025-08-09 07:17:17', '2025-08-09 07:19:21', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(78, 19, 'uk_23', '2025-08-09 07:20:01', '2025-08-09 08:40:00', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(79, 6, 'syam', '2025-08-09 08:40:14', '2025-08-09 08:48:45', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(80, 19, 'uk_23', '2025-08-09 08:48:56', '2025-08-09 08:50:41', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'logout', 'Logout berhasil'),
(81, 6, 'syam', '2025-08-09 08:50:50', NULL, '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', 'success', 'Login berhasil');

-- --------------------------------------------------------

--
-- Table structure for table `menus`
--

CREATE TABLE `menus` (
  `id` int NOT NULL,
  `label` varchar(50) NOT NULL,
  `url` varchar(100) DEFAULT NULL,
  `token` varchar(10) DEFAULT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `parent_id` int DEFAULT NULL,
  `urutan` int DEFAULT '0',
  `definisi` mediumtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `menus`
--

INSERT INTO `menus` (`id`, `label`, `url`, `token`, `icon`, `parent_id`, `urutan`, `definisi`) VALUES
(1, 'Beranda', 'beranda.php', 'w3z8rpqd', 'house-fill', NULL, 1, ''),
(2, 'Admin', NULL, NULL, 'gear-fill', NULL, 2, ''),
(3, 'UK', NULL, NULL, 'archive-fill', NULL, 3, ''),
(4, 'UP', NULL, NULL, 'folder2-open', NULL, 4, ''),
(5, 'Auditor', NULL, NULL, 'clipboard-check-fill', NULL, 5, ''),
(6, 'Laporan', NULL, NULL, 'file-text-fill', NULL, 6, ''),
(7, 'Bantuan', NULL, NULL, 'question-circle-fill', NULL, 7, ''),
(10, 'Pengaturan', 'master/pengaturan.php', 'ek8d9s2v', 'sliders', 2, 1, ''),
(11, 'Master Tahun', 'master/masterTahun.php', 'd2rbv0kz', 'calendar3', 2, 2, ''),
(12, 'Master OPD', 'master/masterOPD.php', 'jx0kw13v', 'building', 2, 3, ''),
(13, 'Master User', 'master/masterUser.php', 'b0w3cpvm', 'people-fill', 2, 5, ''),
(14, 'Master Auditor', 'master/masterAuditor.php', 'a9d2g8qs', 'person-check-fill', 2, 6, ''),
(15, 'Master Form UK', 'master/masterUK.php', 'n7xv0zpd', 'archive', 2, 7, ''),
(16, 'Master Form UP', 'master/masterUP.php', 'u6p3km2c', 'folder', 2, 8, ''),
(17, 'Master Jadwal', 'master/masterJadwal.php', 'e9p3as2w', 'calendar-event', 2, 9, ''),
(19, 'Data Umum', 'UK/dataUmum.php', 'q4c8a1vn', 'info-circle', 3, 1, ''),
(20, 'Evaluasi Mandiri', 'UK/evaluasiMandiri.php', 'y1v9mtcz', 'clipboard-data', 3, 2, ''),
(21, 'RHAS', 'UK/RHAS.php', 'f7xw2mzn', 'file-earmark-text', 3, 3, ''),
(22, 'Evaluasi Final', 'UK/evaluasiFinal.php', 'h4k8p1ds', 'check-circle', 3, 4, ''),
(23, 'LAKI', 'UK/LAKI.php', 'g1z7b9xu', 'award', 3, 5, ''),
(24, 'Data Umum', 'UP/dataUmum.php', 't19uvm8k', 'info-circle', 4, 1, ''),
(25, 'Evaluasi Mandiri', 'UP/evaluasiMandiri.php', 'z2vx7r1p', 'clipboard-data', 4, 2, ''),
(26, 'RHAS', 'UP/RHAS.php', 'j7q3zmwy', 'file-earmark-text', 4, 3, ''),
(27, 'Evaluasi Final', 'UP/evaluasiFinal.php', 'x3mb6zwq', 'check-circle', 4, 4, ''),
(28, 'LAKI', 'UP/LAKI.php', 'm2b5k7pd', 'award', 4, 5, ''),
(29, 'Data Umum', 'auditor/dataUmum.php', 'a1p9sd8e', 'info-circle', 5, 1, ''),
(30, 'Evaluasi Mandiri', 'auditor/evaluasiMandiri.php', 'e5u3vm9s', 'clipboard-data', 5, 2, ''),
(31, 'RHAS', 'auditor/RHAS.php', 'u8k5x2qn', 'file-earmark-text', 5, 3, ''),
(32, 'Evaluasi Final', 'auditor/evaluasiFinal.php', 'q7w1nd3z', 'check-circle', 5, 4, ''),
(33, 'LAKI', 'auditor/LAKI.php', 'p4n8bx9m', 'award', 5, 5, ''),
(34, 'Rangkuman', 'auditor/rangkuman.php', 'hdyj4uh2', 'graph-up', 5, 6, ''),
(35, 'RHAS', 'laporan/RHAS.php', 'k5l3mz9x', 'file-earmark-text', 6, 1, ''),
(36, 'LAKI', 'laporan/LAKI.php', 'm8k2w7pd', 'award', 6, 2, ''),
(37, 'Rangkuman', 'laporan/rangkuman.php', 'ksduav31', 'graph-up', 6, 3, ''),
(38, 'BAB II', 'laporan/BABII.php', 'p1hvmz47', 'book', 6, 4, ''),
(39, 'Rekapitulasi', 'laporan/rekapitulasi.php', 'zo8wrqjp', 'table', 6, 5, ''),
(40, 'Manual Book', 'bantuan/manualBook.php', 'f8w2mqzk', 'book-half', 7, 1, ''),
(41, 'Peraturan/Perundangan Kearsipan', 'bantuan/peraturan.php', 'nx7k3vua', 'journal-text', 7, 2, ''),
(42, 'User', NULL, NULL, 'person-circle', NULL, 8, ''),
(43, 'Login', 'auth/login.php', 'amavcyil', 'box-arrow-in-right', 42, 1, ''),
(44, 'Logout', 'auth/logout.php', 'wzpraoep', 'box-arrow-right', 42, 2, ''),
(45, 'Profil', 'auth/profile.php', 'plhppgnw', 'person-vcard-fill', 42, 3, ''),
(46, 'Ubah Password', 'auth/change_password.php', 'chpwdmnu', 'key', 42, 46, 'Menu untuk mengubah password user'),
(47, 'Organisasi Kearsipan', 'master/masterOrganisasi.php', 'hij12klm34', 'diagram-3-fill', 2, 4, 'Menu untuk menampilkan struktur organisasi kearsipan (OPD > Unit Kearsipan > Unit Pengolah)');

-- --------------------------------------------------------

--
-- Table structure for table `opd`
--

CREATE TABLE `opd` (
  `id` int NOT NULL,
  `nama_opd` varchar(100) NOT NULL,
  `singkatan` varchar(20) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `opd`
--

INSERT INTO `opd` (`id`, `nama_opd`, `singkatan`, `alamat`, `updated_at`) VALUES
(1, 'Sekretariat Daerah', 'SETDA', 'Jl. Pangeran Antasari No.1 Kandangan\nKab. Hulu Sungai Selatan\nKALSEL 71211', '2025-08-01 09:33:34'),
(2, 'Sekretariat DPRD', 'SETWAN', 'Jl. Merah Johansyah, Kandangan Kota, Kec. Kandangan, Kabupaten Hulu Sungai Selatan, Kalimantan Selatan 71217', '2025-08-01 09:33:34'),
(3, 'Inspektorat', 'Inspektorat', 'Jl. Ahmad yani no. 17 telp. 0517-21833 Kode pos 71211 Kandangan', '2025-08-01 09:33:34'),
(4, 'Dinas Pendidikan dan Kebudayaan', 'Disdikbud', 'Jl. Melati No 17 Kandangan', '2025-08-01 09:33:34'),
(5, 'Dinas Kesehatan', 'Dinkes', 'Jl. Jendral Sudirman No. 29 Kandangan Telp / Fax : (0517) 21497 ', '2025-08-01 09:33:34'),
(6, 'Dinas Pekerjaan Umum dan Tata Ruang', 'DPUTR', 'JL Singakarsa no 17 Kandangan', '2025-08-01 09:38:24'),
(7, 'Dinas Perumahan Rakyat, Kawasan Permukiman, dan Lingkungan Hidup', 'DISPERAKPLH', 'l. Jend. A. Yani No.Km.3, Gambah Luar Muka, Kec. Kandangan, Kabupaten Hulu Sungai Selatan, Kalimantan Selatan 71216', '2025-08-01 09:38:24'),
(8, 'Satuan Polisi Pamong Praja dan Pemadam Kebakaran', 'Satpol PP & Damkar', 'l. Jend. Sudirman, Tibung Raya, Kec. Kandangan', '2025-08-01 09:38:24'),
(9, 'Dinas Sosial', 'Dinsos', 'Jl. Kamboja, Kandangan Utara, Kandangan', '2025-08-01 09:38:24'),
(10, 'Dinas Ketahanan Pangan', 'DKP', 'Jl. Kamboja No.15, Kandangan Utara, Kec. Kandangan, Kabupaten Hulu Sungai Selatan, Kalimantan Selatan 71217', '2025-08-01 09:39:09'),
(11, 'Dinas Kependudukan dan Pencatatan Sipil', 'Disdukcapil', 'Kandangan', '2025-07-07 18:04:52'),
(12, 'Dinas Pemberdayaan Masyarakat dan Desa', 'DPMD', 'Kandangan', '2025-07-07 18:04:52'),
(13, 'Dinas Pengendalian Penduduk, KB, Pemberdayaan Perempuan & Perlindungan Anak', 'DP2KBP3A', 'Kandangan', '2025-07-07 18:04:52'),
(14, 'Dinas Perhubungan', 'Dishub', 'Kandangan', '2025-07-07 18:04:52'),
(15, 'Dinas Komunikasi dan Informatika', 'Diskominfo', 'Kandangan', '2025-07-07 18:04:52'),
(16, 'Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu', 'DPMPTSP', 'Kandangan', '2025-07-07 18:04:52'),
(17, 'Dinas Perpustakaan dan Kearsipan', 'Dispusip', 'Kandangan', '2025-07-07 18:04:52'),
(18, 'Dinas Perikanan', 'Diskan', 'Kandangan', '2025-07-07 18:04:52'),
(19, 'Dinas Pemuda, Olahraga, dan Pariwisata', 'Disporapar', 'Kandangan', '2025-07-07 18:04:52'),
(20, 'Dinas Pertanian', 'Distan', 'Kandangan', '2025-07-07 18:04:52'),
(21, 'Dinas Perdagangan', 'Disdag', 'Kandangan', '2025-07-07 18:04:52'),
(22, 'Dinas Tenaga Kerja, Koperasi, UKM, dan Perindustrian', 'DISNAKERKOP UKMPERIN', 'Kandangan', '2025-07-07 18:04:52'),
(23, 'Badan Perencanaan Pembangunan, Penelitian, dan Pengembangan Daerah', 'Bappelitbangda', 'Kandangan', '2025-07-07 18:04:52'),
(24, 'Badan Pengelolaan Keuangan dan Pendapatan Daerah', 'BPKPD', 'Kandangan', '2025-07-07 18:04:52'),
(25, 'Badan Kepegawaian dan Pengembangan Sumber Daya Manusia', 'BKPSDM', 'Kandangan', '2025-07-07 18:04:52'),
(26, 'Badan Kesatuan Bangsa dan Politik', 'Kesbangpol', 'Kandangan', '2025-07-07 18:04:52'),
(27, 'Badan Penanggulangan Bencana Daerah', 'BPBD', 'Kandangan', '2025-07-07 18:04:52'),
(28, 'Kecamatan Kandangan', 'KDG', 'Kandangan', '2025-07-07 18:07:33'),
(29, 'Kecamatan Angkinang', 'ANGK', 'Angkinang', '2025-07-07 18:07:33'),
(30, 'Kecamatan Daha Selatan', 'DSEL', 'Nagara', '2025-07-07 18:07:33'),
(31, 'Kecamatan Daha Utara', 'DHUT', 'Ambarai', '2025-07-07 18:07:33'),
(32, 'Kecamatan Daha Barat', 'DBAR', 'Baruh Jaya', '2025-07-07 18:07:33'),
(33, 'Kecamatan Kalumpang', 'KLMP', 'Kalumpang', '2025-07-07 18:07:33'),
(34, 'Kecamatan Loksado', 'LOKS', 'Loksado', '2025-07-07 18:07:33'),
(35, 'Kecamatan Padang Batung', 'PBTG', 'Padang Batung', '2025-07-07 18:07:33'),
(36, 'Kecamatan Simpur', 'SIMP', 'Simpur', '2025-07-07 18:07:33'),
(37, 'Kecamatan Sungai Raya', 'SRYA', 'Sungai Raya', '2025-07-13 21:53:23'),
(38, 'Kecamatan Telaga Langsat', 'TEGAL', 'Telaga Langsat', '2025-07-07 18:07:33'),
(42, 'Rumah Sakit Umum Daerah Brigjend H.Hasan Basry Kandangan', 'RSUDHB', 'Kandangan, Kab. HSS', '2025-07-31 19:23:01');

-- --------------------------------------------------------

--
-- Table structure for table `pilihan_jawaban`
--

CREATE TABLE `pilihan_jawaban` (
  `id` int NOT NULL,
  `instrumen_id` int NOT NULL,
  `nilai` int NOT NULL,
  `label` varchar(1) NOT NULL,
  `deskripsi` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pilihan_jawaban`
--

INSERT INTO `pilihan_jawaban` (`id`, `instrumen_id`, `nilai`, `label`, `deskripsi`) VALUES
(1, 1, 1, 'a', 'Belum melaksanakan pengendalian naskah dinas masuk'),
(2, 1, 2, 'b', 'Telah melaksanakan 1 kegiatan pengendalian naskah dinas masuk'),
(3, 1, 3, 'c', 'Telah melaksanakan 2 kegiatan pengendalian naskah dinas masuk'),
(4, 1, 4, 'd', 'Telah melaksanakan 3 kegiatan pengendalian naskah dinas masuk'),
(5, 1, 5, 'e', 'Telah melaksanakan seluruh kegiatan pengendalian naskah dinas'),
(6, 2, 1, 'a', 'Belum melaksanakan pengendalian naskah dinas keluar'),
(7, 2, 2, 'b', 'Telah melaksanakan 1 kegiatan pengendalian naskah dinas keluar'),
(8, 2, 3, 'c', 'Telah melaksanakan 2 kegiatan pengendalian naskah dinas keluar'),
(9, 2, 4, 'd', 'Telah melaksanakan 3 kegiatan pengendalian naskah dinas keluar'),
(10, 2, 5, 'e', 'Telah melaksanakan seluruh kegiatan pengendalian naskah dinas'),
(11, 3, 1, 'a', 'Belum terdapat daftar arsip inaktif untuk kegiatan layanan arsip inaktif'),
(12, 3, 2, 'b', 'Terdapat daftar arsip inaktif untuk kegiatan layanan arsip inaktif'),
(13, 3, 3, 'c', 'Berdasarkan SKKAAD'),
(14, 3, 4, 'd', 'Dicatat, < 3 pengguna'),
(15, 3, 5, 'e', 'Dicatat, ≥ 3 pengguna dalam setahun terakhir'),
(16, 4, 1, 'a', 'Belum melaksanakan penataan'),
(17, 4, 2, 'b', 'Belum sesuai prinsip asal-usul & aturan asli'),
(18, 4, 3, 'c', 'Sesuai 0–70%'),
(19, 4, 4, 'd', 'Sesuai >70–90%'),
(20, 4, 5, 'e', 'Sesuai >90–100%'),
(21, 5, 1, 'a', 'Belum menyusun daftar'),
(22, 5, 2, 'b', '>0–50%'),
(23, 5, 3, 'c', '>50–70%'),
(24, 5, 4, 'd', '>70–90%'),
(25, 5, 5, 'e', '>90–100%'),
(26, 6, 1, 'a', 'Belum ada daftar sesuai ketentuan'),
(27, 6, 2, 'b', '>0–50%'),
(28, 6, 3, 'c', '>50–70%'),
(29, 6, 4, 'd', '>70–90%'),
(30, 6, 5, 'e', '>90–100%'),
(31, 7, 1, 'a', 'Belum menyimpan arsip inaktif'),
(32, 7, 2, 'b', 'Disimpan >5 tahun'),
(33, 7, 3, 'c', 'Disimpan 1–5 tahun'),
(34, 7, 4, 'd', '<1 tahun'),
(35, 7, 5, 'e', 'Tidak melewati retensi'),
(36, 8, 1, 'a', 'Tidak sesuai'),
(37, 8, 2, 'b', 'Sesuai 0–30%'),
(38, 8, 3, 'c', 'Sesuai >30–60%'),
(39, 8, 4, 'd', 'Sesuai >60–<100%'),
(40, 8, 5, 'e', 'Sesuai 100%'),
(41, 9, 1, 'a', 'Belum dilakukan'),
(42, 9, 2, 'b', 'Direncanakan'),
(43, 9, 3, 'c', 'Memenuhi 1–2 kriteria'),
(44, 9, 4, 'd', 'Memenuhi 3–4 kriteria'),
(45, 9, 5, 'e', 'Memenuhi seluruh kriteria'),
(46, 10, 1, 'a', 'Tidak ada'),
(47, 10, 2, 'b', '>0–40% UP'),
(48, 10, 3, 'c', '>40–60% UP'),
(49, 10, 4, 'd', '>60–<100% UP'),
(50, 10, 5, 'e', 'Semua UP'),
(51, 11, 1, 'a', 'Belum'),
(52, 11, 2, 'b', 'Identifikasi'),
(53, 11, 3, 'c', 'Menyusun daftar'),
(54, 11, 4, 'd', '1 kali/5 tahun'),
(55, 11, 5, 'e', '≥2 kali/5 tahun'),
(56, 12, 1, 'a', 'Belum'),
(57, 12, 2, 'b', 'Direncanakan'),
(58, 12, 3, 'c', 'Dalam proses'),
(59, 12, 4, 'd', '1 kali/5 tahun'),
(60, 12, 5, 'e', '≥2 kali/5 tahun'),
(61, 13, 1, 'a', 'Belum'),
(62, 13, 2, 'b', 'Dalam proses'),
(63, 13, 3, 'c', 'Sekali (4.5–4.8)'),
(64, 13, 4, 'd', '1 kali sesuai prosedur'),
(65, 13, 5, 'e', '≥2 kali sesuai prosedur'),
(66, 14, 1, 'a', 'Tidak ada'),
(67, 14, 2, 'b', 'Diusulkan'),
(68, 14, 3, 'c', 'Ada tapi belum tersertifikasi'),
(69, 14, 4, 'd', 'Sedang sertifikasi'),
(70, 14, 5, 'e', 'Sudah tersertifikasi'),
(71, 15, 1, 'a', 'Belum ada yang lulus'),
(72, 15, 2, 'b', 'Mengusulkan ke ANRI'),
(73, 15, 3, 'c', 'Dalam proses'),
(74, 15, 4, 'd', 'Sebagian sudah lulus'),
(75, 15, 5, 'e', 'Semua sudah lulus'),
(76, 16, 1, 'a', 'Belum ikut pengembangan'),
(77, 16, 2, 'b', 'Diusulkan'),
(78, 16, 3, 'c', 'Sosialisasi & bimtek'),
(79, 16, 4, 'd', 'Sebagian ikut diklat teknis'),
(80, 16, 5, 'e', 'Semua ikut diklat teknis'),
(81, 17, 1, 'a', 'Belum memenuhi'),
(82, 17, 2, 'b', 'Diusulkan'),
(83, 17, 3, 'c', 'Dijadwalkan'),
(84, 17, 4, 'd', 'Sedang ikut diklat'),
(85, 17, 5, 'e', 'Sudah lulus diklat'),
(86, 18, 1, 'a', 'Tidak sesuai'),
(87, 18, 2, 'b', 'Memenuhi 1 kriteria'),
(88, 18, 3, 'c', 'Memenuhi 2 kriteria'),
(89, 18, 4, 'd', 'Memenuhi 3–4 kriteria'),
(90, 18, 5, 'e', 'Memenuhi seluruh kriteria'),
(91, 19, 1, 'a', 'Tidak sesuai'),
(92, 19, 2, 'b', 'Memenuhi 1–3 kriteria'),
(93, 19, 3, 'c', 'Memenuhi 4–6 kriteria'),
(94, 19, 4, 'd', 'Memenuhi 7–9 kriteria'),
(95, 19, 5, 'e', 'Memenuhi seluruh kriteria'),
(96, 20, 1, 'a', 'Seluruh sampel naskah dinas belum sesuai dengan tata naskah dinas yang berlaku.'),
(97, 20, 2, 'b', 'Sebanyak 1 s.d. 3 sampel naskah dinas sesuai dengan tata naskah dinas yang berlaku.'),
(98, 20, 3, 'c', 'Sebanyak 4 s.d. 6 sampel naskah dinas sesuai dengan tata naskah dinas yang berlaku.'),
(99, 20, 4, 'd', 'Sebanyak 7 s.d. 9 sampel naskah dinas sesuai dengan tata naskah dinas yang berlaku.'),
(100, 20, 5, 'e', 'Seluruh sampel naskah dinas sesuai dengan tata naskah dinas yang berlaku.'),
(101, 21, 1, 'a', 'Seluruh sampel naskah dinas belum ditandatangani menggunakan TTE terverifikasi.'),
(102, 21, 2, 'b', 'Sebanyak 1 s.d. 3 sampel naskah dinas telah ditandatangani menggunakan TTE terverifikasi.'),
(103, 21, 3, 'c', 'Sebanyak 4 s.d. 6 sampel naskah dinas telah ditandatangani menggunakan TTE terverifikasi.'),
(104, 21, 4, 'd', 'Sebanyak 7 s.d. 9 sampel naskah dinas telah ditandatangani menggunakan TTE terverifikasi.'),
(105, 21, 5, 'e', 'Seluruh sampel naskah dinas telah ditandatangani menggunakan TTE terverifikasi.'),
(106, 22, 1, 'a', 'Belum terdapat naskah dinas yang ditandatangani dan dikirim melalui aplikasi.'),
(107, 22, 2, 'b', '>0% s.d. 50% telah dikirim.'),
(108, 22, 3, 'c', '>50% s.d. 70% telah dikirim.'),
(109, 22, 4, 'd', '>70% s.d. 90% telah dikirim.'),
(110, 22, 5, 'e', '>90% s.d. 100% telah dikirim.'),
(111, 23, 1, 'a', 'Belum terdapat naskah dinas yang ditindaklanjuti.'),
(112, 23, 2, 'b', '>0% s.d. 50% telah ditindaklanjuti.'),
(113, 23, 3, 'c', '>50% s.d. 70% telah ditindaklanjuti.'),
(114, 23, 4, 'd', '>70% s.d. 90% telah ditindaklanjuti.'),
(115, 23, 5, 'e', '>90% s.d. 100% telah ditindaklanjuti.'),
(116, 24, 1, 'a', 'Seluruh sampel naskah dinas belum sesuai dengan tata naskah dinas yang berlaku.'),
(117, 24, 2, 'b', 'Sebanyak 1 s.d. 3 sampel naskah dinas sesuai dengan tata naskah dinas yang berlaku.'),
(118, 24, 3, 'c', 'Sebanyak 4 s.d. 6 sampel naskah dinas sesuai dengan tata naskah dinas yang berlaku.'),
(119, 24, 4, 'd', 'Sebanyak 7 s.d. 9 sampel naskah dinas sesuai dengan tata naskah dinas yang berlaku.'),
(120, 24, 5, 'e', 'Seluruh sampel naskah dinas sesuai dengan tata naskah dinas yang berlaku.'),
(121, 25, 1, 'a', 'Belum melaksanakan pengendalian.'),
(122, 25, 2, 'b', 'Telah melaksanakan 1 kegiatan pengendalian.'),
(123, 25, 3, 'c', 'Telah melaksanakan 2 kegiatan pengendalian.'),
(124, 25, 4, 'd', 'Telah melaksanakan 3 kegiatan pengendalian.'),
(125, 25, 5, 'e', 'Telah melaksanakan seluruh kegiatan pengendalian.'),
(126, 26, 1, 'a', 'Belum melaksanakan pengendalian.'),
(127, 26, 2, 'b', 'Telah melaksanakan 1 kegiatan pengendalian.'),
(128, 26, 3, 'c', 'Telah melaksanakan 2 kegiatan pengendalian.'),
(129, 26, 4, 'd', 'Telah melaksanakan 3 kegiatan pengendalian.'),
(130, 26, 5, 'e', 'Telah melaksanakan seluruh kegiatan pengendalian.'),
(131, 27, 1, 'a', 'Belum menggunakan.'),
(132, 27, 2, 'b', 'Dalam proses merencanakan penggunaan.'),
(133, 27, 3, 'c', 'Telah mendapat akun namun belum digunakan.'),
(134, 27, 4, 'd', 'Digunakan sampai Kepala Perangkat Daerah.'),
(135, 27, 5, 'e', 'Digunakan sampai Kepala Bidang/Seksi.'),
(136, 28, 1, 'a', 'Belum terdapat daftar arsip aktif.'),
(137, 28, 2, 'b', 'Terdapat daftar arsip aktif.'),
(138, 28, 3, 'c', 'Berdasarkan SKKAAD.'),
(139, 28, 4, 'd', 'Berdasarkan SKKAAD + sarana pencatatan.'),
(140, 28, 5, 'e', 'Berdasarkan SKKAAD + layanan + pencatatan.'),
(141, 29, 1, 'a', 'Belum melaksanakan.'),
(142, 29, 2, 'b', 'Membuat folder tetapi belum ada isi.'),
(143, 29, 3, 'c', 'Pemberkasan masuk/keluar.'),
(144, 29, 4, 'd', 'Pemberkasan masuk dan keluar.'),
(145, 29, 5, 'e', 'Pemberkasan sesuai klasifikasi.'),
(146, 30, 1, 'a', 'Belum melaksanakan.'),
(147, 30, 2, 'b', '>0% s.d. 50%.'),
(148, 30, 3, 'c', '>50% s.d. 70%.'),
(149, 30, 4, 'd', '>70% s.d. 90%.'),
(150, 30, 5, 'e', '>90% s.d. 100%.'),
(151, 31, 1, 'a', 'Belum menyusun.'),
(152, 31, 2, 'b', 'Menyusun tapi belum sesuai.'),
(153, 31, 3, 'c', 'Menyusun sesuai ketentuan.'),
(154, 31, 4, 'd', 'Sesuai ketentuan tapi belum rutin.'),
(155, 31, 5, 'e', 'Sesuai ketentuan dan rutin.'),
(156, 32, 1, 'a', 'Belum ada berkas ditutup.'),
(157, 32, 2, 'b', 'Retensi aktif >2 tahun.'),
(158, 32, 3, 'c', 'Retensi aktif ≤2 tahun.'),
(159, 32, 4, 'd', 'Retensi aktif ≤1 tahun.'),
(160, 32, 5, 'e', 'Tidak melebihi tahun pengawasan.'),
(161, 33, 1, 'a', 'Belum melaksanakan.'),
(162, 33, 2, 'b', 'Membuat folder tetapi belum ada isi.'),
(163, 33, 3, 'c', 'Pemberkasan masuk/keluar.'),
(164, 33, 4, 'd', 'Pemberkasan masuk dan keluar.'),
(165, 33, 5, 'e', 'Pemberkasan sesuai klasifikasi.'),
(166, 34, 1, 'a', 'Belum melaksanakan.'),
(167, 34, 2, 'b', '>0% s.d. 50%.'),
(168, 34, 3, 'c', '>50% s.d. 70%.'),
(169, 34, 4, 'd', '>70% s.d. 90%.'),
(170, 34, 5, 'e', '>90% s.d. 100%.'),
(171, 35, 1, 'a', 'Belum menyusun.'),
(172, 35, 2, 'b', 'Menyusun tapi belum sesuai.'),
(173, 35, 3, 'c', 'Menyusun sesuai ketentuan.'),
(174, 35, 4, 'd', 'Sesuai ketentuan tapi belum rutin.'),
(175, 35, 5, 'e', 'Sesuai ketentuan dan rutin.'),
(176, 36, 1, 'a', 'Belum ada berkas ditutup.'),
(177, 36, 2, 'b', 'Retensi aktif >2 tahun.'),
(178, 36, 3, 'c', 'Retensi aktif ≤2 tahun.'),
(179, 36, 4, 'd', 'Retensi aktif ≤1 tahun.'),
(180, 36, 5, 'e', 'Tidak melebihi tahun pengawasan.'),
(181, 37, 1, 'a', 'Tidak sesuai.'),
(182, 37, 2, 'b', 'Sesuai 0–30%.'),
(183, 37, 3, 'c', 'Sesuai >30–60%.'),
(184, 37, 4, 'd', 'Sesuai >60–<100%.'),
(185, 37, 5, 'e', 'Sesuai 100%.'),
(186, 38, 1, 'a', 'Belum dilakukan.'),
(187, 38, 2, 'b', 'Direncanakan.'),
(188, 38, 3, 'c', 'Memenuhi 1–2 kriteria.'),
(189, 38, 4, 'd', 'Memenuhi 3–4 kriteria.'),
(190, 38, 5, 'e', 'Memenuhi seluruh kriteria.'),
(191, 39, 1, 'a', 'Belum tersedia.'),
(192, 39, 2, 'b', 'Direncanakan.'),
(193, 39, 3, 'c', 'Sudah identifikasi.'),
(194, 39, 4, 'd', 'Sudah ditetapkan.'),
(195, 39, 5, 'e', 'Sudah dilindungi/diproteksi.'),
(196, 40, 1, 'a', 'Belum melaksanakan.'),
(197, 40, 2, 'b', 'Proses penyeleksian.'),
(198, 40, 3, 'c', 'Pengajuan usul pindah.'),
(199, 40, 4, 'd', 'Persetujuan oleh unit kearsipan.'),
(200, 40, 5, 'e', 'Berita acara dan daftar dipindahkan.'),
(201, 41, 1, 'a', 'Belum melaksanakan.'),
(202, 41, 2, 'b', 'Memenuhi 1 prosedur.'),
(203, 41, 3, 'c', 'Memenuhi 2 prosedur.'),
(204, 41, 4, 'd', 'Memenuhi 3–4 prosedur.'),
(205, 41, 5, 'e', 'Memenuhi seluruh prosedur.'),
(206, 42, 1, 'a', 'Belum pernah.'),
(207, 42, 2, 'b', '1 kali.'),
(208, 42, 3, 'c', '2 kali.'),
(209, 42, 4, 'd', '3 kali.'),
(210, 42, 5, 'e', '4 kali.'),
(211, 43, 1, 'a', 'Belum tersedia.'),
(212, 43, 2, 'b', 'Mengusulkan pengadaan.'),
(213, 43, 3, 'c', 'Ada pengelola arsip dengan SK.'),
(214, 43, 4, 'd', 'Ada arsiparis belum tersertifikasi.'),
(215, 43, 5, 'e', 'Ada arsiparis tersertifikasi.'),
(216, 44, 1, 'a', 'Belum ada yang tersertifikasi.'),
(217, 44, 2, 'b', 'Mengusulkan sertifikasi.'),
(218, 44, 3, 'c', 'Dalam proses sertifikasi.'),
(219, 44, 4, 'd', 'Sebagian sudah lulus.'),
(220, 44, 5, 'e', 'Seluruhnya lulus.'),
(221, 45, 1, 'a', 'Belum memenuhi.'),
(222, 45, 2, 'b', 'Diusulkan ikut diklat.'),
(223, 45, 3, 'c', 'Dipastikan akan ikut diklat.'),
(224, 45, 4, 'd', 'Sedang ikut diklat.'),
(225, 45, 5, 'e', 'Sudah ikut dan lulus diklat.'),
(226, 46, 1, 'a', 'Belum sesuai kriteria.'),
(227, 46, 2, 'b', '1 sarana sesuai.'),
(228, 46, 3, 'c', '2 sarana sesuai.'),
(229, 46, 4, 'd', '3 sarana sesuai.'),
(230, 46, 5, 'e', 'Seluruh sarana sesuai.'),
(231, 47, 1, 'a', 'Belum disimpan dengan sarana sesuai.'),
(232, 47, 2, 'b', '>0% s.d. 50% disimpan sesuai.'),
(233, 47, 3, 'c', '>50% s.d. 70% disimpan sesuai.'),
(234, 47, 4, 'd', '>70% s.d. 90% disimpan sesuai.'),
(235, 47, 5, 'e', '>90% s.d. 100% disimpan sesuai.');

-- --------------------------------------------------------

--
-- Table structure for table `rhas_status`
--

CREATE TABLE `rhas_status` (
  `id` int NOT NULL,
  `tahun_id` int NOT NULL,
  `opd_id` int NOT NULL,
  `user_id` int NOT NULL,
  `tipe` enum('uk','up') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'uk',
  `catatan_rhas` text COLLATE utf8mb4_unicode_ci,
  `status` enum('draft','submitted') COLLATE utf8mb4_unicode_ci DEFAULT 'draft',
  `tanggal_submit` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rhas_status`
--

INSERT INTO `rhas_status` (`id`, `tahun_id`, `opd_id`, `user_id`, `tipe`, `catatan_rhas`, `status`, `tanggal_submit`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 6, 'uk', 'RHAS Unit Kearsipan untuk evaluasi tahun 2025', 'draft', NULL, '2025-08-04 05:16:27', '2025-08-04 05:16:27'),
(2, 2, 1, 7, 'up', 'RHAS Unit Pengolah untuk evaluasi tahun 2025', 'draft', NULL, '2025-08-04 05:16:27', '2025-08-04 05:16:27');

-- --------------------------------------------------------

--
-- Table structure for table `schedule_access_log`
--

CREATE TABLE `schedule_access_log` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `tahun_id` int NOT NULL,
  `stage_id` int NOT NULL,
  `access_type` enum('view','edit','submit') NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `security_logs`
--

CREATE TABLE `security_logs` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `event_type` varchar(50) NOT NULL,
  `event_details` json DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `security_logs`
--

INSERT INTO `security_logs` (`id`, `user_id`, `event_type`, `event_details`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 6, 'login_success', '{\"role\": \"ADMIN\", \"ip_address\": \"unknown\", \"user_agent\": \"unknown\"}', 'unknown', 'unknown', '2025-08-04 08:45:42'),
(2, 6, 'login_success', '{\"role\": \"ADMIN\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 08:46:48'),
(3, 6, 'logout', '{\"session_duration\": 2606}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:30:14'),
(4, 19, 'login_success', '{\"role\": \"PJ_UK\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:34:10'),
(5, 19, 'logout', '{\"session_duration\": 181}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:37:11'),
(6, 19, 'login_success', '{\"role\": \"PJ_UK\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:37:21'),
(7, 19, 'logout', '{\"session_duration\": 1009}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:54:10'),
(8, 19, 'login_success', '{\"role\": \"PJ_UK\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 09:54:42'),
(9, 19, 'logout', '{\"session_duration\": 2428}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 10:35:10'),
(10, 6, 'login_success', '{\"role\": \"ADMIN\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 10:35:19'),
(11, 6, 'logout', '{\"session_duration\": 10404}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 13:28:43'),
(12, 6, 'login_success', '{\"role\": \"ADMIN\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 14:32:21'),
(13, 6, 'logout', '{\"session_duration\": 40}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 14:33:01'),
(14, 6, 'login_success', '{\"role\": \"ADMIN\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 14:33:10'),
(15, 6, 'logout', '{\"session_duration\": 32950}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 23:42:20'),
(16, 6, 'login_success', '{\"role\": \"ADMIN\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-04 23:43:56'),
(17, 6, 'login_success', '{\"role\": \"ADMIN\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 09:43:04'),
(18, 6, 'login_success', '{\"role\": \"ADMIN\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 09:43:22'),
(19, 6, 'logout', '{\"session_duration\": 343}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 09:49:05'),
(20, 6, 'login_success', '{\"role\": \"ADMIN\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 09:49:22'),
(21, 6, 'logout', '{\"session_duration\": 4384}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:02:26'),
(22, 6, 'login_success', '{\"role\": \"ADMIN\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:09:04'),
(23, 6, 'logout', '{\"session_duration\": 79}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:10:23'),
(24, NULL, 'login_success', '{\"role\": \"AUDITOR\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:10:34'),
(25, NULL, 'logout', '{\"session_duration\": 1492}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:35:26'),
(26, 6, 'login_success', '{\"role\": \"ADMIN\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:35:34'),
(27, 6, 'logout', '{\"session_duration\": 563}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:44:57'),
(28, NULL, 'login_success', '{\"role\": \"AUDITOR\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:45:07'),
(29, NULL, 'logout', '{\"session_duration\": 279}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:49:46'),
(30, 6, 'login_success', '{\"role\": \"ADMIN\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:49:56'),
(31, 6, 'logout', '{\"session_duration\": 155}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:52:31'),
(32, NULL, 'login_success', '{\"role\": \"AUDITOR\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:52:41'),
(33, NULL, 'logout', '{\"session_duration\": 389}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:59:10'),
(34, 6, 'login_success', '{\"role\": \"ADMIN\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 11:59:21'),
(35, 6, 'logout', '{\"session_duration\": 233}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:03:14'),
(36, NULL, 'login_success', '{\"role\": \"AUDITOR\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:03:24'),
(37, NULL, 'logout', '{\"session_duration\": 552}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:12:36'),
(38, 6, 'login_success', '{\"role\": \"ADMIN\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 12:12:46'),
(39, 6, 'logout', '{\"session_duration\": 4437}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:26:43'),
(40, 6, 'login_success', '{\"role\": \"ADMIN\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 13:27:15'),
(41, 6, 'logout', '{\"session_duration\": 13735}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 17:16:10'),
(42, 19, 'login_success', '{\"role\": \"PJ_UK\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-05 17:16:30'),
(43, 19, 'logout', '{\"session_duration\": 32799}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 02:23:09'),
(44, 6, 'login_success', '{\"role\": \"ADMIN\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 02:23:23'),
(45, 6, 'logout', '{\"session_duration\": 5397}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 03:53:20'),
(46, 6, 'login_success', '{\"role\": \"ADMIN\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:05:17'),
(47, 6, 'logout', '{\"session_duration\": 421}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:12:18'),
(48, 19, 'login_success', '{\"role\": \"PJ_UK\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:12:27'),
(49, 19, 'logout', '{\"session_duration\": 1565}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:38:32'),
(50, 19, 'login_success', '{\"role\": \"PJ_UK\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 05:38:43'),
(51, 19, 'logout', '{\"session_duration\": 1339}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:01:02'),
(52, 19, 'login_success', '{\"role\": \"PJ_UK\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:01:12'),
(53, 19, 'logout', '{\"session_duration\": 129}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:03:21'),
(54, 19, 'login_success', '{\"role\": \"PJ_UK\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:03:36'),
(55, 19, 'logout', '{\"session_duration\": 233}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:07:29'),
(56, 19, 'login_success', '{\"role\": \"PJ_UK\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:07:54'),
(57, 19, 'logout', '{\"session_duration\": 1133}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:26:47'),
(58, 19, 'login_success', '{\"role\": \"PJ_UK\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:26:57'),
(59, 19, 'logout', '{\"session_duration\": 221}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:30:38'),
(60, 19, 'login_success', '{\"role\": \"PJ_UK\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:30:49'),
(61, 19, 'logout', '{\"session_duration\": 986}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:47:15'),
(62, 19, 'login_success', '{\"role\": \"PJ_UK\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:47:33'),
(63, 19, 'logout', '{\"session_duration\": 545}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:56:38'),
(64, 6, 'login_success', '{\"role\": \"ADMIN\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 06:56:48'),
(65, 6, 'logout', '{\"session_duration\": 529}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:05:37'),
(66, 6, 'login_success', '{\"role\": \"ADMIN\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:05:47'),
(67, 6, 'logout', '{\"session_duration\": 1213}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:26:00'),
(68, 19, 'login_success', '{\"role\": \"PJ_UK\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:26:10'),
(69, 19, 'logout', '{\"session_duration\": 142}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:28:32'),
(70, 19, 'login_success', '{\"role\": \"PJ_UK\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 07:28:43'),
(71, 19, 'logout', '{\"session_duration\": 21109}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 13:20:32'),
(72, 19, 'login_success', '{\"role\": \"PJ_UK\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-06 15:24:53'),
(73, 19, 'login_success', '{\"role\": \"PJ_UK\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 07:04:50'),
(74, 19, 'logout', '{\"session_duration\": 5999}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 08:44:49'),
(75, 6, 'login_success', '{\"role\": \"ADMIN\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 08:44:59'),
(76, 6, 'logout', '{\"session_duration\": 616}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-07 08:55:15'),
(77, 6, 'login_success', '{\"role\": \"ADMIN\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 07:31:57'),
(78, 6, 'logout', '{\"session_duration\": 3571}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 08:31:28'),
(79, 6, 'login_success', '{\"role\": \"ADMIN\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 08:32:01'),
(80, 6, 'logout', '{\"session_duration\": 23}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 08:32:24'),
(81, 19, 'login_success', '{\"role\": \"PJ_UK\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 08:32:37'),
(82, 19, 'logout', '{\"session_duration\": 11774}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 11:48:51'),
(83, 6, 'login_success', '{\"role\": \"ADMIN\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 11:49:18'),
(84, 6, 'logout', '{\"session_duration\": 18}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 11:49:36'),
(85, 19, 'login_success', '{\"role\": \"PJ_UK\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 11:49:47'),
(86, 19, 'logout', '{\"session_duration\": 1607}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:16:34'),
(87, 6, 'login_success', '{\"role\": \"ADMIN\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:16:44'),
(88, 6, 'logout', '{\"session_duration\": 62}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:17:46'),
(89, 19, 'login_success', '{\"role\": \"PJ_UK\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:17:58'),
(90, 19, 'logout', '{\"session_duration\": 40}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:18:38'),
(91, 6, 'login_success', '{\"role\": \"ADMIN\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:18:47'),
(92, 6, 'logout', '{\"session_duration\": 58}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:19:45'),
(93, 19, 'login_success', '{\"role\": \"PJ_UK\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:20:00'),
(94, 19, 'logout', '{\"session_duration\": 20}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:20:20'),
(95, 19, 'login_success', '{\"role\": \"PJ_UK\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:20:52'),
(96, 19, 'logout', '{\"session_duration\": 1034}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:38:06'),
(97, 6, 'login_success', '{\"role\": \"ADMIN\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:38:16'),
(98, 6, 'logout', '{\"session_duration\": 48}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:39:04'),
(99, 19, 'login_success', '{\"role\": \"PJ_UK\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 12:39:16'),
(100, 19, 'logout', '{\"session_duration\": 11254}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 15:46:50'),
(101, 19, 'login_success', '{\"role\": \"PJ_UK\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 15:47:03'),
(102, 19, 'logout', '{\"session_duration\": 117}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 15:49:00'),
(103, 6, 'login_success', '{\"role\": \"ADMIN\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 15:49:12'),
(104, 6, 'logout', '{\"session_duration\": 16778}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 20:28:50'),
(105, 6, 'login_success', '{\"role\": \"ADMIN\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 20:29:06'),
(106, 6, 'logout', '{\"session_duration\": 9574}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:08:40'),
(107, 6, 'login_success', '{\"role\": \"ADMIN\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:09:10'),
(108, 6, 'logout', '{\"session_duration\": 474}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:17:04'),
(109, 6, 'login_success', '{\"role\": \"ADMIN\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:17:17'),
(110, 6, 'logout', '{\"session_duration\": 124}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:19:21'),
(111, 19, 'login_success', '{\"role\": \"PJ_UK\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-08 23:20:01'),
(112, 19, 'logout', '{\"session_duration\": 4799}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:40:00'),
(113, 6, 'login_success', '{\"role\": \"ADMIN\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:40:14'),
(114, 6, 'logout', '{\"session_duration\": 511}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:48:45'),
(115, 19, 'login_success', '{\"role\": \"PJ_UK\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:48:56'),
(116, 19, 'logout', '{\"session_duration\": 105}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:50:41'),
(117, 6, 'login_success', '{\"role\": \"ADMIN\", \"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0\"}', '127.0.0.1', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:141.0) Gecko/20100101 Firefox/141.0', '2025-08-09 00:50:50');

-- --------------------------------------------------------

--
-- Table structure for table `tahapan`
--

CREATE TABLE `tahapan` (
  `id` int NOT NULL,
  `nama_tahapan` varchar(255) NOT NULL,
  `kode_tahapan` varchar(50) DEFAULT NULL,
  `deskripsi` text,
  `urutan` int DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `workflow_type` varchar(50) DEFAULT 'evaluasi',
  `access_roles` text,
  `can_edit_answers` tinyint(1) DEFAULT '0',
  `can_upload_files` tinyint(1) DEFAULT '0',
  `can_add_notes` tinyint(1) DEFAULT '0',
  `color_theme` varchar(20) DEFAULT 'primary',
  `icon` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tahapan`
--

INSERT INTO `tahapan` (`id`, `nama_tahapan`, `kode_tahapan`, `deskripsi`, `urutan`, `is_active`, `workflow_type`, `access_roles`, `can_edit_answers`, `can_upload_files`, `can_add_notes`, `color_theme`, `icon`, `created_at`, `updated_at`) VALUES
(1, 'Persiapan', 'PERSIAPAN', 'Tahap persiapan dan pengisian data umum unit kearsipan', 1, 1, 'persiapan', 'penanggung_jawab_uk', 0, 0, 0, 'info', 'assignment_ind', '2025-08-06 15:17:51', '2025-08-06 15:17:51'),
(2, 'Evaluasi Mandiri', 'EVALUASI_MANDIRI', 'Tahap evaluasi mandiri oleh penanggung jawab unit kearsipan', 2, 1, 'evaluasi', 'penanggung_jawab_uk', 1, 1, 1, 'primary', 'assignment', '2025-08-06 15:17:51', '2025-08-06 15:17:51'),
(3, 'Review Auditor/RHAS', 'REVIEW_AUDITOR', 'Tahap review dan penyampaian RHAS oleh auditor', 3, 1, 'review', 'auditor', 1, 1, 1, 'warning', 'rate_review', '2025-08-06 15:17:51', '2025-08-06 15:17:51'),
(4, 'Perbaikan', 'PERBAIKAN', 'Tahap perbaikan evaluasi mandiri berdasarkan review auditor', 4, 1, 'perbaikan', 'penanggung_jawab_uk', 1, 1, 1, 'secondary', 'build', '2025-08-06 15:17:51', '2025-08-06 15:18:13'),
(5, 'Evaluasi Final', 'EVALUASI_FINAL', 'Tahap evaluasi final dan pemberian catatan akhir oleh auditor', 5, 1, 'finalisasi', 'auditor', 1, 0, 1, 'success', 'check_circle', '2025-08-06 15:17:51', '2025-08-06 15:17:51'),
(6, 'Penyampaian LAKI', 'PENYAMPAIAN_LAKI', 'Tahap penyampaian LAKI dan penyelesaian evaluasi', 6, 1, 'completed', 'auditor,admin', 0, 1, 0, 'dark', 'done_all', '2025-08-06 15:17:51', '2025-08-06 15:17:51');

-- --------------------------------------------------------

--
-- Table structure for table `tahun`
--

CREATE TABLE `tahun` (
  `id` int NOT NULL,
  `nama_tahun` varchar(4) NOT NULL,
  `aktif` tinyint(1) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tahun`
--

INSERT INTO `tahun` (`id`, `nama_tahun`, `aktif`) VALUES
(2, '2025', 1),
(3, '2026', 0),
(4, '2027', 0),
(15, '2028', 0),
(27, '2029', 0);

-- --------------------------------------------------------

--
-- Table structure for table `unit_kearsipan`
--

CREATE TABLE `unit_kearsipan` (
  `id` int NOT NULL,
  `opd_id` int NOT NULL,
  `nama_unit` varchar(100) NOT NULL,
  `penanggung_jawab` varchar(100) DEFAULT NULL,
  `kontak` varchar(50) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `aktif` tinyint(1) DEFAULT '1',
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `unit_kearsipan`
--

INSERT INTO `unit_kearsipan` (`id`, `opd_id`, `nama_unit`, `penanggung_jawab`, `kontak`, `alamat`, `aktif`, `updated_at`) VALUES
(9, 1, 'Unit Kearsipan SETDA', NULL, NULL, NULL, 1, '2025-07-31 14:51:53'),
(10, 2, 'Unit Kearsipan SETWAN', NULL, NULL, NULL, 1, '2025-07-31 14:51:53'),
(11, 3, 'Unit Kearsipan Inspektorat', NULL, NULL, NULL, 1, '2025-07-31 14:51:53'),
(12, 4, 'Unit Kearsipan Disdikbud', NULL, NULL, NULL, 1, '2025-07-31 14:51:53'),
(13, 5, 'Unit Kearsipan Dinkes', NULL, NULL, NULL, 1, '2025-07-31 14:51:53'),
(14, 6, 'Unit Kearsipan DPUTR', NULL, NULL, NULL, 1, '2025-07-31 14:51:53'),
(15, 7, 'Unit Kearsipan Disperkim LH', NULL, NULL, NULL, 1, '2025-07-31 14:51:53'),
(16, 8, 'Unit Kearsipan Satpol PP & Damkar', NULL, NULL, NULL, 1, '2025-07-31 14:51:53'),
(17, 9, 'Unit Kearsipan Dinsos', NULL, NULL, NULL, 1, '2025-07-31 14:51:53'),
(18, 10, 'Unit Kearsipan DKP', NULL, NULL, NULL, 1, '2025-07-31 14:51:53'),
(19, 11, 'Unit Kearsipan Disdukcapil', NULL, NULL, NULL, 1, '2025-07-31 14:51:53'),
(20, 12, 'Unit Kearsipan DPMD', NULL, NULL, NULL, 1, '2025-07-31 14:51:53'),
(21, 13, 'Unit Kearsipan DP2KBP3A', NULL, NULL, NULL, 1, '2025-07-31 14:51:53'),
(22, 14, 'Unit Kearsipan Dishub', NULL, NULL, NULL, 1, '2025-07-31 14:51:53'),
(23, 15, 'UK DInas Kominfo', NULL, NULL, NULL, 1, '2025-08-04 21:08:41'),
(24, 16, 'Unit Kearsipan DPMPTSP', NULL, NULL, NULL, 1, '2025-07-31 14:51:53'),
(25, 17, 'Unit Kearsipan Dispusip', NULL, NULL, NULL, 1, '2025-07-31 14:51:53'),
(26, 18, 'Unit Kearsipan Diskan', NULL, NULL, NULL, 1, '2025-07-31 14:51:53'),
(27, 19, 'Unit Kearsipan Disporapar', NULL, NULL, NULL, 1, '2025-07-31 14:51:53'),
(28, 20, 'Unit Kearsipan Distan', NULL, NULL, NULL, 1, '2025-07-31 14:51:53'),
(29, 21, 'Unit Kearsipan Disdag', NULL, NULL, NULL, 1, '2025-07-31 14:51:53'),
(30, 22, 'Unit Kearsipan DISNAKERKOP UKMPERIN', NULL, NULL, NULL, 1, '2025-07-31 14:51:53'),
(31, 23, 'Unit Kearsipan Bappelitbangda', NULL, NULL, NULL, 1, '2025-07-31 14:51:52'),
(32, 24, 'Unit Kearsipan BPKPD', NULL, NULL, NULL, 1, '2025-07-31 14:51:52'),
(33, 25, 'Unit Kearsipan BKPSDM', NULL, NULL, NULL, 1, '2025-08-05 22:05:13'),
(34, 26, 'Unit Kearsipan Kesbangpol', NULL, NULL, NULL, 1, '2025-07-31 14:51:53'),
(35, 27, 'Unit Kearsipan BPBD', NULL, NULL, NULL, 1, '2025-07-31 14:51:52'),
(36, 28, 'Unit Kearsipan KDG', NULL, NULL, NULL, 1, '2025-07-31 18:54:58'),
(37, 29, 'Unit Kearsipan ANGK', NULL, NULL, NULL, 1, '2025-07-31 18:54:58'),
(38, 30, 'Unit Kearsipan DSEL', NULL, NULL, NULL, 1, '2025-07-31 18:54:58'),
(39, 31, 'Unit Kearsipan DHUT', NULL, NULL, NULL, 1, '2025-07-31 18:54:58'),
(40, 32, 'Unit Kearsipan DBAR', NULL, NULL, NULL, 1, '2025-07-31 18:54:58'),
(41, 33, 'Unit Kearsipan KLMP', NULL, NULL, NULL, 1, '2025-07-31 18:54:58'),
(42, 34, 'Unit Kearsipan LOKS', NULL, NULL, NULL, 1, '2025-07-31 18:54:58'),
(43, 35, 'Unit Kearsipan PBTG', NULL, NULL, NULL, 1, '2025-07-31 18:54:58'),
(44, 36, 'Unit Kearsipan SIMP', NULL, NULL, NULL, 1, '2025-07-31 18:54:58'),
(45, 37, 'Unit Kearsipan SRYA', NULL, NULL, NULL, 1, '2025-07-31 18:54:58'),
(46, 38, 'Unit Kearsipan TEGAL', NULL, NULL, NULL, 1, '2025-07-31 18:54:58'),
(47, 42, 'Unit Kearsipan RSUD Brigjend H.Hasan Basry', NULL, NULL, NULL, 1, '2025-07-31 19:23:38');

-- --------------------------------------------------------

--
-- Table structure for table `unit_pengolah`
--

CREATE TABLE `unit_pengolah` (
  `id` int NOT NULL,
  `opd_id` int NOT NULL,
  `nama_unit` varchar(100) NOT NULL,
  `penanggung_jawab` varchar(100) DEFAULT NULL,
  `kontak` varchar(50) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `aktif` tinyint(1) DEFAULT '1',
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `unit_pengolah`
--

INSERT INTO `unit_pengolah` (`id`, `opd_id`, `nama_unit`, `penanggung_jawab`, `kontak`, `alamat`, `aktif`, `updated_at`) VALUES
(196, 23, 'Unit Pengolah BAPPEDA 1', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(197, 23, 'Unit Pengolah BAPPEDA 2', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(198, 23, 'Unit Pengolah BAPPEDA 3', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(199, 23, 'Unit Pengolah BAPPEDA 4', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(200, 24, 'Unit Pengolah BPKPD 1', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(201, 24, 'Unit Pengolah BPKPD 2', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(202, 24, 'Unit Pengolah BPKPD 3', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(203, 24, 'Unit Pengolah BPKPD 4', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(204, 24, 'Unit Pengolah BPKPD 5', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(205, 24, 'Unit Pengolah BPKPD 6', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(206, 24, 'Unit Pengolah BPKPD 7', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(207, 25, 'UP Sekretariat', NULL, NULL, NULL, 1, '2025-08-05 22:05:34'),
(208, 25, 'Unit Pengolah BKP-SDM 2', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(209, 25, 'Unit Pengolah BKP-SDM 3', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(210, 25, 'Unit Pengolah BKP-SDM 4', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(211, 27, 'Unit Pengolah BPBD 1', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(212, 26, 'UP Sekretariat Kesbangpol', NULL, NULL, NULL, 1, '2025-08-06 11:03:20'),
(213, 26, 'Unit Pengolah Kesbangpol 2', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(214, 26, 'Unit Pengolah Kesbangpol 3', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(215, 2, 'Unit Pengolah Sekretariat DPRD 1', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(216, 2, 'Unit Pengolah Sekretariat DPRD 2', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(217, 2, 'Unit Pengolah Sekretariat DPRD 3', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(218, 2, 'Unit Pengolah Sekretariat DPRD 4', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(219, 4, 'Unit Pengolah Disdik 1', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(220, 4, 'Unit Pengolah Disdik 2', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(221, 4, 'Unit Pengolah Disdik 3', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(222, 4, 'Unit Pengolah Disdik 4', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(223, 4, 'Unit Pengolah Disdik 5', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(224, 5, 'Unit Pengolah Dinkes 1', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(225, 5, 'Unit Pengolah Dinkes 2', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(226, 5, 'Unit Pengolah Dinkes 3', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(227, 5, 'Unit Pengolah Dinkes 4', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(228, 7, 'Unit Pengolah Dinperkim 1', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(229, 7, 'Unit Pengolah Dinperkim 2', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(230, 7, 'Unit Pengolah Dinperkim 3', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(231, 7, 'Unit Pengolah Dinperkim 4', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(232, 7, 'Unit Pengolah Dinperkim 5', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(233, 15, 'UP Sekretariat', NULL, NULL, NULL, 1, '2025-08-04 21:07:17'),
(234, 15, 'UP Bidang TIK', NULL, NULL, NULL, 1, '2025-08-04 21:07:27'),
(235, 15, 'UP Bidang Statistik dan Persandian', NULL, NULL, NULL, 1, '2025-08-04 21:08:21'),
(236, 15, 'UP Bidang KIP', NULL, NULL, NULL, 1, '2025-08-04 21:08:00'),
(237, 20, 'Unit Pengolah Dintan 1', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(238, 20, 'Unit Pengolah Dintan 2', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(239, 20, 'Unit Pengolah Dintan 3', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(240, 20, 'Unit Pengolah Dintan 4', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(241, 20, 'Unit Pengolah Dintan 5', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(242, 20, 'Unit Pengolah Dintan 6', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(243, 6, 'Unit Pengolah PUPR 1', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(244, 6, 'Unit Pengolah PUPR 2', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(245, 6, 'Unit Pengolah PUPR 3', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(246, 6, 'Unit Pengolah PUPR 4', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(247, 6, 'Unit Pengolah PUPR 5', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(248, 22, 'Unit Pengolah Nakertrans 1', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(249, 22, 'Unit Pengolah Nakertrans 2', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(250, 22, 'Unit Pengolah Nakertrans 3', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(251, 22, 'Unit Pengolah Nakertrans 4', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(252, 9, 'Unit Pengolah Dinsos 1', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(253, 9, 'Unit Pengolah Dinsos 2', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(254, 9, 'Unit Pengolah Dinsos 3', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(255, 9, 'Unit Pengolah Dinsos 4', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(256, 10, 'Unit Pengolah Ketahanan Pangan 1', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(257, 10, 'Unit Pengolah Ketahanan Pangan 2', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(258, 10, 'Unit Pengolah Ketahanan Pangan 3', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(259, 11, 'Unit Pengolah Dukcapil 1', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(260, 11, 'Unit Pengolah Dukcapil 2', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(261, 11, 'Unit Pengolah Dukcapil 3', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(262, 11, 'Unit Pengolah Dukcapil 4', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(263, 12, 'Unit Pengolah PMD 1', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(264, 12, 'Unit Pengolah PMD 2', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(265, 12, 'Unit Pengolah PMD 3', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(266, 12, 'Unit Pengolah PMD 4', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(267, 13, 'Unit Pengolah PPKB-PPA 1', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(268, 13, 'Unit Pengolah PPKB-PPA 2', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(269, 13, 'Unit Pengolah PPKB-PPA 3', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(270, 13, 'Unit Pengolah PPKB-PPA 4', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(271, 14, 'Unit Pengolah Dishub 1', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(272, 14, 'Unit Pengolah Dishub 2', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(273, 14, 'Unit Pengolah Dishub 3', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(274, 16, 'Unit Pengolah DPMPTSP 1', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(275, 16, 'Unit Pengolah DPMPTSP 2', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(276, 16, 'Unit Pengolah DPMPTSP 3', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(277, 17, 'Unit Pengolah Perpustakaan 1', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(278, 17, 'Unit Pengolah Perpustakaan 2', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(279, 17, 'Unit Pengolah Perpustakaan 3', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(280, 18, 'Unit Pengolah Perikanan 1', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(281, 18, 'Unit Pengolah Perikanan 2', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(282, 18, 'Unit Pengolah Perikanan 3', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(283, 18, 'Unit Pengolah Perikanan 4', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(284, 19, 'Unit Pengolah Pemuda Olahraga 1', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(285, 19, 'Unit Pengolah Pemuda Olahraga 2', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(286, 19, 'Unit Pengolah Pemuda Olahraga 3', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(287, 21, 'Unit Pengolah Perdagangan 1', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(288, 21, 'Unit Pengolah Perdagangan 2', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(289, 21, 'Unit Pengolah Perdagangan 3', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(290, 8, 'Unit Pengolah Satpol PP 1', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(291, 8, 'Unit Pengolah Satpol PP 2', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(292, 8, 'Unit Pengolah Satpol PP 3', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(293, 3, 'Unit Pengolah Inspektorat 1', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(294, 1, 'Unit Pengolah Setda 1', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(295, 1, 'Unit Pengolah Setda 2', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(296, 1, 'Unit Pengolah Setda 3', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(297, 1, 'Unit Pengolah Setda 4', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(298, 1, 'Unit Pengolah Setda 5', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(299, 1, 'Unit Pengolah Setda 6', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(300, 1, 'Unit Pengolah Setda 7', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(301, 1, 'Unit Pengolah Setda 8', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(302, 28, 'Unit Pengolah Kec. Kandangan', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(303, 37, 'Unit Pengolah Kec. Sungai Raya', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(304, 36, 'Unit Pengolah Kec. Simpur', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(305, 33, 'Unit Pengolah Kec. Kalumpang', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(306, 35, 'Unit Pengolah Kec. Padang Batung', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(307, 34, 'Unit Pengolah Kec. Loksado', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(308, 31, 'Unit Pengolah Kec. Daha Utara', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(309, 30, 'Unit Pengolah Kec. Daha Selatan', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(310, 32, 'Unit Pengolah Kec. Daha Barat', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(311, 29, 'Unit Pengolah Kec. Angkinang', NULL, NULL, NULL, 1, '2025-07-31 19:20:33'),
(312, 42, 'Unit Pengolah RSUD 1', NULL, NULL, NULL, 1, '2025-07-31 19:23:52'),
(313, 42, 'Unit Pengolah RSUD 2', NULL, NULL, NULL, 1, '2025-07-31 19:23:52'),
(314, 42, 'Unit Pengolah RSUD 3', NULL, NULL, NULL, 1, '2025-07-31 19:23:52'),
(315, 42, 'Unit Pengolah RSUD 4', NULL, NULL, NULL, 1, '2025-07-31 19:23:52'),
(316, 42, 'Unit Pengolah RSUD 5', NULL, NULL, NULL, 1, '2025-07-31 19:23:52'),
(317, 42, 'Unit Pengolah RSUD 6', NULL, NULL, NULL, 1, '2025-07-31 19:23:52'),
(318, 42, 'Unit Pengolah RSUD 7', NULL, NULL, NULL, 1, '2025-07-31 19:23:52');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) DEFAULT NULL COMMENT 'Hashed password',
  `nama_lengkap` varchar(100) NOT NULL,
  `level_id` int NOT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password_hash`, `nama_lengkap`, `level_id`, `status`, `created_at`, `updated_at`) VALUES
(6, 'syam', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Syamsuddin,S.Pd, MM.', 1, 'aktif', '2025-07-12 10:42:36', '2025-08-04 14:17:05'),
(19, 'uk_23', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Muhammad Ipansyah, SE', 3, 'aktif', '2025-07-31 14:48:13', '2025-08-05 18:44:13'),
(20, 'uk_24', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UK Badan Pengelolaan Keuangan dan Pendapatan Daerah', 3, 'aktif', '2025-07-31 14:48:13', '2025-08-04 16:48:40'),
(21, 'uk_25', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UK Badan Kepegawaian dan Pengembangan Sumber Daya Manusia', 3, 'aktif', '2025-07-31 14:48:13', '2025-08-04 16:48:40'),
(22, 'uk_27', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UK Badan Penanggulangan Bencana Daerah', 3, 'aktif', '2025-07-31 14:48:13', '2025-08-04 16:48:40'),
(23, 'uk_26', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UK Badan Kesatuan Bangsa dan Politik', 3, 'aktif', '2025-07-31 14:48:13', '2025-08-04 16:48:40'),
(24, 'uk_15', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UK Dinas Komunikasi dan Informatika', 3, 'aktif', '2025-07-31 14:48:13', '2025-08-04 16:48:40'),
(25, 'uk_4', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UK Dinas Pendidikan dan Kebudayaan', 3, 'aktif', '2025-07-31 14:48:13', '2025-08-04 16:48:40'),
(26, 'uk_5', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UK Dinas Kesehatan', 3, 'aktif', '2025-07-31 14:48:13', '2025-08-04 16:48:40'),
(27, 'uk_14', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UK Dinas Perhubungan', 3, 'aktif', '2025-07-31 14:48:13', '2025-08-04 16:48:40'),
(28, 'uk_9', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UK Dinas Sosial', 3, 'aktif', '2025-07-31 14:48:13', '2025-08-04 16:48:40'),
(29, 'uk_6', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UK Dinas Pekerjaan Umum dan Tata Ruang', 3, 'aktif', '2025-07-31 14:48:13', '2025-08-04 16:48:40'),
(30, 'uk_7', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UK Dinas Perumahan Rakyat, Kawasan Permukiman, dan Lingkungan Hidup', 3, 'aktif', '2025-07-31 14:48:13', '2025-08-04 16:48:40'),
(31, 'uk_10', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UK Dinas Ketahanan Pangan', 3, 'aktif', '2025-07-31 14:48:13', '2025-08-04 16:48:40'),
(32, 'uk_11', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UK Dinas Kependudukan dan Pencatatan Sipil', 3, 'aktif', '2025-07-31 14:48:13', '2025-08-04 16:48:40'),
(33, 'uk_12', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UK Dinas Pemberdayaan Masyarakat dan Desa', 3, 'aktif', '2025-07-31 14:48:13', '2025-08-04 16:48:40'),
(34, 'uk_13', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UK Dinas Pengendalian Penduduk, KB, Pemberdayaan Perempuan & Perlindungan Anak', 3, 'aktif', '2025-07-31 14:48:13', '2025-08-04 16:48:40'),
(35, 'uk_17', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UK Dinas Perpustakaan dan Kearsipan', 3, 'aktif', '2025-07-31 14:48:13', '2025-08-04 16:48:40'),
(36, 'uk_16', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UK Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu', 3, 'aktif', '2025-07-31 14:48:13', '2025-08-04 16:48:40'),
(37, 'uk_18', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UK Dinas Perikanan', 3, 'aktif', '2025-07-31 14:48:13', '2025-08-04 16:48:40'),
(38, 'uk_19', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UK Dinas Pemuda, Olahraga, dan Pariwisata', 3, 'aktif', '2025-07-31 14:48:13', '2025-08-04 16:48:40'),
(39, 'uk_20', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UK Dinas Pertanian', 3, 'aktif', '2025-07-31 14:48:13', '2025-08-04 16:48:40'),
(40, 'uk_21', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UK Dinas Perdagangan', 3, 'aktif', '2025-07-31 14:48:13', '2025-08-04 16:48:40'),
(41, 'uk_22', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UK Dinas Tenaga Kerja, Koperasi, UKM, dan Perindustrian', 3, 'aktif', '2025-07-31 14:48:13', '2025-08-04 16:48:40'),
(42, 'uk_1', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UK Sekretariat Daerah', 3, 'aktif', '2025-07-31 14:48:13', '2025-08-04 16:48:40'),
(43, 'uk_2', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UK Sekretariat DPRD', 3, 'aktif', '2025-07-31 14:48:13', '2025-08-04 16:48:40'),
(44, 'uk_3', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UK Inspektorat Daerah', 3, 'aktif', '2025-07-31 14:48:13', '2025-08-04 16:48:40'),
(45, 'uk_8', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UK Satuan Polisi Pamong Praja dan Pemadam Kebakaran', 3, 'aktif', '2025-07-31 14:48:13', '2025-08-04 16:48:40'),
(46, 'uk_28', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UK Kecamatan Kandangan', 3, 'aktif', '2025-07-31 18:54:58', '2025-08-04 16:48:40'),
(47, 'uk_29', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UK Kecamatan Angkinang', 3, 'aktif', '2025-07-31 18:54:58', '2025-08-04 16:48:40'),
(48, 'uk_30', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UK Kecamatan Daha Selatan', 3, 'aktif', '2025-07-31 18:54:58', '2025-08-04 16:48:40'),
(49, 'uk_31', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UK Kecamatan Daha Utara', 3, 'aktif', '2025-07-31 18:54:58', '2025-08-04 16:48:40'),
(50, 'uk_32', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UK Kecamatan Daha Barat', 3, 'aktif', '2025-07-31 18:54:58', '2025-08-04 16:48:40'),
(51, 'uk_33', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UK Kecamatan Kalumpang', 3, 'aktif', '2025-07-31 18:54:58', '2025-08-04 16:48:40'),
(52, 'uk_34', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UK Kecamatan Loksado', 3, 'aktif', '2025-07-31 18:54:58', '2025-08-04 16:48:40'),
(53, 'uk_35', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UK Kecamatan Padang Batung', 3, 'aktif', '2025-07-31 18:54:58', '2025-08-04 16:48:40'),
(54, 'uk_36', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UK Kecamatan Simpur', 3, 'aktif', '2025-07-31 18:54:58', '2025-08-04 16:48:40'),
(55, 'uk_37', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UK Kecamatan Sungai Raya', 3, 'aktif', '2025-07-31 18:54:58', '2025-08-04 16:48:40'),
(56, 'uk_38', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UK Kecamatan Telaga Langsat', 3, 'aktif', '2025-07-31 18:54:58', '2025-08-04 16:48:40'),
(180, 'up_1', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 1', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(181, 'up_2', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 2', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(182, 'up_3', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 3', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(183, 'up_4', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 4', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(184, 'up_5', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 5', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(185, 'up_6', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 6', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(186, 'up_7', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 7', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(187, 'up_8', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 8', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(188, 'up_9', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 9', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(189, 'up_10', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 10', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(190, 'up_11', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 11', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(191, 'up_12', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 12', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(192, 'up_13', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 13', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(193, 'up_14', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 14', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(194, 'up_15', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 15', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(195, 'up_16', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 16', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(196, 'up_17', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 17', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(197, 'up_18', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 18', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(198, 'up_19', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 19', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(199, 'up_20', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 20', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(200, 'up_21', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 21', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(201, 'up_22', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 22', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(202, 'up_23', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 23', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(203, 'up_24', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 24', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(204, 'up_25', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 25', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(205, 'up_26', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 26', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(206, 'up_27', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 27', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(207, 'up_28', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 28', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(208, 'up_29', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 29', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(209, 'up_30', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 30', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(210, 'up_31', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 31', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(211, 'up_32', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 32', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(212, 'up_33', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 33', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(213, 'up_34', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 34', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(214, 'up_35', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 35', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(215, 'up_36', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 36', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(216, 'up_37', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 37', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(217, 'up_38', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 38', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(218, 'up_39', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 39', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(219, 'up_40', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 40', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(220, 'up_41', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 41', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(221, 'up_42', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 42', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(222, 'up_43', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 43', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(223, 'up_44', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 44', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(224, 'up_45', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 45', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(225, 'up_46', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 46', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(226, 'up_47', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 47', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(227, 'up_48', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 48', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(228, 'up_49', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 49', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(229, 'up_50', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 50', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(230, 'up_51', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 51', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(231, 'up_52', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 52', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(232, 'up_53', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 53', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(233, 'up_54', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 54', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(234, 'up_55', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 55', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(235, 'up_56', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 56', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(236, 'up_57', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 57', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(237, 'up_58', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 58', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(238, 'up_59', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 59', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(239, 'up_60', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 60', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(240, 'up_61', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 61', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(241, 'up_62', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 62', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(242, 'up_63', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 63', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(243, 'up_64', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 64', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(244, 'up_65', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 65', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(245, 'up_66', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 66', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(246, 'up_67', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 67', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(247, 'up_68', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 68', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(248, 'up_69', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 69', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(249, 'up_70', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 70', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(250, 'up_71', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 71', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(251, 'up_72', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 72', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(252, 'up_73', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 73', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(253, 'up_74', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 74', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(254, 'up_75', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 75', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(255, 'up_76', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 76', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(256, 'up_77', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 77', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(257, 'up_78', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 78', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(258, 'up_79', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 79', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(259, 'up_80', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 80', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(260, 'up_81', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 81', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(261, 'up_82', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 82', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(262, 'up_83', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 83', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(263, 'up_84', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 84', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(264, 'up_85', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 85', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(265, 'up_86', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 86', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(266, 'up_87', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 87', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(267, 'up_88', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 88', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(268, 'up_89', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 89', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(269, 'up_90', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 90', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(270, 'up_91', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 91', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(271, 'up_92', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 92', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(272, 'up_93', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 93', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(273, 'up_94', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 94', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(274, 'up_95', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 95', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(275, 'up_96', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 96', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(276, 'up_97', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 97', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(277, 'up_98', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 98', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(278, 'up_99', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 99', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(279, 'up_100', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 100', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(280, 'up_101', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 101', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(281, 'up_102', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 102', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(282, 'up_103', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 103', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(283, 'up_104', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 104', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(284, 'up_105', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 105', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(285, 'up_106', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 106', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(286, 'up_107', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 107', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(287, 'up_108', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 108', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(288, 'up_109', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 109', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(289, 'up_110', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 110', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(290, 'up_111', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 111', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(291, 'up_112', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 112', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(292, 'up_113', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 113', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(293, 'up_114', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 114', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(294, 'up_115', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 115', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(295, 'up_116', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 116', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(296, 'up_117', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 117', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(297, 'up_118', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 118', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(298, 'up_119', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 119', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(299, 'up_120', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 120', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(300, 'up_121', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 121', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(301, 'up_122', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 122', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(302, 'up_123', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UP 123', 4, 'aktif', '2025-07-31 19:20:33', '2025-08-04 16:48:40'),
(303, 'uk_39', '$2y$12$MxIehrBz/H3H3STAgay7x.kUZ1dj.SJq6t0GXEHPWdT4Y8q3mJ.J2', 'Penanggungjawab UK RSUD', 3, 'aktif', '2025-07-31 19:23:25', '2025-08-04 16:48:40'),
(308, 'andi', '$2y$10$C7pqItI.93WIJ/f3JwVWL..ljQkLU1gQJ7oXgR6jW8TgzwwATsznG', 'Andi Lau, S.Sos', 1, 'aktif', '2025-08-05 18:50:32', '2025-08-05 19:02:16'),
(309, 'bayu', '$2y$10$wILYPaHf4AH6tEX5feC5Bu6U5VFiY9chhozOpjvhXMI3qAvewfYwK', 'M. Bayu Saputra, S.IP', 2, 'aktif', '2025-08-06 11:37:25', '2025-08-06 11:37:25');

-- --------------------------------------------------------

--
-- Table structure for table `user_opd_assignments`
--

CREATE TABLE `user_opd_assignments` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `opd_id` int NOT NULL,
  `role_in_opd` enum('auditor','penanggungjawab_uk','penanggungjawab_up') NOT NULL,
  `up_id` int DEFAULT NULL COMMENT 'Only filled for penanggungjawab_up role',
  `tahun_id` int NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ;

--
-- Dumping data for table `user_opd_assignments`
--

INSERT INTO `user_opd_assignments` (`id`, `user_id`, `opd_id`, `role_in_opd`, `up_id`, `tahun_id`, `created_at`, `updated_at`) VALUES
(1, 42, 1, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(2, 43, 2, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(3, 44, 3, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(4, 25, 4, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(5, 26, 5, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(6, 29, 6, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(7, 30, 7, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(8, 45, 8, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(9, 28, 9, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(10, 31, 10, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(11, 32, 11, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(12, 33, 12, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(13, 34, 13, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(14, 27, 14, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(15, 24, 15, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(16, 36, 16, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(17, 35, 17, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(18, 37, 18, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(19, 38, 19, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(20, 39, 20, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(21, 40, 21, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(22, 41, 22, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(23, 19, 23, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(24, 20, 24, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(25, 21, 25, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(26, 23, 26, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(27, 22, 27, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(28, 46, 28, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(29, 47, 29, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(30, 48, 30, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(31, 49, 31, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(32, 50, 32, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(33, 51, 33, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(34, 52, 34, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(35, 53, 35, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(36, 54, 36, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(37, 55, 37, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(38, 56, 38, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(39, 303, 42, 'penanggungjawab_uk', NULL, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(64, 180, 23, 'penanggungjawab_up', 196, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(65, 181, 23, 'penanggungjawab_up', 197, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(66, 182, 23, 'penanggungjawab_up', 198, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(67, 183, 23, 'penanggungjawab_up', 199, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(68, 184, 24, 'penanggungjawab_up', 200, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(69, 185, 24, 'penanggungjawab_up', 201, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(70, 186, 24, 'penanggungjawab_up', 202, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(71, 187, 24, 'penanggungjawab_up', 203, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(72, 188, 24, 'penanggungjawab_up', 204, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(73, 189, 24, 'penanggungjawab_up', 205, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(74, 190, 24, 'penanggungjawab_up', 206, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(75, 191, 25, 'penanggungjawab_up', 207, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(76, 192, 25, 'penanggungjawab_up', 208, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(77, 193, 25, 'penanggungjawab_up', 209, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(78, 194, 25, 'penanggungjawab_up', 210, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(79, 195, 27, 'penanggungjawab_up', 211, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(80, 196, 26, 'penanggungjawab_up', 212, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(81, 197, 26, 'penanggungjawab_up', 213, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(82, 198, 26, 'penanggungjawab_up', 214, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(83, 199, 2, 'penanggungjawab_up', 215, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(84, 200, 2, 'penanggungjawab_up', 216, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(85, 201, 2, 'penanggungjawab_up', 217, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(86, 202, 2, 'penanggungjawab_up', 218, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(87, 203, 4, 'penanggungjawab_up', 219, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(88, 204, 4, 'penanggungjawab_up', 220, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(89, 205, 4, 'penanggungjawab_up', 221, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(90, 206, 4, 'penanggungjawab_up', 222, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(91, 207, 4, 'penanggungjawab_up', 223, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(92, 208, 5, 'penanggungjawab_up', 224, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(93, 209, 5, 'penanggungjawab_up', 225, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(94, 210, 5, 'penanggungjawab_up', 226, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(95, 211, 5, 'penanggungjawab_up', 227, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(96, 212, 7, 'penanggungjawab_up', 228, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(97, 213, 7, 'penanggungjawab_up', 229, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(98, 214, 7, 'penanggungjawab_up', 230, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(99, 215, 7, 'penanggungjawab_up', 231, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(100, 216, 7, 'penanggungjawab_up', 232, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(101, 217, 15, 'penanggungjawab_up', 233, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(102, 218, 15, 'penanggungjawab_up', 234, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(103, 219, 15, 'penanggungjawab_up', 235, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(104, 220, 15, 'penanggungjawab_up', 236, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(105, 221, 20, 'penanggungjawab_up', 237, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(106, 222, 20, 'penanggungjawab_up', 238, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(107, 223, 20, 'penanggungjawab_up', 239, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(108, 224, 20, 'penanggungjawab_up', 240, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(109, 225, 20, 'penanggungjawab_up', 241, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(110, 226, 20, 'penanggungjawab_up', 242, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(111, 227, 6, 'penanggungjawab_up', 243, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(112, 228, 6, 'penanggungjawab_up', 244, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(113, 229, 6, 'penanggungjawab_up', 245, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(114, 230, 6, 'penanggungjawab_up', 246, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(115, 231, 6, 'penanggungjawab_up', 247, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(116, 232, 22, 'penanggungjawab_up', 248, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(117, 233, 22, 'penanggungjawab_up', 249, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(118, 234, 22, 'penanggungjawab_up', 250, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(119, 235, 22, 'penanggungjawab_up', 251, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(120, 236, 9, 'penanggungjawab_up', 252, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(121, 237, 9, 'penanggungjawab_up', 253, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(122, 238, 9, 'penanggungjawab_up', 254, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(123, 239, 9, 'penanggungjawab_up', 255, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(124, 240, 10, 'penanggungjawab_up', 256, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(125, 241, 10, 'penanggungjawab_up', 257, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(126, 242, 10, 'penanggungjawab_up', 258, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(127, 243, 11, 'penanggungjawab_up', 259, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(128, 244, 11, 'penanggungjawab_up', 260, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(129, 245, 11, 'penanggungjawab_up', 261, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(130, 246, 11, 'penanggungjawab_up', 262, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(131, 247, 12, 'penanggungjawab_up', 263, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(132, 248, 12, 'penanggungjawab_up', 264, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(133, 249, 12, 'penanggungjawab_up', 265, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(134, 250, 12, 'penanggungjawab_up', 266, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(135, 251, 13, 'penanggungjawab_up', 267, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(136, 252, 13, 'penanggungjawab_up', 268, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(137, 253, 13, 'penanggungjawab_up', 269, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(138, 254, 13, 'penanggungjawab_up', 270, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(139, 255, 14, 'penanggungjawab_up', 271, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(140, 256, 14, 'penanggungjawab_up', 272, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(141, 257, 14, 'penanggungjawab_up', 273, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(142, 258, 16, 'penanggungjawab_up', 274, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(143, 259, 16, 'penanggungjawab_up', 275, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(144, 260, 16, 'penanggungjawab_up', 276, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(145, 261, 17, 'penanggungjawab_up', 277, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(146, 262, 17, 'penanggungjawab_up', 278, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(147, 263, 17, 'penanggungjawab_up', 279, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(148, 264, 18, 'penanggungjawab_up', 280, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(149, 265, 18, 'penanggungjawab_up', 281, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(150, 266, 18, 'penanggungjawab_up', 282, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(151, 267, 18, 'penanggungjawab_up', 283, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(152, 268, 19, 'penanggungjawab_up', 284, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(153, 269, 19, 'penanggungjawab_up', 285, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(154, 270, 19, 'penanggungjawab_up', 286, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(155, 271, 21, 'penanggungjawab_up', 287, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(156, 272, 21, 'penanggungjawab_up', 288, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(157, 273, 21, 'penanggungjawab_up', 289, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(158, 274, 8, 'penanggungjawab_up', 290, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(159, 275, 8, 'penanggungjawab_up', 291, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(160, 276, 8, 'penanggungjawab_up', 292, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(161, 277, 3, 'penanggungjawab_up', 293, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(162, 278, 1, 'penanggungjawab_up', 294, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(163, 279, 1, 'penanggungjawab_up', 295, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(164, 280, 1, 'penanggungjawab_up', 296, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(165, 281, 1, 'penanggungjawab_up', 297, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(166, 282, 1, 'penanggungjawab_up', 298, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(167, 283, 1, 'penanggungjawab_up', 299, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(168, 284, 1, 'penanggungjawab_up', 300, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(169, 285, 1, 'penanggungjawab_up', 301, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(170, 286, 28, 'penanggungjawab_up', 302, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(171, 287, 37, 'penanggungjawab_up', 303, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(172, 288, 36, 'penanggungjawab_up', 304, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(173, 289, 33, 'penanggungjawab_up', 305, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(174, 290, 35, 'penanggungjawab_up', 306, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(175, 291, 34, 'penanggungjawab_up', 307, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(176, 292, 31, 'penanggungjawab_up', 308, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(177, 293, 30, 'penanggungjawab_up', 309, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(178, 294, 32, 'penanggungjawab_up', 310, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(179, 295, 29, 'penanggungjawab_up', 311, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(180, 296, 42, 'penanggungjawab_up', 312, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(181, 297, 42, 'penanggungjawab_up', 313, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(182, 298, 42, 'penanggungjawab_up', 314, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(183, 299, 42, 'penanggungjawab_up', 315, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(184, 300, 42, 'penanggungjawab_up', 316, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(185, 301, 42, 'penanggungjawab_up', 317, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(186, 302, 42, 'penanggungjawab_up', 318, 2, '2025-08-06 08:55:46', '2025-08-06 08:55:46'),
(361, 309, 25, 'auditor', NULL, 2, '2025-08-06 13:07:30', '2025-08-06 13:07:30'),
(362, 309, 26, 'auditor', NULL, 2, '2025-08-06 13:07:30', '2025-08-06 13:07:30'),
(363, 309, 1, 'auditor', NULL, 2, '2025-08-06 13:07:30', '2025-08-06 13:07:30'),
(364, 19, 1, 'penanggungjawab_uk', NULL, 2, '2025-08-09 09:42:45', '2025-08-09 09:42:45');

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_data_umum_uk_lengkap`
-- (See below for the actual view)
--
CREATE TABLE `v_data_umum_uk_lengkap` (
`id` int
,`tahun_id` int
,`nama_tahun` varchar(4)
,`opd_id` int
,`nama_opd` varchar(100)
,`singkatan_opd` varchar(20)
,`unit_kearsipan_id` int
,`nama_unit` varchar(100)
,`alamat_unit` varchar(255)
,`user_id_penanggung_jawab` int
,`nama_penanggung_jawab` varchar(100)
,`username_penanggung_jawab` varchar(50)
,`current_penanggung_jawab_id` int
,`current_nama_penanggung_jawab` varchar(100)
,`current_username_penanggung_jawab` varchar(50)
,`jumlah_arsiparis` int
,`jumlah_pengelola_arsip` int
,`volume_arsip_inaktif` int
,`jumlah_arsip_inaktif_terdaftar` int
,`jumlah_pengguna_arsip` int
,`tahun_arsip_inaktif_tertua` varchar(4)
,`nama_narahubung` varchar(100)
,`nomor_hp` varchar(20)
,`arsip_permanen` text
,`arsip_non_teks` text
,`kebijakan_pemda` text
,`updated_at` datetime
,`assignment_status` varchar(15)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_user_context_resolution`
-- (See below for the actual view)
--
CREATE TABLE `v_user_context_resolution` (
`user_id` int
,`username` varchar(50)
,`nama_lengkap` varchar(100)
,`level_id` int
,`status` enum('aktif','nonaktif')
,`primary_role` varchar(9)
,`unit_kearsipan_id` int
,`nama_unit_kearsipan` varchar(100)
,`uk_opd_id` int
,`uk_nama_opd` varchar(100)
,`unit_pengolah_id` int
,`nama_unit_pengolah` varchar(100)
,`up_opd_id` int
,`up_nama_opd` varchar(100)
,`auditor_opd_ids` text
,`auditor_opd_names` text
);

-- --------------------------------------------------------

--
-- Table structure for table `workflow_evaluasi`
--

CREATE TABLE `workflow_evaluasi` (
  `id` int NOT NULL,
  `tahun_id` int NOT NULL,
  `unit_id` int NOT NULL,
  `unit_type` enum('unit_kearsipan','unit_pengolah') NOT NULL DEFAULT 'unit_kearsipan',
  `current_stage_id` int NOT NULL DEFAULT '1',
  `status` enum('active','completed','suspended') NOT NULL DEFAULT 'active',
  `started_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `workflow_evaluasi`
--

INSERT INTO `workflow_evaluasi` (`id`, `tahun_id`, `unit_id`, `unit_type`, `current_stage_id`, `status`, `started_at`, `completed_at`, `created_at`, `updated_at`) VALUES
(1, 2, 31, 'unit_kearsipan', 2, 'active', '2025-08-07 07:16:59', NULL, '2025-08-07 07:16:59', '2025-08-07 07:16:59');

-- --------------------------------------------------------

--
-- Table structure for table `workflow_transitions`
--

CREATE TABLE `workflow_transitions` (
  `id` int NOT NULL,
  `workflow_id` int NOT NULL,
  `from_stage_id` int DEFAULT NULL,
  `to_stage_id` int NOT NULL,
  `user_id` int NOT NULL,
  `notes` text,
  `transition_type` enum('forward','backward','reset') NOT NULL DEFAULT 'forward',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure for view `v_data_umum_uk_lengkap`
--
DROP TABLE IF EXISTS `v_data_umum_uk_lengkap`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_data_umum_uk_lengkap`  AS SELECT `duk`.`id` AS `id`, `duk`.`tahun_id` AS `tahun_id`, `t`.`nama_tahun` AS `nama_tahun`, `duk`.`opd_id` AS `opd_id`, `o`.`nama_opd` AS `nama_opd`, `o`.`singkatan` AS `singkatan_opd`, `duk`.`unit_kearsipan_id` AS `unit_kearsipan_id`, `uk`.`nama_unit` AS `nama_unit`, `uk`.`alamat` AS `alamat_unit`, `duk`.`user_id_penanggung_jawab` AS `user_id_penanggung_jawab`, `u_legacy`.`nama_lengkap` AS `nama_penanggung_jawab`, `u_legacy`.`username` AS `username_penanggung_jawab`, `uoa`.`user_id` AS `current_penanggung_jawab_id`, `u_current`.`nama_lengkap` AS `current_nama_penanggung_jawab`, `u_current`.`username` AS `current_username_penanggung_jawab`, `duk`.`jumlah_arsiparis` AS `jumlah_arsiparis`, `duk`.`jumlah_pengelola_arsip` AS `jumlah_pengelola_arsip`, `duk`.`volume_arsip_inaktif` AS `volume_arsip_inaktif`, `duk`.`jumlah_arsip_inaktif_terdaftar` AS `jumlah_arsip_inaktif_terdaftar`, `duk`.`jumlah_pengguna_arsip` AS `jumlah_pengguna_arsip`, `duk`.`tahun_arsip_inaktif_tertua` AS `tahun_arsip_inaktif_tertua`, `duk`.`nama_narahubung` AS `nama_narahubung`, `duk`.`nomor_hp` AS `nomor_hp`, `duk`.`arsip_permanen` AS `arsip_permanen`, `duk`.`arsip_non_teks` AS `arsip_non_teks`, `duk`.`kebijakan_pemda` AS `kebijakan_pemda`, `duk`.`updated_at` AS `updated_at`, (case when (`uoa`.`user_id` is not null) then 'ASSIGNED' when (`duk`.`user_id_penanggung_jawab` is not null) then 'LEGACY_ASSIGNED' else 'NO_ASSIGNMENT' end) AS `assignment_status` FROM ((((((`data_umum_uk` `duk` left join `tahun` `t` on((`duk`.`tahun_id` = `t`.`id`))) left join `opd` `o` on((`duk`.`opd_id` = `o`.`id`))) left join `unit_kearsipan` `uk` on((`duk`.`unit_kearsipan_id` = `uk`.`id`))) left join `users` `u_legacy` on((`duk`.`user_id_penanggung_jawab` = `u_legacy`.`id`))) left join `user_opd_assignments` `uoa` on(((`uoa`.`opd_id` = `duk`.`opd_id`) and (`uoa`.`role_in_opd` = 'penanggungjawab_uk') and (`uoa`.`tahun_id` = `duk`.`tahun_id`)))) left join `users` `u_current` on((`uoa`.`user_id` = `u_current`.`id`))) ;

-- --------------------------------------------------------

--
-- Structure for view `v_user_context_resolution`
--
DROP TABLE IF EXISTS `v_user_context_resolution`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_user_context_resolution`  AS SELECT `u`.`id` AS `user_id`, `u`.`username` AS `username`, `u`.`nama_lengkap` AS `nama_lengkap`, `u`.`level_id` AS `level_id`, `u`.`status` AS `status`, (case when (`u`.`level_id` = 1) then 'ADMIN' when exists(select 1 from `user_opd_assignments` `uoa` where ((`uoa`.`user_id` = `u`.`id`) and (`uoa`.`role_in_opd` = 'auditor') and (`uoa`.`tahun_id` = (select `tahun`.`id` from `tahun` where (`tahun`.`aktif` = 1) limit 1)))) then 'AUDITOR' when exists(select 1 from `user_opd_assignments` `uoa` where ((`uoa`.`user_id` = `u`.`id`) and (`uoa`.`role_in_opd` = 'penanggungjawab_uk') and (`uoa`.`tahun_id` = (select `tahun`.`id` from `tahun` where (`tahun`.`aktif` = 1) limit 1)))) then 'PJ_UK' when exists(select 1 from `user_opd_assignments` `uoa` where ((`uoa`.`user_id` = `u`.`id`) and (`uoa`.`role_in_opd` = 'penanggungjawab_up') and (`uoa`.`tahun_id` = (select `tahun`.`id` from `tahun` where (`tahun`.`aktif` = 1) limit 1)))) then 'PJ_UP' else 'UNDEFINED' end) AS `primary_role`, `uk_assign`.`unit_kearsipan_id` AS `unit_kearsipan_id`, `uk`.`nama_unit` AS `nama_unit_kearsipan`, `uk_assign`.`uk_opd_id` AS `uk_opd_id`, `opd_uk`.`nama_opd` AS `uk_nama_opd`, `up_assign`.`unit_pengolah_id` AS `unit_pengolah_id`, `up`.`nama_unit` AS `nama_unit_pengolah`, `up_assign`.`up_opd_id` AS `up_opd_id`, `opd_up`.`nama_opd` AS `up_nama_opd`, `auditor_assign`.`auditor_opd_ids` AS `auditor_opd_ids`, `auditor_assign`.`auditor_opd_names` AS `auditor_opd_names` FROM (((((((`users` `u` left join (select `uoa`.`user_id` AS `user_id`,`uoa`.`opd_id` AS `uk_opd_id`,`uk`.`id` AS `unit_kearsipan_id` from (`user_opd_assignments` `uoa` join `unit_kearsipan` `uk` on((`uk`.`opd_id` = `uoa`.`opd_id`))) where ((`uoa`.`role_in_opd` = 'penanggungjawab_uk') and (`uoa`.`tahun_id` = (select `tahun`.`id` from `tahun` where (`tahun`.`aktif` = 1) limit 1)))) `uk_assign` on((`u`.`id` = `uk_assign`.`user_id`))) left join `unit_kearsipan` `uk` on((`uk`.`id` = `uk_assign`.`unit_kearsipan_id`))) left join `opd` `opd_uk` on((`opd_uk`.`id` = `uk_assign`.`uk_opd_id`))) left join (select `uoa`.`user_id` AS `user_id`,`uoa`.`opd_id` AS `up_opd_id`,`uoa`.`up_id` AS `unit_pengolah_id` from `user_opd_assignments` `uoa` where ((`uoa`.`role_in_opd` = 'penanggungjawab_up') and (`uoa`.`tahun_id` = (select `tahun`.`id` from `tahun` where (`tahun`.`aktif` = 1) limit 1)))) `up_assign` on((`u`.`id` = `up_assign`.`user_id`))) left join `unit_pengolah` `up` on((`up`.`id` = `up_assign`.`unit_pengolah_id`))) left join `opd` `opd_up` on((`opd_up`.`id` = `up_assign`.`up_opd_id`))) left join (select `uoa`.`user_id` AS `user_id`,group_concat(distinct `uoa`.`opd_id` order by `uoa`.`opd_id` ASC separator ',') AS `auditor_opd_ids`,group_concat(distinct `o`.`nama_opd` order by `uoa`.`opd_id` ASC separator ',') AS `auditor_opd_names` from (`user_opd_assignments` `uoa` join `opd` `o` on((`o`.`id` = `uoa`.`opd_id`))) where ((`uoa`.`role_in_opd` = 'auditor') and (`uoa`.`tahun_id` = (select `tahun`.`id` from `tahun` where (`tahun`.`aktif` = 1) limit 1))) group by `uoa`.`user_id`) `auditor_assign` on((`u`.`id` = `auditor_assign`.`user_id`))) WHERE (`u`.`status` = 'aktif') ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `access_rights`
--
ALTER TABLE `access_rights`
  ADD PRIMARY KEY (`id`),
  ADD KEY `level_id` (`level_id`),
  ADD KEY `menu_id` (`menu_id`);

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_access_time` (`access_time`),
  ADD KEY `idx_menu_token` (`menu_token`);

--
-- Indexes for table `data_umum_uk`
--
ALTER TABLE `data_umum_uk`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tahun_id` (`tahun_id`),
  ADD KEY `opd_id` (`opd_id`),
  ADD KEY `fk_data_umum_uk_unit` (`unit_kearsipan_id`),
  ADD KEY `fk_data_umum_uk_user` (`user_id_penanggung_jawab`);

--
-- Indexes for table `data_umum_up`
--
ALTER TABLE `data_umum_up`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tahun_id` (`tahun_id`),
  ADD KEY `opd_id` (`opd_id`);

--
-- Indexes for table `evaluation_files`
--
ALTER TABLE `evaluation_files`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_workflow_stage` (`workflow_id`,`stage_id`),
  ADD KEY `idx_instrumen` (`instrumen_id`),
  ADD KEY `idx_uploaded_by` (`uploaded_by`),
  ADD KEY `idx_active` (`is_active`),
  ADD KEY `idx_files_workflow_active` (`workflow_id`,`is_active`);

--
-- Indexes for table `evaluation_notes`
--
ALTER TABLE `evaluation_notes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_workflow_stage` (`workflow_id`,`stage_id`),
  ADD KEY `idx_instrumen` (`instrumen_id`),
  ADD KEY `idx_type` (`note_type`),
  ADD KEY `idx_created_by` (`created_by`),
  ADD KEY `idx_notes_workflow_type` (`workflow_id`,`note_type`);

--
-- Indexes for table `instrumen`
--
ALTER TABLE `instrumen`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tahun_id` (`tahun_id`);

--
-- Indexes for table `jadwal_evaluasi`
--
ALTER TABLE `jadwal_evaluasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `tahun_id` (`tahun_id`),
  ADD KEY `fk_jadwal_tahapan` (`tahapan_id`);

--
-- Indexes for table `jawaban_evaluasi`
--
ALTER TABLE `jawaban_evaluasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `instrumen_id` (`instrumen_id`),
  ADD KEY `idx_workflow` (`workflow_id`),
  ADD KEY `idx_stage` (`stage_id`),
  ADD KEY `idx_workflow_stage` (`workflow_id`,`stage_id`),
  ADD KEY `idx_tahun_user` (`tahun_id`,`user_id`),
  ADD KEY `idx_unit_kearsipan` (`unit_kearsipan_id`),
  ADD KEY `idx_unit_pengolah` (`unit_pengolah_id`),
  ADD KEY `idx_updated_stage` (`last_updated_stage`);

--
-- Indexes for table `levels`
--
ALTER TABLE `levels`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama_level` (`nama_level`);

--
-- Indexes for table `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_username_time` (`username`,`attempt_time`),
  ADD KEY `idx_ip_time` (`ip_address`,`attempt_time`);

--
-- Indexes for table `login_logs`
--
ALTER TABLE `login_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Indexes for table `opd`
--
ALTER TABLE `opd`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pilihan_jawaban`
--
ALTER TABLE `pilihan_jawaban`
  ADD PRIMARY KEY (`id`),
  ADD KEY `instrumen_id` (`instrumen_id`);

--
-- Indexes for table `rhas_status`
--
ALTER TABLE `rhas_status`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_rhas` (`tahun_id`,`opd_id`,`user_id`,`tipe`),
  ADD KEY `idx_tahun` (`tahun_id`),
  ADD KEY `idx_opd` (`opd_id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `schedule_access_log`
--
ALTER TABLE `schedule_access_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_tahun` (`user_id`,`tahun_id`),
  ADD KEY `idx_stage` (`stage_id`),
  ADD KEY `idx_access_type` (`access_type`),
  ADD KEY `idx_created` (`created_at`);

--
-- Indexes for table `security_logs`
--
ALTER TABLE `security_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_time` (`user_id`,`created_at`),
  ADD KEY `idx_event_type` (`event_type`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `tahapan`
--
ALTER TABLE `tahapan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tahun`
--
ALTER TABLE `tahun`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama_tahun` (`nama_tahun`),
  ADD UNIQUE KEY `unique_nama_tahun` (`nama_tahun`);

--
-- Indexes for table `unit_kearsipan`
--
ALTER TABLE `unit_kearsipan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `opd_id` (`opd_id`);

--
-- Indexes for table `unit_pengolah`
--
ALTER TABLE `unit_pengolah`
  ADD PRIMARY KEY (`id`),
  ADD KEY `opd_id` (`opd_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `level_id` (`level_id`);

--
-- Indexes for table `user_opd_assignments`
--
ALTER TABLE `user_opd_assignments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_opd_tahun_unique` (`user_id`,`opd_id`,`tahun_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `opd_id` (`opd_id`),
  ADD KEY `up_id` (`up_id`),
  ADD KEY `tahun_id` (`tahun_id`),
  ADD KEY `idx_user_tahun` (`user_id`,`tahun_id`),
  ADD KEY `idx_opd_role_tahun` (`opd_id`,`role_in_opd`,`tahun_id`);

--
-- Indexes for table `workflow_evaluasi`
--
ALTER TABLE `workflow_evaluasi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_workflow` (`tahun_id`,`unit_id`,`unit_type`),
  ADD KEY `idx_tahun_unit` (`tahun_id`,`unit_id`),
  ADD KEY `idx_current_stage` (`current_stage_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_workflow_tahun_status` (`tahun_id`,`status`);

--
-- Indexes for table `workflow_transitions`
--
ALTER TABLE `workflow_transitions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_workflow` (`workflow_id`),
  ADD KEY `idx_stages` (`from_stage_id`,`to_stage_id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_created` (`created_at`),
  ADD KEY `idx_transitions_workflow_created` (`workflow_id`,`created_at`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `access_rights`
--
ALTER TABLE `access_rights`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=149;

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1044;

--
-- AUTO_INCREMENT for table `data_umum_uk`
--
ALTER TABLE `data_umum_uk`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `data_umum_up`
--
ALTER TABLE `data_umum_up`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `evaluation_files`
--
ALTER TABLE `evaluation_files`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `evaluation_notes`
--
ALTER TABLE `evaluation_notes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `instrumen`
--
ALTER TABLE `instrumen`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `jadwal_evaluasi`
--
ALTER TABLE `jadwal_evaluasi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `jawaban_evaluasi`
--
ALTER TABLE `jawaban_evaluasi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `levels`
--
ALTER TABLE `levels`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `login_logs`
--
ALTER TABLE `login_logs`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT for table `menus`
--
ALTER TABLE `menus`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `opd`
--
ALTER TABLE `opd`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `pilihan_jawaban`
--
ALTER TABLE `pilihan_jawaban`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=236;

--
-- AUTO_INCREMENT for table `rhas_status`
--
ALTER TABLE `rhas_status`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `schedule_access_log`
--
ALTER TABLE `schedule_access_log`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `security_logs`
--
ALTER TABLE `security_logs`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=118;

--
-- AUTO_INCREMENT for table `tahapan`
--
ALTER TABLE `tahapan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tahun`
--
ALTER TABLE `tahun`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `unit_kearsipan`
--
ALTER TABLE `unit_kearsipan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `unit_pengolah`
--
ALTER TABLE `unit_pengolah`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=319;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=310;

--
-- AUTO_INCREMENT for table `user_opd_assignments`
--
ALTER TABLE `user_opd_assignments`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `workflow_evaluasi`
--
ALTER TABLE `workflow_evaluasi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `workflow_transitions`
--
ALTER TABLE `workflow_transitions`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `access_rights`
--
ALTER TABLE `access_rights`
  ADD CONSTRAINT `access_rights_ibfk_1` FOREIGN KEY (`level_id`) REFERENCES `levels` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `access_rights_ibfk_2` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `data_umum_uk`
--
ALTER TABLE `data_umum_uk`
  ADD CONSTRAINT `data_umum_uk_ibfk_1` FOREIGN KEY (`tahun_id`) REFERENCES `tahun` (`id`),
  ADD CONSTRAINT `data_umum_uk_ibfk_2` FOREIGN KEY (`opd_id`) REFERENCES `opd` (`id`),
  ADD CONSTRAINT `data_umum_uk_unit_fk` FOREIGN KEY (`unit_kearsipan_id`) REFERENCES `unit_kearsipan` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `data_umum_uk_user_fk` FOREIGN KEY (`user_id_penanggung_jawab`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `data_umum_up`
--
ALTER TABLE `data_umum_up`
  ADD CONSTRAINT `data_umum_up_ibfk_1` FOREIGN KEY (`tahun_id`) REFERENCES `tahun` (`id`),
  ADD CONSTRAINT `data_umum_up_ibfk_2` FOREIGN KEY (`opd_id`) REFERENCES `opd` (`id`);

--
-- Constraints for table `instrumen`
--
ALTER TABLE `instrumen`
  ADD CONSTRAINT `instrumen_ibfk_1` FOREIGN KEY (`tahun_id`) REFERENCES `tahun` (`id`);

--
-- Constraints for table `jadwal_evaluasi`
--
ALTER TABLE `jadwal_evaluasi`
  ADD CONSTRAINT `fk_jadwal_tahapan` FOREIGN KEY (`tahapan_id`) REFERENCES `tahapan` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `jadwal_evaluasi_ibfk_1` FOREIGN KEY (`tahun_id`) REFERENCES `tahun` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `jawaban_evaluasi`
--
ALTER TABLE `jawaban_evaluasi`
  ADD CONSTRAINT `fk_jawaban_stage` FOREIGN KEY (`stage_id`) REFERENCES `tahapan` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_jawaban_workflow` FOREIGN KEY (`workflow_id`) REFERENCES `workflow_evaluasi` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `jawaban_evaluasi_ibfk_1` FOREIGN KEY (`tahun_id`) REFERENCES `tahun` (`id`),
  ADD CONSTRAINT `jawaban_evaluasi_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `jawaban_evaluasi_ibfk_3` FOREIGN KEY (`instrumen_id`) REFERENCES `instrumen` (`id`);

--
-- Constraints for table `login_logs`
--
ALTER TABLE `login_logs`
  ADD CONSTRAINT `login_logs_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `menus`
--
ALTER TABLE `menus`
  ADD CONSTRAINT `menus_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `menus` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pilihan_jawaban`
--
ALTER TABLE `pilihan_jawaban`
  ADD CONSTRAINT `pilihan_jawaban_ibfk_1` FOREIGN KEY (`instrumen_id`) REFERENCES `instrumen` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `security_logs`
--
ALTER TABLE `security_logs`
  ADD CONSTRAINT `security_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `unit_kearsipan`
--
ALTER TABLE `unit_kearsipan`
  ADD CONSTRAINT `unit_kearsipan_ibfk_1` FOREIGN KEY (`opd_id`) REFERENCES `opd` (`id`);

--
-- Constraints for table `unit_pengolah`
--
ALTER TABLE `unit_pengolah`
  ADD CONSTRAINT `unit_pengolah_ibfk_1` FOREIGN KEY (`opd_id`) REFERENCES `opd` (`id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`level_id`) REFERENCES `levels` (`id`);

--
-- Constraints for table `user_opd_assignments`
--
ALTER TABLE `user_opd_assignments`
  ADD CONSTRAINT `user_opd_assignments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_opd_assignments_ibfk_2` FOREIGN KEY (`opd_id`) REFERENCES `opd` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_opd_assignments_ibfk_3` FOREIGN KEY (`up_id`) REFERENCES `unit_pengolah` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_opd_assignments_ibfk_4` FOREIGN KEY (`tahun_id`) REFERENCES `tahun` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
