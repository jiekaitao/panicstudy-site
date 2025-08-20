'use client';

import { useEffect } from 'react';
import { useParams, useRouter } from 'next/navigation';
import { useSession } from 'next-auth/react';
import { useToast } from '@/hooks/useToast';
import Loading from '@/components/Loading';

export default function CancelSession() {
  const params = useParams();
  const router = useRouter();
  const { data: session, status } = useSession();
  const { showToast } = useToast();

  useEffect(() => {
    if (status === 'loading') return;
    
    if (status === 'unauthenticated') {
      router.push('/login');
      return;
    }

    cancelSession();
  }, [session, status, params.id]);

  const cancelSession = async () => {
    try {
      const response = await fetch(`/api/session/${params.id}/cancel`, {
        method: 'POST',
      });

      if (!response.ok) {
        const error = await response.json();
        throw new Error(error.error || 'Failed to cancel session');
      }

      showToast('Session successfully cancelled.', 'success');
      router.push('/portal');
    } catch (error: any) {
      console.error('Error cancelling session:', error);
      showToast(error.message || 'Failed to cancel session', 'error');
      router.push('/portal');
    }
  };

  return <Loading />;
}