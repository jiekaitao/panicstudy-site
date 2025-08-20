import { NextResponse } from 'next/server';
import { getServerSession } from 'next-auth';
import { authOptions } from '@/lib/auth';
import prisma from '@/lib/prisma';

// GET /api/classhelp/my - Get user's own class help requests and signed up requests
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

    // Get all requests where user is the requester or signed up
    const allRequests = await prisma.$queryRaw<any[]>`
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
      ORDER BY time_stamp DESC
    `;

    // Filter requests where user is involved
    const myRequests = allRequests.filter(request => {
      // Include if user is the requester
      if (request.requester_id === userId) {
        return true;
      }
      
      // Include if user is signed up
      if (request.student_ids) {
        const studentIds = typeof request.student_ids === 'string' ? 
          JSON.parse(request.student_ids) : request.student_ids;
        if (studentIds[userId]) {
          return true;
        }
      }
      
      return false;
    });

    return NextResponse.json(myRequests);
  } catch (error) {
    console.error('Error fetching user class help requests:', error);
    return NextResponse.json({ error: 'Internal server error' }, { status: 500 });
  }
}