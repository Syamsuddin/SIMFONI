# DOKUMENTASI IMPLEMENTASI LHAS
## Laporan Sementara Hasil Evaluasi (LHAS) / Risalah Hasil Audit Kearsipan Internal Sementara (RHAS)

### 1. OVERVIEW

LHAS (Laporan Sementara Hasil Evaluasi) atau RHAS (Risalah Hasil Audit Kearsipan Internal Sementara) adalah bagian integral dari sistem evaluasi kearsipan SIMFONI yang memungkinkan:

- Unit Kearsipan melaporkan hasil evaluasi mandiri
- Auditor melakukan review dan validasi
- Admin/Pengelola membuat laporan konsolidasi
- Generate dokumen formal sesuai template standar

### 2. STRUKTUR DATABASE

#### Tabel `lhas_status`
```sql
- id (PK)
- tahun_id (FK ke tahun)
- opd_id (FK ke opd) 
- user_id (FK ke users)
- catatan_lhas (TEXT)
- status (ENUM: draft, submitted, reviewed, approved, rejected)
- tanggal_submit (DATETIME)
- tanggal_review (DATETIME)
- auditor_id (FK ke users)
- catatan_auditor (TEXT)
- created_at, updated_at
```

#### Tabel `lhas_dokumen` 
```sql
- id (PK)
- lhas_id (FK ke lhas_status)
- nama_file (VARCHAR)
- file_path (VARCHAR)
- ukuran_file (INT)
- tipe_file (VARCHAR)
- keterangan (TEXT)
- uploaded_by (FK ke users)
- created_at
```

### 3. ALUR PROSES LHAS

```
1. Unit Kearsipan mengisi Evaluasi Mandiri
2. Unit Kearsipan menyusun LHAS berdasarkan hasil evaluasi
3. Unit Kearsipan submit LHAS untuk review
4. Auditor mereview LHAS dan memberikan catatan
5. Auditor memberikan skor review untuk setiap instrumen
6. Status LHAS diupdate menjadi 'reviewed'
7. Admin dapat melihat laporan konsolidasi semua LHAS
```

### 4. FILE YANG DIIMPLEMENTASIKAN

#### A. `/page/UK/LHAS.php`
**Fungsi**: Halaman untuk Unit Kearsipan membuat dan submit LHAS
**Fitur**:
- Tampilan formal sesuai template RHAS
- Ringkasan statistik evaluasi mandiri
- Tabel hasil evaluasi per aspek/sub-aspek/instrumen
- Form submit LHAS dengan catatan
- Status tracking LHAS
- Print dan export PDF

#### B. `/page/auditor/LHAS.php`
**Fungsi**: Halaman untuk Auditor mereview LHAS
**Fitur**:
- Daftar LHAS yang perlu direview
- Detail review per LHAS
- Form review per instrumen dengan skor dan catatan
- Catatan auditor keseluruhan
- Status management

#### C. `/page/laporan/LHAS.php`
**Fungsi**: Laporan konsolidasi semua LHAS
**Fitur**:
- Filter berdasarkan tahun, status, OPD
- Statistik umum (total LHAS, status distribution, avg skor)
- Tabel laporan dengan progress tracking
- Ringkasan per aspek evaluasi
- Export Excel dan print functionality

#### D. `/db/lhas_tables.sql`
**Fungsi**: Script database untuk tabel LHAS

### 5. TEMPLATE RHAS YANG DIIMPLEMENTASIKAN

Template mengikuti format standar:
```
RISALAH HASIL AUDIT KEARSIPAN INTERNAL SEMENTARA
(NAMA UNIT KEARSIPAN)
(NAMA PERANGKAT DAERAH)
(TAHUN AUDIT)

NO | ASPEK/PERNYATAAN | KONDISI FAKTUAL | LEVEL | CATATAN TIM PENGAWAS
```

### 6. ASPEK-ASPEK EVALUASI

#### A. ASPEK PENGELOLAAN ARSIP DINAMIS
- Sub-aspek Pengendalian Naskah Dinas
- Sub-aspek Penggunaan
- Sub-aspek Pemeliharaan  
- Sub-aspek Penyusutan

