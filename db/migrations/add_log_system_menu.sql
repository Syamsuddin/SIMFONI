-- Add Log System menu to SIMFONI
-- This adds the new "Log System" submenu under Admin menu

-- Insert new menu item for Log System
INSERT INTO `menus` (`id`, `label`, `url`, `token`, `icon`, `parent_id`, `urutan`, `definisi`) 
VALUES (48, 'Log System', 'master/log.php', 'ls7k9m2qp', 'activity', 2, 10, 'Menu untuk monitoring aktivitas dan riwayat login sistem');

-- Add access rights for Admin only (level_id = 1)
INSERT INTO `access_rights` (`level_id`, `menu_id`) 
VALUES (1, 48);