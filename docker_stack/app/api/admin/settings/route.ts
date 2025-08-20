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

    const user = await prisma.users.findUnique({
      where: { id: session.user.id },
      select: { status: true, club_id: true }
    });

    if (user?.status !== 'admin' || !user.club_id) {
      return NextResponse.json({ error: 'Forbidden' }, { status: 403 });
    }

    const club = await prisma.club.findUnique({
      where: { id: user.club_id },
      select: {
        id: true,
        clubSchool: true,
        domain: true,
        clubspaceEnabled: true,
        classhelpEnabled: true,
        whitelistEnabled: true,
        sepSatEnabled: true,
        sepSubjectEnabled: true,
        timeMultiplier: true,
        satMathMinimum: true,
        satRandgMinimum: true,
        sessionLengthSat: true,
        sessionLengthSubject: true,
        logoUrl: true,
        status: true
      }
    });

    if (!club) {
      return NextResponse.json({ error: 'Club not found' }, { status: 404 });
    }

    return NextResponse.json(club);
  } catch (error) {
    console.error('Error fetching club settings:', error);
    return NextResponse.json(
      { error: 'Failed to fetch settings' },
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

    const user = await prisma.users.findUnique({
      where: { id: session.user.id },
      select: { status: true, club_id: true }
    });

    if (user?.status !== 'admin' || !user.club_id) {
      return NextResponse.json({ error: 'Forbidden' }, { status: 403 });
    }

    const body = await request.json();
    const {
      clubspace_enabled,
      classhelp_enabled,
      whitelist_enabled,
      sep_sat_enabled,
      sep_subject_enabled,
      time_multiplier,
      sat_math_minimum,
      sat_randg_minimum,
      session_length_sat,
      session_length_subject
    } = body;

    // Validate inputs
    if (time_multiplier && (time_multiplier < 1 || time_multiplier > 2)) {
      return NextResponse.json(
        { error: 'Time multiplier must be between 1 and 2' },
        { status: 400 }
      );
    }

    if (sat_math_minimum && (sat_math_minimum < 400 || sat_math_minimum > 800 || sat_math_minimum % 10 !== 0)) {
      return NextResponse.json(
        { error: 'SAT math minimum must be between 400-800 and a multiple of 10' },
        { status: 400 }
      );
    }

    if (sat_randg_minimum && (sat_randg_minimum < 400 || sat_randg_minimum > 800 || sat_randg_minimum % 10 !== 0)) {
      return NextResponse.json(
        { error: 'SAT R&W minimum must be between 400-800 and a multiple of 10' },
        { status: 400 }
      );
    }

    const updatedClub = await prisma.club.update({
      where: { id: user.club_id },
      data: {
        clubspaceEnabled: clubspace_enabled ?? undefined,
        classhelpEnabled: classhelp_enabled ?? undefined,
        whitelistEnabled: whitelist_enabled ?? undefined,
        sepSatEnabled: sep_sat_enabled ?? undefined,
        sepSubjectEnabled: sep_subject_enabled ?? undefined,
        timeMultiplier: time_multiplier ?? undefined,
        satMathMinimum: sat_math_minimum ?? undefined,
        satRandgMinimum: sat_randg_minimum ?? undefined,
        sessionLengthSat: session_length_sat ?? undefined,
        sessionLengthSubject: session_length_subject ?? undefined
      }
    });

    return NextResponse.json({
      success: true,
      message: 'Settings updated successfully',
      club: updatedClub
    });
  } catch (error) {
    console.error('Error updating club settings:', error);
    return NextResponse.json(
      { error: 'Failed to update settings' },
      { status: 500 }
    );
  }
}