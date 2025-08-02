-- 
-- Tabel untuk status LHAS (Laporan Sementara Hasil Evaluasi)
-- Dibuat: 2025-08-01
-- 

CREATE TABLE `lhas_status` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tahun_id` int NOT NULL,
  `opd_id` int NOT NULL,
  `user_id` int NOT NULL,
  `catatan_lhas` text,
  `status` enum('draft','submitted','reviewed','approved','rejected') DEFAULT 'draft',
  `tanggal_submit` datetime DEFAULT NULL,
  `tanggal_review` datetime DEFAULT NULL,
  `auditor_id` int DEFAULT NULL,
  `catatan_auditor` text,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_lhas` (`tahun_id`,`opd_id`,`user_id`),
  KEY `idx_tahun_opd` (`tahun_id`,`opd_id`),
  KEY `idx_status` (`status`),
  KEY `idx_auditor` (`auditor_id`),
  CONSTRAINT `fk_lhas_tahun` FOREIGN KEY (`tahun_id`) REFERENCES `tahun` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_lhas_opd` FOREIGN KEY (`opd_id`) REFERENCES `opd` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_lhas_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_lhas_auditor` FOREIGN KEY (`auditor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- 
-- Tabel untuk lampiran/dokumen pendukung LHAS
-- 

CREATE TABLE `lhas_dokumen` (
  `id` int NOT NULL AUTO_INCREMENT,
  `lhas_id` int NOT NULL,
  `nama_file` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `ukuran_file` int DEFAULT NULL,
  `tipe_file` varchar(50) DEFAULT NULL,
  `keterangan` text,
  `uploaded_by` int NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_lhas_id` (`lhas_id`),
  KEY `idx_uploaded_by` (`uploaded_by`),
  CONSTRAINT `fk_lhas_dokumen_lhas` FOREIGN KEY (`lhas_id`) REFERENCES `lhas_status` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_lhas_dokumen_user` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- 
-- Update jadwal_evaluasi untuk menggunakan istilah yang konsisten
-- 

UPDATE `jadwal_evaluasi` SET `tahapan` = 'Penyampaian LHAS' WHERE `tahapan` = 'Penyampaian LHAS';

-- 
-- Insert sample data untuk testing
-- 

INSERT INTO `lhas_status` (`tahun_id`, `opd_id`, `user_id`, `catatan_lhas`, `status`) VALUES
(2, 1, 6, 'LHAS Unit Kearsipan untuk evaluasi tahun 2025', 'draft'),
(2, 2, 7, 'Menunggu konfirmasi data evaluasi mandiri', 'draft');
