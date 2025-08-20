import { NextRequest, NextResponse } from 'next/server';
import { getServerSession } from 'next-auth/next';
import { authOptions } from '@/app/api/auth/[...nextauth]/route';
import prisma from '@/lib/prisma';

interface SubjectItem {
  S: string; // Subject name
  A: number; // Active flag (1 = active, 0 = inactive)
}

export async function GET(req: NextRequest) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session || !session.user) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    const { searchParams } = new URL(req.url);
    const subjectId = searchParams.get('id');

    // Get user's club
    const user = await prisma.user.findUnique({
      where: { id: session.user.id },
      include: { club: true }
    });

    if (!user?.club) {
      return NextResponse.json({ error: 'No club found' }, { status: 404 });
    }

    // Parse subjects list from club
    let subjectsList: SubjectItem[] = [];
    if (user.club.subjectsList) {
      try {
        subjectsList = JSON.parse(user.club.subjectsList);
      } catch (e) {
        console.error('Error parsing subjects list:', e);
      }
    }

    // Get all enlisted subject tutors
    const enlistedTutors = await prisma.tutor.findMany({
      where: {
        user: { clubId: user.clubId },
        enlistedAs: 'SUBJECT',
        status: 'active'
      }
    });

    // Build availability index
    const availabilityIndex: boolean[] = new Array(subjectsList.length).fill(false);
    
    for (const tutor of enlistedTutors) {
      if (tutor.tutorProfile) {
        try {
          const profile = JSON.parse(tutor.tutorProfile);
          for (let i = 0; i < subjectsList.length; i++) {
            if (profile[i] >= 1 && subjectsList[i].A === 1) {
              availabilityIndex[i] = true;
            }
          }
        } catch (e) {
          console.error('Error parsing tutor profile:', e);
        }
      }
    }

    // If specific subject requested
    if (subjectId) {
      const idx = parseInt(subjectId);
      if (idx >= 0 && idx < subjectsList.length) {
        const subject = subjectsList[idx];
        return NextResponse.json({
          subject: {
            id: idx,
            name: subject.S,
            available: subject.A === 1,
            hasAvailableTutor: availabilityIndex[idx]
          }
        });
      } else {
        return NextResponse.json({ error: 'Invalid subject ID' }, { status: 400 });
      }
    }

    // Return all subjects with availability
    const subjects = subjectsList.map((subject, idx) => ({
      id: idx,
      name: subject.S,
      available: subject.A === 1,
      hasAvailableTutor: availabilityIndex[idx],
      category: getCategoryForSubject(subject.S)
    }));

    return NextResponse.json({ subjects });

  } catch (error) {
    console.error('Error fetching subject availability:', error);
    return NextResponse.json({ 
      error: 'Failed to fetch availability' 
    }, { status: 500 });
  }
}

// Helper function to categorize subjects
function getCategoryForSubject(subjectName: string): string {
  const name = subjectName.toLowerCase();
  
  if (name.includes('math') || name.includes('algebra') || name.includes('geometry') || 
      name.includes('calculus') || name.includes('statistics')) {
    return 'Mathematics';
  }
  if (name.includes('english') || name.includes('literature') || name.includes('writing') || 
      name.includes('language')) {
    return 'English & Language Arts';
  }
  if (name.includes('biology') || name.includes('chemistry') || name.includes('physics') || 
      name.includes('science')) {
    return 'Sciences';
  }
  if (name.includes('history') || name.includes('geography') || name.includes('social') || 
      name.includes('civics') || name.includes('economics')) {
    return 'Social Studies';
  }
  if (name.includes('spanish') || name.includes('french') || name.includes('german') || 
      name.includes('chinese') || name.includes('latin')) {
    return 'Foreign Languages';
  }
  if (name.includes('computer') || name.includes('programming') || name.includes('coding')) {
    return 'Computer Science';
  }
  if (name.includes('art') || name.includes('music') || name.includes('theater') || 
      name.includes('drama')) {
    return 'Arts';
  }
  
  return 'Other';
}