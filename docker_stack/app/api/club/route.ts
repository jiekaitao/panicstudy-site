import { NextRequest, NextResponse } from 'next/server'
import { getServerSession } from 'next-auth'
import { authOptions } from '@/lib/auth'
import { db } from '@/lib/db'

// GET /api/club/info
export async function GET(request: NextRequest) {
  try {
    const session = await getServerSession(authOptions)
    if (!session?.user?.id) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 })
    }

    const searchParams = request.nextUrl.searchParams
    const endpoint = searchParams.get('endpoint') || 'info'

    switch (endpoint) {
      case 'info':
        return getClubInfo(session.user.id)
      case 'messages':
        return getClubMessages(session.user.id)
      case 'announcements':
        return getClubAnnouncements(session.user.id)
      default:
        return NextResponse.json({ error: 'Invalid endpoint' }, { status: 400 })
    }
  } catch (error) {
    console.error('Club API error:', error)
    return NextResponse.json({ error: 'Internal server error' }, { status: 500 })
  }
}

// POST /api/club/messages
export async function POST(request: NextRequest) {
  try {
    const session = await getServerSession(authOptions)
    if (!session?.user?.id) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 })
    }

    const searchParams = request.nextUrl.searchParams
    const endpoint = searchParams.get('endpoint') || 'messages'

    if (endpoint === 'messages') {
      return postClubMessage(request, session.user.id)
    } else if (endpoint === 'announcements') {
      return postClubAnnouncement(request, session.user.id)
    }

    return NextResponse.json({ error: 'Invalid endpoint' }, { status: 400 })
  } catch (error) {
    console.error('Club API error:', error)
    return NextResponse.json({ error: 'Internal server error' }, { status: 500 })
  }
}

async function getClubInfo(userId: number) {
  try {
    // Get user's club info
    const user = await db.query(
      'SELECT u.club_id, u.status, c.name, c.club_space_enabled, c.status as club_status FROM users u JOIN clubs c ON u.club_id = c.id WHERE u.id = ?',
      [userId]
    )

    if (user.length === 0 || !user[0].club_id) {
      return NextResponse.json({ error: 'User not in a club' }, { status: 400 })
    }

    const clubId = user[0].club_id
    const isAdmin = user[0].status === 'admin'

    // Get member count
    const memberCount = await db.query(
      'SELECT COUNT(*) as count FROM users WHERE club_id = ?',
      [clubId]
    )

    return NextResponse.json({
      clubId: clubId,
      clubName: user[0].name,
      clubSpaceEnabled: user[0].club_space_enabled === 1,
      isAdmin: isAdmin,
      memberCount: memberCount[0].count,
      isValidated: user[0].club_status === 2
    })
  } catch (error) {
    console.error('Error getting club info:', error)
    return NextResponse.json({ error: 'Failed to get club info' }, { status: 500 })
  }
}

async function getClubMessages(userId: number) {
  try {
    // Get user's club
    const user = await db.query(
      'SELECT club_id, username FROM users WHERE id = ?',
      [userId]
    )

    if (user.length === 0 || !user[0].club_id) {
      return NextResponse.json({ error: 'User not in a club' }, { status: 400 })
    }

    const clubId = user[0].club_id

    // Check if club space is enabled
    const club = await db.query(
      'SELECT club_space_enabled FROM clubs WHERE id = ?',
      [clubId]
    )

    if (club.length === 0 || !club[0].club_space_enabled) {
      return NextResponse.json({ error: 'Club space disabled' }, { status: 403 })
    }

    // Get recent messages (last 100)
    const messages = await db.query(
      'SELECT m.*, u.username FROM club_messages m JOIN users u ON m.user_id = u.id WHERE m.club_id = ? ORDER BY m.created_at DESC LIMIT 100',
      [clubId]
    )

    // Reverse to show oldest first
    messages.reverse()

    return NextResponse.json({
      messages: messages.map((msg: any) => ({
        id: msg.id,
        userId: msg.user_id,
        username: msg.username,
        content: msg.content,
        timestamp: msg.created_at,
        isSystem: msg.is_system === 1
      }))
    })
  } catch (error) {
    console.error('Error getting club messages:', error)
    return NextResponse.json({ error: 'Failed to get messages' }, { status: 500 })
  }
}

async function postClubMessage(request: NextRequest, userId: number) {
  try {
    const body = await request.json()
    const { message } = body

    if (!message || message.trim().length === 0) {
      return NextResponse.json({ error: 'Message cannot be empty' }, { status: 400 })
    }

    // Get user's club
    const user = await db.query(
      'SELECT club_id FROM users WHERE id = ?',
      [userId]
    )

    if (user.length === 0 || !user[0].club_id) {
      return NextResponse.json({ error: 'User not in a club' }, { status: 400 })
    }

    const clubId = user[0].club_id

    // Check if club space is enabled
    const club = await db.query(
      'SELECT club_space_enabled FROM clubs WHERE id = ?',
      [clubId]
    )

    if (club.length === 0 || !club[0].club_space_enabled) {
      return NextResponse.json({ error: 'Club space disabled' }, { status: 403 })
    }

    // Insert message
    await db.query(
      'INSERT INTO club_messages (club_id, user_id, content, is_system) VALUES (?, ?, ?, 0)',
      [clubId, userId, message.trim()]
    )

    return NextResponse.json({ success: true })
  } catch (error) {
    console.error('Error posting message:', error)
    return NextResponse.json({ error: 'Failed to post message' }, { status: 500 })
  }
}

async function getClubAnnouncements(userId: number) {
  try {
    // Get user's club
    const user = await db.query(
      'SELECT club_id FROM users WHERE id = ?',
      [userId]
    )

    if (user.length === 0 || !user[0].club_id) {
      return NextResponse.json({ error: 'User not in a club' }, { status: 400 })
    }

    const clubId = user[0].club_id

    // Get announcements
    const announcements = await db.query(
      'SELECT a.*, u.name as author_name FROM club_announcements a JOIN users u ON a.author_id = u.id WHERE a.club_id = ? ORDER BY a.pinned DESC, a.created_at DESC',
      [clubId]
    )

    return NextResponse.json({
      announcements: announcements.map((ann: any) => ({
        id: ann.id,
        title: ann.title,
        content: ann.content,
        authorId: ann.author_id,
        authorName: ann.author_name,
        createdAt: ann.created_at,
        priority: ann.priority || 'normal',
        pinned: ann.pinned === 1
      }))
    })
  } catch (error) {
    console.error('Error getting announcements:', error)
    return NextResponse.json({ error: 'Failed to get announcements' }, { status: 500 })
  }
}

async function postClubAnnouncement(request: NextRequest, userId: number) {
  try {
    const body = await request.json()
    const { title, content, priority } = body

    if (!title || !content) {
      return NextResponse.json({ error: 'Title and content are required' }, { status: 400 })
    }

    // Check if user is admin
    const user = await db.query(
      'SELECT club_id, status FROM users WHERE id = ?',
      [userId]
    )

    if (user.length === 0 || user[0].status !== 'admin') {
      return NextResponse.json({ error: 'Only admins can post announcements' }, { status: 403 })
    }

    const clubId = user[0].club_id

    // Insert announcement
    await db.query(
      'INSERT INTO club_announcements (club_id, author_id, title, content, priority) VALUES (?, ?, ?, ?, ?)',
      [clubId, userId, title, content, priority || 'normal']
    )

    return NextResponse.json({ success: true })
  } catch (error) {
    console.error('Error posting announcement:', error)
    return NextResponse.json({ error: 'Failed to post announcement' }, { status: 500 })
  }
}