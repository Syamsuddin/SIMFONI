-- 0001_baseline_schema
-- Skema dasar SIMFONI: reproduksi penuh SCHEMA.sql (31 tabel + 2 view).
-- Perubahan vs SCHEMA.sql: DEFINER pada view DIHAPUS dan view memakai
-- SQL SECURITY INVOKER (CODE_REVIEW.md §5). Struktur tabel TIDAK diubah di sini —
-- koreksi (FK, collation, dst.) ada di migrasi 0002+.
-- Untuk DB legacy yang sudah punya skema: gunakan `php database/migrate.php baseline`.

-- @UP
SET FOREIGN_KEY_CHECKS=0;

-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:8889
-- Generation Time: Nov 17, 2025 at 04:07 AM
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


-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` int NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `start_date` datetime NOT NULL,
  `end_date` datetime DEFAULT NULL,
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `announcements`
--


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

--
-- Dumping data for table `data_umum_up`
--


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


-- --------------------------------------------------------

--
-- Table structure for table `membership_levels`
--

CREATE TABLE `membership_levels` (
  `id` int NOT NULL,
  `level_name` varchar(50) NOT NULL,
  `level_code` varchar(20) NOT NULL,
  `discount_percentage` decimal(5,2) DEFAULT '0.00',
  `description` text,
  `monthly_fee` decimal(10,2) DEFAULT '0.00',
  `benefits` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `membership_levels`
--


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
  `ishow` char(1) NOT NULL DEFAULT 'y' COMMENT 'Tampilkan di menu navigasi? y/n',
  `definisi` mediumtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `menus`
--


-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int NOT NULL,
  `sender_id` int NOT NULL,
  `recipient_id` int NOT NULL,
  `subject` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `is_read` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `read_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `messages`
--


-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `type` enum('message','system','reminder','alert') DEFAULT 'system',
  `title` varchar(255) NOT NULL,
  `content` text,
  `is_read` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `read_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `notifications`
--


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


-- --------------------------------------------------------

--
-- Table structure for table `pengumuman`
--

CREATE TABLE `pengumuman` (
  `id` int NOT NULL,
  `judul` varchar(255) NOT NULL,
  `konten` text NOT NULL,
  `jenis` enum('info','penting','mendesak') DEFAULT 'info',
  `status` enum('draft','aktif','nonaktif') DEFAULT 'draft',
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `target_user` enum('semua','admin','auditor','pj_uk','pj_up') DEFAULT 'semua',
  `prioritas` int DEFAULT '1',
  `tampil_marquee` tinyint(1) DEFAULT '0',
  `created_by` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pengumuman`
--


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


-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) DEFAULT NULL COMMENT 'Hashed password',
  `nama_lengkap` varchar(100) NOT NULL,
  `photo_profile` varchar(255) DEFAULT NULL,
  `level_id` int NOT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--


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

