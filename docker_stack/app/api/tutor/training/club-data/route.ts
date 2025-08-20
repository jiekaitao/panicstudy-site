import { NextRequest, NextResponse } from 'next/server';
import { getServerSession } from 'next-auth';
import { authOptions } from '@/app/api/auth/[...nextauth]/route';
import prisma from '@/lib/prisma';

export async function GET(req: NextRequest) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session?.user?.id) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }
    
    const userId = parseInt(session.user.id);
    
    // Get user with club info
    const user = await prisma.user.findUnique({
      where: { id: userId },
      include: {
        club: true
      }
    });
    
    if (!user || !user.club) {
      return NextResponse.json({ error: 'User or club not found' }, { status: 404 });
    }
    
    // Get club admins
    const admins = await prisma.user.findMany({
      where: {
        clubId: user.clubId,
        adminType: { not: null }
      },
      select: {
        name: true,
        email: true
      }
    });
    
    // TODO: Get these from club settings
    const sessionLength = 60;
    const sepMultiplier = 1.5;
    const timeDifference = Math.floor((sepMultiplier - 1) * sessionLength);
    const totalTime = Math.floor(sepMultiplier * sessionLength);
    
    return NextResponse.json({
      sessionLength,
      sepMultiplier,
      timeDifference,
      totalTime,
      satMathMinimum: 700, // TODO: Get from club settings
      satRandgMinimum: 700, // TODO: Get from club settings
      admins
    });
    
  } catch (error) {
    console.error('Error fetching club data:', error);
    return NextResponse.json({ error: 'Internal server error' }, { status: 500 });
  }
}