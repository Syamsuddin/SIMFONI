/**
 * DOKUMENTASI MAPPING KOLOM RHAS vs DATABASE
 * ==========================================
 * 
 * Filename: RHAS_Column_Mapping.md
 * Purpose: Dokumentasi mapping kolom tabel RHAS dengan field database
 * Created: 2025-08-01
 * 
 */

## MAPPING KOLOM RHAS

### 1. KOLOM "ASPEK/PERNYATAAN"
- **Source:** `instrumen.pernyataan` (tabel SQL)
- **Description:** Berisi teks pernyataan evaluasi dari tabel instrumen
- **Usage:** Menampilkan pertanyaan/pernyataan yang dievaluasi

### 2. KOLOM "KONDISI FAKTUAL" 
- **Source:** `pilihan_jawaban.deskripsi` (tabel SQL)
- **Description:** Berisi deskripsi kondisi berdasarkan pilihan jawaban yang dipilih
- **Usage:** Menjelaskan kondisi faktual berdasarkan skor yang dipilih
- **Join:** `pilihan_jawaban.instrumen_id = instrumen.id AND pilihan_jawaban.nilai = jawaban_evaluasi.skor_mandiri`

### 3. KOLOM "LEVEL"
- **RHAS (Risalah Hasil Audit Sementara):**
  - **Source:** `jawaban_evaluasi.skor_mandiri` 
  - **Description:** Skor dari evaluasi mandiri (self-assessment)
  - **Range:** Biasanya 1-5 atau 0-4 tergantung skala penilaian

- **LAKI (Laporan Akhir Kegiatan Internal) - FUTURE:**
  - **Source:** `jawaban_evaluasi.skor_final`
  - **Description:** Skor final setelah review dan validasi auditor
  - **Range:** Sama dengan skor_mandiri, tapi sudah diverifikasi

### 4. KOLOM "CATATAN TIM PENGAWAS"
- **Source:** `jawaban_evaluasi.catatan_review_mandiri`
- **Description:** Catatan dari tim pengawas/auditor pada evaluasi mandiri
- **Usage:** Feedback, rekomendasi, atau penjelasan dari auditor

## IMPLEMENTASI SQL QUERY

```sql
SELECT 
    i.pernyataan,                    -- ASPEK/PERNYATAAN
    pj.deskripsi,                    -- KONDISI FAKTUAL
    je.skor_mandiri,                 -- LEVEL (untuk RHAS)
    je.skor_final,                   -- LEVEL (untuk LAKI - future)
    je.catatan_review_mandiri        -- CATATAN TIM PENGAWAS
FROM instrumen i 
LEFT JOIN jawaban_evaluasi je ON i.id = je.instrumen_id 
LEFT JOIN pilihan_jawaban pj ON pj.instrumen_id = i.id 
    AND pj.nilai = je.skor_mandiri   -- Join berdasarkan skor yang dipilih
WHERE i.tahun_id = ? AND i.tipe = ? AND i.aktif = 1
ORDER BY i.urutan ASC, i.kode ASC
```

## PERBEDAAN RHAS vs LAKI

| Aspek | RHAS | LAKI (Future) |
|-------|------|---------------|
| **Level Source** | `skor_mandiri` | `skor_final` |
| **Status** | Sementara | Final |
| **Review** | Self-assessment | Auditor-validated |
| **Purpose** | Laporan progress | Laporan final |

## NOTES
- RHAS menggunakan `skor_mandiri` karena sifatnya "sementara" 
- LAKI akan menggunakan `skor_final` setelah validasi auditor
- Kolom `pilihan_jawaban.deskripsi` memberikan konteks kondisi faktual
- Join dengan pilihan_jawaban berdasarkan nilai skor yang dipilih

## FILE TERKAIT
- `/page/UK/RHAS.php` - Implementasi RHAS Unit Kearsipan
- `/page/UP/RHAS.php` - Implementasi RHAS Unit Pengolah  
- `/inc/css/simfoni.css` - Styling untuk tabel RHAS
- `/db/simfoni.sql` - Schema database dengan tabel terkait
