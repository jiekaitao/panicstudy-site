'use client';

import { useState, useEffect, useRef } from 'react';
import { useSession } from 'next-auth/react';

interface Message {
  id: string;
  username: string;
  text: string;
  timestamp: number;
  isTutor?: boolean;
}

interface SessionChatProps {
  sessionId: number;
}

export default function SessionChat({ sessionId }: SessionChatProps) {
  const { data: session } = useSession();
  const [messages, setMessages] = useState<Message[]>([]);
  const [newMessage, setNewMessage] = useState('');
  const [isLoading, setIsLoading] = useState(false);
  const chatBoxRef = useRef<HTMLDivElement>(null);
  const intervalRef = useRef<NodeJS.Timeout | null>(null);

  useEffect(() => {
    // Load initial messages
    loadMessages();

    // Set up polling interval
    intervalRef.current = setInterval(loadMessages, 2000);

    return () => {
      if (intervalRef.current) {
        clearInterval(intervalRef.current);
      }
    };
  }, [sessionId]);

  useEffect(() => {
    // Auto-scroll to bottom when new messages arrive
    if (chatBoxRef.current) {
      const { scrollHeight, clientHeight, scrollTop } = chatBoxRef.current;
      const isNearBottom = scrollHeight - (scrollTop + clientHeight) < 100;
      
      if (isNearBottom) {
        chatBoxRef.current.scrollTop = scrollHeight;
      }
    }
  }, [messages]);

  const loadMessages = async () => {
    try {
      const response = await fetch(`/api/session/${sessionId}/chat`);
      if (response.ok) {
        const data = await response.json();
        setMessages(data.messages);
      }
    } catch (error) {
      console.error('Error loading messages:', error);
    }
  };

  const sendMessage = async (e: React.FormEvent) => {
    e.preventDefault();
    
    if (!newMessage.trim() || isLoading) return;

    setIsLoading(true);
    
    try {
      const response = await fetch(`/api/session/${sessionId}/chat`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({ 
          text: newMessage.trim() 
        }),
      });

      if (response.ok) {
        setNewMessage('');
        await loadMessages();
      }
    } catch (error) {
      console.error('Error sending message:', error);
    } finally {
      setIsLoading(false);
    }
  };

  const handleCommand = (text: string) => {
    if (text === '/clear') {
      // Clear chat command
      return true;
    }
    return false;
  };

  return (
    <div className="chat-container">
      <style jsx>{`
        .chat-container {
          max-width: 1200px;
          margin: 0 auto;
        }

        .chat-wrapper {
          background: #EBF4FB;
          border: 1px solid #ACD8F0;
          border-radius: 15px;
          padding-bottom: 25px;
        }

        .chat-header {
          padding: 20px;
          border-bottom: 1px solid #ACD8F0;
        }

        .chat-box {
          height: 500px;
          overflow-y: auto;
          background: white;
          margin: 20px;
          padding: 15px;
          border: 1px solid #ACD8F0;
          border-radius: 15px;
        }

        .message {
          margin-bottom: 10px;
          padding: 8px 12px;
          border-radius: 8px;
          background: #f8f9fa;
        }

        .message.tutor {
          background: #e3f2fd;
        }

        .message-header {
          display: flex;
          align-items: center;
          gap: 10px;
          margin-bottom: 5px;
        }

        .username {
          font-weight: bold;
          color: #333;
        }

        .timestamp {
          font-size: 0.85em;
          color: #666;
        }

        .tutor-badge {
          background: #2196F3;
          color: white;
          font-size: 0.75em;
          padding: 2px 6px;
          border-radius: 4px;
        }

        .message-text {
          color: #333;
          word-wrap: break-word;
        }

        .chat-form {
          display: flex;
          gap: 10px;
          padding: 0 20px;
        }

        .chat-input {
          flex: 1;
          padding: 10px;
          border: 1px solid #ACD8F0;
          border-radius: 15px;
          font-size: 16px;
        }

        .send-button {
          padding: 10px 20px;
          background: #20b2aa;
          color: white;
          border: none;
          border-radius: 15px;
          cursor: pointer;
          transition: all 0.3s;
        }

        .send-button:hover {
          background: #1a9a92;
          transform: translateY(-2px);
        }

        .send-button:disabled {
          opacity: 0.6;
          cursor: not-allowed;
        }

        .loading-spinner {
          display: inline-block;
          width: 16px;
          height: 16px;
          border: 2px solid #f3f3f3;
          border-top: 2px solid #3498db;
          border-radius: 50%;
          animation: spin 0.5s linear infinite;
        }

        @keyframes spin {
          0% { transform: rotate(0deg); }
          100% { transform: rotate(360deg); }
        }
      `}</style>

      <div className="chat-wrapper">
        <div className="chat-header">
          <p className="mb-0">
            <strong>Welcome, {session?.user?.name || 'User'}</strong>
          </p>
        </div>

        <div className="chat-box" ref={chatBoxRef}>
          {messages.length === 0 ? (
            <div className="text-center text-muted py-5">
              <p>No messages yet. Start the conversation!</p>
              <p className="small">Use /clear to clear the chat</p>
            </div>
          ) : (
            messages.map((message) => (
              <div 
                key={message.id} 
                className={`message ${message.isTutor ? 'tutor' : ''}`}
              >
                <div className="message-header">
                  <span className="username">{message.username}</span>
                  {message.isTutor && (
                    <span className="tutor-badge">TUTOR</span>
                  )}
                  <span className="timestamp">
                    {new Date(message.timestamp).toLocaleTimeString()}
                  </span>
                </div>
                <div className="message-text">{message.text}</div>
              </div>
            ))
          )}
        </div>

        <form onSubmit={sendMessage} className="chat-form">
          <input
            type="text"
            value={newMessage}
            onChange={(e) => setNewMessage(e.target.value)}
            placeholder="Type a message..."
            className="chat-input"
            maxLength={500}
            disabled={isLoading}
          />
          <button 
            type="submit" 
            className="send-button"
            disabled={isLoading || !newMessage.trim()}
          >
            {isLoading ? (
              <span className="loading-spinner"></span>
            ) : (
              'Send'
            )}
          </button>
        </form>
      </div>
    </div>
  );
}