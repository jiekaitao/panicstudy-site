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

// Migration statistics
const stats = {
  schools: { total: 0, migrated: 0, failed: 0 },
  users: { total: 0, migrated: 0, failed: 0 },
  subjects: { total: 0, migrated: 0, failed: 0 },
  sessions: { total: 0, migrated: 0, failed: 0 },
  enrollments: { total: 0, migrated: 0, failed: 0 },
  qualifications: { total: 0, migrated: 0, failed: 0 },
  blogs: { total: 0, migrated: 0, failed: 0 },
  clubs: { total: 0, migrated: 0, failed: 0 },
  hours: { total: 0, migrated: 0, failed: 0 },
  messages: { total: 0, migrated: 0, failed: 0 }
}

/**
 * Convert MySQL password hash to bcrypt
 * Legacy system uses MD5 with salt
 */
async function migratePassword(mysqlPassword: string, salt: string, userId: number): Promise<string> {
  // For migration, we'll create a temporary password that users must reset
  // Store the original hash in a migration table for verification
  const tempPassword = `TempPass${userId}!`
  return await bcrypt.hash(tempPassword, 10)
}

/**
 * Migrate schools and whitelist
 */
async function migrateSchools(mysqlConn: mysql.Connection) {
  console.log('Migrating schools...')
  
  const [schools] = await mysqlConn.execute('SELECT * FROM schools')
  stats.schools.total = (schools as any[]).length

  for (const school of schools as any[]) {
    try {
      await prisma.school.create({
        data: {
          id: school.id,
          name: school.name,
          domain: school.domain,
          type: school.type || 'high_school',
          created_at: school.created_at || new Date(),
          updated_at: school.updated_at || new Date()
        }
      })
      stats.schools.migrated++
    } catch (error) {
      console.error(`Failed to migrate school ${school.id}:`, error)
      stats.schools.failed++
    }
  }

  // Migrate whitelist
  const [whitelist] = await mysqlConn.execute('SELECT * FROM whitelist')
  
  for (const entry of whitelist as any[]) {
    try {
      const school = await prisma.school.findFirst({
        where: { domain: entry.domain }
      })

      if (!school) {
        // Create new school for whitelist entry
        await prisma.school.create({
          data: {
            name: entry.school_name || entry.domain,
            domain: entry.domain,
            type: 'high_school'
          }
        })
      }
    } catch (error) {
      console.error(`Failed to migrate whitelist entry:`, error)
    }
  }
}

/**
 * Migrate users
 */
async function migrateUsers(mysqlConn: mysql.Connection) {
  console.log('Migrating users...')
  
  const [users] = await mysqlConn.execute('SELECT * FROM users')
  stats.users.total = (users as any[]).length

  // Create a migration tracking table
  await prisma.$executeRaw`
    CREATE TABLE IF NOT EXISTS password_migrations (
      user_id INTEGER PRIMARY KEY,
      original_hash TEXT,
      salt TEXT,
      migrated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )
  `

  for (const user of users as any[]) {
    try {
      // Find school by domain
      const emailDomain = user.email.split('@')[1]
      const school = await prisma.school.findFirst({
        where: { domain: emailDomain }
      })

      // Migrate password
      const bcryptPassword = await migratePassword(user.password, user.salt, user.id)

      // Create user
      const newUser = await prisma.user.create({
        data: {
          id: user.id,
          email: user.email,
          username: user.username,
          user_password: bcryptPassword,
          salt: user.salt, // Keep for reference
          first_name: user.first_name,
          last_name: user.last_name,
          school_id: school?.id || null,
          user_type: user.user_type,
          verified: user.verified === 1,
          grade: user.grade || 0,
          created_at: user.created_at || new Date(),
          updated_at: user.updated_at || new Date(),
          last_login: user.last_login,
          login_attempts: user.login_attempts || 0,
          locked_until: user.locked_until,
          timezone: user.timezone,
          notification_preferences: user.notification_preferences ? 
            JSON.parse(user.notification_preferences) : undefined
        }
      })

      // Track password migration
      await prisma.$executeRaw`
        INSERT INTO password_migrations (user_id, original_hash, salt)
        VALUES (${user.id}, ${user.password}, ${user.salt})
      `

      // Migrate parent-child relationships
      if (user.user_type === 'parent') {
        const [relationships] = await mysqlConn.execute(
          'SELECT * FROM parent_children WHERE parent_id = ?',
          [user.id]
        )

        for (const rel of relationships as any[]) {
          await prisma.parentChild.create({
            data: {
              parent_id: user.id,
              child_id: rel.child_id
            }
          })
        }
      }

      stats.users.migrated++
    } catch (error) {
      console.error(`Failed to migrate user ${user.id}:`, error)
      stats.users.failed++
    }
  }
}

