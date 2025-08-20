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
    const { sessionId, rating, comment } = body;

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
      return NextResponse.json({ error: 'Unauthorized to provide feedback for this session' }, { status: 403 });
    }

    // Check if session is active
    if (tutorSession.status !== 'active') {
      return NextResponse.json({ 
        error: 'Session is not active and cannot be closed' 
      }, { status: 400 });
    }

    // Check if feedback already submitted
    if (tutorSession.tuteeSurveyHash && tutorSession.tuteeSurveyHash.startsWith('completed_')) {
      return NextResponse.json({ 
        error: 'Feedback has already been submitted for this session' 
      }, { status: 400 });
    }

    // Update session status
    const updateData: any = {
      status: 'completed',
      tuteeSurveyHash: 'completed_' + Date.now(),
      updated_at: new Date()
    };

    // Add ratings if provided
    if (rating && tutorSession.type === 'SAT') {
      updateData.mathTutorRating = rating;
      updateData.grammarTutorRating = rating;
    }

    await prisma.sepSession.update({
      where: { sessionId },
      data: updateData
    });

    // Update tutee status back to standby
    await prisma.tutee.update({
      where: { userId: session.user.id },
      data: {
        status: 'STANDBY',
        timeEnlisted: Math.floor(Date.now() / 1000)
      }
    });

    // Update tutor enlisted time
    if (tutorSession.idTutor) {
      await prisma.tutor.update({
        where: { userId: tutorSession.idTutor },
        data: {
          timeEnlisted: Math.floor(Date.now() / 1000)
        }
      });
    }
    if (tutorSession.idTutorMath) {
      await prisma.tutor.update({
        where: { userId: tutorSession.idTutorMath },
        data: {
          timeEnlisted: Math.floor(Date.now() / 1000)
        }
      });
    }
    if (tutorSession.idTutorGrammar) {
      await prisma.tutor.update({
        where: { userId: tutorSession.idTutorGrammar },
        data: {
          timeEnlisted: Math.floor(Date.now() / 1000)
        }
      });
    }

    // TODO: Send completion notification emails

    return NextResponse.json({ 
      success: true,
      message: 'Session closed successfully' 
    });

  } catch (error) {
    console.error('Error submitting feedback:', error);
    return NextResponse.json({ 
      error: 'Failed to submit feedback' 
    }, { status: 500 });
  }
}