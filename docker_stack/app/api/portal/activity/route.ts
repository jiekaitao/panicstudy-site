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

    let activity = {};

    switch (userType) {
      case 'parent':
        // Get children activity
        const children = await prisma.user.findMany({
          where: { parentId: userId },
          select: {
            id: true,
            name: true,
            total_hours: true
          }
        });

        const childrenActivity = await Promise.all(children.map(async (child) => {
          const sessions = await prisma.sepSessions.findMany({
            where: { tutee_id: child.id },
            orderBy: { agreed_time: 'desc' },
            take: 10,
            select: {
              agreed_time: true,
              status: true,
              session_type: true
            }
          });

          const lastSession = sessions.find(s => s.status === 'completed');
          const nextSession = sessions.find(s => 
            s.status === 'scheduled' && s.agreed_time && s.agreed_time > Math.floor(Date.now() / 1000)
          );

          return {
            childId: child.id,
            childName: child.name,
            lastSession: lastSession?.agreed_time 
              ? new Date(lastSession.agreed_time * 1000).toLocaleDateString()
              : undefined,
            nextSession: nextSession?.agreed_time
              ? new Date(nextSession.agreed_time * 1000).toLocaleDateString()
              : undefined,
            totalHours: child.total_hours || 0
          };
        }));

        activity = { children: childrenActivity };
        break;

      case 'tutor':
      case 'student':
        // Get recent sessions
        const recentSessions = await prisma.sepSessions.findMany({
          where: userType === 'tutor' 
            ? { tutor_id: userId }
            : { tutee_id: userId },
          orderBy: { agreed_time: 'desc' },
          take: 5,
          include: {
            tutor: { select: { name: true } },
            tutee: { select: { name: true } }
          }
        });

        activity = {
          recentSessions: recentSessions.map(s => ({
            id: s.session_id,
            type: s.session_type,
            status: s.status,
            date: s.agreed_time ? new Date(s.agreed_time * 1000).toLocaleDateString() : null,
            tutorName: s.tutor?.name || 'Unknown',
            studentName: s.tutee?.name || 'Unknown',
            duration: s.hours_duration
          }))
        };
        break;

      case 'admin':
        // Get recent club activity
        const recentClubSessions = await prisma.sepSessions.findMany({
          where: {
            OR: [
              { tutor: { clubId: session.user.clubId } },
              { tutee: { clubId: session.user.clubId } }
            ]
          },
          orderBy: { created_at: 'desc' },
          take: 10,
          include: {
            tutor: { select: { name: true } },
            tutee: { select: { name: true } }
          }
        });

        const recentUsers = await prisma.user.findMany({
          where: { clubId: session.user.clubId },
          orderBy: { created_at: 'desc' },
          take: 5,
          select: {
            id: true,
            name: true,
            email: true,
            created_at: true,
            status: true
          }
        });

        activity = {
          recentSessions: recentClubSessions.map(s => ({
            id: s.session_id,
            type: s.session_type,
            status: s.status,
            tutorName: s.tutor?.name || 'Unknown',
            studentName: s.tutee?.name || 'Unknown',
            createdAt: new Date(s.created_at * 1000).toLocaleDateString()
          })),
          recentUsers: recentUsers.map(u => ({
            id: u.id,
            name: u.name,
            email: u.email,
            status: u.status,
            joinedAt: new Date(u.created_at * 1000).toLocaleDateString()
          }))
        };
        break;
    }

    return NextResponse.json(activity);
  } catch (error) {
    console.error('Error fetching portal activity:', error);
    return NextResponse.json({ error: 'Internal server error' }, { status: 500 });
  }
}