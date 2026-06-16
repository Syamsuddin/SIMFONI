# 18 — Repair Rules

Pemilik aturan perbaikan bug.

## Alur
1. **Reproduksi** dulu (tulis tes gagal yang menangkap bug bila memungkinkan).
2. Temukan **akar masalah**, bukan gejala.
3. Lakukan **perbaikan minimal** yang menyelesaikan akar masalah.
4. Jalankan tes regresi (`docs/13`); pastikan tak ada yang rusak.

## Larangan
- **Jangan melebihi scope bug**: tidak menambah fitur atau merapikan kode tak terkait dalam PR perbaikan.
- **Jangan refactor luas** tanpa izin eksplisit.
- Jangan menyentuh `ScoringService` atau `PeriodeStateMachine` tanpa menambah/menjalankan tesnya.
