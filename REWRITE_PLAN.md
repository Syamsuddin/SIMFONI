# SIMFONI — Rencana Coding (Rewrite Penuh ke PHP Modern Terstruktur)

> **Tujuan:** membangun ulang SIMFONI sebagai **kode baru yang bersih**, **mempertahankan UI persis sama** (lihat [UI_BLUEPRINT.md](UI_BLUEPRINT.md)), dan **menutup seluruh temuan keamanan** dari [CODE_REVIEW.md](CODE_REVIEW.md) secara arsitektural.
> **Keputusan terkunci:** PHP 8.2 modern **tanpa framework** · UI identik + aset dirapikan · **semua modul** direncanakan sekaligus.
> **Basis data:** tetap MySQL (skema lama dipertahankan + perbaikan), data lama dimigrasi.

---

## 1. Prinsip Desain Arsitektur

1. **Satu pintu masuk (front controller).** Hanya `public/index.php` yang dapat diakses web. Semua kode aplikasi, `lib`, `db`, dan `uploads` **di luar docroot** → menutup RCE upload (C1) & eksekusi skrip `db/*.php` (H7) secara struktural.
2. **Otorisasi terpusat & wajib.** Setiap rute melewati middleware Auth + RBAC sebelum controller. Tidak ada lagi "tiap halaman menjaga diri sendiri" (akar C2/C3/C4/C6/H4).
3. **Scope dari server, bukan klien.** `opd_id`/`unit_id`/`user_id` selalu diturunkan dari sesi + assignment, tak pernah dari request (akar H3/H6/IDOR).
4. **Aman secara default.** CSRF di semua POST, output di-escape otomatis, prepared statement only, error tak bocor ke klien, secret di `.env`.
5. **Pisahkan tanggung jawab.** Controller (HTTP) → Service (logika bisnis) → Repository (DB). View hanya menampilkan. Tidak ada SQL/logika di template.
6. **Satu cara melakukan satu hal.** Satu sistem routing (path bersih), satu layout, satu sumber token desain, satu helper akses. Tidak ada file `_old/_backup/copy`.

---

## 2. Stack & Dependensi

| Lapisan | Pilihan |
|---|---|
| Bahasa | PHP 8.2 (typed properties, enum, readonly, match) |
| Autoload | Composer **PSR-4** (tanpa framework) |
| Dependensi (minimal) | `vlucas/phpdotenv` (env), `phpunit/phpunit` (test, dev), opsional `phpmailer` (email) |
| DB | MySQL 8 via PDO (`ERRMODE_EXCEPTION`, `EMULATE_PREPARES=false`) |
| Template | PHP murni (layout + partial + page), auto-escape via helper `e()` |
| Frontend | Bootstrap 5.3.x + Bootstrap Icons 1.11.3 + Material Icons + Chart.js 4.4.1 + bstreeview (lokal); jQuery dilepas bila bisa |
| Tooling | Composer scripts, PHPUnit, PHP_CodeSniffer (PSR-12), `.editorconfig` |

> Catatan: "tanpa framework" tetap memakai Composer **hanya untuk autoload + util kecil** — bukan Laravel/Symfony. Semua Core ditulis sendiri (ringan, mudah di-deploy di shared hosting).

---

## 3. Struktur Folder Final

