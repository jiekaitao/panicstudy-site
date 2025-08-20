-- Add blog permissions and bio fields to users table
ALTER TABLE users 
ADD COLUMN bio TEXT,
ADD COLUMN blogging_perms_public BOOLEAN DEFAULT FALSE,
ADD COLUMN blogging_perms_school BOOLEAN DEFAULT FALSE;

-- Grant blog permissions to some test users (optional)
-- UPDATE users SET blogging_perms_public = TRUE WHERE id IN (1, 2, 3);