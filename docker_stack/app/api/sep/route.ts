import { NextRequest, NextResponse } from 'next/server'
import { getServerSession } from 'next-auth'
import { authOptions } from '@/lib/auth'
import { db } from '@/lib/db'

// GET /api/sep/tutor-status
export async function GET(request: NextRequest) {
  try {
    const session = await getServerSession(authOptions)
    if (!session?.user?.id) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 })
    }

    const searchParams = request.nextUrl.searchParams
    const type = searchParams.get('type') || 'sat'
    const endpoint = searchParams.get('endpoint')

    // Handle different endpoint types
    switch (endpoint) {
      case 'tutor-status':
        return getTutorStatus(session.user.id, type)
      case 'tutee-status':
        return getTuteeStatus(session.user.id, type)
      case 'club-settings':
        return getClubSettings(session.user.id)
      case 'tutor-access':
        return getTutorAccess(session.user.id, type)
      default:
        return NextResponse.json({ error: 'Invalid endpoint' }, { status: 400 })
    }
  } catch (error) {
    console.error('SEP API error:', error)
    return NextResponse.json({ error: 'Internal server error' }, { status: 500 })
  }
}

async function getTutorStatus(userId: number, type: string) {
  try {
    // Check if user is in tutor database
    const tutor = await db.query(
      'SELECT status, training_status FROM tutors WHERE user_id = ?',
      [userId]
    )

    if (tutor.length === 0) {
      return NextResponse.json({ status: null, passedQuiz: false })
    }

    const passedQuiz = tutor[0].training_status === 2

    return NextResponse.json({
      status: tutor[0].status,
      passedQuiz: passedQuiz
    })
  } catch (error) {
    console.error('Error getting tutor status:', error)
    return NextResponse.json({ error: 'Failed to get tutor status' }, { status: 500 })
  }
}

async function getTuteeStatus(userId: number, type: string) {
  try {
    // Check tutee status
    const tutee = await db.query(
      'SELECT status FROM tutees WHERE user_id = ?',
      [userId]
    )

    if (tutee.length === 0) {
      return NextResponse.json({ status: null })
    }

    // Map status based on type
    let status = tutee[0].status
    if (type === 'sat' && status === 'waiting') {
      status = 'SAT.waiting'
    } else if (type === 'sat' && status === 'active') {
      status = 'SAT.active'
    } else if (type === 'subject' && status === 'waiting') {
      status = 'SUBJECT.waiting'
    } else if (type === 'subject' && status === 'active') {
      status = 'SUBJECT.active'
    }

    return NextResponse.json({ status })
  } catch (error) {
    console.error('Error getting tutee status:', error)
    return NextResponse.json({ error: 'Failed to get tutee status' }, { status: 500 })
  }
}

async function getClubSettings(userId: number) {
  try {
    // Get user's club
    const userClub = await db.query(
      'SELECT club_id FROM users WHERE id = ?',
      [userId]
    )

    if (userClub.length === 0 || !userClub[0].club_id) {
      return NextResponse.json({ error: 'User not in a club' }, { status: 400 })
    }

    const clubId = userClub[0].club_id

    // Get club settings
    const club = await db.query(
      'SELECT name, sep_sat_enabled, sep_subject_enabled FROM clubs WHERE id = ?',
      [clubId]
    )

    if (club.length === 0) {
      return NextResponse.json({ error: 'Club not found' }, { status: 404 })
    }

    return NextResponse.json({
      sepSatEnabled: club[0].sep_sat_enabled === 1,
      sepSubjectEnabled: club[0].sep_subject_enabled === 1,
      clubName: club[0].name,
      clubId: clubId
    })
  } catch (error) {
    console.error('Error getting club settings:', error)
    return NextResponse.json({ error: 'Failed to get club settings' }, { status: 500 })
  }
}

async function getTutorAccess(userId: number, type: string) {
  try {
    // Get user's club
    const userClub = await db.query(
      'SELECT club_id FROM users WHERE id = ?',
      [userId]
    )

    if (userClub.length === 0 || !userClub[0].club_id) {
      return NextResponse.json({ canTutor: false })
    }

    const clubId = userClub[0].club_id

    // Check if whitelisting is enabled
    const club = await db.query(
      'SELECT whitelist_enabled FROM clubs WHERE id = ?',
      [clubId]
    )

    if (club.length === 0 || !club[0].whitelist_enabled) {
      // No whitelist, everyone can tutor
      return NextResponse.json({ canTutor: true })
    }

    // Check if user is whitelisted
    const whitelist = await db.query(
      'SELECT * FROM tutor_whitelist WHERE club_id = ? AND user_id = ?',
      [clubId, userId]
    )

    return NextResponse.json({ canTutor: whitelist.length > 0 })
  } catch (error) {
    console.error('Error checking tutor access:', error)
    return NextResponse.json({ error: 'Failed to check tutor access' }, { status: 500 })
  }
}