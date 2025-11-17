# Dokumentasi Views SIMFONI
Tanggal: 2025-11-17T04:18:37.428Z

Ringkasan
- Sumber: SCHEMA.sql (MySQL 8.x)
- Ruang lingkup: 2 view utama yang digunakan untuk pelaporan dan resolusi konteks aplikasi.
- Catatan: Kedua view bergantung pada tahun aktif (SELECT id FROM tahun WHERE aktif=1 LIMIT 1).

Daftar View
1) v_data_umum_uk_lengkap
- Tujuan: Menyajikan data umum Unit Kearsipan (UK) yang sudah diperkaya (enriched) dengan referensi tahun, OPD, unit_kearsipan, dan informasi penanggung jawab (legacy maupun assignment baru).
- Sumber data & join:
  - data_umum_uk duk (basis)
  - tahun t ON duk.tahun_id = t.id
  - opd o ON duk.opd_id = o.id
  - unit_kearsipan uk ON duk.unit_kearsipan_id = uk.id
  - users u_legacy ON duk.user_id_penanggung_jawab = u_legacy.id (referensi lama)
  - user_opd_assignments uoa ON uoa.opd_id = duk.opd_id AND uoa.role_in_opd = 'penanggungjawab_uk' AND uoa.tahun_id = (tahun aktif)
- Kolom penting:
  - Identitas: id, tahun_id, nama_tahun, opd_id, nama_opd, singkatan_opd
  - UK: unit_kearsipan_id, nama_unit, alamat_unit
  - Penanggung jawab: user_id_penanggung_jawab (legacy), nama_penanggung_jawab, username_penanggung_jawab, current_penanggung_jawab_id, current_nama_penanggung_jawab, current_username_penanggung_jawab
  - Metrik: jumlah_arsiparis, jumlah_pengelola_arsip, volume_arsip_inaktif, jumlah_arsip_inaktif_terdaftar, jumlah_pengguna_arsip, tahun_arsip_inaktif_tertua
  - Kontak & konten: nama_narahubung, nomor_hp, arsip_permanen, arsip_non_teks, kebijakan_pemda, updated_at
  - Derived: assignment_status ('ASSIGNED' | 'LEGACY_ASSIGNED' | 'NO_ASSIGNMENT')
- Ketergantungan & asumsi:
  - Mengambil assignment PJ_UK berdasarkan tahun aktif; bila tidak ada tahun aktif, kolom assignment bisa kosong.
  - Field alamat_unit pada view bersumber dari uk.alamat (jika tersedia di skema).
- Contoh penggunaan:
  - Ambil data UK tahun aktif per OPD:  
    SELECT * FROM v_data_umum_uk_lengkap WHERE tahun_id = (SELECT id FROM tahun WHERE aktif=1 LIMIT 1) AND opd_id = ?;
  - Cari UK tanpa assignment baru:  
    SELECT * FROM v_data_umum_uk_lengkap WHERE assignment_status = 'NO_ASSIGNMENT';
- Catatan performa:
  - Pastikan indeks: duk.tahun_id, duk.opd_id, uk.id, uoa(opd_id, role_in_opd, tahun_id).

2) v_user_context_resolution
- Tujuan: Menentukan konteks utama user (primary_role) dan keterkaitan unit/OPD sesuai assignment pada tahun aktif, untuk dipakai pada session context, pembatasan akses, dan filtering data.
- Logika utama primary_role (CASE):
  - ADMIN bila users.level_id = 1
  - AUDITOR bila ada assignment role_in_opd='auditor' di tahun aktif
  - PJ_UK bila ada assignment role_in_opd='penanggungjawab_uk' di tahun aktif
  - PJ_UP bila ada assignment role_in_opd='penanggungjawab_up' di tahun aktif
  - UNDEFINED bila tidak memenuhi semua kondisi di atas
- Sumber data & join:
  - users u (basis)
  - Subquery uk_assign: mapping user_id → unit_kearsipan_id via assignment PJ_UK pada tahun aktif
  - Subquery up_assign: mapping user_id → unit_pengolah_id via assignment PJ_UP pada tahun aktif
  - Subquery auditor_assign: daftar OPD auditor (GROUP_CONCAT) pada tahun aktif
  - unit_kearsipan, unit_pengolah, opd untuk melengkapi nama unit/OPD
- Kolom penting:
  - Identitas: user_id, username, nama_lengkap, level_id, status
  - Peran: primary_role
  - Konteks UK: unit_kearsipan_id, nama_unit_kearsipan, uk_opd_id, uk_nama_opd
  - Konteks UP: unit_pengolah_id, nama_unit_pengolah, up_opd_id, up_nama_opd
  - Konteks auditor: auditor_opd_ids (comma-separated), auditor_opd_names (comma-separated)
- Ketergantungan & asumsi:
  - Bergantung tahun aktif; tanpa tahun aktif, kolom konteks kemungkinan NULL dan primary_role bergantung level_id saja.
  - Gunakan GROUP_CONCAT untuk auditor; atur group_concat_max_len jika perlu.
- Contoh penggunaan:
  - Resolusi konteks satu user:  
    SELECT * FROM v_user_context_resolution WHERE username = ?;
  - Ambil semua auditor beserta cakupan OPD:  
    SELECT user_id, username, auditor_opd_ids, auditor_opd_names FROM v_user_context_resolution WHERE primary_role = 'AUDITOR';
- Catatan performa:
  - Indeks yang relevan: user_opd_assignments(user_id, role_in_opd, tahun_id), opd.id, unit_kearsipan.id, unit_pengolah.id.

Catatan Implementasi
- Views perlu direcreate (DROP/CREATE) bila ada perubahan struktur tabel dasar (kolom/tipe/nama tabel).
- Karena bergantung tahun aktif, pastikan field tahun.aktif dikelola konsisten (hanya satu baris aktif).
- Query pada view tidak menggantikan kontrol akses; tetap validasi role dan akses di layer aplikasi.

Tips Konsumsi di PHP (PDO)
- Menggunakan helper q():
  - $rows = q("SELECT * FROM v_user_context_resolution WHERE username = :u", [":u" => $username]);
- Batasi kolom saat tidak butuh semuanya untuk efisiensi transfer.
