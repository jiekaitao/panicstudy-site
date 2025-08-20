import mysql from 'mysql2/promise'
import { PrismaClient } from '@prisma/client'
import bcrypt from 'bcryptjs'
import crypto from 'crypto'
import { format } from 'date-fns'

// MySQL connection config
const mysqlConfig = {
  host: process.env.MYSQL_HOST || 'localhost',
  port: parseInt(process.env.MYSQL_PORT || '3306'),
  user: process.env.MYSQL_USER || 'ps_host',
  password: process.env.MYSQL_PASSWORD || 'password',
  database: process.env.MYSQL_DATABASE || 'panicstudy'
}

// PostgreSQL Prisma client
const prisma = new PrismaClient()

interface VerificationResult {
  table: string
  mysqlCount: number
  postgresCount: number
  match: boolean
  discrepancy?: number
  notes?: string
}

const results: VerificationResult[] = []

/**
 * Verify record counts
 */
async function verifyRecordCounts(mysqlConn: mysql.Connection) {
  console.log('Verifying record counts...\n')

  // Schools
  const [mysqlSchools] = await mysqlConn.execute('SELECT COUNT(*) as count FROM schools')
  const pgSchools = await prisma.school.count()
  results.push({
    table: 'schools',
    mysqlCount: (mysqlSchools as any)[0].count,
    postgresCount: pgSchools,
    match: (mysqlSchools as any)[0].count === pgSchools
  })

  // Users
  const [mysqlUsers] = await mysqlConn.execute('SELECT COUNT(*) as count FROM users')
  const pgUsers = await prisma.user.count()
  results.push({
    table: 'users',
    mysqlCount: (mysqlUsers as any)[0].count,
    postgresCount: pgUsers,
    match: (mysqlUsers as any)[0].count === pgUsers
  })

  // Subjects
  const [mysqlSubjects] = await mysqlConn.execute('SELECT COUNT(*) as count FROM subjects')
  const pgSubjects = await prisma.subject.count()
  results.push({
    table: 'subjects',
    mysqlCount: (mysqlSubjects as any)[0].count,
    postgresCount: pgSubjects,
    match: (mysqlSubjects as any)[0].count === pgSubjects
  })

  // Tutor Sessions
  const [mysqlSessions] = await mysqlConn.execute('SELECT COUNT(*) as count FROM tutor_sessions')
  const pgSessions = await prisma.tutorSession.count()
  results.push({
    table: 'tutor_sessions',
    mysqlCount: (mysqlSessions as any)[0].count,
    postgresCount: pgSessions,
    match: (mysqlSessions as any)[0].count === pgSessions
  })

  // Enrollments
  const [mysqlEnrollments] = await mysqlConn.execute('SELECT COUNT(*) as count FROM tutee_enrollments')
  const pgEnrollments = await prisma.tuteeEnrollment.count()
  results.push({
    table: 'tutee_enrollments',
    mysqlCount: (mysqlEnrollments as any)[0].count,
    postgresCount: pgEnrollments,
    match: (mysqlEnrollments as any)[0].count === pgEnrollments
  })

  // Qualifications
  const [mysqlQuals] = await mysqlConn.execute('SELECT COUNT(*) as count FROM tutor_qualifications')
  const pgQuals = await prisma.tutorQualification.count()
  results.push({
    table: 'tutor_qualifications',
    mysqlCount: (mysqlQuals as any)[0].count,
    postgresCount: pgQuals,
    match: (mysqlQuals as any)[0].count === pgQuals
  })

  // Blogs
  const [mysqlBlogs] = await mysqlConn.execute('SELECT COUNT(*) as count FROM blogs')
  const pgBlogs = await prisma.blog.count()
  results.push({
    table: 'blogs',
    mysqlCount: (mysqlBlogs as any)[0].count,
    postgresCount: pgBlogs,
    match: (mysqlBlogs as any)[0].count === pgBlogs
  })

  // Clubs
  const [mysqlClubs] = await mysqlConn.execute('SELECT COUNT(*) as count FROM clubs')
  const pgClubs = await prisma.club.count()
  results.push({
    table: 'clubs',
    mysqlCount: (mysqlClubs as any)[0].count,
    postgresCount: pgClubs,
    match: (mysqlClubs as any)[0].count === pgClubs
  })

  // Hour Logs
  const [mysqlHours] = await mysqlConn.execute('SELECT COUNT(*) as count FROM hour_logs')
  const pgHours = await prisma.hourLog.count()
  results.push({
    table: 'hour_logs',
    mysqlCount: (mysqlHours as any)[0].count,
    postgresCount: pgHours,
    match: (mysqlHours as any)[0].count === pgHours
  })
}

