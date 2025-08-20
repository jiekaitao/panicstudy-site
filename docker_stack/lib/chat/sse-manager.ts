// Server-Sent Events manager for real-time chat without Socket.io
import { NextRequest } from 'next/server';

export interface SSEClient {
  id: string;
  userId: number;
  roomId: number;
  controller: ReadableStreamDefaultController;
}

class SSEManager {
  private clients: Map<string, SSEClient> = new Map();
  private roomClients: Map<number, Set<string>> = new Map();

  addClient(client: SSEClient) {
    this.clients.set(client.id, client);
    
    // Add to room
    if (!this.roomClients.has(client.roomId)) {
      this.roomClients.set(client.roomId, new Set());
    }
    this.roomClients.get(client.roomId)!.add(client.id);
  }

  removeClient(clientId: string) {
    const client = this.clients.get(clientId);
    if (client) {
      // Remove from room
      const roomClients = this.roomClients.get(client.roomId);
      if (roomClients) {
        roomClients.delete(clientId);
        if (roomClients.size === 0) {
          this.roomClients.delete(client.roomId);
        }
      }
      
      this.clients.delete(clientId);
    }
  }

  sendToRoom(roomId: number, event: string, data: any) {
    const roomClients = this.roomClients.get(roomId);
    if (!roomClients) return;

    const message = `event: ${event}\ndata: ${JSON.stringify(data)}\n\n`;
    
    roomClients.forEach(clientId => {
      const client = this.clients.get(clientId);
      if (client) {
        try {
          const encoder = new TextEncoder();
          client.controller.enqueue(encoder.encode(message));
        } catch (error) {
          // Client disconnected, remove them
          this.removeClient(clientId);
        }
      }
    });
  }

  sendToUser(userId: number, event: string, data: any) {
    const message = `event: ${event}\ndata: ${JSON.stringify(data)}\n\n`;
    
    this.clients.forEach((client, clientId) => {
      if (client.userId === userId) {
        try {
          const encoder = new TextEncoder();
          client.controller.enqueue(encoder.encode(message));
        } catch (error) {
          this.removeClient(clientId);
        }
      }
    });
  }

  getRoomParticipants(roomId: number): number[] {
    const participants = new Set<number>();
    const roomClients = this.roomClients.get(roomId);
    
    if (roomClients) {
      roomClients.forEach(clientId => {
        const client = this.clients.get(clientId);
        if (client) {
          participants.add(client.userId);
        }
      });
    }
    
    return Array.from(participants);
  }
}

// Global instance
export const sseManager = new SSEManager();

// Helper to create SSE response
export function createSSEStream(
  request: NextRequest,
  userId: number,
  roomId: number
): Response {
  const clientId = `${userId}-${roomId}-${Date.now()}`;
  
  const stream = new ReadableStream({
    start(controller) {
      // Send initial connection event
      const encoder = new TextEncoder();
      controller.enqueue(encoder.encode('event: connected\ndata: {}\n\n'));
      
      // Add client to manager
      sseManager.addClient({
        id: clientId,
        userId,
        roomId,
        controller
      });
      
      // Send heartbeat every 30 seconds to keep connection alive
      const heartbeat = setInterval(() => {
        try {
          controller.enqueue(encoder.encode('event: heartbeat\ndata: {}\n\n'));
        } catch (error) {
          clearInterval(heartbeat);
        }
      }, 30000);
      
      // Clean up on close
      request.signal.addEventListener('abort', () => {
        clearInterval(heartbeat);
        sseManager.removeClient(clientId);
        controller.close();
      });
    }
  });

  return new Response(stream, {
    headers: {
      'Content-Type': 'text/event-stream',
      'Cache-Control': 'no-cache',
      'Connection': 'keep-alive',
    },
  });
}