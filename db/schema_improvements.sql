-- ========================================
-- PERBAIKAN SCHEMA DATABASE SIMFONI
-- Untuk meningkatkan relasi dan integritas data
-- ========================================

-- 1. PERBAIKAN TABEL unit_kearsipan
-- Menambahkan kolom user_id sebagai foreign key ke tabel users
-- untuk menggantikan kolom penanggung_jawab yang berupa varchar

ALTER TABLE `unit_kearsipan` 
ADD COLUMN `user_id` INT NULL AFTER `opd_id`,
ADD INDEX `fk_unit_kearsipan_user` (`user_id`);

-- Menambahkan foreign key constraint
ALTER TABLE `unit_kearsipan`
ADD CONSTRAINT `unit_kearsipan_user_fk` 
FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) 
ON DELETE SET NULL ON UPDATE CASCADE;

-- Optional: Migrasikan data lama jika ada
-- UPDATE unit_kearsipan uk 
-- SET user_id = (SELECT id FROM users WHERE nama_lengkap = uk.penanggung_jawab LIMIT 1)
-- WHERE penanggung_jawab IS NOT NULL;

-- ========================================

-- 2. PERBAIKAN TABEL data_umum_uk  
-- Mengubah kolom nama_penanggung_jawab dari VARCHAR menjadi INT (foreign key)

-- Backup data lama terlebih dahulu
ALTER TABLE `data_umum_uk` 
ADD COLUMN `user_id` INT NULL AFTER `alamat_unit`,
ADD INDEX `fk_data_umum_uk_user` (`user_id`);

-- Migrasikan data jika kolom nama_penanggung_jawab berisi ID users
UPDATE `data_umum_uk` 
SET `user_id` = CAST(`nama_penanggung_jawab` AS UNSIGNED)
WHERE `nama_penanggung_jawab` REGEXP '^[0-9]+$';

-- Tambahkan foreign key constraint
ALTER TABLE `data_umum_uk`
ADD CONSTRAINT `data_umum_uk_user_fk` 
FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) 
ON DELETE SET NULL ON UPDATE CASCADE;

-- Setelah migrasi berhasil, hapus kolom lama (opsional)
-- ALTER TABLE `data_umum_uk` DROP COLUMN `nama_penanggung_jawab`;

-- ========================================

-- 3. PERBAIKAN RELASI - Menambahkan tabel junction 
-- untuk relasi Many-to-Many antara unit_kearsipan dan data_umum_uk

CREATE TABLE `unit_kearsipan_data_umum` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `unit_kearsipan_id` INT NOT NULL,
  `data_umum_uk_id` INT NOT NULL,
  `tahun_id` INT NOT NULL,
  `status` ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_unit_data_tahun` (`unit_kearsipan_id`, `data_umum_uk_id`, `tahun_id`),
  KEY `fk_junction_unit` (`unit_kearsipan_id`),
  KEY `fk_junction_data` (`data_umum_uk_id`),
  KEY `fk_junction_tahun` (`tahun_id`),
  CONSTRAINT `junction_unit_fk` FOREIGN KEY (`unit_kearsipan_id`) REFERENCES `unit_kearsipan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `junction_data_fk` FOREIGN KEY (`data_umum_uk_id`) REFERENCES `data_umum_uk` (`id`) ON DELETE CASCADE,
  CONSTRAINT `junction_tahun_fk` FOREIGN KEY (`tahun_id`) REFERENCES `tahun` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ========================================

-- 4. PENAMBAHAN INDEX untuk performa yang lebih baik

-- Index untuk pencarian berdasarkan OPD dan tahun
ALTER TABLE `data_umum_uk` 
ADD INDEX `idx_opd_tahun` (`opd_id`, `tahun_id`);

-- Index untuk pencarian berdasarkan OPD
ALTER TABLE `unit_kearsipan` 
ADD INDEX `idx_opd_aktif` (`opd_id`, `aktif`);

-- ========================================

-- 5. PERBAIKAN CONSTRAINT dan VALIDASI

-- Menambahkan constraint check untuk validasi data numerik
ALTER TABLE `data_umum_uk` 
ADD CONSTRAINT `chk_jumlah_arsiparis` CHECK (`jumlah_arsiparis` >= 0),
ADD CONSTRAINT `chk_jumlah_pengelola` CHECK (`jumlah_pengelola_arsip` >= 0),
ADD CONSTRAINT `chk_volume_arsip` CHECK (`volume_arsip_inaktif` >= 0),
ADD CONSTRAINT `chk_arsip_terdaftar` CHECK (`jumlah_arsip_inaktif_terdaftar` >= 0),
ADD CONSTRAINT `chk_pengguna_arsip` CHECK (`jumlah_pengguna_arsip` >= 0);

