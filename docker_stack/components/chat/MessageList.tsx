'use client';

import { useState } from 'react';
import { formatDistanceToNow } from 'date-fns';
import styles from './MessageList.module.css';

interface Message {
  id: number;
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
  editedAt?: string;
  created_at: string;
}

interface MessageListProps {
  messages: Message[];
  currentUserId: number;
  onEdit?: (messageId: number, newMessage: string) => void;
  onDelete?: (messageId: number) => void;
}

export default function MessageList({ 
  messages, 
  currentUserId,
  onEdit,
  onDelete 
}: MessageListProps) {
  const [editingId, setEditingId] = useState<number | null>(null);
  const [editText, setEditText] = useState('');

  const handleStartEdit = (message: Message) => {
    setEditingId(message.id);
    setEditText(message.message);
  };

  const handleSaveEdit = () => {
    if (editingId && onEdit && editText.trim()) {
      onEdit(editingId, editText);
      setEditingId(null);
      setEditText('');
    }
  };

  const handleCancelEdit = () => {
    setEditingId(null);
    setEditText('');
  };

  const renderMessage = (message: Message) => {
    const isOwnMessage = message.userId === currentUserId;
    const displayName = message.nickname || message.user.name || message.user.username;
    
    switch (message.messageType) {
      case 'system':
        return (
          <div key={message.id} className={styles.systemMessage}>
            <span className={styles.systemIcon}>ℹ️</span>
            {message.message}
          </div>
        );

      case 'announcement':
        return (
          <div key={message.id} className={styles.announcement}>
            <span className={styles.announcementIcon}>📢</span>
            <strong>Announcement:</strong> {message.message}
          </div>
        );

      case 'command':
        return (
          <div key={message.id} className={styles.commandResult}>
            <pre>{message.message}</pre>
          </div>
        );

      default:
        return (
          <div 
            key={message.id} 
            className={`${styles.message} ${isOwnMessage ? styles.ownMessage : ''}`}
          >
            <div className={styles.messageHeader}>
              <span 
                className={styles.username}
                style={{ color: message.color || (message.role === 'admin' ? 'red' : 'inherit') }}
              >
                {displayName}
                {message.role === 'admin' && <span className={styles.adminBadge}>ADMIN</span>}
                {message.role === 'moderator' && <span className={styles.modBadge}>MOD</span>}
              </span>
              <span className={styles.timestamp}>
                {formatDistanceToNow(new Date(message.created_at), { addSuffix: true })}
              </span>
            </div>

            {editingId === message.id ? (
              <div className={styles.editForm}>
                <input
                  type="text"
                  value={editText}
                  onChange={(e) => setEditText(e.target.value)}
                  className={styles.editInput}
                  onKeyDown={(e) => {
                    if (e.key === 'Enter') handleSaveEdit();
                    if (e.key === 'Escape') handleCancelEdit();
                  }}
                  autoFocus
                />
                <div className={styles.editActions}>
                  <button onClick={handleSaveEdit} className={styles.saveButton}>
                    Save
                  </button>
                  <button onClick={handleCancelEdit} className={styles.cancelButton}>
                    Cancel
                  </button>
                </div>
              </div>
            ) : (
              <>
                <div className={styles.messageContent}>
                  {message.message}
                  {message.isEdited && <span className={styles.editedTag}>(edited)</span>}
                </div>

                {isOwnMessage && (
                  <div className={styles.messageActions}>
                    <button 
                      onClick={() => handleStartEdit(message)}
                      className={styles.actionButton}
                      title="Edit message"
                    >
                      ✏️
                    </button>
                    <button 
                      onClick={() => onDelete?.(message.id)}
                      className={styles.actionButton}
                      title="Delete message"
                    >
                      🗑️
                    </button>
                  </div>
                )}
              </>
            )}
          </div>
        );
    }
  };

  if (messages.length === 0) {
    return (
      <div className={styles.emptyState}>
        <p>No messages yet. Start the conversation!</p>
      </div>
    );
  }

  return (
    <div className={styles.messageList}>
      {messages.map(renderMessage)}
    </div>
  );
}