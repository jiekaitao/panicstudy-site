'use client';

import { useState, useEffect } from 'react';
import { useParams, useRouter } from 'next/navigation';
import { useSession } from 'next-auth/react';
import { useToast } from '@/hooks/useToast';
import SessionHeader from '@/app/c/session/components/SessionHeader';
import ChatRoom from '@/components/chat/ChatRoom';
import Loading from '@/components/Loading';

interface SessionData {
  sessionId: number;
  type: string;
  status: string;
  chatRoomId: number | null;
}

export default function SessionGroupChat() {
  const params = useParams();
  const router = useRouter();
  const { data: session, status } = useSession();
  const { showToast } = useToast();
  const [sessionData, setSessionData] = useState<SessionData | null>(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    if (status === 'loading') return;
    
    if (status === 'unauthenticated') {
      router.push('/login');
      return;
    }

    fetchSession();
  }, [session, status, params.id]);

  const fetchSession = async () => {
    try {
      const response = await fetch(`/api/session/${params.id}`);
      
      if (!response.ok) {
        throw new Error('Failed to fetch session');
      }

      const data = await response.json();
      
      // Verify user is involved in this session
      const isInvolved = 
        data.session.idTutee === parseInt(session?.user?.id as string) ||
        data.session.idTutor === parseInt(session?.user?.id as string) ||
        data.session.idTutorMath === parseInt(session?.user?.id as string) ||
        data.session.idTutorGrammar === parseInt(session?.user?.id as string);

      if (!isInvolved) {
        showToast('You are not authorized to view this chat', 'error');
        router.push('/portal');
        return;
      }

      // Get or create chat room for this session
      const chatRoomResponse = await fetch(`/api/session/${params.id}/chat/room`, {
        method: 'POST'
      });

      if (!chatRoomResponse.ok) {
        throw new Error('Failed to create/get chat room');
      }

      const chatRoomData = await chatRoomResponse.json();

      setSessionData({
        sessionId: data.session.sessionId,
        type: data.session.type,
        status: data.session.status,
        chatRoomId: chatRoomData.roomId
      });
    } catch (error) {
      console.error('Error fetching session:', error);
      showToast('Failed to load session', 'error');
      router.push('/portal');
    } finally {
      setLoading(false);
    }
  };

  if (loading || !sessionData || !sessionData.chatRoomId) {
    return <Loading />;
  }

  return (
    <>
      <SessionHeader 
        title="Tutoring Session Chat" 
        sessionType={sessionData.type as 'SAT' | 'SUBJECT'}
      />

      <section className="site-section">
        <div className="container">
          <ChatRoom 
            roomId={sessionData.chatRoomId}
            roomType="session"
            height="600px"
          />
        </div>
      </section>
    </>
  );
}