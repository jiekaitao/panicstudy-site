'use client';

import { useState, useEffect } from 'react';
import { useRouter } from 'next/navigation';
import { useSession } from 'next-auth/react';
import WhitelistManager from '@/app/c/admin/components/WhitelistManager';
import Loading from '@/components/Loading';
import { useToast } from '@/hooks/useToast';

export default function ManageWhitelistPage() {
  const router = useRouter();
  const { data: session, status } = useSession();
  const { showToast } = useToast();
  const [users, setUsers] = useState<any[]>([]);
  const [domain, setDomain] = useState('');
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    if (status === 'loading') return;
    if (!session?.user || session.user.status !== 'admin') {
      router.push('/portal');
      return;
    }
    fetchData();
  }, [session, status, router]);

  const fetchData = async () => {
    try {
      // Fetch whitelist users
      const whitelistResponse = await fetch('/api/admin/settings/whitelist');
      if (!whitelistResponse.ok) throw new Error('Failed to fetch whitelist');
      const whitelistData = await whitelistResponse.json();
      setUsers(whitelistData.users || []);

      // Fetch club settings for domain
      const settingsResponse = await fetch('/api/admin/settings');
      if (!settingsResponse.ok) throw new Error('Failed to fetch settings');
      const settingsData = await settingsResponse.json();
      setDomain(settingsData.domain || '');
    } catch (error) {
      showToast('Failed to load data', 'error');
    } finally {
      setLoading(false);
    }
  };

  const handleAdd = async (email: string) => {
    try {
      const response = await fetch('/api/admin/settings/whitelist', {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'add', email })
      });

      if (!response.ok) {
        const error = await response.json();
        throw new Error(error.error || 'Failed to add user');
      }

      const result = await response.json();
      showToast(result.message, 'success');
      
      // Add the new user to the list
      if (result.user) {
        setUsers([...users, result.user]);
      }
    } catch (error: any) {
      showToast(error.message || 'Failed to add user', 'error');
    }
  };

  const handleRemove = async (userId: string) => {
    try {
      const response = await fetch('/api/admin/settings/whitelist', {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'remove', userId })
      });

      if (!response.ok) throw new Error('Failed to remove user');

      const result = await response.json();
      showToast(result.message, 'success');
      
      // Remove the user from the list
      setUsers(users.filter(u => u.id !== userId));
    } catch (error) {
      showToast('Failed to remove user', 'error');
    }
  };

  if (loading) return <Loading />;

  return (
    <div className="min-h-screen bg-gray-50">
      {/* Hero Section */}
      <section className="relative bg-black text-white py-20 rounded-b-[120px]">
        <div className="container mx-auto px-4">
          <div className="max-w-3xl">
            <h1 className="text-4xl font-bold mb-4">Whitelisting Club Members</h1>
            <div className="text-blue-300">
              This page was opened in a separate tab. To return to the club&apos;s settings,{' '}
              <span className="text-blue-400">close this page.</span>
            </div>
          </div>
        </div>
      </section>

      {/* Content Section */}
      <section className="py-12">
        <div className="container mx-auto px-4">
          <div className="max-w-6xl mx-auto">
            <div className="mb-6">
              <h2 className="text-2xl font-bold mb-4">
                Manage Access To SAT Tutoring, ACT Tutoring, and Class Help
              </h2>
              <p className="text-gray-600 mb-4">A few things to note...</p>
              <ul className="list-disc pl-6 space-y-2 text-gray-600">
                <li>Tutors MUST BE registered on Panic Study and in your club.</li>
                <li>Tutors will be notified via email of their new tutoring permissions.</li>
                <li>Removing tutors from this list will NOT stop any active tutoring sessions they are involved in.</li>
                <li className="text-red-600">
                  Club Admins <u>automatically</u> have access to all services.
                </li>
              </ul>
            </div>

            <hr className="my-6" />

            <WhitelistManager
              users={users}
              domain={domain}
              onAdd={handleAdd}
              onRemove={handleRemove}
            />
          </div>
        </div>
      </section>
    </div>
  );
}