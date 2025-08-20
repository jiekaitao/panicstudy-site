import { useEffect, useRef, useState, useCallback } from 'react';
import { io, Socket } from 'socket.io-client';
import { useSession } from 'next-auth/react';

interface UseSocketOptions {
  autoConnect?: boolean;
  reconnection?: boolean;
  reconnectionAttempts?: number;
  reconnectionDelay?: number;
}

interface SocketState {
  connected: boolean;
  connecting: boolean;
  error: string | null;
}

export function useSocket(options: UseSocketOptions = {}) {
  const { data: session } = useSession();
  const [state, setState] = useState<SocketState>({
    connected: false,
    connecting: false,
    error: null
  });
  
  const socketRef = useRef<Socket | null>(null);
  const reconnectTimeoutRef = useRef<NodeJS.Timeout>();

  const connect = useCallback(() => {
    if (!session?.user || socketRef.current?.connected) return;

    setState(prev => ({ ...prev, connecting: true, error: null }));

    const socket = io({
      path: '/api/socket/io',
      auth: {
        sessionToken: session.user.id // In production, use actual session token
      },
      reconnection: options.reconnection ?? true,
      reconnectionAttempts: options.reconnectionAttempts ?? 5,
      reconnectionDelay: options.reconnectionDelay ?? 1000,
    });

    socket.on('connect', () => {
      console.log('Socket connected');
      setState({ connected: true, connecting: false, error: null });
    });

    socket.on('disconnect', (reason) => {
      console.log('Socket disconnected:', reason);
      setState({ connected: false, connecting: false, error: reason });
    });

    socket.on('connect_error', (error) => {
      console.error('Socket connection error:', error.message);
      setState({ connected: false, connecting: false, error: error.message });
    });

    socket.on('error', (error) => {
      console.error('Socket error:', error);
      setState(prev => ({ ...prev, error: error.message }));
    });

    socketRef.current = socket;
    return socket;
  }, [session, options]);

  const disconnect = useCallback(() => {
    if (socketRef.current) {
      socketRef.current.disconnect();
      socketRef.current = null;
      setState({ connected: false, connecting: false, error: null });
    }
  }, []);

  const emit = useCallback((event: string, data?: any) => {
    if (!socketRef.current?.connected) {
      console.error('Socket not connected');
      return;
    }
    socketRef.current.emit(event, data);
  }, []);

  const on = useCallback((event: string, handler: (...args: any[]) => void) => {
    if (!socketRef.current) {
      console.error('Socket not initialized');
      return;
    }
    socketRef.current.on(event, handler);
  }, []);

  const off = useCallback((event: string, handler?: (...args: any[]) => void) => {
    if (!socketRef.current) return;
    
    if (handler) {
      socketRef.current.off(event, handler);
    } else {
      socketRef.current.off(event);
    }
  }, []);

  // Auto-connect when session is available
  useEffect(() => {
    if (options.autoConnect !== false && session?.user && !socketRef.current) {
      connect();
    }

    return () => {
      if (reconnectTimeoutRef.current) {
        clearTimeout(reconnectTimeoutRef.current);
      }
      disconnect();
    };
  }, [session, connect, disconnect, options.autoConnect]);

  return {
    socket: socketRef.current,
    connect,
    disconnect,
    emit,
    on,
    off,
    ...state
  };
}

