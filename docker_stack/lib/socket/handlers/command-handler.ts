import { Server as SocketIOServer } from 'socket.io';
import { SocketWithAuth } from '../server';
import { prisma } from '@/lib/prisma';
import { processCommand } from '@/lib/chat/commands';

export function commandHandler(io: SocketIOServer, socket: SocketWithAuth) {
  // Process chat command
  socket.on('command:execute', async (data: {
    roomId: number;
    command: string;
    args: string[];
  }) => {
    try {
      const { roomId, command, args } = data;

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
        },
        include: {
          room: true,
          user: true
        }
      });

      if (!participant) {
        return socket.emit('error', { message: 'You are not in this room' });
      }

      // Process the command
      const result = await processCommand({
        command,
        args,
        roomId,
        userId: socket.userId,
        userRole: participant.role,
        participant,
        io,
        socket
      });

      // Log command execution
      await prisma.chatCommand.create({
        data: {
          roomId,
          userId: socket.userId,
          command,
          arguments: args.join(' '),
          result: result.message
        }
      });

      // Send result back to user
      if (result.success) {
        if (result.broadcast) {
          // Broadcast to all users in room
          io.to(`room:${roomId}`).emit('command:result', {
            command,
            message: result.message,
            type: result.type || 'info',
            userId: socket.userId,
            username: socket.username
          });
        } else {
          // Send only to command executor
          socket.emit('command:result', {
            command,
            message: result.message,
            type: result.type || 'info'
          });
        }
      } else {
        socket.emit('command:error', {
          command,
          message: result.message
        });
      }

    } catch (error) {
      console.error('Error executing command:', error);
      socket.emit('error', { message: 'Failed to execute command' });
    }
  });

  // Update participant settings (nickname, color)
  socket.on('participant:update', async (data: {
    roomId: number;
    updates: {
      nickname?: string;
      color?: string;
    };
  }) => {
    try {
      const { roomId, updates } = data;

      if (!socket.userId) {
        return socket.emit('error', { message: 'Authentication required' });
      }

      // Update participant
      const participant = await prisma.chatParticipant.update({
        where: {
          roomId_userId: {
            roomId,
            userId: socket.userId
          }
        },
        data: updates,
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

      // Notify all users in room
      io.to(`room:${roomId}`).emit('participant:updated', {
        userId: socket.userId,
        participant
      });

    } catch (error) {
      console.error('Error updating participant:', error);
      socket.emit('error', { message: 'Failed to update settings' });
    }
  });

  // Moderate user (admin/moderator only)
  socket.on('moderate:user', async (data: {
    roomId: number;
    targetUserId: number;
    action: 'mute' | 'unmute' | 'kick' | 'ban';
    duration?: number; // minutes for mute
  }) => {
    try {
      const { roomId, targetUserId, action, duration } = data;

      if (!socket.userId) {
        return socket.emit('error', { message: 'Authentication required' });
      }

      // Check if user has moderation rights
      const moderator = await prisma.chatParticipant.findUnique({
        where: {
          roomId_userId: {
            roomId,
            userId: socket.userId
          }
        }
      });

      if (!moderator || (moderator.role !== 'admin' && moderator.role !== 'moderator')) {
        return socket.emit('error', { message: 'You do not have moderation rights' });
      }

      // Get target participant
      const targetParticipant = await prisma.chatParticipant.findUnique({
        where: {
          roomId_userId: {
            roomId,
            userId: targetUserId
          }
        }
      });

      if (!targetParticipant) {
        return socket.emit('error', { message: 'User not found in room' });
      }

      // Prevent moderating admins
      if (targetParticipant.role === 'admin' && moderator.role !== 'admin') {
        return socket.emit('error', { message: 'Cannot moderate room admins' });
      }

      switch (action) {
        case 'mute':
          await prisma.chatParticipant.update({
            where: {
              roomId_userId: {
                roomId,
                userId: targetUserId
              }
            },
            data: {
              isMuted: true,
              mutedUntil: duration ? new Date(Date.now() + duration * 60 * 1000) : null
            }
          });

          io.to(`room:${roomId}`).emit('user:muted', {
            userId: targetUserId,
            mutedBy: socket.userId,
            duration
          });
          break;

        case 'unmute':
          await prisma.chatParticipant.update({
            where: {
              roomId_userId: {
                roomId,
                userId: targetUserId
              }
            },
            data: {
              isMuted: false,
              mutedUntil: null
            }
          });

          io.to(`room:${roomId}`).emit('user:unmuted', {
            userId: targetUserId,
            unmutedBy: socket.userId
          });
          break;

        case 'kick':
          await prisma.chatParticipant.update({
            where: {
              roomId_userId: {
                roomId,
                userId: targetUserId
              }
            },
            data: {
              isOnline: false,
              leftAt: new Date()
            }
          });

          // Force disconnect the user
          const targetSocket = [...io.sockets.sockets.values()]
            .find(s => (s as SocketWithAuth).userId === targetUserId);
          
          if (targetSocket) {
            targetSocket.leave(`room:${roomId}`);
            targetSocket.emit('kicked', { roomId, kickedBy: socket.username });
          }

          io.to(`room:${roomId}`).emit('user:kicked', {
            userId: targetUserId,
            kickedBy: socket.userId
          });
          break;

        case 'ban':
          // For ban, we would need to implement a ban list
          // This is a simplified version
          await prisma.chatParticipant.delete({
            where: {
              roomId_userId: {
                roomId,
                userId: targetUserId
              }
            }
          });

          // Force disconnect
          const bannedSocket = [...io.sockets.sockets.values()]
            .find(s => (s as SocketWithAuth).userId === targetUserId);
          
          if (bannedSocket) {
            bannedSocket.leave(`room:${roomId}`);
            bannedSocket.emit('banned', { roomId, bannedBy: socket.username });
          }

          io.to(`room:${roomId}`).emit('user:banned', {
            userId: targetUserId,
            bannedBy: socket.userId
          });
          break;
      }

      // Create moderation message
      await prisma.chatMessage.create({
        data: {
          roomId,
          userId: socket.userId,
          message: `${action}d user ${targetUserId}`,
          messageType: 'system'
        }
      });

    } catch (error) {
      console.error('Error moderating user:', error);
      socket.emit('error', { message: 'Failed to moderate user' });
    }
  });

  // Report user/message
  socket.on('report:create', async (data: {
    roomId: number;
    reportedUserId?: number;
    reportedMessageId?: number;
    reason: string;
  }) => {
    try {
      const { roomId, reportedUserId, reportedMessageId, reason } = data;

      if (!socket.userId) {
        return socket.emit('error', { message: 'Authentication required' });
      }

      // Create report
      const report = await prisma.chatReport.create({
        data: {
          roomId,
          reporterId: socket.userId,
          reportedUserId,
          reportedMessageId,
          reason
        }
      });

      socket.emit('report:created', { report });

      // Notify admins
      const admins = await prisma.chatParticipant.findMany({
        where: {
          roomId,
          role: 'admin',
          isOnline: true
        }
      });

      for (const admin of admins) {
        const adminSocket = [...io.sockets.sockets.values()]
          .find(s => (s as SocketWithAuth).userId === admin.userId);
        
        if (adminSocket) {
          adminSocket.emit('report:new', {
            report,
            reporter: socket.username
          });
        }
      }

    } catch (error) {
      console.error('Error creating report:', error);
      socket.emit('error', { message: 'Failed to create report' });
    }
  });
}