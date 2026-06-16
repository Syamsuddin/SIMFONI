# CLAUDE.md

File ini selalu aktif. Untuk hal di luar ini → buka `INDEX.md`.

## Proyek
**SIMFONI** — Sistem Informasi Monitoring dan Evaluasi Kearsipan Daerah. Siklus audit kearsipan internal OPD, tahunan, 6 tahap, instrumen ASKI berbukti dukung. Detail: `docs/00_EXECUTIVE_SUMMARY.md`. Scope: `docs/02_SCOPE.md`.

## Status saat ini

**Semua fase (F1–F8) selesai.** Laravel 12 — full-stack implementasi lengkap. F1: auth + RBAC. F2: Periode + StateMachine + penugasan. F3: Instrumen ASKI. F4: Evaluasi Mandiri. F5: Penilaian Mandiri + RHAS Sementara. F6: ScoringService kaskade berbobot. F7: Evaluasi/Penilaian Final + RHAS Final + Rekapitulasi + Uraian PDF. F8: Finalisasi (kunci periode, snapshot HasilEvaluasi, dashboard rekap, guard penuh 6 tahap). **115 tests passing.**

**Desain UI:** Mockup HTML interaktif tersedia di `mockup/` — Proposal 2 "Modern Government" (Flat Design + Professional Blue). Lihat `mockup/README.md` untuk detail.

## Prinsip kerja agen (non-negotiable)
1. Friksi sebanding irreversibilitas.
2. Lapisan deterministik (validasi, constraint, tes) di bawah penalaran AI.
3. Human-in-the-loop untuk high-stakes: migrasi destruktif, transisi tahap mundur, penguncian periode (`docs/22`).
4. Jangan refactor keputusan yang disengaja diam-diam.
5. Hormati scope (`docs/02`); out-of-scope → berhenti & tanya.

## Stack (sumber: docs/09)
PHP 8.3 / Laravel 12 · MySQL 8 · Bootstrap 5.3 · Vanilla JS · PDF DomPDF · Nginx/Ubuntu. **Terlarang: jQuery, Tailwind.**

## Design system — Modern Government (sumber kebenaran: `mockup/`)

Setiap kali membuat atau mengubah view/Blade/HTML, **wajib baca `mockup/COMPONENTS.md`** untuk tokens, class names, dan pola komponen. Jangan mengarang warna, font, atau spacing sendiri.

- **Warna:** CSS variables — `--primary: #2563EB`, `--bg-main: #F8FAFC`, dll. Lihat section "Design Tokens" di `mockup/COMPONENTS.md`.
- **Font:** Fira Sans (Google Fonts). Heading 600–700, body 400–500.
- **Komponen:** KPI card, form floating-label, badge-status, table hover, alert — semua sudah terdokumentasi dengan code snippet siap pakai.
- **Icons:** Bootstrap Icons saja (`bi bi-*`). Tanpa emoji sebagai ikon fungsional.
- **Layout:** Horizontal top navbar, tanpa sidebar. Grid responsive `col-12 col-md-6 col-lg-3`. Card `border-0 shadow-sm`, `border-radius: 8px`.
- **Referensi visual:** `mockup/dashboard.html` (dashboard), `mockup/login.html` (auth), `mockup/components-showcase.html` (live demo).

Saat convert ke Blade: pecah navbar ke `layouts/app.blade.php`, gunakan `@yield`/`@section`, pertahankan class & variabel CSS dari mockup.

## Struktur & konvensi (sumber: docs/12)
Controller tipis → logika di Service/Action. **Skor HANYA di `ScoringService`.** Status periode HANYA via `PeriodeStateMachine`. Bukti dukung di storage privat.

## Perintah (saat kode tersedia; sumber: docs/11)

`php artisan migrate --seed` · `php artisan test` · `php artisan test --filter=ScoringServiceTest` · `npm run build` · `php artisan migrate --pretend` (cek migrasi ⚠️)

**Untuk dokumentasi:**
Validasi struktur: `ls docs/*.md | wc -l` (harus 26) · Cek referensi: `grep -r "docs/[0-9]" docs/ *.md`

## Guardrail inti (penuh: docs/20, 21, 22)

Tanpa rahasia hard-code · jangan nonaktifkan validasi/otorisasi · jangan hitung skor di luar ScoringService · jangan ubah status tahap di luar state machine · bukti bukan di public/ · tanpa jQuery/Tailwind · **UI: jangan pakai warna/font/spacing di luar design tokens `mockup/COMPONENTS.md`**.

## Algoritma skor (KANONIK: docs/06 — jangan duplikasi)
Level 1–5 → 20/40/60/80/100. Kaskade berbobot 2 tingkat (sub-aspek dalam aspek, aspek dalam total), N/A dikecualikan, predikat AA…D. Tabel Excel 0–4 USANG.

## Alur per-task (penuh: docs/17, 19)

Baca INDEX → muat dokumen relevan → konfirmasi scope → vertical slice (`docs/03`) → tes (`docs/13`) → DoD (`docs/24`).

**Selama fase dokumentasi:** Revisi dokumen = ubah satu sumber kebenaran, lalu cari-ganti referensi di dokumen lain. Jangan duplikasi fakta lintas file.

## Definisi selesai (ringkas; penuh: docs/24)
Kriteria terima terpenuhi · tes hijau · tanpa regresi · sesuai konvensi · tak melanggar guardrail.

## Struktur dokumentasi

00–03: Strategi & scope · 04–07: Domain, data, proses (kanonik) · 08–12: Arsitektur & setup · 13–16: Testing & debugging · 17–19: Panduan agen · 20–25: Guardrail & rilis.

**`mockup/`** — aset design system (WAJIB dibaca saat coding UI):
`COMPONENTS.md` (tokens + snippets) · `components-showcase.html` (live demo) · `dashboard.html` · `login.html`.

## Untuk apa pun di luar ini → INDEX.md
