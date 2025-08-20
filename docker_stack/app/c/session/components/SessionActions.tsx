'use client';

import { useState } from 'react';
import { useRouter } from 'next/navigation';
import { useToast } from '@/hooks/useToast';

interface SessionActionsProps {
  sessionId: number;
  sessionType: 'SAT' | 'SUBJECT';
  isPspAvailable?: boolean;
}

export default function SessionActions({ 
  sessionId, 
  sessionType,
  isPspAvailable = false 
}: SessionActionsProps) {
  const [isChecked, setIsChecked] = useState(false);
  const [isCancelling, setIsCancelling] = useState(false);
  const router = useRouter();
  const { showToast } = useToast();

  const handleCancel = async () => {
    if (!isChecked) return;

    setIsCancelling(true);
    try {
      const response = await fetch(`/api/session/${sessionId}/cancel`, {
        method: 'POST',
      });

      if (!response.ok) {
        throw new Error('Failed to cancel session');
      }

      showToast('Session successfully cancelled.', 'success');
      router.push('/portal');
    } catch (error) {
      console.error('Error cancelling session:', error);
      showToast('Failed to cancel session. Please try again.', 'error');
    } finally {
      setIsCancelling(false);
    }
  };

  return (
    <div className="col-lg-4">
      <div 
        className="border border-secondary rounded p-4"
        style={{ borderStyle: 'dashed' }}
      >
        {isPspAvailable && sessionType === 'SAT' && (
          <>
            <hr />
            <h6 className="text-center mb-3">
              <strong>Access PSP Manager</strong>
            </h6>
            <hr />
            <div className="text-center mb-4">
              <button
                onClick={() => router.push(`/c/psp/${sessionId}/manage`)}
                className="btn btn-success"
                style={{ 
                  backgroundColor: 'darkgreen',
                  minWidth: '120px',
                  height: '50px'
                }}
              >
                Access PSP Manager
              </button>
            </div>
          </>
        )}

        <hr />
        <h6 className="text-center mb-3">
          <strong>Cancel Tutoring Session</strong>
        </h6>
        <hr />
        
        <div className="form-check mb-3">
          <input
            type="checkbox"
            className="form-check-input"
            id="cancelCheck"
            checked={isChecked}
            onChange={(e) => setIsChecked(e.target.checked)}
          />
          <label className="form-check-label text-muted" htmlFor="cancelCheck">
            <em>
              I understand that, by cancelling my tutoring session, 
              I will not receive any community service hours.
            </em>
          </label>
        </div>

        <div className="text-center">
          <button
            onClick={handleCancel}
            disabled={!isChecked || isCancelling}
            className="btn btn-danger"
            style={{ 
              minWidth: '120px',
              height: '50px',
              opacity: isChecked ? 1 : 0.3,
              cursor: isChecked ? 'pointer' : 'not-allowed'
            }}
          >
            {isCancelling ? 'Cancelling...' : 'Cancel Session'}
          </button>
        </div>
      </div>
    </div>
  );
}