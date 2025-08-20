import { NextRequest, NextResponse } from 'next/server';
import { getServerSession } from 'next-auth/next';
import { authOptions } from '@/app/api/auth/[...nextauth]/route';
import prisma from '@/lib/prisma';

export async function POST(req: NextRequest) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session || !session.user) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    const body = await req.json();
    const { sessionId } = body;

    if (!sessionId) {
      return NextResponse.json({ error: 'Session ID is required' }, { status: 400 });
    }

    // Find the session
    const tutorSession = await prisma.sepSession.findUnique({
      where: { sessionId }
    });

    if (!tutorSession) {
      return NextResponse.json({ error: 'Session not found' }, { status: 404 });
    }

    // Verify the user is the tutee
    if (tutorSession.idTutee !== session.user.id) {
      return NextResponse.json({ error: 'Unauthorized to cancel this session' }, { status: 403 });
    }

    // Check if session can be cancelled
    if (tutorSession.status === 'completed' || tutorSession.status === 'cancelled') {
      return NextResponse.json({ 
        error: 'Cannot cancel a completed or already cancelled session' 
      }, { status: 400 });
    }

    // Update session status
    await prisma.sepSession.update({
      where: { sessionId },
      data: {
        status: 'cancelled',
        updated_at: new Date()
      }
    });

    // Update tutee status back to standby
    await prisma.tutee.update({
      where: { userId: session.user.id },
      data: {
        status: 'STANDBY',
        timeEnlisted: Math.floor(Date.now() / 1000)
      }
    });

    // TODO: Send notification emails to tutor(s)

    return NextResponse.json({ 
      success: true,
      message: 'Session cancelled successfully' 
    });

  } catch (error) {
    console.error('Error cancelling session:', error);
    return NextResponse.json({ 
      error: 'Failed to cancel session' 
    }, { status: 500 });
  }
}