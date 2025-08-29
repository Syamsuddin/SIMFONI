-- SIMFONI - Add Profile Photo Field to Users Table
-- Purpose: Menambahkan field photo_profile untuk menyimpan path foto profil user

-- Add photo_profile field to users table
ALTER TABLE users 
ADD COLUMN photo_profile VARCHAR(255) DEFAULT NULL AFTER nama_lengkap;

-- Create uploads directory structure (manual)
-- mkdir -p uploads/profile_photos

-- Verify the change
SELECT COLUMN_NAME, DATA_TYPE, IS_NULLABLE, COLUMN_DEFAULT 
FROM INFORMATION_SCHEMA.COLUMNS 
WHERE TABLE_SCHEMA = DATABASE() 
AND TABLE_NAME = 'users' 
AND COLUMN_NAME = 'photo_profile';
