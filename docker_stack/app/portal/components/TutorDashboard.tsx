'use client';

import Link from 'next/link';
import { useEffect, useState } from 'react';
import { FaBook, FaChartLine, FaClock, FaComments } from 'react-icons/fa';
import StatsCard from './StatsCard';
import QuickActions from './QuickActions';

interface TutorDashboardProps {
  user: any;
}

interface SessionData {
  hasActiveSession: boolean;
  sessionType?: string;
  agreedTime?: number;
  sessionId?: number;
}

interface TutorStats {
  totalHours: number;
  totalSessions: number;
  upcomingSessions: number;
  rating: number;
}

export default function TutorDashboard({ user }: TutorDashboardProps) {
  const [sessionData, setSessionData] = useState<SessionData | null>(null);
  const [stats, setStats] = useState<TutorStats | null>(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    // Fetch session data and stats
    Promise.all([
      fetch('/api/portal/session').then(res => res.json()),
      fetch('/api/portal/stats').then(res => res.json())
    ]).then(([sessionRes, statsRes]) => {
      setSessionData(sessionRes);
      setStats(statsRes);
      setLoading(false);
    }).catch(err => {
      console.error('Error fetching dashboard data:', err);
      setLoading(false);
    });
  }, []);

  const formatDate = (timestamp: number) => {
    const date = new Date(timestamp * 1000);
    return date.toLocaleDateString('en-US', { 
      month: 'long', 
      day: 'numeric', 
      year: 'numeric' 
    });
  };

  const formatTime = (timestamp: number) => {
    const date = new Date(timestamp * 1000);
    return date.toLocaleTimeString('en-US', { 
      hour: 'numeric', 
      minute: '2-digit',
      hour12: true 
    });
  };

  return (
    <>
      <h1 className="section-heading">
        Welcome back, {user.name || user.username} <FaBook />
      </h1>

      {/* Stats Section */}
      <div style={{ gridColumn: '1 / -1', display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(250px, 1fr))', gap: '20px', marginBottom: '40px' }}>
        <StatsCard
          icon={<FaClock />}
          title="Total Hours"
          value={stats?.totalHours || 0}
          label="Tutoring hours completed"
        />
        <StatsCard
          icon={<FaBook />}
          title="Total Sessions"
          value={stats?.totalSessions || 0}
          label="Sessions completed"
        />
        <StatsCard
          icon={<FaComments />}
          title="Upcoming Sessions"
          value={stats?.upcomingSessions || 0}
          label="Scheduled this week"
        />
        <StatsCard
          icon={<FaChartLine />}
          title="Rating"
          value={stats?.rating ? `${stats.rating}/5` : 'N/A'}
          label="Average student rating"
        />
      </div>

      {sessionData?.hasActiveSession && (
        <>
          <h1 className="section-heading" style={{ marginTop: '40px' }}>
            Upcoming Peer Tutoring Session <FaBook />
            {sessionData.agreedTime && (
              <div className="section-subheading">
                <hr className="section-divider" />
                {formatDate(sessionData.agreedTime)}<br />
                {formatTime(sessionData.agreedTime)}
              </div>
            )}
          </h1>

          <Link href="/c/session/session_group_chat" className="cardf">
            <div 
              className="cardf__background" 
              style={{
                backgroundImage: 'url(https://images.unsplash.com/photo-1536311820367-a38e1846ad14?ixlib=rb-1.2.1&auto=format&fit=crop&w=1935&q=80)',
                opacity: 0.9
              }}
            />
            <div className="cardf__content">
              <p className="cardf__category">Tutor / Tutee</p>
              <h3 className="cardf__heading">
                Enter<span style={{ opacity: 0 }}>f</span>Session
                {sessionData.sessionType === 'SUBJECT' ? '' : ' Group'}<span style={{ opacity: 0 }}>f</span>Chat
              </h3>
            </div>
          </Link>

          <Link 
            href={`/c/session/session_info_${sessionData.sessionType}`} 
            className="cardf"
          >
            <div 
              className="cardf__background" 
              style={{
                backgroundImage: 'url(https://images.unsplash.com/photo-1536311820367-a38e1846ad14?ixlib=rb-1.2.1&auto=format&fit=crop&w=1935&q=80)',
                opacity: 0.9
              }}
            />
            <div className="cardf__content">
              <p className="cardf__category">Tutor / Tutee</p>
              <h3 className="cardf__heading">
                View<span style={{ opacity: 0 }}>f</span>Session<span style={{ opacity: 0 }}>f</span>Information
              </h3>
            </div>
          </Link>

          <Link 
            href={`/c/session/manage_session_${sessionData.sessionType}`} 
            className="cardf glow"
          >
            <div 
              className="cardf__background" 
              style={{
                backgroundImage: 'url(https://images.unsplash.com/photo-1567360425618-1594206637d2?ixlib=rb-1.2.1&auto=format&fit=crop&w=1136&q=80)',
                opacity: 0.9
              }}
            />
            <div className="cardf__content">
              <p className="cardf__category">Tutor</p>
              <h3 className="cardf__heading">
                Manage<span style={{ opacity: 0 }}>f</span>My Tutoring<span style={{ opacity: 0 }}>f</span>Session
                {(sessionData.sessionType === 'SAT' || sessionData.sessionType === 'ACT') && (
                  <>
                    <hr style={{ position: 'relative', bottom: '8px', height: '1px', border: 0, borderTop: '1px solid #ccc' }} />
                    <span style={{ position: 'relative', bottom: '16px' }}>
                      Modify<span style={{ opacity: 0 }}>f</span>PSPs
                    </span>
                  </>
                )}
              </h3>
            </div>
          </Link>
        </>
      )}

      {/* Quick Actions */}
      <div style={{ gridColumn: '1 / -1', marginTop: '40px' }}>
        <QuickActions userType="tutor" />
      </div>
    </>
  );
}