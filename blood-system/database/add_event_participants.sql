-- ============================================
-- Add Event Participants Table
-- ============================================
-- This allows any user to join events as participants or volunteers
-- and earn badges based on event participation

USE blood_emergency_system;

-- Create event participants table
CREATE TABLE IF NOT EXISTS event_participants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    emergency_id INT NOT NULL,
    participation_type ENUM('Participant', 'Volunteer') NOT NULL DEFAULT 'Participant',
    status ENUM('Applied', 'Approved', 'Completed', 'Cancelled') DEFAULT 'Applied',
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    approved_at TIMESTAMP NULL,
    completed_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (emergency_id) REFERENCES emergencies(id) ON DELETE CASCADE,
    UNIQUE KEY unique_participation (user_id, emergency_id),
    INDEX idx_user_id (user_id),
    INDEX idx_emergency_id (emergency_id),
    INDEX idx_status (status),
    INDEX idx_participation_type (participation_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Add badge tracking to users (optional - can be calculated from participation)
-- We'll track badges dynamically, but this allows for manual badge assignment
ALTER TABLE users 
ADD COLUMN IF NOT EXISTS participant_badge_count INT DEFAULT 0 AFTER address;

ALTER TABLE users 
ADD COLUMN IF NOT EXISTS event_volunteer_badge_count INT DEFAULT 0 AFTER participant_badge_count;

-- Verify the changes
DESCRIBE event_participants;
DESCRIBE users;