-- Validasi format tahun
ALTER TABLE `data_umum_uk` 
ADD CONSTRAINT `chk_tahun_format` 
CHECK (`tahun_arsip_inaktif_tertua` IS NULL OR 
       (`tahun_arsip_inaktif_tertua` REGEXP '^[0-9]{4}$' AND 
        CAST(`tahun_arsip_inaktif_tertua` AS UNSIGNED) BETWEEN 1900 AND 2100));

-- ========================================

-- 6. VIEW untuk mempermudah query data lengkap

CREATE VIEW `v_data_umum_uk_lengkap` AS
SELECT 
    duk.id,
    duk.tahun_id,
    t.nama_tahun,
    duk.opd_id,
    o.nama_opd,
    o.singkatan as singkatan_opd,
    duk.nama_unit,
    duk.alamat_unit,
    duk.user_id,
    u.nama_lengkap as nama_penanggung_jawab,
    u.username as username_penanggung_jawab,
    duk.jumlah_arsiparis,
    duk.jumlah_pengelola_arsip,
    duk.volume_arsip_inaktif,
    duk.jumlah_arsip_inaktif_terdaftar,
    duk.jumlah_pengguna_arsip,
    duk.tahun_arsip_inaktif_tertua,
    duk.nama_narahubung,
    duk.nomor_hp,
    duk.arsip_permanen,
    duk.arsip_non_teks,
    duk.kebijakan_pemda,
    duk.updated_at
FROM data_umum_uk duk
LEFT JOIN tahun t ON duk.tahun_id = t.id
LEFT JOIN opd o ON duk.opd_id = o.id
LEFT JOIN users u ON duk.user_id = u.id;

-- ========================================

-- 7. VIEW untuk unit kearsipan dengan penanggung jawab

CREATE VIEW `v_unit_kearsipan_lengkap` AS
SELECT 
    uk.id,
    uk.opd_id,
    o.nama_opd,
    o.singkatan as singkatan_opd,
    uk.nama_unit,
    uk.user_id,
    u.nama_lengkap as nama_penanggung_jawab,
    u.username as username_penanggung_jawab,
    uk.penanggung_jawab as penanggung_jawab_lama,
    uk.kontak,
    uk.alamat,
    uk.aktif,
    uk.updated_at
FROM unit_kearsipan uk
LEFT JOIN opd o ON uk.opd_id = o.id
LEFT JOIN users u ON uk.user_id = u.id;

-- ========================================

-- 8. STORED PROCEDURE untuk mendapatkan data UK berdasarkan OPD dan Tahun

DELIMITER $$
CREATE PROCEDURE `GetDataUKByOPDTahun`(
    IN p_opd_id INT,
    IN p_tahun_id INT
)
BEGIN
    SELECT * FROM v_data_umum_uk_lengkap 
    WHERE opd_id = p_opd_id AND tahun_id = p_tahun_id;
END$$
DELIMITER ;

-- ========================================

-- 9. TRIGGER untuk validasi data sebelum insert/update

DELIMITER $$
CREATE TRIGGER `tr_data_umum_uk_validate` 
BEFORE INSERT ON `data_umum_uk`
FOR EACH ROW
BEGIN
    -- Validasi bahwa user_id ada dan aktif
    IF NEW.user_id IS NOT NULL THEN
        IF NOT EXISTS (SELECT 1 FROM users WHERE id = NEW.user_id AND status = 'aktif') THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'User ID tidak valid atau tidak aktif';
        END IF;
    END IF;
    
    -- Validasi kombinasi opd_id dan tahun_id tidak duplikat
    IF EXISTS (SELECT 1 FROM data_umum_uk WHERE opd_id = NEW.opd_id AND tahun_id = NEW.tahun_id) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Data untuk OPD dan tahun ini sudah ada';
    END IF;
END$$
DELIMITER ;

-- Trigger untuk update
DELIMITER $$
CREATE TRIGGER `tr_data_umum_uk_validate_update` 
BEFORE UPDATE ON `data_umum_uk`
FOR EACH ROW
BEGIN
    -- Validasi bahwa user_id ada dan aktif
    IF NEW.user_id IS NOT NULL THEN
        IF NOT EXISTS (SELECT 1 FROM users WHERE id = NEW.user_id AND status = 'aktif') THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'User ID tidak valid atau tidak aktif';
        END IF;
    END IF;
    
    -- Validasi kombinasi opd_id dan tahun_id tidak duplikat (kecuali record saat ini)
    IF EXISTS (SELECT 1 FROM data_umum_uk 
               WHERE opd_id = NEW.opd_id 
               AND tahun_id = NEW.tahun_id 
               AND id != OLD.id) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Data untuk OPD dan tahun ini sudah ada';
    END IF;
END$$
DELIMITER ;

-- ========================================
-- AKHIR SCRIPT PERBAIKAN
-- ========================================
