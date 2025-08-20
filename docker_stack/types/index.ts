// User types
export type UserType = 'student' | 'tutor' | 'parent' | 'admin';

export interface User {
  id: number;
  email: string;
  firstName: string;
  lastName: string;
  userType: UserType;
  phoneNumber?: string;
  address?: string;
  city?: string;
  state?: string;
  zipCode?: string;
  dateOfBirth?: Date;
  profilePicture?: string;
  bio?: string;
  isActive: boolean;
  emailVerified: boolean;
  createdAt: Date;
  updatedAt: Date;
}

// Session types
export type SessionStatus = 'scheduled' | 'in_progress' | 'completed' | 'cancelled';
export type SessionType = 'online' | 'in_person';

export interface Session {
  id: number;
  tutorId: number;
  studentId: number;
  subject: string;
  startTime: Date;
  endTime: Date;
  duration: number;
  status: SessionStatus;
  sessionType: SessionType;
  location?: string;
  meetingLink?: string;
  notes?: string;
  price: number;
  createdAt: Date;
  updatedAt: Date;
}

// Tutor profile
export interface TutorProfile {
  id: number;
  userId: number;
  subjects: string[];
  education?: string;
  experience?: string;
  hourlyRate: number;
  availability: Record<string, any>;
  rating?: number;
  totalReviews: number;
  backgroundCheck: boolean;
}

// Student profile
export interface StudentProfile {
  id: number;
  userId: number;
  gradeLevel?: string;
  school?: string;
  subjects: string[];
  learningStyle?: string;
  goals?: string;
  parentId?: number;
}

// Message types
export interface Message {
  id: number;
  senderId: number;
  receiverId: number;
  sessionId?: number;
  content: string;
  isRead: boolean;
  createdAt: Date;
}

// Payment types
export type PaymentStatus = 'pending' | 'completed' | 'failed' | 'refunded';

export interface Payment {
  id: number;
  userId: number;
  sessionId: number;
  amount: number;
  status: PaymentStatus;
  paymentMethod: string;
  transactionId?: string;
  createdAt: Date;
  updatedAt: Date;
}

// Review types
export interface Review {
  id: number;
  sessionId: number;
  studentId: number;
  rating: number;
  comment?: string;
  createdAt: Date;
}