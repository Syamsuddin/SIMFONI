-- 0005_integrity_keys
-- CODE_REVIEW.md section 5: add natural UNIQUE keys that prevent duplicate rows,
-- and drop indexes that SCHEMA.sql proves are redundant (left-prefixes of an
-- existing composite, or a literal duplicate).
--
-- !! IMPORTANT !! Adding a UNIQUE key will FAIL if the LEGACY data already
-- contains duplicates for that key. This is INTENTIONAL: the failure surfaces
-- dirty data that must be cleaned first. On a FRESH database these keys are safe.
--
-- ORDERING: this migration must run AFTER 0002_referential_integrity. Dropping
-- jawaban_evaluasi.idx_workflow is only safe because FK fk_jawaban_workflow
-- (workflow_id) provides the required covering left-prefix index. The numeric
-- filename order (0002 < 0005) already guarantees this sequence.
--
-- Verified against SCHEMA.sql before each statement:
--   * access_rights      : (level_id, menu_id) currently NOT unique  -> add UNIQUE
--   * jawaban_evaluasi    : (workflow_id, instrumen_id) NOT unique     -> add UNIQUE
--                           idx_workflow is a left-prefix of idx_workflow_stage -> drop
--   * tahun               : nama_tahun has TWO identical UNIQUE keys
--                           (`nama_tahun` and `unique_nama_tahun`)     -> drop the dup
--   * workflow_evaluasi   : idx_tahun_unit (tahun_id, unit_id) is a left-prefix of
--                           unique_workflow (tahun_id, unit_id, unit_type) -> drop
--   * data_umum_up        : natural key (tahun_id, opd_id)            -> add UNIQUE
--   * data_umum_uk        : SKIPPED (see comment) — ambiguous natural key.
--
-- data_umum_uk NOTE: the only candidate unit discriminator (unit_kearsipan_id) is
-- NULLABLE. In MySQL a UNIQUE key treats multiple NULLs as distinct, so a key on
-- (tahun_id, opd_id, unit_kearsipan_id) would NOT prevent duplicate rows whose
-- unit_kearsipan_id is NULL, and a key on (tahun_id, opd_id) alone could be wrong
-- if one OPD legitimately has several UK rows. The intended cardinality is not
-- decidable from the schema, so NO unique key is added for data_umum_uk here;
-- this is deferred until the business rule is confirmed (do not guess).

-- @UP

-- One access-right row per (level, menu).
ALTER TABLE `access_rights`
  ADD UNIQUE KEY `uq_access_rights_level_menu` (`level_id`, `menu_id`);

-- One answer row per (workflow, instrumen); also drop the redundant idx_workflow
-- (left-prefix of idx_workflow_stage). workflow_id stays indexed via the new
-- composite UNIQUE's left-prefix, which also supports fk_jawaban_workflow.
ALTER TABLE `jawaban_evaluasi`
  ADD UNIQUE KEY `uq_jawaban_workflow_instrumen` (`workflow_id`, `instrumen_id`),
  DROP INDEX `idx_workflow`;

-- Remove the duplicate UNIQUE on tahun.nama_tahun (keep `nama_tahun`, drop the clone).
ALTER TABLE `tahun`
  DROP INDEX `unique_nama_tahun`;

-- Drop idx_tahun_unit: it is a left-prefix of unique_workflow (tahun_id,unit_id,unit_type).
ALTER TABLE `workflow_evaluasi`
  DROP INDEX `idx_tahun_unit`;

-- One data_umum_up row per (tahun, opd) — both columns are NOT NULL.
ALTER TABLE `data_umum_up`
  ADD UNIQUE KEY `uq_data_umum_up_tahun_opd` (`tahun_id`, `opd_id`);

-- @DOWN

ALTER TABLE `data_umum_up`
  DROP INDEX `uq_data_umum_up_tahun_opd`;

ALTER TABLE `workflow_evaluasi`
  ADD INDEX `idx_tahun_unit` (`tahun_id`, `unit_id`);

ALTER TABLE `tahun`
  ADD UNIQUE KEY `unique_nama_tahun` (`nama_tahun`);

ALTER TABLE `jawaban_evaluasi`
  ADD INDEX `idx_workflow` (`workflow_id`),
  DROP INDEX `uq_jawaban_workflow_instrumen`;

ALTER TABLE `access_rights`
  DROP INDEX `uq_access_rights_level_menu`;
