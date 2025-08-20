'use client';

import { useState, useEffect } from 'react';
import { useParams, useRouter } from 'next/navigation';
import { useSession } from 'next-auth/react';
import { useToast } from '@/hooks/useToast';
import SessionHeader from '@/app/c/session/components/SessionHeader';
import TutorInfo from '@/app/c/session/components/TutorInfo';
import TuteeList from '@/app/c/session/components/TuteeList';
import Loading from '@/components/Loading';
import Link from 'next/link';

interface SessionData {
  sessionId: number;
  type: string;
  idTutor?: number | null;
  idTutorMath?: number | null;
  idTutorGrammar?: number | null;
  idTutee?: number | null;
  idTuteeArray?: any[];
  agreedTime?: number | null;
  agreedLength?: number | null;
  length?: number | null;
  zoomInfo?: string | null;
  status: string;
  subject?: string | null;
  subjectDesc?: string | null;
  subjectFile?: string | null;
  tutor?: any;
  tutorMath?: any;
  tutorGrammar?: any;
  tutee?: any;
  tutees?: any[];
  club?: any;
}

export default function SessionInfo() {
  const params = useParams();
  const router = useRouter();
  const { data: session, status } = useSession();
  const { showToast } = useToast();
  const [sessionData, setSessionData] = useState<SessionData | null>(null);
  const [loading, setLoading] = useState(true);
  const [subjects, setSubjects] = useState<any[]>([]);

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
      setSessionData(data.session);

      // Fetch club subjects if it's a subject session
      if (data.session.type === 'SUBJECT' && data.session.club?.subjectsList) {
        try {
          const subjectsList = JSON.parse(data.session.club.subjectsList);
          setSubjects(subjectsList);
        } catch (e) {
          console.error('Failed to parse subjects list');
        }
      }
    } catch (error) {
      console.error('Error fetching session:', error);
      showToast('Failed to load session', 'error');
      router.push('/portal');
    } finally {
      setLoading(false);
    }
  };

  const formatZoomInfo = (zoomInfo: string | null) => {
    if (!zoomInfo) return null;
    
    // Convert URLs to links
    const urlRegex = /(https?:\/\/[^\s]+)/g;
    return zoomInfo.replace(urlRegex, '<a href="$1" target="_blank" rel="noopener noreferrer">$1</a>');
  };

  if (loading || !sessionData) {
    return <Loading />;
  }

  const isTutor = sessionData.idTutor === session?.user?.id ||
    sessionData.idTutorMath === session?.user?.id ||
    sessionData.idTutorGrammar === session?.user?.id;

  const title = sessionData.type === 'SAT' 
    ? 'SAT Tutoring Session Info' 
    : 'Subject Tutoring Session Info';

  return (
    <>
      <SessionHeader title={title} sessionType={sessionData.type as 'SAT' | 'SUBJECT'} />

      <section className="site-section">
        <div className="container">
          <div className="row justify-content-center">
            <div className="col-lg-12">
              <div className="bg-light rounded p-5 mb-5">
                <div className="row">
                  <div className="col-lg-6">
                    <h3 className="text-center mb-4">
                      Virtual Meeting Link / Physical Location
                    </h3>
                    <div className="text-center">
                      {sessionData.zoomInfo ? (
                        <p 
                          dangerouslySetInnerHTML={{ 
                            __html: formatZoomInfo(sessionData.zoomInfo) || '' 
                          }}
                        />
                      ) : (
                        <p className="text-danger">
                          Your peer tutor has not uploaded the Zoom link or physical location yet.
                        </p>
                      )}
                    </div>
                  </div>
                  <div className="col-lg-6">
                    <div className="bg-white p-4 rounded">
                      <h5 className="mb-3">
                        What to do if you haven't got your meeting info yet?
                      </h5>
                      <hr />
                      <ol className="mb-0">
                        <li className="mb-2">
                          Please wait up to 24 hours since the session creation for your tutors to upload the virtual meeting link or physical location.
                        </li>
                        <li className="mb-2">
                          Use the session chat to discuss day, time, and location.
                        </li>
                        <li>
                          If that doesn't work, then email your school admins.
                        </li>
                      </ol>
                    </div>
                  </div>
                </div>
              </div>

              {sessionData.type === 'SAT' ? (
                <TutorInfo
                  sessionType="SAT"
                  tutorMath={sessionData.tutorMath}
                  tutorGrammar={sessionData.tutorGrammar}
                  sessionId={sessionData.sessionId}
                />
              ) : (
                <TutorInfo
                  sessionType="SUBJECT"
                  tutor={sessionData.tutor}
                  sessionId={sessionData.sessionId}
                />
              )}

              <hr className="my-4" />

              <h5 className="mb-3"><strong>Your Session's General Information</strong></h5>
              <div className="table-responsive mb-4">
                <table className="table table-bordered">
                  <thead className="bg-light">
                    <tr>
                      <th style={{ width: sessionData.type === 'SAT' ? '60%' : '40%' }}>
                        Session's Agreed-Upon Time
                      </th>
                      <th style={{ width: '20%' }}>Session Length</th>
                      {sessionData.type === 'SAT' ? (
                        <th style={{ width: '20%' }}>Tutee Count</th>
                      ) : (
                        <>
                          <th style={{ width: '20%' }}>Tutee Name</th>
                          <th style={{ width: '20%' }}>Tutor Name</th>
                        </>
                      )}
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>
                        {sessionData.agreedTime ? (
                          new Date(sessionData.agreedTime * 1000).toLocaleString()
                        ) : (
                          <span>
                            <span className="text-muted">n/a</span> (Not set yet)
                          </span>
                        )}
                      </td>
                      <td>
                        {sessionData.type === 'SAT' ? (
                          `${sessionData.length || 'N/A'} Minutes`
                        ) : (
                          sessionData.agreedLength ? (
                            `${sessionData.agreedLength} Minutes`
                          ) : (
                            <span>
                              <span className="text-muted">n/a</span> (Not set yet)
                            </span>
                          )
                        )}
                      </td>
                      {sessionData.type === 'SAT' ? (
                        <td>
                          <strong className="text-primary">
                            {sessionData.tutees?.length || 0}
                          </strong>
                        </td>
                      ) : (
                        <>
                          <td>
                            <strong>{sessionData.tutee?.name || 'N/A'}</strong>
                          </td>
                          <td>
                            <strong>{sessionData.tutor?.name || 'N/A'}</strong>
                          </td>
                        </>
                      )}
                    </tr>
                  </tbody>
                </table>
              </div>

              {sessionData.type === 'SUBJECT' && (sessionData.subjectDesc || sessionData.subjectFile) && (
                <>
                  <hr className="my-4" />
                  <h5 className="mb-3"><strong>Subject Information</strong></h5>
                  <div className="table-responsive mb-4">
                    <table className="table table-bordered">
                      <thead className="bg-light">
                        <tr>
                          <th style={{ width: sessionData.subjectFile ? '50%' : '60%' }}>
                            Subject Being Tutored
                          </th>
                          {sessionData.subjectDesc && (
                            <th style={{ width: sessionData.subjectFile ? '30%' : '40%' }}>
                              Topic Description
                            </th>
                          )}
                          {sessionData.subjectFile && sessionData.subjectFile !== 'none' && (
                            <th style={{ width: '20%' }}>Worksheet</th>
                          )}
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td>
                            <strong>
                              {sessionData.subject && subjects[sessionData.subject]?.S || 'N/A'}
                            </strong>
                          </td>
                          {sessionData.subjectDesc && (
                            <td>
                              <strong>{sessionData.subjectDesc}</strong>
                            </td>
                          )}
                          {sessionData.subjectFile && sessionData.subjectFile !== 'none' && (
                            <td>
                              <a 
                                href={sessionData.subjectFile} 
                                target="_blank" 
                                rel="noopener noreferrer"
                              >
                                Open File <i className="fa-solid fa-up-right-from-square ms-1"></i>
                              </a>
                            </td>
                          )}
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </>
              )}

              {sessionData.type === 'SAT' && isTutor && sessionData.tutees && (
                <TuteeList 
                  tutees={sessionData.tutees} 
                  showScores={true}
                />
              )}

              <hr className="my-4" />

              {sessionData.club && (
                <div className="mb-4">
                  <h5 className="mb-3"><strong>School Administrators</strong></h5>
                  <p className="text-muted">
                    Contact your school administrators if you need help with your session.
                  </p>
                </div>
              )}
            </div>
          </div>
        </div>
      </section>
    </>
  );
}