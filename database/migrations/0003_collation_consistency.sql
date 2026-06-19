-- 0003_collation_consistency
-- CODE_REVIEW.md section 5 (HIGH): a collation mismatch throws
-- "Illegal mix of collations" on JOINs. Most tables use utf8mb4_0900_ai_ci, but
-- `announcements` and `rhas_status` were created with utf8mb4_unicode_ci
-- (verified in SCHEMA.sql). Convert both to the project standard
-- utf8mb4 / utf8mb4_0900_ai_ci so char/text columns join cleanly.
--
-- NOTE: rhas_status gains INT foreign keys in 0002; this conversion only affects
-- its char/text columns and does not interfere with those FKs.

-- @UP

ALTER TABLE `announcements`
  CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;

ALTER TABLE `rhas_status`
  CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;

-- @DOWN

ALTER TABLE `rhas_status`
  CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

ALTER TABLE `announcements`
  CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
