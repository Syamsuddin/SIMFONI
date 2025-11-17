# Rancangan Model Data SIMFONI
Tanggal: 2025-11-17T04:17:03.003Z

Ringkasan
- Sumber: SCHEMA.sql (MySQL 8.x)
- Tujuan: Mendokumentasikan entitas, atribut kunci, dan relasi untuk arsitektur evaluasi kearsipan (UK/UP), menu & akses, organisasi, serta audit/logging.
- Prinsip: DB-driven (menu/akses), modular (workflow evaluasi), auditable (log & security).

Domain Utama
- Otentikasi & Peran: users, levels, login_attempts, login_logs, security_logs, activity_logs
- Organisasi & Unit: opd, unit_kearsipan, unit_pengolah, user_opd_assignments
- Evaluasi & Workflow: tahun, tahapan, jadwal_evaluasi, workflow_evaluasi, workflow_transitions, instrumen, pilihan_jawaban, jawaban_evaluasi, evaluation_files, evaluation_notes, rhas_status, schedule_access_log
- Navigasi & Akses: menus, access_rights
- Data Umum: data_umum_uk, data_umum_up
- Views: v_data_umum_uk_lengkap, v_user_context_resolution

Entitas dan Atribut Kunci
1) users
- PK: id
- Field: username (unique), password_hash, nama_lengkap, level_id (FK→levels), status, created_at, updated_at
- Indeks: username, level_id

2) levels
- PK: id
- Field: nama_level (unique) [admin, auditor, pj_uk, pj_up, dst]

3) login_attempts
- PK: id
- Field: username, ip_address, user_agent, attempt_time, success
- Indeks gabungan: (username, attempt_time), (ip_address, attempt_time)

4) login_logs
- PK: id
- Field: user_id (FK→users), username, login_time, logout_time, ip_address, user_agent, status, message
- Indeks: user_id

5) security_logs
- PK: id
- Field: user_id (nullable FK→users), event_type, event_details (JSON), ip_address, user_agent, created_at
- Indeks: (user_id, created_at), event_type, created_at

6) activity_logs
- PK: id
- Field: user_id (FK→users), username, menu_token (legacy), menu_label, module_path, ip_address, user_agent, access_time, session_id
- Indeks: user_id, access_time, menu_token

7) menus (struktur menu aplikasi, DB-driven)
- PK: id
- Field: label, url (dipakai routing modular), token (legacy), icon, parent_id (FK→menus), urutan, definisi
- Indeks: parent_id

8) access_rights (hak akses menu per level)
- PK: id
- Field: level_id (FK→levels), menu_id (FK→menus)
- Indeks: level_id, menu_id

9) opd (organisasi perangkat daerah)
- PK: id
- Field: nama_opd, singkatan, alamat, updated_at

10) unit_kearsipan (UK)
- PK: id
- Field: opd_id (FK→opd), nama_unit, penanggung_jawab, kontak, alamat, aktif, updated_at
- Indeks: opd_id

11) unit_pengolah (UP)
- PK: id
- Field: opd_id (FK→opd), nama_unit, penanggung_jawab, kontak, alamat, aktif, updated_at
- Indeks: opd_id

12) user_opd_assignments (penugasan user per OPD/UP/Tahun)
- PK: id
- Unique: (user_id, opd_id, tahun_id)
- Field: user_id (FK→users), opd_id (FK→opd), role_in_opd [auditor|penanggungjawab_uk|penanggungjawab_up], up_id (FK→unit_pengolah, opsional), tahun_id (FK→tahun), created_at, updated_at
- Indeks: user_id, opd_id, up_id, tahun_id, (user_id, tahun_id), (opd_id, role_in_opd, tahun_id)

13) tahun
- PK: id
- Unique: nama_tahun (varchar(4)), aktif (flag tahun berjalan)

14) tahapan (fase/step evaluasi)
- PK: id
- Field: nama_tahapan, kode_tahapan, deskripsi, urutan, is_active, workflow_type, access_roles, can_edit_answers, can_upload_files, can_add_notes, color_theme, icon, created_at, updated_at

