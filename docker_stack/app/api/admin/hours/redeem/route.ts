import { NextRequest, NextResponse } from 'next/server';
import { getServerSession } from 'next-auth';
import { authOptions } from '@/lib/auth';
import { prisma } from '@/lib/prisma';

export async function POST(request: NextRequest) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session?.user) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    // Check if user is admin
    const user = await prisma.user.findUnique({
      where: { id: session.user.id },
      select: { status: true, club_id: true }
    });

    if (user?.status !== 'admin') {
      return NextResponse.json({ error: 'Forbidden' }, { status: 403 });
    }

    const body = await request.json();
    const { userId, hours } = body;

    if (!userId || typeof hours !== 'number') {
      return NextResponse.json(
        { error: 'Invalid request data' },
        { status: 400 }
      );
    }

    // Mark hours as redeemed (subtract from total_hours)
    const updatedUser = await prisma.user.update({
      where: { id: userId },
      data: {
        total_hours: {
          decrement: hours * 60 // Convert hours to minutes
        }
      }
    });

    // Log the redemption
    await prisma.hoursRedemption.create({
      data: {
        userId: userId,
        adminId: session.user.id,
        hoursRedeemed: hours,
        redeemedAt: new Date()
      }
    });

    return NextResponse.json({
      success: true,
      message: `Successfully redeemed ${hours} hours`,
      remainingHours: updatedUser.total_hours / 60
    });
  } catch (error) {
    console.error('Error redeeming hours:', error);
    return NextResponse.json(
      { error: 'Failed to redeem hours' },
      { status: 500 }
    );
  }
}