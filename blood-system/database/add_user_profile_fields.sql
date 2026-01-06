-- ============================================
-- Add Profile Fields to Users Table
-- ============================================
-- This migration adds gender, dob (date of birth), and address fields
-- to the users table for the profile page
-- 
-- INSTRUCTIONS:
-- 1. Open phpMyAdmin (http://localhost/phpmyadmin)
-- 2. Select your database: blood_emergency_system
-- 3. Click on "SQL" tab
-- 4. Copy and paste the SQL commands below (or use the simple version)
-- 5. Click "Go"
--
-- If you get "Duplicate column" errors, the columns already exist - that's okay!

USE blood_emergency_system;

-- Check and add gender column
SET @col_exists = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = 'blood_emergency_system' 
    AND TABLE_NAME = 'users' 
    AND COLUMN_NAME = 'gender');
SET @sql = IF(@col_exists = 0, 
    'ALTER TABLE users ADD COLUMN gender ENUM(''Male'', ''Female'', ''Other'') NULL AFTER blood_group', 
    'SELECT ''Column gender already exists''');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Check and add dob column
SET @col_exists = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = 'blood_emergency_system' 
    AND TABLE_NAME = 'users' 
    AND COLUMN_NAME = 'dob');
SET @sql = IF(@col_exists = 0, 
    'ALTER TABLE users ADD COLUMN dob DATE NULL AFTER gender', 
    'SELECT ''Column dob already exists''');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Check and add address column
SET @col_exists = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = 'blood_emergency_system' 
    AND TABLE_NAME = 'users' 
    AND COLUMN_NAME = 'address');
SET @sql = IF(@col_exists = 0, 
    'ALTER TABLE users ADD COLUMN address TEXT NULL AFTER dob', 
    'SELECT ''Column address already exists''');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Add index for gender (if it doesn't exist)
SET @idx_exists = (SELECT COUNT(*) FROM INFORMATION_SCHEMA.STATISTICS 
    WHERE TABLE_SCHEMA = 'blood_emergency_system' 
    AND TABLE_NAME = 'users' 
    AND INDEX_NAME = 'idx_gender');
SET @sql = IF(@idx_exists = 0, 
    'ALTER TABLE users ADD INDEX idx_gender (gender)', 
    'SELECT ''Index idx_gender already exists''');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Verify the changes
DESCRIBE users;

