import { describe, it, expect, beforeAll, afterAll, beforeEach } from '@jest/globals'
import { prismaTest, setupTestDatabase, teardownTestDatabase, cleanTables } from '../utils/db'
import { createAuthHeaders } from '../utils/auth'

describe('API Routes Tests', () => {
  let testData: any
  let authHeaders: { tutee: string; tutor: string; admin: string; parent: string }

  beforeAll(async () => {
    testData = await setupTestDatabase()
    
    authHeaders = {
      tutee: await createAuthHeaders('tutee'),
      tutor: await createAuthHeaders('tutor'),
      admin: await createAuthHeaders('admin'),
      parent: await createAuthHeaders('parent')
    }
  })

  afterAll(async () => {
    await teardownTestDatabase()
  })

  describe('Admin Routes', () => {
    describe('GET /api/admin/users', () => {
      it('should return users list for admin', async () => {
        const response = await fetch('http://localhost:3000/api/admin/users', {
          headers: { 'Cookie': authHeaders.admin }
        })

        expect(response.status).toBe(200)
        const data = await response.json()
        expect(Array.isArray(data.users)).toBe(true)
        expect(data.users.length).toBeGreaterThan(0)
      })

      it('should deny access for non-admin users', async () => {
        const response = await fetch('http://localhost:3000/api/admin/users', {
          headers: { 'Cookie': authHeaders.tutee }
        })

        expect(response.status).toBe(403)
      })
    })

    describe('GET /api/admin/stats', () => {
      it('should return platform statistics', async () => {
        const response = await fetch('http://localhost:3000/api/admin/stats', {
          headers: { 'Cookie': authHeaders.admin }
        })

        expect(response.status).toBe(200)
        const data = await response.json()
        expect(data).toHaveProperty('totalUsers')
        expect(data).toHaveProperty('totalSessions')
        expect(data).toHaveProperty('activeUsers')
        expect(data).toHaveProperty('totalHours')
      })
    })

    describe('POST /api/admin/settings', () => {
      it('should update platform settings', async () => {
        const response = await fetch('http://localhost:3000/api/admin/settings', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Cookie': authHeaders.admin
          },
          body: JSON.stringify({
            maxSessionDuration: 120,
            minSessionDuration: 30,
            autoMatchingEnabled: true
          })
        })

        expect(response.status).toBe(200)
        const data = await response.json()
        expect(data.success).toBe(true)
      })
    })
  })

  describe('Blog Routes', () => {
    let blogId: number

    beforeEach(async () => {
      await cleanTables(['Blog'])
    })

    describe('POST /api/blogs', () => {
      it('should create a new blog post', async () => {
        const response = await fetch('http://localhost:3000/api/blogs', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Cookie': authHeaders.tutor
          },
          body: JSON.stringify({
            title: 'Test Blog Post',
            content: '<p>This is a test blog post content.</p>',
            tags: ['education', 'tutoring']
          })
        })

        expect(response.status).toBe(201)
        const data = await response.json()
        expect(data.blog.title).toBe('Test Blog Post')
        blogId = data.blog.id
      })
    })

    describe('GET /api/blogs', () => {
      beforeEach(async () => {
        // Create test blogs
        const blog = await prismaTest.blog.create({
          data: {
            title: 'Published Blog',
            content: 'Content',
            author_id: testData.users.tutor.id,
            published: true
          }
        })
        blogId = blog.id
      })

      it('should return published blogs', async () => {
        const response = await fetch('http://localhost:3000/api/blogs')

        expect(response.status).toBe(200)
        const data = await response.json()
        expect(Array.isArray(data.blogs)).toBe(true)
        expect(data.blogs.some(b => b.title === 'Published Blog')).toBe(true)
      })

      it('should not return unpublished blogs to non-authors', async () => {
        await prismaTest.blog.create({
          data: {
            title: 'Unpublished Blog',
            content: 'Content',
            author_id: testData.users.admin.id,
            published: false
          }
        })

        const response = await fetch('http://localhost:3000/api/blogs', {
          headers: { 'Cookie': authHeaders.tutee }
        })

        expect(response.status).toBe(200)
        const data = await response.json()
        expect(data.blogs.some(b => b.title === 'Unpublished Blog')).toBe(false)
      })
    })

    describe('GET /api/blogs/[id]', () => {
      it('should return a specific blog post', async () => {
        const blog = await prismaTest.blog.create({
          data: {
            title: 'Specific Blog',
            content: 'Detailed content',
            author_id: testData.users.tutor.id,
            published: true
          }
        })

        const response = await fetch(`http://localhost:3000/api/blogs/${blog.id}`)

        expect(response.status).toBe(200)
        const data = await response.json()
        expect(data.blog.title).toBe('Specific Blog')
      })

      it('should increment view count', async () => {
        const blog = await prismaTest.blog.create({
          data: {
            title: 'View Count Blog',
            content: 'Content',
            author_id: testData.users.tutor.id,
            published: true,
            views: 0
          }
        })

        await fetch(`http://localhost:3000/api/blogs/${blog.id}`)
        await fetch(`http://localhost:3000/api/blogs/${blog.id}`)

        const updated = await prismaTest.blog.findUnique({
          where: { id: blog.id }
        })
        expect(updated!.views).toBe(2)
      })
    })

    describe('GET /api/blogs/search', () => {
      beforeEach(async () => {
        await prismaTest.blog.createMany({
          data: [
            {
              title: 'Mathematics Tutorial',
              content: 'Learn algebra basics',
              author_id: testData.users.tutor.id,
              published: true,
              tags: ['math', 'algebra']
            },
            {
              title: 'Science Experiments',
              content: 'Fun chemistry experiments',
              author_id: testData.users.tutor.id,
              published: true,
              tags: ['science', 'chemistry']
            }
          ]
        })
      })

      it('should search blogs by title', async () => {
        const response = await fetch('http://localhost:3000/api/blogs/search?q=Mathematics')

        expect(response.status).toBe(200)
        const data = await response.json()
        expect(data.blogs.length).toBe(1)
        expect(data.blogs[0].title).toContain('Mathematics')
      })

      it('should search blogs by tags', async () => {
        const response = await fetch('http://localhost:3000/api/blogs/search?tags=chemistry')

        expect(response.status).toBe(200)
        const data = await response.json()
        expect(data.blogs.length).toBe(1)
        expect(data.blogs[0].tags).toContain('chemistry')
      })
    })
  })

  describe('Club Routes', () => {
    let clubId: number

    beforeEach(async () => {
      await cleanTables(['Club', 'ClubMember', 'ClubAnnouncement'])
      
      const club = await prismaTest.club.create({
        data: {
          name: 'Test Club',
          description: 'A test club',
          school_id: testData.schools.school1.id,
          created_by: testData.users.admin.id,
          is_active: true
        }
      })
      clubId = club.id

      // Add admin as leader
      await prismaTest.clubMember.create({
        data: {
          club_id: clubId,
          user_id: testData.users.admin.id,
          role: 'leader'
        }
      })
    })

    describe('GET /api/club', () => {
      it('should return active clubs', async () => {
        const response = await fetch('http://localhost:3000/api/club')

        expect(response.status).toBe(200)
        const data = await response.json()
        expect(Array.isArray(data.clubs)).toBe(true)
        expect(data.clubs.some(c => c.name === 'Test Club')).toBe(true)
      })
    })

    describe('GET /api/club/[id]', () => {
      it('should return club details', async () => {
        const response = await fetch(`http://localhost:3000/api/club/${clubId}`)

        expect(response.status).toBe(200)
        const data = await response.json()
        expect(data.club.name).toBe('Test Club')
        expect(data.club._count.members).toBe(1)
      })
    })

    describe('POST /api/club/[id]/chat', () => {
      it('should send message in club chat', async () => {
        // Join club first
        await prismaTest.clubMember.create({
          data: {
            club_id: clubId,
            user_id: testData.users.tutee.id,
            role: 'member'
          }
        })

        const response = await fetch(`http://localhost:3000/api/club/${clubId}/chat`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Cookie': authHeaders.tutee
          },
          body: JSON.stringify({
            message: 'Hello club!'
          })
        })

        expect(response.status).toBe(201)
        const data = await response.json()
        expect(data.message.content).toBe('Hello club!')
      })

      it('should deny non-members from posting', async () => {
        const response = await fetch(`http://localhost:3000/api/club/${clubId}/chat`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Cookie': authHeaders.tutee
          },
          body: JSON.stringify({
            message: 'Not a member'
          })
        })

        expect(response.status).toBe(403)
      })
    })
  })

  describe('Portal Routes', () => {
    describe('GET /api/portal/activity', () => {
      it('should return user activity for tutee', async () => {
        const response = await fetch('http://localhost:3000/api/portal/activity', {
          headers: { 'Cookie': authHeaders.tutee }
        })

        expect(response.status).toBe(200)
        const data = await response.json()
        expect(data).toHaveProperty('recentSessions')
        expect(data).toHaveProperty('upcomingSessions')
      })

      it('should return different data for tutor', async () => {
        const response = await fetch('http://localhost:3000/api/portal/activity', {
          headers: { 'Cookie': authHeaders.tutor }
        })

        expect(response.status).toBe(200)
        const data = await response.json()
        expect(data).toHaveProperty('recentSessions')
        expect(data).toHaveProperty('totalHours')
      })
    })

    describe('GET /api/portal/stats', () => {
      it('should return personalized statistics', async () => {
        const response = await fetch('http://localhost:3000/api/portal/stats', {
          headers: { 'Cookie': authHeaders.tutee }
        })

        expect(response.status).toBe(200)
        const data = await response.json()
        expect(data).toHaveProperty('totalSessions')
        expect(data).toHaveProperty('enrolledSubjects')
      })
    })
  })

  describe('PSP Routes', () => {
    let pspSessionId: number

    beforeEach(async () => {
      await cleanTables(['PSPSession', 'PSPQuestion'])

      const session = await prismaTest.pSPSession.create({
        data: {
          tutor_id: testData.users.tutor.id,
          tutee_id: testData.users.tutee.id,
          subject_id: testData.subjects.mathSubject.id,
          status: 'active',
          due_date: new Date(Date.now() + 7 * 24 * 60 * 60 * 1000) // 1 week
        }
      })
      pspSessionId = session.id
    })

    describe('POST /api/psp/add', () => {
      it('should add questions to PSP session', async () => {
        const response = await fetch('http://localhost:3000/api/psp/add', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Cookie': authHeaders.tutor
          },
          body: JSON.stringify({
            sessionId: pspSessionId,
            questions: [
              {
                questionText: 'What is 2 + 2?',
                difficulty: 'easy'
              },
              {
                questionText: 'Solve: x^2 + 5x + 6 = 0',
                difficulty: 'medium'
              }
            ]
          })
        })

        expect(response.status).toBe(201)
        const data = await response.json()
        expect(data.questions.length).toBe(2)
      })
    })

    describe('GET /api/psp/questions', () => {
      beforeEach(async () => {
        await prismaTest.pSPQuestion.createMany({
          data: [
            {
              session_id: pspSessionId,
              question_text: 'Question 1',
              difficulty: 'easy',
              order_index: 1
            },
            {
              session_id: pspSessionId,
              question_text: 'Question 2',
              difficulty: 'medium',
              order_index: 2
            }
          ]
        })
      })

      it('should return PSP questions for tutee', async () => {
        const response = await fetch(`http://localhost:3000/api/psp/questions?sessionId=${pspSessionId}`, {
          headers: { 'Cookie': authHeaders.tutee }
        })

        expect(response.status).toBe(200)
        const data = await response.json()
        expect(data.questions.length).toBe(2)
        expect(data.questions[0].question_text).toBe('Question 1')
      })
    })

    describe('POST /api/psp/update', () => {
      let questionId: number

      beforeEach(async () => {
        const question = await prismaTest.pSPQuestion.create({
          data: {
            session_id: pspSessionId,
            question_text: 'Test question',
            difficulty: 'medium',
            order_index: 1
          }
        })
        questionId = question.id
      })

      it('should allow tutee to submit answer', async () => {
        const response = await fetch('http://localhost:3000/api/psp/update', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Cookie': authHeaders.tutee
          },
          body: JSON.stringify({
            questionId,
            answer: 'My answer is 4',
            timeSpent: 120
          })
        })

        expect(response.status).toBe(200)

        const updated = await prismaTest.pSPQuestion.findUnique({
          where: { id: questionId }
        })
        expect(updated!.student_answer).toBe('My answer is 4')
        expect(updated!.time_spent).toBe(120)
      })

      it('should allow tutor to provide feedback', async () => {
        const response = await fetch('http://localhost:3000/api/psp/update', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Cookie': authHeaders.tutor
          },
          body: JSON.stringify({
            questionId,
            feedback: 'Good attempt, but review the formula',
            isCorrect: false,
            comprehensionLevel: 3
          })
        })

        expect(response.status).toBe(200)

        const updated = await prismaTest.pSPQuestion.findUnique({
          where: { id: questionId }
        })
        expect(updated!.tutor_feedback).toBe('Good attempt, but review the formula')
        expect(updated!.is_correct).toBe(false)
        expect(updated!.comprehension_level).toBe(3)
      })
    })
  })

  describe('Contact Routes', () => {
    describe('POST /api/contact', () => {
      it('should send contact form message', async () => {
        const response = await fetch('http://localhost:3000/api/contact', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            name: 'John Doe',
            email: 'john@example.com',
            subject: 'General Inquiry',
            message: 'I have a question about tutoring.',
            recaptchaToken: 'test-token'
          })
        })

        expect(response.status).toBe(200)
        const data = await response.json()
        expect(data.success).toBe(true)
      })

      it('should validate required fields', async () => {
        const response = await fetch('http://localhost:3000/api/contact', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            name: 'John Doe',
            // Missing email
            subject: 'General Inquiry',
            message: 'I have a question.',
            recaptchaToken: 'test-token'
          })
        })

        expect(response.status).toBe(400)
      })
    })
  })

  describe('User Profile Routes', () => {
    describe('GET /api/user/profile', () => {
      it('should return user profile', async () => {
        const response = await fetch('http://localhost:3000/api/user/profile', {
          headers: { 'Cookie': authHeaders.tutee }
        })

        expect(response.status).toBe(200)
        const data = await response.json()
        expect(data.user.email).toBe('tutee@test.com')
        expect(data.user.user_type).toBe('tutee')
      })
    })

    describe('PATCH /api/user/profile', () => {
      it('should update user profile', async () => {
        const response = await fetch('http://localhost:3000/api/user/profile', {
          method: 'PATCH',
          headers: {
            'Content-Type': 'application/json',
            'Cookie': authHeaders.tutee
          },
          body: JSON.stringify({
            firstName: 'Updated',
            lastName: 'Name',
            timezone: 'America/Los_Angeles'
          })
        })

        expect(response.status).toBe(200)
        
        const updated = await prismaTest.user.findUnique({
          where: { id: testData.users.tutee.id }
        })
        expect(updated!.first_name).toBe('Updated')
        expect(updated!.last_name).toBe('Name')
        expect(updated!.timezone).toBe('America/Los_Angeles')
      })
    })
  })

  describe('Rate Limiting', () => {
    it('should rate limit excessive requests', async () => {
      // Make many rapid requests
      const promises = []
      for (let i = 0; i < 20; i++) {
        promises.push(
          fetch('http://localhost:3000/api/blogs/search?q=test')
        )
      }

      const responses = await Promise.all(promises)
      const statusCodes = responses.map(r => r.status)
      
      // Some requests should be rate limited
      expect(statusCodes.some(status => status === 429)).toBe(true)
    })
  })

  describe('Error Handling', () => {
    it('should handle invalid JSON gracefully', async () => {
      const response = await fetch('http://localhost:3000/api/register', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: 'invalid json'
      })

      expect(response.status).toBe(400)
      const data = await response.json()
      expect(data.error).toContain('Invalid')
    })

    it('should handle missing auth gracefully', async () => {
      const response = await fetch('http://localhost:3000/api/tutee/enroll', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ subjectId: 1 })
      })

      expect(response.status).toBe(401)
    })

    it('should handle database errors gracefully', async () => {
      const response = await fetch('http://localhost:3000/api/session/999999', {
        headers: { 'Cookie': authHeaders.tutee }
      })

      expect(response.status).toBe(404)
      const data = await response.json()
      expect(data.error).toContain('not found')
    })
  })
})