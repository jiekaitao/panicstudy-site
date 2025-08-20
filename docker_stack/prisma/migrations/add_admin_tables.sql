-- This migration is for MySQL database
-- Add hours_redemption table for tracking redeemed hours
CREATE TABLE IF NOT EXISTS hours_redemption (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  admin_id INT NOT NULL,
  hours_redeemed DECIMAL(10,2) NOT NULL,
  redeemed_at DATETIME NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (admin_id) REFERENCES users(id),
  INDEX idx_user_id (user_id),
  INDEX idx_redeemed_at (redeemed_at)
);

-- Add club settings columns if they don't exist
ALTER TABLE clubs 
ADD COLUMN IF NOT EXISTS clubspace_enabled BOOLEAN DEFAULT FALSE,
ADD COLUMN IF NOT EXISTS classhelp_enabled BOOLEAN DEFAULT FALSE,
ADD COLUMN IF NOT EXISTS whitelist_enabled BOOLEAN DEFAULT FALSE,
ADD COLUMN IF NOT EXISTS sep_sat_enabled BOOLEAN DEFAULT FALSE,
ADD COLUMN IF NOT EXISTS sep_subject_enabled BOOLEAN DEFAULT FALSE,
ADD COLUMN IF NOT EXISTS time_multiplier DECIMAL(3,2) DEFAULT 1.4,
ADD COLUMN IF NOT EXISTS sat_math_minimum INT DEFAULT 750,
ADD COLUMN IF NOT EXISTS sat_randg_minimum INT DEFAULT 740,
ADD COLUMN IF NOT EXISTS session_length_sat INT DEFAULT 40,
ADD COLUMN IF NOT EXISTS session_length_subject INT DEFAULT 40,
ADD COLUMN IF NOT EXISTS logo_url VARCHAR(255);

-- Add club_whitelist table for whitelisted tutors
CREATE TABLE IF NOT EXISTS club_whitelist (
  id INT AUTO_INCREMENT PRIMARY KEY,
  club_id INT NOT NULL,
  user_id INT NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (club_id) REFERENCES clubs(id),
  FOREIGN KEY (user_id) REFERENCES users(id),
  UNIQUE KEY unique_club_user (club_id, user_id),
  INDEX idx_club_id (club_id)
);

-- Add club_whitelist_settings table
CREATE TABLE IF NOT EXISTS club_whitelist_settings (
  club_id INT PRIMARY KEY,
  id INT NOT NULL DEFAULT 0,
  whitelist_sat BOOLEAN DEFAULT FALSE,
  whitelist_act BOOLEAN DEFAULT FALSE,
  whitelist_subject BOOLEAN DEFAULT FALSE,
  whitelist_classhelp BOOLEAN DEFAULT FALSE,
  FOREIGN KEY (club_id) REFERENCES clubs(id)
);

-- Add club_subjects table
CREATE TABLE IF NOT EXISTS club_subjects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  club_id INT NOT NULL,
  subject_name VARCHAR(100) NOT NULL,
  description TEXT,
  active BOOLEAN DEFAULT TRUE,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (club_id) REFERENCES clubs(id),
  INDEX idx_club_active (club_id, active)
);