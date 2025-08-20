'use client';

import { useEffect, useState } from 'react';
import { useSession } from 'next-auth/react';
import { useRouter } from 'next/navigation';
import Link from 'next/link';
import StatsOverview from './components/StatsOverview';
import AdminActions from './components/AdminActions';
import Loading from '@/components/Loading';

export default function AdminDashboard() {
  const { data: session, status } = useSession();
  const router = useRouter();
  const [stats, setStats] = useState<any>(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    if (status === 'loading') return;
    
    if (status === 'unauthenticated') {
      router.push('/login?location=' + encodeURIComponent('/c/admin'));
      return;
    }

    if (session?.user?.status !== 'admin') {
      router.push('/portal');
      return;
    }

    fetchStats();
  }, [status, session, router]);

  const fetchStats = async () => {
    try {
      const response = await fetch('/api/admin/stats');
      if (response.ok) {
        const data = await response.json();
        setStats(data);
      }
    } catch (error) {
      console.error('Error fetching stats:', error);
    } finally {
      setLoading(false);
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
              <h1 className="text-white font-weight-bold">Admin Dashboard</h1>
              <div className="custom-breadcrumbs">
                <Link href="/">Home</Link> <span className="mx-2 slash">/</span>
                <Link href="/portal">Portal</Link> <span className="mx-2 slash">/</span>
                <span className="text-white"><strong>Admin</strong></span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section className="site-section">
        <div className="container">
          <div className="row">
            <div className="col-12">
              <h2 className="mb-4">Welcome, {session.user.name}</h2>
              
              {stats && <StatsOverview stats={stats} />}
              
              <div className="mt-5">
                <h3 className="mb-4">Quick Actions</h3>
                <AdminActions />
              </div>

              <div className="mt-5">
                <h3 className="mb-4">Management Tools</h3>
                <div className="row">
                  <div className="col-md-4 mb-4">
                    <div className="card h-100">
                      <div className="card-body">
                        <h5 className="card-title">Manage Sessions</h5>
                        <p className="card-text">View and manage all active tutoring sessions</p>
                        <Link href="/c/admin/sessions" className="btn btn-primary">
                          Go to Sessions
                        </Link>
                      </div>
                    </div>
                  </div>
                  
                  <div className="col-md-4 mb-4">
                    <div className="card h-100">
                      <div className="card-body">
                        <h5 className="card-title">Manage Users</h5>
                        <p className="card-text">Search and inspect user accounts</p>
                        <Link href="/c/admin/users" className="btn btn-primary">
                          Go to Users
                        </Link>
                      </div>
                    </div>
                  </div>
                  
                  <div className="col-md-4 mb-4">
                    <div className="card h-100">
                      <div className="card-body">
                        <h5 className="card-title">Manage Administrators</h5>
                        <p className="card-text">Add or remove admin privileges</p>
                        <Link href="/c/admin/admins" className="btn btn-primary">
                          Go to Admins
                        </Link>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </>
  );
}