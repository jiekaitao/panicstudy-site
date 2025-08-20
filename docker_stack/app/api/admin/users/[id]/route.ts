import { NextRequest, NextResponse } from 'next/server';
import { getServerSession } from 'next-auth';
import { authOptions } from '../../../auth/[...nextauth]/route';
import prisma from '@/lib/prisma';

export async function GET(
  request: NextRequest,
  { params }: { params: { id: string } }
) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session?.user || session.user.status !== 'admin') {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    const userId = parseInt(params.id);

    // Get user details
    const user = await prisma.users.findFirst({
      where: {
        id: userId,
        club_id: session.user.clubId
      }
    });

    if (!user) {
      return NextResponse.json({ error: 'User not found' }, { status: 404 });
    }

    // Get user's sessions
    const sessions = await prisma.sep_sessions.findMany({
      where: {
        OR: [
          { id_tutor: userId },
          { id_tutor_math: userId },
          { id_tutor_grammar: userId },
          { id_tutee: userId },
          {
            session_tutees: {
              some: {
                tutee_id: userId
              }
            }
          }
        ],
        OR: [
          { status: 'active' },
          { status: 'completed' }
        ]
      },
      include: {
        subject: true
      },
      orderBy: {
        time_stamp: 'desc'
      }
    });

    // Calculate hours
    const totalHoursResult = await prisma.sep_sessions.aggregate({
      where: {
        OR: [
          { id_tutor: userId },
          { id_tutor_math: userId },
          { id_tutor_grammar: userId }
        ],
        status: 'completed'
      },
      _sum: {
        hours_awarded: true
      }
    });

    const totalHours = totalHoursResult._sum.hours_awarded || 0;

    // Calculate unredeemed hours
    const unredeemedHoursResult = await prisma.sep_sessions.aggregate({
      where: {
        OR: [
          { id_tutor: userId },
          { id_tutor_math: userId },
          { id_tutor_grammar: userId }
        ],
        status: 'completed',
        redeemed: 0
      },
      _sum: {
        hours_awarded: true
      }
    });

    const unredeemedHours = unredeemedHoursResult._sum.hours_awarded || 0;

    // Count sessions by type
    const satSessions = sessions.filter(s => s.session_type === 'SAT' || s.session_type === 'ACT');
    const subjectSessions = sessions.filter(s => s.session_type === 'SUBJECT');

    // Format sessions for frontend
    const formattedSessions = sessions.map(session => {
      let role = 'Tutee';
      if (session.id_tutor === userId) role = 'Tutor';
      else if (session.id_tutor_math === userId) role = 'Math Tutor';
      else if (session.id_tutor_grammar === userId) role = 'Grammar Tutor';

      return {
        sessionId: session.session_id,
        sessionType: session.session_type,
        subject: session.subject?.subject_name,
        agreedTime: session.agreed_time,
        status: session.status,
        hoursAwarded: session.hours_awarded,
        role
      };
    });

    // Check if user has tutor training
    const tutorRecord = await prisma.tutors.findFirst({
      where: { user_id: userId }
    });

    return NextResponse.json({
      user: {
        id: user.id,
        name: user.name,
        email: user.email,
        username: user.username,
        status: user.status,
        totalHours,
        unredeemedHours,
        totalSATSessions: satSessions.length,
        totalSubjectSessions: subjectSessions.length,
        hasTraining: tutorRecord?.training_status === 2
      },
      sessions: formattedSessions
    });
  } catch (error) {
    console.error('Error fetching user data:', error);
    return NextResponse.json({ error: 'Internal server error' }, { status: 500 });
  }
}

export async function PATCH(
  request: NextRequest,
  { params }: { params: { id: string } }
) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session?.user || session.user.status !== 'admin') {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    const userId = parseInt(params.id);
    const { action } = await request.json();

    if (action === 'redeem_hours') {
      // Mark all unredeemed hours as redeemed
      await prisma.sep_sessions.updateMany({
        where: {
          OR: [
            { id_tutor: userId },
            { id_tutor_math: userId },
            { id_tutor_grammar: userId }
          ],
          status: 'completed',
          redeemed: 0
        },
        data: {
          redeemed: 1,
          redeem_time: Math.floor(Date.now() / 1000)
        }
      });

      return NextResponse.json({ success: true });
    }

    return NextResponse.json({ error: 'Invalid action' }, { status: 400 });
  } catch (error) {
    console.error('Error updating user:', error);
    return NextResponse.json({ error: 'Internal server error' }, { status: 500 });
  }
}