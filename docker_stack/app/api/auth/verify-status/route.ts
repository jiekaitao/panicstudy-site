import { NextRequest, NextResponse } from 'next/server';
import { getServerSession } from 'next-auth';
import { authOptions } from '@/lib/auth';
import { prisma } from '@/lib/prisma';

export async function GET(request: NextRequest) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session || !session.user) {
      return NextResponse.json(
        { error: 'Not authenticated' },
        { status: 401 }
      );
    }
    
    // Get fresh user data from database
    const user = await prisma.user.findUnique({
      where: { id: parseInt(session.user.id) },
      select: {
        id: true,
        email: true,
        username: true,
        name: true,
        status: true,
        domain: true,
        clubId: true,
        adminType: true,
        unredeemed_hours: true,
        total_hours: true,
        failed_logins: true,
        birthday: true,
        purge_date: true,
        verhash: true,
        tutorProfile: {
          select: {
            status: true,
            training: true,
            trainingStep: true,
          }
        },
        tuteeProfile: {
          select: {
            status: true,
          }
        },
        club: {
          select: {
            clubSchool: true,
            status: true,
            sepEnabled: true,
          }
        }
      }
    });
    
    if (!user) {
      return NextResponse.json(
        { error: 'User not found' },
        { status: 404 }
      );
    }
    
    // Check various account statuses
    const accountStatus = {
      isVerified: user.status !== 'unverified',
      isLocked: user.failed_logins >= 5,
      needsParentalConsent: false,
      tutorStatus: user.tutorProfile?.status || null,
      tutorTrainingComplete: user.tutorProfile?.training === 'complete',
      tuteeStatus: user.tuteeProfile?.status || null,
      clubStatus: user.club?.status || null,
      clubSepEnabled: user.club?.sepEnabled || false,
    };
    
    // Check age and parental consent
    const ageInSeconds = Date.now() / 1000 - user.birthday;
    const thirteenYearsInSeconds = 409968000;
    if (ageInSeconds < thirteenYearsInSeconds && user.purge_date !== null) {
      accountStatus.needsParentalConsent = true;
    }
    
    return NextResponse.json({
      user: {
        id: user.id,
        email: user.email,
        username: user.username,
        name: user.name,
        status: user.status,
        domain: user.domain,
        clubId: user.clubId,
        adminType: user.adminType,
        unredeemed_hours: user.unredeemed_hours,
        total_hours: user.total_hours,
      },
      accountStatus,
      clubInfo: user.club ? {
        name: user.club.clubSchool,
        status: user.club.status,
        sepEnabled: user.club.sepEnabled,
      } : null,
    });
  } catch (error) {
    console.error('Status check error:', error);
    return NextResponse.json(
      { error: 'Internal server error' },
      { status: 500 }
    );
  }
}