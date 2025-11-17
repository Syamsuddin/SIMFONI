# SIMFONI Project Tree (Required Folders & Files)
Tanggal: 2025-11-17T04:29:20.510Z

Catatan
- Ini adalah daftar struktur yang diperlukan untuk aplikasi web PHP native modular + MySQL + Bootstrap.
- Beberapa file sudah ada; sisanya adalah blueprint yang harus tersedia untuk modul lengkap.

Root
- index.php
- SCHEMA.sql
- SEED.sql
- MENU.md
- ROUTE.md
- MODEL.md
- VIEW.md
- SRS.md (opsional dokumentasi)
- UCD.md (opsional dokumentasi)
- simfoni.code-workspace (opsional)

lib/ (core backend & helpers)
- lib.php
- config.php
- role_auth.php
- system_context.php
- switch_context.php
- tahapan_helper.php
- schedule_helper.php
- user_access_helper.php
- user_access_helper_new_assignment.php (opsional)
- user_photo_helper.php
- menu_renderer.php (opsional, jika dipisah)
- messaging_api.php (AJAX endpoint pesan/notifikasi)

inc/ (assets)
- css/
  - simfoni.css
  - bstreeview.css
  - pdf-style.css
- js/
  - beranda_chart.js (grafik beranda)
  - main.js (opsional)

img/
- header.jpg
- logo.png (opsional)
- favicon.ico (opsional)

uploads/
- profile_photos/
- evaluasi/
  - {tahun}/
    - {OPD}/
      - file.pdf

logs/
- app.log (opsional)
- access.log (opsional)

page/ (routing modular ?route=...)
- header.php
- footer.php
- beranda.php
- auth/
  - login.php
  - logout.php
  - profile.php
  - change_password.php
- bantuan/
  - manualBook.php
  - peraturan.php
- master/ (ADMIN)
  - pengaturan.php
  - masterTahun.php
  - masterOPD.php
  - masterOrganisasi.php
  - masterUser.php
  - masterAuditor.php
  - masterUK.php
  - masterUP.php
  - masterJadwal.php
  - log.php
- UK/
  - dataUmum.php
  - evaluasiMandiri.php
  - RHAS.php
  - evaluasiFinal.php (ADMIN,AUDITOR)
  - LAKI.php (ADMIN,AUDITOR)
- UP/
  - dataUmum.php
  - evaluasiMandiri.php
  - RHAS.php
  - evaluasiFinal.php (ADMIN,AUDITOR)
  - LAKI.php (ADMIN,AUDITOR)
- auditor/
  - dataUmum.php
  - evaluasiMandiri.php
  - RHAS.php
  - evaluasiFinal.php
  - LAKI.php
  - rangkuman.php
- laporan/
  - RHAS.php
  - LAKI.php
  - rangkuman.php
  - BABII.php
  - rekapitulasi.php
- form/ (opsional: form terpisah yang digunakan modul)
  - fDataUmumUK.php
  - fDataUmumUP.php
  - fASKIUK.php
  - fASKIUP.php
  - fRHASUK.php
  - fRHASUP.php

Database (opsional tambahan)
- db/
  - migrations/ (opsional)
  - dbfull.sql (arsip dump lengkap)

Keamanan & Akses
- Routing: index.php (resolve ?route=folder/file → ./page/..)
- Menu: DB-driven dari tabel menus + access_rights (lib/renderMenu)
- Auth: role_auth.php + sessions; akses modul sesuai level/assignments

Kebutuhan Tabel (ringkas)
- users, levels, menus, access_rights, tahun, tahapan, jadwal_evaluasi,
  instrumen, pilihan_jawaban, jawaban_evaluasi, workflow_evaluasi, workflow_transitions,
  data_umum_uk, data_umum_up, unit_kearsipan, unit_pengolah, opd,
  login_attempts, login_logs, security_logs, activity_logs,
  evaluation_files, evaluation_notes, rhas_status,
  messages, notifications, schedule_access_log,
  (views) v_data_umum_uk_lengkap, v_user_context_resolution
