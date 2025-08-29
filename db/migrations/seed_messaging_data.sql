-- SIMFONI Messaging System Data Seeder
-- Created: August 18, 2025
-- Purpose: Seed sample messages and notifications for testing

-- =====================================================
-- SEEDER: SAMPLE MESSAGES & NOTIFICATIONS
-- =====================================================

-- Insert sample users jika belum ada (untuk testing)
-- Note: Adjust user IDs based on your actual users table

-- =====================================================
-- 1. MESSAGES FROM ADMIN (2 pesan)
-- =====================================================

-- Message 1: Pengumuman sistem dari Admin ke semua user level 2 (Auditor)
INSERT INTO messages (sender_id, recipient_id, subject, content, is_read, created_at) VALUES 
(6, 19, 'Pengumuman: Update Sistem SIMFONI v2.1', 
'Selamat pagi,

Dengan ini kami informasikan bahwa sistem SIMFONI telah diperbarui ke versi 2.1 dengan fitur-fitur baru:

1. 📬 Sistem pesan internal dengan role-based messaging
2. 🔔 Notifikasi real-time untuk semua aktivitas
3. 🔄 Auto-refresh setiap 15-30 detik untuk update terbaru
4. 💬 Reply functionality dengan quoted messages
5. 👥 Kategorisasi pesan berdasarkan hierarki organisasi

Fitur messaging ini memungkinkan komunikasi yang lebih efektif antar pengguna sistem sesuai dengan aturan hierarki organisasi.

Jika ada pertanyaan atau kendala, silakan hubungi administrator sistem.

Terima kasih,
Tim IT SIMFONI', 
FALSE, 
NOW() - INTERVAL 30 MINUTE);

-- Message 2: Reminder evaluasi dari Admin ke PJ UK
INSERT INTO messages (sender_id, recipient_id, subject, content, is_read, created_at) VALUES 
(6, 20, 'Reminder: Batas Waktu Evaluasi Mandiri UK', 
'Kepada Yth. Penanggungjawab Unit Kearsipan,

Kami ingatkan bahwa batas waktu pengisian Evaluasi Mandiri Unit Kearsipan akan berakhir dalam 3 hari ke depan.

**Detail Evaluasi:**
- Periode: Tahun 2025
- Batas Waktu: 21 Agustus 2025, 23:59 WITA
- Status: Belum Selesai
- Progress: 65% (13 dari 20 instrumen terisi)

**Instrumen yang belum diisi:**
1. Aspek Kebijakan dan Regulasi (2 instrumen)
2. Aspek Sumber Daya Manusia (3 instrumen)  
3. Aspek Infrastruktur dan Fasilitas (2 instrumen)

Harap segera melengkapi evaluasi melalui menu "Evaluasi Mandiri UK" di sistem SIMFONI.

Untuk bantuan teknis, silakan hubungi administrator sistem.

Hormat kami,
Administrator SIMFONI', 
FALSE, 
NOW() - INTERVAL 2 HOUR);

-- =====================================================
-- 2. SYSTEM NOTIFICATION (1 notifikasi sistem)
-- =====================================================

-- System notification untuk semua user tentang maintenance terjadwal
-- Note: Ini akan dikirim ke beberapa user, contoh ke user ID 6, 19, 20, 21
INSERT INTO notifications (user_id, type, title, content, is_read, created_at) VALUES
(6, 'system', 'Maintenance Sistem Terjadwal', 
'Sistem SIMFONI akan menjalani maintenance rutin pada:
📅 Minggu, 20 Agustus 2025
⏰ 01:00 - 03:00 WITA

Selama maintenance, akses sistem akan terbatas. Harap simpan pekerjaan Anda sebelum waktu maintenance.

Terima kasih atas pengertian Anda.', 
FALSE, 
NOW() - INTERVAL 1 HOUR),

