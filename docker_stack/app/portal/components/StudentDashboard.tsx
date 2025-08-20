'use client';

import Link from 'next/link';
import { useEffect, useState } from 'react';
import { FaBook, FaGraduationCap, FaClock, FaTrophy } from 'react-icons/fa';
import StatsCard from './StatsCard';
import QuickActions from './QuickActions';

interface StudentDashboardProps {
  user: any;
}

interface SessionData {
  hasActiveSession: boolean;
  sessionType?: string;
  agreedTime?: number;
  sessionId?: number;
  waitingForSession?: boolean;
  tuteeCode?: number;
}

interface StudentStats {
  totalHours: number;
  totalSessions: number;
  averageGrade: number;
  streak: number;
}

export default function StudentDashboard({ user }: StudentDashboardProps) {
  const [sessionData, setSessionData] = useState<SessionData | null>(null);
  const [stats, setStats] = useState<StudentStats | null>(null);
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

  const getSessionTypeLabel = (code: number) => {
    switch (code) {
      case 1: return 'SAT';
      case 2: return 'ACT';
      case 3: return 'Subject';
      default: return 'Session';
    }
  };

  const getManageUrl = (code: number) => {
    switch (code) {
      case 1: return '/c/tutee/manage_tutee_sat';
      case 2: return '/c/tutee/manage_tutee_act';
      case 3: return '/c/tutee/manage_tutee_subject';
      default: return '#';
    }
  };

  return (
    <>
      <h1 className="section-heading">
        Welcome back, {user.name || user.username} <FaGraduationCap />
      </h1>

      {/* Stats Section */}
      <div style={{ gridColumn: '1 / -1', display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(250px, 1fr))', gap: '20px', marginBottom: '40px' }}>
        <StatsCard
          icon={<FaClock />}
          title="Study Hours"
          value={stats?.totalHours || 0}
          label="Total hours studied"
        />
        <StatsCard
          icon={<FaBook />}
          title="Sessions"
          value={stats?.totalSessions || 0}
          label="Sessions completed"
        />
        <StatsCard
          icon={<FaGraduationCap />}
          title="Average Grade"
          value={stats?.averageGrade ? `${stats.averageGrade}%` : 'N/A'}
          label="Across all subjects"
        />
        <StatsCard
          icon={<FaTrophy />}
          title="Study Streak"
          value={stats?.streak || 0}
          label="Days in a row"
        />
      </div>

      {sessionData?.hasActiveSession ? (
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
        </>
      ) : sessionData?.waitingForSession && sessionData.tuteeCode ? (
        <>
          <h1 className="section-heading" style={{ marginTop: '40px' }}>
            Waiting For {getSessionTypeLabel(sessionData.tuteeCode)} Session...
            <div className="section-subheading">
              <hr className="section-divider" />
              <p style={{ fontSize: '14px' }}>
                We are looking for a tutoring session for you...<br /><br />
                Please hang tight, it may take some time depending on demand/supply.<br /><br />
                <Link href={getManageUrl(sessionData.tuteeCode)} style={{ textDecoration: 'underline' }}>
                  Manage {getSessionTypeLabel(sessionData.tuteeCode)} Settings{' '}
                  <span style={{ opacity: 0 }}>f</span>
                  <i className="fa-solid fa-up-right-from-square"></i>
                </Link>
              </p>
            </div>
          </h1>

          {/* Disabled session cards */}
          <div className="cardf disabled">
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
                Enter<span style={{ opacity: 0 }}>f</span>Session Group<span style={{ opacity: 0 }}>f</span>Chat
              </h3>
            </div>
          </div>

          <div className="cardf disabled">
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
          </div>
        </>
      ) : null}

      {/* Quick Actions */}
      <div style={{ gridColumn: '1 / -1', marginTop: '40px' }}>
        <QuickActions userType="student" />
      </div>

      {/* Available Services */}
      <h1 className="section-heading" style={{ marginTop: '40px' }}>
        Available Services
      </h1>

      <Link href="/c/sep_subject" className="cardf">
        <div 
          className="cardf__background" 
          style={{
            backgroundImage: 'url(https://images.unsplash.com/photo-1460518451285-97b6aa326961?ixlib=rb-1.2.1&auto=format&fit=crop&w=2670&q=80)',
            opacity: 0.95
          }}
        />
        <div className="cardf__content">
          <p className="cardf__category">General Academics</p>
          <h3 className="cardf__heading">Subject<br />Tutoring</h3>
        </div>
      </Link>

      <Link href="/c/sep_sat" className="cardf">
        <div 
          className="cardf__background" 
          style={{
            backgroundImage: 'url(https://images.unsplash.com/photo-1586105073577-9eb4b70bdfe3?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=60)',
            opacity: 0.95
          }}
        />
        <div className="cardf__content">
          <p className="cardf__category">General Academics</p>
          <h3 className="cardf__heading">
            SAT&reg;/ACT&reg;<br />Group<span style={{ opacity: 0 }}>f</span>Tutoring
          </h3>
        </div>
      </Link>

      <Link href="/c/chatroom" className="cardf">
        <div 
          className="cardf__background" 
          style={{
            backgroundImage: 'url(https://images.unsplash.com/photo-1559721849-947ab8ad1ced?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=60)',
            opacity: 0.95
          }}
        />
        <div className="cardf__content">
          <p className="cardf__category">General Academics</p>
          <h3 className="cardf__heading">
            Enter<span style={{ opacity: 0 }}>f</span>Club Space
          </h3>
        </div>
      </Link>

      <Link href="/c/classhelp" className="cardf">
        <div 
          className="cardf__background" 
          style={{
            backgroundImage: 'url(https://images.unsplash.com/photo-1518152006812-edab29b069ac?ixlib=rb-1.2.1&auto=format&fit=crop&w=2670&q=80)',
            opacity: 0.75
          }}
        />
        <div className="cardf__content">
          <p className="cardf__category">General Academics</p>
          <h3 className="cardf__heading">
            Class<span style={{ opacity: 0 }}>f</span>Help Listings
          </h3>
        </div>
      </Link>

      <Link href="/c/psp" className="cardf">
        <div 
          className="cardf__background" 
          style={{
            backgroundImage: 'url(https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-1.2.1&auto=format&fit=crop&w=2670&q=80)',
            opacity: 0.9
          }}
        />
        <div className="cardf__content">
          <p className="cardf__category">Study Tools</p>
          <h3 className="cardf__heading">
            Personal<span style={{ opacity: 0 }}>f</span>Study Plan
          </h3>
        </div>
      </Link>
    </>
  );
}