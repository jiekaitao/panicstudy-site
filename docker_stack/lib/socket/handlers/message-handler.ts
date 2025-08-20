import { Server as SocketIOServer } from 'socket.io';
import { SocketWithAuth } from '../server';
import { prisma } from '@/lib/prisma';

export function messageHandler(io: SocketIOServer, socket: SocketWithAuth) {
  // Send message
  socket.on('message:send', async (data: {
    roomId: number;
    message: string;
    messageType?: string;
  }) => {
    try {
      const { roomId, message, messageType = 'text' } = data;

      if (!socket.userId) {
        return socket.emit('error', { message: 'Authentication required' });
      }

      // Verify user is in the room
      const participant = await prisma.chatParticipant.findUnique({
        where: {
          roomId_userId: {
            roomId,
            userId: socket.userId
          }
        }
      });

      if (!participant) {
        return socket.emit('error', { message: 'You are not in this room' });
      }

      // Check if user is muted
      if (participant.isMuted && participant.mutedUntil && participant.mutedUntil > new Date()) {
        return socket.emit('error', { message: 'You are muted in this room' });
      }

      // Create message
      const newMessage = await prisma.chatMessage.create({
        data: {
          roomId,
          userId: socket.userId,
          message,
          messageType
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

      // Get participant info for nickname and color
      const messageWithParticipant = {
        ...newMessage,
        nickname: participant.nickname,
        color: participant.color
      };

      // Emit to all users in the room
      io.to(`room:${roomId}`).emit('message:new', messageWithParticipant);

    } catch (error) {
      console.error('Error sending message:', error);
      socket.emit('error', { message: 'Failed to send message' });
    }
  });

  // Edit message
  socket.on('message:edit', async (data: {
    messageId: number;
    newMessage: string;
  }) => {
    try {
      const { messageId, newMessage } = data;

      if (!socket.userId) {
        return socket.emit('error', { message: 'Authentication required' });
      }

      // Verify message ownership
      const message = await prisma.chatMessage.findUnique({
        where: { id: messageId }
      });

      if (!message || message.userId !== socket.userId) {
        return socket.emit('error', { message: 'You can only edit your own messages' });
      }

      // Update message
      const updatedMessage = await prisma.chatMessage.update({
        where: { id: messageId },
        data: {
          message: newMessage,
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

      // Emit to all users in the room
      io.to(`room:${message.roomId}`).emit('message:edited', updatedMessage);

    } catch (error) {
      console.error('Error editing message:', error);
      socket.emit('error', { message: 'Failed to edit message' });
    }
  });

  // Delete message
  socket.on('message:delete', async (data: { messageId: number }) => {
    try {
      const { messageId } = data;

      if (!socket.userId) {
        return socket.emit('error', { message: 'Authentication required' });
      }

      // Get message and verify ownership or admin status
      const message = await prisma.chatMessage.findUnique({
        where: { id: messageId },
        include: {
          room: {
            include: {
              participants: {
                where: { userId: socket.userId }
              }
            }
          }
        }
      });

      if (!message) {
        return socket.emit('error', { message: 'Message not found' });
      }

      const participant = message.room.participants[0];
      const canDelete = message.userId === socket.userId || 
                       participant?.role === 'admin' || 
                       participant?.role === 'moderator';

      if (!canDelete) {
        return socket.emit('error', { message: 'You cannot delete this message' });
      }

      // Soft delete message
      await prisma.chatMessage.update({
        where: { id: messageId },
        data: {
          isDeleted: true,
          deletedAt: new Date()
        }
      });

      // Emit to all users in the room
      io.to(`room:${message.roomId}`).emit('message:deleted', { messageId });

    } catch (error) {
      console.error('Error deleting message:', error);
      socket.emit('error', { message: 'Failed to delete message' });
    }
  });

  // Load message history
  socket.on('messages:load', async (data: {
    roomId: number;
    limit?: number;
    offset?: number;
  }) => {
    try {
      const { roomId, limit = 50, offset = 0 } = data;

      if (!socket.userId) {
        return socket.emit('error', { message: 'Authentication required' });
      }

      // Verify user is in the room
      const participant = await prisma.chatParticipant.findUnique({
        where: {
          roomId_userId: {
            roomId,
            userId: socket.userId
          }
        }
      });

      if (!participant) {
        return socket.emit('error', { message: 'You are not in this room' });
      }

      // Get messages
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
      const messagesWithParticipants = await Promise.all(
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
            nickname: participant?.nickname,
            color: participant?.color,
            role: participant?.role
          };
        })
      );

      socket.emit('messages:loaded', {
        roomId,
        messages: messagesWithParticipants.reverse()
      });

    } catch (error) {
      console.error('Error loading messages:', error);
      socket.emit('error', { message: 'Failed to load messages' });
    }
  });
}