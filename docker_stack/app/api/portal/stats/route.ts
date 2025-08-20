import { NextRequest, NextResponse } from 'next/server';
import { getServerSession } from 'next-auth';
import { authOptions } from '@/lib/auth';
import { prisma } from '@/lib/prisma';

export async function GET(request: NextRequest) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session?.user?.id) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    const userId = parseInt(session.user.id);
    const userType = session.user.userType || session.user.status;

    let stats = {};

    switch (userType) {
      case 'admin':
        // Get admin stats
        const [totalUsers, activeSessions, totalHours] = await Promise.all([
          prisma.user.count({ where: { clubId: session.user.clubId } }),
          prisma.sepSessions.count({ where: { status: { in: ['active', 'scheduled'] } } }),
          prisma.user.aggregate({
            where: { clubId: session.user.clubId },
            _sum: { total_hours: true }
          })
        ]);

        stats = {
          totalUsers,
          activeSessions,
          totalHours: totalHours._sum.total_hours || 0,
          clubId: session.user.clubId
        };
        break;

      case 'tutor':
        // Get tutor stats
        const tutorSessions = await prisma.sepSessions.findMany({
          where: { tutor_id: userId },
          select: {
            status: true,
            hours_duration: true,
            agreed_time: true
          }
        });

        const completedSessions = tutorSessions.filter(s => s.status === 'completed');
        const upcomingSessions = tutorSessions.filter(s => 
          s.status === 'scheduled' && s.agreed_time && s.agreed_time > Math.floor(Date.now() / 1000)
        );

        // Get tutor rating
        const tutorProfile = await prisma.tutorsList.findFirst({
          where: { user_id: userId }
        });

        stats = {
          totalHours: completedSessions.reduce((sum, s) => sum + (s.hours_duration || 0), 0),
          totalSessions: completedSessions.length,
          upcomingSessions: upcomingSessions.length,
          rating: tutorProfile?.rating || 0
        };
        break;

      case 'parent':
        // Get parent stats
        const children = await prisma.user.findMany({
          where: { parentId: userId },
          select: {
            id: true,
            name: true,
            total_hours: true
          }
        });

        const childrenIds = children.map(c => c.id);
        const childrenSessions = await prisma.sepSessions.findMany({
          where: {
            OR: childrenIds.map(id => ({ tutee_id: id }))
          },
          select: {
            tutee_id: true,
            status: true,
            agreed_time: true,
            hours_duration: true,
            hourly_rate: true
          }
        });

        const upcomingChildSessions = childrenSessions.filter(s => 
          s.status === 'scheduled' && s.agreed_time && s.agreed_time > Math.floor(Date.now() / 1000)
        );

        const monthlySpending = childrenSessions
          .filter(s => s.status === 'completed')
          .reduce((sum, s) => sum + ((s.hours_duration || 0) * (s.hourly_rate || 0)), 0) / 12;

        stats = {
          totalChildren: children.length,
          totalHours: children.reduce((sum, c) => sum + (c.total_hours || 0), 0),
          upcomingSessions: upcomingChildSessions.length,
          monthlySpending: Math.round(monthlySpending)
        };
        break;

      case 'student':
      default:
        // Get student stats
        const studentSessions = await prisma.sepSessions.findMany({
          where: { tutee_id: userId },
          select: {
            status: true,
            hours_duration: true,
            agreed_time: true
          }
        });

        const completedStudentSessions = studentSessions.filter(s => s.status === 'completed');
        
        // Calculate study streak (simplified - would need more complex logic in production)
        const lastSessionDate = completedStudentSessions
          .sort((a, b) => (b.agreed_time || 0) - (a.agreed_time || 0))[0]?.agreed_time;
        
        const daysSinceLastSession = lastSessionDate 
          ? Math.floor((Date.now() / 1000 - lastSessionDate) / 86400)
          : 999;
        
        const streak = daysSinceLastSession <= 1 ? 7 : 0; // Simplified streak logic

        stats = {
          totalHours: session.user.total_hours || 0,
          totalSessions: completedStudentSessions.length,
          averageGrade: 85, // Placeholder - would need grade tracking
          streak
        };
        break;
    }

    return NextResponse.json(stats);
  } catch (error) {
    console.error('Error fetching portal stats:', error);
    return NextResponse.json({ error: 'Internal server error' }, { status: 500 });
  }
}