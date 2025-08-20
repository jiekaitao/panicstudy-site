'use client';

import { useState, useEffect, useRef } from 'react';
import { useSession } from 'next-auth/react';
import { useChatRoom } from '@/hooks/useSocket';
import MessageList from './MessageList';
import MessageInput from './MessageInput';
import UserList from './UserList';
import styles from './ChatRoom.module.css';

interface ChatRoomProps {
  roomId: number;
  roomType: 'session' | 'club' | 'general';
  showUserList?: boolean;
  height?: string;
}

export default function ChatRoom({ 
  roomId, 
  roomType, 
  showUserList = true,
  height = '600px' 
}: ChatRoomProps) {
  const { data: session } = useSession();
  const chatRoom = useChatRoom(roomId);
  const [showCommands, setShowCommands] = useState(false);
  const messageContainerRef = useRef<HTMLDivElement>(null);

  // Auto-scroll to bottom on new messages
  useEffect(() => {
    if (messageContainerRef.current) {
      const { scrollHeight, scrollTop, clientHeight } = messageContainerRef.current;
      const isNearBottom = scrollHeight - scrollTop - clientHeight < 100;
      
      if (isNearBottom) {
        messageContainerRef.current.scrollTop = scrollHeight;
      }
    }
  }, [chatRoom.messages]);

  if (!chatRoom.connected && !chatRoom.connecting) {
    return (
      <div className={styles.container}>
        <div className={styles.error}>
          <p>Unable to connect to chat server</p>
          <button onClick={chatRoom.connect}>Retry Connection</button>
        </div>
      </div>
    );
  }

  if (chatRoom.connecting) {
    return (
      <div className={styles.container}>
        <div className={styles.loading}>
          <div className={styles.spinner}></div>
          <p>Connecting to chat...</p>
        </div>
      </div>
    );
  }

  return (
    <div className={styles.container} style={{ height }}>
      <div className={styles.header}>
        <div className={styles.roomInfo}>
          <h3>{chatRoom.roomInfo?.roomName || 'Chat Room'}</h3>
          <span className={styles.roomType}>{roomType}</span>
        </div>
        <div className={styles.connectionStatus}>
          <span className={chatRoom.connected ? styles.online : styles.offline}>
            {chatRoom.connected ? '● Connected' : '○ Disconnected'}
          </span>
        </div>
      </div>

      <div className={styles.body}>
        <div className={styles.messagesSection}>
          <div 
            ref={messageContainerRef}
            className={styles.messageContainer}
          >
            <MessageList 
              messages={chatRoom.messages}
              currentUserId={parseInt(session?.user?.id as string)}
              onEdit={chatRoom.editMessage}
              onDelete={chatRoom.deleteMessage}
            />
            
            {chatRoom.typingUsers.length > 0 && (
              <div className={styles.typingIndicator}>
                {chatRoom.typingUsers.map(userId => {
                  const user = chatRoom.participants.find(p => p.userId === userId);
                  return user?.user?.name || 'Someone';
                }).join(', ')} {chatRoom.typingUsers.length === 1 ? 'is' : 'are'} typing...
              </div>
            )}
          </div>

          <MessageInput
            onSend={chatRoom.sendMessage}
            onTypingStart={chatRoom.startTyping}
            onTypingStop={chatRoom.stopTyping}
            showCommands={showCommands}
            onToggleCommands={() => setShowCommands(!showCommands)}
          />

          {showCommands && (
            <div className={styles.commandsHelp}>
              <h4>Available Commands:</h4>
              <ul>
                <li><code>/help</code> - Show all commands</li>
                <li><code>/clear</code> - Clear chat history</li>
                <li><code>/nick [name]</code> - Change nickname</li>
                <li><code>/color [color]</code> - Change name color</li>
                <li><code>/whoami</code> - Show your info</li>
                <li><code>/list</code> - List all users</li>
                <li><code>/report [userId] [reason]</code> - Report a user</li>
              </ul>
            </div>
          )}
        </div>

        {showUserList && (
          <div className={styles.userListSection}>
            <UserList 
              participants={chatRoom.participants}
              currentUserId={parseInt(session?.user?.id as string)}
            />
          </div>
        )}
      </div>

      {chatRoom.error && (
        <div className={styles.errorToast}>
          {chatRoom.error}
        </div>
      )}
    </div>
  );
}