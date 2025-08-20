export interface Tutor {
  user_id: number;
  time_enlisted: number;
  enlisted_as: 'SAT.MATH' | 'SAT.GRAMMAR';
  status: 'enlisted' | 'tutoring';
  club_id: number;
}

export interface Tutee {
  user_id: number;
  time_enlisted: number;
  status: 'SAT.waiting' | 'SAT.active';
  sat_math_score: number;
  sat_randg_score: number;
  club_id: number;
  composite_score?: number;
}

export interface MatchingResult {
  mathTutor: Tutor | null;
  grammarTutor: Tutor | null;
  tutees: Tutee[];
  sessionId?: number;
}

export interface SessionConfig {
  type: 'SAT' | 'ACT';
  club_id: number;
  length: number;
  math_tutor_rating: string;
  grammar_tutor_rating: string;
}

export interface EmailRecipient {
  user_id: number;
  email: string;
  name: string;
}

export interface TutorTuteeRatio {
  ratio: number;
  tutorCount: number;
  tuteeCount: number;
}