#### B. ASPEK SUMBER DAYA KEARSIPAN
- Sub-aspek SDM Kearsipan
- Sub-aspek Sarana dan Prasarana

### 7. SISTEM LEVEL PENILAIAN

- **Level 0**: Belum memenuhi standar
- **Level 1**: Memenuhi standar minimal
- **Level 2**: Memenuhi standar baik
- **Level 3**: Memenuhi standar sangat baik
- **Level 4**: Memenuhi standar excellent

### 8. STATUS WORKFLOW LHAS

1. **Draft**: LHAS sedang disusun oleh Unit Kearsipan
2. **Submitted**: LHAS telah disubmit untuk review auditor
3. **Reviewed**: LHAS telah direview oleh auditor
4. **Approved**: LHAS telah disetujui (optional)
5. **Rejected**: LHAS ditolak dan perlu revisi (optional)

### 9. INTEGRASI DENGAN SISTEM SIMFONI

#### A. Menu Navigation
LHAS terintegrasi dalam menu:
- UK → LHAS (untuk Unit Kearsipan)
- Auditor → LHAS (untuk Auditor)
- Laporan → LHAS (untuk Admin/Konsolidasi)

#### B. Database Integration
- Menggunakan data dari tabel `jawaban_evaluasi`  
- Terintegrasi dengan master data (opd, users, tahun, instrumen)
- Menggunakan session management untuk akses control

#### C. Jadwal Integration
- LHAS mengikuti jadwal dalam `jadwal_evaluasi`
- Tahap "Penyampaian LHAS" (9-15 September 2025)

### 10. FITUR UTAMA

#### A. Responsive Design
- Mobile-friendly interface
- Print-optimized layout
- Modern Bootstrap styling

#### B. Real-time Features  
- Auto-save functionality
- Progress tracking
- Status notifications

#### C. Security
- Role-based access control
- Input validation
- SQL injection protection

#### D. Export Features
- Print to PDF
- Export to Excel/CSV
- Formal document generation

### 11. INSTALASI DAN SETUP

1. **Jalankan SQL Script**:
   ```sql
   SOURCE /path/to/db/lhas_tables.sql;
   ```

2. **Buat Folder Upload** (jika diperlukan):
   ```bash
   mkdir uploads/lhas
   chmod 755 uploads/lhas
   ```

3. **Update Menu Database** (sudah ada dalam sistem):
   - Menu LHAS sudah terdaftar dalam tabel `menu`

4. **Test Access**:
   - UK: `/page/UK/LHAS.php`
   - Auditor: `/page/auditor/LHAS.php`  
   - Laporan: `/page/laporan/LHAS.php`

### 12. CUSTOMIZATION

#### A. Template Modification
Modifikasi header LHAS di `/page/UK/LHAS.php` line 200-205:
```php
<div class="lhas-title">RISALAH HASIL AUDIT KEARSIPAN INTERNAL SEMENTARA</div>
<div class="lhas-subtitle">(<?= strtoupper(htmlspecialchars($namaOPD)) ?>)</div>
```

#### B. Additional Fields
Tambah field baru di `lhas_status` table dan update form accordingly.

#### C. Notification System
Implementasi notifikasi email saat status LHAS berubah.

### 13. BEST PRACTICES

1. **Backup Database** sebelum implementasi
2. **Test dengan data sample** terlebih dahulu
3. **Validasi permissions** untuk setiap role
4. **Monitor performance** untuk query kompleks
5. **Regular maintenance** untuk cleanup data lama

### 14. TROUBLESHOOTING

#### Error Common:
- **Table not found**: Pastikan SQL script sudah dijalankan
- **Access denied**: Cek role dan permission user
- **Data tidak muncul**: Cek foreign key constraints
- **Export tidak jalan**: Cek JavaScript dan browser compatibility

#### Debug Mode:
Enable error reporting di `/lib/config.php`:
```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

---

**Created**: 2025-08-01  
**Version**: 1.0.0  
**Author**: Diskominfo HSS
