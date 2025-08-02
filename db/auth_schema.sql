-- ========================================
-- ROLE-BASED AUTHENTICATION SCHEMA
-- SIMFONI Database Enhancements
-- ========================================

-- 1. Enhanced user context resolution view
CREATE OR REPLACE VIEW v_user_context_resolution AS
SELECT 
    u.id as user_id,
    u.username,
    u.nama_lengkap,
    u.level_id,
    u.status,
    
    -- Role resolution with priority
    CASE 
        WHEN EXISTS(SELECT 1 FROM user_roles ur WHERE ur.user_id = u.id AND ur.role_code = 'ADMIN' AND ur.is_active = TRUE) THEN 'ADMIN'
        WHEN EXISTS(SELECT 1 FROM unit_kearsipan uk WHERE uk.user_id = u.id) THEN 'PJ_UK'
        WHEN EXISTS(SELECT 1 FROM unit_pengolah up WHERE up.user_id = u.id) THEN 'PJ_UP'  
        WHEN EXISTS(SELECT 1 FROM auditor_assignments aa WHERE aa.user_id = u.id AND aa.status = 'active') THEN 'AUDITOR'
        ELSE 'UNDEFINED'
    END as primary_role,
    
    -- Context resolution for PJ_UK
    uk.id as unit_kearsipan_id,
    uk.nama_unit as nama_unit_kearsipan,
    uk.opd_id as uk_opd_id,
    opd_uk.nama_opd as uk_nama_opd,
    
    -- Context resolution for PJ_UP
    up.id as unit_pengolah_id,
    up.nama_unit as nama_unit_pengolah,
    up.opd_id as up_opd_id,
    opd_up.nama_opd as up_nama_opd,
    
    -- Context resolution for AUDITOR (current active assignments)
    GROUP_CONCAT(DISTINCT aa.opd_id ORDER BY aa.opd_id) as auditor_opd_ids,
    GROUP_CONCAT(DISTINCT opd_audit.nama_opd ORDER BY aa.opd_id) as auditor_opd_names

FROM users u
LEFT JOIN unit_kearsipan uk ON u.id = uk.user_id
LEFT JOIN opd opd_uk ON uk.opd_id = opd_uk.id
LEFT JOIN unit_pengolah up ON u.id = up.user_id  
LEFT JOIN opd opd_up ON up.opd_id = opd_up.id
LEFT JOIN auditor_assignments aa ON u.id = aa.user_id AND aa.status = 'active'
LEFT JOIN opd opd_audit ON aa.opd_id = opd_audit.id

WHERE u.status = 'aktif'
GROUP BY u.id, u.username, u.nama_lengkap, u.level_id, u.status,
         uk.id, uk.nama_unit, uk.opd_id, opd_uk.nama_opd,
         up.id, up.nama_unit, up.opd_id, opd_up.nama_opd;

-- 2. Create auditor_assignments table if not exists
CREATE TABLE IF NOT EXISTS auditor_assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL COMMENT 'ID user auditor',
    opd_id INT NOT NULL COMMENT 'ID OPD yang diaudit',
    tahun_id INT NOT NULL COMMENT 'Tahun penugasan',
    assigned_by INT NOT NULL COMMENT 'ID user yang menugaskan (admin)',
    start_date DATE NOT NULL COMMENT 'Tanggal mulai tugas',
    end_date DATE NULL COMMENT 'Tanggal selesai tugas',
    status ENUM('active', 'inactive', 'completed') DEFAULT 'active',
    notes TEXT NULL COMMENT 'Catatan penugasan',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (opd_id) REFERENCES opd(id) ON DELETE CASCADE,
    FOREIGN KEY (tahun_id) REFERENCES tahun(id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_by) REFERENCES users(id) ON DELETE RESTRICT,
    
    UNIQUE KEY unique_assignment (user_id, opd_id, tahun_id),
    INDEX idx_user_year (user_id, tahun_id),
    INDEX idx_opd_year (opd_id, tahun_id),
    INDEX idx_status (status)
);

-- 3. Create user_roles table for flexible role management
CREATE TABLE IF NOT EXISTS user_roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    role_code ENUM('ADMIN', 'PJ_UK', 'PJ_UP', 'AUDITOR') NOT NULL,
    entity_type ENUM('system', 'opd', 'unit_kearsipan', 'unit_pengolah') DEFAULT 'system',
    entity_id INT NULL COMMENT 'ID dari entity terkait (opd_id, unit_id, dll)',
    is_active BOOLEAN DEFAULT TRUE,
    assigned_by INT NULL COMMENT 'User yang memberikan role',
    assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_by) REFERENCES users(id) ON DELETE SET NULL,
    UNIQUE KEY unique_user_role_entity (user_id, role_code, entity_type, entity_id),
    INDEX idx_user_role (user_id, role_code),
    INDEX idx_role_entity (role_code, entity_type, entity_id),
    INDEX idx_active (is_active)
);

-- 4. Login attempts tracking table
CREATE TABLE IF NOT EXISTS login_attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    user_agent TEXT NULL,
    attempt_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    success BOOLEAN DEFAULT FALSE,
    
    INDEX idx_username_time (username, attempt_time),
    INDEX idx_ip_time (ip_address, attempt_time)
);

-- 5. Security logs table
CREATE TABLE IF NOT EXISTS security_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    event_type VARCHAR(50) NOT NULL,
    event_details JSON NULL,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user_time (user_id, created_at),
    INDEX idx_event_type (event_type),
    INDEX idx_created_at (created_at)
);

