-- Create class_help_requests table
CREATE TABLE IF NOT EXISTS class_help_requests (
    request_id SERIAL PRIMARY KEY,
    teacher_name VARCHAR(50) NOT NULL,
    description VARCHAR(500) NOT NULL,
    location VARCHAR(100) NOT NULL,
    time VARCHAR(100) NOT NULL,
    spots INTEGER NOT NULL,
    club_id INTEGER NOT NULL REFERENCES clubs(club_id),
    requester_id INTEGER NOT NULL REFERENCES users(id),
    student_ids JSON DEFAULT '{}',
    status INTEGER DEFAULT 0, -- 0=active, 1=paused, 2=closed, 3=ended
    notify_new_signup INTEGER DEFAULT 1,
    time_stamp INTEGER NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (club_id) REFERENCES clubs(club_id),
    FOREIGN KEY (requester_id) REFERENCES users(id)
);

-- Create indexes
CREATE INDEX idx_class_help_requests_club_id ON class_help_requests(club_id);
CREATE INDEX idx_class_help_requests_requester_id ON class_help_requests(requester_id);
CREATE INDEX idx_class_help_requests_status ON class_help_requests(status);