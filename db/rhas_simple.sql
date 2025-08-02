-- 
-- Tabel sederhana untuk RHAS (Risalah Hasil Audit Kearsipan Internal Sementara)
-- Reset version - hanya untuk UK dan UP
-- 

CREATE TABLE IF NOT EXISTS `rhas_status` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tahun_id` int NOT NULL,
  `opd_id` int NOT NULL,
  `user_id` int NOT NULL,
  `tipe` enum('uk','up') NOT NULL DEFAULT 'uk',
  `catatan_rhas` text,
  `status` enum('draft','submitted') DEFAULT 'draft',
  `tanggal_submit` datetime DEFAULT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_rhas` (`tahun_id`,`opd_id`,`user_id`,`tipe`),
  KEY `idx_tahun` (`tahun_id`),
  KEY `idx_opd` (`opd_id`),
  KEY `idx_user` (`user_id`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert contoh data
INSERT INTO `rhas_status` (`tahun_id`, `opd_id`, `user_id`, `tipe`, `catatan_rhas`, `status`) VALUES
(2, 1, 6, 'uk', 'RHAS Unit Kearsipan untuk evaluasi tahun 2025', 'draft'),
(2, 1, 7, 'up', 'RHAS Unit Pengolah untuk evaluasi tahun 2025', 'draft') 
ON DUPLICATE KEY UPDATE catatan_rhas = VALUES(catatan_rhas);
