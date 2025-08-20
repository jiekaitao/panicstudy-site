import { PrismaClient } from '@prisma/client'
import { execSync } from 'child_process'

// Create a test-specific Prisma client
export const prismaTest = new PrismaClient({
  datasources: {
    db: {
      url: process.env.DATABASE_TEST_URL || 'postgresql://ps_user:password@localhost:5432/panicstudy_test'
    }
  }
})

/**
 * Reset the test database
 */
export async function resetDatabase() {
  // Drop all tables and recreate schema
  execSync('npx prisma db push --force-reset --skip-generate', {
    env: {
      ...process.env,
      DATABASE_URL: process.env.DATABASE_TEST_URL || 'postgresql://ps_user:password@localhost:5432/panicstudy_test'
    }
  })
}

/**
 * Clean specific tables
 */
export async function cleanTables(tables: string[]) {
  for (const table of tables) {
    await prismaTest.$executeRawUnsafe(`TRUNCATE TABLE "${table}" CASCADE`)
  }
}

/**
 * Seed test data
 */
export async function seedTestData() {
  // Create test schools
  const school1 = await prismaTest.school.create({
    data: {
      name: 'Test High School',
      domain: 'testschool.edu',
      type: 'high_school'
    }
  })

  const school2 = await prismaTest.school.create({
    data: {
      name: 'Test University',
      domain: 'testuniversity.edu',
      type: 'college'
    }
  })

  // Create test subjects
  const mathSubject = await prismaTest.subject.create({
    data: { name: 'Mathematics', description: 'Math tutoring' }
  })

  const scienceSubject = await prismaTest.subject.create({
    data: { name: 'Science', description: 'Science tutoring' }
  })

  // Create test users
  const admin = await prismaTest.user.create({
    data: {
      email: 'admin@test.com',
      username: 'admin_test',
      user_password: '$2a$10$YourHashedPasswordHere', // bcrypt hash
      salt: 'test_salt',
      first_name: 'Admin',
      last_name: 'User',
      school_id: school1.id,
      user_type: 'admin',
      verified: true,
      grade: 12
    }
  })

  const tutor = await prismaTest.user.create({
    data: {
      email: 'tutor@test.com',
      username: 'tutor_test',
      user_password: '$2a$10$YourHashedPasswordHere',
      salt: 'test_salt',
      first_name: 'Tutor',
      last_name: 'User',
      school_id: school1.id,
      user_type: 'tutor',
      verified: true,
      grade: 12
    }
  })

  const tutee = await prismaTest.user.create({
    data: {
      email: 'tutee@test.com',
      username: 'tutee_test',
      user_password: '$2a$10$YourHashedPasswordHere',
      salt: 'test_salt',
      first_name: 'Tutee',
      last_name: 'User',
      school_id: school1.id,
      user_type: 'tutee',
      verified: true,
      grade: 10
    }
  })

  const parent = await prismaTest.user.create({
    data: {
      email: 'parent@test.com',
      username: 'parent_test',
      user_password: '$2a$10$YourHashedPasswordHere',
      salt: 'test_salt',
      first_name: 'Parent',
      last_name: 'User',
      school_id: school1.id,
      user_type: 'parent',
      verified: true,
      grade: 0
    }
  })

  return {
    schools: { school1, school2 },
    subjects: { mathSubject, scienceSubject },
    users: { admin, tutor, tutee, parent }
  }
}

/**
 * Setup test database before all tests
 */
export async function setupTestDatabase() {
  await resetDatabase()
  return await seedTestData()
}

/**
 * Teardown test database after all tests
 */
export async function teardownTestDatabase() {
  await prismaTest.$disconnect()
}