15) jadwal_evaluasi (jadwal per tahun & tahapan)
- PK: id
- Field: tahun_id (FK→tahun), tahapan_id (FK→tahapan), tahapan (redundan), mulai, selesai, aktif
- Indeks: tahun_id, tahapan_id

16) workflow_evaluasi (instance workflow per unit & tahun)
- PK: id
- Unique: (tahun_id, unit_id, unit_type)
- Field: tahun_id (FK→tahun), unit_id, unit_type [unit_kearsipan|unit_pengolah], current_stage_id (FK→tahapan), status [active|completed|suspended], started_at, completed_at, created_at, updated_at
- Indeks: (tahun_id, unit_id), current_stage_id, status, (tahun_id, status)

17) workflow_transitions (riwayat transisi workflow)
- PK: id
- Field: workflow_id (FK→workflow_evaluasi), from_stage_id, to_stage_id, user_id (FK→users), notes, transition_type [forward|backward|reset], created_at
- Indeks: workflow_id, (from_stage_id, to_stage_id), user_id, created_at, (workflow_id, created_at)

18) instrumen (butir evaluasi)
- PK: id
- Field: tahun_id (FK→tahun), kode (e.g., UK01/UP01), aspek, sub_aspek, pernyataan, tipe [uk|up|auditor], urutan, aktif, definisi
- Indeks: tahun_id

19) pilihan_jawaban (opsi jawaban per instrumen)
- PK: id
- Field: instrumen_id (FK→instrumen), nilai (skor), label (a-e), deskripsi
- Indeks: instrumen_id

20) jawaban_evaluasi (jawaban & skor)
- PK: id
- Field: tahun_id (FK→tahun), user_id (FK→users), unit_kearsipan_id (FK→unit_kearsipan), unit_pengolah_id (FK→unit_pengolah), workflow_id (FK→workflow_evaluasi), stage_id (FK→tahapan), instrumen_id (FK→instrumen), berbagai skor/catatan, bukti_file (JSON), updated_at/created_at/by
- Indeks: user_id, instrumen_id, workflow_id, stage_id, (workflow_id, stage_id), (tahun_id, user_id), unit_kearsipan_id, unit_pengolah_id, last_updated_stage

21) evaluation_files (berkas pendukung)
- PK: id
- Field: workflow_id (FK→workflow_evaluasi), stage_id (FK→tahapan), instrumen_id (opsional), file_name, file_path, file_size, file_type, uploaded_by (FK→users), upload_notes, is_active, created_at
- Indeks: (workflow_id, stage_id), instrumen_id, uploaded_by, is_active, (workflow_id, is_active)

22) evaluation_notes (catatan evaluasi)
- PK: id
- Field: workflow_id (FK→workflow_evaluasi), stage_id (FK→tahapan), instrumen_id (opsional), note_type [general|instrumen|review|correction], notes, created_by (FK→users), is_private, created_at/updated_at
- Indeks: (workflow_id, stage_id), instrumen_id, note_type, created_by, (workflow_id, note_type)

23) data_umum_uk
- PK: id
- Field: tahun_id (FK→tahun), opd_id (FK→opd), unit_kearsipan_id (FK→unit_kearsipan), user_id_penanggung_jawab (FK legacy→users), nama_unit, alamat_unit, kontak, metrik (jumlah/volume/tahun), arsip_permanen/non_teks/kebijakan, updated_at
- Indeks: tahun_id, opd_id, unit_kearsipan_id, user_id_penanggung_jawab

24) data_umum_up
- PK: id
- Field: tahun_id (FK→tahun), opd_id (FK→opd), nama_unit, alamat_unit, nama_opd (redundan), metrik aktif, narahubung, kategori arsip (vital/terjaga/non_teks/naskah_khas), updated_at
- Indeks: tahun_id, opd_id

25) rhas_status (status RHAS sementara)
- PK: id
- Unique: (tahun_id, opd_id, user_id, tipe [uk|up])
- Field: tahun_id (FK→tahun), opd_id (FK→opd), user_id (FK→users), catatan_rhas, status [draft|submitted], tanggal_submit, created_at, updated_at
- Indeks: tahun_id, opd_id, user_id, status

