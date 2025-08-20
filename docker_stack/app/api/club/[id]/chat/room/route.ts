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

    const clubId = parseInt(params.id);
    const userId = parseInt(session.user.id as string);

    // Verify user belongs to this club
    const user = await prisma.user.findUnique({
      where: { id: userId },
      select: { clubId: true }
    });

    if (!user || user.clubId !== clubId) {
      return NextResponse.json(
        { error: 'You are not a member of this club' },
        { status: 403 }
      );
    }

    // Get club
    const club = await prisma.club.findUnique({
      where: { id: clubId },
      include: { chatRoom: true }
    });

    if (!club) {
      return NextResponse.json(
        { error: 'Club not found' },
        { status: 404 }
      );
    }

    if (!club.sepEnabled) {
      return NextResponse.json(
        { error: 'Club chat is not enabled' },
        { status: 403 }
      );
    }

    // If chat room already exists, return it
    if (club.chatRoom) {
      // Ensure user is a participant
      await prisma.chatParticipant.upsert({
        where: {
          roomId_userId: {
            roomId: club.chatRoom.id,
            userId
          }
        },
        update: {},
        create: {
          roomId: club.chatRoom.id,
          userId,
          role: 'member'
        }
      });

      return NextResponse.json({ 
        roomId: club.chatRoom.id,
        room: club.chatRoom 
      });
    }

    // Create new chat room for the club
    const chatRoom = await prisma.chatRoom.create({
      data: {
        roomType: 'club',
        roomName: `${club.clubSchool} Club Space`,
        clubId,
        createdBy: userId
      }
    });

    // Add creator as participant
    await prisma.chatParticipant.create({
      data: {
        roomId: chatRoom.id,
        userId,
        role: 'member'
      }
    });

    // Create welcome message
    await prisma.chatMessage.create({
      data: {
        roomId: chatRoom.id,
        userId,
        message: `Welcome to ${club.clubSchool} Club Space! Please be respectful and follow the community guidelines.`,
        messageType: 'system'
      }
    });

    return NextResponse.json({ 
      roomId: chatRoom.id,
      room: chatRoom 
    });

  } catch (error) {
    console.error('Error creating/getting club chat room:', error);
    return NextResponse.json(
      { error: 'Failed to create/get chat room' },
      { status: 500 }
    );
  }
}