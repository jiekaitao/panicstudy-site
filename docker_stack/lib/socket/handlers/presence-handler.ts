import { Server as SocketIOServer } from 'socket.io';
import { SocketWithAuth } from '../server';
import { prisma } from '@/lib/prisma';

export function presenceHandler(io: SocketIOServer, socket: SocketWithAuth) {
  // Update typing status
  socket.on('typing:start', async (data: { roomId: number }) => {
    try {
      const { roomId } = data;

      if (!socket.userId) {
        return socket.emit('error', { message: 'Authentication required' });
      }

      // Notify others in room
      socket.to(`room:${roomId}`).emit('user:typing', {
        userId: socket.userId,
        username: socket.username
      });

    } catch (error) {
      console.error('Error updating typing status:', error);
    }
  });

  socket.on('typing:stop', async (data: { roomId: number }) => {
    try {
      const { roomId } = data;

      if (!socket.userId) {
        return socket.emit('error', { message: 'Authentication required' });
      }

      // Notify others in room
      socket.to(`room:${roomId}`).emit('user:stopped-typing', {
        userId: socket.userId,
        username: socket.username
      });

    } catch (error) {
      console.error('Error updating typing status:', error);
    }
  });

  // Get online users in room
  socket.on('presence:get', async (data: { roomId: number }) => {
    try {
      const { roomId } = data;

      if (!socket.userId) {
        return socket.emit('error', { message: 'Authentication required' });
      }

      // Get online participants
      const onlineParticipants = await prisma.chatParticipant.findMany({
        where: {
          roomId,
          isOnline: true
        },
        include: {
          user: {
            select: {
              id: true,
              username: true,
              name: true,
              status: true
            }
          }
        }
      });

      socket.emit('presence:online-users', {
        roomId,
        users: onlineParticipants
      });

    } catch (error) {
      console.error('Error getting online users:', error);
      socket.emit('error', { message: 'Failed to get online users' });
    }
  });

  // Update user status
  socket.on('status:update', async (data: {
    status: 'online' | 'away' | 'busy' | 'offline';
  }) => {
    try {
      const { status } = data;

      if (!socket.userId) {
        return socket.emit('error', { message: 'Authentication required' });
      }

      // Update status in all rooms user is in
      const participants = await prisma.chatParticipant.findMany({
        where: {
          userId: socket.userId,
          isOnline: true
        }
      });

      for (const participant of participants) {
        // Notify room members
        socket.to(`room:${participant.roomId}`).emit('user:status-changed', {
          userId: socket.userId,
          username: socket.username,
          status
        });
      }

      socket.emit('status:updated', { status });

    } catch (error) {
      console.error('Error updating status:', error);
      socket.emit('error', { message: 'Failed to update status' });
    }
  });

  // Heartbeat to maintain presence
  socket.on('heartbeat', async () => {
    try {
      if (!socket.userId) return;

      // Update last seen for all active participants
      await prisma.chatParticipant.updateMany({
        where: {
          userId: socket.userId,
          isOnline: true
        },
        data: {
          lastSeen: new Date()
        }
      });

    } catch (error) {
      console.error('Error updating heartbeat:', error);
    }
  });

  // Get room statistics
  socket.on('room:stats', async (data: { roomId: number }) => {
    try {
      const { roomId } = data;

      if (!socket.userId) {
        return socket.emit('error', { message: 'Authentication required' });
      }

      // Verify user is in room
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

      // Get stats
      const [totalMessages, totalParticipants, onlineCount] = await Promise.all([
        prisma.chatMessage.count({
          where: {
            roomId,
            isDeleted: false
          }
        }),
        prisma.chatParticipant.count({
          where: { roomId }
        }),
        prisma.chatParticipant.count({
          where: {
            roomId,
            isOnline: true
          }
        })
      ]);

      socket.emit('room:stats-result', {
        roomId,
        stats: {
          totalMessages,
          totalParticipants,
          onlineCount
        }
      });

    } catch (error) {
      console.error('Error getting room stats:', error);
      socket.emit('error', { message: 'Failed to get room statistics' });
    }
  });
}