/**
 * Verify data integrity
 */
async function verifyDataIntegrity(mysqlConn: mysql.Connection) {
  console.log('\nVerifying data integrity...\n')

  // Check user emails match
  const [mysqlUserEmails] = await mysqlConn.execute('SELECT email FROM users ORDER BY email')
  const pgUserEmails = await prisma.user.findMany({
    select: { email: true },
    orderBy: { email: 'asc' }
  })

  const mysqlEmails = (mysqlUserEmails as any[]).map(u => u.email)
  const pgEmails = pgUserEmails.map(u => u.email)
  
  const emailsMatch = JSON.stringify(mysqlEmails) === JSON.stringify(pgEmails)
  console.log(`User emails match: ${emailsMatch ? '✓' : '✗'}`)

  // Check session dates
  const [mysqlDates] = await mysqlConn.execute('SELECT COUNT(DISTINCT session_date) as count FROM tutor_sessions')
  const pgDates = await prisma.tutorSession.findMany({
    distinct: ['session_date']
  })
  console.log(`Unique session dates - MySQL: ${(mysqlDates as any)[0].count}, PostgreSQL: ${pgDates.length}`)

  // Check foreign key relationships
  const orphanedSessions = await prisma.tutorSession.findMany({
    where: {
      OR: [
        { tutor: null },
        { subject: null }
      ]
    }
  })
  console.log(`Orphaned sessions: ${orphanedSessions.length}`)

  // Check enrollment integrity
  const orphanedEnrollments = await prisma.tuteeEnrollment.findMany({
    where: {
      OR: [
        { tutee: null },
        { subject: null }
      ]
    }
  })
  console.log(`Orphaned enrollments: ${orphanedEnrollments.length}`)
}

/**
 * Verify password migration
 */
async function verifyPasswordMigration(mysqlConn: mysql.Connection) {
  console.log('\nVerifying password migration...\n')

  // Check if password_migrations table exists
  try {
    const migrations = await prisma.$queryRaw`
      SELECT COUNT(*) as count FROM password_migrations
    `
    console.log(`Password migrations tracked: ${(migrations as any)[0].count}`)

    // Test a few user passwords
    const testUsers = await prisma.user.findMany({
      take: 5,
      where: { verified: true }
    })

    for (const user of testUsers) {
      const canLogin = await bcrypt.compare(`TempPass${user.id}!`, user.user_password)
      console.log(`User ${user.email} - Temp password works: ${canLogin ? '✓' : '✗'}`)
    }
  } catch (error) {
    console.log('Password migration table not found')
  }
}

/**
 * Verify specific data samples
 */
