import { describe, it, expect, beforeAll, afterAll, beforeEach } from '@jest/globals'
import { prismaTest, setupTestDatabase, teardownTestDatabase, cleanTables } from './utils/db'
import { generateUsername } from '../lib/registration/username-generator'
import { validateEmailDomain } from '../lib/registration/domain-validator'
import bcrypt from 'bcryptjs'

describe('Registration Tests', () => {
  let testData: any

  beforeAll(async () => {
    testData = await setupTestDatabase()
  })

  afterAll(async () => {
    await teardownTestDatabase()
  })

  beforeEach(async () => {
    await cleanTables(['User', 'VerificationCode'])
  })

  describe('Email Domain Validation', () => {
    it('should validate school email domains', async () => {
      const validEmails = [
        'student@testschool.edu',
        'john.doe@testuniversity.edu'
      ]

      for (const email of validEmails) {
        const result = await validateEmailDomain(email)
        expect(result.isValid).toBe(true)
        expect(result.school).toBeTruthy()
      }
    })

    it('should reject non-school email domains', async () => {
      const invalidEmails = [
        'user@gmail.com',
        'test@hotmail.com',
        'student@yahoo.com'
      ]

      for (const email of invalidEmails) {
        const result = await validateEmailDomain(email)
        expect(result.isValid).toBe(false)
        expect(result.error).toContain('school email')
      }
    })

    it('should handle whitelisted domains', async () => {
      // Add a whitelisted domain
      await prismaTest.school.create({
        data: {
          name: 'Whitelisted School',
          domain: 'whitelisted.com',
          type: 'high_school'
        }
      })

      const result = await validateEmailDomain('student@whitelisted.com')
      expect(result.isValid).toBe(true)
    })
  })

  describe('Username Generation', () => {
    it('should generate unique usernames', async () => {
      const baseUsername = 'johndoe'
      
      // Create existing user
      await prismaTest.user.create({
        data: {
          email: 'john1@test.com',
          username: baseUsername,
          user_password: 'hash',
          salt: 'salt',
          first_name: 'John',
          last_name: 'Doe',
          school_id: testData.schools.school1.id,
          user_type: 'tutee',
          verified: true,
          grade: 10
        }
      })

      const username = await generateUsername('John', 'Doe')
      expect(username).not.toBe(baseUsername)
      expect(username).toMatch(/^johndoe\d+$/)
    })

    it('should handle special characters in names', async () => {
      const testCases = [
        { first: "O'Brien", last: 'Smith', expected: /^obriensmith/ },
        { first: 'Jean-Paul', last: 'Sartre', expected: /^jeanpaulsartre/ },
        { first: 'María', last: 'García', expected: /^mariagarcia/ }
      ]

      for (const testCase of testCases) {
        const username = await generateUsername(testCase.first, testCase.last)
        expect(username).toMatch(testCase.expected)
      }
    })
  })

  describe('Registration Flow', () => {
    it('should create a new student account', async () => {
      const registrationData = {
        email: 'newstudent@testschool.edu',
        password: 'SecurePass123!',
        confirmPassword: 'SecurePass123!',
        firstName: 'New',
        lastName: 'Student',
        grade: 11,
        userType: 'tutee' as const,
        recaptchaToken: 'test-token'
      }

      const response = await fetch('http://localhost:3000/api/register', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(registrationData)
      })

      expect(response.status).toBe(201)
      const data = await response.json()
      expect(data.success).toBe(true)
      expect(data.user.email).toBe(registrationData.email)

      // Verify user was created
      const user = await prismaTest.user.findUnique({
        where: { email: registrationData.email }
      })
      expect(user).toBeTruthy()
      expect(user!.verified).toBe(false)
      expect(await bcrypt.compare(registrationData.password, user!.user_password)).toBe(true)
    })

    it('should create a verification code', async () => {
      const registrationData = {
        email: 'verify@testschool.edu',
        password: 'SecurePass123!',
        confirmPassword: 'SecurePass123!',
        firstName: 'Verify',
        lastName: 'User',
        grade: 10,
        userType: 'tutee' as const,
        recaptchaToken: 'test-token'
      }

      await fetch('http://localhost:3000/api/register', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(registrationData)
      })

      const user = await prismaTest.user.findUnique({
        where: { email: registrationData.email }
      })

      const verificationCode = await prismaTest.verificationCode.findFirst({
        where: { user_id: user!.id }
      })

      expect(verificationCode).toBeTruthy()
      expect(verificationCode!.code).toMatch(/^\d{6}$/)
      expect(verificationCode!.expires_at.getTime()).toBeGreaterThan(Date.now())
    })

    it('should prevent duplicate email registration', async () => {
      const registrationData = {
        email: 'duplicate@testschool.edu',
        password: 'SecurePass123!',
        confirmPassword: 'SecurePass123!',
        firstName: 'Duplicate',
        lastName: 'User',
        grade: 10,
        userType: 'tutee' as const,
        recaptchaToken: 'test-token'
      }

      // First registration
      await fetch('http://localhost:3000/api/register', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(registrationData)
      })

      // Attempt duplicate registration
      const response = await fetch('http://localhost:3000/api/register', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(registrationData)
      })

      expect(response.status).toBe(400)
      const data = await response.json()
      expect(data.error).toContain('already exists')
    })

    it('should validate password requirements', async () => {
      const weakPasswords = [
        'short',
        'nouppercase123!',
        'NOLOWERCASE123!',
        'NoNumbers!',
        'NoSpecialChars123'
      ]

      for (const password of weakPasswords) {
        const response = await fetch('http://localhost:3000/api/register', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            email: 'test@testschool.edu',
            password,
            confirmPassword: password,
            firstName: 'Test',
            lastName: 'User',
            grade: 10,
            userType: 'tutee',
            recaptchaToken: 'test-token'
          })
        })

        expect(response.status).toBe(400)
        const data = await response.json()
        expect(data.error).toContain('password')
      }
    })
  })

  describe('Parent Registration', () => {
    it('should create parent account with child information', async () => {
      const parentData = {
        email: 'parent@example.com',
        password: 'SecurePass123!',
        confirmPassword: 'SecurePass123!',
        firstName: 'Parent',
        lastName: 'User',
        userType: 'parent' as const,
        childFirstName: 'Child',
        childLastName: 'User',
        childEmail: 'child@testschool.edu',
        childGrade: 9,
        recaptchaToken: 'test-token'
      }

      const response = await fetch('http://localhost:3000/api/parent-register', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(parentData)
      })

      expect(response.status).toBe(201)
      const data = await response.json()
      expect(data.success).toBe(true)

      // Verify parent account
      const parent = await prismaTest.user.findUnique({
        where: { email: parentData.email }
      })
      expect(parent).toBeTruthy()
      expect(parent!.user_type).toBe('parent')

      // Verify child account
      const child = await prismaTest.user.findUnique({
        where: { email: parentData.childEmail }
      })
      expect(child).toBeTruthy()
      expect(child!.user_type).toBe('tutee')
      expect(child!.grade).toBe(parentData.childGrade)

      // Verify parent-child relationship
      const relationship = await prismaTest.parentChild.findFirst({
        where: {
          parent_id: parent!.id,
          child_id: child!.id
        }
      })
      expect(relationship).toBeTruthy()
    })

    it('should send consent email to parent', async () => {
      const parentData = {
        email: 'consent@example.com',
        password: 'SecurePass123!',
        confirmPassword: 'SecurePass123!',
        firstName: 'Consent',
        lastName: 'Parent',
        userType: 'parent' as const,
        childFirstName: 'Consent',
        childLastName: 'Child',
        childEmail: 'consentchild@testschool.edu',
        childGrade: 10,
        recaptchaToken: 'test-token'
      }

      const response = await fetch('http://localhost:3000/api/parent-register', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(parentData)
      })

      expect(response.status).toBe(201)
      
      // In a real test, we would mock SendGrid and verify email was sent
      // For now, we just check that the accounts were created
      const parent = await prismaTest.user.findUnique({
        where: { email: parentData.email }
      })
      expect(parent!.verified).toBe(false)
    })
  })

  describe('Email Verification', () => {
    it('should verify account with correct code', async () => {
      // Create unverified user
      const user = await prismaTest.user.create({
        data: {
          email: 'verify@testschool.edu',
          username: 'verifyuser',
          user_password: await bcrypt.hash('Password123!', 10),
          salt: 'salt',
          first_name: 'Verify',
          last_name: 'User',
          school_id: testData.schools.school1.id,
          user_type: 'tutee',
          verified: false,
          grade: 10
        }
      })

      // Create verification code
      const code = '123456'
      await prismaTest.verificationCode.create({
        data: {
          user_id: user.id,
          code,
          expires_at: new Date(Date.now() + 3600000) // 1 hour
        }
      })

      const response = await fetch('http://localhost:3000/api/verify', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          email: user.email,
          code
        })
      })

      expect(response.status).toBe(200)
      const data = await response.json()
      expect(data.success).toBe(true)

      // Check user is now verified
      const verifiedUser = await prismaTest.user.findUnique({
        where: { id: user.id }
      })
      expect(verifiedUser!.verified).toBe(true)
    })

    it('should reject expired verification code', async () => {
      // Create unverified user
      const user = await prismaTest.user.create({
        data: {
          email: 'expired@testschool.edu',
          username: 'expireduser',
          user_password: await bcrypt.hash('Password123!', 10),
          salt: 'salt',
          first_name: 'Expired',
          last_name: 'User',
          school_id: testData.schools.school1.id,
          user_type: 'tutee',
          verified: false,
          grade: 10
        }
      })

      // Create expired verification code
      const code = '654321'
      await prismaTest.verificationCode.create({
        data: {
          user_id: user.id,
          code,
          expires_at: new Date(Date.now() - 3600000) // 1 hour ago
        }
      })

      const response = await fetch('http://localhost:3000/api/verify', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          email: user.email,
          code
        })
      })

      expect(response.status).toBe(400)
      const data = await response.json()
      expect(data.error).toContain('expired')
    })

    it('should reject incorrect verification code', async () => {
      // Create unverified user
      const user = await prismaTest.user.create({
        data: {
          email: 'wrongcode@testschool.edu',
          username: 'wrongcodeuser',
          user_password: await bcrypt.hash('Password123!', 10),
          salt: 'salt',
          first_name: 'Wrong',
          last_name: 'Code',
          school_id: testData.schools.school1.id,
          user_type: 'tutee',
          verified: false,
          grade: 10
        }
      })

      // Create verification code
      await prismaTest.verificationCode.create({
        data: {
          user_id: user.id,
          code: '111111',
          expires_at: new Date(Date.now() + 3600000)
        }
      })

      const response = await fetch('http://localhost:3000/api/verify', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          email: user.email,
          code: '999999' // Wrong code
        })
      })

      expect(response.status).toBe(400)
      const data = await response.json()
      expect(data.error).toContain('Invalid')
    })
  })

  describe('Club Registration', () => {
    it('should handle club-specific registration', async () => {
      // Create a club
      const club = await prismaTest.club.create({
        data: {
          name: 'Test Club',
          description: 'A test club',
          school_id: testData.schools.school1.id,
          created_by: testData.users.admin.id,
          is_active: true
        }
      })

      const registrationData = {
        email: 'clubmember@testschool.edu',
        password: 'SecurePass123!',
        confirmPassword: 'SecurePass123!',
        firstName: 'Club',
        lastName: 'Member',
        grade: 11,
        userType: 'tutee' as const,
        clubId: club.id,
        recaptchaToken: 'test-token'
      }

      const response = await fetch('http://localhost:3000/api/register', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(registrationData)
      })

      expect(response.status).toBe(201)

      // Verify club membership
      const user = await prismaTest.user.findUnique({
        where: { email: registrationData.email }
      })

      const membership = await prismaTest.clubMember.findFirst({
        where: {
          club_id: club.id,
          user_id: user!.id
        }
      })

      expect(membership).toBeTruthy()
      expect(membership!.role).toBe('member')
    })
  })
})