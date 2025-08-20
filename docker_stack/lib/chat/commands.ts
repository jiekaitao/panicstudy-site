import { Server as SocketIOServer } from 'socket.io';
import { SocketWithAuth } from '@/lib/socket/server';
import { prisma } from '@/lib/prisma';
import { sendEmail } from '@/lib/sendgrid';

interface CommandContext {
  command: string;
  args: string[];
  roomId: number;
  userId: number;
  userRole: string;
  participant: any;
  io: SocketIOServer;
  socket: SocketWithAuth;
}

interface CommandResult {
  success: boolean;
  message: string;
  broadcast?: boolean;
  type?: 'info' | 'success' | 'warning' | 'error' | 'system';
}

export async function processCommand(ctx: CommandContext): Promise<CommandResult> {
  const { command, args, roomId, userId, userRole, participant, io, socket } = ctx;

  switch (command) {
    case 'help':
      return {
        success: true,
        message: `Available commands:
/help - Show this help message
/clear - Clear chat history (supporters only)
/nick [nickname] - Set your nickname (supporters only)
/color [color] - Set your name color (supporters only)
/whoami - Display your user information
/whois [userId] - Display information about a user
/list - List all users in the room
/report [userId] [reason] - Report a user
/announce [message] - Make an announcement (admin only)`,
        type: 'info'
      };

    case 'clear':
      if (participant.role !== 'admin' && userRole !== 'supporter') {
        return {
          success: false,
          message: 'Only supporters and admins can clear the chat'
        };
      }

      // Archive messages
      const messages = await prisma.chatMessage.findMany({
        where: { roomId, isDeleted: false }
      });

      if (messages.length > 0) {
        // Create archive entry (you might want to create an archive table)
        await prisma.chatMessage.updateMany({
          where: { roomId },
          data: { isDeleted: true, deletedAt: new Date() }
        });
      }

      // Create system message
      await prisma.chatMessage.create({
        data: {
          roomId,
          userId,
          message: `Chat cleared by ${socket.username}`,
          messageType: 'system'
        }
      });

      return {
        success: true,
        message: 'Chat history has been cleared',
        broadcast: true,
        type: 'system'
      };

    case 'nick':
      if (userRole !== 'supporter' && participant.role !== 'admin') {
        return {
          success: false,
          message: 'Only supporters can change their nickname'
        };
      }

      const nickname = args.join(' ').trim();
      
      if (!nickname || nickname === 'reset') {
        await prisma.chatParticipant.update({
          where: { id: participant.id },
          data: { nickname: null }
        });
        return {
          success: true,
          message: 'Nickname has been reset',
          type: 'success'
        };
      }

      if (nickname.length > 50) {
        return {
          success: false,
          message: 'Nickname must be 50 characters or less'
        };
      }

      await prisma.chatParticipant.update({
        where: { id: participant.id },
        data: { nickname: nickname + ' ✻' }
      });

      return {
        success: true,
        message: `Nickname changed to: ${nickname} ✻`,
        broadcast: true,
        type: 'info'
      };

    case 'color':
      if (userRole !== 'supporter' && participant.role !== 'admin') {
        return {
          success: false,
          message: 'Only supporters can change their name color'
        };
      }

      const color = args[0];
      
      if (!color || color === 'reset') {
        const defaultColor = userRole === 'admin' ? 'red' : 
                           userRole === 'supporter' ? '#00c3ff' : 
                           'black';
        
        await prisma.chatParticipant.update({
          where: { id: participant.id },
          data: { color: defaultColor }
        });
        
        return {
          success: true,
          message: `Color reset to ${defaultColor}`,
          type: 'success'
        };
      }

      // Validate color (basic validation)
      const validColor = /^#[0-9A-F]{6}$/i.test(color) || 
                        /^[a-zA-Z]+$/.test(color);
      
      if (!validColor) {
        return {
          success: false,
          message: 'Invalid color format. Use hex (#FF0000) or color name (red)'
        };
      }

      await prisma.chatParticipant.update({
        where: { id: participant.id },
        data: { color }
      });

      return {
        success: true,
        message: `Name color changed to ${color}`,
        type: 'success'
      };

    case 'whoami':
      const user = await prisma.user.findUnique({
        where: { id: userId },
        select: {
          id: true,
          name: true,
          email: true,
          username: true,
          status: true
        }
      });

      return {
        success: true,
        message: `Name: ${user?.name} | ID: ${user?.id} | Username: ${user?.username} | Email: ${user?.email} | Status: ${user?.status}`,
        type: 'info'
      };

    case 'whois':
      const targetUserId = parseInt(args[0]);
      
      if (!targetUserId || isNaN(targetUserId)) {
        return {
          success: false,
          message: 'Please provide a valid user ID'
        };
      }

      const targetUser = await prisma.user.findUnique({
        where: { id: targetUserId },
        select: {
          id: true,
          name: true,
          username: true,
          status: true
        }
      });

      if (!targetUser) {
        return {
          success: false,
          message: 'User not found'
        };
      }

      return {
        success: true,
        message: `User ${targetUser.username}: Name: ${targetUser.name} | ID: ${targetUser.id} | Status: ${targetUser.status}`,
        type: 'info'
      };

    case 'list':
      const participants = await prisma.chatParticipant.findMany({
        where: { roomId },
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

      const userList = participants.map(p => 
        `${p.user.username} (${p.user.id})${p.isOnline ? ' 🟢' : ' ⚫'}${p.role !== 'member' ? ` [${p.role}]` : ''}`
      ).join('\n');

      return {
        success: true,
        message: `Users in room:\n${userList}`,
        type: 'info'
      };

    case 'report':
      const reportedUserId = parseInt(args[0]);
      const reason = args.slice(1).join(' ');

      if (!reportedUserId || !reason) {
        return {
          success: false,
          message: 'Usage: /report [userId] [reason]'
        };
      }

      // Check if user exists in room
      const reportedParticipant = await prisma.chatParticipant.findUnique({
        where: {
          roomId_userId: {
            roomId,
            userId: reportedUserId
          }
        }
      });

      if (!reportedParticipant) {
        return {
          success: false,
          message: 'User not found in this room'
        };
      }

      // Create report
      await prisma.chatReport.create({
        data: {
          roomId,
          reporterId: userId,
          reportedUserId,
          reason
        }
      });

      // Send email notification (if configured)
      try {
        await sendEmail({
          to: process.env.ADMIN_EMAIL || 'admin@panicstudy.com',
          subject: 'New Chat Report',
          html: `
            <h2>New chat report submitted</h2>
            <p><strong>Reporter:</strong> ${socket.username} (ID: ${userId})</p>
            <p><strong>Reported User ID:</strong> ${reportedUserId}</p>
            <p><strong>Reason:</strong> ${reason}</p>
            <p><strong>Room ID:</strong> ${roomId}</p>
          `
        });
      } catch (error) {
        console.error('Failed to send report email:', error);
      }

      return {
        success: true,
        message: `Report submitted for user ${reportedUserId}`,
        type: 'success'
      };

    case 'announce':
      if (participant.role !== 'admin') {
        return {
          success: false,
          message: 'Only admins can make announcements'
        };
      }

      const announcement = args.join(' ');
      
      if (!announcement) {
        return {
          success: false,
          message: 'Usage: /announce [message]'
        };
      }

      // Create announcement message
      await prisma.chatMessage.create({
        data: {
          roomId,
          userId,
          message: announcement,
          messageType: 'announcement'
        }
      });

      return {
        success: true,
        message: `📢 ANNOUNCEMENT: ${announcement}`,
        broadcast: true,
        type: 'warning'
      };

    case 'mute':
      if (participant.role !== 'admin' && participant.role !== 'moderator') {
        return {
          success: false,
          message: 'Only admins and moderators can mute users'
        };
      }

      const muteUserId = parseInt(args[0]);
      const muteDuration = parseInt(args[1]) || 15; // Default 15 minutes

      if (!muteUserId) {
        return {
          success: false,
          message: 'Usage: /mute [userId] [minutes]'
        };
      }

      await prisma.chatParticipant.update({
        where: {
          roomId_userId: {
            roomId,
            userId: muteUserId
          }
        },
        data: {
          isMuted: true,
          mutedUntil: new Date(Date.now() + muteDuration * 60 * 1000)
        }
      });

      return {
        success: true,
        message: `User ${muteUserId} has been muted for ${muteDuration} minutes`,
        broadcast: true,
        type: 'system'
      };

    default:
      return {
        success: false,
        message: `Unknown command: ${command}. Type /help for available commands.`
      };
  }
}