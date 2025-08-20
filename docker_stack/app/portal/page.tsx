'use client';

import { useEffect, useState } from 'react';
import { useSession } from 'next-auth/react';
import { useRouter } from 'next/navigation';
import TutorDashboard from './components/TutorDashboard';
import StudentDashboard from './components/StudentDashboard';
import ParentDashboard from './components/ParentDashboard';
import AdminDashboard from './components/AdminDashboard';
import Loading from '@/components/Loading';
import './portal.css';

export default function PortalPage() {
  const { data: session, status } = useSession();
  const router = useRouter();
  const [isLoading, setIsLoading] = useState(true);

  useEffect(() => {
    if (status === 'unauthenticated') {
      router.push('/login?location=' + encodeURIComponent('/portal'));
    } else if (status === 'authenticated') {
      setIsLoading(false);
    }
  }, [status, router]);

  if (status === 'loading' || isLoading) {
    return <Loading />;
  }

  if (!session?.user) {
    return null;
  }

  const renderDashboard = () => {
    switch (session.user.userType || session.user.status) {
      case 'admin':
        return <AdminDashboard user={session.user} />;
      case 'tutor':
        return <TutorDashboard user={session.user} />;
      case 'parent':
        return <ParentDashboard user={session.user} />;
      case 'student':
      default:
        return <StudentDashboard user={session.user} />;
    }
  };

  return (
    <div className="boxxes">
      <section className="hero-section">
        <div className="cardf-grid">
          {renderDashboard()}
        </div>
      </section>
    </div>
  );
}