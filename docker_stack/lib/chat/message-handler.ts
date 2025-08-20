import { prisma } from '@/lib/prisma';

export interface MessageData {
  roomId: number;
  userId: number;
  message: string;
  messageType?: string;
}

export interface ProcessedMessage {
  id: number;
  roomId: number;
  userId: number;
  user: {
    id: number;
    username: string;
    name: string;
  };
  message: string;
  messageType: string;
  nickname?: string;
  color?: string;
  role?: string;
  isEdited: boolean;
  editedAt?: Date | null;
  created_at: Date;
}

export class MessageHandler {
  static async createMessage(data: MessageData): Promise<ProcessedMessage> {
    // Get participant info
    const participant = await prisma.chatParticipant.findUnique({
      where: {
        roomId_userId: {
          roomId: data.roomId,
          userId: data.userId
        }
      }
    });

    if (!participant) {
      throw new Error('User is not a participant in this room');
    }

    // Check if user is muted
    if (participant.isMuted && participant.mutedUntil && participant.mutedUntil > new Date()) {
      throw new Error('You are muted in this room');
    }

    // Create message
    const message = await prisma.chatMessage.create({
      data: {
        roomId: data.roomId,
        userId: data.userId,
        message: data.message,
        messageType: data.messageType || 'text'
      },
      include: {
        user: {
          select: {
            id: true,
            username: true,
            name: true
          }
        }
      }
    });

    // Return processed message with participant info
    return {
      ...message,
      nickname: participant.nickname || undefined,
      color: participant.color || undefined,
      role: participant.role
    };
  }

  static async getMessages(
    roomId: number, 
    limit: number = 50, 
    offset: number = 0
  ): Promise<ProcessedMessage[]> {
    const messages = await prisma.chatMessage.findMany({
      where: {
        roomId,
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
      orderBy: { created_at: 'desc' },
      take: limit,
      skip: offset
    });

    // Get participant info for each message
    const processedMessages = await Promise.all(
      messages.map(async (message) => {
        const participant = await prisma.chatParticipant.findUnique({
          where: {
            roomId_userId: {
              roomId,
              userId: message.userId
            }
          },
          select: {
            nickname: true,
            color: true,
            role: true
          }
        });

        return {
          ...message,
          nickname: participant?.nickname || undefined,
          color: participant?.color || undefined,
          role: participant?.role || 'member'
        };
      })
    );

    return processedMessages.reverse();
  }

  static async editMessage(
    messageId: number, 
    userId: number, 
    newContent: string
  ): Promise<ProcessedMessage> {
    // Verify ownership
    const message = await prisma.chatMessage.findUnique({
      where: { id: messageId }
    });

    if (!message || message.userId !== userId) {
      throw new Error('You can only edit your own messages');
    }

    if (message.isDeleted) {
      throw new Error('Cannot edit deleted messages');
    }

    // Update message
    const updatedMessage = await prisma.chatMessage.update({
      where: { id: messageId },
      data: {
        message: newContent,
        isEdited: true,
        editedAt: new Date()
      },
      include: {
        user: {
          select: {
            id: true,
            username: true,
            name: true
          }
        }
      }
    });

    // Get participant info
    const participant = await prisma.chatParticipant.findUnique({
      where: {
        roomId_userId: {
          roomId: message.roomId,
          userId: message.userId
        }
      }
    });

    return {
      ...updatedMessage,
      nickname: participant?.nickname || undefined,
      color: participant?.color || undefined,
      role: participant?.role || 'member'
    };
  }

  static async deleteMessage(
    messageId: number, 
    userId: number, 
    userRole: string
  ): Promise<void> {
    const message = await prisma.chatMessage.findUnique({
      where: { id: messageId },
      include: {
        room: {
          include: {
            participants: {
              where: { userId }
            }
          }
        }
      }
    });

    if (!message) {
      throw new Error('Message not found');
    }

    const participant = message.room.participants[0];
    const canDelete = message.userId === userId || 
                     participant?.role === 'admin' || 
                     participant?.role === 'moderator';

    if (!canDelete) {
      throw new Error('You cannot delete this message');
    }

    // Soft delete
    await prisma.chatMessage.update({
      where: { id: messageId },
      data: {
        isDeleted: true,
        deletedAt: new Date()
      }
    });
  }

  static async archiveMessages(roomId: number): Promise<void> {
    // Mark all messages in room as deleted (archived)
    await prisma.chatMessage.updateMany({
      where: {
        roomId,
        isDeleted: false
      },
      data: {
        isDeleted: true,
        deletedAt: new Date()
      }
    });
  }
}