import { describe, it, expect, beforeAll, afterAll, beforeEach } from '@jest/globals'
import { prismaTest, setupTestDatabase, teardownTestDatabase, cleanTables } from './utils/db'
import { createTestCredentials, createAuthHeaders } from './utils/auth'
import { format, addDays, addHours } from 'date-fns'

describe('Tutoring System Tests', () => {
  let testData: any
  let authHeaders: { tutee: string; tutor: string; admin: string }

  beforeAll(async () => {
    testData = await setupTestDatabase()
    
    // Create authenticated sessions for different user types
    authHeaders = {
      tutee: await createAuthHeaders('tutee'),
      tutor: await createAuthHeaders('tutor'),
      admin: await createAuthHeaders('admin')
    }
  })

  afterAll(async () => {
    await teardownTestDatabase()
  })

  beforeEach(async () => {
    await cleanTables(['TutorSession', 'SessionTutee', 'TuteeEnrollment', 'TutorQualification'])
  })

  describe('Subject Enrollment', () => {
    it('should allow tutee to enroll in a subject', async () => {
      const response = await fetch('http://localhost:3000/api/tutee/enroll', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Cookie': authHeaders.tutee
        },
        body: JSON.stringify({
          subjectId: testData.subjects.mathSubject.id
        })
      })

      expect(response.status).toBe(201)
      const data = await response.json()
      expect(data.success).toBe(true)

      // Verify enrollment
      const enrollment = await prismaTest.tuteeEnrollment.findFirst({
        where: {
          tutee_id: testData.users.tutee.id,
          subject_id: testData.subjects.mathSubject.id
        }
      })
      expect(enrollment).toBeTruthy()
      expect(enrollment!.active).toBe(true)
    })

    it('should prevent duplicate enrollments', async () => {
      // First enrollment
      await prismaTest.tuteeEnrollment.create({
        data: {
          tutee_id: testData.users.tutee.id,
          subject_id: testData.subjects.mathSubject.id,
          active: true
        }
      })

      // Attempt duplicate
      const response = await fetch('http://localhost:3000/api/tutee/enroll', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Cookie': authHeaders.tutee
        },
        body: JSON.stringify({
          subjectId: testData.subjects.mathSubject.id
        })
      })

      expect(response.status).toBe(400)
      const data = await response.json()
      expect(data.error).toContain('already enrolled')
    })

    it('should allow tutee to unenroll from a subject', async () => {
      // Create enrollment
      await prismaTest.tuteeEnrollment.create({
        data: {
          tutee_id: testData.users.tutee.id,
          subject_id: testData.subjects.scienceSubject.id,
          active: true
        }
      })

      const response = await fetch('http://localhost:3000/api/tutee/delist', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Cookie': authHeaders.tutee
        },
        body: JSON.stringify({
          subjectId: testData.subjects.scienceSubject.id
        })
      })

      expect(response.status).toBe(200)
      
      // Verify enrollment is inactive
      const enrollment = await prismaTest.tuteeEnrollment.findFirst({
        where: {
          tutee_id: testData.users.tutee.id,
          subject_id: testData.subjects.scienceSubject.id
        }
      })
      expect(enrollment!.active).toBe(false)
    })
  })

  describe('Tutor Qualification', () => {
    it('should allow tutor to qualify for a subject', async () => {
      const response = await fetch('http://localhost:3000/api/tutor/enlist', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Cookie': authHeaders.tutor
        },
        body: JSON.stringify({
          subjectId: testData.subjects.mathSubject.id
        })
      })

      expect(response.status).toBe(201)
      
      // Verify qualification created
      const qualification = await prismaTest.tutorQualification.findFirst({
        where: {
          tutor_id: testData.users.tutor.id,
          subject_id: testData.subjects.mathSubject.id
        }
      })
      expect(qualification).toBeTruthy()
      expect(qualification!.qualified).toBe(false) // Not qualified until test passed
    })

    it('should handle tutor test completion', async () => {
      // Create qualification
      const qual = await prismaTest.tutorQualification.create({
        data: {
          tutor_id: testData.users.tutor.id,
          subject_id: testData.subjects.scienceSubject.id,
          qualified: false
        }
      })

      const response = await fetch('http://localhost:3000/api/tutor/test/complete', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Cookie': authHeaders.tutor
        },
        body: JSON.stringify({
          subjectId: testData.subjects.scienceSubject.id,
          score: 85
        })
      })

      expect(response.status).toBe(200)
      
      // Verify qualification updated
      const updated = await prismaTest.tutorQualification.findUnique({
        where: { id: qual.id }
      })
      expect(updated!.qualified).toBe(true)
      expect(updated!.test_score).toBe(85)
    })

    it('should fail tutor with low test score', async () => {
      // Create qualification
      await prismaTest.tutorQualification.create({
        data: {
          tutor_id: testData.users.tutor.id,
          subject_id: testData.subjects.mathSubject.id,
          qualified: false
        }
      })

      const response = await fetch('http://localhost:3000/api/tutor/test/complete', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Cookie': authHeaders.tutor
        },
        body: JSON.stringify({
          subjectId: testData.subjects.mathSubject.id,
          score: 65 // Below passing threshold
        })
      })

      expect(response.status).toBe(200)
      
      // Verify still not qualified
      const qual = await prismaTest.tutorQualification.findFirst({
        where: {
          tutor_id: testData.users.tutor.id,
          subject_id: testData.subjects.mathSubject.id
        }
      })
      expect(qual!.qualified).toBe(false)
      expect(qual!.test_score).toBe(65)
    })
  })

  describe('Session Creation', () => {
    beforeEach(async () => {
      // Ensure tutor is qualified
      await prismaTest.tutorQualification.create({
        data: {
          tutor_id: testData.users.tutor.id,
          subject_id: testData.subjects.mathSubject.id,
          qualified: true,
          test_score: 90
        }
      })

      // Ensure tutee is enrolled
      await prismaTest.tuteeEnrollment.create({
        data: {
          tutee_id: testData.users.tutee.id,
          subject_id: testData.subjects.mathSubject.id,
          active: true
        }
      })
    })

    it('should create individual tutoring session', async () => {
      const sessionDate = addDays(new Date(), 1)
      
      const response = await fetch('http://localhost:3000/api/session/create', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Cookie': authHeaders.tutor
        },
        body: JSON.stringify({
          subjectId: testData.subjects.mathSubject.id,
          sessionDate: format(sessionDate, 'yyyy-MM-dd'),
          startTime: '14:00',
          endTime: '15:00',
          sessionType: 'individual',
          topics: 'Algebra basics'
        })
      })

      expect(response.status).toBe(201)
      const data = await response.json()
      expect(data.success).toBe(true)
      expect(data.session.session_type).toBe('individual')
      expect(data.session.max_students).toBe(1)
    })

    it('should create group tutoring session', async () => {
      const sessionDate = addDays(new Date(), 2)
      
      const response = await fetch('http://localhost:3000/api/session/create', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Cookie': authHeaders.tutor
        },
        body: JSON.stringify({
          subjectId: testData.subjects.scienceSubject.id,
          sessionDate: format(sessionDate, 'yyyy-MM-dd'),
          startTime: '16:00',
          endTime: '17:00',
          sessionType: 'group',
          maxStudents: 5,
          groupTopic: 'Chemistry Lab Safety'
        })
      })

      expect(response.status).toBe(201)
      const data = await response.json()
      expect(data.success).toBe(true)
      expect(data.session.session_type).toBe('group')
      expect(data.session.max_students).toBe(5)
    })

    it('should prevent overlapping sessions', async () => {
      const sessionDate = addDays(new Date(), 3)
      
      // Create first session
      await prismaTest.tutorSession.create({
        data: {
          tutor_id: testData.users.tutor.id,
          subject_id: testData.subjects.mathSubject.id,
          session_date: sessionDate,
          start_time: '14:00',
          end_time: '15:00',
          status: 'scheduled',
          session_type: 'individual'
        }
      })

      // Attempt overlapping session
      const response = await fetch('http://localhost:3000/api/session/create', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Cookie': authHeaders.tutor
        },
        body: JSON.stringify({
          subjectId: testData.subjects.scienceSubject.id,
          sessionDate: format(sessionDate, 'yyyy-MM-dd'),
          startTime: '14:30',
          endTime: '15:30',
          sessionType: 'individual'
        })
      })

      expect(response.status).toBe(400)
      const data = await response.json()
      expect(data.error).toContain('overlapping')
    })
  })

  describe('Session Reservation', () => {
    let availableSession: any

    beforeEach(async () => {
      // Create qualified tutor
      await prismaTest.tutorQualification.create({
        data: {
          tutor_id: testData.users.tutor.id,
          subject_id: testData.subjects.mathSubject.id,
          qualified: true,
          test_score: 90
        }
      })

      // Create enrolled tutee
      await prismaTest.tuteeEnrollment.create({
        data: {
          tutee_id: testData.users.tutee.id,
          subject_id: testData.subjects.mathSubject.id,
          active: true
        }
      })

      // Create available session
      availableSession = await prismaTest.tutorSession.create({
        data: {
          tutor_id: testData.users.tutor.id,
          subject_id: testData.subjects.mathSubject.id,
          session_date: addDays(new Date(), 1),
          start_time: '15:00',
          end_time: '16:00',
          status: 'scheduled',
          session_type: 'individual'
        }
      })
    })

    it('should allow tutee to reserve session', async () => {
      const response = await fetch('http://localhost:3000/api/tutee/reserve', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Cookie': authHeaders.tutee
        },
        body: JSON.stringify({
          sessionId: availableSession.id
        })
      })

      expect(response.status).toBe(200)
      const data = await response.json()
      expect(data.success).toBe(true)

      // Verify reservation
      const sessionTutee = await prismaTest.sessionTutee.findFirst({
        where: {
          session_id: availableSession.id,
          tutee_id: testData.users.tutee.id
        }
      })
      expect(sessionTutee).toBeTruthy()
    })

    it('should prevent double booking for individual sessions', async () => {
      // First reservation
      await prismaTest.sessionTutee.create({
        data: {
          session_id: availableSession.id,
          tutee_id: testData.users.tutee.id
        }
      })

      // Create another tutee
      const tutee2 = await prismaTest.user.create({
        data: {
          email: 'tutee2@testschool.edu',
          username: 'tutee2',
          user_password: 'hash',
          salt: 'salt',
          first_name: 'Tutee',
          last_name: 'Two',
          school_id: testData.schools.school1.id,
          user_type: 'tutee',
          verified: true,
          grade: 11
        }
      })

      // Enroll tutee2
      await prismaTest.tuteeEnrollment.create({
        data: {
          tutee_id: tutee2.id,
          subject_id: testData.subjects.mathSubject.id,
          active: true
        }
      })

      // Get auth for tutee2
      const tutee2Auth = await createAuthHeaders('tutee', tutee2.id)

      // Attempt second reservation
      const response = await fetch('http://localhost:3000/api/tutee/reserve', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Cookie': tutee2Auth
        },
        body: JSON.stringify({
          sessionId: availableSession.id
        })
      })

      expect(response.status).toBe(400)
      const data = await response.json()
      expect(data.error).toContain('full')
    })

    it('should allow multiple reservations for group sessions', async () => {
      // Create group session
      const groupSession = await prismaTest.tutorSession.create({
        data: {
          tutor_id: testData.users.tutor.id,
          subject_id: testData.subjects.mathSubject.id,
          session_date: addDays(new Date(), 2),
          start_time: '17:00',
          end_time: '18:00',
          status: 'scheduled',
          session_type: 'group',
          max_students: 3
        }
      })

      // Create multiple tutees
      const tutees = []
      for (let i = 0; i < 3; i++) {
        const tutee = await prismaTest.user.create({
          data: {
            email: `grouptutor${i}@testschool.edu`,
            username: `grouptutee${i}`,
            user_password: 'hash',
            salt: 'salt',
            first_name: 'Group',
            last_name: `Tutee${i}`,
            school_id: testData.schools.school1.id,
            user_type: 'tutee',
            verified: true,
            grade: 10
          }
        })
        
        await prismaTest.tuteeEnrollment.create({
          data: {
            tutee_id: tutee.id,
            subject_id: testData.subjects.mathSubject.id,
            active: true
          }
        })
        
        tutees.push(tutee)
      }

      // Reserve for all tutees
      for (const tutee of tutees) {
        const auth = await createAuthHeaders('tutee', tutee.id)
        const response = await fetch('http://localhost:3000/api/tutee/reserve', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Cookie': auth
          },
          body: JSON.stringify({
            sessionId: groupSession.id
          })
        })
        expect(response.status).toBe(200)
      }

      // Verify all reservations
      const reservations = await prismaTest.sessionTutee.findMany({
        where: { session_id: groupSession.id }
      })
      expect(reservations.length).toBe(3)
    })
  })

  describe('Session Management', () => {
    let session: any

    beforeEach(async () => {
      // Create session with tutee
      session = await prismaTest.tutorSession.create({
        data: {
          tutor_id: testData.users.tutor.id,
          subject_id: testData.subjects.mathSubject.id,
          session_date: addDays(new Date(), 1),
          start_time: '14:00',
          end_time: '15:00',
          status: 'scheduled',
          session_type: 'individual'
        }
      })

      await prismaTest.sessionTutee.create({
        data: {
          session_id: session.id,
          tutee_id: testData.users.tutee.id
        }
      })
    })

    it('should allow tutor to update session', async () => {
      const response = await fetch(`http://localhost:3000/api/session/${session.id}/update`, {
        method: 'PATCH',
        headers: {
          'Content-Type': 'application/json',
          'Cookie': authHeaders.tutor
        },
        body: JSON.stringify({
          topics: 'Updated topic: Advanced Algebra',
          tutorNotes: 'Student needs help with quadratic equations'
        })
      })

      expect(response.status).toBe(200)
      
      const updated = await prismaTest.tutorSession.findUnique({
        where: { id: session.id }
      })
      expect(updated!.topics).toContain('Advanced Algebra')
      expect(updated!.tutor_notes).toContain('quadratic equations')
    })

    it('should allow tutee to cancel reservation', async () => {
      const response = await fetch('http://localhost:3000/api/tutee/cancel', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Cookie': authHeaders.tutee
        },
        body: JSON.stringify({
          sessionId: session.id
        })
      })

      expect(response.status).toBe(200)
      
      // Verify reservation removed
      const reservation = await prismaTest.sessionTutee.findFirst({
        where: {
          session_id: session.id,
          tutee_id: testData.users.tutee.id
        }
      })
      expect(reservation).toBeFalsy()
    })

    it('should allow tutor to cancel session', async () => {
      const response = await fetch(`http://localhost:3000/api/session/${session.id}/cancel`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Cookie': authHeaders.tutor
        },
        body: JSON.stringify({
          reason: 'Emergency - unable to attend'
        })
      })

      expect(response.status).toBe(200)
      
      const cancelled = await prismaTest.tutorSession.findUnique({
        where: { id: session.id }
      })
      expect(cancelled!.status).toBe('cancelled')
      expect(cancelled!.cancellation_reason).toContain('Emergency')
      expect(cancelled!.cancelled_by).toBe(testData.users.tutor.id)
    })

    it('should complete session and allow feedback', async () => {
      // Mark session as completed
      const completeResponse = await fetch(`http://localhost:3000/api/session/${session.id}/complete`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Cookie': authHeaders.tutor
        },
        body: JSON.stringify({
          comprehensionLevel: 4,
          tutorNotes: 'Student made good progress'
        })
      })

      expect(completeResponse.status).toBe(200)

      // Submit tutee feedback
      const feedbackResponse = await fetch('http://localhost:3000/api/tutee/feedback', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Cookie': authHeaders.tutee
        },
        body: JSON.stringify({
          sessionId: session.id,
          rating: 5,
          feedback: 'Great session!'
        })
      })

      expect(feedbackResponse.status).toBe(200)

      // Verify session updated
      const completed = await prismaTest.tutorSession.findUnique({
        where: { id: session.id }
      })
      expect(completed!.status).toBe('completed')
      expect(completed!.rating).toBe(5)
      expect(completed!.feedback).toBe('Great session!')
      expect(completed!.comprehension_level).toBe(4)
    })
  })

  describe('Availability Management', () => {
    it('should allow tutor to set availability', async () => {
      const availability = [
        { dayOfWeek: 1, startTime: '14:00', endTime: '17:00' },
        { dayOfWeek: 3, startTime: '15:00', endTime: '18:00' },
        { dayOfWeek: 5, startTime: '13:00', endTime: '16:00' }
      ]

      for (const slot of availability) {
        await prismaTest.tutorAvailability.create({
          data: {
            tutor_id: testData.users.tutor.id,
            day_of_week: slot.dayOfWeek,
            start_time: slot.startTime,
            end_time: slot.endTime
          }
        })
      }

      // Verify availability
      const tutorAvailability = await prismaTest.tutorAvailability.findMany({
        where: { tutor_id: testData.users.tutor.id }
      })
      expect(tutorAvailability.length).toBe(3)
    })

    it('should show available tutors for subject', async () => {
      // Create qualified tutors
      await prismaTest.tutorQualification.create({
        data: {
          tutor_id: testData.users.tutor.id,
          subject_id: testData.subjects.mathSubject.id,
          qualified: true,
          test_score: 90
        }
      })

      // Set availability
      await prismaTest.tutorAvailability.create({
        data: {
          tutor_id: testData.users.tutor.id,
          day_of_week: new Date().getDay(),
          start_time: '14:00',
          end_time: '17:00'
        }
      })

      const response = await fetch(`http://localhost:3000/api/tutee/subjects/availability?subjectId=${testData.subjects.mathSubject.id}`, {
        headers: { 'Cookie': authHeaders.tutee }
      })

      expect(response.status).toBe(200)
      const data = await response.json()
      expect(data.tutors).toBeInstanceOf(Array)
      expect(data.tutors.length).toBeGreaterThan(0)
      expect(data.tutors[0].id).toBe(testData.users.tutor.id)
    })
  })

  describe('Hour Logging', () => {
    it('should log hours for completed sessions', async () => {
      // Create completed session
      const session = await prismaTest.tutorSession.create({
        data: {
          tutor_id: testData.users.tutor.id,
          subject_id: testData.subjects.mathSubject.id,
          session_date: new Date(),
          start_time: '14:00',
          end_time: '15:00',
          status: 'completed',
          session_type: 'individual'
        }
      })

      // Hours should be logged automatically on completion
      const hourLog = await prismaTest.hourLog.findFirst({
        where: {
          user_id: testData.users.tutor.id,
          session_id: session.id
        }
      })

      expect(hourLog).toBeTruthy()
      expect(hourLog!.hours).toBe(1) // 1 hour session
    })

    it('should allow hour redemption', async () => {
      // Create hour logs
      for (let i = 0; i < 5; i++) {
        await prismaTest.hourLog.create({
          data: {
            user_id: testData.users.tutor.id,
            hours: 2,
            description: `Session ${i + 1}`
          }
        })
      }

      const response = await fetch('http://localhost:3000/api/admin/hours/redeem', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Cookie': authHeaders.admin
        },
        body: JSON.stringify({
          userId: testData.users.tutor.id,
          hours: 5,
          reason: 'Community service certificate'
        })
      })

      expect(response.status).toBe(201)

      // Verify redemption
      const redemption = await prismaTest.hourRedemption.findFirst({
        where: { user_id: testData.users.tutor.id }
      })
      expect(redemption).toBeTruthy()
      expect(redemption!.hours_redeemed).toBe(5)
      expect(redemption!.approved_by).toBe(testData.users.admin.id)
    })
  })
})