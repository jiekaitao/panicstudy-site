-- Add missing fields to sep_sessions table
ALTER TABLE sep_sessions 
ADD COLUMN IF NOT EXISTS zoom_info TEXT,
ADD COLUMN IF NOT EXISTS id_tutee_array TEXT;