'use client';

import { useState, useEffect } from 'react';
import { useRouter } from 'next/navigation';
import { useSession } from 'next-auth/react';
import { useToast } from '@/hooks/useToast';
import ChatRoom from '@/components/chat/ChatRoom';
import Loading from '@/components/Loading';

interface ClubData {
  id: number;
  clubSchool: string;
  sepEnabled: boolean;
}

export default function ClubChatRoom() {
  const router = useRouter();
  const { data: session, status } = useSession();
  const { showToast } = useToast();
  const [clubData, setClubData] = useState<ClubData | null>(null);
  const [chatRoomId, setChatRoomId] = useState<number | null>(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    if (status === 'loading') return;
    
    if (status === 'unauthenticated') {
      router.push('/login');
      return;
    }

    fetchClubAndChatRoom();
  }, [session, status]);

  const fetchClubAndChatRoom = async () => {
    try {
      // Get user's club information
      const userResponse = await fetch('/api/user/profile');
      
      if (!userResponse.ok) {
        throw new Error('Failed to fetch user data');
      }

      const userData = await userResponse.json();
      
      if (!userData.clubId) {
        showToast('You must be in a club to access the club chatroom', 'error');
        router.push('/portal');
        return;
      }

      // Check if club has chat enabled
      const clubResponse = await fetch(`/api/club/${userData.clubId}`);
      
      if (!clubResponse.ok) {
        throw new Error('Failed to fetch club data');
      }

      const club = await clubResponse.json();
      
      if (!club.sepEnabled) {
        showToast('Club chat is not enabled for your club', 'error');
        router.push('/portal');
        return;
      }

      setClubData(club);

      // Get or create chat room for the club
      const chatRoomResponse = await fetch(`/api/club/${userData.clubId}/chat/room`, {
        method: 'POST'
      });

      if (!chatRoomResponse.ok) {
        throw new Error('Failed to create/get chat room');
      }

      const chatRoomData = await chatRoomResponse.json();
      setChatRoomId(chatRoomData.roomId);

    } catch (error) {
      console.error('Error:', error);
      showToast('Failed to load club chatroom', 'error');
      router.push('/portal');
    } finally {
      setLoading(false);
    }
  };

  if (loading || !clubData || !chatRoomId) {
    return <Loading />;
  }

  return (
    <>
      {/* Header */}
      <section 
        className="section-hero inner-page bg-image" 
        style={{
          backgroundImage: "url('/images/portal-bottom-row-bg.jpeg')",
          backgroundColor: '#48494a',
          backgroundBlendMode: 'multiply',
          borderBottomRightRadius: '120px',
          borderBottomLeftRadius: '120px'
        }}
      >
        <div className="container">
          <div className="row">
            <div className="col-md-7">
              <h1 className="text-white font-weight-bold">Club Space</h1>
              <div className="custom-breadcrumbs">
                <a href="/portal">Portal</a> 
                <span className="mx-2 text-white">/</span>
                <span className="text-white"><strong>Club Space</strong></span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section className="site-section">
        <div className="container">
          <div className="row">
            <div className="col-12">
              <h2 className="mb-4">{clubData.clubSchool} Chat Room</h2>
              
              <ChatRoom 
                roomId={chatRoomId}
                roomType="club"
                height="700px"
                showUserList={true}
              />

              <div className="mt-4 p-4 bg-light rounded">
                <h4>Chat Guidelines</h4>
                <ul>
                  <li>Be respectful to all members</li>
                  <li>No sharing of sensitive or forbidden content</li>
                  <li>Do not use during class hours</li>
                  <li>Report any inappropriate behavior using /report command</li>
                  <li>Type /help to see available commands</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </section>
    </>
  );
}