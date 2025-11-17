-- SIMFONI Database Schema
-- Sistem Informasi Monitoring dan Evaluasi Kearsipan Online
-- Database schema definition for archival management system

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";

-- --------------------------------------------------------

--
-- Table structure for table `access_rights`
-- Defines which roles can access which menus
--
CREATE TABLE `access_rights` (
  `id` int NOT NULL AUTO_INCREMENT,
  `level_id` int NOT NULL COMMENT 'Reference to levels table',
  `menu_id` int NOT NULL COMMENT 'Reference to menus table',
  PRIMARY KEY (`id`),
  KEY `level_id` (`level_id`),
  KEY `menu_id` (`menu_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
-- Logs user activities and system events
--
CREATE TABLE `activity_logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `menu_token` varchar(10) NOT NULL,
  `menu_label` varchar(100) NOT NULL,
  `module_path` varchar(255) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `access_time` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `session_id` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_access_time` (`access_time`),
  KEY `idx_menu_token` (`menu_token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `data_umum_uk`
-- General data for Unit Kearsipan (Archival Unit)
--
CREATE TABLE `data_umum_uk` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tahun_id` int NOT NULL COMMENT 'Reference to tahun table',
  `opd_id` int NOT NULL COMMENT 'Reference to opd table',
  `unit_kearsipan_id` int DEFAULT NULL COMMENT 'Reference to unit_kearsipan table',
  `user_id_penanggung_jawab` int DEFAULT NULL COMMENT 'Legacy reference to users table',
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
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `tahun_id` (`tahun_id`),
  KEY `opd_id` (`opd_id`),
  KEY `fk_data_umum_uk_unit` (`unit_kearsipan_id`),
  KEY `fk_data_umum_uk_user` (`user_id_penanggung_jawab`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `data_umum_up`
-- General data for Unit Pengolah (Operational Unit)
--
CREATE TABLE `data_umum_up` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tahun_id` int NOT NULL COMMENT 'Reference to tahun table',
  `opd_id` int NOT NULL COMMENT 'Reference to opd table',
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
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `tahun_id` (`tahun_id`),
  KEY `opd_id` (`opd_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `evaluation_files`
-- Stores files uploaded during evaluation process
--
CREATE TABLE `evaluation_files` (
  `id` int NOT NULL AUTO_INCREMENT,
  `workflow_id` int NOT NULL COMMENT 'Reference to workflow_evaluasi table',
  `stage_id` int NOT NULL COMMENT 'Reference to tahapan table',
  `instrumen_id` int DEFAULT NULL COMMENT 'Reference to instrumen table',
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_size` bigint NOT NULL,
  `file_type` varchar(100) NOT NULL,
  `uploaded_by` int NOT NULL COMMENT 'Reference to users table',
  `upload_notes` text,
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_workflow_stage` (`workflow_id`,`stage_id`),
  KEY `idx_instrumen` (`instrumen_id`),
  KEY `idx_uploaded_by` (`uploaded_by`),
  KEY `idx_active` (`is_active`),
  KEY `idx_files_workflow_active` (`workflow_id`,`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `evaluation_notes`
-- Stores notes and comments during evaluation process
--
CREATE TABLE `evaluation_notes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `workflow_id` int NOT NULL COMMENT 'Reference to workflow_evaluasi table',
  `stage_id` int NOT NULL COMMENT 'Reference to tahapan table',
  `instrumen_id` int DEFAULT NULL COMMENT 'Reference to instrumen table',
  `note_type` enum('general','instrumen','review','correction') NOT NULL DEFAULT 'general',
  `notes` text NOT NULL,
  `created_by` int NOT NULL COMMENT 'Reference to users table',
  `is_private` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_workflow_stage` (`workflow_id`,`stage_id`),
  KEY `idx_instrumen` (`instrumen_id`),
  KEY `idx_type` (`note_type`),
  KEY `idx_created_by` (`created_by`),
  KEY `idx_notes_workflow_type` (`workflow_id`,`note_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `instrumen`
-- Evaluation instruments for UK, UP, and auditor
--
CREATE TABLE `instrumen` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tahun_id` int NOT NULL COMMENT 'Reference to tahun table',
  `kode` varchar(10) NOT NULL COMMENT 'Instrument code (e.g., UK01, UP01)',
  `aspek` varchar(100) DEFAULT NULL,
  `sub_aspek` varchar(100) DEFAULT NULL,
  `pernyataan` text NOT NULL COMMENT 'The evaluation statement',
  `tipe` enum('uk','up','auditor') NOT NULL COMMENT 'Type of unit this instrument applies to',
  `urutan` int DEFAULT '0' COMMENT 'Display order',
  `aktif` tinyint(1) DEFAULT '1',
  `definisi` text NOT NULL COMMENT 'Definition and requirements for the instrument',
  PRIMARY KEY (`id`),
  KEY `tahun_id` (`tahun_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_evaluasi`
-- Evaluation schedules with start/end dates for each phase
--
CREATE TABLE `jadwal_evaluasi` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tahun_id` int NOT NULL COMMENT 'Reference to tahun table',
  `tahapan_id` int DEFAULT NULL COMMENT 'Reference to tahapan table',
  `tahapan` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL COMMENT 'Phase name',
  `mulai` date NOT NULL COMMENT 'Start date',
  `selesai` date NOT NULL COMMENT 'End date',
  `aktif` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `tahun_id` (`tahun_id`),
  KEY `fk_jadwal_tahapan` (`tahapan_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jawaban_evaluasi`
-- Stores evaluation answers and scores
--
CREATE TABLE `jawaban_evaluasi` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tahun_id` int NOT NULL COMMENT 'Reference to tahun table',
  `user_id` int NOT NULL COMMENT 'Reference to users table',
  `unit_kearsipan_id` int DEFAULT NULL COMMENT 'Reference to unit_kearsipan table',
  `unit_pengolah_id` int DEFAULT NULL COMMENT 'Reference to unit_pengolah table',
  `workflow_id` int DEFAULT NULL COMMENT 'Reference to workflow_evaluasi table',
  `stage_id` int DEFAULT NULL COMMENT 'Reference to tahapan table',
  `instrumen_id` int NOT NULL COMMENT 'Reference to instrumen table',
  `skor_mandiri` decimal(5,2) DEFAULT NULL COMMENT 'Self-assessment score',
  `skor_review` decimal(5,2) DEFAULT NULL COMMENT 'Review score',
  `skor_review_mandiri` decimal(5,2) DEFAULT NULL COMMENT 'Self-assessment review score',
  `catatan_review_mandiri` text,
  `skor_final` decimal(5,2) DEFAULT NULL COMMENT 'Final score',
  `last_updated_stage` int DEFAULT NULL COMMENT 'Last stage where this was updated',
  `updated_by` int DEFAULT NULL COMMENT 'Reference to users table',
  `bukti_file` json DEFAULT NULL COMMENT 'JSON array of file paths/info',
  `skor_review_final` decimal(5,2) DEFAULT NULL COMMENT 'Final review score',
  `catatan_review_final` text,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL COMMENT 'Reference to users table',
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `instrumen_id` (`instrumen_id`),
  KEY `idx_workflow` (`workflow_id`),
  KEY `idx_stage` (`stage_id`),
  KEY `idx_workflow_stage` (`workflow_id`,`stage_id`),
  KEY `idx_tahun_user` (`tahun_id`,`user_id`),
  KEY `idx_unit_kearsipan` (`unit_kearsipan_id`),
  KEY `idx_unit_pengolah` (`unit_pengolah_id`),
  KEY `idx_updated_stage` (`last_updated_stage`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `levels`
-- User role levels in the system
--
CREATE TABLE `levels` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_level` varchar(20) NOT NULL COMMENT 'Level name (admin, auditor, etc.)',
  PRIMARY KEY (`id`),
  UNIQUE KEY `nama_level` (`nama_level`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `login_attempts`
-- Tracks login attempts for security purposes
--
CREATE TABLE `login_attempts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `user_agent` text,
  `attempt_time` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `success` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `idx_username_time` (`username`,`attempt_time`),
  KEY `idx_ip_time` (`ip_address`,`attempt_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `login_logs`
-- Logs login and logout events
--
CREATE TABLE `login_logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL COMMENT 'Reference to users table',
  `username` varchar(50) NOT NULL,
  `login_time` datetime DEFAULT CURRENT_TIMESTAMP,
  `logout_time` datetime DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `status` enum('success','failed','logout') DEFAULT 'success',
  `message` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `menus`
-- Application menu structure
--
CREATE TABLE `menus` (
  `id` int NOT NULL AUTO_INCREMENT,
  `label` varchar(50) NOT NULL COMMENT 'Menu label',
  `url` varchar(100) DEFAULT NULL COMMENT 'File path for the menu',
  `token` varchar(10) DEFAULT NULL COMMENT 'Unique token for routing',
  `icon` varchar(50) DEFAULT NULL COMMENT 'Bootstrap icon name',
  `parent_id` int DEFAULT NULL COMMENT 'Parent menu ID for hierarchy',
  `urutan` int DEFAULT '0' COMMENT 'Display order',
  `definisi` mediumtext NOT NULL COMMENT 'Definition of the menu function',
  PRIMARY KEY (`id`),
  KEY `parent_id` (`parent_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `opd`
-- Organisasi Perangkat Daerah (Regional Work Units)
--
CREATE TABLE `opd` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_opd` varchar(100) NOT NULL COMMENT 'Full name of the organization',
  `singkatan` varchar(20) DEFAULT NULL COMMENT 'Abbreviation',
  `alamat` varchar(255) DEFAULT NULL,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pilihan_jawaban`
-- Answer options for evaluation instruments
--
CREATE TABLE `pilihan_jawaban` (
  `id` int NOT NULL AUTO_INCREMENT,
  `instrumen_id` int NOT NULL COMMENT 'Reference to instrumen table',
  `nilai` int NOT NULL COMMENT 'Score value (1-5)',
  `label` varchar(1) NOT NULL COMMENT 'Answer label (a, b, c, d, e)',
  `deskripsi` varchar(255) NOT NULL COMMENT 'Description of the answer option',
  PRIMARY KEY (`id`),
  KEY `instrumen_id` (`instrumen_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rhas_status`
-- Status tracking for RHAS (Risalah Hasil Audit Sementara)
--
CREATE TABLE `rhas_status` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tahun_id` int NOT NULL COMMENT 'Reference to tahun table',
  `opd_id` int NOT NULL COMMENT 'Reference to opd table',
  `user_id` int NOT NULL COMMENT 'Reference to users table',
  `tipe` enum('uk','up') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'uk',
  `catatan_rhas` text COLLATE utf8mb4_unicode_ci,
  `status` enum('draft','submitted') COLLATE utf8mb4_unicode_ci DEFAULT 'draft',
  `tanggal_submit` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_rhas` (`tahun_id`,`opd_id`,`user_id`,`tipe`),
  KEY `idx_tahun` (`tahun_id`),
  KEY `idx_opd` (`opd_id`),
  KEY `idx_user` (`user_id`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `schedule_access_log`
-- Logs access to evaluation schedules
--
CREATE TABLE `schedule_access_log` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL COMMENT 'Reference to users table',
  `tahun_id` int NOT NULL COMMENT 'Reference to tahun table',
  `stage_id` int NOT NULL COMMENT 'Reference to tahapan table',
  `access_type` enum('view','edit','submit') NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user_tahun` (`user_id`,`tahun_id`),
  KEY `idx_stage` (`stage_id`),
  KEY `idx_access_type` (`access_type`),
  KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `security_logs`
-- Security-related event logging
--
CREATE TABLE `security_logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL COMMENT 'Reference to users table',
  `event_type` varchar(50) NOT NULL COMMENT 'Type of security event',
  `event_details` json DEFAULT NULL COMMENT 'Detailed information about the event',
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user_time` (`user_id`,`created_at`),
  KEY `idx_event_type` (`event_type`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tahapan`
-- Evaluation phases/steps
--
CREATE TABLE `tahapan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_tahapan` varchar(255) NOT NULL COMMENT 'Phase name',
  `kode_tahapan` varchar(50) DEFAULT NULL COMMENT 'Phase code',
  `deskripsi` text COMMENT 'Phase description',
  `urutan` int DEFAULT NULL COMMENT 'Order in the workflow',
  `is_active` tinyint(1) DEFAULT '1',
  `workflow_type` varchar(50) DEFAULT 'evaluasi' COMMENT 'Type of workflow',
  `access_roles` text COMMENT 'Roles that can access this phase',
  `can_edit_answers` tinyint(1) DEFAULT '0',
  `can_upload_files` tinyint(1) DEFAULT '0',
  `can_add_notes` tinyint(1) DEFAULT '0',
  `color_theme` varchar(20) DEFAULT 'primary',
  `icon` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tahun`
-- Evaluation years
--
CREATE TABLE `tahun` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_tahun` varchar(4) NOT NULL COMMENT 'Year value (e.g., 2025)',
  `aktif` tinyint(1) DEFAULT '0' COMMENT 'Is this the active year?',
  PRIMARY KEY (`id`),
  UNIQUE KEY `nama_tahun` (`nama_tahun`),
  UNIQUE KEY `unique_nama_tahun` (`nama_tahun`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `unit_kearsipan`
-- Archival units within organizations
--
CREATE TABLE `unit_kearsipan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `opd_id` int NOT NULL COMMENT 'Reference to opd table',
  `nama_unit` varchar(100) NOT NULL COMMENT 'Unit name',
  `penanggung_jawab` varchar(100) DEFAULT NULL COMMENT 'Person in charge',
  `kontak` varchar(50) DEFAULT NULL COMMENT 'Contact information',
  `alamat` varchar(255) DEFAULT NULL,
  `aktif` tinyint(1) DEFAULT '1',
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `opd_id` (`opd_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `unit_pengolah`
-- Operational units within organizations
--
CREATE TABLE `unit_pengolah` (
  `id` int NOT NULL AUTO_INCREMENT,
  `opd_id` int NOT NULL COMMENT 'Reference to opd table',
  `nama_unit` varchar(100) NOT NULL COMMENT 'Unit name',
  `penanggung_jawab` varchar(100) DEFAULT NULL COMMENT 'Person in charge',
  `kontak` varchar(50) DEFAULT NULL COMMENT 'Contact information',
  `alamat` varchar(255) DEFAULT NULL,
  `aktif` tinyint(1) DEFAULT '1',
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `opd_id` (`opd_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
-- System users and their roles
--
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL COMMENT 'Unique username',
  `password_hash` varchar(255) DEFAULT NULL COMMENT 'Hashed password',
  `nama_lengkap` varchar(100) NOT NULL COMMENT 'Full name',
  `level_id` int NOT NULL COMMENT 'Reference to levels table',
  `status` enum('aktif','nonaktif') DEFAULT 'aktif',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  KEY `level_id` (`level_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_opd_assignments`
-- Assignment of users to organizations with specific roles
--
CREATE TABLE `user_opd_assignments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL COMMENT 'Reference to users table',
  `opd_id` int NOT NULL COMMENT 'Reference to opd table',
  `role_in_opd` enum('auditor','penanggungjawab_uk','penanggungjawab_up') NOT NULL COMMENT 'Role in the organization',
  `up_id` int DEFAULT NULL COMMENT 'Only filled for penanggungjawab_up role',
  `tahun_id` int NOT NULL COMMENT 'Reference to tahun table',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_opd_tahun_unique` (`user_id`,`opd_id`,`tahun_id`),
  KEY `user_id` (`user_id`),
  KEY `opd_id` (`opd_id`),
  KEY `up_id` (`up_id`),
  KEY `tahun_id` (`tahun_id`),
  KEY `idx_user_tahun` (`user_id`,`tahun_id`),
  KEY `idx_opd_role_tahun` (`opd_id`,`role_in_opd`,`tahun_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `workflow_evaluasi`
-- Evaluation workflows for units
--
CREATE TABLE `workflow_evaluasi` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tahun_id` int NOT NULL COMMENT 'Reference to tahun table',
  `unit_id` int NOT NULL COMMENT 'ID of the unit (UK or UP)',
  `unit_type` enum('unit_kearsipan','unit_pengolah') NOT NULL DEFAULT 'unit_kearsipan',
  `current_stage_id` int NOT NULL DEFAULT '1' COMMENT 'Current stage in the workflow',
  `status` enum('active','completed','suspended') NOT NULL DEFAULT 'active',
  `started_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_workflow` (`tahun_id`,`unit_id`,`unit_type`),
  KEY `idx_tahun_unit` (`tahun_id`,`unit_id`),
  KEY `idx_current_stage` (`current_stage_id`),
  KEY `idx_status` (`status`),
  KEY `idx_workflow_tahun_status` (`tahun_id`,`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `workflow_transitions`
-- Track transitions between workflow stages
--
CREATE TABLE `workflow_transitions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `workflow_id` int NOT NULL COMMENT 'Reference to workflow_evaluasi table',
  `from_stage_id` int DEFAULT NULL COMMENT 'Previous stage',
  `to_stage_id` int NOT NULL COMMENT 'Next stage',
  `user_id` int NOT NULL COMMENT 'Reference to users table',
  `notes` text,
  `transition_type` enum('forward','backward','reset') NOT NULL DEFAULT 'forward',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_workflow` (`workflow_id`),
  KEY `idx_stages` (`from_stage_id`,`to_stage_id`),
  KEY `idx_user` (`user_id`),
  KEY `idx_created` (`created_at`),
  KEY `idx_transitions_workflow_created` (`workflow_id`,`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Views
-- --------------------------------------------------------

--
-- View structure for `v_data_umum_uk_lengkap`
-- Complete view of UK general data with related information
--
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_data_umum_uk_lengkap` AS 
SELECT 
    `duk`.`id` AS `id`,
    `duk`.`tahun_id` AS `tahun_id`,
    `t`.`nama_tahun` AS `nama_tahun`,
    `duk`.`opd_id` AS `opd_id`,
    `o`.`nama_opd` AS `nama_opd`,
    `o`.`singkatan` AS `singkatan_opd`,
    `duk`.`unit_kearsipan_id` AS `unit_kearsipan_id`,
    `uk`.`nama_unit` AS `nama_unit`,
    `uk`.`alamat` AS `alamat_unit`,
    `duk`.`user_id_penanggung_jawab` AS `user_id_penanggung_jawab`,
    `u_legacy`.`nama_lengkap` AS `nama_penanggung_jawab`,
    `u_legacy`.`username` AS `username_penanggung_jawab`,
    `uoa`.`user_id` AS `current_penanggung_jawab_id`,
    `u_current`.`nama_lengkap` AS `current_nama_penanggung_jawab`,
    `u_current`.`username` AS `current_username_penanggung_jawab`,
    `duk`.`jumlah_arsiparis` AS `jumlah_arsiparis`,
    `duk`.`jumlah_pengelola_arsip` AS `jumlah_pengelola_arsip`,
    `duk`.`volume_arsip_inaktif` AS `volume_arsip_inaktif`,
    `duk`.`jumlah_arsip_inaktif_terdaftar` AS `jumlah_arsip_inaktif_terdaftar`,
    `duk`.`jumlah_pengguna_arsip` AS `jumlah_pengguna_arsip`,
    `duk`.`tahun_arsip_inaktif_tertua` AS `tahun_arsip_inaktif_tertua`,
    `duk`.`nama_narahubung` AS `nama_narahubung`,
    `duk`.`nomor_hp` AS `nomor_hp`,
    `duk`.`arsip_permanen` AS `arsip_permanen`,
    `duk`.`arsip_non_teks` AS `arsip_non_teks`,
    `duk`.`kebijakan_pemda` AS `kebijakan_pemda`,
    `duk`.`updated_at` AS `updated_at`,
    (CASE 
        WHEN `uoa`.`user_id` IS NOT NULL THEN 'ASSIGNED' 
        WHEN `duk`.`user_id_penanggung_jawab` IS NOT NULL THEN 'LEGACY_ASSIGNED' 
        ELSE 'NO_ASSIGNMENT' 
    END) AS `assignment_status`
FROM 
    `data_umum_uk` `duk` 
    LEFT JOIN `tahun` `t` ON `duk`.`tahun_id` = `t`.`id` 
    LEFT JOIN `opd` `o` ON `duk`.`opd_id` = `o`.`id` 
    LEFT JOIN `unit_kearsipan` `uk` ON `duk`.`unit_kearsipan_id` = `uk`.`id` 
    LEFT JOIN `users` `u_legacy` ON `duk`.`user_id_penanggung_jawab` = `u_legacy`.`id` 
    LEFT JOIN `user_opd_assignments` `uoa` ON `uoa`.`opd_id` = `duk`.`opd_id` 
        AND `uoa`.`role_in_opd` = 'penanggungjawab_uk' 
        AND `uoa`.`tahun_id` = (SELECT `tahun`.`id` FROM `tahun` WHERE `tahun`.`aktif` = 1 LIMIT 1);

-- --------------------------------------------------------

--
-- View structure for `v_user_context_resolution`
-- View to determine user context based on assignments
--
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_user_context_resolution` AS 
SELECT 
    `u`.`id` AS `user_id`,
    `u`.`username` AS `username`,
    `u`.`nama_lengkap` AS `nama_lengkap`,
    `u`.`level_id` AS `level_id`,
    `u`.`status` AS `status`,
    (CASE 
        WHEN `u`.`level_id` = 1 THEN 'ADMIN' 
        WHEN EXISTS (SELECT 1 FROM `user_opd_assignments` `uoa` 
                    WHERE `uoa`.`user_id` = `u`.`id` 
                        AND `uoa`.`role_in_opd` = 'auditor' 
                        AND `uoa`.`tahun_id` = (SELECT `tahun`.`id` FROM `tahun` WHERE `tahun`.`aktif` = 1 LIMIT 1)) 
            THEN 'AUDITOR' 
        WHEN EXISTS (SELECT 1 FROM `user_opd_assignments` `uoa` 
                    WHERE `uoa`.`user_id` = `u`.`id` 
                        AND `uoa`.`role_in_opd` = 'penanggungjawab_uk' 
                        AND `uoa`.`tahun_id` = (SELECT `tahun`.`id` FROM `tahun` WHERE `tahun`.`aktif` = 1 LIMIT 1)) 
            THEN 'PJ_UK' 
        WHEN EXISTS (SELECT 1 FROM `user_opd_assignments` `uoa` 
                    WHERE `uoa`.`user_id` = `u`.`id` 
                        AND `uoa`.`role_in_opd` = 'penanggungjawab_up' 
                        AND `uoa`.`tahun_id` = (SELECT `tahun`.`id` FROM `tahun` WHERE `tahun`.`aktif` = 1 LIMIT 1)) 
            THEN 'PJ_UP' 
        ELSE 'UNDEFINED' 
    END) AS `primary_role`,
    `uk_assign`.`unit_kearsipan_id` AS `unit_kearsipan_id`,
    `uk`.`nama_unit` AS `nama_unit_kearsipan`,
    `uk_assign`.`uk_opd_id` AS `uk_opd_id`,
    `opd_uk`.`nama_opd` AS `uk_nama_opd`,
    `up_assign`.`unit_pengolah_id` AS `unit_pengolah_id`,
    `up`.`nama_unit` AS `nama_unit_pengolah`,
    `up_assign`.`up_opd_id` AS `up_opd_id`,
    `opd_up`.`nama_opd` AS `up_nama_opd`,
    `auditor_assign`.`auditor_opd_ids` AS `auditor_opd_ids`,
    `auditor_assign`.`auditor_opd_names` AS `auditor_opd_names`
FROM 
    `users` `u` 
    LEFT JOIN (
        SELECT 
            `uoa`.`user_id` AS `user_id`,
            `uoa`.`opd_id` AS `uk_opd_id`,
            `uk`.`id` AS `unit_kearsipan_id` 
        FROM `user_opd_assignments` `uoa` 
        JOIN `unit_kearsipan` `uk` ON `uk`.`opd_id` = `uoa`.`opd_id` 
        WHERE `uoa`.`role_in_opd` = 'penanggungjawab_uk' 
            AND `uoa`.`tahun_id` = (SELECT `tahun`.`id` FROM `tahun` WHERE `tahun`.`aktif` = 1 LIMIT 1)
    ) `uk_assign` ON `u`.`id` = `uk_assign`.`user_id` 
    LEFT JOIN `unit_kearsipan` `uk` ON `uk_assign`.`unit_kearsipan_id` = `uk`.`id` 
    LEFT JOIN `opd` `opd_uk` ON `uk_assign`.`uk_opd_id` = `opd_uk`.`id` 
    LEFT JOIN (
        SELECT 
            `uoa`.`user_id` AS `user_id`,
            `uoa`.`opd_id` AS `up_opd_id`,
            `up`.`id` AS `unit_pengolah_id` 
        FROM `user_opd_assignments` `uoa` 
        JOIN `unit_pengolah` `up` ON `up`.`opd_id` = `uoa`.`opd_id` 
        WHERE `uoa`.`role_in_opd` = 'penanggungjawab_up' 
            AND `uoa`.`tahun_id` = (SELECT `tahun`.`id` FROM `tahun` WHERE `tahun`.`aktif` = 1 LIMIT 1)
    ) `up_assign` ON `u`.`id` = `up_assign`.`user_id` 
    LEFT JOIN `unit_pengolah` `up` ON `up_assign`.`unit_pengolah_id` = `up`.`id` 
    LEFT JOIN `opd` `opd_up` ON `up_assign`.`up_opd_id` = `opd_up`.`id` 
    LEFT JOIN (
        SELECT 
            `uoa`.`user_id` AS `user_id`,
            GROUP_CONCAT(`uoa`.`opd_id` ORDER BY `uoa`.`opd_id` SEPARATOR ',') AS `auditor_opd_ids`,
            GROUP_CONCAT(`o`.`nama_opd` ORDER BY `uoa`.`opd_id` SEPARATOR ',') AS `auditor_opd_names`
        FROM `user_opd_assignments` `uoa` 
        JOIN `opd` `o` ON `uoa`.`opd_id` = `o`.`id` 
        WHERE `uoa`.`role_in_opd` = 'auditor' 
            AND `uoa`.`tahun_id` = (SELECT `tahun`.`id` FROM `tahun` WHERE `tahun`.`aktif` = 1 LIMIT 1)
        GROUP BY `uoa`.`user_id`
    ) `auditor_assign` ON `u`.`id` = `auditor_assign`.`user_id`;

-- --------------------------------------------------------

--
-- Foreign Key Constraints
-- Note: These would be added after all tables are created
--

-- Constraints for table `access_rights`
ALTER TABLE `access_rights`
  ADD CONSTRAINT `access_rights_ibfk_1` FOREIGN KEY (`level_id`) REFERENCES `levels` (`id`),
  ADD CONSTRAINT `access_rights_ibfk_2` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`);

-- Constraints for table `data_umum_uk`
ALTER TABLE `data_umum_uk`
  ADD CONSTRAINT `data_umum_uk_ibfk_1` FOREIGN KEY (`tahun_id`) REFERENCES `tahun` (`id`),
  ADD CONSTRAINT `data_umum_uk_ibfk_2` FOREIGN KEY (`opd_id`) REFERENCES `opd` (`id`),
  ADD CONSTRAINT `fk_data_umum_uk_unit` FOREIGN KEY (`unit_kearsipan_id`) REFERENCES `unit_kearsipan` (`id`),
  ADD CONSTRAINT `fk_data_umum_uk_user` FOREIGN KEY (`user_id_penanggung_jawab`) REFERENCES `users` (`id`);

-- Constraints for table `data_umum_up`
ALTER TABLE `data_umum_up`
  ADD CONSTRAINT `data_umum_up_ibfk_1` FOREIGN KEY (`tahun_id`) REFERENCES `tahun` (`id`),
  ADD CONSTRAINT `data_umum_up_ibfk_2` FOREIGN KEY (`opd_id`) REFERENCES `opd` (`id`);

-- Constraints for table `evaluation_files`
ALTER TABLE `evaluation_files`
  ADD CONSTRAINT `evaluation_files_ibfk_1` FOREIGN KEY (`workflow_id`) REFERENCES `workflow_evaluasi` (`id`),
  ADD CONSTRAINT `evaluation_files_ibfk_2` FOREIGN KEY (`instrumen_id`) REFERENCES `instrumen` (`id`),
  ADD CONSTRAINT `evaluation_files_ibfk_3` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`);

-- Constraints for table `evaluation_notes`
ALTER TABLE `evaluation_notes`
  ADD CONSTRAINT `evaluation_notes_ibfk_1` FOREIGN KEY (`workflow_id`) REFERENCES `workflow_evaluasi` (`id`),
  ADD CONSTRAINT `evaluation_notes_ibfk_2` FOREIGN KEY (`instrumen_id`) REFERENCES `instrumen` (`id`),
  ADD CONSTRAINT `evaluation_notes_ibfk_3` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`);

-- Constraints for table `instrumen`
ALTER TABLE `instrumen`
  ADD CONSTRAINT `instrumen_ibfk_1` FOREIGN KEY (`tahun_id`) REFERENCES `tahun` (`id`);

-- Constraints for table `jadwal_evaluasi`
ALTER TABLE `jadwal_evaluasi`
  ADD CONSTRAINT `fk_jadwal_tahapan` FOREIGN KEY (`tahapan_id`) REFERENCES `tahapan` (`id`),
  ADD CONSTRAINT `jadwal_evaluasi_ibfk_1` FOREIGN KEY (`tahun_id`) REFERENCES `tahun` (`id`);

-- Constraints for table `jawaban_evaluasi`
ALTER TABLE `jawaban_evaluasi`
  ADD CONSTRAINT `jawaban_evaluasi_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `jawaban_evaluasi_ibfk_2` FOREIGN KEY (`instrumen_id`) REFERENCES `instrumen` (`id`),
  ADD CONSTRAINT `jawaban_evaluasi_ibfk_3` FOREIGN KEY (`workflow_id`) REFERENCES `workflow_evaluasi` (`id`),
  ADD CONSTRAINT `jawaban_evaluasi_ibfk_4` FOREIGN KEY (`unit_kearsipan_id`) REFERENCES `unit_kearsipan` (`id`),
  ADD CONSTRAINT `jawaban_evaluasi_ibfk_5` FOREIGN KEY (`unit_pengolah_id`) REFERENCES `unit_pengolah` (`id`),
  ADD CONSTRAINT `jawaban_evaluasi_ibfk_6` FOREIGN KEY (`tahun_id`) REFERENCES `tahun` (`id`);

-- Constraints for table `menus`
ALTER TABLE `menus`
  ADD CONSTRAINT `menus_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `menus` (`id`);

-- Constraints for table `pilihan_jawaban`
ALTER TABLE `pilihan_jawaban`
  ADD CONSTRAINT `pilihan_jawaban_ibfk_1` FOREIGN KEY (`instrumen_id`) REFERENCES `instrumen` (`id`);

-- Constraints for table `rhas_status`
ALTER TABLE `rhas_status`
  ADD CONSTRAINT `rhas_status_ibfk_1` FOREIGN KEY (`tahun_id`) REFERENCES `tahun` (`id`),
  ADD CONSTRAINT `rhas_status_ibfk_2` FOREIGN KEY (`opd_id`) REFERENCES `opd` (`id`),
  ADD CONSTRAINT `rhas_status_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

-- Constraints for table `schedule_access_log`
ALTER TABLE `schedule_access_log`
  ADD CONSTRAINT `schedule_access_log_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `schedule_access_log_ibfk_2` FOREIGN KEY (`tahun_id`) REFERENCES `tahun` (`id`),
  ADD CONSTRAINT `schedule_access_log_ibfk_3` FOREIGN KEY (`stage_id`) REFERENCES `tahapan` (`id`);

-- Constraints for table `unit_kearsipan`
ALTER TABLE `unit_kearsipan`
  ADD CONSTRAINT `unit_kearsipan_ibfk_1` FOREIGN KEY (`opd_id`) REFERENCES `opd` (`id`);

-- Constraints for table `unit_pengolah`
ALTER TABLE `unit_pengolah`
  ADD CONSTRAINT `unit_pengolah_ibfk_1` FOREIGN KEY (`opd_id`) REFERENCES `opd` (`id`);

-- Constraints for table `users`
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`level_id`) REFERENCES `levels` (`id`);

-- Constraints for table `user_opd_assignments`
ALTER TABLE `user_opd_assignments`
  ADD CONSTRAINT `user_opd_assignments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `user_opd_assignments_ibfk_2` FOREIGN KEY (`opd_id`) REFERENCES `opd` (`id`),
  ADD CONSTRAINT `user_opd_assignments_ibfk_3` FOREIGN KEY (`up_id`) REFERENCES `unit_pengolah` (`id`),
  ADD CONSTRAINT `user_opd_assignments_ibfk_4` FOREIGN KEY (`tahun_id`) REFERENCES `tahun` (`id`);

-- Constraints for table `workflow_evaluasi`
ALTER TABLE `workflow_evaluasi`
  ADD CONSTRAINT `workflow_evaluasi_ibfk_1` FOREIGN KEY (`tahun_id`) REFERENCES `tahun` (`id`),
  ADD CONSTRAINT `workflow_evaluasi_ibfk_2` FOREIGN KEY (`current_stage_id`) REFERENCES `tahapan` (`id`);

-- Constraints for table `workflow_transitions`
ALTER TABLE `workflow_transitions`
  ADD CONSTRAINT `workflow_transitions_ibfk_1` FOREIGN KEY (`workflow_id`) REFERENCES `workflow_evaluasi` (`id`),
  ADD CONSTRAINT `workflow_transitions_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

COMMIT;