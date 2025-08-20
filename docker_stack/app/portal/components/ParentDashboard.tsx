'use client';

import Link from 'next/link';
import { useEffect, useState } from 'react';
import { FaUsers, FaChartBar, FaCreditCard, FaCalendarAlt } from 'react-icons/fa';
import StatsCard from './StatsCard';
import QuickActions from './QuickActions';

interface ParentDashboardProps {
  user: any;
}

interface ParentStats {
  totalChildren: number;
  totalHours: number;
  upcomingSessions: number;
  monthlySpending: number;
}

interface ChildActivity {
  childId: number;
  childName: string;
  lastSession?: string;
  nextSession?: string;
  totalHours: number;
}

export default function ParentDashboard({ user }: ParentDashboardProps) {
  const [stats, setStats] = useState<ParentStats | null>(null);
  const [childrenActivity, setChildrenActivity] = useState<ChildActivity[]>([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    // Fetch parent stats and children activity
    Promise.all([
      fetch('/api/portal/stats').then(res => res.json()),
      fetch('/api/portal/activity').then(res => res.json())
    ]).then(([statsRes, activityRes]) => {
      setStats(statsRes);
      setChildrenActivity(activityRes.children || []);
      setLoading(false);
    }).catch(err => {
      console.error('Error fetching dashboard data:', err);
      setLoading(false);
    });
  }, []);

  return (
    <>
      <h1 className="section-heading">
        Parent Dashboard <FaUsers />
      </h1>

      {/* Stats Section */}
      <div style={{ gridColumn: '1 / -1', display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(250px, 1fr))', gap: '20px', marginBottom: '40px' }}>
        <StatsCard
          icon={<FaUsers />}
          title="Children"
          value={stats?.totalChildren || 0}
          label="Registered students"
        />
        <StatsCard
          icon={<FaChartBar />}
          title="Total Hours"
          value={stats?.totalHours || 0}
          label="Combined study hours"
        />
        <StatsCard
          icon={<FaCalendarAlt />}
          title="Upcoming"
          value={stats?.upcomingSessions || 0}
          label="Sessions this week"
        />
        <StatsCard
          icon={<FaCreditCard />}
          title="Monthly Cost"
          value={`$${stats?.monthlySpending || 0}`}
          label="Average spending"
        />
      </div>

      {/* Children Activity Section */}
      {childrenActivity.length > 0 && (
        <>
          <h1 className="section-heading" style={{ marginTop: '40px' }}>
            Children Activity
          </h1>
          <div style={{ gridColumn: '1 / -1', marginBottom: '40px' }}>
            {childrenActivity.map((child) => (
              <div key={child.childId} className="stats-card" style={{ marginBottom: '15px' }}>
                <h3>{child.childName}</h3>
                <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(200px, 1fr))', gap: '15px', marginTop: '15px' }}>
                  <div>
                    <div className="stat-label">Total Hours</div>
                    <div className="stat-value" style={{ fontSize: '1.5rem' }}>{child.totalHours}</div>
                  </div>
                  {child.lastSession && (
                    <div>
                      <div className="stat-label">Last Session</div>
                      <div style={{ fontSize: '1rem', color: 'var(--text-lighter)' }}>{child.lastSession}</div>
                    </div>
                  )}
                  {child.nextSession && (
                    <div>
                      <div className="stat-label">Next Session</div>
                      <div style={{ fontSize: '1rem', color: 'var(--text-lighter)' }}>{child.nextSession}</div>
                    </div>
                  )}
                </div>
              </div>
            ))}
          </div>
        </>
      )}

      {/* Quick Actions */}
      <div style={{ gridColumn: '1 / -1', marginTop: '40px' }}>
        <QuickActions userType="parent" />
      </div>

      {/* Management Links */}
      <h1 className="section-heading" style={{ marginTop: '40px' }}>
        Management
      </h1>

      <Link href="/c/parent/children" className="cardf">
        <div 
          className="cardf__background" 
          style={{
            backgroundImage: 'url(https://images.unsplash.com/photo-1559721849-947ab8ad1ced?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=60)',
            opacity: 0.95
          }}
        />
        <div className="cardf__content">
          <p className="cardf__category">Parent</p>
          <h3 className="cardf__heading">
            Manage<span style={{ opacity: 0 }}>f</span>Children
          </h3>
        </div>
      </Link>

      <Link href="/c/parent/sessions" className="cardf">
        <div 
          className="cardf__background" 
          style={{
            backgroundImage: 'url(https://images.unsplash.com/photo-1536311820367-a38e1846ad14?ixlib=rb-1.2.1&auto=format&fit=crop&w=1935&q=80)',
            opacity: 0.9
          }}
        />
        <div className="cardf__content">
          <p className="cardf__category">Parent</p>
          <h3 className="cardf__heading">
            View<span style={{ opacity: 0 }}>f</span>Sessions
          </h3>
        </div>
      </Link>

      <Link href="/c/parent/payments" className="cardf">
        <div 
          className="cardf__background" 
          style={{
            backgroundImage: 'url(https://images.unsplash.com/photo-1567360425618-1594206637d2?ixlib=rb-1.2.1&auto=format&fit=crop&w=1136&q=80)',
            opacity: 0.9
          }}
        />
        <div className="cardf__content">
          <p className="cardf__category">Parent</p>
          <h3 className="cardf__heading">
            Payment<span style={{ opacity: 0 }}>f</span>History
          </h3>
        </div>
      </Link>

      <Link href="/c/parent/reports" className="cardf">
        <div 
          className="cardf__background" 
          style={{
            backgroundImage: 'url(https://images.unsplash.com/photo-1460518451285-97b6aa326961?ixlib=rb-1.2.1&auto=format&fit=crop&w=2670&q=80)',
            opacity: 0.95
          }}
        />
        <div className="cardf__content">
          <p className="cardf__category">Parent</p>
          <h3 className="cardf__heading">
            Progress<span style={{ opacity: 0 }}>f</span>Reports
          </h3>
        </div>
      </Link>
    </>
  );
}