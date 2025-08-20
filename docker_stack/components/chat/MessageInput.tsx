'use client';

import { useState, useRef, useEffect } from 'react';
import styles from './MessageInput.module.css';

interface MessageInputProps {
  onSend: (message: string) => void;
  onTypingStart?: () => void;
  onTypingStop?: () => void;
  showCommands?: boolean;
  onToggleCommands?: () => void;
  maxLength?: number;
  placeholder?: string;
}

export default function MessageInput({
  onSend,
  onTypingStart,
  onTypingStop,
  showCommands,
  onToggleCommands,
  maxLength = 500,
  placeholder = 'Type a message...'
}: MessageInputProps) {
  const [message, setMessage] = useState('');
  const [isTyping, setIsTyping] = useState(false);
  const typingTimeoutRef = useRef<NodeJS.Timeout>();
  const inputRef = useRef<HTMLInputElement>(null);

  useEffect(() => {
    return () => {
      if (typingTimeoutRef.current) {
        clearTimeout(typingTimeoutRef.current);
      }
    };
  }, []);

  const handleTyping = (value: string) => {
    setMessage(value);

    // Handle typing indicators
    if (value && !isTyping) {
      setIsTyping(true);
      onTypingStart?.();
    }

    // Clear existing timeout
    if (typingTimeoutRef.current) {
      clearTimeout(typingTimeoutRef.current);
    }

    // Set new timeout
    if (value) {
      typingTimeoutRef.current = setTimeout(() => {
        setIsTyping(false);
        onTypingStop?.();
      }, 1000);
    } else {
      setIsTyping(false);
      onTypingStop?.();
    }
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    
    const trimmedMessage = message.trim();
    if (!trimmedMessage) return;

    onSend(trimmedMessage);
    setMessage('');
    setIsTyping(false);
    onTypingStop?.();
    
    // Keep focus on input
    inputRef.current?.focus();
  };

  const handleKeyDown = (e: React.KeyboardEvent) => {
    if (e.key === 'Enter' && !e.shiftKey) {
      e.preventDefault();
      handleSubmit(e);
    }
  };

  const isCommand = message.startsWith('/');

  return (
    <form onSubmit={handleSubmit} className={styles.container}>
      <div className={styles.inputWrapper}>
        {isCommand && (
          <span className={styles.commandIndicator}>Command Mode</span>
        )}
        
        <input
          ref={inputRef}
          type="text"
          value={message}
          onChange={(e) => handleTyping(e.target.value)}
          onKeyDown={handleKeyDown}
          placeholder={placeholder}
          maxLength={maxLength}
          className={`${styles.input} ${isCommand ? styles.commandInput : ''}`}
        />

        <div className={styles.actions}>
          <span className={styles.charCount}>
            {message.length}/{maxLength}
          </span>
          
          {onToggleCommands && (
            <button
              type="button"
              onClick={onToggleCommands}
              className={`${styles.commandButton} ${showCommands ? styles.active : ''}`}
              title="Show commands"
            >
              /
            </button>
          )}
          
          <button
            type="submit"
            disabled={!message.trim()}
            className={styles.sendButton}
          >
            Send
          </button>
        </div>
      </div>

      {isCommand && (
        <div className={styles.commandHint}>
          Press Enter to execute command or type /help for available commands
        </div>
      )}
    </form>
  );
}