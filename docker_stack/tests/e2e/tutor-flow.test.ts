import { describe, it, expect, beforeAll, afterAll } from '@jest/globals'
import { setupTestDatabase, teardownTestDatabase, prismaTest } from '../utils/db'
import { format, addDays } from 'date-fns'

describe('E2E: Tutor Workflow', () => {
  let tutorId: number
  let tutorEmail: string
  let schoolId: number
  let mathSubjectId: number
  let scienceSubjectId: number

  beforeAll(async () => {
    const testData = await setupTestDatabase()
    schoolId = testData.schools.school1.id
    mathSubjectId = testData.subjects.mathSubject.id
    scienceSubjectId = testData.subjects.scienceSubject.id
  })

  afterAll(async () => {
    await teardownTestDatabase()
  })

  describe('Tutor Onboarding Process', () => {
    it('should complete tutor registration and qualification', async () => {
      // Step 1: Register as tutor
      tutorEmail = `e2etutor${Date.now()}@testschool.edu`
      const registerResponse = await fetch('http://localhost:3000/api/register', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          email: tutorEmail,
          password: 'TutorPass123!',
          confirmPassword: 'TutorPass123!',
          firstName: 'E2E',
          lastName: 'Tutor',
          grade: 12,
          userType: 'tutor',
          recaptchaToken: 'test-token'
        })
      })

      expect(registerResponse.status).toBe(201)

      // Get tutor from database
      const tutor = await prismaTest.user.findUnique({
        where: { email: tutorEmail }
      })
      expect(tutor).toBeTruthy()
      tutorId = tutor!.id

      // Step 2: Verify email (simulate)
      await prismaTest.user.update({
        where: { id: tutorId },
        data: { verified: true }
      })

      // Step 3: Complete training (simulate viewing training materials)
      // In real flow, tutor would go through training pages

      // Step 4: Take qualification test for Math
      await prismaTest.tutorQualification.create({
        data: {
          tutor_id: tutorId,
          subject_id: mathSubjectId,
          qualified: false // Not qualified until test passed
        }
      })

      // Simulate test completion with passing score
      const testScore = 85
      const qualification = await prismaTest.tutorQualification.findFirst({
        where: {
          tutor_id: tutorId,
          subject_id: mathSubjectId
        }
      })

      await prismaTest.tutorQualification.update({
        where: { id: qualification!.id },
        data: {
          qualified: true,
          test_score: testScore,
          test_taken_at: new Date()
        }
      })

      // Verify qualification
      const updatedQual = await prismaTest.tutorQualification.findUnique({
        where: { id: qualification!.id }
      })
      expect(updatedQual!.qualified).toBe(true)
      expect(updatedQual!.test_score).toBe(85)
    })
  })

  describe('Tutor Session Management', () => {
    let sessionId: number
    let tuteeId: number

    beforeAll(async () => {
      // Create a tutee for sessions
      const tutee = await prismaTest.user.create({
        data: {
          email: 'e2esesstutee@testschool.edu',
          username: 'e2esesstutee',
          user_password: '$2a$10$test',
          salt: 'test',
          first_name: 'Session',
          last_name: 'Tutee',
          school_id: schoolId,
          user_type: 'tutee',
          verified: true,
          grade: 10
        }
      })
      tuteeId = tutee.id

      // Enroll tutee in Math
      await prismaTest.tuteeEnrollment.create({
        data: {
          tutee_id: tuteeId,
          subject_id: mathSubjectId,
          active: true
        }
      })
    })

    it('should manage multiple sessions efficiently', async () => {
      // Step 1: Set weekly availability
      const availability = [
        { day_of_week: 1, start_time: '15:00', end_time: '18:00' }, // Monday
        { day_of_week: 3, start_time: '15:00', end_time: '18:00' }, // Wednesday
        { day_of_week: 5, start_time: '14:00', end_time: '17:00' }  // Friday
      ]

      for (const slot of availability) {
        await prismaTest.tutorAvailability.create({
          data: {
            tutor_id: tutorId,
            ...slot
          }
        })
      }

      // Step 2: Create multiple sessions
      const sessions = []
      for (let i = 0; i < 3; i++) {
        const session = await prismaTest.tutorSession.create({
          data: {
            tutor_id: tutorId,
            subject_id: mathSubjectId,
            session_date: addDays(new Date(), i + 1),
            start_time: '15:00',
            end_time: '16:00',
            status: 'scheduled',
            session_type: 'individual',
            topics: `Session ${i + 1} topics`
          }
        })
        sessions.push(session)
      }

      // Step 3: Students reserve sessions
      await prismaTest.sessionTutee.create({
        data: {
          session_id: sessions[0].id,
          tutee_id: tuteeId
        }
      })

      // Step 4: Complete first session
      sessionId = sessions[0].id
      await prismaTest.tutorSession.update({
        where: { id: sessionId },
        data: {
          status: 'completed',
          comprehension_level: 4,
          tutor_notes: 'Student grasped concepts well'
        }
      })

      // Step 5: Log hours
      const hourLog = await prismaTest.hourLog.create({
        data: {
          user_id: tutorId,
          hours: 1,
          session_id: sessionId,
          description: 'Math tutoring session'
        }
      })

      expect(hourLog).toBeTruthy()

      // Step 6: Check tutor statistics
      const completedSessions = await prismaTest.tutorSession.count({
        where: {
          tutor_id: tutorId,
          status: 'completed'
        }
      })
      expect(completedSessions).toBe(1)

      const totalHours = await prismaTest.hourLog.aggregate({
        where: { user_id: tutorId },
        _sum: { hours: true }
      })
      expect(totalHours._sum.hours).toBe(1)
    })
  })

  describe('Tutor Advanced Features', () => {
    it('should handle group sessions', async () => {
      // Create group session
      const groupSession = await prismaTest.tutorSession.create({
        data: {
          tutor_id: tutorId,
          subject_id: mathSubjectId,
          session_date: addDays(new Date(), 7),
          start_time: '16:00',
          end_time: '17:30',
          status: 'scheduled',
          session_type: 'group',
          max_students: 5,
          group_topic: 'SAT Math Prep'
        }
      })

      // Create multiple tutees
      const tutees = []
      for (let i = 0; i < 3; i++) {
        const tutee = await prismaTest.user.create({
          data: {
            email: `groupstudent${i}@testschool.edu`,
            username: `groupstudent${i}`,
            user_password: '$2a$10$test',
            salt: 'test',
            first_name: 'Group',
            last_name: `Student${i}`,
            school_id: schoolId,
            user_type: 'tutee',
            verified: true,
            grade: 11
          }
        })

        // Enroll in Math
        await prismaTest.tuteeEnrollment.create({
          data: {
            tutee_id: tutee.id,
            subject_id: mathSubjectId,
            active: true
          }
        })

        // Reserve spot in group session
        await prismaTest.sessionTutee.create({
          data: {
            session_id: groupSession.id,
            tutee_id: tutee.id
          }
        })

        tutees.push(tutee)
      }

      // Verify group session has multiple students
      const sessionWithTutees = await prismaTest.tutorSession.findUnique({
        where: { id: groupSession.id },
        include: { tutees: true }
      })

      expect(sessionWithTutees!.tutees.length).toBe(3)
      expect(sessionWithTutees!.max_students).toBe(5)
    })

    it('should manage PSP (Personalized Study Plan) sessions', async () => {
      // Get a tutee
      const tutee = await prismaTest.user.findFirst({
        where: { user_type: 'tutee', verified: true }
      })

      // Create PSP session
      const pspSession = await prismaTest.pSPSession.create({
        data: {
          tutor_id: tutorId,
          tutee_id: tutee!.id,
          subject_id: mathSubjectId,
          status: 'active',
          due_date: addDays(new Date(), 7)
        }
      })

      // Add practice questions
      const questions = [
        {
          question_text: 'Solve for x: 2x + 5 = 13',
          difficulty: 'easy' as const,
          order_index: 1
        },
        {
          question_text: 'Find the derivative of f(x) = 3x^2 + 2x - 1',
          difficulty: 'medium' as const,
          order_index: 2
        },
        {
          question_text: 'Prove that the sum of angles in a triangle is 180°',
          difficulty: 'hard' as const,
          order_index: 3
        }
      ]

      for (const q of questions) {
        await prismaTest.pSPQuestion.create({
          data: {
            session_id: pspSession.id,
            ...q
          }
        })
      }

      // Simulate student answering
      const question1 = await prismaTest.pSPQuestion.findFirst({
        where: {
          session_id: pspSession.id,
          order_index: 1
        }
      })

      await prismaTest.pSPQuestion.update({
        where: { id: question1!.id },
        data: {
          student_answer: 'x = 4',
          time_spent: 120
        }
      })

      // Tutor provides feedback
      await prismaTest.pSPQuestion.update({
        where: { id: question1!.id },
        data: {
          is_correct: true,
          tutor_feedback: 'Excellent work!',
          comprehension_level: 5
        }
      })

      // Verify PSP progress
      const completedQuestions = await prismaTest.pSPQuestion.count({
        where: {
          session_id: pspSession.id,
          is_correct: { not: null }
        }
      })
      expect(completedQuestions).toBe(1)
    })

    it('should participate in SAT prep program', async () => {
      // Qualify for SAT tutoring
      await prismaTest.tutorQualification.create({
        data: {
          tutor_id: tutorId,
          subject_id: mathSubjectId,
          qualified: true,
          test_score: 92,
          is_sat_qualified: true
        }
      })

      // Create SAT session
      const satSession = await prismaTest.sATSession.create({
        data: {
          session_date: addDays(new Date(), 14),
          max_students: 20,
          status: 'scheduled'
        }
      })

      // Assign tutor to SAT session
      await prismaTest.sATTutor.create({
        data: {
          session_id: satSession.id,
          tutor_id: tutorId,
          subject: 'math'
        }
      })

      // Create students for SAT session
      for (let i = 0; i < 5; i++) {
        const student = await prismaTest.user.create({
          data: {
            email: `satstudent${i}@testschool.edu`,
            username: `satstudent${i}`,
            user_password: '$2a$10$test',
            salt: 'test',
            first_name: 'SAT',
            last_name: `Student${i}`,
            school_id: schoolId,
            user_type: 'tutee',
            verified: true,
            grade: 11
          }
        })

        await prismaTest.sATEnrollment.create({
          data: {
            session_id: satSession.id,
            student_id: student.id
          }
        })
      }

      // Verify SAT session setup
      const satSessionWithData = await prismaTest.sATSession.findUnique({
        where: { id: satSession.id },
        include: {
          tutors: true,
          enrollments: true
        }
      })

      expect(satSessionWithData!.tutors.length).toBe(1)
      expect(satSessionWithData!.enrollments.length).toBe(5)
    })
  })

  describe('Tutor Performance and Recognition', () => {
    it('should track tutor performance metrics', async () => {
      // Get all completed sessions
      const completedSessions = await prismaTest.tutorSession.findMany({
        where: {
          tutor_id: tutorId,
          status: 'completed'
        }
      })

      // Calculate average rating (simulate some ratings)
      for (const session of completedSessions) {
        await prismaTest.tutorSession.update({
          where: { id: session.id },
          data: {
            rating: Math.floor(Math.random() * 2) + 4, // 4 or 5 stars
            feedback: 'Great tutor!'
          }
        })
      }

      // Calculate metrics
      const metrics = await prismaTest.tutorSession.aggregate({
        where: {
          tutor_id: tutorId,
          status: 'completed',
          rating: { not: null }
        },
        _avg: { rating: true },
        _count: true
      })

      expect(metrics._avg.rating).toBeGreaterThanOrEqual(4)
      expect(metrics._count).toBeGreaterThan(0)

      // Check total hours
      const totalHours = await prismaTest.hourLog.aggregate({
        where: { user_id: tutorId },
        _sum: { hours: true }
      })

      expect(totalHours._sum.hours).toBeGreaterThan(0)

      // Create hour redemption request
      if (totalHours._sum.hours && totalHours._sum.hours >= 5) {
        const redemption = await prismaTest.hourRedemption.create({
          data: {
            user_id: tutorId,
            hours_redeemed: 5,
            reason: 'Community service certificate',
            approved_by: 1 // Admin user
          }
        })

        expect(redemption).toBeTruthy()
        expect(redemption.hours_redeemed).toBe(5)
      }
    })
  })
})