import { NextRequest, NextResponse } from 'next/server';
import { getServerSession } from 'next-auth';
import { authOptions } from '@/lib/auth';
import prisma from '@/lib/prisma';

// GET /api/classhelp - List all class help requests
export async function GET() {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session?.user) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    const userId = session.user.id;
    const clubId = session.user.club_id;

    // Check if class help is enabled for the club
    const club = await prisma.$queryRaw<any[]>`
      SELECT class_help FROM clubs WHERE club_id = ${clubId}
    `;
    
    if (!club[0]?.class_help) {
      return NextResponse.json({ error: 'Class help is disabled for this club' }, { status: 403 });
    }

    // Check user access
    const hasAccess = await prisma.$queryRaw<any[]>`
      SELECT 1 FROM clubs_permissions 
      WHERE club_id = ${clubId} 
      AND user_id = ${userId} 
      AND permission_id = 3
    `;
    
    if (hasAccess.length === 0 && session.user.status !== 'admin') {
      return NextResponse.json({ error: 'You are not allowed to participate in class help' }, { status: 403 });
    }

    // Get all requests for the club
    const requests = await prisma.$queryRaw<any[]>`
      SELECT 
        request_id,
        teacher_name,
        description,
        location,
        time,
        spots,
        requester_id,
        student_ids,
        status,
        notify_new_signup
      FROM class_help_requests
      WHERE club_id = ${clubId}
      AND (
        (requester_id = ${userId} AND status IN (0, 1))
        OR
        (requester_id != ${userId} AND status = 0)
      )
      ORDER BY time_stamp ASC
    `;

    // Get user's signed up requests
    const allRequests = await prisma.$queryRaw<any[]>`
      SELECT request_id, student_ids
      FROM class_help_requests
      WHERE club_id = ${clubId}
    `;

    const userSignedUpRequests: number[] = [];
    for (const req of allRequests) {
      if (req.student_ids) {
        const studentIds = typeof req.student_ids === 'string' ? 
          JSON.parse(req.student_ids) : req.student_ids;
        if (studentIds[userId]) {
          userSignedUpRequests.push(req.request_id);
        }
      }
    }

    return NextResponse.json({ 
      requests,
      userSignedUpRequests
    });
  } catch (error) {
    console.error('Error fetching class help requests:', error);
    return NextResponse.json({ error: 'Internal server error' }, { status: 500 });
  }
}

// POST /api/classhelp - Create a new class help request
export async function POST(request: NextRequest) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session?.user || session.user.status !== 'admin') {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    const body = await request.json();
    const { teacher_name, location, time, description, spots, notify_me, recaptchaToken } = body;

    // Validate reCAPTCHA (implement this based on your setup)
    // if (!await validateRecaptcha(recaptchaToken)) {
    //   return NextResponse.json({ error: 'Invalid reCAPTCHA' }, { status: 400 });
    // }

    // Validate input
    if (!teacher_name || !location || !time || !description || !spots) {
      return NextResponse.json({ error: 'Missing required fields' }, { status: 400 });
    }

    const userId = session.user.id;
    const clubId = session.user.club_id;
    const timestamp = Math.floor(Date.now() / 1000);

    // Create the request
    await prisma.$executeRaw`
      INSERT INTO class_help_requests 
      (teacher_name, description, location, time, spots, club_id, requester_id, notify_new_signup, time_stamp)
      VALUES 
      (${teacher_name}, ${description}, ${location}, ${time}, ${spots}, ${clubId}, ${userId}, ${notify_me ? 1 : 0}, ${timestamp})
    `;

    return NextResponse.json({ message: 'Class help request created successfully' });
  } catch (error) {
    console.error('Error creating class help request:', error);
    return NextResponse.json({ error: 'Internal server error' }, { status: 500 });
  }
}