import { Server as HTTPServer } from 'http';
import { Server as SocketIOServer, Socket } from 'socket.io';
import { getServerSession } from 'next-auth';
import { authOptions } from '@/lib/auth';
import { prisma } from '@/lib/prisma';
import { messageHandler } from './handlers/message-handler';
import { roomHandler } from './handlers/room-handler';
import { commandHandler } from './handlers/command-handler';
import { presenceHandler } from './handlers/presence-handler';

export interface SocketWithAuth extends Socket {
  userId?: number;
  username?: string;
  userRole?: string;
}

let io: SocketIOServer | null = null;

export function initSocketServer(server: HTTPServer): SocketIOServer {
  if (io) {
    return io;
  }

  io = new SocketIOServer(server, {
    cors: {
      origin: process.env.NEXTAUTH_URL || 'http://localhost:3000',
      methods: ['GET', 'POST'],
      credentials: true,
    },
    path: '/api/socket/io',
  });

  // Authentication middleware
  io.use(async (socket: SocketWithAuth, next) => {
    try {
      const sessionToken = socket.handshake.auth.sessionToken;
      
      if (!sessionToken) {
        return next(new Error('Authentication required'));
      }

      // Verify session token
      const session = await getServerSession(authOptions);
      
      if (!session?.user?.id) {
        return next(new Error('Invalid session'));
      }

      // Attach user info to socket
      socket.userId = parseInt(session.user.id as string);
      socket.username = session.user.name || 'Unknown';
      socket.userRole = session.user.role || 'member';

      next();
    } catch (error) {
      console.error('Socket authentication error:', error);
      next(new Error('Authentication failed'));
    }
  });

  io.on('connection', async (socket: SocketWithAuth) => {
    console.log(`User ${socket.username} (${socket.userId}) connected`);

    // Register handlers
    messageHandler(io!, socket);
    roomHandler(io!, socket);
    commandHandler(io!, socket);
    presenceHandler(io!, socket);

    // Handle disconnect
    socket.on('disconnect', async () => {
      console.log(`User ${socket.username} (${socket.userId}) disconnected`);
      
      // Update user's online status
      if (socket.userId) {
        await prisma.chatParticipant.updateMany({
          where: { userId: socket.userId },
          data: { 
            isOnline: false,
            lastSeen: new Date()
          }
        });

        // Notify rooms about user going offline
        const rooms = await prisma.chatParticipant.findMany({
          where: { userId: socket.userId },
          select: { roomId: true }
        });

        for (const { roomId } of rooms) {
          socket.to(`room:${roomId}`).emit('user:offline', {
            userId: socket.userId,
            username: socket.username
          });
        }
      }
    });
  });

  return io;
}

export function getIO(): SocketIOServer | null {
  return io;
}