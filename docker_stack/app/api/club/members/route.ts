import { NextRequest, NextResponse } from 'next/server'
import { getServerSession } from 'next-auth'
import { authOptions } from '@/lib/auth'
import { db } from '@/lib/db'

// GET /api/club/members
export async function GET(request: NextRequest) {
  try {
    const session = await getServerSession(authOptions)
    if (!session?.user?.id) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 })
    }

    // Get user's club
    const user = await db.query(
      'SELECT club_id FROM users WHERE id = ?',
      [session.user.id]
    )

    if (user.length === 0 || !user[0].club_id) {
      return NextResponse.json({ error: 'User not in a club' }, { status: 400 })
    }

    const clubId = user[0].club_id

    // Get all club members
    const members = await db.query(
      `SELECT 
        u.id, 
        u.username, 
        u.name, 
        u.email, 
        u.status as role,
        u.created_at as join_date,
        t.status as tutor_status
      FROM users u
      LEFT JOIN tutors t ON u.id = t.user_id
      WHERE u.club_id = ?
      ORDER BY 
        CASE u.status 
          WHEN 'admin' THEN 1 
          WHEN 'tutor' THEN 2 
          ELSE 3 
        END,
        u.name`,
      [clubId]
    )

    // Get subjects for tutors
    const tutorIds = members.filter((m: any) => m.tutor_status).map((m: any) => m.id)
    let tutorSubjects: any = {}

    if (tutorIds.length > 0) {
      const subjects = await db.query(
        'SELECT user_id, subject FROM tutor_subjects WHERE user_id IN (?)',
        [tutorIds]
      )

      // Group subjects by user
      subjects.forEach((s: any) => {
        if (!tutorSubjects[s.user_id]) {
          tutorSubjects[s.user_id] = []
        }
        tutorSubjects[s.user_id].push(s.subject)
      })
    }

    return NextResponse.json({
      members: members.map((member: any) => ({
        id: member.id,
        username: member.username,
        name: member.name,
        email: member.email,
        role: member.role === 'admin' ? 'admin' : 
              member.tutor_status ? 'tutor' : 'member',
        joinDate: member.join_date,
        tutorStatus: member.tutor_status,
        subjects: tutorSubjects[member.id] || []
      }))
    })
  } catch (error) {
    console.error('Error getting club members:', error)
    return NextResponse.json({ error: 'Failed to get members' }, { status: 500 })
  }
}

// DELETE /api/club/members/:id (for admins to remove members)
export async function DELETE(request: NextRequest) {
  try {
    const session = await getServerSession(authOptions)
    if (!session?.user?.id) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 })
    }

    // Check if user is admin
    const user = await db.query(
      'SELECT status, club_id FROM users WHERE id = ?',
      [session.user.id]
    )

    if (user.length === 0 || user[0].status !== 'admin') {
      return NextResponse.json({ error: 'Only admins can remove members' }, { status: 403 })
    }

    const clubId = user[0].club_id
    const memberId = request.nextUrl.pathname.split('/').pop()

    // Check if member is in the same club
    const member = await db.query(
      'SELECT club_id FROM users WHERE id = ?',
      [memberId]
    )

    if (member.length === 0 || member[0].club_id !== clubId) {
      return NextResponse.json({ error: 'Member not found in your club' }, { status: 404 })
    }

    // Remove member from club (set club_id to null)
    await db.query(
      'UPDATE users SET club_id = NULL WHERE id = ?',
      [memberId]
    )

    return NextResponse.json({ success: true })
  } catch (error) {
    console.error('Error removing member:', error)
    return NextResponse.json({ error: 'Failed to remove member' }, { status: 500 })
  }
}