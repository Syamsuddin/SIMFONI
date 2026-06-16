# 24 — Definition of Done

Pemilik DoD universal. Berlaku untuk SETIAP task sebelum dianggap selesai:

- [ ] Kriteria terima fitur terkait terpenuhi (`docs/23`).
- [ ] Seluruh tes hijau (`php artisan test`, lihat `docs/13`/`docs/11`).
- [ ] Tidak ada regresi pada alur lain.
- [ ] Sesuai konvensi struktur & penamaan (`docs/12`); logika tidak di Controller.
- [ ] Tidak melanggar guardrail (`docs/20`) maupun aturan keamanan (`docs/21`).
- [ ] Perubahan irreversibel telah melewati gerbang konfirmasi (`docs/22`).
- [ ] Aksi penting tercatat di log bila relevan (`docs/15`).
