# 📚 Manual Book SIMFONI ARSIP

## 🎯 Tentang Manual Book

Manual Book ini adalah panduan lengkap penggunaan aplikasi **SIMFONI ARSIP v2.2** (Sistem Informasi Monitoring dan Evaluasi Kearsipan) yang ditujukan untuk semua pengguna sistem.

## 📖 Format Dokumen

Manual Book tersedia dalam format:

1. **📝 Markdown** - `docs/MANUAL_BOOK_SIMFONI.md`
2. **📄 PDF** - `docs/MANUAL_BOOK_SIMFONI.pdf` (setelah di-generate)

## 🚀 Cara Generate PDF

### Metode 1: Menggunakan Script Otomatis

```bash
# Jalankan script generator
chmod +x generate-manual-pdf.sh
./generate-manual-pdf.sh
```

### Metode 2: Menggunakan Pandoc (Manual)

```bash
# Install pandoc terlebih dahulu
# macOS: brew install pandoc wkhtmltopdf
# Ubuntu: sudo apt-get install pandoc wkhtmltopdf

# Generate PDF
pandoc docs/MANUAL_BOOK_SIMFONI.md \
    -o docs/MANUAL_BOOK_SIMFONI.pdf \
    --pdf-engine=wkhtmltopdf \
    --css=inc/css/pdf-style.css \
    --toc \
    --toc-depth=3 \
    --number-sections \
    -V geometry:margin=2cm \
    --metadata title="Manual Book SIMFONI ARSIP v2.2"
```

### Metode 3: Online Converter

Jika tidak bisa install tools, gunakan online converter:

1. **Markdown to PDF**: https://www.markdowntopdf.com/
2. **MD2PDF**: https://md2pdf.netlify.app/
3. **Dillinger**: https://dillinger.io/ (export ke PDF)

Upload file `docs/MANUAL_BOOK_SIMFONI.md` ke salah satu service di atas.

## 📋 Isi Manual Book

Manual book mencakup panduan lengkap:

### 🔐 Akses & Login
- Persyaratan sistem
- Proses login
- Troubleshooting login

### 🏠 Dashboard & Navigasi
- Tampilan beranda
- Menu navigasi per role
- Quick actions

### 👥 Manajemen Master Data (Admin)
- Master pengguna
- Master tahun
- Master OPD
- Master Unit Kearsipan
- Master Unit Pengolah

### 📝 Evaluasi UK & UP
- Data umum
- Evaluasi mandiri
- Monitoring status

### 🔍 Modul Auditor
- Review evaluasi
- Membuat RHAS
- Generate laporan

### 📊 Laporan & Analytics
- Jenis laporan
- Export ke PDF/Excel
- Analisis data

### ⚙️ Pengaturan
- Profil pengguna
- Ganti password
- Konfigurasi sistem

### ❓ FAQ & Troubleshooting
- Pertanyaan umum
- Error handling
- Tips optimasi

## 🎨 Styling PDF

File CSS untuk styling PDF: `inc/css/pdf-style.css`

Fitur styling:
- ✅ Header & footer otomatis
- ✅ Numbering halaman
- ✅ Table of contents
- ✅ Typography yang rapi
- ✅ Color coding sections
- ✅ Print-optimized layout

## 📱 Akses Online

Manual book bisa diakses langsung di GitHub:

```
https://github.com/Syamsuddin/simfoni/blob/main/docs/MANUAL_BOOK_SIMFONI.md
```

## 🔄 Update Manual

Untuk update manual book:

1. Edit file `docs/MANUAL_BOOK_SIMFONI.md`
2. Re-generate PDF dengan script
3. Commit & push ke repository

## 📞 Dukungan

Jika ada pertanyaan tentang manual book:

**Tim Dokumentasi SIMFONI**  
📧 support@simfoni.go.id  
📱 WhatsApp: +62 812-3456-7890  

## 📄 Lisensi

Manual book ini adalah bagian dari sistem SIMFONI ARSIP v2.2.  
© 2025 Pemerintah Daerah - Tim Pengembang SIMFONI

---

**Status:** ✅ Ready for production  
**Version:** 2.2  
**Last Updated:** 15 Agustus 2025
