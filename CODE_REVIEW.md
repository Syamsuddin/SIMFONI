# SIMFONI — Full Code Review & Rekomendasi Perbaikan

> **Sistem Informasi Monitoring dan Evaluasi Kearsipan**
> Review oleh: analisis kode menyeluruh (security + arsitektur + kualitas)
> Tanggal: 2026-06-19
> Cakupan: seluruh aplikasi pada `HEAD` (104 file PHP, ±46.560 baris) + skema DB (`SCHEMA.sql`)

---

## 0. Catatan Penting tentang State Repository

Saat review dimulai, **working directory di disk hanya berisi 16 file PHP**, padahal commit `HEAD` (`6b6ab88`) berisi **104 file PHP**. Selisih 88 file (folder `page/UK`, `page/UP`, `page/auditor`, `page/master`, `page/auth`, `page/form`, dll.) **terhapus dari disk tetapi belum di-commit**.

Review ini dilakukan terhadap **aplikasi lengkap di `HEAD`** (di-checkout ke worktree sementara), karena itulah aplikasi SIMFONI yang sebenarnya. **Keputusan yang harus Anda ambil:** apakah penghapusan massal itu disengaja (restrukturisasi) atau tidak. Jika tidak, `git checkout -- .` untuk memulihkan. Jika ya, commit penghapusannya. **Jangan biarkan working tree dalam keadaan ambigu seperti ini.**

---

## 1. Ringkasan Eksekutif

SIMFONI adalah aplikasi PHP prosedural (tanpa framework) dengan front-controller (`index.php`) yang me-`route` ke file di `./page/`, autentikasi berbasis peran (ADMIN / AUDITOR / PJ_UK / PJ_UP + publik), dan PDO MySQL. Fondasinya **mengandung pola yang baik** — PDO dengan *prepared statement* (`EMULATE_PREPARES=false`), `password_hash`/`password_verify`, lockout login, logging keamanan, dan templating server-side yang umumnya sudah di-`htmlspecialchars`.

Namun, **postur keamanan aplikasi ini saat ini KRITIS dan tidak layak produksi.** Akar masalahnya satu dan sistemik:

> **`index.php` tidak menerapkan autentikasi/otorisasi terpusat.** Ia hanya *mencatat* aktivitas, lalu meng-`include` file halaman. Akibatnya, **setiap halaman wajib menjaga dirinya sendiri** — dan penegakannya sangat tidak konsisten. Lebih buruk lagi, untuk request AJAX (`?action=` atau `X-Requested-With`), `index.php` bahkan **melewati `header.php`** (tempat objek `$auth` dibuat), sehingga banyak endpoint berjalan **tanpa konteks auth sama sekali**.

Dampaknya berderet menjadi beberapa kerentanan **Critical** yang bisa dieksploitasi oleh penyerang **tanpa login**:

| # | Temuan Critical | Dampak |
|---|---|---|
| C1 | **RCE via upload foto profil** | Eksekusi kode jarak jauh oleh user terautentikasi (semua peran) |
| C2 | **Account takeover tanpa login** (`masterUser.php`) | Reset password admin → ambil alih sistem |
| C3 | **CRUD master data tanpa auth** (OPD, tahun, jadwal, instrumen) | Perusakan/penghapusan data referensi inti |
| C4 | **Endpoint form & laporan tanpa auth + IDOR** | Baca/timpa data setiap OPD tanpa login |
| C5 | **Stored XSS via pesan & instrumen** | Pencurian sesi admin, worm antar-user |
| C6 | **Mutasi dijalankan sebelum cek auth** (`auditor/evaluasiMandiri.php`) | Tulis data tanpa autentikasi |

Ditambah masalah **High** yang meluas: tidak ada proteksi CSRF di seluruh aplikasi, *session fixation* (regenerasi ID sesi dimatikan), IDOR/cross-tenant di banyak endpoint, password "remember me" disimpan dapat-dibalik di cookie, dan ±21% basis kode adalah file mati/duplikat yang **masih bisa diakses lewat router**.