/**
 * Migrate subjects
 */
async function migrateSubjects(mysqlConn: mysql.Connection) {
  console.log('Migrating subjects...')
  
  const [subjects] = await mysqlConn.execute('SELECT * FROM subjects')
  stats.subjects.total = (subjects as any[]).length

  for (const subject of subjects as any[]) {
    try {
      await prisma.subject.create({
        data: {
          id: subject.id,
          name: subject.name,
          description: subject.description,
          created_at: subject.created_at || new Date()
        }
      })
      stats.subjects.migrated++
    } catch (error) {
      console.error(`Failed to migrate subject ${subject.id}:`, error)
      stats.subjects.failed++
    }
  }
}

/**
 * Migrate tutoring sessions
 */
async function migrateSessions(mysqlConn: mysql.Connection) {
  console.log('Migrating sessions...')
  
  const [sessions] = await mysqlConn.execute('SELECT * FROM tutor_sessions')
  stats.sessions.total = (sessions as any[]).length

  for (const session of sessions as any[]) {
    try {
      const createdSession = await prisma.tutorSession.create({
        data: {
          id: session.id,
          tutor_id: session.tutor_id,
          subject_id: session.subject_id,
          session_date: session.session_date,
          session_type: session.session_type || 'individual',
          status: session.status,
          start_time: session.start_time,
          end_time: session.end_time,
          rating: session.rating,
          feedback: session.feedback,
          topics: session.topics,
          comprehension_level: session.comprehension_level,
          tutor_notes: session.tutor_notes,
          cancellation_reason: session.cancellation_reason,
          cancelled_by: session.cancelled_by,
          group_topic: session.group_topic,
          max_students: session.max_students || 1,
          created_at: session.created_at || new Date(),
          updated_at: session.updated_at || new Date()
        }
      })

      // Migrate session-tutee relationships
      const [sessionTutees] = await mysqlConn.execute(
        'SELECT * FROM session_tutees WHERE session_id = ?',
        [session.id]
      )

      for (const st of sessionTutees as any[]) {
        await prisma.sessionTutee.create({
          data: {
            session_id: session.id,
            tutee_id: st.tutee_id,
            joined_at: st.joined_at || new Date()
          }
        })
      }

      // Migrate session messages
      const [messages] = await mysqlConn.execute(
        'SELECT * FROM session_messages WHERE session_id = ?',
        [session.id]
      )

      for (const msg of messages as any[]) {
        await prisma.sessionMessage.create({
          data: {
            id: msg.id,
            session_id: session.id,
            sender_id: msg.sender_id,
            content: msg.content,
            timestamp: msg.timestamp || new Date()
          }
        })
      }

      stats.sessions.migrated++
    } catch (error) {
      console.error(`Failed to migrate session ${session.id}:`, error)
      stats.sessions.failed++
    }
  }
}

/**
 * Migrate enrollments and qualifications
 */
async function migrateEnrollments(mysqlConn: mysql.Connection) {
  console.log('Migrating enrollments and qualifications...')
  
  // Tutee enrollments
  const [enrollments] = await mysqlConn.execute('SELECT * FROM tutee_enrollments')
  stats.enrollments.total = (enrollments as any[]).length

  for (const enrollment of enrollments as any[]) {
    try {
      await prisma.tuteeEnrollment.create({
        data: {
          id: enrollment.id,
          tutee_id: enrollment.tutee_id,
          subject_id: enrollment.subject_id,
          active: enrollment.active === 1,
          enrolled_at: enrollment.enrolled_at || new Date()
        }
      })
      stats.enrollments.migrated++
    } catch (error) {
      console.error(`Failed to migrate enrollment ${enrollment.id}:`, error)
      stats.enrollments.failed++
    }
  }

  // Tutor qualifications
  const [qualifications] = await mysqlConn.execute('SELECT * FROM tutor_qualifications')
  stats.qualifications.total = (qualifications as any[]).length

  for (const qual of qualifications as any[]) {
    try {
      await prisma.tutorQualification.create({
        data: {
          id: qual.id,
          tutor_id: qual.tutor_id,
          subject_id: qual.subject_id,
          qualified: qual.qualified === 1,
          test_score: qual.test_score,
          test_taken_at: qual.test_taken_at,
          created_at: qual.created_at || new Date()
        }
      })
      stats.qualifications.migrated++
    } catch (error) {
      console.error(`Failed to migrate qualification ${qual.id}:`, error)
      stats.qualifications.failed++
    }
  }

  // Tutor availability
  const [availability] = await mysqlConn.execute('SELECT * FROM tutor_availability')
  
  for (const avail of availability as any[]) {
    try {
      await prisma.tutorAvailability.create({
        data: {
          id: avail.id,
          tutor_id: avail.tutor_id,
          day_of_week: avail.day_of_week,
          start_time: avail.start_time,
          end_time: avail.end_time
        }
      })
    } catch (error) {
      console.error(`Failed to migrate availability:`, error)
    }
  }
}

