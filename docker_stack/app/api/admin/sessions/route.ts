import { NextRequest, NextResponse } from 'next/server';
import { getServerSession } from 'next-auth';
import { authOptions } from '../../auth/[...nextauth]/route';
import prisma from '@/lib/prisma';

export async function GET(request: NextRequest) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session?.user || session.user.status !== 'admin') {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    const clubId = session.user.clubId;

    // Get active sessions
    const sessions = await prisma.sep_sessions.findMany({
      where: {
        club_id: clubId,
        status: 'active'
      },
      include: {
        tutor_math: true,
        tutor_grammar: true,
        tutor: true,
        tutee: true,
        session_tutees: {
          include: {
            tutee: true
          }
        },
        subject: true
      },
      orderBy: {
        time_stamp: 'desc'
      }
    });

    // Format sessions for frontend
    const formattedSessions = sessions.map(session => ({
      sessionId: session.session_id,
      sessionType: session.session_type,
      createdAt: session.time_stamp,
      mathTutor: session.tutor_math ? {
        id: session.tutor_math.id,
        name: session.tutor_math.name
      } : null,
      grammarTutor: session.tutor_grammar ? {
        id: session.tutor_grammar.id,
        name: session.tutor_grammar.name
      } : null,
      tutor: session.tutor ? {
        id: session.tutor.id,
        name: session.tutor.name
      } : null,
      tutee: session.tutee ? {
        id: session.tutee.id,
        name: session.tutee.name
      } : null,
      tutees: session.session_tutees.map(st => ({
        id: st.tutee.id,
        name: st.tutee.name
      })),
      subject: session.subject ? {
        id: session.subject_id,
        name: session.subject.subject_name
      } : null
    }));

    // Get enlisted tutors
    const enlistedTutors = await prisma.tutors.findMany({
      where: {
        status: 'enlisted',
        users: {
          club_id: clubId
        }
      },
      include: {
        users: true
      },
      orderBy: {
        time_enlisted: 'asc'
      }
    });

    const formattedTutors = enlistedTutors.map(tutor => {
      const waitTime = Date.now() - new Date(tutor.time_enlisted).getTime();
      const waitDays = Math.round(waitTime / (24 * 60 * 60 * 1000));
      
      return {
        id: tutor.user_id,
        name: tutor.users.name,
        email: tutor.users.email,
        tutorType: tutor.enlisted_as === 'SAT.MATH' ? 'SAT Group Math Tutor' :
                   tutor.enlisted_as === 'SAT.GRAMMAR' ? 'SAT Group Grammar Tutor' :
                   'Subject Tutor',
        timeEnlisted: tutor.time_enlisted,
        waitDays,
        mathScore: tutor.sat_math_score,
        grammarScore: tutor.randg_score
      };
    });

    // Get enlisted tutees
    const enlistedTutees = await prisma.tutees.findMany({
      where: {
        status: 'SAT.waiting',
        users: {
          club_id: clubId
        }
      },
      include: {
        users: true
      },
      orderBy: {
        time_stamp: 'asc'
      }
    });

    const formattedTutees = enlistedTutees.map(tutee => {
      const waitTime = Date.now() - new Date(tutee.time_stamp).getTime();
      const waitDays = Math.round(waitTime / (24 * 60 * 60 * 1000));
      
      return {
        id: tutee.user_id,
        name: tutee.users.name,
        email: tutee.users.email,
        status: 'SAT Tutee (Waiting)',
        timeEnlisted: tutee.time_stamp,
        waitDays,
        mathScore: tutee.sat_math_score,
        grammarScore: tutee.randg_score
      };
    });

    // Get active subjects
    const subjects = await prisma.subjects.findMany({
      where: {
        club_id: clubId,
        active: 1
      },
      select: {
        id: true,
        subject_name: true
      }
    });

    return NextResponse.json({
      sessions: formattedSessions,
      enlistedTutors: formattedTutors,
      enlistedTutees: formattedTutees,
      subjects
    });
  } catch (error) {
    console.error('Error fetching sessions:', error);
    return NextResponse.json({ error: 'Internal server error' }, { status: 500 });
  }
}

export async function POST(request: NextRequest) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session?.user || session.user.status !== 'admin') {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    const { tutorEmail, tuteeEmail, subject } = await request.json();

    // Validate tutor
    const tutor = await prisma.users.findFirst({
      where: {
        email: tutorEmail,
        club_id: session.user.clubId
      }
    });

    if (!tutor) {
      return NextResponse.json({ 
        message: 'Tutor not found in your club' 
      }, { status: 400 });
    }

    // Validate tutee
    const tutee = await prisma.users.findFirst({
      where: {
        email: tuteeEmail,
        club_id: session.user.clubId
      }
    });

    if (!tutee) {
      return NextResponse.json({ 
        message: 'Tutee not found in your club' 
      }, { status: 400 });
    }

    // Check if users are already in active sessions
    const activeTutorSession = await prisma.sep_sessions.findFirst({
      where: {
        OR: [
          { id_tutor: tutor.id },
          { id_tutor_math: tutor.id },
          { id_tutor_grammar: tutor.id }
        ],
        status: 'active'
      }
    });

    if (activeTutorSession) {
      return NextResponse.json({ 
        message: 'Tutor is already in an active session' 
      }, { status: 400 });
    }

    const activeTuteeSession = await prisma.sep_sessions.findFirst({
      where: {
        OR: [
          { id_tutee: tutee.id },
          {
            session_tutees: {
              some: {
                tutee_id: tutee.id
              }
            }
          }
        ],
        status: 'active'
      }
    });

    if (activeTuteeSession) {
      return NextResponse.json({ 
        message: 'Tutee is already in an active session' 
      }, { status: 400 });
    }

    // Generate session ID
    const sessionId = `MANUAL_${Date.now()}_${Math.random().toString(36).substr(2, 9)}`;

    // Create session
    const newSession = await prisma.sep_sessions.create({
      data: {
        session_id: sessionId,
        id_tutor: tutor.id,
        id_tutee: tutee.id,
        session_type: 'SUBJECT',
        subject_id: parseInt(subject),
        club_id: session.user.clubId,
        status: 'active',
        agreed_time: 0,
        hours_awarded: 0
      }
    });

    return NextResponse.json({ 
      success: true, 
      sessionId: newSession.session_id 
    });
  } catch (error) {
    console.error('Error creating session:', error);
    return NextResponse.json({ error: 'Internal server error' }, { status: 500 });
  }
}

export async function DELETE(request: NextRequest) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session?.user || session.user.status !== 'admin') {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    const { searchParams } = new URL(request.url);
    const sessionId = searchParams.get('id');

    if (!sessionId) {
      return NextResponse.json({ error: 'Session ID required' }, { status: 400 });
    }

    // Verify session belongs to admin's club
    const targetSession = await prisma.sep_sessions.findFirst({
      where: {
        session_id: sessionId,
        club_id: session.user.clubId
      }
    });

    if (!targetSession) {
      return NextResponse.json({ error: 'Session not found' }, { status: 404 });
    }

    // Delete session
    await prisma.sep_sessions.delete({
      where: {
        session_id: sessionId
      }
    });

    return NextResponse.json({ success: true });
  } catch (error) {
    console.error('Error deleting session:', error);
    return NextResponse.json({ error: 'Internal server error' }, { status: 500 });
  }
}