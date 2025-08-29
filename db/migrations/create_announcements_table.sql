-- Create announcements table for admin announcement system
-- Migration: create_announcements_table.sql
-- Created: August 17, 2025

CREATE TABLE IF NOT EXISTS `announcements` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `start_date` datetime NOT NULL,
  `end_date` datetime NULL,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_active_dates` (`is_active`, `start_date`, `end_date`),
  INDEX `idx_created_by` (`created_by`),
  FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample announcement
INSERT INTO `announcements` (`title`, `content`, `is_active`, `start_date`, `end_date`, `created_by`) 
VALUES ('Selamat Datang', 'Selamat datang di SIMFONI - Sistem Informasi Monitoring dan Evaluasi Kearsipan Online. Sistem siap digunakan!', 1, NOW(), DATE_ADD(NOW(), INTERVAL 30 DAY), 1);