/**
 * Migrate blogs
 */
async function migrateBlogs(mysqlConn: mysql.Connection) {
  console.log('Migrating blogs...')
  
  const [blogs] = await mysqlConn.execute('SELECT * FROM blogs')
  stats.blogs.total = (blogs as any[]).length

  for (const blog of blogs as any[]) {
    try {
      await prisma.blog.create({
        data: {
          id: blog.id,
          title: blog.title,
          content: blog.content,
          author_id: blog.author_id,
          published: blog.published === 1,
          views: blog.views || 0,
          tags: blog.tags ? blog.tags.split(',') : [],
          created_at: blog.created_at || new Date(),
          updated_at: blog.updated_at || new Date()
        }
      })
      stats.blogs.migrated++
    } catch (error) {
      console.error(`Failed to migrate blog ${blog.id}:`, error)
      stats.blogs.failed++
    }
  }
}

/**
 * Migrate clubs
 */
async function migrateClubs(mysqlConn: mysql.Connection) {
  console.log('Migrating clubs...')
  
  const [clubs] = await mysqlConn.execute('SELECT * FROM clubs')
  stats.clubs.total = (clubs as any[]).length

  for (const club of clubs as any[]) {
    try {
      const createdClub = await prisma.club.create({
        data: {
          id: club.id,
          name: club.name,
          description: club.description,
          school_id: club.school_id,
          created_by: club.created_by,
          is_active: club.is_active === 1,
          created_at: club.created_at || new Date()
        }
      })

      // Migrate club members
      const [members] = await mysqlConn.execute(
        'SELECT * FROM club_members WHERE club_id = ?',
        [club.id]
      )

      for (const member of members as any[]) {
        await prisma.clubMember.create({
          data: {
            club_id: club.id,
            user_id: member.user_id,
            role: member.role || 'member',
            joined_at: member.joined_at || new Date()
          }
        })
      }

      // Migrate announcements
      const [announcements] = await mysqlConn.execute(
        'SELECT * FROM club_announcements WHERE club_id = ?',
        [club.id]
      )

      for (const announcement of announcements as any[]) {
        await prisma.clubAnnouncement.create({
          data: {
            id: announcement.id,
            club_id: club.id,
            author_id: announcement.author_id,
            title: announcement.title,
            content: announcement.content,
            created_at: announcement.created_at || new Date()
          }
        })
      }

      stats.clubs.migrated++
    } catch (error) {
      console.error(`Failed to migrate club ${club.id}:`, error)
      stats.clubs.failed++
    }
  }
}

/**
 * Migrate hour logs
 */
async function migrateHours(mysqlConn: mysql.Connection) {
  console.log('Migrating hour logs...')
  
  const [hours] = await mysqlConn.execute('SELECT * FROM hour_logs')
  stats.hours.total = (hours as any[]).length

  for (const hour of hours as any[]) {
    try {
      await prisma.hourLog.create({
        data: {
          id: hour.id,
          user_id: hour.user_id,
          hours: hour.hours,
          session_id: hour.session_id,
          description: hour.description,
          logged_at: hour.logged_at || new Date()
        }
      })
      stats.hours.migrated++
    } catch (error) {
      console.error(`Failed to migrate hour log ${hour.id}:`, error)
      stats.hours.failed++
    }
  }

  // Migrate hour redemptions
  const [redemptions] = await mysqlConn.execute('SELECT * FROM hour_redemptions')
  
  for (const redemption of redemptions as any[]) {
    try {
      await prisma.hourRedemption.create({
        data: {
          id: redemption.id,
          user_id: redemption.user_id,
          hours_redeemed: redemption.hours_redeemed,
          reason: redemption.reason,
          approved_by: redemption.approved_by,
          redeemed_at: redemption.redeemed_at || new Date()
        }
      })
    } catch (error) {
      console.error(`Failed to migrate redemption:`, error)
    }
  }
}

/**
 * Migrate SAT sessions
 */
