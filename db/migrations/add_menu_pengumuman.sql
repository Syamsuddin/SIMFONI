-- SIMFONI - Tambah Menu Admin -> Pengumuman
-- Created: August 18, 2025
-- Purpose: Menambahkan menu Pengumuman di bawah kategori Admin

-- Generate token acak 10 digit: n4x9pq7m2k

-- SIMFONI Database Migration
-- Add Menu Pengumuman dan Tabel Pengumuman
-- Created: August 18, 2025

-- =====================================================
-- 1. CREATE TABLE PENGUMUMAN
-- =====================================================

CREATE TABLE IF NOT EXISTS pengumuman (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    konten TEXT NOT NULL,
    jenis ENUM('info', 'penting', 'mendesak') DEFAULT 'info',
    status ENUM('draft', 'aktif', 'nonaktif') DEFAULT 'draft',
    tanggal_mulai DATE NOT NULL,
    tanggal_selesai DATE NULL,
    target_user ENUM('semua', 'admin', 'auditor', 'pj_uk', 'pj_up') DEFAULT 'semua',
    prioritas INT DEFAULT 1,
    tampil_marquee BOOLEAN DEFAULT FALSE,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_status_tanggal (status, tanggal_mulai, tanggal_selesai),
    INDEX idx_target_user (target_user),
    INDEX idx_created_by (created_by),
    INDEX idx_prioritas (prioritas DESC)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- =====================================================
-- 2. ADD MENU PENGUMUMAN
-- =====================================================

-- Generate random token (akan di-set manual)
SET @menu_token = 'a7b9c3d2e1'; -- 10 digit random token

-- Cari ID menu terakhir untuk menentukan ID baru
SELECT @max_id := MAX(id) FROM menus;
SET @new_menu_id = @max_id + 1;

-- Insert menu Pengumuman di bawah kelompok Master (Admin)
INSERT INTO menus (
    label, 
    url, 
    token,
    icon, 
    parent_id, 
    urutan, 
    definisi
) VALUES (
    'Pengumuman',
    'page/master/pengumuman.php',
    'a7b9c3d2e1',
    'megaphone',  -- Bootstrap icon untuk pengumuman
    2,           -- Parent ID = 2 (Admin menu group)
    18,          -- Urutan setelah menu master lainnya
    'Menu manajemen pengumuman sistem untuk admin'
);

-- =====================================================
-- 3. SET ACCESS RIGHTS (ADMIN ONLY)
-- =====================================================

-- Get the inserted menu ID
SELECT @inserted_menu_id := LAST_INSERT_ID();

-- Berikan akses hanya untuk admin (level_id = 1)
INSERT INTO access_rights (menu_id, level_id) 
VALUES (@inserted_menu_id, 1);

-- =====================================================
-- 4. SAMPLE DATA PENGUMUMAN
-- =====================================================

-- Pengumuman sample untuk testing
INSERT INTO pengumuman (
    judul, 
    konten, 
    jenis, 
    status, 
    tanggal_mulai, 
    tanggal_selesai,
    target_user,
    prioritas,
    tampil_marquee,
    created_by
) VALUES 
(
    'Selamat Datang di Sistem SIMFONI v2.1',
    'Sistem Informasi Monitoring dan Evaluasi Kearsipan (SIMFONI) telah diperbarui ke versi 2.1 dengan berbagai fitur baru:

• 📬 Sistem pesan internal dengan role-based messaging
• 🔔 Notifikasi real-time untuk semua aktivitas  
• 👥 Manajemen pengumuman terpusat
• 🔄 Auto-refresh dan real-time updates

Silakan eksplorasi fitur-fitur baru untuk meningkatkan efektivitas kerja Anda.',
    'info',
    'aktif',
    CURDATE(),
    DATE_ADD(CURDATE(), INTERVAL 30 DAY),
    'semua',
    1,
    TRUE,
    (SELECT id FROM users WHERE level_id = 1 LIMIT 1)
),
(
    'Reminder: Deadline Evaluasi Mandiri 2025',
    'Kepada seluruh Penanggungjawab Unit Kearsipan,

Kami mengingatkan bahwa deadline pengisian Evaluasi Mandiri Unit Kearsipan untuk periode 2025 adalah:

📅 Tanggal: 21 Agustus 2025
⏰ Waktu: 23:59 WITA

Pastikan semua instrumen evaluasi telah diisi dengan lengkap dan akurat.

Untuk bantuan teknis, hubungi administrator sistem.',
    'penting',
    'aktif',
    CURDATE(),
    '2025-08-21',
    'pj_uk',
    2,
    TRUE,
    (SELECT id FROM users WHERE level_id = 1 LIMIT 1)
),
(
    'Maintenance Sistem Terjadwal',
    'Sistem SIMFONI akan menjalani maintenance rutin untuk peningkatan performa:

📅 Hari: Minggu, 20 Agustus 2025
⏰ Waktu: 01:00 - 03:00 WITA  
⚠️ Dampak: Sistem tidak dapat diakses

Harap menyimpan pekerjaan Anda sebelum waktu maintenance.

Terima kasih atas pengertian Anda.',
    'mendesak',
    'aktif',
    '2025-08-19',
    '2025-08-20',
    'semua',
    3,
    FALSE,
    (SELECT id FROM users WHERE level_id = 1 LIMIT 1)
);

-- =====================================================
-- 5. VERIFICATION QUERIES
-- =====================================================

-- Check if menu was created
-- SELECT * FROM menus WHERE nama_menu = 'Pengumuman';

-- Check if access rights were set
-- SELECT ar.*, m.nama_menu, l.nama_level 
-- FROM access_rights ar 
-- JOIN menus m ON ar.menu_id = m.id 
-- JOIN levels l ON ar.level_id = l.id 
-- WHERE m.nama_menu = 'Pengumuman';

-- Check pengumuman data
-- SELECT * FROM pengumuman ORDER BY created_at DESC;

COMMIT;

-- Verification query
SELECT 
    m.id,
    m.label,
    m.url,
    m.token,
    m.icon,
    p.label as parent_menu,
    m.urutan,
    m.definisi
FROM menus m
LEFT JOIN menus p ON m.parent_id = p.id
WHERE m.id = 48;
