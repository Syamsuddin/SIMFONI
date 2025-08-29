-- SIMFONI - Update URL Menu Pengumuman
-- Update URL menu pengumuman ke lokasi yang benar di /page/master/

UPDATE menus 
SET url = 'page/master/pengumuman.php'
WHERE nama_menu = 'Pengumuman' 
AND token = 'a7b9c3d2e1';

-- Verify the change
SELECT id, nama_menu, url, token 
FROM menus 
WHERE nama_menu = 'Pengumuman';