```
simfoni/
├── public/                      ← DOCROOT (hanya ini yang web-accessible)
│   ├── index.php                ← satu-satunya entry point
│   ├── .htaccess                ← rewrite semua ke index.php; deny .php lain
│   └── assets/                  ← CSS/JS/img/vendor (statis)
│       ├── css/{layout,components,dashboard,login,rhas,marquee}.css
│       ├── js/{app,api,messaging,session,clock,dashboard,treeview}.js
│       ├── img/{header.jpg,bg-simfoni.jpg,bg-footer.jpg,favicon.ico}
│       └── vendor/{bootstrap,bootstrap-icons,chartjs}/
│
├── src/                         ← kode aplikasi (di LUAR docroot)
│   ├── Core/
│   │   ├── Router.php           ← route table → controller@action + meta auth/role
│   │   ├── Request.php  Response.php
│   │   ├── Container.php        ← DI sederhana
│   │   ├── View.php             ← render layout+partial, auto-escape
│   │   ├── Session.php          ← start, regenerate, timeout, flash
│   │   ├── Csrf.php             ← generate & verify token
│   │   ├── Database.php         ← PDO factory + query helpers (no swallow)
│   │   ├── Validator.php  Config.php  Logger.php  ErrorHandler.php
│   ├── Middleware/
│   │   ├── AuthMiddleware.php   ← wajib login
│   │   ├── RoleMiddleware.php   ← cek role/level dari RBAC matrix
│   │   └── CsrfMiddleware.php   ← verifikasi token semua POST/PUT/DELETE
│   ├── Auth/
│   │   ├── AuthService.php      ← login/logout, lockout, remember-token
│   │   ├── UserContext.php      ← resolusi role + scope (pengganti view DB)
│   │   └── Rbac.php             ← matriks akses menu↔level
│   ├── Controllers/
│   │   ├── AuthController.php   BerandaController.php
│   │   ├── Master/{User,UserAssignment,Auditor,Opd,Organisasi,InstrumenUk,InstrumenUp,Tahun,Jadwal,Pengaturan,Log,Pengumuman}Controller.php
│   │   ├── Uk/{DataUmum,EvaluasiMandiri,Rhas,EvaluasiFinal,Laki}Controller.php
│   │   ├── Up/{DataUmum,EvaluasiMandiri,Rhas,EvaluasiFinal,Laki}Controller.php
│   │   ├── Auditor/{DataUmum,Review,Rhas,EvaluasiFinal,Laki,Rangkuman}Controller.php
│   │   ├── Laporan/{Rhas,Laki,Rangkuman,BabII,Rekapitulasi}Controller.php
│   │   ├── MessagingController.php  ProfileController.php  BantuanController.php
│   │   └── FileController.php   ← unduh file evaluasi/foto terkontrol (cek hak)
│   ├── Services/                ← EvaluasiService, RhasService, WorkflowService, MessagingService, UploadService, AssignmentService, …
│   ├── Repositories/            ← UserRepository, OpdRepository, InstrumenRepository, JawabanRepository, … (prepared statements)
│   ├── Models/                  ← DTO/entitas ringan (opsional)
│   └── Support/                 ← helpers: e(), url(), asset(), dd(), dates
│
├── templates/
│   ├── layouts/app.php          ← [HEAD+CONTENT+FOOTER] shell (1 file)
│   ├── partials/{navbar,marquee,footer,messages_modal,toast,flash}.php
│   ├── components/{avatar,stat_card,level_badge,rhas_*}.php
│   └── pages/{auth,beranda,master,uk,up,auditor,laporan,bantuan}/*.php
│
├── config/
│   ├── app.php                  ← env, base_url, timezone (WITA), session
│   ├── routes.php               ← daftar rute + meta (auth, roles)
│   └── rbac.php                 ← matriks level→menu (sumber tunggal)
│
├── database/
│   ├── migrations/              ← SCHEMA.sql dipecah + PERBAIKAN (FK, collation, dst.)
│   └── seeds/                   ← SEED.sql (data referensi + akun awal)
│
├── storage/                     ← di LUAR docroot
│   ├── uploads/{evaluasi,profile_photos}/   ← diakses hanya via FileController
│   ├── logs/                    ← app & error log
│   └── cache/
│
├── tests/                       ← PHPUnit (unit + integrasi auth/RBAC)
├── .env.example  .env(.gitignore)  .gitignore  composer.json  README.md
```

---

## 4. Komponen Inti (cara kerja + temuan yang ditutup)

### 4.1 Front Controller & Router
- `public/index.php`: bootstrap (env, error handler, session, container) → `Router::dispatch(Request)`.
- `config/routes.php`: tabel rute eksplisit, contoh:
  ```php
  return [
    ['GET',  '/',                      [BerandaController::class,'index'],          'auth'=>false],
    ['GET',  '/login',                 [AuthController::class,'showLogin'],         'auth'=>false],
    ['POST', '/login',                 [AuthController::class,'login'],             'auth'=>false,'csrf'=>true],
    ['POST', '/logout',                [AuthController::class,'logout'],            'auth'=>true,'csrf'=>true],
    ['GET',  '/master/user',           [Master\UserController::class,'index'],      'roles'=>['ADMIN']],
    ['POST', '/master/user',           [Master\UserController::class,'store'],      'roles'=>['ADMIN'],'csrf'=>true],
    ['GET',  '/uk/evaluasi-mandiri',   [Uk\EvaluasiMandiriController::class,'index'],'roles'=>['ADMIN','AUDITOR','PJ_UK']],
    // …
  ];
  ```
- **Menutup:** path-traversal aman by design (tidak ada `include` path dari user), routing ganda dihapus (satu sistem).

