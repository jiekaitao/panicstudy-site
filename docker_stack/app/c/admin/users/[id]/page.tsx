'use client';

import { useEffect, useState } from 'react';
import { useSession } from 'next-auth/react';
import { useRouter, useParams } from 'next/navigation';
import Link from 'next/link';
import Loading from '@/components/Loading';

export default function InspectUserPage() {
  const { data: session, status } = useSession();
  const router = useRouter();
  const params = useParams();
  const userId = params.id as string;
  
  const [user, setUser] = useState<any>(null);
  const [sessions, setSessions] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    if (status === 'loading') return;
    
    if (status === 'unauthenticated') {
      router.push('/login?location=' + encodeURIComponent(`/c/admin/users/${userId}`));
      return;
    }

    if (session?.user?.status !== 'admin') {
      router.push('/portal');
      return;
    }

    fetchUserData();
  }, [status, session, router, userId]);

  const fetchUserData = async () => {
    try {
      const response = await fetch(`/api/admin/users/${userId}`);
      if (response.ok) {
        const data = await response.json();
        setUser(data.user);
        setSessions(data.sessions || []);
      } else {
        router.push('/c/admin/users');
      }
    } catch (error) {
      console.error('Error fetching user data:', error);
      router.push('/c/admin/users');
    } finally {
      setLoading(false);
    }
  };

  const handleMarkRedeemed = async () => {
    if (!confirm('Mark all hours as redeemed/signed?')) return;

    try {
      const response = await fetch(`/api/admin/users/${userId}`, {
        method: 'PATCH',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'redeem_hours' })
      });

      if (response.ok) {
        fetchUserData(); // Refresh data
      } else {
        alert('Failed to update hours');
      }
    } catch (error) {
      console.error('Error updating hours:', error);
      alert('Error updating hours');
    }
  };

  if (loading || status === 'loading') {
    return <Loading />;
  }

  if (!session?.user || session.user.status !== 'admin' || !user) {
    return null;
  }

  return (
    <div className="container mt-5">
      <div className="row">
        <div className="col-md-10 mx-auto">
          <div className="card">
            <div className="card-body">
              <h2 className="mb-4">User Inspection</h2>
              
              <div className="row mb-4">
                <div className="col-md-6">
                  <h5>Name</h5>
                  <p>{user.name}</p>
                  <hr />
                  
                  <h5>Email</h5>
                  <p>{user.email}</p>
                  <hr />
                  
                  <h5>Username</h5>
                  <p>{user.username}</p>
                  <hr />
                  
                  <h5>User Type</h5>
                  <p>{user.status}</p>
                </div>
                
                <div className="col-md-6">
                  <h5>Unredeemed Hours</h5>
                  <p><strong>{(user.unredeemedHours / 60).toFixed(2)}</strong></p>
                  <hr />
                  
                  <h5>Total Hours</h5>
                  <p>{(user.totalHours / 60).toFixed(2)}</p>
                  <hr />
                  
                  <h5>Total SAT Sessions</h5>
                  <p>{user.totalSATSessions}</p>
                  <hr />
                  
                  <h5>Total Subject Sessions</h5>
                  <p>{user.totalSubjectSessions}</p>
                </div>
              </div>

              {user.unredeemedHours > 0 && (
                <div className="mb-4">
                  <button 
                    className="btn btn-primary"
                    onClick={handleMarkRedeemed}
                  >
                    Mark All as Signed/Redeemed
                  </button>
                </div>
              )}

              <hr />

              <h3 className="mb-3">Tutoring Sessions</h3>
              
              {sessions.length > 0 ? (
                <div className="table-responsive">
                  <table className="table table-striped">
                    <thead>
                      <tr>
                        <th>Session ID</th>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Hours</th>
                      </tr>
                    </thead>
                    <tbody>
                      {sessions.map((session) => (
                        <tr key={session.sessionId}>
                          <td>{session.sessionId}</td>
                          <td>
                            {session.agreedTime ? 
                              new Date(session.agreedTime * 1000).toLocaleDateString() : 
                              'Not Set Yet'
                            }
                          </td>
                          <td>
                            {session.sessionType}
                            {session.sessionType === 'SUBJECT' && session.subject && (
                              <><br /><small>{session.subject}</small></>
                            )}
                          </td>
                          <td>{session.role}</td>
                          <td>
                            {session.status === 'completed' ? (
                              <span className="badge badge-success">COMPLETED</span>
                            ) : (
                              <span className="badge badge-info">IN PROGRESS</span>
                            )}
                          </td>
                          <td>
                            {session.hoursAwarded ? 
                              (session.hoursAwarded / 60).toFixed(2) : 
                              '-'
                            }
                          </td>
                        </tr>
                      ))}
                    </tbody>
                  </table>
                </div>
              ) : (
                <p className="text-muted">
                  {user.name} has never tutored in either SAT, ACT, or Subject tutoring programs.
                </p>
              )}

              <div className="mt-4">
                <Link href="/c/admin/users" className="btn btn-secondary">
                  Back to User Search
                </Link>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}