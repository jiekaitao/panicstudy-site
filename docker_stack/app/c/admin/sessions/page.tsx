'use client';

import { useEffect, useState } from 'react';
import { useSession } from 'next-auth/react';
import { useRouter } from 'next/navigation';
import Link from 'next/link';
import SessionTable from '../components/SessionTable';
import Loading from '@/components/Loading';

export default function ManageSessionsPage() {
  const { data: session, status } = useSession();
  const router = useRouter();
  const [sessions, setSessions] = useState<any[]>([]);
  const [enlistedTutors, setEnlistedTutors] = useState<any[]>([]);
  const [enlistedTutees, setEnlistedTutees] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);
  const [showModal, setShowModal] = useState(false);
  const [manualSession, setManualSession] = useState({
    tutorEmail: '',
    tuteeEmail: '',
    subject: ''
  });
  const [subjects, setSubjects] = useState<any[]>([]);

  useEffect(() => {
    if (status === 'loading') return;
    
    if (status === 'unauthenticated') {
      router.push('/login?location=' + encodeURIComponent('/c/admin/sessions'));
      return;
    }

    if (session?.user?.status !== 'admin') {
      router.push('/portal');
      return;
    }

    fetchData();
  }, [status, session, router]);

  const fetchData = async () => {
    try {
      const response = await fetch('/api/admin/sessions');
      if (response.ok) {
        const data = await response.json();
        setSessions(data.sessions || []);
        setEnlistedTutors(data.enlistedTutors || []);
        setEnlistedTutees(data.enlistedTutees || []);
        setSubjects(data.subjects || []);
      }
    } catch (error) {
      console.error('Error fetching sessions:', error);
    } finally {
      setLoading(false);
    }
  };

  const handleDeleteSession = async (sessionId: string) => {
    if (!confirm('Are you sure you want to remove this session?')) return;

    try {
      const response = await fetch(`/api/admin/sessions?id=${sessionId}`, {
        method: 'DELETE'
      });
      
      if (response.ok) {
        fetchData(); // Refresh data
      } else {
        alert('Failed to delete session');
      }
    } catch (error) {
      console.error('Error deleting session:', error);
      alert('Error deleting session');
    }
  };

  const handleCreateManualSession = async (e: React.FormEvent) => {
    e.preventDefault();
    
    try {
      const response = await fetch('/api/admin/sessions', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(manualSession)
      });

      if (response.ok) {
        setShowModal(false);
        setManualSession({ tutorEmail: '', tuteeEmail: '', subject: '' });
        fetchData(); // Refresh data
      } else {
        const error = await response.json();
        alert(error.message || 'Failed to create session');
      }
    } catch (error) {
      console.error('Error creating session:', error);
      alert('Error creating session');
    }
  };

  if (loading || status === 'loading') {
    return <Loading />;
  }

  if (!session?.user || session.user.status !== 'admin') {
    return null;
  }

  return (
    <>
      <section 
        className="section-hero inner-page bg-image"
        style={{
          backgroundImage: "url('/images/dark_bg.jpg')",
          backgroundColor: '#48494a',
          backgroundBlendMode: 'multiply',
          borderBottomRightRadius: '120px',
          borderBottomLeftRadius: '120px'
        }}
      >
        <div className="container">
          <div className="row">
            <div className="col-md-7">
              <h1 className="text-white font-weight-bold">Managing Tutoring Sessions</h1>
              <div className="custom-breadcrumbs">
                <Link href="/">Portal</Link> <span className="mx-2 slash">/</span>
                <Link href="/c/admin">Admin</Link> <span className="mx-2 slash">/</span>
                <span className="text-white"><strong>Manage Sessions</strong></span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section className="site-section">
        <div className="container">
          <div className="mb-4">
            <button 
              className="btn btn-success btn-lg w-100"
              onClick={() => setShowModal(true)}
            >
              MANUALLY ADD, EDIT, OR DELETE TUTORING SESSIONS <i className="fa fa-gear ml-2"></i>
            </button>
          </div>

          <div className="row">
            <div className="col-md-6">
              <h3 className="text-center">Enlisted Tutors ({enlistedTutors.length})</h3>
              <hr />
              {enlistedTutors.length > 0 ? (
                enlistedTutors.map((tutor) => (
                  <div key={tutor.id} className="card mb-3">
                    <div className="card-body">
                      <h5 className="card-title">{tutor.name}</h5>
                      <p className="card-text">
                        <strong>Email:</strong> {tutor.email}<br />
                        <strong>Type:</strong> {tutor.tutorType}<br />
                        <strong>Enlisted:</strong> {new Date(tutor.timeEnlisted).toLocaleDateString()}<br />
                        <strong>Wait Time:</strong> {tutor.waitDays} days
                      </p>
                      <Link 
                        href={`/c/admin/users/${tutor.id}`} 
                        className="btn btn-primary btn-sm"
                      >
                        Inspect Hours <i className="fa fa-external-link-alt ml-1"></i>
                      </Link>
                    </div>
                  </div>
                ))
              ) : (
                <div className="card">
                  <div className="card-body text-center">
                    <strong>No enlisted tutors.</strong>
                  </div>
                </div>
              )}
            </div>

            <div className="col-md-6">
              <h3 className="text-center">Enlisted Tutees ({enlistedTutees.length})</h3>
              <hr />
              {enlistedTutees.length > 0 ? (
                enlistedTutees.map((tutee) => (
                  <div key={tutee.id} className="card mb-3">
                    <div className="card-body">
                      <h5 className="card-title">{tutee.name}</h5>
                      <p className="card-text">
                        <strong>Email:</strong> {tutee.email}<br />
                        <strong>Status:</strong> {tutee.status}<br />
                        <strong>Enlisted:</strong> {new Date(tutee.timeEnlisted).toLocaleDateString()}<br />
                        <strong>Wait Time:</strong> {tutee.waitDays} days
                      </p>
                    </div>
                  </div>
                ))
              ) : (
                <div className="card">
                  <div className="card-body text-center">
                    <strong>No signed-up tutees.</strong>
                  </div>
                </div>
              )}
            </div>
          </div>
        </div>
      </section>

      {/* Modal for managing sessions */}
      {showModal && (
        <div className="modal show d-block" style={{ backgroundColor: 'rgba(0,0,0,0.5)' }}>
          <div className="modal-dialog modal-xl">
            <div className="modal-content">
              <div className="modal-header">
                <h5 className="modal-title">Manage Sessions</h5>
                <button 
                  type="button" 
                  className="close" 
                  onClick={() => setShowModal(false)}
                >
                  <span>&times;</span>
                </button>
              </div>
              <div className="modal-body">
                <SessionTable 
                  sessions={sessions} 
                  onDelete={handleDeleteSession}
                />
                
                <hr className="my-4" />
                
                <h5>Create Manual Session</h5>
                <form onSubmit={handleCreateManualSession}>
                  <div className="row">
                    <div className="col-md-4">
                      <div className="form-group">
                        <label>Tutor's Email <span className="text-danger">*</span></label>
                        <input
                          type="email"
                          className="form-control"
                          value={manualSession.tutorEmail}
                          onChange={(e) => setManualSession({...manualSession, tutorEmail: e.target.value})}
                          required
                        />
                      </div>
                    </div>
                    <div className="col-md-4">
                      <div className="form-group">
                        <label>Tutee's Email <span className="text-danger">*</span></label>
                        <input
                          type="email"
                          className="form-control"
                          value={manualSession.tuteeEmail}
                          onChange={(e) => setManualSession({...manualSession, tuteeEmail: e.target.value})}
                          required
                        />
                      </div>
                    </div>
                    <div className="col-md-4">
                      <div className="form-group">
                        <label>Subject <span className="text-danger">*</span></label>
                        <select 
                          className="form-control"
                          value={manualSession.subject}
                          onChange={(e) => setManualSession({...manualSession, subject: e.target.value})}
                          required
                        >
                          <option value="">Select Subject</option>
                          {subjects.map((subject, index) => (
                            <option key={index} value={subject.id}>
                              {subject.name}
                            </option>
                          ))}
                        </select>
                      </div>
                    </div>
                  </div>
                  <button type="submit" className="btn btn-success">
                    CREATE SESSION <i className="fa fa-arrow-right ml-2"></i>
                  </button>
                </form>
              </div>
              <div className="modal-footer">
                <button 
                  type="button" 
                  className="btn btn-secondary"
                  onClick={() => setShowModal(false)}
                >
                  CLOSE
                </button>
              </div>
            </div>
          </div>
        </div>
      )}
    </>
  );
}