### 4.2 Auth + RBAC (terpusat)
- `AuthMiddleware` → redirect ke `/login` bila belum login. `RoleMiddleware` → cek role dari `config/rbac.php` (sumber tunggal pengganti literal `[1,2,3]` yang tersebar). Berlaku **juga untuk endpoint AJAX** (tidak ada lagi bypass header).
- `UserContext` menggantikan view `v_user_context_resolution` yang berat: resolusi role + daftar OPD/unit ter-assign dari `user_opd_assignments` untuk **tahun aktif**.
- **Menutup:** C2, C3, C4, C6, H4 (broken access control), H6 (casing role → pakai enum `Role`).

### 4.3 Sesi & Kredensial
- `Session`: `session_regenerate_id(true)` saat login (H2), cookie `HttpOnly+Secure+SameSite`, idle-timeout 1 jam, logout hapus cookie + token remember.
- `AuthService`: `password_verify`/`password_hash` (dipertahankan), lockout berbasis **IP+username** (M2), **remember-me pola selector+validator** (hash di DB) — bukan password base64 (H5).
- **Menutup:** H2, H5, M2, M3, M4.

### 4.4 CSRF & Output Escaping
- `Csrf` token per-sesi; `CsrfMiddleware` verifikasi semua POST/PUT/DELETE; helper form `csrf_field()`; `assets/js/api.js` menyisipkan header `X-CSRF-Token` di semua `fetch`.
- `View` auto-escape; helper `e()`; sisi klien `escapeHtml()` wajib di semua `innerHTML`; input pesan disanitasi.
- **Menutup:** H1 (CSRF), C5 (stored XSS pesan & `definisi`).

### 4.5 Database Layer
- `Database` (PDO) + `Repository` per entitas; **prepared statement only**; exception **tidak ditelan** (pengganti `q()/q1()` lama) — error masuk `Logger`, klien dapat pesan generik.
- **Menutup:** M1 (kebocoran `$e->getMessage()`), robustness `q()/q1()`.

### 4.6 Upload Aman (`UploadService` + `FileController`)
- Simpan ke `storage/uploads/**` (di luar docroot). Validasi tipe via `finfo`/`getimagesize` (bukan MIME klien), **selalu re-encode** gambar (GD), nama acak (`random_bytes`), ekstensi dari tipe tervalidasi. Unduh hanya lewat `FileController` setelah cek hak akses.
- **Menutup:** C1 (RCE), IDOR file (H3).

---

## 5. RBAC Matrix (sumber: ROLES.md + MENU.md)

| Modul / Menu | ADMIN(1) | AUDITOR(2) | PJ_UK(3) | PJ_UP(4) | Publik(5) |
|---|:--:|:--:|:--:|:--:|:--:|
| Beranda | ✔ | ✔ | ✔ | ✔ | ✔(publik) |
| Admin/Master (semua) | ✔ | — | — | — | — |
| UK: Data Umum / Evaluasi Mandiri / RHAS | ✔ | ✔ | ✔ | — | — |
| UK: Evaluasi Final / LAKI | ✔ | ✔ | — | — | — |
| UP: Data Umum / Evaluasi Mandiri / RHAS | ✔ | ✔ | — | ✔ | — |
| UP: Evaluasi Final / LAKI | ✔ | ✔ | — | — | — |
| Auditor: Data Umum/Review/RHAS/Final/LAKI/Rangkuman | ✔ | ✔ | — | — | — |
| Laporan: RHAS/LAKI/Rangkuman/BAB II/Rekapitulasi | ✔ | ✔ | ✔ | ✔ | — |
| Bantuan (Manual/Peraturan) | ✔ | ✔ | ✔ | ✔ | ✔ |
| User: Login | — | — | — | — | ✔ |
| User: Logout/Profil/Ubah Password | ✔ | ✔ | ✔ | ✔ | — |
| Messaging & Notifikasi | ✔ | ✔ | ✔ | ✔ | — |

**Aturan scope (data isolation) — ditegakkan di Service/Repository:**
- ADMIN: semua OPD. AUDITOR: hanya OPD pada `user_opd_assignments` (boleh switch). PJ_UK: satu unit kearsipan. PJ_UP: satu unit pengolah. Semua diturunkan dari `UserContext`, divalidasi terhadap parameter request.

---

## 6. Inventaris & Pemetaan Modul (lama → baru)

