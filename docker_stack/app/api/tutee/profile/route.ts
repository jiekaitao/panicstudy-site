import { NextRequest, NextResponse } from 'next/server';
import { getServerSession } from 'next-auth/next';
import { authOptions } from '@/app/api/auth/[...nextauth]/route';
import prisma from '@/lib/prisma';

export async function GET(req: NextRequest) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session || !session.user) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    // Get user with club info
    const user = await prisma.user.findUnique({
      where: { id: session.user.id },
      include: { 
        club: true,
        tuteeProfile: true,
        tutorProfile: true
      }
    });

    if (!user) {
      return NextResponse.json({ error: 'User not found' }, { status: 404 });
    }

    // Check for blocking conditions
    let blockSettings = false;
    let blockReason = '';

    // Check if user has active sessions
    const activeSession = await prisma.sepSession.findFirst({
      where: {
        OR: [
          { idTutee: session.user.id },
          { idTutor: session.user.id },
          { idTutorMath: session.user.id },
          { idTutorGrammar: session.user.id }
        ],
        status: { in: ['active', 'pending'] }
      }
    });

    if (activeSession) {
      blockSettings = true;
      if (activeSession.idTutee === session.user.id) {
        blockReason = 'You cannot modify your settings right now because you are reserved for a tutoring session as a tutee.';
      } else {
        blockReason = 'You cannot modify your settings right now because you are reserved for a tutoring session as a tutor.';
      }
    }

    // Check if enlisted as tutor
    if (user.tutorProfile?.enlistedAs) {
      blockSettings = true;
      switch (user.tutorProfile.enlistedAs) {
        case 'SAT':
          blockReason = 'You cannot modify your tutee settings right now because you are enlisted as an SAT tutor.';
          break;
        case 'ACT':
          blockReason = 'You cannot modify your tutee settings right now because you are enlisted as an ACT tutor.';
          break;
        case 'SUBJECT':
          blockReason = 'You cannot modify your tutee settings right now because you are enlisted as a subject tutor.';
          break;
      }
    }

    // Check if enlisted as other tutee type
    if (user.tuteeProfile?.status && user.tuteeProfile.status !== 'STANDBY' && user.tuteeProfile.status !== 'inactive') {
      const currentType = user.tuteeProfile.status.split('.')[0];
      if (currentType && currentType !== 'STANDBY') {
        blockSettings = true;
        blockReason = `You cannot modify your tutee settings right now because you are signed up to get ${currentType} tutoring.`;
      }
    }

    // Check if SEP is enabled
    const sepSatEnabled = user.club?.sepEnabled || false;
    const sepSubjectEnabled = user.club?.sepEnabled || false;

    return NextResponse.json({
      tuteeProfile: user.tuteeProfile,
      blockSettings,
      blockReason,
      sepSatEnabled,
      sepSubjectEnabled,
      clubId: user.clubId,
      clubName: user.club?.clubSchool
    });

  } catch (error) {
    console.error('Error fetching tutee profile:', error);
    return NextResponse.json({ 
      error: 'Failed to fetch profile' 
    }, { status: 500 });
  }
}