-- 6. Add user_id columns to unit tables if not exists
-- Check if column exists before adding
SET @sql = (SELECT IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE table_name = 'unit_kearsipan' 
     AND column_name = 'user_id' 
     AND table_schema = DATABASE()) > 0,
    'SELECT "Column user_id already exists in unit_kearsipan"',
    'ALTER TABLE unit_kearsipan ADD COLUMN user_id INT NULL COMMENT "Penanggung jawab UK" AFTER opd_id,
     ADD INDEX fk_uk_user (user_id),
     ADD CONSTRAINT fk_uk_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL'
));
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = (SELECT IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE table_name = 'unit_pengolah' 
     AND column_name = 'user_id' 
     AND table_schema = DATABASE()) > 0,
    'SELECT "Column user_id already exists in unit_pengolah"',
    'ALTER TABLE unit_pengolah ADD COLUMN user_id INT NULL COMMENT "Penanggung jawab UP" AFTER opd_id,
     ADD INDEX fk_up_user (user_id),
     ADD CONSTRAINT fk_up_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL'
));
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- 7. Add password_hash column to users table if using plain passwords
SET @sql = (SELECT IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE table_name = 'users' 
     AND column_name = 'password_hash' 
     AND table_schema = DATABASE()) > 0,
    'SELECT "Column password_hash already exists in users"',
    'ALTER TABLE users ADD COLUMN password_hash VARCHAR(255) NULL COMMENT "Hashed password" AFTER password'
));
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- 8. Sample data inserts

-- Insert sample admin user (password: admin123)
INSERT IGNORE INTO users (username, password, password_hash, nama_lengkap, status) 
VALUES ('admin', 'admin123', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Super Administrator', 'aktif');

-- Assign admin role
INSERT IGNORE INTO user_roles (user_id, role_code, entity_type) 
SELECT id, 'ADMIN', 'system' FROM users WHERE username = 'admin';

-- Sample auditor assignments (if tahun table exists)
-- INSERT IGNORE INTO auditor_assignments (user_id, opd_id, tahun_id, assigned_by, start_date)
-- SELECT 
--     (SELECT id FROM users WHERE username = 'auditor1' LIMIT 1) as user_id,
--     opd.id as opd_id,
--     (SELECT id FROM tahun WHERE tahun = YEAR(NOW()) LIMIT 1) as tahun_id,
--     (SELECT id FROM users WHERE username = 'admin' LIMIT 1) as assigned_by,
--     CURDATE() as start_date
-- FROM opd LIMIT 3;

-- 9. Create indexes for better performance
CREATE INDEX IF NOT EXISTS idx_users_status ON users(status);
CREATE INDEX IF NOT EXISTS idx_users_username ON users(username);

-- 10. Sample menu permissions table (future enhancement)
CREATE TABLE IF NOT EXISTS menu_permissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    menu_code VARCHAR(50) NOT NULL,
    role_code ENUM('ADMIN','PJ_UK','PJ_UP','AUDITOR') NOT NULL,
    can_view BOOLEAN DEFAULT TRUE COMMENT 'Bisa melihat menu',
    can_create BOOLEAN DEFAULT FALSE COMMENT 'Bisa tambah data',
    can_edit BOOLEAN DEFAULT FALSE COMMENT 'Bisa edit data', 
    can_delete BOOLEAN DEFAULT FALSE COMMENT 'Bisa hapus data',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    UNIQUE KEY unique_menu_role (menu_code, role_code),
    INDEX idx_role (role_code),
    INDEX idx_menu (menu_code)
);

-- Insert sample menu permissions
INSERT IGNORE INTO menu_permissions (menu_code, role_code, can_view, can_create, can_edit, can_delete) VALUES
-- ADMIN permissions
('dashboard', 'ADMIN', TRUE, TRUE, TRUE, TRUE),
('master', 'ADMIN', TRUE, TRUE, TRUE, TRUE),
('uk', 'ADMIN', TRUE, TRUE, TRUE, TRUE),
('up', 'ADMIN', TRUE, TRUE, TRUE, TRUE),
('auditor', 'ADMIN', TRUE, TRUE, TRUE, TRUE),
('laporan', 'ADMIN', TRUE, TRUE, TRUE, TRUE),

-- PJ_UK permissions
('dashboard', 'PJ_UK', TRUE, FALSE, FALSE, FALSE),
('uk', 'PJ_UK', TRUE, TRUE, TRUE, FALSE),
('laporan', 'PJ_UK', TRUE, FALSE, FALSE, FALSE),

-- PJ_UP permissions
('dashboard', 'PJ_UP', TRUE, FALSE, FALSE, FALSE),
('up', 'PJ_UP', TRUE, TRUE, TRUE, FALSE),
('laporan', 'PJ_UP', TRUE, FALSE, FALSE, FALSE),

-- AUDITOR permissions
('dashboard', 'AUDITOR', TRUE, FALSE, FALSE, FALSE),
('auditor', 'AUDITOR', TRUE, TRUE, TRUE, FALSE),
('laporan', 'AUDITOR', TRUE, FALSE, FALSE, FALSE);

-- Show created tables
SHOW TABLES LIKE '%assignment%';
SHOW TABLES LIKE '%role%';
SHOW TABLES LIKE '%login%';
SHOW TABLES LIKE '%security%';

-- Show the view
DESCRIBE v_user_context_resolution;