| # | Modul | File lama (HEAD) | Controller baru | Status lama | Catatan |
|---|---|---|---|---|---|
| 1 | Auth | auth/{login,logout,profile,change_password}.php | AuthController, ProfileController | ada | + CSRF, regenerate, remember-token aman |
| 2 | Beranda/Dashboard | beranda.php | BerandaController | ada | data peringkat dari DB (kini hardcoded) |
| 3 | Master User | master/masterUser.php | Master\UserController | ada | **buang password default `rahasia123`** |
| 4 | Master User Assignment | masterUserAssignment.php, ajax_user_assignments.php | Master\UserAssignmentController | ada (1 file fatal) | gabung & perbaiki |
| 5 | Master Auditor & Assignment | masterAuditor.php, ajax_auditor_assignments.php | Master\AuditorController | ada | role-gate ADMIN |
| 6 | Master OPD | master/masterOPD.php | Master\OpdController | ada | |
| 7 | Organisasi Kearsipan | masterOrganisasi.php + ajax_*organisasi.php (3) | Master\OrganisasiController | ada (3 ajax duplikatif) | konsolidasi 1 controller |
| 8 | Master Tahun | masterTahun.php, masterTahun.js | Master\TahunController | ada | constraint 1 tahun aktif |
| 9 | Master Jadwal/Tahapan | masterJadwal.php, ajax(-)jadwal*.php | Master\JadwalController | ada (3 varian) | konsolidasi |
| 10 | Master Form UK/UP (Instrumen) | masterUK/UP.php, ajax_instrumenUK/UP.php | Master\InstrumenUk/UpController | ada | escape `definisi` |
| 11 | Pengaturan Sistem | master/pengaturan.php | Master\PengaturanController | ada | setting ke DB, bukan tulis file PHP (H9) |
| 12 | Log Sistem | master/log.php | Master\LogController | ada (referensi baik) | pola dipertahankan |
| 13 | Pengumuman | masterPengumuman.php, pengumuman.php | Master\PengumumanController | ada | feed marquee |
| 14 | UK Data Umum | UK/dataUmum*.php, form/fDataUmumUK.php | Uk\DataUmumController | ada (banyak varian) | treeview |
| 15 | UK Evaluasi Mandiri | UK/evaluasiMandiri*.php (≈8 varian) | Uk\EvaluasiMandiriController | ada | 19 instrumen, upload bukti |
| 16 | UK RHAS | UK/RHAS*.php, form/fRHASUK.php | Uk\RhasController | ada | layout RHAS UK (biru) |
| 17 | UK Evaluasi Final / LAKI | UK/evaluasiFinal.php, LAKI.php | Uk\EvaluasiFinal/LakiController | **belum ada** | scaffold sesuai MENU.md |
| 18 | UP Data Umum | UP/dataUmum.php, form/fDataUmumUP.php | Up\DataUmumController | ada | |
| 19 | UP Evaluasi Mandiri | UP/evaluasiMandiri.php | Up\EvaluasiMandiriController | ada | 27 instrumen |
| 20 | UP RHAS | UP/RHAS.php, form/fRHASUP.php | Up\RhasController | ada | layout RHAS UP (hijau) |
| 21 | UP Evaluasi Final / LAKI | UP/evaluasiFinal.php, LAKI.php | Up\EvaluasiFinal/LakiController | **belum ada** | scaffold |
| 22 | Auditor Data Umum | auditor/dataUmum.php | Auditor\DataUmumController | ada | read scoped |
| 23 | Auditor Review | auditor/evaluasiMandiri*.php (≈8), dataEvaluasi.php | Auditor\ReviewController | ada | review jawaban |
| 24 | Auditor RHAS | auditor/RHAS.php | Auditor\RhasController | ada | gate level benar |
| 25 | Auditor Eval Final/LAKI/Rangkuman | auditor/{evaluasiFinal,LAKI,rangkuman}.php | Auditor\EvaluasiFinal/Laki/RangkumanController | **belum ada** | scaffold |
| 26 | Laporan (RHAS/LAKI/Rangkuman/BAB II/Rekap) | laporan/RHAS.php (+4 belum ada) | Laporan\*Controller | sebagian | + PDF/print |
| 27 | Bantuan | bantuan/{index,manualBook,peraturan}.php | BantuanController | ada | |
| 28 | Messaging & Notifikasi | lib/messaging_api.php | MessagingController + MessagingService | ada | aktifkan `canSendMessageTo`, sanitasi, escape |
| 29 | Helper konteks/foto/jadwal | lib/{system_context,user_photo_helper,tahapan_helper,schedule_helper}.php | Services + UserContext | ada | konsolidasi |

