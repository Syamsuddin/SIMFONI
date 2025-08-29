# 📚 MANUAL BOOK SIMFONI ARSIP
## Sistem Informasi Monitoring dan Evaluasi Kearsipan

---

**Versi:** 2.2  
**Tanggal:** 15 Agustus 2025  
**Penulis:** Tim Pengembang SIMFONI  
**Organisasi:** Pemerintah Daerah  

---

## 📋 DAFTAR ISI

1. [Pendahuluan](#1-pendahuluan)
2. [Persiapan dan Login](#2-persiapan-dan-login)
3. [Dashboard Beranda](#3-dashboard-beranda)
4. [Manajemen Master Data](#4-manajemen-master-data)
5. [Evaluasi Unit Kearsipan (UK)](#5-evaluasi-unit-kearsipan-uk)
6. [Evaluasi Unit Pengolah (UP)](#6-evaluasi-unit-pengolah-up)
7. [Modul Auditor](#7-modul-auditor)
8. [Laporan dan RHAS](#8-laporan-dan-rhas)
9. [Pengaturan Sistem](#9-pengaturan-sistem)
10. [Bantuan dan Dokumentasi](#10-bantuan-dan-dokumentasi)
11. [FAQ dan Troubleshooting](#11-faq-dan-troubleshooting)

---

## 1. PENDAHULUAN

### 1.1 Apa itu SIMFONI ARSIP?

SIMFONI (Sistem Informasi Monitoring dan Evaluasi Kearsipan) adalah aplikasi web yang dirancang untuk membantu pemerintah daerah dalam melakukan monitoring dan evaluasi kearsipan secara digital. Sistem ini mendukung manajemen multi-role dengan pembagian akses yang jelas untuk setiap jenis pengguna.

### 1.2 Fitur Utama

- ✅ **Multi-Role Management**: Admin, Auditor, Unit Kearsipan, Unit Pengolah
- ✅ **Evaluasi Digital**: Form evaluasi terintegrasi dengan sistem penilaian
- ✅ **Dashboard Modern**: Interface yang responsif dan user-friendly
- ✅ **Laporan RHAS**: Generate laporan Risalah Hasil Audit Kearsipan
- ✅ **Master Data Management**: Kelola OPD, pengguna, jadwal, dan instrumen evaluasi

### 1.3 Jenis Pengguna

1. **Admin**: Akses penuh sistem, kelola master data
2. **Auditor**: Lakukan audit dan evaluasi
3. **Unit Kearsipan (UK)**: Input data dan evaluasi mandiri
4. **Unit Pengolah (UP)**: Input data unit pengolah arsip

---

## 2. PERSIAPAN DAN LOGIN

### 2.1 Persyaratan Sistem

**Browser yang Didukung:**
- Google Chrome (Recommended) ≥ 90
- Mozilla Firefox ≥ 88
- Microsoft Edge ≥ 90
- Safari ≥ 14

**Koneksi Internet:**
- Minimum: 1 Mbps
- Recommended: 5 Mbps untuk performa optimal

### 2.2 Mengakses Aplikasi

1. **Buka browser** yang didukung
2. **Ketik URL** aplikasi di address bar:
   ```
   http://[server-address]/simfoni
   ```
3. **Tekan Enter** untuk mengakses halaman login

### 2.3 Proses Login

#### Langkah-langkah Login:

1. **Masukkan Username**
   - Ketik username yang telah diberikan admin
   - Username bersifat case-sensitive

2. **Masukkan Password**
   - Ketik password yang sesuai
   - Password default untuk user baru: `rahasia123`

3. **Klik Tombol Login**
   - Tombol berwarna biru "Login"
   - Atau tekan Enter setelah mengisi form

#### Pesan Error Login:

| Error | Penyebab | Solusi |
|-------|----------|--------|
| "Username atau password salah" | Kredensial tidak valid | Periksa kembali username/password |
| "User tidak aktif" | Account di-nonaktifkan | Hubungi administrator |
| "Database error" | Masalah koneksi | Hubungi IT support |

### 2.4 Lupa Password

1. **Hubungi Administrator** untuk reset password
2. **Password akan direset** ke default: `rahasia123`
3. **Ganti password** setelah login pertama kali

---

## 3. DASHBOARD BERANDA

### 3.1 Tampilan Beranda

Setelah login berhasil, Anda akan diarahkan ke **Dashboard Beranda** yang menampilkan:

#### Hero Section
- **Selamat datang** dengan nama pengguna
- **Role/Level** akses pengguna
- **Informasi sistem** versi 2.2

#### Card Information
1. **Total OPD**: Jumlah Organisasi Perangkat Daerah
2. **Total UK**: Jumlah Unit Kearsipan
3. **Total UP**: Jumlah Unit Pengolah
4. **Total User**: Jumlah pengguna sistem

#### Quick Actions
- **Akses cepat** ke menu yang sering digunakan
- **Notifikasi** tugas atau evaluasi pending
- **Status evaluasi** terkini

### 3.2 Navigasi Menu

#### Menu Utama (berdasarkan role):

**Admin:**
- 🏠 Beranda
- 👥 Master Data
- 📋 Evaluasi
- 📊 Laporan
- ⚙️ Pengaturan

**Auditor:**
- 🏠 Beranda
- 📋 Data Umum
- 📝 RHAS
- 📊 Laporan

**Unit Kearsipan:**
- 🏠 Beranda
- 📋 Data Umum
- 📝 Evaluasi Mandiri
- 📊 RHAS

**Unit Pengolah:**
- 🏠 Beranda
- 📋 Data Umum
- 📝 Evaluasi Mandiri

---

## 4. MANAJEMEN MASTER DATA

**(Khusus Admin)**

### 4.1 Master Pengguna

#### Menambah Pengguna Baru:

1. **Akses Menu** → Master Data → Master Pengguna
2. **Klik Tombol "Tambah"**
3. **Isi Form:**
   - Username (unik)
   - Nama Lengkap
   - Level/Role
   - Status (Aktif/Nonaktif)
4. **Klik "Simpan"**

#### Mengedit Pengguna:

1. **Cari pengguna** di tabel
2. **Klik tombol "Ubah"**
3. **Edit informasi** yang diperlukan
4. **Klik "Simpan"**

#### Reset Password:

1. **Klik tombol "Reset Password"** pada user
2. **Konfirmasi** reset password
3. **Password direset** ke `rahasia123`

### 4.2 Master Tahun

#### Mengelola Tahun Evaluasi:

1. **Akses Menu** → Master Data → Master Tahun
2. **Tambah tahun baru:**
   - Klik "Tambah"
   - Masukkan tahun (format: YYYY)
   - Status default: Tidak Aktif

3. **Mengaktifkan tahun:**
   - Klik tombol "Tidak Aktif" → "Aktif"
   - Hanya 1 tahun yang boleh aktif
   - Tahun aktif berlaku untuk seluruh evaluasi

### 4.3 Master OPD

#### Mengelola Organisasi Perangkat Daerah:

1. **Akses Menu** → Master Data → Master OPD
2. **Tambah OPD:**
   - Nama OPD (lengkap)
   - Singkatan
   - Alamat
3. **Kelola Unit:**
   - Klik badge jumlah UK/UP
   - Lihat detail unit per OPD

### 4.4 Master Unit Kearsipan

#### Mengelola UK:

1. **Akses menu** Master UK
2. **Filter berdasarkan tahun** aktif
3. **Tambah instrumen evaluasi:**
   - Kode instrumen
   - Aspek evaluasi
   - Sub aspek
   - Pernyataan
   - Pilihan jawaban (a-e)
   - Definisi operasional

### 4.5 Master Unit Pengolah

Serupa dengan Master UK, namun khusus untuk Unit Pengolah Arsip.

---

## 5. EVALUASI UNIT KEARSIPAN (UK)

### 5.1 Data Umum UK

#### Mengisi Data Umum:

1. **Login sebagai UK** atau Admin
2. **Menu** → Data Umum
3. **Isi form data:**
   - Informasi OPD
   - Informasi UK
   - Penanggung jawab
   - Periode evaluasi

#### Field yang Wajib Diisi:

- ✅ Nama OPD
- ✅ Nama Unit Kearsipan
- ✅ Penanggung Jawab
- ✅ Kontak/Telepon
- ✅ Alamat lengkap
- ✅ Tahun evaluasi

### 5.2 Evaluasi Mandiri UK

#### Proses Evaluasi:

1. **Akses Menu** → Evaluasi Mandiri
2. **Pilih instrumen** evaluasi
3. **Jawab setiap pertanyaan:**
   - Baca pernyataan dengan teliti
   - Pilih jawaban yang sesuai (a, b, c, d, e)
   - Lihat nilai setiap pilihan
4. **Simpan progress** secara berkala
5. **Submit evaluasi** setelah selesai

#### Tips Mengisi Evaluasi:

- 📖 **Baca definisi operasional** untuk pemahaman yang tepat
- 🤔 **Pilih jawaban yang paling sesuai** dengan kondisi sebenarnya
- 💾 **Simpan berkala** untuk menghindari kehilangan data
- ✅ **Review sebelum submit** untuk memastikan kelengkapan

### 5.3 Monitoring Status

#### Cek Status Evaluasi:

1. **Dashboard UK** menampilkan progress
2. **Status yang mungkin:**
   - 🟡 **Draft**: Sedang dikerjakan
   - 🟢 **Submitted**: Sudah diserahkan
   - 🔵 **Reviewed**: Sudah direview auditor
   - ✅ **Completed**: Evaluasi selesai

---

## 6. EVALUASI UNIT PENGOLAH (UP)

### 6.1 Data Umum UP

Proses serupa dengan UK, namun fokus pada data Unit Pengolah:

- **Informasi UP** dalam OPD
- **Jenis arsip** yang dikelola
- **Penanggung jawab UP**
- **Fasilitas kearsipan**

### 6.2 Evaluasi Mandiri UP

#### Instrumen Evaluasi UP meliputi:

1. **Pengelolaan Arsip Inaktif**
2. **Pemeliharaan Arsip**
3. **Layanan Arsip**
4. **SDM Kearsipan**
5. **Sarana Prasarana**

---

## 7. MODUL AUDITOR

### 7.1 Akses Auditor

#### Login sebagai Auditor:

1. **Username/password** auditor
2. **Menu yang tersedia:**
   - Data Umum (readonly)
   - RHAS (create/edit)
   - Laporan

### 7.2 Membuat RHAS

#### Langkah Membuat RHAS:

1. **Akses Menu** → RHAS
2. **Pilih OPD** yang akan diaudit
3. **Pilih periode** evaluasi
4. **Isi formulir RHAS:**
   - Informasi audit
   - Tim auditor
   - Hasil temuan
   - Rekomendasi
   - Kesimpulan

5. **Generate laporan** dalam format:
   - 📄 PDF (untuk print)
   - 📊 Excel (untuk analisis)

### 7.3 Review Evaluasi

#### Proses Review:

1. **Lihat evaluasi mandiri** UK/UP
2. **Bandingkan dengan temuan audit**
3. **Berikan catatan/komentar**
4. **Approve atau reject** hasil evaluasi

---

## 8. LAPORAN DAN RHAS

### 8.1 Jenis Laporan

#### Laporan yang Tersedia:

1. **RHAS (Risalah Hasil Audit Kearsipan)**
   - Per OPD
   - Per periode
   - Komprehensif semua unit

2. **Laporan Evaluasi Mandiri**
   - Hasil skor UK
   - Hasil skor UP
   - Analisis pencapaian

3. **Laporan Monitoring**
   - Progress evaluasi
   - Keterlambatan pengisian
   - Statistik partisipasi

### 8.2 Export Laporan

#### Format Export:

- **PDF**: Untuk presentasi dan arsip
- **Excel**: Untuk analisis data
- **Word**: Untuk editing lebih lanjut

#### Cara Export:

1. **Pilih jenis laporan**
2. **Set filter** (OPD, periode, dll)
3. **Klik tombol Export**
4. **Pilih format** yang diinginkan
5. **Download file** hasil export

---

## 9. PENGATURAN SISTEM

### 9.1 Pengaturan Profil

#### Edit Profil Pengguna:

1. **Menu** → Pengaturan → Profil
2. **Edit informasi:**
   - Nama lengkap
   - Email (jika ada)
   - Foto profil
3. **Simpan perubahan**

### 9.2 Ganti Password

#### Langkah Ganti Password:

1. **Menu** → Pengaturan → Ubah Password
2. **Masukkan:**
   - Password lama
   - Password baru (min. 6 karakter)
   - Konfirmasi password baru
3. **Klik "Ubah Password"**

### 9.3 Pengaturan Admin

**(Khusus Admin)**

#### Konfigurasi Sistem:

1. **Database Settings**
2. **Email Configuration**
3. **Backup Management**
4. **User Session Settings**

---

## 10. BANTUAN DAN DOKUMENTASI

### 10.1 Menu Bantuan

#### Akses Bantuan:

1. **Menu** → Bantuan
2. **Pilihan yang tersedia:**
   - Manual Book (dokumen ini)
   - Video Tutorial
   - FAQ
   - Kontak Support

### 10.2 Manual Book

#### Cara Mengakses:

1. **Menu** → Bantuan → Manual Book
2. **View online** atau **download PDF**
3. **Cari topik** dengan Ctrl+F

### 10.3 Peraturan

#### Dasar Hukum:

1. **UU No. 43 Tahun 2009** tentang Kearsipan
2. **Peraturan daerah** yang berlaku
3. **SOP evaluasi kearsipan**

---

## 11. FAQ DAN TROUBLESHOOTING

### 11.1 Pertanyaan Umum

#### Q: Bagaimana jika lupa password?
**A:** Hubungi administrator untuk reset password. Password akan direset ke `rahasia123`.

#### Q: Mengapa tidak bisa akses menu tertentu?
**A:** Periksa role/level akses Anda. Setiap role memiliki batasan menu yang berbeda.

#### Q: Bagaimana cara backup data?
**A:** Backup dilakukan otomatis oleh sistem. Untuk backup manual, hubungi administrator.

#### Q: Apakah bisa akses dari mobile?
**A:** Ya, SIMFONI responsive dan bisa diakses dari smartphone/tablet.

### 11.2 Error Umum

#### Error: "Session Expired"
**Solusi:**
1. Refresh halaman (F5)
2. Login ulang jika diperlukan
3. Simpan pekerjaan secara berkala

#### Error: "Database Connection Failed"
**Solusi:**
1. Periksa koneksi internet
2. Hubungi IT support
3. Coba akses beberapa menit kemudian

#### Error: "File Upload Failed"
**Solusi:**
1. Periksa ukuran file (max 10MB)
2. Pastikan format file didukung
3. Gunakan koneksi internet stabil

### 11.3 Performance Tips

#### Optimasi Performa:

1. **Gunakan Chrome** untuk performa terbaik
2. **Clear cache** browser secara berkala
3. **Tutup tab tidak perlu** saat menggunakan SIMFONI
4. **Simpan progress** secara berkala saat mengisi form panjang

### 11.4 Keamanan

#### Tips Keamanan:

1. **Jangan share** username/password
2. **Logout** setelah selesai menggunakan
3. **Ganti password default** setelah login pertama
4. **Gunakan password kuat** (kombinasi huruf, angka, simbol)

---

## 📞 KONTAK SUPPORT

### Tim Support SIMFONI

**Email:** support@simfoni.go.id  
**Telepon:** (021) 123-4567  
**WhatsApp:** +62 812-3456-7890  

**Jam Operasional:**
- Senin - Jumat: 08:00 - 17:00
- Sabtu: 08:00 - 12:00
- Minggu: Libur

### Escalation Matrix

| Level | Jenis Masalah | Response Time |
|-------|---------------|---------------|
| L1 | Pertanyaan umum, cara penggunaan | 2 jam |
| L2 | Error sistem, bug aplikasi | 4 jam |
| L3 | Masalah server, database | 24 jam |

---

## 📝 CATATAN VERSI

### Version 2.2 (Current)
- ✨ UI/UX modern dengan animasi
- 🔧 Enhanced AJAX modal system
- 📱 Improved responsive design
- 🚀 Performance optimization

### Version 2.1
- 🔐 Enhanced security features
- 📊 New dashboard analytics
- 🗃️ Database optimization

### Version 2.0
- 👥 Multi-role user management
- 📋 Digital evaluation forms
- 📄 RHAS auto-generation

---

## 📄 LAMPIRAN

### A. Daftar Istilah

- **SIMFONI**: Sistem Informasi Monitoring dan Evaluasi Kearsipan
- **RHAS**: Risalah Hasil Audit Kearsipan
- **UK**: Unit Kearsipan
- **UP**: Unit Pengolah
- **OPD**: Organisasi Perangkat Daerah

### B. Template Form

Form-form yang tersedia dalam sistem dapat didownload dalam format:
- 📄 PDF (untuk print dan isian manual)
- 📊 Excel (untuk bulk data entry)
- 📝 Word (untuk customization)

### C. Checklist Evaluasi

Gunakan checklist berikut untuk memastikan kelengkapan evaluasi:

- [ ] Data umum sudah diisi lengkap
- [ ] Semua instrumen sudah dijawab
- [ ] File pendukung sudah diupload
- [ ] Review internal sudah dilakukan
- [ ] Evaluasi sudah disubmit

---

**© 2025 SIMFONI ARSIP - Sistem Informasi Monitoring dan Evaluasi Kearsipan**

*Dokumen ini adalah bagian dari sistem SIMFONI versi 2.2. Untuk versi terbaru dan update, silakan kunjungi portal resmi atau hubungi administrator sistem.*

---

**End of Manual Book**
