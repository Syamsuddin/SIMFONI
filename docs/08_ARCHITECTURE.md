# 08 — Architecture

Pemilik pola arsitektur. Stack & versi di `docs/09_STACK.md`; struktur folder di `docs/12_PROJECT_STRUCTURE.md`.

## Pola
Monolit modular berlapis Laravel:
`Route → Controller (tipis) → Form Request (validasi) → Service/Action (logika) → Eloquent Model → DB`.
View: Blade + AdminLTE. Controller TIDAK memuat logika bisnis atau perhitungan.

## Lapisan & Tanggung Jawab
| Lapisan | Tanggung jawab |
|---|---|
| Controller | Terima request, delegasi ke Service, kembalikan response/view |
| Form Request | Validasi & otorisasi dasar (lihat `docs/21`) |
| Policy | Otorisasi per peran + per kepemilikan unit/OPD |
| Service/Action | Logika domain & orkestrasi |
| Model | Akses data + relasi (skema di `docs/07`) |

## Service Inti (isolasi sengaja)
- **`ScoringService`** — implementasi tunggal algoritma kaskade berbobot (`docs/06`). Tidak ada perhitungan skor di tempat lain. Wajib unit-test (`docs/13`).
- **`PeriodeStateMachine`** — validasi & eksekusi transisi 6 tahap + guard. Satu-satunya jalur ubah `periode_evaluasi.status`.
- **`RhasPdfService`** — render RHAS/Rekapitulasi/Uraian via DomPDF dari data + `hasil_evaluasi`.
- **`BuktiDukungStorage`** — simpan/ambil file privat, cegah akses lintas-OPD (`docs/21`).

## Keputusan Arsitektural Kunci (+ alasan)
1. **Scoring diisolasi di satu service** — karena salah hitung = salah predikat seluruh OPD; satu sumber + tes mengunci kebenaran.
2. **Transisi tahap hanya lewat state machine** — mencegah status berpindah tanpa guard; transisi mundur diperlakukan irreversibel (`docs/22`).
3. **Empat kolom pilihan per jawaban** (bukan tabel histori generik) — menjaga jejak 4 tahap tetap eksplisit & query sederhana.
4. **Bukti dukung di storage privat** (bukan `public/`) — diakses via route ber-otorisasi, mencegah kebocoran lintas-OPD.
5. **Bobot di DB, bukan kode** — UK ≠ UP dan bisa berubah antar tahun; instrumen ber-versi.
