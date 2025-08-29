-- SIMFONI - Create Pengumuman Table
-- File: create_pengumuman_table.sql
-- Description: Create table pengumuman for announcement management system
-- Created: August 18, 2025

-- Create pengumuman table
CREATE TABLE IF NOT EXISTS `pengumuman` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `judul` varchar(255) NOT NULL COMMENT 'Judul pengumuman',
    `konten` text NOT NULL COMMENT 'Konten lengkap pengumuman',
    `tipe` enum('info','warning','success','danger') NOT NULL DEFAULT 'info' COMMENT 'Tipe pengumuman untuk styling',
    `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif' COMMENT 'Status aktif/nonaktif',
    `target_user` enum('semua','admin','auditor','pj_uk','pj_up') NOT NULL DEFAULT 'semua' COMMENT 'Target user yang akan menerima pengumuman',
    `created_by` int(11) NOT NULL COMMENT 'User ID yang membuat pengumuman',
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_status` (`status`),
    INDEX `idx_target_user` (`target_user`),
    INDEX `idx_created_at` (`created_at`),
    INDEX `idx_created_by` (`created_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Tabel master pengumuman sistem';

-- Insert sample data
INSERT INTO `pengumuman` (`judul`, `konten`, `tipe`, `status`, `target_user`, `created_by`) VALUES
('Selamat Datang di SIMFONI', 'Selamat datang di Sistem Informasi Monitoring dan Evaluasi Kearsipan (SIMFONI). Sistem ini dirancang untuk membantu Anda dalam mengelola dan memonitor kegiatan kearsipan di instansi Anda.', 'info', 'aktif', 'semua', 1),
('Panduan Penggunaan Sistem', 'Untuk memulai menggunakan SIMFONI, silakan baca panduan penggunaan yang telah disediakan. Jika ada pertanyaan, hubungi administrator sistem.', 'success', 'aktif', 'semua', 1),
('Peringatan Backup Data', 'Harap melakukan backup data secara berkala untuk menghindari kehilangan data penting. Backup otomatis dilakukan setiap hari pada pukul 02:00 WIB.', 'warning', 'aktif', 'admin', 1);

-- Show tables status
SELECT 'Tabel pengumuman berhasil dibuat!' as status;
SELECT COUNT(*) as total_sample_data FROM pengumuman;
