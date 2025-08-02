-- ========================================
-- PERBAIKAN TABEL data_umum_uk
-- Menambahkan foreign key ke unit_kearsipan dan users
-- ========================================

-- 1. Tambahkan kolom unit_kearsipan_id dan user_id_penanggung_jawab
ALTER TABLE `data_umum_uk` 
ADD COLUMN `unit_kearsipan_id` INT NULL AFTER `opd_id`,
ADD COLUMN `user_id_penanggung_jawab` INT NULL AFTER `unit_kearsipan_id`;

-- 2. Tambahkan index untuk performa
ALTER TABLE `data_umum_uk`
ADD INDEX `fk_data_umum_uk_unit` (`unit_kearsipan_id`),
ADD INDEX `fk_data_umum_uk_user` (`user_id_penanggung_jawab`);

-- 3. Tambahkan foreign key constraints
ALTER TABLE `data_umum_uk`
ADD CONSTRAINT `data_umum_uk_unit_fk` 
FOREIGN KEY (`unit_kearsipan_id`) REFERENCES `unit_kearsipan` (`id`) 
ON DELETE SET NULL ON UPDATE CASCADE;

ALTER TABLE `data_umum_uk`
ADD CONSTRAINT `data_umum_uk_user_fk` 
FOREIGN KEY (`user_id_penanggung_jawab`) REFERENCES `users` (`id`) 
ON DELETE SET NULL ON UPDATE CASCADE;

-- 4. Optional: Jika ingin menambahkan kolom user_id ke unit_kearsipan (jika belum ada)
-- ALTER TABLE `unit_kearsipan` 
-- ADD COLUMN `user_id` INT NULL AFTER `opd_id`,
-- ADD INDEX `fk_unit_kearsipan_user` (`user_id`);

-- ALTER TABLE `unit_kearsipan`
-- ADD CONSTRAINT `unit_kearsipan_user_fk` 
-- FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) 
-- ON DELETE SET NULL ON UPDATE CASCADE;

-- 5. Update view (jika sudah dibuat sebelumnya) untuk include kolom baru
DROP VIEW IF EXISTS `v_data_umum_uk_lengkap`;

CREATE VIEW `v_data_umum_uk_lengkap` AS
SELECT 
    duk.id,
    duk.tahun_id,
    t.nama_tahun,
    duk.opd_id,
    o.nama_opd,
    o.singkatan as singkatan_opd,
    duk.unit_kearsipan_id,
    uk.nama_unit,
    uk.alamat as alamat_unit,
    duk.user_id_penanggung_jawab,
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
LEFT JOIN unit_kearsipan uk ON duk.unit_kearsipan_id = uk.id
LEFT JOIN users u ON duk.user_id_penanggung_jawab = u.id;

-- ========================================
-- AKHIR SCRIPT PERBAIKAN
-- ========================================
