-- Add Master Pengumuman menu and access rights
-- Migration: add_master_pengumuman_menu.sql
-- Created: August 17, 2025

-- Add menu entry for Master Pengumuman
INSERT INTO `menus` (`id`, `label`, `url`, `token`, `icon`, `parent_id`, `urutan`, `definisi`) 
VALUES (48, 'Master Pengumuman', 'master/masterPengumuman.php', 'mpx34klm89', 'megaphone-fill', 2, 10, 'Menu untuk mengelola pengumuman sistem yang tampil di marquee footer');

-- Add access right for Admin (level_id = 1) to Master Pengumuman (menu_id = 48)
INSERT INTO `access_rights` (`id`, `level_id`, `menu_id`) 
VALUES (NULL, 1, 48);

-- Update AUTO_INCREMENT for menus table
ALTER TABLE `menus` AUTO_INCREMENT = 49;

-- Optional: Show current access rights for Admin (level_id = 1)
-- SELECT ar.id, ar.level_id, ar.menu_id, m.label, m.url 
-- FROM access_rights ar 
-- JOIN menus m ON ar.menu_id = m.id 
-- WHERE ar.level_id = 1 
-- ORDER BY m.parent_id, m.urutan;