CREATE OR REPLACE SQL SECURITY INVOKER VIEW `v_data_umum_uk_lengkap`  AS SELECT `duk`.`id` AS `id`, `duk`.`tahun_id` AS `tahun_id`, `t`.`nama_tahun` AS `nama_tahun`, `duk`.`opd_id` AS `opd_id`, `o`.`nama_opd` AS `nama_opd`, `o`.`singkatan` AS `singkatan_opd`, `duk`.`unit_kearsipan_id` AS `unit_kearsipan_id`, `uk`.`nama_unit` AS `nama_unit`, `uk`.`alamat` AS `alamat_unit`, `duk`.`user_id_penanggung_jawab` AS `user_id_penanggung_jawab`, `u_legacy`.`nama_lengkap` AS `nama_penanggung_jawab`, `u_legacy`.`username` AS `username_penanggung_jawab`, `uoa`.`user_id` AS `current_penanggung_jawab_id`, `u_current`.`nama_lengkap` AS `current_nama_penanggung_jawab`, `u_current`.`username` AS `current_username_penanggung_jawab`, `duk`.`jumlah_arsiparis` AS `jumlah_arsiparis`, `duk`.`jumlah_pengelola_arsip` AS `jumlah_pengelola_arsip`, `duk`.`volume_arsip_inaktif` AS `volume_arsip_inaktif`, `duk`.`jumlah_arsip_inaktif_terdaftar` AS `jumlah_arsip_inaktif_terdaftar`, `duk`.`jumlah_pengguna_arsip` AS `jumlah_pengguna_arsip`, `duk`.`tahun_arsip_inaktif_tertua` AS `tahun_arsip_inaktif_tertua`, `duk`.`nama_narahubung` AS `nama_narahubung`, `duk`.`nomor_hp` AS `nomor_hp`, `duk`.`arsip_permanen` AS `arsip_permanen`, `duk`.`arsip_non_teks` AS `arsip_non_teks`, `duk`.`kebijakan_pemda` AS `kebijakan_pemda`, `duk`.`updated_at` AS `updated_at`, (case when (`uoa`.`user_id` is not null) then 'ASSIGNED' when (`duk`.`user_id_penanggung_jawab` is not null) then 'LEGACY_ASSIGNED' else 'NO_ASSIGNMENT' end) AS `assignment_status` FROM ((((((`data_umum_uk` `duk` left join `tahun` `t` on((`duk`.`tahun_id` = `t`.`id`))) left join `opd` `o` on((`duk`.`opd_id` = `o`.`id`))) left join `unit_kearsipan` `uk` on((`duk`.`unit_kearsipan_id` = `uk`.`id`))) left join `users` `u_legacy` on((`duk`.`user_id_penanggung_jawab` = `u_legacy`.`id`))) left join `user_opd_assignments` `uoa` on(((`uoa`.`opd_id` = `duk`.`opd_id`) and (`uoa`.`role_in_opd` = 'penanggungjawab_uk') and (`uoa`.`tahun_id` = `duk`.`tahun_id`)))) left join `users` `u_current` on((`uoa`.`user_id` = `u_current`.`id`))) ;

-- --------------------------------------------------------

--
-- Structure for view `v_user_context_resolution`
--
DROP TABLE IF EXISTS `v_user_context_resolution`;