26) schedule_access_log (log akses jadwal)
- PK: id
- Field: user_id (FK→users), tahun_id (FK→tahun), stage_id (FK→tahapan), access_type [view|edit|submit], ip_address, user_agent, created_at
- Indeks: (user_id, tahun_id), stage_id, access_type, created_at

Relasi Utama (FK)
- access_rights.level_id → levels.id; access_rights.menu_id → menus.id
- menus.parent_id → menus.id (hierarki)
- users.level_id → levels.id
- activity_logs.user_id → users.id
- login_logs.user_id → users.id; security_logs.user_id → users.id (nullable)
- unit_kearsipan.opd_id → opd.id; unit_pengolah.opd_id → opd.id
- user_opd_assignments.user_id → users.id; .opd_id → opd.id; .up_id → unit_pengolah.id; .tahun_id → tahun.id
- jadwal_evaluasi.tahun_id → tahun.id; .tahapan_id → tahapan.id
- workflow_evaluasi.tahun_id → tahun.id; .current_stage_id → tahapan.id
- workflow_transitions.workflow_id → workflow_evaluasi.id; .user_id → users.id
- instrumen.tahun_id → tahun.id; pilihan_jawaban.instrumen_id → instrumen.id
- jawaban_evaluasi: tahun_id → tahun.id; user_id → users.id; unit_kearsipan_id → unit_kearsipan.id; unit_pengolah_id → unit_pengolah.id; workflow_id → workflow_evaluasi.id; stage_id → tahapan.id; instrumen_id → instrumen.id
- evaluation_files.workflow_id → workflow_evaluasi.id; .instrumen_id → instrumen.id; .uploaded_by → users.id
- evaluation_notes.workflow_id → workflow_evaluasi.id; .instrumen_id → instrumen.id; .created_by → users.id
- data_umum_uk.tahun_id → tahun.id; .opd_id → opd.id; .unit_kearsipan_id → unit_kearsipan.id; .user_id_penanggung_jawab → users.id
- data_umum_up.tahun_id → tahun.id; .opd_id → opd.id
- rhas_status.tahun_id → tahun.id; .opd_id → opd.id; .user_id → users.id
- schedule_access_log.user_id → users.id; .tahun_id → tahun.id; .stage_id → tahapan.id

Alur Proses Evaluasi (Simplifikasi)
1) Setup: tahun aktif, tahapan, jadwal_evaluasi
2) Instansiasi workflow_evaluasi per unit (UK/UP) → transisi via workflow_transitions
3) Pengisian instrumen → jawaban_evaluasi (skor + bukti evaluation_files + catatan evaluation_notes)
4) Ringkasan & RHAS: rhas_status melacak status pengesahan sementara
5) Log akses dan keamanan: schedule_access_log, activity_logs, security_logs, login_logs

Navigasi & Akses
- Menu DB-driven: menus (hierarki parent_id), access_rights (level→menu)
- Aplikasi menggunakan routing modular (?route=...) berdasarkan kolom menus.url

Views
- v_data_umum_uk_lengkap: join data_umum_uk dengan referensi (tahun, opd, unit_kearsipan, users, assignments) + status assignment
- v_user_context_resolution: menentukan primary_role & konteks (UK/UP/Auditor) per user berdasarkan assignments pada tahun aktif

Kebijakan Indeks & Performa (Ringkas)
- Indeks komposit mendukung query utama: (workflow_id, stage_id), (tahun_id, status), (user_id, tahun_id), (opd_id, role_in_opd, tahun_id)
- JSON field pada jawaban_evaluasi.bukti_file dan security_logs.event_details untuk fleksibilitas metadata

Catatan Implementasi
- token pada menus dipertahankan untuk kompatibilitas data lama, namun routing menggunakan url (path modular)
- Pastikan konsistensi referensi tahun aktif saat menurunkan konteks user (lihat views)
- Gunakan transaksi dan FK untuk menjaga integritas selama proses evaluasi