(19, 'system', 'Maintenance Sistem Terjadwal', 
'Sistem SIMFONI akan menjalani maintenance rutin pada:
📅 Minggu, 20 Agustus 2025
⏰ 01:00 - 03:00 WITA

Selama maintenance, akses sistem akan terbatas. Harap simpan pekerjaan Anda sebelum waktu maintenance.

Terima kasih atas pengertian Anda.', 
FALSE, 
NOW() - INTERVAL 1 HOUR),

(20, 'system', 'Maintenance Sistem Terjadwal', 
'Sistem SIMFONI akan menjalani maintenance rutin pada:
📅 Minggu, 20 Agustus 2025
⏰ 01:00 - 03:00 WITA

Selama maintenance, akses sistem akan terbatas. Harap simpan pekerjaan Anda sebelum waktu maintenance.

Terima kasih atas pengertian Anda.', 
FALSE, 
NOW() - INTERVAL 1 HOUR),

(21, 'system', 'Maintenance Sistem Terjadwal', 
'Sistem SIMFONI akan menjalani maintenance rutin pada:
📅 Minggu, 20 Agustus 2025
⏰ 01:00 - 03:00 WITA

Selama maintenance, akses sistem akan terbatas. Harap simpan pekerjaan Anda sebelum waktu maintenance.

Terima kasih atas pengertian Anda.', 
FALSE, 
NOW() - INTERVAL 1 HOUR);

-- =====================================================
-- 3. REMINDER NOTIFICATION (1 reminder dari aplikasi)
-- =====================================================

-- Reminder notification untuk deadline evaluasi
-- Note: Mengirim reminder ke beberapa PJ UK yang evaluasinya belum selesai
INSERT INTO notifications (user_id, type, title, content, is_read, created_at) VALUES
(20, 'reminder', '⚠️ Deadline Evaluasi Mandiri: 3 Hari Lagi', 
'Pengingat otomatis dari sistem SIMFONI:

🗓️ **Batas Waktu Evaluasi Mandiri UK**
Deadline: Rabu, 21 Agustus 2025 (23:59 WITA)

📊 **Status Progress Anda:**
- Total Instrumen: 20
- Sudah Diisi: 13 instrumen (65%)
- Belum Diisi: 7 instrumen (35%)

⏰ **Waktu Tersisa: 3 hari**

📝 **Instrumen yang perlu dilengkapi:**
• Kebijakan dan Regulasi
• Sumber Daya Manusia  
• Infrastruktur dan Fasilitas

Harap segera lengkapi evaluasi Anda melalui menu "UK > Evaluasi Mandiri".

Sistem akan mengirim pengingat harian hingga evaluasi selesai.

---
*Ini adalah notifikasi otomatis dari sistem SIMFONI*', 
FALSE, 
NOW() - INTERVAL 15 MINUTE),

(21, 'reminder', '⚠️ Deadline Evaluasi Mandiri: 3 Hari Lagi', 
'Pengingat otomatis dari sistem SIMFONI:

🗓️ **Batas Waktu Evaluasi Mandiri UK**
Deadline: Rabu, 21 Agustus 2025 (23:59 WITA)

📊 **Status Progress Anda:**
- Total Instrumen: 20
- Sudah Diisi: 8 instrumen (40%)
- Belum Diisi: 12 instrumen (60%)

⏰ **Waktu Tersisa: 3 hari**

📝 **Instrumen yang perlu dilengkapi:**
• Kebijakan dan Regulasi
• Sumber Daya Manusia  
• Infrastruktur dan Fasilitas
• Sistem dan Prosedur
• Sarana dan Prasarana

Harap segera lengkapi evaluasi Anda melalui menu "UK > Evaluasi Mandiri".

Sistem akan mengirim pengingat harian hingga evaluasi selesai.

---
*Ini adalah notifikasi otomatis dari sistem SIMFONI*', 
FALSE, 
NOW() - INTERVAL 15 MINUTE),

