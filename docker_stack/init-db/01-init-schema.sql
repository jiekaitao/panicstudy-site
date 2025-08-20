-- PanicStudy PostgreSQL Schema Initialization
-- Converted from MySQL to PostgreSQL

-- Enable necessary extensions
CREATE EXTENSION IF NOT EXISTS "uuid-ossp";
CREATE EXTENSION IF NOT EXISTS "pgcrypto";

-- Drop existing tables if they exist (in reverse order of dependencies)
DROP TABLE IF EXISTS blogs CASCADE;
DROP TABLE IF EXISTS supports CASCADE;
DROP TABLE IF EXISTS stats CASCADE;
DROP TABLE IF EXISTS supporters CASCADE;
DROP TABLE IF EXISTS class_help_requests CASCADE;
DROP TABLE IF EXISTS sep_sessions CASCADE;
DROP TABLE IF EXISTS tutees CASCADE;
DROP TABLE IF EXISTS tutors CASCADE;
DROP TABLE IF EXISTS users CASCADE;
DROP TABLE IF EXISTS clubs CASCADE;

-- Create clubs table first (referenced by users)
CREATE TABLE clubs (
    club_id SERIAL PRIMARY KEY,
    club_school VARCHAR(255) NOT NULL,
    domain VARCHAR(255) UNIQUE NOT NULL,
    status VARCHAR(50) DEFAULT 'unverified', -- unverified, lvl1, lvl2
    created_at INTEGER NOT NULL, -- Unix timestamp
    created_by INTEGER NOT NULL,
    school_state VARCHAR(50),
    school_type VARCHAR(50), -- high_school, middle_school, etc.
    logo TEXT,
    district_wide_email VARCHAR(255),
    school_code VARCHAR(50),
    supporter_end_date INTEGER, -- Unix timestamp
    supporter_start_date INTEGER, -- Unix timestamp
    sep_enabled BOOLEAN DEFAULT FALSE,
    subjects_list TEXT, -- JSON array of subjects
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create indexes for clubs
CREATE INDEX idx_clubs_domain ON clubs(domain);
CREATE INDEX idx_clubs_status ON clubs(status);

-- Create users table
CREATE TABLE users (
    id SERIAL PRIMARY KEY,
    username VARCHAR(255) UNIQUE NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL, -- Hashed with custom salt
    name VARCHAR(255) NOT NULL,
    domain VARCHAR(255) NOT NULL, -- Email domain for club association
    status VARCHAR(50) DEFAULT 'unverified', -- unverified, verified, etc.
    club_id INTEGER REFERENCES clubs(club_id),
    admin_type VARCHAR(50), -- Type of admin privileges
    birthday INTEGER NOT NULL, -- Unix timestamp
    parent_id INTEGER REFERENCES users(id),
    parent_email VARCHAR(255),
    parent_verhash VARCHAR(255),
    verhash VARCHAR(255), -- Email verification hash
    passresethash VARCHAR(255), -- Password reset hash
    unredeemed_hours FLOAT DEFAULT 0,
    total_hours FLOAT DEFAULT 0,
    failed_logins INTEGER DEFAULT 0,
    last_ip VARCHAR(45),
    adschoice VARCHAR(50), -- Ad preferences
    purge_date INTEGER, -- Unix timestamp for data purge
    created_at INTEGER NOT NULL, -- Unix timestamp
    updated_at INTEGER -- Unix timestamp
);

-- Create indexes for users
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_users_username ON users(username);
CREATE INDEX idx_users_domain ON users(domain);
CREATE INDEX idx_users_club_id ON users(club_id);
CREATE INDEX idx_users_verhash ON users(verhash);
CREATE INDEX idx_users_passresethash ON users(passresethash);

-- Add foreign key constraint for clubs.created_by after users table is created
ALTER TABLE clubs ADD CONSTRAINT fk_clubs_created_by FOREIGN KEY (created_by) REFERENCES users(id);

-- Create tutors table
CREATE TABLE tutors (
    id SERIAL PRIMARY KEY,
    user_id INTEGER UNIQUE NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    status VARCHAR(50) DEFAULT 'inactive', -- inactive, active, suspended
    enlisted_as VARCHAR(50), -- SAT, ACT, SUBJECT
    sat_math_score INTEGER,
    sat_randg_score INTEGER, -- Reading and Grammar
    time_enlisted INTEGER, -- Unix timestamp
    phone_num VARCHAR(20),
    training VARCHAR(50) DEFAULT 'incomplete', -- incomplete, complete
    training_step INTEGER DEFAULT 0,
    tutor_profile TEXT, -- JSON array of subject confidences
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create indexes for tutors
CREATE INDEX idx_tutors_user_id ON tutors(user_id);
CREATE INDEX idx_tutors_enlisted_as ON tutors(enlisted_as);
CREATE INDEX idx_tutors_status ON tutors(status);

-- Create tutees table
CREATE TABLE tutees (
    id SERIAL PRIMARY KEY,
    user_id INTEGER UNIQUE NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    status VARCHAR(50) DEFAULT 'inactive', -- inactive, active, suspended
    sat_math_score INTEGER,
    sat_randg_score INTEGER,
    time_enlisted INTEGER, -- Unix timestamp
    phone_num VARCHAR(20),
    psp TEXT DEFAULT '', -- PSP (Personal Study Plan) data
    psat BOOLEAN DEFAULT FALSE, -- True if scores are PSAT scores
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create indexes for tutees
CREATE INDEX idx_tutees_user_id ON tutees(user_id);
CREATE INDEX idx_tutees_status ON tutees(status);

-- Create sep_sessions table
CREATE TABLE sep_sessions (
    session_id SERIAL PRIMARY KEY,
    type VARCHAR(50) NOT NULL, -- SAT, SUBJECT
    id_tutor_math INTEGER REFERENCES users(id),
    id_tutor_grammar INTEGER REFERENCES users(id),
    id_tutor INTEGER REFERENCES users(id), -- For subject tutoring
    id_tutee INTEGER NOT NULL REFERENCES users(id),
    time_stamp INTEGER NOT NULL, -- Unix timestamp
    math_tutor_rating INTEGER CHECK (math_tutor_rating >= 1 AND math_tutor_rating <= 5),
    grammar_tutor_rating INTEGER CHECK (grammar_tutor_rating >= 1 AND grammar_tutor_rating <= 5),
    club_id INTEGER NOT NULL REFERENCES clubs(club_id),
    length INTEGER, -- Session length in minutes
    subject VARCHAR(255), -- For subject tutoring
    subject_desc TEXT,
    subject_file VARCHAR(255),
    tutee_survey_hash VARCHAR(255),
    tutor_survey_hash VARCHAR(255),
    zoom_meeting_id VARCHAR(255),
    zoom_join_url TEXT,
    zoom_start_url TEXT,
    difficulty_factor INTEGER CHECK (difficulty_factor >= 1 AND difficulty_factor <= 5),
    status VARCHAR(50) DEFAULT 'pending', -- pending, active, completed, cancelled
    agreed_time INTEGER, -- Unix timestamp of agreed session time
    agreed_length INTEGER, -- Agreed session length in minutes
    tutor1 INTEGER, -- Alternative tutor ID field
    tutor2 INTEGER, -- Alternative tutor ID field
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create indexes for sep_sessions
CREATE INDEX idx_sep_sessions_type ON sep_sessions(type);
CREATE INDEX idx_sep_sessions_id_tutee ON sep_sessions(id_tutee);
CREATE INDEX idx_sep_sessions_id_tutor_math ON sep_sessions(id_tutor_math);
CREATE INDEX idx_sep_sessions_id_tutor_grammar ON sep_sessions(id_tutor_grammar);
CREATE INDEX idx_sep_sessions_id_tutor ON sep_sessions(id_tutor);
CREATE INDEX idx_sep_sessions_club_id ON sep_sessions(club_id);
CREATE INDEX idx_sep_sessions_time_stamp ON sep_sessions(time_stamp);
CREATE INDEX idx_sep_sessions_status ON sep_sessions(status);

-- Create class_help_requests table
CREATE TABLE class_help_requests (
    id SERIAL PRIMARY KEY,
    user_id INTEGER NOT NULL REFERENCES users(id),
    club_id INTEGER NOT NULL REFERENCES clubs(club_id),
    subject VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    preferred_time VARCHAR(255),
    status VARCHAR(50) DEFAULT 'open', -- open, matched, completed
    matched_tutor_id INTEGER REFERENCES users(id),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create indexes for class_help_requests
CREATE INDEX idx_class_help_requests_user_id ON class_help_requests(user_id);
CREATE INDEX idx_class_help_requests_club_id ON class_help_requests(club_id);
CREATE INDEX idx_class_help_requests_status ON class_help_requests(status);

-- Create supporters table
CREATE TABLE supporters (
    id SERIAL PRIMARY KEY,
    club_id INTEGER NOT NULL REFERENCES clubs(club_id),
    supporter_email VARCHAR(255) NOT NULL,
    amount_donated FLOAT NOT NULL,
    start_date INTEGER NOT NULL, -- Unix timestamp
    end_date INTEGER NOT NULL, -- Unix timestamp
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create indexes for supporters
CREATE INDEX idx_supporters_club_id ON supporters(club_id);
CREATE INDEX idx_supporters_email ON supporters(supporter_email);

-- Create stats table
CREATE TABLE stats (
    id SERIAL PRIMARY KEY,
    stat_name VARCHAR(255) UNIQUE NOT NULL,
    stat_value VARCHAR(255) NOT NULL,
    last_updated INTEGER NOT NULL, -- Unix timestamp
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create index for stats
CREATE INDEX idx_stats_stat_name ON stats(stat_name);

-- Create supports table (support tickets)
CREATE TABLE supports (
    id SERIAL PRIMARY KEY,
    user_id INTEGER NOT NULL REFERENCES users(id),
    ticket_type VARCHAR(100) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    status VARCHAR(50) DEFAULT 'open', -- open, in_progress, resolved, closed
    priority VARCHAR(50) DEFAULT 'normal', -- low, normal, high, urgent
    assigned_to INTEGER REFERENCES users(id),
    resolution TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create indexes for supports
CREATE INDEX idx_supports_user_id ON supports(user_id);
CREATE INDEX idx_supports_status ON supports(status);
CREATE INDEX idx_supports_priority ON supports(priority);

-- Create blogs table
CREATE TABLE blogs (
    id SERIAL PRIMARY KEY,
    author_id INTEGER NOT NULL REFERENCES users(id),
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    content TEXT NOT NULL,
    excerpt TEXT,
    featured_image VARCHAR(255),
    category VARCHAR(100),
    tags TEXT, -- JSON array of tags
    status VARCHAR(50) DEFAULT 'draft', -- draft, published, archived
    view_count INTEGER DEFAULT 0,
    published_at TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create indexes for blogs
CREATE INDEX idx_blogs_author_id ON blogs(author_id);
CREATE INDEX idx_blogs_slug ON blogs(slug);
CREATE INDEX idx_blogs_status ON blogs(status);
CREATE INDEX idx_blogs_published_at ON blogs(published_at);

-- Create update timestamp triggers
CREATE OR REPLACE FUNCTION update_updated_at_column()
RETURNS TRIGGER AS $$
BEGIN
    NEW.updated_at = CURRENT_TIMESTAMP;
    RETURN NEW;
END;
$$ language 'plpgsql';

-- Apply update triggers to all tables with updated_at
CREATE TRIGGER update_clubs_updated_at BEFORE UPDATE ON clubs
    FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();

CREATE TRIGGER update_tutors_updated_at BEFORE UPDATE ON tutors
    FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();

CREATE TRIGGER update_tutees_updated_at BEFORE UPDATE ON tutees
    FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();

CREATE TRIGGER update_sep_sessions_updated_at BEFORE UPDATE ON sep_sessions
    FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();

CREATE TRIGGER update_class_help_requests_updated_at BEFORE UPDATE ON class_help_requests
    FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();

CREATE TRIGGER update_supporters_updated_at BEFORE UPDATE ON supporters
    FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();

CREATE TRIGGER update_stats_updated_at BEFORE UPDATE ON stats
    FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();

CREATE TRIGGER update_supports_updated_at BEFORE UPDATE ON supports
    FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();

CREATE TRIGGER update_blogs_updated_at BEFORE UPDATE ON blogs
    FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();

-- Insert initial system stats
INSERT INTO stats (stat_name, stat_value, last_updated) VALUES
    ('total_users', '0', EXTRACT(EPOCH FROM CURRENT_TIMESTAMP)::INTEGER),
    ('total_sessions', '0', EXTRACT(EPOCH FROM CURRENT_TIMESTAMP)::INTEGER),
    ('active_tutors', '0', EXTRACT(EPOCH FROM CURRENT_TIMESTAMP)::INTEGER),
    ('active_tutees', '0', EXTRACT(EPOCH FROM CURRENT_TIMESTAMP)::INTEGER);

-- Create a default admin user (password should be changed immediately)
-- Password is 'changeme' hashed with bcrypt
INSERT INTO users (username, email, password, name, domain, status, admin_type, birthday, created_at) VALUES
    ('admin', 'admin@panicstudy.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 
     'System Administrator', 'panicstudy.com', 'verified', 'super_admin', 
     946684800, -- Jan 1, 2000 as Unix timestamp
     EXTRACT(EPOCH FROM CURRENT_TIMESTAMP)::INTEGER);

-- Grant permissions (adjust based on your PostgreSQL setup)
-- Example: GRANT ALL PRIVILEGES ON ALL TABLES IN SCHEMA public TO ps_host;
-- Example: GRANT ALL PRIVILEGES ON ALL SEQUENCES IN SCHEMA public TO ps_host;