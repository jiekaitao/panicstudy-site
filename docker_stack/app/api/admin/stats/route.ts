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

    // Get total users in club
    const totalUsers = await prisma.users.count({
      where: {
        club_id: clubId,
        verification_status: 1
      }
    });

    // Get total tutors
    const totalTutors = await prisma.tutors.count({
      where: {
        users: {
          club_id: clubId
        },
        status: 'enlisted'
      }
    });

    // Get total students
    const totalStudents = await prisma.tutees.count({
      where: {
        users: {
          club_id: clubId
        }
      }
    });

    // Get active sessions
    const activeSessions = await prisma.sep_sessions.count({
      where: {
        club_id: clubId,
        status: 'active'
      }
    });

    // Get total hours
    const totalHoursResult = await prisma.sep_sessions.aggregate({
      where: {
        club_id: clubId,
        status: 'completed'
      },
      _sum: {
        hours_awarded: true
      }
    });

    const totalHours = (totalHoursResult._sum.hours_awarded || 0) / 60;

    // Get today's sessions
    const todayStart = new Date();
    todayStart.setHours(0, 0, 0, 0);
    const todayEnd = new Date();
    todayEnd.setHours(23, 59, 59, 999);

    const todaysSessions = await prisma.sep_sessions.count({
      where: {
        club_id: clubId,
        time_stamp: {
          gte: todayStart,
          lte: todayEnd
        }
      }
    });

    return NextResponse.json({
      totalUsers,
      totalTutors,
      totalStudents,
      activeSessions,
      totalHours,
      todaysSessions
    });
  } catch (error) {
    console.error('Error fetching admin stats:', error);
    return NextResponse.json({ error: 'Internal server error' }, { status: 500 });
  }
}