**Vonis:** perlu perbaikan keamanan menyeluruh sebelum dipakai di lingkungan apa pun yang dapat diakses jaringan. Roadmap prioritas ada di [Bagian 6](#6-rekomendasi-akhir-prioritas).

---

## 2. Arsitektur Aplikasi (ringkas)

```
index.php  ──►  resolveRoute(?route=...)  ──►  include page/<x>.php
   │                                              │
   │ (non-AJAX) include header.php → buat $auth    │ tiap halaman
   │ (AJAX)     LEWATI header.php → $auth undefined │ menjaga diri (atau tidak)
   ▼
 lib/lib.php ──► lib/config.php (PDO $db/$conn)
 lib/role_auth.php  → class RoleBasedAuth (login, requireRole, getDataFilter, ...)
 lib/system_context.php → tahun aktif & tahapan
```

- **Routing ganda yang membingungkan:** ada sistem `?route=/r=/path=` (modern, di `index.php`) **dan** sistem token menu lama (`?page=<token>` → `show()` → query `menus.url`). Keduanya hidup berdampingan.
- **Model peran:** `level_id` 1=ADMIN, 2=AUDITOR, 3=PJ_UK, 4=PJ_UP, 5=Publik. Pemetaan ini tersebar sebagai *magic number* di banyak file, bukan konstanta.
- **Sisi positif arsitektur:** `resolveRoute()` punya proteksi *path traversal* yang layak (hapus `..`, whitelist karakter, cek `realpath` agar tetap di dalam `page/`).

---

## 3. Temuan Keamanan

Setiap temuan disertai bukti `file:baris`. Severity: **Critical** (eksploitasi langsung, dampak besar) → **High** → **Medium** → **Low**.

### 3.1 CRITICAL

#### C1 — RCE via upload foto profil
**File:** [page/auth/profile.php:162-214](page/auth/profile.php#L162-L214), [resizeProfileImage:36-50](page/auth/profile.php#L36-L50) · tujuan upload: `uploads/profile_photos/` (web-served, **tanpa `.htaccess`**)

Validasi tipe hanya memakai MIME dari klien (`$_FILES['type']`), dan **ekstensi file diambil dari nama file klien**:
```php
168  $file_type = $file_info['type'];                              // MIME dari browser → bisa dipalsukan
173  if (!in_array($file_type, $allowed_types)) { ... }            // cek lemah
179  $file_extension = pathinfo($file_info['name'], PATHINFO_EXTENSION); // 'php' dari evil.php
180  $new_filename = 'profile_'.$user_id.'_'.time().'.'.$file_extension; // → ...time().php
```
Lebih fatal, untuk gambar ≤300×300 piksel, `resizeProfileImage()` **menyalin byte mentah** tanpa re-encode:
```php
48   if ($width <= $max_width && $height <= $max_height) {
49       return copy($source_path, $destination_path);  // copy verbatim ke *.php → RCE
```
**Eksploitasi:** upload polyglot GIF/JPEG ≤300px berisi `<?php system($_GET['c']); ?>`, `Content-Type: image/jpeg`, nama `shell.php`. `getimagesize` lolos, MIME lolos, file disalin apa adanya ke `uploads/profile_photos/profile_<id>_<time>.php`, lalu diakses di `/simfoni/uploads/profile_photos/...php?c=id`. **Tidak ada `.htaccess` di mana pun** → direktori upload dapat mengeksekusi PHP.

**Perbaikan:** tentukan ekstensi dari hasil deteksi server (`exif_imagetype()`/`getimagesize()[2]`), whitelist ke `jpg/png/gif`; **selalu** re-encode lewat GD (buang jalur `copy()`); nama file acak (`bin2hex(random_bytes(16))`); tambahkan `uploads/.htaccess` (`php_admin_flag engine off` + `<FilesMatch \.ph(p|tml)$> Require all denied`) atau pindahkan upload ke luar docroot.

#### C2 — Account takeover tanpa autentikasi (`masterUser.php`)
**File:** [page/master/masterUser.php:17-23](page/master/masterUser.php#L17-L23), [reset_password:111-121](page/master/masterUser.php#L111-L121), [save:51-82](page/master/masterUser.php#L51-L82), [delete:84-109](page/master/masterUser.php#L84-L109)

Halaman manajemen user **tidak meng-include `role_auth.php`** dan **tidak melakukan cek auth apa pun** — hanya cek koneksi DB. Handler POST berjalan untuk siapa saja:
```php
17  require_once __DIR__.'/../../lib/config.php';   // satu-satunya include — tanpa auth
21  if (!$conn || $db_error) { die(...); }           // satu-satunya "gerbang"
...
116 $password_hash = password_hash('rahasia123', PASSWORD_DEFAULT);
117 $stmt = $conn->prepare("UPDATE users SET password_hash=? WHERE id=?");
118 $stmt->execute([$password_hash, $id]);           // reset password user mana pun
```
**Eksploitasi:** `POST ?route=master/masterUser` dengan `action=reset_password&id=1` → password user (termasuk ADMIN) direset ke `rahasia123` → login → kuasai sistem. Atau `action=save` dengan `level_id=1` → buat ADMIN baru. **Kompromi total tanpa SQLi, tanpa login.**

**Perbaikan:** di awal file, `$auth = new RoleBasedAuth($db); $auth->requireRole('ADMIN');`. Hapus password default; gunakan password acak sekali-pakai + paksa ganti saat login pertama; **jangan pernah** menampilkan kredensial di UI.

#### C3 — CRUD master data inti tanpa autentikasi
Semua endpoint berikut melakukan INSERT/UPDATE/DELETE **tanpa cek auth** (hanya `require config.php` atau membuat `$auth` tapi tak pernah memanggilnya):

| Endpoint | Aksi tanpa auth | Bukti |
|---|---|---|
| [masterOPD.php](page/master/masterOPD.php#L29) | C/U/D `opd` | `:17` hanya config; CRUD `:29+` |
| [masterTahun.php](page/master/masterTahun.php#L40) | C/U/D `tahun`, **toggle tahun aktif sistem** | `$auth` dibuat `:29` tapi tak pernah dicek; `UPDATE tahun SET aktif=0` `:94` |
| [masterJadwal.php](page/master/masterJadwal.php#L22) | C/U/D `jadwal_evaluasi` | `:16` hanya config |
| [ajax-jadwal.php](page/master/ajax-jadwal.php#L16) | U/D `jadwal_evaluasi` | `:30 UPDATE`, `:41 DELETE` |
| [ajax_instrumenUK.php](page/ajax_instrumenUK.php#L19) | C/U/D `instrumen`+`pilihan_jawaban` | `:96 INSERT`, `:143 UPDATE`, `:180 DELETE` |
| [ajax_instrumenUP.php](page/ajax_instrumenUP.php#L19) | idem (tipe=up) | identik dengan UK |

**Dampak:** penyerang anonim dapat menghapus tahun evaluasi (kehilangan data berantai), mengubah jadwal tahapan yang mengatur fase mana yang terbuka, dan menulis ulang seluruh instrumen penilaian. **Perbaikan:** `requireRole('ADMIN')` sebelum setiap handler.

#### C4 — Endpoint form & laporan tanpa auth + IDOR
- [page/UP/RHAS.php:16-21](page/UP/RHAS.php#L16-L21) & [page/laporan/RHAS.php](page/laporan/RHAS.php#L16) — tanpa gerbang auth; laporan RHAS lintas-OPD dapat dibaca anonim (`$_GET['opd_id']` bebas).
- [page/auditor/forms/data_umum_uk.php](page/auditor/forms/data_umum_uk.php#L25) & `data_umum_up.php` — tanpa auth, terima `kode_opd` dari GET/POST → enumerasi data setiap OPD.
- [page/form/fDataUmumUK.php:112-195](page/form/fDataUmumUK.php#L112-L195), `fDataUmumUP.php`, [fASKIUK.php:242-306](page/form/fASKIUK.php#L242-L306) — `require config.php` langsung (bukan `header.php`), expose aksi `load`/`save` berkunci `id` numerik → **baca & timpa data/jawaban unit mana pun tanpa login**; `fASKIUK` bahkan hardcode `$user_id = 19` (komentar "untuk testing"). SQLi termitigasi (parametrized), tapi kontrol akses bobol total.

**Perbaikan:** rutekan lewat `header.php` atau include `role_auth.php` + `requireAuth()`; validasi `id/opd/unit` terhadap scope user pada **load dan save**; hapus `$user_id` hardcoded dan fallback `?? 1`/`?? 6`.

#### C5 — Stored XSS (pesan & instrumen) → kompromi admin
**Pesan:** konten/subjek pesan disimpan mentah ([messaging_api.php:134-159](lib/messaging_api.php#L134-L159)) lalu dirender via `innerHTML` **tanpa escape** di [header.php:451-457](page/header.php#L451-L457), [:469-487](page/header.php#L469-L487), [:651-702](page/header.php#L651-L702). Subjek `<img src=x onerror=...>` dieksekusi di browser setiap penerima. Ironisnya helper `escapeHtml()` sudah ada di file yang sama ([header.php:970-980](page/header.php#L970-L980)) dan dipakai di tombol "Balas", tapi **tidak** di sink berbahaya. Diperparah: `canSendMessageTo()` ([messaging_api.php:213-260](lib/messaging_api.php#L213-L260)) selalu `return true` (matriks peran dikomentari, `catch` fail-open) → siapa pun bisa kirim ke admin.

**Instrumen:** field `definisi` (ditulis dari endpoint instrumen tanpa-auth di C3) dirender mentah di [masterUK.php:129](page/master/masterUK.php#L129) & [masterUP.php:129](page/master/masterUP.php#L129) — satu-satunya field yang sengaja tidak di-`htmlspecialchars`.

**Perbaikan:** escape semua data server di setiap interpolasi `innerHTML` (atau pakai `textContent`); sanitasi input di `sendMessage()`; untuk konteks `onclick`, jangan interpolasi string — kirim `msg.id` saja dan pakai `addEventListener`.

#### C6 — Mutasi sebelum cek auth (`auditor/evaluasiMandiri.php`)
**File:** [page/auditor/evaluasiMandiri.php:38-52](page/auditor/evaluasiMandiri.php#L38-L52) vs [cek auth :213-223](page/auditor/evaluasiMandiri.php#L213-L223)

Dispatcher POST memanggil `handleSaveUK()/handleSaveUP()` di **awal** file (menulis `data_umum_uk/up`), sedangkan `isAuthenticated()` baru dipanggil ±baris 220, dan handler memakai `return` (bukan `exit`). POST anonim menulis data sebelum gerbang auth tercapai. **Perbaikan:** pindahkan gerbang `requireRole(['AUDITOR'])` ke atas, sebelum dispatcher.

---

### 3.2 HIGH

- **H1 — Tidak ada proteksi CSRF di seluruh aplikasi.** Login, logout, ganti password, edit profil, upload foto, dan semua handler master/AJAX menerima POST lintas-situs. Konstanta `ENABLE_CSRF_PROTECTION` di `config.example.php` tak pernah dipakai; `manualBook` hanya *mendokumentasikan* CSRF seolah ada. Cookie `SameSite=Lax` hanya meredam sebagian. → Generate token CSRF per-sesi, sematkan di setiap form, validasi di setiap POST.
- **H2 — Session fixation.** [role_auth.php:95-96](lib/role_auth.php#L95-L96) — `session_regenerate_id(true)` dikomentari ("untuk hindari headers already sent"). ID sesi tidak dirotasi saat login → sesi bisa dibajak. `index.php` sudah pakai `ob_start()`, jadi alasan "headers sent" tak berlaku. → Aktifkan kembali tepat setelah verifikasi kredensial.
- **H3 — IDOR / cross-tenant meluas** (handler memercayai identitas/scope dari klien, bukan dari sesi):
  - [evaluasiMandiriUK.php:80,318,393-399](page/UK/evaluasiMandiriUK.php#L80) — upload/hapus file berkunci `$_POST['user_id']` → unggah/hapus bukti milik unit lain.
  - [auditor/dataUmum.php:279,287](page/auditor/dataUmum.php#L279) — `SELECT ... WHERE id=?` dari `$_GET['data_id']` tanpa filter OPD → enumerasi rekaman mana pun.
  - [UK/RHASAdmin.php:231-281](page/UK/RHASAdmin.php#L231-L281) — **menimpa `$_SESSION['user_context']`/`user_id`** untuk impersonasi sebelum `include`; jika include `exit`/fatal, `finally` dilewati → sesi admin "terpaku" ke user lain.
  - [handlers/save_data_umum_uk.php:60,104](page/auditor/handlers/save_data_umum_uk.php#L60) (+`_up`) — tulis berkunci `(int)$_POST['kode_opd']` tanpa cek kepemilikan (saat ini fail-closed karena bug casing peran — lihat H6 — tapi laten).
  - [UK/dataUK.php:126-128](page/UK/dataUK.php#L126) & [RHASUK.php:31](page/UK/RHASUK.php#L31) — fallback `$opd_id = 1` saat assignment kosong → diam-diam beroperasi pada OPD 1.
  - → Turunkan scope dari `getDataFilter()`/`getCurrentOPDId()`/`$_SESSION`; untuk ADMIN/AUDITOR validasi OPD target terhadap daftar assignment. Jangan pernah default ke OPD 1.
- **H4 — Privilege escalation: handler hanya cek "sudah login", bukan peran ADMIN.** [ajax_crud_organisasi.php:32-42](page/master/ajax_crud_organisasi.php#L32-L42), [ajax_master_organisasi.php:22-30](page/master/ajax_master_organisasi.php#L22-L30) (cek variabel `$is_authenticated` yang tak pernah di-set, lalu sekadar keberadaan key sesi), [ajax_auditor_assignments.php:24-62](page/master/ajax_auditor_assignments.php#L24-L62) (hanya `isAuthenticated()`). → User non-admin (PJ_UK/PJ_UP/auditor) dapat CRUD unit organisasi & menetapkan auditor ke OPD mana pun. → `requireRole('ADMIN')`.
- **H5 — "Remember me" menyimpan password (dapat-dibalik) di cookie 30 hari.** [login.php:118](page/auth/login.php#L118) `base64_encode($password)`, dibaca balik [:644](page/auth/login.php#L644). Base64 ≠ enkripsi; cookie `secure` kondisional padahal default HTTP. → Pakai token acak (pola selector+validator) yang di-hash & disimpan server; HttpOnly+Secure.
- **H6 — Mismatch casing peran (bug otorisasi laten).** Daftar `['auditor','admin','super_admin']` (huruf kecil, dan `super_admin` tak pernah ada) diulang 3× di [dataEvaluasi.php:64](page/auditor/dataEvaluasi.php#L64) & dua `save_data_umum_*.php:42`, padahal `RoleBasedAuth` mengeluarkan `'ADMIN'/'AUDITOR'` (huruf besar). Saat ini "fail-closed" (menolak semua), tapi bila "diperbaiki" tanpa menambah cek scope → langsung jadi IDOR aktif (lihat H3).
- **H7 — Skrip maintenance ter-deploy & dapat diakses web.** [db/migrations/debug_user_messaging.php](db/migrations/debug_user_messaging.php) (dump tabel user + stack trace) dan [seed_messaging_data.php](db/migrations/seed_messaging_data.php) (INSERT pesan/notifikasi atas-nama admin) `require config.php` dan jalan pada GET tanpa auth. Di luar `page/` (tak lewat router) tetapi pada docroot terdokumentasi (`/simfoni`), `db/` tak punya `.htaccess` → dapat dieksekusi langsung. → Hapus dari deployment / gerbang `php_sapi_name()!=='cli'` + `db/.htaccess` deny.
- **H8 — `display_errors` dipaksa ON + `?debug` re-enable** di [ajax_crud_organisasi.php:16-30](page/master/ajax_crud_organisasi.php#L16-L30) → warning/stack-trace bocor ke respons JSON.
- **H9 — Tulis konfigurasi dari POST ke file PHP** [pengaturan.php:239-305](page/master/pengaturan.php#L239-L305) (admin-gated) — `base_url`/`db_*` di-`addslashes` lalu `file_put_contents('lib/config.php')`. Menulis input ke file PHP yang dieksekusi itu berbahaya; tanpa CSRF (H1), admin bisa di-jebak menimpa kredensial DB. → Simpan setting di DB/JSON (`var_export`), bukan di file PHP eksekusi.
- **H10 — Skema: tidak ada foreign key di tabel inti workflow/evaluasi.** `workflow_evaluasi`, `workflow_transitions`, `evaluation_files`, `evaluation_notes`, `rhas_status`, `schedule_access_log` tak punya FK → baris yatim + tidak ada indeks otomatis pada kolom join (full scan). Detail di [Bagian 5](#5-review-skema-database).

---

### 3.3 MEDIUM

- **M1 — Disclosure pesan error DB ke klien (±30 titik).** `... . $e->getMessage()` di-echo/return di messaging_api, forms, banyak master handler (`masterUser:106,128`, `masterOPD:81`, `ajax-jadwal:34`, dll.) → bocorkan skema/kolom/constraint. → Log di server, kembalikan pesan generik.
- **M2 — Lockout login hanya berbasis username.** [role_auth.php:621-669](lib/role_auth.php#L621-L669) → penyerang bisa **mengunci akun siapa pun** (DoS) dengan 3 percobaan gagal; pesan "terkunci" juga membocorkan validitas username. → Kunci berdasarkan IP+username; delay progresif.
- **M3 — Logout tidak tuntas.** [role_auth.php:159-195](lib/role_auth.php#L159-L195) — cookie sesi tak dihapus; `session_regenerate_id(true)` berada di cabang `if (session_status()===PHP_SESSION_NONE)` yang justru false setelah `session_destroy()` → dilewati. Cookie remember-me hanya dihapus jika `?clear_cookies=1`. → Hapus cookie sesi eksplisit, selalu hapus cookie remember saat logout.
- **M4 — Cookie sesi tidak aman.** [config.php:35](lib/config.php#L35) `cookie_secure=0`, default `BASE_URL` HTTP. → HTTPS + `cookie_secure=1`, pertimbangkan `SameSite=Strict`.
- **M5 — Disclosure sesi di sumber halaman/`?debug`.** [auditor/dataUmum.php:17-37](page/auditor/dataUmum.php#L17-L37) render `json_encode($_SESSION['user_context'])`; [UK/debug_ajax.php](page/UK/debug_ajax.php) dump sesi penuh tanpa auth; [dataUK.php:333-337](page/UK/dataUK.php#L333) echo ID sesi pada `?debug=1`.
- **M6 — Input tak tervalidasi ditulis ke DB** (mis. `pengumuman.php:155` `new_status` tanpa whitelist; pola "mass write" tanpa validasi server di banyak form).
- **M7 — Escaping JS rapuh** `addslashes(htmlspecialchars($v))` untuk konteks string JS (`masterUser:388`, `masterOPD:257`, dll.) → tidak robust untuk semua kombinasi kutip/backslash. → Pakai `json_encode($v)` atau `data-*` attribute.

### 3.4 LOW

- Kebijakan password hanya divalidasi di sisi klien; handler PHP `change_password` cek panjang ≥8 saja ([change_password.php:66](page/auth/change_password.php#L66)). Hashing sendiri sudah benar.
- Redirect post-logout memakai `$_SERVER['HTTP_HOST']` ([logout.php:67](page/auth/logout.php#L67)); path tetap (bukan open-redirect), tapi host bisa dipengaruhi Host header.
- `$_SERVER['PHP_SELF']` masuk ke `header('Location: ...')` ([dataUK.php:230](page/UK/dataUK.php#L230), [evaluasiMandiriUK.php:713](page/UK/evaluasiMandiriUK.php#L713)) — bukan XSS (header, bukan HTML), tapi *smell* redirect.
- `menu_icon` dikonkat ke atribut `class` tanpa escape di [menu_renderer.php](lib/menu_renderer.php#L98) (sumber dari tabel `menus` yang dikelola admin → risiko rendah).

> **Catatan akurasi:** beberapa file yang "tampak tanpa auth" sebenarnya **fail-closed karena bug**, bukan aman by design: `masterUserAssignment.php:21` memanggil `new RoleAuth()`/`isLoggedIn()` (kelas/metode tak ada → fatal); `ajax_update_organisasi.php:22` mengecek variabel `$is_authenticated` yang undefined (selalu menolak). Jalur tulis sebenarnya untuk assignment, `ajax_user_assignments.php`, **sudah** benar-benar di-gate admin. File **referensi yang sudah benar**: `log.php`, `masterPengumuman.php`, `pengumuman.php`, `UP/dataUmum.php`, `UK/dataUmumUK.php`, `switch_context.php` — pola ini yang harus ditiru.

> **SQL Injection:** **tidak ditemukan** yang dapat dieksploitasi. PDO dengan `EMULATE_PREPARES=false` dipakai konsisten; satu-satunya SQL dinamis adalah placeholder `IN (...)` yang dibangun dari `count()`, bukan dari nilai input. Ini kekuatan nyata aplikasi.

---

## 4. Kualitas Kode & Maintainability

- **±21% basis kode adalah kode mati/duplikat.** 17 file ber-nama-mati (`_old/_new/_backup/_broken/_clean/_fixed/_simple/_router/"copy"`) ≈ **10.246 baris**, plus **51 file `.backup.*/.bak/.old`**. Fitur `evaluasiMandiri` saja punya ±15 varian. **Banyak di antaranya dapat diakses via router** (mis. `?route=UK/evaluasiMandiri_old`) → memperbanyak permukaan serang untuk setiap kerentanan di atas, dan file `.backup.*` berisiko *source disclosure*.
- **Tiga varian `user_access_helper`, hanya satu yang dipakai.** `user_access_helper.php` (450 baris) & `user_access_helper_new.php` (258 baris) **mati**; hanya `user_access_helper_new_assignment.php` yang live. Pola klasik "file baru menang, yang lama tak dihapus".
- **Routing ganda** (token `?page=` vs `?route=`) hidup bersamaan — membingungkan & sumber bug.
- **Higiene repo buruk:** tidak ada `.gitignore`; **kredensial DB ter-commit** (`config.php` root/root; `config.dev.php` punya blok `ENVIRONMENT='production'` dengan password kosong); **7 `.DS_Store` ter-commit**; tidak ada `composer.json`, tidak ada test, tidak ada `README.md`.
- **±236 `die()`/`exit`** dipakai sebagai alur kontrol; helper `q()/q1()` **menelan semua exception** ([lib.php:63-65,76-78](lib/lib.php#L63-L65)) → kegagalan tulis diam-diam mengembalikan `[]`/`null`, menyembunyikan error.
- **Pemisahan tanggung jawab lemah:** ±20 file halaman mencampur handler `$_POST['action']` (logika + SQL) dengan markup `<table>/<form>` dalam satu file (endpoint AJAX sekaligus view).
- **Magic value:** token beranda `'w3z8rpqd'` hardcoded di 3 tempat; pemetaan `level_id`→peran sebagai literal `[1,2]`/`[1,2,3]` tersebar; **51 path `/simfoni/` hardcoded** (pindah folder deploy = rusak). Penamaan campur Indonesia/Inggris.

---

## 5. Review Skema Database

**Kekuatan:** skor/biaya pakai `DECIMAL` (bukan float); `users.password_hash varchar(255)` (tepat untuk bcrypt/argon2, bukan plaintext); FK RBAC inti dideklarasikan dengan cascade wajar; indeks komposit cocok dengan pola query (`idx_opd_role_tahun`, `login_attempts(username,attempt_time)`); `username` UNIQUE (login terindeks); `ip_address varchar(45)` (IPv6-safe).

**Isu prioritas (dengan perbaikan konkret):**

- **[HIGH] Tidak ada FK di tabel transaksi inti** (`workflow_evaluasi`, `workflow_transitions`, `evaluation_files`, `evaluation_notes`, `rhas_status`, `schedule_access_log`) → baris yatim + tidak ada auto-index pada kolom join.
  ```sql
  ALTER TABLE evaluation_files
    ADD CONSTRAINT fk_ef_wf FOREIGN KEY (workflow_id) REFERENCES workflow_evaluasi(id) ON DELETE CASCADE,
    ADD CONSTRAINT fk_ef_user FOREIGN KEY (uploaded_by) REFERENCES users(id);
  -- ulangi untuk evaluation_notes, workflow_transitions, rhas_status, schedule_access_log
  ```
- **[HIGH] Mismatch collation akan melempar "Illegal mix of collations" saat join.** Mayoritas `utf8mb4_0900_ai_ci`, tetapi `announcements` & `rhas_status` `utf8mb4_unicode_ci`. → `ALTER TABLE announcements CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;` (dan `rhas_status`).
- **[HIGH] `tahun.aktif` tidak terindeks & tidak dibatasi satu baris** — kedua view bergantung pada `(SELECT id FROM tahun WHERE aktif=1 LIMIT 1)`. Dua baris `aktif=1` akan diam-diam merusak resolusi peran. → Indeks `aktif` + paksa baris-aktif-tunggal (generated column + unique key).
- **[MEDIUM] View `v_user_context_resolution` & `v_data_umum_uk_lengkap` menanam logika bisnis + subquery berkorelasi**, `SQL SECURITY DEFINER` sebagai `root@localhost`. → `SECURITY INVOKER`; selalu filter `user_id`; awas fan-out baris pada LEFT JOIN.
- **[MEDIUM] Pelanggaran 3NF (nama tersimpan ganda):** `data_umum_up.nama_opd`, `*.nama_unit/nama_penanggung_jawab`, dll. → ambil via join (kecuali snapshot log yang disengaja, dokumentasikan).
- **[MEDIUM] Asosiasi polimorfik tanpa integritas:** `workflow_evaluasi.unit_id`+`unit_type`; `jawaban_evaluasi` `unit_kearsipan_id`/`unit_pengolah_id` nullable. → CHECK "tepat satu terisi" atau pisah tabel.
- **[MEDIUM] Tahun disimpan `VARCHAR(4)`** → rusak untuk range/`MAX`. Gunakan `YEAR`/`SMALLINT`. Log tumbuh tanpa batas (tanpa purge/partition).
- **[LOW] Indeks redundan** (`tahun.nama_tahun` UNIQUE 2×; `idx_workflow` prefix dari `idx_workflow_stage`); audit trail cascade-delete bersama user (pertimbangkan `SET NULL`/soft-delete); `membership_levels` tampak boilerplate e-commerce yang tak terpakai.

---

## 6. Rekomendasi Akhir (Prioritas)

### P0 — Segera (memblokir produksi)
1. **Pusatkan penegakan auth di `index.php`.** Sebelum `include $modurl`, resolve menu dari `?route=` dan tegakkan `requireAuth()` + cek `access_rights` berbasis `level_id` (DB sudah punya tabelnya). Ini menutup C2/C3/C4/C6 sekaligus pada akarnya, alih-alih menambal per file. Pastikan jalur AJAX juga melewati gerbang ini.
2. **Tutup RCE upload (C1):** deteksi tipe server-side, selalu re-encode, nama acak, `uploads/.htaccess` matikan engine PHP.
3. **Hapus password default `rahasia123`** & wajibkan `requireRole('ADMIN')` di `masterUser` dan semua master handler.
4. **Stored XSS (C5):** escape semua output pesan/notifikasi di `header.php`, sanitasi input di `sendMessage`, escape `definisi`; aktifkan kembali `canSendMessageTo` (fail-closed).
5. **Aktifkan `session_regenerate_id(true)` saat login (H2) + tambahkan token CSRF (H1)** di semua POST.
6. **Bersihkan tree yang dapat diakses:** `git rm` semua file `_old/_backup/_broken/.../copy/.backup.*`, `debug_ajax.php`, `forms/test.php`, skrip `db/migrations/*.php`. Tambah `.gitignore`, **rotasi kredensial DB** yang sudah ter-commit, keluarkan kredensial ke variabel lingkungan (`.env`).

### P1 — Tinggi (segera setelah P0)
7. **Hentikan IDOR (H3/H6):** turunkan semua scope (`opd_id`/`unit_id`/`user_id`) dari sesi via `getDataFilter()`; validasi OPD target terhadap assignment; seragamkan casing peran ke konstanta.
8. **Berhenti membocorkan `$e->getMessage()` (M1)**; set `display_errors=0` di config live (H8); hapus endpoint/parameter debug (M5).
9. **Perbaiki "remember me" (H5)** dengan pola token; tuntaskan logout (M3); amankan cookie (M4).
10. **Skema (H10):** tambah FK + indeks; perbaiki collation; indeks & batasi `tahun.aktif`.

### P2 — Kualitas & keberlanjutan
11. **Hapus ±21% kode mati**; konsolidasikan 3 `user_access_helper` menjadi satu.
12. **Satukan routing** ke satu sistem (`?route=`), pensiunkan token `?page=`.
13. **Ekstrak konstanta** peran/level & path; hapus `/simfoni/` hardcoded (pakai `BASE_URL`).
14. **Tambahkan fondasi rekayasa:** `composer.json`, kerangka test (mis. PHPUnit untuk `RoleBasedAuth` & helper), `README.md`/setup, hapus `.DS_Store`.
15. **Refactor bertahap:** pisahkan handler (logika+SQL) dari view; ganti `q()/q1()` yang menelan exception dengan penanganan error yang tepat.

---

## 7. Lampiran — Sensus Endpoint (ringkas)

| Endpoint | Auth? | Mutasi? | Risiko |
|---|---|---|---|
| `master/masterUser` | **Tidak ada** | Ya (user, reset pw) | **Critical** — account takeover |
| `master/masterOPD` `/masterTahun` `/masterJadwal` `/ajax-jadwal` | **Tidak / tak dicek** | Ya | **Critical** — CRUD anonim |
| `ajax_instrumenUK` `/ajax_instrumenUP` | **Tidak ada** | Ya (instrumen) | **Critical** |
| `auditor/evaluasiMandiri` | Setelah mutasi | Ya | **Critical** — bypass urutan |
| `UP/RHAS`, `laporan/RHAS`, `auditor/forms/data_umum_*` | **Tidak ada** | Baca | **Critical** — exposure lintas-OPD |
| `form/fDataUmumUK/UP`, `fASKIUK` | **Tidak ada** | Ya | **Critical** — IDOR tanpa login |
| `auth/profile` (foto) | `requireAuth` | Ya (file) | **Critical** — RCE |
| `master/ajax_crud_organisasi` `/ajax_master_organisasi` `/ajax_auditor_assignments` | Login saja (tanpa peran) | Ya | **High** — priv-esc |
| `UK/evaluasiMandiriUK`, `auditor/dataUmum`, `UK/RHASAdmin`, `handlers/save_data_umum_*` | Lemah/IDOR | Ya | **High** — cross-tenant |
| `master/getPenugasan` `/ajaxJadwal`, `UK/debug_ajax` | **Tidak ada** | Baca | **Medium** — info disclosure |
| `master/log` `/masterPengumuman` `/pengumuman`, `UP/dataUmum`, `UK/dataUmumUK` | **Benar** (requireRole) | Ya | **OK — pola referensi** |

---

*Akhir review. File-file yang dirujuk berada pada commit `HEAD` (`6b6ab88`); sebagian saat ini terhapus dari working directory — lihat Bagian 0.*
