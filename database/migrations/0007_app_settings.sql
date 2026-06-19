-- 0007_app_settings
-- Modul PENGATURAN: pengaturan aplikasi disimpan di basis data, BUKAN ditulis
-- ke berkas PHP (aplikasi lama menulis ke lib/config.php — lubang keamanan H9).
-- Tabel key-value sederhana: satu baris per pengaturan. Idempotent.

-- @UP

CREATE TABLE IF NOT EXISTS `app_settings` (
  `setting_key`   VARCHAR(100) NOT NULL PRIMARY KEY,
  `setting_value` TEXT NULL,
  `updated_at`    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- @DOWN

DROP TABLE IF EXISTS `app_settings`;
