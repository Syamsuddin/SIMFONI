# SIMFONI Routing (Modular) – Updated 2025-11-17T04:20:40.636Z

Overview
- Routing PHP native modular berbasis path menggunakan parameter: route | r | path (contoh: index.php?route=UK/dataUmum)
- Token/enkkripsi tidak dipakai lagi untuk navigasi; data menu tetap DB-driven via tabel menus + access_rights.
- Keamanan: sanitasi path, pencegahan traversal, dan pembatasan direktori ./page/ pada resolver.

Format Route
- index.php?route={folder/file} → dipetakan ke ./page/{folder/file}.php atau ./page/{folder/file}/index.php
- Default tanpa parameter: beranda → ./page/beranda.php

Pemetaan Route (berdasarkan MENU.md)
- Beranda
  - beranda (All authenticated users)

- Admin (ADMIN only)
  - master/pengaturan
  - master/masterTahun
  - master/masterOPD
  - master/masterOrganisasi
  - master/masterUser
  - master/masterAuditor
  - master/masterUK
  - master/masterUP
  - master/masterJadwal
  - master/log

- UK (ADMIN, AUDITOR, PJ_UK)
  - UK/dataUmum
  - UK/evaluasiMandiri
  - UK/RHAS
  - UK/evaluasiFinal (ADMIN, AUDITOR)
  - UK/LAKI (ADMIN, AUDITOR)

- UP (ADMIN, AUDITOR, PJ_UP)
  - UP/dataUmum
  - UP/evaluasiMandiri
  - UP/RHAS
  - UP/evaluasiFinal (ADMIN, AUDITOR)
  - UP/LAKI (ADMIN, AUDITOR)

- Auditor (ADMIN, AUDITOR)
  - auditor/dataUmum
  - auditor/evaluasiMandiri
  - auditor/RHAS
  - auditor/evaluasiFinal
  - auditor/LAKI
  - auditor/rangkuman

- Laporan (All authenticated users)
  - laporan/RHAS
  - laporan/LAKI
  - laporan/rangkuman
  - laporan/BABII
  - laporan/rekapitulasi

- Bantuan (All users, termasuk publik)
  - bantuan/manualBook
  - bantuan/peraturan

- User
  - auth/login (Public)
  - auth/logout (Authenticated)
  - auth/profile (Authenticated)
  - auth/change_password (Authenticated)

Contoh Penggunaan
- index.php?route=beranda
- index.php?route=master/masterTahun
- index.php?route=UK/evaluasiMandiri
- index.php?route=auth/login

Catatan Akses & Keamanan
- Hak akses ditentukan oleh access_rights (level → menu), renderMenu menggunakan kolom menus.url untuk membentuk ?route=....
- Resolver memastikan file berada di dalam ./page/ sebelum di-include; selain itu ditolak (404).