> File `*_old/_new/_backup/_broken/_clean/_fixed/copy/.bak` (±17 + 51) **tidak diport** — hanya versi kanonik. `db/migrations/*.php` (debug/seed) **tidak** dibawa sebagai skrip web.

---

## 7. Rencana Migrasi Database

1. **Adopsi skema lama sebagai baseline** (`SCHEMA.sql`) → pecah jadi migrations berurutan di `database/migrations/`.
2. **Terapkan perbaikan dari CODE_REVIEW.md (Bagian 5):**
   - Tambah **foreign key** pada tabel inti workflow/evaluasi (`workflow_evaluasi`, `workflow_transitions`, `evaluation_files`, `evaluation_notes`, `rhas_status`, `schedule_access_log`) + indeks kolom join (H10).
   - **Seragamkan collation** ke `utf8mb4_0900_ai_ci` (`announcements`, `rhas_status`).
   - **Indeks + constraint satu baris** untuk `tahun.aktif` (generated column + unique).
   - View `v_user_context_resolution`/`v_data_umum_uk_lengkap` → `SECURITY INVOKER`; logika role dipindah ke `UserContext` (kurangi ketergantungan view berat).
   - Tahun → `SMALLINT/YEAR`; hapus kolom nama terduplikasi (opsional, bertahap); unique key data-umum per (tahun,opd[,unit]); buang indeks redundan.
3. **Migrasi data:** data lama dipertahankan (DB sama). Password sudah bcrypt → tetap. Token menu lama (`menus.token`) boleh dipertahankan untuk redirect lama → rute baru (peta 301), lalu dipensiunkan.
4. **Seed:** akun admin awal (password acak, paksa ganti), data referensi (levels, menus/akses untuk RBAC, instrumen) dari `SEED.sql`.
5. **Tooling:** runner migrasi sederhana (`php database/migrate.php up`) + rollback.

---

## 8. Traceability Keamanan (temuan → solusi arsitektural)

| Temuan (CODE_REVIEW.md) | Ditutup oleh |
|---|---|
| C1 RCE upload | §4.6 UploadService + docroot terpisah |
| C2 Account takeover `masterUser` | §4.2 RBAC terpusat + §6#3 buang password default |
| C3 CRUD master tanpa auth | §4.1/§4.2 router + RoleMiddleware |
| C4 Form/laporan tanpa auth + IDOR | §4.2 + §5 scope server-side |
| C5 Stored XSS | §4.4 escaping + sanitasi pesan |
| C6 Mutasi sebelum auth | §4.1 middleware sebelum controller |
| H1 CSRF | §4.4 CsrfMiddleware |
| H2 Session fixation | §4.3 regenerate saat login |
| H3/H6 IDOR & casing role | §5 scope + enum Role |
| H4 Priv-esc handler | §4.2 RoleMiddleware |
| H5 Remember-me password | §4.3 selector+validator token |
| H7 Skrip db web-reachable | §3 di luar docroot, tak diport |
| H8 display_errors/?debug | §4.5 ErrorHandler + env |
| H9 Tulis config ke file PHP | §6#11 setting ke DB |
| H10 + skema | §7 migrasi perbaikan |
| M1 Kebocoran error | §4.5 logger + pesan generik |
| M2/M3/M4 Sesi/lockout | §4.3 |
| Kode mati / routing ganda / higiene | §1, §3, §6 (tak diport) + .gitignore/.env |

---

## 9. Fase, Estimasi & Urutan Kerja

> Estimasi relatif (1 dev fokus). Sesuaikan dengan tim. Tiap fase punya Definition of Done (§10).

