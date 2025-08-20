import { NextRequest, NextResponse } from 'next/server';
import { getServerSession } from 'next-auth/next';
import { authOptions } from '@/lib/auth';
import { prisma } from '@/lib/prisma';

export async function POST(req: NextRequest) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session || !session.user) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    // Only admins can manually create sessions
    if (session.user.adminType !== 'admin') {
      return NextResponse.json({ 
        error: 'Only administrators can create sessions manually' 
      }, { status: 403 });
    }

    const body = await req.json();
    const {
      type,
      idTutee,
      idTutor,
      idTutorMath,
      idTutorGrammar,
      subject,
      subjectDesc,
      length,
      agreedTime,
      clubId
    } = body;

    // Validate required fields
    if (!type || !idTutee || !clubId) {
      return NextResponse.json({ 
        error: 'Missing required fields: type, idTutee, and clubId are required' 
      }, { status: 400 });
    }

    // Validate session type
    if (!['SAT', 'SUBJECT'].includes(type)) {
      return NextResponse.json({ 
        error: 'Invalid session type. Must be SAT or SUBJECT' 
      }, { status: 400 });
    }

    // For SAT sessions, need at least one tutor
    if (type === 'SAT' && !idTutorMath && !idTutorGrammar) {
      return NextResponse.json({ 
        error: 'SAT sessions require at least one tutor (Math or Grammar)' 
      }, { status: 400 });
    }

    // For SUBJECT sessions, need a tutor and subject
    if (type === 'SUBJECT' && (!idTutor || !subject)) {
      return NextResponse.json({ 
        error: 'Subject sessions require a tutor and subject' 
      }, { status: 400 });
    }

    // Create the session
    const newSession = await prisma.sepSession.create({
      data: {
        type,
        idTutee,
        idTutor: type === 'SUBJECT' ? idTutor : null,
        idTutorMath: type === 'SAT' ? idTutorMath : null,
        idTutorGrammar: type === 'SAT' ? idTutorGrammar : null,
        subject: type === 'SUBJECT' ? subject : null,
        subjectDesc: type === 'SUBJECT' ? subjectDesc : null,
        length: length || 60, // Default to 60 minutes
        agreedTime: agreedTime ? Math.floor(agreedTime) : null,
        agreedLength: length || 60,
        clubId,
        timeStamp: Math.floor(Date.now() / 1000),
        status: 'planning',
        created_at: new Date(),
        updated_at: new Date()
      },
      include: {
        tutor: true,
        tutorMath: true,
        tutorGrammar: true,
        tutee: true,
        club: true
      }
    });

    // TODO: Send notification emails to all participants

    return NextResponse.json({ 
      success: true,
      session: newSession
    });

  } catch (error) {
    console.error('Error creating session:', error);
    return NextResponse.json({ 
      error: 'Failed to create session' 
    }, { status: 500 });
  }
}