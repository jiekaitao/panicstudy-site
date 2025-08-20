import { describe, it, expect, beforeAll, afterAll } from '@jest/globals'
import { setupTestDatabase, teardownTestDatabase, prismaTest } from '../utils/db'
import { format, addDays, addMinutes } from 'date-fns'

describe('E2E: Session Lifecycle', () => {
  let testData: any
  let tutorId: number
  let tuteeId: number
  let mathSubjectId: number

  beforeAll(async () => {
    testData = await setupTestDatabase()
    mathSubjectId = testData.subjects.mathSubject.id
  })

  afterAll(async () => {
    await teardownTestDatabase()
  })

  describe('Complete Individual Session Flow', () => {
    let sessionId: number

    beforeAll(async () => {
      // Create tutor and tutee
      const tutor = await prismaTest.user.create({
        data: {
          email: 'sessiontutor@testschool.edu',
          username: 'sessiontutor',
          user_password: '$2a$10$test',
          salt: 'test',
          first_name: 'Session',
          last_name: 'Tutor',
          school_id: testData.schools.school1.id,
          user_type: 'tutor',
          verified: true,
          grade: 12
        }
      })
      tutorId = tutor.id

      const tutee = await prismaTest.user.create({
        data: {
          email: 'sessiontutee@testschool.edu',
          username: 'sessiontutee',
          user_password: '$2a$10$test',
          salt: 'test',
          first_name: 'Session',
          last_name: 'Tutee',
          school_id: testData.schools.school1.id,
          user_type: 'tutee',
          verified: true,
          grade: 10
        }
      })
      tuteeId = tutee.id

      // Qualify tutor and enroll tutee
      await prismaTest.tutorQualification.create({
        data: {
          tutor_id: tutorId,
          subject_id: mathSubjectId,
          qualified: true,
          test_score: 88
        }
      })

      await prismaTest.tuteeEnrollment.create({
        data: {
          tutee_id: tuteeId,
          subject_id: mathSubjectId,
          active: true
        }
      })
    })

    it('should complete full session lifecycle with chat', async () => {
      // Step 1: Tutor creates session
      const sessionDate = addDays(new Date(), 1)
      const session = await prismaTest.tutorSession.create({
        data: {
          tutor_id: tutorId,
          subject_id: mathSubjectId,
          session_date: sessionDate,
          start_time: '16:00',
          end_time: '17:00',
          status: 'scheduled',
          session_type: 'individual',
          topics: 'Quadratic equations and graphing'
        }
      })
      sessionId = session.id

      // Step 2: Tutee reserves session
      await prismaTest.sessionTutee.create({
        data: {
          session_id: sessionId,
          tutee_id: tuteeId
        }
      })

      // Step 3: Session day - both join chat room
      // Simulate session starting
      await prismaTest.tutorSession.update({
        where: { id: sessionId },
        data: { status: 'in_progress' }
      })

      // Create chat room for session
      const chatRoom = await prismaTest.chatRoom.create({
        data: {
          name: `session_${sessionId}`,
          type: 'session',
          session_id: sessionId,
          created_by: tutorId
        }
      })

      // Both users join chat room
      await prismaTest.chatRoomMember.createMany({
        data: [
          {
            room_id: chatRoom.id,
            user_id: tutorId,
            role: 'moderator'
          },
          {
            room_id: chatRoom.id,
            user_id: tuteeId,
            role: 'member'
          }
        ]
      })

      // Step 4: Exchange messages during session
      const messages = [
        { user_id: tutorId, content: 'Hi! Ready to start our session on quadratic equations?' },
        { user_id: tuteeId, content: 'Yes! I have some questions about the homework.' },
        { user_id: tutorId, content: 'Great! Let\'s start with problem 1. Can you share what you\'ve tried?' },
        { user_id: tuteeId, content: 'I tried using the quadratic formula but got stuck...' },
        { user_id: tutorId, content: 'No problem! Let me share the step-by-step approach...' }
      ]

      for (const msg of messages) {
        await prismaTest.chatMessage.create({
          data: {
            room_id: chatRoom.id,
            user_id: msg.user_id,
            content: msg.content,
            message_type: 'text'
          }
        })
      }

      // Step 5: Complete session
      await prismaTest.tutorSession.update({
        where: { id: sessionId },
        data: {
          status: 'completed',
          comprehension_level: 4,
          tutor_notes: 'Student showed good understanding of quadratic formula. Needs more practice with graphing.',
          end_time: format(addMinutes(new Date(), 60), 'HH:mm')
        }
      })

      // Log hours automatically
      await prismaTest.hourLog.create({
        data: {
          user_id: tutorId,
          hours: 1,
          session_id: sessionId,
          description: 'Math tutoring - Quadratic equations'
        }
      })

      // Step 6: Tutee provides feedback
      await prismaTest.tutorSession.update({
        where: { id: sessionId },
        data: {
          rating: 5,
          feedback: 'Very helpful session! The tutor explained everything clearly.'
        }
      })

      // Verify session completion
      const completedSession = await prismaTest.tutorSession.findUnique({
        where: { id: sessionId },
        include: {
          tutor: true,
          tutees: true,
          chat_rooms: {
            include: {
              messages: true
            }
          }
        }
      })

      expect(completedSession!.status).toBe('completed')
      expect(completedSession!.rating).toBe(5)
      expect(completedSession!.chat_rooms[0].messages.length).toBe(5)
    })
  })

  describe('Group Session with Multiple Students', () => {
    let groupSessionId: number
    let tuteeIds: number[] = []

    it('should handle group session dynamics', async () => {
      // Step 1: Create group session
      const groupSession = await prismaTest.tutorSession.create({
        data: {
          tutor_id: tutorId,
          subject_id: mathSubjectId,
          session_date: addDays(new Date(), 2),
          start_time: '18:00',
          end_time: '19:30',
          status: 'scheduled',
          session_type: 'group',
          max_students: 5,
          group_topic: 'SAT Math Practice - Geometry'
        }
      })
      groupSessionId = groupSession.id

      // Step 2: Create and enroll multiple students
      for (let i = 0; i < 4; i++) {
        const tutee = await prismaTest.user.create({
          data: {
            email: `groupstudent${i}@testschool.edu`,
            username: `groupstudent${i}`,
            user_password: '$2a$10$test',
            salt: 'test',
            first_name: 'Group',
            last_name: `Student${i}`,
            school_id: testData.schools.school1.id,
            user_type: 'tutee',
            verified: true,
            grade: 11
          }
        })

        await prismaTest.tuteeEnrollment.create({
          data: {
            tutee_id: tutee.id,
            subject_id: mathSubjectId,
            active: true
          }
        })

        await prismaTest.sessionTutee.create({
          data: {
            session_id: groupSessionId,
            tutee_id: tutee.id
          }
        })

        tuteeIds.push(tutee.id)
      }

      // Step 3: Session starts - create group chat
      const groupChat = await prismaTest.chatRoom.create({
        data: {
          name: `group_session_${groupSessionId}`,
          type: 'session',
          session_id: groupSessionId,
          created_by: tutorId
        }
      })

      // Add all participants
      await prismaTest.chatRoomMember.create({
        data: {
          room_id: groupChat.id,
          user_id: tutorId,
          role: 'moderator'
        }
      })

      for (const tuteeId of tuteeIds) {
        await prismaTest.chatRoomMember.create({
          data: {
            room_id: groupChat.id,
            user_id: tuteeId,
            role: 'member'
          }
        })
      }

      // Step 4: Interactive group session
      const groupMessages = [
        { user_id: tutorId, content: 'Welcome everyone! Today we\'ll practice geometry problems for the SAT.' },
        { user_id: tuteeIds[0], content: 'Should we start with triangles?' },
        { user_id: tutorId, content: 'Great suggestion! Let\'s begin with triangle properties.' },
        { user_id: tuteeIds[1], content: 'I have a question about the Pythagorean theorem' },
        { user_id: tutorId, content: 'Excellent question! Let me explain...' }
      ]

      for (const msg of groupMessages) {
        await prismaTest.chatMessage.create({
          data: {
            room_id: groupChat.id,
            user_id: msg.user_id,
            content: msg.content,
            message_type: 'text'
          }
        })
      }

      // Step 5: Complete group session
      await prismaTest.tutorSession.update({
        where: { id: groupSessionId },
        data: {
          status: 'completed',
          tutor_notes: 'Great group participation. Covered triangle properties and circle theorems.'
        }
      })

      // Log hours (1.5 hours for group session)
      await prismaTest.hourLog.create({
        data: {
          user_id: tutorId,
          hours: 1.5,
          session_id: groupSessionId,
          description: 'Group SAT Math session - Geometry'
        }
      })

      // Step 6: Multiple students provide feedback
      for (let i = 0; i < 3; i++) {
        await prismaTest.sessionFeedback.create({
          data: {
            session_id: groupSessionId,
            user_id: tuteeIds[i],
            rating: 4 + (i % 2), // Mix of 4 and 5 stars
            feedback: `Great group session! ${i === 0 ? 'Loved the practice problems.' : 'Very interactive.'}`
          }
        })
      }

      // Calculate average rating
      const feedbacks = await prismaTest.sessionFeedback.findMany({
        where: { session_id: groupSessionId }
      })

      const avgRating = feedbacks.reduce((sum, f) => sum + f.rating, 0) / feedbacks.length
      
      await prismaTest.tutorSession.update({
        where: { id: groupSessionId },
        data: { rating: Math.round(avgRating) }
      })

      // Verify group session
      const completedGroup = await prismaTest.tutorSession.findUnique({
        where: { id: groupSessionId },
        include: {
          tutees: true,
          _count: {
            select: { tutees: true }
          }
        }
      })

      expect(completedGroup!.status).toBe('completed')
      expect(completedGroup!._count.tutees).toBe(4)
      expect(completedGroup!.session_type).toBe('group')
    })
  })

  describe('Session Cancellation and Rescheduling', () => {
    it('should handle session cancellation by tutor', async () => {
      // Create session
      const session = await prismaTest.tutorSession.create({
        data: {
          tutor_id: tutorId,
          subject_id: mathSubjectId,
          session_date: addDays(new Date(), 3),
          start_time: '15:00',
          end_time: '16:00',
          status: 'scheduled',
          session_type: 'individual'
        }
      })

      // Tutee reserves
      await prismaTest.sessionTutee.create({
        data: {
          session_id: session.id,
          tutee_id: tuteeId
        }
      })

      // Tutor cancels with reason
      await prismaTest.tutorSession.update({
        where: { id: session.id },
        data: {
          status: 'cancelled',
          cancellation_reason: 'Emergency - family matter',
          cancelled_by: tutorId
        }
      })

      // Send notification to tutee (simulated)
      await prismaTest.notification.create({
        data: {
          user_id: tuteeId,
          type: 'session_cancelled',
          title: 'Session Cancelled',
          content: 'Your math tutoring session has been cancelled by the tutor.',
          related_id: session.id
        }
      })

      // Verify cancellation
      const cancelledSession = await prismaTest.tutorSession.findUnique({
        where: { id: session.id }
      })

      expect(cancelledSession!.status).toBe('cancelled')
      expect(cancelledSession!.cancelled_by).toBe(tutorId)
    })

    it('should handle last-minute cancellation by tutee', async () => {
      // Create session for tomorrow
      const session = await prismaTest.tutorSession.create({
        data: {
          tutor_id: tutorId,
          subject_id: mathSubjectId,
          session_date: addDays(new Date(), 1),
          start_time: '14:00',
          end_time: '15:00',
          status: 'scheduled',
          session_type: 'individual'
        }
      })

      // Tutee reserves
      const reservation = await prismaTest.sessionTutee.create({
        data: {
          session_id: session.id,
          tutee_id: tuteeId
        }
      })

      // Tutee cancels last minute (less than 24 hours)
      await prismaTest.sessionTutee.delete({
        where: {
          session_id_tutee_id: {
            session_id: session.id,
            tutee_id: tuteeId
          }
        }
      })

      // Record cancellation
      await prismaTest.cancellationLog.create({
        data: {
          user_id: tuteeId,
          session_id: session.id,
          cancelled_at: new Date(),
          was_last_minute: true
        }
      })

      // Session becomes available again
      const availableSession = await prismaTest.tutorSession.findUnique({
        where: { id: session.id },
        include: { tutees: true }
      })

      expect(availableSession!.tutees.length).toBe(0)
      expect(availableSession!.status).toBe('scheduled')
    })
  })

  describe('Session Chat and File Sharing', () => {
    it('should support file sharing during session', async () => {
      // Create session
      const session = await prismaTest.tutorSession.create({
        data: {
          tutor_id: tutorId,
          subject_id: mathSubjectId,
          session_date: new Date(),
          start_time: format(new Date(), 'HH:mm'),
          end_time: format(addMinutes(new Date(), 60), 'HH:mm'),
          status: 'in_progress',
          session_type: 'individual'
        }
      })

      await prismaTest.sessionTutee.create({
        data: {
          session_id: session.id,
          tutee_id: tuteeId
        }
      })

      // Create chat room
      const chatRoom = await prismaTest.chatRoom.create({
        data: {
          name: `session_${session.id}`,
          type: 'session',
          session_id: session.id,
          created_by: tutorId
        }
      })

      // Share practice problems (file)
      const fileMessage = await prismaTest.chatMessage.create({
        data: {
          room_id: chatRoom.id,
          user_id: tutorId,
          content: 'Here are the practice problems we discussed',
          message_type: 'file',
          file_url: '/uploads/sessions/math_practice_problems.pdf',
          file_name: 'math_practice_problems.pdf'
        }
      })

      // Share whiteboard image
      const imageMessage = await prismaTest.chatMessage.create({
        data: {
          room_id: chatRoom.id,
          user_id: tutorId,
          content: 'Whiteboard notes from our session',
          message_type: 'image',
          file_url: '/uploads/sessions/whiteboard_notes.png',
          file_name: 'whiteboard_notes.png'
        }
      })

      // Student shares homework
      const homeworkMessage = await prismaTest.chatMessage.create({
        data: {
          room_id: chatRoom.id,
          user_id: tuteeId,
          content: 'Here\'s my homework attempt',
          message_type: 'file',
          file_url: '/uploads/sessions/homework_attempt.jpg',
          file_name: 'homework_attempt.jpg'
        }
      })

      // Verify file messages
      const chatMessages = await prismaTest.chatMessage.findMany({
        where: {
          room_id: chatRoom.id,
          message_type: { in: ['file', 'image'] }
        }
      })

      expect(chatMessages.length).toBe(3)
      expect(chatMessages.some(m => m.file_name?.includes('practice_problems'))).toBe(true)
    })
  })

  describe('Session Analytics and Reporting', () => {
    it('should track session metrics', async () => {
      // Get all sessions for the tutor
      const tutorSessions = await prismaTest.tutorSession.findMany({
        where: { tutor_id: tutorId }
      })

      // Calculate metrics
      const metrics = {
        total: tutorSessions.length,
        completed: tutorSessions.filter(s => s.status === 'completed').length,
        cancelled: tutorSessions.filter(s => s.status === 'cancelled').length,
        individual: tutorSessions.filter(s => s.session_type === 'individual').length,
        group: tutorSessions.filter(s => s.session_type === 'group').length
      }

      expect(metrics.total).toBeGreaterThan(0)
      expect(metrics.completed).toBeGreaterThan(0)
      expect(metrics.cancelled).toBeGreaterThan(0)

      // Calculate average session rating
      const ratedSessions = await prismaTest.tutorSession.findMany({
        where: {
          tutor_id: tutorId,
          rating: { not: null }
        }
      })

      if (ratedSessions.length > 0) {
        const avgRating = ratedSessions.reduce((sum, s) => sum + (s.rating || 0), 0) / ratedSessions.length
        expect(avgRating).toBeGreaterThanOrEqual(4)
      }

      // Track subject distribution
      const subjectStats = await prismaTest.tutorSession.groupBy({
        by: ['subject_id'],
        where: { tutor_id: tutorId },
        _count: true
      })

      expect(subjectStats.length).toBeGreaterThan(0)
      expect(subjectStats[0]._count).toBeGreaterThan(0)
    })
  })
})