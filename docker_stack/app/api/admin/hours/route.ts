import { NextRequest, NextResponse } from 'next/server';
import { getServerSession } from 'next-auth';
import { authOptions } from '@/lib/auth';
import { prisma } from '@/lib/prisma';

export async function GET(request: NextRequest) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session?.user) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    // Check if user is admin
    const user = await prisma.users.findUnique({
      where: { id: session.user.id },
      select: { status: true, club_id: true }
    });

    if (user?.status !== 'admin') {
      return NextResponse.json({ error: 'Forbidden' }, { status: 403 });
    }

    const clubId = user.club_id;
    if (!clubId) {
      return NextResponse.json({ error: 'No club associated' }, { status: 400 });
    }

    // Get unredeemed hours for the club
    const unredeemedHours = await prisma.user.findMany({
      where: {
        clubId: clubId,
        total_hours: { gt: 0 }
      },
      select: {
        id: true,
        name: true,
        email: true,
        total_hours: true
      },
      orderBy: {
        total_hours: 'desc'
      }
    });

    // Get club totals
    const clubStats = await prisma.user.aggregate({
      where: { clubId: clubId },
      _sum: { total_hours: true }
    });

    const sessionCount = await prisma.sepSession.count({
      where: {
        clubId: clubId,
        status: 'completed'
      }
    });

    return NextResponse.json({
      users: unredeemedHours.map((user: any) => ({
        id: user.id,
        name: user.name,
        email: user.email,
        hours: user.total_hours / 60 // Convert minutes to hours
      })),
      totalHours: (clubStats._sum.total_hours || 0) / 60,
      totalSessions: sessionCount
    });
  } catch (error) {
    console.error('Error fetching hours:', error);
    return NextResponse.json(
      { error: 'Failed to fetch hours data' },
      { status: 500 }
    );
  }
}