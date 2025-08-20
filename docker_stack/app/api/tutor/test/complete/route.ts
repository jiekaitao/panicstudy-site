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
    const { sessionKey, avgTime, correct } = body;
    
    // Validate session key (in a real app, you'd check against stored key)
    if (!sessionKey || sessionKey.length !== 10) {
      return NextResponse.json({ error: 'Invalid session' }, { status: 400 });
    }
    
    // Get tutor profile
    const tutorProfile = await prisma.tutor.findUnique({
      where: { userId }
    });
    
    if (!tutorProfile) {
      return NextResponse.json({ error: 'No tutor profile' }, { status: 403 });
    }
    
    // Check if user should be taking the test
    if (tutorProfile.training !== 'incomplete' || tutorProfile.trainingStep !== 7) {
      return NextResponse.json({ error: 'Invalid training state' }, { status: 403 });
    }
    
    // Check if they passed (7 out of 9 correct)
    const passed = correct >= 7;
    
    if (passed) {
      // Update training status to complete
      await prisma.tutor.update({
        where: { id: tutorProfile.id },
        data: {
          trainingStep: 8,
          training: 'complete'
        }
      });
      
      // TODO: Send email notification to admins if avgTime > 60
      if (avgTime > 60) {
        console.log('User took longer than average on test:', userId, avgTime);
      }
      
      return NextResponse.json({ 
        success: true,
        passed: true,
        message: 'Congratulations! You passed the tutor test.'
      });
    } else {
      // Failed - reset to step 5
      await prisma.tutor.update({
        where: { id: tutorProfile.id },
        data: {
          trainingStep: 5
        }
      });
      
      return NextResponse.json({ 
        success: true,
        passed: false,
        message: `Sorry, you needed 7 correct answers to pass but only got ${correct}. Please review the training material and try again.`
      });
    }
    
  } catch (error) {
    console.error('Error completing test:', error);
    return NextResponse.json({ error: 'Internal server error' }, { status: 500 });
  }
}