CREATE OR REPLACE SQL SECURITY INVOKER VIEW `v_user_context_resolution`  AS SELECT `u`.`id` AS `user_id`, `u`.`username` AS `username`, `u`.`nama_lengkap` AS `nama_lengkap`, `u`.`level_id` AS `level_id`, `u`.`status` AS `status`, (case when (`u`.`level_id` = 1) then 'ADMIN' when exists(select 1 from `user_opd_assignments` `uoa` where ((`uoa`.`user_id` = `u`.`id`) and (`uoa`.`role_in_opd` = 'auditor') and (`uoa`.`tahun_id` = (select `tahun`.`id` from `tahun` where (`tahun`.`aktif` = 1) limit 1)))) then 'AUDITOR' when exists(select 1 from `user_opd_assignments` `uoa` where ((`uoa`.`user_id` = `u`.`id`) and (`uoa`.`role_in_opd` = 'penanggungjawab_uk') and (`uoa`.`tahun_id` = (select `tahun`.`id` from `tahun` where (`tahun`.`aktif` = 1) limit 1)))) then 'PJ_UK' when exists(select 1 from `user_opd_assignments` `uoa` where ((`uoa`.`user_id` = `u`.`id`) and (`uoa`.`role_in_opd` = 'penanggungjawab_up') and (`uoa`.`tahun_id` = (select `tahun`.`id` from `tahun` where (`tahun`.`aktif` = 1) limit 1)))) then 'PJ_UP' else 'UNDEFINED' end) AS `primary_role`, `uk_assign`.`unit_kearsipan_id` AS `unit_kearsipan_id`, `uk`.`nama_unit` AS `nama_unit_kearsipan`, `uk_assign`.`uk_opd_id` AS `uk_opd_id`, `opd_uk`.`nama_opd` AS `uk_nama_opd`, `up_assign`.`unit_pengolah_id` AS `unit_pengolah_id`, `up`.`nama_unit` AS `nama_unit_pengolah`, `up_assign`.`up_opd_id` AS `up_opd_id`, `opd_up`.`nama_opd` AS `up_nama_opd`, `auditor_assign`.`auditor_opd_ids` AS `auditor_opd_ids`, `auditor_assign`.`auditor_opd_names` AS `auditor_opd_names` FROM (((((((`users` `u` left join (select `uoa`.`user_id` AS `user_id`,`uoa`.`opd_id` AS `uk_opd_id`,`uk`.`id` AS `unit_kearsipan_id` from (`user_opd_assignments` `uoa` join `unit_kearsipan` `uk` on((`uk`.`opd_id` = `uoa`.`opd_id`))) where ((`uoa`.`role_in_opd` = 'penanggungjawab_uk') and (`uoa`.`tahun_id` = (select `tahun`.`id` from `tahun` where (`tahun`.`aktif` = 1) limit 1)))) `uk_assign` on((`u`.`id` = `uk_assign`.`user_id`))) left join `unit_kearsipan` `uk` on((`uk`.`id` = `uk_assign`.`unit_kearsipan_id`))) left join `opd` `opd_uk` on((`opd_uk`.`id` = `uk_assign`.`uk_opd_id`))) left join (select `uoa`.`user_id` AS `user_id`,`uoa`.`opd_id` AS `up_opd_id`,`uoa`.`up_id` AS `unit_pengolah_id` from `user_opd_assignments` `uoa` where ((`uoa`.`role_in_opd` = 'penanggungjawab_up') and (`uoa`.`tahun_id` = (select `tahun`.`id` from `tahun` where (`tahun`.`aktif` = 1) limit 1)))) `up_assign` on((`u`.`id` = `up_assign`.`user_id`))) left join `unit_pengolah` `up` on((`up`.`id` = `up_assign`.`unit_pengolah_id`))) left join `opd` `opd_up` on((`opd_up`.`id` = `up_assign`.`up_opd_id`))) left join (select `uoa`.`user_id` AS `user_id`,group_concat(distinct `uoa`.`opd_id` order by `uoa`.`opd_id` ASC separator ',') AS `auditor_opd_ids`,group_concat(distinct `o`.`nama_opd` order by `uoa`.`opd_id` ASC separator ',') AS `auditor_opd_names` from (`user_opd_assignments` `uoa` join `opd` `o` on((`o`.`id` = `uoa`.`opd_id`))) where ((`uoa`.`role_in_opd` = 'auditor') and (`uoa`.`tahun_id` = (select `tahun`.`id` from `tahun` where (`tahun`.`aktif` = 1) limit 1))) group by `uoa`.`user_id`) `auditor_assign` on((`u`.`id` = `auditor_assign`.`user_id`))) WHERE (`u`.`status` = 'aktif') ;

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
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_active_dates` (`is_active`,`start_date`,`end_date`),
  ADD KEY `idx_created_by` (`created_by`);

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
-- Indexes for table `membership_levels`
--
ALTER TABLE `membership_levels`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `level_code` (`level_code`);

--
-- Indexes for table `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_recipient_read` (`recipient_id`,`is_read`),
  ADD KEY `idx_sender` (`sender_id`),
  ADD KEY `idx_created_at` (`created_at` DESC);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_read` (`user_id`,`is_read`),
  ADD KEY `idx_type` (`type`),
  ADD KEY `idx_created_at` (`created_at` DESC);

