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
      where: { sessionId },
      include: {
        tutor: true,
        tutorMath: true,
        tutorGrammar: true,
        tutee: true
      }
    });

    if (!sepSession) {
      return NextResponse.json({ error: 'Session not found' }, { status: 404 });
    }

    // Only tutees can mark sessions as complete
    if (sepSession.idTutee !== session.user.id && session.user.adminType !== 'admin') {
      return NextResponse.json({ 
        error: 'Only the tutee can mark the session as complete' 
      }, { status: 403 });
    }

    // Check if session is already completed or cancelled
    if (sepSession.status === 'cancelled') {
      return NextResponse.json({ 
        error: 'Cannot complete a cancelled session' 
      }, { status: 400 });
    }

    if (sepSession.status === 'completed') {
      return NextResponse.json({ 
        error: 'Session is already completed' 
      }, { status: 400 });
    }

    // Update session status to completed
    const updates: any = {
      status: 'completed',
      updated_at: new Date()
    };

    // If ratings are provided, update them
    if (body.mathTutorRating !== undefined) {
      updates.mathTutorRating = body.mathTutorRating;
    }
    if (body.grammarTutorRating !== undefined) {
      updates.grammarTutorRating = body.grammarTutorRating;
    }

    const updatedSession = await prisma.sepSession.update({
      where: { sessionId },
      data: updates
    });

    // Award hours to tutors
    const hoursToAward = sepSession.agreedLength ? sepSession.agreedLength / 60 : 1; // Convert minutes to hours

    const hourUpdates = [];

    if (sepSession.type === 'SAT') {
      if (sepSession.idTutorMath) {
        hourUpdates.push(
          prisma.user.update({
            where: { id: sepSession.idTutorMath },
            data: {
              unredeemed_hours: { increment: hoursToAward },
              total_hours: { increment: hoursToAward }
            }
          })
        );
      }
      if (sepSession.idTutorGrammar) {
        hourUpdates.push(
          prisma.user.update({
            where: { id: sepSession.idTutorGrammar },
            data: {
              unredeemed_hours: { increment: hoursToAward },
              total_hours: { increment: hoursToAward }
            }
          })
        );
      }
    } else if (sepSession.idTutor) {
      hourUpdates.push(
        prisma.user.update({
          where: { id: sepSession.idTutor },
          data: {
            unredeemed_hours: { increment: hoursToAward },
            total_hours: { increment: hoursToAward }
          }
        })
      );
    }

    await Promise.all(hourUpdates);

    // TODO: Send completion notification emails

    return NextResponse.json({ 
      success: true,
      session: updatedSession,
      hoursAwarded: hoursToAward
    });

  } catch (error) {
    console.error('Error completing session:', error);
    return NextResponse.json({ 
      error: 'Failed to complete session' 
    }, { status: 500 });
  }
}