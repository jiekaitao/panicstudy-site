import { NextRequest, NextResponse } from 'next/server';
import { getServerSession } from 'next-auth/next';
import { authOptions } from '@/lib/auth';
import { prisma } from '@/lib/prisma';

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

    // Get the session with all related data
    const sepSession = await prisma.sepSession.findUnique({
      where: { sessionId },
      include: {
        tutor: {
          include: {
            user: true
          }
        },
        tutorMath: {
          include: {
            user: true
          }
        },
        tutorGrammar: {
          include: {
            user: true
          }
        },
        tutee: {
          include: {
            user: true,
            tuteeProfile: true
          }
        },
        club: true
      }
    });

    if (!sepSession) {
      return NextResponse.json({ error: 'Session not found' }, { status: 404 });
    }

    // For SAT sessions, get all tutees (stored in a JSON field in the original PHP)
    let tutees: any[] = [];
    if (sepSession.type === 'SAT' && sepSession.idTuteeArray) {
      // If idTuteeArray exists, parse it and fetch tutee data
      try {
        const tuteeIds = JSON.parse(sepSession.idTuteeArray as any);
        tutees = await prisma.user.findMany({
          where: {
            id: { in: Object.keys(tuteeIds).map(id => parseInt(id)) }
          },
          include: {
            tuteeProfile: true
          }
        });
      } catch (e) {
        console.error('Error parsing tutee array:', e);
      }
    }

    // Transform the data to match the expected format
    const sessionData = {
      sessionId: sepSession.sessionId,
      type: sepSession.type,
      status: sepSession.status,
      agreedTime: sepSession.agreedTime,
      agreedLength: sepSession.agreedLength,
      length: sepSession.length,
      zoomInfo: sepSession.zoomInfo,
      subject: sepSession.subject,
      subjectDesc: sepSession.subjectDesc,
      subjectFile: sepSession.subjectFile,
      idTutor: sepSession.idTutor,
      idTutorMath: sepSession.idTutorMath,
      idTutorGrammar: sepSession.idTutorGrammar,
      idTutee: sepSession.idTutee,
      idTuteeArray: sepSession.idTuteeArray,
      tutor: sepSession.tutor ? {
        id: sepSession.tutor.user.id,
        name: sepSession.tutor.user.name,
        email: sepSession.tutor.user.email
      } : null,
      tutorMath: sepSession.tutorMath ? {
        id: sepSession.tutorMath.user.id,
        name: sepSession.tutorMath.user.name,
        email: sepSession.tutorMath.user.email
      } : null,
      tutorGrammar: sepSession.tutorGrammar ? {
        id: sepSession.tutorGrammar.user.id,
        name: sepSession.tutorGrammar.user.name,
        email: sepSession.tutorGrammar.user.email
      } : null,
      tutee: sepSession.tutee ? {
        id: sepSession.tutee.user.id,
        name: sepSession.tutee.user.name,
        email: sepSession.tutee.user.email
      } : null,
      tutees: tutees.map(t => ({
        satMathScore: t.tuteeProfile?.satMathScore,
        satRandgScore: t.tuteeProfile?.satRandgScore,
        user: {
          id: t.id,
          name: t.name,
          email: t.email
        }
      })),
      club: sepSession.club
    };

    // Verify the user is involved in this session
    const isInvolved = 
      sepSession.idTutee === session.user.id ||
      sepSession.idTutor === session.user.id ||
      sepSession.idTutorMath === session.user.id ||
      sepSession.idTutorGrammar === session.user.id ||
      tutees.some(t => t.id === session.user.id);

    if (!isInvolved && session.user.adminType !== 'admin') {
      return NextResponse.json({ 
        error: 'You are not authorized to view this session' 
      }, { status: 403 });
    }

    return NextResponse.json({ session: sessionData });

  } catch (error) {
    console.error('Error fetching session:', error);
    return NextResponse.json({ 
      error: 'Failed to fetch session' 
    }, { status: 500 });
  }
}