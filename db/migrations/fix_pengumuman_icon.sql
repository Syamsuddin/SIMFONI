-- SIMFONI - Update Icon Menu Pengumuman
-- Memastikan menu pengumuman memiliki icon Bootstrap yang benar

-- Update icon untuk menu pengumuman (Bootstrap Icons format)
UPDATE menus 
SET icon = 'megaphone'
WHERE label = 'Pengumuman' 
AND token = 'a7b9c3d2e1';

-- Alternatif jika field menggunakan nama_menu
UPDATE menus 
SET icon = 'megaphone'
WHERE nama_menu = 'Pengumuman' 
AND token = 'a7b9c3d2e1';

-- Icon alternatives for announcements (choose one):
-- 'megaphone' - Speaker/Announcement
-- 'broadcast' - Broadcasting symbol  
-- 'chat-left-text' - Message/Text
-- 'info-circle' - Information
-- 'bell' - Notification bell
-- 'volume-up' - Audio/Sound

-- Verify the update
SELECT id, 
       COALESCE(label, nama_menu) as menu_name,
       url, 
       icon, 
       token,
       parent_id,
       urutan
FROM menus 
WHERE token = 'a7b9c3d2e1' 
   OR label = 'Pengumuman' 
   OR nama_menu = 'Pengumuman';

-- Check all menu structure to see the correct field name
SELECT id, 
       CASE 
           WHEN label IS NOT NULL THEN label
           WHEN nama_menu IS NOT NULL THEN nama_menu
           ELSE 'NO_NAME_FIELD'
       END as menu_name,
       url, 
       icon, 
       token,
       parent_id
FROM menus 
WHERE parent_id = 2  -- Admin menu group
ORDER BY urutan;
