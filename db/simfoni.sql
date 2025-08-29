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
(148, 1, 47),
(149, 1, 48);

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
(47, 'Organisasi Kearsipan', 'master/masterOrganisasi.php', 'hij12klm34', 'diagram-3-fill', 2, 4, 'Menu untuk menampilkan struktur organisasi kearsipan (OPD > Unit Kearsipan > Unit Pengolah)'),
(48, 'Log System', 'master/log.php', 'ls7k9m2qp', 'activity', 2, 10, 'Menu untuk monitoring aktivitas dan riwayat login sistem');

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