--
-- Indexes for table `opd`
--
ALTER TABLE `opd`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_status_tanggal` (`status`,`tanggal_mulai`,`tanggal_selesai`),
  ADD KEY `idx_target_user` (`target_user`),
  ADD KEY `idx_created_by` (`created_by`),
  ADD KEY `idx_prioritas` (`prioritas` DESC);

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
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=181;

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2513;

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `data_umum_uk`
--
ALTER TABLE `data_umum_uk`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `data_umum_up`
--
ALTER TABLE `data_umum_up`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `evaluation_files`
--
ALTER TABLE `evaluation_files`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `evaluation_notes`
--
ALTER TABLE `evaluation_notes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `instrumen`
--
ALTER TABLE `instrumen`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `jadwal_evaluasi`
--
ALTER TABLE `jadwal_evaluasi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `jawaban_evaluasi`
--
ALTER TABLE `jawaban_evaluasi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `levels`
--
ALTER TABLE `levels`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `login_logs`
--
ALTER TABLE `login_logs`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=155;

--
-- AUTO_INCREMENT for table `membership_levels`
--
ALTER TABLE `membership_levels`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `menus`
--
ALTER TABLE `menus`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=184;

--
-- AUTO_INCREMENT for table `opd`
--
ALTER TABLE `opd`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `pengumuman`
--
ALTER TABLE `pengumuman`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pilihan_jawaban`
--
ALTER TABLE `pilihan_jawaban`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=260;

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
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=277;

--
-- AUTO_INCREMENT for table `tahapan`
--
ALTER TABLE `tahapan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tahun`
--
ALTER TABLE `tahun`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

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
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=315;

--
-- AUTO_INCREMENT for table `user_opd_assignments`
--
ALTER TABLE `user_opd_assignments`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `workflow_evaluasi`
--
ALTER TABLE `workflow_evaluasi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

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
-- Constraints for table `announcements`
--
ALTER TABLE `announcements`
  ADD CONSTRAINT `announcements_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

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
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`recipient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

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


SET FOREIGN_KEY_CHECKS=1;

-- @DOWN
SET FOREIGN_KEY_CHECKS=0;
DROP VIEW IF EXISTS `v_data_umum_uk_lengkap`;
DROP VIEW IF EXISTS `v_user_context_resolution`;
DROP TABLE IF EXISTS `access_rights`;
DROP TABLE IF EXISTS `activity_logs`;
DROP TABLE IF EXISTS `announcements`;
DROP TABLE IF EXISTS `data_umum_uk`;
DROP TABLE IF EXISTS `data_umum_up`;
DROP TABLE IF EXISTS `evaluation_files`;
DROP TABLE IF EXISTS `evaluation_notes`;
DROP TABLE IF EXISTS `instrumen`;
DROP TABLE IF EXISTS `jadwal_evaluasi`;
DROP TABLE IF EXISTS `jawaban_evaluasi`;
DROP TABLE IF EXISTS `levels`;
DROP TABLE IF EXISTS `login_attempts`;
DROP TABLE IF EXISTS `login_logs`;
DROP TABLE IF EXISTS `membership_levels`;
DROP TABLE IF EXISTS `menus`;
DROP TABLE IF EXISTS `messages`;
DROP TABLE IF EXISTS `notifications`;
DROP TABLE IF EXISTS `opd`;
DROP TABLE IF EXISTS `pengumuman`;
DROP TABLE IF EXISTS `pilihan_jawaban`;
DROP TABLE IF EXISTS `rhas_status`;
DROP TABLE IF EXISTS `schedule_access_log`;
DROP TABLE IF EXISTS `security_logs`;
DROP TABLE IF EXISTS `tahapan`;
DROP TABLE IF EXISTS `tahun`;
DROP TABLE IF EXISTS `unit_kearsipan`;
DROP TABLE IF EXISTS `unit_pengolah`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `user_opd_assignments`;
DROP TABLE IF EXISTS `workflow_evaluasi`;
DROP TABLE IF EXISTS `workflow_transitions`;
SET FOREIGN_KEY_CHECKS=1;
