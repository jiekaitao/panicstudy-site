import { NextRequest, NextResponse } from 'next/server';
import { getServerSession } from 'next-auth';
import { authOptions } from '@/app/api/auth/[...nextauth]/route';
import prisma from '@/lib/prisma';
import crypto from 'crypto';

export async function GET(req: NextRequest) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session?.user?.id) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }
    
    const userId = parseInt(session.user.id);
    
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
    
    // Generate session key
    const sessionKey = crypto.randomBytes(5).toString('hex');
    
    // Store session key (in a real app, you'd store this in Redis or similar)
    // For now, we'll return it and validate it on submission
    
    return NextResponse.json({ 
      success: true,
      sessionKey
    });
    
  } catch (error) {
    console.error('Error verifying test access:', error);
    return NextResponse.json({ error: 'Internal server error' }, { status: 500 });
  }
}