'use client';

import { useState, useEffect } from 'react';
import { useRouter, useParams } from 'next/navigation';
import { useSession } from 'next-auth/react';
import FeedbackForm from '../../components/FeedbackForm';

interface SessionInfo {
  sessionId: number;
  type: string;
  subject?: string;
  tutor?: {
    name: string;
  };
  tutorMath?: {
    name: string;
  };
  tutorGrammar?: {
    name: string;
  };
  timeStamp: number;
  length: number;
  status: string;
  tuteeSurveyHash?: string;
}

export default function PostSessionFeedback() {
  const router = useRouter();
  const params = useParams();
  const { data: session, status } = useSession();
  const [loading, setLoading] = useState(true);
  const [sessionInfo, setSessionInfo] = useState<SessionInfo | null>(null);
  const [error, setError] = useState('');

  const sessionId = params.sessionId as string;

  useEffect(() => {
    if (status === 'unauthenticated') {
      router.push('/login');
    } else if (status === 'authenticated' && session?.user && sessionId) {
      fetchSessionInfo();
    }
  }, [status, session, router, sessionId]);

  const fetchSessionInfo = async () => {
    try {
      const response = await fetch(`/api/tutee/session/${sessionId}`);
      const data = await response.json();

      if (data.error) {
        setError(data.error);
      } else if (data.session) {
        // Check if session can be closed
        if (data.session.status !== 'active') {
          setError('This session has already been closed.');
        } else if (data.session.tuteeSurveyHash) {
          setError('You have already submitted feedback for this session.');
        } else {
          setSessionInfo(data.session);
        }
      }
    } catch (error) {
      console.error('Error fetching session:', error);
      setError('Failed to load session information.');
    } finally {
      setLoading(false);
    }
  };

  const handleSubmitFeedback = async (rating?: number, comment?: string) => {
    try {
      const response = await fetch('/api/tutee/feedback', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({
          sessionId: parseInt(sessionId),
          rating,
          comment
        }),
      });

      const data = await response.json();

      if (response.ok) {
        alert('Thank you! The session has been closed.');
        router.push('/c/tutee');
      } else {
        alert(data.error || 'Failed to submit feedback');
      }
    } catch (error) {
      console.error('Error submitting feedback:', error);
      alert('An error occurred while submitting feedback');
    }
  };

  if (loading) {
    return (
      <div className="min-h-screen flex items-center justify-center">
        <div className="text-lg">Loading...</div>
      </div>
    );
  }

  if (error) {
    return (
      <div className="min-h-screen bg-gray-50">
        <div className="bg-gradient-to-r from-red-600 to-red-800 text-white py-20 px-4 rounded-b-3xl">
          <div className="max-w-4xl mx-auto">
            <h1 className="text-4xl font-bold mb-4">Session Feedback Error</h1>
            <p className="text-red-100">Unable to process feedback for this session</p>
          </div>
        </div>
        <div className="max-w-4xl mx-auto px-4 py-8">
          <div className="bg-white rounded-lg shadow-lg p-8 text-center">
            <p className="text-red-600 text-lg mb-4">{error}</p>
            <button
              onClick={() => router.push('/c/tutee')}
              className="px-6 py-3 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors"
            >
              Return to Dashboard
            </button>
          </div>
        </div>
      </div>
    );
  }

  if (!sessionInfo) {
    return null;
  }

  return (
    <div className="min-h-screen bg-gray-50">
      {/* Hero Section */}
      <div className="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-20 px-4 rounded-b-3xl">
        <div className="max-w-4xl mx-auto">
          <h1 className="text-4xl font-bold mb-4">Subject Tutoring End Session</h1>
          <p className="text-blue-100">
            This page was opened in a separate tab. Please close this page after you fill out the form.
          </p>
        </div>
      </div>

      {/* Main Content */}
      <div className="max-w-4xl mx-auto px-4 py-8">
        <div className="bg-white rounded-lg shadow-lg p-8">
          <h2 className="text-2xl font-semibold mb-6">You completed a tutoring session!</h2>
          <p className="text-gray-600 mb-6">
            Please certify that the session was completed to close the session.
          </p>

          <FeedbackForm
            sessionInfo={sessionInfo}
            onSubmit={handleSubmitFeedback}
          />
        </div>
      </div>
    </div>
  );
}