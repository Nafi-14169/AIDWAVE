-- ============================================
-- Update Volunteers Table - Add Status Column
-- Run this SQL in phpMyAdmin or MySQL
-- ============================================

USE blood_emergency_system;

-- Add status column to volunteers table
ALTER TABLE volunteers 
ADD COLUMN status ENUM('Pending', 'Approved', 'Rejected') DEFAULT 'Pending' AFTER user_id;

-- Add approved_at column
ALTER TABLE volunteers 
ADD COLUMN approved_at TIMESTAMP NULL AFTER registered_at;

-- Add index on status
ALTER TABLE volunteers 
ADD INDEX idx_status (status);

-- Update existing volunteers to Approved status (they were already registered)
UPDATE volunteers SET status = 'Approved' WHERE status IS NULL OR status = '';

-- ============================================
-- Update volunteer_activities table
-- ============================================

ALTER TABLE volunteer_activities 
ADD COLUMN assigned_by INT NULL AFTER activity_type;

ALTER TABLE volunteer_activities 
ADD FOREIGN KEY (assigned_by) REFERENCES users(id) ON DELETE SET NULL;

-- ============================================
-- Create volunteer_event_assignments table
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

