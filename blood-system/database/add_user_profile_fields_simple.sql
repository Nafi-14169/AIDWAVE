-- ============================================
-- Add Profile Fields to Users Table (Simple Version)
-- ============================================
-- Run this SQL in phpMyAdmin or MySQL command line
-- If you get "Duplicate column" errors, the columns already exist - that's okay!

USE blood_emergency_system;

-- Add gender column
ALTER TABLE users 
ADD COLUMN IF NOT EXISTS gender ENUM('Male', 'Female', 'Other') NULL AFTER blood_group;

-- Add date of birth column  
ALTER TABLE users 
ADD COLUMN IF NOT EXISTS dob DATE NULL AFTER gender;

-- Add address column
ALTER TABLE users 
ADD COLUMN IF NOT EXISTS address TEXT NULL AFTER dob;

-- Add index for gender
ALTER TABLE users 
ADD INDEX IF NOT EXISTS idx_gender (gender);

-- Verify the changes
DESCRIBE users;

