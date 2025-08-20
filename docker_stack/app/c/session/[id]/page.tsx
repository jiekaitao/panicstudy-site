'use client';

import { useEffect } from 'react';
import { useParams, useRouter } from 'next/navigation';
import { useSession } from 'next-auth/react';
import Loading from '@/components/Loading';

export default function SessionRedirect() {
  const params = useParams();
  const router = useRouter();
  const { data: session, status } = useSession();

  useEffect(() => {
    if (status === 'loading') return;
    
    if (status === 'unauthenticated') {
      router.push('/login');
      return;
    }

    // Fetch session details to determine type
    const fetchSession = async () => {
      try {
        const response = await fetch(`/api/session/${params.id}`);
        
        if (!response.ok) {
          throw new Error('Failed to fetch session');
        }

        const data = await response.json();
        
        // Redirect based on session type
        if (data.session.type === 'SAT') {
          router.push(`/c/session/${params.id}/sat`);
        } else if (data.session.type === 'SUBJECT') {
          router.push(`/c/session/${params.id}/subject`);
        } else {
          throw new Error('Unknown session type');
        }
      } catch (error) {
        console.error('Error fetching session:', error);
        router.push('/portal');
      }
    };

    if (session) {
      fetchSession();
    }
  }, [session, status, params.id, router]);

  return <Loading />;
}