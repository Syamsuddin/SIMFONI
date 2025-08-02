# RHAS Database Structure & Implementation Guide

## Overview
RHAS (Risalah Hasil Audit Kearsipan Internal Sementara) adalah laporan sementara yang merangkum hasil evaluasi mandiri untuk Unit Kearsipan (UK) dan Unit Pengolah (UP).

## Database Column Mapping

### RHAS Table Structure
| No | Column Header | Database Source | SQL Field | Description |
|----|---------------|----------------|-----------|-------------|
| 1  | NO | - | Auto-increment | Nomor urut instrumen |
| 2  | **ASPEK/PERNYATAAN** | `instrumen` | `pernyataan` | Teks pernyataan evaluasi |
| 3  | **KONDISI FAKTUAL** | `pilihan_jawaban` | `deskripsi` | Deskripsi kondisi berdasarkan skor |
| 4  | **LEVEL** | `jawaban_evaluasi` | `skor_mandiri` (RHAS) / `skor_final` (LAKI) | Nilai/skor evaluasi |
| 5  | **CATATAN TIM PENGAWAS** | `jawaban_evaluasi` | `catatan_review_mandiri` | Feedback dari auditor |

### SQL Query Pattern
```sql
SELECT 
    i.id, i.kode, i.aspek, i.sub_aspek,
    i.pernyataan,                    -- ASPEK/PERNYATAAN
    i.definisi,
    je.skor_mandiri,                 -- LEVEL (RHAS)
    je.skor_final,                   -- LEVEL (LAKI - future)
    je.skor_review_mandiri,
    je.catatan_review_mandiri,       -- CATATAN TIM PENGAWAS
    pj.label, 
    pj.deskripsi,                    -- KONDISI FAKTUAL
    pj.nilai,
    je.updated_at as tanggal_jawab
FROM instrumen i 
LEFT JOIN jawaban_evaluasi je ON i.id = je.instrumen_id 
    AND je.tahun_id = ? AND je.user_id = ?
LEFT JOIN pilihan_jawaban pj ON pj.instrumen_id = i.id 
    AND pj.nilai = je.skor_mandiri   -- Join by selected score
WHERE i.tahun_id = ? AND i.tipe = ? AND i.aktif = 1
ORDER BY i.urutan ASC, i.kode ASC
```

## Key Differences: RHAS vs LAKI

| Aspect | RHAS (Current) | LAKI (Future) |
|--------|----------------|---------------|
| **Full Name** | Risalah Hasil Audit Kearsipan Internal Sementara | Laporan Akhir Kegiatan Internal |
| **Status** | Temporary/Sementara | Final |
| **Level Source** | `jawaban_evaluasi.skor_mandiri` | `jawaban_evaluasi.skor_final` |
| **Data Source** | Self-assessment (evaluasi mandiri) | Auditor-validated |
| **Purpose** | Progress report, interim findings | Final audit report |
| **Review Stage** | Pre-audit validation | Post-audit completion |

## Implementation Files

### Core RHAS Files
- `/page/UK/RHAS.php` - Unit Kearsipan RHAS
- `/page/UP/RHAS.php` - Unit Pengolah RHAS
- `/inc/css/simfoni.css` - RHAS styling (centralized)

### Database Files
- `/db/simfoni.sql` - Main database schema
- `/db/schema_improvements.sql` - Additional improvements

### Documentation
- `/docs/RHAS_Column_Mapping.md` - Detailed column mapping
- `README_RHAS.md` - This developer guide

## CSS Classes & Styling

### UK RHAS (Blue Theme)
```css
.statistik-box.uk     /* Blue gradient statistics box */
.aspek-header.uk      /* Blue aspect headers */
.sub-aspek-header.uk  /* Blue sub-aspect styling */
```

### UP RHAS (Green Theme)
```css
.statistik-box.up     /* Green gradient statistics box */
.aspek-header.up      /* Green aspect headers */
.sub-aspek-header.up  /* Green sub-aspect styling */
```

### Common RHAS Elements
```css
.rhas-container       /* Main document container */
.rhas-header          /* Document header */
.level-badge          /* Score/level indicators */
.no-print             /* Elements hidden in print */
```

## Data Flow

1. **Evaluasi Mandiri** → User fills self-assessment
2. **jawaban_evaluasi** → Stores user responses with `skor_mandiri`
3. **RHAS Generation** → Pulls data using `skor_mandiri` for temporary report
4. **Auditor Review** → Auditor adds `catatan_review_mandiri`
5. **LAKI (Future)** → Uses `skor_final` for final validated report

## Developer Notes

### Adding New RHAS Types
1. Create new PHP file in `/page/{TYPE}/RHAS.php`
2. Add corresponding CSS classes in `simfoni.css`
3. Update database `i.tipe` filter in query
4. Create appropriate color scheme

### Database Considerations
- Always use LEFT JOIN to show all instruments even if not answered
- Filter by `i.aktif = 1` to show only active instruments
- Order by `i.urutan ASC, i.kode ASC` for consistent display
- Use parameterized queries for security

### Print Optimization
- Use `.no-print` class for screen-only elements
- RHAS documents are designed to be printer-friendly
- Statistics boxes convert to black/white in print mode
- Proper page breaks and margins maintained

## Troubleshooting

### Common Issues
1. **Empty KONDISI FAKTUAL**: Check `pilihan_jawaban` table has entries for all `instrumen.id`
2. **Missing LEVEL**: Ensure `jawaban_evaluasi.skor_mandiri` is populated
3. **No Statistics**: Verify query parameters (`tahun_id`, `user_id`, `tipe`)

### Query Debugging
```sql
-- Check if instruments exist
SELECT COUNT(*) FROM instrumen WHERE tahun_id = ? AND tipe = ? AND aktif = 1;

-- Check if answers exist
SELECT COUNT(*) FROM jawaban_evaluasi WHERE tahun_id = ? AND user_id = ?;

-- Check pilihan_jawaban completeness
SELECT i.id, i.kode, COUNT(pj.id) as pilihan_count 
FROM instrumen i 
LEFT JOIN pilihan_jawaban pj ON i.id = pj.instrumen_id 
WHERE i.tahun_id = ? AND i.tipe = ? 
GROUP BY i.id;
```