async function verifyDataSamples(mysqlConn: mysql.Connection) {
  console.log('\nVerifying data samples...\n')

  // Sample user comparison
  const [mysqlSampleUser] = await mysqlConn.execute('SELECT * FROM users ORDER BY id LIMIT 1')
  const pgSampleUser = await prisma.user.findFirst({
    orderBy: { id: 'asc' }
  })

  if ((mysqlSampleUser as any[])[0] && pgSampleUser) {
    const mysqlUser = (mysqlSampleUser as any[])[0]
    console.log('Sample User Comparison:')
    console.log(`  MySQL - ID: ${mysqlUser.id}, Email: ${mysqlUser.email}, Type: ${mysqlUser.user_type}`)
    console.log(`  PG    - ID: ${pgSampleUser.id}, Email: ${pgSampleUser.email}, Type: ${pgSampleUser.user_type}`)
    console.log(`  Match: ${mysqlUser.id === pgSampleUser.id && mysqlUser.email === pgSampleUser.email ? '✓' : '✗'}`)
  }

  // Sample session comparison
  const [mysqlSampleSession] = await mysqlConn.execute('SELECT * FROM tutor_sessions ORDER BY id LIMIT 1')
  const pgSampleSession = await prisma.tutorSession.findFirst({
    orderBy: { id: 'asc' }
  })

  if ((mysqlSampleSession as any[])[0] && pgSampleSession) {
    const mysqlSession = (mysqlSampleSession as any[])[0]
    console.log('\nSample Session Comparison:')
    console.log(`  MySQL - ID: ${mysqlSession.id}, Tutor: ${mysqlSession.tutor_id}, Status: ${mysqlSession.status}`)
    console.log(`  PG    - ID: ${pgSampleSession.id}, Tutor: ${pgSampleSession.tutor_id}, Status: ${pgSampleSession.status}`)
    console.log(`  Match: ${mysqlSession.id === pgSampleSession.id && mysqlSession.tutor_id === pgSampleSession.tutor_id ? '✓' : '✗'}`)
  }
}

/**
 * Generate verification report
 */
function generateReport() {
  console.log('\n' + '='.repeat(80))
  console.log('MIGRATION VERIFICATION REPORT')
  console.log('='.repeat(80) + '\n')

  console.log('Record Count Verification:')
  console.log('-'.repeat(60))
  console.log('Table'.padEnd(25) + 'MySQL'.padEnd(10) + 'PostgreSQL'.padEnd(12) + 'Status')
  console.log('-'.repeat(60))

  let allMatch = true
  for (const result of results) {
    const status = result.match ? '✓ PASS' : '✗ FAIL'
    if (!result.match) allMatch = false
    
    console.log(
      result.table.padEnd(25) + 
      result.mysqlCount.toString().padEnd(10) +
      result.postgresCount.toString().padEnd(12) +
      status
    )
  }

  console.log('-'.repeat(60))
  console.log(`\nOverall Status: ${allMatch ? '✓ ALL TESTS PASSED' : '✗ SOME TESTS FAILED'}`)

  if (!allMatch) {
    console.log('\nDiscrepancies found:')
    for (const result of results) {
      if (!result.match) {
        const diff = Math.abs(result.mysqlCount - result.postgresCount)
        console.log(`  - ${result.table}: ${diff} record(s) difference`)
      }
    }
  }

  // Generate detailed report file
  const reportData = {
    timestamp: new Date(),
    summary: {
      totalTables: results.length,
      passedTables: results.filter(r => r.match).length,
      failedTables: results.filter(r => !r.match).length,
      overallStatus: allMatch ? 'PASSED' : 'FAILED'
    },
    details: results,
    recommendations: !allMatch ? [
      'Review failed tables for missing records',
      'Check migration logs for errors',
      'Run migration script again for failed tables',
      'Verify source database integrity'
    ] : ['Migration verification successful - ready for production']
  }

  return reportData
}

/**
 * Main verification function
 */
async function verify() {
  console.log('Starting migration verification...')
  console.log('MySQL:', mysqlConfig)
  console.log('PostgreSQL: Using Prisma connection\n')

  const mysqlConn = await mysql.createConnection(mysqlConfig)

  try {
    // Run all verifications
    await verifyRecordCounts(mysqlConn)
    await verifyDataIntegrity(mysqlConn)
    await verifyPasswordMigration(mysqlConn)
    await verifyDataSamples(mysqlConn)

    // Generate report
    const report = generateReport()

    // Save report to database
    await prisma.$executeRaw`
      INSERT INTO migration_reports (report) 
      VALUES (${JSON.stringify(report)}::jsonb)
    `

    console.log('\nVerification report saved to migration_reports table')

    // Return exit code based on status
    process.exit(report.summary.overallStatus === 'PASSED' ? 0 : 1)

  } catch (error) {
    console.error('Verification failed:', error)
    process.exit(1)
  } finally {
    await mysqlConn.end()
    await prisma.$disconnect()
  }
}

// Run verification if executed directly
if (require.main === module) {
  verify().catch(console.error)
}

export { verify }