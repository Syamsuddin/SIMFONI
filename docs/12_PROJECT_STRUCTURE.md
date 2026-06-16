# 12 — Project Structure

Pemilik struktur folder & konvensi penamaan.

## Pohon (tingkat penting)
```
app/
  Http/Controllers/      # tipis, per modul
  Http/Requests/         # Form Request (validasi)
  Policies/              # otorisasi per peran + kepemilikan
  Models/                # Eloquent (skema: docs/07)
  Services/              # ScoringService, RhasPdfService, BuktiDukungStorage
  StateMachines/         # PeriodeStateMachine
database/
  migrations/
  seeders/               # InstrumenAskiSeeder, dst.
resources/
  views/                 # Blade + AdminLTE
  views/pdf/             # template RHAS, Rekapitulasi, Uraian
  js/                    # Vanilla JS (ES modules)
routes/web.php
tests/Feature/  tests/Unit/
storage/app/private/bukti/  # bukti dukung (privat)
```

## Konvensi
- Model `PascalCase` tunggal (`JawabanPernyataan`); tabel `snake_case` jamak.
- Kolom `snake_case`; enum sesuai `docs/07`.
- **Logika bisnis di Service/Action, bukan Controller** (lihat `docs/08`).
- Perhitungan skor HANYA di `ScoringService`.
- Template PDF di `resources/views/pdf/`.
