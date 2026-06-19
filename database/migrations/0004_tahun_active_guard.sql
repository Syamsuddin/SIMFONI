-- 0004_tahun_active_guard
-- CODE_REVIEW.md section 5 (HIGH): tahun.aktif is neither indexed nor constrained
-- to a single row. Both critical views resolve the active year via
-- (SELECT id FROM tahun WHERE aktif=1 LIMIT 1); two rows with aktif=1 would
-- silently corrupt role/context resolution.
--
-- Fix:
--   1. Index `aktif` so the active-year lookup is fast.
--   2. Add a STORED generated column `aktif_unik` = IF(aktif=1,1,NULL). A UNIQUE
--      key over it allows unlimited NULLs (inactive years) but only ONE row with
--      value 1 -> at most one active year, enforced by the engine.
--
-- WARNING: on legacy data that already has >1 row with aktif=1, the UNIQUE key
-- creation will FAIL. That is intentional: clean the data down to one active year
-- first. On a fresh DB it is safe.

-- @UP

ALTER TABLE `tahun`
  ADD INDEX `idx_tahun_aktif` (`aktif`),
  ADD COLUMN `aktif_unik` TINYINT
    GENERATED ALWAYS AS (IF(`aktif` = 1, 1, NULL)) STORED,
  ADD UNIQUE KEY `uq_tahun_aktif_unik` (`aktif_unik`);

-- @DOWN

ALTER TABLE `tahun`
  DROP KEY `uq_tahun_aktif_unik`,
  DROP COLUMN `aktif_unik`,
  DROP INDEX `idx_tahun_aktif`;
