import { prismaTest } from './db'
import bcrypt from 'bcryptjs'

export interface TestCredentials {
  email: string
  password: string
  userId?: number
}

/**
 * Create test credentials for different user types
 */
export function createTestCredentials(userType: 'tutee' | 'tutor' | 'admin' | 'parent'): TestCredentials {
  const credentials = {
    tutee: { email: 'tutee@test.com', password: 'TuteePass123!' },
    tutor: { email: 'tutor@test.com', password: 'TutorPass123!' },
    admin: { email: 'admin@test.com', password: 'AdminPass123!' },
    parent: { email: 'parent@test.com', password: 'ParentPass123!' }
  }
  
  return credentials[userType]
}

/**
 * Create authenticated session headers for testing
 */
export async function createAuthHeaders(userType: 'tutee' | 'tutor' | 'admin' | 'parent', userId?: number): Promise<string> {
  const credentials = createTestCredentials(userType)
  
  // If a specific userId is provided, use that user's data
  if (userId) {
    const user = await prismaTest.user.findUnique({
      where: { id: userId }
    })
    if (!user) throw new Error('User not found')
    
    // Login with the specific user
    const response = await fetch('http://localhost:3000/api/auth/login', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        email: user.email,
        password: `TempPass${userId}!` // Using pattern from test data
      })
    })
    
    const cookies = response.headers.get('set-cookie')
    return cookies || ''
  }
  
  // Otherwise use the default test user credentials
  const hashedPassword = await bcrypt.hash(credentials.password, 10)
  
  // Update test user password
  await prismaTest.user.update({
    where: { email: credentials.email },
    data: { user_password: hashedPassword }
  })
  
  // Login to get session
  const response = await fetch('http://localhost:3000/api/auth/login', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({
      email: credentials.email,
      password: credentials.password
    })
  })
  
  const cookies = response.headers.get('set-cookie')
  return cookies || ''
}

/**
 * Mock authentication for unit tests
 */
export function mockAuth(userId: number, userType: string) {
  return {
    user: {
      id: userId,
      email: `${userType}@test.com`,
      name: `Test ${userType}`,
      user_type: userType
    },
    expires: new Date(Date.now() + 24 * 60 * 60 * 1000).toISOString()
  }
}

/**
 * Create a mock session for testing
 */
export async function createMockSession(userId: number) {
  const sessionToken = `test-session-${userId}-${Date.now()}`
  const expires = new Date(Date.now() + 24 * 60 * 60 * 1000)
  
  const session = await prismaTest.session.create({
    data: {
      sessionToken,
      userId,
      expires
    }
  })
  
  return {
    session,
    cookie: `next-auth.session-token=${sessionToken}; Path=/; HttpOnly; SameSite=Lax`
  }
}

/**
 * Clean up test sessions
 */
export async function cleanupSessions(userId?: number) {
  if (userId) {
    await prismaTest.session.deleteMany({
      where: { userId }
    })
  } else {
    await prismaTest.session.deleteMany()
  }
}

/**
 * Verify authentication status
 */
export async function verifyAuth(cookies: string): Promise<boolean> {
  const response = await fetch('http://localhost:3000/api/auth/verify-status', {
    headers: { 'Cookie': cookies }
  })
  
  if (response.status !== 200) return false
  
  const data = await response.json()
  return data.authenticated === true
}

/**
 * Extract user ID from session
 */
export async function getUserIdFromSession(cookies: string): Promise<number | null> {
  const response = await fetch('http://localhost:3000/api/auth/verify-status', {
    headers: { 'Cookie': cookies }
  })
  
  if (response.status !== 200) return null
  
  const data = await response.json()
  return data.user?.id || null
}

/**
 * Create test user with specific permissions
 */
export async function createTestUserWithPermissions(permissions: {
  canCreateBlogs?: boolean
  canModerateClubs?: boolean
  isAdmin?: boolean
}) {
  const user = await prismaTest.user.create({
    data: {
      email: `test-${Date.now()}@test.com`,
      username: `testuser${Date.now()}`,
      user_password: await bcrypt.hash('TestPass123!', 10),
      salt: 'test-salt',
      first_name: 'Test',
      last_name: 'User',
      school_id: 1,
      user_type: permissions.isAdmin ? 'admin' : 'tutor',
      verified: true,
      grade: 12
    }
  })
  
  if (permissions.canCreateBlogs) {
    await prismaTest.blogPermission.create({
      data: {
        user_id: user.id,
        can_create: true,
        can_edit_own: true,
        can_delete_own: true,
        can_publish: true
      }
    })
  }
  
  return user
}