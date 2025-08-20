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

    const user = await prisma.user.findUnique({
      where: { id: session.user.id },
      select: { status: true, club_id: true }
    });

    if (user?.status !== 'admin' || !user.club_id) {
      return NextResponse.json({ error: 'Forbidden' }, { status: 403 });
    }

    // Get whitelist settings
    const whitelistSettings = await prisma.clubWhitelistSettings.findUnique({
      where: { clubId: user.club_id }
    });

    // Get whitelisted users
    const whitelistedUsers = await prisma.clubWhitelist.findMany({
      where: { clubId: user.club_id },
      include: {
        user: {
          select: {
            id: true,
            name: true,
            email: true
          }
        }
      }
    });

    return NextResponse.json({
      settings: whitelistSettings || {
        whitelistSat: false,
        whitelistAct: false,
        whitelistSubject: false,
        whitelistClasshelp: false
      },
      users: whitelistedUsers.map((w: any) => w.user)
    });
  } catch (error) {
    console.error('Error fetching whitelist:', error);
    return NextResponse.json(
      { error: 'Failed to fetch whitelist' },
      { status: 500 }
    );
  }
}

export async function POST(request: NextRequest) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session?.user) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    const user = await prisma.user.findUnique({
      where: { id: session.user.id },
      select: { status: true, club_id: true }
    });

    if (user?.status !== 'admin' || !user.club_id) {
      return NextResponse.json({ error: 'Forbidden' }, { status: 403 });
    }

    const body = await request.json();
    const { whitelist_sat, whitelist_act, whitelist_subject, whitelist_classhelp } = body;

    const settings = await prisma.clubWhitelistSettings.upsert({
      where: { clubId: user.club_id },
      update: {
        whitelistSat: whitelist_sat,
        whitelistAct: whitelist_act,
        whitelistSubject: whitelist_subject,
        whitelistClasshelp: whitelist_classhelp
      },
      create: {
        clubId: user.club_id,
        whitelistSat: whitelist_sat,
        whitelistAct: whitelist_act,
        whitelistSubject: whitelist_subject,
        whitelistClasshelp: whitelist_classhelp
      }
    });

    return NextResponse.json({
      success: true,
      message: 'Whitelist settings updated',
      settings
    });
  } catch (error) {
    console.error('Error updating whitelist settings:', error);
    return NextResponse.json(
      { error: 'Failed to update whitelist settings' },
      { status: 500 }
    );
  }
}

export async function PUT(request: NextRequest) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session?.user) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    const user = await prisma.user.findUnique({
      where: { id: session.user.id },
      select: { status: true, club_id: true }
    });

    if (user?.status !== 'admin' || !user.club_id) {
      return NextResponse.json({ error: 'Forbidden' }, { status: 403 });
    }

    const body = await request.json();
    const { action, email } = body;

    if (action === 'add') {
      // Find user by email
      const targetUser = await prisma.user.findFirst({
        where: {
          email,
          club_id: user.club_id
        }
      });

      if (!targetUser) {
        return NextResponse.json(
          { error: 'User not found in club' },
          { status: 404 }
        );
      }

      // Add to whitelist
      await prisma.clubWhitelist.create({
        data: {
          clubId: user.club_id,
          userId: targetUser.id
        }
      });

      return NextResponse.json({
        success: true,
        message: 'User added to whitelist',
        user: {
          id: targetUser.id,
          name: targetUser.name,
          email: targetUser.email
        }
      });
    } else if (action === 'remove') {
      const { userId } = body;

      await prisma.clubWhitelist.deleteMany({
        where: {
          clubId: user.club_id,
          userId: userId
        }
      });

      return NextResponse.json({
        success: true,
        message: 'User removed from whitelist'
      });
    }

    return NextResponse.json(
      { error: 'Invalid action' },
      { status: 400 }
    );
  } catch (error) {
    console.error('Error managing whitelist:', error);
    return NextResponse.json(
      { error: 'Failed to manage whitelist' },
      { status: 500 }
    );
  }
}