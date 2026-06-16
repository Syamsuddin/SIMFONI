# INDEX — Peta Konteks SIMFONI

Untuk AI: baca ini sebelum task. Muat **hanya** dokumen yang ditunjuk. JANGAN muat semua. Path = `docs/NN_NAME.md`.

## Tier 0 — selalu aktif
`CLAUDE.md` (inti). Jangan baca ulang sumbernya kecuali butuh detail.

## Rute: jenis task → dokumen
| Jenis task | Muat | Catatan |
|---|---|---|
| Fitur baru (vertical slice) | 01,02,03,04,06,07,19,23,24 + **mockup/COMPONENTS.md** | cek 02 dulu; UI wajib ikuti design system |
| Buat/ubah view atau Blade | **mockup/COMPONENTS.md**,08,12 | ⚠️ wajib pakai tokens & pola dari mockup; lihat `mockup/*.html` sebagai referensi visual |
| Instrumen ASKI / bobot | 04,06,07 | invarian Σbobot=1 |
| Mesin skor / predikat | 06,07,13 | skor hanya di ScoringService |
| Tahap / state machine | 06,22,05 | transisi mundur = irreversibel |
| Evaluasi/penilaian (isi/nilai) | 05,06,07,21 | otorisasi kepemilikan + tahap |
| Upload bukti dukung | 07,21,14 | mime+size; storage privat |
| Cetak RHAS/Rekap/Uraian | 06,07,08 | template di resources/views/pdf |
| Ubah skema DB / migrasi | 07,22,13,24 | ⚠️ irreversibel; 22 wajib |
| Perbaikan bug (UI) | 16,18,14,13 + **mockup/COMPONENTS.md** | cocokkan dengan design system |
| Perbaikan bug (non-UI) | 16,18,14,13 | jangan lewat scope bug |
| Perubahan keamanan | 21,20,22,15 | ⚠️ gerbang manusia |
| Observability/logging | 15,14,16 | — |
| Setup lingkungan | 09,10,11,12 | — |
| Rilis | 25,24,22,15 | ⚠️ ikuti 25 berurutan |
| Strategi/scope | 00,01,02,03 | tanpa kode |

## Indeks lengkap

00 Executive Summary · 01 PRD · 02 Scope · 03 Roadmap · 04 Domain Model · 05 User Role · 06 Business Process & Scoring (kanonik skor) · 07 Data Model (kanonik skema) · 08 Architecture · 09 Stack · 10 Dev Env · 11 Commands · 12 Project Structure · 13 Testing · 14 Error Handling · 15 Observability · 16 Debugging Guide · 17 Agent Workflow · 18 Repair Rules · 19 Task Template · 20 Guardrails · 21 Security Rules · 22 Change Policy · 23 Acceptance Criteria · 24 Definition of Done · 25 Release Checklist.

**`mockup/`** — Design system assets (kanonik UI):
`COMPONENTS.md` = design tokens + component snippets (sumber kebenaran UI) · `dashboard.html` `login.html` = referensi layout · `components-showcase.html` = live component demo.

## Aturan emas
1. Ragu? Muat paling sedikit dulu, eskalasi bila kurang.
2. Task irreversibel (migrasi destruktif, transisi mundur, hapus periode, penguncian) → wajib baca 22 + minta konfirmasi.
3. Konflik antar dokumen → berhenti, laporkan, minta keputusan.
4. Patokan selesai = 23 + 24, bukan kesempurnaan.