// Hook for chat room functionality
export function useChatRoom(roomId: number | null) {
  const socket = useSocket();
  const [messages, setMessages] = useState<any[]>([]);
  const [participants, setParticipants] = useState<any[]>([]);
  const [typingUsers, setTypingUsers] = useState<Set<number>>(new Set());
  const [roomInfo, setRoomInfo] = useState<any>(null);
  const typingTimeoutsRef = useRef<Map<number, NodeJS.Timeout>>(new Map());

  // Join room
  useEffect(() => {
    if (!socket.connected || !roomId) return;

    socket.emit('room:join', { roomId });

    // Set up event listeners
    socket.on('room:joined', (data) => {
      setRoomInfo(data.room);
      // Load initial messages
      socket.emit('messages:load', { roomId, limit: 50 });
    });

    socket.on('messages:loaded', (data) => {
      if (data.roomId === roomId) {
        setMessages(data.messages);
      }
    });

    socket.on('message:new', (message) => {
      setMessages(prev => [...prev, message]);
    });

    socket.on('message:edited', (editedMessage) => {
      setMessages(prev => prev.map(msg => 
        msg.id === editedMessage.id ? editedMessage : msg
      ));
    });

    socket.on('message:deleted', ({ messageId }) => {
      setMessages(prev => prev.filter(msg => msg.id !== messageId));
    });

    socket.on('room:users', (data) => {
      if (data.roomId === roomId) {
        setParticipants(data.users);
      }
    });

    socket.on('user:joined', (data) => {
      setParticipants(prev => [...prev, data.participant]);
    });

    socket.on('user:left', (data) => {
      setParticipants(prev => prev.filter(p => p.userId !== data.userId));
    });

    socket.on('user:typing', (data) => {
      setTypingUsers(prev => new Set(prev).add(data.userId));
      
      // Clear existing timeout
      const existingTimeout = typingTimeoutsRef.current.get(data.userId);
      if (existingTimeout) clearTimeout(existingTimeout);
      
      // Set new timeout
      const timeout = setTimeout(() => {
        setTypingUsers(prev => {
          const newSet = new Set(prev);
          newSet.delete(data.userId);
          return newSet;
        });
        typingTimeoutsRef.current.delete(data.userId);
      }, 3000);
      
      typingTimeoutsRef.current.set(data.userId, timeout);
    });

    socket.on('user:stopped-typing', (data) => {
      setTypingUsers(prev => {
        const newSet = new Set(prev);
        newSet.delete(data.userId);
        return newSet;
      });
      
      const timeout = typingTimeoutsRef.current.get(data.userId);
      if (timeout) {
        clearTimeout(timeout);
        typingTimeoutsRef.current.delete(data.userId);
      }
    });

    return () => {
      socket.emit('room:leave', { roomId });
      socket.off('room:joined');
      socket.off('messages:loaded');
      socket.off('message:new');
      socket.off('message:edited');
      socket.off('message:deleted');
      socket.off('room:users');
      socket.off('user:joined');
      socket.off('user:left');
      socket.off('user:typing');
      socket.off('user:stopped-typing');
      
      // Clear all typing timeouts
      typingTimeoutsRef.current.forEach(timeout => clearTimeout(timeout));
      typingTimeoutsRef.current.clear();
    };
  }, [socket, roomId]);

  const sendMessage = useCallback((message: string) => {
    if (!socket.connected || !roomId) return;

    // Check if it's a command
    if (message.startsWith('/')) {
      const [command, ...args] = message.slice(1).split(' ');
      socket.emit('command:execute', { roomId, command, args });
    } else {
      socket.emit('message:send', { roomId, message });
    }
  }, [socket, roomId]);

  const editMessage = useCallback((messageId: number, newMessage: string) => {
    if (!socket.connected) return;
    socket.emit('message:edit', { messageId, newMessage });
  }, [socket]);

  const deleteMessage = useCallback((messageId: number) => {
    if (!socket.connected) return;
    socket.emit('message:delete', { messageId });
  }, [socket]);

  const startTyping = useCallback(() => {
    if (!socket.connected || !roomId) return;
    socket.emit('typing:start', { roomId });
  }, [socket, roomId]);

  const stopTyping = useCallback(() => {
    if (!socket.connected || !roomId) return;
    socket.emit('typing:stop', { roomId });
  }, [socket, roomId]);

  return {
    ...socket,
    messages,
    participants,
    typingUsers: Array.from(typingUsers),
    roomInfo,
    sendMessage,
    editMessage,
    deleteMessage,
    startTyping,
    stopTyping
  };
}