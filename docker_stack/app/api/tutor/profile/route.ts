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
        club: true,
        tutorProfile: true,
      }
    });
    
    if (!user || !user.club) {
      return NextResponse.json({ error: 'User or club not found' }, { status: 404 });
    }
    
    // Check for blocked status (reserved for session)
    const activeSession = await prisma.sepSession.findFirst({
      where: {
        OR: [
          { idTutorMath: userId },
          { idTutorGrammar: userId },
          { idTutor: userId },
          { idTutee: userId }
        ],
        AND: {
          timeStamp: {
            gte: Math.floor(Date.now() / 1000) - 86400 // Within last 24 hours
          }
        }
      }
    });
    
    // Parse subjects list from club
    let subjects = [];
    if (user.club.subjectsList) {
      try {
        subjects = JSON.parse(user.club.subjectsList);
      } catch (e) {
        subjects = [];
      }
    }
    
    // Get or create tutor profile
    let tutorProfile = user.tutorProfile;
    if (!tutorProfile) {
      tutorProfile = await prisma.tutor.create({
        data: {
          userId: userId,
          status: 'inactive',
          training: 'incomplete',
          trainingStep: 0,
        }
      });
    }
    
    // Parse tutor profile subjects
    let tutorSubjectProfile = [];
    if (tutorProfile.tutorProfile) {
      try {
        tutorSubjectProfile = JSON.parse(tutorProfile.tutorProfile);
      } catch (e) {
        tutorSubjectProfile = [];
      }
    }
    
    // TODO: Calculate SEP multiplier and session length from club settings
    // For now, using default values
    const sepMultiplier = 1.5;
    const sessionLength = 60;
    
    return NextResponse.json({
      tutorData: {
        id: tutorProfile.id,
        status: tutorProfile.status,
        enlistedAs: tutorProfile.enlistedAs,
        satMathScore: tutorProfile.satMathScore,
        satRandgScore: tutorProfile.satRandgScore,
        timeEnlisted: tutorProfile.timeEnlisted,
        phoneNum: tutorProfile.phoneNum,
        trainingStatus: tutorProfile.training,
        trainingStep: tutorProfile.trainingStep,
        tutorProfile: tutorSubjectProfile,
      },
      clubSettings: {
        sepSatEnabled: user.club.sepEnabled,
        sepSubjectEnabled: user.club.sepEnabled, // TODO: Add separate field for subject tutoring
        satMathMinimum: 700, // TODO: Get from club settings
        satRandgMinimum: 700, // TODO: Get from club settings
        sessionLength: sessionLength,
        sepMultiplier: sepMultiplier,
        subjects: subjects.map((s: any) => ({
          name: s.S || s.name,
          description: s.D || s.description,
          active: s.A === 1 || s.active
        }))
      },
      blockedStatus: activeSession !== null
    });
    
  } catch (error) {
    console.error('Error fetching tutor profile:', error);
    return NextResponse.json({ error: 'Internal server error' }, { status: 500 });
  }
}