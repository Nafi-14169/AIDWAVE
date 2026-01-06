-- ============================================
-- Add Poster Field to Emergencies Table
-- ============================================
-- This migration adds a poster/image field to the emergencies table
-- for event posters like blood donation events

USE blood_emergency_system;

-- Add poster column
ALTER TABLE emergencies 
ADD COLUMN IF NOT EXISTS poster VARCHAR(255) NULL AFTER description;

-- Update category enum to include 'Blood Donation'
ALTER TABLE emergencies 
MODIFY COLUMN category ENUM('Marathon', 'Earthquake', 'Flood', 'Fire', 'Blood Donation') NOT NULL;

-- Verify the changes
DESCRIBE emergencies;