(22, 'reminder', '📅 Reminder: Jadwal Evaluasi Mandiri Periode 2025', 
'Pengingat jadwal kegiatan evaluasi:

📋 **Evaluasi Mandiri Unit Kearsipan 2025**

🗓️ **Periode Evaluasi:**
- Mulai: 1 Agustus 2025
- Berakhir: 21 Agustus 2025  
- Status: Sedang Berlangsung

⏰ **Timeline Kegiatan:**
• Fase Persiapan: ✅ Selesai
• Fase Pengisian: 🔄 Sedang Berlangsung
• Fase Review: ⏳ Menunggu
• Fase Finalisasi: ⏳ Menunggu

📊 **Target Pencapaian:**
- Semua UK wajib menyelesaikan evaluasi
- Tingkat partisipasi: 85% (target 100%)
- Rata-rata progress: 52%

Jangan lupa untuk melengkapi evaluasi mandiri Anda tepat waktu.

---
*Reminder otomatis dari sistem SIMFONI*', 
FALSE, 
NOW() - INTERVAL 10 MINUTE);

-- =====================================================
-- 4. ADDITIONAL SAMPLE DATA (OPTIONAL)
-- =====================================================

-- Notifikasi sukses operasi (alert type)
INSERT INTO notifications (user_id, type, title, content, is_read, created_at) VALUES
(6, 'alert', '🎉 Sistem Messaging Berhasil Diaktifkan', 
'Sistem pesan internal SIMFONI telah berhasil diaktifkan!

✅ **Fitur yang tersedia:**
• Personal messaging untuk semua user
• Role-based messaging sesuai hierarki
• Real-time notifications
• Reply functionality
• Auto-refresh every 15-30 seconds

👥 **Aturan Pengiriman:**
• Personal: Semua user bisa kirim ke semua user
• Admin: Akses penuh ke semua kategori
• Auditor: Ke auditor lain + staff OPD tugas
• PJ UK/UP: Sesuai lingkup organisasi

📚 **Dokumentasi lengkap tersedia di:**
/docs/MESSAGING_SYSTEM_ROLES.md

Selamat menggunakan fitur baru ini untuk komunikasi yang lebih efektif!', 
FALSE, 
NOW() - INTERVAL 5 MINUTE);

-- =====================================================
-- VERIFICATION QUERIES (for testing)
-- =====================================================

-- Uncomment queries below to verify the seeded data:

-- SELECT 'MESSAGES' as type, COUNT(*) as count FROM messages WHERE created_at >= CURDATE();
-- SELECT 'NOTIFICATIONS' as type, COUNT(*) as count FROM notifications WHERE created_at >= CURDATE();

-- SELECT m.id, u1.nama_lengkap as sender, u2.nama_lengkap as recipient, m.subject, m.created_at 
-- FROM messages m 
-- JOIN users u1 ON m.sender_id = u1.id 
-- JOIN users u2 ON m.recipient_id = u2.id 
-- WHERE m.created_at >= CURDATE()
-- ORDER BY m.created_at DESC;

-- SELECT n.id, u.nama_lengkap as recipient, n.type, n.title, n.created_at
-- FROM notifications n
-- JOIN users u ON n.user_id = u.id
-- WHERE n.created_at >= CURDATE()
-- ORDER BY n.created_at DESC;

-- =====================================================
-- NOTES FOR ADMINISTRATORS
-- =====================================================

-- 1. Adjust user IDs based on your actual users table
-- 2. This seeder creates realistic sample data for testing messaging system
-- 3. All messages and notifications are marked as unread (is_read = FALSE)
-- 4. Timestamps use relative intervals (NOW() - INTERVAL) for realistic timing
-- 5. Content includes emojis and formatting for better user experience
-- 6. Run verification queries to check if data was inserted correctly

-- To run this seeder:
-- mysql -u root -p simfoni < /path/to/seed_messaging_data.sql

-- To clear test data later:
-- DELETE FROM messages WHERE created_at >= CURDATE();  
-- DELETE FROM notifications WHERE created_at >= CURDATE();

COMMIT;
