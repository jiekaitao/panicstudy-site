import { NextRequest, NextResponse } from 'next/server';
import { getServerSession } from 'next-auth/next';
import { authOptions } from '@/app/api/auth/[...nextauth]/route';
import prisma from '@/lib/prisma';
import { writeFile } from 'fs/promises';
import path from 'path';

export async function POST(req: NextRequest) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session || !session.user) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    const formData = await req.formData();
    const subjectId = parseInt(formData.get('subjectId') as string);
    const description = formData.get('description') as string;
    const file = formData.get('file') as File | null;

    // Validate input
    if (!description && !file) {
      return NextResponse.json({ 
        error: 'Please provide either a description or upload a worksheet' 
      }, { status: 400 });
    }

    // Get user and club info
    const user = await prisma.user.findUnique({
      where: { id: session.user.id },
      include: { club: true }
    });

    if (!user?.club) {
      return NextResponse.json({ error: 'No club found' }, { status: 404 });
    }

    // Check for existing tutee conflicts
    const tuteeProfile = await prisma.tutee.findUnique({
      where: { userId: session.user.id }
    });

    if (tuteeProfile && tuteeProfile.status !== 'STANDBY' && tuteeProfile.status !== 'inactive') {
      return NextResponse.json({ 
        error: 'You are already enlisted as a tutee. Please cancel your current enrollment first.' 
      }, { status: 400 });
    }

    // Check for tutor conflicts
    const tutorProfile = await prisma.tutor.findUnique({
      where: { userId: session.user.id }
    });

    if (tutorProfile && tutorProfile.enlistedAs) {
      return NextResponse.json({ 
        error: 'You cannot reserve a subject tutoring session as a tutee because you are currently enlisted as a tutor.' 
      }, { status: 400 });
    }

    // Verify subject availability
    const subjectsList = user.club.subjectsList ? JSON.parse(user.club.subjectsList) : [];
    if (subjectId >= subjectsList.length || !subjectsList[subjectId]?.A) {
      return NextResponse.json({ 
        error: 'Invalid or unavailable subject' 
      }, { status: 400 });
    }

    const subjectName = subjectsList[subjectId].S;

    // Find available tutor
    const availableTutors = await prisma.tutor.findMany({
      where: {
        user: { clubId: user.clubId },
        enlistedAs: 'SUBJECT',
        status: 'active'
      }
    });

    let selectedTutor = null;
    let maxConfidence = 0;

    for (const tutor of availableTutors) {
      if (tutor.tutorProfile) {
        try {
          const profile = JSON.parse(tutor.tutorProfile);
          if (profile[subjectId] > maxConfidence) {
            maxConfidence = profile[subjectId];
            selectedTutor = tutor;
          }
        } catch (e) {
          console.error('Error parsing tutor profile:', e);
        }
      }
    }

    if (!selectedTutor) {
      return NextResponse.json({ 
        error: 'No available tutors for this subject at this time' 
      }, { status: 400 });
    }

    // Handle file upload
    let fileName = null;
    if (file) {
      const bytes = await file.arrayBuffer();
      const buffer = Buffer.from(bytes);
      
      // Create unique filename
      fileName = `${session.user.id}_${subjectId}_${Date.now()}.pdf`;
      const uploadPath = path.join(process.cwd(), 'public', 'uploads', 'tutee', fileName);
      
      try {
        await writeFile(uploadPath, buffer);
      } catch (error) {
        console.error('Error saving file:', error);
        // Continue without file if upload fails
        fileName = null;
      }
    }

    // Create or update tutee profile
    if (!tuteeProfile) {
      await prisma.tutee.create({
        data: {
          userId: session.user.id,
          status: 'SUBJECT.active',
          timeEnlisted: Math.floor(Date.now() / 1000)
        }
      });
    } else {
      await prisma.tutee.update({
        where: { id: tuteeProfile.id },
        data: {
          status: 'SUBJECT.active',
          timeEnlisted: Math.floor(Date.now() / 1000)
        }
      });
    }

    // Create session
    const newSession = await prisma.sepSession.create({
      data: {
        type: 'SUBJECT',
        idTutor: selectedTutor.userId,
        idTutee: session.user.id,
        clubId: user.clubId!,
        subject: subjectName,
        subjectDesc: description || null,
        subjectFile: fileName,
        timeStamp: Math.floor(Date.now() / 1000),
        status: 'pending',
        tuteeSurveyHash: generateHash(),
        tutorSurveyHash: generateHash()
      }
    });

    // TODO: Send notification emails

    return NextResponse.json({ 
      success: true,
      sessionId: newSession.sessionId 
    });

  } catch (error) {
    console.error('Error reserving session:', error);
    return NextResponse.json({ 
      error: 'Failed to reserve session' 
    }, { status: 500 });
  }
}

function generateHash(): string {
  return Math.random().toString(36).substring(2, 15) + 
         Math.random().toString(36).substring(2, 15);
}