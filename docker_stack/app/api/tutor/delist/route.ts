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
    
    // Get tutor profile
    const tutor = await prisma.tutor.findUnique({
      where: { userId }
    });
    
    if (!tutor) {
      return NextResponse.json({ error: 'No tutor profile found' }, { status: 404 });
    }
    
    // Check for active sessions
    const activeSession = await prisma.sepSession.findFirst({
      where: {
        OR: [
          { idTutorMath: userId },
          { idTutorGrammar: userId },
          { idTutor: userId }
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
        error: 'You cannot delist while assigned to an active session' 
      }, { status: 403 });
    }
    
    // Delist the tutor
    await prisma.tutor.update({
      where: { id: tutor.id },
      data: {
        enlistedAs: null,
        status: 'standby',
        timeEnlisted: Math.floor(Date.now() / 1000)
      }
    });
    
    return NextResponse.json({ 
      success: true,
      message: 'Successfully removed from tutoring queue'
    });
    
  } catch (error) {
    console.error('Error delisting tutor:', error);
    return NextResponse.json({ error: 'Internal server error' }, { status: 500 });
  }
}