async function migrateSATSessions(mysqlConn: mysql.Connection) {
  console.log('Migrating SAT sessions...')
  
  const [satSessions] = await mysqlConn.execute('SELECT * FROM sat_sessions')
  
  for (const session of satSessions as any[]) {
    try {
      const created = await prisma.sATSession.create({
        data: {
          id: session.id,
          session_date: session.session_date,
          max_students: session.max_students,
          enrolled_count: session.enrolled_count || 0,
          status: session.status || 'scheduled',
          created_at: session.created_at || new Date()
        }
      })

      // Migrate enrollments
      const [enrollments] = await mysqlConn.execute(
        'SELECT * FROM sat_enrollments WHERE session_id = ?',
        [session.id]
      )

      for (const enrollment of enrollments as any[]) {
        await prisma.sATEnrollment.create({
          data: {
            student_id: enrollment.student_id,
            session_id: session.id,
            enrolled_at: enrollment.enrolled_at || new Date()
          }
        })
      }
    } catch (error) {
      console.error(`Failed to migrate SAT session:`, error)
    }
  }
}

/**
 * Migrate PSP sessions
 */
async function migratePSPSessions(mysqlConn: mysql.Connection) {
  console.log('Migrating PSP sessions...')
  
  const [pspSessions] = await mysqlConn.execute('SELECT * FROM psp_sessions')
  
  for (const session of pspSessions as any[]) {
    try {
      const created = await prisma.pSPSession.create({
        data: {
          id: session.id,
          tutor_id: session.tutor_id,
          tutee_id: session.tutee_id,
          subject_id: session.subject_id,
          status: session.status,
          due_date: session.due_date,
          completed_at: session.completed_at,
          created_at: session.created_at || new Date()
        }
      })

      // Migrate questions
      const [questions] = await mysqlConn.execute(
        'SELECT * FROM psp_questions WHERE session_id = ?',
        [session.id]
      )

      for (const question of questions as any[]) {
        await prisma.pSPQuestion.create({
          data: {
            id: question.id,
            session_id: session.id,
            question_text: question.question_text,
            difficulty: question.difficulty,
            order_index: question.order_index,
            student_answer: question.student_answer,
            is_correct: question.is_correct,
            tutor_feedback: question.tutor_feedback,
            comprehension_level: question.comprehension_level,
            time_spent: question.time_spent
          }
        })
      }
    } catch (error) {
      console.error(`Failed to migrate PSP session:`, error)
    }
  }
}

/**
 * Main migration function
 */
async function migrate() {
  console.log('Starting PanicStudy data migration...')
  console.log('MySQL:', mysqlConfig)
  console.log('PostgreSQL: Using Prisma connection')
  
  const mysqlConn = await mysql.createConnection(mysqlConfig)

  try {
    // Run migrations in order
    await migrateSchools(mysqlConn)
    await migrateUsers(mysqlConn)
    await migrateSubjects(mysqlConn)
    await migrateSessions(mysqlConn)
    await migrateEnrollments(mysqlConn)
    await migrateBlogs(mysqlConn)
    await migrateClubs(mysqlConn)
    await migrateHours(mysqlConn)
    await migrateSATSessions(mysqlConn)
    await migratePSPSessions(mysqlConn)

    // Update sequences
    console.log('Updating sequences...')
    const sequences = [
      'users', 'schools', 'subjects', 'tutor_sessions', 
      'blogs', 'clubs', 'hour_logs', 'sat_sessions', 'psp_sessions'
    ]

    for (const table of sequences) {
      try {
        await prisma.$executeRawUnsafe(`
          SELECT setval(pg_get_serial_sequence('"${table}"', 'id'), 
            COALESCE((SELECT MAX(id) FROM "${table}"), 1)
          )
        `)
      } catch (error) {
        console.error(`Failed to update sequence for ${table}:`, error)
      }
    }

    // Print migration summary
    console.log('\n=== Migration Summary ===')
    for (const [entity, stat] of Object.entries(stats)) {
      console.log(`${entity}: ${stat.migrated}/${stat.total} migrated (${stat.failed} failed)`)
    }

    // Create migration report
    const report = {
      timestamp: new Date(),
      stats,
      notes: [
        'All users have been assigned temporary passwords: TempPass{userId}!',
        'Users will need to reset their passwords on first login',
        'Original password hashes stored in password_migrations table',
        'Review failed migrations and handle manually if needed'
      ]
    }

    await prisma.$executeRaw`
      CREATE TABLE IF NOT EXISTS migration_reports (
        id SERIAL PRIMARY KEY,
        report JSONB,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
      )
    `

    await prisma.$executeRaw`
      INSERT INTO migration_reports (report) VALUES (${JSON.stringify(report)}::jsonb)
    `

    console.log('\nMigration completed successfully!')
    console.log('Report saved to migration_reports table')

  } catch (error) {
    console.error('Migration failed:', error)
    throw error
  } finally {
    await mysqlConn.end()
    await prisma.$disconnect()
  }
}

// Run migration if executed directly
if (require.main === module) {
  migrate().catch(console.error)
}

export { migrate }