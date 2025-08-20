'use client';

import { useState, useEffect } from 'react';
import { useParams, useRouter } from 'next/navigation';
import { useSession } from 'next-auth/react';
import { useToast } from '@/hooks/useToast';
import SessionHeader from '@/app/c/session/components/SessionHeader';
import TutorInfo from '@/app/c/session/components/TutorInfo';
import TuteeList from '@/app/c/session/components/TuteeList';
import SessionActions from '@/app/c/session/components/SessionActions';
import Loading from '@/components/Loading';

interface SessionData {
  sessionId: number;
  type: string;
  idTutorMath?: number | null;
  idTutorGrammar?: number | null;
  idTutee: number;
  agreedTime?: number | null;
  length?: number | null;
  zoomInfo?: string | null;
  status: string;
  tutorMath?: any;
  tutorGrammar?: any;
  tutee?: any;
  tutees?: any[];
  club?: any;
}

export default function ManageSATSession() {
  const params = useParams();
  const router = useRouter();
  const { data: session, status } = useSession();
  const { showToast } = useToast();
  const [sessionData, setSessionData] = useState<SessionData | null>(null);
  const [loading, setLoading] = useState(true);
  const [location, setLocation] = useState('');
  const [dateTime, setDateTime] = useState('');
  const [isSaving, setIsSaving] = useState(false);
  const [firstVisit, setFirstVisit] = useState(true);

  useEffect(() => {
    if (status === 'loading') return;
    
    if (status === 'unauthenticated') {
      router.push('/login');
      return;
    }

    fetchSession();
  }, [session, status, params.id]);

  useEffect(() => {
    if (firstVisit && sessionData) {
      showToast(
        "If you haven't done so already, please make sure that you have communicated with your tutees and tutor counterpart. Set the session's agreed-upon date and time ASAP!",
        'info',
        28000
      );
      setFirstVisit(false);
    }
  }, [sessionData, firstVisit]);

  const fetchSession = async () => {
    try {
      const response = await fetch(`/api/session/${params.id}`);
      
      if (!response.ok) {
        throw new Error('Failed to fetch session');
      }

      const data = await response.json();
      
      if (data.session.type !== 'SAT') {
        router.push(`/c/session/${params.id}/subject`);
        return;
      }

      // Check if user is an active SAT tutor
      const isTutor = 
        data.session.idTutorMath === session?.user?.id ||
        data.session.idTutorGrammar === session?.user?.id;

      if (!isTutor) {
        showToast('You are not authorized to manage this session', 'error');
        router.push('/portal');
        return;
      }

      setSessionData(data.session);
      setLocation(data.session.zoomInfo || '');
      
      if (data.session.agreedTime) {
        const date = new Date(data.session.agreedTime * 1000);
        const formattedDate = date.toISOString().slice(0, 16);
        setDateTime(formattedDate);
      }
    } catch (error) {
      console.error('Error fetching session:', error);
      showToast('Failed to load session', 'error');
      router.push('/portal');
    } finally {
      setLoading(false);
    }
  };

  const handleSave = async (e: React.FormEvent) => {
    e.preventDefault();
    setIsSaving(true);

    try {
      const response = await fetch(`/api/session/${params.id}/update`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({
          location,
          agreedTime: dateTime ? new Date(dateTime).getTime() / 1000 : null,
        }),
      });

      if (!response.ok) {
        throw new Error('Failed to save session');
      }

      showToast('Session information saved successfully', 'success');
      await fetchSession();
    } catch (error) {
      console.error('Error saving session:', error);
      showToast('Failed to save session information', 'error');
    } finally {
      setIsSaving(false);
    }
  };

  if (loading || !sessionData) {
    return <Loading />;
  }

  return (
    <>
      <SessionHeader 
        title="Manage SAT Tutoring Session" 
        sessionType="SAT"
      />

      <section className="site-section" style={{ marginTop: '-100px' }}>
        <div className="container">
          <div className="row">
            <div className="col-lg-8">
              <div className="alert alert-warning mb-4">
                <i className="fa-solid fa-triangle-exclamation text-warning"></i>
                {' '}Please <u>remember</u> to save the tutoring session's settings!
              </div>

              <form onSubmit={handleSave}>
                <button
                  type="submit"
                  disabled={isSaving}
                  className="btn btn-primary mb-4"
                  style={{
                    position: 'relative',
                    zIndex: 10
                  }}
                >
                  <i className="fas fa-save me-2"></i>
                  {isSaving ? 'Saving...' : 'Save Information'}
                </button>

                <div className="mb-4">
                  <label htmlFor="location" className="form-label">
                    Tutoring Session Location / Virtual Meeting Link 
                    <span className="text-danger"> *</span>
                  </label>
                  <textarea
                    id="location"
                    className="form-control"
                    rows={2}
                    value={location}
                    onChange={(e) => setLocation(e.target.value)}
                    placeholder="Ex. At the library"
                    maxLength={500}
                    required
                    style={{ maxWidth: '600px' }}
                  />
                </div>

                <div className="mb-4">
                  <label htmlFor="dateTime" className="form-label">
                    Date and Time 
                    <span className="text-danger"> *</span>
                  </label>
                  <input
                    type="datetime-local"
                    id="dateTime"
                    className="form-control"
                    value={dateTime}
                    onChange={(e) => setDateTime(e.target.value)}
                    required
                    style={{ maxWidth: '300px' }}
                  />
                </div>
              </form>
            </div>

            <SessionActions 
              sessionId={sessionData.sessionId}
              sessionType="SAT"
              isPspAvailable={true}
            />
          </div>

          <div className="row mt-5">
            <div className="col-12">
              <TutorInfo
                sessionType="SAT"
                tutorMath={sessionData.tutorMath}
                tutorGrammar={sessionData.tutorGrammar}
                sessionId={sessionData.sessionId}
              />
            </div>
          </div>

          {sessionData.tutees && sessionData.tutees.length > 0 && (
            <div className="row mt-4">
              <div className="col-12">
                <TuteeList 
                  tutees={sessionData.tutees} 
                  showScores={true}
                />
              </div>
            </div>
          )}
        </div>
      </section>
    </>
  );
}