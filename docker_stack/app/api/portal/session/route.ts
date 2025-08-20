import { NextRequest, NextResponse } from 'next/server';
import { getServerSession } from 'next-auth';
import { authOptions } from '@/lib/auth';
import { prisma } from '@/lib/prisma';

export async function GET(request: NextRequest) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session?.user?.id) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    const userId = parseInt(session.user.id);

    // Check if user is an active tutor
    const tutorProfile = await prisma.tutorsList.findFirst({
      where: { 
        user_id: userId,
        status: { in: ['tutoring', 'enlisted'] }
      }
    });

    // Check if user is an active tutee
    const tuteeProfile = await prisma.tuteesList.findFirst({
      where: {
        user_id: userId,
        status: { in: ['learning', 'enlisted'] }
      }
    });

    // Get the last/active session
    const activeSession = await prisma.sepSessions.findFirst({
      where: {
        OR: [
          { tutor_id: userId },
          { tutee_id: userId }
        ],
        status: { in: ['active', 'scheduled'] }
      },
      orderBy: { created_at: 'desc' }
    });

    if (activeSession) {
      return NextResponse.json({
        hasActiveSession: true,
        sessionType: activeSession.session_type,
        agreedTime: activeSession.agreed_time,
        sessionId: activeSession.session_id
      });
    }

    // Check if waiting for session
    const tutorCode = tutorProfile ? 
      (tutorProfile.status === 'enlisted' ? 
        (tutorProfile.session_type === 'SAT' ? 1 : tutorProfile.session_type === 'ACT' ? 2 : 3) 
        : tutorProfile.status === 'tutoring' ? 100 + (tutorProfile.session_type === 'SAT' ? 1 : tutorProfile.session_type === 'ACT' ? 2 : 3) : 0)
      : 0;

    const tuteeCode = tuteeProfile ?
      (tuteeProfile.status === 'enlisted' ?
        (tuteeProfile.session_type === 'SAT' ? 1 : tuteeProfile.session_type === 'ACT' ? 2 : 3)
        : tuteeProfile.status === 'learning' ? 100 + (tuteeProfile.session_type === 'SAT' ? 1 : tuteeProfile.session_type === 'ACT' ? 2 : 3) : 0)
      : 0;

    if (tutorCode > 0 && tutorCode < 100) {
      return NextResponse.json({
        hasActiveSession: false,
        waitingForSession: true,
        tutorCode
      });
    }

    if (tuteeCode > 0 && tuteeCode < 100) {
      return NextResponse.json({
        hasActiveSession: false,
        waitingForSession: true,
        tuteeCode
      });
    }

    return NextResponse.json({
      hasActiveSession: false,
      waitingForSession: false
    });
  } catch (error) {
    console.error('Error fetching session data:', error);
    return NextResponse.json({ error: 'Internal server error' }, { status: 500 });
  }
}