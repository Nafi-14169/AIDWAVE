-- ============================================
-- Migration: Add status column to volunteers table
-- Run this if you have an existing database
-- ============================================

USE blood_emergency_system;

-- Add status column to volunteers table if it doesn't exist
ALTER TABLE volunteers 
ADD COLUMN IF NOT EXISTS status ENUM('Pending', 'Approved', 'Rejected') DEFAULT 'Pending' AFTER user_id;

-- Add approved_at column if it doesn't exist
ALTER TABLE volunteers 
ADD COLUMN IF NOT EXISTS approved_at TIMESTAMP NULL AFTER registered_at;

-- Add index on status if it doesn't exist
ALTER TABLE volunteers 
ADD INDEX IF NOT EXISTS idx_status (status);

-- Update existing volunteers to Approved status (if they were already registered)
UPDATE volunteers SET status = 'Approved' WHERE status IS NULL OR status = '';

-- ============================================
-- Add assigned_by column to volunteer_activities
-- ============================================

ALTER TABLE volunteer_activities 
ADD COLUMN IF NOT EXISTS assigned_by INT NULL AFTER activity_type;

ALTER TABLE volunteer_activities 
ADD FOREIGN KEY IF NOT EXISTS fk_assigned_by (assigned_by) REFERENCES users(id) ON DELETE SET NULL;

-- ============================================
-- Create volunteer_event_assignments table if it doesn't exist
-- ============================================

CREATE TABLE IF NOT EXISTS volunteer_event_assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    volunteer_id INT NOT NULL,
    emergency_id INT NOT NULL,
    assigned_by INT NOT NULL,
    assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('Assigned', 'Accepted', 'Completed', 'Cancelled') DEFAULT 'Assigned',
    FOREIGN KEY (volunteer_id) REFERENCES volunteers(id) ON DELETE CASCADE,
    FOREIGN KEY (emergency_id) REFERENCES emergencies(id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_by) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_volunteer_id (volunteer_id),
    INDEX idx_emergency_id (emergency_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

