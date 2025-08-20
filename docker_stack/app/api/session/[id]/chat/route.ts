import { NextRequest, NextResponse } from 'next/server';
import { getServerSession } from 'next-auth/next';
import { authOptions } from '@/lib/auth';
import { prisma } from '@/lib/prisma';
import { MessageHandler } from '@/lib/chat/message-handler';
import { processCommand } from '@/lib/chat/commands';

export async function GET(
  req: NextRequest,
  { params }: { params: { id: string } }
) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session || !session.user) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    const sessionId = parseInt(params.id);
    const userId = parseInt(session.user.id as string);

    if (isNaN(sessionId)) {
      return NextResponse.json({ error: 'Invalid session ID' }, { status: 400 });
    }

    // Verify user is part of this session
    const sepSession = await prisma.sepSession.findUnique({
      where: { sessionId },
      include: {
        chatRoom: true
      }
    });

    if (!sepSession) {
      return NextResponse.json({ error: 'Session not found' }, { status: 404 });
    }

    const isInvolved = 
      sepSession.idTutee === userId ||
      sepSession.idTutor === userId ||
      sepSession.idTutorMath === userId ||
      sepSession.idTutorGrammar === userId;

    if (!isInvolved && session.user.adminType !== 'admin') {
      return NextResponse.json({ 
        error: 'You are not authorized to view this chat' 
      }, { status: 403 });
    }

    // Get chat room for this session
    if (!sepSession.chatRoom) {
      return NextResponse.json({ messages: [] });
    }

    // Get messages with user info
    const messages = await prisma.chatMessage.findMany({
      where: {
        roomId: sepSession.chatRoom.id,
        isDeleted: false
      },
      include: {
        user: {
          select: {
            id: true,
            username: true,
            name: true
          }
        }
      },
      orderBy: { created_at: 'asc' },
      take: 100
    });

    // Get participant info for messages
    const messagesWithParticipants = await Promise.all(
      messages.map(async (msg) => {
        const participant = await prisma.chatParticipant.findUnique({
          where: {
            roomId_userId: {
              roomId: sepSession.chatRoom!.id,
              userId: msg.userId
            }
          },
          select: {
            nickname: true,
            color: true,
            role: true
          }
        });

        return {
          id: msg.id.toString(),
          username: participant?.nickname || msg.user.name || msg.user.username,
          text: msg.message,
          timestamp: msg.created_at.getTime(),
          isTutor: msg.userId === sepSession.idTutor ||
                  msg.userId === sepSession.idTutorMath ||
                  msg.userId === sepSession.idTutorGrammar,
          color: participant?.color,
          role: participant?.role,
          messageType: msg.messageType
        };
      })
    );

    return NextResponse.json({ messages: messagesWithParticipants });

  } catch (error) {
    console.error('Error fetching chat messages:', error);
    return NextResponse.json({ 
      error: 'Failed to fetch messages' 
    }, { status: 500 });
  }
}

export async function POST(
  req: NextRequest,
  { params }: { params: { id: string } }
) {
  try {
    const session = await getServerSession(authOptions);
    
    if (!session || !session.user) {
      return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
    }

    const sessionId = parseInt(params.id);
    const userId = parseInt(session.user.id as string);
    const body = await req.json();

    if (isNaN(sessionId)) {
      return NextResponse.json({ error: 'Invalid session ID' }, { status: 400 });
    }

    if (!body.text || body.text.trim() === '') {
      return NextResponse.json({ error: 'Message text is required' }, { status: 400 });
    }

    // Verify user is part of this session
    const sepSession = await prisma.sepSession.findUnique({
      where: { sessionId },
      include: {
        chatRoom: true
      }
    });

    if (!sepSession) {
      return NextResponse.json({ error: 'Session not found' }, { status: 404 });
    }

    const isTutor = 
      sepSession.idTutor === userId ||
      sepSession.idTutorMath === userId ||
      sepSession.idTutorGrammar === userId;

    const isInvolved = isTutor || sepSession.idTutee === userId;

    if (!isInvolved && session.user.adminType !== 'admin') {
      return NextResponse.json({ 
        error: 'You are not authorized to post in this chat' 
      }, { status: 403 });
    }

    // Get or create chat room
    if (!sepSession.chatRoom) {
      const chatRoomResponse = await fetch(
        `${process.env.NEXTAUTH_URL || 'http://localhost:3000'}/api/session/${sessionId}/chat/room`,
        {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Cookie': req.headers.get('cookie') || ''
          }
        }
      );

      if (!chatRoomResponse.ok) {
        return NextResponse.json({ error: 'Failed to create chat room' }, { status: 500 });
      }

      const chatRoomData = await chatRoomResponse.json();
      sepSession.chatRoom = await prisma.chatRoom.findUnique({
        where: { id: chatRoomData.roomId }
      });
    }

    if (!sepSession.chatRoom) {
      return NextResponse.json({ error: 'Chat room not found' }, { status: 500 });
    }

    const roomId = sepSession.chatRoom.id;

    // Check if it's a command
    if (body.text.startsWith('/')) {
      const [command, ...args] = body.text.slice(1).split(' ');
      
      // Get participant info
      const participant = await prisma.chatParticipant.findUnique({
        where: {
          roomId_userId: { roomId, userId }
        }
      });

      if (!participant) {
        // Create participant if not exists
        await prisma.chatParticipant.create({
          data: {
            roomId,
            userId,
            role: isTutor ? 'moderator' : 'member'
          }
        });
      }

      // Process command (simplified version without socket.io)
      if (command === 'clear' && (participant?.role === 'admin' || participant?.role === 'moderator')) {
        await MessageHandler.archiveMessages(roomId);
        
        await prisma.chatMessage.create({
          data: {
            roomId,
            userId,
            message: `Chat cleared by ${session.user.name}`,
            messageType: 'system'
          }
        });

        return NextResponse.json({ success: true, cleared: true });
      }

      // For other commands, create a command message
      await prisma.chatMessage.create({
        data: {
          roomId,
          userId,
          message: `/${command} command not available in this mode`,
          messageType: 'system'
        }
      });

      return NextResponse.json({ success: true });
    }

    // Create regular message
    const newMessage = await MessageHandler.createMessage({
      roomId,
      userId,
      message: body.text.trim()
    });

    // Transform for compatibility
    const participant = await prisma.chatParticipant.findUnique({
      where: {
        roomId_userId: { roomId, userId }
      }
    });

    const transformedMessage = {
      id: newMessage.id.toString(),
      username: participant?.nickname || newMessage.user.name || newMessage.user.username,
      text: newMessage.message,
      timestamp: newMessage.created_at.getTime(),
      isTutor,
      color: participant?.color,
      role: participant?.role,
      messageType: newMessage.messageType
    };

    return NextResponse.json({ 
      success: true,
      message: transformedMessage 
    });

  } catch (error) {
    console.error('Error posting chat message:', error);
    return NextResponse.json({ 
      error: 'Failed to send message' 
    }, { status: 500 });
  }
}