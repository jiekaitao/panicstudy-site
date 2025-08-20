import { NextRequest, NextResponse } from 'next/server';
import { getServerSession } from 'next-auth';
import { authOptions } from '@/lib/auth';
import { prisma } from '@/lib/prisma';

export async function POST(
  request: NextRequest,
  { params }: { params: { id: string } }
) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session?.user?.id) {
      return NextResponse.json(
        { error: 'Unauthorized' },
        { status: 401 }
      );
    }

    const sessionId = parseInt(params.id);
    const userId = parseInt(session.user.id as string);

    // Get session and verify user access
    const tutorSession = await prisma.sepSession.findUnique({
      where: { sessionId },
      include: { chatRoom: true }
    });

    if (!tutorSession) {
      return NextResponse.json(
        { error: 'Session not found' },
        { status: 404 }
      );
    }

    // Verify user is part of the session
    const isInvolved = 
      tutorSession.idTutee === userId ||
      tutorSession.idTutor === userId ||
      tutorSession.idTutorMath === userId ||
      tutorSession.idTutorGrammar === userId;

    if (!isInvolved) {
      return NextResponse.json(
        { error: 'You are not part of this session' },
        { status: 403 }
      );
    }

    // If chat room already exists, return it
    if (tutorSession.chatRoom) {
      return NextResponse.json({ 
        roomId: tutorSession.chatRoom.id,
        room: tutorSession.chatRoom 
      });
    }

    // Create new chat room for the session
    const roomName = tutorSession.type === 'SAT' 
      ? `SAT Session #${sessionId}`
      : `${tutorSession.subject || 'Subject'} Session #${sessionId}`;

    const chatRoom = await prisma.chatRoom.create({
      data: {
        roomType: 'session',
        roomName,
        sessionId,
        createdBy: userId
      }
    });

    // Add all session participants to the chat room
    const participantIds = [
      tutorSession.idTutee,
      tutorSession.idTutor,
      tutorSession.idTutorMath,
      tutorSession.idTutorGrammar
    ].filter(Boolean) as number[];

    // Remove duplicates
    const uniqueParticipantIds = [...new Set(participantIds)];

    // Create participants
    await Promise.all(
      uniqueParticipantIds.map(participantId =>
        prisma.chatParticipant.create({
          data: {
            roomId: chatRoom.id,
            userId: participantId,
            role: participantId === tutorSession.idTutor ||
                  participantId === tutorSession.idTutorMath ||
                  participantId === tutorSession.idTutorGrammar
                  ? 'moderator' 
                  : 'member'
          }
        })
      )
    );

    // Create initial system message
    await prisma.chatMessage.create({
      data: {
        roomId: chatRoom.id,
        userId,
        message: 'Welcome to the session chat! Use /help to see available commands.',
        messageType: 'system'
      }
    });

    return NextResponse.json({ 
      roomId: chatRoom.id,
      room: chatRoom 
    });

  } catch (error) {
    console.error('Error creating/getting chat room:', error);
    return NextResponse.json(
      { error: 'Failed to create/get chat room' },
      { status: 500 }
    );
  }
}