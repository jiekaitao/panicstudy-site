import { Server as SocketIOServer } from 'socket.io';
import { SocketWithAuth } from '../server';
import { prisma } from '@/lib/prisma';

export function roomHandler(io: SocketIOServer, socket: SocketWithAuth) {
  // Join room
  socket.on('room:join', async (data: { roomId: number }) => {
    try {
      const { roomId } = data;

      if (!socket.userId) {
        return socket.emit('error', { message: 'Authentication required' });
      }

      // Check if room exists
      const room = await prisma.chatRoom.findUnique({
        where: { id: roomId },
        include: {
          session: true,
          club: true
        }
      });

      if (!room || !room.isActive) {
        return socket.emit('error', { message: 'Room not found or inactive' });
      }

      // Verify user has access to the room
      let hasAccess = false;

      if (room.roomType === 'session' && room.session) {
        // Check if user is part of the session
        hasAccess = room.session.idTutee === socket.userId ||
                   room.session.idTutor === socket.userId ||
                   room.session.idTutorMath === socket.userId ||
                   room.session.idTutorGrammar === socket.userId;
      } else if (room.roomType === 'club' && room.clubId) {
        // Check if user is part of the club
        const user = await prisma.user.findUnique({
          where: { id: socket.userId }
        });
        hasAccess = user?.clubId === room.clubId;
      } else if (room.roomType === 'general') {
        // General rooms are accessible to all authenticated users
        hasAccess = true;
      }

      if (!hasAccess) {
        return socket.emit('error', { message: 'Access denied to this room' });
      }

      // Add or update participant
      const participant = await prisma.chatParticipant.upsert({
        where: {
          roomId_userId: {
            roomId,
            userId: socket.userId
          }
        },
        update: {
          isOnline: true,
          lastSeen: new Date(),
          leftAt: null
        },
        create: {
          roomId,
          userId: socket.userId,
          role: socket.userRole === 'admin' ? 'admin' : 'member'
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

      // Join socket room
      socket.join(`room:${roomId}`);

      // Notify others in room
      socket.to(`room:${roomId}`).emit('user:joined', {
        userId: socket.userId,
        username: socket.username,
        participant
      });

      // Send room info to the user
      socket.emit('room:joined', {
        room,
        participant
      });

      // Get and send online users
      const onlineUsers = await prisma.chatParticipant.findMany({
        where: {
          roomId,
          isOnline: true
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

      socket.emit('room:users', { roomId, users: onlineUsers });

    } catch (error) {
      console.error('Error joining room:', error);
      socket.emit('error', { message: 'Failed to join room' });
    }
  });

  // Leave room
  socket.on('room:leave', async (data: { roomId: number }) => {
    try {
      const { roomId } = data;

      if (!socket.userId) {
        return socket.emit('error', { message: 'Authentication required' });
      }

      // Update participant status
      await prisma.chatParticipant.update({
        where: {
          roomId_userId: {
            roomId,
            userId: socket.userId
          }
        },
        data: {
          isOnline: false,
          lastSeen: new Date()
        }
      });

      // Leave socket room
      socket.leave(`room:${roomId}`);

      // Notify others
      socket.to(`room:${roomId}`).emit('user:left', {
        userId: socket.userId,
        username: socket.username
      });

      socket.emit('room:left', { roomId });

    } catch (error) {
      console.error('Error leaving room:', error);
      socket.emit('error', { message: 'Failed to leave room' });
    }
  });

  // Create room (for general purpose rooms)
  socket.on('room:create', async (data: {
    roomName: string;
    roomType: 'general' | 'club';
  }) => {
    try {
      const { roomName, roomType } = data;

      if (!socket.userId) {
        return socket.emit('error', { message: 'Authentication required' });
      }

      // Only admins can create general rooms
      if (roomType === 'general' && socket.userRole !== 'admin') {
        return socket.emit('error', { message: 'Only admins can create general rooms' });
      }

      // For club rooms, verify user is in a club
      let clubId: number | null = null;
      if (roomType === 'club') {
        const user = await prisma.user.findUnique({
          where: { id: socket.userId }
        });
        
        if (!user?.clubId) {
          return socket.emit('error', { message: 'You must be in a club to create club rooms' });
        }
        
        clubId = user.clubId;

        // Check if club room already exists
        const existingRoom = await prisma.chatRoom.findFirst({
          where: { clubId }
        });

        if (existingRoom) {
          return socket.emit('error', { message: 'Club room already exists' });
        }
      }

      // Create room
      const room = await prisma.chatRoom.create({
        data: {
          roomName,
          roomType,
          clubId,
          createdBy: socket.userId
        }
      });

      // Add creator as admin
      await prisma.chatParticipant.create({
        data: {
          roomId: room.id,
          userId: socket.userId,
          role: 'admin',
          isOnline: true
        }
      });

      socket.emit('room:created', { room });

    } catch (error) {
      console.error('Error creating room:', error);
      socket.emit('error', { message: 'Failed to create room' });
    }
  });

  // Update room settings (admin only)
  socket.on('room:update', async (data: {
    roomId: number;
    updates: {
      roomName?: string;
      isActive?: boolean;
    };
  }) => {
    try {
      const { roomId, updates } = data;

      if (!socket.userId) {
        return socket.emit('error', { message: 'Authentication required' });
      }

      // Check if user is room admin
      const participant = await prisma.chatParticipant.findUnique({
        where: {
          roomId_userId: {
            roomId,
            userId: socket.userId
          }
        }
      });

      if (!participant || participant.role !== 'admin') {
        return socket.emit('error', { message: 'Only room admins can update settings' });
      }

      // Update room
      const room = await prisma.chatRoom.update({
        where: { id: roomId },
        data: updates
      });

      // Notify all users in room
      io.to(`room:${roomId}`).emit('room:updated', { room });

    } catch (error) {
      console.error('Error updating room:', error);
      socket.emit('error', { message: 'Failed to update room' });
    }
  });
}