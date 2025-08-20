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

    // Validate ratings
    const { mathTutorRating, grammarTutorRating, subjectTutorRating } = body;
    
    if (mathTutorRating !== undefined && (mathTutorRating < 1 || mathTutorRating > 5)) {
      return NextResponse.json({ error: 'Math tutor rating must be between 1 and 5' }, { status: 400 });
    }
    
    if (grammarTutorRating !== undefined && (grammarTutorRating < 1 || grammarTutorRating > 5)) {
      return NextResponse.json({ error: 'Grammar tutor rating must be between 1 and 5' }, { status: 400 });
    }
    
    if (subjectTutorRating !== undefined && (subjectTutorRating < 1 || subjectTutorRating > 5)) {
      return NextResponse.json({ error: 'Subject tutor rating must be between 1 and 5' }, { status: 400 });
    }

    // Get the session to verify ownership
    const sepSession = await prisma.sepSession.findUnique({
      where: { sessionId }
    });

    if (!sepSession) {
      return NextResponse.json({ error: 'Session not found' }, { status: 404 });
    }

    // Only tutees can rate their tutors
    if (sepSession.idTutee !== session.user.id && session.user.adminType !== 'admin') {
      return NextResponse.json({ 
        error: 'Only the tutee can rate the tutors' 
      }, { status: 403 });
    }

    // Session must be completed to rate
    if (sepSession.status !== 'completed') {
      return NextResponse.json({ 
        error: 'Session must be completed before rating' 
      }, { status: 400 });
    }

    // Update ratings based on session type
    const updates: any = {
      updated_at: new Date()
    };

    if (sepSession.type === 'SAT') {
      if (mathTutorRating !== undefined && sepSession.idTutorMath) {
        updates.mathTutorRating = mathTutorRating;
      }
      if (grammarTutorRating !== undefined && sepSession.idTutorGrammar) {
        updates.grammarTutorRating = grammarTutorRating;
      }
    } else {
      // For subject sessions, use the mathTutorRating field for the single tutor rating
      if (subjectTutorRating !== undefined && sepSession.idTutor) {
        updates.mathTutorRating = subjectTutorRating;
      }
    }

    const updatedSession = await prisma.sepSession.update({
      where: { sessionId },
      data: updates
    });

    return NextResponse.json({ 
      success: true,
      session: updatedSession
    });

  } catch (error) {
    console.error('Error rating session:', error);
    return NextResponse.json({ 
      error: 'Failed to rate session' 
    }, { status: 500 });
  }
}