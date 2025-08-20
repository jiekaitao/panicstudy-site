import { NextRequest, NextResponse } from 'next/server';
import { getServerSession } from 'next-auth';
import { authOptions } from '@/app/api/auth/[...nextauth]/route';
import prisma from '@/lib/prisma';

export async function POST(req: NextRequest) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session?.user?.id) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }
    
    const userId = parseInt(session.user.id);
    const body = await req.json();
    const { type, enlisted_as, sat_math_score, sat_randg_score, tutorProfile } = body;
    
    // Get user and club info
    const user = await prisma.user.findUnique({
      where: { id: userId },
      include: {
        club: true,
        tutorProfile: true
      }
    });
    
    if (!user || !user.club) {
      return NextResponse.json({ error: 'User or club not found' }, { status: 404 });
    }
    
    // Check if SEP is enabled
    if (!user.club.sepEnabled) {
      return NextResponse.json({ error: 'SEP is not enabled for your club' }, { status: 403 });
    }
    
    // Check for active sessions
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
    
    if (activeSession) {
      return NextResponse.json({ 
        error: 'You cannot modify your settings while reserved for a session' 
      }, { status: 403 });
    }
    
    // Get or create tutor profile
    let tutor = user.tutorProfile;
    if (!tutor) {
      tutor = await prisma.tutor.create({
        data: {
          userId,
          status: 'inactive',
          training: 'incomplete',
          trainingStep: 0,
        }
      });
    }
    
    // Check training status
    if (tutor.training !== 'complete') {
      return NextResponse.json({ 
        error: 'You must complete tutor training first' 
      }, { status: 403 });
    }
    
    const updateData: any = {};
    
    if (type === 'SAT') {
      // Handle SAT tutor enlistment
      if (sat_math_score) {
        const mathScore = parseInt(sat_math_score);
        if (mathScore < 400 || mathScore > 800) {
          return NextResponse.json({ error: 'SAT Math score must be between 400 and 800' }, { status: 400 });
        }
        if (mathScore % 10 !== 0) {
          return NextResponse.json({ error: 'SAT Math score must be a multiple of 10' }, { status: 400 });
        }
        updateData.satMathScore = mathScore;
      }
      
      if (sat_randg_score) {
        const randgScore = parseInt(sat_randg_score);
        if (randgScore < 400 || randgScore > 800) {
          return NextResponse.json({ error: 'SAT Reading score must be between 400 and 800' }, { status: 400 });
        }
        if (randgScore % 10 !== 0) {
          return NextResponse.json({ error: 'SAT Reading score must be a multiple of 10' }, { status: 400 });
        }
        updateData.satRandgScore = randgScore;
      }
      
      // Check minimums (TODO: Get from club settings)
      const satMathMinimum = 700;
      const satRandgMinimum = 700;
      
      if (enlisted_as === 'SAT.MATH' && (!updateData.satMathScore || updateData.satMathScore < satMathMinimum)) {
        return NextResponse.json({ 
          error: `You do not meet your school's SAT Math minimum of ${satMathMinimum}` 
        }, { status: 400 });
      }
      
      if (enlisted_as === 'SAT.GRAMMAR' && (!updateData.satRandgScore || updateData.satRandgScore < satRandgMinimum)) {
        return NextResponse.json({ 
          error: `You do not meet your school's SAT Reading & Writing minimum of ${satRandgMinimum}` 
        }, { status: 400 });
      }
      
      // Update enlistment status
      if (enlisted_as === 'NULL') {
        updateData.enlistedAs = null;
        updateData.status = 'standby';
        updateData.timeEnlisted = Math.floor(Date.now() / 1000);
      } else if (enlisted_as === 'SAT.MATH' || enlisted_as === 'SAT.GRAMMAR') {
        updateData.enlistedAs = enlisted_as;
        updateData.status = 'enlisted';
        updateData.timeEnlisted = Math.floor(Date.now() / 1000);
      }
      
    } else if (type === 'SUBJECT') {
      // Handle subject tutor enlistment
      if (tutorProfile && Array.isArray(tutorProfile)) {
        updateData.tutorProfile = JSON.stringify(tutorProfile);
        
        // Check if at least one subject is selected
        const hasSubject = tutorProfile.some(level => level > 0);
        
        if (enlisted_as === 'SUBJECT' && !hasSubject) {
          return NextResponse.json({ 
            error: 'You must select at least one subject to tutor' 
          }, { status: 400 });
        }
        
        // Update enlistment status
        if (enlisted_as === 'NULL' || !hasSubject) {
          updateData.enlistedAs = null;
          updateData.status = 'standby';
          updateData.timeEnlisted = Math.floor(Date.now() / 1000);
        } else if (enlisted_as === 'SUBJECT') {
          updateData.enlistedAs = 'SUBJECT';
          updateData.status = 'enlisted';
          updateData.timeEnlisted = Math.floor(Date.now() / 1000);
        }
      }
    }
    
    // Update tutor profile
    await prisma.tutor.update({
      where: { id: tutor.id },
      data: updateData
    });
    
    return NextResponse.json({ success: true });
    
  } catch (error) {
    console.error('Error updating tutor enlistment:', error);
    return NextResponse.json({ error: 'Internal server error' }, { status: 500 });
  }
}