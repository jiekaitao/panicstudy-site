import { NextRequest, NextResponse } from 'next/server';
import { getServerSession } from 'next-auth/next';
import { authOptions } from '@/app/api/auth/[...nextauth]/route';
import prisma from '@/lib/prisma';

export async function GET(
  req: NextRequest,
  { params }: { params: { id: string } }
) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session || !session.user) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    const sessionId = parseInt(params.id);

    if (isNaN(sessionId)) {
      return NextResponse.json({ error: 'Invalid session ID' }, { status: 400 });
    }

    // Get the session
    const tutorSession = await prisma.sepSession.findUnique({
      where: { sessionId },
      include: {
        tutor: true,
        tutorMath: true,
        tutorGrammar: true,
        tutee: true,
        club: true
      }
    });

    if (!tutorSession) {
      return NextResponse.json({ error: 'Session not found' }, { status: 404 });
    }

    // Verify the user is involved in this session
    const isInvolved = 
      tutorSession.idTutee === session.user.id ||
      tutorSession.idTutor === session.user.id ||
      tutorSession.idTutorMath === session.user.id ||
      tutorSession.idTutorGrammar === session.user.id;

    if (!isInvolved) {
      return NextResponse.json({ 
        error: 'You are not authorized to view this session' 
      }, { status: 403 });
    }

    return NextResponse.json({ session: tutorSession });

  } catch (error) {
    console.error('Error fetching session:', error);
    return NextResponse.json({ 
      error: 'Failed to fetch session' 
    }, { status: 500 });
  }
}