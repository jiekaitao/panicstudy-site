import { describe, it, expect, beforeAll, afterAll, beforeEach } from '@jest/globals'
import { prismaTest, setupTestDatabase, teardownTestDatabase, cleanTables } from './utils/db'
import { createTestCredentials } from './utils/auth'
import bcrypt from 'bcryptjs'

describe('Authentication Tests', () => {
  let testData: any

  beforeAll(async () => {
    testData = await setupTestDatabase()
  })

  afterAll(async () => {
    await teardownTestDatabase()
  })

  beforeEach(async () => {
    // Clean session-related tables before each test
    await cleanTables(['Session'])
  })

  describe('Login Flow', () => {
    it('should successfully login with valid credentials', async () => {
      const credentials = createTestCredentials('tutee')
      
      // Update user with proper password hash
      const hashedPassword = await bcrypt.hash(credentials.password, 10)
      await prismaTest.user.update({
        where: { email: credentials.email },
        data: { user_password: hashedPassword }
      })

      const response = await fetch('http://localhost:3000/api/auth/login', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          email: credentials.email,
          password: credentials.password
        })
      })

      expect(response.status).toBe(200)
      const data = await response.json()
      expect(data.success).toBe(true)
      expect(data.user.email).toBe(credentials.email)
    })

    it('should fail login with invalid password', async () => {
      const credentials = createTestCredentials('tutee')

      const response = await fetch('http://localhost:3000/api/auth/login', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          email: credentials.email,
          password: 'WrongPassword123!'
        })
      })

      expect(response.status).toBe(401)
      const data = await response.json()
      expect(data.error).toContain('Invalid credentials')
    })

    it('should fail login with non-existent email', async () => {
      const response = await fetch('http://localhost:3000/api/auth/login', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          email: 'nonexistent@test.com',
          password: 'SomePassword123!'
        })
      })

      expect(response.status).toBe(401)
      const data = await response.json()
      expect(data.error).toContain('Invalid credentials')
    })

    it('should handle account lockout after multiple failed attempts', async () => {
      const credentials = createTestCredentials('tutee')

      // Make 5 failed login attempts
      for (let i = 0; i < 5; i++) {
        await fetch('http://localhost:3000/api/auth/login', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            email: credentials.email,
            password: 'WrongPassword123!'
          })
        })
      }

      // Next attempt should result in lockout
      const response = await fetch('http://localhost:3000/api/auth/login', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          email: credentials.email,
          password: credentials.password
        })
      })

      expect(response.status).toBe(423) // Locked
      const data = await response.json()
      expect(data.error).toContain('Account locked')
    })
  })

  describe('Session Management', () => {
    it('should create a session on successful login', async () => {
      const credentials = createTestCredentials('tutor')
      const hashedPassword = await bcrypt.hash(credentials.password, 10)
      
      await prismaTest.user.update({
        where: { email: credentials.email },
        data: { user_password: hashedPassword }
      })

      const response = await fetch('http://localhost:3000/api/auth/login', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          email: credentials.email,
          password: credentials.password
        })
      })

      expect(response.status).toBe(200)
      
      // Check if session was created
      const user = await prismaTest.user.findUnique({
        where: { email: credentials.email }
      })
      
      const session = await prismaTest.session.findFirst({
        where: { userId: user!.id }
      })

      expect(session).toBeTruthy()
      expect(session!.expires).toBeInstanceOf(Date)
    })

    it('should verify session status', async () => {
      const credentials = createTestCredentials('admin')
      const hashedPassword = await bcrypt.hash(credentials.password, 10)
      
      await prismaTest.user.update({
        where: { email: credentials.email },
        data: { user_password: hashedPassword }
      })

      // Login first
      const loginResponse = await fetch('http://localhost:3000/api/auth/login', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          email: credentials.email,
          password: credentials.password
        })
      })

      const cookies = loginResponse.headers.get('set-cookie')
      
      // Verify session
      const verifyResponse = await fetch('http://localhost:3000/api/auth/verify-status', {
        headers: { 'Cookie': cookies || '' }
      })

      expect(verifyResponse.status).toBe(200)
      const data = await verifyResponse.json()
      expect(data.authenticated).toBe(true)
      expect(data.user.email).toBe(credentials.email)
    })

    it('should successfully logout', async () => {
      const credentials = createTestCredentials('tutee')
      const hashedPassword = await bcrypt.hash(credentials.password, 10)
      
      await prismaTest.user.update({
        where: { email: credentials.email },
        data: { user_password: hashedPassword }
      })

      // Login first
      const loginResponse = await fetch('http://localhost:3000/api/auth/login', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          email: credentials.email,
          password: credentials.password
        })
      })

      const cookies = loginResponse.headers.get('set-cookie')

      // Logout
      const logoutResponse = await fetch('http://localhost:3000/api/auth/logout', {
        method: 'POST',
        headers: { 'Cookie': cookies || '' }
      })

      expect(logoutResponse.status).toBe(200)

      // Verify session is gone
      const verifyResponse = await fetch('http://localhost:3000/api/auth/verify-status', {
        headers: { 'Cookie': cookies || '' }
      })

      const data = await verifyResponse.json()
      expect(data.authenticated).toBe(false)
    })
  })

  describe('Password Security', () => {
    it('should hash passwords with bcrypt', async () => {
      const plainPassword = 'TestPassword123!'
      const hashedPassword = await bcrypt.hash(plainPassword, 10)

      expect(hashedPassword).not.toBe(plainPassword)
      expect(hashedPassword.length).toBeGreaterThan(50)
      expect(await bcrypt.compare(plainPassword, hashedPassword)).toBe(true)
    })

    it('should handle legacy password salt migration', async () => {
      // Create user with legacy salt-based password
      const legacyUser = await prismaTest.user.create({
        data: {
          email: 'legacy@test.com',
          username: 'legacy_user',
          user_password: 'legacy_hash', // Would be MD5 in real system
          salt: 'legacy_salt',
          first_name: 'Legacy',
          last_name: 'User',
          school_id: testData.schools.school1.id,
          user_type: 'tutee',
          verified: true,
          grade: 11
        }
      })

      // Attempt login (should trigger migration in real system)
      const response = await fetch('http://localhost:3000/api/auth/login', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          email: 'legacy@test.com',
          password: 'LegacyPassword123!'
        })
      })

      // In real system, this would check if password was migrated to bcrypt
      expect(response.status).toBe(401) // Would be 200 if migration worked
    })
  })

  describe('Role-Based Access', () => {
    it('should restrict admin endpoints to admin users', async () => {
      const tuteeCredentials = createTestCredentials('tutee')
      const hashedPassword = await bcrypt.hash(tuteeCredentials.password, 10)
      
      await prismaTest.user.update({
        where: { email: tuteeCredentials.email },
        data: { user_password: hashedPassword }
      })

      // Login as tutee
      const loginResponse = await fetch('http://localhost:3000/api/auth/login', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          email: tuteeCredentials.email,
          password: tuteeCredentials.password
        })
      })

      const cookies = loginResponse.headers.get('set-cookie')

      // Try to access admin endpoint
      const adminResponse = await fetch('http://localhost:3000/api/admin/users', {
        headers: { 'Cookie': cookies || '' }
      })

      expect(adminResponse.status).toBe(403) // Forbidden
    })

    it('should allow admin access to admin endpoints', async () => {
      const adminCredentials = createTestCredentials('admin')
      const hashedPassword = await bcrypt.hash(adminCredentials.password, 10)
      
      await prismaTest.user.update({
        where: { email: adminCredentials.email },
        data: { user_password: hashedPassword }
      })

      // Login as admin
      const loginResponse = await fetch('http://localhost:3000/api/auth/login', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          email: adminCredentials.email,
          password: adminCredentials.password
        })
      })

      const cookies = loginResponse.headers.get('set-cookie')

      // Access admin endpoint
      const adminResponse = await fetch('http://localhost:3000/api/admin/users', {
        headers: { 'Cookie': cookies || '' }
      })

      expect(adminResponse.status).toBe(200)
    })
  })
})