| Fase | Lingkup | Estimasi |
|---|---|---|
| **F0 — Fondasi & Setup** | Repo bersih, Composer/PSR-4, `.env`, struktur folder, docroot `public/`, `.htaccess`, error handler, logger, config. | 2–3 hari |
| **F1 — Core & Keamanan** | Router, Request/Response, View+layout (shell head/content/footer dari UI_BLUEPRINT), Session, Csrf, Database, Middleware (Auth/Role/Csrf), `UserContext`, `Rbac`, helpers. | 4–6 hari |
| **F2 — Auth & Shell UI** | Login/logout/profil/ubah password (aman), navbar dinamis per-role, marquee, footer, toast, sistem avatar, beranda dashboard. **Aset UI dirapikan** (ekstrak CSS/JS, hapus path hardcoded). | 4–6 hari |
| **F3 — Database & Migrasi** | Migrations dari SCHEMA.sql + perbaikan (FK/collation/tahun), seeds, runner, migrasi data uji. | 3–4 hari |
| **F4 — Master/Admin** | User, UserAssignment, Auditor, OPD, Organisasi, Tahun, Jadwal, Instrumen UK/UP, Pengaturan, Log, Pengumuman (CRUD + RBAC + CSRF + escaping). | 8–12 hari |
| **F5 — Evaluasi UK** | Data Umum UK (treeview), Evaluasi Mandiri UK (19 instrumen + upload aman), RHAS UK, workflow/tahapan. | 6–9 hari |
| **F6 — Evaluasi UP** | Data Umum UP, Evaluasi Mandiri UP (27 instrumen), RHAS UP (pola dari F5). | 4–6 hari |
| **F7 — Auditor** | Data Umum (read scoped), Review jawaban, RHAS, scope multi-OPD + switch. | 5–7 hari |
| **F8 — Laporan & Modul Baru** | Laporan RHAS + cetak/PDF; scaffold Evaluasi Final, LAKI, Rangkuman, BAB II, Rekapitulasi (sesuai MENU.md). | 6–9 hari |
| **F9 — Messaging & Notifikasi** | Inbox/compose, dropdown, badge real-time, aturan kirim per-role (aktif), notifikasi. | 3–5 hari |
| **F10 — Bantuan & Aset** | Manual Book, Peraturan, finalisasi aset/vendor lokal, ikon seragam, lepas jQuery. | 2–3 hari |
| **F11 — QA, Hardening, Rilis** | Uji RBAC/scope/CSRF/upload, audit ulang vs CODE_REVIEW, PHPUnit auth/RBAC, README/deploy, checklist rilis. | 4–6 hari |

**Total kasar:** ±51–76 hari kerja (≈10–15 minggu, 1 dev). Paralelisasi F4–F8 antar dev mempersingkat signifikan.

---

## 10. Definition of Done (per modul)

- Rute terdaftar di `config/routes.php` dengan meta auth/role; tanpa auth → redirect/403; AJAX juga terlindungi.
- Semua mutasi: CSRF terverifikasi, input tervalidasi server-side, scope dari `UserContext` (bukan klien).
- Semua query prepared; tak ada `$e->getMessage()` ke klien; error tercatat di log.
- Semua output (server `e()` + klien `escapeHtml`) ter-escape.
- Tampilan **piksel-identik** dengan lama (bandingkan visual); tanpa CSS/JS inline & path hardcoded.
- Ada uji (minimal happy-path + 1 kasus akses-ditolak) untuk modul sensitif.

---

## 11. Risiko & Asumsi

- **State repo:** working tree saat ini punya penghapusan massal belum di-commit (lihat CODE_REVIEW §0). Rewrite sebaiknya dimulai dari **branch baru** berbasis `HEAD` (`6b6ab88`) sebagai referensi fungsional.
- **Modul "belum ada"** (Evaluasi Final, LAKI, Rangkuman, BAB II, Rekapitulasi) tercantum di MENU.md tetapi tak ada implementasinya → butuh klarifikasi kebutuhan fungsional sebelum F8.
- **Aturan messaging per-role** & **alur workflow/tahapan** perlu dikonfirmasi (logika lama sebagian dikomentari/tak konsisten).
- **Deploy:** docroot wajib diarahkan ke `public/` (perubahan dari setup lama yang docroot = root). Perlu akses konfigurasi web server / shared hosting.
- **Logika domain** (skoring, level, RHAS→LAKI) harus diverifikasi terhadap aturan kearsipan resmi, bukan sekadar meniru kode lama.

---

## 12. Langkah Berikutnya (yang bisa saya kerjakan)

1. **Scaffold F0+F1+F2** sebagai kerangka berjalan: `public/index.php`, Core (Router/View/Session/Csrf/Db), middleware, layout shell (head/content/footer identik), + login + beranda — sebagai fondasi pola untuk semua modul.
2. Atau mulai dari **F3 (migrasi DB + perbaikan skema)** lebih dulu bila ingin data layer mantap dulu.
3. Atau buat **proof-of-concept 1 modul end-to-end** (mis. Master User) di atas fondasi, sebagai cetakan untuk modul lain.

> Beri tahu mau mulai dari yang mana — saya rekomendasikan **#1 (scaffold fondasi + shell UI + login + beranda)** agar UI inti langsung terlihat hidup dan pola keamanan terkunci sejak awal.
