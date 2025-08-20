import { NextRequest, NextResponse } from 'next/server';
import { getServerSession } from 'next-auth/next';
import { authOptions } from '@/app/api/auth/[...nextauth]/route';
import prisma from '@/lib/prisma';

export async function POST(req: NextRequest) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session || !session.user) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    const body = await req.json();
    const { type, status, isPSAT, mathScore, randgScore } = body;

    // Validate input
    if (type === 'SAT' && status === 'SAT.waiting') {
      if (!mathScore || !randgScore) {
        return NextResponse.json({ error: 'SAT scores are required' }, { status: 400 });
      }

      // Validate score ranges
      const maxScore = isPSAT ? 760 : 800;
      if (mathScore < 0 || mathScore > maxScore || randgScore < 0 || randgScore > maxScore) {
        return NextResponse.json({ error: 'Invalid score range' }, { status: 400 });
      }

      // Check if scores are multiples of 10
      if (mathScore % 10 !== 0 || randgScore % 10 !== 0) {
        return NextResponse.json({ error: 'Scores must be multiples of 10' }, { status: 400 });
      }
    }

    // Check for conflicts
    const existingTutorProfile = await prisma.tutor.findUnique({
      where: { userId: session.user.id }
    });

    if (existingTutorProfile && existingTutorProfile.enlistedAs) {
      return NextResponse.json({ 
        error: 'You cannot enroll as a tutee while enlisted as a tutor' 
      }, { status: 400 });
    }

    // Check for active sessions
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
      return NextResponse.json({ 
        error: 'You cannot modify settings while in an active session' 
      }, { status: 400 });
    }

    // Get or create tutee profile
    let tuteeProfile = await prisma.tutee.findUnique({
      where: { userId: session.user.id }
    });

    const updateData: any = {
      status: status,
      satMathScore: type === 'SAT' ? mathScore : undefined,
      satRandgScore: type === 'SAT' ? randgScore : undefined,
      psat: isPSAT || false,
      timeEnlisted: status.includes('waiting') ? Math.floor(Date.now() / 1000) : 
                    (tuteeProfile?.timeEnlisted || Math.floor(Date.now() / 1000))
    };

    if (tuteeProfile) {
      // Update existing profile
      await prisma.tutee.update({
        where: { id: tuteeProfile.id },
        data: updateData
      });
    } else {
      // Create new profile
      await prisma.tutee.create({
        data: {
          userId: session.user.id,
          ...updateData
        }
      });
    }

    return NextResponse.json({ success: true });

  } catch (error) {
    console.error('Error enrolling tutee:', error);
    return NextResponse.json({ 
      error: 'Failed to update enrollment status' 
    }, { status: 500 });
  }
}