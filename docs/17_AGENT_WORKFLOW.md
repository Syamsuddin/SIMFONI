# 17 — Agent Workflow

Diturunkan. Cara agen (Claude Code) mengerjakan satu task.

1. **Baca `CLAUDE.md` lalu `INDEX.md`** → tentukan jenis task → muat hanya dokumen yang ditunjuk.
2. Konfirmasi scope di `docs/02`. Bila menyentuh out-of-scope → berhenti & tanya.
3. Rencanakan singkat. Untuk task **irreversibel** (lihat `docs/22`) → tampilkan rencana & minta konfirmasi manusia sebelum eksekusi.
4. Implementasi sebagai **vertical slice** kecil sesuai fase `docs/03`.
5. Taruh logika di Service/Action, bukan Controller (`docs/08`/`docs/12`). Perhitungan skor hanya di `ScoringService`.
6. Tulis/jalankan tes (`docs/13`). Tangani error sesuai `docs/14`.
7. Verifikasi terhadap kriteria terima (`docs/23`) dan Definition of Done (`docs/24`).
