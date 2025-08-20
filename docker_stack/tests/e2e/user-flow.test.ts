import { describe, it, expect, beforeAll, afterAll } from '@jest/globals'
import { setupTestDatabase, teardownTestDatabase, prismaTest } from '../utils/db'

describe('E2E: Complete User Journey', () => {
  let testSchoolId: number

  beforeAll(async () => {
    const testData = await setupTestDatabase()
    testSchoolId = testData.schools.school1.id
  })

  afterAll(async () => {
    await teardownTestDatabase()
  })

  describe('New User Registration and Verification', () => {
    const testUser = {
      email: 'e2etest@testschool.edu',
      password: 'E2ETestPass123!',
      firstName: 'E2E',
      lastName: 'TestUser',
      grade: 11
    }

    it('should complete full registration flow', async () => {
      // Step 1: Register
      const registerResponse = await fetch('http://localhost:3000/api/register', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          ...testUser,
          confirmPassword: testUser.password,
          userType: 'tutee',
          recaptchaToken: 'test-token'
        })
      })

      expect(registerResponse.status).toBe(201)
      const registerData = await registerResponse.json()
      expect(registerData.success).toBe(true)

      // Step 2: Get verification code from database
      const user = await prismaTest.user.findUnique({
        where: { email: testUser.email }
      })
      expect(user).toBeTruthy()

      const verificationCode = await prismaTest.verificationCode.findFirst({
        where: { user_id: user!.id }
      })
      expect(verificationCode).toBeTruthy()

      // Step 3: Verify email
      const verifyResponse = await fetch('http://localhost:3000/api/verify', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          email: testUser.email,
          code: verificationCode!.code
        })
      })

      expect(verifyResponse.status).toBe(200)
      const verifyData = await verifyResponse.json()
      expect(verifyData.success).toBe(true)

      // Step 4: Login
      const loginResponse = await fetch('http://localhost:3000/api/auth/login', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          email: testUser.email,
          password: testUser.password
        })
      })

      expect(loginResponse.status).toBe(200)
      const loginData = await loginResponse.json()
      expect(loginData.success).toBe(true)
      expect(loginData.user.email).toBe(testUser.email)

      const cookies = loginResponse.headers.get('set-cookie')
      expect(cookies).toBeTruthy()

      // Step 5: Access protected route
      const profileResponse = await fetch('http://localhost:3000/api/user/profile', {
        headers: { 'Cookie': cookies! }
      })

      expect(profileResponse.status).toBe(200)
      const profileData = await profileResponse.json()
      expect(profileData.user.email).toBe(testUser.email)
    })
  })

  describe('Student Tutoring Journey', () => {
    let studentCookies: string
    let tutorCookies: string
    let mathSubjectId: number
    let sessionId: number

    beforeAll(async () => {
      // Create and login student
      const student = await prismaTest.user.create({
        data: {
          email: 'e2estudent@testschool.edu',
          username: 'e2estudent',
          user_password: '$2a$10$test',
          salt: 'test',
          first_name: 'E2E',
          last_name: 'Student',
          school_id: testSchoolId,
          user_type: 'tutee',
          verified: true,
          grade: 10
        }
      })

      // Create and login tutor
      const tutor = await prismaTest.user.create({
        data: {
          email: 'e2etutor@testschool.edu',
          username: 'e2etutor',
          user_password: '$2a$10$test',
          salt: 'test',
          first_name: 'E2E',
          last_name: 'Tutor',
          school_id: testSchoolId,
          user_type: 'tutor',
          verified: true,
          grade: 12
        }
      })

      // Get Math subject
      const mathSubject = await prismaTest.subject.findFirst({
        where: { name: 'Mathematics' }
      })
      mathSubjectId = mathSubject!.id

      // Qualify tutor
      await prismaTest.tutorQualification.create({
        data: {
          tutor_id: tutor.id,
          subject_id: mathSubjectId,
          qualified: true,
          test_score: 95
        }
      })

      // Mock login for both users
      studentCookies = `test-session=student-${student.id}`
      tutorCookies = `test-session=tutor-${tutor.id}`
    })

    it('should complete tutoring session lifecycle', async () => {
      // Step 1: Student enrolls in subject
      const enrollResponse = await fetch('http://localhost:3000/api/tutee/enroll', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Cookie': studentCookies
        },
        body: JSON.stringify({
          subjectId: mathSubjectId
        })
      })

      expect(enrollResponse.status).toBe(201)

      // Step 2: Tutor creates session
      const createSessionResponse = await fetch('http://localhost:3000/api/session/create', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Cookie': tutorCookies
        },
        body: JSON.stringify({
          subjectId: mathSubjectId,
          sessionDate: new Date(Date.now() + 24 * 60 * 60 * 1000).toISOString().split('T')[0],
          startTime: '15:00',
          endTime: '16:00',
          sessionType: 'individual',
          topics: 'Algebra basics'
        })
      })

      expect(createSessionResponse.status).toBe(201)
      const sessionData = await createSessionResponse.json()
      sessionId = sessionData.session.id

      // Step 3: Student reserves session
      const reserveResponse = await fetch('http://localhost:3000/api/tutee/reserve', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Cookie': studentCookies
        },
        body: JSON.stringify({
          sessionId
        })
      })

      expect(reserveResponse.status).toBe(200)

      // Step 4: Check session details
      const sessionDetailsResponse = await fetch(`http://localhost:3000/api/session/${sessionId}`, {
        headers: { 'Cookie': studentCookies }
      })

      expect(sessionDetailsResponse.status).toBe(200)
      const sessionDetails = await sessionDetailsResponse.json()
      expect(sessionDetails.session.tutees.length).toBe(1)

      // Step 5: Complete session (tutor)
      const completeResponse = await fetch(`http://localhost:3000/api/session/${sessionId}/complete`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Cookie': tutorCookies
        },
        body: JSON.stringify({
          comprehensionLevel: 4,
          tutorNotes: 'Student showed good understanding'
        })
      })

      expect(completeResponse.status).toBe(200)

      // Step 6: Student submits feedback
      const feedbackResponse = await fetch('http://localhost:3000/api/tutee/feedback', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Cookie': studentCookies
        },
        body: JSON.stringify({
          sessionId,
          rating: 5,
          feedback: 'Excellent tutor!'
        })
      })

      expect(feedbackResponse.status).toBe(200)

      // Verify final session state
      const finalSession = await prismaTest.tutorSession.findUnique({
        where: { id: sessionId }
      })
      expect(finalSession!.status).toBe('completed')
      expect(finalSession!.rating).toBe(5)
    })
  })

  describe('Blog Creation and Interaction', () => {
    let authorCookies: string
    let readerCookies: string
    let blogId: number

    beforeAll(async () => {
      // Create blog author with permissions
      const author = await prismaTest.user.create({
        data: {
          email: 'e2eauthor@testschool.edu',
          username: 'e2eauthor',
          user_password: '$2a$10$test',
          salt: 'test',
          first_name: 'E2E',
          last_name: 'Author',
          school_id: testSchoolId,
          user_type: 'tutor',
          verified: true,
          grade: 12
        }
      })

      await prismaTest.blogPermission.create({
        data: {
          user_id: author.id,
          can_create: true,
          can_edit_own: true,
          can_publish: true
        }
      })

      // Create reader
      const reader = await prismaTest.user.create({
        data: {
          email: 'e2ereader@testschool.edu',
          username: 'e2ereader',
          user_password: '$2a$10$test',
          salt: 'test',
          first_name: 'E2E',
          last_name: 'Reader',
          school_id: testSchoolId,
          user_type: 'tutee',
          verified: true,
          grade: 10
        }
      })

      authorCookies = `test-session=author-${author.id}`
      readerCookies = `test-session=reader-${reader.id}`
    })

    it('should complete blog lifecycle', async () => {
      // Step 1: Create blog post
      const createResponse = await fetch('http://localhost:3000/api/blogs', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Cookie': authorCookies
        },
        body: JSON.stringify({
          title: 'E2E Test Blog Post',
          content: '<p>This is an E2E test blog post about studying effectively.</p>',
          tags: ['study-tips', 'test-prep'],
          published: true
        })
      })

      expect(createResponse.status).toBe(201)
      const createData = await createResponse.json()
      blogId = createData.blog.id

      // Step 2: Search for blog
      const searchResponse = await fetch('http://localhost:3000/api/blogs/search?q=E2E%20Test')
      
      expect(searchResponse.status).toBe(200)
      const searchData = await searchResponse.json()
      expect(searchData.blogs.length).toBeGreaterThan(0)
      expect(searchData.blogs[0].title).toContain('E2E Test')

      // Step 3: Read blog (increments view count)
      const readResponse = await fetch(`http://localhost:3000/api/blogs/${blogId}`, {
        headers: { 'Cookie': readerCookies }
      })

      expect(readResponse.status).toBe(200)
      const blogData = await readResponse.json()
      expect(blogData.blog.views).toBe(1)

      // Step 4: Author edits blog
      const editResponse = await fetch(`http://localhost:3000/api/blogs/${blogId}`, {
        method: 'PATCH',
        headers: {
          'Content-Type': 'application/json',
          'Cookie': authorCookies
        },
        body: JSON.stringify({
          content: '<p>Updated content with more study tips!</p>'
        })
      })

      expect(editResponse.status).toBe(200)

      // Verify edit
      const updatedBlog = await prismaTest.blog.findUnique({
        where: { id: blogId }
      })
      expect(updatedBlog!.content).toContain('Updated content')
    })
  })

  describe('Club Interaction', () => {
    let clubId: number
    let leaderCookies: string
    let memberCookies: string

    beforeAll(async () => {
      // Create club leader
      const leader = await prismaTest.user.create({
        data: {
          email: 'e2eleader@testschool.edu',
          username: 'e2eleader',
          user_password: '$2a$10$test',
          salt: 'test',
          first_name: 'E2E',
          last_name: 'Leader',
          school_id: testSchoolId,
          user_type: 'tutor',
          verified: true,
          grade: 12
        }
      })

      // Create club
      const club = await prismaTest.club.create({
        data: {
          name: 'E2E Test Club',
          description: 'A club for E2E testing',
          school_id: testSchoolId,
          created_by: leader.id,
          is_active: true
        }
      })
      clubId = club.id

      // Add leader to club
      await prismaTest.clubMember.create({
        data: {
          club_id: clubId,
          user_id: leader.id,
          role: 'leader'
        }
      })

      leaderCookies = `test-session=leader-${leader.id}`
    })

    it('should handle club membership and announcements', async () => {
      // Step 1: Create new member
      const member = await prismaTest.user.create({
        data: {
          email: 'e2emember@testschool.edu',
          username: 'e2emember',
          user_password: '$2a$10$test',
          salt: 'test',
          first_name: 'E2E',
          last_name: 'Member',
          school_id: testSchoolId,
          user_type: 'tutee',
          verified: true,
          grade: 10
        }
      })
      memberCookies = `test-session=member-${member.id}`

      // Step 2: Join club
      await prismaTest.clubMember.create({
        data: {
          club_id: clubId,
          user_id: member.id,
          role: 'member'
        }
      })

      // Step 3: Leader creates announcement
      await prismaTest.clubAnnouncement.create({
        data: {
          club_id: clubId,
          author_id: (await prismaTest.user.findUnique({ where: { email: 'e2eleader@testschool.edu' }}))!.id,
          title: 'E2E Test Announcement',
          content: 'Welcome to our E2E test club!'
        }
      })

      // Step 4: View club details
      const clubResponse = await fetch(`http://localhost:3000/api/club/${clubId}`, {
        headers: { 'Cookie': memberCookies }
      })

      expect(clubResponse.status).toBe(200)
      const clubData = await clubResponse.json()
      expect(clubData.club.name).toBe('E2E Test Club')
      expect(clubData.club._count.members).toBe(2)

      // Step 5: Post in club chat
      const chatResponse = await fetch(`http://localhost:3000/api/club/${clubId}/chat`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Cookie': memberCookies
        },
        body: JSON.stringify({
          message: 'Hello from E2E test!'
        })
      })

      expect(chatResponse.status).toBe(201)
      const chatData = await chatResponse.json()
      expect(chatData.message.content).toBe('Hello from E2E test!')
    })
  })
})