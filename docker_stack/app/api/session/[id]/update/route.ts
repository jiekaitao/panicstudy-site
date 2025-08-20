import { NextRequest, NextResponse } from 'next/server';
import { getServerSession } from 'next-auth/next';
import { authOptions } from '@/lib/auth';
import { prisma } from '@/lib/prisma';

export async function POST(
  req: NextRequest,
  { params }: { params: { id: string } }
) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session || !session.user) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    const sessionId = parseInt(params.id);
    const body = await req.json();

    if (isNaN(sessionId)) {
      return NextResponse.json({ error: 'Invalid session ID' }, { status: 400 });
    }

    // Get the session to verify ownership
    const sepSession = await prisma.sepSession.findUnique({
      where: { sessionId }
    });

    if (!sepSession) {
      return NextResponse.json({ error: 'Session not found' }, { status: 404 });
    }

    // Verify the user is a tutor for this session
    const isTutor = 
      sepSession.idTutorMath === session.user.id ||
      sepSession.idTutorGrammar === session.user.id ||
      sepSession.idTutor === session.user.id;

    if (!isTutor && session.user.adminType !== 'admin') {
      return NextResponse.json({ 
        error: 'You are not authorized to update this session' 
      }, { status: 403 });
    }

    // Update the session
    const updates: any = {};
    
    if (body.location !== undefined) {
      updates.zoomInfo = body.location;
    }
    
    if (body.agreedTime !== undefined) {
      updates.agreedTime = body.agreedTime ? Math.floor(body.agreedTime) : null;
    }

    if (body.agreedLength !== undefined) {
      updates.agreedLength = body.agreedLength;
    }

    if (body.status !== undefined && ['planning', 'scheduled', 'active', 'completed', 'cancelled'].includes(body.status)) {
      updates.status = body.status;
    }

    const updatedSession = await prisma.sepSession.update({
      where: { sessionId },
      data: {
        ...updates,
        updated_at: new Date()
      }
    });

    // TODO: Send notification emails to participants about the update

    return NextResponse.json({ 
      success: true,
      session: updatedSession 
    });

  } catch (error) {
    console.error('Error updating session:', error);
    return NextResponse.json({ 
      error: 'Failed to update session' 
    }, { status: 500 });
  }
}