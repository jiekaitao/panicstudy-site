# Real-Time Chat System Documentation

## Overview

The PanicStudy platform now includes a real-time chat system that replaces the file-based PHP chat implementation. The new system uses a PostgreSQL database for message persistence and supports real-time updates through polling with optimistic UI updates.

## Architecture

### Database Schema

The chat system uses the following database tables:

1. **chat_rooms** - Stores chat room information
   - `id` - Primary key
   - `room_type` - Type of room (session, club, general)
   - `room_name` - Display name of the room
   - `session_id` - Reference to tutoring session (if applicable)
   - `club_id` - Reference to club (if applicable)
   - `is_active` - Whether the room is active
   - `created_by` - User who created the room
   - `created_at`, `updated_at` - Timestamps

2. **chat_messages** - Stores individual messages
   - `id` - Primary key
   - `room_id` - Reference to chat room
   - `user_id` - Reference to user who sent the message
   - `message` - Message content
   - `message_type` - Type of message (text, command, system, announcement)
   - `is_edited`, `edited_at` - Edit tracking
   - `is_deleted`, `deleted_at` - Soft delete tracking
   - `metadata` - JSON field for additional data
   - `created_at` - Timestamp

3. **chat_participants** - Tracks users in rooms
   - `id` - Primary key
   - `room_id` - Reference to chat room
   - `user_id` - Reference to user
   - `role` - User role in room (admin, moderator, member)
   - `is_online` - Online status
   - `last_seen` - Last activity timestamp
   - `is_muted`, `muted_until` - Mute status
   - `nickname` - Custom display name
   - `color` - Custom name color
   - `joined_at`, `left_at` - Participation timestamps

4. **chat_commands** - Logs command usage
   - `id` - Primary key
   - `room_id` - Reference to chat room
   - `user_id` - Reference to user
   - `command` - Command executed
   - `arguments` - Command arguments
   - `result` - Command result
   - `executed_at` - Timestamp

5. **chat_reports** - User report system
   - `id` - Primary key
   - `room_id` - Reference to chat room
   - `reporter_id` - User who made the report
   - `reported_user_id` - Reported user (if applicable)
   - `reported_message_id` - Reported message (if applicable)
   - `reason` - Report reason
   - `status` - Report status (pending, reviewed, resolved, dismissed)
   - `admin_notes` - Admin notes
   - `resolved_by`, `resolved_at` - Resolution tracking
   - `created_at` - Timestamp

### Components

1. **ChatRoom Component** (`/components/chat/ChatRoom.tsx`)
   - Main chat room container
   - Manages connection state and room info
   - Handles real-time updates

2. **MessageList Component** (`/components/chat/MessageList.tsx`)
   - Displays messages with proper formatting
   - Supports different message types (text, system, announcement)
   - Handles message editing and deletion

3. **MessageInput Component** (`/components/chat/MessageInput.tsx`)
   - Text input with command support
   - Character limit enforcement
   - Typing indicators

4. **UserList Component** (`/components/chat/UserList.tsx`)
   - Shows online/offline participants
   - Displays user roles and status

### API Endpoints

1. **Session Chat**
   - `GET /api/session/[id]/chat` - Get messages for a session
   - `POST /api/session/[id]/chat` - Send a message to session chat
   - `POST /api/session/[id]/chat/room` - Create/get chat room for session

2. **Club Chat**
   - `GET /api/club/[id]` - Get club information
   - `POST /api/club/[id]/chat/room` - Create/get chat room for club

3. **User Profile**
   - `GET /api/user/profile` - Get current user profile with club info

## Features

### Chat Commands

The system supports the following commands:

- `/help` - Show available commands
- `/clear` - Clear chat history (supporters/admins only)
- `/nick [nickname]` - Set custom nickname (supporters only)
- `/color [color]` - Set name color (supporters only)
- `/whoami` - Display your user information
- `/list` - List all users in the room
- `/report [userId] [reason]` - Report a user

### Message Types

1. **Text Messages** - Regular user messages
2. **System Messages** - System notifications
3. **Announcements** - Admin announcements
4. **Command Results** - Command execution results

### User Roles

- **Member** - Basic chat access
- **Moderator** - Can moderate chat (tutors in sessions)
- **Admin** - Full chat control

## Implementation Notes

### Current Limitations

1. **No WebSocket Support** - The system uses polling for real-time updates instead of WebSockets due to Next.js deployment constraints
2. **Polling Interval** - Messages are fetched every 2 seconds
3. **Message Limit** - Only the last 100 messages are loaded

### Future Enhancements

1. **Socket.io Integration** - Full WebSocket support with custom server
2. **File Sharing** - Support for image and file uploads
3. **Message Reactions** - Add emoji reactions to messages
4. **Voice/Video Chat** - Integration with WebRTC for real-time communication
5. **Message Search** - Search through message history
6. **Notification System** - Push notifications for mentions and DMs

## Migration from PHP Chat

The new system maintains compatibility with existing features:

1. **Session Chats** - Automatically created when accessing session chat
2. **Club Chats** - Created on first access by club member
3. **Commands** - Core commands are preserved with similar functionality
4. **User Roles** - Supporter status and admin privileges are maintained

## Development Setup

1. **Database Migration**
   ```bash
   npm run prisma:migrate:dev
   ```

2. **Generate Prisma Client**
   ```bash
   npm run prisma:generate
   ```

3. **Start Development Server**
   ```bash
   npm run dev
   ```

## Testing

1. **Create Test Session**
   - Create a tutoring session through the portal
   - Navigate to `/c/session/[id]/chat`

2. **Test Club Chat**
   - Ensure user is in a club with SEP enabled
   - Navigate to `/c/chatroom`

3. **Test Commands**
   - Send `/help` to see available commands
   - Test role-specific commands with appropriate user accounts