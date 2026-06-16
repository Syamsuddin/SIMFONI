# 13 — Testing

Pemilik strategi tes. Perintah di `docs/11`; kriteria terima di `docs/23`.

## Jenis & Cakupan
- **Unit test** untuk logika domain murni — terutama `ScoringService`.
- **Feature test** untuk alur kritikal end-to-end.

## Wajib Dites (kritikal)
1. **ScoringService** — verifikasi kaskade berbobot (`docs/06`) dengan kasus angka:
   - peta level→skor (1→20 … 5→100),
   - `nilai_tertimbang_sub_aspek = (nilai/standar)×bobot×100`,
   - N/A dikecualikan dari nilai & standar,
   - invarian Σbobot=1 → `nilai_total` ≤ 100,
   - pemetaan predikat di tiap ambang (mis. 90.01→AA, 70.0→B, 30.0→D).
2. **Transisi 6 tahap** — guard menolak transisi bila syarat belum terpenuhi; transisi mundur & penguncian menuntut konfirmasi (`docs/22`).
3. **Otorisasi kepemilikan** — operator OPD-A tidak bisa baca/tulis unit/bukti OPD-B; auditor tidak bisa menilai OPD yang tak ditugaskan (`docs/21`).
4. **Upload bukti** — tolak mime selain pdf/jpg/png dan ukuran > 5 MB.

## Perintah
`php artisan test` (semua), `php artisan test --filter=ScoringServiceTest` (skor). Lihat `docs/11`.

Definition of Done menuntut tes hijau (`docs/24`).
