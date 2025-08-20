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
    const { action, step } = body;
    
    // Get or create tutor profile
    let tutorProfile = await prisma.tutor.findUnique({
      where: { userId }
    });
    
    if (!tutorProfile) {
      tutorProfile = await prisma.tutor.create({
        data: {
          userId,
          status: 'inactive',
          training: 'incomplete',
          trainingStep: 0,
        }
      });
    }
    
    if (action === 'begin') {
      // Begin training
      if (tutorProfile.trainingStep === 0) {
        await prisma.tutor.update({
          where: { id: tutorProfile.id },
          data: {
            trainingStep: 1,
            training: 'incomplete'
          }
        });
      }
      
      return NextResponse.json({ success: true });
    }
    
    if (action === 'updateStep') {
      // Update training step
      if (step && step > tutorProfile.trainingStep && step <= 8) {
        await prisma.tutor.update({
          where: { id: tutorProfile.id },
          data: {
            trainingStep: step,
            training: step === 8 ? 'complete' : 'incomplete'
          }
        });
      }
      
      return NextResponse.json({ success: true });
    }
    
    return NextResponse.json({ error: 'Invalid action' }, { status: 400 });
    
  } catch (error) {
    console.error('Error updating training:', error);
    return NextResponse.json({ error: 'Internal server error' }, { status: 500 });
  }
}