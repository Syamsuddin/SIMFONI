-- @UP
-- Reference data seed (idempotent). Safe to run repeatedly.

-- The 5 RBAC levels, matching ROLES.md exactly.
-- levels(id INT PK, nama_level VARCHAR(20) UNIQUE).
-- ON DUPLICATE KEY UPDATE keeps nama_level in sync if the id row already exists.
INSERT INTO `levels` (`id`, `nama_level`) VALUES
  (1, 'admin'),
  (2, 'auditor'),
  (3, 'penanggungjawab_uk'),
  (4, 'penanggungjawab_up'),
  (5, 'Publik')
ON DUPLICATE KEY UPDATE `nama_level` = VALUES(`nama_level`);

-- Ensure exactly ONE active planning year exists.
-- Only inserts '2025' (aktif=1) when no active row is present, so re-running
-- never creates duplicates and never overrides an operator-chosen active year.
-- tahun(id INT PK, nama_tahun VARCHAR(4) UNIQUE, aktif TINYINT(1)).
INSERT INTO `tahun` (`nama_tahun`, `aktif`)
SELECT '2025', 1
WHERE NOT EXISTS (SELECT 1 FROM `tahun` WHERE `aktif` = 1);

-- @DOWN
-- Reference data is foundational; intentionally not reversed.
