-- 0002_referential_integrity
-- Menambahkan FOREIGN KEY pada tabel inti workflow/evaluasi yang di SCHEMA.sql
-- TIDAK punya FK sama sekali (CODE_REVIEW.md §5 — H10). Semua kolom anak & kolom
-- parent yang dirujuk bertipe signed INT (diverifikasi terhadap SCHEMA.sql), jadi
-- tipe kompatibel. MySQL otomatis membuat index pendukung saat FK dibuat.
--
-- CATATAN: pada DB LEGACY yang sudah berisi baris yatim (orphan), ALTER ini akan
-- GAGAL secara sengaja — itu menyingkap data yang perlu dibersihkan lebih dulu.
-- Pada DB baru (setelah 0001 baseline, masih kosong) operasi ini aman.

-- @UP
ALTER TABLE `evaluation_files`
  ADD CONSTRAINT `fk_evaluation_files_workflow`  FOREIGN KEY (`workflow_id`)  REFERENCES `workflow_evaluasi` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_evaluation_files_stage`     FOREIGN KEY (`stage_id`)     REFERENCES `tahapan` (`id`),
  ADD CONSTRAINT `fk_evaluation_files_instrumen` FOREIGN KEY (`instrumen_id`) REFERENCES `instrumen` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_evaluation_files_user`      FOREIGN KEY (`uploaded_by`)  REFERENCES `users` (`id`);

ALTER TABLE `evaluation_notes`
  ADD CONSTRAINT `fk_evaluation_notes_workflow`  FOREIGN KEY (`workflow_id`)  REFERENCES `workflow_evaluasi` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_evaluation_notes_stage`     FOREIGN KEY (`stage_id`)     REFERENCES `tahapan` (`id`),
  ADD CONSTRAINT `fk_evaluation_notes_instrumen` FOREIGN KEY (`instrumen_id`) REFERENCES `instrumen` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_evaluation_notes_user`      FOREIGN KEY (`created_by`)   REFERENCES `users` (`id`);

-- unit_id polimorfik (unit_type = uk/up) → tidak bisa satu FK; sudah terindeks via
-- kunci komposit pada SCHEMA.sql, jadi cukup FK untuk tahun_id & current_stage_id.
ALTER TABLE `workflow_evaluasi`
  ADD CONSTRAINT `fk_workflow_evaluasi_tahun` FOREIGN KEY (`tahun_id`)         REFERENCES `tahun` (`id`),
  ADD CONSTRAINT `fk_workflow_evaluasi_stage` FOREIGN KEY (`current_stage_id`) REFERENCES `tahapan` (`id`);

ALTER TABLE `workflow_transitions`
  ADD CONSTRAINT `fk_workflow_transitions_workflow` FOREIGN KEY (`workflow_id`)   REFERENCES `workflow_evaluasi` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_workflow_transitions_from`     FOREIGN KEY (`from_stage_id`) REFERENCES `tahapan` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_workflow_transitions_to`       FOREIGN KEY (`to_stage_id`)   REFERENCES `tahapan` (`id`),
  ADD CONSTRAINT `fk_workflow_transitions_user`     FOREIGN KEY (`user_id`)       REFERENCES `users` (`id`);

ALTER TABLE `rhas_status`
  ADD CONSTRAINT `fk_rhas_status_tahun` FOREIGN KEY (`tahun_id`) REFERENCES `tahun` (`id`),
  ADD CONSTRAINT `fk_rhas_status_opd`   FOREIGN KEY (`opd_id`)   REFERENCES `opd` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_rhas_status_user`  FOREIGN KEY (`user_id`)  REFERENCES `users` (`id`);

ALTER TABLE `schedule_access_log`
  ADD CONSTRAINT `fk_schedule_access_log_user`  FOREIGN KEY (`user_id`)  REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_schedule_access_log_tahun` FOREIGN KEY (`tahun_id`) REFERENCES `tahun` (`id`),
  ADD CONSTRAINT `fk_schedule_access_log_stage` FOREIGN KEY (`stage_id`) REFERENCES `tahapan` (`id`);

-- @DOWN
ALTER TABLE `schedule_access_log`
  DROP FOREIGN KEY `fk_schedule_access_log_user`,
  DROP FOREIGN KEY `fk_schedule_access_log_tahun`,
  DROP FOREIGN KEY `fk_schedule_access_log_stage`;

ALTER TABLE `rhas_status`
  DROP FOREIGN KEY `fk_rhas_status_tahun`,
  DROP FOREIGN KEY `fk_rhas_status_opd`,
  DROP FOREIGN KEY `fk_rhas_status_user`;

ALTER TABLE `workflow_transitions`
  DROP FOREIGN KEY `fk_workflow_transitions_workflow`,
  DROP FOREIGN KEY `fk_workflow_transitions_from`,
  DROP FOREIGN KEY `fk_workflow_transitions_to`,
  DROP FOREIGN KEY `fk_workflow_transitions_user`;

ALTER TABLE `workflow_evaluasi`
  DROP FOREIGN KEY `fk_workflow_evaluasi_tahun`,
  DROP FOREIGN KEY `fk_workflow_evaluasi_stage`;

ALTER TABLE `evaluation_notes`
  DROP FOREIGN KEY `fk_evaluation_notes_workflow`,
  DROP FOREIGN KEY `fk_evaluation_notes_stage`,
  DROP FOREIGN KEY `fk_evaluation_notes_instrumen`,
  DROP FOREIGN KEY `fk_evaluation_notes_user`;

ALTER TABLE `evaluation_files`
  DROP FOREIGN KEY `fk_evaluation_files_workflow`,
  DROP FOREIGN KEY `fk_evaluation_files_stage`,
  DROP FOREIGN KEY `fk_evaluation_files_instrumen`,
  DROP FOREIGN KEY `fk_evaluation_files_user`;
