-- Create psp_questions table for storing Personal Study Plan questions
CREATE TABLE IF NOT EXISTS psp_questions (
    id SERIAL PRIMARY KEY,
    user_id INTEGER NOT NULL,
    question VARCHAR(20) NOT NULL, -- Format: test.section.question (e.g., "5.2.34")
    comprehension VARCHAR(1) NOT NULL DEFAULT 'R' CHECK (comprehension IN ('R', 'Y', 'G', 'P')), -- Red, Yellow, Green, Purple (archived)
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_by INTEGER, -- User ID of the tutor who last updated this
    session_added INTEGER, -- Session ID where this question was added
    times_reviewed INTEGER DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    UNIQUE(user_id, question),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (session_added) REFERENCES sep_sessions(session_id) ON DELETE SET NULL
);

-- Create indexes for psp_questions
CREATE INDEX idx_psp_questions_user_id ON psp_questions(user_id);
CREATE INDEX idx_psp_questions_comprehension ON psp_questions(comprehension);
CREATE INDEX idx_psp_questions_last_updated ON psp_questions(last_updated);
CREATE INDEX idx_psp_questions_question ON psp_questions(question);

-- Create psp_saqs table for Specifically Asked Questions
CREATE TABLE IF NOT EXISTS psp_saqs (
    id SERIAL PRIMARY KEY,
    user_id INTEGER NOT NULL,
    question VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Create index for psp_saqs
CREATE INDEX idx_psp_saqs_user_id ON psp_saqs(user_id);

-- Create question_pools table for session question pools
CREATE TABLE IF NOT EXISTS question_pools (
    id SERIAL PRIMARY KEY,
    session_id INTEGER NOT NULL UNIQUE,
    question_pool JSONB NOT NULL,
    difficulty_factor INTEGER DEFAULT 3,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (session_id) REFERENCES sep_sessions(session_id) ON DELETE CASCADE
);

-- Create index for question_pools
CREATE INDEX idx_question_pools_session_id ON question_pools(session_id);

-- Create trigger to update updated_at timestamp
CREATE OR REPLACE FUNCTION update_updated_at_column()
RETURNS TRIGGER AS $$
BEGIN
    NEW.updated_at = CURRENT_TIMESTAMP;
    RETURN NEW;
END;
$$ language 'plpgsql';

CREATE TRIGGER update_question_pools_updated_at BEFORE UPDATE
    ON question_pools FOR EACH ROW EXECUTE FUNCTION update_updated_at_column();